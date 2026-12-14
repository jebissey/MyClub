<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Article\ArticleStatisticsController;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class ArticleStatistics implements RouteInterface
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
        $articleStatisticsController = fn() => $this->controllerFactory->make(ArticleStatisticsController::class);

        $this->routes[] = new Route('GET  /articles/crosstab', $articleStatisticsController, 'showArticleCrosstab');
        $this->routes[] = new Route('GET  /articles/crosstab/help', $articleStatisticsController, 'showArticleCrosstabHelp');

        $this->routes[] = new Route('GET  /topArticles', $articleStatisticsController, 'topArticlesByPeriod');
        $this->routes[] = new Route('GET  /topArticles/help', $articleStatisticsController, 'topArticlesByPeriodHelp');

        return $this->routes;
    }
}
