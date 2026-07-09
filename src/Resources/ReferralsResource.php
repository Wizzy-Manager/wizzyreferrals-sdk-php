<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Resources;

use Wemove\WizzyreferralsSdkPhp\Contracts\HttpClient;
use Wemove\WizzyreferralsSdkPhp\Entities\Referral;
use Wemove\WizzyreferralsSdkPhp\Entities\ResolvedReferral;

final class ReferralsResource
{
    public function __construct(
        private readonly HttpClient $http,
    ) {}

    public function findOrCreate(array $data): Referral
    {
        $result =  $this->http->post('/api/v1/referrals', $data)['data'];

        return new Referral(
            $result['id'],
            $result['code'],
            $result['referrer_type'],
            $result['referrer_id'],
        );
    }

    public function resolve(string $code): ResolvedReferral
    {
        $result = $this->http->post("/api/v1/referrals/{$code}/resolve", [])['data'];

        return new ResolvedReferral(
            new Referral(
                $result['referral']['id'],
                $result['referral']['code'],
                $result['referral']['referrer_type'],
                $result['referral']['referrer_id'],
            ),
            $result['attribution_token'],
        );
    }
}
