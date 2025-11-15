<?php
session_start(); // Start the session
require_once "includes/config.inc.php";

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login-Employee.php");
    exit();
}

// Database connection (assuming it's handled in config.inc.php)

// Fetch data
$users_query = "SELECT COUNT(*) as total FROM students";
$verified_users_query = "SELECT COUNT(*) as total FROM students WHERE status = 'approved'";
$unverified_users_query = "SELECT COUNT(*) as total FROM students WHERE status = 'rejected'";
$pending_users_query = "SELECT COUNT(*) as total FROM students WHERE status = 'pending'";
$applications_query = "SELECT COUNT(*) as total FROM application";
$notes_query = "SELECT COUNT(*) as total FROM message";
$feedback_query = "SELECT COUNT(*) as total FROM attendance";

// Execute queries
$users_result = $conn->query($users_query);
$verified_users_result = $conn->query($verified_users_query);
$unverified_users_result = $conn->query($unverified_users_query);
$pending_users_result = $conn->query($pending_users_query);
$notes_result = $conn->query($notes_query);
$feedback_result = $conn->query($feedback_query);
$applications_result = $conn->query($applications_query);

if ($users_result && $verified_users_result && $unverified_users_result && $pending_users_result && $notes_result && $feedback_result && $applications_result) {
    $users = $users_result->fetch_assoc();
    $verified_users = $verified_users_result->fetch_assoc();
    $unverified_users = $unverified_users_result->fetch_assoc();
    $pending_users = $pending_users_result->fetch_assoc();
    $notes = $notes_result->fetch_assoc();
    $feedback = $feedback_result->fetch_assoc();
    $applications = $applications_result->fetch_assoc();
} else {
    // Handle query error
    echo "Error fetching data: " . $conn->error;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحه التحكم</title>
    <link rel="stylesheet" href="webs2_home/css/file.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Sidebar and Header omitted for brevity -->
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
                    <a href="#">لوحه التحكم</a>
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
                    <a href="admin_replay.php">الرد علي الرسائل</a>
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
    <main class="main-content">
        <div class="infrmtion card">
            <div class="info">
                <h3>العدد الكلى للطلاب</h3>
                <div class="special">
                    <p><?php echo $users['total']; ?></p>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                    </svg>
                </div>
            </div>
            <div class="squreContainer">
                <div class="chart-container">
                    <canvas id="myChart-first"></canvas>
                </div>
            </div>
        </div>
        
        <div class="infrmtion card">
            <div class="info">
                <h3>المستخدمين المقبولين</h3>
                <div class="special">
                    <p><?php echo $verified_users['total']; ?></p>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                    </svg>
                </div>
            </div>
            <div class="squreContainer">
                <div class="chart-container">
                    <canvas id="myChart-second"></canvas>
                </div>
            </div>
        </div>
        
        <div class="infrmtion card">
            <div class="info">
                <h3>المستخدمين غير المقبولين</h3>
                <div class="special">
                    <p><?php echo $unverified_users['total']; ?></p>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                    </svg>
                </div>
            </div>
            <div class="squreContainer">
                <div class="chart-container">
                    <canvas id="myChart-third"></canvas>
                </div>
            </div>
        </div>
        
        <div class="infrmtion card">
            <div class="info">
                <h3>المستخدمين المنتظرين</h3>
                <div class="special">
                    <p><?php echo $pending_users['total']; ?></p>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                    </svg>
                </div>
            </div>
            <div class="squreContainer">
                <div class="chart-container">
                    <canvas id="myChart-fourth"></canvas>
                </div>
            </div>
        </div>
        <div class="infrmtion card">
            <div class="info">
            <h3>  الرسائل المستلمه</h3>
            <div class="special">
                         <p><?php echo $notes['total']; ?></p>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                          </svg>    
                </div>
            </div>
            <div class="squreContainer">
                <div class="chart-container">
                    <canvas id="myChart-fifth"></canvas>
                </div>
            </div>
        </div>
        <div class="infrmtion card">
            <div class="info">
                <h3> التعليقات</h3>
                <div class="special">
                <p><?php echo $feedback['total']; ?></p>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                          </svg>  
                </div>
            </div>
            <div class="squreContainer">
                <div class="chart-container">
                    <canvas id="myChart-six"></canvas>
                </div>
            </div>
        </div>
        <div class="infrmtion card">
            <div class="info">
                <h3> الطلبات</h3>
                <div class="special">
                <p><?php echo $applications['total']; ?></p>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                          </svg>       
                </div>
            </div>
            <div class="squreContainer">
                <div class="chart-container">
                    <canvas id="myChart-seven"></canvas>
                </div>
            </div>
        </div>

        <div class="charts">
            <div class="chart">
                <canvas id="usersChart"></canvas>
            </div>
            <div class="chart">
                <canvas id="applicationsChart"></canvas>
            </div>
        </div>
    </div>
        <!-- Add more cards for other data if needed -->
        
    </main>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Chart data and configuration
            const dataFirst = {
                labels: ['Total Students'],
                datasets: [{
                    label: 'Total Students',
                    data: [<?php echo $users['total']; ?>],
                    backgroundColor: ['rgba(75, 192, 192, 0.2)'],
                    borderColor: ['rgba(75, 192, 192, 1)'],
                    borderWidth: 1
                }]
            };

            const dataSecond = {
                labels: ['Verified Students'],
                datasets: [{
                    label: 'Verified Students',
                    data: [<?php echo $verified_users['total']; ?>],
                    backgroundColor: ['rgba(153, 102, 255, 0.2)'],
                    borderColor: ['rgba(153, 102, 255, 1)'],
                    borderWidth: 1
                }]
            };

            const dataThird = {
                labels: ['Unverified Students'],
                datasets: [{
                    label: 'Unverified Students',
                    data: [<?php echo $unverified_users['total']; ?>],
                    backgroundColor: ['rgba(255, 99, 132, 0.2)'],
                    borderColor: ['rgba(255, 99, 132, 1)'],
                    borderWidth: 1
                }]
            };

            const dataFourth = {
                labels: ['Massages'],
                datasets: [{
                    label: 'Massages',
                    data: [<?php echo $pending_users['total']; ?>],
                    backgroundColor: ['rgba(255, 206, 86, 0.2)'],
                    borderColor: ['rgba(255, 206, 86, 1)'],
                    borderWidth: 1
                }]
            };

            const dataFifth = {
                labels: ['Notes'],
                datasets: [{
                    label: ' Notes',
                    data: [<?php echo $notes['total']; ?>],
                    backgroundColor: ['rgba(67, 255, 100, 0.85)'],
                    borderColor: ['rgba(rgba(67, 255, 250, 0.85))'],
                    borderWidth: 1
                }]
            };

            const dataSix = {
                labels: [' Feedback'],
                datasets: [{
                    label: ' Feedback',
                    data: [<?php echo $feedback['total']; ?>],
                    backgroundColor: ['rgba(67, 100, 255, 0.85)'],
                    borderColor: ['rgba(86, 255, 206, 1)'],
                    borderWidth: 1
                }]
            };

            const dataSeven = {
                labels: ['Applications '],
                datasets: [{
                    label: ' Applications',
                    data: [<?php echo $applications['total']; ?>],
                    backgroundColor: ['rgba(207, 100, 80, 0.20)'],
                    borderColor: ['rgba(207, 100, 2, 0.20)'],
                    borderWidth: 1
                }]
            };

            // Configuration options
            const config = {
                type: 'bar',
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            };

            const myChartFirst = new Chart(document.getElementById('myChart-first'), { ...config, data: dataFirst });
            const myChartSecond = new Chart(document.getElementById('myChart-second'), { ...config, data: dataSecond });
            const myChartThird = new Chart(document.getElementById('myChart-third'), { ...config, data: dataThird });
            const myChartFourth = new Chart(document.getElementById('myChart-fourth'), { ...config, data: dataFourth });
            const myChartFifth = new Chart(document.getElementById('myChart-fifth'), { ...config, data: dataFifth });
            const myChartSix = new Chart(document.getElementById('myChart-six'), { ...config, data: dataSix });
            const myChartSeven = new Chart(document.getElementById('myChart-seven'), { ...config, data: dataSeven });

            // Combined users and applications chart
            const usersChart = document.getElementById('usersChart').getContext('2d');
            const applicationsChart = document.getElementById('applicationsChart').getContext('2d');

            new Chart(usersChart, {
                type: 'bar',
                data: {
                    labels: ['مجموع المستخدمين', 'المستخدمين المقبولين', 'المستخدمين المرفوضين', 'المستخدمين المعلقين'],
                    datasets: [{
                        label: 'المستخدمين',
                        data: [
                            <?php echo $users['total']; ?>,
                            <?php echo $verified_users['total']; ?>,
                            <?php echo $unverified_users['total']; ?>,
                            <?php echo $pending_users['total']; ?>
                        ],
                        backgroundColor: ['rgba(75, 192, 192, 0.2)'],
                        borderColor: ['rgba(75, 192, 192, 1)'],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            new Chart(applicationsChart, {
                type: 'pie',
                data: {
                    labels: ['الطلبات', 'الملاحظات', 'الحضور'],
                    datasets: [{
                        label: 'بيانات الطلبات',
                        data: [
                            <?php echo $applications['total']; ?>,
                            <?php echo $notes['total']; ?>,
                            <?php echo $feedback['total']; ?>
                        ],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true
                }
            });
        });
    </script>
</body>
</html>