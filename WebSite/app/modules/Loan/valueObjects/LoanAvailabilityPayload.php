<?php

declare(strict_types=1);

namespace app\modules\Loan\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class LoanAvailabilityPayload implements JsonPayload
{
    public function __construct(
        public int $available,
    ) {
    }
}
