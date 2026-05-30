<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 *
 */
class Generatecertificate extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->library('Customlib');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('generate_certificate', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Certificate');
        $this->session->set_userdata('sub_menu', 'admin/generatecertificate');

        $certificateList = $this->Certificate_model->getstudentcertificate();
        $data['certificateList'] = $certificateList;
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/certificate/generatecertificate', $data);
        $this->load->view('layout/footer', $data);
    }

    public function search()
    {
        $this->session->set_userdata('top_menu', 'Certificate');
        $this->session->set_userdata('sub_menu', 'admin/generatecertificate');

        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $certificateList = $this->Certificate_model->getstudentcertificate();
        $data['certificateList'] = $certificateList;
        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/generatecertificate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');
            $data['selected_certificate_id'] = $certificate = $this->input->post('certificate_id');

            if (isset($search)) {
                $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

                $this->form_validation->set_rules('certificate_id', $this->lang->line('certificate'), 'trim|required|xss_clean');
                if ($this->form_validation->run() == false) {
                } else {
                    $data['searchby'] = "filter";
                    $data['class_id'] = $this->input->post('class_id');
                    $data['section_id'] = $this->input->post('section_id');
                    $certificate = $this->input->post('certificate_id');
                    $certificateResult = $this->Generatecertificate_model->getcertificatebyid($certificate);
                    $data['certificateResult'] = $certificateResult;
                    if ($certificate == 1) {
                        $resultlist = $this->student_model->disabletudentsByClassSectionAndDisReason($class, $section, $certificate);
                    } else {
                        //$resultlist = $this->student_model->searchByClassSection($class, $section);
	                    $resultlist = $this->student_model->searchByClassSectionForCertificate($class, $section, $certificate);
                    }
                    $data['resultlist'] = $resultlist;
                    $title = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                    $data['title'] = $this->lang->line('std_dtl_for') . ' ' . $title['class'] . "(" . $title['section'] . ")";
                }
            }
            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/generatecertificate', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function generate($student, $class, $certificate)
    {
        $certificateResult = $this->Generatecertificate_model->getcertificatebyid($certificate);
        $data['certificateResult'] = $certificateResult;
        $data['sch_setting'] = $this->setting_model->get();
        $resultlist = $this->student_model->searchByClassStudent($class, $student);
        $data['resultlist'] = $resultlist;

        $this->load->view('admin/certificate/transfercertificate', $data);
    }

    // public function generatemultipledd() {
    //     $studentid = $this->input->post('data');
    //     $student_array = json_decode($studentid);
    //     $class = $this->input->post('class_id');
    //     $results = array();
    //     foreach ($student_array as $key => $value) {
    //         $student = $value->student_id;
    //         $result = $this->student_model->searchByClassStudent($class, $student);
    //         $results[] = $result;
    //         $certificate = $this->input->post('certificate_id');
    //         $certificateResult = $this->Generatecertificate_model->getcertificatebyid($certificate);
    //         $data['certificateResult'] = $certificateResult;
    //     }
    //     $data['resultlist'] = $results;
    //     $this->load->view('admin/certificate/stugeneratecertificate', $data);
    // }

    public function generatemultiple()
    {

        $studentid = $this->input->post('data');
        $student_array = json_decode($studentid);
        $certificate_id = $this->input->post('certificate_id');
        $class = $this->input->post('class_id');
        $data = array();
        $results = array();
        $std_arr = array();
        $data['sch_setting'] = $this->setting_model->get();
        $data['certificate'] = $this->Generatecertificate_model->getcertificatebyid($certificate_id);
        foreach ($student_array as $key => $value) {
            $std_arr[] = $value->student_id;
        }
        $data['students'] = $this->student_model->getStudentsByArray($std_arr);


        if ($certificate_id === '2') {
            $certificates = $this->load->view('admin/certificate/bonadite', $data, true);
        } elseif ($certificate_id === '1') {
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
    }

    public function canceltc()
    {
        $this->form_validation->set_rules('description', 'description', 'trim|required|xss_clean');
        $this->form_validation->set_rules('student_id', 'student_id', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $msg = array(
                'description' => form_error('description'),
                'student_id' => form_error('student_id'),
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            $data = array('is_active' => "yes", 'dis_reason' => NULL, 'dis_note' => NULL, 'disable_at' => NULL);
            $studentid = $this->input->post('student_id');
            $data['cancel_tc_reason'] = $this->input->post('description');
            $this->student_model->disableStudent($studentid, $data);
            $array = array('status' => 'success', 'error' => '', 'message' => 'Tc canceled successfuly.');
        }

        echo json_encode($array);
    }
}