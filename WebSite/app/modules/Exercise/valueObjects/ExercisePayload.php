<?php

declare(strict_types=1);

namespace app\modules\Exercise\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class ExercisePayload implements JsonPayload
{
    /** @param array<mixed> $exercises decoded content of the Exercise table */
    public function __construct(
        public array $exercises,
        public string $title,
    ) {
    }
}
