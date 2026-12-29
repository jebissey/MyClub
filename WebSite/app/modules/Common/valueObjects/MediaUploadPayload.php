<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class MediaUploadPayload implements JsonPayload
{
    /** @param list<UploadedMedia> $files */
    public function __construct(
        public array $files,
    ) {
    }
}
