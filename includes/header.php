<?php
// ============================================================
//  includes/header.php
// ============================================================
if (!session_id()) session_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once dirname(__DIR__) . '/lang.php';

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ta'])) {
    set_lang($_GET['lang']);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$L    = lang();
$lang = get_lang();
$_title = isset($page_title) && $page_title
        ? h($page_title) . ' - Senthamil College'
        : 'Senthamil College - Madurai';
?>
<!DOCTYPE html>
<html lang="<?= $lang === 'ta' ? 'ta' : 'en' ?>">
    <head>
        <meta charset="utf-8">
        <title><?= $_title ?></title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="<?= h(get_setting('meta_keywords')) ?>" name="keywords">
        <meta content="<?= h(get_setting('meta_desc')) ?>" name="description">

        <!-- Favicon -->
        <link href="<?= SITE_URL ?>/assets/img/favicon.ico" rel="icon">

        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Noto+Serif+Tamil:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- CSS Libraries -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>/assets/lib/flaticon/font/flaticon.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>/assets/lib/animate/animate.min.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>/assets/lib/lightbox/css/lightbox.min.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>/assets/lib/slick/slick.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>/assets/lib/slick/slick-theme.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">

        <?php if (isset($extra_css)) echo $extra_css; ?>
    </head>

    <body class="<?= $lang === 'ta' ? 'lang-tamil' : '' ?>">
        <div class="wrapper">

<?php require_once __DIR__ . '/nav.php'; ?>