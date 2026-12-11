<?php

declare(strict_types=1);

namespace app\modules\Common\services;

use DateTime;
use Throwable;
use app\enums\FilterInputRule;
use app\exceptions\EmailException;
use app\helpers\Password;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\MemberDataHelper;
use app\modules\Common\valueObjects\EmailMessage;
use app\modules\Common\valueObjects\AuthResult;
use app\modules\Common\valueObjects\Person;

final readonly class AuthenticationService
{
    public const REMEMBER_ME_COOKIE = 'rememberMe';
    private const REMEMBER_ME_LIFETIME = 30 * 24 * 60 * 60;
    private const MAX_REMEMBER_TOKENS_PER_INDIVIDUAL = 10;

    public function __construct(
        private MemberDataHelper $memberDataHelper,
        private string $baseUrl
    ) {
    }

    /**
     * @param callable(string): string $t translator
     * @throws EmailException if the email address is unknown
     */
    public function prepareForgotPasswordEmail(string $email, callable $t): EmailMessage
    {
        $row = $this->memberDataHelper->findBasicByEmail($email);
        if ($row === false) {
            throw new EmailException();
        }

        $token = bin2hex(random_bytes(32));
        $this->memberDataHelper->setResetToken($row->id, $token);

        $resetLink = $this->baseUrl . '/user/setPassword/' . $token;

        return new EmailMessage(
            from: null,
            to: $email,
            subject: $t('auth.forgot_password.email.subject'),
            body: $t('auth.forgot_password.email.body') . ' ' . $resetLink,
            isHtml: true
        );
    }

    /**
     * @param bool $allowContact false (default) for pages reserved to members: a contact cookie is then ignored
     */
    public function handleRememberMeLogin(?string $rememberToken, bool $allowContact = false): ?AuthResult
    {
        if ($rememberToken === null || $rememberToken === '') {
            return null;
        }

        $row = $this->memberDataHelper->findByRememberTokenHash($this->hashRememberToken($rememberToken));
        if ($row === false) {
            $this->clearRememberMeCookie();
            return null;
        }

        $person = $row->toPerson();

        if ($this->memberDataHelper->isContact($person->id)) {
            if (!$allowContact) {
                return null;
            }
        } else {
            $this->memberDataHelper->recordSignIn($person->id);
        }

        $_SESSION['user']   = $person->email;
        $_SESSION['navbar'] = '';

        return AuthResult::success($person);
    }

    /**
     * Signs in a contact (an Individual without Member row) and remembers the browser.
     * The caller must have checked that the person controls the email address (e.g. a valid emailed link).
     */
    public function signInContact(int $contactId, string $email): void
    {
        $_SESSION['user']   = $email;
        $_SESSION['navbar'] = '';

        $this->setRememberMeToken($contactId);
    }

    /** @param array<string, mixed> $requestData */
    public function handleSignIn(array $requestData): AuthResult
    {
        $schema = [
            'email'      => FilterInputRule::Email->value,
            'password'   => FilterInputRule::Password->value,
            'rememberMe' => ['on'],
        ];

        $input = WebApp::filterInput($schema, $requestData);

        if ($input['email'] === null) {
            return AuthResult::error('Invalid email address');
        }
        if ($input['password'] === null) {
            return AuthResult::error('Password rules are not respected [6..30] characters');
        }

        return $this->authenticate(
            To::str($input['email']),
            To::str($input['password']),
            ($input['rememberMe'] ?? '') === 'on'
        );
    }

    public function resetPassword(string $token, string $newPassword): bool
    {
        $member = $this->memberDataHelper->findByResetToken($token);
        if ($member === false) {
            return false;
        }

        if ($member->tokenCreatedAt === null || (new DateTime($member->tokenCreatedAt))->diff(new DateTime())->h >= 1) {
            return false;
        }

        $this->memberDataHelper->finalizeReset($member->id, Password::signPassword($newPassword));

        return true;
    }

    /**
     * Password change by a signed-in member, who has to know the current password.
     * Every remembered browser and device is signed out.
     */
    public function changePassword(string $email, string $currentPassword, string $newPassword): bool
    {
        $row = $this->memberDataHelper->findForSignIn($email);
        if ($row === false || $row->inactivated || !Password::verifyPassword($currentPassword, $row->password ?? '')) {
            return false;
        }

        $this->memberDataHelper->finalizeReset($row->id, Password::signPassword($newPassword));

        return true;
    }

    /**
     * Password set by a person manager for a member who has no mailbox (virtual address).
     * The caller is responsible for the authorization checks.
     */
    public function setPassword(int $personId, string $newPassword): void
    {
        $this->memberDataHelper->finalizeReset($personId, Password::signPassword($newPassword));
    }

    public function signOut(?string $rememberToken = null): void
    {
        $userEmail = To::str($_SESSION['user'] ?? '');

        if ($userEmail !== '') {
            $this->memberDataHelper->recordSignOutByEmail($userEmail);
        }

        // Only the current device is forgotten: the tokens of the other devices stay valid
        if ($rememberToken !== null && $rememberToken !== '') {
            $this->memberDataHelper->deleteRememberTokenByHash($this->hashRememberToken($rememberToken));
            $this->clearRememberMeCookie();
        }

        unset($_SESSION['user']);
        $_SESSION['navbar'] = '';
    }

    #region Private methods

    private function authenticate(string $email, string $password, bool $rememberMe): AuthResult
    {
        try {
            $row = $this->memberDataHelper->findForSignIn($email);

            if ($row === false) {
                return AuthResult::error("Sign in failed: unknown email {$email}");
            }

            if ($row->inactivated) {
                return AuthResult::error("Sign in failed: inactivated user {$email}");
            }

            if (!Password::verifyPassword($password, $row->password ?? '')) {
                return AuthResult::error("Sign in failed: wrong password for {$email}");
            }

            return $this->loginUser($row->toPerson(), $rememberMe);
        } catch (Throwable $e) {
            return AuthResult::error(
                "Authentication error: {$e->getMessage()} in {$e->getFile()} at line {$e->getLine()}"
            );
        }
    }

    private function clearRememberMeCookie(): void
    {
        setcookie(self::REMEMBER_ME_COOKIE, '', time() - 3600, '/');
    }

    private function generateRememberMeToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    private function loginUser(Person $person, bool $rememberMe): AuthResult
    {
        $this->memberDataHelper->recordSignIn($person->id);

        if ($rememberMe) {
            $this->setRememberMeToken($person->id);
        }

        $_SESSION['user']   = $person->email;
        $_SESSION['navbar'] = '';

        return AuthResult::success($person);
    }

    /**
     * Each sign-in with "remember me" creates its own token, so that several
     * browsers and devices of the same individual can stay signed in at the same time.
     * Only the hash of the token is stored: the clear value lives in the cookie only.
     */
    private function setRememberMeToken(int $personId): void
    {
        $token = $this->generateRememberMeToken();
        $expiresAt = time() + self::REMEMBER_ME_LIFETIME;

        $this->memberDataHelper->addRememberToken(
            $personId,
            $this->hashRememberToken($token),
            gmdate('Y-m-d H:i:s', $expiresAt),
            self::MAX_REMEMBER_TOKENS_PER_INDIVIDUAL
        );

        setcookie(self::REMEMBER_ME_COOKIE, $token, [
            'expires'  => $expiresAt,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /** The token is 256 random bits, so a fast hash is enough to protect it at rest. */
    private function hashRememberToken(string $token): string
    {
        return hash('sha256', $token);
    }
}
