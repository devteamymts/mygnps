<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Command extends CI_Controller {

    /**
     * This is default constructor of the class
     */
    public function __construct($key = "") {
        parent::__construct();
        $this->load->model('feereminder_model');
    }

    public function beforeReminder() {
        $this->load->library('mailsmsconf');
        $feereminders = $this->feereminder_model->get(null, 1, 'before');
        $studentList = array();

        if (sizeof($feereminders) > 0) {
            $days = array_column($feereminders, 'day');
            $where_condition = 'WHERE ';
            foreach ($days as $index => $day) {
                $where_condition .= "(DATE(fee_groups_feetype.due_date) BETWEEN '" . date('Y-m-d', strtotime('-' . $day . ' days')) . "' AND '" . date('Y-m-d') . "')";
                if (sizeof($feereminders) != $index + 1) {
                    $where_condition .= ' OR ';
                }
            }
            $fees_type_reminders = $this->feegrouptype_model->getFeeTypeDueDateReminderForCron($where_condition='');
            if (sizeof($fees_type_reminders) > 0) {
                foreach ($fees_type_reminders as $reminder_key => $reminder_value) {
                    $students = $this->feegrouptype_model->getFeeTypeStudentsForCron($reminder_value->fee_session_group_id, $reminder_value->id);
                    echo "<pre>";
                    print_r($students);
                    echo "</pre>";
                    exit();
                    if (sizeof($students) > 0) {
                        foreach ($students as $student_key => $student_value) {
                            $_response = (array) $student_value;
                            $_response['fee_type'] = $reminder_value->type;
                            $due_date = !empty($reminder_value->due_date) && $reminder_value->due_date != '0000-00-00' ? $reminder_value->due_date : (isset($reminder_value->created_at) && !empty($reminder_value->created_at) ? date('Y-m-d', strtotime($reminder_value->created_at)) : '');
                            $_response['due_date'] = $due_date;
                            $_response['due_amount'] = $reminder_value->amount;
                            $_response['deposit_amount'] = 0;
                            $fees_array = json_decode($student_value->amount_detail);
                            if (json_last_error() == JSON_ERROR_NONE) {
                                $deposit_amount = 0;
                                foreach ($fees_array as $fee_collected_key => $fee_collected_value) {
                                    $deposit_amount = $deposit_amount + $fee_collected_value->amount;
                                };
                                $_response['deposit_amount'] = number_format((float) ($deposit_amount), 2, '.', '');
                                $_response['due_amount'] = number_format((float) ($reminder_value->amount - $deposit_amount), 2, '.', '');
                            };
                            if ($_response['due_amount'] > 0) {
                                $studentList[] = $_response;
                            }
                        }
                    }
                }
            }
            echo "<pre>";
            print_r('Total student ' . sizeof($studentList));
            echo "</pre>";
            exit();
//            if (sizeof($studentList)>0) {
//                foreach ($studentList as $eachStudent_key => $eachStudent_value) {
//
//                    $this->mailsmsconf->mailsms('fees_reminder', $eachStudent_value);
//                }
//            }
        }
    }

    public function afterReminder() {
        $this->load->library('mailsmsconf');
        $feereminders = $this->feereminder_model->get(null, 1, 'after');
        $studentList = array();

        if (sizeof($feereminders) > 0) {
            $days = array_column($feereminders, 'day');
            $where_condition = 'WHERE ';
            foreach ($days as $index => $day) {
                $where_condition .= "DATEDIFF('" . date('Y-m-d') . "',fee_groups_feetype.due_date)>=" . $day;
                if (sizeof($feereminders) != $index + 1) {
                    $where_condition .= ' OR ';
                }
            }
            echo "<pre>";
            print_r($where_condition);
            echo "</pre>";
            exit();
            $fees_type_reminders = $this->feegrouptype_model->getFeeTypeDueDateReminderForCron($where_condition);
            if (sizeof($fees_type_reminders) > 0) {
                foreach ($fees_type_reminders as $reminder_key => $reminder_value) {
                    $students = $this->feegrouptype_model->getFeeTypeStudentsForCron($reminder_value->fee_session_group_id, $reminder_value->id);
                    if (sizeof($students) > 0) {
                        foreach ($students as $student_key => $student_value) {
                            $_response = (array) $student_value;
                            $_response['fee_type'] = $reminder_value->type;
                            $due_date = !empty($reminder_value->due_date) && $reminder_value->due_date != '0000-00-00' ? $reminder_value->due_date : (isset($reminder_value->created_at) && !empty($reminder_value->created_at) ? date('Y-m-d', strtotime($reminder_value->created_at)) : '');
                            $_response['due_date'] = $due_date;
                            $_response['due_amount'] = $reminder_value->amount;
                            $_response['deposit_amount'] = 0;
                            $fees_array = json_decode($student_value->amount_detail);
                            if (json_last_error() == JSON_ERROR_NONE) {
                                $deposit_amount = 0;
                                foreach ($fees_array as $fee_collected_key => $fee_collected_value) {
                                    $deposit_amount = $deposit_amount + $fee_collected_value->amount;
                                };
                                $_response['deposit_amount'] = number_format((float) ($deposit_amount), 2, '.', '');
                                $_response['due_amount'] = number_format((float) ($reminder_value->amount - $deposit_amount), 2, '.', '');
                            };
                            if ($_response['due_amount'] > 0) {
                                $studentList[] = $_response;
                            }
                        }
                    }
                }
            }
            echo "<pre>";
            print_r('Total student ' . sizeof($studentList));
            echo "</pre>";
            exit();
//            if (sizeof($studentList)>0) {
//                foreach ($studentList as $eachStudent_key => $eachStudent_value) {
//
//                    $this->mailsmsconf->mailsms('fees_reminder', $eachStudent_value);
//                }
//            }
        }
    }

}
