<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

/** Where the participant stands on the current question: remaining time and possible moves. */
final readonly class QuestionStatus
{
    public function __construct(
        public int $quizRemaining,
        public ?int $questionRemaining,
        public bool $canPrevious,
        public bool $isLast,
        public bool $answered,
        public bool $live,
    ) {
    }
}
