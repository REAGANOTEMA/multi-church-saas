<?php

return [
    'name' => 'KINGDOM CONNECT',
    'tagline' => 'One Body. One Faith. One Mission. Connected in Christ.',
    'developer' => 'Reagansoft Innovation Limited',
    'developer_url' => 'https://reagansoftinnovation.com',
    'developer_phone' => '+256772514889',
    'api_rate_limit' => env('API_RATE_LIMIT', 120),
    'bible_translation' => 'KJV (public domain)',
    'scriptures' => [
        'colossians' => ['Colossians 3:17', 'Whatever you do, in word or deed, do everything in the name of the Lord Jesus.'],
        'great_commission' => ['Matthew 28:19-20', 'Go therefore and make disciples of all nations.'],
        'unity' => ['John 17:21', 'That they may all be one.'],
        'fellowship' => ['Acts 2:42', 'They devoted themselves to the apostles\' teaching and to fellowship, to the breaking of bread and to prayer.'],
        'body' => ['1 Corinthians 12:12-27', 'For just as the body is one and has many members, so it is with Christ.'],
    ],
    'languages' => [
        'en' => 'English',
        'sw' => 'Swahili',
        'lg' => 'Luganda',
        'ach' => 'Acholi',
        'luo' => 'Luo',
    ],
    'currencies' => ['UGX', 'USD', 'EUR', 'GBP', 'KES', 'TZS'],
    'payment_providers' => [
        'test' => 'Test mode (non-production)',
        'mtn_momo' => 'MTN Mobile Money Uganda',
        'airtel_money' => 'Airtel Money Uganda',
        'pesapal' => 'Pesapal',
        'flutterwave' => 'Flutterwave',
        'card' => 'Visa / Mastercard',
        'manual' => 'Manual confirmation',
    ],
    'embed' => [
        'enabled' => env('KINGDOM_EMBED_ENABLED', true),
        'frame_ancestors' => env('KINGDOM_EMBED_FRAME_ANCESTORS', '*'),
        'token_ttl_minutes' => (int) env('KINGDOM_EMBED_TOKEN_TTL', 30),
    ],
];
