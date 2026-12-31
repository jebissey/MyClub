<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V151ToV152Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Route help of EventDetailController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.EventDetailController.show',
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
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page of one event: description, practical information, participants, registration, needs and carpooling.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in, but the event must be visible to the visitor: a visitor who is
        neither signed in nor recognized is sent to the sign-in page when the event is not public, then brought back here, unless they come
        with a valid invitation link (GET only, otherwise <em>405 Method Not Allowed</em>). A visitor who is not signed in but has a valid
        “remember me” cookie is recognized first, as a member or as a known contact.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@id</code> in the URL: the number of the event.</li><li>Query string: <code>t</code> (optional), the
        personal invitation token of a contact invited by e-mail (64 hexadecimal characters). It is only taken into account when it belongs
        to an invitation to this event sent less than one day ago.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li><strong>Information</strong>: the summary (with “(Event Cancelled)” when it is canceled), the type, the
        attributes (colored squares whose tooltip gives the name and the detail), the date and time, the duration, the location with a
        button to open it in Google Maps, the description and the list of the attributes with their
        details.</li><li><strong>Participants</strong>: the number of registered people (out of the maximum when there is one) and their
        list. A member appears with first name, last name and nickname (the organizer in bold, a 👤 for yourself and a link ℹ️ to the
        presentation when the member is in the directory); a contact appears with a nickname followed by
        📩.</li><li><strong>Buttons</strong>: <em>Messages</em> (members only, with the number of messages) opens the chat of the event.
        <em>Register</em> and <em>Unregister</em> are only offered for an event that has not started; when the maximum is reached, a
        disabled <em>Fully booked</em> button replaces <em>Register</em>, and for a canceled event registration is closed. A registered
        person of an event that has not started also gets the Google Calendar, Outlook and calendar-file buttons (disabled when the event
        is canceled).</li><li><strong>Needs</strong>: the list of the event needs, each one shown as fulfilled, partially fulfilled or
        missing; a registered person can say what they bring, and sees what the other participants bring. <strong>Carpooling</strong>: a
        collapsible map of the participants who are members and have a location, for registered people only.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>An event that does not exist is refused with the error “Event &lt;id&gt; doesn’t exist” (<em>400</em>). A path
        whose id is not a number does not match the route (page not found).</li><li>A signed-in member who cannot see the event (its type
        is reserved to a group they do not belong to) is refused (<em>403</em>); event managers can always open the events. An expired or
        foreign invitation link is ignored.</li><li>The page is also displayed again by the registration routes, with a message at the top,
        when a registration made with an invitation link fails.</li><li>The map of the carpooling uses Leaflet and map tiles loaded from
        public servers: without Internet access, it is not displayed.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventDetailController::showEventChat">GET /event/chat/@id</a></li><li><a
        href="/routes/help/EventRegistrationController::registerSet">GET /event/@id/register</a></li><li><a
        href="/routes/help/EventRegistrationController::registerUnset">GET /event/@id/unregister</a></li><li><a
        href="/routes/help/EventSupplyApi::updateSupply">Supply of a need (EventSupplyApi)</a></li></ul>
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
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page d’un événement : description, informations pratiques, participants, inscription, besoins et covoiturage.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté, mais l’événement doit être visible pour le visiteur : un visiteur
        ni connecté ni reconnu est envoyé vers la page de connexion quand l’événement n’est pas public, puis ramené ici, sauf s’il arrive
        avec un lien d’invitation valide (GET uniquement, sinon <em>405 Méthode non autorisée</em>). Un visiteur non connecté mais
        disposant d’un cookie « se souvenir de moi » valide est d’abord reconnu, comme membre ou comme contact connu.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@id</code> dans l’URL : le numéro de l’événement.</li><li>Chaîne de requête : <code>t</code> (facultatif),
        le jeton d’invitation personnel d’un contact invité par e-mail (64 caractères hexadécimaux). Il n’est pris en compte que s’il
        correspond à une invitation à cet événement envoyée il y a moins d’un jour.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li><strong>Informations</strong> : le résumé (avec « (Evénement Annulé) » s’il est annulé), le type, les attributs
        (carrés colorés dont l’infobulle donne le nom et le détail), la date et l’heure, la durée, le lieu avec un bouton pour l’ouvrir
        dans Google Maps, la description et la liste des attributs avec leurs détails.</li><li><strong>Participants</strong> : le nombre
        d’inscrits (sur le maximum s’il y en a un) et leur liste. Un membre apparaît avec prénom, nom et pseudo (l’organisateur en gras, un
        👤 pour vous-même et un lien ℹ️ vers la présentation si le membre est dans l’annuaire) ; un contact apparaît avec un pseudo suivi de
        📩.</li><li><strong>Boutons</strong> : <em>Messages</em> (membres uniquement, avec le nombre de messages) ouvre le chat de
        l’événement. <em>S’inscrire</em> et <em>Se désinscrire</em> ne sont proposés que pour un événement qui n’a pas commencé ; quand le
        maximum est atteint, un bouton désactivé <em>Complet</em> remplace <em>S’inscrire</em>, et pour un événement annulé l’inscription
        est fermée. Une personne inscrite à un événement qui n’a pas commencé obtient aussi les boutons Google Calendar, Outlook et fichier
        de calendrier (désactivés si l’événement est annulé).</li><li><strong>Besoins</strong> : la liste des besoins de l’événement,
        chacun affiché comme satisfait, partiellement satisfait ou manquant ; une personne inscrite peut indiquer ce qu’elle apporte et
        voit ce qu’apportent les autres participants. <strong>Covoiturage</strong> : une carte repliable des participants membres qui ont
        une localisation, réservée aux personnes inscrites.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un événement inexistant est refusé avec l’erreur « Event &lt;id&gt; doesn’t exist » (<em>400</em>). Un chemin
        dont l’id n’est pas un nombre ne correspond pas à la route (page introuvable).</li><li>Un membre connecté qui ne peut pas voir
        l’événement (son type est réservé à un groupe dont il ne fait pas partie) est refusé (<em>403</em>) ; les gestionnaires
        d’événements peuvent toujours ouvrir les événements. Un lien d’invitation expiré ou destiné à un autre événement est
        ignoré.</li><li>La page est aussi réaffichée par les routes d’inscription, avec un message en haut, quand une inscription faite
        avec un lien d’invitation échoue.</li><li>La carte du covoiturage utilise Leaflet et des tuiles de carte chargées depuis des
        serveurs publics : sans accès à Internet, elle ne s’affiche pas.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventDetailController::showEventChat">GET /event/chat/@id</a></li><li><a
        href="/routes/help/EventRegistrationController::registerSet">GET /event/@id/register</a></li><li><a
        href="/routes/help/EventRegistrationController::registerUnset">GET /event/@id/unregister</a></li><li><a
        href="/routes/help/EventSupplyApi::updateSupply">Apport pour un besoin (EventSupplyApi)</a></li></ul>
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
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Strona jednego wydarzenia: opis, informacje praktyczne, uczestnicy, zapis, potrzeby i wspólne dojazdy.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający, ale wydarzenie musi być widoczne dla odwiedzającego: odwiedzający
        niezalogowany i nierozpoznany jest kierowany na stronę logowania, gdy wydarzenie nie jest publiczne, a potem wraca tutaj, chyba że
        przychodzi z ważnym linkiem zaproszenia (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>). Niezalogowany odwiedzający
        z ważnym plikiem cookie „zapamiętaj mnie” jest najpierw rozpoznawany jako członek lub znany kontakt.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@id</code> w adresie URL: numer wydarzenia.</li><li>Ciąg zapytania: <code>t</code> (opcjonalny), osobisty
        token zaproszenia kontaktu zaproszonego e-mailem (64 znaki szesnastkowe). Jest uwzględniany tylko wtedy, gdy odpowiada zaproszeniu
        na to wydarzenie wysłanemu mniej niż dobę temu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li><strong>Informacje</strong>: opis (z dopiskiem „(Wydarzenie odwołane)”, gdy jest odwołane), typ, atrybuty
        (kolorowe kwadraty, których dymek podaje nazwę i szczegóły), data i godzina, czas trwania, miejsce z przyciskiem otwierającym je w
        Google Maps, opis oraz lista atrybutów ze szczegółami.</li><li><strong>Uczestnicy</strong>: liczba zapisanych osób (z maksimum,
        jeśli jest) i ich lista. Członek jest pokazany z imieniem, nazwiskiem i pseudonimem (organizator pogrubiony, 👤 dla Ciebie i link ℹ️
        do prezentacji, gdy członek jest w katalogu); kontakt jest pokazany z pseudonimem i znakiem 📩.</li><li><strong>Przyciski</strong>:
        <em>Wiadomości</em> (tylko członkowie, z liczbą wiadomości) otwiera czat wydarzenia. <em>Zapisz się</em> i <em>Wypisz się</em> są
        oferowane tylko dla wydarzenia, które się nie rozpoczęło; po osiągnięciu maksimum zamiast <em>Zapisz się</em> pojawia się
        nieaktywny przycisk <em>Brak wolnych miejsc</em>, a dla odwołanego wydarzenia zapisy są zamknięte. Osoba zapisana na wydarzenie,
        które się nie rozpoczęło, dostaje też przyciski Google Calendar, Outlook i pliku kalendarza (nieaktywne, gdy wydarzenie jest
        odwołane).</li><li><strong>Potrzeby</strong>: lista potrzeb wydarzenia, każda pokazana jako zaspokojona, częściowo zaspokojona lub
        brakująca; osoba zapisana może wskazać, co przynosi, i widzi, co przynoszą pozostali uczestnicy. <strong>Wspólne dojazdy</strong>:
        zwijana mapa uczestników będących członkami, którzy mają lokalizację, dostępna tylko dla osób zapisanych.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieistniejące wydarzenie jest odrzucane błędem „Event &lt;id&gt; doesn’t exist” (<em>400</em>). Ścieżka, w
        której id nie jest liczbą, nie pasuje do trasy (nie znaleziono strony).</li><li>Zalogowany członek, który nie może zobaczyć
        wydarzenia (jego typ jest zastrzeżony dla grupy, do której nie należy), jest odrzucany (<em>403</em>); menedżerowie wydarzeń zawsze
        mogą otworzyć wydarzenia. Wygasły lub dotyczący innego wydarzenia link zaproszenia jest ignorowany.</li><li>Strona jest także
        wyświetlana ponownie przez trasy zapisu, z komunikatem na górze, gdy zapis wykonany z linku zaproszenia się nie
        powiedzie.</li><li>Mapa wspólnych dojazdów używa Leaflet i kafelków mapy ładowanych z publicznych serwerów: bez dostępu do
        Internetu nie jest wyświetlana.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventDetailController::showEventChat">GET /event/chat/@id</a></li><li><a
        href="/routes/help/EventRegistrationController::registerSet">GET /event/@id/register</a></li><li><a
        href="/routes/help/EventRegistrationController::registerUnset">GET /event/@id/unregister</a></li><li><a
        href="/routes/help/EventSupplyApi::updateSupply">Wkład do potrzeby (EventSupplyApi)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.EventDetailController.showEventChat',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">connected (isConnected)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Discussion of an event: the messages written by the members about it.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Signed-in members (GET only, otherwise <em>405 Method Not Allowed</em>; otherwise <em>403 Forbidden</em>). A visitor
        who is not signed in but has a valid “remember me” cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@id</code> in the URL: the number of the event. A path whose id is not a number does not match the route
        (page not found).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The messages of the event, with their author, and a field to write a new message, with an optional image. A
        member can edit or delete a message from the window that opens on it.</li><li>Messages are sent without reloading the page. The
        “back” button returns to the event page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the event does not exist, the error “Unknown event &lt;id&gt;” is displayed (<em>400</em>).</li><li>A member
        who cannot see the event cannot open its chat either (<em>403</em>).</li><li>When there is no message yet, a text says so.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventDetailController::show">GET /event/@id</a></li><li><a
        href="/routes/help/MessageApi::addMessage">POST /api/message/add</a></li></ul>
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
        <span class="badge bg-secondary">connecté (isConnected)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Discussion d’un événement : les messages écrits par les membres à son sujet.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres connectés (GET uniquement, sinon <em>405 Méthode non autorisée</em> ; sinon <em>403 Accès interdit</em>).
        Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis renvoyé vers la
        page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@id</code> dans l’URL : le numéro de l’événement. Un chemin dont l’id n’est pas un nombre ne correspond
        pas à la route (page introuvable).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Les messages de l’événement, avec leur auteur, et un champ pour écrire un nouveau message, avec une image
        facultative. Un membre peut modifier ou supprimer un message depuis la fenêtre qui s’ouvre dessus.</li><li>Les messages sont
        envoyés sans recharger la page. Le bouton « retour » ramène à la page de l’événement.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’événement n’existe pas, l’erreur « Unknown event &lt;id&gt; » est affichée (<em>400</em>).</li><li>Un
        membre qui ne peut pas voir l’événement ne peut pas non plus ouvrir son chat (<em>403</em>).</li><li>Lorsqu’il n’y a pas encore de
        message, un texte l’indique.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventDetailController::show">GET /event/@id</a></li><li><a
        href="/routes/help/MessageApi::addMessage">POST /api/message/add</a></li></ul>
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
        <span class="badge bg-secondary">zalogowany (isConnected)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Dyskusja o wydarzeniu: wiadomości napisane na jego temat przez członków.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Zalogowani członkowie (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>; w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@id</code> w adresie URL: numer wydarzenia. Ścieżka, w której id nie jest liczbą, nie pasuje do trasy (nie
        znaleziono strony).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Wiadomości wydarzenia wraz z autorami oraz pole do napisania nowej wiadomości z opcjonalną grafiką. Członek może
        edytować lub usunąć wiadomość w oknie, które się na niej otwiera.</li><li>Wiadomości są wysyłane bez przeładowania strony. Przycisk
        „wróć” wraca do strony wydarzenia.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli wydarzenie nie istnieje, wyświetlany jest błąd „Unknown event &lt;id&gt;” (<em>400</em>).</li><li>Członek,
        który nie może zobaczyć wydarzenia, nie może też otworzyć jego czatu (<em>403</em>).</li><li>Gdy nie ma jeszcze wiadomości,
        informuje o tym odpowiedni tekst.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventDetailController::show">GET /event/@id</a></li><li><a
        href="/routes/help/MessageApi::addMessage">POST /api/message/add</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 152;
    }
}
