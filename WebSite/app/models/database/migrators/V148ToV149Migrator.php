<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V148ToV149Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Peak hours chart of the visitors summary
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('visitor_insights.analytics.peak_hours', 'Peak hours', 'Heures d’affluence', 'Godziny szczytu'),
('visitor_insights.analytics.humans', 'Human visitors', 'Visiteurs humains', 'Odwiedzający (ludzie)'),
('visitor_insights.analytics.indexing_bots', 'Bots (indexing)', 'Bots (indexation)', 'Boty (indeksowanie)'),
('visitor_insights.analytics.security_probes',
    'Bots (vulnerability scans)',
    'Bots (recherche de failles)',
    'Boty (szukanie luk)');

-- VisitorInsights module: texts formerly hardcoded
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('visitor_insights.col.date', 'Date', 'Date', 'Data'),
('visitor_insights.col.duration', 'Duration (ms)', 'Durée (ms)', 'Czas (ms)'),
('visitor_insights.col.type', 'Type', 'Type', 'Typ'),
('visitor_insights.col.browser', 'Browser', 'Navigateur', 'Przeglądarka'),
('visitor_insights.col.os', 'OS', 'OS', 'System'),
('visitor_insights.col.page', 'Visited page', 'Page visitée', 'Odwiedzona strona'),
('visitor_insights.col.visitor', 'Visitor (email)', 'Visiteur (email)', 'Odwiedzający (e-mail)'),
('visitor_insights.col.code', 'Code', 'Code', 'Kod'),
('visitor_insights.col.message', 'Message', 'Message', 'Komunikat'),
('visitor_insights.statistics.days', 'Days', 'Jours', 'Dni'),
('visitor_insights.statistics.weeks', 'Weeks', 'Semaines', 'Tygodnie'),
('visitor_insights.statistics.months', 'Months', 'Mois', 'Miesiące'),
('visitor_insights.statistics.years', 'Years', 'Années', 'Lata'),
('visitor_insights.last_visits.title', 'Last visits', 'Dernières visites', 'Ostatnie wizyty'),
('visitor_insights.last_visits.visitors', 'visitors', 'visiteurs', 'odwiedzających'),
('visitor_insights.last_visits.active_users', 'active users', 'utilisateurs actifs', 'aktywnych użytkowników'),
('visitor_insights.last_visits.member', 'Member', 'Membre', 'Członek'),
('visitor_insights.last_visits.email', 'Email', 'Email', 'E-mail'),
('visitor_insights.last_visits.last_activity', 'Last activity', 'Dernière activité', 'Ostatnia aktywność'),
('visitor_insights.last_visits.empty', 'No recent activity found.', 'Aucune activité récente trouvée.', 'Brak ostatniej aktywności.'),
('visitor_insights.members_alerts.title',
    'Alerts requested by members',
    'Alertes demandées par les membres',
    'Powiadomienia wybrane przez członków'),
('visitor_insights.members_alerts.member', 'Member', 'Membre', 'Członek'),
('visitor_insights.members_alerts.no_alert', 'No alert', 'Aucune alerte', 'Brak powiadomień'),
('visitor_insights.members_alerts.event', 'Event', 'Événement', 'Wydarzenie'),
('visitor_insights.members_alerts.article', 'Article', 'Article', 'Artykuł'),
('visitor_insights.referents.source', 'Source', 'Source', 'Źródło'),
('visitor_insights.referents.direct', 'Direct', 'Direct', 'Bezpośrednie'),
('visitor_insights.referents.internal', 'Internal', 'Interne', 'Wewnętrzne'),
('visitor_insights.referents.external', 'External', 'Externe', 'Zewnętrzne');
SQL);

        return 149;
    }
}
