<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\PersonManager\RegistrationController;

final class Registration implements RouteInterface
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
        $registrationController = fn() => $this->controllerFactory->make(RegistrationController::class);

        $this->routes[] = new Route('GET /registration', $registrationController, 'index');
        $this->routes[] = new Route('GET /registration/groups/@id:[0-9]+', $registrationController, 'getPersonGroups');
        $this->routes[] = new Route('GET /registration/help', $registrationController, 'help');

        return $this->routes;
    }
}
