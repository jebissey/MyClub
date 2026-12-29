<?php

declare(strict_types=1);

namespace app\apis;

use JsonException;
use RuntimeException;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\LanguagesDataHelper;
use app\models\MembershipDataHelper;
use app\models\PersonDataHelper;
use app\modules\HelloAsso\services\HelloAssoService;
use app\modules\HelloAsso\valueObjects\CheckoutPayload;

final class HelloAssoApi extends AbstractApi
{
    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper,
        private readonly MembershipDataHelper $membershipDataHelper,
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    // ─── POST /api/helloAsso/checkout ───────────────────────────────────────

    /**
     * Initiates a HelloAsso checkout intent for the current season.
     * Returns { success, data: { redirectUrl } }.
     */
    public function checkout(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        $user   = $this->application->getConnectedUser();
        $person = $user->person;
        $season = $this->membershipDataHelper->currentSeason();

        // Guard: already paid this season
        $existing = $this->membershipDataHelper->getForPersonAndSeason(To::int($person?->id), $season);
        if ($existing && $existing->status === 'paid') {
            $this->renderJsonBadRequest('Membership already paid for this season.', __FILE__, __LINE__);
            return;
        }

        // Cancel any stale pending row before creating a fresh one
        if ($existing && $existing->status === 'pending') {
            $this->membershipDataHelper->cancel(To::int($existing->id));
        }

        $amountCents  = $this->membershipDataHelper->getAmountCents();
        $membershipId = $this->membershipDataHelper->createPending(
            To::int($person?->id),
            $season,
            $amountCents
        );

        $root = Application::$root;

        try {
            $result = HelloAssoService::getInstance($this->dataHelper)
                ->createCheckoutIntent(
                    amountCents: $amountCents,
                    description: "Adhésion saison {$season}",
                    returnUrl: "{$root}/membership/return?mid={$membershipId}&status=success",
                    errorUrl: "{$root}/membership/return?mid={$membershipId}&status=error",
                    payer: [
                        'firstName' => $person->firstName ?? '',
                        'lastName'  => $person->lastName  ?? '',
                        'email'     => $person->email     ?? '',
                    ],
                );

            $this->membershipDataHelper->attachCheckoutIntent(
                $membershipId,
                $result['checkoutIntentId']
            );

            $this->renderJsonPayload(new CheckoutPayload($result['redirectUrl']));
        } catch (RuntimeException $e) {
            $this->membershipDataHelper->cancel($membershipId);
            $this->renderJsonBadRequest($e->getMessage(), __FILE__, __LINE__);
        }
    }

    // ─── POST /api/helloAsso/webhook ────────────────────────────────────────

    /**
     * HelloAsso webhook endpoint (no authentication: public URL).
     * HelloAsso sends a POST with JSON body on every payment event.
     *
     * Expected payload subset:
     *   { "eventType": "Payment", "data": { "order": { "id": "..." }, "checkoutIntentId": "..." } }
     */
    public function webhook(): void
    {
        // Webhook is called by HelloAsso, not by a browser – skip user auth
        if (WebApp::getRequestMethod() !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        try {
            $data = $this->getJsonInput();
        } catch (JsonException $e) {
            $this->renderJsonBadRequest("Invalid data", __FILE__, __LINE__);
            return;
        }

        /** @var array{eventType?: mixed, data?: array{order?: array{id?: mixed}, checkoutIntentId?: mixed}} $data */
        $eventType = To::str($data['eventType'] ?? '');
        $orderId   = To::str($data['data']['order']['id'] ?? '');
        $intentId  = To::str($data['data']['checkoutIntentId'] ?? '');

        if ($eventType !== 'Payment' || $intentId === '') {
            // Not an event we handle – acknowledge silently
            http_response_code(200);
            echo json_encode(['ok' => true]);
            return;
        }

        $ok = $this->membershipDataHelper->markPaidByIntentId($intentId, $orderId);

        http_response_code(200);
        echo json_encode(['ok' => $ok]);
    }

    // ─── GET /api/helloAsso/return ──────────────────────────────────────────

    /**
     * Return URL after HelloAsso payment page (redirect, not AJAX).
     * Query params: mid (membership id), status (success|error)
     */
    public function paymentReturn(): void
    {
        $status = $this->input->query()['status'] ?? 'error';

        if ($status === 'success') {
            $this->application->getFlight()->redirect('/membership?payment=success');
        } else {
            $this->application->getFlight()->redirect('/membership?payment=error');
        }
    }
}
