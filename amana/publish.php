<?php
require 'config.php';

$type = post('type') === 'found' ? 'found' : 'lost';
$form = $type === 'lost' ? '1part.php' : 'mawjoud.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'], post('csrf'))) {
    back($form, 'تعذّر الإرسال، أعد المحاولة بصورة أصغر');
}

$item = post('item');
$place = post('place');
$desc = post('desc');
$contact = post('contact');
$pin = post('pin');

if ($item === '' || $place === '' || $contact === '' || mb_strlen($pin) < 4
    || mb_strlen($item) > 60 || mb_strlen($place) > 60
    || mb_strlen($desc) > 300 || mb_strlen($contact) > 60) {
    back($form, 'تأكد من تعبئة الحقول بشكل صحيح');
}

// رفع الصورة (اختياري)
$photo = null;
$error = $_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE;
if ($error !== UPLOAD_ERR_NO_FILE) {
    if ($error !== UPLOAD_ERR_OK || $_FILES['photo']['size'] > 2 * 1024 * 1024) {
        back($form, 'الصورة كبيرة أو لم تُرفع');
    }
    $tmp = $_FILES['photo']['tmp_name'];
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $ext = $types[(new finfo(FILEINFO_MIME_TYPE))->file($tmp)] ?? null;
    if (!$ext) {
        back($form, 'نوع الصورة غير مسموح');
    }
    $photo = bin2hex(random_bytes(16)) . ".$ext";
    if (!move_uploaded_file($tmp, __DIR__ . "/uploads/$photo")) {
        back($form, 'تعذّر حفظ الصورة');
    }
}

$now = new DateTimeImmutable();
$pdo->prepare('INSERT INTO amana_items
    (type, item, place, description, contact, photo, delete_hash, created_at, expires_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')
    ->execute([$type, $item, $place, $desc, $contact, $photo,
        password_hash($pin, PASSWORD_DEFAULT),
        $now->format('Y-m-d H:i:s'),
        $now->modify('+2 months')->format('Y-m-d H:i:s')]);

back('last.php', $type === 'lost' ? 'تم نشر إعلان المفقود' : 'تم نشر إعلان الموجود');
