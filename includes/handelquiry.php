
<?php
require_once "config.inc.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $national_id = isset($_POST['National_id']) ? trim($_POST['National_id']) : '';
    if (empty($national_id)) {
        $message = "الرجاء إدخال رقم قومي صحيح.";
        echo "<script>alert('$message'); window.location.href = '../query.php';</script>";
        exit();
    }

    // استعلام عن حالة الطالب بناءً على الرقم القومي
    $sql = "SELECT status, rejection_reason FROM application WHERE National_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $national_id);
    $stmt->execute();
    $stmt->bind_result($status, $rejection_reason);
    $stmt->fetch();
    $stmt->close();
    $conn->close();

    // تحديؤد الرسالة بناءً على حالة الطالب
    if ($status === null) {
        $message = "لم يتم العثور على طالب بهذا الرقم القومي.";
    } elseif ($status == 'approved') {
        session_start(); // Start session to store National ID and status

        $_SESSION['National_id'] = $national_id; // تعيين رقم الطالب للـ session
        $_SESSION['status'] = $status;
        $message = "  تم قبول الطالب ونطالبك بسرعه التوجه الي صفحه دفع المصاريف فموعد اقصاه ثلاثه ايام  .";
        header("Location: ../paypal/index.php");
    } elseif ($status == 'pending') {
        $message = "الطالب في انتظار الموافقة.";
    } elseif ($status == 'rejected') {
        $message = "تم رفض الطالب السبب: " . $rejection_reason;
    } else {
        $message = "حالة الطالب غير معروفة.";
    }

    echo "<script>alert('$message'); window.location.href = '../query.php';</script>";
    exit();
}
?>