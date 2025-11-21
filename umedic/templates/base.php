<?php
// base.php - main layout. Usage: set $page_title and include content in $page_content (or include template sections).
if (!isset($page_title)) $page_title = 'UMEDIC SALUD IPS';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($page_title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/umedic/assets/css/theme_futuristic.css" rel="stylesheet">
  <script defer src="/umedic/assets/js/main.futuristic.js"></script>
  <style>/* small helper for container */ .site-container{max-width:1200px;margin:0 auto;padding:20px}</style>
</head>
<body>
  <?php include_once __DIR__ . '/../includes/header.php'; ?>
  <main class="site-container my-4">
    <?php if(isset($page_hero)) echo $page_hero; ?>
    <?php if(isset($page_content)) echo $page_content; ?>
  </main>
  <?php include_once __DIR__ . '/../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>