<?php

declare(strict_types=1);

namespace app\modules\Kanban\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class KanbanCardsPayload implements JsonPayload
{
    /** @param list<KanbanProjectCardRow> $cards */
    public function __construct(
        public array $cards,
    ) {
    }
}
