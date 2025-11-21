<?php
function render_hero($title, $subtitle='') {
  return '<section class="hero"><div class="container"><h1 class="title">'.htmlspecialchars($title).'</h1><p class="small-muted">'.htmlspecialchars($subtitle).'</p></div></section>';
}
?>