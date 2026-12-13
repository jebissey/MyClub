<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V121ToV122Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Contextual help of the list of articles and of the public articles
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/articles',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Articles</span>
    </div>
    <div class="card-body">
      <p>This page lists the articles you are allowed to read, newest modification first, 10 per page. What you see depends on
        who you are.</p>
      <dl class="mb-0">
        <dt>Which articles</dt>
        <dd>A visitor who is not signed in sees the published articles that have no group and are not reserved to members. A
          member sees the published articles that have no group or belong to one of their groups, and their own articles, drafts
          included. An Editor sees all the articles.</dd>
        <dt>Columns</dt>
        <dd>Creator, title, last modification, survey, survey detail, number of messages, gallery (no, or yes with the number of
          images), group and &ldquo;for members&rdquo; (yes when the article is reserved to the members of the club). Editors also
          see <strong>Menu</strong> (yes when a menu entry points to the article) and <strong>Published</strong> (yes or no; a pin
          marks the article that is currently featured).</dd>
        <dt>Survey detail</dt>
        <dd>The closing date of the survey, or the word &ldquo;clos&rdquo; once it is over, the number of replies in brackets,
          then icons that tell who can see the results: 👥 everybody, 🗳️ the people who replied, 📝 the author, 📅 only after the
          closing date.</dd>
        <dt>Filters</dt>
        <dd>Open the <strong>Filters</strong> panel to search by creator, title, date, survey, gallery, group, content or ID
          (Editors can also filter on published and menu). A text filter keeps the rows that contain the typed text, whatever the
          case; when several filters are filled in, a row must match all of them. The ID is searched inside the number: 1 also
          finds 10 and 21. The filters are part of the address of the page, so a filtered list can be bookmarked.</dd>
        <dt>Buttons of a row</dt>
        <dd><i class="bi bi-eye"></i> displays the article. <i class="bi bi-pencil"></i> (Redactors) edits it: only the owner of
          an article can edit it, for the others the access is forbidden. <i class="bi bi-arrow-left-right"></i> (Editors) changes
          the owner and <i class="bi bi-globe"></i> (Editors) publishes or unpublishes the article and can feature it; both open a
          window.</dd>
        <dt>New article</dt>
        <dd>The <strong>+</strong> button (Redactors) creates an empty article and opens it for editing. Each click creates a
          new article.</dd>
        <dt>RSS feed</dt>
        <dd>The link under the table subscribes you to the feed of the articles.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Articles</span>
    </div>
    <div class="card-body">
      <p>Cette page liste les articles que vous avez le droit de lire, modification la plus récente d’abord, 10 par page. Ce que
        vous voyez dépend de qui vous êtes.</p>
      <dl class="mb-0">
        <dt>Quels articles</dt>
        <dd>Un visiteur non connecté voit les articles publiés sans groupe et non réservés aux membres. Un membre voit les
          articles publiés sans groupe ou d’un de ses groupes, et ses propres articles, brouillons compris. Un éditeur voit tous
          les articles.</dd>
        <dt>Colonnes</dt>
        <dd>Créateur, titre, dernière modification, sondage, détail du sondage, nombre de messages, galerie (non, ou oui avec le
          nombre d’images), groupe et « pour les membres » (oui quand l’article est réservé aux membres du club). Les éditeurs
          voient aussi <strong>Menu</strong> (oui quand une entrée de menu pointe vers l’article) et <strong>Publié</strong> (oui
          ou non ; une épingle marque l’article actuellement mis à la une).</dd>
        <dt>Détail du sondage</dt>
        <dd>La date de clôture du sondage, ou le mot « clos » quand il est terminé, le nombre de réponses entre parenthèses,
          puis des icônes qui indiquent qui peut voir les résultats : 👥 tout le monde, 🗳️ les personnes qui ont répondu, 📝
          l’auteur, 📅 seulement après la date de clôture.</dd>
        <dt>Filtres</dt>
        <dd>Ouvrez le panneau <strong>Filtres</strong> pour chercher par créateur, titre, date, sondage, galerie, groupe,
          contenu ou ID (les éditeurs peuvent aussi filtrer sur publié et menu). Un filtre textuel conserve les lignes qui
          contiennent le texte saisi, sans tenir compte de la casse ; si plusieurs filtres sont renseignés, une ligne doit tous
          les respecter. L’ID est cherché à l’intérieur du nombre : 1 trouve aussi 10 et 21. Les filtres font partie de l’adresse
          de la page : une liste filtrée peut donc être mise en favori.</dd>
        <dt>Boutons d’une ligne</dt>
        <dd><i class="bi bi-eye"></i> affiche l’article. <i class="bi bi-pencil"></i> (rédacteurs) le modifie : seul le
          propriétaire d’un article peut le modifier, pour les autres l’accès est interdit. <i class="bi bi-arrow-left-right"></i>
          (éditeurs) change le propriétaire et <i class="bi bi-globe"></i> (éditeurs) publie ou dépublie l’article et peut le
          mettre à la une ; tous deux ouvrent une fenêtre.</dd>
        <dt>Nouvel article</dt>
        <dd>Le bouton <strong>+</strong> (rédacteurs) crée un article vide et l’ouvre pour modification. Chaque clic crée un
          nouvel article.</dd>
        <dt>Flux RSS</dt>
        <dd>Le lien sous le tableau vous abonne au flux des articles.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Artykuły</span>
    </div>
    <div class="card-body">
      <p>Ta strona wyświetla artykuły, które możesz czytać, od najnowszej modyfikacji, po 10 na stronę. To, co widzisz, zależy
        od tego, kim jesteś.</p>
      <dl class="mb-0">
        <dt>Które artykuły</dt>
        <dd>Niezalogowany odwiedzający widzi opublikowane artykuły bez grupy, niezarezerwowane dla członków. Członek widzi
          opublikowane artykuły bez grupy lub należące do jednej z jego grup oraz własne artykuły, również wersje robocze.
          Redaktor naczelny widzi wszystkie artykuły.</dd>
        <dt>Kolumny</dt>
        <dd>Twórca, tytuł, ostatnia modyfikacja, ankieta, szczegóły ankiety, liczba wiadomości, galeria (nie lub tak z liczbą
          obrazów), grupa i „dla członków” (tak, gdy artykuł jest zarezerwowany dla członków klubu). Redaktorzy naczelni widzą też
          <strong>Menu</strong> (tak, gdy pozycja menu wskazuje artykuł) i <strong>Opublikowany</strong> (tak lub nie; pinezka
          oznacza artykuł aktualnie wyróżniony).</dd>
        <dt>Szczegóły ankiety</dt>
        <dd>Data zamknięcia ankiety albo słowo „clos” po jej zakończeniu, liczba odpowiedzi w nawiasie, a potem ikony mówiące,
          kto widzi wyniki: 👥 wszyscy, 🗳️ osoby, które odpowiedziały, 📝 autor, 📅 dopiero po dacie zamknięcia.</dd>
        <dt>Filtry</dt>
        <dd>Otwórz panel <strong>Filtry</strong>, aby szukać według twórcy, tytułu, daty, ankiety, galerii, grupy, treści lub ID
          (redaktorzy naczelni mogą też filtrować według opublikowania i menu). Filtr tekstowy zachowuje wiersze zawierające
          wpisany tekst, bez względu na wielkość liter; gdy wypełnionych jest kilka filtrów, wiersz musi spełniać wszystkie. ID
          jest wyszukiwane wewnątrz numeru: 1 znajduje też 10 i 21. Filtry są częścią adresu strony, więc przefiltrowaną listę
          można dodać do zakładek.</dd>
        <dt>Przyciski wiersza</dt>
        <dd><i class="bi bi-eye"></i> wyświetla artykuł. <i class="bi bi-pencil"></i> (redaktorzy) go edytuje: edytować artykuł
          może tylko jego właściciel, dla pozostałych dostęp jest zabroniony. <i class="bi bi-arrow-left-right"></i> (redaktorzy
          naczelni) zmienia właściciela, a <i class="bi bi-globe"></i> (redaktorzy naczelni) publikuje lub cofa publikację
          artykułu i może go wyróżnić; oba otwierają okno.</dd>
        <dt>Nowy artykuł</dt>
        <dd>Przycisk <strong>+</strong> (redaktorzy) tworzy pusty artykuł i otwiera go do edycji. Każde kliknięcie tworzy nowy
          artykuł.</dd>
        <dt>Kanał RSS</dt>
        <dd>Link pod tabelą zapisuje Cię na kanał artykułów.</dd>
      </dl>
    </div>
  </div>
</div>'),
('Help_/articles/public',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Public articles</span>
    </div>
    <div class="card-body">
      <p>Editors only. This page lists the articles that a visitor who is not signed in can see, newest modification first, 10
        per page.</p>
      <dl class="mb-0">
        <dt>Which articles</dt>
        <dd>Published articles that have no group and are not reserved to members, plus the articles used by the home page (the
          featured article and the footer article) and the articles targeted by a menu entry shown to visitors.</dd>
        <dt>Columns</dt>
        <dd>Title, last modification and <strong>reference source</strong>, which tells why the article is public:
          <code>Home_Featured</code> (featured article of the home page), <code>Home_Footer</code> (footer article),
          <code>Menu</code> (menu entry shown to visitors) or <code>Public</code> (public by itself).</dd>
        <dt>Filters</dt>
        <dd>Open the <strong>Filters</strong> panel to search by title, date or ID. A filter keeps the rows that contain the
          typed text, whatever the case; when several filters are filled in, a row must match all of them.</dd>
        <dt>Eye button</dt>
        <dd><i class="bi bi-eye"></i> displays the article.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Articles publics</span>
    </div>
    <div class="card-body">
      <p>Réservé aux éditeurs. Cette page liste les articles qu’un visiteur non connecté peut voir, modification la plus récente
        d’abord, 10 par page.</p>
      <dl class="mb-0">
        <dt>Quels articles</dt>
        <dd>Les articles publiés sans groupe et non réservés aux membres, plus les articles utilisés par la page d’accueil
          (article à la une et article de pied de page) et ceux visés par une entrée de menu montrée aux visiteurs.</dd>
        <dt>Colonnes</dt>
        <dd>Titre, dernière modification et <strong>source de référence</strong>, qui indique pourquoi l’article est public :
          <code>Home_Featured</code> (article à la une de l’accueil), <code>Home_Footer</code> (article de pied de page),
          <code>Menu</code> (entrée de menu montrée aux visiteurs) ou <code>Public</code> (public par lui-même).</dd>
        <dt>Filtres</dt>
        <dd>Ouvrez le panneau <strong>Filtres</strong> pour chercher par titre, date ou ID. Un filtre conserve les lignes qui
          contiennent le texte saisi, sans tenir compte de la casse ; si plusieurs filtres sont renseignés, une ligne doit tous
          les respecter.</dd>
        <dt>Bouton œil</dt>
        <dd><i class="bi bi-eye"></i> affiche l’article.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Artykuły publiczne</span>
    </div>
    <div class="card-body">
      <p>Tylko dla redaktorów naczelnych. Ta strona wyświetla artykuły widoczne dla niezalogowanego odwiedzającego, od
        najnowszej modyfikacji, po 10 na stronę.</p>
      <dl class="mb-0">
        <dt>Które artykuły</dt>
        <dd>Opublikowane artykuły bez grupy i niezarezerwowane dla członków oraz artykuły używane przez stronę główną (artykuł
          wyróżniony i artykuł stopki) i artykuły wskazywane przez pozycję menu widoczną dla odwiedzających.</dd>
        <dt>Kolumny</dt>
        <dd>Tytuł, ostatnia modyfikacja i <strong>źródło odniesienia</strong>, które mówi, dlaczego artykuł jest publiczny:
          <code>Home_Featured</code> (artykuł wyróżniony na stronie głównej), <code>Home_Footer</code> (artykuł stopki),
          <code>Menu</code> (pozycja menu widoczna dla odwiedzających) lub <code>Public</code> (publiczny sam w sobie).</dd>
        <dt>Filtry</dt>
        <dd>Otwórz panel <strong>Filtry</strong>, aby szukać według tytułu, daty lub ID. Filtr zachowuje wiersze zawierające
          wpisany tekst, bez względu na wielkość liter; gdy wypełnionych jest kilka filtrów, wiersz musi spełniać wszystkie.</dd>
        <dt>Przycisk oka</dt>
        <dd><i class="bi bi-eye"></i> wyświetla artykuł.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help texts of the ArticleListController routes (uniform template)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.ArticleListController.index',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">depends on the connected user</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">List of the articles that the current user is allowed to read, with filters, pagination and the buttons
        that match the user’s authorizations.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: the route checks no authorization, the list itself is
        limited to what the user may read (see below). The route only exists for GET, any other method gets <em>405 Method Not
        Allowed</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Query string, all optional. Text filters: <code>PersonName</code> (creator), <code>title</code>,
        <code>lastUpdate</code>, <code>GroupName</code>, <code>Content</code>, <code>Id</code> (a number); each keeps the rows
        that contain the text.</li><li>Yes/no filters: <code>pool</code> (survey), <code>carousel</code> (gallery),
        <code>published</code> and <code>menu</code> (offered to Editors only). The values are the French words <code>oui</code>
        and <code>non</code>, whatever the language.</li><li><code>tablePage</code>: page number, starting at 1; a number out of
        range is replaced by the nearest existing page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>Rows, newest modification first, 10 per page. A visitor who is not signed in sees the published
        articles without group that are not reserved to members. A member sees the published articles without group or of one of
        their groups, and their own articles, drafts included. An Editor sees every article.</li><li>Columns: creator, title, last
        modification, survey, survey detail, number of messages, gallery, group and &ldquo;for members&rdquo;. Editors also get
        the columns menu and published (a pin marks the featured article).</li><li>Buttons of a row: the eye displays the article
        for everybody; the pencil (Redactors) edits it; the arrows (Editors) change the owner and the globe (Editors) publishes or
        features the article, both in a window of the page.</li><li>The + button (Redactors) creates an empty article, and the
        link under the table subscribes to the RSS feed of the articles. The navbar shows the icon of the
        <a href="/articles/help">contextual help</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>A filter value that the input rules reject is ignored, as if the field were empty.</li><li>The ID
        filter looks for the typed digits inside the number: 1 also finds 10 and 21.</li><li>The pencil is displayed on every row
        for a Redactor, but only the owner of an article can open its edit form; for the others the access is forbidden.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::indexHelp">Help of the list of articles
        (/articles/help)</a></li><li><a href="/routes/help/ArticleController::show">Display an article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::create">Create an article
        (/article/create)</a></li><li><a href="/routes/help/ArticleController::edit">Edit an article
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::changeOwner">Change the owner
        (/article/change-owner/…)</a></li><li><a href="/routes/help/ArticleController::publish">Publish an article
        (/publish/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">dépend de l’utilisateur connecté</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Liste des articles que l’utilisateur courant a le droit de lire, avec filtres, pagination et les boutons
        qui correspondent à ses autorisations.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : la route ne vérifie aucune autorisation, c’est la
        liste elle-même qui est limitée à ce que l’utilisateur peut lire (voir ci-dessous). La route n’existe qu’en GET, toute
        autre méthode reçoit <em>405 Méthode non autorisée</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Chaîne de requête, tous facultatifs. Filtres textuels : <code>PersonName</code> (créateur),
        <code>title</code>, <code>lastUpdate</code>, <code>GroupName</code>, <code>Content</code>, <code>Id</code> (un nombre) ;
        chacun conserve les lignes qui contiennent le texte.</li><li>Filtres oui/non : <code>pool</code> (sondage),
        <code>carousel</code> (galerie), <code>published</code> et <code>menu</code> (proposés aux éditeurs uniquement). Les
        valeurs sont les mots <code>oui</code> et <code>non</code>, quelle que soit la langue.</li><li><code>tablePage</code> :
        numéro de page, à partir de 1 ; un numéro hors limites est remplacé par la page existante la plus proche.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Lignes, modification la plus récente d’abord, 10 par page. Un visiteur non connecté voit les articles
        publiés sans groupe et non réservés aux membres. Un membre voit les articles publiés sans groupe ou d’un de ses groupes,
        et ses propres articles, brouillons compris. Un éditeur voit tous les articles.</li><li>Colonnes : créateur, titre,
        dernière modification, sondage, détail du sondage, nombre de messages, galerie, groupe et « pour les membres ». Les
        éditeurs ont en plus les colonnes menu et publié (une épingle marque l’article mis à la une).</li><li>Boutons d’une
        ligne : l’œil affiche l’article pour tout le monde ; le crayon (rédacteurs) le modifie ; les flèches (éditeurs) changent
        le propriétaire et le globe (éditeurs) publie ou met l’article à la une, tous deux dans une fenêtre de la page.</li><li>Le
        bouton + (rédacteurs) crée un article vide, et le lien sous le tableau abonne au flux RSS des articles. La barre de
        navigation affiche l’icône de l’<a href="/articles/help">aide contextuelle</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Une valeur de filtre rejetée par les règles de saisie est ignorée, comme si le champ était
        vide.</li><li>Le filtre ID cherche les chiffres saisis à l’intérieur du nombre : 1 trouve aussi 10 et 21.</li><li>Le
        crayon est affiché sur chaque ligne pour un rédacteur, mais seul le propriétaire d’un article peut ouvrir son formulaire
        de modification ; pour les autres, l’accès est interdit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::indexHelp">Aide de la liste des articles
        (/articles/help)</a></li><li><a href="/routes/help/ArticleController::show">Afficher un article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::create">Créer un article
        (/article/create)</a></li><li><a href="/routes/help/ArticleController::edit">Modifier un article
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::changeOwner">Changer le propriétaire
        (/article/change-owner/…)</a></li><li><a href="/routes/help/ArticleController::publish">Publier un article
        (/publish/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">zależy od zalogowanego użytkownika</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Lista artykułów, które bieżący użytkownik może czytać, z filtrami, paginacją i przyciskami odpowiadającymi
        jego uprawnieniom.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: trasa nie sprawdza żadnych uprawnień, a sama lista jest
        ograniczona do tego, co użytkownik może czytać (patrz niżej). Trasa istnieje tylko dla GET, każda inna metoda otrzymuje
        <em>405 Method Not Allowed</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Parametry zapytania, wszystkie opcjonalne. Filtry tekstowe: <code>PersonName</code> (twórca),
        <code>title</code>, <code>lastUpdate</code>, <code>GroupName</code>, <code>Content</code>, <code>Id</code> (liczba); każdy
        zachowuje wiersze zawierające tekst.</li><li>Filtry tak/nie: <code>pool</code> (ankieta), <code>carousel</code> (galeria),
        <code>published</code> i <code>menu</code> (oferowane tylko redaktorom naczelnym). Wartościami są francuskie słowa
        <code>oui</code> i <code>non</code>, niezależnie od języka.</li><li><code>tablePage</code>: numer strony, od 1; numer
        spoza zakresu jest zastępowany najbliższą istniejącą stroną.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Wiersze, od najnowszej modyfikacji, po 10 na stronę. Niezalogowany odwiedzający widzi opublikowane
        artykuły bez grupy, niezarezerwowane dla członków. Członek widzi opublikowane artykuły bez grupy lub z jego grupy oraz
        własne artykuły, również wersje robocze. Redaktor naczelny widzi wszystkie artykuły.</li><li>Kolumny: twórca, tytuł,
        ostatnia modyfikacja, ankieta, szczegóły ankiety, liczba wiadomości, galeria, grupa i „dla członków”. Redaktorzy naczelni
        mają dodatkowo kolumny menu i opublikowany (pinezka oznacza wyróżniony artykuł).</li><li>Przyciski wiersza: oko wyświetla
        artykuł dla wszystkich; ołówek (redaktorzy) go edytuje; strzałki (redaktorzy naczelni) zmieniają właściciela, a kula
        ziemska (redaktorzy naczelni) publikuje lub wyróżnia artykuł, oba w oknie na stronie.</li><li>Przycisk + (redaktorzy)
        tworzy pusty artykuł, a link pod tabelą zapisuje na kanał RSS artykułów. Pasek nawigacji pokazuje ikonę
        <a href="/articles/help">pomocy kontekstowej</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Wartość filtra odrzucona przez reguły wejściowe jest ignorowana, tak jakby pole było
        puste.</li><li>Filtr ID szuka wpisanych cyfr wewnątrz numeru: 1 znajduje też 10 i 21.</li><li>Ołówek jest wyświetlany w
        każdym wierszu dla redaktora, ale formularz edycji artykułu może otworzyć tylko jego właściciel; dla pozostałych dostęp
        jest zabroniony.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::indexHelp">Pomoc listy artykułów
        (/articles/help)</a></li><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::create">Utwórz artykuł
        (/article/create)</a></li><li><a href="/routes/help/ArticleController::edit">Edytuj artykuł
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::changeOwner">Zmień właściciela
        (/article/change-owner/…)</a></li><li><a href="/routes/help/ArticleController::publish">Opublikuj artykuł
        (/publish/article/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleListController.publicIndex',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Editor (isEditor)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">List of the public articles: the ones that a visitor who is not signed in can see, and the reason why each
        of them is public.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Editor</strong> authorization (GET only, otherwise <em>405 Method Not
        Allowed</em>; otherwise <em>403 Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo;
        cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Query string, all optional. Filters: <code>title</code>, <code>lastUpdate</code> and <code>Id</code>
        (a number); each keeps the rows that contain the text.</li><li><code>tablePage</code>: page number, starting at 1; a
        number out of range is replaced by the nearest existing page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>Rows, newest modification first, 10 per page: published articles without group and not reserved to
        members, plus the articles used by the home page (featured article, footer article) and the articles targeted by a menu
        entry shown to visitors.</li><li>Columns: title, last modification and reference source: <code>Home_Featured</code>,
        <code>Home_Footer</code>, <code>Menu</code> or <code>Public</code> (public by itself).</li><li>The eye button displays the
        article. The navbar shows the icon of the <a href="/articles/public/help">contextual help</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">A filter value that the input rules reject is ignored, as if the field were empty.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::publicIndexHelp">Help of the public articles
        (/articles/public/help)</a></li><li><a href="/routes/help/ArticleListController::index">List of articles
        (/articles)</a></li><li><a href="/routes/help/ArticleController::show">Display an article (/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">Éditeur (isEditor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Liste des articles publics : ceux qu’un visiteur non connecté peut voir, et la raison pour laquelle chacun
        est public.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Éditeur</strong> (GET uniquement, sinon <em>405 Méthode
        non autorisée</em> ; sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir
        de moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Chaîne de requête, tous facultatifs. Filtres : <code>title</code>, <code>lastUpdate</code> et
        <code>Id</code> (un nombre) ; chacun conserve les lignes qui contiennent le texte.</li><li><code>tablePage</code> : numéro
        de page, à partir de 1 ; un numéro hors limites est remplacé par la page existante la plus proche.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Lignes, modification la plus récente d’abord, 10 par page : articles publiés sans groupe et non
        réservés aux membres, plus les articles utilisés par la page d’accueil (article à la une, article de pied de page) et ceux
        visés par une entrée de menu montrée aux visiteurs.</li><li>Colonnes : titre, dernière modification et source de
        référence : <code>Home_Featured</code>, <code>Home_Footer</code>, <code>Menu</code> ou <code>Public</code> (public par
        lui-même).</li><li>Le bouton œil affiche l’article. La barre de navigation affiche l’icône de
        l’<a href="/articles/public/help">aide contextuelle</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Une valeur de filtre rejetée par les règles de saisie est ignorée, comme si le champ était vide.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::publicIndexHelp">Aide des articles publics
        (/articles/public/help)</a></li><li><a href="/routes/help/ArticleListController::index">Liste des articles
        (/articles)</a></li><li><a href="/routes/help/ArticleController::show">Afficher un article (/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor naczelny (isEditor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Lista artykułów publicznych: tych, które widzi niezalogowany odwiedzający, wraz z powodem, dla którego
        każdy z nich jest publiczny.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor naczelny</strong> (tylko GET, w przeciwnym razie <em>405 Method
        Not Allowed</em>; w przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie
        „zapamiętaj mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Parametry zapytania, wszystkie opcjonalne. Filtry: <code>title</code>, <code>lastUpdate</code> i
        <code>Id</code> (liczba); każdy zachowuje wiersze zawierające tekst.</li><li><code>tablePage</code>: numer strony, od 1;
        numer spoza zakresu jest zastępowany najbliższą istniejącą stroną.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Wiersze, od najnowszej modyfikacji, po 10 na stronę: opublikowane artykuły bez grupy i
        niezarezerwowane dla członków oraz artykuły używane przez stronę główną (artykuł wyróżniony, artykuł stopki) i artykuły
        wskazywane przez pozycję menu widoczną dla odwiedzających.</li><li>Kolumny: tytuł, ostatnia modyfikacja i źródło
        odniesienia: <code>Home_Featured</code>, <code>Home_Footer</code>, <code>Menu</code> lub <code>Public</code> (publiczny
        sam w sobie).</li><li>Przycisk oka wyświetla artykuł. Pasek nawigacji pokazuje ikonę
        <a href="/articles/public/help">pomocy kontekstowej</a>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Wartość filtra odrzucona przez reguły wejściowe jest ignorowana, tak jakby pole było puste.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::publicIndexHelp">Pomoc artykułów publicznych
        (/articles/public/help)</a></li><li><a href="/routes/help/ArticleListController::index">Lista artykułów
        (/articles)</a></li><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł (/article/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleListController.indexHelp',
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
      <p class="mb-0">Shows the contextual help article of the page <code>/articles</code>, in the language of the current
        user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/articles</code> and a back button that
        returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::index">List of articles (/articles)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/articles</code>, dans la langue de l’utilisateur
        courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/articles</code> et un bouton de retour
        vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::index">Liste des articles (/articles)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/articles</code> w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/articles</code> i przyciskiem powrotu do poprzedniej
        strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::index">Lista artykułów (/articles)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleListController.publicIndexHelp',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Editor (isEditor)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the page <code>/articles/public</code>, in the language of the
        current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Editor</strong> authorization (GET only, otherwise <em>405 Method Not
        Allowed</em>; otherwise <em>403 Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo;
        cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/articles/public</code> and a back button
        that returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::publicIndex">Public articles
        (/articles/public)</a></li></ul>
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
        <span class="badge bg-secondary">Éditeur (isEditor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/articles/public</code>, dans la langue de
        l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Éditeur</strong> (GET uniquement, sinon <em>405 Méthode
        non autorisée</em> ; sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir
        de moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/articles/public</code> et un bouton de
        retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::publicIndex">Articles publics
        (/articles/public)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor naczelny (isEditor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/articles/public</code> w języku bieżącego
        użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor naczelny</strong> (tylko GET, w przeciwnym razie <em>405 Method
        Not Allowed</em>; w przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie
        „zapamiętaj mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/articles/public</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleListController::publicIndex">Artykuły publiczne
        (/articles/public)</a></li></ul>
    </div>
  </div>
</div>');

-- Texts of the Translator page, formerly hard-coded in its view and script
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('translator.title',
    'Translations',
    'Traductions',
    'Tłumaczenia'),
('translator.heading',
    'Translation Manager',
    'Gestionnaire de traductions',
    'Menedżer tłumaczeń'),
('translator.search.placeholder',
    'Filter translations…',
    'Filtrer les traductions…',
    'Filtruj tłumaczenia…'),
('translator.filter.missing_only',
    'Missing only',
    'Manquantes uniquement',
    'Tylko brakujące'),
('translator.filter.hint',
    'Enter some text in the filter to display translations.',
    'Saisissez un texte dans le filtre pour afficher des traductions.',
    'Wpisz tekst w filtrze, aby wyświetlić tłumaczenia.'),
('translator.missing_count',
    'missing translations',
    'traductions manquantes',
    'brakujące tłumaczenia'),
('translator.table.key',
    'Key',
    'Clé',
    'Klucz'),
('translator.table.copy_hint',
    'Click to copy',
    'Cliquer pour copier',
    'Kliknij, aby skopiować'),
('translator.tab.edit',
    'Edit',
    'Éditer',
    'Edytuj'),
('translator.tab.preview',
    'Preview',
    'Aperçu',
    'Podgląd'),
('translator.js.saving',
    'Saving…',
    'Enregistrement…',
    'Zapisywanie…'),
('translator.js.saved',
    'Saved',
    'Enregistré',
    'Zapisano'),
('translator.js.error',
    'Error',
    'Erreur',
    'Błąd');
SQL);

        return 122;
    }
}
