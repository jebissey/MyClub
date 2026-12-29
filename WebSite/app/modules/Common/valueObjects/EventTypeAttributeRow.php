<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

use stdClass;
use app\helpers\To;

final readonly class EventTypeAttributeRow implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $name,
        public string $detail,
        public string $color,
    ) {
    }

    public static function fromStdClass(stdClass $row): self
    {
        return new self(
            id: To::int($row->Id),
            name: To::str($row->Name),
            detail: To::str($row->Detail),
            color: To::str($row->Color),
        );
    }
}
