<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class MediaOperationResult
{
    public function __construct(
        public bool $success,
        public ?string $message = null,
        public ?string $file = null,
        public ?int $line = null,
    ) {
    }
}
