<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Resources;

use Wemove\WizzyreferralsSdkPhp\Contracts\HttpClient;

final class ConversionEventsResource
{
    public function __construct(
        private readonly HttpClient $http,
    ) {}

    public function create(array $data): array
    {
        return $this->http->post('/api/v1/conversion-events', $data)['data'];
    }
}
