<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Article\OrderController;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class Order implements RouteInterface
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
        $orderController = fn() => $this->controllerFactory->make(OrderController::class);

        $this->routes[] = new Route('GET  /order/add/@id:[0-9]+', $orderController, 'add');
        $this->routes[] = new Route('GET  /order/add/help', $orderController, 'help');

        $this->routes[] = new Route('POST /order/create', $orderController, 'createOrUpdate');
        $this->routes[] = new Route('GET  /order/results/@id:[0-9]+', $orderController, 'viewResults');

        return $this->routes;
    }
}
