<?php

declare(strict_types=1);

namespace app\modules\Event\viewModels;

use app\modules\Event\valueObjects\ParticipantSupplyRow;

final readonly class ParticipantSuppliesViewModel
{
    /** @param list<ParticipantSupplyRow> $participantSupplies */
    public function __construct(
        public array $participantSupplies,
        public bool $isRegistered,
    ) {
    }
}
