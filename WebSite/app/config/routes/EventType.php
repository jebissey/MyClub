<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Event\EventTypeController;

final class EventType implements RouteInterface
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
        $eventTypeController = fn() => $this->controllerFactory->make(EventTypeController::class);

        $this->routes[] = new Route('GET  /eventTypes', $eventTypeController, 'index');
        $this->routes[] = new Route('GET  /eventTypes/help', $eventTypeController, 'showEventTypesHelp');

        $this->routes[] = new Route('GET  /eventType/create', $eventTypeController, 'create');

        $this->routes[] = new Route('GET  /eventType/edit/@id:[0-9]+', $eventTypeController, 'edit');
        $this->routes[] = new Route('POST /eventType/edit/@id:[0-9]+', $eventTypeController, 'update');
        $this->routes[] = new Route('GET  /eventType/edit/help', $eventTypeController, 'showEventTypeEditHelp');

        $this->routes[] = new Route('GET  /eventType/delete/@id:[0-9]+', $eventTypeController, 'delete');

        return $this->routes;
    }
}
