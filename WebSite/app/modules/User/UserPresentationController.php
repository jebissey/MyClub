<?php

declare(strict_types=1);

namespace app\modules\User;

use app\enums\FilterInputRule;
use app\helpers\Application;
use app\helpers\GravatarHandler;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\ChatMessageDataHelper;
use app\models\MemberDirectoryDataHelper;
use app\models\MessageDataHelper;
use app\models\PrivateConversationDataHelper;
use app\modules\Common\AbstractController;
use app\modules\User\viewModels\UserEditPresentationViewModel;
use app\modules\User\viewModels\UserPresentationViewModel;
use app\modules\Common\valueObjects\Person;
use app\modules\Common\viewModels\ChatViewModel;

/**
 * @phpstan-import-type PersonRow from Person
 */
final class UserPresentationController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly MemberDirectoryDataHelper $memberDirectoryDataHelper,
        private readonly PrivateConversationDataHelper $privateConversationDataHelper,
        private readonly ChatMessageDataHelper $chatMessageDataHelper,
        private readonly MessageDataHelper $messageDataHelper,
    ) {
        parent::__construct($application);
    }

    public function editPresentation(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        $connectedPerson = $this->application->getConnectedUser(true)->person;
        $member = $this->memberDirectoryDataHelper->getLocatedMember($connectedPerson->id);

        // Presentation can be large (embedded images): loaded here only, never in LocatedMemberRow
        $row = $this->dataHelper->get('Member', ['Id' => $connectedPerson->id], 'Presentation, AcceptPrivateMessages');

        $viewModel = new UserEditPresentationViewModel(
            person: $member,
            presentation: $row === false ? '' : To::str($row->Presentation ?? ''),
            acceptPrivateMessages: $row !== false && To::bool($row->AcceptPrivateMessages ?? 0),
            navItems: $this->getNavItems($connectedPerson->email),
            validationMsg: ($this->t)('presentation.edit.validation.noContent'),
            maxZoom: 18,
            layoutParams: $this->getAllParams([]),
        );

        $this->views->render('User/views/user_edit_presentation.latte', $viewModel);
    }

    public function savePresentation(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        $schema = [
            'content' => FilterInputRule::Html->value,
            'location' => FilterInputRule::Location->value,
            'inPresentationDirectory' => FilterInputRule::Bool->value,
            'showPhoneInPresentationDirectory' => FilterInputRule::Bool->value,
            'showEmailInPresentationDirectory' => FilterInputRule::Bool->value,
            'myPublicDataInPresentationDirectory' => FilterInputRule::Text->value,
            'acceptPrivateMessages' => FilterInputRule::Bool->value,
        ];
        $input = WebApp::filterInput($schema, $this->flight->request()->data->getData());
        $presentation = $input['content'] ?? '???';
        $location =  $input['location'] ?? '???';
        $inDirectory = $input['inPresentationDirectory'] ?? 0;
        $acceptPrivateMessages = To::bool($inDirectory) ? ($input['acceptPrivateMessages'] ?? 0) : 0;

        $this->dataHelper->set('Member', [
            'Presentation' => $presentation,
            'PresentationLastUpdate' => date('Y-m-d H:i:s'),
            'Location' => $location,
            'InPresentationDirectory' => $inDirectory,
            'ShowPhoneInPresentationDirectory' => $input['showPhoneInPresentationDirectory'] ?? 0,
            'ShowEmailInPresentationDirectory' => $input['showEmailInPresentationDirectory'] ?? 0,
            'MyPublicDataInPresentationDirectory' => $input['myPublicDataInPresentationDirectory'] ?? '',
            'AcceptPrivateMessages' => $acceptPrivateMessages,
        ], ['Id' => $this->application->getConnectedUser(true)->person->id]);
        $this->redirect('/user/directory');
    }

    public function showPresentation(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        $row = $this->dataHelper->get('Member', [
            'Id' => $id,
            'Inactivated' => 0,
            'InPresentationDirectory' => 1,
        ], 'Id, Presentation, AcceptPrivateMessages');
        if ($row === false) {
            $this->errors->badRequest("Unknown person {$id}", __FILE__, __LINE__);
            return;
        }

        $person = $this->memberDirectoryDataHelper->getLocatedMember($id);

        // Member.UseGravatar is stored as 'yes'/'no': convert it once and reuse it
        $useGravatar = To::bool($person->useGravatar);

        $viewModel = new UserPresentationViewModel(
            person: $person,
            presentation: To::str($row->Presentation ?? ''),
            loggedPerson: $this->application->getConnectedUser(true)->person,
            navItems: $this->getNavItems($person->email),
            useGravatar: $useGravatar,
            personImg: WebApp::getUserImg(
                $useGravatar,
                $person->email,
                $person->avatar,
                new GravatarHandler()
            ),
            maxZoom: 12,
            layoutParams: $this->getAllParams([]),
            canReceivePrivateMessages: To::bool($row->AcceptPrivateMessages ?? 0),
        );

        $this->views->render('User/views/user_presentation.latte', $viewModel);
    }

    public function showPrivateChat(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        $person = $this->application->getConnectedUser(true)->person;

        // Same answer for yourself, an unknown member or a member refusing a new conversation: don't reveal which
        if ($id === $person->id) {
            $this->renderPrivateChatRefused();
            return;
        }

        // An existing conversation stays readable by both members, even if the other one no longer accepts private messages
        $conversationId = $this->privateConversationDataHelper->findExisting($person->id, $id);
        $accepts = $this->privateConversationDataHelper->acceptsPrivateMessages($id);
        if ($conversationId === null) {
            if (!$accepts) {
                $this->renderPrivateChatRefused();
                return;
            }
            $conversationId = $this->privateConversationDataHelper->findOrCreate($person->id, $id);
        }
        $lastLogId = isset($_SESSION['last_log_id']) && is_int($_SESSION['last_log_id'])
            ? $_SESSION['last_log_id']
            : 0;

        $viewModel = new ChatViewModel(
            article: null,
            event: null,
            group: null,
            correspondent: $this->memberDirectoryDataHelper->getLocatedMember($id),
            privateConversationId: $conversationId,
            messages: $this->chatMessageDataHelper->getPrivateMessages($conversationId),
            person: $person,
            navItems: $this->getNavItems($person->email),
            newMessages: $this->messageDataHelper->hasNewMessages($person->id, $lastLogId),
            btnParent: "/user/presentation/{$id}",
            layoutParams: $this->getAllParams([]),
            canWrite: $accepts,
        );

        $this->views->render('Common/views/chat.latte', $viewModel);
    }

    private function renderPrivateChatRefused(): void
    {
        $this->renderInfo(($this->t)('Error403PrivateChat'), 15000);
    }
}
