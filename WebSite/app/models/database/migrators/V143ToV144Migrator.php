<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V143ToV144Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('dbbrowser.title',
 'DB Browser',
 'DB Browser',
 'Przeglądarka bazy danych'),

('dbbrowser.warning',
 'Warning – Critical area! A wrong action here can destroy the site.',
 'Attention – Zone critique ! Une mauvaise manipulation ici peut détruire le site.',
 'Uwaga – Strefa krytyczna! Błędna operacja może zniszczyć witrynę.'),

('dbbrowser.select_table',
 'Select a table',
 'Sélectionnez une table',
 'Wybierz tabelę'),

('dbbrowser.available_tables',
 'Available tables:',
 'Tables disponibles:',
 'Dostępne tabele:'),

('dbbrowser.select_placeholder',
 '-- Select a table --',
 '-- Sélectionnez une table --',
 '-- Wybierz tabelę --'),

('dbbrowser.table.title',
 'Table: ',
 'Table : ',
 'Tabela: '),

('dbbrowser.records.empty',
 'No records in this table.',
 'Aucun enregistrement dans cette table.',
 'Brak rekordów w tej tabeli.'),

('dbbrowser.delete.confirm',
 'Delete this record?',
 'Supprimer cet enregistrement ?',
 'Usunąć ten rekord?'),

('dbbrowser.create.title',
 'Create a record in %s',
 'Créer un enregistrement dans %s',
 'Utwórz rekord w %s'),

('dbbrowser.create.header',
 'New record',
 'Nouvel enregistrement',
 'Nowy rekord'),

('dbbrowser.create.pk_placeholder',
 'Generated automatically',
 'Généré automatiquement',
 'Generowane automatycznie'),

('dbbrowser.create.pk_help',
 'This field is a primary key and will be generated automatically.',
 'Ce champ est une clé primaire et sera généré automatiquement.',
 'To pole jest kluczem głównym i zostanie wygenerowane automatycznie.'),

('dbbrowser.edit.title',
 'Edit a record in %s',
 'Modifier un enregistrement dans %s',
 'Edytuj rekord w %s'),

('dbbrowser.edit.header',
 'Edit record',
 'Modifier l''enregistrement',
 'Edytuj rekord'),

('dbbrowser.edit.pk_help',
 'This field is a primary key and cannot be modified.',
 'Ce champ est une clé primaire et ne peut pas être modifié.',
 'To pole jest kluczem głównym i nie może być zmienione.'),

('dbbrowser.field.type',
 'Type: %s',
 'Type : %s',
 'Typ: %s'),

('dbbrowser.bool.false',
 'False (0)',
 'Faux (0)',
 'Fałsz (0)'),

('dbbrowser.bool.true',
 'True (1)',
 'Vrai (1)',
 'Prawda (1)'),

('dbbrowser.action.create',
 'Create',
 'Créer',
 'Utwórz'),

('dbbrowser.action.save',
 'Save changes',
 'Enregistrer les modifications',
 'Zapisz zmiany');
SQL);

        return 144;
    }
}
