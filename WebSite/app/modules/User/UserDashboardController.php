<?php

declare(strict_types=1);

namespace app\modules\User;

use app\enums\Navbar;
use app\helpers\Application;
use app\modules\Common\AbstractController;
use app\modules\User\viewModels\UserDashboardViewModel;

final class UserDashboardController extends AbstractController
{
    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    public function help(): void
    {
        $this->renderHelp('Help_User', fn($u) => $u->isConnected(), __FILE__, __LINE__);
    }

    public function user(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }
        $this->setNavbar(Navbar::User);

        $viewModel = new UserDashboardViewModel(
            content: ($this->t)('User'),
            layoutParams: $this->getAllParams([]),
        );
        $this->views->render('User/views/user.latte', $viewModel);
    }
}
