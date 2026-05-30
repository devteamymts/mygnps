<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Spreadsheet {

    public function __construct() {
        // Register the PhpSpreadsheet autoloader manually
        spl_autoload_register([$this, 'spreadsheet_autoloader']);
    }

    private function spreadsheet_autoloader($class) {
        // Handle PhpSpreadsheet
        if (strpos($class, 'PhpOffice\\PhpSpreadsheet\\') === 0) {
            $base_dir = APPPATH . 'libraries/PhpSpreadsheet/';
            $relative_class = substr($class, strlen('PhpOffice\\PhpSpreadsheet\\'));
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
            if (file_exists($file)) require $file;
        }

        // Handle PSR Simple Cache
        if (strpos($class, 'Psr\\SimpleCache\\') === 0) {
            $base_dir = APPPATH . 'libraries/Psr/SimpleCache/';
            $relative_class = substr($class, strlen('Psr\\SimpleCache\\'));
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
            if (file_exists($file)) require $file;
        }
    }
}
