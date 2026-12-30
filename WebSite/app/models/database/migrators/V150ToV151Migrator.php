<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V150ToV151Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Contextual help of /availabilities named after the page URL
UPDATE Languages SET Name = 'Help_/availabilities' WHERE Name = 'Help_Availabilies';
-- Route help of EventAvailabilitiesController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.EventAvailabilitiesController.showAvailabilityStats',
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
      <p class="mb-0">Statistics page for event managers: when the members say they are available and when they really take part in
        events.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>EventManager</strong> authorization (granted through a group). The HTTP method is checked
        first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor
        who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Query string: <code>range</code> (period length: <code>1w</code>, <code>5w</code>, <code>3m</code>,
        <code>6m</code>, <code>9m</code> or <code>1y</code>; default <code>6m</code>) and <code>startDate</code> (first day of the period;
        default: today minus the period).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li><strong>Response rate</strong>: a progress bar showing how many active members have filled in their
        availabilities, out of all active members, with the percentage.</li><li><strong>Breakdown by time slot</strong>: for each day of
        the week, a stacked bar with the percentage of the members who filled in their availabilities who say they are available in the
        morning (before 12:00), in the afternoon (12:00 to 17:00) and in the evening (from 17:00).</li><li><strong>Actual participation by
        time slot</strong>: a form (<em>Start date</em>, <em>Period</em>, <em>Apply</em>) and an <em>Average</em> / <em>Total</em> switch
        drive a bar chart built from the events that were not canceled and start in the period. <em>Total</em> is the number of registered
        participants; <em>Average</em> is the number of participants per event held in that slot.</li><li>Clicking a bar opens a window
        that lists the events of that day and slot (date, time, duration, summary and number of participants), each one linking to its
        page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The breakdown only counts the members who filled in their availabilities; the response rate only counts active
        members (deactivated accounts are ignored).</li><li>An unknown period falls back to 6 months, and an empty or invalid start date to
        today minus the period. The period ends at the start date plus its length, so a start date in the future also counts the upcoming
        events.</li><li>The window opened by a click reads <code>/api/event-availabilities/slot-events</code>, which requires the
        EventDesigner authorization: an event manager who is not an event designer sees an error message in the window.</li><li>The charts
        are drawn with Chart.js loaded from a public CDN: without Internet access, the figures are not displayed.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventAvailabilitiesController::help">GET /availabilities/help</a></li><li><a
        href="/routes/help/EventAvailabilitiesApi::getSlotEvents">GET /api/event-availabilities/slot-events</a></li><li><a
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
      <p class="mb-0">Page de statistiques pour les gestionnaires d’événements : quand les membres se déclarent disponibles et quand ils
        participent réellement aux événements.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>EventManager</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Chaîne de requête : <code>range</code> (durée de la période : <code>1w</code>, <code>5w</code>, <code>3m</code>,
        <code>6m</code>, <code>9m</code> ou <code>1y</code> ; <code>6m</code> par défaut) et <code>startDate</code> (premier jour de la
        période ; par défaut : aujourd’hui moins la période).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li><strong>Taux de réponses</strong> : une barre de progression indiquant combien de membres actifs ont renseigné
        leurs disponibilités, sur l’ensemble des membres actifs, avec le pourcentage.</li><li><strong>Répartition par créneau</strong> :
        pour chaque jour de la semaine, une barre empilée avec le pourcentage des membres ayant renseigné leurs disponibilités qui se
        déclarent disponibles le matin (avant 12 h), l’après-midi (de 12 h à 17 h) et le soir (à partir de 17
        h).</li><li><strong>Participation effective par créneau</strong> : un formulaire (<em>Date de début</em>, <em>Période</em>,
        <em>Appliquer</em>) et un commutateur <em>Moyenne</em> / <em>Total</em> pilotent un graphique construit à partir des événements non
        annulés qui commencent dans la période. <em>Total</em> est le nombre de participants inscrits ; <em>Moyenne</em> est le nombre de
        participants par événement organisé sur ce créneau.</li><li>Cliquer sur une barre ouvre une fenêtre qui liste les événements de ce
        jour et de ce créneau (date, heure, durée, résumé et nombre de participants), chacun renvoyant vers sa page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>La répartition ne compte que les membres qui ont renseigné leurs disponibilités ; le taux de réponses ne compte
        que les membres actifs (les comptes désactivés sont ignorés).</li><li>Une période inconnue revient à 6 mois, et une date de début
        vide ou invalide à aujourd’hui moins la période. La période se termine à la date de début plus sa durée : une date de début dans le
        futur compte donc aussi les événements à venir.</li><li>La fenêtre ouverte par un clic lit
        <code>/api/event-availabilities/slot-events</code>, qui exige l’autorisation EventDesigner : un gestionnaire d’événements qui n’est
        pas designer d’événements voit un message d’erreur dans la fenêtre.</li><li>Les graphiques sont dessinés avec Chart.js chargé
        depuis un CDN public : sans accès à Internet, les graphiques ne s’affichent pas.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventAvailabilitiesController::help">GET /availabilities/help</a></li><li><a
        href="/routes/help/EventAvailabilitiesApi::getSlotEvents">GET /api/event-availabilities/slot-events</a></li><li><a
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
      <p class="mb-0">Strona statystyk dla menedżerów wydarzeń: kiedy członkowie deklarują dostępność i kiedy faktycznie uczestniczą w
        wydarzeniach.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>EventManager</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Ciąg zapytania: <code>range</code> (długość okresu: <code>1w</code>, <code>5w</code>, <code>3m</code>,
        <code>6m</code>, <code>9m</code> lub <code>1y</code>; domyślnie <code>6m</code>) i <code>startDate</code> (pierwszy dzień okresu;
        domyślnie: dziś minus okres).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li><strong>Wskaźnik odpowiedzi</strong>: pasek postępu pokazujący, ilu aktywnych członków uzupełniło swoją
        dostępność, spośród wszystkich aktywnych członków, wraz z procentem.</li><li><strong>Podział według przedziałów czasowych</strong>:
        dla każdego dnia tygodnia słupek skumulowany z odsetkiem członków, którzy uzupełnili dostępność i deklarują, że są dostępni rano
        (przed 12:00), po południu (12:00–17:00) i wieczorem (od 17:00).</li><li><strong>Rzeczywista frekwencja według przedziału
        czasowego</strong>: formularz (<em>Data początkowa</em>, <em>Okres</em>, <em>Zastosuj</em>) i przełącznik <em>Średnia</em> /
        <em>Suma</em> sterują wykresem zbudowanym z wydarzeń, które nie zostały odwołane i rozpoczynają się w okresie. <em>Suma</em> to
        liczba zapisanych uczestników; <em>Średnia</em> to liczba uczestników na wydarzenie w danym przedziale.</li><li>Kliknięcie słupka
        otwiera okno z listą wydarzeń z tego dnia i przedziału (data, godzina, czas trwania, opis i liczba uczestników), a każde z nich
        prowadzi do swojej strony.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Podział uwzględnia tylko członków, którzy uzupełnili dostępność; wskaźnik odpowiedzi uwzględnia tylko aktywnych
        członków (konta dezaktywowane są pomijane).</li><li>Nieznany okres wraca do 6 miesięcy, a pusta lub nieprawidłowa data początkowa
        do dzisiejszej daty minus okres. Okres kończy się w dniu początkowym plus jego długość, więc data początkowa w przyszłości obejmuje
        także nadchodzące wydarzenia.</li><li>Okno otwierane kliknięciem odczytuje <code>/api/event-availabilities/slot-events</code>, co
        wymaga uprawnienia EventDesigner: menedżer wydarzeń, który nie jest projektantem wydarzeń, widzi w oknie komunikat o
        błędzie.</li><li>Wykresy są rysowane za pomocą Chart.js ładowanego z publicznego CDN: bez dostępu do Internetu nie są
        wyświetlane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventAvailabilitiesController::help">GET /availabilities/help</a></li><li><a
        href="/routes/help/EventAvailabilitiesApi::getSlotEvents">GET /api/event-availabilities/slot-events</a></li><li><a
        href="/routes/help/EventManagerController::home">Strona główna menedżera wydarzeń (/eventManager)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.EventAvailabilitiesController.help',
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
      <p class="mb-0">Shows the contextual help article of the availability statistics page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>EventManager</strong> authorization (granted through a group). The HTTP method is checked
        first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor
        who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An information page with the text of the translation <code>Help_/availabilities</code> (response rate, breakdown
        by time slot, actual participation, average and total) and a back button that returns to the previous page. Nothing is
        written.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist in the current language, the message “Help article not found” is shown
        instead.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventAvailabilitiesController::showAvailabilityStats">GET /availabilities</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page de statistiques de disponibilité.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>EventManager</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page d’information avec le texte de la traduction <code>Help_/availabilities</code> (taux de réponses,
        répartition par créneau, participation effective, moyenne et total) et un bouton de retour vers la page précédente. Rien n’est
        écrit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à la
        place.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventAvailabilitiesController::showAvailabilityStats">GET /availabilities</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony statystyk dostępności.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>EventManager</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona informacyjna z tekstem tłumaczenia <code>Help_/availabilities</code> (wskaźnik odpowiedzi, podział według
        przedziałów czasowych, rzeczywista frekwencja, średnia i suma) i przyciskiem powrotu do poprzedniej strony. Nic nie jest
        zapisywane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje w bieżącym języku, zamiast niego wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/EventAvailabilitiesController::showAvailabilityStats">GET /availabilities</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 151;
    }
}
