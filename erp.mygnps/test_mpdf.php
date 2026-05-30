<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/vendor/autoload.php';

try {
    $mpdf = new \Mpdf\Mpdf(); // modern syntax
    $mpdf->WriteHTML('<h1 style="color: green;">mPDF 8 is working!</h1><p>PHP 8.1 compatible version.</p>');
    $mpdf->Output(__DIR__ . '/output.pdf', \Mpdf\Output\Destination::FILE);
    echo "✅ PDF generated successfully: " . __DIR__ . "/output.pdf\n";
} catch (Exception $e) {
    echo "❌ mPDF Error: " . $e->getMessage() . "\n";
}

