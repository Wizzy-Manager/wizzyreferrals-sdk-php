<?php

use Wemove\WizzyreferralsSdkPhp\Http\FakeHttpClient;
use Wemove\WizzyreferralsSdkPhp\Resources\ConversionEventsResource;

it('creates a conversion event', function () {
    $http = new FakeHttpClient([
        [
            'data' => [
                'id' => 'conversion-123',
                'event' => 'user.registered',
                'external_id' => '58',
            ],
        ]
    ]);

    $resource = new ConversionEventsResource($http);

    $response = $resource->create([
        'attribution_token' => 'token',
        'event' => 'user.registered',
        'external_id' => '58',
    ]);

    expect($http->lastRequest())
        ->method->toBe('POST')
        ->uri->toBe('/api/v1/conversion-events')
        ->data->toBe([
            'attribution_token' => 'token',
            'event' => 'user.registered',
            'external_id' => '58',
        ]);

    expect($response['id'])->toBe('conversion-123');
});
