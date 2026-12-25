<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use app\helpers\Application;
use app\helpers\To;
use app\modules\BreakingNews\valueObjects\BreakingNewsAudienceRow;
use app\modules\BreakingNews\valueObjects\BreakingNewsInput;
use app\modules\BreakingNews\valueObjects\BreakingNewsRow;

final class BreakingNewsDataHelper extends Data
{
    private const SELECT = <<<'SQL'
        SELECT b.Id, b.Title, b.Content, b.CreatedBy, b.StartTime, b.Duration,
               b.IdGroup, b.OnlyForMembers, b.Probability, b.MaxDisplays, b.DisplaySeconds,
               (SELECT TOTAL(AttemptCount) FROM BreakingNewsIndividual WHERE IdBreakingNews = b.Id) AS AttemptCount,
               (SELECT TOTAL(DisplayCount) FROM BreakingNewsIndividual WHERE IdBreakingNews = b.Id) AS DisplayCount,
               TRIM(i.FirstName || ' ' || i.LastName) AS AuthorName,
               g.Name AS GroupName
        FROM BreakingNews b
        LEFT JOIN Individual i ON i.Id = b.CreatedBy
        LEFT JOIN "Group" g ON g.Id = b.IdGroup
        SQL;

    public function __construct(Application $application)
    {
        parent::__construct(
            $application->getPdo(),
            $application->getErrorManager(),
            $application->getPdoForLog()
        );
    }

    /**
     * @return list<BreakingNewsRow>
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->prepare(self::SELECT . ' ORDER BY b.StartTime DESC');
        $stmt->execute();

        return array_map(BreakingNewsRow::fromStdClass(...), $this->fetchObjects($stmt));
    }

    public function find(int $id): ?BreakingNewsRow
    {
        $stmt = $this->pdo->prepare(self::SELECT . ' WHERE b.Id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);

        return is_object($row) ? BreakingNewsRow::fromStdClass($row) : null;
    }

    /**
     * News currently on air that the visitor may see. A news restricted to a group is only visible to its members.
     *
     * @param int|null $memberId Null for a visitor
     * @param string $now Local date, 'Y-m-d H:i:s'
     * @return list<BreakingNewsRow>
     */
    public function getActiveFor(?int $memberId, string $now): array
    {
        $stmt = $this->pdo->prepare(self::SELECT . <<<'SQL'

            WHERE :now >= b.StartTime
              AND :now < datetime(b.StartTime, '+' || b.Duration || ' seconds')
              AND (
                  (b.IdGroup IS NULL AND (b.OnlyForMembers = 0 OR :isMember = 1))
                  OR b.IdGroup IN (SELECT IdGroup FROM MemberGroup WHERE IdMember = :memberId)
              )
            ORDER BY b.StartTime DESC
            SQL);
        $stmt->bindValue('now', $now);
        $stmt->bindValue('isMember', $memberId === null ? 0 : 1, PDO::PARAM_INT);
        $stmt->bindValue('memberId', $memberId ?? 0, PDO::PARAM_INT);
        $stmt->execute();

        return array_map(BreakingNewsRow::fromStdClass(...), $this->fetchObjects($stmt));
    }

    public function create(BreakingNewsInput $input, int $createdBy): void
    {
        $this->set('BreakingNews', $this->toColumns($input) + ['CreatedBy' => $createdBy]);
    }

    public function update(int $id, BreakingNewsInput $input): void
    {
        $this->set('BreakingNews', $this->toColumns($input), ['Id' => $id]);
    }

    /**
     * @param int|null $individualId Null for an anonymous visitor
     */
    public function countAttempt(int $id, ?int $individualId, bool $displayed): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO BreakingNewsIndividual (IdBreakingNews, IdIndividual, AttemptCount, DisplayCount)
             VALUES (:id, :individualId, 1, :displayed)
             ON CONFLICT (IdBreakingNews, IFNULL(IdIndividual, 0))
             DO UPDATE SET AttemptCount = AttemptCount + 1, DisplayCount = DisplayCount + excluded.DisplayCount'
        );
        $stmt->execute(['id' => $id, 'individualId' => $individualId, 'displayed' => $displayed ? 1 : 0]);
    }

    /**
     * @return array<int, int> Number of displays already seen, by news id
     */
    public function getDisplayCounts(int $individualId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT IdBreakingNews, DisplayCount FROM BreakingNewsIndividual WHERE IdIndividual = :individualId'
        );
        $stmt->execute(['individualId' => $individualId]);

        $counts = [];
        foreach ($this->fetchObjects($stmt) as $row) {
            $data = get_object_vars($row);
            $counts[To::int($data['IdBreakingNews'] ?? null)] = To::int($data['DisplayCount'] ?? null);
        }

        return $counts;
    }

    /**
     * @return array<int, list<BreakingNewsAudienceRow>> Statistics by news id
     */
    public function getAudiences(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.IdBreakingNews, a.IdIndividual, a.AttemptCount, a.DisplayCount,
                    COALESCE(NULLIF(TRIM(i.FirstName || ' ' || i.LastName), ''), i.Email) AS Name
             FROM BreakingNewsIndividual a
             LEFT JOIN Individual i ON i.Id = a.IdIndividual
             ORDER BY a.IdIndividual IS NULL, i.LastName, i.FirstName"
        );
        $stmt->execute();

        $audiences = [];
        foreach ($this->fetchObjects($stmt) as $row) {
            $audience = BreakingNewsAudienceRow::fromStdClass($row);
            $audiences[$audience->idBreakingNews][] = $audience;
        }

        return $audiences;
    }

    public function remove(int $id): void
    {
        // Foreign keys are not enforced at runtime: the statistics are removed explicitly
        $this->delete('BreakingNewsIndividual', ['IdBreakingNews' => $id]);
        $this->delete('BreakingNews', ['Id' => $id]);
    }

    /**
     * @return array<string, int|string|null>
     */
    private function toColumns(BreakingNewsInput $input): array
    {
        return [
            'Title'          => $input->title,
            'Content'        => $input->content,
            'StartTime'      => $input->startTime,
            'Duration'       => $input->duration,
            'IdGroup'        => $input->idGroup,
            'OnlyForMembers' => $input->onlyForMembers ? 1 : 0,
            'Probability'    => $input->probability,
            'MaxDisplays'    => $input->maxDisplays,
            'DisplaySeconds' => $input->displaySeconds,
        ];
    }
}
