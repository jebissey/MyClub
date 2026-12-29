<?php

declare(strict_types=1);

namespace app\modules\Games\Karaoke\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class KaraokeCountdownPayload implements JsonPayload
{
    public function __construct(
        public int $serverTime,
        public ?string $countdownStart,
        public ?string $playStartTime,
    ) {
    }
}
