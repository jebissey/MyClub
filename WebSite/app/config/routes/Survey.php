<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\Article\SurveyController;

final class Survey implements RouteInterface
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
        $surveyController = fn() => $this->controllerFactory->make(SurveyController::class);

        $this->routes[] = new Route('GET  /survey/add/@id:[0-9]+', $surveyController, 'add');
        $this->routes[] = new Route('GET  /survey/add/help', $surveyController, 'help');

        $this->routes[] = new Route('POST /survey/create', $surveyController, 'createOrUpdate');
        $this->routes[] = new Route('GET  /survey/results/@id:[0-9]+', $surveyController, 'viewResults');

        return $this->routes;
    }
}
