<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V139ToV140Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Route help of DbBrowserController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.DbBrowserController.index',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Entry page of the database browser: lists the tables of the main database.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A critical-zone warning (a wrong manipulation can destroy the site) and a drop-down list of every table of the
        main database, in alphabetical order, without the internal SQLite tables.</li><li>Choosing a table opens its records at
        <code>/dbbrowser/@table</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Only the main database is browsed: the credentials and log databases are not listed.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li><li><a
        href="/routes/help/WebmasterController::homeWebmaster">Webmaster home page (/webmaster)</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page d’entrée du navigateur de base de données : liste les tables de la base principale.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un avertissement de zone critique (une mauvaise manipulation peut détruire le site) et une liste déroulante de
        toutes les tables de la base principale, par ordre alphabétique, sans les tables internes de SQLite.</li><li>Choisir une table
        ouvre ses enregistrements sur <code>/dbbrowser/@table</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Seule la base principale est parcourue : les bases des identifiants et des journaux ne sont pas
        listées.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li><li><a
        href="/routes/help/WebmasterController::homeWebmaster">Accueil du webmaster (/webmaster)</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Strona wejściowa przeglądarki bazy danych: wyświetla tabele głównej bazy danych.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: ani parametrów adresu URL, ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Ostrzeżenie o strefie krytycznej (błędna operacja może zniszczyć serwis) i lista rozwijana wszystkich tabel
        głównej bazy danych w kolejności alfabetycznej, bez wewnętrznych tabel SQLite.</li><li>Wybranie tabeli otwiera jej rekordy pod
        adresem <code>/dbbrowser/@table</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Przeglądana jest tylko główna baza danych: bazy danych poświadczeń i dzienników nie są wyświetlane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li><li><a
        href="/routes/help/WebmasterController::homeWebmaster">Strona główna webmastera (/webmaster)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DbBrowserController.showTable',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the records of a table, ten per page, with a filter on every column and the buttons to create, edit and delete
        records.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@table</code> in the URL: the name of a table of the main database (letters, digits and underscores only);
        an unknown table is refused.</li><li>Query string: <code>tablePage</code> (page number) and one optional filter per column of the
        table, named after the column.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A table with one filter field per column and the pagination. Each filter keeps the rows whose value
        <em>contains</em> the text typed; a column limited to a list of values (<code>CHECK ... IN</code>) offers that list, and an integer
        column only accepts a number.</li><li>Each row has an edit button (<code>/dbbrowser/@table/edit/@id</code>) and a delete button
        (<code>/dbbrowser/@table/delete/@id</code>) that first asks for a confirmation in the browser. The <em>+</em> button opens the
        creation form.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>An unknown or invalid table name is refused with an error page.</li><li>The row buttons use the <code>Id</code>
        column of the row: a table without an <code>Id</code> column can be browsed but its records cannot be edited or deleted from
        here.</li><li>When no record matches, an information message replaces the table.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::index">GET /dbbrowser</a></li><li><a
        href="/routes/help/DbBrowserController::showCreateForm">GET /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showEditForm">GET /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::deleteRecord">GET /dbbrowser/@table/delete/@id</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche les enregistrements d’une table, dix par page, avec un filtre sur chaque colonne et les boutons pour créer,
        modifier et supprimer des enregistrements.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@table</code> dans l’URL : le nom d’une table de la base principale (lettres, chiffres et tirets bas
        uniquement) ; une table inconnue est refusée.</li><li>Chaîne de requête : <code>tablePage</code> (numéro de page) et un filtre
        facultatif par colonne de la table, du nom de la colonne.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un tableau avec un champ de filtre par colonne et la pagination. Chaque filtre garde les lignes dont la valeur
        <em>contient</em> le texte saisi ; une colonne limitée à une liste de valeurs (<code>CHECK ... IN</code>) propose cette liste, et
        une colonne entière n’accepte qu’un nombre.</li><li>Chaque ligne a un bouton de modification
        (<code>/dbbrowser/@table/edit/@id</code>) et un bouton de suppression (<code>/dbbrowser/@table/delete/@id</code>) qui demande
        d’abord une confirmation dans le navigateur. Le bouton <em>+</em> ouvre le formulaire de création.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un nom de table inconnu ou invalide est refusé avec une page d’erreur.</li><li>Les boutons de ligne utilisent la
        colonne <code>Id</code> de la ligne : une table sans colonne <code>Id</code> peut être parcourue mais ses enregistrements ne
        peuvent pas être modifiés ni supprimés d’ici.</li><li>Quand aucun enregistrement ne correspond, un message d’information remplace
        le tableau.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::index">GET /dbbrowser</a></li><li><a
        href="/routes/help/DbBrowserController::showCreateForm">GET /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showEditForm">GET /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::deleteRecord">GET /dbbrowser/@table/delete/@id</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla rekordy tabeli, po dziesięć na stronę, z filtrem na każdej kolumnie i przyciskami tworzenia, edycji i
        usuwania rekordów.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@table</code> w adresie URL: nazwa tabeli głównej bazy danych (tylko litery, cyfry i podkreślenia);
        nieznana tabela jest odrzucana.</li><li>Ciąg zapytania: <code>tablePage</code> (numer strony) i jeden opcjonalny filtr na kolumnę
        tabeli, o nazwie kolumny.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Tabela z jednym polem filtra na kolumnę i stronicowaniem. Każdy filtr zachowuje wiersze, których wartość
        <em>zawiera</em> wpisany tekst; kolumna ograniczona do listy wartości (<code>CHECK ... IN</code>) oferuje tę listę, a kolumna
        całkowita przyjmuje tylko liczbę.</li><li>Każdy wiersz ma przycisk edycji (<code>/dbbrowser/@table/edit/@id</code>) i przycisk
        usuwania (<code>/dbbrowser/@table/delete/@id</code>), który najpierw prosi o potwierdzenie w przeglądarce. Przycisk <em>+</em>
        otwiera formularz tworzenia.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieznana lub nieprawidłowa nazwa tabeli jest odrzucana stroną błędu.</li><li>Przyciski wiersza używają kolumny
        <code>Id</code> wiersza: tabelę bez kolumny <code>Id</code> można przeglądać, ale jej rekordów nie można stąd edytować ani
        usuwać.</li><li>Gdy żaden rekord nie pasuje, tabelę zastępuje komunikat informacyjny.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::index">GET /dbbrowser</a></li><li><a
        href="/routes/help/DbBrowserController::showCreateForm">GET /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showEditForm">GET /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::deleteRecord">GET /dbbrowser/@table/delete/@id</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DbBrowserController.showCreateForm',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the form to create a record in a table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@table</code> in the URL: the name of a table of the main database (letters, digits and underscores only);
        an unknown table is refused.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>One input per column, chosen from the declared type: text area for <code>TEXT</code>, number for integers and
        reals, 0/1 choice for booleans, date picker for dates, plain text otherwise. A mandatory column is marked with * and required; the
        default value of the column is prefilled.</li><li>The primary key is disabled: it is generated by the database. The form posts to
        <code>/dbbrowser/@table/create</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>An unknown or invalid table name is refused with an error page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::createRecord">POST /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche le formulaire de création d’un enregistrement dans une table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@table</code> dans l’URL : le nom d’une table de la base principale (lettres, chiffres et tirets bas
        uniquement) ; une table inconnue est refusée.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un champ par colonne, choisi selon le type déclaré : zone de texte pour <code>TEXT</code>, nombre pour les
        entiers et les réels, choix 0/1 pour les booléens, sélecteur de date pour les dates, texte simple sinon. Une colonne obligatoire
        est marquée d’une * et requise ; la valeur par défaut de la colonne est préremplie.</li><li>La clé primaire est désactivée : elle
        est générée par la base. Le formulaire est envoyé vers <code>/dbbrowser/@table/create</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un nom de table inconnu ou invalide est refusé avec une page d’erreur.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::createRecord">POST /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla formularz tworzenia rekordu w tabeli.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@table</code> w adresie URL: nazwa tabeli głównej bazy danych (tylko litery, cyfry i podkreślenia);
        nieznana tabela jest odrzucana.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Jedno pole na kolumnę, dobrane według zadeklarowanego typu: obszar tekstowy dla <code>TEXT</code>, liczba dla
        całkowitych i rzeczywistych, wybór 0/1 dla wartości logicznych, wybór daty dla dat, w przeciwnym razie zwykły tekst. Kolumna
        obowiązkowa jest oznaczona * i wymagana; wartość domyślna kolumny jest wstępnie wypełniona.</li><li>Klucz główny jest wyłączony:
        generuje go baza danych. Formularz jest wysyłany na <code>/dbbrowser/@table/create</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieznana lub nieprawidłowa nazwa tabeli jest odrzucana stroną błędu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::createRecord">POST /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DbBrowserController.createRecord',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Inserts a new record in a table from the submitted form, then returns to the table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (POST only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@table</code> in the URL: the name of a table of the main database (letters, digits and underscores only);
        an unknown table is refused.</li><li>Form fields: one per column of the table, named after the column. Fields that are not columns
        of the table are ignored.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>Only the filled scalar values are inserted; an empty field, or the keywords <code>CURRENT_TIMESTAMP</code>,
        <code>CURRENT_DATE</code> and <code>CURRENT_TIME</code>, leaves the default value of the column. If nothing is filled, a record
        made only of default values is inserted.</li><li>Then the visitor is redirected to <code>/dbbrowser/@table</code>, without any
        confirmation message.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>An unknown or invalid table name is refused with an error page.</li><li>A value refused by the database
        (mandatory column, unique or check constraint) stops the insertion with an error page: nothing is inserted.</li><li>The browser
        works directly on the main database, without any link check between tables: nothing is undone and records of other tables may keep
        pointing to a changed or deleted record.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showCreateForm">GET /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Insère un nouvel enregistrement dans une table à partir du formulaire envoyé, puis revient à la table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (POST uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@table</code> dans l’URL : le nom d’une table de la base principale (lettres, chiffres et tirets bas
        uniquement) ; une table inconnue est refusée.</li><li>Champs du formulaire : un par colonne de la table, du nom de la colonne. Les
        champs qui ne sont pas des colonnes de la table sont ignorés.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Seules les valeurs scalaires renseignées sont insérées ; un champ vide, ou les mots-clés
        <code>CURRENT_TIMESTAMP</code>, <code>CURRENT_DATE</code> et <code>CURRENT_TIME</code>, laisse la valeur par défaut de la colonne.
        Si rien n’est renseigné, un enregistrement fait uniquement de valeurs par défaut est inséré.</li><li>Le visiteur est ensuite
        redirigé vers <code>/dbbrowser/@table</code>, sans message de confirmation.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un nom de table inconnu ou invalide est refusé avec une page d’erreur.</li><li>Une valeur refusée par la base
        (colonne obligatoire, contrainte d’unicité ou de validité) interrompt l’insertion avec une page d’erreur : rien n’est
        inséré.</li><li>Le navigateur agit directement sur la base principale, sans vérifier les liens entre tables : rien ne peut être
        annulé et des enregistrements d’autres tables peuvent continuer à pointer vers un enregistrement modifié ou supprimé.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showCreateForm">GET /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wstawia nowy rekord do tabeli na podstawie wysłanego formularza, po czym wraca do tabeli.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@table</code> w adresie URL: nazwa tabeli głównej bazy danych (tylko litery, cyfry i podkreślenia);
        nieznana tabela jest odrzucana.</li><li>Pola formularza: jedno na kolumnę tabeli, o nazwie kolumny. Pola, które nie są kolumnami
        tabeli, są ignorowane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Wstawiane są tylko wypełnione wartości skalarne; puste pole albo słowa kluczowe <code>CURRENT_TIMESTAMP</code>,
        <code>CURRENT_DATE</code> i <code>CURRENT_TIME</code> pozostawiają wartość domyślną kolumny. Jeśli nic nie wypełniono, wstawiany
        jest rekord złożony wyłącznie z wartości domyślnych.</li><li>Następnie użytkownik jest przekierowywany do
        <code>/dbbrowser/@table</code>, bez komunikatu potwierdzającego.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieznana lub nieprawidłowa nazwa tabeli jest odrzucana stroną błędu.</li><li>Wartość odrzucona przez bazę danych
        (kolumna obowiązkowa, ograniczenie unikalności lub poprawności) przerywa wstawianie stroną błędu: nic nie jest
        wstawiane.</li><li>Przeglądarka działa bezpośrednio na głównej bazie danych, bez sprawdzania powiązań między tabelami: nic nie
        można cofnąć, a rekordy innych tabel mogą nadal wskazywać na zmieniony lub usunięty rekord.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showCreateForm">GET /dbbrowser/@table/create</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DbBrowserController.showEditForm',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the form to edit a record of a table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@table</code> in the URL: the name of a table of the main database (letters, digits and underscores only);
        an unknown table is refused.</li><li><code>@id</code> in the URL: the integer value of the primary key of the record.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The same inputs as the creation form, filled with the current values of the record. The primary key is read
        only. The form posts to <code>/dbbrowser/@table/edit/@id</code>.</li><li>One input per column, chosen from the declared type: text
        area for <code>TEXT</code>, number for integers and reals, 0/1 choice for booleans, date picker for dates, plain text otherwise. A
        mandatory column is marked with * and required; the default value of the column is prefilled.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>An unknown or invalid table name is refused with an error page.</li><li>A record that does not exist is refused
        with an error page.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::updateRecord">POST /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche le formulaire de modification d’un enregistrement d’une table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@table</code> dans l’URL : le nom d’une table de la base principale (lettres, chiffres et tirets bas
        uniquement) ; une table inconnue est refusée.</li><li><code>@id</code> dans l’URL : la valeur entière de la clé primaire de
        l’enregistrement.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Les mêmes champs que le formulaire de création, remplis avec les valeurs actuelles de l’enregistrement. La clé
        primaire est en lecture seule. Le formulaire est envoyé vers <code>/dbbrowser/@table/edit/@id</code>.</li><li>Un champ par colonne,
        choisi selon le type déclaré : zone de texte pour <code>TEXT</code>, nombre pour les entiers et les réels, choix 0/1 pour les
        booléens, sélecteur de date pour les dates, texte simple sinon. Une colonne obligatoire est marquée d’une * et requise ; la valeur
        par défaut de la colonne est préremplie.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un nom de table inconnu ou invalide est refusé avec une page d’erreur.</li><li>Un enregistrement inexistant est
        refusé avec une page d’erreur.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::updateRecord">POST /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla formularz edycji rekordu tabeli.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@table</code> w adresie URL: nazwa tabeli głównej bazy danych (tylko litery, cyfry i podkreślenia);
        nieznana tabela jest odrzucana.</li><li><code>@id</code> w adresie URL: całkowita wartość klucza głównego rekordu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Te same pola co w formularzu tworzenia, wypełnione bieżącymi wartościami rekordu. Klucz główny jest tylko do
        odczytu. Formularz jest wysyłany na <code>/dbbrowser/@table/edit/@id</code>.</li><li>Jedno pole na kolumnę, dobrane według
        zadeklarowanego typu: obszar tekstowy dla <code>TEXT</code>, liczba dla całkowitych i rzeczywistych, wybór 0/1 dla wartości
        logicznych, wybór daty dla dat, w przeciwnym razie zwykły tekst. Kolumna obowiązkowa jest oznaczona * i wymagana; wartość domyślna
        kolumny jest wstępnie wypełniona.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieznana lub nieprawidłowa nazwa tabeli jest odrzucana stroną błędu.</li><li>Nieistniejący rekord jest odrzucany
        stroną błędu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::updateRecord">POST /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DbBrowserController.updateRecord',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Updates a record of a table from the submitted form, then returns to the table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (POST only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@table</code> in the URL: the name of a table of the main database (letters, digits and underscores only);
        an unknown table is refused.</li><li><code>@id</code> in the URL: the integer value of the primary key of the record.</li><li>Form
        fields: one per column of the table, named after the column.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>Every column present in the form, except the primary key, is overwritten with the submitted text; a column
        absent from the form is left unchanged. An empty field becomes <code>NULL</code> when the column accepts it and stays an empty text
        otherwise.</li><li>Then the visitor is redirected to <code>/dbbrowser/@table</code>, without any confirmation message.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>An unknown or invalid table name is refused with an error page.</li><li>A value refused by the database stops
        the update with an error page: nothing is changed.</li><li>The browser works directly on the main database, without any link check
        between tables: nothing is undone and records of other tables may keep pointing to a changed or deleted record.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showEditForm">GET /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Met à jour un enregistrement d’une table à partir du formulaire envoyé, puis revient à la table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (POST uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@table</code> dans l’URL : le nom d’une table de la base principale (lettres, chiffres et tirets bas
        uniquement) ; une table inconnue est refusée.</li><li><code>@id</code> dans l’URL : la valeur entière de la clé primaire de
        l’enregistrement.</li><li>Champs du formulaire : un par colonne de la table, du nom de la colonne.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Chaque colonne présente dans le formulaire, sauf la clé primaire, est écrasée par le texte envoyé ; une colonne
        absente du formulaire reste inchangée. Un champ vide devient <code>NULL</code> si la colonne l’accepte et reste un texte vide
        sinon.</li><li>Le visiteur est ensuite redirigé vers <code>/dbbrowser/@table</code>, sans message de confirmation.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un nom de table inconnu ou invalide est refusé avec une page d’erreur.</li><li>Une valeur refusée par la base
        interrompt la mise à jour avec une page d’erreur : rien n’est modifié.</li><li>Le navigateur agit directement sur la base
        principale, sans vérifier les liens entre tables : rien ne peut être annulé et des enregistrements d’autres tables peuvent
        continuer à pointer vers un enregistrement modifié ou supprimé.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showEditForm">GET /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Aktualizuje rekord tabeli na podstawie wysłanego formularza, po czym wraca do tabeli.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@table</code> w adresie URL: nazwa tabeli głównej bazy danych (tylko litery, cyfry i podkreślenia);
        nieznana tabela jest odrzucana.</li><li><code>@id</code> w adresie URL: całkowita wartość klucza głównego rekordu.</li><li>Pola
        formularza: jedno na kolumnę tabeli, o nazwie kolumny.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Każda kolumna obecna w formularzu, z wyjątkiem klucza głównego, jest nadpisywana wysłanym tekstem; kolumna
        nieobecna w formularzu pozostaje bez zmian. Puste pole staje się <code>NULL</code>, jeśli kolumna na to pozwala, w przeciwnym razie
        pozostaje pustym tekstem.</li><li>Następnie użytkownik jest przekierowywany do <code>/dbbrowser/@table</code>, bez komunikatu
        potwierdzającego.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieznana lub nieprawidłowa nazwa tabeli jest odrzucana stroną błędu.</li><li>Wartość odrzucona przez bazę danych
        przerywa aktualizację stroną błędu: nic nie jest zmieniane.</li><li>Przeglądarka działa bezpośrednio na głównej bazie danych, bez
        sprawdzania powiązań między tabelami: nic nie można cofnąć, a rekordy innych tabel mogą nadal wskazywać na zmieniony lub usunięty
        rekord.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showEditForm">GET /dbbrowser/@table/edit/@id</a></li><li><a
        href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.DbBrowserController.deleteRecord',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Deletes a record of a table, then returns to the table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Webmaster</strong> authorization (granted through a group). The HTTP method is checked first
        (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403 Forbidden</em>). A visitor who is
        not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li><code>@table</code> in the URL: the name of a table of the main database (letters, digits and underscores only);
        an unknown table is refused.</li><li><code>@id</code> in the URL: the integer value of the primary key of the record.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The record whose primary key equals <code>@id</code> is deleted at once, then the visitor is redirected to
        <code>/dbbrowser/@table</code>, without any confirmation message. The confirmation is only asked by the browser, from the delete
        button of the table.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>This route changes data with a GET request: opening its URL is enough to delete the record, and the deletion
        cannot be undone.</li><li>An unknown or invalid table name is refused with an error page.</li><li>The browser works directly on the
        main database, without any link check between tables: nothing is undone and records of other tables may keep pointing to a changed
        or deleted record.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Supprime un enregistrement d’une table, puis revient à la table.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Webmaster</strong> (attribuée via un groupe). La méthode HTTP est
        vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis l’autorisation (sinon <em>403 Accès
        interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de moi » valide est connecté automatiquement puis
        renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li><code>@table</code> dans l’URL : le nom d’une table de la base principale (lettres, chiffres et tirets bas
        uniquement) ; une table inconnue est refusée.</li><li><code>@id</code> dans l’URL : la valeur entière de la clé primaire de
        l’enregistrement.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>L’enregistrement dont la clé primaire vaut <code>@id</code> est supprimé immédiatement, puis le visiteur est
        redirigé vers <code>/dbbrowser/@table</code>, sans message de confirmation. La confirmation n’est demandée que par le navigateur,
        depuis le bouton de suppression du tableau.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Cette route modifie des données avec une requête GET : ouvrir son URL suffit à supprimer l’enregistrement, et la
        suppression est irréversible.</li><li>Un nom de table inconnu ou invalide est refusé avec une page d’erreur.</li><li>Le navigateur
        agit directement sur la base principale, sans vérifier les liens entre tables : rien ne peut être annulé et des enregistrements
        d’autres tables peuvent continuer à pointer vers un enregistrement modifié ou supprimé.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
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
        <span class="badge bg-secondary">Webmaster (isWebmaster)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Usuwa rekord tabeli, po czym wraca do tabeli.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Webmaster</strong> (nadawanym przez grupę). Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w przeciwnym razie <em>403
        Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie i przekierowywany
        z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li><code>@table</code> w adresie URL: nazwa tabeli głównej bazy danych (tylko litery, cyfry i podkreślenia);
        nieznana tabela jest odrzucana.</li><li><code>@id</code> w adresie URL: całkowita wartość klucza głównego rekordu.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Rekord, którego klucz główny równa się <code>@id</code>, jest usuwany natychmiast, po czym użytkownik jest
        przekierowywany do <code>/dbbrowser/@table</code>, bez komunikatu potwierdzającego. Potwierdzenie jest wymagane tylko przez
        przeglądarkę, z przycisku usuwania w tabeli.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Ta trasa zmienia dane żądaniem GET: samo otwarcie jej adresu wystarcza, by usunąć rekord, a usunięcia nie można
        cofnąć.</li><li>Nieznana lub nieprawidłowa nazwa tabeli jest odrzucana stroną błędu.</li><li>Przeglądarka działa bezpośrednio na
        głównej bazie danych, bez sprawdzania powiązań między tabelami: nic nie można cofnąć, a rekordy innych tabel mogą nadal wskazywać
        na zmieniony lub usunięty rekord.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DbBrowserController::showTable">GET /dbbrowser/@table</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 140;
    }
}
