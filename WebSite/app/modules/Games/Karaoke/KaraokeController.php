<?php

declare(strict_types=1);

namespace app\modules\Games\Karaoke;

use app\exceptions\LyricsParserException;
use app\helpers\Application;
use app\modules\Common\AbstractController;
use app\modules\Games\Karaoke\viewModels\KaraokeViewModel;

final class KaraokeController extends AbstractController
{
    private const MEDIA_PATH = __DIR__ . '/../../../../data/media/karaoke/';

    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    public function play(string $song): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        try {
            $parser = new LyricsParser();
            $parser->parse(self::MEDIA_PATH . "{$song}.lrc");
            $connectedUser = $this->application->getConnectedUser();

            $viewModel = new KaraokeViewModel(
                navItems: $this->getNavItems($connectedUser->person?->email),
                metadata: $parser->getMetadata(),
                lines: $parser->getLines(),
                audioFile: "/game/karaoke/files/{$song}",
                sessionId: session_id() ?: '',
                layoutParams: $this->getAllParams(['page' => $connectedUser->getPage()]),
            );

            $this->views->render('Games/Karaoke/views/karaoke.latte', $viewModel);
        } catch (LyricsParserException $e) {
            $this->renderInfo(($this->t)($e->getMessage()), 10000);
        }
    }

    public function playHelp(): void
    {
        // One help for all the songs: its key is not deduced from the address, which contains the name of the song
        $this->renderHelp('Help_/game/karaoke', fn($u) => $u->isAnybody(), __FILE__, __LINE__);
    }

    public function files(string $name): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $filePath = rtrim(self::MEDIA_PATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $name . '.mp3';
        if (!file_exists($filePath) || !is_readable($filePath)) {
            $this->errors->badRequest("Files {$name} not found", __FILE__, __LINE__);
            return;
        }

        $mimeType = mime_content_type($filePath);
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($filePath));
        header('Accept-Ranges: bytes');
        readfile($filePath);
    }
}
