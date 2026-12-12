<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V119ToV120Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Contextual help of the pages is now named after the page URL: Help_<path of the page> (see ContextualHelp).
UPDATE OR REPLACE Languages SET Name = 'Help_/backupAll' WHERE Name = 'Help_BackupForm';

-- Contextual help of the /routes page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/routes',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Routes</span>
    </div>
    <div class="card-body">
      <p>This page lists every route (URL) the application answers to, with the module and the function that handle it. It helps
        to find which code serves a page and gives access to the help of each route. It is visible to everyone.</p>
      <dl class="mb-0">
        <dt>Method</dt>
        <dd>The HTTP method: GET to read a page, POST to send a form. A route that accepts several methods shows them separated
          by a bar.</dd>
        <dt>URI</dt>
        <dd>The path of the route. A part starting with @ is a variable, optionally followed by the pattern it must match (for
          example <code>@token:[a-f0-9]+</code>).</dd>
        <dt>Module</dt>
        <dd>The module that contains the controller. API routes are grouped under &ldquo;Api&rdquo;.</dd>
        <dt>Function</dt>
        <dd>The controller and its function, written <code>Controller::function</code>.</dd>
        <dt>Sorting</dt>
        <dd>Routes are sorted by URI, then by method.</dd>
        <dt>Filters</dt>
        <dd>Open the &ldquo;Filters&rdquo; panel to search by method, URI, module or function. A filter keeps the routes that
          contain the text typed, whatever the case; when several filters are filled in, a route must match all of them. The
          filters are part of the page address, so a filtered list can be bookmarked or shared (for example
          <code>/routes?module=backup</code>). The round arrow button clears them.</dd>
        <dt>Pagination</dt>
        <dd>The list shows 10 routes per page; use the page links above the table.</dd>
        <dt>Eye button</dt>
        <dd>Opens the help of the route: format, who can use it, parameters, result and special cases.</dd>
        <dt>New routes</dt>
        <dd>The list is built from the routes declared in the application, so a new route appears by itself. Its help is the
          translation <code>designer.routes.help.Controller.function</code>; as long as it does not exist, the help page displays
          &ldquo;Help article not found&rdquo;.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Routes</span>
    </div>
    <div class="card-body">
      <p>Cette page liste toutes les routes (URL) auxquelles répond l’application, avec le module et la fonction qui les
        traitent. Elle permet de savoir quel code sert une page et donne accès à l’aide de chaque route. Elle est visible par tout
        le monde.</p>
      <dl class="mb-0">
        <dt>Méthode</dt>
        <dd>La méthode HTTP : GET pour lire une page, POST pour envoyer un formulaire. Une route qui accepte plusieurs méthodes
          les affiche séparées par une barre.</dd>
        <dt>URI</dt>
        <dd>Le chemin de la route. Une partie commençant par @ est une variable, éventuellement suivie du motif qu’elle doit
          respecter (par exemple <code>@token:[a-f0-9]+</code>).</dd>
        <dt>Module</dt>
        <dd>Le module qui contient le contrôleur. Les routes d’API sont regroupées sous « Api ».</dd>
        <dt>Fonction</dt>
        <dd>Le contrôleur et sa fonction, écrits <code>Contrôleur::fonction</code>.</dd>
        <dt>Tri</dt>
        <dd>Les routes sont triées par URI, puis par méthode.</dd>
        <dt>Filtres</dt>
        <dd>Ouvrez le panneau « Filtres » pour chercher par méthode, URI, module ou fonction. Un filtre conserve les routes qui
          contiennent le texte saisi, sans tenir compte de la casse ; si plusieurs filtres sont renseignés, une route doit tous
          les respecter. Les filtres font partie de l’adresse de la page : une liste filtrée peut donc être mise en favori ou
          partagée (par exemple <code>/routes?module=backup</code>). Le bouton à flèche circulaire les efface.</dd>
        <dt>Pagination</dt>
        <dd>La liste affiche 10 routes par page ; utilisez les liens de pages au-dessus du tableau.</dd>
        <dt>Bouton œil</dt>
        <dd>Ouvre l’aide de la route : format, qui peut l’utiliser, paramètres, résultat et cas particuliers.</dd>
        <dt>Nouvelles routes</dt>
        <dd>La liste est construite à partir des routes déclarées dans l’application : une nouvelle route y apparaît
          d’elle-même. Son aide est la traduction <code>designer.routes.help.Contrôleur.fonction</code> ; tant qu’elle n’existe
          pas, la page d’aide affiche « Article d’aide introuvable ».</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Trasy</span>
    </div>
    <div class="card-body">
      <p>Ta strona wyświetla wszystkie trasy (adresy URL), na które odpowiada aplikacja, wraz z modułem i funkcją, które je
        obsługują. Pozwala sprawdzić, jaki kod obsługuje daną stronę, i daje dostęp do pomocy każdej trasy. Jest widoczna dla
        wszystkich.</p>
      <dl class="mb-0">
        <dt>Metoda</dt>
        <dd>Metoda HTTP: GET do odczytu strony, POST do wysłania formularza. Trasa akceptująca kilka metod wyświetla je
          oddzielone kreską pionową.</dd>
        <dt>URI</dt>
        <dd>Ścieżka trasy. Część zaczynająca się od @ jest zmienną, opcjonalnie z wzorcem, do którego musi pasować (na przykład
          <code>@token:[a-f0-9]+</code>).</dd>
        <dt>Moduł</dt>
        <dd>Moduł zawierający kontroler. Trasy API są zgrupowane pod nazwą „Api”.</dd>
        <dt>Funkcja</dt>
        <dd>Kontroler i jego funkcja, zapisane jako <code>Kontroler::funkcja</code>.</dd>
        <dt>Sortowanie</dt>
        <dd>Trasy są sortowane według URI, a następnie według metody.</dd>
        <dt>Filtry</dt>
        <dd>Otwórz panel „Filtry”, aby szukać według metody, URI, modułu lub funkcji. Filtr zachowuje trasy zawierające wpisany
          tekst, bez względu na wielkość liter; gdy wypełnionych jest kilka filtrów, trasa musi spełniać wszystkie. Filtry są
          częścią adresu strony, więc przefiltrowaną listę można dodawać do zakładek lub udostępniać (na przykład
          <code>/routes?module=backup</code>). Przycisk z okrągłą strzałką je czyści.</dd>
        <dt>Paginacja</dt>
        <dd>Lista pokazuje 10 tras na stronę; użyj linków do stron nad tabelą.</dd>
        <dt>Przycisk oka</dt>
        <dd>Otwiera pomoc trasy: format, kto może z niej korzystać, parametry, wynik i przypadki szczególne.</dd>
        <dt>Nowe trasy</dt>
        <dd>Lista jest budowana z tras zadeklarowanych w aplikacji, więc nowa trasa pojawia się sama. Jej pomoc to tłumaczenie
          <code>designer.routes.help.Kontroler.funkcja</code>; dopóki nie istnieje, strona pomocy wyświetla „Nie znaleziono
          artykułu pomocy”.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help texts of the Backup module (pilot of the uniform help template).
-- Sections: description, who can use it, parameters, result and behavior, special cases and errors, see also.
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.BackupController.showBackupForm',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Backup Manager (isBackupManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Backup page: lets a backup manager download a ZIP archive of the whole <code>data</code> folder of the
        site, and shows when the last backups were made.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Backup Manager</strong> authorization (granted through a group). The page checks
        the HTTP method first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in
        automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A form with the <strong>file name</strong> of the archive (pre-filled with the translated word for
        &ldquo;backup&rdquo; followed by today’s date, 100 characters maximum; the <code>.zip</code> suffix is added
        automatically) and a download button.</li><li>The <strong>date of the last backup</strong>, converted from UTC to the
        display time format, or &ldquo;No backup yet&rdquo;.</li><li>A <strong>history of the last 10 backups</strong> (date and
        e-mail of the person who made them), read from the logs.</li><li>Pressing the button calls
        <a href="/routes/help/BackupController::download">/backupAll/download</a>; the browser asks where to save the file, then
        the page confirms success or shows the error.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the browser cannot open a &ldquo;save as&rdquo; dialog, a note is shown and the file is downloaded
        automatically under its default name.</li><li>The history comes from the logs, the last date from the site metadata: if
        the logs have been purged, the history can be empty while a last date is still shown.</li><li>If the user closes the save
        dialog, nothing is downloaded and no error is shown.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.download">Backup download
        (/backupAll/download)</a></li><li><a href="/routes/help/BackupController.showBackupFormHelp">Help of the backup page
        (/backupAll/help)</a></li></ul>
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
        <span class="badge bg-secondary">Gestionnaire de sauvegardes (isBackupManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page de sauvegarde : permet à un gestionnaire de sauvegardes de télécharger une archive ZIP de tout le
        dossier <code>data</code> du site, et affiche la date des dernières sauvegardes.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Gestionnaire de sauvegardes</strong> (attribuée via un
        groupe). La méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis
        l’autorisation (sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de
        moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Un formulaire avec le <strong>nom du fichier</strong> de l’archive (prérempli avec le mot
        « sauvegarde » suivi de la date du jour, 100 caractères maximum ; le suffixe <code>.zip</code> est ajouté automatiquement)
        et un bouton de téléchargement.</li><li>La <strong>date de la dernière sauvegarde</strong>, convertie depuis l’UTC au
        format d’affichage, ou « Aucune sauvegarde effectuée ».</li><li>Un <strong>historique des 10 dernières
        sauvegardes</strong> (date et courriel de la personne qui les a faites), lu dans les journaux.</li><li>Le bouton appelle
        <a href="/routes/help/BackupController::download">/backupAll/download</a> ; le navigateur demande où enregistrer le
        fichier, puis la page confirme la réussite ou affiche l’erreur.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si le navigateur ne sait pas ouvrir une boîte « enregistrer sous », une note l’indique et le fichier
        est téléchargé automatiquement sous son nom par défaut.</li><li>L’historique provient des journaux, la dernière date des
        métadonnées du site : si les journaux ont été purgés, l’historique peut être vide alors qu’une dernière date reste
        affichée.</li><li>Si l’utilisateur ferme la boîte d’enregistrement, rien n’est téléchargé et aucune erreur n’est
        affichée.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.download">Téléchargement de la sauvegarde
        (/backupAll/download)</a></li><li><a href="/routes/help/BackupController.showBackupFormHelp">Aide de la page de sauvegarde
        (/backupAll/help)</a></li></ul>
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
        <span class="badge bg-secondary">Menedżer kopii zapasowych (isBackupManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Strona kopii zapasowej: pozwala menedżerowi kopii zapasowych pobrać archiwum ZIP całego folderu
        <code>data</code> witryny i pokazuje daty ostatnich kopii.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Menedżer kopii zapasowych</strong> (nadawanym przez grupę). Najpierw
        sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w
        przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest
        logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Formularz z <strong>nazwą pliku</strong> archiwum (domyślnie słowo oznaczające kopię zapasową i
        dzisiejsza data, maksymalnie 100 znaków; przyrostek <code>.zip</code> jest dodawany automatycznie) oraz przycisk
        pobierania.</li><li><strong>Data ostatniej kopii zapasowej</strong>, przeliczona z UTC na format wyświetlania, albo „Brak
        kopii zapasowych”.</li><li><strong>Historia ostatnich 10 kopii</strong> (data i e-mail osoby, która je wykonała),
        odczytana z logów.</li><li>Przycisk wywołuje <a href="/routes/help/BackupController::download">/backupAll/download</a>;
        przeglądarka pyta, gdzie zapisać plik, po czym strona potwierdza powodzenie albo pokazuje błąd.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli przeglądarka nie potrafi otworzyć okna „zapisz jako”, wyświetlana jest informacja, a plik jest
        pobierany automatycznie pod domyślną nazwą.</li><li>Historia pochodzi z logów, a ostatnia data z metadanych witryny: po
        wyczyszczeniu logów historia może być pusta, mimo że ostatnia data jest nadal widoczna.</li><li>Jeśli użytkownik zamknie
        okno zapisu, nic nie jest pobierane i nie pojawia się żaden błąd.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.download">Pobieranie kopii zapasowej
        (/backupAll/download)</a></li><li><a href="/routes/help/BackupController.showBackupFormHelp">Pomoc strony kopii zapasowej
        (/backupAll/help)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.BackupController.download',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">ZIP download</span>
        <span class="badge bg-secondary">Backup Manager (isBackupManager)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Builds a ZIP archive of the whole <code>data</code> folder of the site and sends it to the browser as a
        download. This is the route called by the button of the backup page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Backup Manager</strong> authorization (granted through a group). The page checks
        the HTTP method first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in
        automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None. The file name typed in the form is applied by the browser when it saves the file; the server always
        sends the archive as <code>MyClub-data.zip</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The response is a file (<code>application/zip</code>), never cached. The archive holds every file of
        the <code>data</code> folder, with its relative path.</li><li>Files that are already compressed (images, videos, PDF, ZIP)
        are stored as they are to save processing time; the others are compressed.</li><li>The date of the last backup (UTC) is
        recorded in the site metadata <em>before</em> the transfer starts, and the download appears in the history of the backup
        page.</li><li>The execution time limit is removed, because a large site can need a long time. The temporary file is always
        deleted at the end, even if the browser interrupts the download.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The archive is refused with a server error if the <code>data</code> folder cannot be found, is empty,
        if the temporary file cannot be created, or if a file cannot be added to the archive.</li><li>The archive contains
        everything stored in the <code>data</code> folder, which can include personal data: keep it in a safe
        place.</li><li>Because the date is recorded before the transfer, a download interrupted by the browser still updates the
        &ldquo;last backup&rdquo; date.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.showBackupForm">Backup page (/backupAll)</a></li></ul>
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
        <span class="badge bg-info text-dark">ZIP (téléchargement)</span>
        <span class="badge bg-secondary">Gestionnaire de sauvegardes (isBackupManager)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Construit une archive ZIP de tout le dossier <code>data</code> du site et l’envoie au navigateur en
        téléchargement. C’est la route appelée par le bouton de la page de sauvegarde.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Gestionnaire de sauvegardes</strong> (attribuée via un
        groupe). La méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis
        l’autorisation (sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de
        moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun. Le nom de fichier saisi dans le formulaire est appliqué par le navigateur lors de
        l’enregistrement ; le serveur envoie toujours l’archive sous le nom <code>MyClub-data.zip</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>La réponse est un fichier (<code>application/zip</code>), jamais mis en cache. L’archive contient
        chaque fichier du dossier <code>data</code>, avec son chemin relatif.</li><li>Les fichiers déjà compressés (images,
        vidéos, PDF, ZIP) sont stockés tels quels pour gagner du temps ; les autres sont compressés.</li><li>La date de la
        dernière sauvegarde (UTC) est enregistrée dans les métadonnées du site <em>avant</em> le début du transfert, et le
        téléchargement apparaît dans l’historique de la page de sauvegarde.</li><li>La limite de temps d’exécution est supprimée,
        car un gros site peut nécessiter beaucoup de temps. Le fichier temporaire est toujours supprimé à la fin, même si le
        navigateur interrompt le téléchargement.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>L’archive est refusée avec une erreur serveur si le dossier <code>data</code> est introuvable ou
        vide, si le fichier temporaire ne peut pas être créé, ou si un fichier ne peut pas être ajouté à
        l’archive.</li><li>L’archive contient tout ce que renferme le dossier <code>data</code>, y compris potentiellement des
        données personnelles : conservez-la en lieu sûr.</li><li>La date étant enregistrée avant le transfert, un téléchargement
        interrompu par le navigateur met quand même à jour la date de « dernière sauvegarde ».</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.showBackupForm">Page de sauvegarde (/backupAll)</a></li></ul>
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
        <span class="badge bg-info text-dark">ZIP (pobieranie)</span>
        <span class="badge bg-secondary">Menedżer kopii zapasowych (isBackupManager)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Tworzy archiwum ZIP całego folderu <code>data</code> witryny i wysyła je do przeglądarki jako plik do
        pobrania. Jest to trasa wywoływana przez przycisk strony kopii zapasowej.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Menedżer kopii zapasowych</strong> (nadawanym przez grupę). Najpierw
        sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w
        przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest
        logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak. Nazwa pliku wpisana w formularzu jest stosowana przez przeglądarkę podczas zapisu; serwer zawsze
        wysyła archiwum pod nazwą <code>MyClub-data.zip</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Odpowiedzią jest plik (<code>application/zip</code>), nigdy niebuforowany. Archiwum zawiera każdy
        plik folderu <code>data</code> wraz z jego względną ścieżką.</li><li>Pliki już skompresowane (obrazy, filmy, PDF, ZIP) są
        zapisywane bez zmian, aby oszczędzić czas; pozostałe są kompresowane.</li><li>Data ostatniej kopii (UTC) jest zapisywana w
        metadanych witryny <em>przed</em> rozpoczęciem transferu, a pobranie pojawia się w historii strony kopii
        zapasowej.</li><li>Limit czasu wykonania jest zniesiony, ponieważ duża witryna może wymagać długiego przetwarzania. Plik
        tymczasowy jest zawsze usuwany na końcu, nawet jeśli przeglądarka przerwie pobieranie.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Archiwum jest odrzucane z błędem serwera, jeśli folderu <code>data</code> nie można znaleźć lub jest
        pusty, nie można utworzyć pliku tymczasowego albo nie można dodać pliku do archiwum.</li><li>Archiwum zawiera wszystko, co
        jest w folderze <code>data</code>, w tym potencjalnie dane osobowe: przechowuj je w bezpiecznym miejscu.</li><li>Ponieważ
        data jest zapisywana przed transferem, pobieranie przerwane przez przeglądarkę nadal aktualizuje datę „ostatniej kopii
        zapasowej”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.showBackupForm">Strona kopii zapasowej
        (/backupAll)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.BackupController.showBackupFormHelp',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Backup Manager (isBackupManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the backup page, in the language of the current user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Backup Manager</strong> authorization (granted through a group). The page checks
        the HTTP method first (GET only, otherwise <em>405 Method Not Allowed</em>), then the authorization (otherwise <em>403
        Forbidden</em>). A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in
        automatically and sent back to the requested page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/backupAll</code> and a back button that
        returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.showBackupForm">Backup page (/backupAll)</a></li></ul>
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
        <span class="badge bg-secondary">Gestionnaire de sauvegardes (isBackupManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page de sauvegarde, dans la langue de l’utilisateur courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Gestionnaire de sauvegardes</strong> (attribuée via un
        groupe). La méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Méthode non autorisée</em>), puis
        l’autorisation (sinon <em>403 Accès interdit</em>). Un visiteur non connecté mais disposant d’un cookie « se souvenir de
        moi » valide est connecté automatiquement puis renvoyé vers la page demandée.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/backupAll</code> et un bouton de retour
        vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.showBackupForm">Page de sauvegarde (/backupAll)</a></li></ul>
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
        <span class="badge bg-secondary">Menedżer kopii zapasowych (isBackupManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony kopii zapasowej w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Menedżer kopii zapasowych</strong> (nadawanym przez grupę). Najpierw
        sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), a następnie uprawnienie (w
        przeciwnym razie <em>403 Forbidden</em>). Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest
        logowany automatycznie i przekierowywany z powrotem na żądaną stronę.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/backupAll</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/BackupController.showBackupForm">Strona kopii zapasowej
        (/backupAll)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 120;
    }
}
