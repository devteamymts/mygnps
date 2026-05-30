<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Cron extends CI_Controller
{

    protected $cron_key;

    /**
     * This is default constructor of the class
     */
    public function __construct($key = "")
    {
        parent::__construct();
        // $setting_result = $this->setting_model->getSetting();
        // $this->cron_key = $setting_result->cron_secret_key;
        $this->load->model('feereminder_model');
        $this->load->library('mailsmsconf');
    }

    public function index($key = '')
    {

        if ($key != "" && $this->cron_key == $key) {

            $this->autobackup($key);
            $this->feereminder($key);
        } else {
            echo "Invalid Key or Direct access is not allowed";
            return;
        }
    }

    public function testmail()
    {
        $sender_details = array('resetPassLink' => '', 'name' => 'test', 'email' => 'alfredo.flores26@yopmail.com', 'school_name' => 'Gomti Nandan Public School');
        $this->mailsmsconf->mailsms('forgot_password', $sender_details);
    }

    public function autobackup($key = '')
    {
        if ($key != "") {
            if ($key != "" && $this->cron_key != $key) {
                echo "Invalid Key or Direct access is not allowed";
                return;
            }

            $this->load->dbutil();
            $filename = "db-" . date("Y-m-d_H-i-s") . ".sql";
            $prefs = array(
                'ignore' => array(),
                'format' => 'txt',
                'filename' => 'mybackup.sql',
                'add_drop' => true,
                'add_insert' => true,
                'newline' => "\n",
            );
            $backup = $this->dbutil->backup($prefs);
            $this->load->helper('file');
            write_file('./backup/database_backup/' . $filename, $backup);
        }
    }

    public function feereminder($key = "before")
    {

        if ($key != "") { //before,after,enquiry
            $this->load->library('mailsmsconf');
            $feereminder = $this->feereminder_model->get(null, 1, $key);
            // $reminter_type = array();
            // $studentList = array();

            if (!empty($feereminder)) {
                foreach ($feereminder as $feereminder_key => $feereminder_value) {
                    if ($feereminder_value->reminder_type == "before") {
                        // $where = 'WHERE DATEDIFF(fee_groups_feetype.due_date, CURDATE())=-2';
                        $where = 'WHERE DATEDIFF(fee_groups_feetype.due_date, CURDATE())=' . $feereminder_value->day;
                        $fees_type_reminder = $this->feegrouptype_model->getFeeTypeDueDateReminderForCron($where);
                        $this->makeStudentList($fees_type_reminder, 'before');
                    } else if ($feereminder_value->reminder_type == "after") {
                        $where = 'WHERE DATEDIFF(fee_groups_feetype.due_date, CURDATE())=-' . $feereminder_value->day;
                        $fees_type_reminder = $this->feegrouptype_model->getFeeTypeDueDateReminderForCron($where);
                        $this->makeStudentList($fees_type_reminder, 'after');
                    } else if ($feereminder_value->reminder_type == "enquiry") {
                        $where = 'last_message_date IS NULL OR DATEDIFF(last_message_date, CURDATE())=-' . $feereminder_value->day;
                        $enquiries = $this->feegrouptype_model->getActiveAdmissionEnquiry($where);
                        if (sizeof($enquiries) > 0) {
                            foreach ($enquiries as $enquiry) {
                                if (strlen($enquiry->father_mobile_no) >= 10) {
                                    $data_arr = [
                                        'customer_name' => $enquiry->first_name,
                                        'phone' => $enquiry->father_mobile_no,
                                        'enquiry_no' => $enquiry->enquiry_no,
                                    ];
                                    $this->mailsmsconf->sendOnlySMS('admission_enquiry', $data_arr);
                                    $this->feegrouptype_model->updateEnquiry(date('Y-m-d'), $enquiry->id);
                                }
                            }
                        }
                    }
                }
            }
        }
    }


    private function makeStudentList($fees_type_reminder, $feereminder_value_type)
    {
        $studentList = [];
        if (!empty($fees_type_reminder)) {
            foreach ($fees_type_reminder as $reminder_key => $reminder_value) {
                $students = $this->feegrouptype_model->getFeeTypeStudentsForCron($reminder_value->fee_session_group_id, $reminder_value->id);
                foreach ($students as $student_key => $student_value) {
                    $arr = (array) $student_value;
                    $arr['due_date'] = $reminder_value->due_date;
                    $arr['days'] = $reminder_value->days;
                    $arr['fee_type'] = $reminder_value->type;
                    $arr['fee_code'] = $reminder_value->code;
                    $arr['fee_amount'] = $reminder_value->amount;
                    $arr['due_amount'] = $reminder_value->amount;
                    $arr['deposit_amount'] = number_format((float) 0, 2, '.', '');
                    $fees_array = json_decode($student_value->amount_detail);
                    if (json_last_error() == JSON_ERROR_NONE) {
                        $deposit_amount = 0;
                        foreach ($fees_array as $fee_collected_key => $fee_collected_value) {
                            $deposit_amount = $deposit_amount + $fee_collected_value->amount;
                        };
                        $arr['deposit_amount'] = number_format((float) ($deposit_amount), 2, '.', '');
                        $arr['due_amount'] = number_format((float) ($reminder_value->amount - $deposit_amount), 2, '.', '');
                    };
                    if ($arr['due_amount'] > 0) {
                        $guardian_name = !empty($arr['guardian_name']) ? explode(' ', $arr['guardian_name'])[0] : 'Gurdian';
                        $due_date = !empty($reminder_value->due_date) && $reminder_value->due_date != '0000-00-00' ? $reminder_value->due_date : $reminder_value->created_at;
                        $data_arr = [
                            'gurdian_name' => $guardian_name,
                            'installment' => $arr['fee_type'],
                            'due_date' => $due_date,
                            'phone' => $arr['guardian_phone'],
                        ];
                        $msgCode = $feereminder_value_type == 'before' ? 'before_feereminder' : 'after_feereminder';
                        $this->mailsmsconf->sendOnlySMS($msgCode, $data_arr);
                    } else {
                        continue;
                    }
                    // $studentList[] = (object)$arr;
                }
            }
        }
        return $studentList;
    }
}