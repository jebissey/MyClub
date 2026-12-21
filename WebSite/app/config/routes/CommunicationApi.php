<?php

declare(strict_types=1);

namespace app\config\routes;

use app\apis\CommunicationApi as CommunicationApiEndpoint;
use app\config\ApiFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class CommunicationApi implements RouteInterface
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
        $communicationApi = fn() => $this->apiFactory->make(CommunicationApiEndpoint::class);

        $this->routes[] = new Route('GET  /api/communication/quota', $communicationApi, 'getQuota');
        $this->routes[] = new Route('POST /api/communication/members', $communicationApi, 'getMembers');
        $this->routes[] = new Route('POST /api/communication/send', $communicationApi, 'sendCommunication');
        $this->routes[] = new Route('POST /api/communication/contact-email', $communicationApi, 'updateContactEmail');
        $this->routes[] = new Route('POST /api/communication/from-name', $communicationApi, 'updateFromName');

        return $this->routes;
    }
}
