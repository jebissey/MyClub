<?php

declare(strict_types=1);

namespace test\Core\ValueObjects;

use test\Core\Enums\TestResultStatus;

final readonly class TestResult
{
    private function __construct(
        public Route $route,
        public int $testId,
        public TestResultStatus $status,
        public ?HttpResponse $response = null,
        public string $message = '',
        public ?string $expected = null,
        public ?string $actual = null,
        public ?int $dbId = null,
        public string $requestPath = '',
        public string $sourcePage = '',
    ) {}

    public static function success(
        Route $route,
        int $testId,
        HttpResponse $response,
        ?int $dbId = null,
        string $requestPath = ''
    ): self {
        return new self(
            $route,
            $testId,
            TestResultStatus::Success,
            $response,
            dbId: $dbId,
            requestPath: $requestPath
        );
    }

    public static function authenticationFailure(
        Route $route,
        int $testId,
        string $message,
        ?HttpResponse $response = null,
        ?int $dbId = null,
        string $requestPath = ''
    ): self {
        return new self(
            $route,
            $testId,
            TestResultStatus::AuthenticationFailure,
            $response,
            $message,
            dbId: $dbId,
            requestPath: $requestPath
        );
    }

    public static function invalidTestParameters(
        Route $route,
        int $testId,
        string $message,
        ?int $dbId = null,
        string $requestPath = ''
    ): self {
        return new self(
            $route,
            $testId,
            TestResultStatus::InvalidTestParameters,
            message: $message,
            dbId: $dbId,
            requestPath: $requestPath
        );
    }

    public static function responseCodeFailure(
        Route $route,
        int $testId,
        HttpResponse $response,
        int $expectedCode,
        ?int $dbId = null,
        string $requestPath = ''
    ): self {
        return new self(
            $route,
            $testId,
            TestResultStatus::ResponseCodeFailure,
            $response,
            "Expected HTTP {$expectedCode}, got {$response->httpCode}",
            (string) $expectedCode,
            (string) $response->httpCode,
            $dbId,
            $requestPath
        );
    }

    /**
     * Smoke test of a route that has no row in the tests database.
     * There is no dbId, because there is no row: a fixture must be added.
     */
    public static function missingFixture(
        Route $route,
        int $testId,
        HttpResponse $response,
        string $requestPath = ''
    ): self {
        return new self(
            $route,
            $testId,
            TestResultStatus::ResponseCodeFailure,
            $response,
            "No fixture in test database (smoke test): got HTTP {$response->httpCode}",
            actual: (string) $response->httpCode,
            requestPath: $requestPath
        );
    }

    public static function dataFailure(
        Route $route,
        int $testId,
        HttpResponse $response,
        string $expected,
        string $actual,
        ?int $dbId = null,
        string $requestPath = ''
    ): self {
        return new self(
            $route,
            $testId,
            TestResultStatus::DataFailure,
            $response,
            'Query result differs from expected',
            $expected,
            $actual,
            $dbId,
            $requestPath
        );
    }

    /**
     * A page offers a link that answers 403 to the connected user: the page must not offer it.
     *
     * @param string $sourcePage the page to fix (the one that contains the link)
     * @param string $link       the link that cannot be followed
     */
    public static function forbiddenLink(
        Route $route,
        int $testId,
        HttpResponse $response,
        string $sourcePage,
        string $link,
        ?int $dbId = null
    ): self {
        return new self(
            $route,
            $testId,
            TestResultStatus::ForbiddenLink,
            $response,
            "the page offers the link {$link}, which answers HTTP 403 to this user: the page must only offer links the user can follow",
            '200',
            (string) $response->httpCode,
            $dbId,
            $link,
            $sourcePage
        );
    }

    public function isSuccess(): bool
    {
        return $this->status === TestResultStatus::Success;
    }

    public function isFailure(): bool
    {
        return $this->status->isFailure();
    }
}
