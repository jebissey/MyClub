<?php

declare(strict_types=1);

namespace app\modules\User\valueObjects;

use app\helpers\To;

/**
 * One detail row of a member's volunteer hours: the date, the event title,
 * the location and the duration (in hours).
 */
/**
 * @phpstan-type UserVolunteerHoursRowShape object{
 *     Date: mixed,
 *     EventTitle: mixed,
 *     Location: mixed,
 *     Duration: mixed,
 * }
 */
final readonly class UserVolunteerHoursRow
{
    public function __construct(
        public string $date,
        public string $eventTitle,
        public string $location,
        public float $duration,
    ) {
    }

    /**
     * @param object{Date: mixed, EventTitle: mixed, Location: mixed, Duration: mixed} $row
     */
    public static function fromStdClass(object $row): self
    {
        return new self(
            date: To::str($row->Date ?? ''),
            eventTitle: To::str($row->EventTitle ?? ''),
            location: To::str($row->Location ?? ''),
            duration: To::float($row->Duration ?? 0),
        );
    }
}
