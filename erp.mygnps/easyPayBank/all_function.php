<?php

function loginAuth($header) {
    if (isset($header['Authorization'])) {
        $login_auth = explode(':', base64_decode(ltrim($header['Authorization'], 'Basic ')));
        if (isset($login_auth[0]) && isset($login_auth[1])) {
            //exit('1')
            $authUsername = $login_auth[0];
            $authPassword = $login_auth[1];
            $a = new Database();
            $a->connect();
            $ab = $a->select("developer_account", "COUNT(id) as TotNum", "username='$authUsername' AND password='$authPassword'");
            $TotNum = $ab->fetch_assoc();
            //print_r($TotNum);exit;
            if ($TotNum['TotNum'] >= 1) {
                return $error_log = array('validateStatus' =>'000','messsge' => 'authorisation username and password valid');
                logData($error_log);
            } else {
                return $error_log = array('validateStatus' =>'103','messsge' => 'authorisation username and password wrong');
                logData($error_log);
            }
        } else {
            return $error_log = array('validateStatus' =>'102','messsge' => 'authorisation username and password not send');
            logData($error_log);
        }
    } else {
        return $error_log = array('validateStatus' =>'101','messsge' => 'authorisation header failed');
        logData($error_log);
    }
}

function logData($data) {
    $insert_data = array(
            'request_data'=>  json_encode($data),
            'ip_address'=>getUserIpAddr(),
            'request_at'=>date('Y-m-d H:i:s')
        );
    $a = new Database();
    $a->connect();
    $a->insert('bank_transfer_log', $insert_data, null);
    //$this->index_model->logErrorData($insert_data);
}

function apiPostActionResponse($action, $params, $rspSign) {

    $UID = api_UID;
    $PWD = api_PWD;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://staging-gloremit.tranglo.com:2014/v1/payments/$action");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_ENCODING, "");
    curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 0);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: GLOREMIT $UID:$PWD:$rspSign", "Content-Type:application/json"));
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

function apiActionResponse($action, $params = array(), $rspSign = '') {
    $query = '';
    if (count($params) > 0) {
        foreach ($params as $key => $value) {
            $query .=$key . '=' . $value . '&';
        }
        $query = '?' . rtrim($query, '&');
    }

    $UID = api_UID;
    $PWD = api_PWD;

    $curl = curl_init();
    //echo "http://staging-gloremit.tranglo.com:2014/v1/payments/$action?$query";
    //exit;
    curl_setopt_array($curl, array(
        CURLOPT_URL => "http://staging-gloremit.tranglo.com:2014/v1/payments/$action$query",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_SSL_VERIFYPEER, false,
        CURLOPT_HTTPHEADER => array(
            "Authorization: GLOREMIT $UID:$PWD:$rspSign"
        ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);

    return $response;
}

function apiPutActionResponse($action, $params, $rspSign) {

    $UID = api_UID;
    $PWD = api_PWD;


    //$rspSign='';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://staging-gloremit.tranglo.com:2014/v1/payments/$action");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_ENCODING, "");
    curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 0);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: GLOREMIT $UID:$PWD:$rspSign", "Content-Type:application/json"));

// Attach encoded JSON string to the POST fields
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
    $response = curl_exec($ch);
    //$info = curl_getinfo($ch);
    //$data = json_decode(file_get_contents('php://input'), true);
    curl_close($ch);
    //print_r($info);
    //print_r($data);
    return $response;
}

function rspSignMD5($parameters) {
    $rspSign = '';
    foreach ($parameters as $value) {
        $rspSign .=$value;
    }
    $HashKey = api_hashKey;
    return md5($rspSign . $HashKey);
}

//get user ip address
function getUserIpAddr() {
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

function randomNumber($length) {
    $result = '';

    for ($i = 0; $i < $length; $i++) {
        $result .= mt_rand(0, 9);
    }

    return $result;
}
?>