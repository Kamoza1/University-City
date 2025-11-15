<?php
require_once 'includes/config.inc.php';
require_once 'includes/auto_approve.php'; // تأكد من مسار الملف

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// استعلام SQL مع حساب وترتيب بالنقاط الكاملة
$sql = "SELECT *, 
        CASE 
            WHEN High_school_percentage IS NOT NULL AND High_school_percentage <> '' THEN (High_school_percentage * 1.0)
            WHEN rate_gpa IS NOT NULL AND rate_gpa <> '' THEN (rate_gpa * 1.0 + Last_year_estimate * 0.2)
            ELSE 0
        END AS weighted_score,
        (distance_km * 0.4 + Last_year_estimate * 0.6) AS priority_score
        FROM application 
        ORDER BY priority_score DESC"; // ترتيب حسب النقاط التراكمية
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
            <h2>المدينه</h2>
        </div>
        <ul>
            <li><a href="dashboard.php">لوحه التحكم</a></li>
            <li><a href="review_applications.php">عرض الطلبات</a></li>
            <li><a href="admin_logout.php">تسجيل الخروج</a></li>
        </ul>
    </div>
</aside>

<main>
    <form method="post" action="approve_applications.php">
        عدد المقاعد: <input type="number" name="auto_slots" value="5" min="1" />
        وزن الدرجة (0-1): <input type="text" name="w_grade" value="0.7" />
        وزن المسافة (0-1): <input type="text" name="w_distance" value="0.3" />
        <button type="submit" name="auto_approve"
            onclick="return confirm('تأكيد: تشغيل القبول التلقائي؟')">تشغيل القبول التلقائي</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>الاسم</th>
                <th>الرقم القومي</th>
                <th>رقم الهاتف</th>
                <th>المجموع المرجح</th>
                <th>نقاط الأولوية</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['National_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['contact_info']) . "</td>";
                    echo "<td>" . number_format($row['weighted_score'], 2) . "</td>";
                    echo "<td>" . number_format($row['priority_score'], 3) . "</td>";
                    
                    // عرض الحالة بناءً على قيمة status
                    switch ($row['status']) {
                        case 'approved': echo "<td>مقبول</td>"; break;
                        case 'rejected': echo "<td>مرفوض</td>"; break;
                        default: echo "<td>قيد المراجعة</td>"; break;
                    }
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>لا توجد طلبات قيد المراجعة</td></tr>";
            }
            ?>
        </tbody>
    </table>
</main>

</body>
</html>
