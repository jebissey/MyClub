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

-- Sender display name (CommunicationManager)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('communication.index.from_name_label',
 'Sender name shown in outgoing messages',
 'Nom de l''expéditeur affiché dans les messages',
 'Nazwa nadawcy wyświetlana w wiadomościach'),
('communication.index.from_name_help',
 'Leave empty to use « MyClub ». Independent of the club PWA name.',
 'Laissez vide pour utiliser « MyClub ». Indépendant du nom PWA du club.',
 'Pozostaw puste, aby użyć « MyClub ». Niezależne od nazwy PWA klubu');

 -- Route help: CommunicationApi.updateFromName
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.CommunicationApi.updateFromName',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Communication manager</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves the sender display name used in outgoing e-mails (setting <code>emailFromName</code>).
        Independent of the club PWA name.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Signed-in members with the <strong>Communication manager</strong> role.
        Otherwise: <em>403 Forbidden</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">JSON body: <code>value</code> (string; empty restores the default « MyClub »).
        Max. 78 characters; no header-injection characters (<code>CR</code>, <code>LF</code>, quotes,
        <code>&lt;</code>, <code>&gt;</code>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">JSON <code>{success, message, data}</code>.
        The name is applied on the next send via <code>EmailService</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">Invalid body: <em>400</em>.
        Forbidden characters or name too long: <em>400</em>. Not connected or wrong role: <em>403</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/CommunicationApi::updateContactEmail">POST /api/communication/contact-email</a></li>
        <li><a href="/routes/help/CommunicationApi::sendCommunication">POST /api/communication/send</a></li>
      </ul>
    </div>
  </div>
</div>',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Gestionnaire de communication</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre le nom d''expéditeur affiché dans les e-mails sortants (paramètre <code>emailFromName</code>).
        Indépendant du nom PWA du club.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l''utiliser</h6>
      <p class="mb-0">Les membres connectés ayant le rôle <strong>Gestionnaire de communication</strong>.
        Sinon : <em>403 Accès interdit</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Corps JSON : <code>value</code> (chaîne ; vide pour revenir à « MyClub »).
        Max. 78 caractères ; pas de caractères d''injection d''en-tête (<code>CR</code>, <code>LF</code>,
        guillemets, <code>&lt;</code>, <code>&gt;</code>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">JSON <code>{success, message, data}</code>.
        Le nom est pris en compte au prochain envoi via <code>EmailService</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Corps invalide : <em>400</em>.
        Caractères interdits ou nom trop long : <em>400</em>. Non connecté ou mauvais rôle : <em>403</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/CommunicationApi::updateContactEmail">POST /api/communication/contact-email</a></li>
        <li><a href="/routes/help/CommunicationApi::sendCommunication">POST /api/communication/send</a></li>
      </ul>
    </div>
  </div>
</div>',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Menedżer komunikacji</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje nazwę nadawcy wyświetlaną w wychodzących e-mailach (ustawienie <code>emailFromName</code>).
        Niezależne od nazwy PWA klubu.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Zalogowani członkowie z rolą <strong>Menedżer komunikacji</strong>.
        W przeciwnym razie: <em>403 Brak dostępu</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Treść JSON: <code>value</code> (łańcuch; pusty przywraca domyślne « MyClub »).
        Maks. 78 znaków; bez znaków wstrzykiwania nagłówków (<code>CR</code>, <code>LF</code>,
        cudzysłowy, <code>&lt;</code>, <code>&gt;</code>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">JSON <code>{success, message, data}</code>.
        Nazwa jest używana przy następnym wysłaniu przez <code>EmailService</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Nieprawidłowa treść: <em>400</em>. Zabronione znaki lub zbyt długa nazwa: <em>400</em>.
        Brak logowania lub zła rola: <em>403</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/CommunicationApi::updateContactEmail">POST /api/communication/contact-email</a></li>
        <li><a href="/routes/help/CommunicationApi::sendCommunication">POST /api/communication/send</a></li>
      </ul>
    </div>
  </div>
</div>');
 
SQL);

        return 134;
    }
}
