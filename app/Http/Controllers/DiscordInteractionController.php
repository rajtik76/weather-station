<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\RainCommand;
use App\Enums\RainReportSource;
use App\Models\RainReport;
use App\Queries\Discord;
use App\Queries\DiscordSilence;
use App\Queries\RainHearing;
use App\Queries\Stations;
use App\ValueObject\LocalTime;
use App\ValueObject\RainPrompt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Discord interactions endpoint: /rain, /snow, /dry, /silent and the ✅/🌨️/❌ buttons. */
class DiscordInteractionController extends Controller
{
    private const int PING = 1;

    private const int APPLICATION_COMMAND = 2;

    private const int MESSAGE_COMPONENT = 3;

    private const int PONG = 1;

    private const int CHANNEL_MESSAGE = 4;

    private const int UPDATE_MESSAGE = 7;

    private const int EPHEMERAL = 64;

    public function __invoke(Request $request, Stations $stations, RainHearing $hearing, Discord $discord, DiscordSilence $silence): JsonResponse
    {
        $type = $request->integer('type');

        if ($type === self::PING) {
            return response()->json(['type' => self::PONG]);
        }

        if (! $discord->isRainChannel($request->string('channel_id')->value())) {
            return response()->json(['type' => self::CHANNEL_MESSAGE, 'data' => [
                'content' => 'Rain reports are taken only in the rain channel.',
                'flags' => self::EPHEMERAL,
            ]]);
        }

        return match ($type) {
            self::APPLICATION_COMMAND => $request->string('data.name')->value() === DiscordSilence::COMMAND
                ? $this->silence($request, $silence)
                : $this->observe($request, $stations, $hearing),
            self::MESSAGE_COMPONENT => $this->answer($request),
            default => $this->unsupported(),
        };
    }

    private function observe(Request $request, Stations $stations, RainHearing $hearing): JsonResponse
    {
        $command = RainCommand::tryFrom($request->string('data.name')->value());

        if ($command === null) {
            return $this->unsupported();
        }

        $sensor = $stations->all()->first();

        if ($sensor === null) {
            return $this->reply('No station has reported yet.');
        }

        $now = now()->getTimestamp();
        $heard = $hearing->newest($sensor->id, $now)['heard'] ?? null;

        RainReport::query()->create([
            'sensor_id' => $sensor->id,
            'source' => RainReportSource::Observer,
            'timestamp' => $now,
            'detected' => $heard,
            'precipitation' => $command->precipitation(),
        ]);

        $logged = 'Logged: '.$command->precipitation()->label().' at '.LocalTime::of($now)->stamp().'.';
        $detector = match ($heard) {
            true => ' The detector hears rain.',
            false => ' The detector hears none.',
            null => ' The detector has no fresh window.',
        };

        return $this->reply($logged.$detector);
    }

    private function silence(Request $request, DiscordSilence $silence): JsonResponse
    {
        $option = collect($request->array('data.options'))->firstWhere('name', DiscordSilence::HOURS_OPTION);
        $hours = is_array($option) && is_int($option['value'] ?? null) ? $option['value'] : DiscordSilence::DEFAULT_HOURS;

        if ($hours < 1 || $hours > DiscordSilence::MAX_HOURS) {
            return $this->reply('Silence takes 1 to '.DiscordSilence::MAX_HOURS.' hours.');
        }

        $until = $silence->start($hours);

        return $this->reply("🔕 No prompts for {$hours} h, until ".LocalTime::of($until)->stamp().'.');
    }

    private function answer(Request $request): JsonResponse
    {
        $answer = RainPrompt::answer($request->string('data.custom_id')->value());
        $report = $answer === null ? null : RainReport::query()->find($answer['id']);

        if ($answer === null || $report === null) {
            return $this->reply('This report no longer exists.');
        }

        $report->update(['precipitation' => $answer['precipitation']]);

        return response()->json(['type' => self::UPDATE_MESSAGE, 'data' => new RainPrompt($report)->message()]);
    }

    private function reply(string $content): JsonResponse
    {
        return response()->json(['type' => self::CHANNEL_MESSAGE, 'data' => ['content' => $content]]);
    }

    private function unsupported(): JsonResponse
    {
        return response()->json(['message' => 'Unsupported interaction.'], JsonResponse::HTTP_BAD_REQUEST);
    }
}
