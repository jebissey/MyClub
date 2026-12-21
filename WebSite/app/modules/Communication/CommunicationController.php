<?php

declare(strict_types=1);

namespace app\modules\Communication;

use app\helpers\Application;
use app\models\GroupDataHelper;
use app\modules\Common\AbstractController;
use app\modules\Common\services\EmailService;
use app\modules\Communication\viewModels\CommunicationEditViewModel;

final class CommunicationController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly EmailService $emailService,
        private readonly GroupDataHelper $groupDataHelper,
    ) {
        parent::__construct($application);
    }

    public function edit(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__)) {
            $connectedUser = $this->application->getConnectedUser();
            $userEmail = $connectedUser->person->email ?? '';

            $viewModel = new CommunicationEditViewModel(
                groups: $this->groupDataHelper->getActiveGroups(),
                navItems: $this->getNavItems($connectedUser->person?->email),
                smtpFrom: $this->emailService->getSmtpConfig()?->getSenderAddress($userEmail),
                connectedPersonId: $connectedUser->person->id ?? null,
                contactEmail: $this->dataHelper->getSetting('contactEmail', ''),
                emailFromName: $this->dataHelper->getSetting('emailFromName', ''),
                layoutParams: $this->getAllParams([
                    'page' => $connectedUser->getPage(),
                    'userEmail' => $userEmail,
                ]),
            );
            $this->views->render('Communication/views/communication_edit.latte', $viewModel);
        }
    }

    public function help(): void
    {
        $this->renderHelp('Help_Communication', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__);
    }
}
