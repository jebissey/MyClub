<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ApiFactory;
use app\apis\QuizApi as QuizGameApi;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class QuizApi implements RouteInterface
{
    /**
     * @var array<int, Route>
     */
    private array $routes = [];

    public function __construct(private readonly ApiFactory $apiFactory)
    {
    }

    /**
     * @return array<int, Route>
     */
    public function get(): array
    {
        $target = fn() => $this->apiFactory->make(QuizGameApi::class);

        $this->routes[] = new Route('GET  /api/quiz/@id:[0-9]+', $target, 'state');
        $this->routes[] = new Route('POST /api/quiz/@id:[0-9]+/join', $target, 'join');
        $this->routes[] = new Route('POST /api/quiz/@id:[0-9]+/answer', $target, 'answer');

        return $this->routes;
    }
}
