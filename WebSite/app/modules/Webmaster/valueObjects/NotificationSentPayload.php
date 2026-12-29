<?php

declare(strict_types=1);

namespace app\modules\Webmaster\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class NotificationSentPayload implements JsonPayload
{
    public function __construct(
        public int $sent,
    ) {
    }
}
