<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V137ToV138Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Hint shown under the SMTP password field once a password is stored
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('emailCredentials.password_keep', 'Leave empty to keep the current password.',
    'Laisser vide pour conserver le mot de passe actuel.', 'Pozostaw puste, aby zachować bieżące hasło.');
-- Route help of CredentialsController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.CredentialsController.sendEmailCredentialsEdit',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Form to choose how the site sends e-mails (PHP mail() or SMTP) and to set the daily and monthly sending limits.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field. The form is filled with the stored values; secrets are never displayed.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li><strong>Sending method</strong>: <em>Native PHP mail()</em> (a warning says that messages may end up in spam or
        be rejected, and that it is recommended for testing only) or <em>SMTP (PHPMailer)</em>.</li><li>With SMTP, the fields <em>SMTP
        Account</em>, <em>Password</em>, <em>SMTP From address</em>, <em>Host</em>, <em>SMTP port</em> and <em>Encryption</em> (TLS on port
        587, SSL on port 465, or None) appear and become mandatory. The password is never displayed: dots show that one is already stored,
        and the field is then optional (an empty field keeps it).</li><li><strong>Limits</strong>: <em>Daily sending limit</em> and
        <em>Monthly sending limit</em>; 0 or empty means unlimited. They feed the quota gauges of the Communication page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The values are stored in <code>Credential.db</code>, a SQLite database separate from the main one.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::sendEmailCredentialsSave">POST
        /sendEmails/saveCredentials</a></li><li><a href="/routes/help/CommunicationController::edit">Communication Manager
        (/communication)</a></li><li><a href="/routes/help/WebmasterController::homeWebmaster">Webmaster home page
        (/webmaster)</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Formulaire pour choisir comment le site envoie les e-mails (mail() de PHP ou SMTP) et fixer les limites d’envoi
        quotidienne et mensuelle.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire. Le formulaire est rempli avec les valeurs enregistrées ; les
        secrets ne sont jamais affichés.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li><strong>Méthode d’envoi</strong> : <em>PHP mail() natif</em> (un avertissement indique que les messages risquent
        d’arriver en spam ou d’être rejetés, et que cette méthode est recommandée uniquement pour les tests) ou <em>SMTP
        (PHPMailer)</em>.</li><li>Avec SMTP, les champs <em>Compte SMTP</em>, <em>Mot de passe</em>, <em>Adresse d’expédition SMTP</em>,
        <em>Hôte</em>, <em>Port SMTP</em> et <em>Chiffrement</em> (TLS sur le port 587, SSL sur le port 465, ou Aucun) apparaissent et
        deviennent obligatoires. Le mot de passe n’est jamais affiché : des points indiquent qu’un mot de passe est déjà enregistré, et le
        champ devient alors facultatif (un champ vide le conserve).</li><li><strong>Limites</strong> : <em>Limite d’envoi quotidienne</em>
        et <em>Limite d’envoi mensuelle</em> ; 0 ou vide signifie illimité. Elles alimentent les jauges de quota de la page
        Communication.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Les valeurs sont enregistrées dans <code>Credential.db</code>, une base SQLite distincte de la base
        principale.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::sendEmailCredentialsSave">POST
        /sendEmails/saveCredentials</a></li><li><a href="/routes/help/CommunicationController::edit">Gestionnaire de communication
        (/communication)</a></li><li><a href="/routes/help/WebmasterController::homeWebmaster">Accueil du webmaster
        (/webmaster)</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Formularz wyboru sposobu wysyłania e-maili przez serwis (mail() PHP lub SMTP) oraz ustawienia dziennego i
        miesięcznego limitu wysyłki.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza. Formularz jest wypełniany zapisanymi wartościami; sekrety nigdy
        nie są wyświetlane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li><strong>Metoda wysyłki</strong>: <em>Natywny mail() PHP</em> (ostrzeżenie informuje, że wiadomości mogą trafiać
        do spamu lub być odrzucane i że metoda jest zalecana wyłącznie do testów) albo <em>SMTP (PHPMailer)</em>.</li><li>Przy SMTP
        pojawiają się i stają się obowiązkowe pola <em>Konto SMTP</em>, <em>Hasło</em>, <em>Adres nadawcy SMTP</em>, <em>Host</em>,
        <em>Port SMTP</em> i <em>Szyfrowanie</em> (TLS na porcie 587, SSL na porcie 465 lub Brak). Hasło nigdy nie jest wyświetlane: kropki
        oznaczają, że jakieś hasło jest już zapisane, a pole jest wtedy opcjonalne (puste pole je
        zachowuje).</li><li><strong>Limity</strong>: <em>Dzienny limit wysyłki</em> i <em>Miesięczny limit wysyłki</em>; 0 lub puste
        oznacza brak limitu. Zasilają wskaźniki limitu na stronie Komunikacja.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Wartości są zapisywane w <code>Credential.db</code>, bazie SQLite oddzielnej od głównej.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::sendEmailCredentialsSave">POST
        /sendEmails/saveCredentials</a></li><li><a href="/routes/help/CommunicationController::edit">Menedżer komunikacji
        (/communication)</a></li><li><a href="/routes/help/WebmasterController::homeWebmaster">Strona główna webmastera
        (/webmaster)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.CredentialsController.sendEmailCredentialsSave',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves the e-mail sending settings entered in the form, then returns to the webmaster page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (POST only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">Form fields: <code>sendMethod</code> (<code>mail</code> or <code>smtp</code>, default <code>smtp</code>),
        <code>dailyLimit</code> and <code>monthlyLimit</code> (integers, default 0) and, for SMTP, <code>smtpAccount</code>,
        <code>smtpPassword</code>, <code>smtpFrom</code> (e-mail address), <code>smtpHost</code>, <code>smtpPort</code> (default 587) and
        <code>smtpEncryption</code> (<code>tls</code>, <code>ssl</code> or none; default <code>tls</code>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The method and the two limits are always saved. The SMTP settings are saved only when the method is SMTP; with
        <code>mail</code>, the SMTP settings already stored are kept as they are.</li><li>The SMTP password is replaced only when the field
        is filled; an empty field keeps the current password.</li><li>Then the visitor is redirected to <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>No confirmation message: the page always redirects to <code>/webmaster</code>, even when a value was rejected by
        the input filter.</li><li>The e-mail settings drive every message sent by the site, including the Communication page: a wrong host
        or password makes sending fail.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::sendEmailCredentialsEdit">GET /sendEmails</a></li></ul>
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
        <span class="badge bg-info text-dark">redirection</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre les réglages d’envoi d’e-mails saisis dans le formulaire, puis revient à la page du webmaster.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (POST uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Champs du formulaire : <code>sendMethod</code> (<code>mail</code> ou <code>smtp</code>, <code>smtp</code> par
        défaut), <code>dailyLimit</code> et <code>monthlyLimit</code> (entiers, 0 par défaut) et, pour SMTP, <code>smtpAccount</code>,
        <code>smtpPassword</code>, <code>smtpFrom</code> (adresse e-mail), <code>smtpHost</code>, <code>smtpPort</code> (587 par défaut) et
        <code>smtpEncryption</code> (<code>tls</code>, <code>ssl</code> ou aucun ; <code>tls</code> par défaut).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>La méthode et les deux limites sont toujours enregistrées. Les réglages SMTP ne le sont que si la méthode est
        SMTP ; avec <code>mail</code>, les réglages SMTP déjà enregistrés sont conservés tels quels.</li><li>Le mot de passe SMTP n’est
        remplacé que si le champ est rempli ; un champ vide conserve le mot de passe actuel.</li><li>Le visiteur est ensuite redirigé vers
        <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Aucun message de confirmation : la page redirige toujours vers <code>/webmaster</code>, même si une valeur a été
        rejetée par le filtre de saisie.</li><li>Ces réglages commandent tous les messages envoyés par le site, y compris ceux de la page
        Communication : un hôte ou un mot de passe erroné fait échouer les envois.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::sendEmailCredentialsEdit">GET /sendEmails</a></li></ul>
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
        <span class="badge bg-info text-dark">przekierowanie</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje ustawienia wysyłki e-maili wpisane w formularzu, po czym wraca na stronę webmastera.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Pola formularza: <code>sendMethod</code> (<code>mail</code> lub <code>smtp</code>, domyślnie <code>smtp</code>),
        <code>dailyLimit</code> i <code>monthlyLimit</code> (liczby całkowite, domyślnie 0) oraz, dla SMTP, <code>smtpAccount</code>,
        <code>smtpPassword</code>, <code>smtpFrom</code> (adres e-mail), <code>smtpHost</code>, <code>smtpPort</code> (domyślnie 587) i
        <code>smtpEncryption</code> (<code>tls</code>, <code>ssl</code> lub brak; domyślnie <code>tls</code>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Metoda i oba limity są zawsze zapisywane. Ustawienia SMTP są zapisywane tylko przy metodzie SMTP; przy
        <code>mail</code> zapisane wcześniej ustawienia SMTP pozostają bez zmian.</li><li>Hasło SMTP jest zastępowane tylko wtedy, gdy pole
        jest wypełnione; puste pole zachowuje bieżące hasło.</li><li>Następnie użytkownik jest przekierowywany do
        <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Brak komunikatu potwierdzającego: strona zawsze przekierowuje do <code>/webmaster</code>, nawet gdy wartość
        została odrzucona przez filtr danych wejściowych.</li><li>Te ustawienia obsługują wszystkie wiadomości wysyłane przez serwis, także
        ze strony Komunikacja: błędny host lub hasło powoduje niepowodzenie wysyłki.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::sendEmailCredentialsEdit">GET /sendEmails</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.CredentialsController.turnstileCredentialsEdit',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Form to enter the Cloudflare Turnstile keys that protect the contact form against robots.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field. The form is filled with the stored values; secrets are never displayed.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A warning is shown while the secret key is not configured, with a link to the Cloudflare dashboard to get the
        keys and a reminder that universal keys exist for local tests.</li><li><em>Site Key</em> (public) is displayed in clear. <em>Secret
        Key</em> (private) is never displayed: dots show that one is already stored.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Without keys the contact form works with its basic protection only; the Turnstile challenge is used once the
        keys are saved.</li><li>The values are stored in <code>Credential.db</code>, a SQLite database separate from the main one.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::turnstileCredentialsSave">POST
        /turnstile/saveCredentials</a></li><li><a href="/routes/help/ContactController::contact">Contact form (/contact)</a></li><li><a
        href="/routes/help/WebmasterController::homeWebmaster">Webmaster home page (/webmaster)</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Formulaire pour saisir les clés Cloudflare Turnstile qui protègent le formulaire de contact contre les robots.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire. Le formulaire est rempli avec les valeurs enregistrées ; les
        secrets ne sont jamais affichés.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un avertissement s’affiche tant que la clé secrète n’est pas configurée, avec un lien vers le tableau de bord
        Cloudflare pour obtenir les clés et un rappel que des clés universelles existent pour les tests en local.</li><li>La <em>Site
        Key</em> (publique) est affichée en clair. La <em>Secret Key</em> (privée) n’est jamais affichée : des points indiquent qu’une clé
        est déjà enregistrée.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Sans clés, le formulaire de contact fonctionne avec sa seule protection de base ; le défi Turnstile est utilisé
        une fois les clés enregistrées.</li><li>Les valeurs sont enregistrées dans <code>Credential.db</code>, une base SQLite distincte de
        la base principale.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::turnstileCredentialsSave">POST
        /turnstile/saveCredentials</a></li><li><a href="/routes/help/ContactController::contact">Formulaire de contact
        (/contact)</a></li><li><a href="/routes/help/WebmasterController::homeWebmaster">Accueil du webmaster (/webmaster)</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Formularz do wpisania kluczy Cloudflare Turnstile, które chronią formularz kontaktowy przed robotami.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza. Formularz jest wypełniany zapisanymi wartościami; sekrety nigdy
        nie są wyświetlane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Dopóki klucz tajny nie jest skonfigurowany, wyświetlane jest ostrzeżenie z linkiem do panelu Cloudflare, w
        którym uzyskuje się klucze, oraz przypomnieniem, że do testów lokalnych istnieją klucze uniwersalne.</li><li><em>Klucz witryny</em>
        (publiczny) jest wyświetlany jawnie. <em>Klucz tajny</em> (prywatny) nigdy nie jest wyświetlany: kropki oznaczają, że jakiś klucz
        jest już zapisany.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Bez kluczy formularz kontaktowy działa tylko z podstawową ochroną; wyzwanie Turnstile jest używane po zapisaniu
        kluczy.</li><li>Wartości są zapisywane w <code>Credential.db</code>, bazie SQLite oddzielnej od głównej.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::turnstileCredentialsSave">POST
        /turnstile/saveCredentials</a></li><li><a href="/routes/help/ContactController::contact">Formularz kontaktowy
        (/contact)</a></li><li><a href="/routes/help/WebmasterController::homeWebmaster">Strona główna webmastera (/webmaster)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.CredentialsController.turnstileCredentialsSave',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves the Turnstile keys entered in the form, then returns to the webmaster page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (POST only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">Form fields: <code>turnstileSiteKey</code> and <code>turnstileSecretKey</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The site key is always saved, so an empty field erases it.</li><li>The secret key is replaced only when the
        field is filled; an empty field keeps the current key.</li><li>Then the visitor is redirected to <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>No confirmation message: the page always redirects to <code>/webmaster</code>, even when a value was rejected by
        the input filter.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::turnstileCredentialsEdit">GET /turnstile</a></li><li><a
        href="/routes/help/ContactController::contact">Contact form (/contact)</a></li></ul>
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
        <span class="badge bg-info text-dark">redirection</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre les clés Turnstile saisies dans le formulaire, puis revient à la page du webmaster.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (POST uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Champs du formulaire : <code>turnstileSiteKey</code> et <code>turnstileSecretKey</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>La clé de site est toujours enregistrée : un champ vide l’efface.</li><li>La clé secrète n’est remplacée que si
        le champ est rempli ; un champ vide conserve la clé actuelle.</li><li>Le visiteur est ensuite redirigé vers
        <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Aucun message de confirmation : la page redirige toujours vers <code>/webmaster</code>, même si une valeur a été
        rejetée par le filtre de saisie.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::turnstileCredentialsEdit">GET /turnstile</a></li><li><a
        href="/routes/help/ContactController::contact">Formulaire de contact (/contact)</a></li></ul>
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
        <span class="badge bg-info text-dark">przekierowanie</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje klucze Turnstile wpisane w formularzu, po czym wraca na stronę webmastera.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Pola formularza: <code>turnstileSiteKey</code> i <code>turnstileSecretKey</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Klucz witryny jest zawsze zapisywany, więc puste pole go usuwa.</li><li>Klucz tajny jest zastępowany tylko
        wtedy, gdy pole jest wypełnione; puste pole zachowuje bieżący klucz.</li><li>Następnie użytkownik jest przekierowywany do
        <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Brak komunikatu potwierdzającego: strona zawsze przekierowuje do <code>/webmaster</code>, nawet gdy wartość
        została odrzucona przez filtr danych wejściowych.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::turnstileCredentialsEdit">GET /turnstile</a></li><li><a
        href="/routes/help/ContactController::contact">Formularz kontaktowy (/contact)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.CredentialsController.helloassoCredentialsEdit',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Form to enter the HelloAsso API credentials used for the online payment of memberships.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field. The form is filled with the stored values; secrets are never displayed.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A warning is shown while HelloAsso is not configured, with a link to the HelloAsso help center to get the
        keys.</li><li><em>Client ID</em> and <em>HelloAsso organization slug</em> (the identifier found in the URL of your HelloAsso
        organization) are displayed in clear. <em>Client Secret</em> is never displayed: dots show that one is already stored.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>While the client ID, the client secret or the organization slug is missing, the membership page shows a message
        saying that HelloAsso is not configured.</li><li>The values are stored in <code>Credential.db</code>, a SQLite database separate
        from the main one.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::helloassoCredentialsSave">POST
        /helloasso/saveCredentials</a></li><li><a href="/routes/help/MembershipController::index">Membership page (payment with
        HelloAsso)</a></li><li><a href="/routes/help/HelloAssoApi::checkout">POST /api/helloAsso/checkout</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Formulaire pour saisir les identifiants de l’API HelloAsso utilisés pour le paiement en ligne des adhésions.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire. Le formulaire est rempli avec les valeurs enregistrées ; les
        secrets ne sont jamais affichés.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un avertissement s’affiche tant que HelloAsso n’est pas configuré, avec un lien vers le centre d’aide HelloAsso
        pour obtenir les clés.</li><li>Le <em>Client ID</em> et l’<em>identifiant de l’organisation HelloAsso</em> (celui qui figure dans
        l’URL de votre organisation HelloAsso) sont affichés en clair. Le <em>Client Secret</em> n’est jamais affiché : des points
        indiquent qu’un secret est déjà enregistré.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Tant que le client ID, le client secret ou l’identifiant de l’organisation manque, la page d’adhésion affiche un
        message indiquant que HelloAsso n’est pas configuré.</li><li>Les valeurs sont enregistrées dans <code>Credential.db</code>, une
        base SQLite distincte de la base principale.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::helloassoCredentialsSave">POST
        /helloasso/saveCredentials</a></li><li><a href="/routes/help/MembershipController::index">Page d’adhésion (paiement avec
        HelloAsso)</a></li><li><a href="/routes/help/HelloAssoApi::checkout">POST /api/helloAsso/checkout</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Formularz do wpisania danych API HelloAsso używanych do płatności online za członkostwo.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza. Formularz jest wypełniany zapisanymi wartościami; sekrety nigdy
        nie są wyświetlane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Dopóki HelloAsso nie jest skonfigurowany, wyświetlane jest ostrzeżenie z linkiem do centrum pomocy HelloAsso, w
        którym uzyskuje się klucze.</li><li><em>Client ID</em> i <em>identyfikator organizacji HelloAsso</em> (ten z adresu URL Twojej
        organizacji w HelloAsso) są wyświetlane jawnie. <em>Client Secret</em> nigdy nie jest wyświetlany: kropki oznaczają, że jakiś
        sekret jest już zapisany.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Dopóki brakuje client ID, client secret lub identyfikatora organizacji, strona członkostwa wyświetla komunikat,
        że HelloAsso nie jest skonfigurowany.</li><li>Wartości są zapisywane w <code>Credential.db</code>, bazie SQLite oddzielnej od
        głównej.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::helloassoCredentialsSave">POST
        /helloasso/saveCredentials</a></li><li><a href="/routes/help/MembershipController::index">Strona członkostwa (płatność przez
        HelloAsso)</a></li><li><a href="/routes/help/HelloAssoApi::checkout">POST /api/helloAsso/checkout</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.CredentialsController.helloassoCredentialsSave',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves the HelloAsso credentials entered in the form, then returns to the webmaster page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (POST only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">Form fields: <code>helloassoClientId</code>, <code>helloassoClientSecret</code> and <code>helloassoOrgSlug</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The client ID is always saved, so an empty field erases it.</li><li>The client secret and the organization slug
        are replaced only when their field is filled; an empty field keeps the current value.</li><li>Then the visitor is redirected to
        <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>No confirmation message: the page always redirects to <code>/webmaster</code>, even when a value was rejected by
        the input filter.</li><li>The organization slug cannot be erased from this form.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::helloassoCredentialsEdit">GET /helloasso</a></li><li><a
        href="/routes/help/MembershipController::index">Membership page (payment with HelloAsso)</a></li></ul>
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
        <span class="badge bg-info text-dark">redirection</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre les identifiants HelloAsso saisis dans le formulaire, puis revient à la page du webmaster.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (POST uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Champs du formulaire : <code>helloassoClientId</code>, <code>helloassoClientSecret</code> et
        <code>helloassoOrgSlug</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Le client ID est toujours enregistré : un champ vide l’efface.</li><li>Le client secret et l’identifiant de
        l’organisation ne sont remplacés que si leur champ est rempli ; un champ vide conserve la valeur actuelle.</li><li>Le visiteur est
        ensuite redirigé vers <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Aucun message de confirmation : la page redirige toujours vers <code>/webmaster</code>, même si une valeur a été
        rejetée par le filtre de saisie.</li><li>L’identifiant de l’organisation ne peut pas être effacé depuis ce formulaire.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::helloassoCredentialsEdit">GET /helloasso</a></li><li><a
        href="/routes/help/MembershipController::index">Page d’adhésion (paiement avec HelloAsso)</a></li></ul>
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
        <span class="badge bg-info text-dark">przekierowanie</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje dane HelloAsso wpisane w formularzu, po czym wraca na stronę webmastera.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Pola formularza: <code>helloassoClientId</code>, <code>helloassoClientSecret</code> i
        <code>helloassoOrgSlug</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Client ID jest zawsze zapisywany, więc puste pole go usuwa.</li><li>Client secret i identyfikator organizacji są
        zastępowane tylko wtedy, gdy ich pole jest wypełnione; puste pole zachowuje bieżącą wartość.</li><li>Następnie użytkownik jest
        przekierowywany do <code>/webmaster</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Brak komunikatu potwierdzającego: strona zawsze przekierowuje do <code>/webmaster</code>, nawet gdy wartość
        została odrzucona przez filtr danych wejściowych.</li><li>Identyfikatora organizacji nie można usunąć z tego formularza.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/CredentialsController::helloassoCredentialsEdit">GET /helloasso</a></li><li><a
        href="/routes/help/MembershipController::index">Strona członkostwa (płatność przez HelloAsso)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 138;
    }
}
