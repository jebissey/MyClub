<?php

declare(strict_types=1);

namespace app\modules\BreakingNews\valueObjects;

use DateTimeImmutable;
use app\enums\BreakingNewsDurationUnit;
use app\helpers\To;

final readonly class BreakingNewsRow
{
    public function __construct(
        public int $id,
        public string $title,
        public string $content,
        public int $createdBy,
        public string $startTime,
        public int $duration,
        public ?int $idGroup,
        public bool $onlyForMembers,
        public int $probability,
        public int $maxDisplays,
        public int $displaySeconds,
        public int $attemptCount,
        public int $displayCount,
        public string $authorName = '',
        public string $groupName = '',
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        $data = get_object_vars($row);

        return new self(
            id: To::int($data['Id'] ?? null),
            title: To::str($data['Title'] ?? null),
            content: To::str($data['Content'] ?? null),
            createdBy: To::int($data['CreatedBy'] ?? null),
            startTime: To::str($data['StartTime'] ?? null),
            duration: To::int($data['Duration'] ?? null),
            idGroup: isset($data['IdGroup']) ? To::int($data['IdGroup']) : null,
            onlyForMembers: To::int($data['OnlyForMembers'] ?? null) === 1,
            probability: To::int($data['Probability'] ?? null),
            maxDisplays: To::int($data['MaxDisplays'] ?? null),
            displaySeconds: To::int($data['DisplaySeconds'] ?? null),
            attemptCount: To::int($data['AttemptCount'] ?? null),
            displayCount: To::int($data['DisplayCount'] ?? null),
            authorName: To::str($data['AuthorName'] ?? null),
            groupName: To::str($data['GroupName'] ?? null),
        );
    }

    /** Unit used to show the duration. */
    public function durationUnit(): BreakingNewsDurationUnit
    {
        return BreakingNewsDurationUnit::fromSeconds($this->duration);
    }

    /** Duration expressed in durationUnit(). */
    public function durationValue(): int
    {
        return intdiv($this->duration, $this->durationUnit()->toSeconds(1));
    }

    public function endTime(): string
    {
        return (new DateTimeImmutable($this->startTime))
            ->modify('+' . $this->duration . ' seconds')
            ->format('Y-m-d H:i:s');
    }

    /**
     * @param string $now Local date, 'Y-m-d H:i:s'
     * @return 'scheduled'|'active'|'ended'
     */
    public function status(string $now): string
    {
        if ($now < $this->startTime) {
            return 'scheduled';
        }

        return $now < $this->endTime() ? 'active' : 'ended';
    }
}
