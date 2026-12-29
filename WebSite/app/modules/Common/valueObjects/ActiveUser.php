<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

/** A recently seen member, as shown in the active users bar of the chat. */
final readonly class ActiveUser implements JsonPayload
{
    public function __construct(
        public int $personId,
        public string $displayName,
        public string $timeAgo,
        public int $minutesAgo,
        public string $formattedDate,
        public string $useGravatar,
        public string $userImg,
        public string $os,
        public string $browser,
    ) {
    }
}
