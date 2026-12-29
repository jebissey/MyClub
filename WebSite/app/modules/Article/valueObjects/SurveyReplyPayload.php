<?php

declare(strict_types=1);

namespace app\modules\Article\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class SurveyReplyPayload implements JsonPayload
{
    public function __construct(
        public ReplyForm $survey,
    ) {
    }
}
