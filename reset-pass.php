<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="webs_home/css/reset-pass.css">
    <title>إعادة تعيين كلمة المرور</title>
</head>
<body>
    <div class="page">
        <div class="form">
            <h1>إعادة تعيين كلمة المرور</h1>
            <form  action="includes/reset_pass.php" method="POST">
                <label for="email"> البريد الالكتروني</label>
                <input class="input" type="email" name="email" id="email" required>
                <button >إرسال طلب إعادة تعيين</button>
            </form>
            <p class="copyright-agileinfo">
                &copy; جميع الحقوق محفوظة لمركز تقنية الاتصالات والمعلومات <a href="#">جامعه الزقازيق</a>
            </p>
        </div>
    </div>
</body>
</html>
