<?php

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Wemove\WizzyreferralsSdkPhp\Exceptions\ApiException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\ConflictException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\NotFoundException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\UnauthorizedException;
use Wemove\WizzyreferralsSdkPhp\Exceptions\ValidationException;
use Wemove\WizzyreferralsSdkPhp\Http\GuzzleHttpClient;

it('sends a post request', function () {
    $history = [];

    $handler = HandlerStack::create(
        new MockHandler([
            new Response(
                status: 201,
                body: json_encode([
                    'data' => [
                        'id' => '123',
                    ],
                ]),
            ),
        ]),
    );

    $handler->push(
        Middleware::history($history),
    );

    $client = new GuzzleHttpClient(
        new Client([
            'base_uri' => 'https://api.example.test',
            'handler' => $handler,
            'headers' => [
                'Authorization' => 'Bearer token',
                'Accept' => 'application/json',
            ],
        ]),
    );

    $response = $client->post('/api/v1/campaigns', [
        'name' => 'Launch',
        'slug' => 'launch',
    ]);

    expect($response)
        ->toBe([
            'data' => [
                'id' => '123',
            ],
        ]);

    expect($history)
        ->toHaveCount(1);

    $request = $history[0]['request'];

    expect($request->getMethod())->toBe('POST');

    expect((string) $request->getUri())
        ->toBe('https://api.example.test/api/v1/campaigns');

    expect($request->getHeaderLine('Authorization'))
        ->toBe('Bearer token');

    expect($request->getHeaderLine('Accept'))
        ->toBe('application/json');

    expect(
        json_decode(
            (string) $request->getBody(),
            true,
        )
    )->toBe([
        'name' => 'Launch',
        'slug' => 'launch',
    ]);
});

it('throws validation exception on 422 response', function () {
    $handler = HandlerStack::create(
        new MockHandler([
            new Response(
                status: 422,
                body: json_encode([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'name' => ['The name field is required.'],
                    ],
                ]),
            ),
        ]),
    );

    $http = new GuzzleHttpClient(
        new Client([
            'base_uri' => 'https://api.example.test',
            'handler' => $handler,
            'http_errors' => false,
        ]),
    );

    expect(fn () => $http->post('/api/v1/campaigns', []))
        ->toThrow(ValidationException::class);
});

it('throws mapped api exceptions', function (int $status, string $exception) {
    $handler = HandlerStack::create(
        new MockHandler([
            new Response(
                status: $status,
                body: json_encode([
                    'message' => 'API error.',
                ]),
            ),
        ]),
    );

    $http = new GuzzleHttpClient(
        new Client([
            'base_uri' => 'https://api.example.test',
            'handler' => $handler,
            'http_errors' => false,
        ]),
    );

    expect(fn () => $http->post('/api/v1/campaigns', []))
        ->toThrow($exception);
})->with([
    'unauthorized' => [401, UnauthorizedException::class],
    'not found' => [404, NotFoundException::class],
    'conflict' => [409, ConflictException::class],
    'server error' => [500, ApiException::class],
]);

it('keeps the error response body', function () {
    // assert $e->response['errors']['name'][0]
})->skip();
