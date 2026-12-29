<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

/** A proposed answer, without telling whether it is correct. */
final readonly class QuizAnswerOption implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $label,
    ) {
    }
}
