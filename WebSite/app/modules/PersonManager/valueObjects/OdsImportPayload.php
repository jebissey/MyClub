<?php

declare(strict_types=1);

namespace app\modules\PersonManager\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class OdsImportPayload implements JsonPayload
{
    /** @param list<string> $messages */
    public function __construct(
        public int $created,
        public int $updated,
        public int $deactivated,
        public int $reactivated,
        public int $errors,
        public array $messages,
    ) {
    }
}
