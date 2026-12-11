<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V118ToV119Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Virtual addresses (@myclub.foo): no e-mail is sent, the password is set by a person manager
-- or changed by the signed-in member from the account page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('message_password_reset_virtual',
    'This address is virtual: no e-mail can be sent to it.
        Ask a person manager to set your password, or change it from your account if you are signed in.',
    'Cette adresse est virtuelle : aucun courriel ne peut lui être envoyé.
        Demandez à un gestionnaire de personnes de définir votre mot de passe, ou modifiez-le depuis votre compte si vous êtes connecté.',
    'Ten adres jest wirtualny: nie można na niego wysłać wiadomości e-mail.
        Poproś menedżera osób o ustawienie hasła lub zmień je w swoim koncie, jeśli jesteś zalogowany.'),
('account.password.change_button',
    'Change my password', 'Modifier mon mot de passe', 'Zmień moje hasło'),
('account.password.current',
    'Current password', 'Mot de passe actuel', 'Obecne hasło'),
('account.password.new',
    'New password', 'Nouveau mot de passe', 'Nowe hasło'),
('account.password.invalid',
    'The password must contain at least 6 characters',
    'Le mot de passe doit contenir au moins 6 caractères',
    'Hasło musi zawierać co najmniej 6 znaków'),
('account.password.submit',
    'Save the new password', 'Enregistrer le nouveau mot de passe', 'Zapisz nowe hasło'),
('account.password.changed',
    'Your password has been changed.', 'Votre mot de passe a été modifié.', 'Twoje hasło zostało zmienione.'),
('account.password.manager.title',
    'Password', 'Mot de passe', 'Hasło'),
('account.password.manager.note',
    'This member has a virtual address: no e-mail can be sent to it.
        Choose a password and give it to the member, who can then change it from his account.',
    'Cet adhérent a une adresse virtuelle : aucun courriel ne peut lui être envoyé.
        Choisissez un mot de passe et communiquez-le à l''adhérent, qui pourra ensuite le modifier depuis son compte.',
    'Ten członek ma adres wirtualny: nie można na niego wysłać wiadomości e-mail.
        Wybierz hasło i przekaż je członkowi, który może je następnie zmienić w swoim koncie.'),
('account.password.manager.submit',
    'Set the password', 'Définir le mot de passe', 'Ustaw hasło'),
('account.password.manager.done',
    'The password has been set. Give it to the member.', 
    'Le mot de passe est défini. Communiquez-le à l''adhérent.', 
    'Hasło zostało ustawione. Przekaż je członkowi.');

-- Route help texts of the two new routes, copied from the routes of the same kind (update actions)
-- PersonController.editSave -> PersonController.setPassword
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL)
SELECT
    REPLACE(Name, 'editSave', 'setPassword'),
    REPLACE(en_US, 'editSave', 'setPassword'),
    REPLACE(fr_FR, 'editSave', 'setPassword'),
    REPLACE(pl_PL, 'editSave', 'setPassword')
FROM Languages
WHERE Name = 'designer.routes.help.PersonController.editSave';

-- UserAccountController.accountSave -> UserAccountController.changePassword
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL)
SELECT
    REPLACE(Name, 'accountSave', 'changePassword'),
    REPLACE(en_US, 'accountSave', 'changePassword'),
    REPLACE(fr_FR, 'accountSave', 'changePassword'),
    REPLACE(pl_PL, 'accountSave', 'changePassword')
FROM Languages
WHERE Name = 'designer.routes.help.UserAccountController.accountSave';
SQL);

        return 119;
    }
}
