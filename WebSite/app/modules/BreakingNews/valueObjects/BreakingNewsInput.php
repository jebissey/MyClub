<?php

declare(strict_types=1);

namespace app\modules\BreakingNews\valueObjects;

use DateTimeImmutable;
use app\enums\BreakingNewsDurationUnit;
use app\helpers\To;

/**
 * Validated content of the breaking news form. The duration is stored in seconds.
 */
final readonly class BreakingNewsInput
{
    private const MAX_DURATION = 100000;
    private const MAX_PROBABILITY = 1000;
    private const MAX_DISPLAYS = 1000;
    private const MAX_DISPLAY_SECONDS = 120;
    private const DEFAULT_DISPLAY_SECONDS = 60;

    public function __construct(
        public string $title,
        public string $content,
        public string $startTime,
        public int $duration,
        public ?int $idGroup,
        public bool $onlyForMembers,
        public int $probability,
        public int $maxDisplays,
        public int $displaySeconds,
    ) {
    }

    /**
     * @param array<string, mixed> $form
     * @return self|null Null when the submitted data is invalid
     */
    public static function fromForm(array $form): ?self
    {
        $title = trim(To::str($form['title'] ?? null));
        $content = trim(To::str($form['content'] ?? null));
        $start = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i',
            To::str($form['startDate'] ?? null) . ' ' . To::str($form['startTime'] ?? null)
        );
        $unit = BreakingNewsDurationUnit::tryFrom(To::str($form['durationUnit'] ?? null));
        $duration = self::intInRange($form['duration'] ?? null, self::MAX_DURATION);
        $probability = self::intInRange($form['probability'] ?? null, self::MAX_PROBABILITY);
        $maxDisplays = self::intInRange($form['maxDisplays'] ?? null, self::MAX_DISPLAYS);
        $displaySeconds = self::intInRange(
            $form['displaySeconds'] ?? self::DEFAULT_DISPLAY_SECONDS,
            self::MAX_DISPLAY_SECONDS
        );

        if (
            $title === '' || $content === '' || $start === false || $unit === null
            || $duration === null || $probability === null || $maxDisplays === null
            || $displaySeconds === null
        ) {
            return null;
        }

        $idGroup = To::str($form['idGroup'] ?? null);

        return new self(
            title: $title,
            content: $content,
            startTime: $start->format('Y-m-d H:i:s'),
            duration: $unit->toSeconds($duration),
            idGroup: $idGroup === '' ? null : To::int($idGroup),
            onlyForMembers: ($form['membersOnly'] ?? null) !== null,
            probability: $probability,
            maxDisplays: $maxDisplays,
            displaySeconds: $displaySeconds,
        );
    }

    private static function intInRange(mixed $value, int $max): ?int
    {
        $result = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $max]]);

        return $result === false ? null : $result;
    }
}
