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
