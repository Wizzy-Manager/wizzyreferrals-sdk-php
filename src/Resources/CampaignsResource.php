<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Resources;

use Wemove\WizzyreferralsSdkPhp\Contracts\HttpClient;
use Wemove\WizzyreferralsSdkPhp\Entities\Campaign;

final class CampaignsResource
{
    public function __construct(
        private readonly HttpClient $http,
    ) {}

    public function create(array $data): Campaign
    {
        $result = $this->http->post('/api/v1/campaigns', $data)['data'];

        return new Campaign(
            $result['id'],
            $result['name'],
            $result['slug'],
        );
    }
}
