<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V142ToV143Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Breaking news: table and translations
CREATE TABLE "BreakingNews" (
    "Id"             INTEGER PRIMARY KEY,
    "Title"          TEXT    NOT NULL,
    "Content"        TEXT    NOT NULL,
    "CreatedBy"      INTEGER NOT NULL,
    "StartTime"      TEXT    NOT NULL,
    "Duration"       INTEGER NOT NULL CHECK ("Duration" >= 1),
    "IdGroup"        INTEGER DEFAULT NULL,
    "OnlyForMembers" INTEGER NOT NULL DEFAULT 1 CHECK ("OnlyForMembers" IN (0, 1)),
    "Probability"    INTEGER NOT NULL DEFAULT 1 CHECK ("Probability" BETWEEN 1 AND 1000),
    "MaxDisplays"    INTEGER NOT NULL DEFAULT 1 CHECK ("MaxDisplays" >= 1),
    FOREIGN KEY ("CreatedBy") REFERENCES "Member" ("Id"),
    FOREIGN KEY ("IdGroup")   REFERENCES "Group" ("Id")
);

-- IdIndividual is NULL for the anonymous visitors, counted together
CREATE TABLE "BreakingNewsIndividual" (
    "IdBreakingNews" INTEGER NOT NULL,
    "IdIndividual"   INTEGER DEFAULT NULL,
    "AttemptCount"   INTEGER NOT NULL DEFAULT 0,
    "DisplayCount"   INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY ("IdBreakingNews") REFERENCES "BreakingNews" ("Id") ON DELETE CASCADE,
    FOREIGN KEY ("IdIndividual")   REFERENCES "Individual" ("Id") ON DELETE CASCADE
);

CREATE UNIQUE INDEX "UX_BreakingNewsIndividual"
    ON "BreakingNewsIndividual" ("IdBreakingNews", IFNULL("IdIndividual", 0));

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('navbar.redactor.breaking_news', 'Breaking news', 'Breaking News', 'Wiadomości z ostatniej chwili'),
('breaking_news.title', 'Breaking news', 'Breaking News', 'Wiadomości z ostatniej chwili'),
('breaking_news.label', 'Breaking news', 'Flash info', 'Z ostatniej chwili'),
('breaking_news.empty', 'No breaking news yet.', 'Aucune Breaking News pour le moment.', 'Brak wiadomości.'),
('breaking_news.field.title', 'Title', 'Titre', 'Tytuł'),
('breaking_news.field.content', 'Content', 'Contenu', 'Treść'),
('breaking_news.field.start_time', 'Start', 'Début', 'Początek'),
('breaking_news.field.duration', 'Duration', 'Durée', 'Czas trwania'),
('breaking_news.field.group', 'Group', 'Groupe', 'Grupa'),
('breaking_news.field.no_group', 'No group', 'Aucun groupe', 'Brak grupy'),
('breaking_news.field.members_only', 'Members only', 'Réservée aux membres', 'Tylko dla członków'),
('breaking_news.field.probability', 'Probability', 'Probabilité', 'Prawdopodobieństwo'),
('breaking_news.field.max_displays', 
    'Maximum displays per visitor', 
    'Affichages maximum par visiteur', 
    'Maksymalna liczba wyświetleń na odwiedzającego'),('breaking_news.unit.seconds', 'seconds', 'secondes', 'sekundy'),
('breaking_news.unit.minutes', 'minutes', 'minutes', 'minuty'),
('breaking_news.unit.hours', 'hours', 'heures', 'godziny'),
('breaking_news.unit.days', 'days', 'jours', 'dni'),
('breaking_news.col.individual', 'Person', 'Personne', 'Osoba'),
('breaking_news.anonymous', 'Anonymous visitors', 'Visiteurs anonymes', 'Anonimowi odwiedzający'),
('breaking_news.col.status', 'Status', 'État', 'Stan'),
('breaking_news.col.visibility', 'Visibility', 'Visibilité', 'Widoczność'),
('breaking_news.col.author', 'Author', 'Auteur', 'Autor'),
('breaking_news.col.attempts', 'Attempts', 'Tentatives', 'Próby'),
('breaking_news.col.displays', 'Displays', 'Affichages', 'Wyświetlenia'),
('breaking_news.status.scheduled', 'Scheduled', 'Programmée', 'Zaplanowana'),
('breaking_news.status.active', 'On air', 'En cours', 'Aktywna'),
('breaking_news.status.ended', 'Ended', 'Terminée', 'Zakończona'),
('breaking_news.visibility.public', 'Public', 'Publique', 'Publiczna'),
('breaking_news.visibility.members', 'Members', 'Membres', 'Członkowie'),
('breaking_news.error.invalid', 
    'Invalid breaking news data.', 
    'Données de la Breaking News invalides.', 
    'Nieprawidłowe dane wiadomości.'),
('breaking_news.js.content_required', 
    'The content is required.', 
    'Le contenu est obligatoire.', 
    'Treść jest wymagana.'),
('breaking_news.js.delete_confirm', 'Delete this breaking news?', 'Supprimer cette Breaking News ?', 'Usunąć tę wiadomość?'),
('Help_/breakingNews', '
<div class="container">
    <h2>Breaking news</h2>
    <p>A breaking news is shown for one minute before the home page, during its publication period, 
        with a 1/n probability and a limited number of displays per visitor (counted in a cookie). 
        Only its author can edit or delete it.
    </p>
</div>', '
<div class="container">
    <h2>Breaking News</h2>
    <p>Une Breaking News est affichée une minute avant la page d’accueil, 
        pendant sa période de publication, 
        avec une probabilité de 1/n et un nombre limité d’affichages par visiteur (comptés dans un cookie). 
        Seul son auteur peut la modifier ou la supprimer.
    </p>
</div>', '
<div class="container">
    <h2>Wiadomości z ostatniej chwili</h2>
    <p>Wiadomość jest wyświetlana przez minutę przed stroną główną, w okresie publikacji, 
        z prawdopodobieństwem 1/n i ograniczoną liczbą wyświetleń na odwiedzającego (liczoną w pliku cookie). 
        Tylko autor może ją edytować lub usunąć.
    </p>
</div>');

-- Route help of BreakingNewsController, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.BreakingNewsController.index',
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
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Lists the breaking news with their settings and statistics.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). 
        The HTTP method is checked first (GET only, otherwise <em>405 Method Not Allowed</em>), 
        then the authorization (otherwise <em>403 Forbidden</em>). 
        A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0">
        <li>A table of every breaking news, most recent start first: title, start, duration, status (scheduled, on air, ended), 
          visibility, author, probability, maximum displays, attempts and displays.
        </li>
        <li>A button unfolds the statistics per person; anonymous visitors are counted together.</li>
        <li>The + button opens the creation form. Only the author sees the edit and delete buttons.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>On the home page, a drawn breaking news is shown for one minute before the page itself.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::create">GET /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::help">GET /breakingNews/help</a></li>
      </ul>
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
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Liste les Breaking News avec leurs réglages et leurs statistiques.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Redactor</strong> (accordée par un groupe). 
        La méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Method Not Allowed</em>), 
        puis l’autorisation (sinon <em>403 Forbidden</em>). 
        Un visiteur non connecté qui possède un cookie « se souvenir de moi » valide est connecté automatiquement.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0">
        <li>Un tableau de toutes les Breaking News, début le plus récent en premier : titre, début, durée, état (programmée, en cours, 
          terminée), visibilité, auteur, probabilité, affichages maximum, tentatives et affichages.
        </li>
        <li>Un bouton déplie les statistiques par personne ; les visiteurs anonymes sont cumulés.</li>
        <li>Le bouton + ouvre le formulaire de création. Seul l’auteur voit les boutons de modification et de suppression.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Sur la page d’accueil, une Breaking News tirée au sort est affichée une minute avant la page elle-même.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::create">GET /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::help">GET /breakingNews/help</a></li>
      </ul>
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
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla listę wiadomości z ich ustawieniami i statystykami.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redactor</strong> (przyznawanym przez grupę). 
        Najpierw sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), 
        następnie uprawnienie (w przeciwnym razie <em>403 Forbidden</em>). 
        Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: żadnego parametru URL ani pola formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0">
        <li>Tabela wszystkich wiadomości, od najnowszej daty rozpoczęcia: tytuł, początek, czas trwania, 
          stan (zaplanowana, aktywna, zakończona), widoczność, autor, prawdopodobieństwo, maksymalna liczba wyświetleń, 
          próby i wyświetlenia.</li><li>Przycisk rozwija statystyki dla poszczególnych osób; anonimowi odwiedzający są liczeni razem.</li>
        <li>Przycisk + otwiera formularz tworzenia. Tylko autor widzi przyciski edycji i usuwania.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Na stronie głównej wylosowana wiadomość jest wyświetlana przez minutę przed samą stroną.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::create">GET /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::help">GET /breakingNews/help</a></li>
      </ul>
    </div>
  </div>
</div>'),
('designer.routes.help.BreakingNewsController.help',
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
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the help of the breaking news page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). 
        The HTTP method is checked first (GET only, otherwise <em>405 Method Not Allowed</em>), 
        then the authorization (otherwise <em>403 Forbidden</em>). 
        A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The help text is shown in the current language; it is reached with the ? icon of the navigation bar.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>This page changes nothing.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li></ul>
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
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’aide de la page des Breaking News.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Redactor</strong> (accordée par un groupe). 
        La méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Method Not Allowed</em>), 
        puis l’autorisation (sinon <em>403 Forbidden</em>). 
        Un visiteur non connecté qui possède un cookie « se souvenir de moi » valide est connecté automatiquement.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0">
        <li>Le texte d’aide est affiché dans la langue courante ; on y accède par l’icône ? de la barre de navigation.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Cette page ne modifie rien.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li></ul>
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
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla pomoc strony wiadomości.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redactor</strong> (przyznawanym przez grupę). 
        Najpierw sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), 
        następnie uprawnienie (w przeciwnym razie <em>403 Forbidden</em>). 
        Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie.
    </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: żadnego parametru URL ani pola formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Tekst pomocy jest wyświetlany w bieżącym języku; prowadzi do niego ikona ? na pasku nawigacji.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Ta strona niczego nie zmienia.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.BreakingNewsController.create',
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
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the empty form of a new breaking news.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). 
        The HTTP method is checked first (GET only, otherwise <em>405 Method Not Allowed</em>), 
        then the authorization (otherwise <em>403 Forbidden</em>). 
        A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter and no form field.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0">
        <li>By default the news starts now, lasts 1 day, is reserved to members, 
          has a probability of 1/1 and is shown once.</li><li>Nothing is saved until the form is submitted.
        </li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>The content is checked by the browser before the form is sent.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::insert">POST /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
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
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche le formulaire vide d’une nouvelle Breaking News.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Redactor</strong> (accordée par un groupe). 
        La méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Method Not Allowed</em>), 
        puis l’autorisation (sinon <em>403 Forbidden</em>). 
        Un visiteur non connecté qui possède un cookie « se souvenir de moi » valide est connecté automatiquement.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : ni paramètre d’URL ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0">
        <li>Par défaut, la news commence maintenant, dure 1 jour, est réservée aux membres, 
          a une probabilité de 1/1 et s’affiche une fois.
        </li>
        <li>Rien n’est enregistré tant que le formulaire n’est pas validé.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Le contenu est contrôlé par le navigateur avant l’envoi du formulaire.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::insert">POST /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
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
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla pusty formularz nowej wiadomości.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redactor</strong> (przyznawanym przez grupę). 
        Najpierw sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), 
        następnie uprawnienie (w przeciwnym razie <em>403 Forbidden</em>). 
        Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: żadnego parametru URL ani pola formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0">
        <li>Domyślnie wiadomość zaczyna się teraz, trwa 1 dzień, jest tylko dla członków, 
          ma prawdopodobieństwo 1/1 i wyświetla się raz.</li><li>Nic nie jest zapisywane, dopóki formularz nie zostanie wysłany.
        </li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Treść jest sprawdzana przez przeglądarkę przed wysłaniem formularza.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::insert">POST /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
    </div>
  </div>
</div>'),
('designer.routes.help.BreakingNewsController.insert',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves a new breaking news written by the signed-in member.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). 
        The HTTP method is checked first (POST only, otherwise <em>405 Method Not Allowed</em>), 
        then the authorization (otherwise <em>403 Forbidden</em>). 
        A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>title</code>, <code>content</code> (HTML), <code>startTime</code> (local time), 
        <code>duration</code> (1 to 100000) with <code>durationUnit</code> (seconds, minutes, hours, days), 
        <code>idGroup</code> (optional), <code>membersOnly</code> (checkbox), <code>probability</code> (n of 1/n, 1 to 1000), 
        <code>maxDisplays</code> (1 to 1000).
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The duration is stored in seconds.</li><li>The browser is then redirected to the list.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Invalid or missing data gives <em>400 Bad Request</em> and nothing is saved.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::create">GET /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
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
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre une nouvelle Breaking News rédigée par le membre connecté.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Redactor</strong> (accordée par un groupe). 
        La méthode HTTP est vérifiée en premier (POST uniquement, sinon <em>405 Method Not Allowed</em>), 
        puis l’autorisation (sinon <em>403 Forbidden</em>). 
        Un visiteur non connecté qui possède un cookie « se souvenir de moi » valide est connecté automatiquement.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>title</code>, <code>content</code> (HTML), <code>startTime</code> (heure locale), 
        <code>duration</code> (1 à 100000) avec <code>durationUnit</code> (secondes, minutes, heures, jours), 
        <code>idGroup</code> (facultatif), <code>membersOnly</code> (case à cocher), <code>probability</code> (le n de 1/n, 1 à 1000), 
        <code>maxDisplays</code> (1 à 1000).
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>La durée est enregistrée en secondes.</li><li>Le navigateur est ensuite redirigé vers la liste.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Des données invalides ou manquantes provoquent <em>400 Bad Request</em> et rien n’est enregistré.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::create">GET /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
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
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje nową wiadomość napisaną przez zalogowanego członka.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redactor</strong> (przyznawanym przez grupę). 
        Najpierw sprawdzana jest metoda HTTP (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), 
        następnie uprawnienie (w przeciwnym razie <em>403 Forbidden</em>). 
        Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>title</code>, <code>content</code> (HTML), <code>startTime</code> (czas lokalny), 
        <code>duration</code> (od 1 do 100000) z <code>durationUnit</code> (sekundy, minuty, godziny, dni), 
        <code>idGroup</code> (opcjonalnie), <code>membersOnly</code> (pole wyboru), <code>probability</code> (n z 1/n, od 1 do 1000), 
        <code>maxDisplays</code> (od 1 do 1000).
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0">
        <li>Czas trwania jest zapisywany w sekundach.</li>
        <li>Następnie przeglądarka jest przekierowywana na listę.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieprawidłowe lub brakujące dane powodują <em>400 Bad Request</em> i nic nie jest zapisywane.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::create">GET /breakingNews/create</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
    </div>
  </div>
</div>'),
('designer.routes.help.BreakingNewsController.edit',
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
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the form of an existing breaking news.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). 
        The HTTP method is checked first (GET only, otherwise <em>405 Method Not Allowed</em>), 
        then the authorization (otherwise <em>403 Forbidden</em>). 
        A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (URL): number of the breaking news.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The form is filled with the saved values; the duration uses the largest unit without remainder.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>An unknown breaking news, or one written by another member, gives <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::update">POST /breakingNews/edit/{id}</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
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
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche le formulaire d’une Breaking News existante.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Redactor</strong> (accordée par un groupe). 
        La méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405 Method Not Allowed</em>), 
        puis l’autorisation (sinon <em>403 Forbidden</em>). 
        Un visiteur non connecté qui possède un cookie « se souvenir de moi » valide est connecté automatiquement.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (URL) : numéro de la Breaking News.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0">
        <li>Le formulaire est rempli avec les valeurs enregistrées ; la durée utilise la plus grande unité sans reste.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Une Breaking News inconnue, ou rédigée par un autre membre, provoque <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::update">POST /breakingNews/edit/{id}</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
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
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla formularz istniejącej wiadomości.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redactor</strong> (przyznawanym przez grupę). 
        Najpierw sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405 Method Not Allowed</em>), 
        następnie uprawnienie (w przeciwnym razie <em>403 Forbidden</em>). 
        Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (URL): numer wiadomości.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Formularz jest wypełniony zapisanymi wartościami; czas trwania używa największej jednostki bez reszty.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieistniejąca wiadomość lub wiadomość innego autora powoduje <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0">
       <li><a href="/routes/help/BreakingNewsController::update">POST /breakingNews/edit/{id}</a></li>
       <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
    </div>
  </div>
</div>'),
('designer.routes.help.BreakingNewsController.update',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves the changes of a breaking news.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). 
        The HTTP method is checked first (POST only, otherwise <em>405 Method Not Allowed</em>), 
        then the authorization (otherwise <em>403 Forbidden</em>). 
        A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (URL): number of the breaking news. <code>title</code>, <code>content</code> (HTML), 
        <code>startTime</code> (local time), <code>duration</code> (1 to 100000) with <code>durationUnit</code> 
        (seconds, minutes, hours, days), <code>idGroup</code> (optional), <code>membersOnly</code> (checkbox), 
        <code>probability</code> (n of 1/n, 1 to 1000), <code>maxDisplays</code> (1 to 1000).
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0">
        <li>The statistics are kept, so a person who already reached the maximum does not see the news again unless that maximum is 
          raised.
        </li>
        <li>The browser is then redirected to the list.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0">
        <li>An unknown breaking news, or one written by another member, gives <em>403 Forbidden</em>. 
          Invalid or missing data gives <em>400 Bad Request</em> and nothing is saved.
        </li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::edit">GET /breakingNews/edit/{id}</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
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
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre les modifications d’une Breaking News.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Redactor</strong> (accordée par un groupe). 
        La méthode HTTP est vérifiée en premier (POST uniquement, sinon <em>405 Method Not Allowed</em>), 
        puis l’autorisation (sinon <em>403 Forbidden</em>). 
        Un visiteur non connecté qui possède un cookie « se souvenir de moi » valide est connecté automatiquement.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (URL) : numéro de la Breaking News. <code>title</code>, 
        <code>content</code> (HTML), <code>startTime</code> (heure locale), <code>duration</code> 
        (1 à 100000) avec <code>durationUnit</code> (secondes, minutes, heures, jours), 
        <code>idGroup</code> (facultatif), <code>membersOnly</code> (case à cocher), 
        <code>probability</code> (le n de 1/n, 1 à 1000), <code>maxDisplays</code> (1 à 1000).
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0">
        <li>Les statistiques sont conservées : une personne ayant atteint le maximum ne revoit pas la news, 
          sauf si ce maximum est augmenté.
        </li>
        <li>Le navigateur est ensuite redirigé vers la liste.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0">
        <li>Une Breaking News inconnue, ou rédigée par un autre membre, provoque <em>403 Forbidden</em>. 
          Des données invalides ou manquantes provoquent <em>400 Bad Request</em> et rien n’est enregistré.
        </li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::edit">GET /breakingNews/edit/{id}</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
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
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje zmiany wiadomości.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redactor</strong> (przyznawanym przez grupę). 
        Najpierw sprawdzana jest metoda HTTP (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), 
        następnie uprawnienie (w przeciwnym razie <em>403 Forbidden</em>). 
        Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (URL): numer wiadomości. <code>title</code>, <code>content</code> (HTML), 
        <code>startTime</code> (czas lokalny), <code>duration</code> 
        (od 1 do 100000) z <code>durationUnit</code> (sekundy, minuty, godziny, dni), 
        <code>idGroup</code> (opcjonalnie), <code>membersOnly</code> (pole wyboru), 
        <code>probability</code> (n z 1/n, od 1 do 1000), <code>maxDisplays</code> (od 1 do 1000).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0">
        <li>Statystyki są zachowywane: osoba, która osiągnęła limit, nie zobaczy wiadomości ponownie, 
            chyba że limit zostanie zwiększony.</li>
        <li>Następnie przeglądarka jest przekierowywana na listę.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0">
        <li>Nieistniejąca wiadomość lub wiadomość innego autora powoduje <em>403 Forbidden</em>. 
            Nieprawidłowe lub brakujące dane powodują <em>400 Bad Request</em> i nic nie jest zapisywane.
        </li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0">
        <li><a href="/routes/help/BreakingNewsController::edit">GET /breakingNews/edit/{id}</a></li>
        <li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li>
      </ul>
    </div>
  </div>
</div>'),
('designer.routes.help.BreakingNewsController.delete',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Deletes a breaking news.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization (granted through a group). 
        The HTTP method is checked first (POST only, otherwise <em>405 Method Not Allowed</em>), 
        then the authorization (otherwise <em>403 Forbidden</em>). 
        A visitor who is not signed in but has a valid &ldquo;remember me&rdquo; cookie is signed in automatically.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (URL): number of the breaking news.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0">
        <li>The breaking news and its statistics are deleted, then the browser is redirected to the list.</li>
        <li>A confirmation is asked before the request is sent.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>An unknown breaking news, or one written by another member, gives <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li></ul>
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
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Supprime une Breaking News.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Redactor</strong> (accordée par un groupe). 
        La méthode HTTP est vérifiée en premier (POST uniquement, sinon <em>405 Method Not Allowed</em>), 
        puis l’autorisation (sinon <em>403 Forbidden</em>). 
        Un visiteur non connecté qui possède un cookie « se souvenir de moi » valide est connecté automatiquement.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (URL) : numéro de la Breaking News.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0">
        <li>La Breaking News et ses statistiques sont supprimées, puis le navigateur est redirigé vers la liste.</li>
        <li>Une confirmation est demandée avant l’envoi de la requête.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Une Breaking News inconnue, ou rédigée par un autre membre, provoque <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li></ul>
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
        <span class="badge bg-info text-dark">Redirect</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Usuwa wiadomość.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redactor</strong> (przyznawanym przez grupę). 
        Najpierw sprawdzana jest metoda HTTP (tylko POST, w przeciwnym razie <em>405 Method Not Allowed</em>), 
        następnie uprawnienie (w przeciwnym razie <em>403 Forbidden</em>). 
        Niezalogowany odwiedzający z ważnym plikiem cookie „zapamiętaj mnie” jest logowany automatycznie.
      </p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (URL): numer wiadomości.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0">
        <li>Wiadomość i jej statystyki są usuwane, a przeglądarka jest przekierowywana na listę.</li>
        <li>Przed wysłaniem żądania wymagane jest potwierdzenie.</li>
      </ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Nieistniejąca wiadomość lub wiadomość innego autora powoduje <em>403 Forbidden</em>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/BreakingNewsController::index">GET /breakingNews</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 143;
    }
}
