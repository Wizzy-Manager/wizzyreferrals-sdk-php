<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Http;

use Psr\Http\Message\ResponseInterface;
use Wemove\WizzyreferralsSdkPhp\Contracts\HttpClient;
use Wemove\WizzyreferralsSdkPhp\Exceptions\ApiException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\ConflictException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\NotFoundException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\TooManyRequestsException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\UnauthorizedException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\ValidationException;

final class GuzzleHttpClient implements HttpClient
{
    public function __construct(
        private readonly \GuzzleHttp\Client $client,
    ) {}

    public function get(string $uri, array $query = []): array
    {
        $response = $this->client->get($uri, $query);

        $this->throwIfFailed($response);

        return $this->decodeResponse($response);
    }

    public function post(string $uri, array $payload = []): array
    {
        $response = $this->client->post($uri, [
            'json' => $payload,
        ]);

        $this->throwIfFailed($response);

        return $this->decodeResponse($response);
    }

    public function patch(string $uri, array $payload = []): array
    {
        $response = $this->client->patch($uri, [
            'json' => $payload,
        ]);

        $this->throwIfFailed($response);

        return $this->decodeResponse($response);
    }

    public function delete(string $uri): array
    {
        $response = $this->client->delete($uri);

        $this->throwIfFailed($response);

        return $this->decodeResponse($response);
    }

    private function decodeResponse(ResponseInterface $response): array
    {
        $contents = (string) $response->getBody();

        if ($contents === '') {
            return [];
        }

        return json_decode(
            $contents,
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }

    private function throwIfFailed(ResponseInterface $response): void
    {
        $status = $response->getStatusCode();

        if ($status < 400) {
            return;
        }

        $body = $this->decodeResponse($response);

        if ($response->hasHeader('Retry-After')) {
            $body['retry_after'] = (int) $response->getHeaderLine('Retry-After');
        }

        $message = $body['message'] ?? 'Wizzy Referrals API request failed.';

        throw match ($status) {
            401 => new UnauthorizedException($message, $status, $body),
            404 => new NotFoundException($message, $status, $body),
            409 => new ConflictException($message, $status, $body),
            422 => new ValidationException($message, $status, $body),
            429 => new TooManyRequestsException($message, $status, $body),
            default => new ApiException($message, $status, $body),
        };
    }
}
