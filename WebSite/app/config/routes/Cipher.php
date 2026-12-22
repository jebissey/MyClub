<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Cipher\CipherController;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class Cipher implements RouteInterface
{
    /** @var array<int, Route> */
    private array $routes = [];

    public function __construct(private readonly ControllerFactory $controllerFactory)
    {
    }

    /** @return array<int, Route> */
    public function get(): array
    {
        $controller = fn() => $this->controllerFactory->make(CipherController::class);

        $this->routes[] = new Route('GET /cipher', $controller, 'show');
        $this->routes[] = new Route('GET /cipher/help', $controller, 'showHelp');

        return $this->routes;
    }
}
