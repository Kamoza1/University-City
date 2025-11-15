<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.inc.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $building_num = $_POST['Buldings_Num'];
    $room_num = $_POST['room_num'];
    $absence_date = $_POST['absenceDate'];
    $cause_of_absence = $_POST['cause_of_absence'];
    $national_id = $_SESSION['National_id']; // تأكد من أن هذه القيمة معينة بشكل صحيح في الجلسة

    // التحقق من وجود الطالب في جدول users بال national_id
    $check_student_sql = "SELECT * FROM users WHERE National_id = ?";
    $stmt_check_student = $conn->prepare($check_student_sql);
    $stmt_check_student->bind_param("s", $national_id);
    $stmt_check_student->execute();
    $result_check_student = $stmt_check_student->get_result();

    if ($result_check_student->num_rows > 0) {
        // التحقق من عدم وجود غياب مسجل للطالب في نفس اليوم
        $check_absence_sql = "SELECT * FROM attendance WHERE national_id = ? AND absence_date = ?";
        $stmt_check_absence = $conn->prepare($check_absence_sql);
        $stmt_check_absence->bind_param("ss", $national_id, $absence_date);
        $stmt_check_absence->execute();
        $result_check_absence = $stmt_check_absence->get_result();

        if ($result_check_absence->num_rows > 0) {
            $message = "لقد سجلت غيابك مسبقًا في هذا التاريخ.";
        } else {
            // إذا لم يكن هناك غياب مسجل في نفس اليوم، قم بإدخال بيانات الغياب
            $insert_absence_sql = "INSERT INTO attendance (first_name, building_num, room_num, absence_date, cause_of_absence, national_id)
                                   VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_insert_absence = $conn->prepare($insert_absence_sql);
            $stmt_insert_absence->bind_param("ssssss", $first_name, $building_num, $room_num, $absence_date, $cause_of_absence, $national_id);

            if ($stmt_insert_absence->execute()) {
                $message = "تم تسجيل الغياب بنجاح.";
            } else {
                $message = "حدث خطأ أثناء تسجيل الغياب: " . $stmt_insert_absence->error;
            }

            $stmt_insert_absence->close();
        }

        $stmt_check_absence->close();
    } else {
        $message = "الطالب غير مسجل في قاعدة البيانات.";
    }

    $stmt_check_student->close();
    $conn->close();

    // عرض رسالة النتيجة
    echo "<script>alert('$message'); window.location.href = '../recabsence.php';</script>";
}
?>
<?php
require_once 'includes/config.inc.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $building_num = $_POST['Buldings_Num'];
    $room_num = $_POST['room_num'];
    $attendence_date = $_POST['attendence_date'];
    $cause_of_absence = $_POST['cause_of_absence'];
    $national_id = $_POST['National_id'];

    // تحقق من وجود الطالب في قاعدة البيانات باستخدام national_id
    $check_student_sql = "SELECT * FROM students WHERE National_id = ?";
    $stmt_check_student = $conn->prepare($check_student_sql);
    $stmt_check_student->bind_param("s", $national_id);
    $stmt_check_student->execute();
    $result_check_student = $stmt_check_student->get_result();

    if ($result_check_student->num_rows > 0) {
        // تحقق من عدم وجود سجل حضور لنفس اليوم
        $check_absence_sql = "SELECT * FROM attendance WHERE national_id = ? AND attendence_date = ?";
        $stmt_check_absence = $conn->prepare($check_absence_sql);
        $stmt_check_absence->bind_param("ss", $national_id, $attendence_date);
        $stmt_check_absence->execute();
        $result_check_absence = $stmt_check_absence->get_result();

        if ($result_check_absence->num_rows > 0) {
            $message = "لقد سجلت حضورك مسبقًا في هذا التاريخ.";
        } else {
            // إدخال سجل الحضور الجديد إذا لم يوجد تكرار
            $insert_absence_sql = "INSERT INTO attendance (first_name, building_num, room_num, attendence_date, cause_of_absence, national_id)
                                   VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_insert_absence = $conn->prepare($insert_absence_sql);
            $stmt_insert_absence->bind_param("ssssss", $first_name, $building_num, $room_num, $attendence_date, $cause_of_absence, $national_id);

            if ($stmt_insert_absence->execute()) {
                $message = "تم تسجيل الحضور بنجاح.";
            } else {
                $message = "حدث خطأ أثناء تسجيل الحضور: " . $stmt_insert_absence->error;
            }

            $stmt_insert_absence->close();
        }

        $stmt_check_absence->close();
    } else {
        $message = "الطالب غير مسجل في قاعدة البيانات.";
    }

    $stmt_check_student->close();
    $conn->close();

    // عرض رسالة النتيجة
    echo "<script>alert('$message'); window.location.href = 'recabsence.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الحضور</title>
    <link rel="stylesheet" href="webs_home/css/index.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="webs_home/images/Subtract.svg" alt="">
                <h1><a href="home.php">المدينة</a></h1>
            </div>
            <nav>
                <ul>
                    <li><a href="home.php">الصفحه الرئيسيه</a></li>
                    <li><a href="contact.php">اتصل بنا</a></li>
                    <li><a href="received_messages.php"> الرسائل المستلمه</a></li>
                    <li><a href="profile.php">الصفحه الشخصيه</a></li>
                    <li><a href="recabsence.php">تسجيل الحضور</a></li>
                </ul>
                <div class="btn">
                    <button class="option" id="login"><li><a href="includes/logout.inc.php">تسجيل الخروج</a></li></button>
                </div>
            </nav>
        </div>
    </header>
    <main>
        <h1 class="diffrentHead">تسجيل الحضور</h1>
        <form id="absenceForm" class="absenceform" action="" method="POST">
            <div><input type="text" name="first_name" placeholder="الاسم" required></div>
            <div><input type="text" name="National_id" placeholder="الرقم القومي" required></div>
            <div><input type="text" name="Buldings_Num" placeholder="اسم المبنى" required></div>
            <div><input type="text" name="room_num" placeholder="رقم الغرفة" required></div>
            <div><input type="date" id="data" name="attendence_date" placeholder="تاريخ الحضور" required></div>
            <div><input type="text" name="cause_of_absence" placeholder="سبب الغياب في حال الغياب" style="margin-bottom: 12px;"></div>
            <button type="submit" name="submit" value="submit">إرسال</button>
        </form>
    </main>
    <!-- <script src="webs_home/js/new.js"></script> -->
     <script src="webs_home/js/navigat.js"></script> 
</body>
</html>
