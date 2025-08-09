<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/login.css">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

</head>
<body>
   

        <div class="container">
            <form method="post" action="connecte.php">
                <div class="head">
                    <span> إنشاء حساب</span>
                    <p>قم بإنشاء حساب مجاني باستخدام بريدك الإلكتروني.</p>
                </div>
                <div class="inputs">
                    <input type="text" placeholder="الاسم الكامل" name="fullname">
                    <input type="email" placeholder="البريد الإلكتروني" name="email">
                    <input type="password" placeholder="كلمة المرور" name="password">
                </div>
                <button type="submit">تسجيل الدخول </button>
            </form>
            <div class="form-footer">
                <p>هل لديك حساب؟<a href="#">تسجيل الدخول    </a></p> 
            </div>
    
        </div>

    
</body>
</html>