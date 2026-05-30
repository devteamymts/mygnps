<?php
// Include the Razorpay PHP library

require('config.php');
require('database.php');
require('razorpay-php/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$api = new Api($key_id, $key_secret);

// Read and parse the webhook payload
$payload = file_get_contents("php://input");
$headers = getallheaders();
$signature = $headers['X-Razorpay-Signature'] ?? '';

// Step 1: Verify Razorpay signature
try {

    $api->utility->verifyWebhookSignature($payload, $signature, $webhook_secret);

    $conn->log_data(
    "SUCCESS",
    "Signature",
    json_encode([
        "header" => $headers,
        "body" => $payload
    ])
    );

} catch (SignatureVerificationError $e) {
    http_response_code(400);

    $conn->log_data(
    "FAILURE",
    "Signature",
    json_encode([
        "header" => $headers,
        "body" => $payload
    ])
    );

    echo 'Signature verification failed';
    exit;
}

// Step 2: Decode payload
$data = json_decode($payload, true);
$event = $data['event'] ?? '';

if ($event === 'payment.authorized') {
    $paymentId = $data['payload']['payment']['entity']['id'];
    $amount = $data['payload']['payment']['entity']['amount'];
    $fee = $data['payload']['payment']['entity']['fee'];
    $capture_amount = ($amount - $fee);

    try {

        // Optional: Check DB if already captured

        // Step 3: Capture the payment
        $payment = $api->payment->fetch($paymentId);
        $payment->capture(['amount' => $capture_amount, 'currency' => 'INR']);

        $conn->log_data(
        "SUCCESS",
        "Webhook Capture",
        json_encode([
            "header" => $headers,
            "body" => $payload
        ])
        );

        // Step 4: Save payment status to your database

        // savePayment($paymentId, 'captured', $amount);

        http_response_code(200);
        echo 'Payment captured';
    } catch (Exception $e) {
        // Log error for debugging
        //error_log('Razorpay capture failed: ' . $e->getMessage());

        $conn->log_data(
        "FAILURE",
        "Webhook Capture",
        json_encode([
            "header" => $headers,
            "body" => $payload,
            "error_code" => $e->getMessage()
        ])
        );

        http_response_code(500);
        echo 'Failed to capture';
    }
} else {

        $conn->log_data(
        "FAILURE",
        "Webhook Capture",
        json_encode([
            "header" => $headers,
            "body" => $payload,
            "error_code" => "EVENT NOT HANDLED"
        ])
        );

    http_response_code(500);
    echo 'Event not handled';
}