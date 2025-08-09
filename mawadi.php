<?php  session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/mawadi.css">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/@phosphor-icons/web"></script>

</head>
<body style="direction:rtl;">
    
<div class="container">
 

    <nav class="nav_bar" id="navaction" >
    <h1 class="title_site">Mora<span>ja3</span>ti</h1>


        <div class="actions">
   <!-- From Uiverse.io by barisdogansutcu --> 
<button id="addmada">اضافة مادة</button>



        </div>
    </nav>
  <div class="content" id="content">
    <div class="navbar">
      <?php  include 'navbar.php'?>
      
    </div>
    <div class="content-text" >
     
    <h1>مرحبا <span id="nomuser"><?php echo $_SESSION["fullname"]?></span></h1>
     <p>يمكنك الان تنظيم كل موادك أو وحداتك  او غير دالك بشكل سلس ومنظم </p>
      <p>استمتع بتجربة تعليمية مميزة!</p>
    </div>
  <div class="cards">
  <!-- From Uiverse.io by dylanharriscameron --> 
<!-- <div class="carde">
  <h1>base donne</h1>
   <div class="info">
    <div class="in tamarin">
      <h4>الواجبات</h4>
      <label for="">00</label></div>
    <div class="in hadf">
      <h4>الاهداف</h4>

      <label for="">00</label></div>
   </div>
  
</div> -->

  </div>
</div>
<div class="fromadd">
  <!-- From Uiverse.io by gharsh11032000 --> 
<div class="form-container">
     <!-- From Uiverse.io by vinodjangid07 --> 
<form action="" class="form_main">
    <p class="heading">أضف اول اهدافك </p>
    <div class="inputContainer">
      
    <input type="text" class="inputField" id="namemada" placeholder="الاسم" required>
    </div>
    
<div class="inputContainer">
   <div id="colorOptions">
  <label><input type="radio" name="color" value="#4F46E5" checked ><span class="color-circle" style="background:#4F46E5;"></span></label>
  <label><input type="radio" name="color" value="#10B981"><span class="color-circle" style="background:#10B981;"></span></label>
  <label><input type="radio" name="color" value="#F59E0B" ><span class="color-circle" style="background:#F59E0B;"></span></label>
  <label><input type="radio" name="color" value="#EF4444"><span class="color-circle" style="background:#EF4444;"></span></label>
</div>
    <!-- <input type="color" class="inputField" id="password" placeholder="Password"> -->
</div>
              
           
<button id="button">اضافة</button>
   
</form>

</div>
</div>
</body>
<script src="js/jquery-3.7.1.js"></script>
<script src="js/mawadi.js"></script>
</html>