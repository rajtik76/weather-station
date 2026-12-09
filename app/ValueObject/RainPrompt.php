<?php

declare(strict_types=1);

namespace App\ValueObject;

use App\Enums\Precipitation;
use App\Models\RainReport;

/** Discord prompt with ✅/🌨️/❌ buttons; ✅ = raining for both detector states. */
final readonly class RainPrompt
{
    private const string BUTTON_PREFIX = 'rain-report';

    private const int ACTION_ROW = 1;

    private const int BUTTON = 2;

    private const int PRIMARY_STYLE = 1;

    private const int SUCCESS_STYLE = 3;

    private const int DANGER_STYLE = 4;

    public function __construct(private RainReport $report) {}

    /**
     * @return array{content: string, components: list<array{type: int, components: list<array<string, mixed>>}>}
     */
    public function message(): array
    {
        return [
            'content' => $this->content(),
            'components' => [[
                'type' => self::ACTION_ROW,
                'components' => array_map($this->button(...), Precipitation::cases()),
            ]],
        ];
    }

    /**
     * @return ?array{id: int, precipitation: Precipitation}
     */
    public static function answer(string $customId): ?array
    {
        if (preg_match('/^'.self::BUTTON_PREFIX.':(\d+):(yes|snow|no)$/', $customId, $matches) !== 1) {
            return null;
        }

        $precipitation = match ($matches[2]) {
            'yes' => Precipitation::Rain,
            'snow' => Precipitation::Snow,
            default => Precipitation::None,
        };

        return ['id' => (int) $matches[1], 'precipitation' => $precipitation];
    }

    private function content(): string
    {
        $at = LocalTime::of($this->report->timestamp)->stamp();
        $question = $this->report->detected === true
            ? "🌧️ Rain heard at {$at}. Is it raining?"
            : "🌤️ Rain no longer heard at {$at}. Is it raining?";

        $precipitation = $this->report->precipitation;

        return $precipitation === null ? $question : $question."\nAnswer: ".$this->emoji($precipitation).' '.$precipitation->label();
    }

    /**
     * @return array<string, mixed>
     */
    private function button(Precipitation $precipitation): array
    {
        return [
            'type' => self::BUTTON,
            'style' => match ($precipitation) {
                Precipitation::Rain => self::SUCCESS_STYLE,
                Precipitation::Snow => self::PRIMARY_STYLE,
                Precipitation::None => self::DANGER_STYLE,
            },
            'label' => ucfirst($precipitation->label()),
            'emoji' => ['name' => $this->emoji($precipitation)],
            'custom_id' => self::BUTTON_PREFIX.':'.$this->report->id.':'.match ($precipitation) {
                Precipitation::Rain => 'yes',
                Precipitation::Snow => 'snow',
                Precipitation::None => 'no',
            },
        ];
    }

    private function emoji(Precipitation $precipitation): string
    {
        return match ($precipitation) {
            Precipitation::Rain => '✅',
            Precipitation::Snow => '🌨️',
            Precipitation::None => '❌',
        };
    }
}
