<?php
require_once '../includes/config.inc.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$errors = [];
$success = false;

// Fetch National_id based on logged-in admin's session
$receiver_id = ""; // Initialize receiver_id variable

// Adjust the SQL query to fetch National_id from your admins table based on username
$stmt = $conn->prepare("SELECT National_id FROM message WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $receiver_id = $row['National_id'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_id = $_SESSION['username'];
    $subject = $_POST['subject'] ?? null;
    $message = $_POST['message'] ?? null;
    $msg_date = date('Y-m-d');
    $msg_time = date('H:i:s');

    if (!$receiver_id || !$subject || !$message) {
        $errors[] = "جميع الحقول مطلوبة.";
    } else {
        $stmt = $conn->prepare("INSERT INTO message (sender_id, National_id, subject_h, message, msg_date, msg_time) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $sender_id, $receiver_id, $subject, $message, $msg_date, $msg_time);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = "حدث خطأ أثناء إرسال الرسالة: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إرسال رسالة</title>
    <style>
        /* Add your CSS styles as needed */
    </style>
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h1>المدينة</h1>
        <ul>
            <li><a href="#">لوحه التحكم</a></li>
            <li><a href="#send_message.php">إرسال رسالة</a></li>
            <li><a href="view_received_messages.php">عرض الرسائل الواردة</a></li>
            <li><a href="includes/logout.inc.php">تسجيل الخروج </a></li>
        </ul>
    </div>
    <div class="main-content">
        <h2>إرسال رسالة جديدة</h2>

        <?php if ($success): ?>
            <p style="color: green;">تم إرسال الرسالة بنجاح!</p>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <ul style="color: red;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="">
            <label>اسم المستلم (Receiver ID):</label><br>
            <input type="text" name="National_id" value="<?php echo htmlspecialchars($receiver_id); ?>" required readonly><br><br>

            <label>الموضوع:</label><br>
            <input type="text" name="subject" required><br><br>

            <label>الرسالة:</label><br>
            <textarea name="message" rows="5" required></textarea><br><br>

            <input type="submit" value="إرسال">
        </form>
    </div>
</div>
</body>
</html>

<?php
$conn->close();
?>
////////////////////////////////////////////////
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// تضمين ملف التكوين والاتصال بقاعدة البيانات
require "../includes/config.inc.php";
require "admin.db.php";


// التحقق مما إذا كان هناك طلب لتصدير البيانات إلى Excel
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    // إعداد رأس الاستجابة لتنزيل ملف Excel
    header("Content-Type: application/xls");
    header("Content-Disposition: attachment; filename=absence.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    // استعلام MySQL لاسترجاع بيانات الطلاب
    $sql = "SELECT id, first_name, building_num, room_num, absence_date, cause_of_absence FROM attendance";
    $result = $conn->query($sql);

    // إنشاء جدول HTML
    echo '<table border="1" align=center>';
    echo  '<tr>
            <th>#</th>
            <th>الاسم</th>
            <th>المبنى</th>
            <th>رقم الغرفة</th>
            <th>تاريخ تسجيل الغياب</th>
            <th>سبب الغياب</th>
        </tr>';

    // استخراج البيانات وإنشاء صفوف الجدول
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<tr>
                    <td>'.$row['id'].'</td>
                    <td>'.$row['first_name'].'</td>
                    <td>'.$row['building_num'].'</td>
                    <td>'.$row['room_num'].'</td>
                    <td>'.$row['absence_date'].'</td>
                    <td>'.$row['cause_of_absence'].'</td>
                </tr>';
        }
    } else {
        echo "<tr><td colspan='6'>لا توجد نتائج</td></tr>";
    }

    echo '</table>';

    // إغلاق النتيجة
    $result->close();
} else {
    // رسالة إذا لم يتم العثور على طلب لتصدير البيانات
    echo "<p>لم يتم تحديد طلب لتصدير البيانات.</p>";
}

// إغلاق الاتصال بقاعدة البيانات
$conn->close();
?>

    
<?php
    // if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    //     // إعداد رأس الاستجابة لتنزيل ملف Excel
    //     header("Content-Type: application/xls");
    //     header("Content-Disposition: attachment; filename=absence.xls");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    

    //     // استعلام MySQL
    //     $sql = "SELECT * FROM student";
    //     $result = $conn->query($sql);

    //     // إنشاء جدول HTML
    //     echo '<table border="1" align=center>';
    //     echo  '<tr>
    //             <th>#</th>
    //             <th>Name</th>
    //             <th>buildings_name</th>
    //             <th>room_num</th>
    //             <th>absenceDate</th>
    //             <th>cause_of_absence</th>
                
    //         </tr>';

    //     // استخراج البيانات وإنشاء صفوف الجدول
    //     if ($result->num_rows > 0) {
    //         while ($row = $result->fetch_assoc()) {
    //             echo '<tr>
    //                     <td>'.$row['students_id'].'</td>
    //                     <td>'.$row['first_name'].'</td>
    //                     <td>'.$row['City_id'].'</td>
    //                     <td>'.$row['room_id'].'</td>
    //                     <td>'.$row['absenceDate'].'</td>
    //                     <td>'.$row['cause_of_absence'].'</td>
    //                 </tr>';
    //         }
    //     } else {
    //         echo "<tr><td colspan='9'>No results found</td></tr>";
    //     }

    //     echo '</table>';

    //     // إغلاق الاتصال بقاعدة البيانات
    //     $conn->close();
    // }

    ?>
