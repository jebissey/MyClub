<?php

declare(strict_types=1);

namespace app\modules\HelloAsso\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class CheckoutPayload implements JsonPayload
{
    public function __construct(
        public string $redirectUrl,
    ) {
    }
}
