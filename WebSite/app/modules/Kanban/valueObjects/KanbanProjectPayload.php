<?php

declare(strict_types=1);

namespace app\modules\Kanban\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class KanbanProjectPayload implements JsonPayload
{
    public function __construct(
        public KanbanProjectRow $project,
    ) {
    }
}
