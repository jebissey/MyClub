<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use app\helpers\Application;
use app\helpers\To;
use app\modules\Quiz\valueObjects\AnswerData;
use app\modules\Quiz\valueObjects\QuestionData;
use app\modules\Quiz\valueObjects\QuizInput;
use app\modules\Quiz\valueObjects\QuizRow;

final class QuizDataHelper extends Data
{
    private const SELECT = <<<'SQL'
        SELECT q.Id, q.Title, q.Description, q.CreatedBy, q.Mode, q.Duration, q.IdGroup, q.OnlyForMembers,
               q.IsActive, q.RegistrationStart, q.RegistrationEnd, q.StartedAt, q.CurrentQuestion,
               q.QuestionStartedAt, q.FinishedAt,
               (SELECT COUNT(*) FROM QuizQuestion WHERE IdQuiz = q.Id) AS QuestionCount,
               (SELECT COUNT(*) FROM QuizParticipation WHERE IdQuiz = q.Id) AS ParticipantCount,
               TRIM(i.FirstName || ' ' || i.LastName) AS AuthorName,
               g.Name AS GroupName
        FROM Quiz q
        LEFT JOIN Individual i ON i.Id = q.CreatedBy
        LEFT JOIN "Group" g ON g.Id = q.IdGroup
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
     * @return list<QuizRow>
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->prepare(self::SELECT . ' ORDER BY q.Id DESC');
        $stmt->execute();

        return array_map(QuizRow::fromStdClass(...), $this->fetchObjects($stmt));
    }

    public function find(int $id): ?QuizRow
    {
        $stmt = $this->pdo->prepare(self::SELECT . ' WHERE q.Id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);

        return is_object($row) ? QuizRow::fromStdClass($row) : null;
    }

    /**
     * Active quizzes the visitor may play. A quiz restricted to a group is only visible to its members.
     *
     * @param int|null $memberId Null for a visitor
     * @return list<QuizRow>
     */
    public function getAvailableFor(?int $memberId): array
    {
        $stmt = $this->pdo->prepare(self::SELECT . <<<'SQL'

            WHERE q.IsActive = 1
              AND (
                  (q.IdGroup IS NULL AND (q.OnlyForMembers = 0 OR :isMember = 1))
                  OR q.IdGroup IN (SELECT IdGroup FROM MemberGroup WHERE IdMember = :memberId)
              )
            ORDER BY q.Id DESC
            SQL);
        $stmt->bindValue('isMember', $memberId === null ? 0 : 1, PDO::PARAM_INT);
        $stmt->bindValue('memberId', $memberId ?? 0, PDO::PARAM_INT);
        $stmt->execute();

        return array_map(QuizRow::fromStdClass(...), $this->fetchObjects($stmt));
    }

    /**
     * @return list<QuestionData>
     */
    public function getQuestions(int $idQuiz): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT a.Id, a.IdQuestion, a.Label, a.IsCorrect
             FROM QuizAnswer a
             JOIN QuizQuestion q ON q.Id = a.IdQuestion
             WHERE q.IdQuiz = :idQuiz
             ORDER BY a.Position'
        );
        $stmt->execute(['idQuiz' => $idQuiz]);

        $answers = [];
        foreach ($this->fetchObjects($stmt) as $row) {
            $data = get_object_vars($row);
            $answers[To::int($data['IdQuestion'] ?? null)][] = new AnswerData(
                To::int($data['Id'] ?? null),
                To::str($data['Label'] ?? null),
                To::int($data['IsCorrect'] ?? null) === 1
            );
        }

        $stmt = $this->pdo->prepare(
            'SELECT Id, Label, Duration FROM QuizQuestion WHERE IdQuiz = :idQuiz ORDER BY Position'
        );
        $stmt->execute(['idQuiz' => $idQuiz]);

        $questions = [];
        foreach ($this->fetchObjects($stmt) as $row) {
            $data = get_object_vars($row);
            $id = To::int($data['Id'] ?? null);
            $questions[] = new QuestionData(
                $id,
                To::str($data['Label'] ?? null),
                To::int($data['Duration'] ?? null),
                $answers[$id] ?? []
            );
        }

        return $questions;
    }

    public function create(QuizInput $input, int $createdBy): void
    {
        $this->transaction(function () use ($input, $createdBy): void {
            $id = $this->set('Quiz', $this->toColumns($input) + ['CreatedBy' => $createdBy]);
            $this->insertQuestions(To::int($id), $input->questions);
        });
    }

    /**
     * Questions are replaced only when the input holds some.
     */
    public function update(int $id, QuizInput $input): void
    {
        $this->transaction(function () use ($id, $input): void {
            $this->set('Quiz', $this->toColumns($input), ['Id' => $id]);
            if ($input->questions !== []) {
                $this->removeQuestions($id);
                $this->insertQuestions($id, $input->questions);
            }
        });
    }

    /** Closes the registrations of a live quiz and shows the first question. */
    public function startLive(int $id, int $now): void
    {
        $this->transaction(function () use ($id, $now): void {
            $stmt = $this->pdo->prepare(
                'UPDATE Quiz SET StartedAt = :startedAt, CurrentQuestion = 0, QuestionStartedAt = :shownAt
                 WHERE Id = :id AND StartedAt IS NULL'
            );
            $stmt->execute(['startedAt' => $now, 'shownAt' => $now, 'id' => $id]);
            if ($stmt->rowCount() === 1) {
                // Playing time is counted from the launch, not from the registration
                $this->set('QuizParticipation', ['StartedAt' => $now], ['IdQuiz' => $id]);
            }
        });
    }

    /** Does nothing when another request has already left the question $from. */
    public function advanceLive(int $id, int $from, int $now): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE Quiz SET CurrentQuestion = CurrentQuestion + 1, QuestionStartedAt = :now
             WHERE Id = :id AND CurrentQuestion = :from AND FinishedAt IS NULL'
        );
        $stmt->execute(['now' => $now, 'id' => $id, 'from' => $from]);
    }

    public function finishLive(int $id, int $now): void
    {
        $stmt = $this->pdo->prepare('UPDATE Quiz SET FinishedAt = :now WHERE Id = :id AND FinishedAt IS NULL');
        $stmt->execute(['now' => $now, 'id' => $id]);
    }

    /** Removes every participation so that the quiz can be played, and edited, again. */
    public function resetResults(int $id): void
    {
        $this->transaction(function () use ($id): void {
            $this->removeResults($id);
            $stmt = $this->pdo->prepare(
                'UPDATE Quiz SET StartedAt = NULL, CurrentQuestion = 0, QuestionStartedAt = NULL, FinishedAt = NULL
                 WHERE Id = :id'
            );
            $stmt->execute(['id' => $id]);
        });
    }

    public function remove(int $id): void
    {
        // Foreign keys are not relied upon: the children are removed explicitly
        $this->transaction(function () use ($id): void {
            $this->removeResults($id);
            $this->removeQuestions($id);
            $this->delete('Quiz', ['Id' => $id]);
        });
    }

    private function removeResults(int $idQuiz): void
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM QuizResponse
             WHERE IdParticipation IN (SELECT Id FROM QuizParticipation WHERE IdQuiz = :idQuiz)'
        );
        $stmt->execute(['idQuiz' => $idQuiz]);
        $this->delete('QuizParticipation', ['IdQuiz' => $idQuiz]);
    }

    private function removeQuestions(int $idQuiz): void
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM QuizAnswer WHERE IdQuestion IN (SELECT Id FROM QuizQuestion WHERE IdQuiz = :idQuiz)'
        );
        $stmt->execute(['idQuiz' => $idQuiz]);
        $this->delete('QuizQuestion', ['IdQuiz' => $idQuiz]);
    }

    /**
     * @param list<QuestionData> $questions
     */
    private function insertQuestions(int $idQuiz, array $questions): void
    {
        foreach ($questions as $position => $question) {
            $idQuestion = $this->set('QuizQuestion', [
                'IdQuiz'   => $idQuiz,
                'Position' => $position,
                'Label'    => $question->label,
                'Duration' => $question->duration,
            ]);
            foreach ($question->answers as $answerPosition => $answer) {
                $this->set('QuizAnswer', [
                    'IdQuestion' => To::int($idQuestion),
                    'Position'   => $answerPosition,
                    'Label'      => $answer->label,
                    'IsCorrect'  => $answer->isCorrect ? 1 : 0,
                ]);
            }
        }
    }

    /**
     * @return array<string, int|string|null>
     */
    private function toColumns(QuizInput $input): array
    {
        return [
            'Title'             => $input->title,
            'Description'       => $input->description,
            'Mode'              => $input->mode->value,
            'Duration'          => $input->duration,
            'IdGroup'           => $input->idGroup,
            'OnlyForMembers'    => $input->onlyForMembers ? 1 : 0,
            'IsActive'          => $input->isActive ? 1 : 0,
            'RegistrationStart' => $input->registrationStart,
            'RegistrationEnd'   => $input->registrationEnd,
        ];
    }
}
