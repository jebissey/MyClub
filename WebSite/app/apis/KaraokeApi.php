<?php

declare(strict_types=1);

namespace app\apis;

use app\enums\FilterInputRule;
use app\enums\Karaoke;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\LanguagesDataHelper;
use app\models\PersonDataHelper;
use app\models\KaraokeDataHelper;
use app\modules\Games\Karaoke\valueObjects\KaraokeCountdownPayload;
use app\modules\Games\Karaoke\valueObjects\KaraokeRegisterPayload;
use app\modules\Games\Karaoke\valueObjects\KaraokeStatusPayload;

final class KaraokeApi extends AbstractApi
{
    private string $sessionId;

    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper,
        private readonly KaraokeDataHelper $karaokeDataHelper
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function handleApiRequest(): void
    {
        $schema = [
            'songId' => FilterInputRule::String->value,
            'action' => FilterInputRule::String->value,
            'clientId' => FilterInputRule::String->value,
        ];
        $requestParam = WebApp::filterInput($schema, $this->application->getFlight()->request()->query->getData());
        $songId = To::str($requestParam['songId'] ?? '');
        $action = To::str($requestParam['action'] ?? '');
        $clientId = To::str($requestParam['clientId'] ?? '');

        if (empty($songId)) {
            $this->renderJsonBadRequest('Song ID required', __FILE__, __LINE__);
            return;
        }
        if (empty($clientId)) {
            $this->renderJsonBadRequest('Client ID required', __FILE__, __LINE__);
            return;
        }

        $this->karaokeDataHelper->cleanupOldClients();
        $this->sessionId = 'song_' . $songId;

        switch ($action) {
            case Karaoke::Register->value:
                $this->handleRegister($clientId, $songId);
                break;

            case Karaoke::Heartbeat->value:
                $this->handleHeartbeat($clientId);
                break;

            case Karaoke::GetStatus->value:
                $this->handleGetStatus($clientId);
                break;

            case Karaoke::StartCountdown->value:
                $this->handleStartCountdown($clientId);
                break;

            case Karaoke::Disconnect->value:
                $this->handleDisconnect($clientId);
                break;

            case Karaoke::Cleanup->value:
                $this->handleCleanup();
                break;

            default:
                $this->renderJsonBadRequest('Invalid action', __FILE__, __LINE__);
                break;
        }
    }

    #region Private functions
    private function handleRegister(string $clientId, string $songId): void
    {
        $sessionDbId = $this->karaokeDataHelper->getOrCreateSession($this->sessionId, $songId);
        $count = $this->karaokeDataHelper->countActiveClients($sessionDbId);
        $isHost = ($count == 0);
        $this->karaokeDataHelper->registerClient($clientId, $sessionDbId, $isHost);

        $this->renderJsonPayload(new KaraokeRegisterPayload(
            serverTime: time(),
            isHost: $isHost,
            clientsCount: $count + 1,
        ));
    }

    private function handleHeartbeat(string $clientId): void
    {
        $this->karaokeDataHelper->updateHeartbeat($clientId);
        $this->renderJsonOk();
    }

    private function handleGetStatus(string $clientId): void
    {
        $session = $this->karaokeDataHelper->getSessionBySessionId($this->sessionId);
        if (!$session) {
            $this->renderJsonPayload(new KaraokeStatusPayload(
                serverTime: time(),
                isHost: false,
                clientsCount: 0,
                hasActiveSession: false,
                status: 'waiting',
                countdownStart: null,
                playStartTime: null,
            ));
            return;
        }

        $sessionDbId = (int)$session->id;
        $isHost = $this->karaokeDataHelper->isClientHost($clientId, $sessionDbId);
        $clientsCount = $this->karaokeDataHelper->countActiveClients($sessionDbId);

        $this->renderJsonPayload(new KaraokeStatusPayload(
            serverTime: time(),
            isHost: $isHost,
            clientsCount: $clientsCount,
            hasActiveSession: $clientsCount > 0,
            status: $session->status,
            countdownStart: $session->countdownStart,
            playStartTime: $session->playStartTime,
        ));
    }

    private function handleStartCountdown(string $clientId): void
    {
        $session = $this->karaokeDataHelper->getSessionBySessionId($this->sessionId);
        if (!$session) {
            $this->renderJsonBadRequest('Session not found', __FILE__, __LINE__);
            return;
        }

        $sessionDbId = (int)$session->id;
        if (!$this->karaokeDataHelper->isClientHost($clientId, $sessionDbId)) {
            $this->renderJsonForbidden(__FILE__, __LINE__);
            return;
        }

        $this->karaokeDataHelper->startCountdown($sessionDbId);
        $updatedSession = $this->karaokeDataHelper->getSessionById($sessionDbId);

        $this->renderJsonPayload(new KaraokeCountdownPayload(
            serverTime: time(),
            countdownStart: $updatedSession?->countdownStart,
            playStartTime: $updatedSession?->playStartTime,
        ));
    }

    private function handleDisconnect(string $clientId): void
    {
        $this->karaokeDataHelper->disconnectClient($clientId);
        $session = $this->karaokeDataHelper->getSessionBySessionId($this->sessionId);

        if ($session) {
            $sessionDbId = (int)$session->id;
            $this->karaokeDataHelper->deleteSessionIfEmpty($sessionDbId);
        }

        $this->renderJsonOk();
    }

    private function handleCleanup(): void
    {
        $this->karaokeDataHelper->cleanup();
        $this->renderJsonOk();
    }
}
