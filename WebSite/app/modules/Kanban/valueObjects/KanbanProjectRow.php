<?php

declare(strict_types=1);

namespace app\modules\Kanban\valueObjects;

use app\helpers\To;
use app\modules\Common\valueObjects\JsonPayload;

final readonly class KanbanProjectRow implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $title,
        public string $detail,
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        /** @var object{Id: int|string, Title: string|null, Detail: string|null} $row */
        return new self(
            id: To::int($row->Id),
            title: To::str($row->Title),
            detail: To::str($row->Detail),
        );
    }
}
