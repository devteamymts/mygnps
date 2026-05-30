<?php

DEFINE('BASEPATH', '');
DEFINE('ENVIRONMENT', 'production');

require(dirname(__FILE__, 2) . '/application/config/database.php');

class Database {

    private $host;
    private $username;
    private $password;
    private $database;
    private $conn;

    public function __construct($host, $username, $password, $database){

        $this->conn = new mysqli($host, $username, $password, $database);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

    }

    public function __destruct()
    {
        $this->conn->close();
        return true;
    }

    public function conn() {
        return $this->conn;
    }

    private function getUserIpAddr() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        //ip from share internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        //ip pass from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

    public function log_data($status, $type, $request_data) {

        date_default_timezone_set('Asia/Kolkata');

        $insert_data = array(
                'status' => $status,
                'type' => $type,
                'request_data'=>  json_encode($request_data),
                'ip_address' => $this->getUserIpAddr(),
                'created_on'=>date('Y-m-d H:i:s')
        );

        $this->insert('razorpay_capture_log', $insert_data);
    }

    public function insert($table, $insert_data) {
        $insert = " INSERT INTO " . $table;
        $i = 0;
        foreach ($insert_data as $key => $val) {
            $col[$i] = "$key";
            $value[$i] = '"' . mysqli_real_escape_string($this->conn, $val) . '"';
            $i++;
        }

        $column = implode(',', $col);
        $value = implode(',', $value);
        $insert .= " (" . $column . " ) ";
        $insert .= ' VALUES (' . $value . ')';

        $ins = $this->conn->query($insert);

        if ($ins) {
            return true;
        } 

            return false;
    }
}

$conn = new Database($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);