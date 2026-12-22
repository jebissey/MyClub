<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V134ToV135Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- The accounts filter lists active accounts, deactivated accounts or all accounts
DELETE FROM Languages WHERE Name = 'communication.index.deactivated_accounts';
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('communication.index.accounts', 'Accounts', 'Comptes', 'Konta'),
('communication.index.filter_active', 'Active', 'Actifs', 'Aktywne'),
('communication.index.filter_deactivated', 'Deactivated', 'Désactivés', 'Dezaktywowane');
UPDATE Languages SET
    en_US = replace(
        en_US,
        '<strong>Disabled accounts</strong><p class="text-muted small mb-0">'
            || 'Include or exclude members whose accounts have been deactivated.</p>',
        '<strong>Accounts</strong><p class="text-muted small mb-0">'
            || 'Choose which accounts to include: active only (default), deactivated only, or all.</p>'
    ),
    fr_FR = replace(
        fr_FR,
        '<strong>Comptes désactivés</strong><p class="text-muted small mb-0">'
            || 'Incluez ou excluez les membres dont le compte a été désactivé.</p>',
        '<strong>Comptes</strong><p class="text-muted small mb-0">'
            || 'Choisissez les comptes à inclure : actifs seulement (par défaut), désactivés seulement, ou tous.</p>'
    ),
    pl_PL = replace(
        pl_PL,
        '<strong>Dezaktywowane konta</strong><p class="text-muted small mb-0">'
            || 'Uwzględnij lub wyklucz członków z dezaktywowanymi kontami.</p>',
        '<strong>Konta</strong><p class="text-muted small mb-0">'
            || 'Wybierz, które konta uwzględnić: tylko aktywne (domyślnie), tylko dezaktywowane lub wszystkie.</p>'
    )
WHERE Name = 'Help_Communication';
-- Route help of CommunicationController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.CommunicationController.edit',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Communication manager (isCommunicationManager)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">The Communication Manager page: write an e-mail and send it to a selection of members.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Communication manager</strong> authorization (granted through a group). The HTTP method is
        checked first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A
        visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the
        requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field. The page only reads the signed-in user and the <code>contactEmail</code>
        and <code>emailFromName</code> settings. The filters and the message are sent afterwards by the API routes below.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0"><p class="mb-2">A two-column page whose lists and gauges are loaded through the API routes listed below:</p><ul
        class="mb-0"><li><strong>Filters</strong> (<em>Filter members</em>): <em>Group</em>, <em>Password</em> (created / not created),
        <em>Presentation</em> (filled / not filled), <em>In the public map</em> (yes / no) and <em>Accounts</em> (<em>Active</em> /
        <em>Deactivated</em> / <em>All</em>; Active by default). <em>Refresh</em> loads the member list (nothing is loaded when the page
        opens) and <em>Select all</em> checks or unchecks every listed member. Only members who have an e-mail address are
        listed.</li><li><strong>Message</strong>: <em>Subject</em> (255 characters at most) and <em>Content</em> (rich-text
        editor).</li><li><strong>Top bar</strong>: the <em>Today</em> and <em>This month</em> sending-quota gauges, the number of checked
        recipients, the <em>Reply to</em> list, the <em>Send a test to myself</em> and <em>Send</em> buttons, the e-mail templates button
        and the help icon.</li><li><strong><em>Reply to</em></strong>: <em>No reply</em> (a <code>noreply@</code> address on the domain of
        the sending address), <em>Sending address</em> or <em>My address</em>; the last two only appear when the matching address is
        known.</li><li><strong><em>Send a test to myself</em></strong> sends the message to the signed-in user only and counts as one sent
        e-mail in the quota. <strong><em>Send</em></strong> is enabled only when at least one recipient is checked and no quota is reached;
        after confirmation the recipients are put in blind copy (Bcc), then the subject, the content and the selection are
        cleared.</li><li><strong><em>Email templates</em></strong> (dialog): contact address, sender name shown in outgoing messages, and
        the subject and body of each template (new article alert, event invitation, forgot password, registration link) with the list of
        variable fields. The contact address and the sender name are saved when you leave the field (✓ or ✗); a template is saved with its
        Save button.</li></ul></p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Contact address and sender name: an invalid address, or a sender name containing quotes, angle brackets or a
        line break, is refused (✗). An empty sender name means “MyClub”.</li><li>Accounts filter: <em>Active</em> (the default) lists
        active accounts only, <em>Deactivated</em> lists deactivated accounts only and <em>All</em> lists every account.</li><li>Sending is
        refused with an error message when the e-mail server (SMTP) is not configured, when the subject or the content is empty, or when no
        checked recipient has a valid address.</li><li>When the daily or monthly limit of the e-mail server (0 means no limit) would be
        exceeded by the sending, nothing is sent and a message says which limit was hit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/CommunicationController::help">Contextual help (/help/communication)</a></li><li><a
        href="/routes/help/CommunicationApi::getMembers">POST /api/communication/members</a></li><li><a
        href="/routes/help/CommunicationApi::getQuota">GET /api/communication/quota</a></li><li><a
        href="/routes/help/CommunicationApi::sendCommunication">POST /api/communication/send</a></li><li><a
        href="/routes/help/CommunicationApi::updateContactEmail">POST /api/communication/contact-email</a></li><li><a
        href="/routes/help/CommunicationApi::updateFromName">POST /api/communication/from-name</a></li><li><a
        href="/routes/help/EmailTemplateApi::getTemplates">GET /api/communication/email-templates</a></li><li><a
        href="/routes/help/EmailTemplateApi::saveTemplate">POST /api/communication/email-templates</a></li></ul>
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
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire de communication (isCommunicationManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page du gestionnaire de communication : permet de rédiger un e-mail et de l’envoyer à une sélection de membres.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Gestionnaire de communication</strong> (attribuée via un groupe). La
        méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403
        Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté
        automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire. La page lit seulement l’utilisateur connecté et les réglages
        <code>contactEmail</code> et <code>emailFromName</code>. Les filtres et le message sont envoyés ensuite par les routes API
        ci-dessous.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0"><p class="mb-2">Une page en deux colonnes dont les listes et les jauges sont chargées par les routes API citées plus
        bas :</p><ul class="mb-0"><li><strong>Filtres</strong> (<em>Filtrer les membres</em>) : <em>Groupe</em>, <em>Mot de passe</em>
        (créé / non créé), <em>Présentation</em> (renseignée / non renseignée), <em>Dans la carte publique</em> (oui / non) et
        <em>Comptes</em> (<em>Actifs</em> / <em>Désactivés</em> / <em>Tous</em> ; Actifs par défaut). <em>Actualiser</em> charge la liste
        des membres (rien n’est chargé à l’ouverture de la page) et <em>Tout sél.</em> coche ou décoche tous les membres listés. Seuls les
        membres qui ont une adresse e-mail sont listés.</li><li><strong>Message</strong> : <em>Objet</em> (255 caractères au plus) et
        <em>Contenu</em> (éditeur de texte enrichi).</li><li><strong>Barre du haut</strong> : les jauges de quota d’envoi
        <em>Aujourd''hui</em> et <em>Ce mois</em>, le nombre de destinataires cochés, la liste <em>Répondre à</em>, les boutons
        <em>M''envoyer un test</em> et <em>Envoyer</em>, le bouton des modèles d’e-mails et l’icône d’aide.</li><li><strong><em>Répondre
        à</em></strong> : <em>Pas de réponse</em> (une adresse <code>noreply@</code> sur le domaine de l’adresse d’envoi), <em>Adresse
        d''envoi</em> ou <em>Mon adresse</em> ; les deux derniers choix n’apparaissent que si l’adresse correspondante est
        connue.</li><li><strong><em>M''envoyer un test</em></strong> envoie le message au seul utilisateur connecté et compte pour un envoi
        dans le quota. <strong><em>Envoyer</em></strong> n’est actif que si au moins un destinataire est coché et qu’aucun quota n’est
        atteint ; après confirmation, les destinataires sont mis en copie cachée (Cci), puis l’objet, le contenu et la sélection sont
        vidés.</li><li><strong><em>Modèles d''e-mails</em></strong> (fenêtre) : adresse de contact, nom de l’expéditeur affiché dans les
        messages, et objet et corps de chaque modèle (alerte nouvel article, invitation à un événement, mot de passe oublié, lien
        d’inscription) avec la liste des champs variables. L’adresse de contact et le nom sont enregistrés en quittant le champ (✓ ou ✗) ;
        un modèle est enregistré avec son bouton Enregistrer.</li></ul></p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Adresse de contact et nom de l’expéditeur : une adresse invalide, ou un nom contenant des guillemets, des
        chevrons ou un saut de ligne, est refusé (✗). Un nom d’expéditeur vide donne « MyClub ».</li><li>Filtre Comptes : <em>Actifs</em>
        (valeur par défaut) ne liste que les comptes actifs, <em>Désactivés</em> que les comptes désactivés et <em>Tous</em> tous les
        comptes.</li><li>L’envoi est refusé avec un message d’erreur si le serveur e-mail (SMTP) n’est pas configuré, si l’objet ou le
        contenu est vide, ou si aucun destinataire coché n’a d’adresse valide.</li><li>Si l’envoi dépasserait la limite journalière ou
        mensuelle du serveur e-mail (0 signifie sans limite), rien n’est envoyé et un message indique la limite atteinte.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/CommunicationController::help">Aide contextuelle (/help/communication)</a></li><li><a
        href="/routes/help/CommunicationApi::getMembers">POST /api/communication/members</a></li><li><a
        href="/routes/help/CommunicationApi::getQuota">GET /api/communication/quota</a></li><li><a
        href="/routes/help/CommunicationApi::sendCommunication">POST /api/communication/send</a></li><li><a
        href="/routes/help/CommunicationApi::updateContactEmail">POST /api/communication/contact-email</a></li><li><a
        href="/routes/help/CommunicationApi::updateFromName">POST /api/communication/from-name</a></li><li><a
        href="/routes/help/EmailTemplateApi::getTemplates">GET /api/communication/email-templates</a></li><li><a
        href="/routes/help/EmailTemplateApi::saveTemplate">POST /api/communication/email-templates</a></li></ul>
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
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer komunikacji (isCommunicationManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Strona menedżera komunikacji: pozwala napisać e-mail i wysłać go do wybranych członków.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Menedżer komunikacji</strong> (nadawanym przez grupę). Najpierw sprawdzana jest
        metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza. Strona odczytuje tylko zalogowanego użytkownika oraz ustawienia
        <code>contactEmail</code> i <code>emailFromName</code>. Filtry i wiadomość są wysyłane później przez trasy API poniżej.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0"><p class="mb-2">Strona w dwóch kolumnach, której listy i wskaźniki są ładowane przez trasy API wymienione
        niżej:</p><ul class="mb-0"><li><strong>Filtry</strong> (<em>Filtruj członków</em>): <em>Grupa</em>, <em>Hasło</em> (utworzone /
        nieutworzone), <em>Prezentacja</em> (wypełniona / niewypełniona), <em>Na publicznej mapie</em> (tak / nie) i <em>Konta</em>
        (<em>Aktywne</em> / <em>Dezaktywowane</em> / <em>Wszystkie</em>; domyślnie Aktywne). <em>Odśwież</em> ładuje listę członków (przy
        otwarciu strony nic nie jest ładowane), a <em>Zaznacz wszystko</em> zaznacza lub odznacza wszystkich wymienionych członków. Na
        liście są tylko członkowie z adresem e-mail.</li><li><strong>Wiadomość</strong>: <em>Temat</em> (najwyżej 255 znaków) i
        <em>Treść</em> (edytor tekstu sformatowanego).</li><li><strong>Górny pasek</strong>: wskaźniki limitu wysyłki <em>Dzisiaj</em> i
        <em>Ten miesiąc</em>, liczba zaznaczonych odbiorców, lista <em>Odpowiedz do</em>, przyciski <em>Wyślij test do mnie</em> i
        <em>Wyślij</em>, przycisk szablonów e-maili oraz ikona pomocy.</li><li><strong><em>Odpowiedz do</em></strong>: <em>Brak
        odpowiedzi</em> (adres <code>noreply@</code> w domenie adresu nadawcy), <em>Adres nadawcy</em> lub <em>Mój adres</em>; dwie
        ostatnie opcje pojawiają się tylko wtedy, gdy odpowiedni adres jest znany.</li><li><strong><em>Wyślij test do mnie</em></strong>
        wysyła wiadomość wyłącznie do zalogowanego użytkownika i liczy się jako jedna wysyłka w limicie. <strong><em>Wyślij</em></strong>
        jest aktywny tylko wtedy, gdy zaznaczono co najmniej jednego odbiorcę i żaden limit nie jest wyczerpany; po potwierdzeniu odbiorcy
        są w ukrytej kopii (UDW), a następnie temat, treść i zaznaczenie są czyszczone.</li><li><strong><em>Szablony e-maili</em></strong>
        (okno): adres kontaktowy, nazwa nadawcy widoczna w wiadomościach oraz temat i treść każdego szablonu (alert o nowym artykule,
        zaproszenie na wydarzenie, zapomniane hasło, link rejestracyjny) z listą pól zmiennych. Adres kontaktowy i nazwę nadawcy zapisuje
        się po opuszczeniu pola (✓ lub ✗); szablon zapisuje się przyciskiem Zapisz.</li></ul></p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Adres kontaktowy i nazwa nadawcy: nieprawidłowy adres albo nazwa zawierająca cudzysłowy, nawiasy ostre lub
        podział wiersza jest odrzucana (✗). Pusta nazwa nadawcy oznacza „MyClub”.</li><li>Filtr Konta: <em>Aktywne</em> (domyślnie)
        wyświetla tylko aktywne konta, <em>Dezaktywowane</em> tylko konta dezaktywowane, a <em>Wszystkie</em> wszystkie
        konta.</li><li>Wysyłka jest odrzucana z komunikatem o błędzie, gdy serwer e-mail (SMTP) nie jest skonfigurowany, gdy temat lub
        treść są puste albo gdy żaden zaznaczony odbiorca nie ma prawidłowego adresu.</li><li>Gdy wysyłka przekroczyłaby dzienny lub
        miesięczny limit serwera e-mail (0 oznacza brak limitu), nic nie jest wysyłane, a komunikat wskazuje, który limit został
        osiągnięty.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/CommunicationController::help">Pomoc kontekstowa (/help/communication)</a></li><li><a
        href="/routes/help/CommunicationApi::getMembers">POST /api/communication/members</a></li><li><a
        href="/routes/help/CommunicationApi::getQuota">GET /api/communication/quota</a></li><li><a
        href="/routes/help/CommunicationApi::sendCommunication">POST /api/communication/send</a></li><li><a
        href="/routes/help/CommunicationApi::updateContactEmail">POST /api/communication/contact-email</a></li><li><a
        href="/routes/help/CommunicationApi::updateFromName">POST /api/communication/from-name</a></li><li><a
        href="/routes/help/EmailTemplateApi::getTemplates">GET /api/communication/email-templates</a></li><li><a
        href="/routes/help/EmailTemplateApi::saveTemplate">POST /api/communication/email-templates</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.CommunicationController.help',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Communication manager (isCommunicationManager)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the Communication Manager, in the language of the current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Communication manager</strong> authorization (granted through a group). The HTTP method is
        checked first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A
        visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the
        requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: the server reads no URL parameter, no query string and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_Communication</code> and a back button that returns
        to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message “Help article not found” is shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/CommunicationController::edit">Communication Manager (/communication)</a></li></ul>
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
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire de communication (isCommunicationManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle du gestionnaire de communication, dans la langue de l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Gestionnaire de communication</strong> (attribuée via un groupe). La
        méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403
        Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté
        automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_Communication</code> et un bouton de retour vers la
        page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à la
        place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/CommunicationController::edit">Gestionnaire de communication (/communication)</a></li></ul>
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
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer komunikacji (isCommunicationManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej menedżera komunikacji w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Menedżer komunikacji</strong> (nadawanym przez grupę). Najpierw sprawdzana jest
        metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje ani parametrów adresu URL, ani ciągu zapytania, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_Communication</code> i przyciskiem powrotu do poprzedniej
        strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, zamiast niego wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/CommunicationController::edit">Menedżer komunikacji (/communication)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 135;
    }
}
