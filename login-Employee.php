
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Main Template Css File -->
    <link rel="stylesheet" href="webs_home/css/signin.css" />
 
   
    <!-- Render All Elements Normally -->
  
    <title>تسجيل دخول</title>
</head>
  <body>
    <div class="page">
      <div class="image">
        <div class="info">
          <h1>مرحبا بكم </h1>
          <p>سكن جامعه الزقازيق</p>
    
        </div>
      </div>

      <div class="form">
        <div class="box">
          <a class="link" href="studentApplications.php">
            تقديم الطلاب للمدينه الجامعيه</a
          >
        </div>
        <div class="content">
            <h1> تسجيل دخول الموظفين</h1>

          <?php
            require_once  'includes/errors.php';
         ?>
          <form action="includes/login-hm.inc.php" method="POST">
            <input  
            class="input"
            type="text"
            placeholder=" اسم المستخدم" 
            name="username"
            required="required"
            />

            <input 
            class="input" 
            type="password" 
            placeholder=" كلمه المرور"
            name="Pwd"
            required="required"
            />

            <div class="box">
                <a class="ref" href="#rest-pass.php">نسيت كلمه المرور ؟</a>
                <p class="check"><input type="checkbox" /> تذكرني</p>
            </div>
            <button  type="submit" name="Signin" >تسجيل الدخول</button>
            <p class="log">تسجيل دخول <a href="index.php"> كطالب</a></p>
        
          </form>
        </div>
        <p class="copyright-agileinfo">
        &copy;   جميع الحقوق محفوظة لمركز تقنية الاتصالات والمعلومات <a>جامعه الزقازيق</a>   
        </p>
      </div>
    </div>
    <!-- <script src="webs_home/js/signUp.js"></script> -->

  </body>
</html>

