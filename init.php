<?php
require __DIR__ . '/../config.php';
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$db->set_charset('utf8mb4');

/** Prepared statement helper. */
function q(string $sql, array $params = []): mysqli_stmt {
    global $db;
    $s = $db->prepare($sql);
    $s->execute($params ?: null);
    return $s;
}
function rows(string $sql, array $p = []): array { return q($sql, $p)->get_result()->fetch_all(MYSQLI_ASSOC); }
function row(string $sql, array $p = []): ?array { return q($sql, $p)->get_result()->fetch_assoc(); }

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v): string { return '&#8377;' . number_format((float)$v, 2); }
function redirect(string $to): never { header("Location: $to"); exit; }
function flash(?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}
function csrf(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
    http_response_code(403);
    exit('Form expired. Go back, refresh the page and try again.');
}
$_SESSION['cart_key'] ??= bin2hex(random_bytes(16));

function post(string $k): string { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }

/** Saves an uploaded image with a random name. Returns '' if none or invalid. */
function upload_image(string $field): string {
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) return '';
    $info = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
    if (!$ext) return '';
    $name = bin2hex(random_bytes(8)) . ".$ext";
    return move_uploaded_file($f['tmp_name'], __DIR__ . "/../uploads/$name") ? $name : '';
}
function require_user(): void {
    if (empty($_SESSION['user_id'])) { flash('Please log in first.'); redirect('login.php'); }
}
function cart_items(): array {
    return rows('SELECT p.product_id, p.product_title, p.product_price, p.product_image1, c.quantity
                 FROM cart_details c JOIN products p USING (product_id) WHERE c.cart_key = ?', [$_SESSION['cart_key']]);
}
