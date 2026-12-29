<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\helpers\To;
use app\modules\Common\valueObjects\JsonPayload;
use stdClass;

final readonly class NeedOptionRow implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $label,
        public string $name,
        public int $participantDependent,
    ) {
    }

    public static function fromStdClass(stdClass $row): self
    {
        return new self(
            id: To::int($row->Id),
            label: To::str($row->Label),
            name: To::str($row->Name),
            participantDependent: To::int($row->ParticipantDependent),
        );
    }
}
