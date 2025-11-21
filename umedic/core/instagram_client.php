<?php
// instagram_client.php
// Simple helper to fetch Instagram posts using Graph API (auto mode) or return manual URLs.
// If using auto mode you must set access_token and instagram_account_id in config_instagram.php.
// This helper caches results in umedic/cache/instagram.json

function get_instagram_posts() {
    $cfg = require __DIR__ . '/../modules/instagram/config_instagram.php';
    $mode = $cfg['mode'] ?? 'manual';
    $cache_file = __DIR__ . '/../cache/instagram.json';
    if (!is_dir(dirname($cache_file))) mkdir(dirname($cache_file), 0755, true);

    if ($mode === 'manual') {
        // return manual urls as simple items
        $items = [];
        foreach ($cfg['manual'] as $u) {
            $items[] = [
                'type' => 'embed_url',
                'url' => $u
            ];
        }
        return $items;
    }

    // Auto mode with Graph API
    $access = $cfg['auto']['access_token'] ?? '';
    $acct = $cfg['auto']['instagram_account_id'] ?? '';
    $limit = $cfg['auto']['limit'] ?? 12;
    $cache_seconds = $cfg['auto']['cache_seconds'] ?? 3600;

    if (!$access || !$acct) return [];

    // use cache if fresh
    if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_seconds)) {
        $data = json_decode(file_get_contents($cache_file), true);
        if ($data) return $data;
    }

    $fields = 'id,media_type,media_url,thumbnail_url,permalink,caption,timestamp';
    $url = "https://graph.instagram.com/{$acct}/media?fields={$fields}&access_token={$access}&limit={$limit}";

    $opts = ['http' => ['timeout' => 5]];
    $context = stream_context_create($opts);
    $resp = @file_get_contents($url, false, $context);

    if (!$resp) return [];

    $json = json_decode($resp, true);
    $items = [];
    if (!empty($json['data'])) {
        foreach ($json['data'] as $it) {
            $items[] = [
                'type' => $it['media_type'] ?? 'IMAGE',
                'media_url' => $it['media_url'] ?? ($it['thumbnail_url'] ?? ''),
                'permalink' => $it['permalink'] ?? '',
                'caption' => $it['caption'] ?? ''
            ];
        }
    }

    // cache it
    file_put_contents($cache_file, json_encode($items));
    return $items;
}
?>