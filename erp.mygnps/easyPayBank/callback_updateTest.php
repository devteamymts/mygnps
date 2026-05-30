<?php

include_once 'config.php';
include_once 'dbconnection.php';
include_once 'all_function.php';
include_once 'Validation.php';

function calculateExtraFine($__result) {
    $fee_fine_amount = 0;
    $due_date = !empty($__result['due_date']) && $__result['due_date'] != '0000-00-00' ? $__result['due_date'] : date('Y-m-d', strtotime($__result['created_at']));
    if (!empty($due_date) && strtotime($due_date) < strtotime(date('Y-m-d'))) {
        if ($__result['fine_type'] == 'daily') {
            $date1 = date_create($due_date);
            $date2 = date_create(date('Y-m-d'));
            $diff = date_diff($date1, $date2);
            $no_of_day = $diff->format("%a");
            $fee_fine_amount = number_format(($__result['fine_daily'] * $no_of_day), 2, '.', '');
        } elseif ($__result['fine_type'] == 'fix') {
            $fee_fine_amount = $__result['fine_amount'];
        }
    }
    return $fee_fine_amount;
}

$a = new Database();
$a->connect();
$request_log = array('Header' => apache_request_headers(), 'messsge' => $_POST);
//logData($request_log);

$transactionID = isset($_POST['transactionID']) ? $_POST['transactionID'] : '';
$AdmissionNo = isset($_POST['AdmissionNo']) ? $_POST['AdmissionNo'] : '';
$studentName = isset($_POST['studentName']) ? $_POST['studentName'] : '';
$className = isset($_POST['className']) ? $_POST['className'] : '';
$sectionName = isset($_POST['sectionName']) ? $_POST['sectionName'] : '';
$guardianName = isset($_POST['guardianName']) ? $_POST['guardianName'] : '';
$DOB = isset($_POST['DOB']) ? $_POST['DOB'] : '';
$feeType = isset($_POST['feeType']) ? $_POST['feeType'] : ''; //1= current due 2= total due
$feeAmount = isset($_POST['feeAmount']) ? $_POST['feeAmount'] : '';

//if ($AdmissionNo != '') {
if ($AdmissionNo != '' && $studentName != '' && $className != '' && $sectionName != '' && $guardianName != '' && $DOB != '' && $feeType != '' && $feeAmount != '' && $transactionID != '') {
    $studentInfo = $a->select("students", "id,firstname,lastname,father_name,dob", "admission_no='$AdmissionNo'");
    $studentData = $studentInfo->fetch_assoc();
    if (!empty($studentData)) {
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
        $student_id = $studentData['id'];
        $studentFullInfo = $a->get_student_data($session_id, $student_id);
        $studentFullInfoData = $studentFullInfo->fetch_assoc();
//print_r($studentFullInfoData);exit;
        $student_session_id = $studentFullInfoData['student_session_id'];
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
        //print_r($student_due_fee);
        $Counter = 1;
        $total_future_unpaid_installment = 0;
        foreach ($student_due_fee as $list) {
            foreach ($list['fees'] as $listFees) {
                $amount_detail = json_decode($listFees['amount_detail']);
//                if (!empty($listFees['amount_detail'])) {
//                }else{
//                    if($listFees['amount']!='0.00'){
//                        $total_future_unpaid_installment++;
//                    }
//                }
                if (!is_object($amount_detail)) {
                    
                    $oldamount = $listFees['amount'];
                    if ($oldamount != '0.00') {
                        //echo $fee_value['due_date'];
                        if ($feeType == '1') {
                            if (strtotime(date('Y-m-d', strtotime($listFees['due_date']. ' - 30 days'))) <= strtotime(date('Y-m-d'))) {
                                $fee_groups_feetype_ids[] = $listFees['fee_groups_feetype_id'];
                                $student_fees_master_ids[] = $listFees['id'];
                                $fee_amount[] = $listFees['amount'];
                                $row_counter[] = $Counter;
                                $Counter++;
                                $total_future_unpaid_installment++;
                            }
                            
                        } elseif ($feeType == '2') {
                            $fee_groups_feetype_ids[] = $listFees['fee_groups_feetype_id'];
                            $student_fees_master_ids[] = $listFees['id'];
                            $fee_amount[] = $listFees['amount'];
                            $row_counter[] = $Counter;
                            $Counter++;
                            $total_future_unpaid_installment++;
                        }
                    }
                }else{
                    $partial_amount=0;
                    foreach($amount_detail as $partial_amount_list){
                        $partial_amount +=$partial_amount_list->amount;
                    }
                    if($partial_amount<$listFees['amount']){
                        $fee_groups_feetype_ids[] = $listFees['fee_groups_feetype_id'];
                            $student_fees_master_ids[] = $listFees['id'];
                            $fee_amount[] = $listFees['amount']-$partial_amount;
                            $row_counter[] = $Counter;
                            $Counter++;
                    }
                }
            }
        }
        
//print_r($total_future_unpaid_installment);exit;
        $obj_arr = array('student_id' => $student_id, 'collected_date' => date('d/m/Y'), 'payment_mode_fee' => 'bank_transfer', 'fee_gupcollected_note' => 'From Bank', 'student_session_id' => $student_session_id,
            'student_fees_master_ids' => $student_fees_master_ids,
            'fee_groups_feetype_ids' => $fee_groups_feetype_ids
        );
        foreach ($row_counter as $keycnt => $cnt) {
            $obj_arr['student_fees_master_id_' . $cnt] = $student_fees_master_ids[$keycnt];
            $obj_arr['fee_groups_feetype_id_' . $cnt] = $fee_groups_feetype_ids[$keycnt];
            $obj_arr['fee_amount_' . $cnt] = $fee_amount[$keycnt];
        }
        //print_r($obj_arr);
        //exit('1');
        if (count($obj_arr) > 0) {
            $collected_array = array();
            $collected_by = " Collected By: Axis Bank";
            $total_row = $row_counter;
            //$student_session_id = $student_session_id;
            $group_fee_groups_feetype_id = [];

            foreach ($total_row as $total_row_key => $total_row_value) {
                $fee_groups_feetype_id = $obj_arr['fee_groups_feetype_id_' . $total_row_value];
                array_push($group_fee_groups_feetype_id, $fee_groups_feetype_id);
            }

            $special_rebate = ($total_future_unpaid_installment == 4) ? '500' : '0';
            $special_rebate_distribution = $special_rebate != 0 ? number_format(($special_rebate / sizeof($total_row)), 2, '.', '') : 0;
            foreach ($total_row as $total_row_key => $total_row_value) {

                $datas = array();
                $fee_groups_feetype_id = $datas['fee_groups_feetype_id'] = $obj_arr['fee_groups_feetype_id_' . $total_row_value];
                $student_fees_master_id = $datas['student_fees_master_id'] = $obj_arr['student_fees_master_id_' . $total_row_value];
                $result_obj = $a->studentDeposit($datas);
                $result = $result_obj->fetch_assoc();

                $amount_balance = 0;
                $amount = 0;
                $amount_fine = 0;
                $amount_discount = 0;
                $amount_detail = json_decode($result['amount_detail']);
                if (is_object($amount_detail)) {
                    foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                        $amount = $amount + $amount_detail_value->amount;
                        $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
                        $amount_fine = $amount_fine + $amount_detail_value->amount_fine;
                    }
                }
                if (!is_object($amount_detail)) {
                    $amount_fine = $amount_fine + calculateExtraFine($result);
                }
                $amount_discount = $amount_discount + $special_rebate_distribution;
                $amount_balance = $result['amount'] - ($amount + $amount_discount) + $amount_fine;
                if ($result['is_system']) {
                    $amount_balance = $result['student_fees_master_amount'] - ($amount + $amount_discount);
                }
                list($day, $month, $year) = explode('/', $obj_arr['collected_date']);
                $date = $year . "-" . $month . "-" . $day;
                if ($amount_balance > 0) {
                    $json_array = array(
                        'amount' => $amount_balance,
                        'date' => date('Y-m-d', strtotime($date)),
                        'description' => $obj_arr['fee_gupcollected_note'] . $collected_by,
                        'amount_discount' => $amount_discount,
                        'amount_fine' => $amount_fine,
                        'payment_mode' => $obj_arr['payment_mode_fee'],
                        'received_by' => '39',
                    );
                    $collected_array[] = array(
                        'student_fees_master_id' => $obj_arr['student_fees_master_id_' . $total_row_value],
                        'fee_groups_feetype_id' => $obj_arr['fee_groups_feetype_id_' . $total_row_value],
                        'amount_detail' => $json_array,
                    );
                }
            }

            if (count($collected_array) > 0) {
                //print_r($collected_array);exit;
                $a->fee_deposit_collections($collected_array);
            }
            $responseToBank['validateStatus'] = '000';
            $responseToBank['validateDescription'] = 'Successful request';
            echo json_encode($responseToBank);
            exit;
        }
    } else {
        $responseToBank['validateStatus'] = '104';
        $responseToBank['validateDescription'] = 'student not available';
        echo json_encode($responseToBank);
        exit;
    }
} else {
    $responseToBank['validateStatus'] = '105';
    $responseToBank['validateDescription'] = 'Required fields not provided';
    echo json_encode($responseToBank);
    exit;
}
?>
