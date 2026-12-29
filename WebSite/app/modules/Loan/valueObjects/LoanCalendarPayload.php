<?php

declare(strict_types=1);

namespace app\modules\Loan\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class LoanCalendarPayload implements JsonPayload
{
    /** @param list<LoanCalendarEvent> $events */
    public function __construct(
        public array $events,
    ) {
    }
}
