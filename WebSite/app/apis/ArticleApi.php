<?php

declare(strict_types=1);

namespace app\apis;

use app\modules\Article\valueObjects\SurveyReplyPayload;
use app\modules\Article\valueObjects\ReplyForm;
use app\modules\Article\valueObjects\OrderReplyPayload;
use Exception;
use Throwable;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\models\DesignDataHelper;
use app\models\LanguagesDataHelper;
use app\models\OrderReplyDataHelper;
use app\models\PersonDataHelper;
use app\models\ReplyDataHelper;
use app\modules\Article\services\ArticleAuthorizationService;
use app\modules\Article\valueObjects\ArticleAuthorizationRow;
use app\modules\Article\valueObjects\QuestionRow;

/**
 * @phpstan-import-type ArticleAuthorizationRowShape from ArticleAuthorizationRow
 */
final class ArticleApi extends AbstractApi
{
    private readonly OrderReplyDataHelper $orderReplyDataHelper;
    private readonly ReplyDataHelper $replyDataHelper;

    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper,
        private readonly DesignDataHelper $designDataHelper,
        private readonly ArticleAuthorizationService $authorizationService,
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
        $this->replyDataHelper = new ReplyDataHelper($application);
        $this->orderReplyDataHelper = new OrderReplyDataHelper($application);
    }

    public function designVote(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            return;
        }
        $json = file_get_contents('php://input');
        if ($json === false) {
            $this->renderJsonBadRequest('Corps de requête invalide', __FILE__, __LINE__);
            return;
        }
        $raw = json_decode($json, true);
        if (!is_array($raw)) {
            $this->renderJsonBadRequest('Corps de requête invalide', __FILE__, __LINE__);
            return;
        }

        /** @var array{designId?: int|string, vote?: string} $data */
        $data = [];
        if (isset($raw['designId'])) {
            $data['designId'] = To::int($raw['designId']);
        }
        if (isset($raw['vote'])) {
            $data['vote'] = To::str($raw['vote']);
        }

        $this->designDataHelper->insertOrUpdate(
            $data,
            $this->application->getConnectedUser()->person->id ?? 0
        );
        $this->renderJsonOK();
    }

    public function saveOrderReply(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        $json = file_get_contents('php://input');
        if ($json === false) {
            $this->renderJsonBadRequest('Corps de requête invalide', __FILE__, __LINE__);
            return;
        }
        $data = json_decode($json, true);
        if (!is_array($data)) {
            $this->renderJsonBadRequest('Corps de requête invalide', __FILE__, __LINE__);
            return;
        }
        $orderId = $data['order_id'] ?? null;
        if (!$orderId) {
            $this->renderJsonBadRequest('Missing data', __FILE__, __LINE__);
            return;
        }
        $articleId = $this->findArticleId('Order', To::int($orderId));
        if ($articleId === null) {
            $this->renderJsonBadRequest('Unknown order', __FILE__, __LINE__);
            return;
        }
        if (!$this->canReadArticle($articleId)) {
            $this->renderJsonForbidden(__FILE__, __LINE__);
            return;
        }
        try {
            $orderAnswers = isset($data['order_answers'])
                ? json_encode($data['order_answers'], JSON_THROW_ON_ERROR)
                : '[]';
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), __FILE__, __LINE__);
            return;
        }
        $person = $this->application->getConnectedUser(true)->person;
        $this->orderReplyDataHelper->insertOrUpdate(
            To::int($person->id),
            To::int($orderId),
            $orderAnswers
        );
        $this->renderJsonOk();
    }

    public function saveSurveyReply(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        $json = file_get_contents('php://input');
        if ($json === false) {
            $this->renderJsonBadRequest('Corps de requête invalide', __FILE__, __LINE__);
            return;
        }
        $data = json_decode($json, true);
        if (!is_array($data)) {
            $this->renderJsonBadRequest('Corps de requête invalide', __FILE__, __LINE__);
            return;
        }
        $surveyId = $data['survey_id'] ?? null;
        if (!$surveyId) {
            $this->renderJsonBadRequest('Missing data', __FILE__, __LINE__);
            return;
        }
        $articleId = $this->findArticleId('Survey', To::int($surveyId));
        if ($articleId === null) {
            $this->renderJsonBadRequest('Unknown survey', __FILE__, __LINE__);
            return;
        }
        if (!$this->canReadArticle($articleId)) {
            $this->renderJsonForbidden(__FILE__, __LINE__);
            return;
        }
        try {
            $surveyAnswers = isset($data['survey_answers'])
                ? json_encode($data['survey_answers'], JSON_THROW_ON_ERROR)
                : '[]';
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), __FILE__, __LINE__);
            return;
        }
        $person = $this->application->getConnectedUser(true)->person;
        $this->replyDataHelper->insertOrUpdate(
            $person->id,
            To::int($surveyId),
            $surveyAnswers
        );
        $this->renderJsonOk();
    }

    public function showOrderReplyForm(int $articleId): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        if (!$this->canReadArticle($articleId)) {
            $this->renderJsonForbidden(__FILE__, __LINE__);
            return;
        }

        $orderData = $this->dataHelper->get('Order', ['IdArticle' => $articleId], 'Id, Question, Options');
        if (!$orderData) {
            $this->renderJsonBadRequest("Aucune commande trouvée pour l'article {$articleId}", __FILE__, __LINE__);
            return;
        }
        /** @var object{Id: int|string, Question: string, Options: string} $orderData */
        $order = QuestionRow::fromStdClass($orderData);
        try {
            $options = json_decode($order->options);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("JSON error: " . json_last_error_msg());
            }
            $person = $this->application->getConnectedUser(true)->person;
            $previousReplyData = $this->dataHelper->get('OrderReply', ['IdOrder' => $order->id, 'IdPerson' => $person->id], 'Answers');
            $previousAnswers = null;
            if ($previousReplyData !== false) {
                /** @var object{Answers: string} $previousReplyData */
                $previousAnswers = json_decode($previousReplyData->Answers, true);
            }
            $this->renderJsonPayload(new OrderReplyPayload(new ReplyForm(
                id: $order->id,
                question: $order->question,
                options: is_array($options) ? array_values($options) : [],
                previousAnswers: is_array($previousAnswers) ? $previousAnswers : null,
            )));
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function showSurveyReplyForm(int $articleId): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isConnected(), __FILE__, __LINE__)) {
            return;
        }

        if (!$this->canReadArticle($articleId)) {
            $this->renderJsonForbidden(__FILE__, __LINE__);
            return;
        }

        $surveyData = $this->dataHelper->get('Survey', ['IdArticle' => $articleId], 'Id, Question, Options');
        if (!$surveyData) {
            $this->renderJsonBadRequest("Aucun sondage trouvé pour l'article {$articleId}", __FILE__, __LINE__);
            return;
        }
        /** @var object{Id: int|string, Question: string, Options: string} $surveyData */
        $survey = QuestionRow::fromStdClass($surveyData);
        try {
            $options = json_decode($survey->options);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("JSON error: " . json_last_error_msg());
            }
            $person = $this->application->getConnectedUser(true)->person;
            $previousReplyData = $this->dataHelper->get('Reply', ['IdSurvey' => $survey->id, 'IdPerson' => $person->id], 'Answers');
            $previousAnswers = null;
            if ($previousReplyData !== false) {
                /** @var object{Answers: string} $previousReplyData */
                $previousAnswers = json_decode($previousReplyData->Answers, true);
            }
            $this->renderJsonPayload(new SurveyReplyPayload(new ReplyForm(
                id: $survey->id,
                question: $survey->question,
                options: is_array($options) ? array_values($options) : [],
                previousAnswers: is_array($previousAnswers) ? $previousAnswers : null,
            )));
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    /**
     * Only someone who can read the article may reply to its survey or order.
     */
    private function canReadArticle(int $articleId): bool
    {
        $row = $this->dataHelper->get(
            'Article',
            ['Id' => $articleId],
            'Id, CreatedBy, PublishedBy, IdGroup, OnlyForMembers'
        );
        if ($row === false) {
            return false;
        }
        /** @var ArticleAuthorizationRowShape $row */

        return $this->authorizationService->canRead(
            ArticleAuthorizationRow::fromStdClass($row),
            $this->application->getConnectedUser()
        );
    }

    /**
     * Article owning a survey or an order, null when the form does not exist.
     *
     * @param 'Order'|'Survey' $table
     */
    private function findArticleId(string $table, int $formId): ?int
    {
        $row = $this->dataHelper->get($table, ['Id' => $formId], 'IdArticle');
        if ($row === false) {
            return null;
        }
        /** @var object{IdArticle: int|string} $row */

        return To::int($row->IdArticle);
    }
}
