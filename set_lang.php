<?php
// set_lang.php — Called via AJAX to persist language choice
session_start();
$lang = $_GET['lang'] ?? 'en';
$_SESSION['lang'] = in_array($lang, ['en', 'ta']) ? $lang : 'en';
header('Content-Type: application/json');
echo json_encode(['lang' => $_SESSION['lang']]);