<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Event\EventAvailabilitiesController;

final class EventAvailabilities implements RouteInterface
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
        $eventAvailabilityController = fn() => $this->controllerFactory->make(EventAvailabilitiesController::class);

        $this->routes[] = new Route('GET  /availabilities', $eventAvailabilityController, 'showAvailabilityStats');
        $this->routes[] = new Route('GET  /availabilities/help', $eventAvailabilityController, 'help');

        return $this->routes;
    }
}
