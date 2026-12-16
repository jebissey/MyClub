<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Games\Karaoke\KaraokeController;

final class Karaoke implements RouteInterface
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
        $karaokeController = fn() => $this->controllerFactory->make(KaraokeController::class);

        $this->routes[] = new Route('GET /game/karaoke/@song:[A-Za-z0-9_]+', $karaokeController, 'play');

        $this->routes[] = new Route('GET /game/karaoke/files/@name:[A-Za-z0-9_]+', $karaokeController, 'files');
        $this->routes[] = new Route('GET /game/karaoke/help', $karaokeController, 'playHelp');

        return $this->routes;
    }
}
