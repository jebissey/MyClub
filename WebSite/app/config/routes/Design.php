<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Designer\DesignController;

final class Design implements RouteInterface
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
        $designController = fn() => $this->controllerFactory->make(DesignController::class);

        $this->routes[] = new Route('GET  /design/create', $designController, 'create');
        $this->routes[] = new Route('GET  /design/create/help', $designController, 'showCreateHelp');
        $this->routes[] = new Route('POST /design/save', $designController, 'save');

        $this->routes[] = new Route('GET  /designs', $designController, 'index');
        $this->routes[] = new Route('GET  /designs/help', $designController, 'help');

        return $this->routes;
    }
}
