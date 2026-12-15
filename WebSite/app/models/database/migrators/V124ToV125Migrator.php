<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V124ToV125Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Every page of the games layout has its own contextual help (the "?" icon of the navbar leads to <page>/help)
-- Removed: the route help of the former GameManagerController::help(), and the texts of Astronomy that were
-- only given to the view through the controller (now translated by the view and the script themselves)
DELETE FROM Languages WHERE Name IN (
    'designer.routes.help.GameManagerController.help',
    'astronomy.sunrise', 'astronomy.sunset', 'astronomy.moonrise', 'astronomy.moonset',
    'astronomy.horizon', 'astronomy.position_saved', 'astronomy.cookie_save_failed'
);

-- Contextual help of the games pages
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/games',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Games</span>
    </div>
    <div class="card-body">
      <p>This page is the entrance of the games and activities of the site.</p>
      <dl class="mb-0">
        <dt>Menu</dt>
        <dd>The side menu lists the games, grouped by kind. Click one to open it.</dd>
        <dt>Help</dt>
        <dd>Each game page has its own help, reached with the question mark icon of the navbar: the rules, the buttons and what
          is recorded.</dd>
        <dt>Access</dt>
        <dd>The page is open to everybody; some games ask you to sign in or to have an authorization.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Jeux</span>
    </div>
    <div class="card-body">
      <p>Cette page est l’entrée des jeux et des activités du site.</p>
      <dl class="mb-0">
        <dt>Menu</dt>
        <dd>Le menu latéral liste les jeux, regroupés par genre. Cliquez sur l’un d’eux pour l’ouvrir.</dd>
        <dt>Aide</dt>
        <dd>Chaque page de jeu a sa propre aide, accessible par l’icône point d’interrogation de la barre de navigation : les
          règles, les boutons et ce qui est enregistré.</dd>
        <dt>Accès</dt>
        <dd>La page est ouverte à tout le monde ; certains jeux demandent d’être connecté ou d’avoir une autorisation.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Gry</span>
    </div>
    <div class="card-body">
      <p>Ta strona jest wejściem do gier i aktywności witryny.</p>
      <dl class="mb-0">
        <dt>Menu</dt>
        <dd>Menu boczne wyświetla gry pogrupowane według rodzaju. Kliknij jedną, aby ją otworzyć.</dd>
        <dt>Pomoc</dt>
        <dd>Każda strona gry ma własną pomoc, dostępną przez ikonę znaku zapytania na pasku nawigacji: zasady, przyciski i to,
          co jest zapisywane.</dd>
        <dt>Dostęp</dt>
        <dd>Strona jest otwarta dla wszystkich; niektóre gry wymagają zalogowania lub uprawnienia.</dd>
      </dl>
    </div>
  </div>
</div>'),
('Help_/game/leapfrog/statistics',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Leapfrog statistics</span>
    </div>
    <div class="card-body">
      <p>Administrators only. This page lists the games of Leapfrog played on the site.</p>
      <dl class="mb-0">
        <dt>Rows</dt>
        <dd>One row per game played on the site, built from the log of the application.</dd>
        <dt>Columns</dt>
        <dd>Date; who played; the game (identifier of the game session); the number of movements of the sheep; and the
          result.</dd>
        <dt>Filters</dt>
        <dd>Open the <strong>Filters</strong> panel to search. A filter keeps the rows that contain the typed text, whatever the
          case; when several filters are filled in, a row must match all of them. The filters are part of the address of the page,
          so a filtered list can be bookmarked.</dd>
        <dt>Result</dt>
        <dd>The result is &ldquo;won&rdquo; or &ldquo;lost&rdquo; when the game is over, and empty when the game was not
          finished.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Statistiques du saute-mouton</span>
    </div>
    <div class="card-body">
      <p>Réservé aux administrateurs. Cette page liste les parties de saute-mouton jouées sur le site.</p>
      <dl class="mb-0">
        <dt>Lignes</dt>
        <dd>Une ligne par partie jouée sur le site, construite à partir du journal de l’application.</dd>
        <dt>Colonnes</dt>
        <dd>Date ; qui a joué ; la partie (identifiant de la session de jeu) ; le nombre de déplacements des moutons ; et le
          résultat.</dd>
        <dt>Filtres</dt>
        <dd>Ouvrez le panneau <strong>Filtres</strong> pour chercher. Un filtre conserve les lignes qui contiennent le texte
          saisi, sans tenir compte de la casse ; si plusieurs filtres sont renseignés, une ligne doit tous les respecter. Les
          filtres font partie de l’adresse de la page : une liste filtrée peut donc être mise en favori.</dd>
        <dt>Résultat</dt>
        <dd>Le résultat est « won » ou « lost » quand la partie est terminée, et vide quand elle n’a pas été terminée.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Statystyki skoku przez owce</span>
    </div>
    <div class="card-body">
      <p>Tylko dla administratorów. Ta strona wyświetla gry w skok przez owce rozegrane w witrynie.</p>
      <dl class="mb-0">
        <dt>Wiersze</dt>
        <dd>Jeden wiersz na grę rozegraną w witrynie, zbudowany na podstawie dziennika aplikacji.</dd>
        <dt>Kolumny</dt>
        <dd>Data; kto grał; gra (identyfikator sesji gry); liczba ruchów owiec; oraz wynik.</dd>
        <dt>Filtry</dt>
        <dd>Otwórz panel <strong>Filtry</strong>, aby szukać. Filtr zachowuje wiersze zawierające wpisany tekst, bez względu na
          wielkość liter; gdy wypełnionych jest kilka filtrów, wiersz musi spełniać wszystkie. Filtry są częścią adresu strony,
          więc przefiltrowaną listę można dodać do zakładek.</dd>
        <dt>Wynik</dt>
        <dd>Wynik to „won” lub „lost” po zakończeniu gry i puste, gdy gra nie została dokończona.</dd>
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
      <p>This page lists the games of Make the Target played on the site.</p>
      <dl class="mb-0">
        <dt>Rows</dt>
        <dd>One row per game played on the site, built from the log of the application.</dd>
        <dt>Columns</dt>
        <dd>Date; who played; the game (identifier of the game session); the number of operations made; and the result.</dd>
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
      <p>Cette page liste les parties du Compte est bon jouées sur le site.</p>
      <dl class="mb-0">
        <dt>Lignes</dt>
        <dd>Une ligne par partie jouée sur le site, construite à partir du journal de l’application.</dd>
        <dt>Colonnes</dt>
        <dd>Date ; qui a joué ; la partie (identifiant de la session de jeu) ; le nombre d’opérations effectuées ; et le
          résultat.</dd>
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
      <p>Ta strona wyświetla gry Make the Target rozegrane w witrynie.</p>
      <dl class="mb-0">
        <dt>Wiersze</dt>
        <dd>Jeden wiersz na grę rozegraną w witrynie, zbudowany na podstawie dziennika aplikacji.</dd>
        <dt>Kolumny</dt>
        <dd>Data; kto grał; gra (identyfikator sesji gry); liczba wykonanych operacji; oraz wynik.</dd>
        <dt>Filtry</dt>
        <dd>Otwórz panel <strong>Filtry</strong>, aby szukać. Filtr zachowuje wiersze zawierające wpisany tekst, bez względu na
          wielkość liter; gdy wypełnionych jest kilka filtrów, wiersz musi spełniać wszystkie. Filtry są częścią adresu strony,
          więc przefiltrowaną listę można dodać do zakładek.</dd>
      </dl>
    </div>
  </div>
</div>'),
('Help_/game/solfege/learn',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Solfège learning</span>
    </div>
    <div class="card-body">
      <p>This game teaches you to recognize the notes on a staff. It is reserved to signed-in members.</p>
      <dl class="mb-0">
        <dt>Playing</dt>
        <dd>A note is shown on the staff. Press the matching key of the piano. The names of the notes are the solfège syllables
          of your language, and a # marks the black keys.</dd>
        <dt>Attempts and time</dt>
        <dd>Each wrong key counts as an attempt, and the timer runs until you find the right one.</dd>
        <dt>Score</dt>
        <dd>The score of a note is 100, minus 10 for each extra attempt, minus 1 for each second, with a minimum of 10. The
          total score adds up your notes.</dd>
        <dt>Buttons</dt>
        <dd><strong>Next note</strong> becomes available once the note is found; <strong>Restart</strong> sets the attempts, the
          timer and the score back to zero.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Apprentissage du solfège</span>
    </div>
    <div class="card-body">
      <p>Ce jeu vous apprend à reconnaître les notes sur une portée. Il est réservé aux membres connectés.</p>
      <dl class="mb-0">
        <dt>Jouer</dt>
        <dd>Une note est affichée sur la portée. Appuyez sur la touche correspondante du piano. Les noms des notes sont les
          syllabes du solfège de votre langue, et un # marque les touches noires.</dd>
        <dt>Essais et temps</dt>
        <dd>Chaque mauvaise touche compte comme un essai, et le chronomètre tourne jusqu’à ce que vous trouviez la bonne.</dd>
        <dt>Score</dt>
        <dd>Le score d’une note est de 100, moins 10 par essai supplémentaire, moins 1 par seconde, avec un minimum de 10. Le
          score total additionne vos notes.</dd>
        <dt>Boutons</dt>
        <dd><strong>Note suivante</strong> devient disponible une fois la note trouvée ; <strong>Recommencer</strong> remet à
          zéro les essais, le chronomètre et le score.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Nauka solfeżu</span>
    </div>
    <div class="card-body">
      <p>Ta gra uczy rozpoznawania nut na pięcioliniach. Jest zarezerwowana dla zalogowanych członków.</p>
      <dl class="mb-0">
        <dt>Gra</dt>
        <dd>Na pięcioliniach wyświetlana jest nuta. Naciśnij odpowiednią klawisz pianina. Nazwy nut to sylaby solfeżu w Twoim
          języku, a # oznacza czarne klawisze.</dd>
        <dt>Próby i czas</dt>
        <dd>Każdy błędny klawisz liczy się jako próba, a stoper działa, aż znajdziesz właściwy.</dd>
        <dt>Wynik</dt>
        <dd>Wynik za nutę to 100, minus 10 za każdą dodatkową próbę, minus 1 za każdą sekundę, z minimum 10. Wynik całkowity
          sumuje Twoje nuty.</dd>
        <dt>Przyciski</dt>
        <dd><strong>Następna nuta</strong> staje się dostępna po znalezieniu nuty; <strong>Zacznij od nowa</strong> zeruje
          próby, stoper i wynik.</dd>
      </dl>
    </div>
  </div>
</div>'),
('Help_/exercises',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Exercises</span>
    </div>
    <div class="card-body">
      <p>This page lists the exercises you are allowed to see. What you can do depends on your authorizations.</p>
      <dl class="mb-0">
        <dt>Columns</dt>
        <dd>Creator, title, detail, last update, group and &ldquo;club&rdquo; (the exercise is reserved to the members of the
          club).</dd>
        <dt>Filters</dt>
        <dd>Open the <strong>Filters</strong> panel to search. A filter keeps the rows that contain the typed text, whatever the
          case; when several filters are filled in, a row must match all of them. The filters are part of the address of the page,
          so a filtered list can be bookmarked.</dd>
        <dt>Buttons of a row</dt>
        <dd><i class="bi bi-eye"></i> plays the exercise. Redactors also get <i class="bi bi-pencil"></i> to edit it. Editors
          get <i class="bi bi-arrow-left-right"></i> to change the owner and <i class="bi bi-globe"></i> to publish it, both in a
          window.</dd>
        <dt>New exercise</dt>
        <dd>The <strong>+</strong> button creates an exercise; it is offered to redactors and to editors who are exercise
          designers.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Exercices</span>
    </div>
    <div class="card-body">
      <p>Cette page liste les exercices que vous avez le droit de voir. Ce que vous pouvez faire dépend de vos autorisations.</p>
      <dl class="mb-0">
        <dt>Colonnes</dt>
        <dd>Créateur, titre, détail, dernière mise à jour, groupe et « club » (l’exercice est réservé aux membres du club).</dd>
        <dt>Filtres</dt>
        <dd>Ouvrez le panneau <strong>Filtres</strong> pour chercher. Un filtre conserve les lignes qui contiennent le texte
          saisi, sans tenir compte de la casse ; si plusieurs filtres sont renseignés, une ligne doit tous les respecter. Les
          filtres font partie de l’adresse de la page : une liste filtrée peut donc être mise en favori.</dd>
        <dt>Boutons d’une ligne</dt>
        <dd><i class="bi bi-eye"></i> joue l’exercice. Les rédacteurs ont aussi <i class="bi bi-pencil"></i> pour le modifier.
          Les éditeurs ont <i class="bi bi-arrow-left-right"></i> pour changer le propriétaire et <i class="bi bi-globe"></i> pour
          le publier, tous deux dans une fenêtre.</dd>
        <dt>Nouvel exercice</dt>
        <dd>Le bouton <strong>+</strong> crée un exercice ; il est proposé aux rédacteurs et aux éditeurs concepteurs
          d’exercices.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Ćwiczenia</span>
    </div>
    <div class="card-body">
      <p>Ta strona wyświetla ćwiczenia, które możesz zobaczyć. To, co możesz robić, zależy od Twoich uprawnień.</p>
      <dl class="mb-0">
        <dt>Kolumny</dt>
        <dd>Twórca, tytuł, szczegóły, ostatnia aktualizacja, grupa i „klub” (ćwiczenie jest zarezerwowane dla członków
          klubu).</dd>
        <dt>Filtry</dt>
        <dd>Otwórz panel <strong>Filtry</strong>, aby szukać. Filtr zachowuje wiersze zawierające wpisany tekst, bez względu na
          wielkość liter; gdy wypełnionych jest kilka filtrów, wiersz musi spełniać wszystkie. Filtry są częścią adresu strony,
          więc przefiltrowaną listę można dodać do zakładek.</dd>
        <dt>Przyciski wiersza</dt>
        <dd><i class="bi bi-eye"></i> odtwarza ćwiczenie. Redaktorzy mają też <i class="bi bi-pencil"></i>, aby je edytować.
          Redaktorzy naczelni mają <i class="bi bi-arrow-left-right"></i>, aby zmienić właściciela, i <i class="bi bi-globe"></i>,
          aby je opublikować, oba w oknie.</dd>
        <dt>Nowe ćwiczenie</dt>
        <dd>Przycisk <strong>+</strong> tworzy ćwiczenie; jest oferowany redaktorom i redaktorom naczelnym, którzy są
          projektantami ćwiczeń.</dd>
      </dl>
    </div>
  </div>
</div>'),
('Help_/awards',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Counters per person</span>
    </div>
    <div class="card-body">
      <p>This page shows the counters earned by each person. It is reserved to the Home Designers.</p>
      <dl class="mb-0">
        <dt>Table</dt>
        <dd>One row per person, one column per counter, and a total. Click a column title to sort the table.</dd>
        <dt>Points</dt>
        <dd>The legend under the table gives the value of each kind of counter: video call 1, action 1, bug 2, suggestion 3,
          bonus 5, content 10.</dd>
        <dt>Adding a counter</dt>
        <dd>The <strong>+</strong> button (webmasters) opens a window: choose an existing counter name or a new one, add a
          detail, the value, the group and the person, then save.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Compteurs par personne</span>
    </div>
    <div class="card-body">
      <p>Cette page montre les compteurs gagnés par chaque personne. Elle est réservée aux concepteurs de l’accueil.</p>
      <dl class="mb-0">
        <dt>Tableau</dt>
        <dd>Une ligne par personne, une colonne par compteur, et un total. Cliquez sur le titre d’une colonne pour trier le
          tableau.</dd>
        <dt>Points</dt>
        <dd>La légende sous le tableau donne la valeur de chaque sorte de compteur : visio 1, action 1, bug 2, suggestion 3,
          bonus 5, contenu 10.</dd>
        <dt>Ajouter un compteur</dt>
        <dd>Le bouton <strong>+</strong> (webmasters) ouvre une fenêtre : choisissez un nom de compteur existant ou nouveau,
          ajoutez un détail, la valeur, le groupe et la personne, puis enregistrez.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Liczniki według osób</span>
    </div>
    <div class="card-body">
      <p>Ta strona pokazuje liczniki zdobyte przez każdą osobę. Jest zarezerwowana dla projektantów strony głównej.</p>
      <dl class="mb-0">
        <dt>Tabela</dt>
        <dd>Jeden wiersz na osobę, jedna kolumna na licznik i suma. Kliknij tytuł kolumny, aby posortować tabelę.</dd>
        <dt>Punkty</dt>
        <dd>Legenda pod tabelą podaje wartość każdego rodzaju licznika: wideorozmowa 1, działanie 1, błąd 2, sugestia 3, bonus
          5, treść 10.</dd>
        <dt>Dodawanie licznika</dt>
        <dd>Przycisk <strong>+</strong> (webmasterzy) otwiera okno: wybierz istniejącą nazwę licznika lub nową, dodaj szczegół,
          wartość, grupę i osobę, a następnie zapisz.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help texts of the help routes of the games pages, and of /games
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.GameManagerController.games',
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
      <p class="mb-0">Entrance page of the games and activities of the site.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An HTML page in the games layout: the side menu lists the games, grouped by kind, and the navbar gives
        access to the contextual help.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">Some games ask to be signed in or to have an authorization; the page itself is always displayed.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/GameManagerController::gamesHelp">Help of the games page
        (/games/help)</a></li></ul>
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
      <p class="mb-0">Page d’entrée des jeux et des activités du site.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page HTML dans la mise en page des jeux : le menu latéral liste les jeux, regroupés par genre, et la
        barre de navigation donne accès à l’aide contextuelle.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Certains jeux demandent d’être connecté ou d’avoir une autorisation ; la page elle-même s’affiche
        toujours.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/GameManagerController::gamesHelp">Aide de la page des jeux
        (/games/help)</a></li></ul>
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
      <p class="mb-0">Strona wejściowa gier i aktywności witryny.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona HTML w układzie gier: menu boczne wyświetla gry pogrupowane według rodzaju, a pasek nawigacji daje
        dostęp do pomocy kontekstowej.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Niektóre gry wymagają zalogowania lub uprawnienia; sama strona jest zawsze wyświetlana.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/GameManagerController::gamesHelp">Pomoc strony gier (/games/help)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.GameManagerController.gamesHelp',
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
      <p class="mb-0">Shows the contextual help article of the page <code>/games</code>, in the language of the current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/games</code> and a back button that
        returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/GameManagerController::games">Games (/games)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/games</code>, dans la langue de l’utilisateur
        courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/games</code> et un bouton de retour vers
        la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/GameManagerController::games">Jeux (/games)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/games</code> w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/games</code> i przyciskiem powrotu do poprzedniej
        strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/GameManagerController::games">Gry (/games)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.LeapfrogController.statisticsHelp',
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
      <p class="mb-0">Shows the contextual help article of the page <code>/game/leapfrog/statistics</code>, in the language of
        the current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Administrators (GET only, otherwise <em>405 Method Not Allowed</em>; otherwise <em>403 Forbidden</em>). A
        visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to
        the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/game/leapfrog/statistics</code> and a
        back button that returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::statistics">Leapfrog statistics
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
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Administrateur (isAdministrator)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/game/leapfrog/statistics</code>, dans la langue de
        l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les administrateurs (GET uniquement, sinon <em>405 Méthode non autorisée</em> ; sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté
        automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/game/leapfrog/statistics</code> et un
        bouton de retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::statistics">Statistiques du saute-mouton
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
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Administrator (isAdministrator)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/game/leapfrog/statistics</code> w języku bieżącego
        użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Administratorzy (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>; w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i
        przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/game/leapfrog/statistics</code> i przyciskiem
        powrotu do poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/LeapfrogController::statistics">Statystyki skoku przez owce
        (/game/leapfrog/statistics)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.MakeTheTargetController.statisticsHelp',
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
      <p class="mb-0">Shows the contextual help article of the page <code>/game/makethetarget/statistics</code>, in the language
        of the current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/game/makethetarget/statistics</code> and
        a back button that returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::statistics">Make the Target statistics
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
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">aucune (isAnybody)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/game/makethetarget/statistics</code>, dans la
        langue de l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/game/makethetarget/statistics</code> et
        un bouton de retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::statistics">Statistiques du Compte est bon
        (/game/makethetarget/statistics)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/game/makethetarget/statistics</code> w języku
        bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/game/makethetarget/statistics</code> i przyciskiem
        powrotu do poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/MakeTheTargetController::statistics">Statystyki Make the Target
        (/game/makethetarget/statistics)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.SolfegeController.learnHelp',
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
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the page <code>/game/solfege/learn</code>, in the language of the
        current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Signed-in members (GET only, otherwise <em>405 Method Not Allowed</em>; otherwise <em>403 Forbidden</em>).
        A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back
        to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/game/solfege/learn</code> and a back
        button that returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/SolfegeController::learn">Solfège learning (/game/solfege/learn)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/game/solfege/learn</code>, dans la langue de
        l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres connectés (GET uniquement, sinon <em>405 Méthode non autorisée</em> ; sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté
        automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/game/solfege/learn</code> et un bouton
        de retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/SolfegeController::learn">Apprentissage du solfège
        (/game/solfege/learn)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/game/solfege/learn</code> w języku bieżącego
        użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Zalogowani członkowie (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>; w przeciwnym razie
        <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie
        i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/game/solfege/learn</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/SolfegeController::learn">Nauka solfeżu (/game/solfege/learn)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ExerciseController.indexHelp',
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
      <p class="mb-0">Shows the contextual help article of the page <code>/exercises</code>, in the language of the current
        user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/exercises</code> and a back button that
        returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">Exercises (/exercises)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/exercises</code>, dans la langue de l’utilisateur
        courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/exercises</code> et un bouton de retour
        vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">Exercices (/exercises)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/exercises</code> w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/exercises</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">Ćwiczenia (/exercises)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.AwardsController.seeAwardsHelp',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Home Designer (isHomeDesigner)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the page <code>/awards</code>, in the language of the current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Home Designer</strong> authorization (GET only, otherwise <em>405 Method Not
        Allowed</em>; otherwise <em>403 Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo;
        cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/awards</code> and a back button that
        returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/AwardsController::seeAwards">Counters per person (/awards)</a></li></ul>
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
        <span class="badge bg-secondary">Concepteur de l’accueil (isHomeDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/awards</code>, dans la langue de l’utilisateur
        courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Concepteur de l’accueil</strong> (GET uniquement, sinon
        <em>405 Méthode non autorisée</em> ; sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un
        cookie « se souvenir de moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/awards</code> et un bouton de retour
        vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/AwardsController::seeAwards">Compteurs par personne (/awards)</a></li></ul>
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
        <span class="badge bg-secondary">Projektant strony głównej (isHomeDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/awards</code> w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Projektant strony głównej</strong> (tylko GET, w przeciwnym razie
        <em>405 Method Not Allowed</em>; w przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem
        cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/awards</code> i przyciskiem powrotu do poprzedniej
        strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/AwardsController::seeAwards">Liczniki według osób (/awards)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 125;
    }
}
