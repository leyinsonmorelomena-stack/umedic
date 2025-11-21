<?php
// gallery.php - Instagram gallery module
$cfg = require __DIR__ . '/config_instagram.php';
require_once __DIR__ . '/../../core/instagram_client.php';
$posts = get_instagram_posts();
$brand = $cfg['brand'] ?? ['primary'=>'#007bff','accent'=>'#00a859'];
?>
<link rel="stylesheet" href="/umedic/assets/css/instagram_gallery.css">
<div class="container my-5">
    <h2 class="text-center mb-4" style="color: <?= htmlspecialchars($brand['primary']) ?>">Síguenos en Instagram</h2>
    <p class="text-center text-muted">Contenido oficial de <strong>@umedicsaludips</strong></p>

    <div class="row g-3 justify-content-center">
        <?php foreach ($posts as $i => $p): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card shadow-sm instagram-card">
                    <?php if (($p['type'] ?? '') === 'embed_url'): ?>
                        <div class="embed-wrapper">
                            <blockquote class="instagram-media">
                                <a href="<?= htmlspecialchars($p['url']) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($p['url']) ?></a>
                            </blockquote>
                        </div>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($p['permalink'] ?? '#') ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?= htmlspecialchars($p['media_url'] ?? '') ?>" class="card-img-top" alt="Instagram media">
                        </a>
                    <?php endif; ?>
                    <div class="card-body small">
                        <p class="mb-1 text-truncate"><?= htmlspecialchars($p['caption'] ?? '') ?></p>
                        <a href="<?= htmlspecialchars($p['permalink'] ?? ($p['url'] ?? '#')) ?>" target="_blank" class="stretched-link">Ver en Instagram</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Instagram embed script (for manual embeds) -->
<script async src="//www.instagram.com/embed.js"></script>
