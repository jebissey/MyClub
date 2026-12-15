<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Games\Leapfrog\LeapfrogController;

final class Leapfrog implements RouteInterface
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
        $leapfrogController = fn() => $this->controllerFactory->make(LeapfrogController::class);

        $this->routes[] = new Route('GET /game/leapfrog', $leapfrogController, 'play');
        $this->routes[] = new Route('GET /game/leapfrog/help', $leapfrogController, 'playHelp');

        $this->routes[] = new Route('GET /game/leapfrog/statistics', $leapfrogController, 'statistics');
        $this->routes[] = new Route('GET /game/leapfrog/statistics/help', $leapfrogController, 'statisticsHelp');

        return $this->routes;
    }
}
