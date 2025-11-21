<?php
function render_card($title, $img='', $body='') {
  $img_html = $img ? '<div class="card-media"><img src="'.htmlspecialchars($img).'" alt="'.htmlspecialchars($title).'"/></div>' : '';
  return '<div class="card-fut">'.$img_html.'<h5>'.htmlspecialchars($title).'</h5><p class="small-muted">'.htmlspecialchars($body).'</p></div>';
}
?>