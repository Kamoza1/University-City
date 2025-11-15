<?php
session_start(); // بدء الجلسة
require_once 'includes/config.inc.php';

if (!isset($_SESSION['National_id'])) {
    echo "<script>alert('الرجاء تسجيل الدخول أولاً.'); window.location.href = 'index.php';</script>";
    exit();
}

$logged_in_national_id = $_SESSION['National_id'];

// تعريف المتغيرات الفارغة
$first_name = $building_num = $room_num = $attendence_date = "";

// تحميل معلومات الطالب من قاعدة البيانات بناءً على National_id المسجل في الجلسة
$check_student_sql = "SELECT * FROM students WHERE National_id = ?";
$stmt_check_student = $conn->prepare($check_student_sql);
$stmt_check_student->bind_param("s", $logged_in_national_id);
$stmt_check_student->execute();
$result_check_student = $stmt_check_student->get_result();

if ($result_check_student->num_rows > 0) {
    $student = $result_check_student->fetch_assoc();
    $first_name = $student['first_name'];
    $building_num = $student['Buldings_Num'];
    $room_num = $student['room_id'];
} else {
    echo "<script>alert('الطالب غير مسجل في قاعدة البيانات.'); window.location.href = 'index.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $attendence_date = $_POST['attendence_date'];
    $national_id = $_POST['National_id'];

    // التحقق من أن التاريخ هو تاريخ اليوم فقط
    $today_date = date('Y-m-d');
    if ($attendence_date !== $today_date) {
        echo "<script>alert('يمكنك تسجيل الحضور فقط بتاريخ اليوم.'); window.location.href = 'recabsence.php';</script>";
        exit();
    }

    // التحقق من أن الطالب المسجل هو نفس صاحب الجلسة
    if ($national_id !== $logged_in_national_id) {
        echo "<script>alert('الرجاء استخدام الحساب الخاص بك لتسجيل الحضور.'); window.location.href = 'recabsence.php';</script>";
        exit();
    }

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
        $insert_absence_sql = "INSERT INTO attendance (first_name, building_num, room_num, attendence_date, national_id)
                               VALUES (?, ?, ?, ?, ?)";
        $stmt_insert_absence = $conn->prepare($insert_absence_sql);
        $stmt_insert_absence->bind_param("sssss", $first_name, $building_num, $room_num, $attendence_date ,$national_id);

        if ($stmt_insert_absence->execute()) {
            $message = "تم تسجيل الحضور بنجاح.";
        } else {
            $message = "حدث خطأ أثناء تسجيل الحضور: " . $stmt_insert_absence->error;
        }

        $stmt_insert_absence->close();
    }

    $stmt_check_absence->close();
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
            <div><input type="text" name="first_name" placeholder="الاسم" value="<?php echo htmlspecialchars($first_name); ?>" readonly></div>
            <div><input type="text" name="Buldings_Num" placeholder="اسم المبنى" value="<?php echo htmlspecialchars($building_num); ?>" readonly></div>
            <div><input type="text" name="room_num" placeholder="رقم الغرفة" value="<?php echo htmlspecialchars($room_num); ?>" readonly></div>
            <div><input type="date" id="data" name="attendence_date" placeholder="تاريخ الحضور" value="<?php echo htmlspecialchars($attendence_date); ?>" ></div>
            <div><input type="hidden" name="National_id"   value="<?php echo htmlspecialchars($logged_in_national_id); ?>"></div>
            <button type="submit" name="submit" value="submit" style="margin-top: 12px;">إرسال</button>
        </form>
    </main>
    <script src="webs_home/js/navigat.js"></script> 
</body>
</html>
