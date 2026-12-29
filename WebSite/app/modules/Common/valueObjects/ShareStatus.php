<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class ShareStatus implements JsonPayload
{
    public function __construct(
        public bool $shared,
        public ?int $idGroup = null,
        public ?bool $membersOnly = null,
        public ?string $link = null,
    ) {
    }
}
