<?php

declare(strict_types=1);

namespace app\helpers;

/**
 * Virtual e-mail addresses (e.g. les-simpson_bart@myclub.foo) identify a member who has no mailbox of his own.
 * No e-mail must ever be sent to them, and their password is changed directly, without an e-mail.
 */
final class VirtualEmail
{
    public const DOMAIN = 'myclub.foo';

    private function __construct()
    {
    }

    public static function isVirtual(string $email): bool
    {
        return str_ends_with(strtolower(trim($email)), '@' . self::DOMAIN);
    }

    /**
     * @param array<int, string> $emails
     * @return array<int, string> the addresses that are not virtual
     */
    public static function removeVirtual(array $emails): array
    {
        return array_values(array_filter($emails, static fn(string $email): bool => !self::isVirtual($email)));
    }
}
