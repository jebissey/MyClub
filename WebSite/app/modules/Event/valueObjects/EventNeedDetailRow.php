<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\helpers\To;
use app\modules\Common\valueObjects\JsonPayload;
use stdClass;

final readonly class EventNeedDetailRow implements JsonPayload
{
    public function __construct(
        public int $idNeed,
        public string $label,
        public string $name,
        public int $participantDependent,
        public int $counter,
    ) {
    }

    public static function fromStdClass(stdClass $row): self
    {
        return new self(
            idNeed: To::int($row->IdNeed),
            label: To::str($row->Label),
            name: To::str($row->Name),
            participantDependent: To::int($row->ParticipantDependent),
            counter: To::int($row->Counter),
        );
    }
}
