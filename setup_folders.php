<?php
/**
 * One-time folder setup script.
 * Run once at: yourdomain.com/stc/setup_folders.php
 * DELETE this file after running.
 */

$base = __DIR__ . '/uploads';

$folders = [
    '',               // root uploads/
    'administration',
    'infrastructure',
    'gallery',
    'banners',
    'pages',
    'notifications',
    'faculty',
    'dept_members',
    'downloads',
    'editor',
];

echo '<pre>';
echo "Base path: $base\n\n";

foreach ($folders as $folder) {
    $path = $base . ($folder ? '/' . $folder : '');
    if (is_dir($path)) {
        echo "✓ EXISTS   $path\n";
    } else {
        if (mkdir($path, 0755, true)) {
            echo "✓ CREATED  $path\n";
        } else {
            echo "✗ FAILED   $path  ← Check permissions!\n";
        }
    }
}

echo "\nDone. Delete this file after running.\n";
echo '</pre>';