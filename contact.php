<?php
require_once 'includes/config.inc.php';

// تحقق من وجود الجلسة وبدء الجلسة إذا لم تكن قد بدأت


// تحقق من أن المستخدم مسجل دخولًا

// جلب البيانات من جدول الطلاب باستخدام الرقم القومي
$national_id = $_SESSION['National_id'];
$sql = "SELECT Buldings_Num, first_name, room_id FROM students WHERE National_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $national_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $student = $result->fetch_assoc();
} else {
    echo '<script>alert("لم يتم العثور على بيانات الطالب!"); window.location.href = "home.php";</script>';
    exit();
}

// التحقق من إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // استخراج البيانات من النموذج
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message_content = mysqli_real_escape_string($conn, $_POST['message']);
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);

    // استعداد الاستعلام لإدخال البيانات إلى قاعدة البيانات
    $stmt = $conn->prepare("INSERT INTO message (National_id, receiver_id, subject_h, message, msg_date, msg_time, username, name) VALUES (?, 'admin', ?, ?, CURDATE(), CURTIME(), ?, ?)");
    $stmt->bind_param("sssss", $national_id, $subject, $message_content, $username, $student['first_name']);
    
    // تنفيذ الاستعلام
    if ($stmt->execute()) {
        echo '<script>alert("تم إرسال الرسالة بنجاح!");</script>';
    } else {
        echo '<script>alert("حدث خطأ أثناء إرسال الرسالة. الرجاء المحاولة مرة أخرى.");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا</title>
    <link rel="stylesheet" href="webs_home/css/index.css">
    <link rel="stylesheet" href="webs_home/css/contactPage.css">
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
                    <li><a href="profile.php">الصفحه الشخصيه</a></li>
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
    <h1 class="diffrentHead">تواصل معنا</h1>
    <div class="contact">
        <div class="information">
            <div>
                <img src="webs_home/imges/email (1).png" alt="">
                <p>example@example.com</p>
            </div>
            <div>
                <img src="webs_home/imges/phone-book.png" alt="">
                <p>+20 01222234586</p>
            </div>
            <div>
                <img src="webs_home/imges/placeholder (2).png" alt="">
                <p>local address, Egypt, Sharqia</p>
            </div>
        </div>
        <form method="post" action="">
            <p class="error"></p>
            <div>
                <input type="text" name="Buildings_name" placeholder="اسم المبني" value="<?php echo htmlspecialchars($student['Buldings_Num']); ?>" required readonly>
            </div>
            <div>
                <input type="text" name="name" placeholder="اسم الطالب" value="<?php echo htmlspecialchars($student['first_name']); ?>" required readonly>
            </div>
            <div>
                <input type="text" name="receiver_id" placeholder="الرقم القومي الخاص بك" value="<?php echo htmlspecialchars($national_id); ?>" required readonly>
            </div>
            <div>
                <input type="text" name="room_number" placeholder="رقم الغرفة" value="<?php echo htmlspecialchars($student['room_id']); ?>" required readonly>
            </div>
            <div>
                <input type="text" name="subject" placeholder="الموضوع" required>
            </div>
            <div>
                <textarea name="message" placeholder="المحتوى...." required></textarea>
            </div>
            <button type="submit" name="submit" id="send">ارسال</button>
        </form>
    </div>
</main>
<footer>
    <div class="logo">
        <img src="webs_home/imges/student.png" alt="">
        <h1>المدينه</h1>
    </div>
</footer>
<script src="webs_home/js/navigat.js"></script>
</body>
</html>
