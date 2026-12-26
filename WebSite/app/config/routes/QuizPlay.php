<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Quiz\QuizPlayController;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class QuizPlay implements RouteInterface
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
        $target = fn() => $this->controllerFactory->make(QuizPlayController::class);

        $this->routes[] = new Route('GET  /quizzes', $target, 'index');
        $this->routes[] = new Route('GET  /quizzes/help', $target, 'help');

        $this->routes[] = new Route('GET  /quiz/play/help', $target, 'help');
        $this->routes[] = new Route('GET  /quiz/play/@id:[0-9]+', $target, 'play');

        return $this->routes;
    }
}
