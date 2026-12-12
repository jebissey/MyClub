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

-- Volunteer hours page (PersonManager menu button + page labels)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('navbar.person_manager.volunteerHours',
    'Volunteer hours', 'Heures de bénévolat', 'Godziny wolontariatu'),
('volunteer_hours.title',
    'Volunteer hours', 'Heures de bénévolat', 'Godziny wolontariatu'),
('volunteer_hours.from',
    'From', 'Du', 'Od'),
('volunteer_hours.to',
    'To', 'Au', 'Do'),
('volunteer_hours.filter',
    'Show', 'Afficher', 'Pokaż'),
('volunteer_hours.last_name',
    'Last name', 'Nom', 'Nazwisko'),
('volunteer_hours.first_name',
    'First name', 'Prénom', 'Imię'),
('volunteer_hours.events',
    'Events', 'Événements', 'Wydarzenia'),
('volunteer_hours.hours',
    'Hours', 'Heures', 'Godziny'),
('volunteer_hours.grand_total',
    'Grand total', 'Grand total', 'Suma całkowita'),
('volunteer_hours.empty',
    'No volunteer hours for this period.',
    'Aucune heure de bénévolat sur cette période.',
    'Brak godzin wolontariatu w tym okresie.');

-- Volunteer hours detail page for the signed-in member (User menu)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('user_volunteer_hours.title',
    'My volunteer hours', 'Mes heures de bénévolat', 'Moje godziny wolontariatu'),
('user_volunteer_hours.from',
    'From', 'Du', 'Od'),
('user_volunteer_hours.to',
    'To', 'Au', 'Do'),
('user_volunteer_hours.filter',
    'Show', 'Afficher', 'Pokaż'),
('user_volunteer_hours.empty',
    'No volunteer hours for this period.',
    'Aucune heure de bénévolat sur cette période.',
    'Brak godzin wolontariatu w tym okresie.'),
('user_volunteer_hours.date',
    'Date', 'Date', 'Data'),
('user_volunteer_hours.event_title',
    'Event', 'Événement', 'Wydarzenie'),
('user_volunteer_hours.location',
    'Location', 'Lieu', 'Miejsce'),
('user_volunteer_hours.duration',
    'Duration', 'Durée', 'Czas trwania'),
('user_volunteer_hours.grand_total',
    'Grand total', 'Grand total', 'Suma całkowita');

-- Route help texts for the two volunteer hours pages
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.VolunteerHoursController.index',
    'Display volunteer hours aggregated by event manager, for a chosen period.',
    'Affiche les heures de bénévolat agrégées par gestionnaire d''événements, sur une période choisie.',
    'Wyświetla godziny wolontariatu zsumowane według menedżera wydarzeń dla wybranego okresu.'),
('designer.routes.help.UserVolunteerHoursController.index',
    'Display the signed-in member''s volunteer hours, sorted by date, for a chosen period.',
    'Affiche les heures de bénévolat du membre connecté sur une période choisie, classées par date.',
    'Wyświetla godziny wolontariatu zalogowanego członka z wybranego okresu, posortowane według daty.');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_AllVolunteerHours',
 '<div class="container mt-4" style="max-width: 720px;"><p>TODO</p></div>',
 '<div class="container mt-4" style="max-width: 720px;"><p>TODO</p></div>',
 '<div class="container mt-4" style="max-width: 720px;"><p>TODO</p></div>');

 -- Route help text of the volunteer hours help page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.VolunteerHoursController.help',
    'Displays the help of the volunteer hours page.',
    'Affiche l''aide de la page des heures de bénévolat.',
    'Wyświetla pomoc strony godzin wolontariatu.');
SQL);

        return 119;
    }
}
