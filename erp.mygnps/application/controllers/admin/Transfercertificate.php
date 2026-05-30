<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Transfercertificate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Customlib');
        $this->load->model('customfield_model');
    }

    public function generatemultiple()
    {
        error_reporting(E_ALL);
       ini_set('display_errors', 1);
        try {
        //  print_r('hii');die;
        $validToken = '9f6a4a82-1247-4d9f-843e-7c7d6e60be13';
        $headers = getallheaders();
        $authHeader = $headers['Authorization'];

        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $incomingToken = $matches[1];
          

            if ($incomingToken != $validToken) {
                throw new Exception("Authorization Error");
                print_r('error');die;
            }

        }else{
            throw new Exception("Authorization Error");
            print_r('error');die;
        }
       
       
        $studentid = $this->input->post('data');
        $student_array = json_decode($studentid);

        $certificate_id = $this->input->post('certificate_id');
        // print_r($student_array[0]->admission_no);die;
        $class = $this->student_model->getClassIdByAdmissionNo($student_array[0]->admission_no);
      
       
        if(!$class){
            throw new Exception("Failed to Fetch Class with Admission No");
        }

        $data = array();
        $results = array();
        $std_arr = array();

        $data['sch_setting'] = $this->setting_model->get();
        $data['certificate'] = $this->Generatecertificate_model->getcertificatebyid($certificate_id);

        foreach ($student_array as $key => $value) {

            $stu_id = $this->student_model->getStudentIdByAdmissionNo($value->admission_no);
               print_r($stu_id);die;
            if(!$stu_id){
                // print_r('hii');die;
                throw new Exception("Failed to fetch student ID with Admission No");
            }

            $std_arr[] = $stu_id[0]['id']; // extract 'id' from the inner array

        }

        $data['students'] = $this->student_model->getStudentsByArray($std_arr);
     
        if ($certificate_id === '2') {
            // print_r('hii');die;
            $certificates = $this->load->view('admin/certificate/bonadite', $data, true);
        } elseif ($certificate_id === '1') {
            // print_r('hii');die;
            
            
            // $data['total_disable'] = $this->student_model->totalDisableStudent();
            $current_session_year = $data['sch_setting'][0]['session'];
            $expo_current_session_year = explode('-', trim($current_session_year));
            $this_year = $expo_current_session_year[0];
            $next_year = $expo_current_session_year[1] ?? '';
            $data['_fee_arr'] = [
                '2' => 'June ' . $this_year,
                '3' => 'September ' . $this_year,
                '4' => 'December ' . $this_year,
                '5' => 'March ' . '20' . $next_year,
            ];
            $data['random_game_arr'] = ['Football', 'Volleyball', 'Kabaddi', 'Chess', 'Carom', 'Table Tennis', 'Athletics', 'Drawing'];
            $certificates = $this->load->view('admin/certificate/tc', $data, true);
        } elseif ($certificate_id === '3') {
            $certificates = $this->load->view('admin/certificate/taxreport', $data, true);
        } else {
            $certificates = $this->load->view('admin/certificate/printcertificate', $data, true);
        }

        echo $certificates;

        // print_r($certificates);die;

    } catch (Exception $e) 
    {
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
        http_response_code(400);
    }
}

}