<?php

declare(strict_types=1);

namespace test\CodingStandards\Rules;

use test\CodingStandards\Analysis\JsonShapeAnalyzer;
use test\CodingStandards\Analysis\JsSourceScanner;
use test\CodingStandards\SourcePaths;
use test\CodingStandards\ValueObjects\ClassInfo;

/**
 * Checks the properties read by the JavaScript code against the JSON shape of
 * the PHP value objects it receives.
 *
 * A JS block declares what a variable holds with a contract comment placed
 * just before the block (function, method or arrow function body):
 *
 *     // @phpContract card: KanbanProjectCardRow
 *     createCardElement(card) { ... card.currentStatus ... }
 *
 * The class may be qualified with its module (Kanban\KanbanProjectCardRow)
 * when two modules own a class with the same name.
 */
final readonly class JsJsonContractRule implements RuleInterface
{
    private const OBJECT_PROTOTYPE = [
        'constructor', 'hasOwnProperty', 'isPrototypeOf', 'propertyIsEnumerable',
        'toLocaleString', 'toString', 'valueOf', 'toJSON', '__proto__',
    ];

    public function __construct(
        private SourcePaths $paths,
        private JsSourceScanner $scanner,
        private JsonShapeAnalyzer $shapes,
    ) {
    }

    public function label(): string
    {
        return 'JS code reading properties that the PHP JSON contract does not expose';
    }

    /**
     * @param list<ClassInfo> $classes
     * @return list<string>
     */
    public function check(array $classes): array
    {
        $index = $this->indexByName($classes);
        $issues = [];

        foreach ($this->paths->jsFiles() as $file) {
            $source = file_get_contents($file);
            if ($source === false || !str_contains($source, '@phpContract')) {
                continue;
            }

            $relative = $this->paths->relFile($file);
            $masked = $this->scanner->mask($source);

            foreach ($this->scanner->contracts($source, $masked) as $contract) {
                $where = "{$relative}:{$contract['line']}";

                if ($contract['end'] === null) {
                    $issues[] = "{$where}: @phpContract is not followed by a block to check";
                    continue;
                }

                $candidates = $index[$contract['class']] ?? [];
                if ($candidates === []) {
                    $issues[] = "{$where}: @phpContract refers to unknown class {$contract['class']}";
                    continue;
                }
                if (count($candidates) > 1) {
                    $issues[] = "{$where}: {$contract['class']} is ambiguous, qualify it with its module (Module\\Class)";
                    continue;
                }

                $keys = $this->shapes->keys($candidates[0]);
                $seen = [];

                $accesses = $this->scanner->propertyAccesses(
                    $source,
                    $masked,
                    $contract['variables'],
                    $contract['start'],
                    $contract['end'],
                );

                foreach ($accesses as $access) {
                    $property = $access['property'];
                    $id = "{$access['line']}:{$access['variable']}.{$property}";

                    if (isset($seen[$id])
                        || in_array($property, $keys, true)
                        || in_array($property, self::OBJECT_PROTOTYPE, true)
                    ) {
                        continue;
                    }
                    $seen[$id] = true;

                    $issues[] = sprintf(
                        '%s:%d: %s.%s is not exposed by %s (known: %s)',
                        $relative,
                        $access['line'],
                        $access['variable'],
                        $property,
                        $contract['class'],
                        implode(', ', $keys),
                    );
                }
            }
        }

        return $issues;
    }

    /**
     * Classes that can be targeted by a contract, by short name and by Module\Name.
     *
     * @param list<ClassInfo> $classes
     * @return array<string, list<ClassInfo>>
     */
    private function indexByName(array $classes): array
    {
        $index = [];

        foreach ($classes as $class) {
            $relative = $this->paths->rel($class);
            if (preg_match('#^modules/([\w/]+)/valueObjects/#', $relative, $match) !== 1) {
                continue;
            }

            $index[$class->className][] = $class;
            $index["{$match[1]}\\{$class->className}"][] = $class;
        }

        return $index;
    }
}
