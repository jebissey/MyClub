<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class QuizQuestionState implements QuizState, JsonPayload
{
    public string $phase;

    /**
     * @param list<QuizAnswerOption> $answers
     * @param list<int> $selected
     */
    public function __construct(
        public int $questionId,
        public int $index,
        public int $total,
        public string $label,
        public array $answers,
        public array $selected,
        public int $quizRemaining,
        public ?int $questionRemaining,
        public bool $canPrevious,
        public bool $isLast,
        public bool $answered,
        public bool $live,
    ) {
        $this->phase = 'question';
    }
}
