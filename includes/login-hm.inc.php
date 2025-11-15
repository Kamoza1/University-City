<?php
include "config.inc.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
       

        $user = $_POST['username'];
        $pass = $_POST['Pwd'];

        $sql = "SELECT * FROM users WHERE username='$user' AND role='admin'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($pass, $row['Pwd'])) {
                if ($row['status'] == 'approved') {
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['role'] = $row['role'];
                    header("Location: ../dashboard.php");
                } else {
                    echo "حسابك لم يتم الموافقة عليه بعد.";
                }
            } else {
                echo "كلمة المرور غير صحيحة.";
            }
        } else {
            echo "اسم المستخدم غير موجود أو ليس لديك صلاحيات إدارية.";
        }

        $conn->close();
    }
    ?>