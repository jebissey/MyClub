<?php

declare(strict_types=1);

namespace app\modules\Games\Leapfrog;

use app\enums\FilterInputRule;
use app\helpers\Application;
use app\helpers\WebApp;
use app\models\TableControllerDataHelper;
use app\modules\Common\TableController;
use app\modules\Games\Leapfrog\viewModels\LeapfrogViewModel;
use app\modules\Games\viewModels\GameStatisticsViewModel;

final class LeapfrogController extends TableController
{
    public function __construct(
        Application $application,
        private readonly TableControllerDataHelper $tableControllerDataHelper,
    ) {
        parent::__construct($application);
    }

    public function play(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $connectedUser = $this->application->getConnectedUser();
        $gameId = bin2hex(random_bytes(8));

        $viewModel = new LeapfrogViewModel(
            navItems: $this->getNavItems($connectedUser->person?->email),
            sessionId: session_id() . '_' . $gameId,
            layoutParams: $this->getAllParams([
                'page' => $connectedUser->getPage(),
            ]),
        );

        $this->views->render('Games/Leapfrog/views/leapfrog.latte', $viewModel);
    }

    public function playHelp(): void
    {
        $this->renderContextualHelp(fn($u) => $u->isAnybody(), __FILE__, __LINE__);
    }

    public function statistics(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAdministrator(), __FILE__, __LINE__)) {
            return;
        }
        $schema = [
            'date' => FilterInputRule::Content->value,
            'who' => FilterInputRule::Content->value,
            'sessionId' => FilterInputRule::Content->value,
            'movementCount' => FilterInputRule::Content->value,
            'gameResult' => FilterInputRule::Content->value,
        ];
        $filterValues = array_map(
            static fn(mixed $value): string => is_string($value) ? $value : '',
            WebApp::filterInput($schema, $this->flight->request()->query->getData())
        );
        $filterConfig = [
            ['name' => 'date',          'label' => ($this->t)('leapfrog.column.date')],
            ['name' => 'who',           'label' => ($this->t)('leapfrog.column.who')],
            ['name' => 'sessionId',     'label' => ($this->t)('leapfrog.column.game')],
            ['name' => 'movementCount', 'label' => ($this->t)('leapfrog.column.movements')],
            ['name' => 'gameResult',    'label' => ($this->t)('leapfrog.column.result')],
        ];
        $columns = [
            ['field' => 'Date',       'label' => ($this->t)('leapfrog.column.date')],
            ['field' => 'Who',        'label' => ($this->t)('leapfrog.column.who')],
            ['field' => 'SessionId',  'label' => ($this->t)('leapfrog.column.game')],
            ['field' => 'MoveCount',  'label' => ($this->t)('leapfrog.column.movements')],
            ['field' => 'GameResult', 'label' => ($this->t)('leapfrog.column.result')],
        ];
        $data = $this->prepareTableData($this->tableControllerDataHelper->getLeapfrogQuery(), $filterValues, true);

        $viewModel = new GameStatisticsViewModel(
            games: $data['items'],
            currentPage: $data['currentPage'],
            totalPages: $data['totalPages'],
            filterValues: $filterValues,
            extraParams: [],
            filters: $filterConfig,
            columns: $columns,
            resetUrl: '/game/leapfrog/statistics',
            title: ($this->t)('leapfrog.statistics_title'),
            category: 'leapfrog',
            layoutParams: $this->getAllParams([
                'page' => $this->application->getConnectedUser()->getPage(),
            ]),
        );

        $this->views->render('Games/views/statistics.latte', $viewModel);
    }

    public function statisticsHelp(): void
    {
        $this->renderContextualHelp(fn($u) => $u->isAdministrator(), __FILE__, __LINE__);
    }
}
