<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// تضمين ملف التكوين والاتصال بقاعدة البيانات
require "../includes/config.inc.php";
require "admin.db.php";


// التحقق مما إذا كان هناك طلب لتصدير البيانات إلى Excel
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    // إعداد رأس الاستجابة لتنزيل ملف Excel
    header("Content-Type: application/xls");
    header("Content-Disposition: attachment; filename=absence.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    // استعلام MySQL لاسترجاع بيانات الطلاب
    $sql = "SELECT id, first_name, building_num, room_num, absence_date, cause_of_absence FROM attendance";
    $result = $conn->query($sql);

    // إنشاء جدول HTML
    echo '<table border="1" align=center>';
    echo  '<tr>
            <th>#</th>
            <th>الاسم</th>
            <th>المبنى</th>
            <th>رقم الغرفة</th>
            <th>تاريخ تسجيل الغياب</th>
            <th>سبب الغياب</th>
        </tr>';

    // استخراج البيانات وإنشاء صفوف الجدول
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<tr>
                    <td>'.$row['id'].'</td>
                    <td>'.$row['first_name'].'</td>
                    <td>'.$row['building_num'].'</td>
                    <td>'.$row['room_num'].'</td>
                    <td>'.$row['absence_date'].'</td>
                    <td>'.$row['cause_of_absence'].'</td>
                </tr>';
        }
    } else {
        echo "<tr><td colspan='6'>لا توجد نتائج</td></tr>";
    }

    echo '</table>';

    // إغلاق النتيجة
    $result->close();
} else {
    // رسالة إذا لم يتم العثور على طلب لتصدير البيانات
    echo "<p>لم يتم تحديد طلب لتصدير البيانات.</p>";
}

// إغلاق الاتصال بقاعدة البيانات
$conn->close();
?>

    
<?php
    // if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    //     // إعداد رأس الاستجابة لتنزيل ملف Excel
    //     header("Content-Type: application/xls");
    //     header("Content-Disposition: attachment; filename=absence.xls");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    

    //     // استعلام MySQL
    //     $sql = "SELECT * FROM student";
    //     $result = $conn->query($sql);

    //     // إنشاء جدول HTML
    //     echo '<table border="1" align=center>';
    //     echo  '<tr>
    //             <th>#</th>
    //             <th>Name</th>
    //             <th>buildings_name</th>
    //             <th>room_num</th>
    //             <th>absenceDate</th>
    //             <th>cause_of_absence</th>
                
    //         </tr>';

    //     // استخراج البيانات وإنشاء صفوف الجدول
    //     if ($result->num_rows > 0) {
    //         while ($row = $result->fetch_assoc()) {
    //             echo '<tr>
    //                     <td>'.$row['students_id'].'</td>
    //                     <td>'.$row['first_name'].'</td>
    //                     <td>'.$row['City_id'].'</td>
    //                     <td>'.$row['room_id'].'</td>
    //                     <td>'.$row['absenceDate'].'</td>
    //                     <td>'.$row['cause_of_absence'].'</td>
    //                 </tr>';
    //         }
    //     } else {
    //         echo "<tr><td colspan='9'>No results found</td></tr>";
    //     }

    //     echo '</table>';

    //     // إغلاق الاتصال بقاعدة البيانات
    //     $conn->close();
    // }

    ?>
