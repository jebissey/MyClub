<?php

declare(strict_types=1);

namespace app\modules\BreakingNews;

use app\enums\Navbar;
use app\helpers\Application;
use app\helpers\MyClubDateTime;
use app\models\BreakingNewsDataHelper;
use app\modules\BreakingNews\valueObjects\BreakingNewsInput;
use app\modules\BreakingNews\valueObjects\BreakingNewsRow;
use app\modules\BreakingNews\viewModels\BreakingNewsEditViewModel;
use app\modules\BreakingNews\viewModels\BreakingNewsListViewModel;
use app\modules\Common\AbstractController;

final class BreakingNewsController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly BreakingNewsDataHelper $breakingNewsDataHelper,
    ) {
        parent::__construct($application);
    }

    public function index(): void
    {
        if (!$this->isRedactorRequest('GET', __LINE__)) {
            return;
        }

        $this->setNavbar(Navbar::Redactor);
        $viewModel = new BreakingNewsListViewModel(
            newsList: $this->breakingNewsDataHelper->getAll(),
            audiences: $this->breakingNewsDataHelper->getAudiences(),
            memberId: $this->memberId(),
            now: MyClubDateTime::nowLocal(),
            layoutParams: $this->layoutParams(),
        );
        $this->views->render('BreakingNews/views/breakingNews_index.latte', $viewModel);
    }

    public function help(): void
    {
        $this->renderContextualHelp(fn($u) => $u->isRedactor(), __FILE__, __LINE__);
    }

    public function create(): void
    {
        if ($this->isRedactorRequest('GET', __LINE__)) {
            $this->renderForm(null, '/breakingNews/create');
        }
    }

    public function insert(): void
    {
        if (!$this->isRedactorRequest('POST', __LINE__)) {
            return;
        }

        $input = $this->readInput();
        if ($input !== null) {
            $this->breakingNewsDataHelper->create($input, $this->memberId());
            $this->redirect('/breakingNews');
        }
    }

    public function edit(int $id): void
    {
        if (!$this->isRedactorRequest('GET', __LINE__)) {
            return;
        }

        $news = $this->loadOwnNews($id);
        if ($news !== null) {
            $this->renderForm($news, '/breakingNews/edit/' . $id);
        }
    }

    public function update(int $id): void
    {
        if (!$this->isRedactorRequest('POST', __LINE__) || $this->loadOwnNews($id) === null) {
            return;
        }

        $input = $this->readInput();
        if ($input !== null) {
            $this->breakingNewsDataHelper->update($id, $input);
            $this->redirect('/breakingNews');
        }
    }

    public function delete(int $id): void
    {
        if (!$this->isRedactorRequest('POST', __LINE__) || $this->loadOwnNews($id) === null) {
            return;
        }

        $this->breakingNewsDataHelper->remove($id);
        $this->redirect('/breakingNews');
    }

    #region Private functions
    private function isRedactorRequest(string $method, int $line): bool
    {
        return $this->userIsAllowedAndMethodIsGood($method, fn($u) => $u->isRedactor(), __FILE__, $line);
    }

    private function memberId(): int
    {
        return $this->application->getConnectedUser()->person->id
            ?? Application::unreachable('A redactor must be a connected member');
    }

    /** Only the author may change a breaking news, as for articles. */
    private function loadOwnNews(int $id): ?BreakingNewsRow
    {
        $news = $this->breakingNewsDataHelper->find($id);
        if ($news === null || $news->createdBy !== $this->memberId()) {
            $this->errors->forbidden(__FILE__, __LINE__);
            return null;
        }

        return $news;
    }

    private function readInput(): ?BreakingNewsInput
    {
        $input = BreakingNewsInput::fromForm($this->input->form());
        if ($input === null) {
            $this->errors->badRequest($this->translate('breaking_news.error.invalid'), __FILE__, __LINE__);
        }

        return $input;
    }

    private function renderForm(?BreakingNewsRow $news, string $action): void
    {
        $startTime = $news->startTime ?? MyClubDateTime::nowLocal();

        $viewModel = new BreakingNewsEditViewModel(
            news: $news,
            action: $action,
            startTime: str_replace(' ', 'T', substr($startTime, 0, 16)),
            groups: $this->getActiveGroups(),
            layoutParams: $this->layoutParams(),
        );
        $this->views->render('BreakingNews/views/breakingNews_edit.latte', $viewModel);
    }

    /** @return array<string, mixed> */
    private function layoutParams(): array
    {
        return $this->getAllParams(['page' => $this->application->getConnectedUser()->getPage()]);
    }
    #endregion
}
