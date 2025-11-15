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
