<?php

declare(strict_types=1);

namespace app\modules\Event;

use DateTimeImmutable;
use app\enums\Period;
use app\helpers\Application;
use app\models\EventListDataHelper;
use app\models\EventLookupDataHelper;
use app\modules\Common\AbstractController;
use app\modules\Event\viewModels\EventMonthEventsViewModel;

final class EventMonthController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly EventListDataHelper $eventListDataHelper,
        private readonly EventLookupDataHelper $eventLookupDataHelper,
    ) {
        parent::__construct($application);
    }

    public function monthEvents(): void
    {
        $query = $this->flight->request()->query->getData();
        $monthStart = $this->resolveMonthStart($query['month'] ?? null);
        $connectedUser = $this->application->getConnectedUser();

        $viewModel = new EventMonthEventsViewModel(
            events: $this->eventListDataHelper->getMonthEvents($connectedUser->person, $monthStart),
            eventDays: $this->eventListDataHelper->getMonthEventDays($monthStart),
            registeredDays: $this->eventListDataHelper->getMonthRegisteredDays($connectedUser->person, $monthStart),
            person: $connectedUser->person,
            eventTypes: $this->eventLookupDataHelper->getActiveEventTypes(),
            needTypes: $this->eventLookupDataHelper->getNeedTypes(),
            eventAttributes: $this->eventLookupDataHelper->getAllAttributes(),
            month: $monthStart->format('Y-m'),
            previousMonth: $monthStart->modify('-1 month')->format('Y-m'),
            nextMonth: $monthStart->modify('+1 month')->format('Y-m'),
            currentMonth: (new DateTimeImmutable())->format('Y-m'),
            duplicateModeToday: Period::Today->value,
            duplicateModeTomorrow: Period::Tomorrow->value,
            duplicateModeNextWeek: Period::NextWeek->value,
            layoutParams: $this->getAllParams([]),
        );

        $this->views->render('Event/views/monthEvents.latte', $viewModel);
    }

    public function monthEventsHelp(): void
    {
        $user = $this->application->getConnectedUser();

        $this->renderHelp(
            'Help_MonthEvents',
            fn($u) => $u->isAnybody(),
            __FILE__,
            __LINE__,
            [
                'hasAuthorization' => $user->isRedactor(),
                'previousPage' => true,
            ]
        );
    }

    /**
     * Returns the first day (midnight) of the requested month,
     * or of the current month when the parameter is missing or invalid.
     */
    private function resolveMonthStart(mixed $value): DateTimeImmutable
    {
        if (is_string($value) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value) === 1) {
            // The "!" prefix resets unparsed fields: day 1, time 00:00:00
            $date = DateTimeImmutable::createFromFormat('!Y-m', $value);
            if ($date !== false) {
                return $date;
            }
        }

        return new DateTimeImmutable('first day of this month midnight');
    }
}
