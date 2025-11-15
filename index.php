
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
          <h1>تسجيل الدخول</h1>
       
          <form action="includes/login.inc.php" method="POST">
            <input
              class="input"
              type="text"
              placeholder="الرقم القومى"
              name="National_id"
              required="required"
            />
         
            <input
              class="input"
              type="password"
              placeholder="كلمه المرور"
              name="Pwd"
              required="required"
            />
              <div class="box">
                <a class="ref" href="reset-pass.php">نسيت كلمه المرور ؟</a>
                <p class="check"><input type="checkbox" name="remember_me" /> تذكرني</p>
              </div>

              <button id="submitBtn" type="submit" name="Signin">تسجيل الدخول</button>
              <p class="log">
                تسجيل دخول <a href="login-Employee.php"> الموظفين </a>
              </p>
          
              <?php
                  if (isset($_SESSION['error_message'])) {
                      echo "<script type='text/javascript'>
                              alert('" . $_SESSION['error_message'] . "');
                            </script>";
                      unset($_SESSION['error_message']);
                  }
                 ?>

          </form>
        </div>
        <p class="copyright-agileinfo">
        &copy;   جميع الحقوق محفوظة لمركز تقنية الاتصالات والمعلومات <a>جامعه الزقازيق</a>   
        </p>
      </div>
    </div>
  </body>
</html>