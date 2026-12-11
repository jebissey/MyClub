<?php

declare(strict_types=1);

namespace test\CodingStandards\Analysis;

use test\CodingStandards\ValueObjects\ClassInfo;

/**
 * Computes the keys a PHP class exposes once encoded to JSON.
 */
final readonly class JsonShapeAnalyzer
{
    /**
     * @return list<string>
     */
    public function keys(ClassInfo $class): array
    {
        $body = $this->jsonSerializeBody($class->sourceCode);

        if ($body === null) {
            // json_encode() exposes the public properties of a plain object.
            return $this->publicProperties($class->sourceCode);
        }

        if (str_contains($body, 'get_object_vars($this)')) {
            return $this->publicProperties($class->sourceCode);
        }

        return $this->literalKeys($body);
    }

    /**
     * @return list<string>
     */
    private function publicProperties(string $source): array
    {
        $pattern = '~\bpublic\s+(?:readonly\s+)?[\w\\\\?|]+\s+\$(\w+)~';
        if (preg_match_all($pattern, $source, $matches) === false) {
            return [];
        }

        return array_values(array_unique($matches[1]));
    }

    /**
     * Keys written as 'key' => ... or $result['key'] = ... inside jsonSerialize().
     *
     * @return list<string>
     */
    private function literalKeys(string $body): array
    {
        $keys = [];

        if (preg_match_all('~[\'"](\w+)[\'"]\s*=>~', $body, $matches) !== false) {
            $keys = [...$keys, ...$matches[1]];
        }
        if (preg_match_all('~\$\w+\[\s*[\'"](\w+)[\'"]\s*\]\s*=[^=]~', $body, $matches) !== false) {
            $keys = [...$keys, ...$matches[1]];
        }

        return array_values(array_unique($keys));
    }

    private function jsonSerializeBody(string $source): ?string
    {
        if (preg_match('~function\s+jsonSerialize\s*\([^)]*\)[^{]*\{~', $source, $match, PREG_OFFSET_CAPTURE) !== 1) {
            return null;
        }

        $start = $match[0][1] + strlen($match[0][0]);
        $depth = 1;
        $length = strlen($source);

        for ($i = $start; $i < $length; $i++) {
            if ($source[$i] === '{') {
                $depth++;
            } elseif ($source[$i] === '}' && --$depth === 0) {
                return substr($source, $start, $i - $start);
            }
        }

        return null;
    }
}
