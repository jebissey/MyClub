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
        public int $connectedVisitors,
        public int $anonymousVisitors,
        public int $indexingBots,
        public int $securityProbes,
    ) {
    }

    public static function fromStdClass(stdClass $row): self
    {
        return new self(
            utcHour: To::str($row->utcHour ?? null),
            connectedVisitors: To::int($row->connectedVisitors ?? 0),
            anonymousVisitors: To::int($row->anonymousVisitors ?? 0),
            indexingBots: To::int($row->indexingBots ?? 0),
            securityProbes: To::int($row->securityProbes ?? 0),
        );
    }
}
