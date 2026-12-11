<?php

declare(strict_types=1);

namespace test\CodingStandards;

use test\CodingStandards\ValueObjects\ClassInfo;

final readonly class SourcePaths
{
    public const VALUE_OBJECTS = 'valueObjects';
    public const VIEW_MODELS = 'viewModels';
    public const APIS = 'apis';
    public const MODULES = 'modules';
    public const MIGRATORS = 'migrators';

    public function __construct(private string $appDir) {}

    public function rel(ClassInfo $class): string
    {
        return $class->relativePath($this->appDir);
    }

    public function inSubpath(ClassInfo $class, string $subpath): bool
    {
        $relative = $this->rel($class);

        return $relative === $subpath
            || str_starts_with($relative, "{$subpath}/")
            || str_contains($relative, "/{$subpath}/");
    }

    public function isModuleRootFile(ClassInfo $class): bool
    {
        return (bool) preg_match(
            '#^' . preg_quote(self::MODULES, '#') . '/[^/]+/[^/]+\.php$#',
            $this->rel($class),
        );
    }

    /**
     * PHP files that may call application code: the entry points next to
     * the app directory (index.php...) and every file inside it.
     *
     * @return list<string> absolute paths
     */
    public function phpFiles(): array
    {
        $files = glob(dirname($this->appDir) . '/*.php') ?: [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->appDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file instanceof \SplFileInfo && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }

    /**
     * Template files that may read members of objects passed to them
     * (view models, value objects). Only the app directory is scanned.
     *
     * @param list<string> $extensions
     * @return list<string> absolute paths
     */
    public function templateFiles(array $extensions = ['latte', 'phtml', 'html', 'twig']): array
    {
        $files = [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->appDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file instanceof \SplFileInfo && in_array($file->getExtension(), $extensions, true)) {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }

    public function relFile(string $path): string
    {
        return ltrim(substr($path, strlen($this->appDir)), '/');
    }

    /**
     * JavaScript files of the app directory.
     *
     * @return list<string> absolute paths
     */
    public function jsFiles(): array
    {
        $files = [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->appDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file instanceof \SplFileInfo && $file->getExtension() === 'js') {
                $files[] = $file->getPathname();
            }
        }

        sort($files);

        return $files;
    }
}
