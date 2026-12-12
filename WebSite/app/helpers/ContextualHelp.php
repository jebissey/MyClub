<?php

declare(strict_types=1);

namespace app\helpers;

/**
 * Names the contextual help of a page after its URL.
 *
 * The help of /backupAll is served by /backupAll/help (this is the link of the navbar) and is stored
 * in the Languages table under the key "Help_/backupAll".
 */
final class ContextualHelp
{
    public const KEY_PREFIX = 'Help_';
    private const HELP_SUFFIX = '/help';

    private function __construct()
    {
    }

    /**
     * @param string $path Path of the help route, without query string (e.g. "/backupAll/help")
     */
    public static function keyFromHelpPath(string $path): string
    {
        $page = rtrim($path, '/');
        if (str_ends_with($page, self::HELP_SUFFIX)) {
            $page = substr($page, 0, -strlen(self::HELP_SUFFIX));
        }
        // Same normalization as the help link of the navbar: numeric segments (record ids) are dropped
        $page = preg_replace('#/\d+(?=/|$)#', '', $page) ?? $page;

        return self::KEY_PREFIX . ($page === '' ? '/' : $page);
    }
}
