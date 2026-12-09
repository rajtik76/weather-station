<?php

declare(strict_types=1);

namespace App\ValueObject;

/**
 * Value axis of the light strip; an unknown name falls back to the default.
 */
final readonly class LightScale
{
    public const string LOG = 'log';

    public const string LINEAR = 'linear';

    public const string DEFAULT = self::LOG;

    /** @var list<string> */
    public const array SCALES = [self::LOG, self::LINEAR];

    private function __construct(public string $name) {}

    public static function of(string $name): self
    {
        return new self(in_array($name, self::SCALES, true) ? $name : self::DEFAULT);
    }

    public function is(string $name): bool
    {
        return $this->name === $name;
    }
}
