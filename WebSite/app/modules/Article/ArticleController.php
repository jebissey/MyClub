<?php

declare(strict_types=1);

namespace app\modules\Article;

use app\enums\ArticleAccess;
use app\enums\FilterInputRule;
use app\enums\Navbar;
use app\exceptions\EmailException;
use app\exceptions\IntegrityException;
use app\exceptions\QueryException;
use app\helpers\Application;
use app\helpers\GravatarHandler;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\ArticleDataHelper;
use app\models\CarouselDataHelper;
use app\models\ChatMessageDataHelper;
use app\models\MessageDataHelper;
use app\models\PersonDataHelper;
use app\modules\Article\services\ArticleAlertService;
use app\modules\Article\services\ArticleAuthorizationService;
use app\modules\Article\services\ArticleWriteService;
use app\modules\Article\valueObjects\ArticleUpdate;
use app\modules\Article\viewModels\ArticleCarouselViewModel;
use app\modules\Article\viewModels\ArticleEditViewModel;
use app\modules\Article\viewModels\ArticleShowViewModel;
use app\modules\Article\viewModels\ChangeOwnerViewModel;
use app\modules\Article\viewModels\PublishViewModel;
use app\modules\Article\viewModels\RedactorHomeViewModel;
use app\modules\Common\services\AnonymousAccessService;
use app\modules\Common\services\ArticleService;
use app\modules\Common\services\EmailService;
use app\modules\Common\services\MessageService;
use app\modules\Common\valueObjects\ClosingVisibilityRow;
use app\modules\Common\viewModels\ChatViewModel;

/**
 * @phpstan-import-type ClosingVisibilityRowShape from ClosingVisibilityRow
 */
final class ArticleController extends ArticleAccessController
{
    public function __construct(
        Application $application,
        ArticleDataHelper $articleDataHelper,
        ArticleAuthorizationService $authorizationService,
        AnonymousAccessService $anonymousAccessService,
        private readonly PersonDataHelper $personDataHelper,
        private readonly MessageDataHelper $messageDataHelper,
        private readonly EmailService $emailService,
        private readonly ArticleService $articleService,
        private readonly CarouselDataHelper $carouselDataHelper,
        private readonly ArticleAlertService $articleAlertService,
        private readonly ChatMessageDataHelper $chatMessageDataHelper,
        private readonly ArticleWriteService $writeService,
    ) {
        parent::__construct(
            $application,
            $articleDataHelper,
            $authorizationService,
            $anonymousAccessService,
        );
    }

    public function carousel(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $article = $this->unwrapOrRespond(
            $this->loadAuthorized($id, $this->authorizationService->canEdit(...)),
            $id
        );
        if ($article === null) {
            return;
        }

        $viewModel = new ArticleCarouselViewModel(
            article: $article,
            carouselItems: $this->carouselDataHelper->getCarouselItems($id),
            layoutParams: $this->getAllParams([]),
        );

        $this->views->render('Article/views/article_carousel.latte', $viewModel);
    }

    public function changeOwner(int $id): void
    {
        if (!$this->authorizationService->canChangeOwner($this->application->getConnectedUser())) {
            $this->errors->forbidden(__FILE__, __LINE__);
            return;
        }
        if (!$this->dataHelper->get('Article', ['Id' => $id], 'Id')) {
            $this->respondToDenial(ArticleAccess::NotFound, $id);
            return;
        }

        $method = WebApp::getRequestMethod();
        if ($method === 'POST') {
            $this->applyOwnerChange($id);
            return;
        }
        if ($method === 'GET') {
            $this->showOwnerForm($id);
            return;
        }
        $this->errors->methodNotAllowed(__FILE__, __LINE__);
    }

    public function create(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            return;
        }

        $articleId = $this->articleService->createWithMedia($this->connectedPersonId());

        $this->redirect('/article/edit/' . $articleId);
    }

    public function delete(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            return;
        }

        $article = $this->unwrapOrRespond(
            $this->loadAuthorized($id, $this->authorizationService->canDelete(...)),
            $id
        );
        if ($article === null) {
            return;
        }

        $this->dataHelper->delete('Article', ['Id' => $id]);
        $this->redirect('/articles');
    }

    public function edit(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $connectedUser = $this->application->getConnectedUser();
        if ($connectedUser->person === null || !$connectedUser->isRedactor()) {
            $this->errors->forbidden(__FILE__, __LINE__);
            return;
        }

        $article = $this->unwrapOrRespond(
            $this->loadAuthorized($id, $this->authorizationService->canEdit(...)),
            $id
        );
        if ($article === null) {
            return;
        }

        $viewModel = new ArticleEditViewModel(
            id: $id,
            article: $article,
            groups: array_values(
                $this->dataHelper->gets('Group', ['Inactivated' => 0], 'Id, Name', 'Name')
            ),
            hasSurvey: $this->dataHelper->get('Survey', ['IdArticle' => $id], 'ClosingDate') ?: null,
            hasOrder: $this->dataHelper->get('Order', ['IdArticle' => $id], 'ClosingDate') ?: null,
            userConnected: $connectedUser->person ?? false,
            navItems: $this->getNavItems($connectedUser->person->email),
            publishedBy: $this->publisherName($article->publishedBy, $article->createdBy),
            carouselItems: $this->carouselDataHelper->getCarouselItems($id),
            layoutParams: $this->getAllParams([]),
        );

        $this->views->render('Article/views/article_edit.latte', $viewModel);
    }

    public function fetchEmailsForArticle(int $idArticle): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            return;
        }

        $article = $this->dataHelper->get('Article', ['Id' => $idArticle], 'CreatedBy');
        if (!$article) {
            $this->respondToDenial(ArticleAccess::NotFound, $idArticle);
            return;
        }
        /** @var object{CreatedBy: int} $article */
        $articleCreator = $this->dataHelper->get('Individual', ['Id' => $article->CreatedBy], 'Email');
        /** @var object{Email: string}|false $articleCreator */
        if ($articleCreator === false) {
            $msg = str_replace(
                '{id}',
                (string)$idArticle,
                ($this->t)('article.error.unknown_author')
            );
            $this->errors->badRequest($msg, __FILE__, __LINE__);
            return;
        }

        $alert = $this->articleAlertService->prepare($idArticle, $articleCreator->Email, $this->t);

        try {
            $sent = $this->emailService->send($alert->message);
        } catch (EmailException) {
            // The service already logged the technical reason (SMTP error or quota)
            $sent = false;
        }

        if ($sent) {
            MessageService::set(($this->t)('article.success.email_sent') . ' (' . $alert->recipientCount . ')');
        } else {
            MessageService::set(($this->t)('article.error.email_failed'), 'danger');
        }

        $this->redirect('/article/' . $idArticle);
    }

    public function help(): void
    {
        $this->renderHelp('Help_Redactor', fn($u) => $u->isRedactor(), __FILE__, __LINE__);
    }

    public function home(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            $this->setNavbar(Navbar::Redactor);
            $viewModel = new RedactorHomeViewModel(
                content: '',
                layoutParams: $this->getAllParams([
                    'page' => $this->application->getConnectedUser()->getPage(),
                ]),
            );
            $this->views->render('Article/views/redactor.latte', $viewModel);
        }
    }

    public function publish(int $id): void
    {
        if (!$this->application->getConnectedUser()->isRedactor()) {
            $this->errors->forbidden(__FILE__, __LINE__);
            return;
        }

        // Applies to GET and POST: the form is only shown to someone who can submit it
        $article = $this->unwrapOrRespond(
            $this->loadAuthorized($id, $this->authorizationService->canPublish(...)),
            $id
        );
        if ($article === null) {
            return;
        }

        $method = WebApp::getRequestMethod();
        if ($method === 'POST') {
            $this->applyPublication($id);
            return;
        }
        if ($method === 'GET') {
            $this->showPublishForm($id);
            return;
        }
        $this->errors->methodNotAllowed(__FILE__, __LINE__);
    }

    public function show(int $id): void
    {
        $article = $this->readArticle($id);
        if ($article === null) {
            return;
        }
        $connectedUser = $this->application->getConnectedUser();

        try {
            [$message, $messageType] = MessageService::get();

            // Survey and Order are read once: the same rows feed the view and the visibility rules
            $survey = $this->dataHelper->get('Survey', ['IdArticle' => $id], 'Id, ClosingDate, Visibility');
            $order = $this->dataHelper->get('Order', ['IdArticle' => $id], 'Id, ClosingDate, Visibility');

            $viewModel = new ArticleShowViewModel(
                id: $id,
                article: $article,
                groups: array_values(
                    $this->dataHelper->gets('Group', ['Inactivated' => 0], 'Id, Name', 'Name')
                ),
                hasSurvey: $this->toClosingVisibility($survey),
                hasOrder: $this->toClosingVisibility($order),
                userConnected: $connectedUser->person !== null,
                navItems: $this->getNavItems($connectedUser->person?->email),
                publishedBy: $this->publisherName($article->publishedBy, $article->createdBy),
                canReadPool: $this->authorizationService->canReadSurveyResults(
                    $this->toClosingVisibility($survey),
                    $article,
                    $connectedUser
                ),
                canReadOrder: $this->authorizationService->canReadOrderResults(
                    $this->toClosingVisibility($order),
                    $article,
                    $connectedUser
                ),
                carouselItems: $this->carouselDataHelper->getCarouselItems($id),
                countOfMessages: $this->messageDataHelper->countUserMessagesForArticle($id),
                isCreator: $this->authorizationService->isOwner($article, $connectedUser),
                message: $message,
                messageType: $messageType,
                layoutParams: $this->getAllParams([]),
                btnParent: $this->resolveParentUrl('/articles'),
            );

            $this->views->render('Article/views/article_show.latte', $viewModel);
        } catch (QueryException $e) {
            $this->errors->badRequest($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function showArticleChat(int $articleId): void
    {
        $article = $this->readArticle($articleId);
        if ($article === null) {
            return;
        }

        $connectedUser = $this->application->getConnectedUser();
        $person = $connectedUser->person;
        if ($person === null) {
            // Public article, but the chat requires a signed-in member:
            // same flow as an anonymous visitor on a protected article.
            $this->handleAnonymousAccess();
            return;
        }

        $userImg = WebApp::getUserImg(
            $person->useGravatar,
            $person->email,
            $person->avatar,
            new GravatarHandler()
        );
        $lastLogId = isset($_SESSION['last_log_id']) && is_numeric($_SESSION['last_log_id'])
            ? (int)$_SESSION['last_log_id']
            : 0;

        $viewModel = new ChatViewModel(
            article: $article,
            event: null,
            group: null,
            messages: $this->chatMessageDataHelper->getArticleMessages($articleId),
            person: $person,
            navItems: $this->getNavItems($person->email),
            newMessages: $this->messageDataHelper->hasNewMessages($person->id, $lastLogId),
            btnParent: "/article/{$articleId}",
            layoutParams: $this->getAllParams([
                'page' => $connectedUser->getPage(),
                'userImg' => $userImg,
            ]),
        );
        $this->views->render('Common/views/chat.latte', $viewModel);
    }

    public function update(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            return;
        }

        $article = $this->unwrapOrRespond(
            $this->loadAuthorized($id, $this->authorizationService->canEdit(...)),
            $id
        );
        if ($article === null) {
            return;
        }

        $update = $this->readArticleUpdate();
        if ($update === null) {
            $_SESSION['error'] = ($this->t)('article.error.title_content_required');
        } else {
            $this->flashSaveResult($this->writeService->update($id, $update));
        }
        $this->redirect('/article/' . $id);
    }

    #region Private functions
    private function publisherName(?int $publishedBy, int $createdBy): string
    {
        if ($publishedBy === null || $publishedBy === $createdBy) {
            return '';
        }

        return $this->personDataHelper->getPublisher($publishedBy) ?? '';
    }

    private function toClosingVisibility(object|false $row): ?ClosingVisibilityRow
    {
        if ($row === false) {
            return null;
        }
        /** @var ClosingVisibilityRowShape $row */
        return ClosingVisibilityRow::fromStdClass($row);
    }

    private function applyOwnerChange(int $id): void
    {
        $input = WebApp::filterInput(
            ['newOwnerId' => FilterInputRule::Int->value],
            $this->flight->request()->data->getData()
        );
        $newOwnerId = $input['newOwnerId'] ?? null;
        if (!$newOwnerId) {
            $_SESSION['error'] = ($this->t)('article.error.owner_required');
            $this->redirect('/articles');
            return;
        }

        $this->flashSaveResult($this->writeService->changeOwner($id, To::int($newOwnerId)));
        $this->redirect('/article/' . $id);
    }

    private function showOwnerForm(int $id): void
    {
        $article = $this->articleDataHelper->getWithAuthor($id);
        if ($article === false) {
            $this->respondToDenial(ArticleAccess::NotFound, $id);
            return;
        }

        $this->views->render('Article/views/changeOwner.latte', new ChangeOwnerViewModel(
            article: $article,
            redactors: $this->personDataHelper->getRedactors(),
            layoutParams: $this->getAllParams([]),
        ));
    }

    private function applyPublication(int $id): void
    {
        $input = WebApp::filterInput([
            'isSpotlightActive' => FilterInputRule::Bool->value,
            'spotlightedUntil'  => FilterInputRule::DateTime->value,
            'published'         => FilterInputRule::Int->value,
        ], $this->flight->request()->data->getData());

        $isPublished = ($input['published'] ?? 0) === 1;
        $saved = $this->writeService->publish(
            $id,
            $isPublished ? $this->connectedPersonId() : null,
            $this->resolveSpotlightEnd($input),
        );

        $this->flashSaveResult($saved);
        $this->redirect('/article/' . $id);
    }

    private function showPublishForm(int $id): void
    {
        $article = $this->articleDataHelper->getWithAuthor($id);
        if ($article === false) {
            $this->respondToDenial(ArticleAccess::NotFound, $id);
            return;
        }

        $this->views->render('Article/views/publish.latte', new PublishViewModel(
            article: $article,
            layoutParams: $this->getAllParams([
                'page' => $this->application->getConnectedUser()->getPage(),
            ]),
        ));
    }

    /**
     * @param array<string, mixed> $input
     */
    private function resolveSpotlightEnd(array $input): ?string
    {
        if (!($input['isSpotlightActive'] ?? false)) {
            return null;
        }
        $until = $input['spotlightedUntil'] ?? null;

        return is_string($until) ? $until : date('Y-m-d H:i:s', strtotime('+1 week'));
    }

    private function readArticleUpdate(): ?ArticleUpdate
    {
        $input = WebApp::filterInput([
            'title'       => FilterInputRule::HtmlSafeName->value,
            'content'     => FilterInputRule::Html->value,
            'published'   => FilterInputRule::Int->value,
            'idGroup'     => FilterInputRule::Int->value,
            'membersOnly' => FilterInputRule::Int->value,
        ], $this->flight->request()->data->getData());

        $title = To::str($input['title'] ?? '');
        $content = To::str($input['content'] ?? '');
        if ($title === '' || $content === '') {
            return null;
        }

        return new ArticleUpdate(
            title: $title,
            content: $content,
            publishedBy: ($input['published'] ?? 0) === 1 ? $this->connectedPersonId() : null,
            groupId: isset($input['idGroup']) ? To::int($input['idGroup']) : null,
            membersOnly: To::int($input['membersOnly'] ?? 0),
        );
    }

    private function flashSaveResult(bool $saved): void
    {
        if ($saved) {
            $_SESSION['success'] = ($this->t)('article.success.updated');
            return;
        }
        $_SESSION['error'] = ($this->t)('article.error.update_failed');
    }

    private function connectedPersonId(): int
    {
        return $this->application->getConnectedUser()->person->id
            ?? throw new IntegrityException('Fatal error in file ' . __FILE__ . ' at line ' . __LINE__);
    }
    #endregion
}
