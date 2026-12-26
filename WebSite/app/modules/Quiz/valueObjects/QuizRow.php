<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\enums\QuizMode;
use app\helpers\To;

final readonly class QuizRow
{
    public function __construct(
        public int $id,
        public string $title,
        public string $description,
        public int $createdBy,
        public QuizMode $mode,
        public int $duration,
        public ?int $idGroup,
        public bool $onlyForMembers,
        public bool $isActive,
        public ?string $registrationStart,
        public ?string $registrationEnd,
        public ?int $startedAt,
        public int $currentQuestion,
        public int $questionStartedAt,
        public ?int $finishedAt,
        public int $questionCount,
        public int $participantCount,
        public string $authorName,
        public string $groupName,
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        $data = get_object_vars($row);

        return new self(
            id: To::int($data['Id'] ?? null),
            title: To::str($data['Title'] ?? null),
            description: To::str($data['Description'] ?? null),
            createdBy: To::int($data['CreatedBy'] ?? null),
            mode: QuizMode::from(To::str($data['Mode'] ?? null)),
            duration: To::int($data['Duration'] ?? null),
            idGroup: isset($data['IdGroup']) ? To::int($data['IdGroup']) : null,
            onlyForMembers: To::int($data['OnlyForMembers'] ?? null) === 1,
            isActive: To::int($data['IsActive'] ?? null) === 1,
            registrationStart: isset($data['RegistrationStart']) ? To::str($data['RegistrationStart']) : null,
            registrationEnd: isset($data['RegistrationEnd']) ? To::str($data['RegistrationEnd']) : null,
            startedAt: isset($data['StartedAt']) ? To::int($data['StartedAt']) : null,
            currentQuestion: To::int($data['CurrentQuestion'] ?? null),
            questionStartedAt: To::int($data['QuestionStartedAt'] ?? null),
            finishedAt: isset($data['FinishedAt']) ? To::int($data['FinishedAt']) : null,
            questionCount: To::int($data['QuestionCount'] ?? null),
            participantCount: To::int($data['ParticipantCount'] ?? null),
            authorName: To::str($data['AuthorName'] ?? null),
            groupName: To::str($data['GroupName'] ?? null),
        );
    }

    /** Questions are locked as soon as somebody has played; registering for a live game is not playing. */
    public function isLocked(): bool
    {
        return $this->mode === QuizMode::Live ? $this->startedAt !== null : $this->participantCount > 0;
    }

    /** Total duration in minutes, as typed in the form. */
    public function durationMinutes(): int
    {
        return intdiv($this->duration, 60);
    }

    /**
     * @param string $now Local date, 'Y-m-d H:i:s'
     */
    public function isRegistrationOpen(string $now): bool
    {
        return $this->startedAt === null
            && $this->registrationStart !== null && $now >= $this->registrationStart
            && $this->registrationEnd !== null && $now <= $this->registrationEnd;
    }
}
