<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

/** What a participant sees. The `phase` property tells the JavaScript which state it received. */
interface QuizState extends JsonPayload
{
}
