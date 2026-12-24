<?php

declare(strict_types=1);

namespace app\helpers;

use DateTime;
use DateTimeZone;

final class MyClubDateTime
{
    private const DISPLAY_TIMEZONE = 'Europe/Paris';

    /** Current local date, in the format of the dates typed by users. */
    public static function nowLocal(): string
    {
        return (new DateTime('now', new DateTimeZone(self::DISPLAY_TIMEZONE)))->format('Y-m-d H:i:s');
    }

    public static function calculateMinutesAgo(string $dateTime): int
    {
        $datetime = new DateTime($dateTime, new DateTimeZone('UTC'));
        $datetime->setTimezone(new DateTimeZone(self::DISPLAY_TIMEZONE));
        $now = new DateTime('now', new DateTimeZone(self::DISPLAY_TIMEZONE));
        $interval = $now->diff($datetime);
        return (int) ($interval->days * 24 * 60 + $interval->h * 60 + $interval->i);
    }

    public static function calculateTimeAgo(string $dateTime): string
    {
        $datetime = new DateTime($dateTime, new DateTimeZone('UTC'));
        $datetime->setTimezone(new DateTimeZone(self::DISPLAY_TIMEZONE));
        $now = new DateTime('now', new DateTimeZone(self::DISPLAY_TIMEZONE));
        $interval = $now->diff($datetime);
        if ($interval->days > 0) {
            return $interval->days . ' jour' . ($interval->days > 1 ? 's' : '');
        } elseif ($interval->h > 0) {
            return $interval->h . ' heure' . ($interval->h > 1 ? 's' : '');
        } elseif ($interval->i > 0) {
            return $interval->i . ' minute' . ($interval->i > 1 ? 's' : '');
        } else {
            return "À l'instant";
        }
    }

    public static function formatDateFromUTC(string $dateTime): string
    {
        $datetime = new DateTime($dateTime, new DateTimeZone('UTC'));
        $datetime->setTimezone(new DateTimeZone(self::DISPLAY_TIMEZONE));
        return $datetime->format('d/m/Y H:i');
    }

    /**
     * @return array{0: DateTime, 1: DateTime}
     */
    public static function getPeriodStartEnd(string $period, DateTime $date): array
    {
        $startDate = clone $date;
        $endDate = clone $date;

        match ($period) {
            'day' => $endDate->modify('+1 day'),
            'week' => [$startDate->modify('monday this week'), $endDate->modify('monday next week')],
            'month' => [$startDate->modify('first day of this month'), $endDate->modify('first day of next month')],
            'year' => [$startDate->modify('first day of january this year'), $endDate->modify('first day of january next year')],
            default => Application::Unreachable("Invalid period: {$period}"),
        };

        return [$startDate, $endDate];
    }

    /**
     * @return array{start: string, end: string}
     */
    public static function getSeasonRange(string $seasonStart, string $seasonEnd): array
    {
        if ($seasonStart === '' || $seasonEnd === '') {
            $currentYear = (int)date('Y');
            $currentMonth = (int)date('m');

            if ($currentMonth < 9) {
                $seasonStart = ($currentYear - 1) . '-09-01';
                $seasonEnd = $currentYear . '-08-31';
            } else {
                $seasonStart = $currentYear . '-09-01';
                $seasonEnd = ($currentYear + 1) . '-08-31';
            }
        }
        return [
            'start' => $seasonStart,
            'end' => $seasonEnd
        ];
    }
}
