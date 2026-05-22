<?php
// ============================================================
//  functions.php — Global helper functions
// ============================================================

require_once __DIR__ . '/includes/db.php';

// ---- Output sanitization ----
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function clean(string $str): string {
    return trim(strip_tags($str));
}

// ---- Language ----
function get_lang(): string {
    if (!session_id()) session_start();
    return $_SESSION['lang'] ?? DEFAULT_LANG;
}

function set_lang(string $lang): void {
    if (!session_id()) session_start();
    $_SESSION['lang'] = in_array($lang, ['en', 'ta']) ? $lang : DEFAULT_LANG;
}

// Return correct language field value from a DB row
// $row must have keys: title_en, title_ta (or desc_en, desc_ta etc.)
function lang_val(array $row, string $field): string {
    $lang = get_lang();
    $key  = $field . '_' . $lang;
    $fallback = $field . '_en';
    return $row[$key] ?? $row[$fallback] ?? '';
}

// ---- Pagination ----
function paginate(int $total, int $per_page, int $current_page): array {
    $total_pages = max(1, ceil($total / $per_page));
    $current_page = max(1, min($current_page, $total_pages));
    $offset = ($current_page - 1) * $per_page;
    return [
        'total'       => $total,
        'per_page'    => $per_page,
        'current'     => $current_page,
        'total_pages' => $total_pages,
        'offset'      => $offset,
    ];
}

// ---- File Upload ----
function upload_file(array $file, string $subfolder = '', array $allowed_exts = []): array {
    $result = ['success' => false, 'path' => '', 'error' => ''];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'Upload error code: ' . $file['error'];
        return $result;
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        $result['error'] = 'File too large. Max 10MB allowed.';
        return $result;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = $allowed_exts ?: array_merge(ALLOWED_IMG, ALLOWED_DOCS);
    if (!in_array($ext, $allowed)) {
        $result['error'] = 'File type not allowed.';
        return $result;
    }
    $dir = UPLOADS_PATH . ($subfolder ? '/' . trim($subfolder, '/') : '');
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $filename = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = $dir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $result['error'] = 'Failed to save file.';
        return $result;
    }
    $rel_path = ($subfolder ? '/' . trim($subfolder, '/') : '') . '/' . $filename;
    $result['success'] = true;
    $result['path']    = $rel_path;
    return $result;
}

// ---- Redirect ----
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

// ---- Flash messages (session-based) ----
function flash_set(string $type, string $msg): void {
    if (!session_id()) session_start();
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_get(): array|null {
    if (!session_id()) session_start();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function flash_html(): string {
    $flash = flash_get();
    if (!$flash) return '';
    $type = $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'error' ? 'danger' : 'info');
    return '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">'
         . h($flash['msg'])
         . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

// ---- Active nav link ----
function is_active(string $page): string {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return ($current === $page) ? 'active' : '';
}

// ---- Page breadcrumb ----
function breadcrumb(array $crumbs): string {
    $html = '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    foreach ($crumbs as $label => $url) {
        if ($url) {
            $html .= '<li class="breadcrumb-item"><a href="' . h($url) . '">' . h($label) . '</a></li>';
        } else {
            $html .= '<li class="breadcrumb-item active" aria-current="page">' . h($label) . '</li>';
        }
    }
    $html .= '</ol></nav>';
    return $html;
}

// ---- DB helpers (site-specific) ----

function get_setting(string $key): string {
    $row = db_fetch_one("SELECT value FROM sc_settings WHERE `key`=? LIMIT 1", 's', [$key]);
    return $row['value'] ?? '';
}

function get_notifications(int $limit = 5): array {
    return db_fetch_all("SELECT * FROM sc_notifications ORDER BY created_at DESC LIMIT ?", 'i', [$limit]);
}

function get_banners(): array {
    return db_fetch_all("SELECT * FROM sc_banners WHERE status=1 ORDER BY sort_order ASC");
}

function get_page(string $slug): array|null {
    return db_fetch_one("SELECT * FROM sc_pages WHERE slug=? AND status=1 LIMIT 1", 's', [$slug]);
}

function get_department(int $id): array|null {
    return db_fetch_one("SELECT * FROM sc_departments WHERE id=? LIMIT 1", 'i', [$id]);
}

function get_departments(): array {
    return db_fetch_all("SELECT * FROM sc_departments WHERE status=1 ORDER BY sort_order ASC");
}

function get_department_members(int $dept_id): array {
    return db_fetch_all("SELECT * FROM sc_department_members WHERE dept_id=? AND status=1 ORDER BY sort_order ASC", 'i', [$dept_id]);
}

function get_committee(int $id): array|null {
    return db_fetch_one("SELECT * FROM sc_committees WHERE id=? LIMIT 1", 'i', [$id]);
}

function get_committees(): array {
    return db_fetch_all("SELECT * FROM sc_committees WHERE status=1 ORDER BY sort_order ASC");
}

function get_committee_members(int $cmte_id): array {
    return db_fetch_all("SELECT * FROM sc_committee_members WHERE cmte_id=? AND status=1 ORDER BY sort_order ASC", 'i', [$cmte_id]);
}

function get_gallery_albums(): array {
    return db_fetch_all("SELECT * FROM sc_gallery_albums WHERE status=1 ORDER BY created_at DESC");
}

function get_gallery_images(int $album_id): array {
    return db_fetch_all("SELECT * FROM sc_gallery_images WHERE album_id=? ORDER BY sort_order ASC", 'i', [$album_id]);
}

function get_downloads(string $category = ''): array {
    if ($category) {
        return db_fetch_all("SELECT d.*, dc.name_en as cat_name_en, dc.name_ta as cat_name_ta 
            FROM sc_downloads d 
            JOIN sc_download_categories dc ON d.category_id = dc.id 
            WHERE dc.slug=? AND d.status=1 ORDER BY d.created_at DESC", 's', [$category]);
    }
    return db_fetch_all("SELECT d.*, dc.name_en as cat_name_en, dc.name_ta as cat_name_ta 
        FROM sc_downloads d 
        JOIN sc_download_categories dc ON d.category_id = dc.id 
        WHERE d.status=1 ORDER BY dc.sort_order ASC, d.created_at DESC");
}

function get_courses(): array {
    return db_fetch_all("SELECT * FROM sc_courses WHERE status=1 ORDER BY type ASC, sort_order ASC");
}

// ---- Render a download link (always opens in new tab) ----
function download_link(array $file, string $lang = 'en'): string {
    $title = ($lang === 'ta' && !empty($file['title_ta'])) ? $file['title_ta'] : $file['title_en'];
    $url   = !empty($file['file_url']) ? $file['file_url'] : UPLOADS_URL . '/downloads/' . $file['file_path'];
    $ext   = strtoupper($file['file_type'] ?? pathinfo($file['file_path'], PATHINFO_EXTENSION));
    $icon_map = [
        'PDF'  => 'fas fa-file-pdf text-danger',
        'DOC'  => 'fas fa-file-word text-primary',
        'DOCX' => 'fas fa-file-word text-primary',
        'XLS'  => 'fas fa-file-excel text-success',
        'XLSX' => 'fas fa-file-excel text-success',
        'PPT'  => 'fas fa-file-powerpoint text-warning',
        'PPTX' => 'fas fa-file-powerpoint text-warning',
    ];
    $icon = $icon_map[$ext] ?? 'fas fa-file text-secondary';
    return '<a href="' . htmlspecialchars($url, ENT_QUOTES) . '" target="_blank" rel="noopener noreferrer" class="sc-download-link">'
         . '<i class="' . $icon . ' mr-2"></i>'
         . htmlspecialchars($title, ENT_QUOTES)
         . '<span class="sc-download-badge">' . $ext . '</span>'
         . '</a>';
}