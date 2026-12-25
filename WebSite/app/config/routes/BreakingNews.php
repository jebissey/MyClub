<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\BreakingNews\BreakingNewsController;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class BreakingNews implements RouteInterface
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
        $controller = fn() => $this->controllerFactory->make(BreakingNewsController::class);

        $this->routes[] = new Route('GET  /breakingNews', $controller, 'index');
        $this->routes[] = new Route('GET  /breakingNews/help', $controller, 'help');

        $this->routes[] = new Route('GET  /breakingNews/create', $controller, 'create');
        $this->routes[] = new Route('POST /breakingNews/create', $controller, 'insert');
        $this->routes[] = new Route('GET  /breakingNews/create/help', $controller, 'help');

        $this->routes[] = new Route('GET  /breakingNews/edit/help', $controller, 'help');
        $this->routes[] = new Route('GET  /breakingNews/edit/@id:[0-9]+', $controller, 'edit');
        $this->routes[] = new Route('POST /breakingNews/edit/@id:[0-9]+', $controller, 'update');

        $this->routes[] = new Route('POST /breakingNews/delete/@id:[0-9]+', $controller, 'delete');

        return $this->routes;
    }
}
