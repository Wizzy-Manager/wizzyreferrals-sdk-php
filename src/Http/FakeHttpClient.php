<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Http;

use Wemove\WizzyreferralsSdkPhp\Contracts\HttpClient;

final class FakeHttpClient implements HttpClient
{
    public array $requests = [];

    public function __construct(
        private array $responses = [],
    ) {}

    public function get(string $uri, array $query = []): array
    {
        $this->requests[] = [
            'method' => 'GET',
            'uri' => $uri,
            'query' => $query,
        ];

        return array_shift($this->responses) ?? [];
    }

    public function post(string $uri, array $data = []): array
    {
        $this->requests[] = [
            'method' => 'POST',
            'uri' => $uri,
            'data' => $data,
        ];

        return array_shift($this->responses) ?? [];
    }

    public function patch(string $uri, array $payload = []): array
    {
        $this->requests[] = [
            'method' => 'PATCH',
            'uri' => $uri,
            'data' => $payload,
        ];

        return array_shift($this->responses) ?? [];
    }

    public function delete(string $uri): array
    {
        $this->requests[] = [
            'method' => 'DELETE',
            'uri' => $uri,
        ];

        return array_shift($this->responses) ?? [];
    }

    public function lastRequest(): ?array
    {
        return $this->requests[array_key_last($this->requests)] ?? null;
    }
}
