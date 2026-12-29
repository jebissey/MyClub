<?php

declare(strict_types=1);

namespace app\modules\Kanban\valueObjects;

use app\helpers\To;
use app\modules\Common\valueObjects\JsonPayload;

final readonly class KanbanHistoryRow implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $status,
        public string $remark,
        public string $lastUpdate,
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        /** @var object{Id: int|string, Status: string|null, Remark: string|null, LastUpdate: string|null} $row */
        return new self(
            id: To::int($row->Id),
            status: To::str($row->Status),
            remark: To::str($row->Remark),
            lastUpdate: To::str($row->LastUpdate),
        );
    }
}
