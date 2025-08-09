<?php
session_start();
include 'connection.php'; // تأكد أن هذا الملف فيه اتصال mysqli (وليس PDO)

// فحص أن جميع الحقول معمرة
if (!empty($_POST['fullname']) && !empty($_POST['email']) && !empty($_POST['password'])) {
    
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $_SESSION['fullname'] = $fullname;
    $_SESSION['email'] = $email;

    // إنشاء استعلام الإدخال
    $sql = "INSERT INTO students (nom, email, passworde) VALUES ('$fullname', '$email', '$password')";

    if ($conx->query($sql) === TRUE) {
        echo "✅ تم التسجيل بنجاح";
        header("Location: home.php"); // إعادة التوجيه إلى الصفحة الرئيسية بعد التسجيل
    } else {
        echo "❌ خطأ: " . $conx->error;
    }

} else {
    echo "⚠️ جميع الحقول مطلوبة!";
}
?>

