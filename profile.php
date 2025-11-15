<?php
require_once 'includes/config.inc.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$national_id = $_SESSION['National_id'];

$sql = "SELECT id, first_name, National_id, contact_info, year_of_study, Faculty, room_id, Buldings_Num, qr_code_url, profile_picture FROM students WHERE National_id = '$national_id'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id = $row['id'];

    $first_name = $row['first_name'];
    $national_id = $row['National_id'];
    $contact_info = $row['contact_info'];
    $year_of_study = $row['year_of_study'];
    $faculty = $row['Faculty'];
    $room_number = $row['room_id'];
    $building = $row['Buldings_Num'];
    $qr_code_url = $row['qr_code_url'];
    $profile_picture = $row['profile_picture'];
} else {
    echo "لا توجد بيانات للعرض.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // التحقق من أن الملف هو صورة
    $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        echo "الملف ليس صورة.";
        $uploadOk = 0;
    }

    // التحقق من حجم الملف
    if ($_FILES["profile_picture"]["size"] > 500000) {
        echo "عذراً، حجم الملف كبير جداً.";
        $uploadOk = 0;
    }

    // السماح بأنواع ملفات محددة فقط
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "عذراً، فقط ملفات JPG, JPEG, PNG & GIF مسموح بها.";
        $uploadOk = 0;
    }

    // التحقق من uploadOk=0 في حال وجود خطأ
    if ($uploadOk == 0) {
        echo "عذراً، لم يتم تحميل الملف.";
    // إذا كان كل شيء على ما يرام، حاول رفع الملف
    } else {
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            // تحديث مسار الصورة في قاعدة البيانات
            $update_sql = "UPDATE students SET profile_picture='$target_file' WHERE id='$id'";
            if ($conn->query($update_sql) === TRUE) {
                // echo "تم رفع الملف بنجاح.";
                $profile_picture = $target_file; // تحديث مسار الصورة المعروضة
            } else {
                echo "خطأ في تحديث مسار الملف في قاعدة البيانات.";
            }
        } else {
            echo "عذراً، حدث خطأ أثناء رفع الملف.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الحساب</title>
    <link rel="stylesheet" href="webs_home/css/index.css">
</head>
<body>
    <header>
    <div class="container">
        <div class="logo">
            <img src="webs_home/imges/student.png" alt="">
            <h1>المدينه</h1>
        </div>
        <nav>
            <div>
                <ul>
                    <li><a href="home.php">الصفحه الرئيسيه</a></li>
                    <li><a href="contact.php">التواصل</a></li>
                    <li><a href="received_messages.php">الرسائل المستلمه</a></li>
                    <li><a href="profile.php"> الصفحه الشخصيه</a></li>
                    <li class="nav-item"><a class="nav-link" href="recabsence.php">تسجيل الحضور</a></li>
                </ul>
            </div>
            <div class="btn">
                <button class="option" id="login"><a href="includes/logout.inc.php">تسجيل الخروج</a></button>
            </div>
        </nav>
    </div>
    </header>
    <main>
    <div class="userInformation">
        <div id="userInfo"> 
            <img src="<?php echo htmlspecialchars($profile_picture); ?>" alt="user picture" width="100%" height="100%" id="profilePicture">
        </div>
        <form action="profile.php" method="post" enctype="multipart/form-data" id="uploadForm" style="display: none;">
            <input type="file" name="profile_picture" id="profileInput">
            <button type="submit">تحديث الصورة</button>
        </form>
        <div class="personalInfo">
            <div>
                <p>الرقم القومي:</p>
                <p><?php echo htmlspecialchars($national_id); ?></p>
            </div>
            <div>
                <p>الاسم:</p>
                <p><?php echo htmlspecialchars($first_name); ?></p>
            </div>
            <div>
                <p>المبنى:</p>
                <span><?php echo htmlspecialchars($building); ?></span>
            </div>
            <div>
                <p>رقم الغرفة:</p>
                <p><?php echo htmlspecialchars($room_number); ?></p>
            </div>
            <div>
                <p>السنة الدراسية:</p>
                <p><?php echo htmlspecialchars($year_of_study); ?></p>
            </div>
            <div>
                <p>الكلية:</p>
                <p><?php echo htmlspecialchars($faculty); ?></p>
            </div>
            <div>
                <p>رقم التواصل:</p>
                <p><?php echo htmlspecialchars($contact_info); ?></p>
            </div>
        </div>
    </div>
    </main>
    <footer>
        <div class="logo">
            <img src="webs_home/imges/student.png" alt="">
            <h1>المدينه</h1>
        </div>
    </footer>
    <script>
        document.getElementById('profilePicture').addEventListener('click', function() {
            document.getElementById('profileInput').click();
        });

        document.getElementById('profileInput').addEventListener('change', function() {
            document.getElementById('uploadForm').submit();
        });
    </script>
</body>
</html>
