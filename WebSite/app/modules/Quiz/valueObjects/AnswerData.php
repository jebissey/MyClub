<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

final readonly class AnswerData
{
    public function __construct(
        public int $id,
        public string $label,
        public bool $isCorrect,
    ) {
    }
}
