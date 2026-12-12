<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V120ToV121Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Contextual help of the editorial space is named after the page URL (see ContextualHelp)
UPDATE OR REPLACE Languages SET Name = 'Help_/redactor' WHERE Name = 'Help_Redactor';

-- Route help texts of the ArticleController routes (uniform template)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.ArticleController.home',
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
      <p class="mb-0">Home page of the editorial space: a menu that gives access to the tools of the redactors.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). The HTTP method is
        checked first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in
        automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The page selects the editorial navbar and shows one icon per tool: <a href="/articles">Articles</a>,
        public articles, the <a href="/media/list">media manager</a>, the Top 50 articles and the editors cross-tab.</li><li>The
        same menu is shown in the page itself, so the tools are reachable from the icons of the navbar or from the list.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">The entry &ldquo;Public articles&rdquo; is only shown to members who also have the <strong>Editor</strong>
        authorization.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::help">Help of the editorial space
        (/redactor/help)</a></li><li><a href="/routes/help/ArticleController::create">Create an article
        (/article/create)</a></li></ul>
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
      <p class="mb-0">Page d’accueil de l’espace rédaction : un menu qui donne accès aux outils des rédacteurs.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> (attribuée via un groupe). La méthode
        HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon
        <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est
        connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>La page active la barre de navigation de la rédaction et affiche une icône par outil :
        <a href="/articles">Articles</a>, articles publics, <a href="/media/list">gestionnaire de médias</a>, Top 50 des articles
        et tableau croisé des rédacteurs.</li><li>Le même menu est affiché dans la page elle-même : les outils sont accessibles
        depuis les icônes de la barre ou depuis la liste.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">L’entrée « Articles publics » n’est affichée qu’aux membres qui ont aussi l’autorisation
        <strong>Éditeur</strong>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::help">Aide de l’espace rédaction
        (/redactor/help)</a></li><li><a href="/routes/help/ArticleController::create">Créer un article
        (/article/create)</a></li></ul>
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
      <p class="mb-0">Strona główna przestrzeni redakcyjnej: menu dostępu do narzędzi redaktorów.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong> (nadawanym przez grupę). Najpierw sprawdzana jest
        metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie
        <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie
        i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona włącza pasek nawigacji redakcji i pokazuje po jednej ikonie na narzędzie:
        <a href="/articles">Artykuły</a>, artykuły publiczne, <a href="/media/list">menedżer mediów</a>, Top 50 artykułów i tabela
        krzyżowa redaktorów.</li><li>To samo menu jest wyświetlane na samej stronie: narzędzia są dostępne z ikon paska lub z
        listy.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Pozycja „Artykuły publiczne” jest widoczna tylko dla członków, którzy mają również uprawnienie
        <strong>Redaktor naczelny</strong>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::help">Pomoc przestrzeni redakcyjnej
        (/redactor/help)</a></li><li><a href="/routes/help/ArticleController::create">Utwórz artykuł
        (/article/create)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.help',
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
      <p class="mb-0">Shows the contextual help article of the editorial space, in the language of the current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). The HTTP method is
        checked first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in
        automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/redactor</code> and a back button that
        returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::home">Editorial space home (/redactor)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de l’espace rédaction, dans la langue de l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> (attribuée via un groupe). La méthode
        HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon
        <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est
        connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/redactor</code> et un bouton de retour
        vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::home">Accueil de l’espace rédaction (/redactor)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej przestrzeni redakcyjnej w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong> (nadawanym przez grupę). Najpierw sprawdzana jest
        metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie
        <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie
        i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/redactor</code> i przyciskiem powrotu do poprzedniej
        strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::home">Strona główna przestrzeni redakcyjnej
        (/redactor)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.create',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Creates a new empty article owned by the signed-in redactor, then opens it in the editing form.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). The HTTP method is
        checked first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in
        automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A new article is stored with an empty title and an empty content, and the signed-in member as
        creator. It is not published and is reserved to the members of the club.</li><li>The browser is then redirected to
        <code>/article/edit/&lt;id&gt;</code> to fill it in.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>This route writes although it is a GET: each visit creates one more article, so reloading the page or
        opening the link twice leaves an empty article in the list.</li><li>Any other method than GET gets <em>405 Method Not
        Allowed</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Edit form
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::home">Editorial space home
        (/redactor)</a></li></ul>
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
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Crée un nouvel article vide, dont le rédacteur connecté est propriétaire, puis l’ouvre dans le formulaire
        de modification.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> (attribuée via un groupe). La méthode
        HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon
        <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est
        connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un nouvel article est enregistré avec un titre et un contenu vides, et le membre connecté comme
        créateur. Il n’est pas publié et il est réservé aux membres du club.</li><li>Le navigateur est ensuite redirigé vers
        <code>/article/edit/&lt;id&gt;</code> pour le remplir.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Cette route écrit alors que c’est un GET : chaque visite crée un article de plus, donc recharger la
        page ou ouvrir le lien deux fois laisse un article vide dans la liste.</li><li>Toute autre méthode que GET reçoit <em>405
        Méthode non autorisée</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Formulaire de modification
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::home">Accueil de l’espace rédaction
        (/redactor)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Tworzy nowy pusty artykuł, którego właścicielem jest zalogowany redaktor, a następnie otwiera go w
        formularzu edycji.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong> (nadawanym przez grupę). Najpierw sprawdzana jest
        metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie
        <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie
        i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Nowy artykuł jest zapisywany z pustym tytułem i pustą treścią oraz z zalogowanym członkiem jako
        twórcą. Nie jest opublikowany i jest zarezerwowany dla członków klubu.</li><li>Przeglądarka jest następnie przekierowywana
        do <code>/article/edit/&lt;id&gt;</code>, aby go uzupełnić.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Ta trasa zapisuje dane, choć jest to GET: każde wejście tworzy kolejny artykuł, więc ponowne
        załadowanie strony lub dwukrotne otwarcie linku zostawia pusty artykuł na liście.</li><li>Każda inna metoda niż GET
        otrzymuje <em>405 Method Not Allowed</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Formularz edycji
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::home">Strona główna przestrzeni redakcyjnej
        (/redactor)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.edit',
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
        <span class="badge bg-secondary">article owner</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Editing form of an article: title, content, publication, group and audience.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization who are the <strong>owner</strong> (creator) of
        the article. Anyone else, Editors included, gets <em>403 Forbidden</em>: an Editor can change the owner or publish an
        article, but not edit it. A visitor who is not signed in gets <em>403 Forbidden</em> too.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (in the URL): number of the article. A path whose id is not a number does not match the
        route (page not found).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The form is filled with the current values: title, content (rich text editor), a
        &ldquo;Publish&rdquo; switch, the group (among the active groups, or none) and the &ldquo;Members only&rdquo;
        checkbox.</li><li>The page also shows the creation and last modification dates, the publication status and the
        group.</li><li><strong>Save</strong> sends the form by POST to the same address
        (<a href="/routes/help/ArticleController::update">save</a>); <strong>Cancel</strong> goes back to the article.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is
        displayed.</li><li>Before sending, the page checks that the editor is ready and that the title and the content are not
        empty.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::update">Save an article (POST
        /article/edit/…)</a></li><li><a href="/routes/help/ArticleController::carousel">Article gallery
        (/article/carousel/…)</a></li><li><a href="/routes/help/ArticleController::show">Display an article
        (/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">propriétaire de l’article</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Formulaire de modification d’un article : titre, contenu, publication, groupe et public.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> qui sont le
        <strong>propriétaire</strong> (créateur) de l’article. Tout autre membre, éditeurs compris, reçoit <em>403 Accès
        interdit</em> : un éditeur peut changer le propriétaire ou publier un article, mais pas le modifier. Un visiteur non
        connecté reçoit aussi <em>403 Accès interdit</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne correspond
        pas à la route (page introuvable).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Le formulaire est prérempli avec les valeurs actuelles : titre, contenu (éditeur de texte enrichi),
        interrupteur « Publier », groupe (parmi les groupes actifs, ou aucun) et case « Pour les membres du club
        uniquement ».</li><li>La page affiche aussi les dates de création et de dernière modification, l’état de publication et le
        groupe.</li><li><strong>Enregistrer</strong> envoie le formulaire en POST à la même adresse
        (<a href="/routes/help/ArticleController::update">enregistrement</a>) ; <strong>Annuler</strong> revient à
        l’article.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est
        affiché.</li><li>Avant l’envoi, la page vérifie que l’éditeur est prêt et que le titre et le contenu ne sont pas
        vides.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::update">Enregistrer un article (POST
        /article/edit/…)</a></li><li><a href="/routes/help/ArticleController::carousel">Galerie de l’article
        (/article/carousel/…)</a></li><li><a href="/routes/help/ArticleController::show">Afficher un article
        (/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">właściciel artykułu</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Formularz edycji artykułu: tytuł, treść, publikacja, grupa i odbiorcy.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong>, którzy są <strong>właścicielem</strong> (twórcą)
        artykułu. Każdy inny, również redaktor naczelny, otrzymuje <em>403 Forbidden</em>: redaktor naczelny może zmienić
        właściciela lub opublikować artykuł, ale nie może go edytować. Niezalogowany odwiedzający również otrzymuje <em>403
        Forbidden</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje do trasy
        (nie znaleziono strony).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Formularz jest wypełniony aktualnymi wartościami: tytuł, treść (edytor tekstu sformatowanego),
        przełącznik „Publikuj”, grupa (spośród aktywnych grup lub brak) i pole „Tylko dla członków”.</li><li>Strona pokazuje
        również daty utworzenia i ostatniej modyfikacji, stan publikacji i grupę.</li><li><strong>Zapisz</strong> wysyła formularz
        metodą POST na ten sam adres (<a href="/routes/help/ArticleController::update">zapis</a>); <strong>Anuluj</strong> wraca
        do artykułu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie
        istnieje.</li><li>Przed wysłaniem strona sprawdza, czy edytor jest gotowy oraz czy tytuł i treść nie są puste.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::update">Zapisz artykuł (POST
        /article/edit/…)</a></li><li><a href="/routes/help/ArticleController::carousel">Galeria artykułu
        (/article/carousel/…)</a></li><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł
        (/article/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.update',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-secondary">article owner</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves the editing form of an article, then returns to the article page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Same rules as the edit form, with the POST method: the owner of the article, with the
        <strong>Redactor</strong> authorization (otherwise <em>403 Forbidden</em>; another method gets <em>405</em>). A visitor
        who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the
        requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>id</code> (in the URL): number of the article. A path whose id is not a number does not match
        the route (page not found).</li><li>Form field <code>title</code>: title of the article (required).</li><li>Form field
        <code>content</code>: HTML content of the article (required).</li><li><code>published</code>: <code>1</code> to publish,
        anything else to unpublish.</li><li><code>idGroup</code>: number of the group the article is reserved to
        (optional).</li><li><code>membersOnly</code>: <code>1</code> to reserve the article to the members of the club.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>Title, content, group, audience and publication are updated. Publishing records the signed-in member
        as the publisher; unchecking the switch removes the publication.</li><li>After a successful save, a safety copy of the
        database is stored in the <code>backup</code> folder (one copy per year, per month and per weekday).</li><li>A success or
        error message is stored, then the browser is redirected to <code>/article/&lt;id&gt;</code>, which displays it.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the title or the content is empty, nothing is saved and an error message says that both are
        required.</li><li>If the database refuses the update, an error message is shown instead of the success message.</li><li>If
        the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is displayed.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Edit form
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::show">Display an article (/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-secondary">propriétaire de l’article</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre le formulaire de modification d’un article, puis revient à la page de l’article.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Mêmes règles que le formulaire de modification, avec la méthode POST : le propriétaire de l’article, avec
        l’autorisation <strong>Rédacteur</strong> (sinon <em>403 Accès interdit</em> ; une autre méthode reçoit <em>405</em>). Un
        visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis renvoyé
        vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>id</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne
        correspond pas à la route (page introuvable).</li><li>Champ de formulaire <code>title</code> : titre de l’article
        (obligatoire).</li><li>Champ de formulaire <code>content</code> : contenu HTML de l’article
        (obligatoire).</li><li><code>published</code> : <code>1</code> pour publier, toute autre valeur pour
        dépublier.</li><li><code>idGroup</code> : numéro du groupe auquel l’article est réservé
        (facultatif).</li><li><code>membersOnly</code> : <code>1</code> pour réserver l’article aux membres du club.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Le titre, le contenu, le groupe, le public et la publication sont mis à jour. Publier enregistre le
        membre connecté comme auteur de la publication ; décocher l’interrupteur retire la publication.</li><li>Après un
        enregistrement réussi, une copie de sécurité de la base de données est conservée dans le dossier <code>backup</code> (une
        copie par an, par mois et par jour de la semaine).</li><li>Un message de succès ou d’erreur est mémorisé, puis le
        navigateur est redirigé vers <code>/article/&lt;id&gt;</code>, qui l’affiche.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si le titre ou le contenu est vide, rien n’est enregistré et un message d’erreur indique que les deux
        sont obligatoires.</li><li>Si la base de données refuse la mise à jour, un message d’erreur remplace le message de
        succès.</li><li>Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est
        affiché.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Formulaire de modification
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::show">Afficher un article
        (/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-secondary">właściciel artykułu</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje formularz edycji artykułu, a następnie wraca do strony artykułu.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Te same zasady co w formularzu edycji, z metodą POST: właściciel artykułu z uprawnieniem
        <strong>Redaktor</strong> (w przeciwnym razie <em>403 Forbidden</em>; inna metoda otrzymuje <em>405</em>). Niezalogowany
        odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną
        stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>id</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje do
        trasy (nie znaleziono strony).</li><li>Pole formularza <code>title</code>: tytuł artykułu (wymagane).</li><li>Pole
        formularza <code>content</code>: treść HTML artykułu (wymagane).</li><li><code>published</code>: <code>1</code> aby
        opublikować, każda inna wartość cofa publikację.</li><li><code>idGroup</code>: numer grupy, do której artykuł jest
        zarezerwowany (opcjonalnie).</li><li><code>membersOnly</code>: <code>1</code> aby zarezerwować artykuł dla członków
        klubu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Tytuł, treść, grupa, odbiorcy i publikacja są aktualizowane. Publikacja zapisuje zalogowanego członka
        jako publikującego; odznaczenie przełącznika cofa publikację.</li><li>Po udanym zapisie kopia zapasowa bazy danych jest
        przechowywana w folderze <code>backup</code> (jedna kopia na rok, miesiąc i dzień tygodnia).</li><li>Komunikat o
        powodzeniu lub błędzie jest zapamiętywany, a przeglądarka jest przekierowywana do <code>/article/&lt;id&gt;</code>, które
        go wyświetla.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli tytuł lub treść jest pusta, nic nie jest zapisywane, a komunikat o błędzie informuje, że obie
        są wymagane.</li><li>Jeśli baza danych odrzuci aktualizację, zamiast komunikatu o powodzeniu wyświetlany jest komunikat o
        błędzie.</li><li>Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie
        istnieje.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Formularz edycji
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł (/article/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.delete',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-secondary">article owner</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Permanently deletes an article, then returns to the list of articles.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">The owner of the article, with the <strong>Redactor</strong> authorization (POST only, otherwise
        <em>405</em>; anyone else gets <em>403 Forbidden</em>). An Editor cannot delete the article of someone else. A visitor who
        is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the
        requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (in the URL): number of the article. A path whose id is not a number does not match the
        route (page not found).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The article is removed from the database, then the browser is redirected to
        <code>/articles</code>.</li><li>No confirmation is asked by the route itself and no safety copy of the database is
        made.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is
        displayed. Deletion cannot be undone.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Display an article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::edit">Edit form (/article/edit/…)</a></li></ul>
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
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-secondary">propriétaire de l’article</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Supprime définitivement un article, puis revient à la liste des articles.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Le propriétaire de l’article, avec l’autorisation <strong>Rédacteur</strong> (POST uniquement, sinon
        <em>405</em> ; tout autre membre reçoit <em>403 Accès interdit</em>). Un éditeur ne peut pas supprimer l’article d’un
        autre. Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne correspond
        pas à la route (page introuvable).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>L’article est supprimé de la base de données, puis le navigateur est redirigé vers
        <code>/articles</code>.</li><li>La route ne demande aucune confirmation et ne fait aucune copie de sécurité de la
        base.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est affiché. La
        suppression est irréversible.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Afficher un article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::edit">Formulaire de modification
        (/article/edit/…)</a></li></ul>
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
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-secondary">właściciel artykułu</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Trwale usuwa artykuł, a następnie wraca do listy artykułów.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Właściciel artykułu z uprawnieniem <strong>Redaktor</strong> (tylko POST, w przeciwnym razie <em>405</em>;
        każdy inny otrzymuje <em>403 Forbidden</em>). Redaktor naczelny nie może usunąć cudzego artykułu. Niezalogowany
        odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną
        stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje do trasy
        (nie znaleziono strony).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Artykuł jest usuwany z bazy danych, a przeglądarka jest przekierowywana do
        <code>/articles</code>.</li><li>Sama trasa nie prosi o potwierdzenie i nie tworzy kopii zapasowej bazy danych.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie istnieje.
        Usunięcia nie można cofnąć.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::edit">Formularz edycji (/article/edit/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.show',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">depends on the article</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Displays an article with its author, its dates, its gallery, its survey and its order, and the actions
        available to the current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <div>The access depends on the article (GET or HEAD only, otherwise <em>405</em>):<ul class="mb-0"><li>the author and the
        Editors can always read it, drafts included;</li><li>a draft is invisible to everybody else;</li><li>a published article
        with no group and not reserved to the members is public;</li><li>otherwise the visitor must be signed in and, if the
        article has a group, belong to it.</li></ul>A visitor who is not signed in is sent to the sign-in page, then brought back
        here. A signed-in member without the right gets <em>403 Forbidden</em>.</div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>id</code> (in the URL): number of the article. A path whose id is not a number does not match
        the route (page not found).</li><li>Query string <code>parent</code> (optional): local path used by the &ldquo;back&rdquo;
        button instead of <code>/articles</code>; <code>parent=false</code> hides the button. External addresses are
        ignored.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The article: title, content, author, creation date, modification date when it differs, a published /
        not published badge and the group.</li><li>The message left by the previous action (saved, error…) is displayed
        once.</li><li>The <strong>owner</strong> gets the buttons: notify subscribers (only when the article is published), manage
        the gallery, add or edit the survey and the order, and edit. Other members see that only the creator can
        edit.</li><li>Members also get the <a href="/routes/help/ArticleController::showArticleChat">messages</a> button with
        their count. The survey and order results are shown according to their visibility rules, and a signed-in member can reply
        to a survey or an order of a published article until its closing date.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is
        displayed.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Edit form
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::showArticleChat">Article messages
        (/article/chat/…)</a></li><li><a href="/routes/help/ArticleController::carousel">Article gallery
        (/article/carousel/…)</a></li><li><a href="/routes/help/ArticleController::fetchEmailsForArticle">Notify subscribers
        (/emails/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">dépend de l’article</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche un article avec son auteur, ses dates, sa galerie, son sondage et sa commande, ainsi que les
        actions disponibles pour l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <div>L’accès dépend de l’article (GET ou HEAD uniquement, sinon <em>405</em>) :<ul class="mb-0"><li>l’auteur et les
        éditeurs peuvent toujours le lire, brouillons compris ;</li><li>un brouillon est invisible pour tous les
        autres ;</li><li>un article publié, sans groupe et non réservé aux membres, est public ;</li><li>sinon le visiteur doit
        être connecté et, si l’article a un groupe, en faire partie.</li></ul>Un visiteur non connecté est envoyé vers la page de
        connexion, puis ramené ici. Un membre connecté sans le droit reçoit <em>403 Accès interdit</em>.</div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>id</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne
        correspond pas à la route (page introuvable).</li><li>Chaîne de requête <code>parent</code> (facultatif) : chemin local
        utilisé par le bouton « retour » à la place de <code>/articles</code> ; <code>parent=false</code> masque le bouton. Les
        adresses externes sont ignorées.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>L’article : titre, contenu, auteur, date de création, date de modification si elle diffère, badge
        publié / non publié et groupe.</li><li>Le message laissé par l’action précédente (enregistré, erreur…) est affiché une
        fois.</li><li>Le <strong>propriétaire</strong> dispose des boutons : prévenir les abonnés (seulement si l’article est
        publié), gérer la galerie, ajouter ou modifier le sondage et la commande, et modifier. Les autres membres voient que seul
        le créateur peut modifier.</li><li>Les membres disposent aussi du bouton
        <a href="/routes/help/ArticleController::showArticleChat">messages</a> avec leur nombre. Les résultats du sondage et de la
        commande sont affichés selon leurs règles de visibilité, et un membre connecté peut répondre à un sondage ou à une
        commande d’un article publié jusqu’à sa date de clôture.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est affiché.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Formulaire de modification
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::showArticleChat">Messages de l’article
        (/article/chat/…)</a></li><li><a href="/routes/help/ArticleController::carousel">Galerie de l’article
        (/article/carousel/…)</a></li><li><a href="/routes/help/ArticleController::fetchEmailsForArticle">Prévenir les abonnés
        (/emails/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">zależy od artykułu</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł z jego autorem, datami, galerią, ankietą i zamówieniem oraz działaniami dostępnymi dla
        bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <div>Dostęp zależy od artykułu (tylko GET lub HEAD, w przeciwnym razie <em>405</em>):<ul class="mb-0"><li>autor i
        redaktorzy naczelni zawsze mogą go czytać, również wersje robocze;</li><li>wersja robocza jest niewidoczna dla wszystkich
        innych;</li><li>opublikowany artykuł bez grupy i niezarezerwowany dla członków jest publiczny;</li><li>w przeciwnym razie
        odwiedzający musi być zalogowany i, jeśli artykuł ma grupę, do niej należeć.</li></ul>Niezalogowany odwiedzający jest
        kierowany na stronę logowania, a potem wraca tutaj. Zalogowany członek bez uprawnień otrzymuje <em>403
        Forbidden</em>.</div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>id</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje do
        trasy (nie znaleziono strony).</li><li>Parametr zapytania <code>parent</code> (opcjonalnie): lokalna ścieżka używana przez
        przycisk „wróć” zamiast <code>/articles</code>; <code>parent=false</code> ukrywa przycisk. Adresy zewnętrzne są
        ignorowane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Artykuł: tytuł, treść, autor, data utworzenia, data modyfikacji, jeśli się różni, plakietka
        opublikowany / nieopublikowany i grupa.</li><li>Komunikat pozostawiony przez poprzednią akcję (zapisano, błąd…) jest
        wyświetlany jeden raz.</li><li><strong>Właściciel</strong> ma przyciski: powiadom subskrybentów (tylko gdy artykuł jest
        opublikowany), zarządzaj galerią, dodaj lub edytuj ankietę i zamówienie oraz edytuj. Inni członkowie widzą, że edytować
        może tylko twórca.</li><li>Członkowie mają też przycisk
        <a href="/routes/help/ArticleController::showArticleChat">wiadomości</a> z ich liczbą. Wyniki ankiety i zamówienia są
        pokazywane zgodnie z regułami widoczności, a zalogowany członek może odpowiedzieć na ankietę lub zamówienie opublikowanego
        artykułu do daty zamknięcia.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie istnieje.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::edit">Formularz edycji
        (/article/edit/…)</a></li><li><a href="/routes/help/ArticleController::showArticleChat">Wiadomości artykułu
        (/article/chat/…)</a></li><li><a href="/routes/help/ArticleController::carousel">Galeria artykułu
        (/article/carousel/…)</a></li><li><a href="/routes/help/ArticleController::fetchEmailsForArticle">Powiadom subskrybentów
        (/emails/article/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.showArticleChat',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">depends on the article</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Discussion of an article: the messages written by the members about it.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">The same rules as for reading the article (GET or HEAD only), and the visitor must also be signed in: a
        visitor who is not signed in is sent to the sign-in page even if the article is public, then brought back here.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (in the URL): number of the article. A path whose id is not a number does not match the
        route (page not found).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The messages of the article, with their author, and a field to write a new message, with an optional
        image. A member can edit or delete a message from the window that opens on it.</li><li>Messages are sent without reloading
        the page. The &ldquo;back&rdquo; button returns to the article.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is
        displayed.</li><li>When there is no message yet, a text says so.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Display an article (/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">dépend de l’article</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Discussion d’un article : les messages écrits par les membres à son sujet.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les mêmes règles que pour lire l’article (GET ou HEAD uniquement), et le visiteur doit en plus être
        connecté : un visiteur non connecté est envoyé vers la page de connexion même si l’article est public, puis ramené
        ici.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne correspond
        pas à la route (page introuvable).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Les messages de l’article, avec leur auteur, et un champ pour écrire un nouveau message, avec une
        image facultative. Un membre peut modifier ou supprimer un message depuis la fenêtre qui s’ouvre dessus.</li><li>Les
        messages sont envoyés sans recharger la page. Le bouton « retour » ramène à l’article.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est
        affiché.</li><li>Lorsqu’il n’y a pas encore de message, un texte l’indique.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Afficher un article (/article/…)</a></li></ul>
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
        <span class="badge bg-secondary">zależy od artykułu</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Dyskusja o artykule: wiadomości napisane na jego temat przez członków.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Te same zasady co przy czytaniu artykułu (tylko GET lub HEAD), a odwiedzający musi dodatkowo być
        zalogowany: niezalogowany odwiedzający jest kierowany na stronę logowania, nawet jeśli artykuł jest publiczny, a potem
        wraca tutaj.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje do trasy
        (nie znaleziono strony).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Wiadomości artykułu wraz z autorami oraz pole do napisania nowej wiadomości z opcjonalną grafiką.
        Członek może edytować lub usunąć wiadomość w oknie, które się na niej otwiera.</li><li>Wiadomości są wysyłane bez
        przeładowania strony. Przycisk „wróć” wraca do artykułu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie
        istnieje.</li><li>Gdy nie ma jeszcze wiadomości, informuje o tym odpowiedni tekst.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł (/article/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.carousel',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">article owner</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Management page of the image gallery (carousel) of an article.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">The <strong>owner</strong> of the article. Anyone else, including a visitor who is not signed in, gets
        <em>403 Forbidden</em> (GET only, otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (in the URL): number of the article. A path whose id is not a number does not match the
        route (page not found).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A form to add an image: the full address of the image (for example the one copied from the media
        manager) and an alternative text, both required.</li><li>The gallery shows each image with a delete button (after a
        confirmation) and the number of images. Adding and deleting are done without reloading the page, through the carousel
        API.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is
        displayed.</li><li>An empty gallery shows a message that invites to add a first image.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Display an article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::edit">Edit form (/article/edit/…)</a></li></ul>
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
        <span class="badge bg-secondary">propriétaire de l’article</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page de gestion de la galerie d’images (carrousel) d’un article.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Le <strong>propriétaire</strong> de l’article. Tout autre utilisateur, y compris un visiteur non connecté,
        reçoit <em>403 Accès interdit</em> (GET uniquement, sinon <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne correspond
        pas à la route (page introuvable).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un formulaire pour ajouter une image : l’adresse complète de l’image (par exemple celle copiée depuis
        le gestionnaire de médias) et un texte alternatif, tous deux obligatoires.</li><li>La galerie affiche chaque image avec un
        bouton de suppression (après confirmation) et le nombre d’images. L’ajout et la suppression se font sans recharger la
        page, via l’API du carrousel.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est
        affiché.</li><li>Une galerie vide affiche un message qui invite à ajouter une première image.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Afficher un article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::edit">Formulaire de modification
        (/article/edit/…)</a></li></ul>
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
        <span class="badge bg-secondary">właściciel artykułu</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Strona zarządzania galerią obrazów (karuzelą) artykułu.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0"><strong>Właściciel</strong> artykułu. Każdy inny użytkownik, również niezalogowany odwiedzający, otrzymuje
        <em>403 Forbidden</em> (tylko GET, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje do trasy
        (nie znaleziono strony).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Formularz dodawania obrazu: pełny adres obrazu (na przykład skopiowany z menedżera mediów) i tekst
        alternatywny, oba wymagane.</li><li>Galeria pokazuje każdy obraz z przyciskiem usuwania (po potwierdzeniu) i liczbę
        obrazów. Dodawanie i usuwanie odbywa się bez przeładowania strony, przez API karuzeli.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie
        istnieje.</li><li>Pusta galeria wyświetla komunikat zachęcający do dodania pierwszego obrazu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::edit">Formularz edycji (/article/edit/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.changeOwner',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML fragment</span>
        <span class="badge bg-secondary">Editor (isEditor)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Transfers an article to another redactor. GET gives the form, POST applies the change.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Editor</strong> authorization. Anyone else gets <em>403 Forbidden</em>; this
        check comes before the one on the HTTP method (GET and POST only, otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>id</code> (in the URL): number of the article. A path whose id is not a number does not match
        the route (page not found).</li><li>POST form field <code>newOwnerId</code>: number of the new owner, chosen among the
        redactors (required).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li><strong>GET</strong>: a form fragment, not a whole page, displayed in a window of the list of
        articles. It shows the title, the current owner, the list of redactors, and the Cancel and Save
        buttons.</li><li><strong>POST</strong>: the owner is changed and a safety copy of the database is stored in the
        <code>backup</code> folder; a success or error message is kept, then the browser is redirected to
        <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is
        displayed. This is checked before the method.</li><li>If no new owner is given, an error message says that an owner is
        required and the browser is redirected to <code>/articles</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Display an article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::publish">Publish an article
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
        <span class="badge bg-info text-dark">Fragment HTML</span>
        <span class="badge bg-secondary">Éditeur (isEditor)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Transfère un article à un autre rédacteur. GET donne le formulaire, POST applique le changement.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Éditeur</strong>. Tout autre utilisateur reçoit <em>403
        Accès interdit</em> ; ce contrôle passe avant celui de la méthode HTTP (GET et POST uniquement, sinon <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>id</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne
        correspond pas à la route (page introuvable).</li><li>Champ de formulaire POST <code>newOwnerId</code> : numéro du nouveau
        propriétaire, choisi parmi les rédacteurs (obligatoire).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li><strong>GET</strong> : un fragment de formulaire, pas une page entière, affiché dans une fenêtre de
        la liste des articles. Il montre le titre, le propriétaire actuel, la liste des rédacteurs, et les boutons Annuler et
        Enregistrer.</li><li><strong>POST</strong> : le propriétaire est changé et une copie de sécurité de la base est conservée
        dans le dossier <code>backup</code> ; un message de succès ou d’erreur est mémorisé, puis le navigateur est redirigé vers
        <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est affiché.
        Cela est vérifié avant la méthode.</li><li>Si aucun nouveau propriétaire n’est fourni, un message d’erreur indique qu’un
        propriétaire est obligatoire et le navigateur est redirigé vers <code>/articles</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Afficher un article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::publish">Publier un article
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
        <span class="badge bg-info text-dark">Fragment HTML</span>
        <span class="badge bg-secondary">Redaktor naczelny (isEditor)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Przekazuje artykuł innemu redaktorowi. GET zwraca formularz, POST wprowadza zmianę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor naczelny</strong>. Każdy inny otrzymuje <em>403 Forbidden</em>;
        ta kontrola poprzedza sprawdzenie metody HTTP (tylko GET i POST, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>id</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje do
        trasy (nie znaleziono strony).</li><li>Pole formularza POST <code>newOwnerId</code>: numer nowego właściciela wybranego
        spośród redaktorów (wymagane).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li><strong>GET</strong>: fragment formularza, a nie cała strona, wyświetlany w oknie listy artykułów.
        Pokazuje tytuł, obecnego właściciela, listę redaktorów oraz przyciski Anuluj i Zapisz.</li><li><strong>POST</strong>:
        właściciel jest zmieniany, a kopia zapasowa bazy danych jest przechowywana w folderze <code>backup</code>; komunikat o
        powodzeniu lub błędzie jest zapamiętywany, a przeglądarka jest przekierowywana do
        <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie istnieje.
        Jest to sprawdzane przed metodą.</li><li>Jeśli nie podano nowego właściciela, komunikat o błędzie informuje, że właściciel
        jest wymagany, a przeglądarka jest przekierowywana do <code>/articles</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::publish">Opublikuj artykuł
        (/publish/article/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.publish',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML fragment</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-secondary">owner or Editor</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Publishes or unpublishes an article, and can feature it on the home page for a while. GET gives the form,
        POST applies it.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization who are the <strong>owner</strong> of the
        article, or who also have the <strong>Editor</strong> authorization. Anyone else gets <em>403 Forbidden</em>. The method
        is checked last (GET and POST only, otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>id</code> (in the URL): number of the article. A path whose id is not a number does not match
        the route (page not found).</li><li>POST form field <code>published</code>: <code>1</code> to publish, absent to
        unpublish.</li><li><code>isSpotlightActive</code>: <code>1</code> to feature the article; <code>spotlightedUntil</code>:
        end date of the spotlight (optional).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li><strong>GET</strong>: a form fragment displayed in a window of the list of articles: title, author, a
        publish switch, the &ldquo;Feature this article&rdquo; option with its end date, and the Cancel and Save
        buttons.</li><li><strong>POST</strong>: publishing records the signed-in member as the publisher (an Editor who publishes
        the article of someone else is the publisher); unpublishing clears it. A safety copy of the database is then stored in the
        <code>backup</code> folder, a message is kept and the browser is redirected to <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is
        displayed.</li><li>When the spotlight is requested without an end date, it lasts one week from now.</li><li>Leaving the
        spotlight option unchecked does not remove a spotlight that already exists.</li><li>Publishing does not send any e-mail:
        use the notification of subscribers for that.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Display an article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::changeOwner">Change the owner
        (/article/change-owner/…)</a></li><li><a href="/routes/help/ArticleController::fetchEmailsForArticle">Notify subscribers
        (/emails/article/…)</a></li></ul>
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
        <span class="badge bg-info text-dark">Fragment HTML</span>
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-secondary">propriétaire ou éditeur</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Publie ou dépublie un article, et peut le mettre à la une pendant un certain temps. GET donne le
        formulaire, POST l’applique.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> qui sont le
        <strong>propriétaire</strong> de l’article, ou qui ont aussi l’autorisation <strong>Éditeur</strong>. Tout autre
        utilisateur reçoit <em>403 Accès interdit</em>. La méthode est vérifiée en dernier (GET et POST uniquement, sinon
        <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>id</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne
        correspond pas à la route (page introuvable).</li><li>Champ de formulaire POST <code>published</code> : <code>1</code>
        pour publier, absent pour dépublier.</li><li><code>isSpotlightActive</code> : <code>1</code> pour mettre l’article à la
        une ; <code>spotlightedUntil</code> : date de fin de la mise à la une (facultatif).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li><strong>GET</strong> : un fragment de formulaire affiché dans une fenêtre de la liste des articles :
        titre, auteur, interrupteur de publication, option « Mettre à la une » avec sa date de fin, et boutons Annuler et
        Enregistrer.</li><li><strong>POST</strong> : publier enregistre le membre connecté comme éditeur de la publication (c’est
        donc l’éditeur, et non l’auteur, qui est enregistré lorsqu’il publie l’article d’un autre) ; dépublier l’efface. Une copie
        de sécurité de la base est ensuite conservée dans le dossier <code>backup</code>, un message est mémorisé et le navigateur
        est redirigé vers <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est
        affiché.</li><li>Lorsque la mise à la une est demandée sans date de fin, elle dure une semaine à partir de
        maintenant.</li><li>Laisser l’option de mise à la une décochée ne retire pas une mise à la une déjà
        existante.</li><li>Publier n’envoie aucun courriel : utilisez pour cela la notification des abonnés.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Afficher un article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::changeOwner">Changer le propriétaire
        (/article/change-owner/…)</a></li><li><a href="/routes/help/ArticleController::fetchEmailsForArticle">Prévenir les abonnés
        (/emails/article/…)</a></li></ul>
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
        <span class="badge bg-info text-dark">Fragment HTML</span>
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-secondary">właściciel lub redaktor naczelny</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Publikuje lub cofa publikację artykułu i może go na pewien czas wyróżnić. GET zwraca formularz, POST go
        stosuje.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong>, którzy są <strong>właścicielem</strong> artykułu albo
        mają też uprawnienie <strong>Redaktor naczelny</strong>. Każdy inny otrzymuje <em>403 Forbidden</em>. Metoda jest
        sprawdzana na końcu (tylko GET i POST, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>id</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje do
        trasy (nie znaleziono strony).</li><li>Pole formularza POST <code>published</code>: <code>1</code> aby opublikować, brak
        aby cofnąć publikację.</li><li><code>isSpotlightActive</code>: <code>1</code> aby wyróżnić artykuł;
        <code>spotlightedUntil</code>: data zakończenia wyróżnienia (opcjonalnie).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li><strong>GET</strong>: fragment formularza wyświetlany w oknie listy artykułów: tytuł, autor,
        przełącznik publikacji, opcja „Wyróżnij ten artykuł” z datą końcową oraz przyciski Anuluj i
        Zapisz.</li><li><strong>POST</strong>: publikacja zapisuje zalogowanego członka jako publikującego (redaktor naczelny
        publikujący cudzy artykuł jest publikującym); cofnięcie publikacji czyści tę informację. Następnie kopia zapasowa bazy
        danych jest przechowywana w folderze <code>backup</code>, komunikat jest zapamiętywany, a przeglądarka jest
        przekierowywana do <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie
        istnieje.</li><li>Gdy wyróżnienie jest żądane bez daty końcowej, trwa tydzień od teraz.</li><li>Pozostawienie opcji
        wyróżnienia odznaczonej nie usuwa istniejącego wyróżnienia.</li><li>Publikacja nie wysyła żadnych e-maili: do tego służy
        powiadomienie subskrybentów.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::changeOwner">Zmień właściciela
        (/article/change-owner/…)</a></li><li><a href="/routes/help/ArticleController::fetchEmailsForArticle">Powiadom
        subskrybentów (/emails/article/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleController.fetchEmailsForArticle',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Sends an e-mail to the members who want to be alerted about a new article, then returns to the article
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (GET only, otherwise <em>405</em>; otherwise
        <em>403 Forbidden</em>). The route does not check that the member owns the article, but the article page only offers the
        button to its creator, once the article is published. A visitor who is not signed in but has a valid &ldquo;remember
        me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>idArticle</code> (in the URL): number of the article. A path whose id is not a number does not match
        the route (page not found).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>Recipients: the active members of the group of the article, or all the active members when it has no
        group, who have enabled the alert for new articles in their preferences (possibly only for articles with a survey or an
        order).</li><li>One e-mail is sent from the address of the creator of the article to this same address, with the
        recipients in copy. It contains the link of the article and the link of the preferences page to unsubscribe.</li><li>A
        notification message is recorded for each recipient, whether or not the e-mail is finally sent.</li><li>A message tells
        whether the e-mail was sent, with the number of recipients, then the browser is redirected to
        <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist, the error message &ldquo;Article &lt;id&gt; does not exist&rdquo; is
        displayed.</li><li>If the creator of the article is unknown, an error message is displayed and nothing is sent.</li><li>If
        the sending fails (mail server error or quota reached), an error message is shown.</li><li>This route sends e-mails
        although it is a GET: reloading the page sends the alert again.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Display an article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::publish">Publish an article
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
        <span class="badge bg-info text-dark">redirection</span>
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Envoie un courriel aux membres qui souhaitent être prévenus d’un nouvel article, puis revient à la page de
        l’article.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong> (GET uniquement, sinon <em>405</em> ;
        sinon <em>403 Accès interdit</em>). La route ne vérifie pas que le membre est propriétaire de l’article, mais la page de
        l’article ne propose le bouton qu’à son créateur, une fois l’article publié. Un visiteur non connecté mais disposant d’un
        cookie « se souvenir de moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>idArticle</code> (dans l’URL) : numéro de l’article. Un chemin dont l’id n’est pas un nombre ne
        correspond pas à la route (page introuvable).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Destinataires : les membres actifs du groupe de l’article, ou tous les membres actifs s’il n’a pas de
        groupe, qui ont activé l’alerte de nouvel article dans leurs préférences (éventuellement seulement pour les articles avec
        sondage ou commande).</li><li>Un seul courriel est envoyé depuis l’adresse du créateur de l’article vers cette même
        adresse, avec les destinataires en copie. Il contient le lien de l’article et celui de la page des préférences pour se
        désabonner.</li><li>Un message de notification est enregistré pour chaque destinataire, que le courriel soit finalement
        envoyé ou non.</li><li>Un message indique si le courriel a été envoyé, avec le nombre de destinataires, puis le navigateur
        est redirigé vers <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas, le message d’erreur « L’article &lt;id&gt; n’existe pas » est
        affiché.</li><li>Si le créateur de l’article est inconnu, un message d’erreur est affiché et rien n’est envoyé.</li><li>Si
        l’envoi échoue (erreur du serveur de messagerie ou quota atteint), un message d’erreur est affiché.</li><li>Cette route
        envoie des courriels alors que c’est un GET : recharger la page renvoie l’alerte.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Afficher un article
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::publish">Publier un article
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
        <span class="badge bg-info text-dark">przekierowanie</span>
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wysyła e-mail do członków, którzy chcą być powiadamiani o nowym artykule, a następnie wraca do strony
        artykułu.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong> (tylko GET, w przeciwnym razie <em>405</em>; w
        przeciwnym razie <em>403 Forbidden</em>). Trasa nie sprawdza, czy członek jest właścicielem artykułu, ale strona artykułu
        oferuje przycisk tylko jego twórcy, po opublikowaniu artykułu. Niezalogowany odwiedzający z ważnym plikiem cookie
        „zapamiętaj mnie” jest logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>idArticle</code> (w adresie URL): numer artykułu. Ścieżka, w której id nie jest liczbą, nie pasuje
        do trasy (nie znaleziono strony).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Odbiorcy: aktywni członkowie grupy artykułu albo wszyscy aktywni członkowie, jeśli nie ma grupy,
        którzy włączyli alert o nowym artykule w preferencjach (ewentualnie tylko dla artykułów z ankietą lub
        zamówieniem).</li><li>Wysyłany jest jeden e-mail z adresu twórcy artykułu na ten sam adres, z odbiorcami w kopii. Zawiera
        link do artykułu i link do strony preferencji umożliwiający wypisanie się.</li><li>Dla każdego odbiorcy zapisywana jest
        wiadomość powiadomienia, niezależnie od tego, czy e-mail zostanie ostatecznie wysłany.</li><li>Komunikat informuje, czy
        e-mail został wysłany, wraz z liczbą odbiorców, a następnie przeglądarka jest przekierowywana do
        <code>/article/&lt;id&gt;</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje, wyświetlany jest komunikat o błędzie: artykuł &lt;id&gt; nie
        istnieje.</li><li>Jeśli twórca artykułu jest nieznany, wyświetlany jest komunikat o błędzie i nic nie jest
        wysyłane.</li><li>Jeśli wysyłka się nie powiedzie (błąd serwera poczty lub przekroczony limit), wyświetlany jest komunikat
        o błędzie.</li><li>Ta trasa wysyła e-maile, choć jest to GET: przeładowanie strony wysyła alert ponownie.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleController::show">Wyświetl artykuł
        (/article/…)</a></li><li><a href="/routes/help/ArticleController::publish">Opublikuj artykuł
        (/publish/article/…)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 121;
    }
}
