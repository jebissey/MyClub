<?php

declare(strict_types=1);

namespace app\modules\Webmaster\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

/**
 * Read by other MyClub installations (see VersionChecker): renaming the property breaks their update check.
 */
final readonly class LastVersionPayload implements JsonPayload
{
    public function __construct(
        public string $lastVersion,
    ) {
    }
}
