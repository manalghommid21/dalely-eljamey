<?php
session_start();
date_default_timezone_set('Africa/Algiers');

// بيانات الاتصال (القيم الافتراضية في XAMPP)
$pdo = new PDO('mysql:host=localhost;dbname=student_guide;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function post($key) {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

function back($page, $message) {
    $_SESSION['flash'] = $message;
    header("Location: $page");
    exit;
}
