<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use app\helpers\Application;
use app\helpers\To;
use app\modules\Quiz\valueObjects\ParticipationRow;
use app\modules\Quiz\valueObjects\ResponseRow;

/**
 * A participant is identified by a token: one participation per token and per quiz.
 */
final class QuizParticipationDataHelper extends Data
{
    private const SELECT = 'SELECT Id, Name, StartedAt, FinishedAt, CurrentQuestion FROM QuizParticipation';

    public function __construct(Application $application)
    {
        parent::__construct(
            $application->getPdo(),
            $application->getErrorManager(),
            $application->getPdoForLog()
        );
    }

    public function find(int $idQuiz, string $token): ?ParticipationRow
    {
        $stmt = $this->pdo->prepare(self::SELECT . ' WHERE IdQuiz = :idQuiz AND Token = :token');
        $stmt->execute(['idQuiz' => $idQuiz, 'token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);

        return is_object($row) ? ParticipationRow::fromStdClass($row) : null;
    }

    /**
     * @return list<ParticipationRow>
     */
    public function getByQuiz(int $idQuiz): array
    {
        $stmt = $this->pdo->prepare(self::SELECT . ' WHERE IdQuiz = :idQuiz ORDER BY Name');
        $stmt->execute(['idQuiz' => $idQuiz]);

        return array_map(ParticipationRow::fromStdClass(...), $this->fetchObjects($stmt));
    }

    public function join(int $idQuiz, ?int $individualId, string $token, string $name, int $now): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT OR IGNORE INTO QuizParticipation (IdQuiz, IdIndividual, Token, Name, StartedAt)
             VALUES (:idQuiz, :individualId, :token, :name, :startedAt)'
        );
        $stmt->execute([
            'idQuiz' => $idQuiz,
            'individualId' => $individualId,
            'token' => $token,
            'name' => $name,
            'startedAt' => $now,
        ]);
    }

    public function moveTo(int $id, int $question): void
    {
        $this->set('QuizParticipation', ['CurrentQuestion' => $question], ['Id' => $id]);
    }

    public function finish(int $id, int $now): void
    {
        $this->set('QuizParticipation', ['FinishedAt' => $now], ['Id' => $id]);
    }

    /** Records the first display of a question; later calls change nothing. */
    public function show(int $idParticipation, int $idQuestion, int $now): ResponseRow
    {
        $keys = ['idParticipation' => $idParticipation, 'idQuestion' => $idQuestion];
        $stmt = $this->pdo->prepare(
            'INSERT OR IGNORE INTO QuizResponse (IdParticipation, IdQuestion, ShownAt)
             VALUES (:idParticipation, :idQuestion, :now)'
        );
        $stmt->execute($keys + ['now' => $now]);

        $stmt = $this->pdo->prepare(
            'SELECT IdParticipation, IdQuestion, ShownAt, AnswerIds, IsClosed FROM QuizResponse
             WHERE IdParticipation = :idParticipation AND IdQuestion = :idQuestion'
        );
        $stmt->execute($keys);
        $row = $stmt->fetch(PDO::FETCH_OBJ);

        return is_object($row)
            ? ResponseRow::fromStdClass($row)
            : Application::unreachable('The quiz response has just been inserted');
    }

    /**
     * @param list<int> $answerIds
     */
    public function saveAnswer(int $idParticipation, int $idQuestion, array $answerIds): void
    {
        $this->set(
            'QuizResponse',
            ['AnswerIds' => implode(',', $answerIds)],
            ['IdParticipation' => $idParticipation, 'IdQuestion' => $idQuestion]
        );
    }

    public function close(int $idParticipation, int $idQuestion): void
    {
        $this->set(
            'QuizResponse',
            ['IsClosed' => 1],
            ['IdParticipation' => $idParticipation, 'IdQuestion' => $idQuestion]
        );
    }

    /**
     * @return array<int, array<int, ResponseRow>> Responses by participation id, then by question id
     */
    public function getResponses(int $idQuiz): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT r.IdParticipation, r.IdQuestion, r.ShownAt, r.AnswerIds, r.IsClosed
             FROM QuizResponse r
             JOIN QuizParticipation p ON p.Id = r.IdParticipation
             WHERE p.IdQuiz = :idQuiz'
        );
        $stmt->execute(['idQuiz' => $idQuiz]);

        $responses = [];
        foreach ($this->fetchObjects($stmt) as $row) {
            $response = ResponseRow::fromStdClass($row);
            $responses[$response->idParticipation][$response->idQuestion] = $response;
        }

        return $responses;
    }

    /**
     * @return int Number of participants who have not yet answered the question, or -1 when nobody is registered
     */
    public function countPending(int $idQuiz, int $idQuestion): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) AS Registered, COUNT(*) - COUNT(r.IdParticipation) AS Pending
             FROM QuizParticipation p
             LEFT JOIN QuizResponse r
                 ON r.IdParticipation = p.Id AND r.IdQuestion = :idQuestion AND r.IsClosed = 1
             WHERE p.IdQuiz = :idQuiz'
        );
        $stmt->execute(['idQuestion' => $idQuestion, 'idQuiz' => $idQuiz]);
        $row = $stmt->fetch(PDO::FETCH_NUM);

        return is_array($row) && To::int($row[0]) > 0 ? To::int($row[1]) : -1;
    }
}
