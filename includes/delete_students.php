<?php
require_once 'config.inc.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['selected_students'])) {
    $selectedStudents = $_POST['selected_students'];

    foreach ($selectedStudents as $studentId) {
        // احصل على اسم المستخدم المرتبط بالطالب
        $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $username = $row['username'];

        // حذف الطالب من جدول students
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        // حذف المستخدم المرتبط بالطالب من جدول users
        $stmt = $conn->prepare("DELETE FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
    }

    header("Location: ../view_students.php");
    exit();
} else {
    header("Location: ../view_students.php");
    exit();
}
?>
