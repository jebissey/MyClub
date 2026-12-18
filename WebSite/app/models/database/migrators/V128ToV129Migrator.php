<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V128ToV129Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Help of the counters page: contextual help and route help texts (uniform template)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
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
        <dd>One row per person who has at least one point, the most successful first, written &ldquo;First name Last name
          (nickname)&rdquo;; one column per counter; and a total. Click a column title to sort the table, click it again to
          reverse the order.</dd>
        <dt>Points</dt>
        <dd>The legend under the table gives the points of each kind of counter: video call 1, action 1, bug 2, suggestion 3,
          bonus 5, content 10.</dd>
        <dt>Adding a counter</dt>
        <dd>The <strong>Add a counter</strong> button (webmasters) opens a window. Choose an existing counter name, or
          <strong>New name&hellip;</strong> to type a new one; add a detail if you want; type the value (0 or more); choose the
          group, then the person among the members of this group; and press <strong>Save</strong>.</dd>
        <dt>After saving</dt>
        <dd>The page is displayed again with the new counter added up in the table. No confirmation message is shown; if the
          form is incomplete, nothing is saved.</dd>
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
        <dd>Une ligne par personne ayant au moins un point, la mieux classée d’abord, écrite « Prénom Nom (pseudo) » ; une
          colonne par compteur ; et un total. Cliquez sur le titre d’une colonne pour trier le tableau, cliquez à nouveau pour
          inverser l’ordre.</dd>
        <dt>Points</dt>
        <dd>La légende sous le tableau donne les points de chaque sorte de compteur : visio 1, action 1, bug 2, suggestion 3,
          bonus 5, contenu 10.</dd>
        <dt>Ajouter un compteur</dt>
        <dd>Le bouton <strong>Ajouter un compteur</strong> (webmasters) ouvre une fenêtre. Choisissez un nom de compteur
          existant, ou <strong>Nouveau nom…</strong> pour en saisir un nouveau ; ajoutez un détail si vous voulez ; saisissez la
          valeur (0 ou plus) ; choisissez le groupe, puis la personne parmi les membres de ce groupe ; et appuyez sur
          <strong>Enregistrer</strong>.</dd>
        <dt>Après l’enregistrement</dt>
        <dd>La page est réaffichée avec le nouveau compteur additionné dans le tableau. Aucun message de confirmation n’est
          affiché ; si le formulaire est incomplet, rien n’est enregistré.</dd>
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
        <dd>Jeden wiersz na osobę, która ma co najmniej jeden punkt, od najlepszej, zapisaną jako „Imię Nazwisko (pseudonim)”;
          jedna kolumna na licznik; oraz suma. Kliknij tytuł kolumny, aby posortować tabelę, kliknij ponownie, aby odwrócić
          kolejność.</dd>
        <dt>Punkty</dt>
        <dd>Legenda pod tabelą podaje punkty każdego rodzaju licznika: wideokonferencja 1, akcja 1, błąd 2, sugestia 3, bonus 5,
          treść 10.</dd>
        <dt>Dodawanie licznika</dt>
        <dd>Przycisk <strong>Dodaj licznik</strong> (webmasterzy) otwiera okno. Wybierz istniejącą nazwę licznika albo
          <strong>Nowa nazwa…</strong>, aby wpisać nową; dodaj szczegół, jeśli chcesz; wpisz wartość (0 lub więcej); wybierz
          grupę, a potem osobę spośród członków tej grupy; i naciśnij <strong>Zapisz</strong>.</dd>
        <dt>Po zapisaniu</dt>
        <dd>Strona jest wyświetlana ponownie z nowym licznikiem zsumowanym w tabeli. Nie jest pokazywany żaden komunikat
          potwierdzenia; jeśli formularz jest niekompletny, nic nie jest zapisywane.</dd>
      </dl>
    </div>
  </div>
</div>');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.AwardsController.seeAwards',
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
      <p class="mb-0">Table of the counters earned by each person, with the form to add a counter.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Home Designer</strong> authorization (GET only, otherwise <em>405 Method Not
        Allowed</em>; otherwise <em>403 Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo;
        cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An HTML page in the games layout, entry &ldquo;Awards&rdquo; of the side menu. One row per person
        whose counters add up to more than zero, the most successful first; one column per counter name found in the table of
        counters, and a total.</li><li>A person is written &ldquo;First name Last name (nickname)&rdquo;. A click on a column
        title sorts the table by this column, in ascending then in descending order, with an arrow as indicator.</li><li>Under the
        table, the legend gives the points of each kind of counter. The button <strong>Add a counter</strong>, shown to the
        webmasters, opens a window with the form (<a href="/routes/help/AwardsController::setAward">POST /award</a>). The navbar
        shows the icon of the <a href="/awards/help">contextual help</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>A person with no counter, or whose counters add up to zero, is not listed.</li><li>Sorting is done in
        the browser, so it needs JavaScript; the table is otherwise displayed in the order of the totals.</li><li>The page is open
        to the Home Designers, but the button to add a counter is shown by the webmaster authorization: a member who has only one
        of the two does not get both the page and the button.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/AwardsController::seeAwardsHelp">Help of the counters page
        (/awards/help)</a></li><li><a href="/routes/help/AwardsController::setAward">Add a counter (POST /award)</a></li></ul>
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
      <p class="mb-0">Tableau des compteurs gagnés par chaque personne, avec le formulaire pour ajouter un compteur.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Concepteur de l’accueil</strong> (GET uniquement, sinon
        <em>405 Méthode non autorisée</em> ; sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un
        cookie « se souvenir de moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page HTML dans la mise en page des jeux, entrée « Distinctions » du menu latéral. Une ligne par
        personne dont les compteurs totalisent plus de zéro, la mieux classée d’abord ; une colonne par nom de compteur présent
        dans la table des compteurs, et un total.</li><li>Une personne est écrite « Prénom Nom (pseudo) ». Un clic sur le titre
        d’une colonne trie le tableau selon cette colonne, par ordre croissant puis décroissant, avec une flèche comme
        indicateur.</li><li>Sous le tableau, la légende donne les points de chaque sorte de compteur. Le bouton <strong>Ajouter un
        compteur</strong>, affiché aux webmasters, ouvre une fenêtre avec le formulaire
        (<a href="/routes/help/AwardsController::setAward">POST /award</a>). La barre de navigation affiche l’icône de
        l’<a href="/awards/help">aide contextuelle</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Une personne sans compteur, ou dont les compteurs totalisent zéro, n’est pas listée.</li><li>Le tri
        est fait dans le navigateur, il demande donc JavaScript ; sinon le tableau est affiché dans l’ordre des totaux.</li><li>La
        page est ouverte aux concepteurs de l’accueil, mais le bouton d’ajout est affiché selon l’autorisation de webmaster : un
        membre qui n’a que l’une des deux n’a pas à la fois la page et le bouton.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/AwardsController::seeAwardsHelp">Aide de la page des compteurs
        (/awards/help)</a></li><li><a href="/routes/help/AwardsController::setAward">Ajouter un compteur (POST
        /award)</a></li></ul>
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
      <p class="mb-0">Tabela liczników zdobytych przez każdą osobę z formularzem dodawania licznika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Projektant strony głównej</strong> (tylko GET, w przeciwnym razie
        <em>405 Method Not Allowed</em>; w przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem
        cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona HTML w układzie gier, pozycja „Odznaczenia” menu bocznego. Jeden wiersz na osobę, której
        liczniki dają sumę większą od zera, od najlepszej; jedna kolumna na nazwę licznika znalezioną w tabeli liczników oraz
        suma.</li><li>Osoba jest zapisana jako „Imię Nazwisko (pseudonim)”. Kliknięcie tytułu kolumny sortuje tabelę według tej
        kolumny, rosnąco, a potem malejąco, ze strzałką jako wskaźnikiem.</li><li>Pod tabelą legenda podaje punkty każdego rodzaju
        licznika. Przycisk <strong>Dodaj licznik</strong>, widoczny dla webmasterów, otwiera okno z formularzem
        (<a href="/routes/help/AwardsController::setAward">POST /award</a>). Pasek nawigacji pokazuje ikonę
        <a href="/awards/help">pomocy kontekstowej</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Osoba bez liczników lub z sumą zero nie jest wyświetlana.</li><li>Sortowanie odbywa się w
        przeglądarce, więc wymaga JavaScriptu; w przeciwnym razie tabela jest wyświetlana w kolejności sum.</li><li>Strona jest
        otwarta dla projektantów strony głównej, ale przycisk dodawania jest pokazywany według uprawnienia webmastera: członek,
        który ma tylko jedno z dwóch, nie ma jednocześnie strony i przycisku.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/AwardsController::seeAwardsHelp">Pomoc strony liczników
        (/awards/help)</a></li><li><a href="/routes/help/AwardsController::setAward">Dodaj licznik (POST /award)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.AwardsController.setAward',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Home Designer (isHomeDesigner)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Records a counter for a person, from the form of the counters page, then returns to the page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Home Designer</strong> authorization (otherwise <em>403 Forbidden</em>), with the
        POST method (otherwise <em>405 Method Not Allowed</em>). The authorization is checked first.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Form field <code>name</code>: name of an existing counter. <code>customName</code>: name of a new
        counter; when it is given, it is used instead of <code>name</code>. Both are filtered like a person
        name.</li><li><code>value</code>: whole number, 0 or more (required). <code>idPerson</code> and <code>idGroup</code>:
        numbers of the person and of the group, greater than 0 (required). <code>detail</code>: free text, optional, cleaned of
        HTML.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A line is added to the table of counters with the name, the detail, the value, the person and the
        group, then the browser is redirected to <code>/awards?success=true</code>. The counters of a person with the same name
        are added up in the table.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the name is missing, the value is missing or negative, or the person or the group is missing,
        nothing is saved and the browser is redirected to <code>/awards?error=invalid_data</code>.</li><li>The page does not
        display any message after the redirection, whatever the result.</li><li>The route does not check that the person belongs
        to the group, and it does not make a safety copy of the database.</li></ul>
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
        <span class="badge bg-info text-dark">redirection</span>
        <span class="badge bg-secondary">Concepteur de l’accueil (isHomeDesigner)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre un compteur pour une personne, depuis le formulaire de la page des compteurs, puis revient à la
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Concepteur de l’accueil</strong> (sinon <em>403 Accès
        interdit</em>), avec la méthode POST (sinon <em>405 Méthode non autorisée</em>). L’autorisation est vérifiée en
        premier.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Champ de formulaire <code>name</code> : nom d’un compteur existant. <code>customName</code> : nom
        d’un nouveau compteur ; quand il est donné, il remplace <code>name</code>. Les deux sont filtrés comme un nom de
        personne.</li><li><code>value</code> : nombre entier, 0 ou plus (obligatoire). <code>idPerson</code> et
        <code>idGroup</code> : numéros de la personne et du groupe, supérieurs à 0 (obligatoires). <code>detail</code> : texte
        libre, facultatif, nettoyé du HTML.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une ligne est ajoutée à la table des compteurs avec le nom, le détail, la valeur, la personne et le
        groupe, puis le navigateur est redirigé vers <code>/awards?success=true</code>. Les compteurs d’une personne portant le
        même nom sont additionnés dans le tableau.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si le nom est absent, la valeur est absente ou négative, ou si la personne ou le groupe est absent,
        rien n’est enregistré et le navigateur est redirigé vers <code>/awards?error=invalid_data</code>.</li><li>La page
        n’affiche aucun message après la redirection, quel que soit le résultat.</li><li>La route ne vérifie pas que la personne
        appartient au groupe, et ne fait pas de copie de sécurité de la base.</li></ul>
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
        <span class="badge bg-info text-dark">przekierowanie</span>
        <span class="badge bg-secondary">Projektant strony głównej (isHomeDesigner)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje licznik dla osoby, z formularza strony liczników, a następnie wraca do strony.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Projektant strony głównej</strong> (w przeciwnym razie <em>403
        Forbidden</em>), z metodą POST (w przeciwnym razie <em>405 Method Not Allowed</em>). Uprawnienie jest sprawdzane jako
        pierwsze.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Pole formularza <code>name</code>: nazwa istniejącego licznika. <code>customName</code>: nazwa nowego
        licznika; gdy jest podana, zastępuje <code>name</code>. Oba są filtrowane jak imię i nazwisko.</li><li><code>value</code>:
        liczba całkowita, 0 lub więcej (wymagana). <code>idPerson</code> i <code>idGroup</code>: numery osoby i grupy, większe od
        0 (wymagane). <code>detail</code>: dowolny tekst, opcjonalny, oczyszczony z HTML.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Do tabeli liczników dodawany jest wiersz z nazwą, szczegółem, wartością, osobą i grupą, a
        przeglądarka jest przekierowywana do <code>/awards?success=true</code>. Liczniki osoby o tej samej nazwie są w tabeli
        sumowane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli brakuje nazwy, wartości lub jest ujemna albo brakuje osoby lub grupy, nic nie jest zapisywane,
        a przeglądarka jest przekierowywana do <code>/awards?error=invalid_data</code>.</li><li>Strona nie wyświetla żadnego
        komunikatu po przekierowaniu, niezależnie od wyniku.</li><li>Trasa nie sprawdza, czy osoba należy do grupy, i nie tworzy
        kopii zapasowej bazy danych.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/AwardsController::seeAwards">Liczniki według osób (/awards)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 129;
    }
}
