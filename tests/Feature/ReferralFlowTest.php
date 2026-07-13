<?php

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Wemove\WizzyreferralsSdkPhp\Client;
use Wemove\WizzyreferralsSdkPhp\Exceptions\TooManyRequestsException;
use Wemove\WizzyreferralsSdkPhp\Http\FakeHttpClient;
use Wemove\WizzyreferralsSdkPhp\Http\GuzzleHttpClient;
use Wemove\WizzyreferralsSdkPhp\Resources\CampaignsResource;
use Wemove\WizzyreferralsSdkPhp\Resources\ConversionEventsResource;
use Wemove\WizzyreferralsSdkPhp\Resources\ReferralsResource;

it('creates a production client', function () {
    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret-token',
    );

    expect($client->campaigns())->toBeInstanceOf(CampaignsResource::class)
        ->and($client->referrals())->toBeInstanceOf(ReferralsResource::class)
        ->and($client->conversionEvents())->toBeInstanceOf(ConversionEventsResource::class);
});

it('completes the referral flow', function () {
    $http = new FakeHttpClient([
        [
            'data' => [
                'id' => 'campaign-id',
                'name' => 'Launch',
                'slug' => 'launch',
            ],
        ],

        [
            'data' => [
                'id' => 'referral-id',
                'code' => 'abc123',
                'referrer_type' => 'user',
                'referrer_id' => '58',
            ],
        ],

        [
            'data' => [
                'referral' => [
                    'id' => 'referral-id',
                    'code' => 'abc123',
                    'referrer_type' => 'user',
                    'referrer_id' => '58',
                ],
                'attribution_token' => 'token-123',
            ],
        ],

        [
            'data' => [
                'id' => 'conversion-id',
            ],
        ],
    ]);

    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret',
        http: $http,
    );

    $campaign = $client->campaigns()->create([
        'name' => 'Launch',
        'slug' => 'launch',
    ]);

    $referral = $client->referrals()->findOrCreate([
        'campaign_id' => $campaign->id,
        'referrer_type' => 'user',
        'referrer_id' => '58',
    ]);

    $resolved = $client->referrals()->resolve(
        $referral->code,
    );

    $conversion = $client
        ->conversionEvents()
        ->create([
            'attribution_token' => $resolved->attributionToken,
            'event' => 'user.registered',
            'external_id' => '58',
        ]);

    expect($conversion['id'])
        ->toBe('conversion-id');
});

it('throws too many requests exception on 429 response', function () {
    $handler = HandlerStack::create(
        new MockHandler([
            new Response(
                status: 429,
                headers: ['Retry-After' => '60'],
                body: json_encode(['message' => 'Too many requests.']),
            ),
        ]),
    );

    $http = new GuzzleHttpClient(
        new \GuzzleHttp\Client([
            'base_uri' => 'https://api.example.test',
            'handler' => $handler,
            'http_errors' => false,
        ]),
    );

    try {
        $http->post('/api/v1/campaigns', []);
    } catch (TooManyRequestsException $e) {
        expect($e->statusCode)->toBe(429)
            ->and($e->retryAfter())->toBe(60);

        return;
    }

    $this->fail('Expected TooManyRequestsException was not thrown.');
});
