<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'], post('csrf'))) {
    back('last.php', 'طلب غير صالح');
}

$stmt = $pdo->prepare('SELECT * FROM amana_items WHERE id = ?');
$stmt->execute([(int) post('id')]);
$row = $stmt->fetch();

if (!$row || !password_verify(post('pin'), $row['delete_hash'])) {
    sleep(1); // يبطئ محاولات التخمين
    back('last.php', 'الرقم السري غير صحيح');
}

$pdo->prepare('DELETE FROM amana_items WHERE id = ?')->execute([$row['id']]);
if ($row['photo']) {
    @unlink(__DIR__ . '/uploads/' . $row['photo']);
}
back('last.php', 'تم حذف الإعلان');
