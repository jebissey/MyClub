<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V130ToV131Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Private conversations selector on the /user/messages page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('user.messages.private.title', 'Private conversations', 'Conversations privées', 'Rozmowy prywatne'),
('user.messages.private.select.label', 'Open a private conversation', 'Ouvrir une conversation privée', 'Otwórz rozmowę prywatną'),
('user.messages.private.select.placeholder', 'Choose a member…', 'Choisir un membre…', 'Wybierz członka…');

-- Error page shown when someone tampers with the address bar to open a private conversation
-- that is not theirs (or is not allowed). The same page is used whatever the reason.
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Error403PrivateChat',
'<div class="text-center">
<h1 class="text-danger">🤫 Private conversation</h1>
<p class="lead">Nice try! 😉</p>
<p>You probably got here by fiddling with the address bar. Respect for the curiosity, 
    but a private conversation is, well… private.</p>
<p>Maybe this member does not accept private messages, maybe the conversation does not exist, 
    maybe it is just you talking to yourself. We will not say which one: that would not be very private either.</p>
<hr>
<p>If you reached this page by clicking a normal link of the application, please warn the webmaster.</p>
<a href="/">🏠 Back to home</a>
</div>',
'<div class="text-center">
<h1 class="text-danger">🤫 Conversation privée</h1>
<p class="lead">Bien tenté ! 😉</p>
<p>Vous êtes sans doute arrivé(e) ici en bidouillant l’adresse dans la barre du navigateur. 
    Chapeau pour la curiosité, mais une conversation privée, ça reste… privé.</p>
<p>Peut-être que ce membre n’accepte pas les messages privés, peut-être que la conversation n’existe pas, 
    peut-être que vous essayez simplement de vous écrire à vous-même. 
    Nous ne dirons pas lequel : ce ne serait plus très privé non plus.</p>
<hr>
<p>Si vous êtes arrivé(e) ici en cliquant sur un lien normal de l’application, merci de prévenir le webmaster.</p>
<a href="/">🏠 Retour à l’accueil</a>
</div>',
'<div class="text-center">
<h1 class="text-danger">🤫 Rozmowa prywatna</h1>
<p class="lead">Niezła próba! 😉</p>
<p>Prawdopodobnie trafiłeś(aś) tutaj, grzebiąc w pasku adresu. Szacunek za ciekawość, 
    ale prywatna rozmowa jest… prywatna.</p>
<p>Może ten członek nie akceptuje prywatnych wiadomości, może rozmowa nie istnieje, 
    może po prostu próbujesz pisać do samego siebie. Nie powiemy, które z nich: to też nie byłoby zbyt prywatne.</p>
<hr>
<p>Jeśli trafiłeś(aś) tutaj przez zwykły link w aplikacji, poinformuj webmastera.</p>
<a href="/">🏠 Powrót do strony głównej</a>
</div>');
SQL);

        return 131;
    }
}
