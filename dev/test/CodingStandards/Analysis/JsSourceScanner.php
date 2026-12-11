<?php

declare(strict_types=1);

namespace test\CodingStandards\Analysis;

/**
 * Light-weight JavaScript scanner: enough to follow the properties read on
 * a variable inside a block, without a real parser.
 *
 * Known limits: regex literals containing quotes and variable shadowing
 * inside a contract block are not handled.
 */
final readonly class JsSourceScanner
{
    private const CONTRACT_PATTERN = '~(?://|\*)\s*@phpContract\s+([\w$]+(?:\s*,\s*[\w$]+)*)\s*:\s*([\w\\\\]+)~';

    /**
     * Blanks comments and string contents with spaces (offsets and line
     * breaks are preserved). Expressions inside ${...} stay visible.
     */
    public function mask(string $source): string
    {
        $out = $source;
        $length = strlen($source);
        $mode = 'code';
        $depth = 0;
        /** @var list<int> $templateDepths brace depth at which each open "${" returns to its template */
        $templateDepths = [];

        for ($i = 0; $i < $length; $i++) {
            $char = $source[$i];
            $next = $source[$i + 1] ?? '';

            switch ($mode) {
                case 'code':
                    if ($char === '/' && $next === '/') {
                        $mode = 'line';
                        $out[$i] = ' ';
                    } elseif ($char === '/' && $next === '*') {
                        $mode = 'block';
                        $out[$i] = ' ';
                    } elseif ($char === "'") {
                        $mode = 'single';
                    } elseif ($char === '"') {
                        $mode = 'double';
                    } elseif ($char === '`') {
                        $mode = 'template';
                    } elseif ($char === '{') {
                        $depth++;
                    } elseif ($char === '}') {
                        $depth--;
                        if ($templateDepths !== [] && end($templateDepths) === $depth) {
                            array_pop($templateDepths);
                            $mode = 'template';
                        }
                    }
                    break;

                case 'line':
                    if ($char === "\n") {
                        $mode = 'code';
                    } else {
                        $out[$i] = ' ';
                    }
                    break;

                case 'block':
                    if ($char === '*' && $next === '/') {
                        $out[$i] = ' ';
                        $out[$i + 1] = ' ';
                        $i++;
                        $mode = 'code';
                    } elseif ($char !== "\n") {
                        $out[$i] = ' ';
                    }
                    break;

                case 'single':
                case 'double':
                    $quote = $mode === 'single' ? "'" : '"';
                    if ($char === '\\') {
                        $out[$i] = ' ';
                        if ($next !== '' && $next !== "\n") {
                            $out[$i + 1] = ' ';
                        }
                        $i++;
                    } elseif ($char === $quote || $char === "\n") {
                        $mode = 'code';
                    } else {
                        $out[$i] = ' ';
                    }
                    break;

                case 'template':
                    if ($char === '\\') {
                        $out[$i] = ' ';
                        if ($next !== '' && $next !== "\n") {
                            $out[$i + 1] = ' ';
                        }
                        $i++;
                    } elseif ($char === '`') {
                        $mode = 'code';
                    } elseif ($char === '$' && $next === '{') {
                        // Keep the "{" so that braces stay balanced for the block search.
                        $out[$i] = ' ';
                        $i++;
                        $templateDepths[] = $depth;
                        $depth++;
                        $mode = 'code';
                    } elseif ($char !== "\n") {
                        $out[$i] = ' ';
                    }
                    break;
            }
        }

        return $out;
    }

    /**
     * Finds "// @phpContract card, row: ClassName" comments and the block
     * ({...}) that follows each of them.
     *
     * @return list<array{variables: list<string>, class: string, line: int, start: int, end: int|null}>
     */
    public function contracts(string $source, string $masked): array
    {
        if (preg_match_all(self::CONTRACT_PATTERN, $source, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE) === false) {
            return [];
        }

        $contracts = [];
        foreach ($matches as $match) {
            $offset = $match[0][1];
            // Ignore text that only looks like a contract inside a string literal.
            if (trim(substr($masked, $offset, strlen($match[0][0]))) !== '') {
                continue;
            }

            $after = $offset + strlen($match[0][0]);
            $open = strpos($masked, '{', $after);

            $contracts[] = [
                'variables' => array_map('trim', explode(',', $match[1][0])),
                'class' => $match[2][0],
                'line' => $this->lineOf($source, $offset),
                'start' => $open === false ? $after : $open,
                'end' => $open === false ? null : $this->closingBrace($masked, $open),
            ];
        }

        return $contracts;
    }

    /**
     * Properties read on the given variables between two offsets:
     * variable.prop, variable?.prop, variable['prop'] and const {prop} = variable.
     *
     * @param list<string> $variables
     * @return list<array{variable: string, property: string, line: int}>
     */
    public function propertyAccesses(string $source, string $masked, array $variables, int $start, int $end): array
    {
        $alternation = implode('|', array_map(static fn (string $v): string => preg_quote($v, '~'), $variables));
        $scope = substr($masked, $start, $end - $start);
        $accesses = [];

        $dot = '~(?<![\w$.])(' . $alternation . ')\s*(?:\?\.|\.)\s*([A-Za-z_$][\w$]*)~';
        if (preg_match_all($dot, $scope, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE) !== false) {
            foreach ($matches as $match) {
                $accesses[] = $this->access($source, $match[1][0], $match[2][0], $start + $match[0][1]);
            }
        }

        // The string content is blanked in $masked, so it is read back from $source.
        $bracket = '~(?<![\w$.])(' . $alternation . ')\s*(?:\?\.)?\s*\[\s*([\'"])( *)\2~';
        if (preg_match_all($bracket, $scope, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE) !== false) {
            foreach ($matches as $match) {
                $position = $start + $match[3][1];
                $accesses[] = $this->access($source, $match[1][0], substr($source, $position, strlen($match[3][0])), $position);
            }
        }

        $destructuring = '~\{([^{}]*)\}\s*=\s*(' . $alternation . ')\b(?![\w$])~';
        if (preg_match_all($destructuring, $scope, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE) !== false) {
            foreach ($matches as $match) {
                foreach ($this->destructuredKeys($match[1][0]) as $key) {
                    $accesses[] = $this->access($source, $match[2][0], $key, $start + $match[0][1]);
                }
            }
        }

        return $accesses;
    }

    /**
     * @return array{variable: string, property: string, line: int}
     */
    private function access(string $source, string $variable, string $property, int $offset): array
    {
        return ['variable' => $variable, 'property' => $property, 'line' => $this->lineOf($source, $offset)];
    }

    /**
     * @return list<string>
     */
    private function destructuredKeys(string $pattern): array
    {
        $keys = [];
        foreach (explode(',', $pattern) as $part) {
            if (preg_match('~^\s*(?:\.\.\.)?([A-Za-z_$][\w$]*)~', $part, $match) === 1) {
                $keys[] = $match[1];
            }
        }

        return $keys;
    }

    private function closingBrace(string $masked, int $open): ?int
    {
        $depth = 0;
        $length = strlen($masked);

        for ($i = $open; $i < $length; $i++) {
            if ($masked[$i] === '{') {
                $depth++;
            } elseif ($masked[$i] === '}' && --$depth === 0) {
                return $i;
            }
        }

        return null;
    }

    private function lineOf(string $source, int $offset): int
    {
        return substr_count($source, "\n", 0, $offset) + 1;
    }
}
