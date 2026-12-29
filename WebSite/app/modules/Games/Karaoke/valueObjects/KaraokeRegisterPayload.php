<?php

declare(strict_types=1);

namespace app\modules\Games\Karaoke\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class KaraokeRegisterPayload implements JsonPayload
{
    public function __construct(
        public int $serverTime,
        public bool $isHost,
        public int $clientsCount,
    ) {
    }
}
