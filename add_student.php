
<?php
require_once 'includes/config.inc.php';

// تأكد من توجيه المستخدم لهذه الصفحة فقط إذا كان مسجلاً دخوله كمسؤول
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استقبال ومعالجة البيانات المدخلة من نموذج إضافة الطالب
    $first_name = $_POST['first_name'] ?? null;
    $national_id = $_POST['National_id'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $faculty = $_POST['Faculty'] ?? null;
    $year_of_study = $_POST['year_of_study'] ?? null;
    $email = $_POST['email'] ?? null;
    $building_num = $_POST['Buldings_Num'] ?? null;
    $hnpyears = $_POST['HNPYEARS'] ?? null;
    $hostelfood = $_POST['hostelfood'] ?? null;
    $username = $_POST['username'] ?? null;
    $password = $_POST['Pwd'] ?? null;

    // التحقق من أن جميع الحقول مطلوبة
    if (!$first_name || !$national_id || !$gender|| !$phone || !$faculty || !$year_of_study || !$email || !$building_num || !$hnpyears || !$hostelfood || !$username || !$password) {
        $errors[] = "جميع الحقول مطلوبة.";
    } else {
        // التحقق من أن الرقم القومي ليس مكررًا
        $stmt = $conn->prepare("SELECT National_id FROM students WHERE National_id = ?");
        $stmt->bind_param("s", $national_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "الرقم القومي مكرر.";
        } else {
            // التحقق من أن اسم المستخدم ليس مكررًا
            $stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $errors[] = "اسم المستخدم مكرر.";
            } else {
                // التحقق من توافر الغرفة
                $stmt = $conn->prepare("SELECT id, current_students, capacity FROM rooms WHERE building = ? AND current_students < capacity LIMIT 1");
                $stmt->bind_param("s", $building_num);
                $stmt->execute();
                $stmt->bind_result($room_id, $current_students, $capacity);
                $stmt->fetch();
                $stmt->close();

                if (empty($room_id)) {
                    $errors[] = "لا توجد غرف متاحة في المبنى.";
                } else {
                    // إدخال بيانات المستخدم في جدول users
                    $stmt = $conn->prepare("INSERT INTO users (username, National_id, Pwd,status,role) VALUES (?, ?, ?,'approved',?)");
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $role = 'student';
                    $stmt->bind_param("ssss", $username, $national_id, $hashed_password, $role);

                    if ($stmt->execute()) {
                        $user_id = $stmt->insert_id; // الحصول على معرف المستخدم الجديد

                        // إدخال بيانات الطالب في جدول students وربطها بمعرف المستخدم
                        $qr_code_url = 'https://example.com/student_profile.php?username=' . urlencode($username);
                        $stmt = $conn->prepare("INSERT INTO students (username,first_name, National_id, gender,contact_info, Faculty, year_of_study, email, room_id, Buldings_Num, HNPYEARS, hostelfood, qr_code_url, id) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("ssssssssssssi", $username,$first_name, $national_id, $phone,$gender, $faculty, $year_of_study, $email, $room_id, $building_num, $hnpyears, $hostelfood, $qr_code_url, $user_id);

                        if ($stmt->execute()) {
                            // تحديث عدد الطلاب الحاليين في الغرفة
                            $stmt = $conn->prepare("UPDATE rooms SET current_students = current_students + 1 WHERE id = ?");
                            $stmt->bind_param("i", $room_id);
                            $stmt->execute();

                            $success = true;
                        } else {
                            $errors[] = "حدث خطأ أثناء إدخال بيانات الطالب: " . $stmt->error;
                        }
                    } else {
                        $errors[] = "حدث خطأ أثناء إدخال بيانات المستخدم: " . $stmt->error;
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة طالب جديد</title>
    <link rel="stylesheet" href="webs2_home/css/file.css">

   
</head>
<body>
    <svg class="menuBtn" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
      </svg>
    <header>
        <h1>  اضافه طالب جديد</h1>
    </header>
    <aside  class="sidebar">
        <div class="top">
         <div class="logo">
             <img src="webs2_home/imges/Subtract.svg" alt="">
             <h2>المدينه</h2>
         </div>
         <ul>
             <li>
                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                     <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                   </svg>                  
                 <a href="dashboard.php">لوحه التحكم</a>
             </li>
             <li>
                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                     <path strokeLinecap="round" strokeLinejoin="round" d="M8.25 7.5V6.108c0-1.135.845-2.098 1.976-2.192.373-.03.748-.057 1.123-.08M15.75 18H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08M15.75 18.75v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5A3.375 3.375 0 0 0 6.375 7.5H5.25m11.9-3.664A2.251 2.251 0 0 0 15 2.25h-1.5a2.251 2.251 0 0 0-2.15 1.586m5.8 0c.065.21.1.433.1.664v.75h-6V4.5c0-.231.035-.454.1-.664M6.75 7.5H4.875c-.621 0-1.125.504-1.125 1.125v12c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V16.5a9 9 0 0 0-9-9Z" />
                   </svg>  
                 <a href="review_applications.php">عرض الطلبات</a>
             </li>
             <li>
                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                     <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                   </svg>    
                 <a href="view_students.php">عرض بيانات الطلاب</a>
             </li>
             <li>
                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                     <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                   </svg>                  
                 <a href="admin_messages.php">الرسائل المستلمه </a>
             </li>
             <li>
                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                     <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 0 1 .778-.332 48.294 48.294 0 0 0 5.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                   </svg>                  
                 <a href="admin_replay.php">الرد علي الرسائل</a>
             </li>
             <li>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M13.125 12h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125M20.625 12c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5M12 14.625v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 14.625c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 1.5v-1.5m0 0c0-.621.504-1.125 1.125-1.125m0 0h7.5" />
                      </svg>
                      
                    <a href="view-attendance.php">عرض الحضور</a>
                </li>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M13.125 12h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125M20.625 12c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5M12 14.625v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 14.625c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 1.5v-1.5m0 0c0-.621.504-1.125 1.125-1.125m0 0h7.5" />
                      </svg>
                      
                    <a href="view-attendance.php">شيت الحضور </a>
                </li>
         </ul>
        </div>
         <div class="btn">
                 <button class="option" id="login"><a href="includes/logout.inc.php">تسجيل الخروج</a></button>
             </div>

    <?php if ($success): ?>
        <p style="color: green;">تم إضافة الطالب بنجاح!</p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
     </aside>
     <main class="main-content" style="justify-content: flex-start;">
        <p class="error"></p>
    <form class="edit-frm" method="post" action="">
       <div>
        <label>الاسم:</label>
        <input type="text" name="first_name" id="name" required>
       </div>
        
       <div>
        <label>الرقم القومي:</label>
        <input type="text" name="National_id" id="national" required>
       </div>

       <div>
        <label>رقم التواصل:</label>
        <input type="text" name="phone" id="phone" required>
       </div>

        <div>
            <label>الكلية:</label>
        <input type="text" name="Faculty" id="Faculty" required>
        </div>

       <div>
        <label>سنة الدراسة:</label>
        <input type="text" name="year_of_study" id="year" required>
       </div>


     <div>
        <label>البريد الإلكتروني:</label>
        <input type="email" name="email" id="email" required>
     </div>

       <div>
        <label>رقم المبنى:</label>
        <input type="text" name="Buldings_Num" id="building" required>
       </div>

       <div>
        <label> التقديم:</label>
        <input type="text" name="HNPYEARS" id="HNPYEARS" required>
       </div>
        
       <div>
        <label>الطعام:</label>
        <input type="text" name="hostelfood" id="hostelfood" required>
       </div>

       <div>
        <label>اسم المستخدم:</label>
        <input type="text" name="username" id="username" required>
       </div>

        <div>
            <label>كلمة المرور:</label>
        <input type="password" name="Pwd" id="pwd" required>
        </div>

        <div>
            <button class="cnfrm send">اضافه الطالب</button>
            <!-- <input type="submit" value="إضافة الطالب"> -->
        </div>
    </form>
      </main>
      <!-- <script src="webs2_home/js/frmVldition.js"></script>
      <script src="webs2_home/js/menu.js"></script> -->
</body>
</html>
