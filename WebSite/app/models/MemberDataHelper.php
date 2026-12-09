<?php

declare(strict_types=1);

namespace app\models;

use DateTime;
use PDO;
use app\helpers\Application;
use app\helpers\To;
use app\modules\Common\valueObjects\IdentityRow;
use app\modules\Common\valueObjects\LocatedMemberRow;
use app\modules\Common\valueObjects\MemberBasicRow;
use app\modules\Common\valueObjects\ResetTokenRow;
use app\modules\Common\valueObjects\SignInRow;

/**
 * Data access for sign-in, remember-me and password reset flows.
 * Hides the Individual/Member split and column names from callers
 * (especially AuthenticationService).
 *
 * @phpstan-import-type LocatedMemberRowShape from LocatedMemberRow
 * @phpstan-import-type IndividualShape from IdentityRow
 * @phpstan-import-type JoinedShape from MemberBasicRow
 */
final class MemberDataHelper extends Data
{
    public function __construct(Application $application)
    {
        parent::__construct(
            $application->getPdo(),
            $application->getErrorManager(),
            $application->getPdoForLog()
        );
    }

    /**
     * Merged Individual + Member row, including Password/Inactivated for authentication.
     */
    public function findForSignIn(string $email): SignInRow|false
    {
        /** @var IndividualShape|false $individual */
        $individual = $this->get(
            'Individual',
            ['Email' => $email],
            'Id, Email, FirstName, LastName, NickName, Avatar'
        );
        if ($individual === false) {
            return false;
        }

        /** @var object{Password: string|null, Inactivated: mixed, UseGravatar: mixed, Alert: mixed}|false $member */
        $member = $this->get(
            'Member',
            ['Id' => $individual->Id],
            'Password, Inactivated, UseGravatar, Alert'
        );
        if ($member === false) {
            return false;
        }

        return SignInRow::fromRows($individual, $member);
    }

    /**
     * Identity row of an active member or of a contact, looked up from the hash of a remember-me token.
     * An individual can own several tokens (one per browser or device).
     * Active members and contacts (an Individual with a Contact row and no Member row) are found.
     */
    public function findByRememberTokenHash(string $tokenHash): IdentityRow|false
    {
        /** @var object{IdIndividual: int, ExpiresAt: string}|false $remember */
        $remember = $this->get('RememberToken', ['TokenHash' => $tokenHash], 'IdIndividual, ExpiresAt');
        if ($remember === false || $remember->ExpiresAt < gmdate('Y-m-d H:i:s')) {
            return false;
        }

        /** @var object{Inactivated: mixed}|false $member */
        $member = $this->get('Member', ['Id' => $remember->IdIndividual], 'Inactivated');
        if ($member !== false && (bool) $member->Inactivated) {
            return false;
        }
        if ($member === false && $this->get('Contact', ['Id' => $remember->IdIndividual], 'Id') === false) {
            return false;
        }

        /** @var IndividualShape|false $individual */
        $individual = $this->get(
            'Individual',
            ['Id' => $remember->IdIndividual],
            'Id, Email, FirstName, LastName, NickName, Avatar'
        );

        return $individual === false ? false : IdentityRow::fromIndividual($individual);
    }

    /**
     * Identity row (without Password), for the reset-password email.
     * Returns false if the Individual has no matching Member row.
     */
    public function findBasicByEmail(string $email): IdentityRow|false
    {
        /** @var IndividualShape|false $individual */
        $individual = $this->get(
            'Individual',
            ['Email' => $email],
            'Id, Email, FirstName, LastName, NickName, Avatar'
        );
        if ($individual === false) {
            return false;
        }

        if ($this->get('Member', ['Id' => $individual->Id], 'Id') === false) {
            return false;
        }

        return IdentityRow::fromIndividual($individual);
    }

    /**
     * Member identified by a password-reset token.
     */
    public function findByResetToken(string $token): ResetTokenRow|false
    {
        /** @var object{Id: int, TokenCreatedAt: string|null}|false $row */
        $row = $this->get('Member', ['Token' => $token], 'Id, TokenCreatedAt');

        return $row === false ? false : ResetTokenRow::fromRow($row);
    }

    /**
     * Email of every active (non-inactivated) member, for statistics aggregation.
     *
     * @return list<string>
     */
    public function getActiveMemberEmails(): array
    {
        $sql = "
            SELECT Individual.Email
            FROM Individual
            INNER JOIN Member ON Member.Id = Individual.Id
            WHERE Member.Inactivated = 0
        ";
        $stmt = $this->pdo->query($sql);
        if ($stmt === false) {
            return [];
        }

        return array_values(
            array_map(
                static fn(mixed $email): string => To::str($email),
                $stmt->fetchAll(PDO::FETCH_COLUMN)
            )
        );
    }

    /**
     * Basic identity + presence fields for every active (non-inactivated) member,
     * used by the "who's online" chat feature (ChatApi::getActiveUsers).
     *
     * @return list<MemberBasicRow>
     */
    public function getActiveMembersBasicInfo(): array
    {
        $sql = "
            SELECT
                Individual.Id,
                Individual.NickName,
                Individual.FirstName,
                Individual.LastName,
                Individual.Email,
                Individual.Avatar,
                Member.UseGravatar
            FROM Member
            INNER JOIN Individual ON Individual.Id = Member.Id
            WHERE Member.Inactivated = 0
        ";
        $stmt = $this->pdo->query($sql);
        if ($stmt === false) {
            return [];
        }

        /** @var list<JoinedShape> $rows */
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_map(MemberBasicRow::fromJoinedRow(...), $rows);
    }

    public function recordSignIn(int $id): void
    {
        $this->set('Member', ['LastSignIn' => date('Y-m-d H:i:s')], ['Id' => $id]);
    }

    /**
     * @return bool true if a matching individual was found and updated
     */
    public function recordSignOutByEmail(string $email): bool
    {
        /** @var object{Id: int}|false $individual */
        $individual = $this->get('Individual', ['Email' => $email], 'Id');
        if ($individual === false) {
            return false;
        }

        $this->set('Member', ['LastSignOut' => date('Y-m-d H:i:s')], ['Id' => $individual->Id]);

        return true;
    }

    /**
     * Registers a remember-me token for an individual (member or contact), after removing the
     * expired tokens and keeping at most $maxPerIndividual tokens for this individual (the oldest are dropped).
     */
    public function addRememberToken(int $individualId, string $tokenHash, string $expiresAt, int $maxPerIndividual): void
    {
        $this->set('RememberToken', [
            'IdIndividual' => $individualId,
            'TokenHash' => $tokenHash,
            'ExpiresAt' => $expiresAt,
        ]);
        $this->query('DELETE FROM "RememberToken" WHERE "ExpiresAt" < :now', [':now' => gmdate('Y-m-d H:i:s')]);
        $this->query(
            'DELETE FROM "RememberToken" WHERE "IdIndividual" = :individual AND "Id" NOT IN '
            . '(SELECT "Id" FROM "RememberToken" WHERE "IdIndividual" = :individual2 ORDER BY "Id" DESC LIMIT '
            . max(1, $maxPerIndividual) . ')',
            [':individual' => $individualId, ':individual2' => $individualId]
        );
    }

    /** A contact has a Contact row and no Member row. */
    public function isContact(int $individualId): bool
    {
        return $this->get('Member', ['Id' => $individualId], 'Id') === false
            && $this->get('Contact', ['Id' => $individualId], 'Id') !== false;
    }

    public function deleteRememberTokenByHash(string $tokenHash): void
    {
        $this->delete('RememberToken', ['TokenHash' => $tokenHash]);
    }

    public function setResetToken(int $id, string $token): void
    {
        $this->set(
            'Member',
            [
                'Token'          => $token,
                'TokenCreatedAt' => (new DateTime())->format('Y-m-d H:i:s'),
            ],
            ['Id' => $id]
        );
    }

    public function finalizeReset(int $id, string $hashedPassword): void
    {
        $this->set(
            'Member',
            [
                'Password'       => $hashedPassword,
                'Token'          => null,
                'TokenCreatedAt' => null,
            ],
            ['Id' => $id]
        );
        // A new password signs the member out of every remembered browser and device
        $this->delete('RememberToken', ['IdIndividual' => $id]);
    }
}
