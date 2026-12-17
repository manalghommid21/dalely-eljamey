<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>الأمانة - دليل الطالب</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap">
    <link rel="stylesheet" href="1part.css">
</head>
<body>
    <a href="../projet/home.html" class="back-arrow" title="العودة للرئيسية">&#8594;</a>

<style>
  .back-arrow {
    display: inline-block;
    position: fixed; /* يثبّت السهم في أعلى الصفحة */
    top: 15px;
    right: 20px; /* غيّرها إلى left: 20px إذا كان موقعك بالإنجليزية */
    font-size: 28px;
    text-decoration: none;
    color: #333;
    background-color: #f0f0f0;
    padding: 5px 14px;
    border-radius: 50%;
    box-shadow: 0 2px 5px rgba(0,0,0,0.15);
    transition: 0.3s;
    z-index: 1000;
  }

  .back-arrow:hover {
    background-color: #333;
    color: #fff;
  }
  .tabs {
  display: flex;
  justify-content: center; /* يوسّط العناصر أفقياً */
  align-items: center;     /* يوسّط العناصر عمودياً */
  gap: 12px;               /* مسافة بين الأزرار */
  flex-wrap: wrap;         /* لكي تنزل بترتيب في الشاشات الصغيرة */
}
</style>
    <header class="top">
        <a class="back-arrow" href="../projet/index.html" class="back-arrow" title="العودة إلى الصفحة الرئيسية">→</a>
        <h1>الأمانة</h1>
        <p>أضاع طالب شيئًا؟ وجد آخر شيئًا؟ سجّلوه هنا ليعود لصاحبه.</p>
    </header>
    <nav class="tabs">
        <?php foreach (['1part.php' => 'قسم المفقودات', 'mawjoud.php' => 'قسم الموجودات',
                        'last.php' => 'المحتوى الموجود والمفقود'] as $url => $label): ?>
            <a class="tab <?= $page === $url ? 'active' : '' ?>" href="<?= $url ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </nav>
    <main>
