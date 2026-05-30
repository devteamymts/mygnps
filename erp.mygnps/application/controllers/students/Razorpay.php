<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Razorpay extends Student_Controller
{

    public $api_config = "";

    function __construct()
    {
        parent::__construct();
        $this->load->library('mailsmsconf');
        $this->api_config = $this->paymentsetting_model->getActiveMethod();
        $this->setting = $this->setting_model->get();
    }

    public function index()
    {

        $params = $this->session->userdata('params');

        $data = array();

        $data['params'] = $params;
        $data['setting'] = $this->setting;
        $data['api_error'] = array();
        $student_fees_master_id = $params['student_fees_master_id'];
        $fee_groups_feetype_id = $params['fee_groups_feetype_id'];
        $student_id = $params['student_id'];
        $total = $params['total'];

        $data['name'] = $params['name'];

        $data['merchant_order_id'] = time() . "01";
        $data['txnid'] = time() . "02";


        $data['title'] = 'Student Fee';
        $data['return_url'] = site_url() . 'students/razorpay/callback';


        $data['total'] = $total * 100;
        $data['amount'] = $total;
        $data['key_id'] = $this->api_config->api_publishable_key;
        $data['currency_code'] = $params['invoice']->currency_name;


        $this->load->view('student/razorpay', $data);
    }

    public function callback()
    {

        $params = $this->session->userdata('params');
        $payment_id = $_POST['razorpay_payment_id'];
        $total_amount = 0;
        if (isset($params['is_group']) && $params['is_group'] == '1') {
            $collected_array = array();

            foreach ($params['original_amount'] as $index => $original_amount) {
                $sub_fine = $params['amount_fine'][$index] ?? 0;
                $sub_discount = $params['amount_discount'][$index] ?? 0;
                $total_sub = $original_amount + $sub_fine - $sub_discount;
                $student_fees_master_id = $params['student_fees_master_id'][$index] ?? 0;
                $fee_groups_feetype_id = $params['fee_groups_feetype_id'][$index] ?? 0;
                ///
                $json_array = array(
                    'amount' => $total_sub,
                    'date' => date('Y-m-d'),
                    'amount_discount' => $sub_discount,
                    'amount_fine' => $sub_fine,
                    'description' => "Online fees deposit through Razorpay TXN ID: " . $payment_id,
                    'received_by' => '',
                    'payment_mode' => 'Razorpay',
                );
                if (!empty($params['special_rebate'])) {
                    $json_array['special_rebate'] = $params['special_rebate'];
                }

                $collected_array[] = array(
                    'student_fees_master_id' => $student_fees_master_id,
                    'fee_groups_feetype_id' => $fee_groups_feetype_id,
                    'amount_detail' => $json_array,
                );
                $total_amount = $total_amount + $total_sub;
            }
            $this->studentfeemaster_model->fee_deposit_in_group($collected_array);
            $msg = '<div class="alert alert-success alert-dismissible"><h4><i class="fa fa-check"></i> Success</h4> Thank you for your payment. <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a></div>';
            $this->session->set_flashdata('payment_success', $msg);
            $array = array('redirect_url' => base_url('user/user/getfees'));
        } else {
            $json_array = array(
                'amount' => $params['total'],
                'date' => date('Y-m-d'),
                'amount_discount' => $params['amount_discount'] ?? 0,
                'amount_fine' => $params['amount_fine'] ?? 0,
                'description' => "Online fees deposit through Razorpay TXN ID: " . $payment_id,
                'received_by' => '',
                'payment_mode' => 'Razorpay',
            );

            $data = array(
                'student_fees_master_id' => $params['student_fees_master_id'],
                'fee_groups_feetype_id' => $params['fee_groups_feetype_id'],
                'amount_detail' => $json_array
            );
            $total_amount = $total_amount + $params['total'];
            $send_to = $params['guardian_phone'];
            $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to);
            $invoice_detail = json_decode($inserted_id);
            $array = array('invoice_id' => $invoice_detail->invoice_id, 'sub_invoice_id' => $invoice_detail->sub_invoice_id);
        }
        ///Send Sms For Payment Recevied
        $student_info = $this->student_model->studentDetailById($params['student_id']);
        if (!empty($student_info)) {
            $gurdian_full_name = $student_info->{$student_info->guardian_is . '_name'};
            $gurdian_full_name_explode = explode(' ', $gurdian_full_name);
            if (sizeof($gurdian_full_name_explode) >= 3) {
                $gurdian_name = $gurdian_full_name_explode[1];
            } else {
                $gurdian_name = $gurdian_full_name_explode[0];
            }
            $guardian_phone = $student_info->{$student_info->guardian_is . '_phone'};
            $data_arr = [
                'gurdian_name' => $gurdian_name,
                'amount' => $total_amount,
                'phone' => $guardian_phone,
            ];
            $this->mailsmsconf->sendOnlySMS('fee_received', $data_arr);
        }
        //End
        echo json_encode($array);
    }
}