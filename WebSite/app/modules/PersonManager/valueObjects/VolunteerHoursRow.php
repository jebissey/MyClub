<?php

declare(strict_types=1);

namespace app\modules\PersonManager\valueObjects;

use app\helpers\To;

/**
 * @phpstan-type VolunteerHoursRowShape object{
 *     PersonId: mixed,
 *     LastName: mixed,
 *     FirstName: mixed,
 *     EventCount: mixed,
 *     TotalSeconds: mixed,
 * }
 */
final readonly class VolunteerHoursRow
{
    public function __construct(
        public int $personId,
        public string $lastName,
        public string $firstName,
        public int $eventCount,
        public float $hours,
    ) {
    }

    /**
     * @param VolunteerHoursRowShape $row
     */
    public static function fromStdClass(object $row): self
    {
        return new self(
            To::int($row->PersonId),
            is_string($row->LastName) ? $row->LastName : '',
            is_string($row->FirstName) ? $row->FirstName : '',
            To::int($row->EventCount),
            round(To::int($row->TotalSeconds) / 3600, 2),
        );
    }
}
