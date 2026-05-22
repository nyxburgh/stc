<?php
$page_title = 'NAAC Certificate';
require_once __DIR__ . '/includes/header.php';
$page = get_page('naac_certificate');
$banner_title  = ($lang === 'ta') ? 'NAAC சான்றிதழ்' : 'NAAC Certificate';
$banner_sub    = ($lang === 'ta') ? 'முகப்பு / NAAC சான்றிதழ்' : 'Home / NAAC Certificate';
$sidebar_title = ($lang === 'ta') ? 'NAAC சான்றிதழ்' : 'NAAC Certificate';
$content_en = $page['content_en'] ?? '';
$content_ta = $page['content_ta'] ?? '';
require_once __DIR__ . '/includes/inner_content.php';
require_once __DIR__ . '/includes/footer.php';
