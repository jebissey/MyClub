<?php

declare(strict_types=1);

namespace app\modules\PersonManager;

use DateTimeImmutable;
use app\enums\FilterInputRule;
use app\enums\Navbar;
use app\helpers\Application;
use app\helpers\WebApp;
use app\models\VolunteerHoursDataHelper;
use app\modules\Common\TableController;
use app\modules\PersonManager\viewModels\VolunteerHoursViewModel;

final class VolunteerHoursController extends TableController
{
    public function __construct(
        Application $application,
        private readonly VolunteerHoursDataHelper $volunteerHoursDataHelper,
    ) {
        parent::__construct($application);
    }

    public function help(): void
    {
        $this->renderHelp('Help_AllVolunteerHours', fn($u) => $u->isPersonManager(), __FILE__, __LINE__);
    }

    public function index(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isPersonManager(), __FILE__, __LINE__)) {
            return;
        }
        $this->setNavbar(Navbar::PersonManager);

        /** @var array{from?: string, to?: string} $input */
        $input = WebApp::filterInput(
            ['from' => FilterInputRule::Text->value, 'to' => FilterInputRule::Text->value],
            $this->flight->request()->query->getData()
        );

        // Default period: from January 1st of the current year until today
        $fromDate = $this->parseDate($input['from'] ?? '')
            ?? (new DateTimeImmutable('first day of january this year'))->format('Y-m-d');
        $toDate = $this->parseDate($input['to'] ?? '')
            ?? (new DateTimeImmutable('today'))->format('Y-m-d');
        if ($fromDate > $toDate) {
            [$fromDate, $toDate] = [$toDate, $fromDate];
        }

        $rows = $this->volunteerHoursDataHelper->getHoursByEventManager($fromDate, $toDate);

        $viewModel = new VolunteerHoursViewModel(
            rows: $rows,
            grandTotal: $this->volunteerHoursDataHelper->getGrandTotal($rows),
            fromDate: $fromDate,
            toDate: $toDate,
            grandTotalEvents: $this->volunteerHoursDataHelper->getGrandTotalEvents($rows),
            layoutParams: $this->getAllParams([]),
        );

        $this->views->render('PersonManager/views/allVolunteerHours.latte', $viewModel);
    }

    /** Returns the value when it is a valid Y-m-d date, null otherwise. */
    private function parseDate(string $value): ?string
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
    }
}
