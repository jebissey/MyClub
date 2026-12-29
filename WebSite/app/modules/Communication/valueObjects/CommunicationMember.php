<?php

declare(strict_types=1);

namespace app\modules\Communication\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class CommunicationMember implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
    ) {
    }
}
