<?php

declare(strict_types=1);

namespace app\models;

use Envms\FluentPDO\Queries\Select;
use app\helpers\Application;
use app\helpers\ConnectedUser;

final class ExerciseTableDataHelper extends Data
{
    public function __construct(Application $application)
    {
        parent::__construct(
            $application->getPdo(),
            $application->getErrorManager(),
            $application->getPdoForLog()
        );
    }

    public function getQuery(ConnectedUser $connectedUser): Select
    {
        $query = $this->fluent->from('exercise_list_view')
            ->select(null)
            ->select('Id, CreatedBy, Title, Detail, LastUpdate, PersonName, GroupName,  ForMembers');
        if ($connectedUser->person === null) {
            $query = $query->where('(IdGroup IS NULL AND OnlyForMembers = 0)');
        } else {
            $idMember = (int)$connectedUser->person->id;
            $query = $query->where('(CreatedBy = ' . $idMember . ' OR IdGroup IS NULL
                OR IdGroup IN (SELECT IdGroup FROM MemberGroup WHERE IdMember = ' . $idMember . '))');
        }
        $query = $query->orderBy('LastUpdate DESC');
        return $query;
    }

    /** Same visibility rule as the list. */
    public function isReadable(int $id, ConnectedUser $connectedUser): bool
    {
        return $this->getQuery($connectedUser)->where('Id', $id)->fetch() !== false;
    }
}
