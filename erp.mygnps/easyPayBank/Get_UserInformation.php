<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
include_once 'config.php';
include_once 'dbconnection.php';
include_once 'all_function.php';
include_once 'Validation.php';

$request_log = array('Header' => apache_request_headers(), 'messsge' => $_POST);
logData($request_log);
//end log request
$authenticationInfo = loginAuth(apache_request_headers());
if ($authenticationInfo['validateStatus'] == '000') {
    $header = apache_request_headers();
//    $login_auth = explode(':', base64_decode(ltrim($header['Authorization'], 'Basic ')));
//    $req_username = $login_auth[0];
//    $req_password = $login_auth[1];
    //start Log request data
    $admission_no = isset($_POST['AdmissionNo']) ? $_POST['AdmissionNo'] : '';
//get student id
    $a = new Database();
    $a->connect();
    $studentInfo = $a->select("students", "id,firstname,lastname,father_name,dob", "admission_no='$admission_no'");
    $studentData = $studentInfo->fetch_assoc();
    //print_r($studentData);exit;
    if (!empty($studentData)) {
        $student_id = $studentData['id'];
//get current session
        $cur_month = date('m');
        if($cur_month=='01' || $cur_month=='02' || $cur_month=='03'){
             $next_year = date('y');
             $session_period = (date('Y')-1) . '-' . $next_year;
        }else{
              $next_year = date('y') + 1;
              $session_period = date('Y') . '-' . $next_year;
        }
        $sessionInfo = $a->select("sessions", "id", "session='$session_period'");
        $sessionData = $sessionInfo->fetch_assoc();
        $session_id = $sessionData['id'];

//get student information
        $studentFullInfo = $a->get_student_data($session_id, $student_id);
        $studentFullInfoData = $studentFullInfo->fetch_assoc();
//print_r($studentFullInfoData);exit;
        $student_session_id = $studentFullInfoData['student_session_id'];
        $studentName = $studentFullInfoData['firstname'] . ' ' . $studentFullInfoData['lastname'];
        $className = $studentFullInfoData['class'];
        $sectionName = $studentFullInfoData['section'];
        $guardianName = $studentFullInfoData['guardian_name'];
        $DOB = $studentFullInfoData['dob'];

//get student fes dues
        $studentFeeDuesInfo = $a->getStudentFees($student_session_id);
        $i = 0;
        $student_due_fee = array();
        while ($row = $studentFeeDuesInfo->fetch_assoc()) {
            $student_due_fee[$i] = $row;
            $fee_session_groups_id = $row['fee_session_group_id'];
            $student_fees_master_id = $row['id'];
            $feesInfo = $a->getDueFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id);
            while ($row1 = $feesInfo->fetch_assoc()) {
                $student_due_fee[$i]['fees'][] = $row1;
                if ($row['is_system'] != 0) {
                    $student_due_fee[$i]['fees'][0]['amount'] = $row['amount'];
                }
            }

            $i++;
        }
//print_r($student_due_fee);exit;
        $total_amount = 0;
        $total_deposite_amount = 0;
        $total_fine_amount = 0;
        $total_discount_amount = 0;
        $total_balance_amount = 0;
        $alot_fee_discount = 0;
        $current_due = 0;
        $total_due = 0;
        $total_future_unpaid_installment_current=0;
        $total_future_unpaid_installment_total=0;
        foreach ($student_due_fee as $key => $fee) {

            foreach ($fee['fees'] as $fee_key => $fee_value) {
                $fee_paid = 0;
                $fee_discount = 0;
                $fee_fine = 0;
                $alot_fee_discount = 0;


                if (!empty($fee_value['amount_detail'])) {
                    $fee_deposits = json_decode(($fee_value['amount_detail']));

                    foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                        $fee_paid = $fee_paid + $fee_deposits_value->amount;
                        $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                        $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                    }
                }else{
                    if($fee_value['amount']!='0.00'){
                        if (strtotime($fee_value['due_date']) <= strtotime(date('Y-m-d'))) {
                            $total_future_unpaid_installment_current++;
                        }
                        $total_future_unpaid_installment_total++;
                    }
                }

                if (($fee_value['amount'] - ($fee_paid + $fee_discount) + $fee_fine) != 0 && empty($fee_value['amount_detail'])) {
                    //$ci = &get_instance();
                    //$ci->load->model('Studentfeemaster_model');
                    $__data = [];
                    $__data['fee_groups_feetype_id'] = $fee_value['fee_groups_feetype_id'];
                    $__data['student_fees_master_id'] = $fee_value['id'];
                    $__result = $a->studentDeposit($__data)->fetch_assoc();

                    if (!empty($__result)) {
                        $fee_fine_amount = 0;
                        $due_date = !empty($__result['due_date']) && $__result['due_date'] != '0000-00-00' ? $__result['due_date'] : date('Y-m-d', strtotime($__result['created_at']));
                        if (!empty($due_date) && strtotime($due_date) < strtotime(date('Y-m-d'))) {
                            if ($__result['fine_type'] == 'daily') {
                                $date1 = date_create($__result['due_date']);
                                $date2 = date_create(date('Y-m-d'));
                                $diff = date_diff($date1, $date2);
                                $no_of_day = $diff->format("%a");
                                $fee_fine_amount = number_format(($__result['fine_daily'] * $no_of_day), 2, '.', '');
                            } elseif ($__result['fine_type'] == 'fix') {
                                $fee_fine_amount = $__result['fine_amount'];
                            }
                        }
                        $fee_fine = $fee_fine + $fee_fine_amount;
                    }
                }

                $total_amount = $total_amount + $fee_value['amount'];
                $total_discount_amount = $total_discount_amount + $fee_discount;
                $total_deposite_amount = $total_deposite_amount + $fee_paid;
                $total_fine_amount = $total_fine_amount + $fee_fine;
                $feetype_balance = $fee_value['amount'] - ($fee_paid + $fee_discount) + $fee_fine;
                $total_balance_amount = $total_balance_amount + $feetype_balance;

                if (strtotime(date('Y-m-d', strtotime($fee_value['due_date']. ' - 30 days'))) <= strtotime(date("Y-m-d"))) {
                    $current_due += $feetype_balance;
                    $total_due += $feetype_balance;
                } else {
                    $total_due += $feetype_balance;
                }
            }
        }
        if($total_future_unpaid_installment_current==2){
            $current_due=$current_due-500;
        }
        if($total_future_unpaid_installment_total==2){
            $total_due=$total_due-500;
        }
        $responseToBank = array();
//response customer detail ValidateStatus
        $responseToBank['validateStatus'] = '000';
        $responseToBank['validateDescription'] = 'valid request';
        $responseToBank['studentName'] = $studentName;
        $responseToBank['className'] = $className;
        $responseToBank['sectionName'] = $sectionName;
        $responseToBank['guardianName'] = $guardianName;
        $responseToBank['DOB'] = $DOB;
        $responseToBank['admissionNumber'] = $admission_no;
//response customer payment current due or total due
        $responseToBank['CurrentDue'] = $current_due;
        $responseToBank['TotalDue'] = $total_due;
        echo json_encode($responseToBank);
        exit;
    } else {
        $responseToBank['validateStatus'] = '104';
        $responseToBank['validateDescription'] = 'student not available';
        echo json_encode($responseToBank);
        exit;
    }
} else {
    $responseToBank['validateStatus'] = $authenticationInfo['validateStatus'];
    $responseToBank['validateDescription'] = $authenticationInfo['messsge'];
    echo json_encode($responseToBank);
    exit;
}
?>
