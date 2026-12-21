<?php

declare(strict_types=1);

namespace app\config\routes;

use app\apis\EmailTemplateApi as EmailTemplateApiEndpoint;
use app\config\ApiFactory;
use app\modules\Common\interfaces\RouteInterface;
use app\modules\Common\valueObjects\Route;

final class EmailTemplateApi implements RouteInterface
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
        $emailTemplateApi = fn() => $this->apiFactory->make(EmailTemplateApiEndpoint::class);

        $this->routes[] = new Route('GET  /api/communication/email-templates', $emailTemplateApi, 'getTemplates');
        $this->routes[] = new Route('POST /api/communication/email-templates', $emailTemplateApi, 'saveTemplate');

        return $this->routes;
    }
}
