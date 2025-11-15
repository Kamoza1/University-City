<?php
require 'autoload.php';
require_once '../includes/config.inc.php';

use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;
if (isset($_GET['success']) && $_GET['success'] == 'false') {
    $token = isset($_GET['token']) ? $_GET['token'] : '';
}
    
    // Log or display the error message
    error_log("PayPal transaction failed. Token: " . $token);
    echo "Transaction failed. Please try again.";

$paymentId = $_GET['paymentId'];
$payment = Payment::get($paymentId, $apiContext);

$execution = new PaymentExecution();
$execution->setPayerId($_GET['PayerID']);

try {
    // Take the payment
    $payment->execute($execution, $apiContext);

    try {
        $db = new mysqli($dbConfig['host'], $dbConfig['username'], $dbConfig['password'], $dbConfig['name']);

        $payment = Payment::get($paymentId, $apiContext);

        $data = [
            'National_id' => $payment->transactions[0]->item_list->items[0]->sku,
            'transaction_id' => $payment->getId(),
            'payment_amount' => $payment->transactions[0]->amount->total,
            'currency_code'     => $payment->transactions[0]->amount->currency,
            'payment_status' => $payment->getState(),
            'invoice_id'    => $payment->transactions[0]->invoice_number,
            'student_name' => $payment->transactions[0]->item_list->items[0]->name,
			'description' => $payment->transactions[0]->description,
        ];
        if (addPayment($data) !== false && $data['payment_status'] === 'approved') {
            // Payment successfully added, redirect to the payment complete page.
			$inserids =$db->insert_id;
            header("location:http://localhost/Paypal/PaypalSuccess.php?payid=$inserids");
            exit(1);
        } else {
            // Payment failed
			header("location:http://localhost/Paypal/PaypalFailed.php");
             exit(1);
        }

    } catch (Exception $e) {
        // Failed to retrieve payment from PayPal

    }

} catch (Exception $e) {
    // Failed to take payment

}

/**
 * Add payment to database
 *
 * @param array $data Payment data
 * @return int|bool ID of new payment or false if failed
 */
function addPayment($data)
{
    global $db;

    if (is_array($data)) {
		//'isdsssss' --- i - integer, d - double, s - string, b - BLOB
        $stmt = $db->prepare('INSERT INTO `payments` (National_id ,transaction_id, payment_amount,currency_code, payment_status, invoice_id, student_name,application_status) VALUES(?, ?, ?, ?, ?, ?, ?, ?,?)');
        $stmt->bind_param(
            'isdsssss',
            $data['National_id'],
            $data['transaction_id'],
            $data['payment_amount'],
            $data['currency_code'],
            $data['payment_status'],
            $data['invoice_id'],
            $data['student_name'],
            $data['application_status'],
        date('Y-m-d H:i:s') 
        );
        $stmt->execute();
        $stmt->close();
		
        return $db->insert_id;
    }

    return false;
}
?>
