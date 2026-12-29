<?php

declare(strict_types=1);

namespace app\modules\Kanban\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class KanbanCardTypesPayload implements JsonPayload
{
    /** @param list<KanbanCardTypeRow> $cardTypes */
    public function __construct(
        public array $cardTypes,
    ) {
    }
}
