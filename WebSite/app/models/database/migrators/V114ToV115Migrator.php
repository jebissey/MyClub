<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V114ToV115Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Monthly events page (EventMonthController): calendar and list of events of a month
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('events.month.page_title', 'Monthly events', 'Événements du mois', 'Wydarzenia miesiąca'),
('events.month.previous', 'Previous month', 'Mois précédent', 'Poprzedni miesiąc'),
('events.month.next', 'Next month', 'Mois suivant', 'Następny miesiąc'),
('events.month.current', 'Current month', 'Mois en cours', 'Bieżący miesiąc'),
('events.month.has_events', 'Events scheduled', 'Événements prévus', 'Zaplanowane wydarzenia'),
('events.month.no_events', 'No event this month', 'Aucun événement ce mois-ci', 'Brak wydarzeń w tym miesiącu'),
('events.month.name.1', 'January', 'Janvier', 'Styczeń'),
('events.month.name.2', 'February', 'Février', 'Luty'),
('events.month.name.3', 'March', 'Mars', 'Marzec'),
('events.month.name.4', 'April', 'Avril', 'Kwiecień'),
('events.month.name.5', 'May', 'Mai', 'Maj'),
('events.month.name.6', 'June', 'Juin', 'Czerwiec'),
('events.month.name.7', 'July', 'Juillet', 'Lipiec'),
('events.month.name.8', 'August', 'Août', 'Sierpień'),
('events.month.name.9', 'September', 'Septembre', 'Wrzesień'),
('events.month.name.10', 'October', 'Octobre', 'Październik'),
('events.month.name.11', 'November', 'Novembre', 'Listopad'),
('events.month.name.12', 'December', 'Décembre', 'Grudzień'),
('Help_MonthEvents',
    '<h2>Monthly events</h2>
<p>This page combines the event list and a monthly calendar.</p>
<ul>
<li>The calendar on the right shows the selected month. Use the arrows to go to the previous or next month. 
    A blue dot marks a day with at least one event, including events you cannot register to. Today is highlighted.</li>
<li>The list on the left shows the events of the displayed month you can register to. 
    Click a line to see the detail, register or unregister.</li>
<li>Canceled events are not marked with a dot in the calendar, but they remain in the list (struck through).</li>
</ul>',
    '<h2>Événements du mois</h2>
<p>Cette page réunit la liste des événements et un calendrier mensuel.</p>
<ul>
<li>Le calendrier à droite affiche le mois choisi. Utilisez les flèches pour passer au mois précédent ou suivant. 
    Un point bleu signale un jour comportant au moins un événement, y compris ceux auxquels vous ne pouvez pas vous inscrire. 
    Le jour actuel est surligné.</li>
<li>La liste à gauche présente les événements du mois affiché auxquels vous pouvez vous inscrire. 
    Cliquez sur une ligne pour voir le détail, vous inscrire ou vous désinscrire.</li>
<li>Les événements annulés ne sont pas marqués d''un point dans le calendrier, mais restent dans la liste (barrés).</li>
</ul>',
    '<h2>Wydarzenia miesiąca</h2>
<p>Ta strona łączy listę wydarzeń z miesięcznym kalendarzem.</p>
<ul>
<li>Kalendarz po prawej stronie pokazuje wybrany miesiąc. Użyj strzałek, aby przejść do poprzedniego lub następnego miesiąca. 
    Niebieska kropka oznacza dzień z co najmniej jednym wydarzeniem, także takim, na które nie możesz się zapisać. 
    Dzisiejszy dzień jest wyróżniony.</li>
<li>Lista po lewej stronie pokazuje wydarzenia wyświetlanego miesiąca, na które możesz się zapisać.
    Kliknij wiersz, aby zobaczyć szczegóły, zapisać się lub wypisać.</li>
<li>Odwołane wydarzenia nie są oznaczone kropką w kalendarzu, ale pozostają na liście (przekreślone).</li>
</ul>');

-- Event manager menu entry
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('navbar.event_manager.month_events', 'Monthly calendar', 'Calendrier mensuel', 'Kalendarz miesięczny');

-- Weekly calendar navigation
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('events.calendar.previous_week', 'Previous week', 'Semaine précédente', 'Poprzedni tydzień'),
('events.calendar.next_week', 'Next week', 'Semaine suivante', 'Następny tydzień'),
('events.calendar.current_week', 'Current week', 'Semaine en cours', 'Bieżący tydzień');

-- Monthly calendar: day on which the visitor is registered to an event
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('events.month.registered', 'You are registered', 'Vous êtes inscrit(e)', 'Jesteś zapisany(-a)');

-- Shared navigation bar of the events views
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('events.view.select', 'Display', 'Affichage', 'Widok'),
('events.view.list', 'List', 'Liste', 'Lista'),
('events.view.week', 'Week', 'Semaine', 'Tydzień'),
('events.view.month', 'Month', 'Mois', 'Miesiąc'),
('events.list.earlier', 'Earlier events', 'Événements précédents', 'Wcześniejsze wydarzenia'),
('events.list.later', 'Later events', 'Événements suivants', 'Późniejsze wydarzenia'),
('events.list.upcoming', 'Upcoming events', 'Prochains événements', 'Nadchodzące wydarzenia');
SQL);

        return 115;
    }
}
