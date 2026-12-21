<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V133ToV134Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Email templates: explanation of the variable fields
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('communication.email_templates.placeholders.title',
 'Variable fields (greyed out: not available in this template)',
 'Champs variables (grisés : non disponibles dans ce modèle)',
 'Pola zmienne (wyszarzone: niedostępne w tym szablonie)'),
('communication.email_templates.placeholders.required',
 'required',
 'obligatoire',
 'wymagane'),
('communication.email_templates.placeholder.articleLink',
 'Link to the new article',
 'Lien vers le nouvel article',
 'Link do nowego artykułu'),
('communication.email_templates.placeholder.date',
 'Date and start time of the event',
 'Date et heure de début de l''événement',
 'Data i godzina rozpoczęcia wydarzenia'),
('communication.email_templates.placeholder.description',
 'Description of the event',
 'Description de l''événement',
 'Opis wydarzenia'),
('communication.email_templates.placeholder.eventSummary',
 'Title of the event',
 'Titre de l''événement',
 'Tytuł wydarzenia'),
('communication.email_templates.placeholder.link',
 'Link to act on: registration, password reset or participation confirmation',
 'Lien d''action : inscription, nouveau mot de passe ou confirmation de participation',
 'Link do działania: rejestracja, reset hasła lub potwierdzenie udziału'),
('communication.email_templates.placeholder.location',
 'Location of the event',
 'Lieu de l''événement',
 'Miejsce wydarzenia'),
('communication.email_templates.placeholder.name',
 'Name entered in the contact form',
 'Nom saisi dans le formulaire de contact',
 'Imię i nazwisko z formularza kontaktowego'),
('communication.email_templates.placeholder.nickname',
 'Nickname of the guest, preceded by a space (empty if unknown)',
 'Surnom de l''invité, précédé d''une espace (vide s''il est inconnu)',
 'Pseudonim gościa poprzedzony spacją (puste, jeśli nieznany)'),
('communication.email_templates.placeholder.root',
 'Address of the website',
 'Adresse du site',
 'Adres strony'),
('communication.email_templates.placeholder.time',
 'Start time of the event',
 'Heure de début de l''événement',
 'Godzina rozpoczęcia wydarzenia'),
('communication.email_templates.placeholder.unsubscribeLink',
 'Link to the notification preferences',
 'Lien vers les préférences de notification',
 'Link do ustawień powiadomień');

DELETE FROM Languages WHERE Name = 'communication.email_templates.placeholders.help';
SQL);

        return 134;
    }
}
