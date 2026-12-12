<?php

declare(strict_types=1);

namespace app\modules\User;

use DateTimeImmutable;
use app\enums\FilterInputRule;
use app\enums\Navbar;
use app\helpers\Application;
use app\helpers\WebApp;
use app\models\VolunteerHoursDataHelper;
use app\modules\Common\AbstractController;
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

        $person = $this->application->getConnectedUser()->person;
        if ($person === null) {
            // isConnected() guarantees a member, so this is a defensive guard
            // for static analysis and for the test-device auto sign-in edge case.
            $this->errors->forbidden(__FILE__, __LINE__);
            return;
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

        // Detail of the connected member's volunteer hours, sorted by date.
        $rows = $this->volunteerHoursDataHelper->getHoursByMember($person->id, $fromDate, $toDate);

        $viewModel = new UserVolunteerHoursViewModel(
            rows: $rows,
            grandTotal: array_sum(array_map(fn($r) => $r->duration, $rows)),
            fromDate: $fromDate,
            toDate: $toDate,
            layoutParams: $this->getAllParams([]),
        );

        $this->views->render('User/views/user_volunteer_hours.latte', $viewModel);
    }

    /** Returns the value when it is a valid Y-m-d date, null otherwise. */
    private function parseDate(string $value): ?string
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
    }
}
