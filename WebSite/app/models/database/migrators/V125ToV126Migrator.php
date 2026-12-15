<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V125ToV126Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Help of the Leapfrog game: contextual help of the page and route help texts (uniform template)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/game/leapfrog',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Sheep leapfrog</span>
    </div>
    <div class="card-body">
      <p>A puzzle for one player: the fat sheep of the meadow must give up their place to the lean sheep of the sheepfold.</p>
      <dl class="mb-0">
        <dt>The board</dt>
        <dd>Seven squares: the three lean sheep on the left, the three fat sheep on the right, and one free square between
          them.</dd>
        <dt>Moving</dt>
        <dd>Click a sheep. The lean sheep go to the right and the fat sheep go to the left, never backwards. A sheep moves one
          square forward if it is free, or jumps over exactly one sheep if the square after it is free.</dd>
        <dt>Blocked sheep</dt>
        <dd>A sheep that cannot move shakes when you click on it.</dd>
        <dt>Winning</dt>
        <dd>You win when the three fat sheep are on the three squares on the left. The game is over when no sheep can move any
          more: it is lost if it is not won.</dd>
        <dt>Counter</dt>
        <dd>The number of moves is displayed under the board. The shortest solution takes 15 moves.</dd>
        <dt>Playing again</dt>
        <dd>When the game is over, <strong>Play again</strong> starts a new one. Reloading the page also starts a new game.</dd>
        <dt>What is recorded</dt>
        <dd>Each move and the end of the game are written in the log of the site with an identifier of the game. Administrators
          read them in the statistics.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Saute-mouton</span>
    </div>
    <div class="card-body">
      <p>Un casse-tête pour un joueur : les moutons gras du prée doivent céder leur place aux moutons maigres de la
        bergerie.</p>
      <dl class="mb-0">
        <dt>Le plateau</dt>
        <dd>Sept cases : les trois moutons maigres à gauche, les trois moutons gras à droite, et une case libre entre eux.</dd>
        <dt>Déplacer</dt>
        <dd>Cliquez sur un mouton. Les moutons maigres vont vers la droite et les moutons gras vers la gauche, jamais en
          arrière. Un mouton avance d’une case si elle est libre, ou saute par-dessus un seul mouton si la case d’après est
          libre.</dd>
        <dt>Mouton bloqué</dt>
        <dd>Un mouton qui ne peut pas bouger se secoue quand vous cliquez dessus.</dd>
        <dt>Gagner</dt>
        <dd>Vous gagnez quand les trois moutons gras sont sur les trois cases de gauche. La partie est terminée quand plus aucun
          mouton ne peut bouger : elle est perdue si elle n’est pas gagnée.</dd>
        <dt>Compteur</dt>
        <dd>Le nombre de déplacements est affiché sous le plateau. La solution la plus courte demande 15 déplacements.</dd>
        <dt>Rejouer</dt>
        <dd>Quand la partie est terminée, <strong>Rejouer</strong> en lance une nouvelle. Recharger la page lance aussi une
          nouvelle partie.</dd>
        <dt>Ce qui est enregistré</dt>
        <dd>Chaque déplacement et la fin de la partie sont écrits dans le journal du site avec un identifiant de partie. Les
          administrateurs les lisent dans les statistiques.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Przeskakiwanie owiec</span>
    </div>
    <div class="card-body">
      <p>Łamigłówka dla jednego gracza: tłuste owce z pastwiska muszą ustąpić miejsca chudym owcom z owczarni.</p>
      <dl class="mb-0">
        <dt>Plansza</dt>
        <dd>Siedem pól: trzy chude owce po lewej, trzy tłuste owce po prawej i jedno wolne pole między nimi.</dd>
        <dt>Ruch</dt>
        <dd>Kliknij owcę. Chude owce idą w prawo, a tłuste w lewo, nigdy do tyłu. Owca przechodzi o jedno pole do przodu, jeśli
          jest wolne, albo przeskakuje dokładnie jedną owcę, jeśli następne pole jest wolne.</dd>
        <dt>Zablokowana owca</dt>
        <dd>Owca, która nie może się poruszyć, otrząsa się po kliknięciu.</dd>
        <dt>Wygrana</dt>
        <dd>Wygrywasz, gdy trzy tłuste owce stoją na trzech polach po lewej. Gra kończy się, gdy żadna owca nie może już się
          poruszyć: jest przegrana, jeśli nie jest wygrana.</dd>
        <dt>Licznik</dt>
        <dd>Liczba ruchów jest wyświetlana pod planszą. Najkrótsze rozwiązanie wymaga 15 ruchów.</dd>
        <dt>Gra od nowa</dt>
        <dd>Po zakończeniu gry <strong>Zagraj ponownie</strong> rozpoczyna nową. Przeładowanie strony również rozpoczyna nową
          grę.</dd>
        <dt>Co jest zapisywane</dt>
        <dd>Każdy ruch i koniec gry są zapisywane w dzienniku witryny z identyfikatorem gry. Administratorzy czytają je w
          statystykach.</dd>
      </dl>
    </div>
  </div>
</div>');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.LeapfrogController.play',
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
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">The Leapfrog game: a puzzle where three lean sheep and three fat sheep must swap their places.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An HTML page with the goal, the rules, a board of seven squares (the lean sheep on the left, the fat
        sheep on the right, one free square in the middle) and a counter of moves. The game runs in the browser.</li><li>Each load
        of the page creates a new game identifier (the session and a random number). Every move and the end of the game are sent
        to the server, which writes them in the log (<a href="/routes/help/LeapfrogApi::logMovement">POST /api/leapfrog</a>); the
        statistics are built from it.</li><li>The navbar shows the icon of the <a href="/game/leapfrog/help">contextual
        help</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Reloading the page starts a new game; a game that was not over stays in the statistics without a
        result.</li><li>The game needs JavaScript: without it only the goal and the rules are shown.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::playHelp">Help of the game
        (/game/leapfrog/help)</a></li><li><a href="/routes/help/LeapfrogController::statistics">Leapfrog statistics
        (/game/leapfrog/statistics)</a></li><li><a href="/routes/help/LeapfrogApi::logMovement">Log of a move (POST
        /api/leapfrog)</a></li></ul>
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
      <p class="mb-0">Le jeu du saute-mouton : un casse-tête où trois moutons maigres et trois moutons gras doivent échanger
        leurs places.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page HTML avec le but, les règles, un plateau de sept cases (les moutons maigres à gauche, les
        moutons gras à droite, une case libre au milieu) et un compteur de déplacements. Le jeu se déroule dans le
        navigateur.</li><li>Chaque chargement de la page crée un nouvel identifiant de partie (la session et un nombre aléatoire).
        Chaque déplacement et la fin de la partie sont envoyés au serveur, qui les écrit dans le journal
        (<a href="/routes/help/LeapfrogApi::logMovement">POST /api/leapfrog</a>) ; les statistiques en sont tirées.</li><li>La
        barre de navigation affiche l’icône de l’<a href="/game/leapfrog/help">aide contextuelle</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Recharger la page lance une nouvelle partie ; une partie qui n’était pas terminée reste dans les
        statistiques sans résultat.</li><li>Le jeu a besoin de JavaScript : sans lui, seuls le but et les règles sont
        affichés.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::playHelp">Aide du jeu
        (/game/leapfrog/help)</a></li><li><a href="/routes/help/LeapfrogController::statistics">Statistiques du saute-mouton
        (/game/leapfrog/statistics)</a></li><li><a href="/routes/help/LeapfrogApi::logMovement">Journal d’un déplacement (POST
        /api/leapfrog)</a></li></ul>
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
      <p class="mb-0">Gra w skok przez owce: łamigłówka, w której trzy chude i trzy tłuste owce muszą zamienić się miejscami.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona HTML z celem, zasadami, planszą siedmiu pól (chude owce po lewej, tłuste po prawej, jedno
        wolne pole pośrodku) i licznikiem ruchów. Gra działa w przeglądarce.</li><li>Każde załadowanie strony tworzy nowy
        identyfikator gry (sesja i liczba losowa). Każdy ruch i koniec gry są wysyłane do serwera, który zapisuje je w dzienniku
        (<a href="/routes/help/LeapfrogApi::logMovement">POST /api/leapfrog</a>); na ich podstawie budowane są
        statystyki.</li><li>Pasek nawigacji pokazuje ikonę <a href="/game/leapfrog/help">pomocy kontekstowej</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Przeładowanie strony rozpoczyna nową grę; gra, która nie została zakończona, pozostaje w statystykach
        bez wyniku.</li><li>Gra wymaga JavaScriptu: bez niego widoczne są tylko cel i zasady.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::playHelp">Pomoc gry
        (/game/leapfrog/help)</a></li><li><a href="/routes/help/LeapfrogController::statistics">Statystyki skoku przez owce
        (/game/leapfrog/statistics)</a></li><li><a href="/routes/help/LeapfrogApi::logMovement">Dziennik ruchu (POST
        /api/leapfrog)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.LeapfrogController.playHelp',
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
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the page <code>/game/leapfrog</code>, in the language of the current
        user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/game/leapfrog</code> and a back button
        that returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Leapfrog game (/game/leapfrog)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/game/leapfrog</code>, dans la langue de
        l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/game/leapfrog</code> et un bouton de
        retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Jeu du saute-mouton (/game/leapfrog)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/game/leapfrog</code> w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/game/leapfrog</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Gra w skok przez owce (/game/leapfrog)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.LeapfrogController.statistics',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Administrator (isAdministrator)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">List of the Leapfrog games played on the site, with filters and pagination, built from the log of the
        application.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Administrators (GET only, otherwise <em>405 Method Not Allowed</em>; otherwise <em>403 Forbidden</em>). A
        visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to
        the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Query string, all optional. Filters: <code>date</code>, <code>who</code>, <code>sessionId</code>,
        <code>movementCount</code> and <code>gameResult</code>; each keeps the rows that contain the
        text.</li><li><code>tablePage</code>: page number, starting at 1; a number out of range is replaced by the nearest
        existing page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>One row per game, read in the log database through the view <code>leapfrog_statistics</code>, which
        is created on the first use if it does not exist. Columns: date (the day of the log lines), who played, the game (its
        identifier), the number of movements and the result.</li><li>The page is the table of the games layout, with its
        <a href="/game/leapfrog/statistics/help">contextual help</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The result is <code>won</code> or <code>lost</code> when the line &ldquo;Game over&rdquo; was logged,
        and empty for a game that was not finished.</li><li>The statistics read the text of the log lines sent by the game
        (<code>Session &lt;id&gt;: Moved sheep…</code>, <code>Game over: won</code>): these messages must not be changed or
        translated.</li><li>A filter value that the input rules reject is ignored, as if the field were empty.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Leapfrog game (/game/leapfrog)</a></li></ul>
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
        <span class="badge bg-secondary">Administrateur (isAdministrator)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Liste des parties de saute-mouton jouées sur le site, avec filtres et pagination, construite à partir du
        journal de l’application.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les administrateurs (GET uniquement, sinon <em>405 Méthode non autorisée</em> ; sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté
        automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Chaîne de requête, tous facultatifs. Filtres : <code>date</code>, <code>who</code>,
        <code>sessionId</code>, <code>movementCount</code> et <code>gameResult</code> ; chacun conserve les lignes qui contiennent
        le texte.</li><li><code>tablePage</code> : numéro de page, à partir de 1 ; un numéro hors limites est remplacé par la page
        existante la plus proche.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une ligne par partie, lue dans la base des journaux par la vue <code>leapfrog_statistics</code>,
        créée à la première utilisation si elle n’existe pas. Colonnes : date (le jour des lignes du journal), qui a joué, la
        partie (son identifiant), le nombre de déplacements et le résultat.</li><li>La page est le tableau de la mise en page des
        jeux, avec son <a href="/game/leapfrog/statistics/help">aide contextuelle</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Le résultat est <code>won</code> ou <code>lost</code> quand la ligne « Game over » a été journalisée,
        et vide pour une partie non terminée.</li><li>Les statistiques lisent le texte des lignes de journal envoyées par le jeu
        (<code>Session &lt;id&gt;: Moved sheep…</code>, <code>Game over: won</code>) : ces messages ne doivent pas être modifiés
        ni traduits.</li><li>Une valeur de filtre rejetée par les règles de saisie est ignorée, comme si le champ était
        vide.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Jeu du saute-mouton (/game/leapfrog)</a></li></ul>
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
        <span class="badge bg-secondary">Administrator (isAdministrator)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Lista gier w skok przez owce rozegranych w witrynie, z filtrami i paginacją, zbudowana na podstawie
        dziennika aplikacji.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Administratorzy (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>; w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i
        przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Parametry zapytania, wszystkie opcjonalne. Filtry: <code>date</code>, <code>who</code>,
        <code>sessionId</code>, <code>movementCount</code> i <code>gameResult</code>; każdy zachowuje wiersze zawierające
        tekst.</li><li><code>tablePage</code>: numer strony, od 1; numer spoza zakresu jest zastępowany najbliższą istniejącą
        stroną.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Jeden wiersz na grę, odczytany w bazie dzienników przez widok <code>leapfrog_statistics</code>,
        tworzony przy pierwszym użyciu, jeśli nie istnieje. Kolumny: data (dzień wpisów dziennika), kto grał, gra (jej
        identyfikator), liczba ruchów i wynik.</li><li>Strona to tabela w układzie gier z własną
        <a href="/game/leapfrog/statistics/help">pomocą kontekstową</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Wynik to <code>won</code> lub <code>lost</code>, gdy zapisano wiersz „Game over”, i puste dla gry
        niezakończonej.</li><li>Statystyki odczytują treść wpisów dziennika wysyłanych przez grę (<code>Session &lt;id&gt;: Moved
        sheep…</code>, <code>Game over: won</code>): tych komunikatów nie wolno zmieniać ani tłumaczyć.</li><li>Wartość filtra
        odrzucona przez reguły wejściowe jest ignorowana, tak jakby pole było puste.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Gra w skok przez owce (/game/leapfrog)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.LeapfrogApi.logMovement',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">none (isAnybody)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Writes a line of the Leapfrog game in the log of the application. It is called by the game for each move
        and at the end of a game.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is checked, only the method (POST
        only, otherwise a JSON <em>405</em> answer).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">JSON body <code>{"message": "..."}</code>: the text of the line. The game sends <code>Session &lt;id&gt;:
        Moved sheep from &lt;a&gt; to &lt;b&gt; at movement &lt;n&gt;</code> and <code>Session &lt;id&gt;: Game over: won|lost
        after &lt;n&gt; moves</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">The text is written in the log with the code 200 (OK), and the answer is a JSON success. The
        <a href="/routes/help/LeapfrogController::statistics">statistics</a> are built from these lines.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the body is not valid JSON, the answer is a JSON <em>400 Bad Request</em> (&ldquo;Invalid
        data&rdquo;) and nothing is written.</li><li>A missing message is written as an empty text. The route does not limit the
        length of the text nor the number of calls.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Leapfrog game
        (/game/leapfrog)</a></li><li><a href="/routes/help/LeapfrogController::statistics">Leapfrog statistics
        (/game/leapfrog/statistics)</a></li></ul>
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
        <span class="badge bg-secondary">aucune (isAnybody)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Écrit une ligne du jeu du saute-mouton dans le journal de l’application. Elle est appelée par le jeu à
        chaque déplacement et à la fin d’une partie.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est vérifiée, seulement la
        méthode (POST uniquement, sinon une réponse JSON <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Corps JSON <code>{"message": "..."}</code> : le texte de la ligne. Le jeu envoie <code>Session &lt;id&gt;:
        Moved sheep from &lt;a&gt; to &lt;b&gt; at movement &lt;n&gt;</code> et <code>Session &lt;id&gt;: Game over: won|lost
        after &lt;n&gt; moves</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Le texte est écrit dans le journal avec le code 200 (OK), et la réponse est un succès JSON. Les
        <a href="/routes/help/LeapfrogController::statistics">statistiques</a> sont construites à partir de ces lignes.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si le corps n’est pas du JSON valide, la réponse est un JSON <em>400 Requête incorrecte</em>
        (« Invalid data ») et rien n’est écrit.</li><li>Un message absent est écrit comme un texte vide. La route ne limite ni la
        longueur du texte ni le nombre d’appels.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Jeu du saute-mouton
        (/game/leapfrog)</a></li><li><a href="/routes/help/LeapfrogController::statistics">Statistiques du saute-mouton
        (/game/leapfrog/statistics)</a></li></ul>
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
        <span class="badge bg-secondary">brak (isAnybody)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje wiersz gry w skok przez owce w dzienniku aplikacji. Jest wywoływana przez grę przy każdym ruchu i
        na końcu gry.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest sprawdzane żadne uprawnienie, tylko metoda (tylko
        POST, w przeciwnym razie odpowiedź JSON <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Ciało JSON <code>{"message": "..."}</code>: treść wpisu. Gra wysyła <code>Session &lt;id&gt;: Moved sheep
        from &lt;a&gt; to &lt;b&gt; at movement &lt;n&gt;</code> i <code>Session &lt;id&gt;: Game over: won|lost after &lt;n&gt;
        moves</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Tekst jest zapisywany w dzienniku z kodem 200 (OK), a odpowiedzią jest sukces JSON.
        <a href="/routes/help/LeapfrogController::statistics">Statystyki</a> są budowane z tych wpisów.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli ciało nie jest prawidłowym JSON, odpowiedzią jest JSON <em>400 Bad Request</em> („Invalid
        data”) i nic nie jest zapisywane.</li><li>Brakujący komunikat jest zapisywany jako pusty tekst. Trasa nie ogranicza
        długości tekstu ani liczby wywołań.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::play">Gra w skok przez owce
        (/game/leapfrog)</a></li><li><a href="/routes/help/LeapfrogController::statistics">Statystyki skoku przez owce
        (/game/leapfrog/statistics)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 126;
    }
}
