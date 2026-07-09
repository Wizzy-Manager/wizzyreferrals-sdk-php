```php
use Wizzy\Referrals\Client;

$client = new Client(
    baseUrl: env('WIZZY_REFERRALS_URL'),
    token: env('WIZZY_REFERRALS_TOKEN'),
);

$campaign = $client
    ->campaigns()
    ->create([
        'name' => 'Launch',
        'slug' => 'launch',
    ]);

$referral = $client
    ->referrals()
    ->findOrCreate([
        'campaign_id' => $campaign['id'],
        'referrer_type' => 'user',
        'referrer_id' => '58',
    ]);

$resolved = $client
    ->referrals()
    ->resolve($referral['code']);

$client
    ->conversionEvents()
    ->create([
        'attribution_token' => $resolved['attribution_token'],
        'event' => 'user.registered',
        'external_id' => '58',
    ]);
```
