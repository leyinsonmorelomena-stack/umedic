<?php
// config_instagram.php
// Modes: 'auto' -> use Instagram Graph API (requires ACCESS_TOKEN)
//        'manual' -> specify an array of post URLs (images or reels) to embed manually
return [
    'mode' => 'manual', // change to 'auto' after setting access_token
    // For auto mode (Graph API) you need: app_id, app_secret, access_token, instagram_business_account_id
    'auto' => [
        'access_token' => '', // e.g. 'EAAB...'
        'instagram_account_id' => '', // numeric ID
        'limit' => 12,
        'cache_seconds' => 3600
    ],
    // For manual mode: list of Instagram post/reel URLs to show in the gallery
    'manual' => [
        'https://www.instagram.com/reel/DACReYHovJr/',
        'https://www.instagram.com/reel/DA2A2mbh1T4/',
        'https://www.instagram.com/reel/DNyNeaZRHfJ/'
    ],
    // Brand styling defaults (override to match the Instagram brand/colors)
    'brand' => [
        'primary' => '#007bff', // Bootstrap default, change to match umedic colors
        'accent' => '#00a859'
    ]
];