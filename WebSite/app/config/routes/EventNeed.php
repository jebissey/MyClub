<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Event\EventNeedController;

final class EventNeed implements RouteInterface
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
        $eventNeedController = fn() => $this->controllerFactory->make(EventNeedController::class);

        $this->routes[] = new Route('GET /needs', $eventNeedController, 'needs');
        $this->routes[] = new Route('GET /needs/help', $eventNeedController, 'help');

        return $this->routes;
    }
}
