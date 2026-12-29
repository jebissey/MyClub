<?php

declare(strict_types=1);

namespace app\modules\VisitorInsights\valueObjects;

use stdClass;
use app\helpers\To;
use app\modules\Common\valueObjects\JsonPayload;

final readonly class HourlyTrafficRow implements JsonPayload
{
    /**
     * @param string $utcHour UTC hour, formatted "Y-m-d H"
     */
    public function __construct(
        public string $utcHour,
        public int $humans,
        public int $indexingBots,
        public int $securityProbes,
    ) {
    }

    public static function fromStdClass(stdClass $row): self
    {
        return new self(
            utcHour: To::str($row->utcHour ?? null),
            humans: To::int($row->humans ?? 0),
            indexingBots: To::int($row->indexingBots ?? 0),
            securityProbes: To::int($row->securityProbes ?? 0),
        );
    }
}
