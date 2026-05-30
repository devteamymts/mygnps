<?php

// Include the Razorpay PHP library

require('config.php');
require('database.php');
require('razorpay-php/Razorpay.php');

use Razorpay\Api\Api;

$api = new \Razorpay\Api\Api($key_id, $key_secret);

// Last 300 payments
$allPayments = [];

for ($i = 0; $i < 3; $i++) {
    $response = $api->payment->all([
        'count' => 100,
        'skip' => $i * 100
    ]);

    $allPayments = array_merge($allPayments, $response->items);
}

foreach($allPayments as $payment){

    if($payment->status == 'authorized'){

        try {
            // You can optionally pass amount (in paise) here, or it will capture full
            $captured = $api->payment->fetch($payment->id)->capture([
                'amount' => $payment->amount // in paise
            ]);
            
            $conn->log_data(
            "SUCCESS",
            "Capture",
            json_encode([
                "id" => $payment->id,
                "amount"=> $payment->amount,
                "status" => $payment->status
            ])
            );

        } catch (\Exception $e) {
            
            $conn->log_data(
            "FAILURE",
            "Capture",
            json_encode([
                "id" => $payment->id,
                "amount"=> $payment->amount,
                "status" => $payment->status,
                "error_code" => $e->getMessage()
            ])
            );

        }

    }

}

http_response_code(200);
echo "Successfully Executed";

//echo '<pre>'; print_r($allPayments);

?>