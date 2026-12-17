<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\User\UserVolunteerHoursController;

final class UserVolunteerHours implements RouteInterface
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
        $userVolunteerHoursController = fn() => $this->controllerFactory->make(UserVolunteerHoursController::class);

        $this->routes[] = new Route('GET /user/volunteerHours', $userVolunteerHoursController, 'index');
        $this->routes[] = new Route('GET  /user/volunteerHours/export', $userVolunteerHoursController, 'export');

        return $this->routes;
    }
}
