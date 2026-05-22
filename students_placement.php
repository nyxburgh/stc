<?php
// ============================================================
//  students_placement.php
// ============================================================
$page_title    = 'Students Placement';
require_once __DIR__ . '/includes/header.php';

$page = get_page('students_placement');

$banner_title  = ($lang === 'ta' && !empty($page['title_ta'])) ? $page['title_ta'] : $page['title_en'];
$banner_sub    = ($lang === 'ta') ? 'முகப்பு / ' . (!empty($page['title_ta']) ? $page['title_ta'] : $page['title_en']) : 'Home / ' . $page['title_en'];
$sidebar_title = ($lang === 'ta' && !empty($page['title_ta'])) ? $page['title_ta'] : $page['title_en'];
$sidebar_img = !empty($page['image']) ? UPLOADS_URL . '/pages/' . $page['image'] : IMG_URL . '/img/senclg.jpg';

$content_en = $page['content_en'] ?? '';
$content_ta = $page['content_ta'] ?? '';

require_once __DIR__ . '/includes/inner_content.php';
require_once __DIR__ . '/includes/footer.php';
?>
