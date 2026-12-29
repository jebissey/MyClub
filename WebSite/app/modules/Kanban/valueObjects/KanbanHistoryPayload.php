<?php

declare(strict_types=1);

namespace app\modules\Kanban\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class KanbanHistoryPayload implements JsonPayload
{
    /** @param list<KanbanHistoryRow> $history */
    public function __construct(
        public array $history,
    ) {
    }
}
