<?php  session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/page1.css">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/@phosphor-icons/web"></script>

</head>
<body style="direction:rtl;">
    
<div class="container">
 

    <nav class="nav_bar">
    <h1 class="title_site">Mora<span>ja3</span>ti</h1>


        <ul>
          <li><a href="home.php"> 
           <i class="ph ph-house"></i> الصفحة الرئيسية</a></li>
         <li><a href="mawadi.php"><i class="ph ph-books"></i> موادي</a></li>
         <li><a href="#"><i class="ph ph-timer"></i> مواعيدي</a></li>
         <li><a href="#"><i class="ph ph-gear"></i> الإعدادات</a></li>
         <li><a href="#"><i class="ph ph-sign-out"></i> تسجيل الخروج</a></li>
        </ul>
    </nav>
  <div class="content">
    <div class="navbar">
      <?php  include 'navbar.php'?>
      
    </div>
    <div class="content-text">
     
    <h1>مرحبا <span id="nomuser"><?php echo $_SESSION["fullname"]?></span></h1>
     <p>مرحبًا بك في منصتنك الدراسية! هنا يمكنك تنظيم دراستك ومهامك  بكل سهولة.</p>
      <p>استمتع بتجربة تعليمية مميزة!</p>
    </div>
  <div class="cards">
    <div class="card">
        <h2><i class="ph ph-books"></i> موادي</h2>
        <p>إدارة المواد الدراسية الخاصة بك.</p>
      <a class="cta">
  <span>ابدأ</span>
  <svg width="15px" height="10px" viewBox="0 0 13 10">
    <path d="M1,5 L11,5"></path>
    <polyline points="8 1 12 5 8 9"></polyline>
  </svg>
</a>
    </div>
    <div class="card">
        <h2><i class="ph ph-timer"></i> مواعيدي</h2>
        <p>تنظيم مواعيدك الدراسية والمهمة.</p>
       
<a class="cta">
  <span>ابدأ</span>
  <svg width="15px" height="10px" viewBox="0 0 13 10">
    <path d="M1,5 L11,5"></path>
    <polyline points="8 1 12 5 8 9"></polyline>
  </svg>
</a>

    </div>
    <div class="card">
        <h2><i class="ph ph-gear"></i> الإعدادات</h2>
        <p>تخصيص إعدادات حسابك.</p>
        <a class="cta">
  <span>ابدأ</span>
  <svg width="15px" height="10px" viewBox="0 0 13 10">
    <path d="M1,5 L11,5"></path>
    <polyline points="8 1 12 5 8 9"></polyline>
  </svg>
</a>
    </div>
  </div>
  </div>
</div>
</body>
</html>