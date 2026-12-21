<?php

declare(strict_types=1);

namespace app\modules\Common\services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use app\helpers\VirtualEmail;
use app\models\DataHelper;
use app\modules\Common\valueObjects\EmailMessage;
use app\modules\Common\valueObjects\SmtpConfig;
use app\exceptions\EmailException;

final class EmailService
{
    public function __construct(
        private readonly ?DatabaseSmtpConfigProvider $configProvider,
        private readonly ?JsonEmailQuotaTracker $quotaTracker,
        private readonly ?DataHelper $dataHelper = null,
    ) {
    }

    public function getSmtpConfig(): ?SmtpConfig
    {
        return $this->configProvider?->get();
    }

    public function send(EmailMessage $message): bool
    {
        if (self::isTestDevice()) {
            return true; // The route tester must never send a real e-mail
        }

        $message = $this->withoutVirtualRecipients($message);
        if ($message === null) {
            return true; // Only virtual addresses: there is nobody to write to, which is not a failure
        }

        $count = 1 + count($message->cc) + count($message->bcc);
        $config = $this->configProvider?->get();

        if ($config !== null && $this->quotaTracker !== null) {
            $dailySent = $this->quotaTracker->getDailySent();
            $monthlySent = $this->quotaTracker->getMonthlySent();

            $dailyOk = $config->dailyLimit === 0
                || ($dailySent + $count) <= $config->dailyLimit;
            $monthlyOk = $config->monthlyLimit === 0
                || ($monthlySent + $count) <= $config->monthlyLimit;

            if (!$dailyOk || !$monthlyOk) {
                if ($count === 1) {
                    return $this->sendWithNativeMail($message);
                }

                $which = !$dailyOk
                    ? "daily ({$config->dailyLimit})"
                    : "monthly ({$config->monthlyLimit})";

                throw new EmailException(
                    "Cannot send to {$count} recipient(s): {$which} quota reached "
                        . "({$config->method}). Already sent today: {$dailySent}, this month: {$monthlySent}."
                );
            }
        }

        $sent = match ($config?->method) {
            'smtp' => $this->sendWithPHPMailer($message, $config),
            default => $this->sendWithNativeMail($message),
        };

        if ($sent && $this->quotaTracker !== null && $config !== null) {
            $this->quotaTracker->increment($count);
        }

        return $sent;
    }

    public static function isTestDevice(): bool
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

        return is_string($userAgent) && stripos($userAgent, 'TestDevice') !== false;
    }

    #Private functions
    /**
     * Virtual addresses have no mailbox: they are removed from every recipient list.
     * Returns null when no real recipient remains.
     */
    private function withoutVirtualRecipients(EmailMessage $message): ?EmailMessage
    {
        $cc = VirtualEmail::removeVirtual($message->cc);
        $bcc = VirtualEmail::removeVirtual($message->bcc);
        $to = $message->to;

        if (VirtualEmail::isVirtual($to)) {
            // "To" is mandatory: the sender stands in for it, so that the Cc and Bcc recipients are still reached
            $to = $message->from ?? $this->configProvider?->get()->from ?? '';
            if ($to === '' || VirtualEmail::isVirtual($to) || ($cc === [] && $bcc === [])) {
                return null;
            }
        }

        if ($to === $message->to && $cc === $message->cc && $bcc === $message->bcc) {
            return $message;
        }

        return new EmailMessage($message->from, $to, $message->subject, $message->body, $message->isHtml, $cc, $bcc, $message->replyTo);
    }

    private function sendWithNativeMail(EmailMessage $message): bool
    {
        $fromName = $this->resolveFromName();
        $fromHeader = $message->from ?? '';
        if ($fromHeader !== '' && $fromName !== '') {
            // RFC 5322 display-name
            $fromHeader = sprintf('"%s" <%s>', addcslashes($fromName, '"\\'), $fromHeader);
        }

        $headers = [
            'From' => $fromHeader,
            'X-Mailer' => 'PHP/' . phpversion(),
            'MIME-Version' => '1.0',
            'Content-Type' => $message->isHtml
                ? 'text/html; charset=UTF-8'
                : 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'base64',
        ];

        if ($message->replyTo !== null) {
            $headers['Reply-To'] = $message->replyTo;
        }

        if ($message->cc !== []) {
            $headers['Cc'] = implode(', ', $message->cc);
        }

        if ($message->bcc !== []) {
            $headers['Bcc'] = implode(', ', $message->bcc);
        }

        $headerString = implode("\r\n", array_map(
            static fn($k, $v) => "{$k}: {$v}",
            array_keys($headers),
            $headers
        )) . "\r\n";

        // RFC 2047: encode the subject so that non-ASCII characters are valid
        $subject = mb_encode_mimeheader($message->subject, 'UTF-8', 'B', "\r\n");

        // The body must match the declared Content-Transfer-Encoding (base64, 76 chars per line)
        $body = chunk_split(base64_encode($message->body));

        return mail($message->to, $subject, $body, $headerString);
    }

    private function sendWithPHPMailer(EmailMessage $message, SmtpConfig $config): bool
    {
        $mail = new PHPMailer(true);

        $debugEnabled = filter_var(getenv('MYCLUB_SMTP_DEBUG'), FILTER_VALIDATE_BOOLEAN);

        try {
            $mail->isSMTP();
            $mail->Host = $config->host;
            $mail->SMTPAuth = true;
            $mail->Username = $config->username;
            $mail->Password = $config->password;
            $mail->Port = $config->port;
            $mail->Timeout = 10;
            $mail->CharSet = 'UTF-8';
            $mail->SMTPDebug = $debugEnabled ? 2 : 0;

            $mail->Debugoutput = static function (string $message, int $level): void {
                error_log("[PHPMailer SMTP][{$level}] " . trim($message));
            };

            match ($config->encryption) {
                'tls' => $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS,
                'ssl' => $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS,
                default => null,
            };

            $mail->setFrom($config->from, $this->resolveFromName());

            if ($message->replyTo !== null) {
                $mail->addReplyTo($message->replyTo);
            }

            $mail->addAddress($message->to);

            foreach ($message->cc as $email) {
                $mail->addCC($email);
            }

            foreach ($message->bcc as $email) {
                $mail->addBCC($email);
            }

            $mail->isHTML($message->isHtml);
            $mail->Subject = $message->subject;
            $mail->Body = $message->body;
            $mail->AltBody = strip_tags($message->body);

            $mail->send();

            if ($debugEnabled) {
                error_log(
                    "[PHPMailer SMTP] Successfully sent email"
                        . " | Host: {$config->host}"
                        . " | Port: {$config->port}"
                        . " | From: {$config->from}"
                        . " | To: {$message->to}"
                );
            }

            return true;
        } catch (PHPMailerException $e) {
            $error = $mail->ErrorInfo ?: $e->getMessage();

            error_log(
                "[PHPMailer SMTP] Sending failed"
                    . " | Host: {$config->host}"
                    . " | Port: {$config->port}"
                    . " | Encryption: {$config->encryption}"
                    . " | Username: {$config->username}"
                    . " | From: {$config->from}"
                    . " | To: {$message->to}"
                    . " | Error: {$error}"
            );

            throw new EmailException(
                'SMTP sending failed: ' . $error,
                previous: $e
            );
        }
    }

    private function resolveFromName(): string
    {
        $name = trim($this->dataHelper?->getSetting('emailFromName', '') ?? '');
        if ($name === '') {
            return 'MyClub';
        }

        return $name;
    }
}
