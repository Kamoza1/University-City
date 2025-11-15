<?php
require_once 'includes/config.inc.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$max_students = 4000; // الحد الأقصى لعدد الطلاب المقبولين
$accepted_students = 0; // عدد الطلاب المقبولين حالياً

// استعلام للحصول على الطلبات بالدرجات المحسوبة
$sql = "SELECT *, 
        (rate_gpa * 0.5 + High_school_percentage * 0.3 + Last_year_estimate * 0.2) AS weighted_score 
        FROM application 
        WHERE status='pending' 
        ORDER BY weighted_score DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($accepted_students >= $max_students) {
            break; // توقف العملية إذا تم قبول العدد الكافي من الطلاب
        }

        $id = $row['id'];
        $username = $row['username'];
        $gender = $row['gender'];
        $hostelfood = $row['hostelfood'];

        // قبول الطلب
        $sql_update_application = "UPDATE application SET status='approved' WHERE id='$id'";
        if ($conn->query($sql_update_application) === TRUE) {
            // تحديد المبنى بناءً على الجنس
            if ($gender == 'ذكر') {
                $sql_room = "SELECT * FROM rooms WHERE building='A' AND current_students < capacity LIMIT 1";
            } else {
                $sql_room = "SELECT * FROM rooms WHERE building='B' AND current_students < capacity LIMIT 1";
            }

            $result_room = $conn->query($sql_room);
            if ($result_room && $result_room->num_rows > 0) {
                $room = $result_room->fetch_assoc();
                $room_id = $room['id'];
                $sql_update_room = "UPDATE rooms SET current_students = current_students + 1 WHERE id='$room_id'";
                if ($conn->query($sql_update_room) === TRUE) {
                    $check_username = $conn->query("SELECT id FROM students WHERE username='$username'");
                    if ($check_username->num_rows > 0) {
                        echo "Error: Duplicate entry for username '$username'.";
                    } else {
                        $qr_code_url = 'https://example.com/student_profile.php?username=' . urlencode($username);
                        $sql_student = "INSERT INTO students (first_name, National_id, username, year_of_study, date_of_birth, Place_of_birth, gender, Religion, residence, address, email, phone, Father_name, Father_id, Father_phone, father_job, Guardian_Name, Guardian_id, Guardian_relationship, Guardian_Phone, Guardian_jop, ParentsState, Faculty, Last_year_estimate, rate_gpa, HNPYEARS, hostelfood, contact_info, status, room_id, qr_code_url)
                                        SELECT first_name, National_id, username, year_of_study, Date_of_birth, Place_of_birth, gender, Religion, residence, address, email, phone, Father_name, Father_id, Father_phone, father_job, Guardian_Name, Guardian_id, Guardian_relationship, Guardian_Phone, Guardian_jop, ParentsState, Faculty, Last_year_estimate, rate_gpa, HNPYEARS, hostelfood, contact_info, 'approved', '$room_id', '$qr_code_url' 
                                        FROM application 
                                        WHERE id='$id'";
                        if ($conn->query($sql_student) === TRUE) {
                            $sql_user = "UPDATE users SET status='approved' WHERE username='$username'";
                            if ($conn->query($sql_user) === TRUE) {
                                $accepted_students++; // زيادة عدد الطلاب المقبولين
                                echo "تم قبول الطالب وتخصيص الغرفة.";
                            } else {
                                echo "Error updating user status: " . $conn->error;
                            }
                        } else {
                            echo "Error: " . $sql_student . "<br>" . $conn->error;
                        }
                    }
                } else {
                    echo "Error updating room information: " . $conn->error;
                }
            } else {
                echo "لا توجد غرف متاحة.";
            }
        } else {
            echo "Error updating application status: " . $conn->error;
        }
    }
} else {
    echo "No pending applications found.";
}
?>
