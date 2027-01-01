<?php

declare(strict_types=1);

namespace app\models;

use DateTime;
use PDO;
use stdClass;
use app\helpers\Application;
use app\helpers\MyClubDateTime;
use app\helpers\To;
use app\modules\VisitorInsights\valueObjects\HourlyTrafficRow;

final class LogStatisticsDataHelper extends Data
{
    /** Failed requests on these paths are vulnerability scans: the application never links to them */
    private const PROBE_URI_PATTERNS = [
        '%.php%', '%/wp-%', '%wordpress%', '%phpmyadmin%', '%/.env%', '%/.git%', '%/.aws%',
        '%/cgi-bin%', '%/vendor/%', '%../%', '%..\%2f%', '%.sql%',
    ];

    /** Browser families of declared crawlers and scripted clients ("Other" and "Unknown" have no usable user agent) */
    private const BOT_BROWSER_PATTERNS = [
        '%bot%', '%crawl%', '%spider%', '%indexer%', 'curl%', 'wget%', 'python%', 'go-http%',
        'wordpress%', 'other%', 'unknown%',
    ];

    public function __construct(Application $application)
    {
        parent::__construct(
            $application->getPdo(),
            $application->getErrorManager(),
            $application->getPdoForLog()
        );
    }

    /** @return array{labels: array<int, string>, data: array<int, int>} */
    public function getOsDistribution(string $period, string $currentDate): array
    {
        $date = new DateTime($currentDate);
        [$startDate, $endDate] = MyClubDateTime::getPeriodStartEnd($period, $date);

        $sql = '
            SELECT Os, COUNT(*) AS count
            FROM Log
            WHERE CreatedAt BETWEEN :startDate AND :endDate
            GROUP BY Os
            ORDER BY count DESC
        ';
        $stmt = $this->pdoForLog->prepare($sql);
        $stmt->execute([
            ':startDate' => $startDate->format('Y-m-d H:i:s'),
            ':endDate'   => $endDate->format('Y-m-d H:i:s'),
        ]);

        /** @var list<stdClass> $results */
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        $labels = [];
        $data = [];
        foreach ($results as $row) {
            $os = is_string($row->Os ?? null) ? $row->Os : null;
            $labels[] = ($os !== null && $os !== '') ? $os : 'Inconnu';
            $data[] = To::int($row->count ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /** @return array{labels: array<int, string>, data: array<int, int>} */
    public function getBrowserDistribution(string $period, string $currentDate): array
    {
        $date = new DateTime($currentDate);
        [$startDate, $endDate] = MyClubDateTime::getPeriodStartEnd($period, $date);

        $sql = "
            WITH RECURSIVE
            split(id, browser, word, rest, position) AS (
                SELECT 
                    rowid,
                    Browser,
                    '',
                    Browser || ' ',
                    1
                FROM Log
                WHERE CreatedAt BETWEEN :startDate AND :endDate

                UNION ALL

                SELECT 
                    id,
                    browser,
                    CASE 
                        WHEN word = '' 
                            THEN SUBSTR(rest, 0, INSTR(rest, ' '))
                        ELSE word || ' ' || SUBSTR(rest, 0, INSTR(rest, ' '))
                    END,
                    LTRIM(SUBSTR(rest, INSTR(rest, ' '))),
                    position + 1
                FROM split
                WHERE rest != ''
                AND SUBSTR(rest, 0, INSTR(rest, ' ')) NOT GLOB '[0-9]*'
            )

            SELECT word AS Browser, COUNT(*) as count
            FROM split
            WHERE rest = ''
            OR SUBSTR(rest, 0, INSTR(rest, ' ')) GLOB '[0-9]*'
            GROUP BY word
            ORDER BY count DESC
        ";
        $stmt = $this->pdoForLog->prepare($sql);
        $stmt->execute([
            ':startDate' => $startDate->format('Y-m-d H:i:s'),
            ':endDate'   => $endDate->format('Y-m-d H:i:s'),
        ]);

        /** @var list<stdClass> $results */
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        $labels = [];
        $data = [];
        foreach ($results as $row) {
            $browser = is_string($row->Browser ?? null) ? $row->Browser : null;
            $labels[] = $browser ?? 'Inconnu';
            $data[] = To::int($row->count ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /** @return array{labels: array<int, string>, data: array<int, int>} */
    public function getScreenResolutionDistribution(string $period, string $currentDate): array
    {
        $date = new DateTime($currentDate);
        [$startDate, $endDate] = MyClubDateTime::getPeriodStartEnd($period, $date);

        $sql = '
            SELECT ScreenResolution, COUNT(*) AS count
            FROM Log
            WHERE CreatedAt BETWEEN :startDate AND :endDate
            GROUP BY ScreenResolution
            ORDER BY count DESC
        ';
        $stmt = $this->pdoForLog->prepare($sql);
        $stmt->execute([
            ':startDate' => $startDate->format('Y-m-d H:i:s'),
            ':endDate'   => $endDate->format('Y-m-d H:i:s'),
        ]);

        /** @var list<stdClass> $results */
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        /** @var array<string, int> $typeGroups */
        $typeGroups = [];
        /** @var array<string, list<string>> $typeResolutions */
        $typeResolutions = [];

        foreach ($results as $row) {
            $resolution = is_string($row->ScreenResolution ?? null) ? $row->ScreenResolution : null;
            $count = To::int($row->count ?? 0);

            $orientation = $this->getScreenOrientation($resolution);
            $type = $this->getResolutionType($resolution);
            $emoji = $this->getDeviceEmoji($orientation, $type);

            $typeKey = "$type $emoji";
            if (!isset($typeGroups[$typeKey])) {
                $typeGroups[$typeKey] = 0;
                $typeResolutions[$typeKey] = [];
            }
            $typeGroups[$typeKey] += $count;

            if ($resolution !== null && $resolution !== '' && $resolution !== 'Inconnu') {
                $typeResolutions[$typeKey][] = $resolution;
            }
        }

        arsort($typeGroups);

        $labels = [];
        $data = [];
        foreach ($typeGroups as $typeKey => $count) {
            $label = $typeKey;
            if ($typeResolutions[$typeKey] !== []) {
                $resolutionRange = $this->getResolutionRange($typeResolutions[$typeKey]);
                $label .= " $resolutionRange";
            }
            $labels[] = $label;
            $data[] = $count;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /** @return array{labels: array<int, string>, data: array<int, int>} */
    public function getTypeDistribution(string $period, string $currentDate): array
    {
        $date = new DateTime($currentDate);
        [$startDate, $endDate] = MyClubDateTime::getPeriodStartEnd($period, $date);

        $sql = '
            SELECT Type, COUNT(*) AS count
            FROM Log
            WHERE CreatedAt BETWEEN :startDate AND :endDate
            GROUP BY Type
            ORDER BY count DESC
        ';
        $stmt = $this->pdoForLog->prepare($sql);
        $stmt->execute([
            ':startDate' => $startDate->format('Y-m-d H:i:s'),
            ':endDate'   => $endDate->format('Y-m-d H:i:s'),
        ]);

        /** @var list<stdClass> $results */
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        $labels = [];
        $data = [];
        foreach ($results as $row) {
            $type = is_string($row->Type ?? null) ? $row->Type : null;
            $labels[] = ($type !== null && $type !== '') ? $type : 'Inconnu';
            $data[] = To::int($row->count ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Requests per UTC hour, split by kind of visitor. Compacted rows are ignored: they have lost both
     * the time of day and the user agent. An address which has probed the site during the period is
     * counted as a probe for all its anonymous requests.
     *
     * @return list<HourlyTrafficRow>
     */
    public function getHourlyTraffic(string $period, string $currentDate): array
    {
        $date = new DateTime($currentDate);
        [$startDate, $endDate] = MyClubDateTime::getPeriodStartEnd($period, $date);

        $isProbe = $this->likeAny('LOWER(Uri)', self::PROBE_URI_PATTERNS);
        $isBot = $this->likeAny('LOWER(Browser)', self::BOT_BROWSER_PATTERNS);

        $sql = "
            WITH Hits AS (
                SELECT IpAddress, Who, Type, Browser, Count, CreatedAt,
                    (CAST(Code AS INTEGER) >= 400 AND $isProbe) AS isProbe
                FROM Log
                WHERE CreatedAt BETWEEN :startDate AND :endDate
                AND Browser <> ''
            ),
            Scanners AS (
                SELECT DISTINCT IpAddress FROM Hits WHERE isProbe
            ),
            Classified AS (
                SELECT strftime('%Y-%m-%d %H', CreatedAt) AS utcHour, Count,
                    CASE
                        WHEN isProbe OR (Who = '' AND IpAddress IN (SELECT IpAddress FROM Scanners)) THEN 'probe'
                        WHEN Who = '' AND (Type = 'Spider' OR $isBot) THEN 'bot'
                        WHEN Who <> '' THEN 'connected'
                        ELSE 'anonymous'
                    END AS kind
                FROM Hits
            )
            SELECT utcHour,
                SUM(CASE WHEN kind = 'connected' THEN Count ELSE 0 END) AS connectedVisitors,
                SUM(CASE WHEN kind = 'anonymous' THEN Count ELSE 0 END) AS anonymousVisitors,
                SUM(CASE WHEN kind = 'bot' THEN Count ELSE 0 END) AS indexingBots,
                SUM(CASE WHEN kind = 'probe' THEN Count ELSE 0 END) AS securityProbes
            FROM Classified
            GROUP BY utcHour
            ORDER BY utcHour
        ";
        $stmt = $this->pdoForLog->prepare($sql);
        $stmt->execute([
            ':startDate' => $startDate->format('Y-m-d H:i:s'),
            ':endDate'   => $endDate->format('Y-m-d H:i:s'),
        ]);

        /** @var list<stdClass> $results */
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_map(HourlyTrafficRow::fromStdClass(...), $results);
    }

    #region Private helper methods

    /** @param list<string> $patterns Constant patterns only: they are inlined in the SQL */
    private function likeAny(string $column, array $patterns): string
    {
        $conditions = array_map(static fn(string $pattern): string => "$column LIKE '$pattern'", $patterns);

        return '(' . implode(' OR ', $conditions) . ')';
    }

    /** @param array<int, string> $resolutions */
    private function getResolutionRange(array $resolutions): string
    {
        $widths = [];
        $heights = [];

        foreach ($resolutions as $resolution) {
            if (strpos($resolution, 'x') !== false) {
                [$width, $height] = explode('x', $resolution);
                $widths[] = To::int($width);
                $heights[] = To::int($height);
            }
        }

        if ($widths === [] || $heights === []) {
            return 'Résolutions variées';
        }

        $minWidth = min($widths);
        $maxWidth = max($widths);
        $minHeight = min($heights);
        $maxHeight = max($heights);

        if ($minWidth === $maxWidth && $minHeight === $maxHeight) {
            return $minWidth . 'x' . $minHeight;
        }

        $widthRange = ($minWidth === $maxWidth) ? "[$minWidth]" : "[$minWidth-$maxWidth]";
        $heightRange = ($minHeight === $maxHeight) ? "[$minHeight]" : "[$minHeight-$maxHeight]";

        return $widthRange . 'x' . $heightRange;
    }

    private function getDeviceEmoji(string $orientation, string $type): string
    {
        return match (true) {
            str_contains($type, 'Mobile Premium') => '📱+',
            str_contains($type, 'Mobile Standard') => '📱',
            str_contains($type, 'Mobile Compact') => '📱-',
            str_contains($type, 'Mobile Basique') => '📞',
            str_contains($type, 'Tablette') => '📋',
            str_contains($type, '4K') => '🖥️+',
            str_contains($type, '2K'), str_contains($type, '1440p') => '🖥️',
            str_contains($type, 'HD') => '🖥️-',
            default => ($orientation === 'Portrait') ? '📱' : '🖥️',
        };
    }

    private function getScreenOrientation(?string $resolution): string
    {
        if ($resolution === null || $resolution === '' || strpos($resolution, 'x') === false) {
            return 'Inconnu';
        }
        [$width, $height] = explode('x', $resolution);

        return (To::int($width) < To::int($height)) ? 'Portrait' : 'Paysage';
    }

    private function getResolutionType(?string $resolution): string
    {
        if ($resolution === null || $resolution === '') {
            return 'Inconnu';
        }
        [$width, $height] = explode('x', $resolution) + [0, 0];
        $w = To::int($width);
        $h = To::int($height);
        $maxDimension = max($w, $h);

        return match (true) {
            $maxDimension >= 3840 => '4K',
            $maxDimension >= 2560 => '2K/1440p',
            $maxDimension >= 1920 => 'Full HD',
            $maxDimension >= 1280 => 'HD',
            $h > $w && $h >= 900 => 'Mobile Premium',
            $h > $w && $h >= 800 => 'Mobile Standard',
            $h > $w && $h >= 700 => 'Mobile Compact',
            $h > $w => 'Mobile Basique',
            $maxDimension >= 1024 => 'Tablette',
            default => 'Petit écran',
        };
    }
}
