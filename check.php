<?php
// تأكد أن الصفحة تم استدعاؤها بطريقة POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // التحقق من وجود القيم
    if (isset($_POST["session"]) && isset($_POST["name"])) {

        $session = trim($_POST["session"]);
        $name = trim($_POST["name"]);

        // اسم الملف
        $filename = "attendance.txt";

        // فتح الملف أو إنشاؤه إذا لم يكن موجودًا
        $file = fopen($filename, "a") or die("❌ لا يمكن فتح أو إنشاء الملف. تحقق من أذونات المجلد.");

        // كتابة البيانات مع التاريخ والوقت
        $entry = "الجلسة: $session - الاسم: $name - الوقت: " . date("Y-m-d H:i:s") . "\n";
        fwrite($file, $entry);
        fclose($file);

        echo "✅ تم تسجيل حضورك بنجاح!";
    } else {
        echo "❌ البيانات غير موجودة!";
    }

} else {
    echo "❌ طريقة الدخول غير صحيحة، استخدم الفورم.";
}
?>
