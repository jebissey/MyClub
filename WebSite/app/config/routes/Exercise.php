<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Exercise\ExerciseController;

final class Exercise implements RouteInterface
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
        $ctrl = fn() => $this->controllerFactory->make(ExerciseController::class);

        $this->routes[] = new Route('GET  /exercise', $ctrl, 'create');
        $this->routes[] = new Route('GET  /exercise/edit/@id:[0-9]+', $ctrl, 'edit');
        $this->routes[] = new Route('POST /exercise/save/@id:[0-9]+', $ctrl, 'save');
        $this->routes[] = new Route('GET  /exercise/play/@id:[0-9]+', $ctrl, 'play');

        $this->routes[] = new Route('GET  /exercises', $ctrl, 'index');
        $this->routes[] = new Route('GET  /exercises/help', $ctrl, 'indexHelp');

        return $this->routes;
    }
}
