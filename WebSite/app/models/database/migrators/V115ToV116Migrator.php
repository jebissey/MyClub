<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V115ToV116Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Contextual help of the articles crosstab page (editors vs audience)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_ArticleCrosstab','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Editors vs audience</span>
    </div>
    <div class="card-body">
      <p>This table counts the published articles of the selected period, by editor and by audience.</p>
      <dl class="mb-0">
        <dt>Period</dt>
        <dd>Day, week, month (default), quarter or year. The dates of the selected period are shown above the table.
            An article is counted according to its last update date.</dd>
        <dt>Columns</dt>
        <dd>One column per editor (name and nickname).</dd>
        <dt>Rows</dt>
        <dd>The audience of the articles: the group an article is restricted to, otherwise all visitors or only the club members.</dd>
        <dt>Cells</dt>
        <dd>Number of published articles. A dash means that there is none. Drafts are not counted.</dd>
        <dt>Totals</dt>
        <dd>The last column adds up each audience, the last row adds up each editor,
          and the bottom right figure is the total number of articles.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Rédacteurs vs audience</span>
    </div>
    <div class="card-body">
      <p>Ce tableau compte les articles publiés de la période choisie, par rédacteur et par audience.</p>
      <dl class="mb-0">
        <dt>Période</dt>
        <dd>Jour, semaine, mois (par défaut), trimestre ou an. Les dates de la période choisie sont affichées au-dessus du tableau.
            Un article est compté selon sa date de dernière modification.</dd>
        <dt>Colonnes</dt>
        <dd>Une colonne par rédacteur (nom et pseudo).</dd>
        <dt>Lignes</dt>
        <dd>L''audience des articles : le groupe auquel un article est réservé,
          sinon tous les visiteurs ou seulement les membres du club.</dd>
        <dt>Cellules</dt>
        <dd>Nombre d''articles publiés. Un tiret signifie qu''il n''y en a aucun. Les brouillons ne sont pas comptés.</dd>
        <dt>Totaux</dt>
        <dd>La dernière colonne additionne chaque audience, la dernière ligne additionne chaque rédacteur,
          et le chiffre en bas à droite est le nombre total d''articles.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Redaktorzy a odbiorcy</span>
    </div>
    <div class="card-body">
      <p>Ta tabela zlicza artykuły opublikowane w wybranym okresie, według redaktora i odbiorców.</p>
      <dl class="mb-0">
        <dt>Okres</dt>
        <dd>Dzień, tydzień, miesiąc (domyślnie), kwartał lub rok. Daty wybranego okresu są wyświetlane nad tabelą.
            Artykuł jest liczony według daty ostatniej modyfikacji.</dd>
        <dt>Kolumny</dt>
        <dd>Jedna kolumna na redaktora (imię, nazwisko i pseudonim).</dd>
        <dt>Wiersze</dt>
        <dd>Odbiorcy artykułów: grupa, do której artykuł jest ograniczony,
          w przeciwnym razie wszyscy odwiedzający lub tylko członkowie klubu.</dd>
        <dt>Komórki</dt>
        <dd>Liczba opublikowanych artykułów. Kreska oznacza brak artykułów. Wersje robocze nie są liczone.</dd>
        <dt>Sumy</dt>
        <dd>Ostatnia kolumna sumuje każdą grupę odbiorców, ostatni wiersz sumuje każdego redaktora,
          a liczba w prawym dolnym rogu to łączna liczba artykułów.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the articles crosstab help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.ArticleStatisticsController.help','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Designer (isDesigner)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the editors vs audience page (/articles/crosstab).
        Reads the help text Help_ArticleCrosstab.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page rédacteurs vs audience (/articles/crosstab).
        Lit le texte d''aide Help_ArticleCrosstab.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony redaktorzy a odbiorcy (/articles/crosstab).
        Odczytuje tekst pomocy Help_ArticleCrosstab.</p>
    </div>
  </div>
</div>');

-- Contextual help of the availability statistics page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_Availabilies','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Availability statistics</span>
    </div>
    <div class="card-body">
      <p>This page shows when the members are available and when they actually take part in events.</p>
      <dl class="mb-0">
        <dt>Response rate</dt>
        <dd>Number of members who have entered their availability, out of the total number of members.</dd>
        <dt>Breakdown by time slot</dt>
        <dd>For each day of the week, the percentage of members who declared themselves available in the morning,
          in the afternoon and in the evening.</dd>
        <dt>Actual participation by time slot</dt>
        <dd>Participants registered in the events of the chosen period, for each day of the week and time slot.
            Choose the start date and the period (1 week, 5 weeks, 3, 6 or 9 months, 1 year), then click Apply.
            Without a start date, the period ends today.</dd>
        <dt>Average / Total</dt>
        <dd>Total is the number of participants. Average is the number of participants per event held in that slot.
            Each bar shows the total, with the average in brackets.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Statistiques de disponibilité</span>
    </div>
    <div class="card-body">
      <p>Cette page montre quand les membres sont disponibles et quand ils participent réellement aux événements.</p>
      <dl class="mb-0">
        <dt>Taux de réponses</dt>
        <dd>Nombre de membres ayant renseigné leurs disponibilités, sur le nombre total de membres.</dd>
        <dt>Répartition par créneau</dt>
        <dd>Pour chaque jour de la semaine, le pourcentage de membres qui se déclarent disponibles le matin, l''après-midi et le soir.</dd>
        <dt>Participation effective par créneau</dt>
        <dd>Participants inscrits aux événements de la période choisie, pour chaque jour de la semaine et chaque créneau.
            Choisissez la date de début et la période (1 semaine, 5 semaines, 3, 6 ou 9 mois, 1 an), puis cliquez sur Appliquer.
            Sans date de début, la période se termine aujourd''hui.</dd>
        <dt>Moyenne / Total</dt>
        <dd>Total est le nombre de participants. Moyenne est le nombre de participants par événement organisé sur ce créneau.
            Chaque barre affiche le total, avec la moyenne entre parenthèses.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Statystyki dostępności</span>
    </div>
    <div class="card-body">
      <p>Ta strona pokazuje, kiedy członkowie są dostępni i kiedy faktycznie uczestniczą w wydarzeniach.</p>
      <dl class="mb-0">
        <dt>Wskaźnik odpowiedzi</dt>
        <dd>Liczba członków, którzy podali swoją dostępność, w stosunku do łącznej liczby członków.</dd>
        <dt>Rozkład według przedziałów czasowych</dt>
        <dd>Dla każdego dnia tygodnia: odsetek członków, którzy zadeklarowali dostępność rano, po południu i wieczorem.</dd>
        <dt>Faktyczny udział według przedziałów czasowych</dt>
        <dd>Uczestnicy zapisani na wydarzenia z wybranego okresu, dla każdego dnia tygodnia i przedziału czasowego.
            Wybierz datę początkową i okres (1 tydzień, 5 tygodni, 3, 6 lub 9 miesięcy, 1 rok), a następnie kliknij Zastosuj.
            Bez daty początkowej okres kończy się dzisiaj.</dd>
        <dt>Średnia / Suma</dt>
        <dd>Suma to liczba uczestników. Średnia to liczba uczestników na wydarzenie zorganizowane w danym przedziale.
            Każdy słupek pokazuje sumę, a średnią w nawiasie.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the availability statistics help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.EventAvailabilitiesController.help','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the availability statistics page (/availabilities).
        Reads the help text Help_Availabilies.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page des statistiques de disponibilité (/availabilities).
        Lit le texte d''aide Help_Availabilies.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">EventManager (isEventManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony statystyk dostępności (/availabilities).
        Odczytuje tekst pomocy Help_Availabilies.</p>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the access gate
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.AccessGateController.go','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Intermediate page behind the links of the pages that list URIs (top pages, top articles).
        Parameter uri: a path of this site.
        Tests whether the connected user may open the page, without running it: when allowed the user is redirected to the page,
        otherwise a dialog box tells that the access is refused.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Page intermédiaire derrière les liens des pages qui listent des URI (top des pages,
        top des articles). Paramètre uri : un chemin de ce site.
        Teste si l''utilisateur connecté peut ouvrir la page, sans l''exécuter :
        si l''accès est possible l''utilisateur est redirigé vers la page,
        sinon une boîte de dialogue indique que l''accès est refusé.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Strona pośrednia za odnośnikami stron wyświetlających listy adresów URI (najczęściej odwiedzane strony i artykuły).
      Parametr uri: ścieżka tej witryny.
        Sprawdza, czy zalogowany użytkownik może otworzyć stronę, bez jej wykonywania: gdy dostęp jest możliwy,
        użytkownik jest przekierowywany na stronę,
        w przeciwnym razie okno dialogowe informuje o odmowie dostępu.</p>
    </div>
  </div>
</div>');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('common.link_modal.title',
    'Link to the page',
    'Lien vers la page',
    'Link do strony'),
('common.link_modal.warning_403',
    'This link may lead to a 403 error if you do not have access rights to this page.',
    'Ce lien peut conduire à une erreur 403 si vous n''avez pas les droits d''accès à cette page.',
    'Ten link może prowadzić do błędu 403, jeśli nie masz uprawnień dostępu do tej strony.'),
('common.link_modal.open', 'Open the link', 'Ouvrir le lien', 'Otwórz link'),
('common.link_modal.close', 'Close', 'Fermer', 'Zamknij');


-- ============================================================
-- Help pages for the 18 routes that were missing their help text
-- (test: testEveryDeclaredRouteHasAHelpText)
-- Each route gets two keys:
--   1. Help_*  — the full contextual help content shown on the page
--   2. designer.routes.help.<Class>.<method> — the short label
--      shown by the eye-icon link in the /routes table
-- ============================================================

-- Contextual help of the /backupAll page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_BackupForm','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Backup</span>
    </div>
    <div class="card-body">
      <p>This page lets you download a full backup of the site data as a ZIP archive.</p>
      <dl class="mb-0">
        <dt>File name</dt>
        <dd>The name of the ZIP archive to download. The .zip suffix is added automatically.</dd>
        <dt>Last backup</dt>
        <dd>The date of the last backup that was downloaded is shown for reference.</dd>
        <dt>History</dt>
        <dd>The table lists the previous backups, with their date and who ran them.</dd>
        <dt>Archive content</dt>
        <dd>The ZIP archive contains the entire data directory of the site.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Sauvegarde</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de télécharger une sauvegarde complète des données du site sous forme d''archive ZIP.</p>
      <dl class="mb-0">
        <dt>Nom du fichier</dt>
        <dd>Le nom de l''archive ZIP à télécharger. Le suffixe .zip est ajouté automatiquement.</dd>
        <dt>Dernière sauvegarde</dt>
        <dd>La date de la dernière sauvegarde téléchargée est affichée pour information.</dd>
        <dt>Historique</dt>
        <dd>Le tableau liste les sauvegardes précédentes, avec leur date et l''auteur.</dd>
        <dt>Contenu de l''archive</dt>
        <dd>L''archive ZIP contient la totalité du répertoire data du site.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Kopia zapasowa</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala pobrać pełną kopię zapasową danych witryny jako archiwum ZIP.</p>
      <dl class="mb-0">
        <dt>Nazwa pliku</dt>
        <dd>Nazwa archiwum ZIP do pobrania. Sufiks .zip jest dodawany automatycznie.</dd>
        <dt>Ostatnia kopia zapasowa</dt>
        <dd>Data ostatniej pobranej kopii zapasowej jest wyświetlana dla informacji.</dd>
        <dt>Historia</dt>
        <dd>Tabela zawiera listę poprzednich kopii zapasowych, z datą i autorem.</dd>
        <dt>Zawartość archiwum</dt>
        <dd>Archiwum ZIP zawiera cały katalog danych witryny.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /backupAll/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.BackupController.showBackupFormHelp','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the backup page (/backupAll).
        Reads the help text Help_BackupForm.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page sauvegarde (/backupAll).
        Lit le texte d''aide Help_BackupForm.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony kopii zapasowej (/backupAll).
        Odczytuje tekst pomocy Help_BackupForm.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /design/create page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_DesignCreate','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Create a design</span>
    </div>
    <div class="card-body">
      <p>This page lets you propose a new visual design for the site home page.</p>
      <dl class="mb-0">
        <dt>Name</dt>
        <dd>The name of the design proposal (required).</dd>
        <dt>Detail</dt>
        <dd>A free description of the design.</dd>
        <dt>Navbar</dt>
        <dd>The type of page the design proposes for the home page: an article, an award, or a form to get emails.</dd>
        <dt>Audience</dt>
        <dd>Who can see the design: all visitors, only members, or a specific group.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Créer un design</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de proposer un nouveau design visuel pour la page d''accueil du site.</p>
      <dl class="mb-0">
        <dt>Nom</dt>
        <dd>Le nom de la proposition de design (obligatoire).</dd>
        <dt>Détail</dt>
        <dd>Une description libre du design.</dd>
        <dt>Barre de navigation</dt>
        <dd>Le type de page que le design propose pour l''accueil : un article, un prix, ou un formulaire pour collecter des e-mails.</dd>
        <dt>Audience</dt>
        <dd>Qui peut voir le design : tous les visiteurs, seulement les membres, ou un groupe spécifique.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Utwórz projekt</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala zaproponować nowy projekt wizualny strony głównej witryny.</p>
      <dl class="mb-0">
        <dt>Nazwa</dt>
        <dd>Nazwa propozycji projektu (wymagana).</dd>
        <dt>Szczegół</dt>
        <dd>Dowolny opis projektu.</dd>
        <dt>Pasek nawigacji</dt>
        <dd>Typ strony proponowany przez projekt dla strony głównej: artykuł, nagroda lub formularz zbierający adresy e-mail.</dd>
        <dt>Odbiorcy</dt>
        <dd>Kto może zobaczyć projekt: wszyscy odwiedzający, tylko członkowie lub określona grupa.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /design/create/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.DesignController.showCreateHelp','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the design creation page (/design/create).
        Reads the help text Help_DesignCreate.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Concepteur de l''accueil (isHomeDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page création de design (/design/create).
        Lit le texte d''aide Help_DesignCreate.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony tworzenia projektu (/design/create).
        Odczytuje tekst pomocy Help_DesignCreate.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /needs page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_EventNeeds','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Event needs</span>
    </div>
    <div class="card-body">
      <p>This page manages the catalogue of need types and needs used when organising events.</p>
      <dl class="mb-0">
        <dt>Need types</dt>
        <dd>Categories that group similar needs (for example transport, catering).</dd>
        <dt>Needs</dt>
        <dd>The individual needs that can be assigned to an event (for example a driver, two cakes).</dd>
        <dt>Add / Edit / Delete</dt>
        <dd>The buttons open modal dialogs to create, edit, or delete need types and needs.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Besoins des événements</span>
    </div>
    <div class="card-body">
      <p>Cette page gère le catalogue des types de besoins et des besoins utilisés lors de l''organisation des événements.</p>
      <dl class="mb-0">
        <dt>Types de besoins</dt>
        <dd>Catégories qui regroupent des besoins similaires (par exemple transport, restauration).</dd>
        <dt>Besoins</dt>
        <dd>Les besoins individuels pouvant être assignés à un événement (par exemple un chauffeur, deux gâteaux).</dd>
        <dt>Ajouter / Modifier / Supprimer</dt>
        <dd>Les boutons ouvrent des boîtes de dialogue modales pour créer, modifier ou supprimer les types de besoins et les besoins.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Potrzeby wydarzeń</span>
    </div>
    <div class="card-body">
      <p>Ta strona zarządza katalogiem typów potrzeb i potrzeb używanych podczas organizowania wydarzeń.</p>
      <dl class="mb-0">
        <dt>Typy potrzeb</dt>
        <dd>Kategorie grupujące podobne potrzeby (na przykład transport, wyżywienie).</dd>
        <dt>Potrzeby</dt>
        <dd>Poszczególne potrzeby, które można przypisać do wydarzenia (na przykład kierowca, dwa ciasta).</dd>
        <dt>Dodaj / Edytuj / Usuń</dt>
        <dd>Przyciski otwierają okna dialogowe do tworzenia, edytowania lub usuwania typów potrzeb i potrzeb.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /needs/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.EventNeedController.help','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Event Designer (isEventDesigner)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the event needs page (/needs).
        Reads the help text Help_EventNeeds.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Concepteur d''événements (isEventDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page besoins des événements (/needs).
        Lit le texte d''aide Help_EventNeeds.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Projektant wydarzeń (isEventDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony potrzeb wydarzeń (/needs).
        Odczytuje tekst pomocy Help_EventNeeds.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /eventTypes page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_EventTypes','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Event types</span>
    </div>
    <div class="card-body">
      <p>This page lists all event types. You can create, edit, or deactivate them.</p>
      <dl class="mb-0">
        <dt>Columns</dt>
        <dd>Name, group, and attributes of each event type.</dd>
        <dt>Create</dt>
        <dd>The button above the table opens the creation form.</dd>
        <dt>Edit</dt>
        <dd>The edit link opens the form for the selected event type.</dd>
        <dt>Deactivate</dt>
        <dd>Deleting an event type deactivates it (soft delete) rather than removing it permanently.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Types d''événements</span>
    </div>
    <div class="card-body">
      <p>Cette page liste tous les types d''événements. Vous pouvez les créer, les modifier ou les désactiver.</p>
      <dl class="mb-0">
        <dt>Colonnes</dt>
        <dd>Nom, groupe et attributs de chaque type d''événement.</dd>
        <dt>Créer</dt>
        <dd>Le bouton au-dessus du tableau ouvre le formulaire de création.</dd>
        <dt>Modifier</dt>
        <dd>Le lien de modification ouvre le formulaire du type d''événement sélectionné.</dd>
        <dt>Désactiver</dt>
        <dd>Supprimer un type d''événement le désactive (suppression logique) au lieu de le retirer définitivement.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Typy wydarzeń</span>
    </div>
    <div class="card-body">
      <p>Ta strona zawiera listę wszystkich typów wydarzeń. Można je tworzyć, edytować lub dezaktywować.</p>
      <dl class="mb-0">
        <dt>Kolumny</dt>
        <dd>Nazwa, grupa i atrybuty każdego typu wydarzenia.</dd>
        <dt>Utwórz</dt>
        <dd>Przycisk nad tabelą otwiera formularz tworzenia.</dd>
        <dt>Edytuj</dt>
        <dd>Link edycji otwiera formularz dla wybranego typu wydarzenia.</dd>
        <dt>Dezaktywuj</dt>
        <dd>Usunięcie typu wydarzenia dezaktywuje go (miękkie usunięcie) zamiast trwale go usunąć.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /eventTypes/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.EventTypeController.showEventTypesHelp','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Event Designer (isEventDesigner)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the event types page (/eventTypes).
        Reads the help text Help_EventTypes.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Concepteur d''événements (isEventDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page types d''événements (/eventTypes).
        Lit le texte d''aide Help_EventTypes.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Projektant wydarzeń (isEventDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony typów wydarzeń (/eventTypes).
        Odczytuje tekst pomocy Help_EventTypes.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /eventType/edit page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_EventTypeEdit','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Edit an event type</span>
    </div>
    <div class="card-body">
      <p>This page lets you edit an event type: its name, its group, and its attributes.</p>
      <dl class="mb-0">
        <dt>Name</dt>
        <dd>The name of the event type (required).</dd>
        <dt>Group</dt>
        <dd>The group the event type belongs to.</dd>
        <dt>Attributes</dt>
        <dd>The coloured tags attached to the event type. Select one or more from the list.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Modifier un type d''événement</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de modifier un type d''événement : son nom, son groupe et ses attributs.</p>
      <dl class="mb-0">
        <dt>Nom</dt>
        <dd>Le nom du type d''événement (obligatoire).</dd>
        <dt>Groupe</dt>
        <dd>Le groupe auquel appartient le type d''événement.</dd>
        <dt>Attributs</dt>
        <dd>Les étiquettes colorées attachées au type d''événement. Sélectionnez-en un ou plusieurs dans la liste.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Edytuj typ wydarzenia</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala edytować typ wydarzenia: jego nazwę, grupę i atrybuty.</p>
      <dl class="mb-0">
        <dt>Nazwa</dt>
        <dd>Nazwa typu wydarzenia (wymagana).</dd>
        <dt>Grupa</dt>
        <dd>Grupa, do której należy typ wydarzenia.</dd>
        <dt>Atrybuty</dt>
        <dd>Kolorowe etykiety dołączone do typu wydarzenia. Wybierz jedną lub więcej z listy.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /eventType/edit/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.EventTypeController.showEventTypeEditHelp','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Event Designer (isEventDesigner)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the event type edition page (/eventType/edit).
        Reads the help text Help_EventTypeEdit.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Concepteur d''événements (isEventDesigner)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page édition d''un type d''événement (/eventType/edit).
        Lit le texte d''aide Help_EventTypeEdit.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Projektant wydarzeń (isEventDesigner)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony edycji typu wydarzenia (/eventType/edit).
        Odczytuje tekst pomocy Help_EventTypeEdit.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /export page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_Export','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Export members</span>
    </div>
    <div class="card-body">
      <p>This page lets you export the member list to an ODS spreadsheet.</p>
      <dl class="mb-0">
        <dt>File name</dt>
        <dd>The name of the file to download. The .ods suffix is added automatically.</dd>
        <dt>Columns</dt>
        <dd>The spreadsheet contains the Id, active flag, email, first name, last name, phone, and any custom member fields.</dd>
        <dt>Download</dt>
        <dd>Click the download link to generate and save the ODS file.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Exporter les membres</span>
    </div>
    <div class="card-body">
      <p>Cette page permet d''exporter la liste des membres dans un tableur ODS.</p>
      <dl class="mb-0">
        <dt>Nom du fichier</dt>
        <dd>Le nom du fichier à télécharger. Le suffixe .ods est ajouté automatiquement.</dd>
        <dt>Colonnes</dt>
        <dd>Le tableur contient l''Id, le statut actif, l''e-mail, le prénom, le nom, le téléphone,
          ainsi que les champs personnalisés des membres.</dd>
        <dt>Télécharger</dt>
        <dd>Cliquez sur le lien de téléchargement pour générer et enregistrer le fichier ODS.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Eksportuj członków</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala wyeksportować listę członków do arkusza ODS.</p>
      <dl class="mb-0">
        <dt>Nazwa pliku</dt>
        <dd>Nazwa pliku do pobrania. Sufiks .ods jest dodawany automatycznie.</dd>
        <dt>Kolumny</dt>
        <dd>Arkusz zawiera Id, flagę aktywności, adres e-mail, imię, nazwisko, telefon oraz ewentualne pola niestandardowe członków.</dd>
        <dt>Pobierz</dt>
        <dd>Kliknij link pobierania, aby wygenerować i zapisać plik ODS.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /export/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.ExportController.showExportFormHelp','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Person Manager (isPersonManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the member export page (/export).
        Reads the help text Help_Export.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire des personnes (isPersonManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page export des membres (/export).
        Lit le texte d''aide Help_Export.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer osób (isPersonManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony eksportu członków (/export).
        Odczytuje tekst pomocy Help_Export.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /group/create page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_GroupCreate','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Create a group</span>
    </div>
    <div class="card-body">
      <p>This page lets you create a new group and assign authorisations to it.</p>
      <dl class="mb-0">
        <dt>Name</dt>
        <dd>The name of the group (required).</dd>
        <dt>Self-registration</dt>
        <dd>Whether members can join the group on their own.</dd>
        <dt>Authorisations</dt>
        <dd>The rights granted to the members of the group. The reserved Webmaster authorisation is not offered.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Créer un groupe</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de créer un nouveau groupe et de lui assigner des autorisations.</p>
      <dl class="mb-0">
        <dt>Nom</dt>
        <dd>Le nom du groupe (obligatoire).</dd>
        <dt>Auto-inscription</dt>
        <dd>Indique si les membres peuvent rejoindre le groupe par eux-mêmes.</dd>
        <dt>Autorisations</dt>
        <dd>Les droits accordés aux membres du groupe. L''autorisation réservée Webmaster n''est pas proposée.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Utwórz grupę</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala utworzyć nową grupę i przypisać jej uprawnienia.</p>
      <dl class="mb-0">
        <dt>Nazwa</dt>
        <dd>Nazwa grupy (wymagana).</dd>
        <dt>Samodzielna rejestracja</dt>
        <dd>Określa, czy członkowie mogą samodzielnie dołączyć do grupy.</dd>
        <dt>Uprawnienia</dt>
        <dd>Uprawnienia przyznane członkom grupy. Zastrzeżone uprawnienie Webmaster nie jest oferowane.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /group/create/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.GroupController.showGroupCreateHelp','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Group Manager (isGroupManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the group creation page (/group/create).
        Reads the help text Help_GroupCreate.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire des groupes (isGroupManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page création de groupe (/group/create).
        Lit le texte d''aide Help_GroupCreate.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer grup (isGroupManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony tworzenia grupy (/group/create).
        Odczytuje tekst pomocy Help_GroupCreate.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /group/edit page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_GroupEdit','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Edit a group</span>
    </div>
    <div class="card-body">
      <p>This page lets you edit an existing group: its name, self-registration flag, and authorisations.</p>
      <dl class="mb-0">
        <dt>Name</dt>
        <dd>The name of the group (required).</dd>
        <dt>Self-registration</dt>
        <dd>Whether members can join the group on their own.</dd>
        <dt>Authorisations</dt>
        <dd>The rights granted to the members of the group. The reserved Webmaster group cannot be edited.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Modifier un groupe</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de modifier un groupe existant : son nom, son indicateur d''auto-inscription et ses autorisations.</p>
      <dl class="mb-0">
        <dt>Nom</dt>
        <dd>Le nom du groupe (obligatoire).</dd>
        <dt>Auto-inscription</dt>
        <dd>Indique si les membres peuvent rejoindre le groupe par eux-mêmes.</dd>
        <dt>Autorisations</dt>
        <dd>Les droits accordés aux membres du groupe. Le groupe réservé Webmaster ne peut pas être modifié.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Edytuj grupę</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala edytować istniejącą grupę: jej nazwę, flagę samodzielnej rejestracji i uprawnienia.</p>
      <dl class="mb-0">
        <dt>Nazwa</dt>
        <dd>Nazwa grupy (wymagana).</dd>
        <dt>Samodzielna rejestracja</dt>
        <dd>Określa, czy członkowie mogą samodzielnie dołączyć do grupy.</dd>
        <dt>Uprawnienia</dt>
        <dd>Uprawnienia przyznane członkom grupy. Zastrzeżona grupa Webmaster nie może być edytowana.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /group/edit/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.GroupController.showGroupEditHelp','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Group Manager (isGroupManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the group edition page (/group/edit).
        Reads the help text Help_GroupEdit.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire des groupes (isGroupManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page édition d''un groupe (/group/edit).
        Lit le texte d''aide Help_GroupEdit.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer grup (isGroupManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony edycji grupy (/group/edit).
        Odczytuje tekst pomocy Help_GroupEdit.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /groups page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_Groups','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Groups</span>
    </div>
    <div class="card-body">
      <p>This page lists every group you can manage, with their authorisations.</p>
      <dl class="mb-0">
        <dt>Columns</dt>
        <dd>Name and authorisations of each group.</dd>
        <dt>Create</dt>
        <dd>The button above the table opens the creation form.</dd>
        <dt>Edit</dt>
        <dd>The edit link opens the form for the selected group.</dd>
        <dt>Delete</dt>
        <dd>The delete button removes the group. The reserved Webmaster group cannot be deleted.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Groupes</span>
    </div>
    <div class="card-body">
      <p>Cette page liste tous les groupes que vous pouvez gérer, avec leurs autorisations.</p>
      <dl class="mb-0">
        <dt>Colonnes</dt>
        <dd>Nom et autorisations de chaque groupe.</dd>
        <dt>Créer</dt>
        <dd>Le bouton au-dessus du tableau ouvre le formulaire de création.</dd>
        <dt>Modifier</dt>
        <dd>Le lien de modification ouvre le formulaire du groupe sélectionné.</dd>
        <dt>Supprimer</dt>
        <dd>Le bouton de suppression retire le groupe. Le groupe réservé Webmaster ne peut pas être supprimé.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Grupy</span>
    </div>
    <div class="card-body">
      <p>Ta strona zawiera listę wszystkich grup, którymi możesz zarządzać, wraz z ich uprawnieniami.</p>
      <dl class="mb-0">
        <dt>Kolumny</dt>
        <dd>Nazwa i uprawnienia każdej grupy.</dd>
        <dt>Utwórz</dt>
        <dd>Przycisk nad tabelą otwiera formularz tworzenia.</dd>
        <dt>Edytuj</dt>
        <dd>Link edycji otwiera formularz dla wybranej grupy.</dd>
        <dt>Usuń</dt>
        <dd>Przycisk usuwania usuwa grupę. Zastrzeżona grupa Webmaster nie może być usunięta.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /groups/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.GroupController.showGroupsHelp','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Group Manager (isGroupManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the groups page (/groups).
        Reads the help text Help_Groups.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire des groupes (isGroupManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page groupes (/groups).
        Lit le texte d''aide Help_Groups.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer grup (isGroupManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony grup (/groups).
        Odczytuje tekst pomocy Help_Groups.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /import page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_Import','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Import members</span>
    </div>
    <div class="card-body">
      <p>This page lets you import members from a CSV file.</p>
      <dl class="mb-0">
        <dt>File</dt>
        <dd>The CSV file to upload.</dd>
        <dt>Header row</dt>
        <dd>Whether the first row of the CSV file is a header that should be skipped.</dd>
        <dt>Column mapping</dt>
        <dd>For each field (email, first name, last name, phone, custom fields), select the matching CSV column.
          The mapping is saved for the next import.</dd>
        <dt>Results</dt>
        <dd>After the import, a summary shows the counts of imported, updated, and error rows.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Importer des membres</span>
    </div>
    <div class="card-body">
      <p>Cette page permet d''importer des membres depuis un fichier CSV.</p>
      <dl class="mb-0">
        <dt>Fichier</dt>
        <dd>Le fichier CSV à téléverser.</dd>
        <dt>Ligne d''en-tête</dt>
        <dd>Indique si la première ligne du fichier CSV est un en-tête à ignorer.</dd>
        <dt>Correspondance des colonnes</dt>
        <dd>Pour chaque champ (e-mail, prénom, nom, téléphone, champs personnalisés), sélectionnez la colonne CSV correspondante.
          La correspondance est enregistrée pour le prochain import.</dd>
        <dt>Résultats</dt>
        <dd>Après l''import, un résumé affiche les nombres de lignes importées, mises à jour et en erreur.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Importuj członków</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala zaimportować członków z pliku CSV.</p>
      <dl class="mb-0">
        <dt>Plik</dt>
        <dd>Plik CSV do przesłania.</dd>
        <dt>Wiersz nagłówka</dt>
        <dd>Określa, czy pierwszy wiersz pliku CSV jest nagłówkiem, który należy pominąć.</dd>
        <dt>Mapowanie kolumn</dt>
        <dd>Dla każdego pola (e-mail, imię, nazwisko, telefon, pola niestandardowe) wybierz odpowiadającą kolumnę CSV.
          Mapowanie jest zapisywane na kolejny import.</dd>
        <dt>Wyniki</dt>
        <dd>Po imporcie podsumowanie pokazuje liczbę wierszy zaimportowanych, zaktualizowanych i z błędami.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /import/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.ImportController.showImportFormHelp','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Person Manager (isPersonManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the member import page (/import).
        Reads the help text Help_Import.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire des personnes (isPersonManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page import des membres (/import).
        Lit le texte d''aide Help_Import.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer osób (isPersonManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony importu członków (/import).
        Odczytuje tekst pomocy Help_Import.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /media/upload page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_MediaUpload','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Upload media</span>
    </div>
    <div class="card-body">
      <p>This page lets you upload media files (images, documents, GPX, etc.) that you can later embed in articles or messages.</p>
      <dl class="mb-0">
        <dt>Upload</dt>
        <dd>Select one or more files to upload. The upload starts automatically.</dd>
        <dt>Progress</dt>
        <dd>A progress bar shows the upload status of each file.</dd>
        <dt>Storage</dt>
        <dd>Files are stored under data/media/year/month/ and served from /media/year/month/filename.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Téléverser un média</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de téléverser des fichiers médias (images, documents, GPX, etc.)
        que vous pourrez ensuite intégrer dans les articles ou les messages.</p>
      <dl class="mb-0">
        <dt>Téléversement</dt>
        <dd>Sélectionnez un ou plusieurs fichiers à téléverser. Le téléversement démarre automatiquement.</dd>
        <dt>Progression</dt>
        <dd>Une barre de progression affiche l''état du téléversement de chaque fichier.</dd>
        <dt>Stockage</dt>
        <dd>Les fichiers sont stockés sous data/media/année/mois/ et servis depuis /media/année/mois/nom-de-fichier.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Prześlij plik</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala przesłać pliki multimedialne (obrazy, dokumenty, GPX itp.),
        które można później osadzić w artykułach lub wiadomościach.</p>
      <dl class="mb-0">
        <dt>Przesyłanie</dt>
        <dd>Wybierz jeden lub więcej plików do przesłania. Przesyłanie rozpoczyna się automatycznie.</dd>
        <dt>Postęp</dt>
        <dd>Pasek postępu pokazuje stan przesyłania każdego pliku.</dd>
        <dt>Przechowywanie</dt>
        <dd>Pliki są przechowywane w data/media/rok/miesiąc/ i udostępniane z /media/rok/miesiąc/nazwa-pliku.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /media/upload/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.MediaController.showUploadFormHelp','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the media upload page (/media/upload).
        Reads the help text Help_MediaUpload.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page téléversement de médias (/media/upload).
        Lit le texte d''aide Help_MediaUpload.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony przesyłania plików (/media/upload).
        Odczytuje tekst pomocy Help_MediaUpload.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /media/uses/inArticles page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_MediaUsesArticles','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Media uses in articles</span>
    </div>
    <div class="card-body">
      <p>Given a media file, this page lists the articles that reference it.</p>
      <dl class="mb-0">
        <dt>Path</dt>
        <dd>The path of the media file to check, passed as a query parameter.</dd>
        <dt>Articles</dt>
        <dd>The list of articles that reference the file. Empty when the file is not used.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Utilisations du média dans les articles</span>
    </div>
    <div class="card-body">
      <p>Pour un fichier média donné, cette page liste les articles qui le référencent.</p>
      <dl class="mb-0">
        <dt>Chemin</dt>
        <dd>Le chemin du fichier média à vérifier, transmis comme paramètre de requête.</dd>
        <dt>Articles</dt>
        <dd>La liste des articles qui référencent le fichier. Vide lorsque le fichier n''est pas utilisé.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Użycia pliku w artykułach</span>
    </div>
    <div class="card-body">
      <p>Dla danego pliku multimedialnego ta strona zawiera listę artykułów, które się do niego odwołują.</p>
      <dl class="mb-0">
        <dt>Ścieżka</dt>
        <dd>Ścieżka pliku multimedialnego do sprawdzenia, przekazana jako parametr zapytania.</dd>
        <dt>Artykuły</dt>
        <dd>Lista artykułów odwołujących się do pliku. Pusta, gdy plik nie jest używany.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /media/uses/inArticles/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.MediaController.showUsesInArticlesHelp','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the media uses in articles page (/media/uses/inArticles).
        Reads the help text Help_MediaUsesArticles.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page utilisations du média dans les articles (/media/uses/inArticles).
        Lit le texte d''aide Help_MediaUsesArticles.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony użyć pliku w artykułach (/media/uses/inArticles).
        Odczytuje tekst pomocy Help_MediaUsesArticles.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /media/uses/inMessages page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_MediaUsesMessages','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Media uses in messages</span>
    </div>
    <div class="card-body">
      <p>Given a media file, this page lists the events, articles, and groups whose messages reference it.</p>
      <dl class="mb-0">
        <dt>Path</dt>
        <dd>The path of the media file to check, passed as a query parameter.</dd>
        <dt>Events / Articles / Groups</dt>
        <dd>The lists of events, articles, and groups whose messages reference the file. Empty when the file is not used.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Utilisations du média dans les messages</span>
    </div>
    <div class="card-body">
      <p>Pour un fichier média donné, cette page liste les événements, articles et groupes dont les messages le référencent.</p>
      <dl class="mb-0">
        <dt>Chemin</dt>
        <dd>Le chemin du fichier média à vérifier, transmis comme paramètre de requête.</dd>
        <dt>Événements / Articles / Groupes</dt>
        <dd>Les listes des événements, articles et groupes dont les messages référencent le fichier.
          Vides lorsque le fichier n''est pas utilisé.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Użycia pliku w wiadomościach</span>
    </div>
    <div class="card-body">
      <p>Dla danego pliku multimedialnego ta strona zawiera listę wydarzeń, artykułów i grup, których wiadomości się do niego odwołują.</p>
      <dl class="mb-0">
        <dt>Ścieżka</dt>
        <dd>Ścieżka pliku multimedialnego do sprawdzenia, przekazana jako parametr zapytania.</dd>
        <dt>Wydarzenia / Artykuły / Grupy</dt>
        <dd>Listy wydarzeń, artykułów i grup, których wiadomości odwołują się do pliku. Puste, gdy plik nie jest używany.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /media/uses/inMessages/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.MediaController.showUsesInMessagesHelp','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the media uses in messages page (/media/uses/inMessages).
        Reads the help text Help_MediaUsesMessages.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page utilisations du média dans les messages (/media/uses/inMessages).
        Lit le texte d''aide Help_MediaUsesMessages.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony użyć pliku w wiadomościach (/media/uses/inMessages).
        Odczytuje tekst pomocy Help_MediaUsesMessages.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /memberFields-settings page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_MemberFields','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Member fields</span>
    </div>
    <div class="card-body">
      <p>This page lets you define custom member fields. These fields appear on each member record, and on the import and export forms.</p>
      <dl class="mb-0">
        <dt>Fields</dt>
        <dd>The list of custom fields, each with a key, a label, and a type.</dd>
        <dt>Key</dt>
        <dd>The internal name of the field, used in the code.</dd>
        <dt>Label</dt>
        <dd>The label shown to the user.</dd>
        <dt>Type</dt>
        <dd>The type of the field: text, select, etc.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Champs des membres</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de définir des champs personnalisés pour les membres.
        Ces champs apparaissent sur chaque fiche de membre, ainsi que sur les formulaires d''import et d''export.</p>
      <dl class="mb-0">
        <dt>Champs</dt>
        <dd>La liste des champs personnalisés, chacun avec une clé, un libellé et un type.</dd>
        <dt>Clé</dt>
        <dd>Le nom interne du champ, utilisé dans le code.</dd>
        <dt>Libellé</dt>
        <dd>Le libellé affiché à l''utilisateur.</dd>
        <dt>Type</dt>
        <dd>Le type du champ : texte, liste déroulante, etc.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pola członków</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala zdefiniować niestandardowe pola członków.
        Te pola pojawiają się na każdej karcie członka oraz w formularzach importu i eksportu.</p>
      <dl class="mb-0">
        <dt>Pola</dt>
        <dd>Lista pól niestandardowych, każde z kluczem, etykietą i typem.</dd>
        <dt>Klucz</dt>
        <dd>Wewnętrzna nazwa pola, używana w kodzie.</dd>
        <dt>Etykieta</dt>
        <dd>Etykieta wyświetlana użytkownikowi.</dd>
        <dt>Typ</dt>
        <dd>Typ pola: tekst, lista rozwijana itp.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /memberFields-settings/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.MemberFieldController.help','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Person Manager (isPersonManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the member fields settings page (/memberFields-settings).
        Reads the help text Help_MemberFields.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire des personnes (isPersonManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page paramètres des champs des membres (/memberFields-settings).
        Lit le texte d''aide Help_MemberFields.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer osób (isPersonManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony ustawień pól członków (/memberFields-settings).
        Odczytuje tekst pomocy Help_MemberFields.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /order/add page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_Order','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Order form</span>
    </div>
    <div class="card-body">
      <p>This page lets you create or edit an order form attached to an article. Members can choose options and quantities.</p>
      <dl class="mb-0">
        <dt>Question</dt>
        <dd>The question shown to the members.</dd>
        <dt>Options</dt>
        <dd>The options members can order, with quantities.</dd>
        <dt>Closing date</dt>
        <dd>The date after which the form is closed.</dd>
        <dt>Visibility</dt>
        <dd>Who can see the results: everyone, everyone after closing, the redactor only, the orderers, or the orderers after closing.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Formulaire de commande</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de créer ou de modifier un formulaire de commande attaché à un article.
        Les membres peuvent choisir des options et des quantités.</p>
      <dl class="mb-0">
        <dt>Question</dt>
        <dd>La question affichée aux membres.</dd>
        <dt>Options</dt>
        <dd>Les options que les membres peuvent commander, avec les quantités.</dd>
        <dt>Date de clôture</dt>
        <dd>La date à laquelle le formulaire est clôturé.</dd>
        <dt>Visibilité</dt>
        <dd>Qui peut voir les résultats : tout le monde, tout le monde après la clôture,
          le rédacteur seul, les commanditaires, ou les commanditaires après la clôture.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Formularz zamówienia</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala utworzyć lub edytować formularz zamówienia dołączony do artykułu. Członkowie mogą wybierać opcje i ilości.</p>
      <dl class="mb-0">
        <dt>Pytanie</dt>
        <dd>Pytanie wyświetlane członkom.</dd>
        <dt>Opcje</dt>
        <dd>Opcje, które członkowie mogą zamówić, z ilościami.</dd>
        <dt>Data zamknięcia</dt>
        <dd>Data, po której formularz jest zamykany.</dd>
        <dt>Widoczność</dt>
        <dd>Kto może zobaczyć wyniki: wszyscy, wszyscy po zamknięciu, tylko redaktor, zamawiający lub zamawiający po zamknięciu.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /order/add/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.OrderController.help','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the order form page (/order/add).
        Reads the help text Help_Order.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page formulaire de commande (/order/add).
        Lit le texte d''aide Help_Order.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony formularza zamówienia (/order/add).
        Odczytuje tekst pomocy Help_Order.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /membership-settings page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_MembershipSettings','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Membership settings</span>
    </div>
    <div class="card-body">
      <p>This page lets you set the membership parameters: the annual fee and the season dates.</p>
      <dl class="mb-0">
        <dt>Amount</dt>
        <dd>The annual membership fee.</dd>
        <dt>Season start</dt>
        <dd>The start date of the membership year.</dd>
        <dt>Season end</dt>
        <dd>The end date of the membership year.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Paramètres d''adhésion</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de définir les paramètres d''adhésion : la cotisation annuelle et les dates de la saison.</p>
      <dl class="mb-0">
        <dt>Montant</dt>
        <dd>La cotisation annuelle.</dd>
        <dt>Début de saison</dt>
        <dd>La date de début de l''année d''adhésion.</dd>
        <dt>Fin de saison</dt>
        <dd>La date de fin de l''année d''adhésion.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Ustawienia członkostwa</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala ustawić parametry członkostwa: roczną opłatę i daty sezonu.</p>
      <dl class="mb-0">
        <dt>Kwota</dt>
        <dd>Roczna opłata członkowska.</dd>
        <dt>Początek sezonu</dt>
        <dd>Data początkowa roku członkostwa.</dd>
        <dt>Koniec sezonu</dt>
        <dd>Data końcowa roku członkostwa.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /membership-settings/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.PersonController.membershipSettingsHelp','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Person Manager (isPersonManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the membership settings page (/membership-settings).
        Reads the help text Help_MembershipSettings.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire des personnes (isPersonManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page paramètres d''adhésion (/membership-settings).
        Lit le texte d''aide Help_MembershipSettings.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer osób (isPersonManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony ustawień członkostwa (/membership-settings).
        Odczytuje tekst pomocy Help_MembershipSettings.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /registration page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_Registration','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Registration</span>
    </div>
    <div class="card-body">
      <p>This page lets you enrol persons into groups. You can filter the list and assign groups to each person.</p>
      <dl class="mb-0">
        <dt>Filters</dt>
        <dd>Filter by last name, first name, nickname, or email.</dd>
        <dt>Columns</dt>
        <dd>Last name, first name, nickname, and email of each person.</dd>
        <dt>Groups</dt>
        <dd>Click a row to see the person''s current groups and the groups available to assign.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Inscription</span>
    </div>
    <div class="card-body">
      <p>Cette page permet d''inscrire des personnes dans des groupes.
        Vous pouvez filtrer la liste et assigner des groupes à chaque personne.</p>
      <dl class="mb-0">
        <dt>Filtres</dt>
        <dd>Filtrer par nom, prénom, pseudo ou e-mail.</dd>
        <dt>Colonnes</dt>
        <dd>Nom, prénom, pseudo et e-mail de chaque personne.</dd>
        <dt>Groupes</dt>
        <dd>Cliquez sur une ligne pour voir les groupes actuels de la personne et les groupes disponibles à assigner.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Rejestracja</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala zapisać osoby do grup. Można filtrować listę i przypisywać grupy do każdej osoby.</p>
      <dl class="mb-0">
        <dt>Filtry</dt>
        <dd>Filtruj według nazwiska, imienia, pseudonimu lub adresu e-mail.</dd>
        <dt>Kolumny</dt>
        <dd>Nazwisko, imię, pseudonim i adres e-mail każdej osoby.</dd>
        <dt>Grupy</dt>
        <dd>Kliknij wiersz, aby zobaczyć obecne grupy osoby i grupy dostępne do przypisania.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /registration/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.RegistrationController.help','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Group Manager (isGroupManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the registration page (/registration).
        Reads the help text Help_Registration.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire des groupes (isGroupManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page inscription (/registration).
        Lit le texte d''aide Help_Registration.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer grup (isGroupManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony rejestracji (/registration).
        Odczytuje tekst pomocy Help_Registration.</p>
    </div>
  </div>
</div>');

-- Contextual help of the /survey/add page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_Survey','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Survey</span>
    </div>
    <div class="card-body">
      <p>This page lets you create or edit a survey attached to an article. Members can vote for one or more answers.</p>
      <dl class="mb-0">
        <dt>Question</dt>
        <dd>The question shown to the members.</dd>
        <dt>Options</dt>
        <dd>The answer options members can vote for.</dd>
        <dt>Closing date</dt>
        <dd>The date after which the survey is closed.</dd>
        <dt>Visibility</dt>
        <dd>Who can see the results: everyone, everyone after closing, the redactor only, the voters, or the voters after closing.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Sondage</span>
    </div>
    <div class="card-body">
      <p>Cette page permet de créer ou de modifier un sondage attaché à un article.
        Les membres peuvent voter pour une ou plusieurs réponses.</p>
      <dl class="mb-0">
        <dt>Question</dt>
        <dd>La question affichée aux membres.</dd>
        <dt>Options</dt>
        <dd>Les options de réponse pour lesquelles les membres peuvent voter.</dd>
        <dt>Date de clôture</dt>
        <dd>La date à laquelle le sondage est clôturé.</dd>
        <dt>Visibilité</dt>
        <dd>Qui peut voir les résultats : tout le monde, tout le monde après la clôture, le rédacteur seul, les votants, 
          ou les votants après la clôture.</dd>
      </dl>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Ankieta</span>
    </div>
    <div class="card-body">
      <p>Ta strona pozwala utworzyć lub edytować ankietę dołączoną do artykułu. Członkowie mogą głosować na jedną lub więcej odpowiedzi.</p>
      <dl class="mb-0">
        <dt>Pytanie</dt>
        <dd>Pytanie wyświetlane członkom.</dd>
        <dt>Opcje</dt>
        <dd>Opcje odpowiedzi, na które członkowie mogą głosować.</dd>
        <dt>Data zamknięcia</dt>
        <dd>Data, po której ankieta jest zamykana.</dd>
        <dt>Widoczność</dt>
        <dd>Kto może zobaczyć wyniki: wszyscy, wszyscy po zamknięciu, tylko redaktor, głosujący lub głosujący po zamknięciu.</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /survey/add/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.SurveyController.help','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the survey page (/survey/add).
        Reads the help text Help_Survey.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page sondage (/survey/add).
        Lit le texte d''aide Help_Survey.</p>
    </div>
  </div>
</div>','<div class="container mt-4" style="max-width: 720px;">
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
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony ankiety (/survey/add).
        Odczytuje tekst pomocy Help_Survey.</p>
    </div>
  </div>
</div>');

SQL);

        return 116;
    }
}
