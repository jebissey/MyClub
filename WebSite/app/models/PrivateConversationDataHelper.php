<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use stdClass;
use app\helpers\Application;
use app\helpers\To;
use app\modules\Common\valueObjects\PrivateConversationSummary;

final class PrivateConversationDataHelper extends Data
{
    public function __construct(Application $application)
    {
        parent::__construct(
            $application->getPdo(),
            $application->getErrorManager(),
            $application->getPdoForLog()
        );
    }

    /** Returns the existing conversation between the two members, or creates it. */
    public function findOrCreate(int $personId, int $otherId): int
    {
        // Ids are stored ordered, see the CHECK constraint
        [$a, $b] = $personId < $otherId ? [$personId, $otherId] : [$otherId, $personId];

        $this->pdo->prepare(
            'INSERT OR IGNORE INTO PrivateConversation (PersonIdA, PersonIdB) VALUES (?, ?)'
        )->execute([$a, $b]);

        $stmt = $this->pdo->prepare('SELECT Id FROM PrivateConversation WHERE PersonIdA = ? AND PersonIdB = ?');
        $stmt->execute([$a, $b]);

        return To::int($stmt->fetchColumn());
    }

    /** Returns the other participant, or null if the person is not part of the conversation. */
    public function getOtherParticipantId(int $conversationId, int $personId): ?int
    {
        $stmt = $this->pdo->prepare(
            'SELECT CASE WHEN PersonIdA = ? THEN PersonIdB ELSE PersonIdA END
               FROM PrivateConversation
              WHERE Id = ? AND (PersonIdA = ? OR PersonIdB = ?)'
        );
        $stmt->execute([$personId, $conversationId, $personId, $personId]);
        $other = $stmt->fetchColumn();

        return $other === false ? null : To::int($other);
    }

    /** Returns the conversation between the two members, or null if none exists yet. */
    public function findExisting(int $personId, int $otherId): ?int
    {
        [$a, $b] = $personId < $otherId ? [$personId, $otherId] : [$otherId, $personId];

        $stmt = $this->pdo->prepare('SELECT Id FROM PrivateConversation WHERE PersonIdA = ? AND PersonIdB = ?');
        $stmt->execute([$a, $b]);
        $id = $stmt->fetchColumn();

        return $id === false ? null : To::int($id);
    }

    public function acceptsPrivateMessages(int $personId): bool
    {
        return $this->get('Member', [
            'Id' => $personId,
            'Inactivated' => 0,
            'AcceptPrivateMessages' => 1,
        ], 'Id') !== false;
    }

    /** The sender must belong to the conversation and the other member must currently accept private messages. */
    public function canPost(int $conversationId, int $personId): bool
    {
        $otherId = $this->getOtherParticipantId($conversationId, $personId);

        return $otherId !== null && $this->acceptsPrivateMessages($otherId);
    }

    /** @return list<PrivateConversationSummary> */
    public function getConversationsOf(int $personId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                other.Id AS OtherId,
                COALESCE(NULLIF(oi.NickName, ''), oi.FirstName || ' ' || oi.LastName) AS Label
            FROM PrivateConversation pc
            INNER JOIN Member     other ON other.Id = CASE WHEN pc.PersonIdA = ? THEN pc.PersonIdB ELSE pc.PersonIdA END
            INNER JOIN Individual oi    ON oi.Id = other.Id
            WHERE pc.PersonIdA = ? OR pc.PersonIdB = ?
            ORDER BY COALESCE(
                (SELECT MAX(m.LastUpdate) FROM Message m WHERE m.PrivateConversationId = pc.Id),
                pc.CreatedAt
            ) DESC
        ");
        $stmt->execute([$personId, $personId, $personId]);

        /** @var list<stdClass> $rows */
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_map(
            static fn (stdClass $row): PrivateConversationSummary => new PrivateConversationSummary(
                To::int($row->OtherId ?? 0),
                To::str($row->Label ?? ''),
            ),
            $rows
        );
    }
}
