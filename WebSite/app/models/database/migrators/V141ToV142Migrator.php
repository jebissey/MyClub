<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V141ToV142Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Route help of DesignController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.DesignController.index',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Lists the home page design proposals with their status and votes, and lets the members who can vote cast their
        vote.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>HomeDesigner</strong> authorization (granted through a group). The HTTP method is checked
        first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor
        who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A table of every proposal: <em>Creator</em> (first name, last name and nickname), <em>Design name</em> (the
        detail appears in a tooltip), <em>NavBar</em>, <em>Status</em> (⏳ under review, ✅ approved, ❌ rejected), <em>Votes</em> and the
        audience, with a ✅ under <em>Everyone</em>, <em>Members</em> or the group concerned.</li><li>The votes read “for / (for + against)
        (+neutral)”, for example <code>3 / 4 (+1)</code>; a design without any vote shows <code>0/0</code>. Only the active groups get a
        column.</li><li>The <em>Add a design</em> button opens the creation form. Clicking a row opens a window to vote 👍, 👎 or 🤔
        (neutral), with the previous vote preselected; the vote is sent to <code>/api/design/vote</code>, then the page reloads.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The page is open to every HomeDesigner, but the vote route requires the Redactor authorization: a HomeDesigner
        who is not a Redactor sees the proposals and gets an error message when voting.</li><li>A visitor without the authorization gets
        <em>403 Forbidden</em>. The status of a proposal cannot be changed from this page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li><li><a
        href="/routes/help/ArticleApi::designVote">POST /api/design/vote</a></li><li><a href="/routes/help/DesignController::help">GET
        /designs/help</a></li></ul>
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
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Liste les propositions de design de la page d’accueil avec leur statut et leurs votes, et permet aux membres qui
        peuvent voter de donner leur vote.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>HomeDesigner</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un tableau de toutes les propositions : <em>Créateur</em> (prénom, nom et pseudo), <em>Nom du design</em> (le
        détail apparaît dans une infobulle), <em>NavBar</em>, <em>Statut</em> (⏳ à l’étude, ✅ approuvé, ❌ rejeté), <em>Votes</em> et
        l’audience, avec un ✅ sous <em>Tout le monde</em>, <em>Membres</em> ou le groupe concerné.</li><li>Les votes se lisent « pour /
        (pour + contre) (+neutres) », par exemple <code>3 / 4 (+1)</code> ; un design sans vote affiche <code>0/0</code>. Seuls les groupes
        actifs ont une colonne.</li><li>Le bouton <em>Ajouter un design</em> ouvre le formulaire de création. Cliquer sur une ligne ouvre
        une fenêtre pour voter 👍, 👎 ou 🤔 (neutre), avec le vote précédent présélectionné ; le vote est envoyé à
        <code>/api/design/vote</code>, puis la page est rechargée.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>La page est ouverte à tout HomeDesigner, mais la route de vote exige l’autorisation Rédacteur : un HomeDesigner
        qui n’est pas rédacteur voit les propositions et reçoit un message d’erreur en votant.</li><li>Un visiteur sans l’autorisation
        reçoit <em>403 Accès interdit</em>. Le statut d’une proposition ne peut pas être modifié depuis cette page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li><li><a
        href="/routes/help/ArticleApi::designVote">POST /api/design/vote</a></li><li><a href="/routes/help/DesignController::help">GET
        /designs/help</a></li></ul>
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
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla propozycje projektów strony głównej wraz z ich statusem i głosami oraz pozwala uprawnionym członkom oddać
        głos.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>HomeDesigner</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Tabela wszystkich propozycji: <em>Autor</em> (imię, nazwisko i pseudonim), <em>Nazwa projektu</em> (szczegóły w
        dymku), <em>Pasek nawigacji</em>, <em>Status</em> (⏳ w trakcie oceny, ✅ zatwierdzony, ❌ odrzucony), <em>Głosy</em> oraz odbiorcy, z
        ✅ pod <em>Wszyscy</em>, <em>Członkowie</em> lub odpowiednią grupą.</li><li>Głosy czyta się „za / (za + przeciw) (+neutralne)”, na
        przykład <code>3 / 4 (+1)</code>; projekt bez głosów pokazuje <code>0/0</code>. Kolumnę mają tylko aktywne grupy.</li><li>Przycisk
        <em>Dodaj projekt</em> otwiera formularz tworzenia. Kliknięcie wiersza otwiera okno głosowania 👍, 👎 lub 🤔 (neutralny) z zaznaczonym
        poprzednim głosem; głos jest wysyłany na <code>/api/design/vote</code>, po czym strona jest odświeżana.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Strona jest otwarta dla każdego HomeDesigner, ale trasa głosowania wymaga uprawnienia Redaktor: HomeDesigner,
        który nie jest redaktorem, widzi propozycje i otrzymuje komunikat o błędzie przy głosowaniu.</li><li>Odwiedzający bez uprawnienia
        otrzymuje <em>403 Brak dostępu</em>. Statusu propozycji nie można zmienić z tej strony.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li><li><a
        href="/routes/help/ArticleApi::designVote">POST /api/design/vote</a></li><li><a href="/routes/help/DesignController::help">GET
        /designs/help</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DesignController.create',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the form to propose a new home page design.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>HomeDesigner</strong> authorization (granted through a group). The HTTP method is checked
        first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor
        who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A form with the <em>Design name</em> (mandatory), the <em>Details</em>, the <em>NavBar</em> to use
        (<em>Article</em>, <em>Counter</em> or <em>Get emails</em>, mandatory) and the audience: <em>Everyone</em>, <em>Members only</em>
        (the default) or <em>A specific group</em>, which then shows the list of active groups.</li><li>The form is sent to
        <code>/design/save</code>; <em>Cancel</em> goes back to <code>/designs</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>A visitor without the authorization gets <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::save">POST /design/save</a></li><li><a
        href="/routes/help/DesignController::showCreateHelp">GET /design/create/help</a></li><li><a
        href="/routes/help/DesignController::index">GET /designs</a></li></ul>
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
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche le formulaire pour proposer un nouveau design de la page d’accueil.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>HomeDesigner</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un formulaire avec le <em>Nom du design</em> (obligatoire), les <em>Détails</em>, la <em>NavBar</em> à utiliser
        (<em>Article</em>, <em>Compteur</em> ou <em>GetEmails</em>, obligatoire) et l’audience : <em>Pour tous</em>, <em>Pour les membres
        uniquement</em> (par défaut) ou <em>Pour un groupe spécifique</em>, qui affiche alors la liste des groupes actifs.</li><li>Le
        formulaire est envoyé vers <code>/design/save</code> ; <em>Annuler</em> revient à <code>/designs</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un visiteur sans l’autorisation reçoit <em>403 Accès interdit</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::save">POST /design/save</a></li><li><a
        href="/routes/help/DesignController::showCreateHelp">GET /design/create/help</a></li><li><a
        href="/routes/help/DesignController::index">GET /designs</a></li></ul>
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
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla formularz proponowania nowego projektu strony głównej.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>HomeDesigner</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Formularz z polami <em>Nazwa projektu</em> (obowiązkowe), <em>Szczegóły</em>, używany <em>Pasek nawigacji</em>
        (<em>Artykuł</em>, <em>Licznik</em> lub <em>Pobierz e-maile</em>, obowiązkowe) oraz odbiorcami: <em>Dla wszystkich</em>, <em>Tylko
        dla członków</em> (domyślnie) lub <em>Dla wybranej grupy</em>, co wyświetla listę aktywnych grup.</li><li>Formularz jest wysyłany
        na <code>/design/save</code>; <em>Anuluj</em> wraca do <code>/designs</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Odwiedzający bez uprawnienia otrzymuje <em>403 Brak dostępu</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::save">POST /design/save</a></li><li><a
        href="/routes/help/DesignController::showCreateHelp">GET /design/create/help</a></li><li><a
        href="/routes/help/DesignController::index">GET /designs</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DesignController.save',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Records a new home page design proposal from the creation form, then returns to the list.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>HomeDesigner</strong> authorization (granted through a group). The HTTP method is checked
        first (POST only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor
        who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Form fields: <code>name</code> and <code>detail</code> (each between 2 and 100 characters, on a single line),
        <code>navbar</code>, <code>onlyForMembers</code> (<code>0</code> or <code>1</code>, default <code>1</code>) and
        <code>idGroup</code> (optional). The page script derives <code>onlyForMembers</code> and <code>idGroup</code> from the audience
        chosen.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A new design is inserted with the signed-in member as creator and the status <em>under review</em>; then the
        visitor is redirected to <code>/designs</code>, without any confirmation message.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>A name or a detail that does not fit the rule (too short, longer than 100 characters, or with a line break) is
        not refused: it is saved empty. The <code>navbar</code> value is not checked against the three choices of the form.</li><li>A
        visitor without the authorization gets <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li><li><a
        href="/routes/help/DesignController::index">GET /designs</a></li></ul>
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
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre une nouvelle proposition de design de la page d’accueil à partir du formulaire de création, puis revient à
        la liste.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>HomeDesigner</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (POST uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Champs du formulaire : <code>name</code> et <code>detail</code> (chacun entre 2 et 100 caractères, sur une seule
        ligne), <code>navbar</code>, <code>onlyForMembers</code> (<code>0</code> ou <code>1</code>, <code>1</code> par défaut) et
        <code>idGroup</code> (facultatif). Le script de la page déduit <code>onlyForMembers</code> et <code>idGroup</code> de l’audience
        choisie.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un nouveau design est inséré avec le membre connecté comme créateur et le statut <em>à l’étude</em> ; puis le
        visiteur est redirigé vers <code>/designs</code>, sans message de confirmation.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un nom ou un détail qui ne respecte pas la règle (trop court, plus de 100 caractères, ou avec un saut de ligne)
        n’est pas refusé : il est enregistré vide. La valeur de <code>navbar</code> n’est pas vérifiée par rapport aux trois choix du
        formulaire.</li><li>Un visiteur sans l’autorisation reçoit <em>403 Accès interdit</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li><li><a
        href="/routes/help/DesignController::index">GET /designs</a></li></ul>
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
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje nową propozycję projektu strony głównej z formularza tworzenia, po czym wraca do listy.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>HomeDesigner</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Pola formularza: <code>name</code> i <code>detail</code> (każde od 2 do 100 znaków, w jednym wierszu),
        <code>navbar</code>, <code>onlyForMembers</code> (<code>0</code> lub <code>1</code>, domyślnie <code>1</code>) i
        <code>idGroup</code> (opcjonalny). Skrypt strony wylicza <code>onlyForMembers</code> i <code>idGroup</code> z wybranych
        odbiorców.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Nowy projekt jest wstawiany z zalogowanym członkiem jako autorem i statusem <em>w trakcie oceny</em>; następnie
        użytkownik jest przekierowywany do <code>/designs</code>, bez komunikatu potwierdzającego.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nazwa lub szczegóły niezgodne z regułą (za krótkie, dłuższe niż 100 znaków lub z podziałem wiersza) nie są
        odrzucane: zapisywane są jako puste. Wartość <code>navbar</code> nie jest sprawdzana względem trzech opcji
        formularza.</li><li>Odwiedzający bez uprawnienia otrzymuje <em>403 Brak dostępu</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li><li><a
        href="/routes/help/DesignController::index">GET /designs</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DesignController.showCreateHelp',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the design creation form.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>HomeDesigner</strong> authorization (granted through a group). The HTTP method is checked
        first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor
        who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An information page with the text of the translation <code>Help_DesignCreate</code> and a back button that
        returns to the previous page. Nothing is written.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the article does not exist in the current language, the message “Help article not found” is shown
        instead.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li></ul>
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
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle du formulaire de création de design.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>HomeDesigner</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page d’information avec le texte de la traduction <code>Help_DesignCreate</code> et un bouton de retour vers
        la page précédente. Rien n’est écrit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à la
        place.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li></ul>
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
        <span class="badge bg-secondary">HomeDesigner (isHomeDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej formularza tworzenia projektu.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>HomeDesigner</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona informacyjna z tekstem tłumaczenia <code>Help_DesignCreate</code> i przyciskiem powrotu do poprzedniej
        strony. Nic nie jest zapisywane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli artykuł nie istnieje w bieżącym języku, zamiast niego wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::create">GET /design/create</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DesignController.help',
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
      <p class="mb-0">Shows the help article of the Designer space, from the designs list.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with a <strong>Designer</strong> authorization (<code>isDesigner</code>). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An information page with the text of the translation <code>Help_Designer</code>, the general presentation of the
        Designer space and its tools, and a back button that returns to the previous page. Nothing is written.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The article is the one of the whole Designer space: there is no article dedicated to the designs list. If it
        does not exist in the current language, the message “Help article not found” is shown instead.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::index">GET /designs</a></li><li><a
        href="/routes/help/DesignerController::homeDesigner">Designer home page (/designer)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide de l’espace Designer, depuis la liste des designs.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant d’une autorisation <strong>Designer</strong> (<code>isDesigner</code>). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page d’information avec le texte de la traduction <code>Help_Designer</code>, la présentation générale de
        l’espace Designer et de ses outils, et un bouton de retour vers la page précédente. Rien n’est écrit.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>L’article est celui de tout l’espace Designer : il n’existe pas d’article dédié à la liste des designs. S’il
        n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à la place.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::index">GET /designs</a></li><li><a
        href="/routes/help/DesignerController::homeDesigner">Accueil du designer (/designer)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy przestrzeni Designer, z listy projektów.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Designer</strong> (<code>isDesigner</code>). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona informacyjna z tekstem tłumaczenia <code>Help_Designer</code>, ogólnym opisem przestrzeni Designer i jej
        narzędzi, oraz przyciskiem powrotu do poprzedniej strony. Nic nie jest zapisywane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Artykuł dotyczy całej przestrzeni Designer: nie ma artykułu poświęconego liście projektów. Jeśli nie istnieje w
        bieżącym języku, zamiast niego wyświetlany jest komunikat „Nie znaleziono artykułu pomocy”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::index">GET /designs</a></li><li><a
        href="/routes/help/DesignerController::homeDesigner">Strona główna designera (/designer)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 142;
    }
}
