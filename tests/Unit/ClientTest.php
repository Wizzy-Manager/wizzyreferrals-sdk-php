<?php

use Wemove\WizzyreferralsSdkPhp\Client;
use Wemove\WizzyreferralsSdkPhp\Http\FakeHttpClient;
use Wemove\WizzyreferralsSdkPhp\Resources\CampaignsResource;
use Wemove\WizzyreferralsSdkPhp\Resources\ConversionEventsResource;
use Wemove\WizzyreferralsSdkPhp\Resources\ReferralsResource;

it('creates a client', function () {
    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret-token',
        http: new FakeHttpClient(),
    );

    expect($client)->toBeInstanceOf(Client::class);
});

it('returns a campaigns resource', function () {
    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret-token',
        http: new FakeHttpClient(),
    );

    expect($client->campaigns())
        ->toBeInstanceOf(CampaignsResource::class);
});

it('returns a referrals resource', function () {
    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret-token',
        http: new FakeHttpClient(),
    );

    expect($client->referrals())
        ->toBeInstanceOf(ReferralsResource::class);
});

it('returns a conversion events resource', function () {
    $client = new Client(
        baseUrl: 'https://api.example.test',
        token: 'secret-token',
        http: new FakeHttpClient(),
    );

    expect($client->conversionEvents())
        ->toBeInstanceOf(ConversionEventsResource::class);
});
