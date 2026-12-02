<?php

declare(strict_types=1);

namespace app\modules\Event\viewModels;

use app\modules\Common\valueObjects\CalendarWeekRow;
use app\modules\Common\valueObjects\EventAttributeRow;
use app\modules\Common\valueObjects\EventTypeRow;
use app\modules\Common\viewModels\LayoutViewModel;
use app\modules\Event\valueObjects\NeedTypeRow;

final readonly class EventWeekEventsViewModel extends LayoutViewModel
{
    /**
     * @param list<CalendarWeekRow> $events
     * @param list<EventTypeRow> $eventTypes
     * @param list<EventAttributeRow> $eventAttributes
     * @param list<EventAttributeRow> $attributes
     * @param list<NeedTypeRow> $needTypes
     * @param string $firstWeek Monday of the first displayed week (Y-m-d).
     * @param string $previousWeek Monday of the week before the first displayed one (Y-m-d).
     * @param string $nextWeek Monday of the week after the first displayed one (Y-m-d).
     * @param string $currentWeek Monday of the current week (Y-m-d).
     * @param array<string, mixed> $layoutParams Full output of Params::getAll().
     */
    public function __construct(
        public array $events,
        public array $eventTypes,
        public array $eventAttributes,
        public array $attributes,
        public array $needTypes,
        public string $firstWeek,
        public string $previousWeek,
        public string $nextWeek,
        public string $currentWeek,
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
