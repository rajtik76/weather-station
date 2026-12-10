<?php

declare(strict_types=1);

use App\Enums\ProtocolVersion;
use App\Enums\RainReportSource;
use App\Models\Measurement;
use App\Models\RainReport;
use App\Models\Sensor;
use App\Queries\Discord;
use App\Queries\DiscordSilence;
use App\ValueObject\LocalTime;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\freezeTime;
use function Pest\Laravel\travel;
use function Pest\Laravel\travelTo;

const DISCORD_CHANNEL = '1400000000000000001';

function configureDiscord(): string
{
    config([
        'services.discord.application_id' => '1400000000000000000',
        'services.discord.bot_token' => 'testing-bot-token',
        'services.discord.channel_id' => DISCORD_CHANNEL,
    ]);

    return Discord::BASE_URL.'/channels/'.DISCORD_CHANNEL.'/messages';
}

beforeEach(function (): void {
    travelTo(CarbonImmutable::parse('2026-10-25 12:00', LocalTime::TIMEZONE));
});

function heardWindow(Sensor $sensor, int $timestamp, bool $rainy): void
{
    Measurement::factory()->for($sensor)->create([
        'timestamp' => $timestamp,
        'protocol_version' => ProtocolVersion::V3,
        'data' => (string) ($rainy ? spectrumWindow(high: 50.0, ring: 3.0) : spectrumWindow(high: 30.0, ring: 0.0)),
    ]);
}

it('asks on Discord when the detector starts hearing rain', function (string $localTime): void {
    travelTo(CarbonImmutable::parse('2026-10-25 '.$localTime, LocalTime::TIMEZONE));
    freezeTime();
    Http::preventStrayRequests();
    Http::fake([configureDiscord() => Http::response(['id' => '1500000000000000001'])]);
    $sensor = Sensor::factory()->create();
    $window = now()->getTimestamp() - 60;
    heardWindow($sensor, $window, rainy: true);

    expect(Artisan::call('rain:watch'))->toBe(0);

    $report = RainReport::query()->sole();
    expect($report->source)->toBe(RainReportSource::Detector)
        ->and($report->timestamp)->toBe($window)
        ->and($report->detected)->toBeTrue()
        ->and($report->precipitation)->toBeNull()
        ->and($report->discord_message_id)->toBe('1500000000000000001');
    Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bot testing-bot-token')
        && str_starts_with($request['content'], '🌧️ Rain heard at')
        && $request['components'][0]['components'][0]['custom_id'] === "rain-report:{$report->id}:yes"
        && $request['components'][0]['components'][1]['custom_id'] === "rain-report:{$report->id}:snow"
        && $request['components'][0]['components'][2]['custom_id'] === "rain-report:{$report->id}:no");
})->with(['07:01', '12:00', '21:59']);

it('asks again when the detector stops hearing rain', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    Http::fake([configureDiscord() => Http::response(['id' => '1500000000000000002'])]);
    $sensor = Sensor::factory()->create();
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 1860, 'detected' => true]);

    foreach ([1260, 660, 60] as $secondsAgo) {
        heardWindow($sensor, now()->getTimestamp() - $secondsAgo, rainy: false);
    }

    expect(Artisan::call('rain:watch'))->toBe(0);

    assertDatabaseHas('rain_reports', ['sensor_id' => $sensor->id, 'detected' => false, 'timestamp' => now()->getTimestamp() - 60, 'discord_message_id' => '1500000000000000002']);
    Http::assertSent(fn (Request $request): bool => str_starts_with($request['content'], '🌤️ Rain no longer heard at'));
});

it('waits for half an hour without rain before saying it stopped', function (array $windows): void {
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    $sensor = Sensor::factory()->create();
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 1860, 'detected' => true]);

    foreach ($windows as $secondsAgo => $rainy) {
        heardWindow($sensor, now()->getTimestamp() - $secondsAgo, $rainy);
    }

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
    assertDatabaseCount('rain_reports', 1);
})->with([
    'one dry window so far' => [[60 => false]],
    'rain twenty minutes ago' => [[1260 => true, 660 => false, 60 => false]],
    'rain ten minutes ago' => [[1260 => false, 660 => true, 60 => false]],
]);

it('stays quiet while the detector keeps its mind', function (?bool $lastDetected, bool $rainy): void {
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    $sensor = Sensor::factory()->create();

    if ($lastDetected !== null) {
        RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 660, 'detected' => $lastDetected]);
    }

    heardWindow($sensor, now()->getTimestamp() - 60, $rainy);

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
    assertDatabaseCount('rain_reports', $lastDetected === null ? 0 : 1);
})->with([
    'dry from the start' => [null, false],
    'still raining' => [true, true],
    'still dry' => [false, false],
]);

it('does not ask at night', function (string $localTime): void {
    travelTo(CarbonImmutable::parse('2026-10-25 '.$localTime, LocalTime::TIMEZONE));
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    heardWindow(Sensor::factory()->create(), now()->getTimestamp() - 60, rainy: true);

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
    expect(RainReport::query()->sole()->discord_message_id)->toBeNull();
})->with(['22:00', '23:30', '06:59']);

it('does not ask in the morning about a change heard at night', function (): void {
    travelTo(CarbonImmutable::parse('2026-10-25 07:05', LocalTime::TIMEZONE));
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    RainReport::factory()->create(['timestamp' => now()->getTimestamp() - 8 * 3600, 'discord_message_id' => null]);

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
});

it('does not say rain stopped when its start never reached Discord', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    $sensor = Sensor::factory()->create();
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 7200, 'detected' => true, 'discord_message_id' => null]);
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 60, 'detected' => false, 'discord_message_id' => null]);

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
});

it('says rain stopped when Discord last heard of it starting, despite an unsent flip in between', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    Http::fake([configureDiscord() => Http::response(['id' => '1500000000000000007'])]);
    $sensor = Sensor::factory()->create();
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 1800, 'detected' => true]);
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 1200, 'detected' => false, 'discord_message_id' => null]);
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 600, 'detected' => true, 'discord_message_id' => null]);
    $end = RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 60, 'detected' => false, 'discord_message_id' => null]);

    expect(Artisan::call('rain:watch'))->toBe(0);

    expect($end->refresh()->discord_message_id)->toBe('1500000000000000007');
});

it('waits half an hour after a prompt before asking again', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    Http::fake([configureDiscord() => Http::sequence()
        ->push(['id' => '1500000000000000005'])
        ->push(['id' => '1500000000000000006'])]);
    $sensor = Sensor::factory()->create();
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 60, 'detected' => true, 'discord_message_id' => null]);
    Artisan::call('rain:watch');

    travel(10)->minutes();
    $next = RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 60, 'detected' => false, 'discord_message_id' => null]);
    Artisan::call('rain:watch');

    Http::assertSentCount(1);
    expect($next->refresh()->discord_message_id)->toBeNull();

    travel(20)->minutes();
    Artisan::call('rain:watch');

    Http::assertSentCount(2);
    expect($next->refresh()->discord_message_id)->toBe('1500000000000000006');
});

it('does not ask while silenced', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    resolve(DiscordSilence::class)->start(4);
    heardWindow(Sensor::factory()->create(), now()->getTimestamp() - 60, rainy: true);

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
    expect(RainReport::query()->sole()->discord_message_id)->toBeNull();
});

it('does not ask after a silence about a change heard during it', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    resolve(DiscordSilence::class)->start(1);
    RainReport::factory()->create(['timestamp' => now()->getTimestamp() + 1800, 'detected' => true, 'discord_message_id' => null]);

    travel(61)->minutes();

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
});

it('does not say rain stopped after a silence when it started before it', function (int $endAfterSilence): void {
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    $sensor = Sensor::factory()->create();
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 600, 'detected' => true]);
    resolve(DiscordSilence::class)->start(1);

    travel(60 + $endAfterSilence)->minutes();
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 60, 'detected' => false, 'discord_message_id' => null]);

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
})->with(['right after' => [5], 'hours later' => [180]]);

it('keeps the night quiet when a silence ends during it', function (string $silencedAt, int $hours, string $checkedAt, int $heardMinutesAgo): void {
    travelTo(CarbonImmutable::parse('2026-10-25 '.$silencedAt, LocalTime::TIMEZONE));
    Http::preventStrayRequests();
    configureDiscord();
    resolve(DiscordSilence::class)->start($hours);

    travelTo(CarbonImmutable::parse('2026-10-26 '.$checkedAt, LocalTime::TIMEZONE));
    freezeTime();
    RainReport::factory()->create(['timestamp' => now()->getTimestamp() - $heardMinutesAgo * 60, 'detected' => true, 'discord_message_id' => null]);

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
})->with([
    'ended at 3:00, checked at 4:00' => ['21:00', 6, '04:00', 1],
    'ended at 3:00, morning after a night change' => ['21:00', 6, '07:05', 120],
]);

it('asks as usual once a silence is over', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    Http::fake([configureDiscord() => Http::response(['id' => '1500000000000000008'])]);
    resolve(DiscordSilence::class)->start(1);

    travel(61)->minutes();
    heardWindow(Sensor::factory()->create(), now()->getTimestamp() - 60, rainy: true);

    expect(Artisan::call('rain:watch'))->toBe(0)
        ->and(RainReport::query()->sole()->discord_message_id)->toBe('1500000000000000008');
});

it('reads a stale window as no answer, not as a dry sky', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    configureDiscord();
    $sensor = Sensor::factory()->create();
    RainReport::factory()->for($sensor)->create(['timestamp' => now()->getTimestamp() - 3600, 'detected' => true]);
    heardWindow($sensor, now()->getTimestamp() - 1860, rainy: false);

    expect(Artisan::call('rain:watch'))->toBe(0);

    Http::assertNothingSent();
    assertDatabaseCount('rain_reports', 1);
});

it('asks again on the next run when Discord refused the message', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    Http::fake([configureDiscord() => Http::sequence()
        ->push(['message' => 'Missing Access'], 403)
        ->push(['id' => '1500000000000000003'])]);
    heardWindow(Sensor::factory()->create(), now()->getTimestamp() - 60, rainy: true);

    expect(Artisan::call('rain:watch'))->toBe(1)
        ->and(RainReport::query()->sole()->discord_message_id)->toBeNull();

    expect(Artisan::call('rain:watch'))->toBe(0)
        ->and(RainReport::query()->sole()->discord_message_id)->toBe('1500000000000000003');
    Http::assertSentCount(2);
});

it('still asks for the other stations when one fails', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    Http::fake([configureDiscord() => Http::sequence()
        ->push(['message' => 'Service Unavailable'], 503)
        ->push(['id' => '1500000000000000004'])]);
    $failing = Sensor::factory()->create();
    $answered = Sensor::factory()->create();
    heardWindow($failing, now()->getTimestamp() - 60, rainy: true);
    heardWindow($answered, now()->getTimestamp() - 60, rainy: true);

    expect(Artisan::call('rain:watch'))->toBe(1);

    assertDatabaseHas('rain_reports', ['sensor_id' => $failing->id, 'discord_message_id' => null]);
    assertDatabaseHas('rain_reports', ['sensor_id' => $answered->id, 'discord_message_id' => '1500000000000000004']);
});

it('does nothing until Discord is configured', function (): void {
    freezeTime();
    Http::preventStrayRequests();
    heardWindow(Sensor::factory()->create(), now()->getTimestamp() - 60, rainy: true);

    expect(Artisan::call('rain:watch'))->toBe(0)
        ->and(Artisan::output())->toContain('Discord is not configured.');

    assertDatabaseCount('rain_reports', 0);
});

it('registers the rain, snow, dry and silent slash commands', function (): void {
    Http::preventStrayRequests();
    configureDiscord();
    Http::fake([Discord::BASE_URL.'/applications/1400000000000000000/commands' => Http::response([])]);

    expect(Artisan::call('discord:register-commands'))->toBe(0);

    Http::assertSent(fn (Request $request): bool => $request->method() === 'PUT'
        && array_column($request->data(), 'name') === ['rain', 'snow', 'dry', 'silent']
        && $request->data()[3]['options'][0]['name'] === 'hours');
});
