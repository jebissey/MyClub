<?php

declare(strict_types=1);

namespace app\modules\Communication\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

/** Emails sent against the SMTP limits. A null limit means unlimited. */
final readonly class QuotaStats implements JsonPayload
{
    public function __construct(
        public int $dailySent,
        public ?int $dailyLimit,
        public ?int $dailyRemaining,
        public int $monthlySent,
        public ?int $monthlyLimit,
        public ?int $monthlyRemaining,
    ) {
    }
}
