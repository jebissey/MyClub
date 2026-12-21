<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V131ToV132Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- ============================================================
-- Email templates (subject + body) – editable from Communication
-- Placeholders: {link}, {name}, {eventSummary}, {description},
--               {location}, {date}, {nickname}, {articleLink},
--               {unsubscribeLink}
-- ============================================================

-- Registration link (contact → event)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('email.registration_link.subject',
 'Registration link for {eventSummary}',
 'Lien d''inscription pour {eventSummary}',
 'Link rejestracyjny do {eventSummary}'),
('email.registration_link.body',
 'Hello {name},

Here is your registration link for the event « {eventSummary} »:

{link}

Best regards.',
 'Bonjour {name},

Voici le lien d''inscription pour l''événement « {eventSummary} » :

{link}

Cordialement.',
 'Cześć {name},

Oto link rejestracyjny do wydarzenia « {eventSummary} »:

{link}

Pozdrawiamy.');

-- Forgot password (already partially used via auth.forgot_password.*)
-- Kept under email.* for the Communication editor; auth keys can alias later if needed.
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('email.forgot_password.subject',
 'Password reset',
 'Réinitialisation du mot de passe',
 'Resetowanie hasła'),
('email.forgot_password.body',
 'You requested a password reset. Click the link below (valid for 1 hour):

{link}

If you did not request this, you can ignore this message.',
 'Vous avez demandé la réinitialisation de votre mot de passe. Cliquez sur le lien ci-dessous (valable 1 heure) :

{link}

Si vous n''êtes pas à l''origine de cette demande, ignorez ce message.',
 'Poprosiłeś o reset hasła. Kliknij poniższy link (ważny przez 1 godzinę):

{link}

Jeśli to nie Ty, zignoruj tę wiadomość.');

-- Event invitation (guest)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('email.event_invitation.subject',
 'Invitation to the event: {eventSummary}',
 'Invitation à l''événement : {eventSummary}',
 'Zaproszenie na wydarzenie: {eventSummary}'),
('email.event_invitation.body',
 'Hello{nickname},

You are invited to the following event:

Title: {eventSummary}
Description: {description}
Location: {location}
Date: {date}

To confirm your participation, click the link below:
{link}

Best regards,
The organisers',
 'Bonjour{nickname},

Vous êtes invité(e) à participer à l''événement suivant :

Titre : {eventSummary}
Description : {description}
Lieu : {location}
Date : {date}

Pour confirmer votre participation, cliquez sur le lien suivant :
{link}

Cordialement,
L''équipe des animateurs',
 'Cześć{nickname},

Zapraszamy Cię na następujące wydarzenie:

Tytuł: {eventSummary}
Opis: {description}
Miejsce: {location}
Data: {date}

Aby potwierdzić udział, kliknij poniższy link:
{link}

Pozdrawiamy,
Zespół organizatorów');

-- New article alert
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('email.article_alert.subject',
 'New article on the site',
 'Nouvel article sur le site',
 'Nowy artykuł na stronie'),
('email.article_alert.body',
 'A new article has been published.

{articleLink}

To manage your notification preferences:
{unsubscribeLink}',
 'Un nouvel article a été publié.

{articleLink}

Pour gérer vos préférences de notification :
{unsubscribeLink}',
 'Opublikowano nowy artykuł.

{articleLink}

Aby zarządzać preferencjami powiadomień:
{unsubscribeLink}');

-- ============================================================
-- UI labels for the Communication « Email templates » dialog
-- ============================================================
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('communication.email_templates.button',
 'Email templates',
 'Modèles d''e-mails',
 'Szablony e-maili'),
('communication.email_templates.title',
 'Edit email templates',
 'Modifier les modèles d''e-mails',
 'Edytuj szablony e-maili'),
('communication.email_templates.select.label',
 'Template',
 'Modèle',
 'Szablon'),
('communication.email_templates.subject.label',
 'Subject',
 'Objet',
 'Temat'),
('communication.email_templates.body.label',
 'Body',
 'Corps',
 'Treść'),
('communication.email_templates.placeholders.help',
 'Available placeholders: {placeholders}',
 'Placeholders disponibles : {placeholders}',
 'Dostępne placeholdery: {placeholders}'),
('communication.email_templates.save',
 'Save',
 'Enregistrer',
 'Zapisz'),
('communication.email_templates.cancel',
 'Cancel',
 'Annuler',
 'Anuluj'),
('communication.email_templates.saved',
 'Template saved.',
 'Modèle enregistré.',
 'Szablon zapisany.'),
('communication.email_templates.error',
 'Unable to save the template.',
 'Impossible d''enregistrer le modèle.',
 'Nie udało się zapisać szablonu.'),

-- Template display names (for the select)
('communication.email_templates.registration_link',
 'Registration link',
 'Lien d''inscription',
 'Link rejestracyjny'),
('communication.email_templates.forgot_password',
 'Forgot password',
 'Mot de passe oublié',
 'Zapomniane hasło'),
('communication.email_templates.event_invitation',
 'Event invitation',
 'Invitation à un événement',
 'Zaproszenie na wydarzenie'),
('communication.email_templates.article_alert',
 'New article alert',
 'Alerte nouvel article',
 'Powiadomienie o nowym artykule');

DELETE FROM Languages WHERE Name IN (
    'auth.forgot_password.email.body',
    'auth.forgot_password.email.subject',
    'event.guest.email.confirm',
    'event.guest.email.date',
    'event.guest.email.description',
    'event.guest.email.greeting',
    'event.guest.email.greeting_named',
    'event.guest.email.invited',
    'event.guest.email.location',
    'event.guest.email.regards',
    'event.guest.email.subject',
    'event.guest.email.team',
    'event.guest.email.title'
);

SQL);

        return 132;
    }
}
