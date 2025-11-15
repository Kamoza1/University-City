<?php
require_once "config.inc.php";

// قراءة بيانات POST من PayPal
$raw_post_data = file_get_contents('php://input');
$raw_post_array = explode('&', $raw_post_data);
$myPost = array();
foreach ($raw_post_array as $keyval) {
    $keyval = explode('=', $keyval);
    if (count($keyval) == 2) {
        $myPost[$keyval[0]] = urldecode($keyval[1]);
    }
}

// قراءة رسالة IPN المرسلة من PayPal وإضافة 'cmd=_notify-validate' في البداية
$req = 'cmd=_notify-validate';
foreach ($myPost as $key => $value) {
    $value = urlencode($value);
    $req .= "&$key=$value";
}

// إرسال بيانات IPN مرة أخرى إلى PayPal للتحقق من صحة بيانات IPN
$ch = curl_init('https://www.paypal.com/cgi-bin/webscr');
curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
curl_setopt($ch, CURLOPT_FORBID_REUSE, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Connection: Close'));
$response = curl_exec($ch);
curl_close($ch);

// فحص نتيجة التحقق من IPN واتخاذ الإجراء المناسب
if (strcmp($response, "VERIFIED") == 0) {
    // تم التحقق من IPN
    $national_id = $myPost['custom']; // نفترض أن National_id مرسل كحقل مخصص
    $payment_status = $myPost['payment_status'];
    $txn_id = $myPost['txn_id'];
    $payment_amount = $myPost['mc_gross'];
    $payment_currency = $myPost['mc_currency'];

    // التحقق من أن حالة الدفع هي "مكتملة"
    if ($payment_status == "Completed") {
        // تحديث قاعدة البيانات لتعكس أن الطالب قد دفع
        $sql = "UPDATE students SET payment_status = 'paid', txn_id = ? WHERE National_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $txn_id, $national_id);
        $stmt->execute();
        $stmt->close();
    }
} elseif (strcmp($response, "INVALID") == 0) {
    // IPN غير صالح
    error_log("Invalid IPN: $req");
}

$conn->close();
?>
