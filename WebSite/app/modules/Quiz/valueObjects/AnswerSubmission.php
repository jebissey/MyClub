<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\helpers\To;

/**
 * Boxes checked by a participant, and where to go next.
 */
final readonly class AnswerSubmission
{
    /**
     * @param list<int> $answerIds
     * @param 'stay'|'previous'|'next' $move
     */
    public function __construct(
        public int $idQuestion,
        public array $answerIds,
        public string $move,
    ) {
    }

    /**
     * @param array<string, mixed> $body
     * @return self|null Null when the move is unknown
     */
    public static function fromBody(array $body): ?self
    {
        $move = To::str($body['move'] ?? null);
        if (!in_array($move, ['stay', 'previous', 'next'], true)) {
            return null;
        }

        $answerIds = is_array($body['answerIds'] ?? null)
            ? array_values(array_map(static fn(mixed $value): int => To::int($value), $body['answerIds']))
            : [];

        return new self(To::int($body['questionId'] ?? null), $answerIds, $move);
    }
}
