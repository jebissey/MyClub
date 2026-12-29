<?php

declare(strict_types=1);

namespace app\modules\Loan\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class LoanItemsPayload implements JsonPayload
{
    /** @param list<LoanItemRow> $items */
    public function __construct(
        public array $items,
    ) {
    }
}
