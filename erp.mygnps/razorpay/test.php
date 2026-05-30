<?php

echo "Access Denied!";
exit;

$payload = '{
    "event": "payment.authorized",
    "payload": {
        "payment": {
            "entity":{
                "id": "pay_Qnmho34DtJvunu",
                "amount": 1159002
            }
        }
    }
}';

        $webhook_secret = 'MYS3cr3tK3y2025!';

        $signature = hash_hmac('sha256', $payload, $webhook_secret);

        echo $signature;







?>