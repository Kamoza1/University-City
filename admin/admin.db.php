<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require "../includes/config.inc.php";
    $sql = "SELECT * FROM  attendance ";
    $result = $conn->query($sql);

    // التحقق من وجود بيانات
    if ($result->num_rows > 0) {
        // إعادة البيانات كمصفوفة
        $data = array();
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        // إغلاق الاتصال
        // $conn->close();
        // إرجاع البيانات
        return $data;
    } else {
        echo "0 results";
    }

?>