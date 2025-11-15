<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرسائل المرسلة من الإدمن</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="webs_home/css/style.css">
    <link rel="stylesheet" href="webs_home/css/normalize.css" />
    <!-- Font Awesome Library -->
    <link rel="stylesheet" href="webs_home/css/all.min.css" />
   
</head>
<body>

<header>
      <div class="container">
        <div class="logo">
          <img src="webs_home/imges/student.png" />
          <h1>المدينه</h1>
        </div>
        <nav>
          <i class="fas fa-bars toggle-menu"></i>
          <ul>
            <li><a href="home.php">الصفحه الرئيسيه</a></li>
            <li><a href="contact.php">التواصل</a></li>
            <li><a href="recabsence.php">تسجيل الحضور</a></li>
            <li><a href="profile.php">الصفحه الشخصيه</a></li>
          </ul>
          <div class="btn">
            <button onclick="window.location.href='includes/logout.inc.php'">
              تسجيل الخروج
            </button>
          </div>
        </nav>
      </div>
    </header>

<main>
    <div class="landing">
      <div class="container">
        <h2 style='text-align: right;'>الرسائل المرسلة من الإدمن</h2>
        <div
            class="table"
            style="
              margin: auto;
              width: fit-content;">            
              <table >
                <thead>
                    <tr>
                        <th>رقم الرسالة</th>
                        <th>المرسل</th>
                        <th>المستلم</th>
                        <th>الموضوع</th>
                        <th>الرسالة</th>
                        <th>تاريخ الإرسال</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require 'includes/config.inc.php';

                    // استعلام لاسترجاع جميع الرسائل المرسلة من الإدمن
                    $sql = "SELECT * FROM message WHERE receiver_id = 'admin'";
                    $result = mysqli_query($conn, $sql);

                    // التحقق من وجود بيانات
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) { 
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['msg_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['receiver_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['subject_h']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['reply']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['reply_date']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'><p style='color: black; text-align: center;'>لا توجد رسائل مرسلة من الإدمن حتى الآن.</p></td></tr>";
                    }

                    mysqli_close($conn);
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>



<!-- JavaScript and additional scripts here if needed -->

</body>
</html>
