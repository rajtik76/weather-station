<?php

declare(strict_types=1);

namespace App\Enums;

use Illuminate\Http\Request;

/** Page language; English is the default and lives at the root, every other one under its own URL prefix. */
enum Locale: string
{
    case English = 'en';
    case Czech = 'cs';

    public const string COOKIE = 'locale';

    public static function current(): self
    {
        return self::tryFrom(app()->getLocale()) ?? self::English;
    }

    public static function preferredBy(Request $request): self
    {
        return self::tryFrom((string) $request->getPreferredLanguage(array_column(self::cases(), 'value'))) ?? self::English;
    }

    /** Strips the locale prefix: `cs.charts` and `charts` both name the page `charts`. */
    public static function pageOf(string $routeName): string
    {
        foreach (self::cases() as $locale) {
            if ($locale->prefix() !== '' && str_starts_with($routeName, $locale->prefix().'.')) {
                return substr($routeName, strlen($locale->prefix()) + 1);
            }
        }

        return $routeName;
    }

    public function prefix(): string
    {
        return match ($this) {
            self::English => '',
            self::Czech => 'cs',
        };
    }

    public function routeName(string $page): string
    {
        return $this->prefix() === '' ? $page : $this->prefix().'.'.$page;
    }

    public function code(): string
    {
        return strtoupper($this->value);
    }

    public function nativeName(): string
    {
        return match ($this) {
            self::English => 'English',
            self::Czech => 'Čeština',
        };
    }
}
