<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'db.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader(__DIR__ . '/templates');
$twig = new Environment($loader, ['cache' => false, 'autoescape' => 'html']);
$twig->addGlobal('session', $_SESSION);

// CSRF Protection
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }

function check_login() {
    if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}

function verify_csrf() {
    if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) { die('CSRF Token Invalid'); }
}

// Color Captcha
function generate_captcha() {
    $colors = ['RED', 'BLUE', 'GREEN', 'PURPLE', 'YELLOW', 'ORANGE'];
    $_SESSION['captcha_answer'] = $colors[array_rand($colors)];
    return $_SESSION['captcha_answer'];
}

function verify_captcha($input) {
    return isset($_SESSION['captcha_answer']) && strtoupper(trim($input)) === $_SESSION['captcha_answer'];
}

// Image Upload
function upload_image($file, $oldCover = null) {
    if (!isset($file['tmp_name']) || $file['error'] === UPLOAD_ERR_NO_FILE) return $oldCover;
    if ($file['size'] > 2_000_000) return $oldCover;
    
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) return $oldCover;
    
    $filename = bin2hex(random_bytes(12)) . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $filename)) {
        if ($oldCover && file_exists(__DIR__ . '/uploads/' . $oldCover)) @unlink(__DIR__ . '/uploads/' . $oldCover);
        return $filename;
    }
    return $oldCover;
}
// tweak
