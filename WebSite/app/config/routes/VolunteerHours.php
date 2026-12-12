<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\PersonManager\VolunteerHoursController;

final class VolunteerHours implements RouteInterface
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
        $volunteerHoursController = fn() => $this->controllerFactory->make(VolunteerHoursController::class);

        $this->routes[] = new Route('GET  /all/volunteerHours', $volunteerHoursController, 'index');
        $this->routes[] = new Route('GET  /all/volunteerHours/help', $volunteerHoursController, 'help');

        return $this->routes;
    }
}
