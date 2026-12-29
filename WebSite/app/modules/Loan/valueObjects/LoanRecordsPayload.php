<?php

declare(strict_types=1);

namespace app\modules\Loan\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class LoanRecordsPayload implements JsonPayload
{
    /** @param list<LoanRecordRow> $records */
    public function __construct(
        public array $records,
    ) {
    }
}
