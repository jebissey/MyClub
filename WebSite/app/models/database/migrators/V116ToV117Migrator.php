<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V116ToV117Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Sign in page: texts previously hard-coded in user_sign_in.latte
-- (the modal title reuses the existing 'login' key)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('user.sign_in.title',
    'Sign in', 'Connexion', 'Logowanie'),
('user.sign_in.email',
    'Email', 'Email', 'E-mail'),
('user.sign_in.email.invalid',
    'Please enter a valid email', 'Veuillez entrer un email valide', 'Podaj prawidłowy adres e-mail'),
('user.sign_in.password',
    'Password', 'Mot de passe', 'Hasło'),
('user.sign_in.password.invalid',
    'The password must contain at least 6 characters',
    'Le mot de passe doit contenir au moins 6 caractères',
    'Hasło musi zawierać co najmniej 6 znaków'),
('user.sign_in.remember_me',
    'Remember me', 'Se souvenir de moi', 'Zapamiętaj mnie'),
('user.sign_in.forgot_password',
    'Create/change my password', 'Créer/modifier mon mot de passe', 'Utwórz/zmień moje hasło'),
('user.sign_in.submit',
    'Sign in', 'Se connecter', 'Zaloguj się');
SQL);

        return 117;
    }
}
