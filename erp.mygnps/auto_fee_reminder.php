<?php
$loginUrl = "https://erp.mygnps.com/site/login";
$secretUrl = "https://erp.mygnps.com/admin/transaction/sendFeeRemainders/MY_SECRET_KEY_123";

$cookieFile = __DIR__ . '/cookie.txt';

// Step 1: Login
$ch = curl_init($loginUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'username' => 'vikas@mygnps.com',
    'password' => 'vikas1710$L111'
]));
curl_exec($ch);

// Step 2: Access protected URL
curl_setopt($ch, CURLOPT_URL, $secretUrl);
curl_setopt($ch, CURLOPT_POST, false);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

$response = curl_exec($ch);
curl_close($ch);

file_put_contents(__DIR__ . '/auto_fee_log.txt', date('Y-m-d H:i:s') . " => " . strip_tags($response) . PHP_EOL, FILE_APPEND);

echo "Script executed ✅\n";
?>
