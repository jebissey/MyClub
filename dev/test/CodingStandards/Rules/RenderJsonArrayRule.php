<?php

declare(strict_types=1);

namespace test\CodingStandards\Rules;

use PhpToken;
use test\CodingStandards\SourcePaths;
use test\CodingStandards\ValueObjects\ClassInfo;

/**
 * Reports APIs passing an array to renderJson*(): PHPStan cannot check the keys of an array
 * against what the JavaScript reads. Use renderJsonPayload() instead.
 *
 * Accepted first arguments: none or an empty array.
 * BASELINE holds the legacy calls per file: only lower these numbers, never raise them.
 */
final readonly class RenderJsonArrayRule implements RuleInterface
{
    private const METHODS = ['renderJson', 'renderJsonOk', 'renderJsonCreated', 'renderJsonUnlogged'];

    private const BASELINE = [
        'apis/ArticleApi.php' => 2,
        'apis/CarouselApi.php' => 3,
        'apis/ChatApi.php' => 1,
        'apis/CommunicationApi.php' => 5,
        'apis/EmailTemplateApi.php' => 1,
        'apis/EventApi.php' => 3,
        'apis/EventAttributeApi.php' => 3,
        'apis/EventAvailabilitiesApi.php' => 1,
        'apis/EventNeedApi.php' => 1,
        'apis/EventNeedTypeApi.php' => 2,
        'apis/EventSupplyApi.php' => 1,
        'apis/GroupApi.php' => 1,
        'apis/HelloAssoApi.php' => 1,
        'apis/ImportApi.php' => 2,
        'apis/KanbanApi.php' => 9,
        'apis/KaraokeApi.php' => 7,
        'apis/LoanApi.php' => 3,
        'apis/MediaApi.php' => 7,
        'apis/MenuItemApi.php' => 1,
        'apis/MessageApi.php' => 4,
        'apis/QuizApi.php' => 1,
        'apis/TranslatorApi.php' => 1,
        'apis/VisitorInsightsApi.php' => 2,
        'apis/WebmasterApi.php' => 3,
    ];

    public function __construct(private SourcePaths $paths)
    {
    }

    public function label(): string
    {
        return 'renderJson*() called with data: use renderJsonPayload()';
    }

    /**
     * @param list<ClassInfo> $classes
     * @return list<string>
     */
    public function check(array $classes): array
    {
        $issues = [];

        foreach ($classes as $class) {
            if (!$this->paths->inSubpath($class, SourcePaths::APIS) || $class->className === 'AbstractApi') {
                continue;
            }

            $file = $this->paths->rel($class);
            $lines = $this->arrayCallLines($class->sourceCode);
            $allowed = self::BASELINE[$file] ?? 0;

            if (count($lines) > $allowed) {
                $issues[] = sprintf(
                    '%s: %d call(s) with an array, %d tolerated (lines %s)',
                    $file,
                    count($lines),
                    $allowed,
                    implode(', ', $lines),
                );
            } elseif (count($lines) < $allowed) {
                $issues[] = sprintf('%s: lower its BASELINE from %d to %d', $file, $allowed, count($lines));
            }
        }

        return $issues;
    }

    /**
     * @return list<int> lines of the offending calls
     */
    private function arrayCallLines(string $source): array
    {
        $tokens = array_values(array_filter(
            PhpToken::tokenize($source),
            static fn(PhpToken $token): bool => !$token->isIgnorable(),
        ));
        $lines = [];

        foreach ($tokens as $i => $token) {
            if (!$token->is(T_OBJECT_OPERATOR) || !in_array($tokens[$i + 1]->text ?? '', self::METHODS, true)) {
                continue;
            }

            // Skip `->`, the method name and `(`
            $first = $i + 3;
            if (($tokens[$first + 1]->text ?? '') === ':') {
                $first += 2;
            }

            $argument = $tokens[$first] ?? null;
            if ($argument === null || $argument->text === ')') {
                continue;
            }
            if ($argument->text === '[' && ($tokens[$first + 1]->text ?? '') === ']') {
                continue;
            }

            $lines[] = $token->line;
        }

        return $lines;
    }
}
