<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\helpers\To;

final readonly class ParticipationRow
{
    public function __construct(
        public int $id,
        public string $name,
        public int $startedAt,
        public ?int $finishedAt,
        public int $currentQuestion,
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        $data = get_object_vars($row);

        return new self(
            id: To::int($data['Id'] ?? null),
            name: To::str($data['Name'] ?? null),
            startedAt: To::int($data['StartedAt'] ?? null),
            finishedAt: isset($data['FinishedAt']) ? To::int($data['FinishedAt']) : null,
            currentQuestion: To::int($data['CurrentQuestion'] ?? null),
        );
    }
}
