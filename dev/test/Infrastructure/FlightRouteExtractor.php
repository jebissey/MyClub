<?php

declare(strict_types=1);

namespace test\Infrastructure;

use InvalidArgumentException;

use test\Core\ValueObjects\Route;

final class FlightRouteExtractor
{
    private const REGEX_MAP_ROUTE = '/mapRoute\(\$flight,\s*[\'"]([^\'"]+)[\'"]\s*,/';
    private const REGEX_DIRECT_ROUTE = '/\$flight->route\(\s*[\'"]([^\'"]+)[\'"]/';
    private const REGEX_ICONS_ROUTE = '/(\/[A-Za-z0-9\-]+\.[A-Za-z]{3})\'\s*=>/s';
    private const REGEX_ROUTE_PARAM = '/@\w+(?::[^\s\/]+)?/';
    private const REGEX_NEW_ROUTE = '/new\s+Route\(\s*[\'"]([^\'"]+)[\'"]/';
    private const REGEX_STATIC_ARRAY_ROUTE = '/[\'"](\/[^\'"\s]+)[\'"]\s*=>\s*\[\s*[\'"]dir[\'"]/';
    private const EXCLUDED_PATHS = [
        '/.well-known/appspecific/com.chrome.devtools.json',
    ];

    /** @var list<Route> */
    private array $routes = [];

    /**
     * @return list<Route>
     */
    public function extractRoutes(string $filePath, string $directoryPath): array
    {
        if (!file_exists($filePath)) {
            throw new InvalidArgumentException("File $filePath doesn't exist");
        }

        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new InvalidArgumentException("Unable to read file $filePath");
        }
        $content = $this->stripComments($content);

        $this->lookingForRoutes($content, self::REGEX_MAP_ROUTE);
        $this->lookingForRoutes($content, self::REGEX_DIRECT_ROUTE);
        $this->lookingForRoutes($content, self::REGEX_ICONS_ROUTE);
        $this->lookingForRoutes($content, self::REGEX_STATIC_ARRAY_ROUTE);

        $files = array_filter(
            scandir($directoryPath),
            fn(string $file): bool => pathinfo($file, PATHINFO_EXTENSION) === 'php'
        );
        foreach ($files as $file) {
            $path = $directoryPath . DIRECTORY_SEPARATOR . $file;
            $fileContent = file_get_contents($path);
            if ($fileContent === false) {
                continue;
            }
            $this->lookingForRoutes($this->stripComments($fileContent), self::REGEX_NEW_ROUTE);
        }

        $this->routes = array_values(array_filter(
            $this->routes,
            fn(Route $r): bool => !in_array($r->path, self::EXCLUDED_PATHS, true)
        ));

        // The same route can be captured twice (two regexes, or two declarations)
        $unique = [];
        foreach ($this->routes as $route) {
            $unique[$route->method . ' ' . $route->path] = $route;
        }
        $this->routes = array_values($unique);

        usort($this->routes, fn(Route $a, Route $b): int => strcmp($a->path, $b->path));

        return $this->routes;
    }

    #region Private functions

    private function lookingForRoutes(string $content, string $regex): void
    {
        preg_match_all($regex, $content, $matches);
        foreach ($matches[1] as $route) {
            $parsed = $this->parseRoute($route);
            if ($parsed !== null) {
                $this->routes[] = $parsed;
            }
        }
    }

    private function parseRoute(string $routeDefinition, string $defaultMethod = 'GET'): ?Route
    {
        $parts = preg_split('/\s+/', trim($routeDefinition), 2);
        if ($parts === false) {
            return null;
        }

        if (count($parts) === 1) {
            $path = $parts[0];
            if (!str_starts_with($path, '/')) {
                return null;
            }

            return new Route(
                method: strtoupper($defaultMethod),
                path: $path,
                hasParameters: preg_match(self::REGEX_ROUTE_PARAM, $path) > 0,
            );
        }

        if (count($parts) !== 2) {
            return null;
        }

        $method = strtoupper($parts[0]);
        $path = $parts[1];
        if (!str_starts_with($path, '/')) {
            return null;
        }

        return new Route(
            method: $method,
            path: $path,
            hasParameters: preg_match(self::REGEX_ROUTE_PARAM, $path) > 0,
        );
    }

    /**
     * Removes PHP comments (//, #, /* ... *\/ and docblocks) from the source code,
     * so that commented-out routes are not extracted.
     */
    private function stripComments(string $source): string
    {
        $result = '';
        foreach (token_get_all($source) as $token) {
            if (!is_array($token)) {
                $result .= $token;
                continue;
            }

            if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
                // Keep line breaks so the code layout stays consistent
                $result .= str_repeat("\n", substr_count($token[1], "\n"));
                continue;
            }

            $result .= $token[1];
        }

        return $result;
    }

    #endregion
}
