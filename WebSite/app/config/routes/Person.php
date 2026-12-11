<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;
use app\modules\PersonManager\PersonController;

final class Person implements RouteInterface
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
        $personController = fn() => $this->controllerFactory->make(PersonController::class);

        $this->routes[] = new Route('GET  /personManager', $personController, 'home');
        $this->routes[] = new Route('GET  /personManager/help', $personController, 'help');

        $this->routes[] = new Route('GET  /persons', $personController, 'index');
        $this->routes[] = new Route('GET  /person/activate/@id:[0-9]+', $personController, 'activate');
        $this->routes[] = new Route('GET  /person/create', $personController, 'create');
        $this->routes[] = new Route('GET  /persons/help', $personController, 'help');

        $this->routes[] = new Route('GET  /person/edit/@id:[0-9]+', $personController, 'edit');
        $this->routes[] = new Route('POST /person/edit/@id:[0-9]+', $personController, 'editSave');
        $this->routes[] = new Route('POST /person/password/@id:[0-9]+', $personController, 'setPassword');
        $this->routes[] = new Route('GET  /person/edit/help', $personController, 'editHelp');

        $this->routes[] = new Route('GET  /person/delete/@id:[0-9]+', $personController, 'delete');

        $this->routes[] = new Route('GET  /membership-settings', $personController, 'membershipSettingsEdit');
        $this->routes[] = new Route('GET  /membership-settings/help', $personController, 'membershipSettingsHelp');

        $this->routes[] = new Route('POST /membership-settings/save', $personController, 'membershipSettingsSave');

        return $this->routes;
    }
}
