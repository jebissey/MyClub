<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Quiz\QuizController;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class Quiz implements RouteInterface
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
        $target = fn() => $this->controllerFactory->make(QuizController::class);

        $this->routes[] = new Route('GET  /quiz', $target, 'index');
        $this->routes[] = new Route('GET  /quiz/help', $target, 'help');

        $this->routes[] = new Route('GET  /quiz/create', $target, 'create');
        $this->routes[] = new Route('POST /quiz/create', $target, 'insert');
        $this->routes[] = new Route('GET  /quiz/create/help', $target, 'help');

        $this->routes[] = new Route('GET  /quiz/edit/help', $target, 'help');
        $this->routes[] = new Route('GET  /quiz/edit/@id:[0-9]+', $target, 'edit');
        $this->routes[] = new Route('POST /quiz/edit/@id:[0-9]+', $target, 'update');

        $this->routes[] = new Route('POST /quiz/delete/@id:[0-9]+', $target, 'delete');

        $this->routes[] = new Route('GET  /quiz/results/help', $target, 'help');
        $this->routes[] = new Route('GET  /quiz/results/@id:[0-9]+', $target, 'results');
        
        $this->routes[] = new Route('POST /quiz/start/@id:[0-9]+', $target, 'start');
        $this->routes[] = new Route('POST /quiz/reset/@id:[0-9]+', $target, 'reset');

        return $this->routes;
    }
}
