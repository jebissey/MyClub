<?php

declare(strict_types=1);

namespace app\modules\Article\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

/** An order or a survey as shown to the person replying to it. */
final readonly class ReplyForm implements JsonPayload
{
    /**
     * @param list<mixed> $options
     * @param array<mixed>|null $previousAnswers chosen options of a survey, or quantity per option of an order
     */
    public function __construct(
        public int $id,
        public string $question,
        public array $options,
        public ?array $previousAnswers,
    ) {
    }
}
