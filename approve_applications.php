<?php
require_once 'includes/config.inc.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$max_students = 4000; // الحد الأقصى لعدد الطلاب المقبولين
$accepted_students = 0; // عدد الطلاب المقبولين حالياً

// استعلام مع حساب نقاط الأولوية (يمكنك تعديل وزنها بسهولة)
$sql = "SELECT *, 
        (rate_gpa * 0.5 + High_school_percentage * 0.3 + Last_year_estimate * 0.2) AS weighted_score,
        (distance_km * 0.4 + Last_year_estimate * 0.6) AS priority_score
        FROM application 
        WHERE status='pending' 
        ORDER BY priority_score DESC"; // بنرتب حسب الأولوية الآن
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($accepted_students >= $max_students) {
            break; // وقف لما نوصل الحد الأقصى
        }

        $id = $row['id'];
        $username = $row['username'];
        $gender = $row['gender'];
        $hostelfood = $row['hostelfood'];
        $priority_score = number_format($row['priority_score'], 3);

        // تحديث الطلب ليصبح مقبول
        $sql_update_application = "UPDATE application SET status='approved', priority_score='$priority_score' WHERE id='$id'";
        if ($conn->query($sql_update_application) === TRUE) {

            // تحديد المبنى بناءً على الجنس
            $building = ($gender == 'ذكر') ? 'A' : 'B';
            $sql_room = "SELECT * FROM rooms WHERE building='$building' AND current_students < capacity LIMIT 1";

            $result_room = $conn->query($sql_room);
            if ($result_room && $result_room->num_rows > 0) {
                $room = $result_room->fetch_assoc();
                $room_id = $room['id'];

                // تحديث عدد سكان الغرفة
                $sql_update_room = "UPDATE rooms SET current_students = current_students + 1 WHERE id='$room_id'";
                if ($conn->query($sql_update_room) === TRUE) {

                    // تأكد إن مفيش طالب بنفس اسم المستخدم في جدول students
                    $check_username = $conn->query("SELECT id FROM students WHERE username='$username'");
                    if ($check_username->num_rows > 0) {
                        echo "❌ خطأ: الطالب '$username' موجود بالفعل.<br>";
                    } else {
                        // بناء رابط الكيو آر
                        $qr_code_url = 'https://example.com/student_profile.php?username=' . urlencode($username);

                        // نقل بيانات الطالب من application إلى students
                        $sql_student = "INSERT INTO students (..., priority_score, room_id, qr_code_url)
                                        SELECT ..., priority_score, '$room_id', '$qr_code_url' 
                                        FROM application WHERE id='$id'";

                        if ($conn->query($sql_student) === TRUE) {
                            $sql_user = "UPDATE users SET status='approved' WHERE username='$username'";
                            if ($conn->query($sql_user) === TRUE) {
                                $accepted_students++;
                                echo "✔ تم قبول الطالب ($username) بنجاح، Priority Score: $priority_score<br>";
                            } else {
                                echo "❌ خطأ في تحديث حالة المستخدم.<br>";
                            }
                        } else {
                            echo "❌ خطأ أثناء إدخال بيانات الطالب.<br>";
                        }
                    }
                } else {
                    echo "❌ خطأ في تحديث عدد الطلاب بالغرفة.<br>";
                }
            } else {
                echo "⚠ لا توجد غرف متاحة للطلاب من نوع ($gender).<br>";
            }
        } else {
            echo "❌ خطأ في تحديث الطلب.<br>";
        }
    }
} else {
    echo "⚠ لا توجد طلبات قيد الانتظار.";
}
?>
