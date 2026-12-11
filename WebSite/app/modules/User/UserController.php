<?php

declare(strict_types=1);

namespace app\modules\User;

use Flight;
use InvalidArgumentException;
use app\enums\ApplicationError;
use app\enums\FilterInputRule;
use app\exceptions\EmailException;
use app\helpers\Application;
use app\helpers\VirtualEmail;
use app\helpers\WebApp;
use app\modules\Common\AbstractController;
use app\modules\Common\services\AuthenticationService;
use app\modules\Common\services\EmailService;
use app\modules\User\viewModels\UserSetPasswordViewModel;
use app\modules\User\viewModels\UserSignInViewModel;

final class UserController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly AuthenticationService $authService,
        private readonly EmailService $emailService
    ) {
        parent::__construct($application);
    }

    public function forgotPassword(string $encodedEmail): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $email   = urldecode($encodedEmail);
        $success = false;

        if (VirtualEmail::isVirtual($email)) {
            // No mailbox: nothing is sent, and the password is never reset without proof of identity
            Flight::set('message', "Password reset refused for virtual address {$email}");
            Flight::set('code', ApplicationError::BadRequest->value);
            $this->renderInfo(($this->t)('message_password_reset_virtual'), 15000);
            return;
        }

        try {
            $success = $this->emailService->send(
                $this->authService->prepareForgotPasswordEmail($email, $this->t)
            );
        } catch (EmailException $e) {
            Flight::set('message', "Error {$e->getMessage()} with email {$email}");
            Flight::set('code', ApplicationError::BadRequest->value);
            $this->renderInfo(($this->t)('message_email_unknown'), 10000);
            return;
        } catch (InvalidArgumentException $e) {
            $this->errors->badRequest($e->getMessage(), $e->getFile(), $e->getLine());
            return;
        }

        if ($success) {
            Flight::set('message', "Password reset email sent to {$email}");
            Flight::set('code', ApplicationError::Ok->value);
            $this->renderInfo(($this->t)('message_password_reset_sent'), 10000);
        } else {
            Flight::set('message', "Unable to send password reset email to {$email}");
            Flight::set('code', ApplicationError::Error->value);
            $this->renderInfo(($this->t)('message_password_reset_failed'), 30000);
        }
    }

    public function setPassword(string $token): void
    {
        if (WebApp::getRequestMethod() === 'POST') {
            $newPassword = WebApp::getFiltered('password', FilterInputRule::Password->value, $this->flight->request()->data->getData());
            if (!is_string($newPassword) || $newPassword === '') {
                $this->errors->badRequest('Invalid password format', __FILE__, __LINE__);
            } elseif ($this->authService->resetPassword($token, $newPassword)) {
                $this->redirect('/', ApplicationError::Ok, 'Votre mot de passe est réinitialisé');
            } else {
                $this->errors->badRequest('Invalid or expired token', __FILE__, __LINE__);
            }
        } elseif (WebApp::getRequestMethod() === 'GET') {
            $viewModel = new UserSetPasswordViewModel(
                token: $token,
                layoutParams: $this->getAllParams([]),
            );
            $this->views->render('User/views/user_set_password.latte', $viewModel);
        } else {
            $this->errors->methodNotAllowed(__FILE__, __LINE__);
        }
    }

    public function signIn(): void
    {
        $redirectRaw = $this->flight->request()->query->getData()['redirect'] ?? '/';
        $redirect = is_string($redirectRaw) ? $redirectRaw : '/';
        if (WebApp::getRequestMethod() === 'POST') {
            $result = $this->authService->handleSignIn($this->flight->request()->data->getData());
            if ($result->isSuccess()) {
                $this->application->getConnectedUser()->get();
                $this->redirect($redirect, ApplicationError::Ok, "Sign in succeeded for {$result->getUser()?->email}");
            } else {
                $this->errors->badRequest($result->getError(), __FILE__, __LINE__);
            }
        } elseif (WebApp::getRequestMethod() === 'GET') {
            $rememberMeResult = $this->authService->handleRememberMeLogin($this->getRememberMeToken());
            if ($rememberMeResult && $rememberMeResult->isSuccess()) {
                $this->redirect($redirect, ApplicationError::Ok, "Auto sign in succeeded for {$rememberMeResult->getUser()?->email}");
                return;
            }
            $viewModel = new UserSignInViewModel(
                redirect: $redirect,
                layoutParams: $this->getAllParams([]),
            );
            $this->views->render('User/views/user_sign_in.latte', $viewModel);
        } else {
            $this->errors->methodNotAllowed(__FILE__, __LINE__);
        }
    }

    public function signOut(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected() || $u->isContact(), __FILE__, __LINE__)) {
            return;
        }

        $userEmailRaw = $_SESSION['user'] ?? '';
        $userEmail = is_string($userEmailRaw) ? $userEmailRaw : '';
        $this->authService->signOut($this->getRememberMeToken());
        $this->application->getConnectedUser()->get();
        $this->redirect('/', ApplicationError::Ok, "Sign out succeeded for {$userEmail}");
    }
}
