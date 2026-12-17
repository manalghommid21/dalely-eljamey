<?php
require 'config.php';
$page = 'last.php';

// الإعلانات غير المنتهية فقط
$stmt = $pdo->prepare('SELECT * FROM amana_items WHERE expires_at > ? ORDER BY created_at DESC, id DESC');
$stmt->execute([date('Y-m-d H:i:s')]);
$items = ['lost' => [], 'found' => []];
foreach ($stmt as $row) {
    $items[$row['type']][] = $row;
}
$days = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];

require 'header.php';
?>
<section class="panel">
    <div class="board">
    <?php foreach (['lost' => 'المفقودات', 'found' => 'الموجودات'] as $type => $title): ?>
        <div class="col <?= $type ?>-col">
            <h2><?= $title ?> <span class="count"><?= count($items[$type]) ?></span></h2>
            <div class="list">
            <?php if (!$items[$type]): ?>
                <p class="empty">لا توجد <?= $title ?> حاليًا.</p>
            <?php endif; ?>
            <?php foreach ($items[$type] as $o): $t = strtotime($o['created_at']); ?>
                <article class="item">
                    <?php if ($o['photo']): ?>
                        <img src="uploads/<?= e($o['photo']) ?>" alt="<?= e($o['item']) ?>">
                    <?php endif; ?>
                    <h3><?= e($o['item']) ?></h3>
                    <p class="meta"><?= $type === 'lost' ? 'فُقد في' : 'وُجد في' ?>: <?= e($o['place']) ?></p>
                    <p><?= e($o['description']) ?></p>
                    <p class="meta">نُشر يوم <?= $days[date('w', $t)] ?> <?= date('Y/m/d', $t) ?>،
                        وينتهي في <?= date('Y/m/d', strtotime($o['expires_at'])) ?></p>
                    <p class="meta">للتواصل: <bdi><?= e($o['contact']) ?></bdi></p>
                    <div class="row">
                        <form class="delete-form" action="delete.php" method="post">
                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                            <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
                            <input type="password" name="pin" required placeholder="الرقم السري">
                            <button class="del">حذف</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
</section>
<?php require 'footer.php'; ?>
