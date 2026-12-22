<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V135ToV136Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Route help of ContactController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.ContactController.contact',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">none (isAnybody)</span>
        <span class="badge bg-success">read and update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Contact page of the site: shows the contact form and handles its submission. With an event identifier in the URL, the
        form only asks for a name and an e-mail address and, once submitted, e-mails the visitor a link to register to that event.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: the route checks no authorization, only the method (GET to show
        the form and POST to submit it, otherwise <em>405 Method Not Allowed</em>). A visitor who is not signed in but has a valid
        “remember me” cookie is recognized first, as a member or as a known contact.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><strong>GET</strong>: <code>@id</code> (optional, in <code>/contact/event/@id</code>) is the identifier of a
        public event, open to everybody. For any other event, the general contact form is shown.</li><li><strong>GET</strong>: the query
        string is filled by the server after a redirect, to give feedback: <code>success</code>, <code>error</code>, <code>errors</code>
        (several messages separated by <code>|</code>), <code>old_name</code>, <code>old_email</code> and <code>old_message</code> (values
        to put back in the form).</li><li><strong>POST</strong> (form fields): <code>name</code>, <code>email</code>, <code>message</code>
        and <code>eventId</code> (only in the event form), plus two technical fields used by the anti-robot protection
        (<code>website</code>, which must stay empty, and <code>cf-turnstile-response</code>).</li><li>For a signed-in user, the name and
        the e-mail address sent are ignored and replaced by those of the account.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li><strong>GET</strong>: the form page. The name and e-mail fields are prefilled and locked for a signed-in member
        or a known contact; the message field is absent from the event form. Any feedback from the query string is shown above the
        form.</li><li><strong>POST</strong>: the form protects itself against submissions made by robots; a submission detected as coming
        from a robot is simply sent back to the form, as if nothing had happened. If this basic protection proves insufficient, the
        webmaster can also configure a Cloudflare Turnstile challenge.</li><li>The name and the e-mail address are then checked, and so is
        the message unless it is the event form. If something is wrong, the visitor goes back to the same form (the event form when the
        submission came from it) with the error messages and the values typed, to try again.</li><li>A known contact who submits the event
        form is redirected to <code>/event/@id/register</code>, without any e-mail.</li><li><strong>Sending</strong>: without an event, a
        plain-text e-mail whose subject contains the name and the address is sent to the contact address of the club (setting
        <code>contactEmail</code>, otherwise the webmaster address). With an event, the visitor receives the “registration link” e-mail
        with a personal link to the event. On success the visitor is sent back to <code>/contact</code> with a confirmation message; on
        failure, back to the same form with an error message and the values typed.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The name only accepts Latin letters with accents, spaces and hyphens (up to 100 characters): an apostrophe, a
        digit or a letter such as “ł” makes the name count as missing.</li><li>The e-mail address must contain a domain with an extension
        (<code>name@host.tld</code>): a typo such as <code>name@host</code> passes the browser check but is reported as missing.</li><li>An
        invalid contact address in the settings (and no valid webmaster address) raises an application error “invalid setting”; nothing is
        sent.</li><li>A POST for an event that does not exist is refused (<em>400</em>).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventRegistrationController::registerSet">Register to an event
        (/event/@id/register)</a></li><li><a href="/routes/help/CommunicationController::edit">Communication Manager: contact address and
        e-mail templates (/communication)</a></li><li><a href="/routes/help/CredentialsController::turnstileCredentialsEdit">Cloudflare
        Turnstile keys (/turnstile)</a></li></ul>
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
        <span class="badge bg-secondary">aucune (isAnybody)</span>
        <span class="badge bg-success">lecture et mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page de contact du site : affiche le formulaire de contact et traite son envoi. Avec un identifiant d’événement dans
        l’URL, le formulaire ne demande que le nom et l’adresse e-mail et, une fois envoyé, adresse au visiteur par e-mail un lien pour
        s’inscrire à cet événement.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : la route ne vérifie aucune autorisation, seulement la méthode
        (GET pour afficher le formulaire et POST pour l’envoyer, sinon <em>405 Méthode non autorisée</em>). Un visiteur non connecté mais
        disposant d’un cookie « se souvenir de moi » valide est d’abord reconnu, comme membre ou comme contact connu.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><strong>GET</strong> : <code>@id</code> (facultatif, dans <code>/contact/event/@id</code>) est l’identifiant
        d’un événement public, ouvert à tous. Pour tout autre événement, le formulaire de contact général est
        affiché.</li><li><strong>GET</strong> : la chaîne de requête est remplie par le serveur après une redirection, pour informer
        l’utilisateur : <code>success</code>, <code>error</code>, <code>errors</code> (plusieurs messages séparés par <code>|</code>),
        <code>old_name</code>, <code>old_email</code> et <code>old_message</code> (valeurs à remettre dans le
        formulaire).</li><li><strong>POST</strong> (champs du formulaire) : <code>name</code>, <code>email</code>, <code>message</code> et
        <code>eventId</code> (seulement dans le formulaire d’événement), plus deux champs techniques utilisés par la protection anti-robots
        (<code>website</code>, qui doit rester vide, et <code>cf-turnstile-response</code>).</li><li>Pour un utilisateur connecté, le nom
        et l’adresse e-mail envoyés sont ignorés et remplacés par ceux du compte.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li><strong>GET</strong> : la page du formulaire. Le nom et l’adresse e-mail sont préremplis et verrouillés pour un
        membre connecté ou un contact connu ; le champ message est absent du formulaire d’événement. Les messages éventuels de la chaîne de
        requête sont affichés au-dessus du formulaire.</li><li><strong>POST</strong> : le formulaire se protège des envois faits par des
        robots ; un envoi détecté comme venant d’un robot est simplement renvoyé vers le formulaire, comme si de rien n’était. Si cette
        protection de base s’avère insuffisante, le webmaster peut aussi configurer un défi Cloudflare Turnstile.</li><li>Le nom et
        l’adresse e-mail sont ensuite vérifiés, ainsi que le message sauf pour le formulaire d’événement. En cas de problème, le visiteur
        revient sur le même formulaire (le formulaire d’événement si l’envoi en venait) avec les messages d’erreur et les valeurs saisies,
        pour réessayer.</li><li>Un contact connu qui envoie le formulaire d’événement est redirigé vers <code>/event/@id/register</code>,
        sans aucun e-mail.</li><li><strong>Envoi</strong> : sans événement, un e-mail en texte brut, dont l’objet contient le nom et
        l’adresse, est envoyé à l’adresse de contact du club (réglage <code>contactEmail</code>, sinon l’adresse du webmaster). Avec un
        événement, le visiteur reçoit l’e-mail « lien d’inscription » avec un lien personnel vers l’événement. En cas de succès, le
        visiteur est renvoyé vers <code>/contact</code> avec un message de confirmation ; en cas d’échec, vers le même formulaire avec un
        message d’erreur et les valeurs saisies.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Le nom n’accepte que les lettres latines accentuées, les espaces et les tirets (100 caractères au plus) : une
        apostrophe, un chiffre ou une lettre comme « ł » fait considérer le nom comme absent.</li><li>L’adresse e-mail doit comporter un
        domaine avec une extension (<code>nom@hote.tld</code>) : une faute de frappe comme <code>nom@hote</code> passe le contrôle du
        navigateur mais est signalée comme absente.</li><li>Une adresse de contact invalide dans les réglages (et pas d’adresse de
        webmaster valide) déclenche une erreur applicative « réglage invalide » ; rien n’est envoyé.</li><li>Un POST pour un événement
        inexistant est refusé (<em>400</em>).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventRegistrationController::registerSet">S’inscrire à un événement
        (/event/@id/register)</a></li><li><a href="/routes/help/CommunicationController::edit">Gestionnaire de communication : adresse de
        contact et modèles d’e-mails (/communication)</a></li><li><a
        href="/routes/help/CredentialsController::turnstileCredentialsEdit">Clés Cloudflare Turnstile (/turnstile)</a></li></ul>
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
        <span class="badge bg-secondary">brak (isAnybody)</span>
        <span class="badge bg-success">odczyt i aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Strona kontaktowa serwisu: wyświetla formularz kontaktowy i obsługuje jego wysłanie. Z identyfikatorem wydarzenia w
        adresie URL formularz prosi tylko o imię i nazwisko oraz adres e-mail, a po wysłaniu przesyła odwiedzającemu e-mailem link do
        zapisu na to wydarzenie.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: trasa nie sprawdza żadnych uprawnień, tylko metodę (GET wyświetla
        formularz, POST go wysyła, w przeciwnym razie <em>405 Method Not Allowed</em>). Niezalogowany odwiedzający z ważnym plikiem cookie
        „zapamiętaj mnie” jest najpierw rozpoznawany jako członek lub znany kontakt.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><strong>GET</strong>: <code>@id</code> (opcjonalny, w <code>/contact/event/@id</code>) to identyfikator
        wydarzenia publicznego, otwartego dla wszystkich. Dla każdego innego wydarzenia wyświetlany jest ogólny formularz
        kontaktowy.</li><li><strong>GET</strong>: ciąg zapytania jest wypełniany przez serwer po przekierowaniu, aby poinformować
        użytkownika: <code>success</code>, <code>error</code>, <code>errors</code> (kilka komunikatów oddzielonych znakiem <code>|</code>),
        <code>old_name</code>, <code>old_email</code> i <code>old_message</code> (wartości do ponownego wstawienia w
        formularzu).</li><li><strong>POST</strong> (pola formularza): <code>name</code>, <code>email</code>, <code>message</code> i
        <code>eventId</code> (tylko w formularzu wydarzenia), a także dwa pola techniczne ochrony przed robotami (<code>website</code>,
        które musi pozostać puste, i <code>cf-turnstile-response</code>).</li><li>Dla zalogowanego użytkownika wysłane imię i nazwisko oraz
        adres e-mail są ignorowane i zastępowane danymi konta.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li><strong>GET</strong>: strona formularza. Imię i nazwisko oraz adres e-mail są wstępnie wypełnione i zablokowane
        dla zalogowanego członka lub znanego kontaktu; w formularzu wydarzenia nie ma pola wiadomości. Ewentualne komunikaty z ciągu
        zapytania są pokazywane nad formularzem.</li><li><strong>POST</strong>: formularz chroni się przed wysyłaniem przez roboty;
        wysłanie rozpoznane jako pochodzące od robota jest po prostu odsyłane do formularza, jakby nic się nie stało. Jeśli ta podstawowa
        ochrona okaże się niewystarczająca, webmaster może dodatkowo skonfigurować wyzwanie Cloudflare Turnstile.</li><li>Następnie
        sprawdzane są imię i nazwisko oraz adres e-mail, a także wiadomość, chyba że jest to formularz wydarzenia. W razie problemu
        odwiedzający wraca do tego samego formularza (do formularza wydarzenia, jeśli stamtąd pochodziło wysłanie) z komunikatami o błędach
        i wpisanymi wartościami, aby spróbować ponownie.</li><li>Znany kontakt, który wysyła formularz wydarzenia, jest przekierowywany do
        <code>/event/@id/register</code>, bez żadnego e-maila.</li><li><strong>Wysyłka</strong>: bez wydarzenia na adres kontaktowy klubu
        (ustawienie <code>contactEmail</code>, w przeciwnym razie adres webmastera) trafia e-mail w postaci zwykłego tekstu, którego temat
        zawiera imię i nazwisko oraz adres. Z wydarzeniem odwiedzający otrzymuje e-mail „link rejestracyjny” z osobistym linkiem do
        wydarzenia. W razie powodzenia odwiedzający wraca do <code>/contact</code> z komunikatem potwierdzającym; w razie niepowodzenia do
        tego samego formularza z komunikatem o błędzie i wpisanymi wartościami.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Imię i nazwisko akceptuje tylko litery łacińskie z akcentami, spacje i myślniki (do 100 znaków): apostrof, cyfra
        lub litera taka jak „ł” sprawia, że imię i nazwisko jest uznawane za brakujące.</li><li>Adres e-mail musi zawierać domenę z
        rozszerzeniem (<code>nazwa@host.tld</code>): literówka taka jak <code>nazwa@host</code> przechodzi kontrolę przeglądarki, ale jest
        zgłaszana jako brakująca.</li><li>Nieprawidłowy adres kontaktowy w ustawieniach (i brak prawidłowego adresu webmastera) wywołuje
        błąd aplikacji „nieprawidłowe ustawienie”; nic nie jest wysyłane.</li><li>POST dla nieistniejącego wydarzenia jest odrzucany
        (<em>400</em>).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventRegistrationController::registerSet">Zapis na wydarzenie
        (/event/@id/register)</a></li><li><a href="/routes/help/CommunicationController::edit">Menedżer komunikacji: adres kontaktowy i
        szablony e-maili (/communication)</a></li><li><a href="/routes/help/CredentialsController::turnstileCredentialsEdit">Klucze
        Cloudflare Turnstile (/turnstile)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 136;
    }
}
