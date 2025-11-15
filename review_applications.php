<?php
require_once 'includes/config.inc.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// تعديل استعلام SQL لإضافة شرط الترتيب بناءً على المجموع المرجح وجلب الحالة
$sql = "SELECT *, 
        CASE 
            WHEN High_school_percentage IS NOT NULL AND High_school_percentage <> '' THEN (High_school_percentage * 1.0)
            WHEN rate_gpa IS NOT NULL AND rate_gpa <> '' THEN (rate_gpa * 1.0 + Last_year_estimate * 0.2)
            ELSE 0
        END AS weighted_score 
        FROM application 
        ORDER BY weighted_score DESC";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبات قيد المراجعة</title>
    <link rel="stylesheet" href="webs2_home/css/file.css">
</head>
<body>
<header>
    <h1>طلبات قيد المراجعة</h1>
</header>
<svg class="menuBtn" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
</svg>

<aside class="sidebar">
    <div class="top">
        <div class="logo">
            <img src="webs2_home/imges/" alt="">
            <h2>المدينه</h2>
        </div>
        <ul>
            <li>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                  </svg>                  
                <a href="dashboard.php">لوحه التحكم</a>
            </li>
            <li>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M8.25 7.5V6.108c0-1.135.845-2.098 1.976-2.192.373-.03.748-.057 1.123-.08M15.75 18H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08M15.75 18.75v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5A3.375 3.375 0 0 0 6.375 7.5H5.25m11.9-3.664A2.251 2.251 0 0 0 15 2.25h-1.5a2.251 2.251 0 0 0-2.15 1.586m5.8 0c.065.21.1.433.1.664v.75h-6V4.5c0-.231.035-.454.1-.664M6.75 7.5H4.875c-.621 0-1.125.504-1.125 1.125v12c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V16.5a9 9 0 0 0-9-9Z" />
                  </svg>  
                <a href="review_applications.php">عرض الطلبات</a>
            </li>
            <li>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 7.5 15.75m.899-4.285c.8-.31 1.705-.465 2.601-.465 4.3 0 6.5 2.25 6.5 5.25v.75m-13.26 2.057a3 3 0 1 0 4.14-4.337m-.875-.375a3 3 0 1 0-4.275 4.25m-.047-.047A11.944 11.944 0 0 1 2.999 12c0-6.627 5.373-12 12-12s12 5.373 12 12c0 2.382-.693 4.604-1.883 6.462" />
                  </svg>
                <a href="admin_logout.php">تسجيل الخروج</a>
            </li>
        </ul>
    </div>
</aside>
<main>
    <table>
        <thead>
            <tr>
                <th>الاسم</th>
                <th>الرقم القومي</th>
                <th>رقم الهاتف</th>
                <th>المجموع المرجح</th>
                <th>الحالة</th> <!-- عمود جديد للحالة -->
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['first_name'] . "</td>";
                    echo "<td>" . $row['National_id'] . "</td>";
                    echo "<td>" . $row['contact_info'] . "</td>";
                    echo "<td>" . number_format($row['weighted_score'], 2) . "</td>";
                    // عرض الحالة بناءً على قيمة status
                    if ($row['status'] == 1) {
                        echo "<td>مقبول</td>";
                    } else if ($row['status'] == 2) {
                        echo "<td>مرفوض</td>";
                    } else {
                        echo "<td>قيد المراجعة</td>";
                    }
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>لا توجد طلبات قيد المراجعة</td></tr>";
            }
            ?>
        </tbody>
    </table>
</main>
</body>
</html>