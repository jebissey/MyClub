<?php

declare(strict_types=1);

namespace test\Infrastructure;

use CURLFile;
use CurlHandle;
use RuntimeException;
use test\Core\ValueObjects\HttpResponse;
use test\Core\ValueObjects\TestConfiguration;
use test\Interfaces\HttpClientInterface;

final class CurlHttpClient implements HttpClientInterface
{
    /** @var array<string, string> */
    private array $storedCookies = [];

    /** Body of the previous response, so that a test can upload what the previous test downloaded */
    private string $lastBody = '';

    public function __construct(private TestConfiguration $config) {}

    public function clearSession(): void
    {
        $this->storedCookies = [];
    }

    /**
     * @param array{
     *     postfields?: array<string, mixed>|string,
     *     headers?: list<string>,
     *     cookies?: list<string>,
     *     body?: string
     * } $options
     */
    public function request(string $method, string $url, array $options = []): HttpResponse
    {
        $ch = curl_init();
        $fullUrl = $this->buildFullUrl($url);
        $curlOptions = $this->buildCurlOptions($method, $fullUrl, $options);

        /** @var list<string> $tempFiles */
        $tempFiles = [];
        $path = parse_url($url, PHP_URL_PATH);
        if (is_string($path) && str_starts_with($path, '/api/')) {
            if (isset($options['postfields']) && is_array($options['postfields']) && isset($options['postfields']['_files'])) {
                // File upload: "_files" maps a form field name to a file name; the file content is
                // the body of the previous response (e.g. an export downloaded by the previous test)
                $fields = $options['postfields'];
                $files = is_array($fields['_files']) ? $fields['_files'] : [];
                unset($fields['_files']);
                foreach ($files as $field => $fileName) {
                    $tempFile = tempnam(sys_get_temp_dir(), 'myclub-upload-');
                    if ($tempFile === false || file_put_contents($tempFile, $this->lastBody) === false) {
                        throw new RuntimeException('Unable to create the temporary file to upload');
                    }
                    $tempFiles[] = $tempFile;
                    $fields[$this->str($field)] = new CURLFile($tempFile, 'application/octet-stream', $this->str($fileName));
                }
                $curlOptions[CURLOPT_POSTFIELDS] = $fields; // an array makes cURL send multipart/form-data
            } elseif (isset($options['postfields'])) {
                $json = json_encode($options['postfields'], JSON_UNESCAPED_UNICODE);
                $curlOptions[CURLOPT_POSTFIELDS] = $json;
                $headers = $options['headers'] ?? [];
                $headers[] = 'Content-Type: application/json';
                $curlOptions[CURLOPT_HTTPHEADER] = $headers;
            }
        }

        $curlOptions[CURLOPT_FAILONERROR] = false;
        $receivedData = '';
        $curlOptions[CURLOPT_WRITEFUNCTION] = function (CurlHandle $ch, string $data) use (&$receivedData): int {
            $receivedData .= $data;
            return strlen($data);
        };
        curl_setopt_array($ch, $curlOptions);
        $startTime = microtime(true);
        $response = curl_exec($ch);
        $endTime = microtime(true);
        foreach ($tempFiles as $tempFile) {
            unlink($tempFile);
        }
        if ($response === false) {
            $error = curl_error($ch);
            $errno = curl_errno($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $bytesReceived = curl_getinfo($ch, CURLINFO_SIZE_DOWNLOAD);
            $totalTime = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
            $snippet = '';
            if (!empty($receivedData)) {
                $snippet = substr($receivedData, 0, 10000);
            }
            throw new RuntimeException(
                "Erreur cURL ($errno): $error\n" .
                    "URL: $fullUrl\n" .
                    "Code HTTP: $httpCode\n" .
                    "Octets reçus: $bytesReceived\n" .
                    "Temps total: " . round($totalTime * 1000, 2) . "ms\n" .
                    "Contenu reçu: $snippet"
            );
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $headersRaw = substr($receivedData, 0, $headerSize);
        $body = substr($receivedData, $headerSize);
        $this->lastBody = $body;

        foreach (explode("\r\n", $headersRaw) as $header) {
            if (stripos($header, 'Set-Cookie:') === 0) {
                $cookie = trim(substr($header, 11));
                $parts = explode(';', $cookie);
                $nameValue = explode('=', trim($parts[0]), 2);
                if (count($nameValue) === 2) {
                    $this->storedCookies[$nameValue[0]] = $nameValue[1];
                }
            }
        }
        $responseTime = round(($endTime - $startTime) * 1000, 2);
        curl_close($ch);

        return new HttpResponse(
            httpCode: $httpCode,
            body: $body,
            headers: $headersRaw,
            responseTimeMs: $responseTime,
            success: true,
            url: $fullUrl
        );
    }

    #region Private functions

    private function buildFullUrl(string $endpoint): string
    {
        return rtrim($this->config->baseUrl, '/') . '/' . ltrim($endpoint, '/');
    }

    /**
     * @param array{
     *     postfields?: array<string, mixed>|string,
     *     headers?: list<string>,
     *     cookies?: list<string>,
     *     body?: string
     * } $options
     * @return array<int, mixed>
     */
    private function buildCurlOptions(string $method, string $url, array $options): array
    {
        $curlOptions = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Linux; Android 99; TestDevice 1.0)',
            CURLOPT_TIMEOUT => $this->config->timeout,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_SSL_VERIFYPEER => $this->config->verifySSL,
            CURLOPT_SSL_VERIFYHOST => $this->config->verifySSL ? 2 : 0,
        ];

        $cookiesToSend = $this->storedCookies;
        if (!empty($options['cookies'])) {
            foreach ($options['cookies'] as $cookie) {
                [$name, $value] = explode('=', $cookie, 2);
                $cookiesToSend[$name] = $value;
            }
        }
        if (!empty($cookiesToSend)) {
            $curlOptions[CURLOPT_COOKIE] = implode('; ', array_map(
                fn(string $name, string $value): string => "$name=$value",
                array_keys($cookiesToSend),
                $cookiesToSend
            ));
        }

        if (isset($options['headers'])) {
            $curlOptions[CURLOPT_HTTPHEADER] = $options['headers'];
        }
        if (isset($options['body']) && in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
            $curlOptions[CURLOPT_POSTFIELDS] = $options['body'];
        }
        if (!empty($options['postfields'])) {
            $curlOptions[CURLOPT_POSTFIELDS] = is_array($options['postfields'])
                ? http_build_query($options['postfields'])
                : $options['postfields'];
        }

        return $curlOptions;
    }

    private function str(mixed $value, string $default = ''): string
    {
        return is_scalar($value) ? (string) $value : $default;
    }

    #endregion
}
