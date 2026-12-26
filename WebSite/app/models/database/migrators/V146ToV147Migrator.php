<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V146ToV147Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Event notification preference labels (UI + push copy)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('user.notifications.group.events', 'Events', 'Événements', 'Wydarzenia'),
('user.notifications.new_event', 'New event', 'Nouvel événement', 'Nowe wydarzenie'),
('user.notifications.event_registration', 'Registration', 'Inscription', 'Rejestracja'),
('user.notifications.event_unregistration', 'Unregistration', 'Désinscription', 'Wypisanie'),
('user.notifications.if_in_preferences', 'if in my preferences', 'si dans mes préférences', 'jeśli w moich preferencjach'),
('user.notifications.if_registered', 'if I am registered', 'si je suis inscrit', 'jeśli jestem zapisany'),
('user.notifications.push.new_event.title', 'New event', 'Nouvel événement', 'Nowe wydarzenie'),
('user.notifications.push.new_event.body', 
    'A new event has been published: {summary}', 
    'Un nouvel événement a été publié : {summary}', 
    'Opublikowano nowe wydarzenie: {summary}'),
('user.notifications.push.event_registration.title', 'New registration', 'Nouvelle inscription', 'Nowa rejestracja'),
('user.notifications.push.event_registration.body', 
    'Someone registered for: {summary}', 
    'Quelqu’un s’est inscrit à : {summary}', 
    'Ktoś zapisał się na: {summary}'),
('user.notifications.push.event_unregistration.title', 'Unregistration', 'Désinscription', 'Wypisanie'),
('user.notifications.push.event_unregistration.body', 
    'Someone unregistered from: {summary}', 
    'Quelqu’un s’est désinscrit de : {summary}', 
    'Ktoś wypisał się z: {summary}');
SQL);

        return 147;
    }
}
