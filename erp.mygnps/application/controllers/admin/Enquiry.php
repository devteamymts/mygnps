<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Enquiry extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model("enquiry_model");
        $this->load->model("category_model");
        $this->load->model("geo_model");
        $this->config->load("payroll");
        $this->enquiry_status = $this->config->item('enquiry_status');
    }

    public function index() {

        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        if (!$this->rbac->hasPrivilege('admission_enquiry', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'front_office');
        $this->session->set_userdata('sub_menu', 'admin/enquiry');
        $data['class_list'] = $this->class_model->get();
        $data["source_select"] = "";
        $data["status"] = "";

        if (isset($_POST["search"])) {
            $this->form_validation->set_rules('enquiry_from_date', 'Enquiry From Date', 'required');
            $this->form_validation->set_rules('enquiry_to_date', 'Enquiry To Date', 'required');
          
            if ($this->form_validation->run() == FALSE) {

            }else{
            $enquiry_from_date = $this->input->post("enquiry_from_date");
            $enquiry_to_date = $this->input->post("enquiry_to_date");
            $class = $this->input->post("class");
            $source = $this->input->post("source");
            $status = $this->input->post("status");
            $exam_date = $this->input->post("exam_date");

            // print_r($enquiry_to_date);die;
            if (!empty($enquiry_date)) {
                $exp = explode(" - ", $enquiry_date);
                $date_from = date("Y-m-d", strtotime(str_replace('/', '-', $exp[0])));
                $date_to = date("Y-m-d", strtotime(str_replace('/', '-', $exp[1])));
            } else {
                $date_from = "";
                $date_to = "";
            }
            // print_r($date_from);
            // print_r($date_to);die;
            $data["source_select"] = $source;
            $data["status"] = $status;
            $enquiry_list = $this->enquiry_model->searchEnquiry($source, $status , $enquiry_from_date, $enquiry_to_date, $class , null , '', $exam_date);
        }
    } else {

            $enquiry_list = $this->enquiry_model->getenquiry_list();
        }

        foreach ($enquiry_list as $key => $value) {
            // print_r($enquiry_list);die;

            $follow_up = $this->enquiry_model->getFollowByEnquiry($value["id"]);
            // print_r($follow_up);die;
        if(!empty($follow_up)){
            $enquiry_list[$key]["followupdate"] = $follow_up["date"];
            $enquiry_list[$key]["next_date"] = $follow_up["next_date"];
            $enquiry_list[$key]["response"] = $follow_up["response"];
            $enquiry_list[$key]["note"] = $follow_up["note"];
            $enquiry_list[$key]["followup_by"] = $follow_up["followup_by"];
        }
    }

        $data['states'] = $this->geo_model->getStates();
        $data['categories'] = $this->category_model->get();
        $data['enquiry_list'] = $enquiry_list;
        $data['enquiry_status'] = $this->enquiry_status;
        $data['Reference'] = $this->enquiry_model->get_reference();
        $data['sourcelist'] = $this->enquiry_model->getComplaintSource();

        $this->load->view('layout/header');
        $this->load->view('admin/frontoffice/enquiryview', $data);
        $this->load->view('layout/footer');
    }

    public function add() {
        if (!$this->rbac->hasPrivilege('admission_enquiry', 'can_add')) {
            access_denied();
        }

        $this->form_validation->set_rules('first_name', $this->lang->line('first_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('last_name', $this->lang->line('last_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_salutation', 'Father Salutation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_name', $this->lang->line('father_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_mobile_no', $this->lang->line('father_mobile_no'), 'trim|xss_clean');
        $this->form_validation->set_rules('mother_salutation', 'Mother Salutation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_name', $this->lang->line('mother_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_mobile_no', $this->lang->line('mother_mobile_no'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_line_1', $this->lang->line('address_line_1'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('address_line_2', $this->lang->line('address_line_2'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_city', $this->lang->line('address_city'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_ward', $this->lang->line('address_ward'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_pincode', $this->lang->line('address_pincode'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_state', $this->lang->line('address_state'), 'trim|xss_clean');
        $this->form_validation->set_rules('reg_form_no', $this->lang->line('reg_form_no'), 'trim|xss_clean');
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('source', $this->lang->line('source'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('reg_amount', $this->lang->line('Registration Amount'), 'trim|xss_clean');
        $this->form_validation->set_rules('assigned_to', $this->lang->line('assigned'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_mobile_no', 'Father mobile number', 'trim|xss_clean|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('mother_mobile_no', 'Mother mobile number', 'trim|xss_clean|regex_match[/^[0-9]{10}$/]');

        if ($this->form_validation->run() == FALSE) {

            $msg = array(
                'first_name' => form_error('first_name'),
                'last_name' => form_error('last_name'),
                'gender' => form_error('gender'),
                'date_of_birth' => form_error('dob'),
                'father_salutation' => form_error('father_salutation'),
                'father_name' => form_error('father_name'),
                'mother_salutation' => form_error('mother_salutation'),
                'mother_name' => form_error('mother_name'),
                'category' => form_error('category'),
                'class' => form_error('class'),
                'source' => form_error('source'),
                'date' => form_error('date'),
                'reg_amount' => form_error('reg_amount'),
                'assigned_to' => form_error('assigned_to'),
                'father_mobile_no' => form_error('father_mobile_no'),
                'mother_mobile_no' => form_error('mother_mobile_no'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            $last_record_id =  $this->enquiry_model->getMaxEnquiryId();
            $enquiry_no = date("dmY") . ($last_record_id+1);

            $dob = NULL;
            if(trim($this->input->post('dob')) != ""){
                $dob = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob')));
            }
            $father_mobile_no = NULL;
            if(trim($this->input->post('father_mobile_no')) != ""){
                $father_mobile_no = trim($this->input->post('father_mobile_no'));
            }
            $mother_mobile_no = NULL;
            if(trim($this->input->post('mother_mobile_no')) != ""){
                $mother_mobile_no = trim($this->input->post('mother_mobile_no'));
            }
            $address_line_1 = NULL;
            if(trim($this->input->post('address_line_1')) != ""){
                $address_line_1 = trim($this->input->post('address_line_1'));
            }
            $address_line_2 = NULL;
            if(trim($this->input->post('address_line_2')) != ""){
                $address_line_2 = trim($this->input->post('address_line_2'));
            }
            $address_state = NULL;
            if(trim($this->input->post('address_state')) != ""){
                $address_state = trim($this->input->post('address_state'));
            }
            $address_city = NULL;
            if(trim($this->input->post('address_city')) != ""){
                $address_city = trim($this->input->post('address_city'));
            }
            $ward = NULL;
            if(trim($this->input->post('address_ward')) != ""){
                $ward = trim($this->input->post('address_ward'));
            }
            $address_pincode = NULL;
            if(trim($this->input->post('address_pincode')) != ""){
                $address_pincode = trim($this->input->post('address_pincode'));
            }
            $reg_form_no = NULL;
            if(trim($this->input->post('reg_form_no')) != ""){
                $reg_form_no = trim($this->input->post('reg_form_no'));
            }
            $assigned = NULL;
            if(trim($this->input->post('assigned_to')) != ""){
                $assigned = ucwords(strtolower(($this->input->post('assigned_to'))));
            }
            $date = NULL;
            if(trim($this->input->post('date')) != ""){
                $date = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date')));
            }
            $follow_up_date = NULL;
            if(trim($this->input->post('follow_up_date')) != ""){
                $follow_up_date = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('follow_up_date')));
            }

            $reg_amount = 0;
            if(trim($this->input->post('reg_amount')) != ""){
                $reg_amount = trim($this->input->post('reg_amount'));
            }


            $enquiry = array(
                'first_name' => ucwords(strtolower($this->input->post('first_name'))),
                'last_name' => ucwords(strtolower($this->input->post('last_name'))),
                'date_of_birth' => $dob,
                'gender' => $this->input->post('gender'),
                'father_salutation' => $this->input->post('father_salutation'),
                'father_name' => ucwords(strtolower($this->input->post('father_name'))),
                'father_mobile_no' => $father_mobile_no,
                'mother_salutation' => $this->input->post('mother_salutation'),
                'mother_name' => ucwords(strtolower($this->input->post('mother_name'))),
                'mother_mobile_no' => $mother_mobile_no,
                'address_line1' => $address_line_1,
                'address_line2' => $address_line_2,
                'city_id' => $address_city,
                'state_id' => $address_state,
                'ward_id' => $ward,
                'pincode' => $address_pincode,
                'enquiry_no'=> $enquiry_no,
                'reg_form_no' => $reg_form_no,
                'reference' => $this->input->post('reference'),
                'date' => $date,
                'follow_up_date' => $follow_up_date,
                'registration_amount'=>$reg_amount,
                'category_id' => $this->input->post('category'),
                'source' => $this->input->post('source'),
                'assigned' => $assigned,
                'class' => $this->input->post('class'),
                'status' => 'active'
              
            );
            // if(!empty($reg_amount)){
            //     $enquiry['status'] = 'won';
            // }else{
            //     $enquiry['status'] = 'active';
            // }
            $sql = "select * from classes where id = ".$enquiry['class']."";
            $query = $this->db->query($sql);
            $class = $query->result_array();
            $numbers = [
                $enquiry['father_mobile_no'] ?? '',
                $enquiry['mother_mobile_no'] ?? ''
            ];
            
            foreach ($numbers as $mobile) {
                if (!empty($mobile)) {
                    $this->sendWhatsAppMessageForEnquiryFollowup( $to = '91' . preg_replace('/\D/', '', $enquiry['father_mobile_no']), $enquiry['father_name'], $enquiry['date'],  $class[0]['class'], $enquiry['first_name'] .' '. $enquiry['last_name'] ,'2026-27');
                }
            }
            
            $this->enquiry_model->add($enquiry);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }


    public function sendWhatsAppMessageForEnquiryFollowup(string $to, string $father_name, string $enquiry_date , string $class, string $student_name, string $session)
    {
        $token = '55fb1d2c1a867159dff41a4de431cbdf176fb9c09a23aa611f56cc3a71d535dd';
        $apiUrl = "https://app.veblika.com/api/v2/whatsapp-business/messages";
        $phoneNoId = '459283053940328';
        $templateName = 'generate_enquiry'; // Your approved template
        // $templateName = 'live_school_fee_remainder'; // Your approved template
        $languageCode = 'en';

        // Build the payload with only name (body param) and one URL button
        $payload = [
            'to' => $to,
            'phoneNoId' => $phoneNoId,
            'type' => 'template',
            'name' => $templateName,
            'language' => ['code' => $languageCode],
            'bodyParams' => [$father_name , $enquiry_date, $class, $student_name,$father_name, $enquiry_date, $class , $session , $student_name ],
        ];

           // print_r($payload);die;
        // Initialize cURL
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute the request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // if (curl_errno($ch)) {
        //     echo "cURL Error: " . curl_error($ch);
        // } else {
        //     echo "HTTP Code: $httpCode\n";
        //     echo "Response: $response\n";
        // }

        curl_close($ch);

        return [
            'http_code' => $httpCode,
            'response' => $response
        ];
    }

    public function sendAdmissionMessages()
    {
        $sent_count = 0;
    
        $enquiries = $this->input->post('enquiry'); // <-- already array
    
        if (empty($enquiries)) {
            echo json_encode([
                "status" => "error",
                "message" => "No students selected"
            ]);
            return;
        }
    
        foreach ($enquiries as $enquiry) {
    
            $enq_id = (int) $enquiry['enq_id'];
    
            $existing = $this->db
                ->select('enquiry.*, classes.class AS class_name')
                ->from('enquiry')
                ->join('classes', 'classes.id = enquiry.class', 'left')
                ->where('enquiry.id', $enq_id)
                ->get()
                ->row_array();
    
            if (!$existing || empty($existing['father_mobile_no'])) {
                continue;
            }
    
            $father_phone = '91' . preg_replace('/\D/', '', $existing['father_mobile_no']);
    
            $result = $this->sendFollowupWhatsAppMessageForPassesFailedStudents(
                $father_phone,
                $existing['first_name'],
                $existing['class_name'],
                '+91 9165609333',
                $existing['exam_status']
            );
    
            if (is_array($result) && isset($result['http_code']) && $result['http_code'] === 200) {
                $sent_count++;
            }
        }
    
        echo json_encode([
            "status"  => $sent_count > 0 ? "success" : "error",
            "message" => $sent_count > 0
                ? "WhatsApp messages sent successfully."
                : "No messages sent."
        ]);
    }
    

    public function sendEnquiryExamMessages(){
        $sent_count = 0;
    
        $enquiriesJSON = $this->input->post('enquiry');
        $exam_date = $this->input->post('examdate'); // Expecting YYYY-MM-DD
        $enquiries = json_decode($enquiriesJSON, true);
    
        if (empty($enquiries)) {
            echo json_encode([
                "status" => "error",
                "message" => "No students selected"
            ]);
            return;
        }
    
        foreach ($enquiries as $enquiry) {
    
            $enq_id = (int) $enquiry['enq_id'];
    
            $existing = $this->db
                ->select('enquiry.*, classes.class AS class_name')
                ->from('enquiry')
                ->join('classes', 'classes.id = enquiry.class', 'left')
                ->where('enquiry.id', $enq_id)
                ->get()
                ->row_array();
    
            if (!$existing || empty($existing['father_mobile_no'])) {
                continue;
            }
    
            // $father_phone = '91' . preg_replace('/\D/', '', $existing['father_mobile_no']);
            $father_phone = '91' . '9347456017';

    
            // === UPDATE EXAM DATE ===
            $this->db->where('id', $enq_id)
                     ->update('enquiry', ['exam_date' => $exam_date]);
    
                     $third_variable = $exam_date . " for " . $existing['class_name'];

                     // === SEND WHATSAPP MESSAGE ===
                     $result = $this->sendEnquiryExamAppMessageForStudents(
                         $father_phone,
                         $existing['first_name'],
                         $third_variable, // exam date + class
                         '+91 9165609333'
                     );
                     
    
            if (is_array($result) && isset($result['http_code']) && $result['http_code'] === 200) {
                $sent_count++;
            }
        }
    
        echo json_encode([
            "status"  => $sent_count > 0 ? "success" : "error",
            "message" => $sent_count > 0
                ? "WhatsApp messages sent successfully."
                : "No messages sent."
        ]);
    }
    
    public function sendEnquiryExamAppMessageForStudents( string $to,
    string $student_name,
    string $class,
    string $management_number
     )
     {

    // print_r($class);die;

        $token = '55fb1d2c1a867159dff41a4de431cbdf176fb9c09a23aa611f56cc3a71d535dd';
        $apiUrl = "https://app.veblika.com/api/v2/whatsapp-business/messages";
    
        $payload = [
            'to' => $to,
            'phoneNoId' => '459283053940328',
            'type' => 'template',
            'name' => 'admission_exam_notice',
            'language' => ['code' => 'en'],
            'bodyParams' => [
                $student_name,
                $class,
                $management_number
            ],
        ];
 
        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $token",
                "Content-Type: application/json"
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true
        ]);
    
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
       
        return [
            'http_code' => $httpCode,
            'response'  => $response
        ];

    }
    
    public function sendFollowupWhatsAppMessageForPassesFailedStudents(
        string $to,
        string $student_name,
        string $class,
        string $management_number,
        string $exam_status
    ) {
        if (empty($to)) {
            return [
                'http_code' => 400,
                'response'  => 'Invalid phone number'
            ];
        }
    
        $token = '55fb1d2c1a867159dff41a4de431cbdf176fb9c09a23aa611f56cc3a71d535dd';
        $apiUrl = "https://app.veblika.com/api/v2/whatsapp-business/messages";
    
        $templateName = ($exam_status === 'fail')
            ? 'failed_enquiry_students'
            : 'passed_enquiry_students_005';
    
        $payload = [
            'to'        => $to,
            'phoneNoId' => '459283053940328',
            'type'      => 'template',
            'name'      => $templateName,
            'language'  => ['code' => 'en'],
            'bodyParams'=> [
                $student_name,
                $class,
                $management_number
            ],
        ];
        // print_r($payload);die;
    
        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $token",
                "Content-Type: application/json"
            ],
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true
        ]);
    
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    
        return [
            'http_code' => $httpCode,
            'response'  => $response
        ];
    }
    
    
    public function delete($id) {
        if (!$this->rbac->hasPrivilege('admission_enquiry', 'can_delete')) {
            access_denied();
        }
        if (!empty($id)) {
            $this->enquiry_model->enquiry_delete($id);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('delete_message'));
        }
        echo json_encode($array);
    }

    public function follow_up($enquiry_id, $status) {

        if (!$this->rbac->hasPrivilege('follow_up_admission_enquiry', 'can_view')) {
            access_denied();
        }
        $data['id'] = $enquiry_id;
        $data['enquiry_data'] = $this->enquiry_model->getenquiry_list($enquiry_id, $status);
        $data['next_date'] = $this->enquiry_model->next_follow_up_date($enquiry_id);
        $data['enquiry_status'] = $this->enquiry_status;

        $this->load->view('admin/frontoffice/follow_up_modal', $data);
    }

    function follow_up_insert() {
        if (!$this->rbac->hasPrivilege('follow_up_admission_enquiry', 'can_add')) {
            access_denied();
        }

        $this->form_validation->set_rules('response', $this->lang->line('response'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('follow_up_date'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('follow_up_date', $this->lang->line('next_follow_up_date'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {

            $msg = array(
                'response' => form_error('response'),
                'follow_up_date' => form_error('follow_up_date'),
                'date' => form_error('date'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            $admin = $this->customlib->getLoggedInUserData();
            $follow_up = array(
                'date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
                'next_date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('follow_up_date'))),
                'response' => $this->input->post('response'),
                'note' => $this->input->post('note'),
                'followup_by' => $admin['username'],
                'enquiry_id' => $this->input->post('enquiry_id')
            );
            // print_r($follow_up);die;
            $this->enquiry_model->add_follow_up($follow_up);

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }

    function follow_up_list($id) {

        $data['id'] = $id;
        $data['follow_up_list'] = $this->enquiry_model->getfollow_up_list($id);
        $this->load->view('admin/frontoffice/followuplist', $data);
    }

    function details($id, $status) {

        if (!$this->rbac->hasPrivilege('admission_enquiry', 'can_view')) {
            access_denied();
        }
        $data['states'] = $this->geo_model->getStates();
        $data['categories'] = $this->category_model->get();
        $data['source'] = $this->enquiry_model->getComplaintSource();
        $data['enquiry_type'] = $this->enquiry_model->get_enquiry_type();
        $data['Reference'] = $this->enquiry_model->get_reference();
        $data['class_list'] = $this->enquiry_model->getclasses();
        $data['enquiry_data'] = $this->enquiry_model->getenquiry_list($id, $status);
        if(!empty($data['enquiry_data']) and isset($data['enquiry_data']['state_id'])){
            $data['cities'] = $this->geo_model->getCityByState($data['enquiry_data']['state_id']);
        }
        if(!empty($data['enquiry_data']) and isset($data['enquiry_data']['city_id'])){
            $data['wards'] = $this->geo_model->getWardsByCity($data['enquiry_data']['city_id']);
        }
        $this->load->view('admin/frontoffice/enquiryeditmodalview', $data);
    }

    function editpost($id) {

        if (!$this->rbac->hasPrivilege('admission_enquiry', 'can_edit')) {
            access_denied();
        }

        $this->form_validation->set_rules('first_name', $this->lang->line('first_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('last_name', $this->lang->line('last_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_salutation', 'Father Salutation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_name', $this->lang->line('father_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_mobile_no', $this->lang->line('father_mobile_no'), 'trim|xss_clean');
        $this->form_validation->set_rules('mother_salutation', 'Mother Salutation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_name', $this->lang->line('mother_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_mobile_no', $this->lang->line('mother_mobile_no'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_line_1', $this->lang->line('address_line_1'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_line_2', $this->lang->line('address_line_2'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_city', $this->lang->line('address_city'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_ward', $this->lang->line('address_ward'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_pincode', $this->lang->line('address_pincode'), 'trim|xss_clean');
        $this->form_validation->set_rules('address_state', $this->lang->line('address_state'), 'trim|xss_clean');
        $this->form_validation->set_rules('reg_form_no', $this->lang->line('reg_form_no'), 'trim|xss_clean');
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('source', $this->lang->line('source'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('reg_amount', $this->lang->line('Registration Amount'), 'trim|xss_clean');
        $this->form_validation->set_rules('assigned_to', $this->lang->line('assigned'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_mobile_no', 'Father mobile number', 'trim|xss_clean|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('mother_mobile_no', 'Mother mobile number', 'trim|xss_clean|regex_match[/^[0-9]{10}$/]');
        if ($this->form_validation->run() == FALSE) {

            $msg = array(
                'first_name' => form_error('first_name'),
                'last_name' => form_error('last_name'),
                'gender' => form_error('gender'),
                'date_of_birth' => form_error('dob'),
                'father_salutation' => form_error('father_salutation'),
                'father_name' => form_error('father_name'),
                'mother_salutation' => form_error('mother_salutation'),
                'mother_name' => form_error('mother_name'),
                'category' => form_error('category'),
                'class' => form_error('class'),
                'source' => form_error('source'),
                'date' => form_error('date'),
                'reg_amount' => form_error('reg_amount'),
                'father_mobile_no' => form_error('father_mobile_no'),
                'mother_mobile_no' => form_error('mother_mobile_no')
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            $dob = NULL;
            if(trim($this->input->post('dob')) != ""){
                $dob = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob')));
            }
            $father_mobile_no = NULL;
            if(trim($this->input->post('father_mobile_no')) != ""){
                $father_mobile_no = trim($this->input->post('father_mobile_no'));
            }
            $mother_mobile_no = NULL;
            if(trim($this->input->post('mother_mobile_no')) != ""){
                $mother_mobile_no = trim($this->input->post('mother_mobile_no'));
            }
            $address_line_1 = NULL;
            if(trim($this->input->post('address_line_1')) != ""){
                $address_line_1 = trim($this->input->post('address_line_1'));
            }
            $address_line_2 = NULL;
            if(trim($this->input->post('address_line_2')) != ""){
                $address_line_2 = trim($this->input->post('address_line_2'));
            }
            $address_state = NULL;
            if(trim($this->input->post('address_state')) != ""){
                $address_state = trim($this->input->post('address_state'));
            }
            $address_city = NULL;
            if(trim($this->input->post('address_city')) != ""){
                $address_city = trim($this->input->post('address_city'));
            }
            $ward = NULL;
            if(trim($this->input->post('address_ward')) != ""){
                $ward = trim($this->input->post('address_ward'));
            }
            $address_pincode = NULL;
            if(trim($this->input->post('address_pincode')) != ""){
                $address_pincode = trim($this->input->post('address_pincode'));
            }
            $reg_form_no = NULL;
            if(trim($this->input->post('reg_form_no')) != ""){
                $reg_form_no = trim($this->input->post('reg_form_no'));
            }
            $assigned = NULL;
            if(trim($this->input->post('assigned_to')) != ""){
                $assigned = ucwords(strtolower(($this->input->post('assigned_to'))));
            }
            $date = NULL;
            if(trim($this->input->post('date')) != ""){
                $date = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date')));
            }
            $follow_up_date = NULL;
            if(trim($this->input->post('follow_up_date')) != ""){
                $follow_up_date = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('follow_up_date')));
            }

            $reg_amount = 0;
            if(trim($this->input->post('reg_amount')) != ""){
                $reg_amount = trim($this->input->post('reg_amount'));
            }

            $enquiry_update = array(
                'first_name' => ucwords(strtolower($this->input->post('first_name'))),
                'last_name' => ucwords(strtolower($this->input->post('last_name'))),
                'date_of_birth' => $dob,
                'gender' => $this->input->post('gender'),
                'father_salutation' => $this->input->post('father_salutation'),
                'father_name' => ucwords(strtolower($this->input->post('father_name'))),
                'father_mobile_no' => $father_mobile_no,
                'mother_salutation' => $this->input->post('mother_salutation'),
                'mother_name' => ucwords(strtolower($this->input->post('mother_name'))),
                'mother_mobile_no' => $mother_mobile_no,
                'address_line1' => $address_line_1,
                'address_line2' => $address_line_2,
                'city_id' => $address_city,
                'state_id' => $address_state,
                'ward_id' => $ward,
                'pincode' => $address_pincode,
                'reg_form_no' => $reg_form_no,
                'reference' => $this->input->post('reference'),
                'date' => $date,
                'follow_up_date' => $follow_up_date,
                'registration_amount'=>$reg_amount,
                'category_id' => $this->input->post('category'),
                'source' => $this->input->post('source'),
                'assigned' => $assigned,
                'class' => $this->input->post('class'),
                'modified_on' => date('Y-m-d H:i:s')
            );
            // if($reg_amount > 0){
            //     $enquiry_update['status'] = 'won';
            // }
            $this->enquiry_model->enquiry_update($id, $enquiry_update);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('update_message'));
        }
        exit(json_encode($array));

    }

    public function follow_up_delete($follow_up_id, $enquiry_id) {
        if (!$this->rbac->hasPrivilege('follow_up_admission_enquiry', 'can_delete')) {
            access_denied();
        }
        $this->enquiry_model->delete_follow_up($follow_up_id);
        $data['id'] = $enquiry_id;
        $data['follow_up_list'] = $this->enquiry_model->getfollow_up_list($enquiry_id);

        $this->load->view('admin/frontoffice/followuplist', $data);
    }

    public function check_default($post_string) {
        return $post_string == '' ? FALSE : TRUE;
    }

    public function change_status() {

        $id = $this->input->post("id");
        $status = $this->input->post("status");

        if (!empty($id)) {
            $data = array('id' => $id, 'status' => $status);

            $this->enquiry_model->changeStatus($data);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        } else {

            $array = array('status' => 'fail', 'error' => '', 'message' => $this->lang->line('update_message'));
        }

        echo json_encode($array);
    }

    public function getCities(){
        $stateId = $this->input->post('stateId');
        $response = [];
        if(trim($stateId)!= ""){
            $response = $this->geo_model->getCityByState($stateId);
        }
        exit(json_encode($response));
    }

    public function getWards(){
        $cityId = $this->input->post('cityId');
        $response = [];
        if(trim($cityId)!= ""){
            $response = $this->geo_model->getWardsByCity($cityId);
        }
        exit(json_encode($response));
    }

    public function enquiryexamsmarks(){
        if (!$this->rbac->hasPrivilege('add_enquiry_exam_marks', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'front_office');
        $this->session->set_userdata('sub_menu', 'admin/enquiryexamsmarks');
        $data['class_list'] = $this->class_model->get();
        $data["source_select"] = "";
        $data["status"] = "";

        if (isset($_POST["search"])) {
            $this->form_validation->set_rules('enquiry_from_date', 'Enquiry From Date', 'required');
            $this->form_validation->set_rules('enquiry_to_date', 'Enquiry To Date', 'required');
          
            if ($this->form_validation->run() == FALSE) {

            }else{
            $enquiry_from_date = $this->input->post("enquiry_from_date");
            $enquiry_to_date = $this->input->post("enquiry_to_date");
            $class = $this->input->post("class");
            $source = $this->input->post("source");
            // $status = $this->input->post("status");
            $exam_status = $this->input->post("exam_status");

            // print_r($enquiry_to_date);die;
            if (!empty($enquiry_date)) {
                $exp = explode(" - ", $enquiry_date);
                $date_from = date("Y-m-d", strtotime(str_replace('/', '-', $exp[0])));
                $date_to = date("Y-m-d", strtotime(str_replace('/', '-', $exp[1])));
            } else {
                $date_from = "";
                $date_to = "";
            }
            // print_r($date_from);
            // print_r($date_to);die;
            $data["source_select"] = $source;
            $data["status"] = $status;
            $enquiry_list = $this->enquiry_model->searchEnquiry($source, $status = 'won', $enquiry_from_date, $enquiry_to_date, $class, $exam_status, $page = 'exam_marks','');
        }
            }else {

                    $enquiry_list = $this->enquiry_model->getenquiry_list(null , null);
                    // $enquiry_list1 = $this->enquiry_model->enquiry();
                    // print_r($enquiry_list1);die;
                    
                }
                // print_r($enquiry_list);die;
                foreach ($enquiry_list as $key => $value) {

                    $follow_up = $this->enquiry_model->getFollowByEnquiry($value["id"]);
                    if(!empty($follow_up)){
                    $enquiry_list[$key]["followupdate"] = $follow_up["date"];
                    $enquiry_list[$key]["next_date"] = $follow_up["next_date"];
                    $enquiry_list[$key]["response"] = $follow_up["response"];
                    $enquiry_list[$key]["note"] = $follow_up["note"];
                    $enquiry_list[$key]["followup_by"] = $follow_up["followup_by"];
                    }
            }


        $data['states'] = $this->geo_model->getStates();
        $data['categories'] = $this->category_model->get();
        $data['enquiry_list'] = $enquiry_list;
        // $data['enquiry_list1'] = $enquiry_list1;
        $data['enquiry_status'] = $this->enquiry_status;
        $data['Reference'] = $this->enquiry_model->get_reference();
        $data['sourcelist'] = $this->enquiry_model->getComplaintSource();


        $this->load->view('layout/header');
        $this->load->view('admin/frontoffice/examenquiryview', $data);
        $this->load->view('layout/footer');
        // print_r('hii');
    }

    public function addExamMarks()
    {
        if (!$this->rbac->hasPrivilege('add_enquiry_exam_marks', 'can_add')) {
            access_denied();
        }
    
        $this->form_validation->set_rules('enq_id', 'Enquiry Id', 'required|integer');
        $this->form_validation->set_rules(
            'marks',
            'Marks',
            'required|numeric|greater_than_equal_to[0]',
            [
                'greater_than_equal_to' => 'Marks cannot be negative.'
            ]
        );
        $this->form_validation->set_rules('exam_status', 'Exam Status', 'required');
    
        if ($this->form_validation->run() == FALSE) {
    
            $msg = array(
                'enq_id'      => form_error('enq_id'),
                'marks'       => form_error('marks'),
                'exam_status' => form_error('exam_status')
            );
    
            $array = array(
                'status'  => 'fail',
                'error'   => $msg,
                'message' => ''
            );
    
        } else {
    
            $enq_id = (int) $this->input->post('enq_id');
    
            $enquiry = array(
                'exam_marks'  => trim($this->input->post('marks')),
                'exam_status' => trim($this->input->post('exam_status'))
            );
    
            $update = $this->enquiry_model->addenquirymarks($enquiry, $enq_id);
    
            if ($update) {
                $array = array(
                    'status'  => 'success',
                    'error'   => '',
                    'message' => $this->lang->line('success_message')
                );
            } else {
                $array = array(
                    'status'  => 'fail',
                    'error'   => '',
                    'message' => 'Update failed or no changes made'
                );
            }
        }
    
        echo json_encode($array);
    }
}