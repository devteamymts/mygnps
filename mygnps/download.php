<?php

if(isset($_POST['fetch_tc'])) {


    try {

    $url = "https://thesynergysoft.com/admin/transfercertificate/generatemultiple";

    $data = [
        'data' => json_encode([['admission_no' => $_POST['admission_no']]]),
        'certificate_id' => $_POST['certificate_id']
    ];
// print_r($data);die;
    $token = "9f6a4a82-1247-4d9f-843e-7c7d6e60be13";

    $headers = [
        "Authorization: Bearer $token",
        "Accept: text/html"  // Important: tells the server you expect HTML
    ];
    
    // phpinfo();die;  
  
    error_reporting(E_ALL);
     ini_set('display_errors', 1);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true); // POST method
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Form-encoded data

    // Optional: skip SSL check if needed (not recommended for production)
    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);

    if (curl_errno($ch)) 
    {
        throw new Exception('Error: ' . curl_error($ch));
    } else 
    {
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Get HTTP status code

    if ($httpCode >= 200 && $httpCode < 300) {
        // Output the HTML content
        echo $response;
        curl_close($ch);
        exit;

    } else {
        throw new Exception($response);
    }
    }

    }
    catch(Exception $e)
    {
        echo $e->getMessage();
        http_response_code(400);
        exit;
    }
}

if(isset($_REQUEST["file"])){
    // Get parameters
    $file = urldecode($_REQUEST["file"]); // Decode URL-encoded string
    $filepath = "admin/uploads/" . $file;
    
    // Process download
    if(file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        flush(); // Flush system output buffer
        readfile($filepath);
        exit;
    }
}

echo 'Access Denied!';
http_response_code(401);
?>