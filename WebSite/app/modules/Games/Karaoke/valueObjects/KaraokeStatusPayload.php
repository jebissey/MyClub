<?php

declare(strict_types=1);

namespace app\modules\Games\Karaoke\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class KaraokeStatusPayload implements JsonPayload
{
    public function __construct(
        public int $serverTime,
        public bool $isHost,
        public int $clientsCount,
        public bool $hasActiveSession,
        public string $status,
        public ?string $countdownStart,
        public ?string $playStartTime,
    ) {
    }
}
