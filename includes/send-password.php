<?php
require 'config.inc.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $sql = "SELECT * FROM password_reset WHERE token=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        if (isset($_POST['reset-password-submit'])) {
            $newPwd = password_hash($_POST['newPwd'], PASSWORD_DEFAULT);
            $row = $result->fetch_assoc();
            $National_id = $row['National_id'];

            $sql = "UPDATE users SET Pwd=? WHERE National_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $newPwd, $National_id);
            $stmt->execute();

            $sql = "DELETE FROM password_reset WHERE token=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $token);
            $stmt->execute();

            echo 'تم تحديث كلمة المرور بنجاح.';
        }
    } else {
        echo 'الرمز غير صالح.';
    }
} else {
    echo 'لم يتم تقديم رمز.';
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="webs_home/css/reset-pass.css">
    <title>إنشاء كلمة مرور جديدة</title>
</head>
<body>
    <div class="page">
        <div class="form">
            <h1>إنشاء كلمة مرور جديدة</h1>
            <form id="resetForm" action="" method="POST">
                <input class="input" type="password" placeholder="كلمة المرور الجديدة" name="newPwd" required>
                <button type="submit" name="reset-password-submit">تغيير كلمة المرور</button>
            </form>
            <p class="copyright-agileinfo">
                &copy; جميع الحقوق محفوظة لمركز تقنية الاتصالات والمعلومات <a href="#">جامعه الزقازيق</a>
            </p>
        </div>
    </div>
</body>
</html>
