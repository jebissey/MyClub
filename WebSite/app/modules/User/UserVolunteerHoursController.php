<?php

declare(strict_types=1);

namespace app\modules\User;

use DateTimeImmutable;
use app\enums\FilterInputRule;
use app\enums\Navbar;
use app\helpers\Application;
use app\helpers\VolunteerHoursOdsWriter;
use app\helpers\WebApp;
use app\models\VolunteerHoursDataHelper;
use app\modules\Common\AbstractController;
use app\modules\Common\valueObjects\OdsSheetOptions;
use app\modules\User\valueObjects\UserVolunteerHoursRow;
use app\modules\User\viewModels\UserVolunteerHoursViewModel;

final class UserVolunteerHoursController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly VolunteerHoursDataHelper $volunteerHoursDataHelper,
    ) {
        parent::__construct($application);
    }

    public function index(): void
    {
        // Any connected member can view their own volunteer hours.
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }
        $this->setNavbar(Navbar::User);

        $report = $this->loadReport();
        if ($report === null) {
            return;
        }

        $viewModel = new UserVolunteerHoursViewModel(
            rows: $report['rows'],
            grandTotal: array_sum(array_map(fn($r) => $r->duration, $report['rows'])),
            fromDate: $report['fromDate'],
            toDate: $report['toDate'],
            exportLabel: ($this->t)('volunteer_hours.export'),
            layoutParams: $this->getAllParams([]),
        );

        $this->views->render('User/views/user_volunteer_hours.latte', $viewModel);
    }

    /** Downloads the volunteer hours of the connected member as an ODS file, for the requested period. */
    public function export(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        $report = $this->loadReport();
        if ($report === null) {
            return;
        }

        $content = VolunteerHoursOdsWriter::build($report['rows'], [
            'date'     => ($this->t)('volunteer_hours.export.column.date'),
            'event'    => ($this->t)('volunteer_hours.export.column.event'),
            'location' => ($this->t)('volunteer_hours.export.column.location'),
            'hours'    => ($this->t)('volunteer_hours.export.column.hours'),
            'km'       => ($this->t)('volunteer_hours.export.column.km'),
            'fillIn'   => ($this->t)('volunteer_hours.export.fill_in'),
            'rates'    => ($this->t)('volunteer_hours.export.rates'),
            'sheet'    => ($this->t)('volunteer_hours.export.sheet_name'),
        ]);
        $this->downloads->ods(
            $content,
            ($this->t)('volunteer_hours.export.default_file_name') . "-{$report['fromDate']}-{$report['toDate']}.ods"
        );
    }

    #region Private functions
    /**
     * Reads the requested period and the connected member's rows (shared by the page and the export).
     * Returns null when the request has already been answered with an error.
     *
     * @return array{rows: list<UserVolunteerHoursRow>, fromDate: string, toDate: string}|null
     */
    private function loadReport(): ?array
    {
        $person = $this->application->getConnectedUser()->person;
        if ($person === null) {
            // isConnected() guarantees a member, so this is a defensive guard
            // for static analysis and for the test-device auto sign-in edge case.
            $this->errors->forbidden(__FILE__, __LINE__);
            return null;
        }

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

        return [
            // Detail of the connected member's volunteer hours, sorted by date.
            'rows'     => $this->volunteerHoursDataHelper->getHoursByMember($person->id, $fromDate, $toDate),
            'fromDate' => $fromDate,
            'toDate'   => $toDate,
        ];
    }

    /** Returns the value when it is a valid Y-m-d date, null otherwise. */
    private function parseDate(string $value): ?string
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
    }
    #endregion
}
