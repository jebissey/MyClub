<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V149ToV150Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Route help of DesignerController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.DesignerController.homeDesigner',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Designer (isDesigner)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Home page of the Designer space: the list of the design tools the signed-in member may use.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with a <strong>Designer</strong> authorization (<code>isDesigner</code>). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A menu of the tools, each one shown only when the member holds the authorization noted below:<ul class="mb-0
        mt-2"><li><em>Event types and their attributes</em> (<code>/eventTypes</code>): <code>EventDesigner</code></li><li><em>Needs
        associated with events</em> (<code>/needs</code>): <code>EventDesigner</code></li><li><em>Exercise</em> (<code>/exercises</code>):
        <code>ExerciseDesigner</code></li><li><em>Customization</em> (<code>/settings</code>):
        <code>HomeDesigner</code></li><li><em>Designs</em> (<code>/designs</code>): <code>HomeDesigner</code></li><li><em>Kanban board</em>
        (<code>/kanban</code>): <code>KanbanDesigner</code></li><li><em>Navigation menus</em> (<code>/menu</code>):
        <code>MenuDesigner</code></li><li><em>Loan</em> (<code>/loan</code>): <code>LoanDesigner</code></li><li><em>Quizzes</em>
        (<code>/quiz</code>): <code>QuizManager</code></li><li><em>Translations</em> (<code>/translator</code>):
        <code>Translator</code></li><li><em>Routes</em> (<code>/routes</code>): everybody</li></ul></li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>A member who is a Designer but holds none of these authorizations sees an empty menu, and a visitor without any
        designer authorization gets <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::help">GET /designer/help</a></li><li><a
        href="/routes/help/DesignerController::showRoutes">GET /routes</a></li><li><a href="/routes/help/DesignController::index">Home page
        designs (/designs)</a></li></ul>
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
        <span class="badge bg-secondary">Designer (isDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page d’accueil de l’espace Designer : la liste des outils de conception que le membre connecté peut utiliser.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant d’une autorisation <strong>Designer</strong> (<code>isDesigner</code>). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un menu des outils, chacun n’étant affiché que si le membre détient l’autorisation indiquée ci-dessous :<ul
        class="mb-0 mt-2"><li><em>Les types d''événements et leurs attributs</em> (<code>/eventTypes</code>):
        <code>EventDesigner</code></li><li><em>Les besoins associés aux événements</em> (<code>/needs</code>):
        <code>EventDesigner</code></li><li><em>Exercice</em> (<code>/exercises</code>):
        <code>ExerciseDesigner</code></li><li><em>Personnalisation</em> (<code>/settings</code>): <code>HomeDesigner</code></li><li><em>Les
        designs</em> (<code>/designs</code>): <code>HomeDesigner</code></li><li><em>Kanban</em> (<code>/kanban</code>):
        <code>KanbanDesigner</code></li><li><em>Les menus de navigation</em> (<code>/menu</code>):
        <code>MenuDesigner</code></li><li><em>Prêt</em> (<code>/loan</code>): <code>LoanDesigner</code></li><li><em>Quiz</em>
        (<code>/quiz</code>): <code>QuizManager</code></li><li><em>Les traductions</em> (<code>/translator</code>):
        <code>Translator</code></li><li><em>Les routes</em> (<code>/routes</code>): tout le monde</li></ul></li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un membre Designer qui ne détient aucune de ces autorisations voit un menu vide, et un visiteur sans
        autorisation de designer reçoit <em>403 Accès interdit</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::help">GET /designer/help</a></li><li><a
        href="/routes/help/DesignerController::showRoutes">GET /routes</a></li><li><a href="/routes/help/DesignController::index">Designs
        de la page d’accueil (/designs)</a></li></ul>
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
        <span class="badge bg-secondary">Designer (isDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Strona główna przestrzeni Designer: lista narzędzi projektowych, z których może korzystać zalogowany członek.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Designer</strong> (<code>isDesigner</code>). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Menu narzędzi, z których każde jest wyświetlane tylko wtedy, gdy członek ma wskazane niżej uprawnienie:<ul
        class="mb-0 mt-2"><li><em>Typy wydarzeń i ich atrybuty</em> (<code>/eventTypes</code>):
        <code>EventDesigner</code></li><li><em>Wymagania związane z wydarzeniami</em> (<code>/needs</code>):
        <code>EventDesigner</code></li><li><em>Ćwiczenie</em> (<code>/exercises</code>):
        <code>ExerciseDesigner</code></li><li><em>Personalizacja</em> (<code>/settings</code>):
        <code>HomeDesigner</code></li><li><em>Projekty</em> (<code>/designs</code>): <code>HomeDesigner</code></li><li><em>Tablica
        Kanban</em> (<code>/kanban</code>): <code>KanbanDesigner</code></li><li><em>Menu nawigacyjne</em> (<code>/menu</code>):
        <code>MenuDesigner</code></li><li><em>Pożyczka</em> (<code>/loan</code>): <code>LoanDesigner</code></li><li><em>Quizy</em>
        (<code>/quiz</code>): <code>QuizManager</code></li><li><em>Tłumaczenia</em> (<code>/translator</code>):
        <code>Translator</code></li><li><em>Trasy</em> (<code>/routes</code>): wszyscy</li></ul></li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Członek Designer, który nie ma żadnego z tych uprawnień, widzi puste menu, a odwiedzający bez uprawnień
        designera otrzymuje <em>403 Brak dostępu</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::help">GET /designer/help</a></li><li><a
        href="/routes/help/DesignerController::showRoutes">GET /routes</a></li><li><a href="/routes/help/DesignController::index">Projekty
        strony głównej (/designs)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DesignerController.help',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Designer (isDesigner)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the help article of the Designer space.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with a <strong>Designer</strong> authorization (<code>isDesigner</code>). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An information page with the text of the translation <code>Help_Designer</code>, which presents each tool of the
        Designer space, and a back button that returns to the previous page. Nothing is written.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist in the current language, the message “Help article not found” is shown instead.
        The same article is also served by <code>/designs/help</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::homeDesigner">GET /designer</a></li><li><a
        href="/routes/help/DesignController::help">GET /designs/help</a></li></ul>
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
        <span class="badge bg-secondary">Designer (isDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide de l’espace Designer.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant d’une autorisation <strong>Designer</strong> (<code>isDesigner</code>). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page d’information avec le texte de la traduction <code>Help_Designer</code>, qui présente chaque outil de
        l’espace Designer, et un bouton de retour vers la page précédente. Rien n’est écrit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à la
        place. Le même article est aussi servi par <code>/designs/help</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::homeDesigner">GET /designer</a></li><li><a
        href="/routes/help/DesignController::help">GET /designs/help</a></li></ul>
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
        <span class="badge bg-secondary">Designer (isDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy przestrzeni Designer.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Designer</strong> (<code>isDesigner</code>). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona informacyjna z tekstem tłumaczenia <code>Help_Designer</code>, które przedstawia każde narzędzie
        przestrzeni Designer, i przyciskiem powrotu do poprzedniej strony. Nic nie jest zapisywane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje w bieżącym języku, zamiast niego wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”. Ten sam artykuł jest też wyświetlany pod <code>/designs/help</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::homeDesigner">GET /designer</a></li><li><a
        href="/routes/help/DesignController::help">GET /designs/help</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DesignerController.showRoutes',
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
      <p class="mb-0">Lists every route (URL) of the application, with the module and the function that handle it, and gives access to the
        help of each route.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: the route checks no authorization, only the method (GET only,
        otherwise <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Query string: <code>tablePage</code> (page number) and the four filters <code>method</code>, <code>uri</code>,
        <code>module</code> and <code>function</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A table of the routes declared in <code>app/config/routes</code>, sorted by URI then method, ten per page. A
        route that accepts several methods shows them separated by a bar; the module is the one of the controller (API routes are grouped
        under <em>Api</em>); the function is written <code>Controller::function</code>.</li><li>Each filter keeps the rows whose value
        <em>contains</em> the text typed, whatever the case. The eye button of a row opens <code>/routes/help/@function</code>, the help of
        that route.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Routes that share the same function (for example a page reachable by GET and by POST) appear on several rows
        that open the same help.</li><li>A route whose controller is neither in a module nor in the API has an empty module. When nothing
        matches, the table is empty.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::routesHelp">GET /routes/help</a></li><li><a
        href="/routes/help/DesignerController::showRouteHelp">GET /routes/help/@function</a></li></ul>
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
      <p class="mb-0">Liste toutes les routes (URL) de l’application, avec le module et la fonction qui les traitent, et donne accès à
        l’aide de chaque route.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : la route ne vérifie aucune autorisation, seulement la méthode
        (GET uniquement, sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Chaîne de requête : <code>tablePage</code> (numéro de page) et les quatre filtres <code>method</code>,
        <code>uri</code>, <code>module</code> et <code>function</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un tableau des routes déclarées dans <code>app/config/routes</code>, triées par URI puis par méthode, dix par
        page. Une route qui accepte plusieurs méthodes les affiche séparées par une barre ; le module est celui du contrôleur (les routes
        d’API sont regroupées sous <em>Api</em>) ; la fonction s’écrit <code>Contrôleur::fonction</code>.</li><li>Chaque filtre garde les
        lignes dont la valeur <em>contient</em> le texte saisi, sans tenir compte de la casse. Le bouton en forme d’œil d’une ligne ouvre
        <code>/routes/help/@function</code>, l’aide de cette route.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Les routes qui partagent la même fonction (par exemple une page accessible en GET et en POST) apparaissent sur
        plusieurs lignes qui ouvrent la même aide.</li><li>Une route dont le contrôleur n’est ni dans un module ni dans l’API a un module
        vide. Quand rien ne correspond, le tableau est vide.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::routesHelp">GET /routes/help</a></li><li><a
        href="/routes/help/DesignerController::showRouteHelp">GET /routes/help/@function</a></li></ul>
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
      <p class="mb-0">Wyświetla wszystkie trasy (adresy URL) aplikacji wraz z modułem i funkcją, które je obsługują, oraz daje dostęp do
        pomocy każdej trasy.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: trasa nie sprawdza żadnych uprawnień, tylko metodę (tylko GET, w
        przeciwnym razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Ciąg zapytania: <code>tablePage</code> (numer strony) i cztery filtry <code>method</code>, <code>uri</code>,
        <code>module</code> i <code>function</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Tabela tras zadeklarowanych w <code>app/config/routes</code>, posortowana według adresu URI, a potem metody, po
        dziesięć na stronę. Trasa przyjmująca kilka metod pokazuje je oddzielone kreską; moduł to moduł kontrolera (trasy API są zgrupowane
        pod <em>Api</em>); funkcja jest zapisana jako <code>Kontroler::funkcja</code>.</li><li>Każdy filtr zachowuje wiersze, których
        wartość <em>zawiera</em> wpisany tekst, bez względu na wielkość liter. Przycisk w kształcie oka w wierszu otwiera
        <code>/routes/help/@function</code>, czyli pomoc tej trasy.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Trasy współdzielące tę samą funkcję (na przykład strona dostępna przez GET i POST) pojawiają się w kilku
        wierszach, które otwierają tę samą pomoc.</li><li>Trasa, której kontroler nie należy ani do modułu, ani do API, ma pusty moduł. Gdy
        nic nie pasuje, tabela jest pusta.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::routesHelp">GET /routes/help</a></li><li><a
        href="/routes/help/DesignerController::showRouteHelp">GET /routes/help/@function</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DesignerController.routesHelp',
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
      <p class="mb-0">Shows the contextual help article of the routes list.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: the route checks no authorization, only the method (GET only,
        otherwise <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An information page with the text of the translation <code>Help_/routes</code> (what the columns mean, how to
        filter, how to reach the help of a route) and a back button that returns to the previous page. Nothing is written.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist in the current language, the message “Help article not found” is shown
        instead.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::showRoutes">GET /routes</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la liste des routes.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : la route ne vérifie aucune autorisation, seulement la méthode
        (GET uniquement, sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page d’information avec le texte de la traduction <code>Help_/routes</code> (sens des colonnes, façon de
        filtrer, accès à l’aide d’une route) et un bouton de retour vers la page précédente. Rien n’est écrit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à la
        place.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::showRoutes">GET /routes</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej listy tras.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: trasa nie sprawdza żadnych uprawnień, tylko metodę (tylko GET, w
        przeciwnym razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona informacyjna z tekstem tłumaczenia <code>Help_/routes</code> (znaczenie kolumn, sposób filtrowania,
        dostęp do pomocy trasy) i przyciskiem powrotu do poprzedniej strony. Nic nie jest zapisywane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje w bieżącym języku, zamiast niego wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::showRoutes">GET /routes</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DesignerController.showRouteHelp',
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
      <p class="mb-0">Shows the help of one route of the application.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: the route checks no authorization, only the method (GET only,
        otherwise <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@function</code> in the URL: the function of the route, written <code>Controller::function</code> (for
        example <code>BackupController::download</code>); the form <code>Controller.function</code> is accepted too.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An information page with the text of the translation <code>designer.routes.help.Controller.function</code> in
        the current language, and a back button that returns to the previous page. Nothing is written.</li><li>The article of each route
        follows the uniform template: description, who can use it, parameters, result and behavior, special cases and errors, see
        also.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The function is not checked against the declared routes: an unknown name, or a route without an article in the
        current language, shows the message “Help article not found” instead of a 404 error.</li><li>The tests make sure that every
        declared route has an article.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::showRoutes">GET /routes</a></li></ul>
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
      <p class="mb-0">Affiche l’aide d’une route de l’application.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : la route ne vérifie aucune autorisation, seulement la méthode
        (GET uniquement, sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@function</code> dans l’URL : la fonction de la route, écrite <code>Contrôleur::fonction</code> (par
        exemple <code>BackupController::download</code>) ; la forme <code>Contrôleur.fonction</code> est acceptée aussi.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page d’information avec le texte de la traduction <code>designer.routes.help.Contrôleur.fonction</code> dans
        la langue courante, et un bouton de retour vers la page précédente. Rien n’est écrit.</li><li>L’article de chaque route suit le
        gabarit uniforme : description, qui peut l’utiliser, paramètres, résultat et comportement, cas particuliers et erreurs, voir
        aussi.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>La fonction n’est pas comparée aux routes déclarées : un nom inconnu, ou une route sans article dans la langue
        courante, affiche le message « Article d’aide introuvable » au lieu d’une erreur 404.</li><li>Les tests vérifient que chaque route
        déclarée possède un article.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::showRoutes">GET /routes</a></li></ul>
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
      <p class="mb-0">Wyświetla pomoc jednej trasy aplikacji.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: trasa nie sprawdza żadnych uprawnień, tylko metodę (tylko GET, w
        przeciwnym razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@function</code> w adresie URL: funkcja trasy zapisana jako <code>Kontroler::funkcja</code> (na przykład
        <code>BackupController::download</code>); forma <code>Kontroler.funkcja</code> też jest akceptowana.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona informacyjna z tekstem tłumaczenia <code>designer.routes.help.Kontroler.funkcja</code> w bieżącym języku
        i przyciskiem powrotu do poprzedniej strony. Nic nie jest zapisywane.</li><li>Artykuł każdej trasy ma jednolity szablon: opis, kto
        może z tego korzystać, parametry, wynik i działanie, przypadki szczególne i błędy, zobacz też.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Funkcja nie jest porównywana z zadeklarowanymi trasami: nieznana nazwa lub trasa bez artykułu w bieżącym języku
        wyświetla komunikat „Nie znaleziono artykułu pomocy” zamiast błędu 404.</li><li>Testy sprawdzają, czy każda zadeklarowana trasa ma
        artykuł.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignerController::showRoutes">GET /routes</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 150;
    }
}
