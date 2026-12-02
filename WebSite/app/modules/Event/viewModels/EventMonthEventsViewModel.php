<?php

declare(strict_types=1);

namespace app\modules\Event\viewModels;

use app\modules\Common\viewModels\LayoutViewModel;
use app\modules\Common\valueObjects\EventAttributeRow;
use app\modules\Common\valueObjects\EventTypeRow;
use app\modules\Common\valueObjects\Person;
use app\modules\Event\valueObjects\EventListRow;
use app\modules\Event\valueObjects\NeedTypeRow;

final readonly class EventMonthEventsViewModel extends LayoutViewModel
{
    /**
     * @param list<EventListRow> $events Events of the displayed month the visitor can register to.
     * @param array<string, int> $eventDays Number of events per day (Y-m-d), all events included.
     * @param list<string> $registeredDays Days (Y-m-d) on which the visitor is registered to at least one event.
     * @param list<EventTypeRow> $eventTypes
     * @param list<NeedTypeRow> $needTypes
     * @param list<EventAttributeRow> $eventAttributes
     * @param string $month Displayed month (Y-m).
     * @param array<string, mixed> $layoutParams Full output of Params::getAll().
     */
    public function __construct(
        public array $events,
        public array $eventDays,
        public array $registeredDays,
        public ?Person $person,
        public array $eventTypes,
        public array $needTypes,
        public array $eventAttributes,
        public string $month,
        public string $previousMonth,
        public string $nextMonth,
        public string $currentMonth,
        public string $duplicateModeToday,
        public string $duplicateModeTomorrow,
        public string $duplicateModeNextWeek,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnPlus: false,
            btnParent: null,
        );
    }
}
