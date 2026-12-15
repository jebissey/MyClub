<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V126ToV127Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Help of the Make the Target game: contextual help of the page and of the statistics, route help texts
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/game/makethetarget',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Make the Target</span>
    </div>
    <div class="card-body">
      <p>A numbers game: combine the tiles with the four operations to reach the target exactly.</p>
      <dl class="mb-0">
        <dt>The draw</dt>
        <dd>A game is drawn when the page opens; <strong>Draw tiles</strong> draws a new one. There are six tiles: from 0 to 4
          large numbers (25, 50, 75, 100) and the others small numbers (1 to 10), never twice the same one. The target is a number
          from 100 to 999.</dd>
        <dt>Playing</dt>
        <dd>Click two tiles, then an operation (+ &minus; &times; &divide;). The result becomes a new tile, the two tiles used
          are crossed out, and the operation is added to the history with a counter.</dd>
        <dt>Allowed operations</dt>
        <dd>&minus; always gives the positive difference. &times; is refused with a 1 and when the product reaches 2000.
          &divide; is refused with a 1 and when the division is not exact (the larger number is divided by the smaller). A refused
          operation is not applied.</dd>
        <dt>Winning</dt>
        <dd>You win as soon as a result is exactly the target: &ldquo;Target reached!&rdquo; is displayed with the number of
          operations, and <strong>New game</strong> starts another one. There is no defeat: you can keep trying or restart.</dd>
        <dt>Solution</dt>
        <dd>The <strong>Solution</strong> button searches the tiles of the game. It shows the steps when the target can be
          reached, otherwise the best possible result. Asking for it is recorded like the rest.</dd>
        <dt>Restart</dt>
        <dd><strong>Restart</strong> takes the same tiles again from the beginning: the history and the counter are reset.</dd>
        <dt>What is recorded</dt>
        <dd>The draw, each operation, the requests for the solution, the resets and the win are written in the log of the site
          with an identifier of the game. The statistics page counts them.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Le Compte est bon</span>
    </div>
    <div class="card-body">
      <p>Un jeu de chiffres : combinez les plaques avec les quatre opérations pour obtenir exactement le total.</p>
      <dl class="mb-0">
        <dt>Le tirage</dt>
        <dd>Une partie est tirée à l’ouverture de la page ; <strong>Tirer les plaques</strong> en tire une nouvelle. Il y a six
          plaques : de 0 à 4 grands nombres (25, 50, 75, 100) et les autres petits (1 à 10), jamais deux fois le même. Le total
          est un nombre de 100 à 999.</dd>
        <dt>Jouer</dt>
        <dd>Cliquez sur deux plaques, puis sur une opération (+ &minus; &times; &divide;). Le résultat devient une nouvelle
          plaque, les deux plaques utilisées sont barrées, et l’opération est ajoutée à l’historique avec un compteur.</dd>
        <dt>Opérations autorisées</dt>
        <dd>&minus; donne toujours la différence positive. &times; est refusée avec un 1 et quand le produit atteint 2000.
          &divide; est refusée avec un 1 et quand la division n’est pas exacte (le plus grand nombre est divisé par le plus
          petit). Une opération refusée n’est pas appliquée.</dd>
        <dt>Gagner</dt>
        <dd>Vous gagnez dès qu’un résultat est exactement le total : « Le compte est bon ! » s’affiche avec le nombre
          d’opérations, et <strong>Nouvelle partie</strong> en lance une autre. Il n’y a pas de défaite : vous pouvez continuer
          d’essayer ou recommencer.</dd>
        <dt>Solution</dt>
        <dd>Le bouton <strong>Solution</strong> cherche avec les plaques de la partie. Il montre les étapes quand le total peut
          être atteint, sinon le meilleur résultat possible. La demande est enregistrée comme le reste.</dd>
        <dt>Recommencer</dt>
        <dd><strong>Recommencer</strong> reprend les mêmes plaques depuis le début : l’historique et le compteur sont remis à
          zéro.</dd>
        <dt>Ce qui est enregistré</dt>
        <dd>Le tirage, chaque opération, les demandes de solution, les remises à zéro et la victoire sont écrits dans le journal
          du site avec un identifiant de partie. La page de statistiques les compte.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Traf cel</span>
    </div>
    <div class="card-body">
      <p>Gra liczbowa: połącz płytki czterema działaniami, aby dokładnie osiągnąć liczbę docelową.</p>
      <dl class="mb-0">
        <dt>Losowanie</dt>
        <dd>Gra jest losowana po otwarciu strony; <strong>Wylosuj płytki</strong> losuje nową. Jest sześć płytek: od 0 do 4
          dużych liczb (25, 50, 75, 100), a pozostałe to małe (1 do 10), nigdy dwa razy ta sama. Liczba docelowa to liczba od 100
          do 999.</dd>
        <dt>Gra</dt>
        <dd>Kliknij dwie płytki, a potem działanie (+ &minus; &times; &divide;). Wynik staje się nową płytką, dwie użyte płytki
          są przekreślane, a działanie jest dodawane do historii z licznikiem.</dd>
        <dt>Dozwolone działania</dt>
        <dd>&minus; zawsze daje dodatnią różnicę. &times; jest odrzucane z jedynką i gdy iloczyn osiąga 2000. &divide; jest
          odrzucane z jedynką i gdy dzielenie nie jest dokładne (większą liczbę dzieli się przez mniejszą). Odrzucone działanie
          nie jest stosowane.</dd>
        <dt>Wygrana</dt>
        <dd>Wygrywasz, gdy tylko wynik równa się dokładnie liczbie docelowej: wyświetlane jest „Cel osiągnięty!” z liczbą
          działań, a <strong>Nowa gra</strong> rozpoczyna kolejną. Nie ma przegranej: możesz próbować dalej lub zacząć od
          nowa.</dd>
        <dt>Rozwiązanie</dt>
        <dd>Przycisk <strong>Rozwiązanie</strong> przeszukuje płytki gry. Pokazuje kroki, gdy cel można osiągnąć, w przeciwnym
          razie najlepszy możliwy wynik. Prośba jest zapisywana jak reszta.</dd>
        <dt>Od nowa</dt>
        <dd><strong>Od nowa</strong> bierze te same płytki od początku: historia i licznik są zerowane.</dd>
        <dt>Co jest zapisywane</dt>
        <dd>Losowanie, każde działanie, prośby o rozwiązanie, resety i wygrana są zapisywane w dzienniku witryny z
          identyfikatorem gry. Strona statystyk je zlicza.</dd>
      </dl>
    </div>
  </div>
</div>'),
('Help_/game/makethetarget/statistics',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Make the Target statistics</span>
    </div>
    <div class="card-body">
      <p>This page lists the games of Make the Target played on the site. It is open to everybody.</p>
      <dl class="mb-0">
        <dt>Rows</dt>
        <dd>One row per game played on the site, built from the log of the application.</dd>
        <dt>Columns</dt>
        <dd>Date; who played; the game (identifier of the game session); the number of operations; and the result.</dd>
        <dt>Result</dt>
        <dd>The result is &ldquo;won&rdquo; when the target was reached, and empty otherwise: the game has no defeat.</dd>
        <dt>Filters</dt>
        <dd>Open the <strong>Filters</strong> panel to search. A filter keeps the rows that contain the typed text, whatever the
          case; when several filters are filled in, a row must match all of them. The filters are part of the address of the page,
          so a filtered list can be bookmarked.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Statistiques du Compte est bon</span>
    </div>
    <div class="card-body">
      <p>Cette page liste les parties du Compte est bon jouées sur le site. Elle est ouverte à tout le monde.</p>
      <dl class="mb-0">
        <dt>Lignes</dt>
        <dd>Une ligne par partie jouée sur le site, construite à partir du journal de l’application.</dd>
        <dt>Colonnes</dt>
        <dd>Date ; qui a joué ; la partie (identifiant de la session de jeu) ; le nombre d’opérations ; et le résultat.</dd>
        <dt>Résultat</dt>
        <dd>Le résultat est « won » quand le total a été atteint, et vide sinon : le jeu n’a pas de défaite.</dd>
        <dt>Filtres</dt>
        <dd>Ouvrez le panneau <strong>Filtres</strong> pour chercher. Un filtre conserve les lignes qui contiennent le texte
          saisi, sans tenir compte de la casse ; si plusieurs filtres sont renseignés, une ligne doit tous les respecter. Les
          filtres font partie de l’adresse de la page : une liste filtrée peut donc être mise en favori.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Statystyki Make the Target</span>
    </div>
    <div class="card-body">
      <p>Ta strona wyświetla gry Make the Target rozegrane w witrynie. Jest otwarta dla wszystkich.</p>
      <dl class="mb-0">
        <dt>Wiersze</dt>
        <dd>Jeden wiersz na grę rozegraną w witrynie, zbudowany na podstawie dziennika aplikacji.</dd>
        <dt>Kolumny</dt>
        <dd>Data; kto grał; gra (identyfikator sesji gry); liczba działań; oraz wynik.</dd>
        <dt>Wynik</dt>
        <dd>Wynik to „won”, gdy cel został osiągnięty, i puste w przeciwnym razie: gra nie ma przegranej.</dd>
        <dt>Filtry</dt>
        <dd>Otwórz panel <strong>Filtry</strong>, aby szukać. Filtr zachowuje wiersze zawierające wpisany tekst, bez względu na
          wielkość liter; gdy wypełnionych jest kilka filtrów, wiersz musi spełniać wszystkie. Filtry są częścią adresu strony,
          więc przefiltrowaną listę można dodać do zakładek.</dd>
      </dl>
    </div>
  </div>
</div>');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.MakeTheTargetController.play',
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
      <p class="mb-0">The Make the Target game: combine six number tiles with the four operations to reach a target number
        exactly.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An HTML page with the rules, the buttons (draw tiles, solution, restart), the target, the tiles, the
        four operations, the history of the operations and a counter. The game runs in the browser and a first game is drawn as
        soon as the page is loaded.</li><li>Each load of the page creates a new game identifier (the session and a random number).
        The drawing, each operation, the requests for the solution, the resets and the win are sent to the server, which writes
        them in the log (<a href="/routes/help/MakeTheTargetApi::logMovement">POST /api/makethetarget</a>); the statistics are
        built from it.</li><li>The navbar shows the icon of the <a href="/game/makethetarget/help">contextual help</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Reloading the page draws a new game with a new identifier; a game that was not won stays in the
        statistics without a result.</li><li>The game needs JavaScript: without it only the rules are shown.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::playHelp">Help of the game
        (/game/makethetarget/help)</a></li><li><a href="/routes/help/MakeTheTargetController::statistics">Make the Target
        statistics (/game/makethetarget/statistics)</a></li><li><a href="/routes/help/MakeTheTargetApi::logMovement">Log of an
        action (POST /api/makethetarget)</a></li></ul>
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
      <p class="mb-0">Le jeu du Compte est bon : combinez six plaques de nombres avec les quatre opérations pour obtenir
        exactement un total.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page HTML avec les règles, les boutons (tirer les plaques, solution, recommencer), le total à
        obtenir, les plaques, les quatre opérations, l’historique des opérations et un compteur. Le jeu se déroule dans le
        navigateur et une première partie est tirée dès le chargement de la page.</li><li>Chaque chargement de la page crée un
        nouvel identifiant de partie (la session et un nombre aléatoire). Le tirage, chaque opération, les demandes de solution,
        les remises à zéro et la victoire sont envoyés au serveur, qui les écrit dans le journal
        (<a href="/routes/help/MakeTheTargetApi::logMovement">POST /api/makethetarget</a>) ; les statistiques en sont
        tirées.</li><li>La barre de navigation affiche l’icône de l’<a href="/game/makethetarget/help">aide
        contextuelle</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Recharger la page tire une nouvelle partie avec un nouvel identifiant ; une partie non gagnée reste
        dans les statistiques sans résultat.</li><li>Le jeu a besoin de JavaScript : sans lui, seules les règles sont
        affichées.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::playHelp">Aide du jeu
        (/game/makethetarget/help)</a></li><li><a href="/routes/help/MakeTheTargetController::statistics">Statistiques du Compte
        est bon (/game/makethetarget/statistics)</a></li><li><a href="/routes/help/MakeTheTargetApi::logMovement">Journal d’une
        action (POST /api/makethetarget)</a></li></ul>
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
      <p class="mb-0">Gra Traf cel: połącz sześć płytek z liczbami czterema działaniami, aby dokładnie osiągnąć liczbę
        docelową.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona HTML z zasadami, przyciskami (losuj płytki, rozwiązanie, od nowa), liczbą docelową, płytkami,
        czterema działaniami, historią działań i licznikiem. Gra działa w przeglądarce, a pierwsza gra jest losowana zaraz po
        załadowaniu strony.</li><li>Każde załadowanie strony tworzy nowy identyfikator gry (sesja i liczba losowa). Losowanie,
        każde działanie, prośby o rozwiązanie, resety i wygrana są wysyłane do serwera, który zapisuje je w dzienniku
        (<a href="/routes/help/MakeTheTargetApi::logMovement">POST /api/makethetarget</a>); na ich podstawie budowane są
        statystyki.</li><li>Pasek nawigacji pokazuje ikonę <a href="/game/makethetarget/help">pomocy kontekstowej</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Przeładowanie strony losuje nową grę z nowym identyfikatorem; gra niewygrana pozostaje w statystykach
        bez wyniku.</li><li>Gra wymaga JavaScriptu: bez niego widoczne są tylko zasady.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::playHelp">Pomoc gry
        (/game/makethetarget/help)</a></li><li><a href="/routes/help/MakeTheTargetController::statistics">Statystyki Make the
        Target (/game/makethetarget/statistics)</a></li><li><a href="/routes/help/MakeTheTargetApi::logMovement">Dziennik akcji
        (POST /api/makethetarget)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.MakeTheTargetController.playHelp',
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
      <p class="mb-0">Shows the contextual help article of the page <code>/game/makethetarget</code>, in the language of the
        current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/game/makethetarget</code> and a back
        button that returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Make the Target game
        (/game/makethetarget)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/game/makethetarget</code>, dans la langue de
        l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/game/makethetarget</code> et un bouton
        de retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Jeu du Compte est bon
        (/game/makethetarget)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/game/makethetarget</code> w języku bieżącego
        użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/game/makethetarget</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Gra Traf cel (/game/makethetarget)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.MakeTheTargetController.statistics',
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
      <p class="mb-0">List of the Make the Target games played on the site, with filters and pagination, built from the log of
        the application.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>). The column &ldquo;who&rdquo; is therefore visible to everybody.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Query string, all optional. Filters: <code>date</code>, <code>who</code>, <code>sessionId</code>,
        <code>operationCount</code> and <code>gameResult</code>; each keeps the rows that contain the
        text.</li><li><code>tablePage</code>: page number, starting at 1; a number out of range is replaced by the nearest
        existing page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>One row per game, read in the log database through the view <code>makethetarget_statistics</code>,
        which is created on the first use if it does not exist. Columns: date, who played, the game (its identifier), the number
        of operations and the result.</li><li>When a game has several lines, the line of the win is kept in priority. The reset
        button of the filters comes back to this page without filter.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The result is <code>won</code> when the line &ldquo;Game won&rdquo; was logged, and empty otherwise:
        the game has no losing result.</li><li>The statistics read the text of the log lines sent by the game (<code>New game
        drawn</code>, <code>Operation:</code>, <code>Game won</code>, <code>Solution requested</code>): these messages must not be
        changed or translated.</li><li>A filter value that the input rules reject is ignored, as if the field were
        empty.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Make the Target game
        (/game/makethetarget)</a></li></ul>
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
      <p class="mb-0">Liste des parties du Compte est bon jouées sur le site, avec filtres et pagination, construite à partir du
        journal de l’application.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>). La colonne « qui » est donc visible par tout le monde.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Chaîne de requête, tous facultatifs. Filtres : <code>date</code>, <code>who</code>,
        <code>sessionId</code>, <code>operationCount</code> et <code>gameResult</code> ; chacun conserve les lignes qui
        contiennent le texte.</li><li><code>tablePage</code> : numéro de page, à partir de 1 ; un numéro hors limites est remplacé
        par la page existante la plus proche.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une ligne par partie, lue dans la base des journaux par la vue <code>makethetarget_statistics</code>,
        créée à la première utilisation si elle n’existe pas. Colonnes : date, qui a joué, la partie (son identifiant), le nombre
        d’opérations et le résultat.</li><li>Quand une partie a plusieurs lignes, la ligne de la victoire est gardée en priorité.
        Le bouton de réinitialisation des filtres revient à cette page sans filtre.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Le résultat est <code>won</code> quand la ligne « Game won » a été journalisée, et vide sinon : le
        jeu n’a pas de résultat perdu.</li><li>Les statistiques lisent le texte des lignes de journal envoyées par le jeu
        (<code>New game drawn</code>, <code>Operation:</code>, <code>Game won</code>, <code>Solution requested</code>) : ces
        messages ne doivent pas être modifiés ni traduits.</li><li>Une valeur de filtre rejetée par les règles de saisie est
        ignorée, comme si le champ était vide.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Jeu du Compte est bon
        (/game/makethetarget)</a></li></ul>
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
      <p class="mb-0">Lista gier Make the Target rozegranych w witrynie, z filtrami i paginacją, zbudowana na podstawie
        dziennika aplikacji.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>). Kolumna „kto” jest więc widoczna dla wszystkich.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Parametry zapytania, wszystkie opcjonalne. Filtry: <code>date</code>, <code>who</code>,
        <code>sessionId</code>, <code>operationCount</code> i <code>gameResult</code>; każdy zachowuje wiersze zawierające
        tekst.</li><li><code>tablePage</code>: numer strony, od 1; numer spoza zakresu jest zastępowany najbliższą istniejącą
        stroną.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Jeden wiersz na grę, odczytany w bazie dzienników przez widok <code>makethetarget_statistics</code>,
        tworzony przy pierwszym użyciu, jeśli nie istnieje. Kolumny: data, kto grał, gra (jej identyfikator), liczba działań i
        wynik.</li><li>Gdy gra ma kilka wierszy, wiersz wygranej jest zachowywany w pierwszej kolejności. Przycisk resetowania
        filtrów wraca do tej strony bez filtra.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Wynik to <code>won</code>, gdy zapisano wiersz „Game won”, i puste w przeciwnym razie: gra nie ma
        wyniku przegranej.</li><li>Statystyki odczytują treść wpisów dziennika wysyłanych przez grę (<code>New game drawn</code>,
        <code>Operation:</code>, <code>Game won</code>, <code>Solution requested</code>): tych komunikatów nie wolno zmieniać ani
        tłumaczyć.</li><li>Wartość filtra odrzucona przez reguły wejściowe jest ignorowana, tak jakby pole było puste.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Gra Traf cel (/game/makethetarget)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.MakeTheTargetApi.logMovement',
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
      <p class="mb-0">Writes a line of the Make the Target game in the log of the application. It is called by the game for each
        drawing, operation, request for the solution, reset and win.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is checked, only the method (POST
        only, otherwise a JSON <em>405</em> answer).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">JSON body <code>{"message": "..."}</code>: the text of the line, written <code>Session &lt;id&gt;:
        &lt;event&gt;</code>, for example <code>Operation: 25 + 4 = 29</code> or <code>Game won in 3 moves – target
        523</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">The text is written in the log with the code 200 (OK), and the answer is a JSON success. The
        <a href="/routes/help/MakeTheTargetController::statistics">statistics</a> are built from these lines.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the body is not valid JSON, the answer is a JSON <em>400 Bad Request</em> (&ldquo;Invalid
        data&rdquo;) and nothing is written.</li><li>A missing message is written as an empty text. The route does not limit the
        length of the text nor the number of calls.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Make the Target game
        (/game/makethetarget)</a></li><li><a href="/routes/help/MakeTheTargetController::statistics">Make the Target statistics
        (/game/makethetarget/statistics)</a></li></ul>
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
      <p class="mb-0">Écrit une ligne du jeu du Compte est bon dans le journal de l’application. Elle est appelée par le jeu
        pour chaque tirage, opération, demande de solution, remise à zéro et victoire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est vérifiée, seulement la
        méthode (POST uniquement, sinon une réponse JSON <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Corps JSON <code>{"message": "..."}</code> : le texte de la ligne, écrit <code>Session &lt;id&gt;:
        &lt;événement&gt;</code>, par exemple <code>Operation: 25 + 4 = 29</code> ou <code>Game won in 3 moves – target
        523</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Le texte est écrit dans le journal avec le code 200 (OK), et la réponse est un succès JSON. Les
        <a href="/routes/help/MakeTheTargetController::statistics">statistiques</a> sont construites à partir de ces lignes.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si le corps n’est pas du JSON valide, la réponse est un JSON <em>400 Requête incorrecte</em>
        (« Invalid data ») et rien n’est écrit.</li><li>Un message absent est écrit comme un texte vide. La route ne limite ni la
        longueur du texte ni le nombre d’appels.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Jeu du Compte est bon
        (/game/makethetarget)</a></li><li><a href="/routes/help/MakeTheTargetController::statistics">Statistiques du Compte est
        bon (/game/makethetarget/statistics)</a></li></ul>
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
      <p class="mb-0">Zapisuje wiersz gry Make the Target w dzienniku aplikacji. Jest wywoływana przez grę przy każdym
        losowaniu, działaniu, prośbie o rozwiązanie, resecie i wygranej.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest sprawdzane żadne uprawnienie, tylko metoda (tylko
        POST, w przeciwnym razie odpowiedź JSON <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Ciało JSON <code>{"message": "..."}</code>: treść wpisu w formie <code>Session &lt;id&gt;:
        &lt;zdarzenie&gt;</code>, na przykład <code>Operation: 25 + 4 = 29</code> lub <code>Game won in 3 moves – target
        523</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Tekst jest zapisywany w dzienniku z kodem 200 (OK), a odpowiedzią jest sukces JSON.
        <a href="/routes/help/MakeTheTargetController::statistics">Statystyki</a> są budowane z tych wpisów.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli ciało nie jest prawidłowym JSON, odpowiedzią jest JSON <em>400 Bad Request</em> („Invalid
        data”) i nic nie jest zapisywane.</li><li>Brakujący komunikat jest zapisywany jako pusty tekst. Trasa nie ogranicza
        długości tekstu ani liczby wywołań.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::play">Gra Traf cel
        (/game/makethetarget)</a></li><li><a href="/routes/help/MakeTheTargetController::statistics">Statystyki Make the Target
        (/game/makethetarget/statistics)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 127;
    }
}
