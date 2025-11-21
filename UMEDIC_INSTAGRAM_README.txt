Instagram integration for UMEDIC project
Date: 2025-11-21T16:32:04.549875Z

Files added:
- modules/instagram/config_instagram.php -> configure manual or auto mode
- modules/instagram/gallery.php -> front-end gallery include (use include_once 'modules/instagram/gallery.php')
- core/instagram_client.php -> helper to fetch and cache posts (Graph API)
- assets/css/instagram_gallery.css -> styles for gallery

Usage:
1) Manual mode (default): edit config_instagram.php and add post URLs in 'manual' array.
2) Auto mode: set 'mode' => 'auto' and fill 'access_token' and 'instagram_account_id' with valid Instagram Graph API token and account id.
   - To get an access token, create a Facebook App, connect an Instagram Business Account, and obtain a long-lived token.
   - The helper caches results to umedic/cache/instagram.json for performance.

Embedding in pages:
Include the gallery where you want:
<?php include_once __DIR__ . '/modules/instagram/gallery.php'; ?>

Notes:
- Instagram API requires a valid token for oEmbed/Graph requests; manual mode is easiest for quickly populating gallery.
- For best match to brand look, edit config_instagram.php -> brand colors.
