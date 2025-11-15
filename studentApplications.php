<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Render All Elements Normally -->
    <link rel="stylesheet" href="webs_home/css/normalize.css" />
    <!-- Font Awesome Library -->
    <link rel="stylesheet" href="webs_home/css/all.min.css" />
    <!-- Main Template Css File -->
     <link rel="stylesheet" href="webs_home/css/index.css" /> 
    <title>تقديم</title>
  </head>
  <body>
    <!-- Start Header -->
    <header>
      <div class="container">
        <div class="logo">
          <img src="webs_home/imges/student.png" />
          <h1>المدينه</h1>
        </div>
        <nav>
          <i class="fas fa-bars toggle-menu"></i>
          <ul>
            <li>
              <a class="active" href="studentApplications.php"
                >الصفحه الرئيسيه</a
              >
            </li>
          </ul>
          <div class="btn">
            <button onclick="window.location.href='index.php'">
              تسجيل الدخول
            </button>
          </div>
        </nav>
      </div>
    </header>
    <!-- Start Landing -->
    <div class="landing">
      <div class="container">
      <img src="webs_home/imges/single_room_with_ensuite1.jpg" alt="main picture" id="mainPic">

        <div class="info">
          <h2>مرحبا بكم فى المدينه الجامعيه بالزقازيق</h2>  
          <p>لتقديم طلب وحجز غرفه فى المدينه الجامعيه</p>
          <button onclick="window.location.href='showForm&formType.php'">
            احجز الان
          </button>
        </div>
      </div>
    </div>
    <!-- End Landing -->
    <!-- Start Services -->
    <div class="services">
      <h2>نتمنى لكم الافضل فى كل شئ</h2>
      <div class="container">
        <div class="options">
          <div
            class="option"
            onclick="window.location.href='showGuidelines.php'"
          >
            <h2>ارشادات التقدم</h2>
            <p>هنا يوجد معلومات عن كيفيه تقديم الطلب و طريقه دفع الطالب</p>
            <img src="webs_home/imges/logout.png" alt="" />
          </div>
          <div class="option" onclick="window.location.href='query.php'">
            <h2>الاستعلام عن القبول</h2>
            <p>يجب عليك ادخال الرقم القومى لمعرفه الاجابه</p>
            <img src="webs_home/imges/magnifying-glass.png"  alt="" />
          </div>
          <div class="option" onclick="window.location.href='index.php'">
            <h2>تسجيل دخول الطالب</h2>
            <p>يجب ادخال الرقم القومى و كلمه المرور</p>
            <img src="webs_home/imges/download (1).png" alt="" />
          </div>
          <div class="option" onclick="window.location.href='showSchedule.php'">
            <h2> مواعيدالتقديم </h2>
            <p>مواعيدالتقديم للمدينه الجامعه بالزقازيق</p>
            <img src="webs_home/imges/logout.png" alt="" />
          </div>
        </div>
      </div>
    </div>
    <!-- End Services -->
    <div class="portfolio">
      <div class="container">
        <div class="image">
          <img src="webs_home/imges/Rectangle 90.jpg" />
        </div>
        <div class="info">
                <div class="register">
                    <div>
                        <h2>يوجد افضل الغرف و السراير و راحه فى التعامل</h2>
                        <button onclick="window.location.href='showForm&formType.php'">احجز الان</button>
                    </div>
        </div>
      </div>
    </div>

  </body>
</html>
