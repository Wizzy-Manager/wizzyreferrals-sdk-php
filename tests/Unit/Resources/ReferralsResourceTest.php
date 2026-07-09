<?php

use Wemove\WizzyreferralsSdkPhp\Client;
use Wemove\WizzyreferralsSdkPhp\Entities\Referral;
use Wemove\WizzyreferralsSdkPhp\Entities\ResolvedReferral;
use Wemove\WizzyreferralsSdkPhp\Http\FakeHttpClient;

it('finds or creates a referral', function () {
    $http = new FakeHttpClient([
        [
            'data' => [
                'id' => 'referral-id',
                'code' => 'abc12345',
                'referrer_type' => 'user',
                'referrer_id' => '58',
            ],
        ],
    ]);

    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret-token',
        http: $http,
    );

    $referral = $client->referrals()->findOrCreate([
        'campaign_id' => 'campaign-id',
        'referrer_type' => 'user',
        'referrer_id' => '58',
    ]);

    expect($http->lastRequest())->toBe([
        'method' => 'POST',
        'uri' => '/api/v1/referrals',
        'data' => [
            'campaign_id' => 'campaign-id',
            'referrer_type' => 'user',
            'referrer_id' => '58',
        ],
    ]);

    expect($referral)->ToBeInstanceOf(Referral::class);
    expect($referral->id)->ToBe('referral-id');
    expect($referral->code)->ToBe('abc12345');
    expect($referral->referrerType)->ToBe('user');
    expect($referral->referrerId)->ToBe('58');
});

it('resolves a referral', function () {
    $http = new FakeHttpClient([
        [
            'data' => [
                'referral' => [
                    'id' => 'referral-id',
                    'code' => 'abc12345',
                    'referrer_type' => 'user',
                    'referrer_id' => '58',
                ],
                'attribution_token' => 'token-value',
            ],
        ],
    ]);

    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret-token',
        http: $http,
    );

    $resolved = $client->referrals()->resolve('abc12345');

    expect($http->lastRequest())->toBe([
        'method' => 'POST',
        'uri' => '/api/v1/referrals/abc12345/resolve',
        'data' => [],
    ]);

    expect($resolved)->toBeInstanceOf(ResolvedReferral::class);

    expect($resolved->attributionToken)->toBe('token-value')
        ->and($resolved->referral->id)->toBe('referral-id')
        ->and($resolved->referral->code)->toBe('abc12345');
});
