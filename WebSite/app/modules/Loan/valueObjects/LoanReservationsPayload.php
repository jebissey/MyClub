<?php

declare(strict_types=1);

namespace app\modules\Loan\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class LoanReservationsPayload implements JsonPayload
{
    /** @param list<LoanReservationRow> $reservations */
    public function __construct(
        public array $reservations,
    ) {
    }
}
