<?php
session_start();
require_once('../includes/config.inc.php');

// Validate session and check if National ID is set
if (!isset($_SESSION['National_id'])) {
    die("Unauthorized access");
}

$national_id = $_SESSION['National_id'];

// Fetch student details based on National ID
$stmt = $conn->prepare("SELECT * FROM students WHERE National_id = ?");
$stmt->bind_param("s", $national_id);
$stmt->execute();
$result = $stmt->get_result();

if ($_SESSION['status'] == 'approved') {
    $price_with_food = 500.00;
    $price_without_food = 350.00;
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الدفع</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <h1>بوابة الدفع</h1>
        <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col__box">
            <h5>الطالب: <?php echo htmlspecialchars($row['first_name']); ?></h5>
            <h5>الرقم القومي: <?php echo htmlspecialchars($row['National_id']); ?></h5>
            <h2>أسعار السكن الجامعي:</h2>
            <ul>
                <li>السعر مع الطعام: <?php echo htmlspecialchars($price_with_food); ?> جنيه مصري</li>
                <li>السعر بدون طعام: <?php echo htmlspecialchars($price_without_food); ?> جنيه مصري</li>
            </ul>
            <form class="paypal" action="request.php" method="post" id="paypal_form">
                <input type="hidden" name="National_id" value="<?php echo htmlspecialchars($row['National_id']); ?>">
                <input type="hidden" name="currency_code" value="USD">
                <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($row['first_name']); ?>">
                <input type="submit" name="submit" value="ادفع الآن" class="btn__default">
            </form>
        </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
<?php
use PayPal\Api\Amount;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Api\ItemList;

require 'config.php';

// Validate and process payment
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Unauthorized access");
}

// Validate required fields
if (empty($_POST['National_id']) || empty($_POST['currency_code']) || empty($_POST['first_name'])) {
    die("Missing required data");
}

$payer = new Payer();
$payer->setPaymentMethod('paypal');

// Set payment details
$currency = 'USD';
$item_qty = 1;
$student_name = $_POST['first_name'];
$item_code = $_POST['National_id'];
$amountPayable = 500.00; // Assuming a fixed amount for demonstration

$description = 'Paypal transaction';
$invoiceNumber = uniqid();
$my_items = array(
    array('name' => $student_name, 'quantity' => $item_qty, 'price' => $amountPayable, 'sku' => $item_code, 'currency' => $currency)
);

$amount = new Amount();
$amount->setCurrency($currency)
    ->setTotal($amountPayable);

$items = new ItemList();
$items->setItems($my_items);

$transaction = new Transaction();
$transaction->setAmount($amount)
    ->setDescription($description)
    ->setInvoiceNumber($invoiceNumber)
    ->setItemList($items);

$redirectUrls = new RedirectUrls();
$redirectUrls->setReturnUrl($paypalConfig['return_url'])
    ->setCancelUrl($paypalConfig['cancel_url']);

$payment = new Payment();
$payment->setIntent('sale')
    ->setPayer($payer)
    ->setTransactions([$transaction])
    ->setRedirectUrls($redirectUrls);

try {
    $payment->create($apiContext);
} catch (Exception $e) {
    die('Unable to create payment: ' . $e->getMessage());
}

header('location:' . $payment->getApprovalLink());
exit();
?>
