<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\PersonManager\ImportController;

final class Import implements RouteInterface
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
        $importController = fn() => $this->controllerFactory->make(ImportController::class);

        $this->routes[] = new Route('GET  /import', $importController, 'showImportForm');
        $this->routes[] = new Route('POST /import', $importController, 'processImport');
        $this->routes[] = new Route('GET  /import/help', $importController, 'showImportFormHelp');

        return $this->routes;
    }
}
