<?php

declare(strict_types=1);

namespace app\apis;

use DateTimeImmutable;
use Exception;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\LanguagesDataHelper;
use app\models\LogDataHelper;
use app\models\PersonDataHelper;
use app\modules\VisitorInsights\valueObjects\CreationTimeDistributionPayload;
use app\modules\VisitorInsights\valueObjects\CreationTimeTrendPayload;

final class VisitorInsightsApi extends AbstractApi
{
    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper,
        private readonly LogDataHelper $logDataHelper,
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function getCreationTimeDistribution(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $query = $this->input->query();
        $uri  = trim(To::str($query['uri'] ?? ''));
        $from = trim(To::str($query['from'] ?? ''));
        $to   = trim(To::str($query['to'] ?? ''));

        if ($uri === '' || $from === '' || $to === '') {
            $this->renderJsonBadRequest('Missing required parameters: uri, from, to', __FILE__, __LINE__);
            return;
        }

        try {
            $dateFrom = new DateTimeImmutable($from);
            $dateTo   = new DateTimeImmutable($to);
        } catch (Exception) {
            $this->renderJsonBadRequest('Invalid date format for from/to', __FILE__, __LINE__);
            return;
        }

        $distribution = $this->logDataHelper->getCreationTimeDistribution($uri, $dateFrom, $dateTo);
        $this->renderJsonPayload(new CreationTimeDistributionPayload($distribution));
    }

    public function getCreationTimeTrend(): void
    {
        if (WebApp::getRequestMethod() !== 'GET') {
            $this->renderJsonMethodNotAllowed(__FILE__, __LINE__);
            return;
        }

        $query = $this->input->query();
        $uri  = trim(To::str($query['uri'] ?? ''));
        $from = trim(To::str($query['from'] ?? ''));
        $to   = trim(To::str($query['to'] ?? ''));

        if ($uri === '' || $from === '' || $to === '') {
            $this->renderJsonBadRequest('Missing required parameters: uri, from, to', __FILE__, __LINE__);
            return;
        }

        try {
            $dateFrom = new DateTimeImmutable($from);
            $dateTo   = new DateTimeImmutable($to);
        } catch (Exception) {
            $this->renderJsonBadRequest('Invalid date format for from/to', __FILE__, __LINE__);
            return;
        }

        $trend = $this->logDataHelper->getCreationTimeTrend($uri, $dateFrom, $dateTo);

        $this->renderJsonPayload(new CreationTimeTrendPayload($trend));
    }
}
