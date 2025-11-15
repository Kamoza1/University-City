<?php
include 'includes/config.inc.php';
// require('pdf/fpdf.php');

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Fetch student names
$students = [];
$sql = "SELECT id, first_name, National_id FROM students";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

// Fetch attendance data
$attendance = [];
$sql = "SELECT attendence_date, national_id FROM attendance WHERE MONTH(attendence_date) = ? AND YEAR(attendence_date) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $month, $year);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $attendance[$row['national_id']][date('j', strtotime($row['attendence_date']))] = true;
    }
}

// Function to generate Excel file
function exportExcel($students, $attendance, $month, $year) {
    header("Content-Type: application/xls");
    header("Content-Disposition: attachment; filename=attendance_{$year}_{$month}.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo '<table border="1">';
    echo '<tr><th>الرقم التعريفي</th><th>اسم الطالب</th>';
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    for ($d = 1; $d <= $daysInMonth; $d++) {
        echo "<th>$d<br>" . date('D', mktime(0, 0, 0, $month, $d, $year)) . "</th>";
    }
    echo '</tr>';

    foreach ($students as $student) {
        echo '<tr>';
        echo '<td>' . $student['id'] . '</td>';
        echo '<td>' . htmlspecialchars($student['first_name']) . '</td>';
        for ($i = 1; $i <= $daysInMonth; $i++) {
            echo '<td>' . (isset($attendance[$student['National_id']][$i]) ? '✔' : '-') . '</td>';
        }
        echo '</tr>';
    }

    echo '</table>';
}

// Function to generate PDF file
// class PDF extends FPDF {
//     function Header() {
//         $this->SetFont('Arial', 'B', 12);
//         $this->Cell(0, 10, 'جدول الحضور', 0, 1, 'C');
//         $this->Ln(5);
//     }

//     function BasicTable($header, $data) {
//         foreach($header as $col) {
//             $this->Cell(40, 7, $col, 1);
//         }
//         $this->Ln();
//         foreach($data as $row) {
//             foreach($row as $col) {
//                 $this->Cell(40, 6, $col, 1);
//             }
//             $this->Ln();
//         }
//     }
// }

// function exportPDF($students, $attendance, $month, $year) {
//     $pdf = new PDF();
//     $pdf->AddPage();
//     $pdf->SetFont('Arial', '', 12);

//     $header = array('الرقم التعريفي', 'اسم الطالب');
//     $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
//     for ($d = 1; $d <= $daysInMonth; $d++) {
//         $header[] = "$d\n" . date('D', mktime(0, 0, 0, $month, $d, $year));
//     }

//     $data = [];
//     foreach ($students as $student) {
//         $row = [$student['id'], htmlspecialchars($student['first_name'])];
//         for ($i = 1; $i <= $daysInMonth; $i++) {
//             $row[] = isset($attendance[$student['National_id']][$i]) ? '✔' : '-';
//         }
//         $data[] = $row;
//     }

//     $pdf->BasicTable($header, $data);
//     $filename = "attendance_{$year}_{$month}.pdf";
//     $pdf->Output("D", $filename, true);
//     exit;
// }

// Check for export request
if (isset($_GET['export'])) {
    if ($_GET['export'] == 'excel') {
        exportExcel($students, $attendance, $month, $year);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام متابعة الحضور</title>
    <link rel="stylesheet" href="webs2_home/css/style.css">
</head>
<body>
<header>
    <h1 >نظام متابعة الحضور</h1>
</header>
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                      </svg>    
                    <a href="view_students.php">عرض بيانات الطلاب</a>
                </li>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M8.25 7.5V6.108c0-1.135.845-2.098 1.976-2.192.373-.03.748-.057 1.123-.08M15.75 18H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08M15.75 18.75v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5A3.375 3.375 0 0 0 6.375 7.5H5.25m11.9-3.664A2.251 2.251 0 0 0 15 2.25h-1.5a2.251 2.251 0 0 0-2.15 1.586m5.8 0c.065.21.1.433.1.664v.75h-6V4.5c0-.231.035-.454.1-.664M6.75 7.5H4.875c-.621 0-1.125.504-1.125 1.125v12c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V16.5a9 9 0 0 0-9-9Z" />
                      </svg>  
                    <a href="view_rooms.php">عرض بيانات الغرف</a>
                </li>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                      </svg>                  
                    <a href="admin_messages.php">الرسائل المستلمه </a>
                </li>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 0 1 .778-.332 48.294 48.294 0 0 0 5.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                      </svg>                  
                    <a href="admin_messages.php">الرد علي الرسائل</a>
                </li>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M13.125 12h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125M20.625 12c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5M12 14.625v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 14.625c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 1.5v-1.5m0 0c0-.621.504-1.125 1.125-1.125m0 0h7.5" />
                      </svg>
                      
                    <a href="view-attendance.php">شيت الحضور </a>
                </li>
            </ul>
            <div class="btn">
            <button class="option" id="login"><a href="includes/logout.inc.php">تسجيل الخروج</a></button>
        </div>
        </div>
        
    </aside>
<section class="attendance-table">
    <h2 style="text-align:center">جدول الحضور</h2>
    <form method="GET" action="">
        <label for="month">اختر الشهر:</label>
        <select id="month" name="month">
            <option value="01" <?php if ($month == '01') echo 'selected'; ?>>يناير</option>
            <option value="02" <?php if ($month == '02') echo 'selected'; ?>>فبراير</option>
            <option value="03" <?php if ($month == '03') echo 'selected'; ?>>مارس</option>
            <option value="04" <?php if ($month == '04') echo 'selected'; ?>>أبريل</option>
            <option value="05" <?php if ($month == '05') echo 'selected'; ?>>مايو</option>
            <option value="06" <?php if ($month == '06') echo 'selected'; ?>>يونيو</option>
            <option value="07" <?php if ($month == '07') echo 'selected'; ?>>يوليو</option>
            <option value="08" <?php if ($month == '08') echo 'selected'; ?>>أغسطس</option>
            <option value="09" <?php if ($month == '09') echo 'selected'; ?>>سبتمبر</option>
            <option value="10" <?php if ($month == '10') echo 'selected'; ?>>أكتوبر</option>
            <option value="11" <?php if ($month == '11') echo 'selected'; ?>>نوفمبر</option>
            <option value="12" <?php if ($month == '12') echo 'selected'; ?>>ديسمبر</option>
        </select>

        <label for="year">اختر السنة:</label>
        <select id="year" name="year">
            <?php for ($y = date('Y'); $y >= 2000; $y--): ?>
                <option value="<?php echo $y; ?>" <?php if ($year == $y) echo 'selected'; ?>><?php echo $y; ?></option>
            <?php endfor; ?>
        </select>

        <button type="submit">عرض</button>
        <button type="submit" name="export" value="excel">تصدير إلى Excel</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>الرقم التعريفي</th>
                <th>اسم الطالب</th>
                <?php
                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                for ($d = 1; $d <= $daysInMonth; $d++):
                ?>
                    <th><?php echo "$d<br>" . date('D', mktime(0, 0, 0, $month, $d, $year)); ?></th>
                <?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo $student['id']; ?></td>
                    <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                    <?php for ($i = 1; $i <= $daysInMonth; $i++): ?>
                        <td><?php echo isset($attendance[$student['National_id']][$i]) ? '✔' : '-'; ?></td>
                    <?php endfor; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
</body>
</html>
