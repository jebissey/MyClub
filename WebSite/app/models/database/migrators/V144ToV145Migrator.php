<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V144ToV145Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Contextual help of the breaking news creation and edition pages
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/breakingNews/create',
 '<div class="container"><h2>New Breaking News</h2><p>Enter the title, the content, the start date and the duration.
  You may restrict it to a group or to members, then set the probability (1 in n) and the maximum number of displays
  per visitor.</p></div>',
 '<div class="container"><h2>Nouvelle Breaking News</h2><p>Saisissez le titre, le contenu, la date de début et la
  durée. Vous pouvez la réserver à un groupe ou aux membres, puis régler la probabilité (1 sur n) et le nombre
  maximal d’affichages par visiteur.</p></div>',
 '<div class="container"><h2>Nowa wiadomość z ostatniej chwili</h2><p>Wpisz tytuł, treść, datę rozpoczęcia i czas
  trwania. Możesz ograniczyć ją do grupy lub do członków, a następnie ustawić prawdopodobieństwo (1 na n) i
  maksymalną liczbę wyświetleń na odwiedzającego.</p></div>'),
('Help_/breakingNews/edit',
 '<div class="container"><h2>Edit a Breaking News</h2><p>Only its author can change it. Update the fields, then
  save: the new settings apply immediately.</p></div>',
 '<div class="container"><h2>Modifier une Breaking News</h2><p>Seul son auteur peut la modifier. Changez les champs
  puis enregistrez : les nouveaux réglages s’appliquent immédiatement.</p></div>',
 '<div class="container"><h2>Edycja wiadomości z ostatniej chwili</h2><p>Tylko jej autor może ją zmienić. Zmień pola
  i zapisz: nowe ustawienia działają natychmiast.</p></div>');
SQL);

        return 145;
    }
}
