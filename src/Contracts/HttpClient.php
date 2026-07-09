<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Contracts;

interface HttpClient
{
    public function get(string $uri, array $query = []): array;

    public function post(string $uri, array $payload = []): array;

    public function patch(string $uri, array $payload = []): array;

    public function delete(string $uri): array;
}
