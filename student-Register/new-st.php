
<?php
include '../includes/config.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Initialize all variables
    $Passport_number = $_POST['Passport_number'] ?? null;
    $P_issuing_authority = $_POST['P_issuing_authority'] ?? null;
    $nationality = $_POST['nationality'] ?? null;
    $fname = $_POST['first_name'] ?? null;
    $user = $_POST['username'] ?? null;
    $date_of_birth = $_POST['Date_of_birth'] ?? null;
    $Place_of_birth = $_POST['Place_of_birth'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $Religion = $_POST['Religion'] ?? null;
    $residence = $_POST['residence'] ?? null;
    $address = $_POST['address'] ?? null;
    $email = $_POST['email'] ?? null;
    $mobile = $_POST['phone'] ?? null;
    $Father_name = $_POST['Father_name'] ?? null;
    $Father_id = $_POST['Father_id'] ?? null;
    $Father_phone = $_POST['Father_phone'] ?? null;
    $FatherJob = $_POST['father_job'] ?? null;
    $GuardianName = $_POST['Guardian_Name'] ?? null;
    $GuardianID = $_POST['Guardian_id'] ?? null;
    $Guardian_relationship = $_POST['Guardian_relationship'] ?? null;
    $Guardian_Phone = $_POST['Guardian_Phone'] ?? null;
    $Guardian_jop = $_POST['Guardian_jop'] ?? null;
    $ParentsState = $_POST['ParentsState'] ?? null;
    $Total_high_school = $_POST['Total_high_school'] ?? null;
    $High_school_percentage = $_POST['High_school_percentage'] ?? null;
    $contact_info = $_POST['contact_info'] ?? null;
    $HNPYEARS = $_POST['HNPYEARS'] ?? null;
    $hostelfood = $_POST['hostelfood'] ?? null;
    $password = $_POST['Pwd'] ?? null;
    $Confirm_password = $_POST['Confirm_Pwd'] ?? null;
    // Check if passwords match
    if ($password !== $Confirm_password) {
        echo "<script>alert('كلمات المرور غير متطابقة.'); window.history.back();</script>";
        exit();
    }

    // Check if the name is four parts
    $name_parts = explode(' ', $fname);
    if (count($name_parts) < 4) {
        echo "<script>alert('يجب أن يكون الاسم رباعي.'); window.history.back();</script>";
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check for duplicate national ID
    $check_national_id_sql = "SELECT * FROM application WHERE National_id = ?";
    $stmt = $conn->prepare($check_national_id_sql);
    $stmt->bind_param("s", $national_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo "<script>alert('الرقم القومي مسجل بالفعل.'); window.history.back();</script>";
        $stmt->close();
        exit();
    }
    $stmt->close();

    // Check for duplicate username
    $check_username_sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($check_username_sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo "<script>alert('اسم المستخدم هذا مسجل بالفعل.'); window.history.back();</script>";
        $stmt->close();
        exit();
    }
    $stmt->close();

    // Inserting into application table
    $sql = "INSERT INTO application (Passport_number, P_issuing_authority,nationality,first_name, username, date_of_birth, Place_of_birth, gender, Religion, residence, address, email, phone, Father_name, Father_id, Father_phone, father_job, Guardian_Name, Guardian_id, Guardian_relationship, Guardian_Phone, Guardian_jop, ParentsState, Total_high_school, High_school_percentage, HNPYEARS, hostelfood, contact_info, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?,?, ?, ?, ?, ?, ?,?,?, ?, ?, ?, ?, ?, ?, ?,  ?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssssssssssssssssss", $Passport_number, $P_issuing_authority,$nationality,$fname, $user, $year_of_study, $date_of_birth, $Place_of_birth, $gender, $Religion, $residence, $address, $email, $mobile, $Father_name, $Father_id, $Father_phone, $FatherJob, $GuardianName, $GuardianID, $Guardian_relationship, $Guardian_Phone, $Guardian_jop, $ParentsState, $Total_high_school, $High_school_percentage, $HNPYEARS, $hostelfood, $contact_info);
    
    // Check if HNPYEARS is not empty
    if (empty($HNPYEARS)) {
        echo "<script>alert('خطأ: يجب إدخال قيمة لعمود HNPYEARS.'); window.history.back();</script>";
        exit();
    }
    
    if ($stmt->execute()) {
        $app_id = $stmt->insert_id;

        // Inserting into users table (with hashed password)
        $sql_user = "INSERT INTO users (username,Passport_number ,Pwd, role, status) VALUES (?,?, ?, 'student', 'pending')";
        $stmt_user = $conn->prepare($sql_user);
        $stmt_user->bind_param("sss", $user,$Passport_number, $hashed_password);
        if ($stmt_user->execute()) {
            $message = "تم تسجيل الطلب بنجاح. سيتم مراجعة الطلب بواسطة الإدارة.";
        } else {
            echo "Error: " . $sql_user . "<br>" . $conn->error;
        }
        $stmt_user->close();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $stmt->close();
    $conn->close();

    echo "<script>alert('$message'); window.location.href = '../query.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المدينه</title>
    <link rel="stylesheet" href="../webs_home/css/index.css">
    <link rel="stylesheet" href="../webs_home/css/normalize.css" />
    <!-- Font Awesome Library -->
    <link rel="stylesheet" href="../webs_home/css/all.min.css" />
    <style>
        .error {
            margin: 0;
            color: red;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <main>
        <h2 class="diffrentHead">نموذج حجز طالب وافد جديد</h2>
        <div class="reserve-form">
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                            
                <div class="local shared-inputs">
                    <div class="input-box">
                        <label class="details"> اسم المستخدم</label>
                        <input  id="username" type="text" name="username" value="" required>
                        <p class="error"></p>
                    </div>
                </div>
                <div class="shared-inputs">
                    <div class="input-box">
                        <label class="details"> الاسم كامل </label>
                        <input  id="first_name" type="text" required="required" placeholder="الاسم رباعى باللغة العربية" name="first_name" value="">
                        <p class="error"></p>
                    </div>
                   
                </div>
               
                <div class="shared-inputs wafeed">
                    <div class="input-box">
                        <label class="details">رقم جواز السفر</label>
                        <input type="text" id="passport" name="Passport_number">
                        <p class="error"></p>
                    </div>
                </div>
                
                </div>
                <div class="shared-inputs wafeed">
                    <div class="input-box">
                        <label class="details">  جهه صدوره</label>
                        <select id="residence" name="P_issuing_authority"  required="" >
                            <option>اختر</option>
                            <option  value=" جمهورية أفريقيا الوسطى "> جمهورية أفريقيا الوسطى </option>
                            <option  value="أذربجيان">أذربجيان</option>
                            <option  value="أوزبكستان">أوزبكستان</option>
                            <option  value="أوكرانيا">أوكرانيا</option>
                            <option  value="اثيوبيا">اثيوبيا</option>
                            <option  value="ارتريا">ارتريا</option>
                            <option  value="ارمينيا ">ارمينيا </option>
                            <option  value="اسبانيا">اسبانيا</option>
                            <option  value="استراليا">استراليا</option>
                            <option  value="استونيا">استونيا</option>
                            <option  value="اسكتلندا">اسكتلندا</option>
                            <option  value="افغانستان">افغانستان</option>
                            <option  value="الأردن">الأردن</option>
                            <option  value="الإتحاد السوفيتى">الإتحاد السوفيتى</option>
                            <option  value="الإمارات">الإمارات</option>
                            <option  value="الارجنتين">الارجنتين</option>
                            <option  value="الاتحاد الأوربى">الاتحاد الأوربى</option>
                            <option  value="الاكوادور">الاكوادور</option>
                            <option  value="البانيا">البانيا</option>
                            <option  value="البحرين">البحرين</option>
                            <option  value="البرازيل">البرازيل</option>
                            <option  value="البرتغال">البرتغال</option>
                            <option  value="الجابون">الجابون</option>
                            <option  value="الجبل الأسود">الجبل الأسود</option>
                            <option  value="الجزائر">الجزائر</option>
                            <option  value="الدنمارك">الدنمارك</option>
                            <option  value="السعوديه">السعوديه</option>
                            <option  value="السلفادور">السلفادور</option>
                            <option  value="السنغال">السنغال</option>
                            <option  value="السودان">السودان</option>
                            <option  value="السويد">السويد</option>
                            <option  value="الصومال">الصومال</option>
                            <option  value="الصين">الصين</option>
                            <option  value="التشيك">التشيك</option>
                            <option  value="العراق">العراق</option>
                            <option  value="الفلبين">الفلبين</option>
                            <option  value="الكاميرون">الكاميرون</option>
                            <option  value="الكونغو">الكونغو</option>
                            <option  value="الكويت">الكويت</option>
                            <option  value="المانيا الشرقية">المانيا الشرقية</option>
                            <option  value="المانيا الغربية">المانيا الغربية</option>
                            <option  value="المانيا">المانيا</option>
                            <option  value="المجـر">المجـر</option>
                            <option  value="المغرب">المغرب</option>
                            <option  value="المكسيك">المكسيك</option>
                            <option  value="الملايو">الملايو</option>
                            <option  value="النرويج">النرويج</option>
                            <option  value="النمسا">النمسا</option>
                            <option  value="النيجر">النيجر</option>
                            <option  value="الهند">الهند</option>
                            <option  value="الولايات المتحدة الأمريكية">الولايات المتحدة الأمريكية</option>
                            <option  value="اليابان">اليابان</option>
                            <option  value="اليمن">اليمن</option>
                            <option  value="اليونان">اليونان</option>
                            <option  value="اميس">اميس</option>
                            <option  value="انجلترا">انجلترا</option>
                            <option  value="اندونسيـا">اندونسيـا</option>
                            <option  value="اوزبكستان">اوزبكستان</option>
                            <option  value="اوغندا">اوغندا</option>
                            <option  value="ايران">ايران</option>
                            <option  value="ايرلندا">ايرلندا</option>
                            <option  value="ايطاليا">ايطاليا</option>
                            <option  value="باكستان">باكستان</option>
                            <option  value="بريطانيا">بريطانيا</option>
                            <option  value="بلجيكا">بلجيكا</option>
                            <option  value="بلغاريا">بلغاريا</option>
                            <option  value="بنجلاديش">بنجلاديش</option>
                            <option  value="بنما">بنما</option>
                            <option  value="بنين">بنين</option>
                            <option  value="بوركينافاسو">بوركينافاسو</option>
                            <option  value="بورما">بورما</option>
                            <option  value="بوروندى">بوروندى</option>
                            <option  value="بوتسوانا">بوتسوانا</option>
                            <option  value="بولندا">بولندا</option>
                            <option  value="بيرو">بيرو</option>
                            <option  value="جزر القمر">جزر القمر</option>
                            <option  value="جنوب افريقيا">جنوب افريقيا</option>
                            <option  value="جنوب السودان ">جنوب السودان </option>
                            <option  value="جيبوتى">جيبوتى</option>
                            <option  value="دولة المالديف ">دولة المالديف </option>
                            <option  value="رواندا">رواندا</option>
                            <option  value="روسيا">روسيا</option>
                            <option  value="رومانيا">رومانيا</option>
                            <option  value="زامبيا">زامبيا</option>
                            <option  value="زيمبابوى">زيمبابوى</option>
                            <option  value="سلطنة بروناى">سلطنة بروناى</option>
                            <option  value="سلطنة عمان">سلطنة عمان</option>
                            <option  value="سلوفينيا">سلوفينيا</option>
                            <option  value="سنغافوره">سنغافوره</option>
                            <option  value="سوازيلاند">سوازيلاند</option>
                            <option  value="سوريا">سوريا</option>
                            <option  value="سويسرا">سويسرا</option>
                            <option  value="سيراليون">سيراليون</option>
                            <option  value="سيرلانكا">سيرلانكا</option>
                            <option  value="شيلي">شيلي</option>
                            <option  value="صربيا">صربيا</option>
                            <option  value="طاجيكستان">طاجيكستان</option>
                            <option  value="تايلاند">تايلاند</option>
                            <option  value="تايوان">تايوان</option>
                            <option  value="تركيا">تركيا</option>
                            <option  value="تشاد">تشاد</option>
                            <option  value="تشاد">تشاد</option>
                            <option  value="تشيكوسلوفاكيا">تشيكوسلوفاكيا</option>
                            <option  value="تنزانيا">تنزانيا</option>
                            <option  value="توجو">توجو</option>
                            <option  value="تونس">تونس</option>
                            <option  value="غانا">غانا</option>
                            <option  value="غينيا">غينيا</option>
                            <option  value="فرنسا">فرنسا</option>
                            <option  value="فلسطين">فلسطين</option>
                            <option  value="فنزويلا">فنزويلا</option>
                            <option  value="فنلندا">فنلندا</option>
                            <option  value="فيجي">فيجي</option>
                            <option  value="فيتنام">فيتنام</option>
                            <option  value="قبرص">قبرص</option>
                            <option  value="قطر">قطر</option>
                            <option  value="كازاخستان">كازاخستان</option>
                            <option  value="كندا">كندا</option>
                            <option  value="كوبا">كوبا</option>
                            <option  value="كوريا الجنوبية">كوريا الجنوبية</option>
                            <option  value="كوريا الشمالية">كوريا الشمالية</option>
                            <option  value="كوستاريكا">كوستاريكا</option>
                            <option  value="كوت ديفوار">كوت ديفوار</option>
                            <option  value="كولومبيا">كولومبيا</option>
                            <option  value="كينيا">كينيا</option>
                            <option  value="لبنان">لبنان</option>
                            <option  value="لكسمبورج">لكسمبورج</option>
                            <option  value="ليبيا">ليبيا</option>
                            <option  value="ليبيريا">ليبيريا</option>
                            <option  value="ليتوانيا">ليتوانيا</option>
                            <option  value="مالطا">مالطا</option>
                            <option  value="مالى">مالى</option>
                            <option  value="ماليزيا">ماليزيا</option>
                            <option  value="مدغشقر">مدغشقر</option>
                            <option  value="مصر" selected="">مصر</option>
                            <option  value="مقدونيا">مقدونيا</option>
                            <option  value="ملاوى">ملاوى</option>
                            <option  value="منغوليا">منغوليا</option>
                            <option  value="موريشيوس">موريشيوس</option>
                            <option  value="موريتانيا">موريتانيا</option>
                            <option  value="موزمبيق">موزمبيق</option>
                            <option  value="نيبال">نيبال</option>
                            <option  value="نيجيريا">نيجيريا</option>
                            <option  value="نيوزيلندا">نيوزيلندا</option>
                            <option  value="هولندا">هولندا</option>
                            <option  value="هونج كونج">هونج كونج</option>
                            <option  value="يوغوسلافيا">يوغوسلافيا</option>
                        </select>
                        <p class="error"></p>

                    </div>
                </div>
                <div class="shared-inputs wafeed">
                    <div class="input-box">
                        <label class="details"> الجنسيه</label>
                        <select id="nationality" name="nationality"  required="" >
                            <option>اختر</option>
                            <option  value=" جمهورية أفريقيا الوسطى "> جمهورية أفريقيا الوسطى </option>
                            <option  value="أذربجيان">أذربجيان</option>
                            <option  value="أوزبكستان">أوزبكستان</option>
                            <option  value="أوكرانيا">أوكرانيا</option>
                            <option  value="اثيوبيا">اثيوبيا</option>
                            <option  value="ارتريا">ارتريا</option>
                            <option  value="ارمينيا ">ارمينيا </option>
                            <option  value="اسبانيا">اسبانيا</option>
                            <option  value="استراليا">استراليا</option>
                            <option  value="استونيا">استونيا</option>
                            <option  value="اسكتلندا">اسكتلندا</option>
                            <option  value="افغانستان">افغانستان</option>
                            <option  value="الأردن">الأردن</option>
                            <option  value="الإتحاد السوفيتى">الإتحاد السوفيتى</option>
                            <option  value="الإمارات">الإمارات</option>
                            <option  value="الارجنتين">الارجنتين</option>
                            <option  value="الاتحاد الأوربى">الاتحاد الأوربى</option>
                            <option  value="الاكوادور">الاكوادور</option>
                            <option  value="البانيا">البانيا</option>
                            <option  value="البحرين">البحرين</option>
                            <option  value="البرازيل">البرازيل</option>
                            <option  value="البرتغال">البرتغال</option>
                            <option  value="الجابون">الجابون</option>
                            <option  value="الجبل الأسود">الجبل الأسود</option>
                            <option  value="الجزائر">الجزائر</option>
                            <option  value="الدنمارك">الدنمارك</option>
                            <option  value="السعوديه">السعوديه</option>
                            <option  value="السلفادور">السلفادور</option>
                            <option  value="السنغال">السنغال</option>
                            <option  value="السودان">السودان</option>
                            <option  value="السويد">السويد</option>
                            <option  value="الصومال">الصومال</option>
                            <option  value="الصين">الصين</option>
                            <option  value="التشيك">التشيك</option>
                            <option  value="العراق">العراق</option>
                            <option  value="الفلبين">الفلبين</option>
                            <option  value="الكاميرون">الكاميرون</option>
                            <option  value="الكونغو">الكونغو</option>
                            <option  value="الكويت">الكويت</option>
                            <option  value="المانيا الشرقية">المانيا الشرقية</option>
                            <option  value="المانيا الغربية">المانيا الغربية</option>
                            <option  value="المانيا">المانيا</option>
                            <option  value="المجـر">المجـر</option>
                            <option  value="المغرب">المغرب</option>
                            <option  value="المكسيك">المكسيك</option>
                            <option  value="الملايو">الملايو</option>
                            <option  value="النرويج">النرويج</option>
                            <option  value="النمسا">النمسا</option>
                            <option  value="النيجر">النيجر</option>
                            <option  value="الهند">الهند</option>
                            <option  value="الولايات المتحدة الأمريكية">الولايات المتحدة الأمريكية</option>
                            <option  value="اليابان">اليابان</option>
                            <option  value="اليمن">اليمن</option>
                            <option  value="اليونان">اليونان</option>
                            <option  value="اميس">اميس</option>
                            <option  value="انجلترا">انجلترا</option>
                            <option  value="اندونسيـا">اندونسيـا</option>
                            <option  value="اوزبكستان">اوزبكستان</option>
                            <option  value="اوغندا">اوغندا</option>
                            <option  value="ايران">ايران</option>
                            <option  value="ايرلندا">ايرلندا</option>
                            <option  value="ايطاليا">ايطاليا</option>
                            <option  value="باكستان">باكستان</option>
                            <option  value="بريطانيا">بريطانيا</option>
                            <option  value="بلجيكا">بلجيكا</option>
                            <option  value="بلغاريا">بلغاريا</option>
                            <option  value="بنجلاديش">بنجلاديش</option>
                            <option  value="بنما">بنما</option>
                            <option  value="بنين">بنين</option>
                            <option  value="بوركينافاسو">بوركينافاسو</option>
                            <option  value="بورما">بورما</option>
                            <option  value="بوروندى">بوروندى</option>
                            <option  value="بوتسوانا">بوتسوانا</option>
                            <option  value="بولندا">بولندا</option>
                            <option  value="بيرو">بيرو</option>
                            <option  value="جزر القمر">جزر القمر</option>
                            <option  value="جنوب افريقيا">جنوب افريقيا</option>
                            <option  value="جنوب السودان ">جنوب السودان </option>
                            <option  value="جيبوتى">جيبوتى</option>
                            <option  value="دولة المالديف ">دولة المالديف </option>
                            <option  value="رواندا">رواندا</option>
                            <option  value="روسيا">روسيا</option>
                            <option  value="رومانيا">رومانيا</option>
                            <option  value="زامبيا">زامبيا</option>
                            <option  value="زيمبابوى">زيمبابوى</option>
                            <option  value="سلطنة بروناى">سلطنة بروناى</option>
                            <option  value="سلطنة عمان">سلطنة عمان</option>
                            <option  value="سلوفينيا">سلوفينيا</option>
                            <option  value="سنغافوره">سنغافوره</option>
                            <option  value="سوازيلاند">سوازيلاند</option>
                            <option  value="سوريا">سوريا</option>
                            <option  value="سويسرا">سويسرا</option>
                            <option  value="سيراليون">سيراليون</option>
                            <option  value="سيرلانكا">سيرلانكا</option>
                            <option  value="شيلي">شيلي</option>
                            <option  value="صربيا">صربيا</option>
                            <option  value="طاجيكستان">طاجيكستان</option>
                            <option  value="تايلاند">تايلاند</option>
                            <option  value="تايوان">تايوان</option>
                            <option  value="تركيا">تركيا</option>
                            <option  value="تشاد">تشاد</option>
                            <option  value="تشاد">تشاد</option>
                            <option  value="تشيكوسلوفاكيا">تشيكوسلوفاكيا</option>
                            <option  value="تنزانيا">تنزانيا</option>
                            <option  value="توجو">توجو</option>
                            <option  value="تونس">تونس</option>
                            <option  value="غانا">غانا</option>
                            <option  value="غينيا">غينيا</option>
                            <option  value="فرنسا">فرنسا</option>
                            <option  value="فلسطين">فلسطين</option>
                            <option  value="فنزويلا">فنزويلا</option>
                            <option  value="فنلندا">فنلندا</option>
                            <option  value="فيجي">فيجي</option>
                            <option  value="فيتنام">فيتنام</option>
                            <option  value="قبرص">قبرص</option>
                            <option  value="قطر">قطر</option>
                            <option  value="كازاخستان">كازاخستان</option>
                            <option  value="كندا">كندا</option>
                            <option  value="كوبا">كوبا</option>
                            <option  value="كوريا الجنوبية">كوريا الجنوبية</option>
                            <option  value="كوريا الشمالية">كوريا الشمالية</option>
                            <option  value="كوستاريكا">كوستاريكا</option>
                            <option  value="كوت ديفوار">كوت ديفوار</option>
                            <option  value="كولومبيا">كولومبيا</option>
                            <option  value="كينيا">كينيا</option>
                            <option  value="لبنان">لبنان</option>
                            <option  value="لكسمبورج">لكسمبورج</option>
                            <option  value="ليبيا">ليبيا</option>
                            <option  value="ليبيريا">ليبيريا</option>
                            <option  value="ليتوانيا">ليتوانيا</option>
                            <option  value="مالطا">مالطا</option>
                            <option  value="مالى">مالى</option>
                            <option  value="ماليزيا">ماليزيا</option>
                            <option  value="مدغشقر">مدغشقر</option>
                            <option  value="مصر" selected="">مصر</option>
                            <option  value="مقدونيا">مقدونيا</option>
                            <option  value="ملاوى">ملاوى</option>
                            <option  value="منغوليا">منغوليا</option>
                            <option  value="موريشيوس">موريشيوس</option>
                            <option  value="موريتانيا">موريتانيا</option>
                            <option  value="موزمبيق">موزمبيق</option>
                            <option  value="نيبال">نيبال</option>
                            <option  value="نيجيريا">نيجيريا</option>
                            <option  value="نيوزيلندا">نيوزيلندا</option>
                            <option  value="هولندا">هولندا</option>
                            <option  value="هونج كونج">هونج كونج</option>
                            <option  value="يوغوسلافيا">يوغوسلافيا</option>
                        </select>    
                        <p class="error"></p>                
                    </div>
                </div>
               
                
              
          
                <div class="shared-inputs">
                    <div class="input-box">
                        <label class="details"> تاريخ الميلاد</label>
                        <input  id="Date_of_birth" type="date" required="required" name="Date_of_birth" value="" data-sider-insert-id="578f4ed8-6358-406a-9b78-3cb9c23c8ef7" data-sider-select-id="95f49517-14ca-43f5-aa06-ba500bb10ad0">
                        <p class="error"></p>
                    </div>
                </div>
              
                <div class="shared-inputs">
                    <div class="input-box">
                        <label class="details"> محل الميلاد</label>
                        <select id="Place_of_birth" name="Place_of_birth"  required="">
                            <option>اختر</option>
                            <option value="خارج مصر">خارج مصر</option>
                                <option value="القاهره">القاهره</option>
                                <option value="دمياط">دمياط</option>
                                <option value="الدقهلية">الدقهلية</option>
                                <option value="الشرقيه">الشرقيه</option>
                                <option value="القليوبيه">القليوبيه</option>
                                <option value="كفرالشيخ">كفرالشيخ</option>
                                <option value="الغربيه">الغربيه</option>
                                <option value="المنوفيه">المنوفيه</option>
                                <option value="البحيرة">البحيرة</option>
                                <option value="الاسماعيلية">الاسماعيلية</option>
                                <option value="الاسكندريه">الاسكندريه</option>
                                <option value="الجيزه">الجيزه</option>
                                <option value="بنى سويف">بنى سويف</option>
                                <option value="الفيوم">الفيوم</option>
                                <option value="المنيا">المنيا</option>
                                <option value="اسيوط">اسيوط</option>
                                <option value="سوهاج">سوهاج</option>
                                <option value="قنــا">قنــا</option>
                                <option value="اسوان">اسوان</option>
                                <option value="الاقصـر">الاقصـر</option>
                                <option value="بورسعيد">بورسعيد</option>
                                <option value="البحر الاحمر">البحر الاحمر</option>
                                <option value="الوادى الجديد">الوادى الجديد</option>
                                <option value="مرسى مطروح">مرسى مطروح</option>
                                <option value="شمال سيناء">شمال سيناء</option>
                                <option value="جنوب سيناء">جنوب سيناء</option>
                                <option value="سيناء">سيناء</option>
                                <option value="السويس">السويس</option>
                        </select>
                        <p class="error"></p>
                    </div>

                </div>
              
                <div class="shared-inputs">
                    <div class="input-box">
                        <label class="details"> النوع</label>
                        <select id="gender" name="gender" class="cmbRequired form-control" required="">
                            <option>اختر</option>
                            <option value="ذكر">ذكر</option>
                            <option value="أنثى">أنثى</option>
                       </select>
                       <p class="error"></p>
                    </div>
                </div>
              
                <div class="shared-inputs">
                    <div class="divReligion input-box">
                        <label class="details"> الديانه</label>
                        <select id="Religion" name="Religion" class="cmbRequired form-control" required="">
                            <option>اختر</option>
                            <option value="مسلم">مسلم</option>
                            <option value="مسيحى">مسيحى</option>
                        </select>
                        <p class="error"></p>
                    </div>
                </div>
               
                <div class="shared-inputs">
                    <div class="input-box">
                        <label  class="details"> محل الاقامه</label>
                        <select id="stay" name="residence"  required="" >
                            <option>اختر</option>
                            <option  value=" جمهورية أفريقيا الوسطى "> جمهورية أفريقيا الوسطى </option>
                            <option  value="أذربجيان">أذربجيان</option>
                            <option  value="أوزبكستان">أوزبكستان</option>
                            <option  value="أوكرانيا">أوكرانيا</option>
                            <option  value="اثيوبيا">اثيوبيا</option>
                            <option  value="ارتريا">ارتريا</option>
                            <option  value="ارمينيا ">ارمينيا </option>
                            <option  value="اسبانيا">اسبانيا</option>
                            <option  value="استراليا">استراليا</option>
                            <option  value="استونيا">استونيا</option>
                            <option  value="اسكتلندا">اسكتلندا</option>
                            <option  value="افغانستان">افغانستان</option>
                            <option  value="الأردن">الأردن</option>
                            <option  value="الإتحاد السوفيتى">الإتحاد السوفيتى</option>
                            <option  value="الإمارات">الإمارات</option>
                            <option  value="الارجنتين">الارجنتين</option>
                            <option  value="الاتحاد الأوربى">الاتحاد الأوربى</option>
                            <option  value="الاكوادور">الاكوادور</option>
                            <option  value="البانيا">البانيا</option>
                            <option  value="البحرين">البحرين</option>
                            <option  value="البرازيل">البرازيل</option>
                            <option  value="البرتغال">البرتغال</option>
                            <option  value="الجابون">الجابون</option>
                            <option  value="الجبل الأسود">الجبل الأسود</option>
                            <option  value="الجزائر">الجزائر</option>
                            <option  value="الدنمارك">الدنمارك</option>
                            <option  value="السعوديه">السعوديه</option>
                            <option  value="السلفادور">السلفادور</option>
                            <option  value="السنغال">السنغال</option>
                            <option  value="السودان">السودان</option>
                            <option  value="السويد">السويد</option>
                            <option  value="الصومال">الصومال</option>
                            <option  value="الصين">الصين</option>
                            <option  value="التشيك">التشيك</option>
                            <option  value="العراق">العراق</option>
                            <option  value="الفلبين">الفلبين</option>
                            <option  value="الكاميرون">الكاميرون</option>
                            <option  value="الكونغو">الكونغو</option>
                            <option  value="الكويت">الكويت</option>
                            <option  value="المانيا الشرقية">المانيا الشرقية</option>
                            <option  value="المانيا الغربية">المانيا الغربية</option>
                            <option  value="المانيا">المانيا</option>
                            <option  value="المجـر">المجـر</option>
                            <option  value="المغرب">المغرب</option>
                            <option  value="المكسيك">المكسيك</option>
                            <option  value="الملايو">الملايو</option>
                            <option  value="النرويج">النرويج</option>
                            <option  value="النمسا">النمسا</option>
                            <option  value="النيجر">النيجر</option>
                            <option  value="الهند">الهند</option>
                            <option  value="الولايات المتحدة الأمريكية">الولايات المتحدة الأمريكية</option>
                            <option  value="اليابان">اليابان</option>
                            <option  value="اليمن">اليمن</option>
                            <option  value="اليونان">اليونان</option>
                            <option  value="اميس">اميس</option>
                            <option  value="انجلترا">انجلترا</option>
                            <option  value="اندونسيـا">اندونسيـا</option>
                            <option  value="اوزبكستان">اوزبكستان</option>
                            <option  value="اوغندا">اوغندا</option>
                            <option  value="ايران">ايران</option>
                            <option  value="ايرلندا">ايرلندا</option>
                            <option  value="ايطاليا">ايطاليا</option>
                            <option  value="باكستان">باكستان</option>
                            <option  value="بريطانيا">بريطانيا</option>
                            <option  value="بلجيكا">بلجيكا</option>
                            <option  value="بلغاريا">بلغاريا</option>
                            <option  value="بنجلاديش">بنجلاديش</option>
                            <option  value="بنما">بنما</option>
                            <option  value="بنين">بنين</option>
                            <option  value="بوركينافاسو">بوركينافاسو</option>
                            <option  value="بورما">بورما</option>
                            <option  value="بوروندى">بوروندى</option>
                            <option  value="بوتسوانا">بوتسوانا</option>
                            <option  value="بولندا">بولندا</option>
                            <option  value="بيرو">بيرو</option>
                            <option  value="جزر القمر">جزر القمر</option>
                            <option  value="جنوب افريقيا">جنوب افريقيا</option>
                            <option  value="جنوب السودان ">جنوب السودان </option>
                            <option  value="جيبوتى">جيبوتى</option>
                            <option  value="دولة المالديف ">دولة المالديف </option>
                            <option  value="رواندا">رواندا</option>
                            <option  value="روسيا">روسيا</option>
                            <option  value="رومانيا">رومانيا</option>
                            <option  value="زامبيا">زامبيا</option>
                            <option  value="زيمبابوى">زيمبابوى</option>
                            <option  value="سلطنة بروناى">سلطنة بروناى</option>
                            <option  value="سلطنة عمان">سلطنة عمان</option>
                            <option  value="سلوفينيا">سلوفينيا</option>
                            <option  value="سنغافوره">سنغافوره</option>
                            <option  value="سوازيلاند">سوازيلاند</option>
                            <option  value="سوريا">سوريا</option>
                            <option  value="سويسرا">سويسرا</option>
                            <option  value="سيراليون">سيراليون</option>
                            <option  value="سيرلانكا">سيرلانكا</option>
                            <option  value="شيلي">شيلي</option>
                            <option  value="صربيا">صربيا</option>
                            <option  value="طاجيكستان">طاجيكستان</option>
                            <option  value="تايلاند">تايلاند</option>
                            <option  value="تايوان">تايوان</option>
                            <option  value="تركيا">تركيا</option>
                            <option  value="تشاد">تشاد</option>
                            <option  value="تشاد">تشاد</option>
                            <option  value="تشيكوسلوفاكيا">تشيكوسلوفاكيا</option>
                            <option  value="تنزانيا">تنزانيا</option>
                            <option  value="توجو">توجو</option>
                            <option  value="تونس">تونس</option>
                            <option  value="غانا">غانا</option>
                            <option  value="غينيا">غينيا</option>
                            <option  value="فرنسا">فرنسا</option>
                            <option  value="فلسطين">فلسطين</option>
                            <option  value="فنزويلا">فنزويلا</option>
                            <option  value="فنلندا">فنلندا</option>
                            <option  value="فيجي">فيجي</option>
                            <option  value="فيتنام">فيتنام</option>
                            <option  value="قبرص">قبرص</option>
                            <option  value="قطر">قطر</option>
                            <option  value="كازاخستان">كازاخستان</option>
                            <option  value="كندا">كندا</option>
                            <option  value="كوبا">كوبا</option>
                            <option  value="كوريا الجنوبية">كوريا الجنوبية</option>
                            <option  value="كوريا الشمالية">كوريا الشمالية</option>
                            <option  value="كوستاريكا">كوستاريكا</option>
                            <option  value="كوت ديفوار">كوت ديفوار</option>
                            <option  value="كولومبيا">كولومبيا</option>
                            <option  value="كينيا">كينيا</option>
                            <option  value="لبنان">لبنان</option>
                            <option  value="لكسمبورج">لكسمبورج</option>
                            <option  value="ليبيا">ليبيا</option>
                            <option  value="ليبيريا">ليبيريا</option>
                            <option  value="ليتوانيا">ليتوانيا</option>
                            <option  value="مالطا">مالطا</option>
                            <option  value="مالى">مالى</option>
                            <option  value="ماليزيا">ماليزيا</option>
                            <option  value="مدغشقر">مدغشقر</option>
                            <option  value="مصر" selected="">مصر</option>
                            <option  value="مقدونيا">مقدونيا</option>
                            <option  value="ملاوى">ملاوى</option>
                            <option  value="منغوليا">منغوليا</option>
                            <option  value="موريشيوس">موريشيوس</option>
                            <option  value="موريتانيا">موريتانيا</option>
                            <option  value="موزمبيق">موزمبيق</option>
                            <option  value="نيبال">نيبال</option>
                            <option  value="نيجيريا">نيجيريا</option>
                            <option  value="نيوزيلندا">نيوزيلندا</option>
                            <option  value="هولندا">هولندا</option>
                            <option  value="هونج كونج">هونج كونج</option>
                            <option  value="يوغوسلافيا">يوغوسلافيا</option>
                        </select>
                        <p class="error"></p>
    
                    </div>
                </div>
              
                <div class="shared-inputs">
                    <div class="input-box">
                        <label class="details"> العنوان بالتفصيل</label>
                        <input id="address" type="text" name="address" value="">
                        <p class="error"></p>
                    </div>
                   
                </div>
             
                <div class="shared-inputs">
                    <div class="input-box">
                        <label class="details">  البريد الالكترونى</label>
                        <input  id="email" type="email" name="email" value="" dir="ltr" data-sider-insert-id="e9d74266-ecfa-46a8-8417-73edcbf8acff">
                        <p class="error"></p>
                    </div>
                    
                </div>
               
                <div class="shared-inputs">
                    <div class="input-box">
                        <label class="details">  التليفون</label>
                        <input  id="contact_info" type="text" name="contact_info" value="" data-sider-insert-id="0c31058d-cd44-40b0-af2f-6baac243f963">
                        <p class="error"></p>
                    </div>
                    
                </div>
               
                <div class="shared-inputs">
                    <div class="input-box">
                        <label  class="details">  الموبايل</label>
                        <input  id="phone" type="text" name="phone" value="">
                        <p class="error"></p>
                    </div>
                     </div>
                     <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  اسم الاب</label>
                            <input id="father_name" name="Father_name" type="text" placeholder="الاسم رباعى باللغه العربيه">
                            <p class="error"></p>
                        </div>
                     </div>
                    
                 <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  الرقم القومى للاب</label>
                            <input type="text" id="Father_id"  name="Father_id">
                            <p class="error"></p>
                        </div>
                     </div>
                     
                 <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  تليفون الاب</label>
                            <input type="text" id="father_telephone" name="Father_phone">
                            <p class="error"></p>
                        </div>
                     </div>
                 <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  وظيفه الاب</label>
                            <input type="text" id="father_work" name="father_job">
                            <p class="error"></p>
                        </div>
                     </div>
                    
                <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  اسم ولى الامر</label>
                            <input id="Guardian_name" type="text" placeholder="الاسم رباعى باللغة العربية" name="Guardian_Name" value="">                    
                            <p class="error"></p>
                        </div>
                     </div>
                   
              <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  الرقم القومى لولى الامر</label>
                            <input  id="Guardian_id" type="text" name="Guardian_id" value="" maxlength="14">
                            <p class="error"></p>
                        </div>
                     </div>
                     
             <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  تليفون ولى الامر</label>
                            <input  id="Father_phone" type="text" name="Guardian_Phone" value="">
                            <p class="error"></p>
                        </div>
                     </div>
                    
             <div class="shared-inputs local">
                        <div class="input-box">
                            <span class="details">صله ولى الأمر</span>
                            <input  id="father_job" type="text" name="Guardian_relationship" value="">
                            <p class="error"></p>
                        </div>
                     </div>
             <div class="shared-inputs local">
                <div class="input-box">
                    <span class="details">وظيفة ولى الأمر</span>
                    <input  id="Guardian_jop" type="text" name="Guardian_jop" value="">
                    <p class="error"></p>
                </div>
             </div>
                     
             <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  حاله الوالدين</label>
                            <select id="ParentsState" name="ParentsState" class="cmbRequired form-control">
                                <option value="">اختر</option>
                                <option value="وفاه الوالد">وفاه الوالد</option>
                                <option value="وفاة الوالدين">وفاة الوالدين</option>
                                <option value="انفصال الوالدين">انفصال الوالدين</option>
                            </select>
                            <p class="error"></p>
                        </div>
                     </div>
                    
                     <div class="shared-inputs new-data">
                        <div class="input-box">
                            <label>مجموع الثانويه العامه</label>
                            <input type="text" id="high_school_degree" name="Total_high_school">
                            <p class="error"></p>
                        </div>
                        <div class="input-box">
                            <label>نسبه الثانويه العامه</label>
                            <input type="text" id="high_school_gpa" name="High_school_percentage">
                            <span>%</span>
                            <p class="error"></p>
                        </div>
                     </div>
                     <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  السكن ف الاعوام الماضيه</label>
                            <select id="HNPYEARS" name="HNPYEARS" class="cmbRequired form-control">
                                <option value="">اختر</option>
                                <option value="قديم"> قديم</option>
                                <option value="مستجد">مستجد </option>
                            </select>
                            <p class="error"></p>
                        </div>
                     </div>
                     
                     <div class="shared-inputs local">
                        <div class="input-box">
                            <label class="details">  نوع السكن </label>
                            <select id="hostelfood" name="hostelfood" class="cmbRequired form-control">
                                <option value="">اختر</option>
                                <option value="مع الطعام">سكن بتغذيه</option>
                                <option value="بدون طعام"> سكن بدون تغذيه</option>
                            </select>
                        </div>
                        <p class="error"></p>
                     </div>
                     
            
          <div class="shared-inputs">
                        <div class="input-box">
                            <label class="details">كلمة المرور</label>
                            <input  id="Pwd" type="password" required="required" name="Pwd" value="">
                            <p class="error"></p>
                        </div>
                        </div>
          <div class="shared-inputs">
                        <div class="input-box">
                            <label class="details">تأكيد كلمة المرور</label>
                            <input id="Confirm_Pwd" type="password" required="required" name="Confirm_Pwd" value="">
                            <p class="error"></p>
                         </div>
                         </div>
         
       
       
                   
          <div class="shared-inputs">
                        <div>
                            <h2>ملاحظات هامه</h2>
                            <ul>
                                <li>التقدم للمدن الجامعية من خلال استمارة التقديم الالكترونى مجانى بالكامل</li>
                                <li>يجب الاحتفاظ بكلمة المرور لأهميتها فى تعديل بياناتك كما سيتم استخدامها لاحقا عند إقامتك بالمدينة</li>
                                <li>لوحظ أن العديد من الطلاب يختارون السكن المميز ويجب الإشارة بأن السكن المميز له تكلفة عالية بالنسبة للسكن العادى</li>
                                <li>يجب اختيار الجامعه والنوع (ذكر/ انثى) لتظهر انواع السكن المميز</li>
                                <li>ذوى الاحتياجات الخاصة لا يدخل فى التنسيق</li>
                            </ul>
                        </div>
                        <div style="display:flex;">
                           
                                <input  type="checkbox" id="instruction" class="instrctCnfrm">
                            <label>أقر بأن البيانات (محل الإقامة - التقدير - الفرقة/الكلية) صحيحة طبقاً للأوراق الرسمية على أن أقدم هذه الأوراق عند حضوري للمدينة في حالة القبول وإذا ثبت أي خطأ في البيانات يتم تحويلي للشئون القانونية وفصلي نهائياً من المدينة</label>
                        
                            
                            <p class="error last"></p>
                        </div>
                            <button type="submit" id="reserve-btn">تسجيل طلب الالتحاق</button>
                        </div>
            </form>
        </div>  
    </main>
   
    <script src="../webs_home/js/sbmtFrmVldtn.js"></script>
    <script src="../webs_home/js/navigat.js"></script>
</body>
</html>