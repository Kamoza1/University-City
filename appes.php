

<?php
require_once 'includes/config.inc.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Error: Missing or invalid application ID.";
    exit();
}

$id = intval($_GET['id']);

if (isset($_GET['action']) && $_GET['action'] == 'reject') {
    // رفض الطلب
    $sql = "UPDATE application SET status='rejected' WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $result_username = $conn->query("SELECT username FROM application WHERE id='$id'");
        if ($result_username && $result_username->num_rows > 0) {
            $username = $result_username->fetch_assoc()['username'];
            $sql_user = "UPDATE users SET status='rejected' WHERE username='$username'";
            if ($conn->query($sql_user) === TRUE) {
                echo "تم رفض الطلب.";
            } else {
                echo "Error updating user status: " . $conn->error;
            }
        } else {
            echo "Error: Could not retrieve username for application ID $id.";
        }
    } else {
        echo "Error updating application status: " . $conn->error;
    }
} else {
    // قبول الطلب
    $sql = "UPDATE application SET status='approved' WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $result_gender = $conn->query("SELECT gender, hostelfood FROM application WHERE id='$id'");
        if ($result_gender && $result_gender->num_rows > 0) {
            $row = $result_gender->fetch_assoc();
            $gender = $row['gender'];
            $hostelfood = $row['hostelfood'];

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
                    $result_username = $conn->query("SELECT username FROM application WHERE id='$id'");
                    if ($result_username && $result_username->num_rows > 0) {
                        $username = $result_username->fetch_assoc()['username'];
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
                                    echo "<script>alert('تم قبول الطالب وتخصيص الغرفة.'); window.location.href = 'review_applications.php';</script>";

                                    // header("refresh:2;url=review_applications.php");
                                } else {
                                    echo "Error updating user status: " . $conn->error;
                                }
                            } else {
                                echo "Error: " . $sql_student . "<br>" . $conn->error;
                            }
                        }
                    } else {
                        echo "Error: Could not retrieve username for application ID $id.";
                    }
                } else {
                    echo "Error updating room information: " . $conn->error;
                }
            } else {
                echo "لا توجد غرف متاحة.";
            }
        } else {
            echo "Error: Could not retrieve gender for application ID $id.";
        }
    } else {
        echo "Error updating application status: " . $conn->error;
    }
}
?>
