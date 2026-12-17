// معاينة الصورة قبل النشر
const photo = document.querySelector('input[name="photo"]');
if (photo) photo.addEventListener("change", () => {
    const preview = document.getElementById("preview");
    const file = photo.files[0];
    preview.hidden = !file;
    if (file) preview.src = URL.createObjectURL(file);
});

// تأكيد قبل الحذف
document.querySelectorAll(".delete-form").forEach(form =>
    form.addEventListener("submit", e => {
        if (!confirm("هل تريد حذف هذا الإعلان؟")) e.preventDefault();
    }));

// إخفاء رسالة التنبيه
const toast = document.getElementById("toast");
if (toast) setTimeout(() => toast.classList.remove("show"), 2500);
