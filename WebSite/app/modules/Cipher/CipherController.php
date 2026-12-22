<?php

declare(strict_types=1);

namespace app\modules\Cipher;

use app\helpers\Application;
use app\modules\Cipher\viewModels\CipherViewModel;
use app\modules\Common\AbstractController;

final class CipherController extends AbstractController
{
    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    public function show(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isCipherManager(), __FILE__, __LINE__)) {
            $viewModel = new CipherViewModel(
                layoutParams: $this->getAllParams([
                    'page' => $this->application->getConnectedUser()->getPage(),
                ]),
            );
            $this->views->render('Cipher/views/cipher.latte', $viewModel);
        }
    }

    public function showHelp(): void
    {
        $this->renderHelp('Help_ShowCipher', fn($u) => $u->isCipherManager(), __FILE__, __LINE__);
    }
}
