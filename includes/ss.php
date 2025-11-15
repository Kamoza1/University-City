<?php

require 'config.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $national_id = isset($_POST['National_id']) ? trim($_POST['National_id']) : null;
    $password = isset($_POST['Pwd']) ? $_POST['Pwd'] : null;

    if ($national_id && $password) {
        // Create a prepared statement
        if ($stmt = $conn->prepare("SELECT * FROM users WHERE National_id = ?")) {
            // Bind parameter (s = string)
            $stmt->bind_param("s", $national_id);
            
            // Execute the statement
            $stmt->execute();
            
            // Get the result
            $result = $stmt->get_result();
            
            // Check if user exists
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                
                // Verify the password
                if (password_verify($password, $row['Pwd'])) {
                    // Check the status
                    if ($row['status'] == 'approved') {
                        $_SESSION['username'] = $row['username'];
                        $_SESSION['National_id'] = $row['National_id'];
                        $_SESSION['role'] = $row['role'];
                        header("Location: ../home.php");
                        exit();
                    } elseif ($row['status'] == 'pending') {
                        $_SESSION['error_message'] = "حسابك قيد الانتظار للموافقة.";
                    } elseif ($row['status'] == 'rejected') {
                        $_SESSION['error_message'] = "تم رفض حسابك.";
                    }
                } else {
                    $_SESSION['error_message'] = "كلمة المرور غير صحيحة.";
                }
            } else {
                $_SESSION['error_message'] = "الرقم القومي غير صحيح أو غير مسجل.";
            }
            
            // Close the statement
            $stmt->close();
        } else {
            $_SESSION['error_message'] = "Error preparing statement: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = "يرجى ملء جميع الحقول.";
    }
    
    // Close the connection
    $conn->close();
    
    header("Location: ../index.php");
    exit();
}
?>
<?php
session_start();
require_once "config.inc.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $national_id = $_POST['National_id'];

    // استعلام عن حالة الطالب بناءً على الرقم القومي
    $sql = "SELECT status, rejection_reason FROM application WHERE National_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $national_id);
    $stmt->execute();
    $stmt->bind_result($status, $rejection_reason);
    $stmt->fetch();
    $stmt->close();
    $conn->close();

    // تحديد الرسالة بناءً على حالة الطالب
    if ($status === null) {
        $message = "لم يتم العثور على طالب بهذا الرقم القومي.";
    } elseif ($status == 'approved') {
        $_SESSION['National_id'] = $national_id; // تعيين رقم الطالب للـ session
        $_SESSION['status'] = $status;
        $message = "تم قبول الطالب.";
        exit();
    } elseif ($status == 'pending') {
        $message = "الطالب في انتظار الموافقة.";
    } elseif ($status == 'rejected') {
        $message = "تم رفض الطالب السبب: " . $rejection_reason;
    } else {
        $message = "حالة الطالب غير معروفة.";
    }

    echo "<script>alert('$message'); window.location.href = '../query.php';</script>";
}
?>