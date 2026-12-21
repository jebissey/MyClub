<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V132ToV133Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Route help of ArticleApi, using the uniform template
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.ArticleApi.showOrderReplyForm',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Member who can read the article</span>
        <span class="badge bg-success">read</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Returns the group order of an article, with your previous reply, to fill the reply window.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Signed-in members who can <strong>read the article</strong>. The author and editors can always read it; anyone else
        needs it to be published and, if it is restricted to a group, to belong to that group. Otherwise: <em>403 Forbidden</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>@id</code> in the URL: the identifier of the <strong>article</strong>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">JSON with <code>data.order</code>: <code>id</code>, <code>question</code>, <code>options</code> and
        <code>previousAnswers</code> (null if you have not replied).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">Sign-in is checked first, then the right to read the article (<em>403</em>; also for an article that does not exist).
        Nothing attached to the article: <em>400</em>. Unreadable stored options: server error.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::saveOrderReply">POST /api/order/reply</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Membre pouvant lire l’article</span>
        <span class="badge bg-success">lecture</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Renvoie la commande groupée d’un article, avec votre réponse précédente, pour remplir la fenêtre de réponse.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres connectés qui peuvent <strong>lire l’article</strong>. L’auteur et les éditeurs le peuvent toujours ; les
        autres seulement s’il est publié et, s’il est réservé à un groupe, s’ils en font partie. Sinon : <em>403 Accès interdit</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>@id</code> dans l’URL : l’identifiant de l’<strong>article</strong>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">JSON avec <code>data.order</code> : <code>id</code>, <code>question</code>, <code>options</code> et
        <code>previousAnswers</code> (null si vous n’avez pas répondu).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">La connexion est vérifiée en premier, puis le droit de lire l’article (<em>403</em>, y compris pour un article
        inexistant). Rien de rattaché à l’article : <em>400</em>. Options enregistrées illisibles : erreur serveur.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::saveOrderReply">POST /api/order/reply</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Członek mogący czytać artykuł</span>
        <span class="badge bg-success">odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zwraca zamówienie grupowe z artykułu wraz z poprzednią odpowiedzią, aby wypełnić okno odpowiedzi.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Zalogowani członkowie, którzy mogą <strong>przeczytać artykuł</strong>. Autor i redaktorzy naczelni mogą zawsze;
        pozostali tylko, gdy jest opublikowany, a jeśli jest zastrzeżony dla grupy, gdy do niej należą. W przeciwnym razie: <em>403 Brak
        dostępu</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>@id</code> w adresie URL: identyfikator <strong>artykułu</strong>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">JSON z <code>data.order</code>: <code>id</code>, <code>question</code>, <code>options</code> i
        <code>previousAnswers</code> (null, jeśli nie ma odpowiedzi).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Najpierw sprawdzane jest zalogowanie, potem prawo do przeczytania artykułu (<em>403</em>, także dla nieistniejącego
        artykułu). Brak elementu w artykule: <em>400</em>. Nieczytelne zapisane opcje: błąd serwera.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::saveOrderReply">POST /api/order/reply</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleApi.showSurveyReplyForm',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Member who can read the article</span>
        <span class="badge bg-success">read</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Returns the survey of an article, with your previous reply, to fill the reply window.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Signed-in members who can <strong>read the article</strong>. The author and editors can always read it; anyone else
        needs it to be published and, if it is restricted to a group, to belong to that group. Otherwise: <em>403 Forbidden</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>@id</code> in the URL: the identifier of the <strong>article</strong>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">JSON with <code>data.survey</code>: <code>id</code>, <code>question</code>, <code>options</code> and
        <code>previousAnswers</code> (null if you have not replied).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">Sign-in is checked first, then the right to read the article (<em>403</em>; also for an article that does not exist).
        Nothing attached to the article: <em>400</em>. Unreadable stored options: server error.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::saveSurveyReply">POST /api/survey/reply</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Membre pouvant lire l’article</span>
        <span class="badge bg-success">lecture</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Renvoie le sondage d’un article, avec votre réponse précédente, pour remplir la fenêtre de réponse.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres connectés qui peuvent <strong>lire l’article</strong>. L’auteur et les éditeurs le peuvent toujours ; les
        autres seulement s’il est publié et, s’il est réservé à un groupe, s’ils en font partie. Sinon : <em>403 Accès interdit</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>@id</code> dans l’URL : l’identifiant de l’<strong>article</strong>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">JSON avec <code>data.survey</code> : <code>id</code>, <code>question</code>, <code>options</code> et
        <code>previousAnswers</code> (null si vous n’avez pas répondu).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">La connexion est vérifiée en premier, puis le droit de lire l’article (<em>403</em>, y compris pour un article
        inexistant). Rien de rattaché à l’article : <em>400</em>. Options enregistrées illisibles : erreur serveur.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::saveSurveyReply">POST /api/survey/reply</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Członek mogący czytać artykuł</span>
        <span class="badge bg-success">odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zwraca ankietę z artykułu wraz z poprzednią odpowiedzią, aby wypełnić okno odpowiedzi.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Zalogowani członkowie, którzy mogą <strong>przeczytać artykuł</strong>. Autor i redaktorzy naczelni mogą zawsze;
        pozostali tylko, gdy jest opublikowany, a jeśli jest zastrzeżony dla grupy, gdy do niej należą. W przeciwnym razie: <em>403 Brak
        dostępu</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>@id</code> w adresie URL: identyfikator <strong>artykułu</strong>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">JSON z <code>data.survey</code>: <code>id</code>, <code>question</code>, <code>options</code> i
        <code>previousAnswers</code> (null, jeśli nie ma odpowiedzi).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Najpierw sprawdzane jest zalogowanie, potem prawo do przeczytania artykułu (<em>403</em>, także dla nieistniejącego
        artykułu). Brak elementu w artykule: <em>400</em>. Nieczytelne zapisane opcje: błąd serwera.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::saveSurveyReply">POST /api/survey/reply</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleApi.saveOrderReply',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Member who can read the article</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves your reply to the group order of an article.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Signed-in members who can <strong>read the article</strong>. The author and editors can always read it; anyone else
        needs it to be published and, if it is restricted to a group, to belong to that group. Otherwise: <em>403 Forbidden</em>. You can
        only create or change <strong>your own</strong> reply.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">JSON body: <code>order_id</code> (required) and <code>order_answers</code> (chosen answers; empty list if
        omitted).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">The first reply is created; sending again replaces it. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">Checked in this order: sign-in (<em>403</em>), request body and identifier (<em>400</em>), right to read the article
        (<em>403</em>). The closing date hides the reply button but is not checked by this route.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::showOrderReplyForm">GET /api/order/reply/@id</a></li><li><a
        href="/routes/help/OrderController::viewResults">Order results</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Membre pouvant lire l’article</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre votre réponse à la commande groupée d’un article.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres connectés qui peuvent <strong>lire l’article</strong>. L’auteur et les éditeurs le peuvent toujours ; les
        autres seulement s’il est publié et, s’il est réservé à un groupe, s’ils en font partie. Sinon : <em>403 Accès interdit</em>. Vous
        ne pouvez créer ou modifier que <strong>votre propre</strong> réponse.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Corps JSON : <code>order_id</code> (obligatoire) et <code>order_answers</code> (réponses choisies ; liste vide si
        absent).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">La première réponse est créée ; un nouvel envoi la remplace. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Sont vérifiés dans l’ordre : la connexion (<em>403</em>), le corps de la requête et l’identifiant (<em>400</em>), le
        droit de lire l’article (<em>403</em>). La date de clôture masque le bouton de réponse mais n’est pas vérifiée par cette route.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::showOrderReplyForm">GET /api/order/reply/@id</a></li><li><a
        href="/routes/help/OrderController::viewResults">Résultats de la commande</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Członek mogący czytać artykuł</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje Twoją odpowiedź na zamówienie grupowe w artykule.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Zalogowani członkowie, którzy mogą <strong>przeczytać artykuł</strong>. Autor i redaktorzy naczelni mogą zawsze;
        pozostali tylko, gdy jest opublikowany, a jeśli jest zastrzeżony dla grupy, gdy do niej należą. W przeciwnym razie: <em>403 Brak
        dostępu</em>. Możesz utworzyć lub zmienić tylko <strong>własną</strong> odpowiedź.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Treść JSON: <code>order_id</code> (wymagane) i <code>order_answers</code> (wybrane odpowiedzi; pusta lista, jeśli
        brak).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Pierwsza odpowiedź jest tworzona; ponowne wysłanie ją zastępuje. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Kolejno sprawdzane są: zalogowanie (<em>403</em>), treść żądania i identyfikator (<em>400</em>), prawo do
        przeczytania artykułu (<em>403</em>). Data zamknięcia ukrywa przycisk odpowiedzi, ale ta trasa jej nie sprawdza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::showOrderReplyForm">GET /api/order/reply/@id</a></li><li><a
        href="/routes/help/OrderController::viewResults">Wyniki zamówienia</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleApi.saveSurveyReply',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Member who can read the article</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves your reply to the survey of an article.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Signed-in members who can <strong>read the article</strong>. The author and editors can always read it; anyone else
        needs it to be published and, if it is restricted to a group, to belong to that group. Otherwise: <em>403 Forbidden</em>. You can
        only create or change <strong>your own</strong> reply.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">JSON body: <code>survey_id</code> (required) and <code>survey_answers</code> (chosen answers; empty list if
        omitted).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">The first reply is created; sending again replaces it. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">Checked in this order: sign-in (<em>403</em>), request body and identifier (<em>400</em>), right to read the article
        (<em>403</em>). The closing date hides the reply button but is not checked by this route.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::showSurveyReplyForm">GET /api/survey/reply/@id</a></li><li><a
        href="/routes/help/SurveyController::viewResults">Survey results</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Membre pouvant lire l’article</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre votre réponse au sondage d’un article.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres connectés qui peuvent <strong>lire l’article</strong>. L’auteur et les éditeurs le peuvent toujours ; les
        autres seulement s’il est publié et, s’il est réservé à un groupe, s’ils en font partie. Sinon : <em>403 Accès interdit</em>. Vous
        ne pouvez créer ou modifier que <strong>votre propre</strong> réponse.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Corps JSON : <code>survey_id</code> (obligatoire) et <code>survey_answers</code> (réponses choisies ; liste vide si
        absent).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">La première réponse est créée ; un nouvel envoi la remplace. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Sont vérifiés dans l’ordre : la connexion (<em>403</em>), le corps de la requête et l’identifiant (<em>400</em>), le
        droit de lire l’article (<em>403</em>). La date de clôture masque le bouton de réponse mais n’est pas vérifiée par cette route.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::showSurveyReplyForm">GET /api/survey/reply/@id</a></li><li><a
        href="/routes/help/SurveyController::viewResults">Résultats du sondage</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Członek mogący czytać artykuł</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje Twoją odpowiedź na ankietę w artykule.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Zalogowani członkowie, którzy mogą <strong>przeczytać artykuł</strong>. Autor i redaktorzy naczelni mogą zawsze;
        pozostali tylko, gdy jest opublikowany, a jeśli jest zastrzeżony dla grupy, gdy do niej należą. W przeciwnym razie: <em>403 Brak
        dostępu</em>. Możesz utworzyć lub zmienić tylko <strong>własną</strong> odpowiedź.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Treść JSON: <code>survey_id</code> (wymagane) i <code>survey_answers</code> (wybrane odpowiedzi; pusta lista, jeśli
        brak).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Pierwsza odpowiedź jest tworzona; ponowne wysłanie ją zastępuje. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Kolejno sprawdzane są: zalogowanie (<em>403</em>), treść żądania i identyfikator (<em>400</em>), prawo do
        przeczytania artykułu (<em>403</em>). Data zamknięcia ukrywa przycisk odpowiedzi, ale ta trasa jej nie sprawdza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ArticleApi::showSurveyReplyForm">GET /api/survey/reply/@id</a></li><li><a
        href="/routes/help/SurveyController::viewResults">Wyniki ankiety</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ArticleApi.designVote',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Redactor (isRedactor)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Records your vote on a design proposal.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>Redactor</strong> authorization. Each one only creates or changes their own vote.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">JSON body: <code>designId</code> and <code>vote</code> (<code>voteUp</code>, <code>voteDown</code> or
        <code>voteNeutral</code>, the default).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">A new vote replaces your previous one. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">Not a redactor: <em>403</em>. Invalid body: <em>400</em>. A <code>vote</code> outside the three values is rejected by
        the database (server error). The route does not check that <code>designId</code> exists.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::index">Design proposals (/designs)</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Rédacteur (isRedactor)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre votre vote sur une proposition de design.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>Rédacteur</strong>. Chacun ne crée ou ne modifie que son propre
        vote.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Corps JSON : <code>designId</code> et <code>vote</code> (<code>voteUp</code>, <code>voteDown</code> ou
        <code>voteNeutral</code>, valeur par défaut).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Un nouveau vote remplace le précédent. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Pas rédacteur : <em>403</em>. Corps invalide : <em>400</em>. Un <code>vote</code> hors des trois valeurs est rejeté
        par la base (erreur serveur). La route ne vérifie pas que <code>designId</code> existe.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::index">Propositions de design (/designs)</a></li></ul>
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
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">Redaktor (isRedactor)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje Twój głos na propozycję projektu.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>Redaktor</strong>. Każdy tworzy lub zmienia tylko własny głos.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Treść JSON: <code>designId</code> i <code>vote</code> (<code>voteUp</code>, <code>voteDown</code> lub
        <code>voteNeutral</code>, domyślnie).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Nowy głos zastępuje poprzedni. JSON <code>{success, message, data}</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Brak uprawnień redaktora: <em>403</em>. Nieprawidłowa treść: <em>400</em>. <code>vote</code> spoza trzech wartości
        odrzuca baza danych (błąd serwera). Trasa nie sprawdza, czy <code>designId</code> istnieje.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/DesignController::index">Propozycje projektów (/designs)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 133;
    }
}
