<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp;

use Wemove\WizzyreferralsSdkPhp\Contracts\HttpClient;
use Wemove\WizzyreferralsSdkPhp\Http\GuzzleHttpClient;
use Wemove\WizzyreferralsSdkPhp\Resources\CampaignsResource;
use Wemove\WizzyreferralsSdkPhp\Resources\ConversionEventsResource;
use Wemove\WizzyreferralsSdkPhp\Resources\ReferralsResource;

final class Client
{
    private readonly HttpClient $http;

    public function __construct(
        string $baseUrl,
        string $token,
        ?HttpClient $http = null,
    ) {
        $this->http = $http ?? new GuzzleHttpClient(
            new \GuzzleHttp\Client([
                'base_uri' => rtrim($baseUrl, '/'),
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
            ]),
        );
    }

    public function campaigns(): CampaignsResource
    {
        return new CampaignsResource($this->http);
    }

    public function referrals(): ReferralsResource
    {
        return new ReferralsResource($this->http);
    }

    public function conversionEvents(): ConversionEventsResource
    {
        return new ConversionEventsResource($this->http);
    }
}
