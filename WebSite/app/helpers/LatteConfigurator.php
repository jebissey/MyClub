<?php

declare(strict_types=1);

namespace app\helpers;

use DateTimeInterface;
use Latte\Bridges\Tracy\TracyExtension;
use Latte\Engine as LatteEngine;
use Latte\Loaders\FileLoader;
use app\models\LanguagesDataHelper;

final class LatteConfigurator
{
    public static function create(Application $application): LatteEngine
    {
        $latte = new LatteEngine();
        $latte->setLoader(new FileLoader(dirname(__DIR__, 2) . '/app/modules'));
        $latte->setCacheDirectory(dirname(__DIR__, 2) . '/var/latte/temp');
        self::setupLatteFilters($latte, $application);

        return $latte;
    }

    private static function setupLatteFilters(LatteEngine $latte, Application $application): void
    {
        $latte->addExtension(new TracyExtension());

        $latte->addFilter('json', function (mixed $value): string|false {
            return json_encode($value, JSON_HEX_APOS | JSON_HEX_QUOT);
        });

        $latte->addFilter('extractFirstElement', function (mixed $html): string {
            $html = To::str($html);

            if (preg_match('/<p[^>]*>(.*?)<\/p>/s', $html, $matches)) {
                return $matches[0];
            }

            if (preg_match('/<img[^>]*>/i', $html, $matches)) {
                return $matches[0];
            }

            if (preg_match('/<a[^>]*>.*?<\/a>/i', $html, $matches)) {
                return $matches[0];
            }

            $text = strip_tags($html);

            return strlen($text) > 150 ? substr($text, 0, 150) . '...' : $text;
        });

        // Displays stored HTML (e.g. translation values) with every same-site link routed through the
        // page-link modal (see pageLinkModal.js): the page then never offers a plain link that may answer 403.
        $latte->addFilter('pageLinksToModal', function (mixed $html): string {
            return preg_replace_callback(
                '/<a\b([^>]*)>(.*?)<\/a>/is',
                /** @param array<int, string> $match */
                static function (array $match): string {
                    if (preg_match('/\shref\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $match[1], $href) !== 1) {
                        return $match[0];
                    }

                    $uri = html_entity_decode($href[1] !== '' ? $href[1] : ($href[2] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    if (!str_starts_with($uri, '/') || str_starts_with($uri, '//')) {
                        return $match[0];   // external or relative link: not a same-site page link
                    }

                    return sprintf(
                        '<a role="button" class="page-link-trigger link-primary" style="cursor: pointer;" data-uri="%s">%s</a>',
                        htmlspecialchars($uri, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                        $match[2]
                    );
                },
                To::str($html)
            ) ?? '';
        });

        $latte->addFilter('nl2br', function (mixed $string): string {
            return nl2br(
                htmlspecialchars(To::str($string), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            );
        });

        $latte->addFilter('urlencode', function (mixed $s): string {
            return urlencode(To::str($s));
        });

        $latte->addFilter('translate', function (mixed $key) use ($application): string {
            /** @var LanguagesDataHelper|null $languagesDataHelper */
            static $languagesDataHelper = null;

            $languagesDataHelper ??= new LanguagesDataHelper(
                $application,
                $application->getErrorManager()
            );

            return $languagesDataHelper->translate(To::str($key));
        });

        $latte->addFilter(
            'shortDate',
            fn(DateTimeInterface|string $date) => TranslationManager::getShortDate($date)
        );

        $latte->addFilter(
            'longDate',
            fn(DateTimeInterface|string $date) => TranslationManager::getLongDate($date)
        );

        $latte->addFilter(
            'longDateTime',
            fn(DateTimeInterface|string $date) => TranslationManager::getLongDateTime($date)
        );

        $latte->addFilter(
            'shortDateTime',
            fn(DateTimeInterface|string $date) => TranslationManager::getShortDateTime($date)
        );

        $latte->addFilter(
            'dayName',
            fn(DateTimeInterface $date) => TranslationManager::getDayName($date)
        );

        $latte->addFilter('formatFileSize', function (mixed $bytes): string {
            $size = To::int($bytes);

            if ($size >= 1073741824) {
                return number_format($size / 1073741824, 2) . ' GB';
            }

            if ($size >= 1048576) {
                return number_format($size / 1048576, 2) . ' MB';
            }

            if ($size >= 1024) {
                return number_format($size / 1024, 2) . ' KB';
            }

            return $size . ' bytes';
        });

        $latte->addFilter('version', function (string $path): string {
            $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';

            if (!is_string($documentRoot)) {
                return $path;
            }

            $fullPath = $documentRoot . '/' . ltrim($path, '/');

            if (file_exists($fullPath)) {
                $mtime = filemtime($fullPath);

                if ($mtime !== false) {
                    return $path . '?v=' . $mtime;
                }
            }

            return $path;
        });

        $latte->addFilter(
            'readableDuration',
            fn(mixed $duration) => TranslationManager::getReadableDuration(To::int($duration))
        );

        $latte->addFunction(
            'buildUrl',
            function (array $params) use ($application): string {
                /** @var array<string, scalar|null> $typedParams */
                $typedParams = $params;

                return $application->getRequestInput()->buildUrl($typedParams);
            }
        );
    }
}
