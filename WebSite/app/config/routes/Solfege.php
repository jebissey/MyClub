<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Games\Solfege\SolfegeController;

final class Solfege implements RouteInterface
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
        $solfegeController = fn() => $this->controllerFactory->make(SolfegeController::class);

        $this->routes[] = new Route('GET  /game/solfege/learn', $solfegeController, 'learn');
        $this->routes[] = new Route('GET  /game/solfege/learn/help', $solfegeController, 'learnHelp');

        $this->routes[] = new Route('POST /game/solfege/save-score', $solfegeController, 'saveScore');

        return $this->routes;
    }
}
