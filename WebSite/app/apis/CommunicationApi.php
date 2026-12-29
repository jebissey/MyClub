<?php

declare(strict_types=1);

namespace app\apis;

use JsonException;
use Throwable;
use app\exceptions\EmailException;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\modules\Common\services\JsonEmailQuotaTracker;
use app\models\LanguagesDataHelper;
use app\models\PersonDataHelper;
use app\modules\Common\services\EmailService;
use app\modules\Common\valueObjects\EmailMessage;
use app\modules\Communication\valueObjects\QuotaStats;
use app\modules\Communication\valueObjects\CommunicationSendPayload;
use app\modules\Communication\valueObjects\CommunicationMembersPayload;
use app\modules\Communication\valueObjects\CommunicationMember;

final class CommunicationApi extends AbstractApi
{
    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        PersonDataHelper $personDataHelper,
        private readonly EmailService $emailService,
        private readonly ?JsonEmailQuotaTracker $quotaTracker,
        protected LanguagesDataHelper $languagesDataHelper,
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function getQuota(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__)) {
            try {
                $this->renderJsonPayload($this->buildQuotaStats());
            } catch (Throwable $e) {
                $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
            }
        }
    }

    public function getMembers(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__)) {
            return;
        }

        try {
            $data = $this->getJsonInput();
            $presentation = isset($data['presentation']) ? (bool)$data['presentation'] : null;
            $password     = isset($data['password'])     ? (bool)$data['password']     : null;
            $inPublicMap  = isset($data['inPublicMap'])  ? (bool)$data['inPublicMap']  : null;
            $desactivated = isset($data['desactivated']) ? (bool)$data['desactivated'] : null;

            $members = $this->personDataHelper->getPersonsForCommunication(
                groupId: isset($data['groupId']) ? To::int($data['groupId']) : null,
                presentation: $presentation,
                password: $password,
                inPublicMap: $inPublicMap,
                desactivated: $desactivated,
            );

            $this->renderJsonPayload(new CommunicationMembersPayload(array_values(array_map(
                static fn(object $member): CommunicationMember => new CommunicationMember(
                    id: To::int($member->Id ?? null),
                    name: trim(To::str($member->FirstName ?? null) . ' ' . To::str($member->LastName ?? null)),
                    email: To::str($member->Email ?? null),
                ),
                $members
            ))));
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function sendCommunication(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__)) {
            try {
                $input = $this->getJsonInput();

                $rawRecipientIds = $input['recipient_ids'] ?? [];
                $recipientIds = is_array($rawRecipientIds)
                    ? array_filter(array_map(static fn(mixed $v): int => To::int($v), $rawRecipientIds))
                    : [];

                $subject = trim(To::str($input['subject'] ?? null));
                $content = trim(To::str($input['content'] ?? null));

                $rawReplyTo  = $input['reply_to'] ?? null;
                $replyToMode = is_string($rawReplyTo) ? $rawReplyTo : null;

                if (empty($recipientIds) || $subject === '' || $content === '') {
                    $this->renderJsonBadRequest(
                        $this->languagesDataHelper->translate('communication.api.missing_fields'),
                        __FILE__,
                        __LINE__
                    );
                    return;
                }

                $allMembers = $this->personDataHelper->getAllPersons();
                $indexById  = array_flip($allMembers);
                $bcc = [];
                foreach ($recipientIds as $id) {
                    $email = $indexById[$id] ?? null;
                    if ($email !== null && $email !== '') {
                        $bcc[] = $email;
                    }
                }

                if (empty($bcc)) {
                    $this->renderJsonBadRequest(
                        $this->languagesDataHelper->translate('communication.api.no_valid_recipients'),
                        __FILE__,
                        __LINE__
                    );
                    return;
                }

                $config = $this->emailService->getSmtpConfig();
                if ($config === null) {
                    $this->renderJsonError(
                        $this->languagesDataHelper->translate('communication.api.smtp_not_configured'),
                        __FILE__,
                        __LINE__
                    );
                    return;
                }
                $count  = count($bcc);

                if ($config->dailyLimit !== 0 && ($this->quotaTracker?->getDailySent() ?? 0) + $count > $config->dailyLimit) {
                    $this->renderJsonPayload(new CommunicationSendPayload(
                        quota: $this->buildQuotaStats(),
                        toast: $this->languagesDataHelper->translate('communication.api.quota_daily_exceeded'),
                        quotaHit: true,
                    ));
                    return;
                }
                if ($config->monthlyLimit !== 0 && ($this->quotaTracker?->getMonthlySent() ?? 0) + $count > $config->monthlyLimit) {
                    $this->renderJsonPayload(new CommunicationSendPayload(
                        quota: $this->buildQuotaStats(),
                        toast: $this->languagesDataHelper->translate('communication.api.quota_monthly_exceeded'),
                        quotaHit: true,
                    ));
                    return;
                }

                $from    = $config->getSenderAddress($this->connectedUser->person->email ?? '');
                $replyTo = $this->resolveReplyTo($replyToMode, $config->from, $this->connectedUser->person->email ?? '');

                $emailMessage = new EmailMessage(
                    from: $from,
                    to: $from,
                    bcc: $bcc,
                    subject: $subject,
                    body: $content,
                    isHtml: true,
                    replyTo: $replyTo,
                );

                $emailSent = $this->emailService->send($emailMessage);
                $this->quotaTracker?->increment($count);

                if ($emailSent) {
                    $this->renderJsonPayload(new CommunicationSendPayload(
                        quota: $this->buildQuotaStats(),
                        toast: sprintf($this->languagesDataHelper->translate('communication.api.send_success'), $count),
                    ));
                } else {
                    $this->renderJsonError(
                        $this->languagesDataHelper->translate('communication.api.send_failed'),
                        __FILE__,
                        __LINE__
                    );
                }
            } catch (EmailException $e) {
                $this->renderJsonError(
                    $this->languagesDataHelper->translate('communication.api.send_impossible') . $e->getMessage(),
                    $e->getFile(),
                    $e->getLine()
                );
            } catch (Throwable $e) {
                $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
            }
        }
    }

    public function updateContactEmail(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__)) {
            try {
                $body = $this->getJsonInput();
            } catch (JsonException $e) {
                $this->renderJsonBadRequest("Invalid data", __FILE__, __LINE__);
                return;
            }
            $value = trim(To::str($body['value'] ?? null));

            // Validation
            if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->renderJsonBadRequest('Invalid email address', __FILE__, __LINE__);
                return;
            }

            $this->dataHelper->setSetting('contactEmail', $value);
            $this->renderJsonOk();
        }
    }


    public function updateFromName(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__)) {
            try {
                $body = $this->getJsonInput();
            } catch (JsonException $e) {
                $this->renderJsonBadRequest('Invalid data', __FILE__, __LINE__);
                return;
            }

            $value = trim(To::str($body['value'] ?? null));

            // Empty is allowed (falls back to "MyClub" at send time).
            // Reject header-injection characters.
            if ($value !== '' && preg_match('/[\r\n"<>]/', $value)) {
                $this->renderJsonBadRequest('Invalid from name', __FILE__, __LINE__);
                return;
            }

            if (mb_strlen($value) > 78) {
                $this->renderJsonBadRequest('From name too long', __FILE__, __LINE__);
                return;
            }

            $this->dataHelper->setSetting('emailFromName', $value);
            $this->renderJsonOk();
        }
    }

    #region Private methods
    private function buildQuotaStats(): QuotaStats
    {
        $dailySent   = $this->quotaTracker?->getDailySent() ?? 0;
        $monthlySent = $this->quotaTracker?->getMonthlySent() ?? 0;
        $config      = $this->emailService->getSmtpConfig();

        // A limit of 0 means unlimited, which the JavaScript expects as null
        $dailyLimit   = ($config->dailyLimit ?? 0) ?: null;
        $monthlyLimit = ($config->monthlyLimit ?? 0) ?: null;

        return new QuotaStats(
            dailySent: $dailySent,
            dailyLimit: $dailyLimit,
            dailyRemaining: $dailyLimit !== null ? max(0, $dailyLimit - $dailySent) : null,
            monthlySent: $monthlySent,
            monthlyLimit: $monthlyLimit,
            monthlyRemaining: $monthlyLimit !== null ? max(0, $monthlyLimit - $monthlySent) : null,
        );
    }

    private function resolveReplyTo(?string $mode, string $smtpFrom, string $userEmail): ?string
    {
        return match ($mode) {
            'smtp'  => $smtpFrom !== '' ? $smtpFrom : null,
            'user'  => $userEmail !== '' ? $userEmail : null,
            default => $this->buildNoReplyAddress($smtpFrom),
        };
    }

    private function buildNoReplyAddress(string $smtpFrom): ?string
    {
        $atPos  = strrpos($smtpFrom, '@');
        if ($atPos === false) {
            return null;
        }

        $domain = substr($smtpFrom, $atPos + 1);

        return "noreply@{$domain}";
    }
}
