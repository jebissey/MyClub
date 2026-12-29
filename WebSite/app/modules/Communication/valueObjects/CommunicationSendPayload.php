<?php

declare(strict_types=1);

namespace app\modules\Communication\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class CommunicationSendPayload implements JsonPayload
{
    public function __construct(
        public QuotaStats $quota,
        public string $toast,
        public bool $quotaHit = false,
    ) {
    }
}
