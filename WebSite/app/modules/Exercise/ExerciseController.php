<?php

declare(strict_types=1);

namespace app\modules\Exercise;

use app\enums\ApplicationError;
use app\enums\FilterInputRule;
use app\helpers\Application;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\ExerciseTableDataHelper;
use app\models\GroupDataHelper;
use app\modules\Common\TableController;
use app\modules\Exercise\valueObjects\ExerciseEditRow;
use app\modules\Exercise\viewModels\ExerciseEditorViewModel;
use app\modules\Exercise\viewModels\ExercisePlayerViewModel;
use app\modules\Exercise\viewModels\ExercisesIndexViewModel;

final class ExerciseController extends TableController
{
    private const EXERCISE_COLUMNS = 'Content, Title, Detail, CreatedBy, IdGroup, OnlyForMembers';
    private const EXERCISE_EDIT_URL = '/exercise/edit/';

    public function __construct(
        Application $application,
        private readonly ExerciseTableDataHelper $exerciseTableDataHelper,
        private readonly GroupDataHelper $groupDataHelper,
    ) {
        parent::__construct($application);
    }

    public function create(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isExerciseDesigner(), __FILE__, __LINE__)) {
            $exerciseId = $this->dataHelper->set('Exercise', [
                'Title' => $this->translate('exercise.default_title'),
                'Detail' => '',
                'Content' => '[]',
                'CreatedBy' => $this->application->getConnectedUser()->person->id ?? 0,
            ]);
            $this->redirect(self::EXERCISE_EDIT_URL . $exerciseId);
        }
    }

    public function edit(int $id): void
    {
        if ($this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isExerciseDesigner(), __FILE__, __LINE__)) {
            $row = $this->dataHelper->get('Exercise', ['Id' => $id], self::EXERCISE_COLUMNS);
            $exercise = $row === false ? null : ExerciseEditRow::fromStdClass($row);
            if ($exercise === null || $this->application->getConnectedUser()->person?->id !== $exercise->createdBy) {
                $this->errors->forbidden(__FILE__, __LINE__);
                return;
            }

            $viewModel = new ExerciseEditorViewModel(
                articleId: $id,
                title: $exercise->title,
                detail: $exercise->detail,
                idGroup: $exercise->idGroup,
                onlyForMembers: $exercise->onlyForMembers,
                groups: $this->groupDataHelper->getActiveGroups(),
                exercises: $this->decodeExerciseContent($exercise->content),
                i18n: $this->doTranslations(),
                layoutParams: $this->getAllParams([]),
            );

            $this->views->render('Exercise/views/editor.latte', $viewModel);
        }
    }

    public function index(): void
    {
        $connectedUser = $this->application->getConnectedUser();
        $schema = [
            'PersonName' => FilterInputRule::PersonName->value,
            'title'      => FilterInputRule::Content->value,
            'detail'     => FilterInputRule::Content->value,
            'timestamp'  => FilterInputRule::DateTime->value,
            'lastUpdate' => FilterInputRule::DateTime->value,
            'menu'       => ['oui', 'non'],
            'GroupName'  => FilterInputRule::HtmlSafeName->value,
            'Content'    => FilterInputRule::Content->value,
            'Id'         => FilterInputRule::Int->value,
        ];
        $filterValues = $this->readFilterValues($schema);
        $filterConfig = [
            ['name' => 'PersonName', 'label' => $this->translate('article.label.created_by')],
            ['name' => 'title', 'label' => $this->translate('article.label.title')],
            ['name' => 'lastUpdate', 'label' => $this->translate('article.label.last_update')],
            ['name' => 'GroupName', 'label' => $this->translate('article.label.group')],
            ['name' => 'Content', 'label' => $this->translate('article.label.content')],
            ['name' => 'Id', 'label' => 'ID'],
        ];
        $columns = [
            ['field' => 'PersonName', 'label' => $this->translate('exercise.column.created_by')],
            ['field' => 'Title', 'label' => $this->translate('exercise.column.title')],
            ['field' => 'Detail', 'label' => $this->translate('exercise.column.detail')],
            ['field' => 'LastUpdate', 'label' => $this->translate('exercise.column.last_update')],
            ['field' => 'GroupName', 'label' => $this->translate('exercise.column.group')],
            ['field' => 'ForMembers', 'label' => $this->translate('exercise.column.club')],
        ];
        $query = $this->exerciseTableDataHelper->getQuery($connectedUser);
        /** @var array<string, string> $stringFilterValues */
        $stringFilterValues = array_map(static fn(mixed $v): string => To::str($v), $filterValues);
        $data = $this->prepareTableData($query, $stringFilterValues);

        $viewModel = new ExercisesIndexViewModel(
            exercises: $data['items'],
            currentPage: $data['currentPage'],
            totalPages: $data['totalPages'],
            filterValues: $stringFilterValues,
            filters: $filterConfig,
            columns: $columns,
            resetUrl: '/exercises',
            userConnected: $connectedUser->person ?? false,
            navItems: $this->getNavItems($connectedUser->person?->email),
            extraParams: [],
            layoutParams: $this->getAllParams(['page' => $connectedUser->getPage()]),
        );

        $this->views->render('Exercise/views/exercises_index.latte', $viewModel);
    }

    public function play(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        /** @var object{Content: string|null, Title: string|null, CreatedBy: int}|false $exercise */
        $exercise = $this->dataHelper->get('Exercise', ['Id' => $id], self::EXERCISE_COLUMNS);
        if (!$exercise) {
            $this->errors->badRequest("Exercise ({$id}) not found", __FILE__, __LINE__);
            return;
        }
        if (!$this->exerciseTableDataHelper->isReadable($id, $this->application->getConnectedUser())) {
            $this->errors->forbidden(__FILE__, __LINE__);
            return;
        }

        $viewModel = new ExercisePlayerViewModel(
            articleId: $id,
            title: $exercise->Title ?? '',
            exercises: $this->decodeExerciseContent($exercise->Content),
            i18n: $this->doTranslations(),
            layoutParams: $this->getAllParams([]),
        );

        $this->views->render('Exercise/views/player.latte', $viewModel);
    }

    public function save(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isExerciseDesigner(), __FILE__, __LINE__)) {
            return;
        }

        /** @var object{Content: string, Title: string, CreatedBy: int}|false $exercise */
        $exercise = $this->dataHelper->get('Exercise', ['Id' => $id], self::EXERCISE_COLUMNS);
        if (!$exercise || ($this->application->getConnectedUser()->person->id ?? 0) != $exercise->CreatedBy) {
            $this->application->getErrorManager()->raise(
                ApplicationError::Forbidden,
                'Page not allowed in file ' . __FILE__ . ' at line ' . __LINE__
            );
            return;
        }

        $rawJson = $this->flight->request()->data->getData()['exercises'] ?? '[]';
        $rawJson = is_string($rawJson) ? $rawJson : '[]';
        $exercises = json_decode($rawJson, true);

        if (!is_array($exercises)) {
            $_SESSION['error'] = $this->translate('exercise.msg.invalid_json');
            $this->redirect(self::EXERCISE_EDIT_URL . $id);
            return;
        }

        $titleRaw = $this->flight->request()->data->getData()['title'] ?? '';
        $title = trim(To::str($titleRaw));

        $this->dataHelper->set('Exercise', [
            'Title'      => $title ?: $this->translate('exercise.default_title'),
            'Content'    => json_encode($exercises, JSON_UNESCAPED_UNICODE),
            'LastUpdate' => date('Y-m-d H:i:s'),
        ], ['Id' => $id]);

        $_SESSION['success'] = $this->translate('exercise.msg.saved');
        $this->redirect(self::EXERCISE_EDIT_URL . $id);
    }

    #region Private functions
    /**
     * @return array<string, string>
     */
    private function doTranslations(): array
    {
        $keys = [
            'nav.designer',
            'nav.player',
            'title',
            'add',
            'prep.title',
            'prep.text',
            'prep.image',
            'prep.sound',
            'prep.duration',
            'ex.duration',
            'save',
            'msg.saved',
            'msg.error',
            'sound_duration',
            'play.start',
            'play.tap',
            'play.done',
            'play.restart',
            'play.empty',
            'play.quit',
        ];
        return $this->translations($keys, 'exercise.');
    }

    /**
     * @return array<mixed>
     */
    private function decodeExerciseContent(mixed $content): array
    {
        $decoded = json_decode(To::str($content), true);

        return is_array($decoded) ? $decoded : [];
    }

    public function indexHelp(): void
    {
        $this->renderContextualHelp(fn($u) => $u->isAnybody(), __FILE__, __LINE__);
    }
}
