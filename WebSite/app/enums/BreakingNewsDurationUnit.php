<?php

declare(strict_types=1);

namespace app\enums;

enum BreakingNewsDurationUnit: string
{
    case Seconds = 'seconds';
    case Minutes = 'minutes';
    case Hours = 'hours';
    case Days = 'days';

    /** Largest unit expressing the duration without remainder. */
    public static function fromSeconds(int $seconds): self
    {
        foreach ([self::Days, self::Hours, self::Minutes] as $unit) {
            if ($seconds % $unit->toSeconds(1) === 0) {
                return $unit;
            }
        }

        return self::Seconds;
    }

    public function toSeconds(int $duration): int
    {
        return $duration * match ($this) {
            self::Seconds => 1,
            self::Minutes => 60,
            self::Hours   => 3600,
            self::Days    => 86400,
        };
    }
}
