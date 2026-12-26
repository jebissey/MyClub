<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

/**
 * A question with its answers. Ids are 0 for a question not saved yet.
 */
final readonly class QuestionData
{
    /**
     * @param int $duration Seconds, 0 for no limit
     * @param list<AnswerData> $answers
     */
    public function __construct(
        public int $id,
        public string $label,
        public int $duration,
        public array $answers,
    ) {
    }

    /**
     * @return list<int>
     */
    public function correctIds(): array
    {
        $ids = [];
        foreach ($this->answers as $answer) {
            if ($answer->isCorrect) {
                $ids[] = $answer->id;
            }
        }

        return $ids;
    }

    /**
     * @param list<int> $ids
     * @return list<int> Only the ids which are answers of this question
     */
    public function keepOwnIds(array $ids): array
    {
        $own = array_map(static fn(AnswerData $answer): int => $answer->id, $this->answers);

        return array_values(array_intersect($own, $ids));
    }
}
