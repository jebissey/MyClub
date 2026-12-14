<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V122ToV123Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- The help of the statistics pages is named after the page URL (see ContextualHelp);
-- the old keys are removed: Help_ArticleCrosstab is replaced, and the shared help() route help no longer exists.
DELETE FROM Languages WHERE Name IN ('Help_ArticleCrosstab', 'designer.routes.help.ArticleStatisticsController.help');

-- Contextual help of the redactors vs audience page and of the top articles page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/articles/crosstab',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Redactors vs audience</span>
    </div>
    <div class="card-body">
      <p>This table counts the published articles of a period, by redactor and by audience.</p>
      <dl class="mb-0">
        <dt>Period</dt>
        <dd>Week, month (default), quarter or year. The period ends now; its first and last days are shown above the table.</dd>
        <dt>What is counted</dt>
        <dd>The published articles whose last modification falls in the period. A draft is never counted, and an article is
          counted under the redactor who created it.</dd>
        <dt>Columns</dt>
        <dd>One column per redactor who has at least one counted article, in alphabetical order, with the nickname in
          brackets.</dd>
        <dt>Rows</dt>
        <dd>The audience of the articles: the group an article is reserved to, otherwise &ldquo;Everybody (visitors)&rdquo; or
          &ldquo;Club (members)&rdquo;.</dd>
        <dt>Cells</dt>
        <dd>The number of articles. A dash means there is none.</dd>
        <dt>Totals</dt>
        <dd>The last column adds up each audience, the last row adds up each redactor, and the bottom right cell gives the grand
          total.</dd>
        <dt>No result</dt>
        <dd>When no article matches the period, a warning replaces the table.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Rédacteurs vs audience</span>
    </div>
    <div class="card-body">
      <p>Ce tableau compte les articles publiés d’une période, par rédacteur et par audience.</p>
      <dl class="mb-0">
        <dt>Période</dt>
        <dd>Semaine, mois (par défaut), trimestre ou an. La période se termine maintenant ; son premier et son dernier jour sont
          affichés au-dessus du tableau.</dd>
        <dt>Ce qui est compté</dt>
        <dd>Les articles publiés dont la dernière modification tombe dans la période. Un brouillon n’est jamais compté, et un
          article est compté sous le rédacteur qui l’a créé.</dd>
        <dt>Colonnes</dt>
        <dd>Une colonne par rédacteur ayant au moins un article compté, par ordre alphabétique, avec le pseudo entre
          parenthèses.</dd>
        <dt>Lignes</dt>
        <dd>L’audience des articles : le groupe auquel un article est réservé, sinon « Tous (les visiteurs) » ou « Club
          (membres) ».</dd>
        <dt>Cellules</dt>
        <dd>Le nombre d’articles. Un tiret signifie qu’il n’y en a aucun.</dd>
        <dt>Totaux</dt>
        <dd>La dernière colonne additionne chaque audience, la dernière ligne additionne chaque rédacteur, et la cellule en bas
          à droite donne le total général.</dd>
        <dt>Aucun résultat</dt>
        <dd>Quand aucun article ne correspond à la période, un avertissement remplace le tableau.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Redaktorzy a odbiorcy</span>
    </div>
    <div class="card-body">
      <p>Ta tabela zlicza opublikowane artykuły z danego okresu, według redaktora i grupy odbiorców.</p>
      <dl class="mb-0">
        <dt>Okres</dt>
        <dd>Tydzień, miesiąc (domyślnie), kwartał lub rok. Okres kończy się teraz; jego pierwszy i ostatni dzień są pokazane nad
          tabelą.</dd>
        <dt>Co jest liczone</dt>
        <dd>Opublikowane artykuły, których ostatnia modyfikacja przypada na okres. Wersja robocza nigdy nie jest liczona, a
          artykuł jest liczony pod redaktorem, który go utworzył.</dd>
        <dt>Kolumny</dt>
        <dd>Jedna kolumna na redaktora, który ma co najmniej jeden zliczony artykuł, w kolejności alfabetycznej, z pseudonimem w
          nawiasie.</dd>
        <dt>Wiersze</dt>
        <dd>Odbiorcy artykułów: grupa, do której artykuł jest zarezerwowany, w przeciwnym razie „Wszyscy (odwiedzający)” lub
          „Klub (członkowie)”.</dd>
        <dt>Komórki</dt>
        <dd>Liczba artykułów. Myślnik oznacza, że nie ma żadnego.</dd>
        <dt>Sumy</dt>
        <dd>Ostatnia kolumna sumuje każdą grupę odbiorców, ostatni wiersz sumuje każdego redaktora, a komórka w prawym dolnym
          rogu podaje sumę całkowitą.</dd>
        <dt>Brak wyników</dt>
        <dd>Gdy żaden artykuł nie pasuje do okresu, zamiast tabeli wyświetlane jest ostrzeżenie.</dd>
      </dl>
    </div>
  </div>
</div>'),
('Help_/topArticles',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Top articles</span>
    </div>
    <div class="card-body">
      <p>This page ranks the 50 most visited articles over a period, from the visit log.</p>
      <dl class="mb-0">
        <dt>Period</dt>
        <dd>Today, last 7 days (default), last 30 days, last quarter or last year. The page is reloaded when you change it.</dd>
        <dt>Rows</dt>
        <dd>One row per page, the most visited first. Only the visits of the article pages are counted, not their other pages
          (edit form, messages…).</dd>
        <dt>Rank, title, author</dt>
        <dd>The rank in the list, then the title and the author of the article (&ldquo;(No title)&rdquo; and &ldquo;(Not
          specified)&rdquo; when the article no longer exists).</dd>
        <dt>Address</dt>
        <dd>Click it to see the address in a window; the Open button leads to the page, which may be forbidden for you.</dd>
        <dt>&#9201; Creation time</dt>
        <dd>The average time the server needed to build the page, in ms. Click it to see its distribution and its trend. A dash
          means it is unknown.</dd>
        <dt>Visits and percentage</dt>
        <dd>The number of visits, and the share of the row among the visits of the 50 rows listed (not among all the visits of
          the site).</dd>
        <dt>Same article twice</dt>
        <dd>An article opened through <code>/article/&lt;id&gt;</code> and through a menu entry appears on two rows, counted
          separately.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Articles les plus consultés</span>
    </div>
    <div class="card-body">
      <p>Cette page classe les 50 articles les plus consultés sur une période, à partir du journal des visites.</p>
      <dl class="mb-0">
        <dt>Période</dt>
        <dd>Aujourd’hui, 7 derniers jours (par défaut), 30 derniers jours, dernier trimestre ou dernière année. La page est
          rechargée quand vous la changez.</dd>
        <dt>Lignes</dt>
        <dd>Une ligne par page, la plus consultée d’abord. Seules les visites des pages d’article sont comptées, pas leurs
          autres pages (formulaire de modification, messages…).</dd>
        <dt>Rang, titre, auteur</dt>
        <dd>Le rang dans la liste, puis le titre et l’auteur de l’article (« (Sans titre) » et « (Non spécifié) » quand
          l’article n’existe plus).</dd>
        <dt>Adresse</dt>
        <dd>Cliquez dessus pour voir l’adresse dans une fenêtre ; le bouton Ouvrir mène à la page, qui peut vous être
          interdite.</dd>
        <dt>&#9201; Temps de création</dt>
        <dd>Le temps moyen dont le serveur a eu besoin pour construire la page, en ms. Cliquez dessus pour voir sa distribution
          et sa tendance. Un tiret signifie qu’il est inconnu.</dd>
        <dt>Visites et pourcentage</dt>
        <dd>Le nombre de visites, et la part de la ligne parmi les visites des 50 lignes listées (et non parmi toutes les
          visites du site).</dd>
        <dt>Un même article deux fois</dt>
        <dd>Un article ouvert par <code>/article/&lt;id&gt;</code> et par une entrée de menu apparaît sur deux lignes, comptées
          séparément.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Najczęściej odwiedzane artykuły</span>
    </div>
    <div class="card-body">
      <p>Ta strona porządkuje 50 najczęściej odwiedzanych artykułów w danym okresie na podstawie dziennika odwiedzin.</p>
      <dl class="mb-0">
        <dt>Okres</dt>
        <dd>Dzisiaj, ostatnie 7 dni (domyślnie), ostatnie 30 dni, ostatni kwartał lub ostatni rok. Strona jest przeładowywana po
          jego zmianie.</dd>
        <dt>Wiersze</dt>
        <dd>Jeden wiersz na stronę, od najczęściej odwiedzanej. Liczone są tylko odwiedziny stron artykułów, a nie ich innych
          stron (formularz edycji, wiadomości…).</dd>
        <dt>Pozycja, tytuł, autor</dt>
        <dd>Pozycja na liście, a potem tytuł i autor artykułu („(Bez tytułu)” i „(Nie określono)”, gdy artykuł już nie
          istnieje).</dd>
        <dt>Adres</dt>
        <dd>Kliknij go, aby zobaczyć adres w oknie; przycisk Otwórz prowadzi do strony, która może być dla Ciebie zabroniona.</dd>
        <dt>&#9201; Czas tworzenia</dt>
        <dd>Średni czas, jakiego serwer potrzebował na zbudowanie strony, w ms. Kliknij, aby zobaczyć jego rozkład i trend.
          Myślnik oznacza, że jest nieznany.</dd>
        <dt>Odwiedziny i procent</dt>
        <dd>Liczba odwiedzin oraz udział wiersza w odwiedzinach wszystkich wyświetlanych 50 wierszy (a nie we wszystkich
          odwiedzinach witryny).</dd>
        <dt>Ten sam artykuł dwa razy</dt>
        <dd>Artykuł otwierany przez <code>/article/&lt;id&gt;</code> i przez pozycję menu pojawia się w dwóch wierszach,
          liczonych osobno.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help texts of the ArticleStatisticsController routes (uniform template)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.ArticleStatisticsController.showArticleCrosstab',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Crosstab of the published articles: one column per redactor, one row per audience, and in each cell the
        number of articles whose last update falls in the chosen period.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (GET only, otherwise <em>405 Method Not
        Allowed</em>; otherwise <em>403 Forbidden</em>). The figures cover all the authors, not only the signed-in member. A
        visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to
        the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">Query string <code>period</code> (optional): <code>week</code>, <code>month</code> (default),
        <code>quarter</code> or <code>year</code>. A value that is not a period of the application is replaced by
        <code>month</code>. The other periods of the application (for example <code>today</code>) are accepted but have no start
        date here, so the whole history is counted.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A card with the period selector (the page is reloaded when the choice changes) and a banner with the
        first and last day of the period. The period ends now and starts one week, one month, three months or one year
        earlier.</li><li>The table: columns are the redactors who have at least one counted article, in alphabetical order,
        written &ldquo;First name Last name (nickname)&rdquo;; rows are the audiences, in alphabetical order; a cell holds the
        number of articles, or a dash when there is none.</li><li>The last column adds up each audience, the last row adds up each
        redactor, with the unit &ldquo;articles&rdquo;, and the bottom right cell gives the grand total.</li><li>The audience of
        an article is its group when it has one; otherwise &ldquo;Everybody (visitors)&rdquo; when it is not reserved to the
        members, and &ldquo;Club (members)&rdquo; when it is.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Only published articles are counted: a draft never is. The date used is the last modification, so an
        old article modified recently counts in the period.</li><li>Each article is counted once, under the redactor who created
        it (its owner), not under the Editor who published it.</li><li>When no article matches, a warning &ldquo;No results found
        for the selected period&rdquo; replaces the table.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstabHelp">Help of the redactors vs
        audience page
        (/articles/crosstab/help)</a></li><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriod">Top articles
        (/topArticles)</a></li><li><a href="/routes/help/ArticleListController::index">List of articles (/articles)</a></li></ul>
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
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Tableau croisé des articles publiés : une colonne par rédacteur, une ligne par audience, et dans chaque
        cellule le nombre d’articles dont la dernière modification tombe dans la période choisie.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> (GET uniquement, sinon <em>405 Méthode
        non autorisée</em> ; sinon <em>403 Accès interdit</em>). Les chiffres couvrent tous les auteurs, pas seulement le membre
        connecté. Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement
        puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Chaîne de requête <code>period</code> (facultatif) : <code>week</code>, <code>month</code> (par défaut),
        <code>quarter</code> ou <code>year</code>. Une valeur qui n’est pas une période de l’application est remplacée par
        <code>month</code>. Les autres périodes de l’application (par exemple <code>today</code>) sont acceptées mais n’ont pas de
        date de début ici : tout l’historique est alors compté.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une carte avec le sélecteur de période (la page est rechargée quand le choix change) et un bandeau
        avec le premier et le dernier jour de la période. La période se termine maintenant et commence une semaine, un mois, trois
        mois ou un an plus tôt.</li><li>Le tableau : les colonnes sont les rédacteurs qui ont au moins un article compté, par
        ordre alphabétique, écrits « Prénom Nom (pseudo) » ; les lignes sont les audiences, par ordre alphabétique ; une cellule
        contient le nombre d’articles, ou un tiret s’il n’y en a aucun.</li><li>La dernière colonne additionne chaque audience, la
        dernière ligne additionne chaque rédacteur, avec l’unité « articles », et la cellule en bas à droite donne le total
        général.</li><li>L’audience d’un article est son groupe s’il en a un ; sinon « Tous (les visiteurs) » quand il n’est pas
        réservé aux membres, et « Club (membres) » quand il l’est.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Seuls les articles publiés sont comptés : un brouillon ne l’est jamais. La date utilisée est la
        dernière modification, donc un ancien article modifié récemment compte dans la période.</li><li>Chaque article est compté
        une fois, sous le rédacteur qui l’a créé (son propriétaire), et non sous l’éditeur qui l’a publié.</li><li>Quand aucun
        article ne correspond, un avertissement « Aucun résultat trouvé pour la période sélectionnée » remplace le
        tableau.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstabHelp">Aide de la page
        rédacteurs vs audience
        (/articles/crosstab/help)</a></li><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriod">Articles les
        plus consultés (/topArticles)</a></li><li><a href="/routes/help/ArticleListController::index">Liste des articles
        (/articles)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Tabela krzyżowa opublikowanych artykułów: jedna kolumna na redaktora, jeden wiersz na grupę odbiorców, a w
        każdej komórce liczba artykułów, których ostatnia modyfikacja przypada na wybrany okres.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong> (tylko GET, w przeciwnym razie <em>405 Method Not
        Allowed</em>; w przeciwnym razie <em>403 Forbidden</em>). Dane obejmują wszystkich autorów, nie tylko zalogowanego
        członka. Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i
        przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Parametr zapytania <code>period</code> (opcjonalny): <code>week</code>, <code>month</code> (domyślnie),
        <code>quarter</code> lub <code>year</code>. Wartość, która nie jest okresem aplikacji, jest zastępowana przez
        <code>month</code>. Inne okresy aplikacji (na przykład <code>today</code>) są akceptowane, ale nie mają tu daty
        początkowej, więc liczona jest cała historia.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Karta z wyborem okresu (strona jest przeładowywana po zmianie wyboru) i paskiem z pierwszym i
        ostatnim dniem okresu. Okres kończy się teraz, a zaczyna tydzień, miesiąc, trzy miesiące lub rok
        wcześniej.</li><li>Tabela: kolumny to redaktorzy, którzy mają co najmniej jeden zliczony artykuł, w kolejności
        alfabetycznej, zapisani jako „Imię Nazwisko (pseudonim)”; wiersze to grupy odbiorców w kolejności alfabetycznej; komórka
        zawiera liczbę artykułów albo myślnik, gdy nie ma żadnego.</li><li>Ostatnia kolumna sumuje każdą grupę odbiorców, ostatni
        wiersz sumuje każdego redaktora, z jednostką „artykuły”, a komórka w prawym dolnym rogu podaje sumę
        całkowitą.</li><li>Odbiorcami artykułu jest jego grupa, jeśli ją ma; w przeciwnym razie „Wszyscy (odwiedzający)”, gdy nie
        jest zarezerwowany dla członków, i „Klub (członkowie)”, gdy jest.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Liczone są tylko opublikowane artykuły: wersja robocza nigdy. Używaną datą jest ostatnia modyfikacja,
        więc stary artykuł niedawno zmodyfikowany wlicza się do okresu.</li><li>Każdy artykuł jest liczony raz, pod redaktorem,
        który go utworzył (jego właścicielem), a nie pod redaktorem naczelnym, który go opublikował.</li><li>Gdy żaden artykuł nie
        pasuje, zamiast tabeli wyświetlane jest ostrzeżenie „Nie znaleziono wyników dla wybranego okresu”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstabHelp">Pomoc strony redaktorzy a
        odbiorcy
        (/articles/crosstab/help)</a></li><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriod">Najczęściej
        odwiedzane artykuły (/topArticles)</a></li><li><a href="/routes/help/ArticleListController::index">Lista artykułów
        (/articles)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleStatisticsController.topArticlesByPeriod',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Ranking of the 50 most visited articles over a period, built from the visit log.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (GET only, otherwise <em>405 Method Not
        Allowed</em>; otherwise <em>403 Forbidden</em>). The figures cover all the authors, not only the signed-in member. A
        visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to
        the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">Query string <code>period</code> (optional): <code>today</code>, <code>week</code> (default),
        <code>month</code>, <code>quarter</code> or <code>year</code>, as offered by the selector; <code>yesterday</code> and
        <code>beforeYesterday</code> are understood too. Any other period of the application counts the whole history, and a
        missing or invalid value is replaced by <code>week</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A period selector (the page is reloaded when the choice changes), then a card with one row per page,
        most visited first, 50 rows at most. Dates are compared by day: <code>week</code> is the last 7 days, <code>month</code>
        the last 30 days, <code>quarter</code> the last 3 months and <code>year</code> the last year.</li><li>Columns: rank;
        &#9201; average page creation time in ms (a click opens a window with its distribution and its trend; a dash when
        unknown); address (a click opens a window that shows it with an Open button, because the target page may be forbidden for
        you); title and author of the article; number of visits; percentage as a bar.</li><li>The percentage is the share of the
        visits of the row among the visits of the 50 rows listed, not among all the visits of the site.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Only the visits of <code>/article/&lt;id&gt;</code> and <code>/menu/show/article/&lt;id&gt;</code>
        are counted, not the other pages of an article (edit form, messages…).</li><li>The same article can appear twice, once
        through each address; the two rows are counted separately.</li><li>A page whose article no longer exists is listed with
        &ldquo;(No title)&rdquo; and &ldquo;(Not specified)&rdquo;.</li><li>When there is no visit for the period, the message
        &ldquo;No visit data is available at the moment&rdquo; is shown.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriodHelp">Help of the top articles
        page (/topArticles/help)</a></li><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstab">Redactors vs
        audience (/articles/crosstab)</a></li><li><a href="/routes/help/ArticleListController::index">List of articles
        (/articles)</a></li></ul>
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
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Classement des 50 articles les plus consultés sur une période, construit à partir du journal des
        visites.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> (GET uniquement, sinon <em>405 Méthode
        non autorisée</em> ; sinon <em>403 Accès interdit</em>). Les chiffres couvrent tous les auteurs, pas seulement le membre
        connecté. Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement
        puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Chaîne de requête <code>period</code> (facultatif) : <code>today</code>, <code>week</code> (par défaut),
        <code>month</code>, <code>quarter</code> ou <code>year</code>, comme proposé par le sélecteur ; <code>yesterday</code> et
        <code>beforeYesterday</code> sont aussi compris. Toute autre période de l’application compte tout l’historique, et une
        valeur absente ou invalide est remplacée par <code>week</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un sélecteur de période (la page est rechargée quand le choix change), puis une carte avec une ligne
        par page, la plus consultée d’abord, 50 lignes au plus. Les dates sont comparées au jour : <code>week</code> correspond
        aux 7 derniers jours, <code>month</code> aux 30 derniers jours, <code>quarter</code> aux 3 derniers mois et
        <code>year</code> à la dernière année.</li><li>Colonnes : rang ; &#9201; temps de création moyen de la page en ms (un clic
        ouvre une fenêtre avec sa distribution et sa tendance ; un tiret s’il est inconnu) ; adresse (un clic ouvre une fenêtre
        qui l’affiche avec un bouton Ouvrir, car la page visée peut vous être interdite) ; titre et auteur de l’article ; nombre
        de visites ; pourcentage sous forme de barre.</li><li>Le pourcentage est la part des visites de la ligne parmi les visites
        des 50 lignes listées, et non parmi toutes les visites du site.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Seules les visites de <code>/article/&lt;id&gt;</code> et de
        <code>/menu/show/article/&lt;id&gt;</code> sont comptées, pas les autres pages d’un article (formulaire de modification,
        messages…).</li><li>Un même article peut apparaître deux fois, une fois par chaque adresse ; les deux lignes sont comptées
        séparément.</li><li>Une page dont l’article n’existe plus est listée avec « (Sans titre) » et « (Non
        spécifié) ».</li><li>Quand il n’y a aucune visite pour la période, le message « Aucune donnée de visite n’est disponible
        pour le moment » est affiché.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriodHelp">Aide de la page des
        articles les plus consultés
        (/topArticles/help)</a></li><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstab">Rédacteurs vs
        audience (/articles/crosstab)</a></li><li><a href="/routes/help/ArticleListController::index">Liste des articles
        (/articles)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Ranking 50 najczęściej odwiedzanych artykułów w danym okresie, zbudowany na podstawie dziennika
        odwiedzin.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong> (tylko GET, w przeciwnym razie <em>405 Method Not
        Allowed</em>; w przeciwnym razie <em>403 Forbidden</em>). Dane obejmują wszystkich autorów, nie tylko zalogowanego
        członka. Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i
        przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Parametr zapytania <code>period</code> (opcjonalny): <code>today</code>, <code>week</code> (domyślnie),
        <code>month</code>, <code>quarter</code> lub <code>year</code>, jak oferuje selektor; <code>yesterday</code> i
        <code>beforeYesterday</code> są również rozumiane. Każdy inny okres aplikacji liczy całą historię, a brakująca lub
        nieprawidłowa wartość jest zastępowana przez <code>week</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Selektor okresu (strona jest przeładowywana po zmianie wyboru), a potem karta z jednym wierszem na
        stronę, od najczęściej odwiedzanej, maksymalnie 50 wierszy. Daty są porównywane z dokładnością do dnia: <code>week</code>
        to ostatnie 7 dni, <code>month</code> ostatnie 30 dni, <code>quarter</code> ostatnie 3 miesiące, a <code>year</code>
        ostatni rok.</li><li>Kolumny: pozycja; &#9201; średni czas tworzenia strony w ms (kliknięcie otwiera okno z jego rozkładem
        i trendem; myślnik, gdy jest nieznany); adres (kliknięcie otwiera okno, które go pokazuje z przyciskiem Otwórz, ponieważ
        docelowa strona może być dla Ciebie zabroniona); tytuł i autor artykułu; liczba odwiedzin; procent w postaci
        paska.</li><li>Procent to udział odwiedzin wiersza w odwiedzinach wszystkich wyświetlanych 50 wierszy, a nie we wszystkich
        odwiedzinach witryny.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Liczone są tylko odwiedziny <code>/article/&lt;id&gt;</code> i
        <code>/menu/show/article/&lt;id&gt;</code>, a nie inne strony artykułu (formularz edycji, wiadomości…).</li><li>Ten sam
        artykuł może pojawić się dwa razy, raz przez każdy adres; oba wiersze są liczone osobno.</li><li>Strona, której artykuł
        już nie istnieje, jest wyświetlana z „(Bez tytułu)” i „(Nie określono)”.</li><li>Gdy w okresie nie było żadnych odwiedzin,
        wyświetlany jest komunikat „Na razie brak danych o odwiedzinach”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriodHelp">Pomoc strony najczęściej
        odwiedzanych artykułów
        (/topArticles/help)</a></li><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstab">Redaktorzy a
        odbiorcy (/articles/crosstab)</a></li><li><a href="/routes/help/ArticleListController::index">Lista artykułów
        (/articles)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleStatisticsController.showArticleCrosstabHelp',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the page <code>/articles/crosstab</code>, in the language of the
        current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (GET only, otherwise <em>405 Method Not
        Allowed</em>; otherwise <em>403 Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo;
        cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/articles/crosstab</code> and a back
        button that returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstab">Redactors vs audience
        (/articles/crosstab)</a></li></ul>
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
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/articles/crosstab</code>, dans la langue de
        l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> (GET uniquement, sinon <em>405 Méthode
        non autorisée</em> ; sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir
        de moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/articles/crosstab</code> et un bouton de
        retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstab">Rédacteurs vs audience
        (/articles/crosstab)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/articles/crosstab</code> w języku bieżącego
        użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong> (tylko GET, w przeciwnym razie <em>405 Method Not
        Allowed</em>; w przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj
        mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/articles/crosstab</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::showArticleCrosstab">Redaktorzy a odbiorcy
        (/articles/crosstab)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleStatisticsController.topArticlesByPeriodHelp',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the page <code>/topArticles</code>, in the language of the current
        user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (GET only, otherwise <em>405 Method Not
        Allowed</em>; otherwise <em>403 Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo;
        cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/topArticles</code> and a back button that
        returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriod">Top articles
        (/topArticles)</a></li></ul>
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
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/topArticles</code>, dans la langue de
        l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> (GET uniquement, sinon <em>405 Méthode
        non autorisée</em> ; sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir
        de moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/topArticles</code> et un bouton de
        retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriod">Articles les plus consultés
        (/topArticles)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/topArticles</code> w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong> (tylko GET, w przeciwnym razie <em>405 Method Not
        Allowed</em>; w przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj
        mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/topArticles</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleStatisticsController::topArticlesByPeriod">Najczęściej odwiedzane
        artykuły (/topArticles)</a></li></ul>
    </div>
  </div>
</div>');

-- Labels of the redactors vs audience table, formerly hard-coded in ArticleCrosstabDataHelper
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('article.crosstab.rows_title',
    'Audience',
    'Audience',
    'Odbiorcy'),
('article.crosstab.columns_title',
    'Redactors',
    'Rédacteurs',
    'Redaktorzy'),
('article.crosstab.audience.everyone',
    'Everybody (visitors)',
    'Tous (les visiteurs)',
    'Wszyscy (odwiedzający)'),
('article.crosstab.audience.members_only',
    'Club (members)',
    'Club (membres)',
    'Klub (członkowie)');
SQL);

        return 123;
    }
}
