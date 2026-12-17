<?php $lost = $type === 'lost'; ?>
<?php $lost = $type === 'lost'; ?>
<style>
.panel {
  width: 100%;
  max-width: 700px; /* غيّر الرقم حسب العرض المناسب لك */
  margin: 20px auto; /* "auto" على اليمين واليسار يضع الصندوق في المنتصف */
}
</style>
<section class="panel">
    <h2><?= $lost ? 'ضاع مني شيء' : 'وجدت شيئًا' ?></h2>
    <form action="publish.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="type" value="<?= $type ?>">
        <label><?= $lost ? 'اسم الشيء المفقود' : 'اسم الشيء الذي وجدته' ?>
            <input type="text" name="item" required maxlength="60">
        </label>
        <label><?= $lost ? 'مكان الفقدان التقريبي' : 'مكان العثور عليه' ?>
            <input type="text" name="place" required maxlength="60">
        </label>
        <label>وصف الشيء
            <textarea name="desc" rows="3" maxlength="300"></textarea>
        </label>
        <label>صورة الشيء (اختياري، حتى 2 ميغابايت)
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        </label>
        <img id="preview" class="preview" alt="معاينة الصورة" hidden>
        <label>طريقة التواصل معك
            <input type="text" name="contact" required maxlength="60" placeholder="رقم هاتف أو بريد إلكتروني">
        </label>
        <label>رقم سري (لحذف البلاغ عند استرجاع الشيء)
            <input type="password" name="pin" required minlength="4" maxlength="30">
        </label>
        <button type="submit" class="btn <?= $type ?>"><?= $lost ? 'نشر إعلان المفقود' : 'نشر إعلان الموجود' ?></button>
    </form>
</section>
