<?php

declare(strict_types=1);

namespace app\helpers;

/**
 * Low-level helpers shared by the ODS writers: a minimal ZIP archive and XML escaping.
 */
final class OdsArchive
{
    /**
     * Minimal ZIP archive, stored (no compression), without ext-zip.
     * The first entry should be "mimetype" for an ODS file.
     *
     * @param array<string, string> $files entry name => content
     */
    public static function zip(array $files): string
    {
        $now = getdate();
        $dosTime = ($now['hours'] << 11) | ($now['minutes'] << 5) | intdiv($now['seconds'], 2);
        $dosDate = (max(0, $now['year'] - 1980) << 9) | ($now['mon'] << 5) | $now['mday'];

        $local = '';
        $central = '';
        $count = 0;
        foreach ($files as $name => $data) {
            $name = (string)$name;
            $crc = crc32($data);
            $size = strlen($data);
            $nameLength = strlen($name);
            $offset = strlen($local);

            $local .= pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, $dosTime, $dosDate, $crc, $size, $size, $nameLength, 0)
                . $name . $data;
            $central .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50,
                20,
                20,
                0,
                0,
                $dosTime,
                $dosDate,
                $crc,
                $size,
                $size,
                $nameLength,
                0,
                0,
                0,
                0,
                0,
                $offset
            ) . $name;
            $count++;
        }

        $end = pack('VvvvvVVv', 0x06054b50, 0, 0, $count, $count, strlen($central), strlen($local), 0);

        return $local . $central . $end;
    }

    /** Removes the characters forbidden in XML 1.0, then escapes the text. */
    public static function escape(string $text): string
    {
        $clean = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $text) ?? '';
        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
