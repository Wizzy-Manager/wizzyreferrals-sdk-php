<?php

use Wemove\WizzyreferralsSdkPhp\Client;
use Wemove\WizzyreferralsSdkPhp\Entities\Campaign;
use Wemove\WizzyreferralsSdkPhp\Http\FakeHttpClient;

it('creates a campaign', function () {
    $http = new FakeHttpClient([
        [
            'data' => [
                'id' => 'campaign-id',
                'name' => 'Launch',
                'slug' => 'launch',
            ],
        ],
    ]);

    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret-token',
        http: $http,
    );

    $campaign = $client->campaigns()->create([
        'name' => 'Launch',
        'slug' => 'launch',
    ]);

    expect($http->lastRequest())->toBe([
        'method' => 'POST',
        'uri' => '/api/v1/campaigns',
        'data' => [
            'name' => 'Launch',
            'slug' => 'launch',
        ],
    ]);

    expect($campaign)->ToBeInstanceOf(Campaign::class);
    expect($campaign->id)->ToBe('campaign-id');
    expect($campaign->name)->ToBe('Launch');
    expect($campaign->slug)->ToBe('launch');
});
