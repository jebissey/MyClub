<?php

declare(strict_types=1);

namespace app\helpers;

use app\enums\ApplicationError;
use app\helpers\ErrorManager;
use app\helpers\GravatarHandler;
use app\helpers\Params;
use app\helpers\TranslationManager;
use app\models\AuthorizationDataHelper;
use app\models\DataHelper;
use app\models\MetadataDataHelper;
use app\modules\Common\valueObjects\ConnectedContact;
use app\modules\Common\valueObjects\ConnectedUser as ConnectedUserVO;
use app\modules\Common\valueObjects\IndividualBasicRow;
use app\modules\Common\valueObjects\Person;

/**
 * @phpstan-import-type IndividualBasicRowShape from IndividualBasicRow
 */
final class ConnectedUser
{
    public ?ConnectedUserVO $user = null;
    public ?Person $person = null;
    public ?ConnectedContact $contact = null;

    public function __construct(
        private readonly ErrorManager $errorManager,
        private readonly DataHelper $dataHelper,
        private readonly AuthorizationDataHelper $authorizationDataHelper,
        private readonly MetadataDataHelper $metadataDataHelper,
        private readonly GravatarHandler $gravatarHandler = new GravatarHandler(),
    ) {
    }

    public function get(): void
    {
        $this->user = null;
        $this->person = null;
        $this->contact = null;

        $sessionUser = $_SESSION['user'] ?? '';
        $userEmail = is_string($sessionUser) ? $sessionUser : '';

        if ($userEmail === '') {
            return;
        }

        $individual = $this->dataHelper->get(
            'Individual',
            ['Email' => $userEmail],
            'Id, Email, FirstName, LastName, NickName, Avatar'
        );

        $member = false;
        if ($individual !== false) {
            /** @var IndividualBasicRowShape $individual */
            $member = $this->dataHelper->get(
                'Member',
                ['Id' => $individual->Id],
                'Alert, UseGravatar'
            );
        }

        if ($individual !== false && $member === false) {
            // Not a member: a contact is recognized by its Contact row (same Id as the Individual)
            $contactRow = $this->dataHelper->get('Contact', ['Id' => $individual->Id], 'Id');
            if ($contactRow !== false) {
                $name = To::str($individual->NickName ?? '') !== ''
                    ? To::str($individual->NickName)
                    : To::str($individual->FirstName ?? '');
                $this->contact = new ConnectedContact(To::int($individual->Id), To::str($individual->Email), $name);
                return;
            }
        }

        if ($individual === false || $member === false) {
            $_SESSION['user'] = '';
            $this->errorManager->raise(
                ApplicationError::BadRequest,
                "Unknown user with this email address {$userEmail} in file " . __FILE__ . ' at line ' . __LINE__
            );
            return;
        }

        /**
         * @var array{
         *     Id: int|string,
         *     Email: string,
         *     Alert?: string|null,
         *     FirstName?: string|null,
         *     LastName?: string|null,
         *     NickName?: string|null,
         *     UseGravatar?: bool|int|string|null,
         *     Avatar?: string|null
         * } $personRow
         */
        $personRow = array_merge((array) $individual, (array) $member);
        $person = Person::fromArray($personRow);

        $authorizations = $this->authorizationDataHelper->getsFor($person->id);

        $this->person = $person;
        $this->user   = new ConnectedUserVO($person, $authorizations);

        if ($this->person->alert !== null) {
            Params::setMemberAlert($this->person->alert);
        }

        $lang = TranslationManager::getCurrentLanguage();
        $navbarColors = $this->dataHelper->getNavbarColors();
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $requestUri = is_string($requestUri) ? $requestUri : '';

        Params::setParams(
            [
                'href' => $this->getHref($this->person->email),
                'userImg' => WebApp::computeUserImg(
                    $this->person->useGravatar,
                    $this->person->email,
                    $this->person->avatar,
                    $this->gravatarHandler
                ),
                'userEmail' => $this->person->email,
                'isAdmin' => $this->isAdministrator(),
                'isAnybody' => $this->isAnybody(),
                'isBackupManager' => $this->isBackupManager(),
                'isCipherManager' => $this->isCipherManager(),
                'isCommunicationManager' => $this->isCommunicationManager(),
                'isDesigner' => $this->isDesigner(),
                'isEditor' => $this->isEditor(),
                'isEventDesigner' => $this->isEventDesigner(),
                'isEventManager' => $this->isEventManager(),
                'isExerciseDesigner' => $this->isExerciseDesigner(),
                'isHomeDesigner' => $this->isHomeDesigner(),
                'isKanbanDesigner' => $this->isKanbanDesigner(),
                'isLoanDesigner' => $this->isLoanDesigner(),
                'isLoanManager' => $this->isLoanManager(),
                'isMember' => true,
                'isMenuDesigner' => $this->isMenuDesigner(),
                'isPersonManager' => $this->isPersonManager(),
                'isQuizManager' => $this->isQuizManager(),
                'isRedactor' => $this->isRedactor(),
                'isTranslator' => $this->isTranslator(),
                'isVisitorInsights' => $this->isVisitorInsights(),
                'isWebmaster' => $this->isWebmaster(),
                'currentVersion' => Application::VERSION,
                'currentLanguage' => $lang,
                'supportedLanguages' => TranslationManager::getSupportedLanguages(),
                'flag' => TranslationManager::getFlag($lang),
                'currentPath' => parse_url($requestUri, PHP_URL_PATH),
                'isMyclubWebSite' => WebApp::isMyClubWebSite(),
                'navbarBgColor'   => $navbarColors->bgColor,
                'navbarInkColor'  => $navbarColors->inkColor,
                'navbarIconColor' => $navbarColors->iconColor,
            ],
            $this->metadataDataHelper->isTestSite()
                && !empty($prodSiteUrl = $this->metadataDataHelper->getProdSiteUrl())
                ? $prodSiteUrl
                : null,
            $this->person->alert
        );
    }

    private function getHref(string $userEmail): string
    {
        return $userEmail === '' ? '/user/sign/in' : '/user';
    }

    public function getLastSignIn(): ?string
    {
        if ($this->person === null) {
            return null;
        }

        $row = $this->dataHelper->get('Member', ['Id' => $this->person->id], 'LastSignIn');
        return $row !== false ? To::nullableStr($row->LastSignIn ?? null) : null;
    }

    public function getLastSignOut(): ?string
    {
        if ($this->person === null) {
            return null;
        }

        $row = $this->dataHelper->get('Member', ['Id' => $this->person->id], 'LastSignOut');
        return $row !== false ? To::nullableStr($row->LastSignOut ?? null) : null;
    }

    public function getPage(int $segment = 0): ?string
    {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $requestUri = is_string($requestUri) ? $requestUri : '';
        $path = trim((string) (parse_url($requestUri, PHP_URL_PATH) ?: ''), '/');
        $segments = explode('/', $path);

        return $segments[$segment] ?? null;
    }

    public function getUserId(): int
    {
        return $this->person->id ?? 0;
    }

    public function hasAutorization(): bool
    {
        return $this->user?->hasAuthorizationAny() ?? false;
    }

    public function hasOnlyOneAutorization(): bool
    {
        return $this->user?->hasOnlyOneAuthorization() ?? false;
    }


    public function isAnybody(): bool
    {
        return true;
    }

    public function isBackupManager(): bool
    {
        return $this->user?->isBackupManager() ?? false;
    }

    public function isCipherManager(): bool
    {
        return $this->user?->isCipherManager() ?? false;
    }

    public function isConnected(): bool
    {
        return $this->user !== null;
    }

    public function isContact(): bool
    {
        return $this->contact !== null;
    }

    public function isAdministrator(): bool
    {
        return $this->user?->isAdministrator() ?? false;
    }

    public function isCommunicationManager(): bool
    {
        return $this->user?->isCommunicationManager() ?? false;
    }

    public function isDesigner(): bool
    {
        return $this->user?->isDesigner() ?? false;
    }

    public function isEditor(): bool
    {
        return $this->user?->isEditor() ?? false;
    }

    public function isEventDesigner(): bool
    {
        return $this->user?->isEventDesigner() ?? false;
    }

    public function isEventManager(): bool
    {
        return $this->user?->isEventManager() ?? false;
    }

    public function isExerciseDesigner(): bool
    {
        return $this->user?->isExerciseDesigner() ?? false;
    }

    public function isGroupManager(): bool
    {
        return $this->user?->isGroupManager() ?? false;
    }

    public function isHomeDesigner(): bool
    {
        return $this->user?->isHomeDesigner() ?? false;
    }

    public function isKanbanDesigner(): bool
    {
        return $this->user?->isKanbanDesigner() ?? false;
    }

    public function isLoan(): bool
    {
        return $this->user?->isLoan() ?? false;
    }

    public function isLoanDesigner(): bool
    {
        return $this->user?->isLoanDesigner() ?? false;
    }

    public function isLoanManager(): bool
    {
        return $this->user?->isLoanManager() ?? false;
    }

    public function isMenuDesigner(): bool
    {
        return $this->user?->isMenuDesigner() ?? false;
    }

    public function isPersonManager(): bool
    {
        return $this->user?->isPersonManager() ?? false;
    }

    public function isQuizManager(): bool
    {
        return $this->user?->isQuizManager() ?? false;
    }

    public function isRedactor(): bool
    {
        return $this->user?->isRedactor() ?? false;
    }

    public function isTranslator(): bool
    {
        return $this->user?->isTranslator() ?? false;
    }

    public function isVisitorInsights(): bool
    {
        return $this->user?->isVisitorInsights() ?? false;
    }

    public function isWebmaster(): bool
    {
        return $this->user?->isWebmaster() ?? false;
    }
}
