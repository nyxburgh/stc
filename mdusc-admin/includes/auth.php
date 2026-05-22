<?php
if (!session_id()) session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/../mdusc-admin/login.php');
    exit;
}
function admin_name(): string { return $_SESSION['admin_name'] ?? 'Admin'; }
function admin_role(): string { return $_SESSION['admin_role'] ?? 'admin'; }
