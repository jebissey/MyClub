<?php

declare(strict_types=1);

namespace tests\models;

use PDOStatement;

class MemberDataHelperTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        // Individual columns read/filtered on in findForSignIn(), findByRememberTokenHash(),
        // findBasicByEmail(), recordSignOutByEmail(), getActiveMemberEmails(),
        // getActiveMembersBasicInfo()
        $this->assertColumnsExist($pdo, 'Individual', [
            'Id',
            'Email',
            'FirstName',
            'LastName',
            'NickName',
            'Avatar',
        ]);

        // Member columns read/written across all methods (findForSignIn, findByRememberTokenHash,
        // findBasicByEmail, findByResetToken, recordSignIn, recordSignOutByEmail,
        // setResetToken, finalizeReset, isContact, getActiveMemberEmails,
        // getActiveMembersBasicInfo)
        $this->assertColumnsExist($pdo, 'Member', [
            'Id',
            'Password',
            'Inactivated',
            'UseGravatar',
            'Alert',
            'Token',
            'TokenCreatedAt',
            'LastSignIn',
            'LastSignOut',
        ]);

        // Contact: findByRememberTokenHash() and isContact() tell a contact from a member
        $this->assertColumnsExist($pdo, 'Contact', [
            'Id',
        ]);

        // RememberToken: findByRememberTokenHash(), addRememberToken(), deleteRememberTokenByHash(),
        // finalizeReset() (one row per browser or device of an individual)
        $this->assertColumnsExist($pdo, 'RememberToken', [
            'Id',
            'IdIndividual',
            'TokenHash',
            'ExpiresAt',
        ]);
    }

    public function testAddRememberTokenSqlIsValidAgainstTemplateSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        $purgeExpired = 'DELETE FROM "RememberToken" WHERE "ExpiresAt" < :now';
        $keepNewest = 'DELETE FROM "RememberToken" WHERE "IdIndividual" = :individual AND "Id" NOT IN '
            . '(SELECT "Id" FROM "RememberToken" WHERE "IdIndividual" = :individual2 ORDER BY "Id" DESC LIMIT 10)';

        $this->assertInstanceOf(PDOStatement::class, $pdo->prepare($purgeExpired));
        $this->assertInstanceOf(PDOStatement::class, $pdo->prepare($keepNewest));
    }

    public function testGetActiveMemberEmailsSqlIsValidAgainstTemplateSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        $sql = "
            SELECT Individual.Email
            FROM Individual
            INNER JOIN Member ON Member.Id = Individual.Id
            WHERE Member.Inactivated = 0
        ";

        $stmt = $pdo->prepare($sql);
        $this->assertInstanceOf(PDOStatement::class, $stmt);
    }

    public function testGetActiveMembersBasicInfoSqlIsValidAgainstTemplateSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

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

        $stmt = $pdo->prepare($sql);
        $this->assertInstanceOf(PDOStatement::class, $stmt);
    }
}
