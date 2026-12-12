<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use app\enums\Authorization;
use app\helpers\Application;
use app\modules\PersonManager\valueObjects\VolunteerHoursRow;
use app\modules\User\valueObjects\UserVolunteerHoursRow;

/**
 * @phpstan-import-type VolunteerHoursRowShape from VolunteerHoursRow
 * @phpstan-import-type UserVolunteerHoursRowShape from UserVolunteerHoursRow
 */
final class VolunteerHoursDataHelper extends Data
{
    public function __construct(
        Application $application,
    ) {
        parent::__construct(
            $application->getPdo(),
            $application->getErrorManager(),
            $application->getPdo()
        );
    }

    /**
     * @return list<VolunteerHoursRow>
     */
    public function getHoursByEventManager(string $fromDate, string $toDate): array
    {
        $sql = "
            SELECT
                i.Id AS PersonId,
                i.LastName AS LastName,
                i.FirstName AS FirstName,
                COUNT(e.Id) AS EventCount,
                SUM(e.Duration) AS TotalSeconds
            FROM Individual i
            INNER JOIN Member m ON m.Id = i.Id
            INNER JOIN Event e ON e.CreatedBy = m.Id
            INNER JOIN Participant pa ON pa.IdEvent = e.Id AND pa.IdIndividual = m.Id
            WHERE m.Inactivated = 0
              AND e.Canceled = 0
              AND date(e.StartTime) >= :fromDate
              AND date(e.StartTime) <= :toDate
              AND m.Id IN (
                  SELECT mg.IdMember
                  FROM MemberGroup mg
                  INNER JOIN GroupAuthorization ga ON ga.IdGroup = mg.IdGroup
                  INNER JOIN \"Authorization\" a ON a.Id = ga.IdAuthorization
                  WHERE a.Name = :authorizationName
              )
            GROUP BY i.Id
            ORDER BY i.LastName COLLATE NOCASE, i.FirstName COLLATE NOCASE
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':fromDate'          => $fromDate,
            ':toDate'            => $toDate,
            ':authorizationName' => Authorization::EventManager->value,
        ]);

        $rows = [];
        while (($row = $stmt->fetch(PDO::FETCH_OBJ)) !== false) {
            /** @var VolunteerHoursRowShape $row */
            $rows[] = VolunteerHoursRow::fromStdClass($row);
        }

        return $rows;
    }

    /**
     * @param list<VolunteerHoursRow> $rows
     */
    public function getGrandTotal(array $rows): float
    {
        return round(array_sum(array_map(static fn(VolunteerHoursRow $row): float => $row->hours, $rows)), 2);
    }

    /**
     * @param list<VolunteerHoursRow> $rows
     */
    public function getGrandTotalEvents(array $rows): int
    {
        return array_sum(array_map(static fn(VolunteerHoursRow $row): int => $row->eventCount, $rows));
    }

    /**
     * @return list<UserVolunteerHoursRow>
     */
    public function getHoursByMember(int $memberId, string $fromDate, string $toDate): array
    {
        $sql = "
            SELECT
                date(e.StartTime)   AS Date,
                e.Summary           AS EventTitle,
                e.Location          AS Location,
                e.Duration / 3600.0 AS Duration
            FROM Member m
            INNER JOIN Event e ON e.CreatedBy = m.Id
            INNER JOIN Participant pa ON pa.IdEvent = e.Id AND pa.IdIndividual = m.Id
            WHERE m.Id = :memberId
              AND m.Inactivated = 0
              AND e.Canceled = 0
              AND date(e.StartTime) >= :fromDate
              AND date(e.StartTime) <= :toDate
            ORDER BY date(e.StartTime) ASC
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            ':memberId' => $memberId,
            ':fromDate' => $fromDate,
            ':toDate'   => $toDate,
        ]);

        /** @var list<UserVolunteerHoursRowShape> $rows */
        $rows = $statement->fetchAll(PDO::FETCH_OBJ) ?: [];

        return array_map(
            static fn(object $row): UserVolunteerHoursRow => UserVolunteerHoursRow::fromStdClass($row),
            $rows,
        );
    }
}
