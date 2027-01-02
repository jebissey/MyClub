<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V156ToV157Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Contextual help of /emails and route help of EventEmailController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/emails',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Email addresses of the members</span>
    </div>
    <div class="card-body">
      <p>Get the addresses of the members to contact, for example to announce an event.</p>
      <dl class="mb-0">
        <dt>Filters</dt>
        <dd>Choose a group, an event type, a day and a time of day. Every filter is optional; the time of day requires a day.</dd>
        <dt>Who is listed</dt>
        <dd>Active members, according to their alert preferences and availabilities. Members who turned all alerts off are never
        listed.</dd>
        <dt>Copy</dt>
        <dd>The addresses are copied to the clipboard: paste them into the recipients of your mail software, preferably as blind
        copy (Bcc).</dd>
        <dt>Check</dt>
        <dd>Members without a valid email are not listed: contact them another way.</dd>
      </dl>
    </div>
  </div>
</div>',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Adresses email des membres</span>
    </div>
    <div class="card-body">
      <p>Obtenez les adresses des membres à contacter, par exemple pour annoncer un événement.</p>
      <dl class="mb-0">
        <dt>Filtres</dt>
        <dd>Choisissez un groupe, un type d’événement, un jour et un moment de la journée. Chaque filtre est facultatif ; le moment
        nécessite un jour.</dd>
        <dt>Qui figure dans la liste</dt>
        <dd>Les membres actifs, selon leurs préférences d’alerte et leurs disponibilités. Ceux qui ont désactivé toutes les alertes
        n’y figurent jamais.</dd>
        <dt>Copie</dt>
        <dd>Les adresses sont copiées dans le presse-papiers : collez-les dans les destinataires de votre messagerie, de préférence
        en copie cachée (Cci).</dd>
        <dt>À vérifier</dt>
        <dd>Les membres sans email valide ne figurent pas dans la liste : contactez-les autrement.</dd>
      </dl>
    </div>
  </div>
</div>',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Adresy email członków</span>
    </div>
    <div class="card-body">
      <p>Pobierz adresy członków, z którymi chcesz się skontaktować, na przykład aby ogłosić wydarzenie.</p>
      <dl class="mb-0">
        <dt>Filtry</dt>
        <dd>Wybierz grupę, typ wydarzenia, dzień i porę dnia. Każdy filtr jest opcjonalny; pora dnia wymaga wybrania dnia.</dd>
        <dt>Kto jest na liście</dt>
        <dd>Aktywni członkowie, zgodnie z preferencjami powiadomień i dostępnością. Osoby, które wyłączyły wszystkie powiadomienia,
        nigdy się na niej nie pojawiają.</dd>
        <dt>Kopiowanie</dt>
        <dd>Adresy są kopiowane do schowka: wklej je jako odbiorców w programie pocztowym, najlepiej jako ukrytą kopię (UDW).</dd>
        <dt>Do sprawdzenia</dt>
        <dd>Członkowie bez prawidłowego adresu email nie są na liście: skontaktuj się z nimi w inny sposób.</dd>
      </dl>
    </div>
  </div>
</div>'),
('designer.routes.help.EventEmailController.fetchEmails',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Form of the event manager used to get the email addresses of the members to contact, filtered by group, event
        type, day and time of day.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>EventManager</strong> authorization (granted through a group). The HTTP method is
        checked first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically
        and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A form with four lists: <em>Group</em> and <em>Event type</em> (active ones only, sorted by name),
        <em>Day</em> (Monday to Sunday) and <em>Time of day</em> (morning, afternoon, evening).</li><li><em>Get emails</em> sends
        the choices to <a href="/routes/help/EventEmailController::copyEmails">POST /emails</a>. Nothing is written.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li><em>Time of day</em> stays disabled until a day is chosen.</li><li>Every list can be left empty: the
        corresponding filter is then not applied.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::copyEmails">POST /emails</a></li><li><a
        href="/routes/help/EventEmailController::help">GET /emails/help</a></li><li><a
        href="/routes/help/ArticleController::fetchEmailsForArticle">GET /emails/article/@id</a></li><li><a
        href="/routes/help/EventManagerController::home">Event manager home page (/eventManager)</a></li></ul>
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
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Formulaire du gestionnaire d’événements pour obtenir les adresses email des membres à contacter, filtrés par
        groupe, type d’événement, jour et moment de la journée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>EventManager</strong> (attribuée via un groupe). La méthode
        HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403
        Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté
        automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <ul class="mb-0"><li>Un formulaire avec quatre listes : <em>Groupe</em> et <em>Type d’événement</em> (actifs uniquement, triés
        par nom), <em>Jour</em> (du lundi au dimanche) et <em>Moment de la journée</em> (matin, après-midi,
        soir).</li><li><em>Obtenir les emails</em> envoie les choix à <a href="/routes/help/EventEmailController::copyEmails">POST
        /emails</a>. Rien n’est écrit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li><em>Moment de la journée</em> reste désactivé tant qu’aucun jour n’est choisi.</li><li>Chaque liste peut
        rester vide : le filtre correspondant n’est alors pas appliqué.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::copyEmails">POST /emails</a></li><li><a
        href="/routes/help/EventEmailController::help">GET /emails/help</a></li><li><a
        href="/routes/help/ArticleController::fetchEmailsForArticle">GET /emails/article/@id</a></li><li><a
        href="/routes/help/EventManagerController::home">Accueil du gestionnaire d’événements (/eventManager)</a></li></ul>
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
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Formularz menedżera wydarzeń służący do pobrania adresów email członków, z którymi należy się skontaktować,
        filtrowanych według grupy, typu wydarzenia, dnia i pory dnia.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>EventManager</strong> (nadawanym przez grupę). Najpierw sprawdzana jest
        metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie
        <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i
        przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Formularz z czterema listami: <em>Grupa</em> i <em>Typ wydarzenia</em> (tylko aktywne, posortowane według
        nazwy), <em>Dzień</em> (od poniedziałku do niedzieli) i <em>Pora dnia</em> (rano, południe, wieczór).</li><li><em>Pobierz
        e-maile</em> wysyła wybrane opcje do <a href="/routes/help/EventEmailController::copyEmails">POST /emails</a>. Nic nie jest
        zapisywane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li><em>Pora dnia</em> pozostaje nieaktywna, dopóki nie zostanie wybrany dzień.</li><li>Każdą listę można
        zostawić pustą: odpowiedni filtr nie jest wtedy stosowany.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::copyEmails">POST /emails</a></li><li><a
        href="/routes/help/EventEmailController::help">GET /emails/help</a></li><li><a
        href="/routes/help/ArticleController::fetchEmailsForArticle">GET /emails/article/@id</a></li><li><a
        href="/routes/help/EventManagerController::home">Strona główna menedżera wydarzeń (/eventManager)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.EventEmailController.copyEmails',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Lists the email addresses of the members matching the filters and copies them to the clipboard.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>EventManager</strong> authorization (granted through a group). The HTTP method is
        checked first (POST only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically
        and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">Form fields, all optional: <code>idGroup</code> (group), <code>idEventType</code> (event type),
        <code>dayOfWeek</code> (0 = Monday to 6 = Sunday) and <code>timeOfDay</code> (<code>morning</code>, <code>afternoon</code>
        or <code>evening</code>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>Only active members with an email address are kept, in the chosen group if any.</li><li>Members who
        turned all alerts off in their preferences are always excluded.</li><li>With an event type: a member who saved a selection
        of event types is kept only if this type is in it. If the type is not limited to their availabilities, the day and time are
        then ignored for this member.</li><li>With a day <em>and</em> a time of day: members who saved availabilities for that day
        without this time are excluded.</li><li>The page shows the number of addresses, the filters and, for each address, the phone
        and name of the member. The addresses are copied on page load, separated by commas. Nothing is written to the
        database.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>A day without a time of day does not filter on availabilities. Members with no saved preference or
        availability are kept.</li><li>Virtual addresses (placeholders given to members without a valid email) are never listed:
        contact these members another way.</li><li>A filter left empty leaves an empty place between the slashes of the
        title.</li><li>The browser may refuse the automatic copy (site not in HTTPS, permission denied, some browsers requiring a
        click): an error message is shown, and the list can be selected and copied by hand.</li><li>If several members share an
        address, only one name and phone are shown for it.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::fetchEmails">GET /emails</a></li><li><a
        href="/routes/help/ArticleController::fetchEmailsForArticle">GET /emails/article/@id</a></li><li><a
        href="/routes/help/EventManagerController::home">Event manager home page (/eventManager)</a></li></ul>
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
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Liste les adresses email des membres correspondant aux filtres et les copie dans le presse-papiers.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>EventManager</strong> (attribuée via un groupe). La méthode
        HTTP est vérifiée en premier (POST uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403
        Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté
        automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Champs de formulaire, tous facultatifs : <code>idGroup</code> (groupe), <code>idEventType</code> (type
        d’événement), <code>dayOfWeek</code> (0 = lundi à 6 = dimanche) et <code>timeOfDay</code> (<code>morning</code>,
        <code>afternoon</code> ou <code>evening</code>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <ul class="mb-0"><li>Seuls les membres actifs ayant une adresse email sont retenus, dans le groupe choisi le cas
        échéant.</li><li>Les membres qui ont désactivé toutes les alertes dans leurs préférences sont toujours exclus.</li><li>Avec
        un type d’événement : un membre ayant enregistré une sélection de types n’est retenu que si ce type en fait partie. Si ce
        type n’est pas limité à ses disponibilités, le jour et le moment sont alors ignorés pour ce membre.</li><li>Avec un jour
        <em>et</em> un moment : les membres ayant enregistré des disponibilités pour ce jour sans ce moment sont exclus.</li><li>La
        page affiche le nombre d’adresses, les filtres et, pour chaque adresse, le téléphone et le nom du membre. Les adresses sont
        copiées au chargement de la page, séparées par des virgules. Rien n’est écrit dans la base.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un jour sans moment de la journée ne filtre pas sur les disponibilités. Les membres sans préférence ni
        disponibilité enregistrée sont conservés.</li><li>Les adresses virtuelles (attribuées aux membres sans email valide) ne sont
        jamais listées : contactez ces membres autrement.</li><li>Un filtre laissé vide laisse un emplacement vide entre les barres
        obliques du titre.</li><li>Le navigateur peut refuser la copie automatique (site sans HTTPS, permission refusée, certains
        navigateurs exigeant un clic) : un message d’erreur s’affiche, et la liste peut être sélectionnée et copiée à la
        main.</li><li>Si plusieurs membres partagent une adresse, un seul nom et un seul téléphone sont affichés pour
        elle.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::fetchEmails">GET /emails</a></li><li><a
        href="/routes/help/ArticleController::fetchEmailsForArticle">GET /emails/article/@id</a></li><li><a
        href="/routes/help/EventManagerController::home">Accueil du gestionnaire d’événements (/eventManager)</a></li></ul>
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
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla adresy email członków pasujących do filtrów i kopiuje je do schowka.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>EventManager</strong> (nadawanym przez grupę). Najpierw sprawdzana jest
        metoda HTTP (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie
        <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i
        przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Pola formularza, wszystkie opcjonalne: <code>idGroup</code> (grupa), <code>idEventType</code> (typ
        wydarzenia), <code>dayOfWeek</code> (od 0 = poniedziałek do 6 = niedziela) i <code>timeOfDay</code> (<code>morning</code>,
        <code>afternoon</code> lub <code>evening</code>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Uwzględniani są tylko aktywni członkowie z adresem email, w wybranej grupie, jeśli ją
        wskazano.</li><li>Członkowie, którzy wyłączyli w preferencjach wszystkie powiadomienia, są zawsze pomijani.</li><li>Z typem
        wydarzenia: członek, który zapisał wybór typów wydarzeń, jest uwzględniany tylko wtedy, gdy ten typ jest wybrany. Jeśli typ
        nie jest ograniczony do jego dostępności, dzień i pora są wtedy dla niego pomijane.</li><li>Z dniem <em>i</em> porą dnia:
        członkowie, którzy zapisali dostępność na ten dzień bez tej pory, są pomijani.</li><li>Strona pokazuje liczbę adresów,
        filtry oraz dla każdego adresu telefon i nazwisko członka. Adresy są kopiowane po załadowaniu strony, rozdzielone
        przecinkami. Nic nie jest zapisywane w bazie.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Sam dzień bez pory dnia nie filtruje według dostępności. Członkowie bez zapisanych preferencji i
        dostępności są uwzględniani.</li><li>Adresy wirtualne (nadawane członkom bez prawidłowego adresu email) nigdy nie są
        wyświetlane: skontaktuj się z tymi członkami w inny sposób.</li><li>Filtr pozostawiony pusty daje puste miejsce między
        ukośnikami w tytule.</li><li>Przeglądarka może odmówić automatycznego kopiowania (strona bez HTTPS, brak zgody, niektóre
        przeglądarki wymagają kliknięcia): wyświetlany jest komunikat o błędzie, a listę można zaznaczyć i skopiować
        ręcznie.</li><li>Jeśli kilku członków ma ten sam adres, wyświetlane jest dla niego tylko jedno nazwisko i jeden
        telefon.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::fetchEmails">GET /emails</a></li><li><a
        href="/routes/help/ArticleController::fetchEmailsForArticle">GET /emails/article/@id</a></li><li><a
        href="/routes/help/EventManagerController::home">Strona główna menedżera wydarzeń (/eventManager)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.EventEmailController.help',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the email addresses page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>EventManager</strong> authorization (granted through a group). The HTTP method is
        checked first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically
        and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An information page with the text of the translation <code>Help_/emails</code> and a back button that
        returns to the previous page. Nothing is written.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist in the current language, the message “Help article not found” is shown
        instead.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::fetchEmails">GET /emails</a></li><li><a
        href="/routes/help/EventManagerController::home">Event manager home page (/eventManager)</a></li></ul>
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
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page des adresses email.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>EventManager</strong> (attribuée via un groupe). La méthode
        HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403
        Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté
        automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <ul class="mb-0"><li>Une page d’information avec le texte de la traduction <code>Help_/emails</code> et un bouton de retour
        vers la page précédente. Rien n’est écrit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché
        à la place.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::fetchEmails">GET /emails</a></li><li><a
        href="/routes/help/EventManagerController::home">Accueil du gestionnaire d’événements (/eventManager)</a></li></ul>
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
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony adresów email.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>EventManager</strong> (nadawanym przez grupę). Najpierw sprawdzana jest
        metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie
        <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i
        przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona informacyjna z tekstem tłumaczenia <code>Help_/emails</code> i przyciskiem powrotu do poprzedniej
        strony. Nic nie jest zapisywane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje w bieżącym języku, zamiast niego wyświetlany jest komunikat „Nie znaleziono
        artykułu pomocy”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventEmailController::fetchEmails">GET /emails</a></li><li><a
        href="/routes/help/EventManagerController::home">Strona główna menedżera wydarzeń (/eventManager)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 157;
    }
}
