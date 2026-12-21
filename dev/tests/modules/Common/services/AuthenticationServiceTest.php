<?php

declare(strict_types=1);

namespace tests\modules\Common\services;

use DateTime;
use DateTimeZone;
use PDO;
use PHPUnit\Framework\TestCase;
use app\exceptions\EmailException;
use app\helpers\Password;
use app\models\MemberDataHelper;
use app\modules\Common\services\AuthenticationService;
use app\modules\Common\services\EmailTemplateService;
use app\modules\Common\valueObjects\EmailMessage;
use tests\support\DataHelperFactory;

/**
 * Test double: overrides build() so unit tests do not need a Languages table.
 * EmailTemplateService must not be final.
 */
final class FakeEmailTemplateService extends EmailTemplateService
{
    public function __construct()
    {
        // Parent state is unused: build() is fully overridden.
    }

    /**
     * @param array<string, string> $vars
     * @param list<string> $cc
     * @param list<string> $bcc
     */
    public function build(
        string $templateKey,
        ?string $from,
        string $to,
        array $vars = [],
        bool $isHtml = false,
        array $cc = [],
        array $bcc = [],
        ?string $replyTo = null,
    ): EmailMessage {
        return new EmailMessage(
            from: $from,
            to: $to,
            subject: 'email.' . $templateKey . '.subject',
            body: 'email.' . $templateKey . '.body ' . ($vars['link'] ?? ''),
            isHtml: $isHtml,
            cc: $cc,
            bcc: $bcc,
            replyTo: $replyTo,
        );
    }
}

final class AuthenticationServiceTest extends TestCase
{
    /**
     * @var array<string, mixed>
     */
    private array $session;

    private PDO $pdo;

    protected function setUp(): void
    {
        /** @var array<string, mixed> $session */
        $session = $_SESSION;
        $this->session = $session;

        $_SESSION = [];

        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec('
            CREATE TABLE Individual (
                Id INTEGER PRIMARY KEY,
                Email TEXT,
                FirstName TEXT,
                LastName TEXT,
                NickName TEXT,
                Avatar TEXT
            );
            CREATE TABLE Member (
                Id INTEGER PRIMARY KEY,
                Password TEXT,
                Inactivated INTEGER NOT NULL DEFAULT 0,
                UseGravatar INTEGER NOT NULL DEFAULT 0,
                Alert TEXT,
                Token TEXT,
                TokenCreatedAt TEXT,
                LastSignIn TEXT,
                LastSignOut TEXT
            );
            CREATE TABLE Contact (
                Id INTEGER PRIMARY KEY,
                Token TEXT,
                TokenCreatedAt TEXT
            );
            CREATE TABLE RememberToken (
                Id INTEGER PRIMARY KEY,
                IdIndividual INTEGER NOT NULL,
                TokenHash TEXT NOT NULL UNIQUE,
                CreatedAt TEXT NOT NULL DEFAULT current_timestamp,
                ExpiresAt TEXT NOT NULL
            );
        ');
    }

    protected function tearDown(): void
    {
        $_SESSION = $this->session;
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * MemberDataHelper is final and needs a full Application: the real class is used,
     * on top of an in-memory SQLite database.
     */
    private function makeService(?EmailTemplateService $emailTemplateService = null): AuthenticationService
    {
        return new AuthenticationService(
            DataHelperFactory::create(MemberDataHelper::class, $this->pdo),
            $emailTemplateService ?? new FakeEmailTemplateService(),
            'https://myclub.test'
        );
    }

    private function givenMember(
        int $id = 42,
        string $email = 'user@example.com',
        string $password = 'validpassword',
        bool $inactivated = false,
        ?string $token = null,
        ?string $tokenCreatedAt = null,
    ): void {
        $this->pdo->prepare(
            'INSERT INTO Individual (Id, Email, FirstName, LastName) VALUES (?, ?, ?, ?)'
        )->execute([$id, $email, 'Jean', 'Dupont']);

        $this->pdo->prepare(
            'INSERT INTO Member (Id, Password, Inactivated, Token, TokenCreatedAt) VALUES (?, ?, ?, ?, ?)'
        )->execute([$id, Password::signPassword($password), (int)$inactivated, $token, $tokenCreatedAt]);
    }

    /**
     * An Individual that has no Member row.
     */
    private function givenIndividualWithoutMember(int $id, string $email): void
    {
        $this->pdo->prepare(
            'INSERT INTO Individual (Id, Email, FirstName, LastName) VALUES (?, ?, ?, ?)'
        )->execute([$id, $email, 'Jean', 'Dupont']);
    }

    /**
     * An Individual with a Contact row and no Member row.
     */
    private function givenContact(int $id = 77, string $email = 'contact@example.com'): void
    {
        $this->givenIndividualWithoutMember($id, $email);
        $this->pdo->prepare('INSERT INTO Contact (Id) VALUES (?)')->execute([$id]);
    }

    /**
     * Registers a remember-me token for an individual: only the hash is stored, as the service does.
     */
    private function givenRememberToken(int $individualId, string $token, string $expiresAt = '+30 days'): void
    {
        $this->pdo->prepare(
            'INSERT INTO RememberToken (IdIndividual, TokenHash, ExpiresAt) VALUES (?, ?, ?)'
        )->execute([
            $individualId,
            hash('sha256', $token),
            (new DateTime($expiresAt, new DateTimeZone('UTC')))->format('Y-m-d H:i:s'),
        ]);
    }

    private function rememberTokenCount(int $individualId): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM RememberToken WHERE IdIndividual = ?');
        $statement->execute([$individualId]);

        return (int) $statement->fetchColumn();
    }

    private function memberColumn(int $id, string $column): mixed
    {
        $statement = $this->pdo->prepare("SELECT {$column} FROM Member WHERE Id = ?");
        $statement->execute([$id]);

        return $statement->fetchColumn();
    }

    // -------------------------------------------------------------------------
    // handleSignIn
    // -------------------------------------------------------------------------

    public function testHandleSignInRejectsInvalidEmail(): void
    {
        $result = $this->makeService()->handleSignIn([
            'email' => 'not-an-email',
            'password' => 'validpassword',
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertStringContainsString(
            'Invalid email address',
            $result->getError()
        );
    }

    public function testHandleSignInRejectsInvalidPassword(): void
    {
        $result = $this->makeService()->handleSignIn([
            'email' => 'user@example.com',
            'password' => '123',
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertStringContainsString(
            'Password rules are not respected',
            $result->getError()
        );
    }

    public function testHandleSignInSuccess(): void
    {
        $this->givenMember(id: 42);

        $result = $this->makeService()->handleSignIn([
            'email' => 'user@example.com',
            'password' => 'validpassword',
            'rememberMe' => '',
        ]);

        $this->assertTrue($result->isSuccess());
        $this->assertSame('user@example.com', $result->getUser()?->email);
        $this->assertSame('user@example.com', $_SESSION['user']);
        $this->assertNotNull($this->memberColumn(42, 'LastSignIn'));
    }

    public function testHandleSignInFailsWhenUserInactivated(): void
    {
        $this->givenMember(id: 42, inactivated: true);

        $result = $this->makeService()->handleSignIn([
            'email' => 'user@example.com',
            'password' => 'validpassword',
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertStringContainsString(
            'inactivated user',
            $result->getError()
        );
        $this->assertNull($this->memberColumn(42, 'LastSignIn'));
    }

    public function testHandleSignInFailsWithWrongPassword(): void
    {
        $this->givenMember(id: 42, password: 'correctpassword');

        $result = $this->makeService()->handleSignIn([
            'email' => 'user@example.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertStringContainsString(
            'wrong password',
            $result->getError()
        );
        $this->assertNull($this->memberColumn(42, 'LastSignIn'));
    }

    // -------------------------------------------------------------------------
    // handleRememberMeLogin
    // -------------------------------------------------------------------------

    public function testHandleRememberMeLoginReturnsNullWhenNoToken(): void
    {
        $this->assertNull($this->makeService()->handleRememberMeLogin(null));
    }

    public function testHandleRememberMeLoginReturnsNullWhenTokenEmpty(): void
    {
        $this->givenMember(id: 42);

        $this->assertNull($this->makeService()->handleRememberMeLogin(''));
        $this->assertArrayNotHasKey('user', $_SESSION);
    }

    public function testHandleRememberMeLoginSuccess(): void
    {
        $this->givenMember(id: 42);
        $this->givenRememberToken(42, 'valid-token');

        $result = $this->makeService()->handleRememberMeLogin('valid-token');

        $this->assertNotNull($result);
        $this->assertTrue($result->isSuccess());
        $this->assertSame('user@example.com', $_SESSION['user']);
        $this->assertNotNull($this->memberColumn(42, 'LastSignIn'));
    }

    public function testHandleRememberMeLoginAcceptsSeveralTokensOfTheSameMember(): void
    {
        // One token per browser or device: signing in on a second device must not invalidate the first
        $this->givenMember(id: 42);
        $this->givenRememberToken(42, 'laptop-token');
        $this->givenRememberToken(42, 'phone-token');

        $this->assertNotNull($this->makeService()->handleRememberMeLogin('laptop-token'));
        $this->assertNotNull($this->makeService()->handleRememberMeLogin('phone-token'));
    }

    public function testHandleRememberMeLoginReturnsNullWhenTokenExpired(): void
    {
        $this->givenMember(id: 42);
        $this->givenRememberToken(42, 'old-token', '-1 day');

        $this->assertNull($this->makeService()->handleRememberMeLogin('old-token'));
        $this->assertArrayNotHasKey('user', $_SESSION);
    }

    public function testHandleRememberMeLoginIgnoresResetTokenStoredOnMember(): void
    {
        // Member.Token now only holds password reset tokens: it must not sign anybody in
        $this->givenMember(id: 42, token: 'reset-token', tokenCreatedAt: gmdate('Y-m-d H:i:s'));

        $this->assertNull($this->makeService()->handleRememberMeLogin('reset-token'));
        $this->assertArrayNotHasKey('user', $_SESSION);
    }

    public function testHandleRememberMeLoginIgnoresContactByDefault(): void
    {
        $this->givenContact(id: 77);
        $this->givenRememberToken(77, 'contact-token');

        $this->assertNull($this->makeService()->handleRememberMeLogin('contact-token'));
        $this->assertArrayNotHasKey('user', $_SESSION);
    }

    public function testHandleRememberMeLoginRecognizesContactWhenAllowed(): void
    {
        $this->givenContact(id: 77, email: 'contact@example.com');
        $this->givenRememberToken(77, 'contact-token');

        $result = $this->makeService()->handleRememberMeLogin('contact-token', allowContact: true);

        $this->assertNotNull($result);
        $this->assertTrue($result->isSuccess());
        $this->assertSame('contact@example.com', $_SESSION['user']);
    }

    public function testSignInContactStoresTheHashOfANewToken(): void
    {
        $this->givenContact(id: 77, email: 'contact@example.com');

        $this->makeService()->signInContact(77, 'contact@example.com');

        $this->assertSame('contact@example.com', $_SESSION['user']);
        $this->assertSame(1, $this->rememberTokenCount(77));
    }

    public function testHandleRememberMeLoginReturnsNullWhenTokenInvalid(): void
    {
        $this->givenMember(id: 42);
        $this->givenRememberToken(42, 'another-token');

        $this->assertNull($this->makeService()->handleRememberMeLogin('invalid-token'));
        $this->assertNull($this->memberColumn(42, 'LastSignIn'));
    }

    public function testHandleRememberMeLoginReturnsNullWhenMemberInactivated(): void
    {
        $this->givenMember(id: 42, inactivated: true);
        $this->givenRememberToken(42, 'valid-token');

        $this->assertNull($this->makeService()->handleRememberMeLogin('valid-token'));
        $this->assertArrayNotHasKey('user', $_SESSION);
    }

    // -------------------------------------------------------------------------
    // signOut
    // -------------------------------------------------------------------------

    public function testSignOutClearsSessionAndUpdatesLastSignOut(): void
    {
        $_SESSION['user'] = 'user@example.com';
        $this->givenMember(id: 42);

        $this->makeService()->signOut();

        $this->assertArrayNotHasKey('user', $_SESSION);
        $this->assertSame('', $_SESSION['navbar']);
        $this->assertNotNull($this->memberColumn(42, 'LastSignOut'));
    }

    public function testSignOutForgetsOnlyTheCurrentDevice(): void
    {
        $_SESSION['user'] = 'user@example.com';
        $this->givenMember(id: 42);
        $this->givenRememberToken(42, 'laptop-token');
        $this->givenRememberToken(42, 'phone-token');

        $this->makeService()->signOut('laptop-token');

        $this->assertSame(1, $this->rememberTokenCount(42));
        $this->assertNull($this->makeService()->handleRememberMeLogin('laptop-token'));
        $this->assertNotNull($this->makeService()->handleRememberMeLogin('phone-token'));
    }

    // -------------------------------------------------------------------------
    // resetPassword
    // -------------------------------------------------------------------------

    public function testResetPasswordFailsWhenTokenUnknown(): void
    {
        $this->assertFalse(
            $this->makeService()->resetPassword('unknown-token', 'newpassword')
        );
    }

    public function testResetPasswordFailsWhenTokenExpired(): void
    {
        $this->givenMember(
            id: 42,
            token: 'expired-token',
            tokenCreatedAt: (new DateTime('-2 hours'))->format('Y-m-d H:i:s'),
        );
        $passwordBefore = $this->memberColumn(42, 'Password');

        $this->assertFalse(
            $this->makeService()->resetPassword('expired-token', 'newpassword')
        );
        $this->assertSame($passwordBefore, $this->memberColumn(42, 'Password'));
    }

    public function testResetPasswordSuccess(): void
    {
        $this->givenMember(
            id: 42,
            token: 'valid-token',
            tokenCreatedAt: (new DateTime())->format('Y-m-d H:i:s'),
        );
        $this->givenRememberToken(42, 'laptop-token');
        $passwordBefore = $this->memberColumn(42, 'Password');

        $this->assertTrue(
            $this->makeService()->resetPassword('valid-token', 'newpassword123')
        );

        // A new password signs the member out of every remembered browser and device
        $this->assertSame(0, $this->rememberTokenCount(42));

        $passwordAfter = $this->memberColumn(42, 'Password');
        $this->assertIsString($passwordAfter);
        $this->assertNotSame($passwordBefore, $passwordAfter);
        $this->assertNotSame('newpassword123', $passwordAfter);
        $this->assertNull($this->memberColumn(42, 'Token'));
        $this->assertNull($this->memberColumn(42, 'TokenCreatedAt'));
    }

    // -------------------------------------------------------------------------
    // prepareForgotPasswordEmail
    // -------------------------------------------------------------------------

    public function testPrepareForgotPasswordEmailThrowsWhenEmailUnknown(): void
    {
        $this->expectException(EmailException::class);

        $this->makeService()->prepareForgotPasswordEmail('unknown@example.com');
    }

    public function testPrepareForgotPasswordEmailThrowsWhenIndividualIsNotAMember(): void
    {
        $this->givenIndividualWithoutMember(7, 'contact@example.com');

        $this->expectException(EmailException::class);

        $this->makeService()->prepareForgotPasswordEmail('contact@example.com');
    }

    public function testPrepareForgotPasswordEmailStoresTokenAndBuildsMessage(): void
    {
        $this->givenMember(id: 42);

        $message = $this->makeService()->prepareForgotPasswordEmail('user@example.com');

        $this->assertSame('user@example.com', $message->to);
        $this->assertSame('email.forgot_password.subject', $message->subject);
        $this->assertStringContainsString('email.forgot_password.body', $message->body);
        $this->assertStringContainsString('https://myclub.test/user/setPassword/', $message->body);

        $token = $this->memberColumn(42, 'Token');
        $this->assertIsString($token);
        $this->assertSame(64, strlen($token));
        $this->assertNotNull($this->memberColumn(42, 'TokenCreatedAt'));
    }
}
