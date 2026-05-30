<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ICICI extends Student_Controller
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
        //    print_r($params);die;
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
        $data['return_url'] = site_url() . 'students/icici/callback';


        $data['total'] = $total * 100;
        $data['amount'] = $total;
        $data['key_id'] = $this->api_config->api_publishable_key;
        $data['currency_code'] = "356";


        $this->load->view('student/icici', $data);
    }

  
    
  
    
}