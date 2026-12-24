<?php

declare(strict_types=1);

namespace app\modules\BreakingNews\valueObjects;

use app\helpers\To;

/**
 * Statistics of one breaking news for one individual.
 */
final readonly class BreakingNewsAudienceRow
{
    /**
     * @param int|null $idIndividual Null for the anonymous visitors, counted together
     */
    public function __construct(
        public int $idBreakingNews,
        public ?int $idIndividual,
        public string $name,
        public int $attemptCount,
        public int $displayCount,
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        $data = get_object_vars($row);

        return new self(
            idBreakingNews: To::int($data['IdBreakingNews'] ?? null),
            idIndividual: isset($data['IdIndividual']) ? To::int($data['IdIndividual']) : null,
            name: To::str($data['Name'] ?? null),
            attemptCount: To::int($data['AttemptCount'] ?? null),
            displayCount: To::int($data['DisplayCount'] ?? null),
        );
    }
}
