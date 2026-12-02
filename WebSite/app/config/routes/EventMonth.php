<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Event\EventMonthController;

final class EventMonth implements RouteInterface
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
        $eventMonthController = fn() => $this->controllerFactory->make(EventMonthController::class);

        $this->routes[] = new Route('GET  /monthEvents', $eventMonthController, 'monthEvents');
        $this->routes[] = new Route('GET  /monthEvents/help', $eventMonthController, 'monthEventsHelp');

        return $this->routes;
    }
}
