<?php
// ============================================================
//  senthamil.php
// ============================================================
$page_title    = 'SENTHAMIL';
require_once __DIR__ . '/includes/header.php';

$page = get_page('senthamil');

$banner_title  = 'SENTHAMIL';
$banner_sub    = 'Home / Senthamil';
$sidebar_title = 'SENTHAMIL';
$sidebar_img   = IMG_URL . '/img/senclg.jpg';

$content_en = $page['content_en'] ?? '';
$content_ta = $page['content_ta'] ?? '';

require_once __DIR__ . '/includes/inner_content.php';
require_once __DIR__ . '/includes/footer.php';
?>
