<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب تسجيل</title>
     <link rel="stylesheet" href="webs_home/css/index.css">
    <link rel="stylesheet" href="webs_home/css/style4.css">

   
    <style>
        .header .nav, nav ul {
            list-style-type: none;
            display: flex;
            justify-content: space-between;
            text-decoration: none;
        }
        nav ul {
            display: flex;
            padding: 0;
            list-style: none; 
            text-decoration: none;
        }
        nav li {
            padding: 0 20px;
            text-decoration: none;
        }
        nav a {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 25px;
            text-decoration: none;
            color: black;
            display: inline-block;
            padding: 10px;
        }
        nav a:hover {
            color: blue;
        }
        .footer {
            text-align: center;
            padding: 20px 0;
            background-color: #f1f1f1;
            margin-top: 20px;
        }
    </style>
    <script>
        function loadPage(page) {
            fetch(page)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('content').innerHTML = data;
                })
                .catch(error => console.log('Error loading page:', error));
        }
    </script>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="webs_home/imges/student.png" alt="">
                <h1>المدينه</h1>
            </div>
            <nav class="nav">
                <ul>
                    <li>
                        <a href="studentApplications.php">الصفحه الرئيسيه</a>
                    </li>
                </ul>
                <div class="btn">
                    <button onclick="window.location.href='index.php'">تسجيل الدخول</button>
                </div>
            </nav>    
        </div>
    </header>

    <div class="header">
        <nav>
            <ul>
                <li><a href="#" onclick="loadPage('student-Register/signup.php')">تقديم الطلاب المصريون القدماء</a></li>
                <li><a href="#" onclick="loadPage('student-Register/newcomers.php')">تقديم الطلاب المصريون الجدد</a></li>
                <li><a href="#" onclick="loadPage('student-Register/int-student.php')">تقديم الطلاب الوافدون القدماء</a></li>
                <li><a href="#" onclick="loadPage('student-Register/new-st.php')">تقديم الطلاب الوافدون الجدد</a></li>
            </ul>
        </nav>
    </div>

    <div id="content">
        <!-- سيتم تحميل محتوى الصفحات هنا -->
    </div>

    <footer class="footer">
        <p class="copyright-agileinfo"> &copy; <a href="#">جامعه الزقازيق</a> جميع الحقوق محفوظة 2024 © مركز تقنية الاتصالات والمعلومات</p>
    </footer>
</body>
</html>
