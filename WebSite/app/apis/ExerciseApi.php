<?php

declare(strict_types=1);

namespace app\apis;

use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\models\ExerciseTableDataHelper;
use app\models\LanguagesDataHelper;
use app\models\PersonDataHelper;
use app\modules\Exercise\valueObjects\ExercisePayload;
use app\modules\Exercise\valueObjects\ExerciseRow;

final class ExerciseApi extends AbstractApi
{
    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper,
        private readonly ExerciseTableDataHelper $exerciseTableDataHelper,
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function get(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }
        $row = $this->dataHelper->get('Exercise', ['Id' =>  $id], 'Id, Content, Title, LastUpdate');
        if (!$row) {
            $this->renderJsonBadRequest("Exercise {$id} not found", __FILE__, __LINE__);
            return;
        }
        if (!$this->exerciseTableDataHelper->isReadable($id, $this->application->getConnectedUser())) {
            $this->renderJsonForbidden(__FILE__, __LINE__);
            return;
        }
        /** @var object{Id: int|string, Content: string, Title: string, LastUpdate: string} $row */
        $exercise = ExerciseRow::fromStdClass($row);
        $exercises = json_decode($exercise->content, true);
        $this->renderJsonPayload(new ExercisePayload(
            exercises: is_array($exercises) ? $exercises : [],
            title: $exercise->title,
        ));
    }

    public function save(int $id): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isExerciseDesigner(), __FILE__, __LINE__)) {
            $data = $this->getJsonInput();
            if (!isset($data['exercises']) || !is_array($data['exercises'])) {
                $this->renderJsonBadRequest('Invalid exercises payload', __FILE__, __LINE__);
                return;
            }
            if (!$this->isOwner($id)) {
                $this->renderJsonForbidden(__FILE__, __LINE__);
                return;
            }
            $title = trim(To::str($data['title'] ?? ''));
            $values = [
                'Content'    => json_encode($data['exercises'], JSON_UNESCAPED_UNICODE),
                'Title'      => $title ?: $this->languagesDataHelper->translate('exercise.default_title'),
                'LastUpdate' => date('Y-m-d H:i:s'),
            ];
            // Settings are only written when they are sent
            if (array_key_exists('detail', $data)) {
                $values['Detail'] = trim(To::str($data['detail']));
            }
            if (array_key_exists('idGroup', $data)) {
                $idGroup = To::int($data['idGroup'] ?? 0);
                $values['IdGroup'] = $idGroup > 0 ? $idGroup : null;
            }
            if (array_key_exists('onlyForMembers', $data)) {
                $values['OnlyForMembers'] = empty($data['onlyForMembers']) ? 0 : 1;
            }
            $this->dataHelper->set('Exercise', $values, ['Id' => $id]);

            $this->renderJsonOk();
        }
    }

    public function delete(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isExerciseDesigner(), __FILE__, __LINE__)) {
            return;
        }
        if (!$this->isOwner($id)) {
            $this->renderJsonForbidden(__FILE__, __LINE__);
            return;
        }
        $data = $this->getJsonInput();
        $index = To::int($data['index'] ?? -1, -1);

        $row = $this->dataHelper->get('Exercise', ['Id' => $id], 'Id, Content, Title, LastUpdate');
        if (!$row) {
            $this->renderJsonBadRequest("Exercise {$id} not found", __FILE__, __LINE__);
            return;
        }
        /** @var object{Id: int|string, Content: string, Title: string, LastUpdate: string} $row */
        $exercise = ExerciseRow::fromStdClass($row);

        /** @var array<mixed> $exercises */
        $exercises = json_decode($exercise->content, true) ?? [];
        if ($index < 0 || $index >= count($exercises)) {
            $this->renderJsonBadRequest("Index {$index} out of range", __FILE__, __LINE__);
            return;
        }

        array_splice($exercises, $index, 1);

        $this->dataHelper->set('Exercise', [
            'Content'    => json_encode(array_values($exercises), JSON_UNESCAPED_UNICODE),
            'LastUpdate' => date('Y-m-d H:i:s'),
        ], ['Id' => $id]);

        $this->renderJsonOk();
    }

    /** A missing exercise has no owner. */
    private function isOwner(int $id): bool
    {
        $row = $this->dataHelper->get('Exercise', ['Id' => $id], 'CreatedBy');
        /** @var object{CreatedBy: int|string}|false $row */
        return $row !== false && (int)$row->CreatedBy === ($this->application->getConnectedUser()->person->id ?? 0);
    }
}
