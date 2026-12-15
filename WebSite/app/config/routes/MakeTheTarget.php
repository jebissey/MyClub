<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Games\MakeTheTarget\MakeTheTargetController;

final class MakeTheTarget implements RouteInterface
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
        $makeTheTargetController = fn() => $this->controllerFactory->make(MakeTheTargetController::class);

        $this->routes[] = new Route('GET /game/makethetarget', $makeTheTargetController, 'play');
        $this->routes[] = new Route('GET /game/makethetarget/help', $makeTheTargetController, 'playHelp');

        $this->routes[] = new Route('GET /game/makethetarget/statistics', $makeTheTargetController, 'statistics');
        $this->routes[] = new Route('GET /game/makethetarget/statistics/help', $makeTheTargetController, 'statisticsHelp');

        return $this->routes;
    }
}
