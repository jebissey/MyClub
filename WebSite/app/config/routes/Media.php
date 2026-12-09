<?php

declare(strict_types=1);

namespace app\config\routes;

use app\config\ControllerFactory;
use app\modules\Article\MediaController;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class Media implements RouteInterface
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
        $mediaController = fn() => $this->controllerFactory->make(MediaController::class);

        $this->routes[] = new Route('GET /data/media/@year:[0-9]{4}/@month:[0-9]{2}/@filename', $mediaController, 'serveFile');
        $this->routes[] = new Route('GET /media/@year:[0-9]{4}/@month:[0-9]{2}/@filename', $mediaController, 'viewFileForRedactor');

        $this->routes[] = new Route('GET /media/list', $mediaController, 'listFiles');
        $this->routes[] = new Route('GET /media/list/help', $mediaController, 'help');

        $this->routes[] = new Route('GET /media/gpxViewer', $mediaController, 'gpxViewer');
        $this->routes[] = new Route('GET /media/sharedFile/@token:[a-f0-9]+', $mediaController, 'getSharedFile');

        $this->routes[] = new Route('GET /media/upload', $mediaController, 'showUploadForm');
        $this->routes[] = new Route('GET /media/upload/help', $mediaController, 'showUploadFormHelp');

        $this->routes[] = new Route('GET /media/uses/inArticles', $mediaController, 'showUsesInArticles');
        $this->routes[] = new Route('GET /media/uses/inArticles/help', $mediaController, 'showUsesInArticlesHelp');

        $this->routes[] = new Route('GET /media/uses/inMessages', $mediaController, 'showUsesInMessages');
        $this->routes[] = new Route('GET /media/uses/inMessages/help', $mediaController, 'showUsesInMessagesHelp');

        return $this->routes;
    }
}
