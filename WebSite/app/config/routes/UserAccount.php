<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\User\UserAccountController;

final class UserAccount implements RouteInterface
{
    /**
     * @var array<int, Route>
     */
    private array $routes = [];

    public function __construct(private readonly ControllerFactory $controllerFactory)
    {
    }

    /**
     * @return array<int, Route>
     */
    public function get(): array
    {
        $userAccountController = fn() => $this->controllerFactory->make(UserAccountController::class);

        $this->routes[] = new Route('GET  /user/account', $userAccountController, 'account');
        $this->routes[] = new Route('POST /user/account', $userAccountController, 'accountSave');
        $this->routes[] = new Route('POST /user/account/password', $userAccountController, 'changePassword');
        $this->routes[] = new Route('GET  /user/account/help', $userAccountController, 'help');

        return $this->routes;
    }
}
