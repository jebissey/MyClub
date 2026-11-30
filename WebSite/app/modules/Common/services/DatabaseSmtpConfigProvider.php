<?php

declare(strict_types=1);

namespace app\modules\Common\services;

use app\modules\Common\valueObjects\SmtpConfig;

final class DatabaseSmtpConfigProvider
{
    private const SERVICE = 'smtp';

    private ?SmtpConfig $cached = null;
    private bool $resolved = false;

    public function __construct(
        private readonly CredentialService $credentials
    ) {
    }

    public function get(): ?SmtpConfig
    {
        if ($this->resolved) {
            return $this->cached;
        }

        $this->resolved = true;

        $method = $this->credentials->get('email', 'method');

        if (!$method) {
            if (EmailService::isTestDevice()) {
                // Lets the route tester exercise the sending routes without any real SMTP setup
                $this->cached = new SmtpConfig('mail', from: 'test@myclub.foo', dailyLimit: 1000, monthlyLimit: 10000);

                return $this->cached;
            }

            return null;
        }

        $this->cached = new SmtpConfig(
            $method,
            $this->credentials->get(self::SERVICE, 'host') ?? '',
            $this->credentials->get(self::SERVICE, 'username') ?? '',
            $this->credentials->get(self::SERVICE, 'password') ?? '',
            $this->credentials->get(self::SERVICE, 'from') ?? '',
            (int) ($this->credentials->get(self::SERVICE, 'port') ?? 587),
            $this->credentials->get(self::SERVICE, 'encryption') ?? 'tls',
            (int) ($this->credentials->get('email', 'daily_limit') ?? 0),
            (int) ($this->credentials->get('email', 'monthly_limit') ?? 0),
        );

        return $this->cached;
    }
}
