<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\helpers\To;

final readonly class ResponseRow
{
    /**
     * @param list<int> $answerIds
     */
    public function __construct(
        public int $idParticipation,
        public int $idQuestion,
        public int $shownAt,
        public array $answerIds,
        public bool $isClosed,
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        $data = get_object_vars($row);
        $ids = To::str($data['AnswerIds'] ?? null);

        return new self(
            idParticipation: To::int($data['IdParticipation'] ?? null),
            idQuestion: To::int($data['IdQuestion'] ?? null),
            shownAt: To::int($data['ShownAt'] ?? null),
            answerIds: $ids === '' ? [] : array_map(intval(...), explode(',', $ids)),
            isClosed: To::int($data['IsClosed'] ?? null) === 1,
        );
    }
}
