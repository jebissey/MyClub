<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\PersonManager\GroupController;

final class Group implements RouteInterface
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
        $groupController = fn() => $this->controllerFactory->make(GroupController::class);

        $this->routes[] = new Route('GET  /group/chat/@id:[0-9]+', $groupController, 'showGroupChat');

        $this->routes[] = new Route('GET  /group/create', $groupController, 'groupCreate');
        $this->routes[] = new Route('POST /group/create', $groupController, 'groupCreateSave');
        $this->routes[] = new Route('GET  /group/create/help', $groupController, 'showGroupCreateHelp');

        $this->routes[] = new Route('GET  /group/edit/@id:[0-9]+', $groupController, 'groupEdit');
        $this->routes[] = new Route('POST /group/edit/@id:[0-9]+', $groupController, 'groupEditSave');
        $this->routes[] = new Route('GET  /group/edit/help', $groupController, 'showGroupEditHelp');

        $this->routes[] = new Route('POST /group/delete/@id:[0-9]+', $groupController, 'groupDelete');

        $this->routes[] = new Route('GET  /groups', $groupController, 'groupIndex');
        $this->routes[] = new Route('GET  /groups/help', $groupController, 'showGroupsHelp');

        return $this->routes;
    }
}
