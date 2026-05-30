<?php

use Razorpay\IFSC\Bank;
use Razorpay\IFSC\IFSC;
use Razorpay\IFSC\Client;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Student extends Admin_Controller
{

    public $sch_setting_detail = array();
    public function __construct()
    {
        parent::__construct();
        $this->config->load('app-config');
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('encoding_lib');
        $this->load->library('Spreadsheet');
        $this->load->model("vendorlist_model");
        $this->load->model("classteacher_model");
        $this->load->model("librarymanagement_model");
        $this->load->model("studentfeemaster_model");
        $this->load->model("enquiry_model");
        $this->load->model(array("timeline_model", "student_edit_field_model", "geo_model"));
        $this->blood_group = $this->config->item('bloodgroup');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->role;
    }
    public function index()
    {
        $data['title'] = 'Student List';
        $student_result = $this->student_model->get();
        $data['studentlist'] = $student_result;
        $this->load->view('layout/header', $data);
        $this->load->view('student/studentList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function multiclass()
    {
        if (!$this->rbac->hasPrivilege('multi_class_student', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/multiclass');
        $data['title'] = 'student fees';
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
        } else {
            $class = $this->class_model->get();
            $data['classlist'] = $class;
            $data['student_due_fee'] = array();
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $classes = $this->classsection_model->allClassSections();

            $data['classes'] = $classes;

            $students = $this->studentsession_model->searchMultiStudentByClassSection($class_id, $section_id);
            $data['students'] = $students;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('student/multiclass', $data);
        $this->load->view('layout/footer', $data);
    }

    public function studentreport()
    {
        if (!$this->rbac->hasPrivilege('student_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/student_report');
        $setting_result = $this->setting_model->get();
        $data['current_session_id'] = $current_session_id = $setting_result[0]['session_id'];
        $data['title'] = 'student fee';
        $data['title'] = 'student fee';
        $genderList = $this->customlib->getGender();
        $data['genderList'] = $genderList;
        $RTEstatusList = $this->customlib->getRteStatus();
        $data['RTEstatusList'] = $RTEstatusList;
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data["subject_groups"] = $this->student_model->getSubjectGroups($current_session_id);
        $userdata = $this->customlib->getUserData();
        $carray = array();
        $data['fields'] = $this->customfield_model->get_custom_fields('students', 1);

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentReport', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            if ($this->form_validation->run() == false) {
                $this->load->view('layout/header', $data);
                $this->load->view('student/studentReport', $data);
                $this->load->view('layout/footer', $data);
            } else {
                $class = $this->input->post('class_id');
                $section = $this->input->post('section_id');
                $category_id = $this->input->post('category_id');
                $gender = $this->input->post('gender');
                $rte = $this->input->post('rte');
                $subject_group = $this->input->post('subject_group');
                $search = $this->input->post('search');
                if (isset($search)) {
                    if ($search == 'search_filter') {
                        $resultlist = $this->student_model->searchByClassSectionCategoryGenderRte($class, $section, $category_id, $gender, $rte, $subject_group);
                        $data['resultlist'] = $resultlist;
                    }
                    $data['class_id'] = $class;
                    $data['section_id'] = $section;
                    $data['category_id'] = $category_id;
                    $data['gender'] = $gender;
                    $data['rte_status'] = $rte;

                    $this->load->view('layout/header', $data);
                    $this->load->view('student/studentReport', $data);
                    $this->load->view('layout/footer', $data);
                }
            }
        }
    }
    public function studenttcreport()
    {
        // print_r('hii');die;
        if (!$this->rbac->hasPrivilege('student_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/studenttcreport');
        $setting_result = $this->setting_model->get();
        $data['current_session_id'] = $current_session_id = $setting_result[0]['session_id'];
        $data['title'] = 'student tc report';
        $genderList = $this->customlib->getGender();
        $data['genderList'] = $genderList;
        $RTEstatusList = $this->customlib->getRteStatus();
        $data['RTEstatusList'] = $RTEstatusList;
        $class = $this->class_model->get();
        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['classlist'] = $class;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $userdata = $this->customlib->getUserData();
        $carray = array();
        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {
                $carray[] = $cvalue["id"];
            }
        }
        $category = $this->category_model->get();
        $data['categorylist'] = $category;

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {
            $between_date = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $search_type = $_POST['search_type'];
        } else {
            $between_date = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = $search_type = '';
        }
        // print_r(  $between_date);die;
        $from_date = date('Y-m-d', strtotime($between_date['from_date']));
        $to_date = date('Y-m-d', strtotime($between_date['to_date']));

        $condition = " date_format(students.apply_for_tc,'%Y-%m-%d') between  '" . $from_date . "' and '" . $to_date . "'";
        $data['filter_label'] = date($this->customlib->getSchoolDateFormat(), strtotime($from_date)) . " To " . date($this->customlib->getSchoolDateFormat(), strtotime($to_date));
        $this->form_validation->set_rules('search_type', $this->lang->line('search') . " " . $this->lang->line('type'), 'trim|required|xss_clean');

        if ($this->input->server('REQUEST_METHOD') != "GET") {
            $data['date_of_admission'] = $this->input->post('date_of_admission');
            $data['date_of_tc'] = $this->input->post('date_of_tc');
            $data['tc_no'] = $this->input->post('tc_no');
            $search = $this->input->post('search');
            $data['class'] = $this->input->post('class_id');
            $data['section'] = $this->input->post('section_id');
            $data['category_id'] = $this->input->post('category_id');
            $data['gender'] = $this->input->post('gender');
            $data['rte'] = $this->input->post('rte');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $resultlist = $this->student_model->searchAllTC($condition, $data['tc_no'], $data['class'], $data['section'], $data['category_id'], $data['gender'], $data['rte']);
                    $data['resultlist'] = $resultlist;
                }
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentTcReport', $data);
        $this->load->view('layout/footer', $data);
    }

   
    public function idcardreport()
    {
        // Permission check
        if (!$this->rbac->hasPrivilege('student_report', 'can_view')) {
            access_denied();
        }

        // Set active menu
        $this->session->set_userdata([
            'top_menu' => 'Reports',
            'sub_menu' => 'Reports/idcardreport',
            'subsub_menu' => 'Reports/student_information/idcardreport'
        ]);

        // Load class list
        // $data['classlist'] = $this->class_model->get();

        $data['title'] = 'Student ID Card Report';

        // Set form validation rules
        $this->form_validation->set_rules('from_date', 'Date', 'trim|required|xss_clean');
        $this->form_validation->set_rules('to_date', 'Date', 'trim|required|xss_clean');
        $this->form_validation->set_rules('search_value', 'Search', 'trim|required|xss_clean');



        if ($this->form_validation->run() == false) {
            // First load or validation failed: just show the form
            $this->load->view('layout/header', $data);
            $this->load->view('student/idcardreport', $data);
            $this->load->view('layout/footer', $data);
            return;
        } else {

            // Form submitted and validated
            $from_date = $this->input->post('from_date');
            $to_date = $this->input->post('to_date');
            $search_value = $this->input->post('search_value');

            // print_r($from_date);die;

            // Get students for ID card
            $data['resultlist'] = $this->student_model->idcardreport($from_date, $to_date , $search_value);


            // echo "<pre>";
            // print_r($data['resultlist']);die;
            $data['from_date'] = $from_date;
            $data['to_date'] = $to_date;
        }

        // Load the view with student list
        $this->load->view('layout/header', $data);
        $this->load->view('student/idcardreport', $data);
        $this->load->view('layout/footer', $data);
    }

    
    public function update_idcard_status(){
    
        $result = $this->student_model->update_idcard_status();
        if($result){
          echo json_encode(['status' => 'success', 'message' => 'Id Card updated successfully']);
        }
        else{
          echo json_encode(['status' => 'error', 'message' => 'Failed to update']);
        }
      }


    public function download($student_id, $doc)
    {
        $this->load->helper('download');
        $filepath = "./uploads/student_documents/$student_id/" . $this->uri->segment(4);
        $data = file_get_contents($filepath);
        $name = $this->uri->segment(6);
        force_download($name, $data);
    }

    public function view($id)
    {
        // print_r($id);die;
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        // print_r($id);die;

        $marks = $this->student_model->get_students_marks($id);
        $data['current_year'] = $marks['current_year'];
        $data['previous_year'] = $marks['previous_year'];
        $data['previous_date'] = $marks['previous_date'];
        $data['current_date'] = $marks['current_date'];
        // echo "<pre>";
      // print_r($marks['previous_year']);die;
        $behaviour = $this->student_model->get_behaviour_records($id);
      

        // print_r($behaviour);die;
        $data['behaviour'] = $behaviour;



        $data['title'] = 'Student Details';
        $student = $this->student_model->get($id);
        $gradeList = $this->grade_model->get();
        $studentSession = $this->student_model->getStudentSession($id);

        $timeline = $this->timeline_model->getStudentTimeline($id, $status = '');
        $data["timeline_list"] = $timeline;

        $student_session_id = $studentSession["student_session_id"];

        $student_session = $studentSession["session"];
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $current_student_session = $this->student_model->get_studentsession($student['student_session_id']);

        $data["session"] = $current_student_session["session"];
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student['student_session_id'], null);

        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id'], null);
        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee'] = $student_due_fee;
        $siblings = $this->student_model->getMySiblings($student['parent_id'], $student['id']);

        $student_doc = $this->student_model->getstudentdoc($id);

        $data['student_doc'] = $student_doc;
        $data['student_doc_id'] = $id;
        $category_list = $this->category_model->get();
        $data['category_list'] = $category_list;
        $data['gradeList'] = $gradeList;
        $data['student'] = $student;

        $data['siblings'] = $siblings;
        $class_section = $this->student_model->getClassSection($student["class_id"]);
        $data['first_admission_class'] = '';
        if (!empty($student["first_admission_class"])) {
            $first_admission_class_model = $this->class_model->get($student["first_admission_class"]);
            $data['first_admission_class'] = $first_admission_class_model['class'] ?? '';
        }

        $data["class_section"] = $class_section;
        $session = $this->setting_model->getCurrentSession();

        $studentlistbysection = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;

        $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);

        $data['reason'] = $this->disable_reason_model->get();
        if ($student['is_active'] = 'no') {
            $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
        }

        $data['need_aproval'] = 0;
        $is_super_admin = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        if ($is_super_admin) {
            $data['need_aproval'] = 1;
        } else {
            $checkDisableApproval = $this->student_model->checkApprovalType($student['id'], 'disable');
            if (!empty($checkDisableApproval)) {
                if ($checkDisableApproval->status === '1') {
                    $data['need_aproval'] = 1;
                } elseif ($checkDisableApproval->status === '0') {
                    $data['need_aproval'] = 3;
                }
            }
        }
        $data['last_two_sessions'] = $this->student_model->getLasttwoStudentSessions($id, 0);

        if (sizeof($data['last_two_sessions']) == 1) {
            // $class_id = $data['last_two_sessions'][0]->class_id;
            // $class_object = $this->class_model->getPrevClassArrByid($class_id);
            $class_order = $data['last_two_sessions'][0]->class_order;
            $subject_order = $data['last_two_sessions'][0]->subject_order;
            $class_object = $this->class_model->getPrevClassArrByClassOrder($class_order, $subject_order);
            if (!empty($class_object)) {
                array_push($data['last_two_sessions'], (object) [
                    'class_id' => $class_object->id,
                    'student_session_id' => $data['last_two_sessions'][0]->student_session_id,
                    'class' => $class_object->class,
                    'is_promoted' => 0,
                ]);
            }
        }

        if (sizeof($data['last_two_sessions']) > 0) {
            foreach ($data['last_two_sessions'] as $i => $stud_session) {
                $data['last_two_sessions'][$i]->total_working_days
                    = $this->student_model->getTotalWorkingDays($stud_session->student_session_id);
                $data['last_two_sessions'][$i]->total_present_days
                    = $this->student_model->getTotalPresentDay($stud_session->student_session_id);
            }
        }
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
  
        //  phpinfo();die;

        $data['random_game_arr'] = ['Football', 'Volleyball', 'Kabaddi', 'Chess', 'Carom', 'Table Tennis', 'Athletics', 'Drawing', 'Art & Craft', 'Music'];
        // $data['total_working_days'] = $this->student_model->getTotalWorkingDays($student['student_session_id']);
        // $data['total_present_days'] = $this->student_model->getTotalPresentDay($student['student_session_id']);
        $this->load->view('layout/header', $data);
        $this->load->view('student/studentShow', $data);
        $this->load->view('layout/footer', $data);
    }


    // public function sendAdminForApproval()
    // {
    //     $this->form_validation->set_rules('type', 'type', 'required|trim|xss_clean');
    //     $this->form_validation->set_rules('student_id', 'student_id', 'required|trim|xss_clean');
    //     if ($this->form_validation->run() == true) {
    //         $type = $this->input->post('type');
    //         $student_id = $this->input->post('student_id');
    //         $check = $this->student_model->checkApprovalType($student_id, $type);
    //         if (!empty($check) && $check->status !== '3') {
    //             if ($check->status === '1') {
    //                 $array = array('status' => 'success', 'is_type' => '1', 'msg' => 'Your request has been approved.');
    //             } elseif ($check->status === '0') {
    //                 $array = array('status' => 'fail', 'msg' => 'Your request already sent to admin for approval.');
    //             }
    //         } else {
    //             $staff_record = $this->staff_model->get($this->customlib->getStaffID());
    //             $collected_by = " By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
    //             $cont = $collected_by . ' want to ' . $type . ' student.';
    //             $data = [
    //                 'type' => $type,
    //                 'student_id' => $student_id,
    //                 'sender_id' => $staff_record['id'],
    //                 'status' => '0',
    //                 'content' => $cont,
    //                 'return_url' => $_SERVER['HTTP_REFERER'],
    //                 'created_at' => date('Y-m-d H:i:s'),
    //             ];
    //             $array = array('status' => 'success', 'msg' => 'Your request sent to admin for approval.');
    //             if ($type == 'disable') {
    //                 $array['disable_approval_msg'] = 'Waititng for approval';
    //             } elseif ($type == 'discount') {
    //                 $array['discount_approval_msg'] = 'Waititng for approval';
    //             }
    //             $this->student_model->addUpdateAdminApproval($data);
    //         }
    //     } else {
    //         $array = array('status' => 'fail', 'msg' => 'Something went wrong.Please try again later.');
    //     }
    //     echo json_encode($array);
    //     exit();
    // }

    public function sendAdminForApproval()
    {
        $this->form_validation->set_rules('type', 'type', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_id', 'student_id', 'required|trim|xss_clean');
        if ($this->form_validation->run() == true) {
            $type = $this->input->post('type');
            $student_id = $this->input->post('student_id');
            $check = $this->student_model->checkApprovalType($student_id, $type);
            if (!empty($check) && $check->status !== '3') {
                if ($check->status === '1') {
                    $array = array('status' => 'success', 'is_type' => '1', 'msg' => 'Your request has been approved.');
                } elseif ($check->status === '0') {
                    $array = array('status' => 'fail', 'msg' => 'Your request already sent to admin for approval.');
                }
            } else {
                $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                $collected_by = " By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
                $cont = $collected_by . ' want to ' . $type . ' student.';
                $data = [
                    'type' => $type,
                    'student_id' => $student_id,
                    'sender_id' => $staff_record['id'],
                    'status' => '0',
                    'content' => $cont,
                    'return_url' => $_SERVER['HTTP_REFERER'],
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                // echo "<pre>";
                // print_r($this->input->post());
                // die;
                $data_arr = array(
                    'dis_reason' => $this->input->post('reason'),
                    'note' => $this->input->post('note'),
                    'student_id' => $this->input->post('student_id'),
                    'disable_at' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('disable_date'))),
                    'is_active' => 'no',
                );
                if ($this->input->post('reason') == '1') {
                    $last_tc_no = $this->student_model->getLastTcNo();
                    $data_arr['tc_no'] = (empty($last_tc_no) ? 950 : $last_tc_no) + 1;
                    $data_arr['apply_for_tc'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('apply_for_tc')));
                    $data_arr['dis_note'] = $this->input->post('dis_note');
                    $data_arr['last_exam_taken'] = join(' ', [$this->input->post('last_exam_taken_class'), $this->input->post('last_exam_taken_class_status')]);
                    $data_arr['paid_school_due'] = $this->input->post('paid_school_due');
                    $data_arr['total_working_days'] = $this->input->post('total_working_days');
                    $data_arr['total_present_days'] = $this->input->post('total_present_days');
                    $data_arr['games_play'] = implode(',', $this->input->post('games_play'));
                    $data_arr['last_studied_class'] = $this->input->post('last_studied_class');
                    $data_arr['is_student_pass'] = $this->input->post('is_student_pass');
                }
                $array = array('status' => 'success', 'msg' => 'Your request sent to admin for approval.');
                if ($type == 'disable') {
                    $array['disable_approval_msg'] = 'Waititng for approval';
                } elseif ($type == 'discount') {
                    $array['discount_approval_msg'] = 'Waititng for approval';
                }

                $this->student_model->addUpdateAdminApproval($data);
                $this->student_model->addRequestdData($data_arr);
            }
        } else {
            $array = array('status' => 'fail', 'msg' => 'Something went wrong.Please try again later.');
        }
        echo json_encode($array);
        exit();
    }

    public function exportformat()
    {
        $this->load->helper('download');
        $filepath = "./backend/import/import_student_sample_file.csv";
        $data = file_get_contents($filepath);
        $name = 'import_student_sample_file.csv';

        force_download($name, $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_delete')) {
            access_denied();
        }
        $this->student_model->remove($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> ' . $this->lang->line('delete_message') . '');
        redirect('student/search');
    }

    public function doc_delete($id, $student_id)
    {
        $this->student_model->doc_delete($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> ' . $this->lang->line('delete_message') . '');
        redirect('student/view/' . $student_id);
    }

    // public function create()
    // {

    //     if (!$this->rbac->hasPrivilege('student', 'can_add')) {
    //         access_denied();
    //     }
    //     $this->session->set_userdata('top_menu', 'Student Information');
    //     $this->session->set_userdata('sub_menu', 'student/create');
    //     $genderList = $this->customlib->getGender();
    //     $setting_result = $this->setting_model->get();
    //     $current_session_id = $setting_result[0]['session_id'];
    //     $data['genderList'] = $genderList;
    //     $data['sch_setting'] = $this->sch_setting_detail;
    //     $data['title'] = 'Add Student';
    //     $data['title_list'] = 'Recently Added Student';
    //     $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
    //     $data["student_categorize"] = 'class';
    //     $data["subject_groups"] = $this->student_model->getSubjectGroups($current_session_id);
    //     $data["fee_groups"] = $this->feesessiongroup_model->getFeesByGroupOnlyName();
    //     $session = $this->setting_model->getCurrentSession();
    //     $student_result = $this->student_model->getRecentRecord();
    //     $data['studentlist'] = $student_result;
    //     $class = $this->class_model->get('', $classteacher = 'yes');
    //     $data['classlist'] = $class;
    //     $userdata = $this->customlib->getUserData();
    //     $category = $this->category_model->get();
    //     $data['categorylist'] = $category;
    //     $houses = $this->student_model->gethouselist();

    //     $data['houses'] = $houses;
    //     $data["bloodgroup"] = $this->blood_group;
    //     $hostelList = $this->hostel_model->get();
    //     $data['hostelList'] = $hostelList;
    //     $vehroute_result = $this->vehroute_model->get();
    //     $data['vehroutelist'] = $vehroute_result;
    //     $custom_fields = $this->customfield_model->getByBelong('students');
    //     $data['religion'] = $this->student_model->getReligion();
    //     $data['states'] = $this->geo_model->getStates();
    //     $data['relation_tag'] = $this->student_model->getRelationTag();

    //     foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    //         if ($custom_fields_value['validation']) {
    //             $custom_fields_id = $custom_fields_value['id'];
    //             $custom_fields_name = $custom_fields_value['name'];
    //             $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
    //         }
    //     }
    //     $this->form_validation->set_rules('hfEnquiryId', $this->lang->line('enquiry_no'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('enquiry_no', $this->lang->line('enquiry_no'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('student_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('mobileno', 'Phone', 'trim|xss_clean|regex_match[/^[0-9]{10}$/]');
    //     $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

    //     // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean|regex_match[/^[0-9]{10}$/]');

    //     if (!$this->sch_setting_detail->adm_auto_insert) {

    //         $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), 'trim|required|xss_clean|is_unique[students.admission_no]');
    //     }
    //     $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
    //     $this->form_validation->set_rules(
    //         'roll_no',
    //         $this->lang->line('roll_no'),
    //         array(
    //             'trim',
    //             array('check_exists', array($this->student_model, 'valid_student_roll')),
    //         )
    //     );
    //     $this->form_validation->set_rules('file', 'Student Photo', 'callback_handle_upload');
    //     $this->form_validation->set_rules('father_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('father_name', $this->lang->line('father_name'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('father_phone', 'Phone', 'trim|required|xss_clean|regex_match[/^[0-9]{10}$/]');
    //     $this->form_validation->set_rules('father_occupation', 'Father Occupation', 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('father_pic', 'Father Photo', 'callback_handle_father_upload');
    //     $this->form_validation->set_rules('mother_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('mother_name', $this->lang->line('mother_name'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('mother_phone', 'Phone', 'trim|required|xss_clean|regex_match[/^[0-9]{10}$/]');
    //     $this->form_validation->set_rules('mother_occupation', 'Mother Occupation', 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('mother_pic', 'Mother Photo', 'callback_handle_mother_upload');
    //     if ($this->form_validation->run($this) == false) {
    //         $this->load->view('layout/header', $data);
    //         $this->load->view('student/studentCreate', $data);
    //         $this->load->view('layout/footer', $data);
    //     } else {
    //         $custom_field_post = $this->input->post("custom_fields[students]");
    //         $custom_value_array = array();
    //         if (!empty($custom_field_post)) {

    //             foreach ($custom_field_post as $key => $value) {
    //                 $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
    //                 $field_value = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
    //                 $array_custom = array(
    //                     'belong_table_id' => 0,
    //                     'custom_field_id' => $key,
    //                     'field_value' => $field_value,
    //                 );
    //                 $custom_value_array[] = $array_custom;
    //             }
    //         }

    //         $class_id = $this->input->post('class_id');
    //         $section_id = $this->input->post('section_id');

    //         $fees_discount = $this->input->post('fees_discount');

    //         $vehroute_id = $this->input->post('vehroute_id');
    //         $hostel_room_id = $this->input->post('hostel_room_id');
    //         if (empty($vehroute_id)) {
    //             $vehroute_id = 0;
    //         }
    //         if (empty($hostel_room_id)) {
    //             $hostel_room_id = 0;
    //         }

    //         $enquiryId = $this->input->post('hfEnquiryId');
    //         if (trim($enquiryId) == "") {
    //             $enquiryId = NULL;
    //         }

    //         $data_insert = array(
    //             'enquiry_id' => $enquiryId,
    //             'student_salutation' => $this->input->post('student_salutation'),
    //             'firstname' => $this->input->post('firstname'),
    //             'rte' => $this->input->post('rte'),
    //             'state' => $this->input->post('state'),
    //             'city' => $this->input->post('city'),
    //             'guardian_is' => $this->input->post('guardian_is'),
    //             'pincode' => $this->input->post('pincode'),
    //             'cast' => $this->input->post('cast'),
    //             'previous_school' => $this->input->post('previous_school'),
    //             'dob' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
    //             'adhar_no' => $this->input->post('adhar_no'),
    //             'samagra_id' => $this->input->post('samagra_id'),
    //             'account_holder_name' => $this->input->post('account_holder_name'),
    //             'bank_account_no' => $this->input->post('bank_account_no'),
    //             'bank_name' => $this->input->post('bank_name'),
    //             'ifsc_code' => $this->input->post('ifsc_code'),
    //             'guardian_occupation' => $this->input->post('guardian_occupation'),
    //             'guardian_email' => $this->input->post('guardian_email'),
    //             'gender' => $this->input->post('gender'),
    //             'guardian_name' => $this->input->post('guardian_name'),
    //             'guardian_relation' => $this->input->post('guardian_relation'),
    //             'guardian_phone' => $this->input->post('guardian_phone'),
    //             'guardian_address' => $this->input->post('guardian_address'),
    //             'subject_group' => $this->input->post('subject_group'),
    //             'first_admission_class' => $this->input->post('first_admission_class'),
    //             'vehroute_id' => $vehroute_id,
    //             'hostel_room_id' => $hostel_room_id,
    //             'note' => $this->input->post('note'),
    //             'is_active' => 'yes',
    //         );

    //         if (trim($this->input->post('current_address_line_1')) != "") {
    //             $data_insert['current_address_line1'] = $this->input->post('current_address_line_1');
    //         } else {
    //             $data_insert['current_address_line1'] = NULL;
    //         }

    //         if (trim($this->input->post('current_address_line_2')) != "") {
    //             $data_insert['current_address_line2'] = $this->input->post('current_address_line_2');
    //         } else {
    //             $data_insert['current_address_line2'] = NULL;
    //         }

    //         if (trim($this->input->post('current_address_city')) != "") {
    //             $data_insert['current_address_city'] = $this->input->post('current_address_city');
    //         } else {
    //             $data_insert['current_address_city'] = NULL;
    //         }

    //         if (trim($this->input->post('current_address_ward')) != "") {
    //             $data_insert['current_address_ward'] = $this->input->post('current_address_ward');
    //         } else {
    //             $data_insert['current_address_ward'] = NULL;
    //         }

    //         if (trim($this->input->post('current_address_state')) != "") {
    //             $data_insert['current_address_state'] = $this->input->post('current_address_state');
    //         } else {
    //             $data_insert['current_address_state'] = NULL;
    //         }

    //         if (trim($this->input->post('current_address_pincode')) != "") {
    //             $data_insert['current_address_pincode'] = $this->input->post('current_address_pincode');
    //         } else {
    //             $data_insert['current_address_pincode'] = NULL;
    //         }

    //         if (trim($this->input->post('permanent_address_line_1')) != "") {
    //             $data_insert['permanent_address_line1'] = $this->input->post('permanent_address_line_1');
    //         } else {
    //             $data_insert['permanent_address_line1'] = NULL;
    //         }

    //         if (trim($this->input->post('permanent_address_line_2')) != "") {
    //             $data_insert['permanent_address_line2'] = $this->input->post('permanent_address_line_2');
    //         } else {
    //             $data_insert['permanent_address_line2'] = NULL;
    //         }

    //         if (trim($this->input->post('permanent_address_city')) != "") {
    //             $data_insert['permanent_address_city'] = $this->input->post('permanent_address_city');
    //         } else {
    //             $data_insert['permanent_address_city'] = NULL;
    //         }

    //         if (trim($this->input->post('permanent_address_ward')) != "") {
    //             $data_insert['permanent_address_ward'] = $this->input->post('permanent_address_ward');
    //         } else {
    //             $data_insert['permanent_address_ward'] = NULL;
    //         }

    //         if (trim($this->input->post('permanent_address_state')) != "") {
    //             $data_insert['permanent_address_state'] = $this->input->post('permanent_address_state');
    //         } else {
    //             $data_insert['permanent_address_state'] = NULL;
    //         }

    //         if (trim($this->input->post('permanent_address_pincode')) != "") {
    //             $data_insert['permanent_address_pincode'] = $this->input->post('permanent_address_pincode');
    //         } else {
    //             $data_insert['permanent_address_pincode'] = NULL;
    //         }

    //         if ($this->input->post('gender') == 'Female') {
    //             $data_insert['image'] = 'uploads/student_images/default_female.jpg';
    //         } else {
    //             $data_insert['image'] = 'uploads/student_images/default_male.jpg';
    //         }
    //         $house = $this->input->post('house');
    //         $blood_group = $this->input->post('blood_group');
    //         $measurement_date = $this->input->post('measure_date');

    //         $roll_no = $this->input->post('roll_no');
    //         $lastname = $this->input->post('lastname');
    //         $category_id = $this->input->post('category_id');
    //         $religion = $this->input->post('religion');
    //         $mobileno = $this->input->post('mobileno');
    //         $email = $this->input->post('email');
    //         $admission_date = $this->input->post('admission_date');
    //         $height = $this->input->post('height');
    //         $weight = $this->input->post('weight');
    //         $father_name = $this->input->post('father_name');
    //         $father_phone = $this->input->post('father_phone');
    //         $father_occupation = $this->input->post('father_occupation');
    //         $mother_name = $this->input->post('mother_name');
    //         $mother_phone = $this->input->post('mother_phone');
    //         $mother_occupation = $this->input->post('mother_occupation');
    //         $father_salutation = $this->input->post('father_salutation');
    //         $mother_salutation = $this->input->post('mother_salutation');
    //         $father_annual_income = $this->input->post('father_annual_income');
    //         $relation_tag_id = $this->input->post('relation_tag');

    //         if (isset($measurement_date)) {
    //             $data_insert['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
    //         }

    //         if (isset($house)) {
    //             $data_insert['school_house_id'] = $this->input->post('house');
    //         }
    //         if (isset($blood_group)) {

    //             $data_insert['blood_group'] = $this->input->post('blood_group');
    //         }

    //         if (isset($roll_no)) {

    //             $data_insert['roll_no'] = $this->input->post('roll_no');
    //         }

    //         if (isset($lastname)) {

    //             $data_insert['lastname'] = $this->input->post('lastname');
    //         }

    //         if (isset($category_id)) {

    //             $data_insert['category_id'] = $this->input->post('category_id');
    //         }

    //         if (isset($religion)) {

    //             $data_insert['religion'] = $this->input->post('religion');
    //         }

    //         if (isset($mobileno)) {

    //             $data_insert['mobileno'] = $this->input->post('mobileno');
    //         }

    //         if (isset($email)) {

    //             $data_insert['email'] = $this->input->post('email');
    //         }

    //         if (isset($admission_date)) {

    //             $data_insert['admission_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('admission_date')));
    //         }

    //         if (isset($height)) {

    //             $data_insert['height'] = $this->input->post('height');
    //         }

    //         if (isset($weight)) {

    //             $data_insert['weight'] = $this->input->post('weight');
    //         }

    //         if (isset($father_name)) {

    //             $data_insert['father_name'] = $this->input->post('father_name');
    //         }

    //         if (isset($father_phone)) {

    //             $data_insert['father_phone'] = $this->input->post('father_phone');
    //         }

    //         if (isset($father_occupation)) {

    //             $data_insert['father_occupation'] = $this->input->post('father_occupation');
    //         }

    //         if (isset($mother_name)) {

    //             $data_insert['mother_name'] = $this->input->post('mother_name');
    //         }

    //         if (isset($mother_phone)) {

    //             $data_insert['mother_phone'] = $this->input->post('mother_phone');
    //         }

    //         if (isset($mother_occupation)) {

    //             $data_insert['mother_occupation'] = $this->input->post('mother_occupation');
    //         }

    //         if (isset($father_salutation)) {
    //             $data_insert['father_salutation'] = $this->input->post('father_salutation');
    //         }

    //         if (isset($mother_salutation)) {
    //             $data_insert['mother_salutation'] = $this->input->post('mother_salutation');
    //         }

    //         if (isset($father_annual_income)) {
    //             $data_insert['father_annual_income'] = $this->input->post('father_annual_income');
    //         }

    //         if (isset($relation_tag_id)) {
    //             $data_insert['relation_tag_id'] = $this->input->post('relation_tag');
    //         }

    //         $insert = true;
    //         $data_setting = array();
    //         $data_setting['id'] = $this->sch_setting_detail->id;
    //         $data_setting['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
    //         $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
    //         $admission_no = 0;

    //         if ($this->sch_setting_detail->adm_auto_insert) {
    //             if ($this->sch_setting_detail->adm_update_status) {

    //                 //$admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
    //                 //$last_student         = $this->student_model->lastRecord();

    //                 $last_student = $this->student_model->getLastAdmissionNo();
    //                 $lastAdmCount = 0;
    //                 if (!empty($last_student)) {
    //                     $lastAdmCount = $last_student[0]['adm_last_count'];
    //                 }

    //                 //$last_admission_digit = str_replace($this->sch_setting_detail->adm_prefix, "", $last_student->admission_no);
    //                 //$admission_no                = $this->sch_setting_detail->adm_prefix . sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $last_admission_digit + 1);

    //                 $admission_no = sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $lastAdmCount + 1);
    //                 $data_insert['admission_no'] = $admission_no;
    //             } else {
    //                 $admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
    //                 $data_insert['admission_no'] = $admission_no;
    //             }

    //             $admission_no_exists = $this->student_model->check_adm_exists($admission_no);
    //             if ($admission_no_exists) {
    //                 $insert = false;
    //             }
    //         } else {
    //             $data_insert['admission_no'] = $this->input->post('admission_no');
    //         }
    //         if ($insert) {
    //             $insert_id = $this->student_model->add($data_insert, $data_setting);

    //             //Update last admission count
    //             $this->student_model->updateAdmissionLastCount($admission_no);
    //             ////Add in library
    //             $this->addInlibrary($insert_id, $admission_no);

    //             if (!empty($custom_value_array)) {
    //                 $this->customfield_model->insertRecord($custom_value_array, $insert_id);
    //             }
    //             $data_new = array(
    //                 'student_id' => $insert_id,
    //                 'class_id' => $class_id,
    //                 'section_id' => $section_id,
    //                 'session_id' => $session,
    //                 'fees_discount' => $fees_discount,
    //             );
    //             $this->student_model->add_student_session($data_new);
    //             //Attached fee group
    //             if (!empty($this->input->post('fee_group'))) {
    //                 $result = $this->student_model->get_student_session($data_new);
    //                 $_insert_array = array(
    //                     'student_session_id' => $result->id,
    //                     'fee_session_group_id' => $this->input->post('fee_group'),
    //                 );
    //                 $this->studentfeemaster_model->add($_insert_array);
    //             }

    //             //                $user_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
    //             $user_password = $this->student_login_prefix . $admission_no;
    //             $sibling_id = $this->input->post('sibling_id');
    //             $data_student_login = array(
    //                 'username' => $user_password,
    //                 'password' => $user_password,
    //                 'user_id' => $insert_id,
    //                 'role' => 'student',
    //                 'is_new' => '1',
    //             );

    //             $this->user_model->add($data_student_login);
    //             ///Sms
    //             // if (isset($mobileno)) {
    //             //     $phone = isset($mobileno) && !empty($mobileno) ? $mobileno : $this->input->post('guardian_phone');
    //             //     $_parent_login_detail = array('id' => $insert_id, 'credential_for' => 'Student', 'contact_no' => $phone, 'username' => $user_password, 'password' => $user_password, 'link' => base_url('site/userlogin'));
    //             //     $this->mailsmsconf->sendOnlySMS('login_credential', $_parent_login_detail);
    //             // }

    //             if ($sibling_id > 0) {
    //                 $student_sibling = $this->student_model->get($sibling_id);
    //                 $update_student = array(
    //                     'id' => $insert_id,
    //                     'parent_id' => $student_sibling['parent_id'],
    //                 );
    //                 $student_sibling = $this->student_model->add($update_student);
    //             } else {
    //                 //                    $parent_password   = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
    //                 $temp = $insert_id;
    //                 $parent_password =  $admission_no;
    //                 // Example DOB from DB (students.dob)

    //                $password = date('dmY', strtotime($data_insert['dob']));  

    //                 $data_parent_login = array(
    //                     'username' => $parent_password,
    //                     'password' => $password,
    //                     'user_id' => 0,
    //                     'role' => 'parent',
    //                     'childs' => $temp,
    //                     'is_new' => '1',
    //                 );
    //                 $ins_parent_id = $this->user_model->add($data_parent_login);
    //                 $update_student = array(
    //                     'id' => $insert_id,
    //                     'parent_id' => $ins_parent_id,
    //                 );
    //                 $this->student_model->add($update_student);
    //                 ///Sms for login credential
    //                 $_parent_login_detail = array('id' => $insert_id, 'credential_for' => 'Parent', 'contact_no' => $this->input->post('guardian_phone'), 'username' => $parent_password, 'password' => $password, 'link' => base_url('site/userlogin'));
    //                 $this->mailsmsconf->sendOnlySMS('parent_login_credential', $_parent_login_detail);
    //                 //for thank you message to parent
    //                 $class_model = $this->class_model->get($this->input->post('class_id'), $classteacher = 'yes');
    //                 $section_model = $this->student_model->getSectionById($this->input->post('section_id'));
    //                 if (!empty($this->input->post('house'))) {
    //                     $house_model = $this->student_model->gethouseById($this->input->post('house'));
    //                     $house_name = $house_model->house_name;
    //                 } else {
    //                     $house_name = '';
    //                 }
    //                 //For Thankyou message
    //                 $thanku = [
    //                     'gurdian_name' => $this->input->post('guardian_name'),
    //                     'student_name' => $this->input->post('firstname'),
    //                     'class_name' => $class_model['class'],
    //                     'section_name' => $section_model->section,
    //                     'admission_number' => $admission_no,
    //                     'house_name' => $house_name,
    //                     'phone' => $this->input->post('guardian_phone'),
    //                 ];
    //                 $this->mailsmsconf->sendOnlySMS('thankyou', $thanku);
    //             }

    //             if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
    //                 $fileInfo = pathinfo($_FILES["file"]["name"]);
    //                 $img_name = $insert_id . '.' . $fileInfo['extension'];
    //                 move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/student_images/" . $img_name);
    //                 $data_img = array('id' => $insert_id, 'image' => 'uploads/student_images/' . $img_name);
    //                 $this->student_model->add($data_img);
    //             }

    //             if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
    //                 $fileInfo = pathinfo($_FILES["father_pic"]["name"]);
    //                 $img_name = $insert_id . "father" . '.' . $fileInfo['extension'];
    //                 move_uploaded_file($_FILES["father_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
    //                 $data_img = array('id' => $insert_id, 'father_pic' => 'uploads/student_images/' . $img_name);
    //                 $this->student_model->add($data_img);
    //             }
    //             if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
    //                 $fileInfo = pathinfo($_FILES["mother_pic"]["name"]);
    //                 $img_name = $insert_id . "mother" . '.' . $fileInfo['extension'];
    //                 move_uploaded_file($_FILES["mother_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
    //                 $data_img = array('id' => $insert_id, 'mother_pic' => 'uploads/student_images/' . $img_name);
    //                 $this->student_model->add($data_img);
    //             }

    //             if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
    //                 $fileInfo = pathinfo($_FILES["guardian_pic"]["name"]);
    //                 $img_name = $insert_id . "guardian" . '.' . $fileInfo['extension'];
    //                 move_uploaded_file($_FILES["guardian_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
    //                 $data_img = array('id' => $insert_id, 'guardian_pic' => 'uploads/student_images/' . $img_name);
    //                 $this->student_model->add($data_img);
    //             }

    //             if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
    //                 $uploaddir = './uploads/student_documents/' . $insert_id . '/';
    //                 if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
    //                     die("Error creating folder $uploaddir");
    //                 }
    //                 $fileInfo = pathinfo($_FILES["first_doc"]["name"]);
    //                 $first_title = $this->input->post('first_title');
    //                 $file_name = $_FILES['first_doc']['name'];
    //                 $exp = explode(' ', $file_name);
    //                 $imp = implode('_', $exp);
    //                 $img_name = $uploaddir . $imp;
    //                 move_uploaded_file($_FILES["first_doc"]["tmp_name"], $img_name);
    //                 $data_img = array('student_id' => $insert_id, 'title' => $first_title, 'doc' => $imp);
    //                 $this->student_model->adddoc($data_img);
    //             }
    //             if (isset($_FILES["second_doc"]) && !empty($_FILES['second_doc']['name'])) {
    //                 $uploaddir = './uploads/student_documents/' . $insert_id . '/';
    //                 if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
    //                     die("Error creating folder $uploaddir");
    //                 }
    //                 $fileInfo = pathinfo($_FILES["second_doc"]["name"]);
    //                 $second_title = $this->input->post('second_title');
    //                 $file_name = $_FILES['second_doc']['name'];
    //                 $exp = explode(' ', $file_name);
    //                 $imp = implode('_', $exp);
    //                 $img_name = $uploaddir . $imp;
    //                 move_uploaded_file($_FILES["second_doc"]["tmp_name"], $img_name);
    //                 $data_img = array('student_id' => $insert_id, 'title' => $second_title, 'doc' => $imp);
    //                 $this->student_model->adddoc($data_img);
    //             }

    //             if (isset($_FILES["fourth_doc"]) && !empty($_FILES['fourth_doc']['name'])) {
    //                 $uploaddir = './uploads/student_documents/' . $insert_id . '/';
    //                 if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
    //                     die("Error creating folder $uploaddir");
    //                 }
    //                 $fileInfo = pathinfo($_FILES["fourth_doc"]["name"]);
    //                 $fourth_title = $this->input->post('fourth_title');
    //                 $file_name = $_FILES['fourth_doc']['name'];
    //                 $exp = explode(' ', $file_name);
    //                 $imp = implode('_', $exp);
    //                 $img_name = $uploaddir . $imp;
    //                 move_uploaded_file($_FILES["fourth_doc"]["tmp_name"], $img_name);
    //                 $data_img = array('student_id' => $insert_id, 'title' => $fourth_title, 'doc' => $imp);
    //                 $this->student_model->adddoc($data_img);
    //             }
    //             if (isset($_FILES["fifth_doc"]) && !empty($_FILES['fifth_doc']['name'])) {
    //                 $uploaddir = './uploads/student_documents/' . $insert_id . '/';
    //                 if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
    //                     die("Error creating folder $uploaddir");
    //                 }
    //                 $fileInfo = pathinfo($_FILES["fifth_doc"]["name"]);
    //                 $fifth_title = $this->input->post('fifth_title');
    //                 $file_name = $_FILES['fifth_doc']['name'];
    //                 $exp = explode(' ', $file_name);
    //                 $imp = implode('_', $exp);
    //                 $img_name = $uploaddir . $imp;

    //                 move_uploaded_file($_FILES["fifth_doc"]["tmp_name"], $img_name);
    //                 $data_img = array('student_id' => $insert_id, 'title' => $fifth_title, 'doc' => $imp);
    //                 $this->student_model->adddoc($data_img);
    //             }
    //             $sender_details = array('student_id' => $insert_id, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
    //             $this->mailsmsconf->mailsms('student_admission', $sender_details);


    //             $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $user_password, 'password' => $user_password, 'contact_no' => $this->input->post('mobileno'), 'email' => $this->input->post('email'));
    //             $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

    //             if ($sibling_id > 0) {
    //             } else {
    //                 $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $parent_password, 'password' => $parent_password, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
    //                 $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
    //             }

    //             $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
    //             redirect('student/create');
    //         } else {

    //             $data['error_message'] = $this->lang->line('admission_no') . ' ' . $admission_no . ' ' . $this->lang->line('already_exists');
    //             $this->load->view('layout/header', $data);
    //             $this->load->view('student/studentCreate', $data);
    //             $this->load->view('layout/footer', $data);
    //         }
    //     }
    // }

    public function create()
    {

        if (!$this->rbac->hasPrivilege('student', 'can_add')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/create');
        $genderList = $this->customlib->getGender();
        $setting_result = $this->setting_model->get();
        $current_session_id = $setting_result[0]['session_id'];
        $data['genderList'] = $genderList;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['title'] = 'Add Student';
        $data['title_list'] = 'Recently Added Student';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data["student_categorize"] = 'class';
        $data["subject_groups"] = $this->student_model->getSubjectGroups($current_session_id);
        $data["fee_groups"] = $this->feesessiongroup_model->getFeesByGroupOnlyName();
        $session = $this->setting_model->getCurrentSession();
        $student_result = $this->student_model->getRecentRecord();
        $data['studentlist'] = $student_result;
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        $houses = $this->student_model->gethouselist();
        $data['houses'] = $houses;
        $data["bloodgroup"] = $this->blood_group;
        $hostelList = $this->hostel_model->get();
        $data['hostelList'] = $hostelList;
        $vehroute_result = $this->vehroute_model->get();
        $data['vehroutelist'] = $vehroute_result;
        $custom_fields = $this->customfield_model->getByBelong('students');
        $data['religion'] = $this->student_model->getReligion();
        $data['states'] = $this->geo_model->getStates();
        $data['relation_tag'] = $this->student_model->getRelationTag();

        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }
        $this->form_validation->set_rules('hfEnquiryId', $this->lang->line('enquiry_no'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('enquiry_no', $this->lang->line('enquiry_no'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('student_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mobileno', 'Phone', 'trim|xss_clean|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean|regex_match[/^[0-9]{10}$/]');

        if (!$this->sch_setting_detail->adm_auto_insert) {

            $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), 'trim|required|xss_clean|is_unique[students.admission_no]');
        }
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        $this->form_validation->set_rules(
            'roll_no',
            $this->lang->line('roll_no'),
            array(
                'trim',
                array('check_exists', array($this->student_model, 'valid_student_roll')),
            )
        );
        $this->form_validation->set_rules('file', 'Student Photo', 'callback_handle_upload');
        $this->form_validation->set_rules('father_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_name', $this->lang->line('father_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_phone', 'Phone', 'trim|required|xss_clean|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('father_occupation', 'Father Occupation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_pic', 'Father Photo', 'callback_handle_father_upload');
        $this->form_validation->set_rules('mother_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_name', $this->lang->line('mother_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_phone', 'Phone', 'trim|required|xss_clean|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('mother_occupation', 'Mother Occupation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_pic', 'Mother Photo', 'callback_handle_mother_upload');
        if ($this->form_validation->run($this) == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $custom_field_post = $this->input->post("custom_fields[students]");
            $custom_value_array = array();
            if (!empty($custom_field_post)) {

                foreach ($custom_field_post as $key => $value) {
                    $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                    $field_value = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                    $array_custom = array(
                        'belong_table_id' => 0,
                        'custom_field_id' => $key,
                        'field_value' => $field_value,
                    );
                    $custom_value_array[] = $array_custom;
                }
            }

            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $fees_discount = $this->input->post('fees_discount');

            $vehroute_id = $this->input->post('vehroute_id');
            $hostel_room_id = $this->input->post('hostel_room_id');
            if (empty($vehroute_id)) {
                $vehroute_id = 0;
            }
            if (empty($hostel_room_id)) {
                $hostel_room_id = 0;
            }

            $enquiryId = $this->input->post('hfEnquiryId');
            if (trim($enquiryId) == "") {
                $enquiryId = NULL;
            }

            $data_insert = array(
                'enquiry_id' => $enquiryId,
                'student_salutation' => $this->input->post('student_salutation'),
                'firstname' => $this->input->post('firstname'),
                'rte' => $this->input->post('rte'),
                'state' => $this->input->post('state'),
                'city' => $this->input->post('city'),
                'guardian_is' => $this->input->post('guardian_is'),
                'pincode' => $this->input->post('pincode'),
                'cast' => $this->input->post('cast'),
                'previous_school' => $this->input->post('previous_school'),
                'dob' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                'adhar_no' => $this->input->post('adhar_no'),
                'samagra_id' => $this->input->post('samagra_id'),
                'account_holder_name' => $this->input->post('account_holder_name'),
                'bank_account_no' => $this->input->post('bank_account_no'),
                'bank_name' => $this->input->post('bank_name'),
                'ifsc_code' => $this->input->post('ifsc_code'),
                'guardian_occupation' => $this->input->post('guardian_occupation'),
                'guardian_email' => $this->input->post('guardian_email'),
                'gender' => $this->input->post('gender'),
                'guardian_name' => $this->input->post('guardian_name'),
                'guardian_relation' => $this->input->post('guardian_relation'),
                'guardian_phone' => $this->input->post('guardian_phone'),
                'guardian_address' => $this->input->post('guardian_address'),
                'subject_group' => $this->input->post('subject_group'),
                'first_admission_class' => $this->input->post('first_admission_class'),
                'vehroute_id' => $vehroute_id,
                'hostel_room_id' => $hostel_room_id,
                'note' => $this->input->post('note'),
                'is_active' => 'yes',
            );

            if (trim($this->input->post('current_address_line_1')) != "") {
                $data_insert['current_address_line1'] = $this->input->post('current_address_line_1');
            } else {
                $data_insert['current_address_line1'] = NULL;
            }

            if (trim($this->input->post('current_address_line_2')) != "") {
                $data_insert['current_address_line2'] = $this->input->post('current_address_line_2');
            } else {
                $data_insert['current_address_line2'] = NULL;
            }

            if (trim($this->input->post('current_address_city')) != "") {
                $data_insert['current_address_city'] = $this->input->post('current_address_city');
            } else {
                $data_insert['current_address_city'] = NULL;
            }

            if (trim($this->input->post('current_address_ward')) != "") {
                $data_insert['current_address_ward'] = $this->input->post('current_address_ward');
            } else {
                $data_insert['current_address_ward'] = NULL;
            }

            if (trim($this->input->post('current_address_state')) != "") {
                $data_insert['current_address_state'] = $this->input->post('current_address_state');
            } else {
                $data_insert['current_address_state'] = NULL;
            }

            if (trim($this->input->post('current_address_pincode')) != "") {
                $data_insert['current_address_pincode'] = $this->input->post('current_address_pincode');
            } else {
                $data_insert['current_address_pincode'] = NULL;
            }

            if (trim($this->input->post('permanent_address_line_1')) != "") {
                $data_insert['permanent_address_line1'] = $this->input->post('permanent_address_line_1');
            } else {
                $data_insert['permanent_address_line1'] = NULL;
            }

            if (trim($this->input->post('permanent_address_line_2')) != "") {
                $data_insert['permanent_address_line2'] = $this->input->post('permanent_address_line_2');
            } else {
                $data_insert['permanent_address_line2'] = NULL;
            }

            if (trim($this->input->post('permanent_address_city')) != "") {
                $data_insert['permanent_address_city'] = $this->input->post('permanent_address_city');
            } else {
                $data_insert['permanent_address_city'] = NULL;
            }

            if (trim($this->input->post('permanent_address_ward')) != "") {
                $data_insert['permanent_address_ward'] = $this->input->post('permanent_address_ward');
            } else {
                $data_insert['permanent_address_ward'] = NULL;
            }

            if (trim($this->input->post('permanent_address_state')) != "") {
                $data_insert['permanent_address_state'] = $this->input->post('permanent_address_state');
            } else {
                $data_insert['permanent_address_state'] = NULL;
            }

            if (trim($this->input->post('permanent_address_pincode')) != "") {
                $data_insert['permanent_address_pincode'] = $this->input->post('permanent_address_pincode');
            } else {
                $data_insert['permanent_address_pincode'] = NULL;
            }

            if ($this->input->post('gender') == 'Female') {
                $data_insert['image'] = 'uploads/student_images/default_female.jpg';
            } else {
                $data_insert['image'] = 'uploads/student_images/default_male.jpg';
            }
            $house = $this->input->post('house');
            $blood_group = $this->input->post('blood_group');
            $measurement_date = $this->input->post('measure_date');

            $roll_no = $this->input->post('roll_no');
            $lastname = $this->input->post('lastname');
            $category_id = $this->input->post('category_id');
            $religion = $this->input->post('religion');
            $mobileno = $this->input->post('mobileno');
            $email = $this->input->post('email');
            $admission_date = $this->input->post('admission_date');
            $height = $this->input->post('height');
            $weight = $this->input->post('weight');
            $father_name = $this->input->post('father_name');
            $father_phone = $this->input->post('father_phone');
            $father_occupation = $this->input->post('father_occupation');
            $mother_name = $this->input->post('mother_name');
            $mother_phone = $this->input->post('mother_phone');
            $mother_occupation = $this->input->post('mother_occupation');
            $father_salutation = $this->input->post('father_salutation');
            $mother_salutation = $this->input->post('mother_salutation');
            $father_annual_income = $this->input->post('father_annual_income');
            $relation_tag_id = $this->input->post('relation_tag');

            if (isset($measurement_date)) {
                $data_insert['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
            }

            if (isset($house)) {
                $data_insert['school_house_id'] = $this->input->post('house');
            }
            if (isset($blood_group)) {

                $data_insert['blood_group'] = $this->input->post('blood_group');
            }

            if (isset($roll_no)) {

                $data_insert['roll_no'] = $this->input->post('roll_no');
            }

            if (isset($lastname)) {

                $data_insert['lastname'] = $this->input->post('lastname');
            }

            if (isset($category_id)) {

                $data_insert['category_id'] = $this->input->post('category_id');
            }

            if (isset($religion)) {

                $data_insert['religion'] = $this->input->post('religion');
            }

            if (isset($mobileno)) {

                $data_insert['mobileno'] = $this->input->post('mobileno');
            }

            if (isset($email)) {

                $data_insert['email'] = $this->input->post('email');
            }

            if (isset($admission_date)) {

                $data_insert['admission_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('admission_date')));
            }

            if (isset($height)) {

                $data_insert['height'] = $this->input->post('height');
            }

            if (isset($weight)) {

                $data_insert['weight'] = $this->input->post('weight');
            }

            if (isset($father_name)) {

                $data_insert['father_name'] = $this->input->post('father_name');
            }

            if (isset($father_phone)) {

                $data_insert['father_phone'] = $this->input->post('father_phone');
            }

            if (isset($father_occupation)) {

                $data_insert['father_occupation'] = $this->input->post('father_occupation');
            }

            if (isset($mother_name)) {

                $data_insert['mother_name'] = $this->input->post('mother_name');
            }

            if (isset($mother_phone)) {

                $data_insert['mother_phone'] = $this->input->post('mother_phone');
            }

            if (isset($mother_occupation)) {

                $data_insert['mother_occupation'] = $this->input->post('mother_occupation');
            }

            if (isset($father_salutation)) {
                $data_insert['father_salutation'] = $this->input->post('father_salutation');
            }

            if (isset($mother_salutation)) {
                $data_insert['mother_salutation'] = $this->input->post('mother_salutation');
            }

            if (isset($father_annual_income)) {
                $data_insert['father_annual_income'] = $this->input->post('father_annual_income');
            }

            if (isset($relation_tag_id)) {
                $data_insert['relation_tag_id'] = $this->input->post('relation_tag');
            }

            $insert = true;
            $data_setting = array();
            $data_setting['id'] = $this->sch_setting_detail->id;
            $data_setting['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
            $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
            $admission_no = 0;

            if ($this->sch_setting_detail->adm_auto_insert) {
                if ($this->sch_setting_detail->adm_update_status) {

                    //$admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
                    //$last_student         = $this->student_model->lastRecord();

                    $last_student = $this->student_model->getLastAdmissionNo();
                    $lastAdmCount = 0;
                    if (!empty($last_student)) {
                        $lastAdmCount = $last_student[0]['adm_last_count'];
                    }

                    //$last_admission_digit = str_replace($this->sch_setting_detail->adm_prefix, "", $last_student->admission_no);
                    //$admission_no                = $this->sch_setting_detail->adm_prefix . sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $last_admission_digit + 1);

                    $admission_no = sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $lastAdmCount + 1);
                    $data_insert['admission_no'] = $admission_no;
                } else {
                    $admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
                    $data_insert['admission_no'] = $admission_no;
                }

                $admission_no_exists = $this->student_model->check_adm_exists($admission_no);
                if ($admission_no_exists) {
                    $insert = false;
                }
            } else {
                $data_insert['admission_no'] = $this->input->post('admission_no');
            }
            if ($insert) {
                $insert_id = $this->student_model->add($data_insert, $data_setting);
                //Update last admission count
                $this->student_model->updateAdmissionLastCount($admission_no);
                if (!empty($enquiryId)) {
                    $this->student_model->updateAdmissionEnquiryStatus($enquiryId);
                }

                ////Add in library
                $this->addInlibrary($insert_id, $admission_no);

                if (!empty($custom_value_array)) {
                    $this->customfield_model->insertRecord($custom_value_array, $insert_id);
                }
                $data_new = array(
                    'student_id' => $insert_id,
                    'class_id' => $class_id,
                    'section_id' => $section_id,
                    'session_id' => $session,
                    'fees_discount' => $fees_discount,
                );
                $this->student_model->add_student_session($data_new);
                //Attached fee group
                if (!empty($this->input->post('fee_group'))) {
                    $result = $this->student_model->get_student_session($data_new);
                    $_insert_array = array(
                        'student_session_id' => $result->id,
                        'fee_session_group_id' => $this->input->post('fee_group'),
                    );
                    $this->studentfeemaster_model->add($_insert_array);
                }

                //                $user_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                $user_password = $this->student_login_prefix . $admission_no;
                $sibling_id = $this->input->post('sibling_id');
                $data_student_login = array(
                    'username' => $user_password,
                    'password' => $user_password,
                    'user_id' => $insert_id,
                    'role' => 'student',
                    'is_new' => '1',
                );

                $this->user_model->add($data_student_login);
                ///Sms
                // if (isset($mobileno)) {
                //     $phone = isset($mobileno) && !empty($mobileno) ? $mobileno : $this->input->post('guardian_phone');
                //     $_parent_login_detail = array('id' => $insert_id, 'credential_for' => 'Student', 'contact_no' => $phone, 'username' => $user_password, 'password' => $user_password, 'link' => base_url('site/userlogin'));
                //     $this->mailsmsconf->sendOnlySMS('login_credential', $_parent_login_detail);
                // }

                if ($sibling_id > 0) {
                    $student_sibling = $this->student_model->get($sibling_id);
                    $update_student = array(
                        'id' => $insert_id,
                        'parent_id' => $student_sibling['parent_id'],
                    );
                    $student_sibling = $this->student_model->add($update_student);
                } else {
                    //                    $parent_password   = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                    $temp = $insert_id;
                    $parent_password =  $admission_no;
                    // Example DOB from DB (students.dob)

                   $password = date('dmY', strtotime($data_insert['dob']));  

                    $data_parent_login = array(
                        'username' => $parent_password,
                        'password' => $password,
                        'user_id' => 0,
                        'role' => 'parent',
                        'childs' => $temp,
                        'is_new' => '1',
                    );
                    $ins_parent_id = $this->user_model->add($data_parent_login);
                    $update_student = array(
                        'id' => $insert_id,
                        'parent_id' => $ins_parent_id,
                    );
                    $this->student_model->add($update_student);
                    ///Sms for login credential
                    $_parent_login_detail = array('id' => $insert_id, 'credential_for' => 'Parent', 'contact_no' => $this->input->post('guardian_phone'), 'username' => $parent_password, 'password' => $password, 'link' => base_url('site/userlogin'));
                    // $this->mailsmsconf->sendOnlySMS('parent_login_credential', $_parent_login_detail);
                    //for thank you message to parent
                    $class_model = $this->class_model->get($this->input->post('class_id'), $classteacher = 'yes');
                    $section_model = $this->student_model->getSectionById($this->input->post('section_id'));
                    if (!empty($this->input->post('house'))) {
                        $house_model = $this->student_model->gethouseById($this->input->post('house'));
                        $house_name = $house_model->house_name;
                    } else {
                        $house_name = '';
                    }
                    //For Thankyou message
                    $thanku = [
                        'gurdian_name' => $this->input->post('guardian_name'),
                        'student_name' => $this->input->post('firstname'),
                        'class_name' => $class_model['class'],
                        'section_name' => $section_model->section,
                        'admission_number' => $admission_no,
                        'house_name' => $house_name,
                        'phone' => $this->input->post('guardian_phone'),
                    ];
                    // $this->mailsmsconf->sendOnlySMS('thankyou', $thanku);
                }

                if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                    $fileInfo = pathinfo($_FILES["file"]["name"]);
                    $img_name = $insert_id . '.' . $fileInfo['extension'];
                    move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/student_images/" . $img_name);
                    $data_img = array('id' => $insert_id, 'image' => 'uploads/student_images/' . $img_name);
                    $this->student_model->add($data_img);
                    $student_image_path = $data_img['image'];
                }

                if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                    $fileInfo = pathinfo($_FILES["father_pic"]["name"]);
                    $img_name = $insert_id . "father" . '.' . $fileInfo['extension'];
                    move_uploaded_file($_FILES["father_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                    $data_img = array('id' => $insert_id, 'father_pic' => 'uploads/student_images/' . $img_name);
                    $this->student_model->add($data_img);
                    $father_image_path = $data_img['father_pic'];
                }
                if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                    $fileInfo = pathinfo($_FILES["mother_pic"]["name"]);
                    $img_name = $insert_id . "mother" . '.' . $fileInfo['extension'];
                    move_uploaded_file($_FILES["mother_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                    $data_img = array('id' => $insert_id, 'mother_pic' => 'uploads/student_images/' . $img_name);          
                    $this->student_model->add($data_img);
                    $mother_image_path = $data_img['mother_pic'];
                }

                if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
                    $fileInfo = pathinfo($_FILES["guardian_pic"]["name"]);
                    $img_name = $insert_id . "guardian" . '.' . $fileInfo['extension'];
                    move_uploaded_file($_FILES["guardian_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                    $data_img = array('id' => $insert_id, 'guardian_pic' => 'uploads/student_images/' . $img_name);
                    $this->student_model->add($data_img);
                }

                if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
                    $uploaddir = './uploads/student_documents/' . $insert_id . '/';
                    if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                        die("Error creating folder $uploaddir");
                    }
                    $fileInfo = pathinfo($_FILES["first_doc"]["name"]);
                    $first_title = $this->input->post('first_title');
                    $file_name = $_FILES['first_doc']['name'];
                    $exp = explode(' ', $file_name);
                    $imp = implode('_', $exp);
                    $img_name = $uploaddir . $imp;
                    move_uploaded_file($_FILES["first_doc"]["tmp_name"], $img_name);
                    $data_img = array('student_id' => $insert_id, 'title' => $first_title, 'doc' => $imp);
                    $this->student_model->adddoc($data_img);
                }
                if (isset($_FILES["second_doc"]) && !empty($_FILES['second_doc']['name'])) {
                    $uploaddir = './uploads/student_documents/' . $insert_id . '/';
                    if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                        die("Error creating folder $uploaddir");
                    }
                    $fileInfo = pathinfo($_FILES["second_doc"]["name"]);
                    $second_title = $this->input->post('second_title');
                    $file_name = $_FILES['second_doc']['name'];
                    $exp = explode(' ', $file_name);
                    $imp = implode('_', $exp);
                    $img_name = $uploaddir . $imp;
                    move_uploaded_file($_FILES["second_doc"]["tmp_name"], $img_name);
                    $data_img = array('student_id' => $insert_id, 'title' => $second_title, 'doc' => $imp);
                    $this->student_model->adddoc($data_img);
                }

                if (isset($_FILES["fourth_doc"]) && !empty($_FILES['fourth_doc']['name'])) {
                    $uploaddir = './uploads/student_documents/' . $insert_id . '/';
                    if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                        die("Error creating folder $uploaddir");
                    }
                    $fileInfo = pathinfo($_FILES["fourth_doc"]["name"]);
                    $fourth_title = $this->input->post('fourth_title');
                    $file_name = $_FILES['fourth_doc']['name'];
                    $exp = explode(' ', $file_name);
                    $imp = implode('_', $exp);
                    $img_name = $uploaddir . $imp;
                    move_uploaded_file($_FILES["fourth_doc"]["tmp_name"], $img_name);
                    $data_img = array('student_id' => $insert_id, 'title' => $fourth_title, 'doc' => $imp);
                    $this->student_model->adddoc($data_img);
                }
                if (isset($_FILES["fifth_doc"]) && !empty($_FILES['fifth_doc']['name'])) {
                    $uploaddir = './uploads/student_documents/' . $insert_id . '/';
                    if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                        die("Error creating folder $uploaddir");
                    }
                    $fileInfo = pathinfo($_FILES["fifth_doc"]["name"]);
                    $fifth_title = $this->input->post('fifth_title');
                    $file_name = $_FILES['fifth_doc']['name'];
                    $exp = explode(' ', $file_name);
                    $imp = implode('_', $exp);
                    $img_name = $uploaddir . $imp;

                    move_uploaded_file($_FILES["fifth_doc"]["tmp_name"], $img_name);
                    $data_img = array('student_id' => $insert_id, 'title' => $fifth_title, 'doc' => $imp);
                    $this->student_model->adddoc($data_img);
                }
                $sender_details = array('student_id' => $insert_id, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
                $this->mailsmsconf->mailsms('student_admission', $sender_details);


                $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $user_password, 'password' => $user_password, 'contact_no' => $this->input->post('mobileno'), 'email' => $this->input->post('email'));
                $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

                if ($sibling_id > 0) {
                } else {
                    $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $parent_password, 'password' => $parent_password, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
                    $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
                }
                $admission_data = $this->send_details_to_the_parents($insert_id);

                // $excelPath = $this->generateAdmissionExcel([
                //     'admission_no' => $admission_no,
                //     'firstname' => $data_insert['firstname'],
                //     'lastname' => $data_insert['lastname'],
                //     'class_name' => $class_model['class'],
                //     'section_name' => $section_model->section,
                //     'father_name' => $data_insert['father_name'],
                //     'mother_name' => $data_insert['mother_name'],
                //     'guardian_phone' => $data_insert['guardian_phone'],
                //     'father_phone' => $data_insert['father_phone'],
                //     'mother_phone' => $data_insert['mother_phone'],
                //     'gender' => $data_insert['gender'],
                //     'dob' => $data_insert['dob'],
                //     'image' => $student_image_path,
                //     'student_id' => $insert_id,
                //     'father_pic' => $father_image_path,
                //     'mother_pic' => $mother_image_path,
                //     'address' => $data_insert['current_address_line1']
                // ]);

                // // Email config remains the same
                // $email_conf = $this->emailconfig_model->get();
                // $vendor_list = $this->vendorlist_model->get();

                // $this->load->library('email');

                // $config = [
                //     'protocol' => 'smtp',
                //     'smtp_host' => $email_conf->smtp_server,
                //     'smtp_port' => $email_conf->smtp_port,
                //     'smtp_user' => $email_conf->smtp_username,
                //     'smtp_pass' => $email_conf->smtp_password,
                //     'smtp_crypto' => $email_conf->ssl_tls,
                //     'mailtype' => 'html',
                //     'charset' => 'utf-8',
                //     'newline' => "\r\n"
                // ];
                // $this->email->initialize($config);
              
                // $this->email->from($email_conf->smtp_username, 'School System');
                // $this->email->to($vendor_list[0]->email);
                // $this->email->subject('New Admission Details');
                // $this->email->message(
                //     'Please find attached:<br>
                //      1. Student Details Excel<br>
                //      2. Student & Parents Photos ZIP'
                // );
                
                // if (!empty($excelPath['excel']) && file_exists($excelPath['excel'])) {
                //     $this->email->attach($excelPath['excel']);
                // }
                
                // if (!empty($excelPath['zip']) && file_exists($excelPath['zip'])) {
                //     $this->email->attach($excelPath['zip']);
                // }
                
                // if($this->email->send()){
                $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                //    }
                redirect('student/create');
            } else {

                $data['error_message'] = $this->lang->line('admission_no') . ' ' . $admission_no . ' ' . $this->lang->line('already_exists');
                $this->load->view('layout/header', $data);
                $this->load->view('student/studentCreate', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    public function send_details_to_the_parents($student_id)
    {
        $details = $this->student_model->get($student_id);

        if (empty($details)) {
            return false;
        }
        // Prepare parent phone
        if (!empty($details['father_phone'])) {

            // Remove all non-numeric characters
            $phone = preg_replace('/\D/', '', $details['father_phone']);
        
            // Remove leading country code if already present
            if (substr($phone, 0, 2) == '91') {
                $phone = substr($phone, 2);
            }
        
            // Final number with country code
            $to = '91' . $phone;
        } else {
            return false;
        }
        // Call WhatsApp sender
        return $this->sendWhatsAppAdmissionDetails(
            $to,
            $details
        );

    }

    public function sendWhatsAppAdmissionDetails($to, $details)
    {
        // print_r($details);
        // die;
        $token = '55fb1d2c1a867159dff41a4de431cbdf176fb9c09a23aa611f56cc3a71d535dd';
        $apiUrl = "https://app.veblika.com/api/v2/whatsapp-business/messages";
        $phoneNoId = '459283053940328';

        // Approved WhatsApp template name
        $templateName = 'new_admission_entity';
        $languageCode = 'en';

        // Template body parameters (MUST match template order)
        $bodyParams = [
            $details['father_name'],          
            $details['firstname'] . ' ' . $details['lastname']           
        ];
        $student_token = $details['id']; // your encryption method
        $payload = [
            'to' => $to,
            'phoneNoId' => $phoneNoId,
            'type' => 'template',
            'name' => $templateName,
            'language' => ['code' => 'en'],
            'bodyParams' => [
                $details['father_name'],
                $details['firstname'],
            ],
            'buttons' => [
                [
                    'type' => 'button',
                    'sub_type' => 'url',
                    'text' => "$student_token"
                ]
            ]
        ];

        // print_r($payload);die;
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'http_code' => $httpCode,
            'response' => $response
        ];
    }

    public function generateAdmissionExcel($student)
    {
        $admnNo = $student['admission_no'];
        $uploadDir = FCPATH . 'uploads/';
    
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
    
        /* =========================
         * 1) STUDENT EXCEL
         * ========================= */
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
    
        $sheet->fromArray([
            ['Admission No', 'Name', 'Class', 'Section', 'Gender', 'DOB', 'Father Phone', 'Mother Phone', 'Address'],

            [
                $admnNo,
                $student['firstname'] . ' ' . $student['lastname'],
                $student['class_name'],
                $student['section_name'],
                $student['gender'],
                $student['dob'],
                $student['father_phone'],
                $student['mother_phone'],
                $student['address']
            ]
        ]);
    
        // Excel name = Admission Number
        $excelPath = $uploadDir . $admnNo . '.xlsx';
        (new Xlsx($spreadsheet))->save($excelPath);
    
        /* =========================
         * 2) PHOTOS ZIP (Student + Parents)
         * ========================= */
        $zipPath = $uploadDir . $admnNo . '_photos.zip';
        $zip = new ZipArchive();
    
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {

            $admnNo = $student['admission_no'];
        
            // Student Photo
            if (!empty($student['image']) && file_exists(FCPATH . $student['image'])) {
                $zip->addFile(
                    FCPATH . $student['image'],
                    $admnNo . '_student.' . pathinfo($student['image'], PATHINFO_EXTENSION)
                );
            }
        
            // Father Photo
            if (!empty($student['father_pic']) && file_exists(FCPATH . $student['father_pic'])) {
                $zip->addFile(
                    FCPATH . $student['father_pic'],
                    $admnNo . '_father.' . pathinfo($student['father_pic'], PATHINFO_EXTENSION)
                );
            }
        
            // Mother Photo
            if (!empty($student['mother_pic']) && file_exists(FCPATH . $student['mother_pic'])) {
                $zip->addFile(
                    FCPATH . $student['mother_pic'],
                    $admnNo . '_mother.' . pathinfo($student['mother_pic'], PATHINFO_EXTENSION)
                );
            }
        
            $zip->close();
        }
        
    
        return [
            'excel' => $excelPath,
            'zip'   => $zipPath
        ];
    }

    private function addInlibrary($student, $library_card_no)
    {
        $data = array(
            'member_type' => 'student',
            'member_id' => $student,
            'library_card_no' => $library_card_no,
        );

        $this->librarymanagement_model->add($data);
    }
    public function create_doc()
    {

        $this->form_validation->set_rules('first_title', $this->lang->line('title'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('first_doc', $this->lang->line('document'), 'callback_handle_uploadcreate_doc');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'first_title' => form_error('first_title'),
                'first_doc' => form_error('first_doc'),
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            $student_id = $this->input->post('student_id');
            if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
                $uploaddir = './uploads/student_documents/' . $student_id . '/';
                if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                    die("Error creating folder $uploaddir");
                }

                $fileInfo = pathinfo($_FILES["first_doc"]["name"]);
                $first_title = $this->input->post('first_title');
                $file_name = $_FILES['first_doc']['name'];
                $exp = explode(' ', $file_name);
                $imp = implode('_', $exp);
                $img_name = $uploaddir . basename($imp);
                move_uploaded_file($_FILES["first_doc"]["tmp_name"], $img_name);
                $data_img = array('student_id' => $student_id, 'title' => $first_title, 'doc' => $imp);
                $this->student_model->adddoc($data_img);
            }

            $msg = $this->lang->line('success_message');
            $array = array('status' => 'success', 'error' => '', 'message' => $msg);
        }
        echo json_encode($array);
    }

    public function handle_uploadcreate_doc()
    {

        $image_validate = $this->config->item('file_validate');
        // print_r($image_validate);die;

        if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {

            $file_type = $_FILES["first_doc"]['type'];
            $file_size = $_FILES["first_doc"]["size"];
            $file_name = $_FILES["first_doc"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mtype = finfo_file($finfo, $_FILES['first_doc']['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mtype, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('file_type_not_allowed'));
                return false;
            }

            if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('extension_not_allowed'));
                return false;
            }
            if ($file_size > $image_validate['upload_size']) {
                $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                return false;
            }

            return true;
        } else {
            $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('the_file_field_is_required'));
            return false;
        }
        return true;
    }


    public function handle_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {

            $file_type = $_FILES["file"]['type'];
            $file_size = $_FILES["file"]["size"];
            $file_name = $_FILES["file"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['file']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        } else {
            $this->form_validation->set_message('handle_upload', "Please upload image");
            return false;
        }
        return true;
    }

    public function handle_father_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {

            $file_type = $_FILES["father_pic"]['type'];
            $file_size = $_FILES["father_pic"]["size"];
            $file_name = $_FILES["father_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['father_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_father_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_father_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_father_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_father_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        } else {
            $this->form_validation->set_message('handle_father_upload', "Please upload image");
            return false;
        }
        return true;
    }

    public function handle_mother_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {

            $file_type = $_FILES["mother_pic"]['type'];
            $file_size = $_FILES["mother_pic"]["size"];
            $file_name = $_FILES["mother_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['mother_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_mother_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_mother_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_mother_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_mother_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        } else {
            $this->form_validation->set_message('handle_mother_upload', "Please upload image");
            return false;
        }
        return true;
    }

    public function handle_guardian_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {

            $file_type = $_FILES["guardian_pic"]['type'];
            $file_size = $_FILES["guardian_pic"]["size"];
            $file_name = $_FILES["guardian_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['guardian_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_guardian_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_guardian_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_guardian_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_guardian_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function sendpassword()
    {

        //$student_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'student', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'));

        //$msg = $this->mailsmsconf->mailsms('login_credential', $student_login_detail);
        $student = $this->student_model->get($this->input->post('student_id'));
        if (!empty($student)) {
            $phone_number = '';
            if (is_numeric($student['mobileno'])) {
                $phone_number = $student['mobileno'];
            } else {
                if ($student['guardian_is'] == 'mother') {
                    if (is_numeric($student['mother_phone'])) {
                        $phone_number = $student['mother_phone'];
                    } elseif (is_numeric($student['father_phone'])) {
                        $phone_number = $student['father_phone'];
                    }
                } else {
                    if (is_numeric($student['father_phone'])) {
                        $phone_number = $student['father_phone'];
                    } elseif (is_numeric($student['mother_phone'])) {
                        $phone_number = $student['mother_phone'];
                    }
                }
            }

            //$student_login_detail = array('id' => $student['id'], 'credential_for' => 'Student', 'username' => $student['username'], 'password' => $student['password'], 'contact_no' => $phone_number, 'email' => $student['email'], 'link' => base_url('site/userlogin'));
            //                        $this->mailsmsconf->mailsms('login_credential', $student_login_detail);
            //$this->mailsmsconf->sendOnlySMS('login_credential', $student_login_detail);
            ///Parent

            $parent_phone = $student['guardian_is'] == 'mother' ? $student['mother_phone'] : $student['father_phone'];
            $student_login_detail = array('id' => $student['id'], 'credential_for' => 'Student', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $parent_phone, 'email' => $this->input->post('email'), 'link' => base_url('site/userlogin'));
            $this->mailsmsconf->sendOnlySMS('login_credential', $student_login_detail);
        }
        //        $student_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'Student', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'), 'link' => base_url('site/userlogin'));
        ////                        $this->mailsmsconf->mailsms('login_credential', $student_login_detail);
        //                        $this->mailsmsconf->sendOnlySMS('login_credential', $student_login_detail);
    }

    public function send_parent_password()
    {
        //$parent_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'parent', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'));

        //$msg = $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);

        $parent_phone = $this->input->post('contact_no');
        $parent_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'Parent', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'), 'link' => base_url('site/userlogin'));
        $this->mailsmsconf->sendOnlySMS('login_credential', $parent_login_detail);
    }

    public function import()
    {
        if (!$this->rbac->hasPrivilege('import_student', 'can_view')) {
            access_denied();
        }
        $data['title'] = 'Import Student';
        $data['title_list'] = 'Recently Added Student';
        $session = $this->setting_model->getCurrentSession();
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();

        $category = $this->category_model->get();

        //$fields = array('admission_no', 'roll_no', 'firstname', 'lastname', 'gender', 'dob', 'category_id', 'religion', 'cast', 'mobileno', 'email', 'admission_date', 'blood_group', 'school_house_id', 'height', 'weight', 'measurement_date', 'father_name', 'father_phone', 'father_occupation', 'mother_name', 'mother_phone', 'mother_occupation', 'guardian_is', 'guardian_name', 'guardian_relation', 'guardian_email', 'guardian_phone', 'guardian_occupation', 'guardian_address', 'current_address', 'permanent_address', 'bank_account_no', 'bank_name', 'ifsc_code', 'adhar_no', 'samagra_id', 'rte', 'previous_school', 'note');
        $fields = array('admission_no', 'roll_no', 'firstname', 'lastname', 'gender', 'dob', 'category_id', 'religion', 'cast', 'mobileno', 'email', 'admission_date', 'blood_group', 'school_house_id', 'height', 'weight', 'measurement_date', 'father_name', 'father_phone', 'father_occupation', 'mother_name', 'mother_phone', 'mother_occupation', 'guardian_is', 'guardian_name', 'guardian_relation', 'guardian_email', 'guardian_phone', 'guardian_occupation', 'guardian_address', 'current_address_line1', 'current_address_line2', 'bank_account_no', 'bank_name', 'ifsc_code', 'rte', 'previous_school', 'note');

        $data["fields"] = $fields;
        $data['categorylist'] = $category;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_csv_upload');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/import', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $student_categorize = 'class';
            if ($student_categorize == 'class') {
                $section = 0;
            } else if ($student_categorize == 'section') {

                $section = $this->input->post('section_id');
            }
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $session = $this->setting_model->getCurrentSession();
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                if ($ext == 'csv') {
                    $file = $_FILES['file']['tmp_name'];
                    $this->load->library('CSVReader');
                    $result = $this->csvreader->parse_file($file);
                    //echo "<pre>";print_r($result);echo "<pre>";die;
                    if (!empty($result)) {
                        $rowcount = 0;
                        $stud_table_cols = $this->db->list_fields('students');

                        for ($i = 1; $i <= count($result); $i++) {
                            $student_custom_fields = array();
                            $student_data[$i] = array();
                            $n = 0;
                            foreach ($result[$i] as $key => $value) {

                                if (in_array($key, $stud_table_cols)) {
                                    //$student_data[$i][$fields[$n]] = $this->encoding_lib->toUTF8($result[$i][$key]);
                                    $student_data[$i][$key] = $this->encoding_lib->toUTF8($result[$i][$key]);
                                    $student_data[$i]['is_active'] = 'yes';
                                    //$n++;
                                } else {
                                    $this->db->select("id")
                                        ->from("custom_fields")
                                        ->where("name", str_replace('_', ' ', $key))
                                        ->where("belong_to", "students");
                                    $query = $this->db->get();
                                    $custom_fields_result = $query->result_array();
                                    if (count($custom_fields_result) > 0) {
                                        $student_custom_fields[$custom_fields_result[0]['id']] = $value;
                                    }
                                }
                            }

                            $roll_no = $student_data[$i]["roll_no"];
                            $adm_no = $student_data[$i]["admission_no"];
                            $mobile_no = $student_data[$i]["mobileno"];
                            $email = $student_data[$i]["email"];
                            $guardian_phone = $student_data[$i]["guardian_phone"];
                            $guardian_email = $student_data[$i]["guardian_email"];
                            $data_setting = array();
                            $data_setting['id'] = $this->sch_setting_detail->id;
                            $data_setting['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
                            $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;

                            if ($this->form_validation->is_unique($adm_no, 'students.admission_no')) {

                                if (!empty($roll_no)) {

                                    if ($this->student_model->check_rollno_exists($roll_no, 0, $class_id, $section)) {

                                        $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('record_already_exists') . '</div>');

                                        $insert_id = "";
                                    } else {

                                        $insert_id = $this->student_model->add($student_data[$i], $data_setting);
                                    }
                                } else {

                                    $insert_id = $this->student_model->add($student_data[$i], $data_setting);
                                }
                            } else {

                                $insert_id = "";
                            }

                            if (!empty($insert_id)) {

                                if (!empty($student_custom_fields)) {
                                    $this->student_model->add_student_custom_field_value($insert_id, $student_custom_fields);
                                }

                                $data_new = array(
                                    'student_id' => $insert_id,
                                    'class_id' => $class_id,
                                    'section_id' => $section_id,
                                    'session_id' => $session,
                                );

                                $this->student_model->add_student_session($data_new);
                                //                                $user_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                                $user_password = $this->student_login_prefix . $adm_no;
                                $sibling_id = $this->input->post('sibling_id');

                                $data_student_login = array(
                                    'username' => $user_password,
                                    'password' => $user_password,
                                    'user_id' => $insert_id,
                                    'role' => 'student',
                                    'is_new' => '1',
                                );

                                $this->user_model->add($data_student_login);
                                //                                $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                                $parent_password = $this->parent_login_prefix . $adm_no;
                                $temp = $insert_id;
                                $data_parent_login = array(
                                    'username' => $parent_password,
                                    'password' => $parent_password,
                                    'user_id' => $insert_id,
                                    'role' => 'parent',
                                    'childs' => $temp,
                                    'is_new' => '1',
                                );

                                $ins_id = $this->user_model->add($data_parent_login);
                                $update_student = array(
                                    'id' => $insert_id,
                                    'parent_id' => $ins_id,
                                );

                                $this->student_model->add($update_student);
                                $sender_details = array('student_id' => $insert_id, 'contact_no' => $guardian_phone, 'email' => $guardian_email);
                                $this->mailsmsconf->mailsms('student_admission', $sender_details);

                                $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $user_password, 'password' => $user_password, 'contact_no' => $mobile_no, 'email' => $email);
                                $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

                                $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $parent_password, 'password' => $parent_password, 'contact_no' => $guardian_phone, 'email' => $guardian_email);

                                $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);

                                $data['csvData'] = $result;
                                $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">' . $this->lang->line('students_imported_successfully') . '</div>');

                                $rowcount++;
                                $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">Total ' . count($result) . " records found in CSV file. Total " . $rowcount . ' records imported successfully.</div>');
                            } else {

                                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('record_already_exists') . '</div>');
                            }
                        }
                    } else {

                        $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('no_record_found') . '</div>');
                    }
                } else {

                    $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('please_upload_CSV_file_only') . '</div>');
                }
            }

            redirect('student/import');
        }
    }

    public function handle_csv_upload()
    {
        $error = "";
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
            $allowedExts = array('csv');
            $mimes = array(
                'text/csv',
                'text/plain',
                'application/csv',
                'text/comma-separated-values',
                'application/excel',
                'application/vnd.ms-excel',
                'application/vnd.msexcel',
                'text/anytext',
                'application/octet-stream',
                'application/txt'
            );
            $temp = explode(".", $_FILES["file"]["name"]);
            $extension = end($temp);
            if ($_FILES["file"]["error"] > 0) {
                $error .= "Error opening the file<br />";
            }
            if (!in_array($_FILES['file']['type'], $mimes)) {
                $error .= "Error opening the file<br />";
                $this->form_validation->set_message('handle_csv_upload', $this->lang->line('file_type_not_allowed'));
                return false;
            }
            if (!in_array($extension, $allowedExts)) {
                $error .= "Error opening the file<br />";
                $this->form_validation->set_message('handle_csv_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }
            if ($error == "") {
                return true;
            }
        } else {
            $this->form_validation->set_message('handle_csv_upload', $this->lang->line('please_select_file'));
            return false;
        }
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_edit')) {
            access_denied();
        }
        $data['title'] = 'Edit Student';
        $data['id'] = $id;
        $setting_result = $this->setting_model->get();
        $current_session_id = $setting_result[0]['session_id'];
        $student = $this->student_model->get($id);
        $genderList = $this->customlib->getGender();
        $data['student'] = $student;
        $data["subject_groups"] = $this->student_model->getSubjectGroups($current_session_id);
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['genderList'] = $genderList;
        $session = $this->setting_model->getCurrentSession();
        $vehroute_result = $this->vehroute_model->get();
        $data['vehroutelist'] = $vehroute_result;
        $class = $this->class_model->get();
        $data["student_categorize"] = 'class';
        $data['classlist'] = $class;
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        $hostelList = $this->hostel_model->get();
        $data['hostelList'] = $hostelList;
        $houses = $this->student_model->gethouselist();
        $data['houses'] = $houses;
        $data["bloodgroup"] = $this->blood_group;
        $siblings = $this->student_model->getMySiblings($student['parent_id'], $student['id']);
        $data['siblings'] = $siblings;
        $data['siblings_counts'] = count($siblings);
        $custom_fields = $this->customfield_model->getByBelong('students');
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['religion'] = $this->student_model->getReligion();
        $data['states'] = $this->geo_model->getStates();
        $data['relation_tag'] = $this->student_model->getRelationTag();

        if (!empty($student)) {
            if (isset($student['current_address_state']) && trim($student['current_address_state']) != "") {
                $data['current_addr_cities'] = $this->geo_model->getCityByState($student['current_address_state']);
            }
            if (isset($student['current_address_city']) && trim($student['current_address_city']) != "") {
                $data['current_addr_wards'] = $this->geo_model->getWardsByCity($student['current_address_city']);
            }
            if (isset($student['permanent_address_state']) && trim($student['permanent_address_state']) != "") {
                $data['permanent_addr_cities'] = $this->geo_model->getCityByState($student['permanent_address_state']);
            }
            if (isset($student['permanent_address_city']) && trim($student['permanent_address_city']) != "") {
                $data['permanent_addr_wards'] = $this->geo_model->getWardsByCity($student['permanent_address_city']);
            }
            if (isset($student['class_id']) && isset($student['section_id'])) {
                $data['countStudentInSection'] = $this->student_model->countStudentInSection($session, $student['class_id'], $student['section_id']);
            }
            if (isset($student['class_id']) && isset($student['section_id']) && isset($student['school_house_id'])) {
                $data['countStudentInHouse'] = $this->student_model->countStudentInHouse($session, $student['class_id'], $student['section_id'], $student['school_house_id']);
            }
        }



        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }
        $this->form_validation->set_rules('student_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mobileno', 'Phone', 'trim|xss_clean|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules(
            'roll_no',
            $this->lang->line('roll_no'),
            array(
                'trim',
                array('check_exists', array($this->student_model, 'valid_student_roll')),
            )
        );
        //$this->form_validation->set_rules('file', 'Student Photo', 'callback_handle_upload');
        $this->form_validation->set_rules('father_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_name', $this->lang->line('father_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('father_phone', 'Phone', 'trim|required|xss_clean|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('father_occupation', 'Father Occupation', 'trim|required|xss_clean');
        //$this->form_validation->set_rules('father_pic', 'Father Photo', 'callback_handle_father_upload');
        $this->form_validation->set_rules('mother_salutation', $this->lang->line('salutation'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_name', $this->lang->line('mother_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mother_phone', 'Phone', 'trim|required|xss_clean|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('mother_occupation', 'Mother Occupation', 'trim|required|xss_clean');
        //$this->form_validation->set_rules('mother_pic', 'Mother Photo', 'callback_handle_mother_upload');


        if (!$this->sch_setting_detail->adm_auto_insert) {

            $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), array('required', array('check_admission_no_exists', array($this->student_model, 'valid_student_admission_no'))));
        }

        //$this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        //$this->form_validation->set_rules('father_pic', $this->lang->line('image'), 'callback_handle_father_upload');
        //$this->form_validation->set_rules('mother_pic', $this->lang->line('image'), 'callback_handle_mother_upload');
        $this->form_validation->set_rules('guardian_pic', $this->lang->line('image'), 'callback_handle_guardian_upload');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $custom_field_post = $this->input->post("custom_fields[students]");
            $custom_value_array = array();
            foreach ($custom_field_post as $key => $value) {
                $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                $field_value = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                $array_custom = array(
                    'belong_table_id' => $id,
                    'custom_field_id' => $key,
                    'field_value' => $field_value,
                );
                $custom_value_array[] = $array_custom;
            }
            $this->customfield_model->updateRecord($custom_value_array, $id, 'students');

            $student_id = $this->input->post('student_id');
            $student = $this->student_model->get($student_id);
            $sibling_id = $this->input->post('sibling_id');
            $siblings_counts = $this->input->post('siblings_counts');
            $siblings = $this->student_model->getMySiblings($student['parent_id'], $student_id);
            $total_siblings = count($siblings);

            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $hostel_room_id = $this->input->post('hostel_room_id');
            $fees_discount = $this->input->post('fees_discount');
            $vehroute_id = $this->input->post('vehroute_id');
            if (empty($vehroute_id)) {
                $vehroute_id = 0;
            }
            if (empty($hostel_room_id)) {
                $hostel_room_id = 0;
            }

            $data = array(
                'id' => $id,
                'student_salutation' => $this->input->post('student_salutation'),
                'firstname' => $this->input->post('firstname'),
                'rte' => $this->input->post('rte'),
                'state' => $this->input->post('state'),
                'city' => $this->input->post('city'),
                'guardian_is' => $this->input->post('guardian_is'),
                'pincode' => $this->input->post('pincode'),
                'cast' => $this->input->post('cast'),
                'previous_school' => $this->input->post('previous_school'),
                'dob' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                'adhar_no' => $this->input->post('adhar_no'),
                'samagra_id' => $this->input->post('samagra_id'),
                'account_holder_name' => $this->input->post('account_holder_name'),
                'bank_account_no' => $this->input->post('bank_account_no'),
                'bank_name' => $this->input->post('bank_name'),
                'ifsc_code' => $this->input->post('ifsc_code'),
                'guardian_occupation' => $this->input->post('guardian_occupation'),
                'guardian_email' => $this->input->post('guardian_email'),
                'gender' => $this->input->post('gender'),
                'guardian_name' => $this->input->post('guardian_name'),
                'guardian_relation' => $this->input->post('guardian_relation'),
                'guardian_phone' => $this->input->post('guardian_phone'),
                'guardian_address' => $this->input->post('guardian_address'),
                'subject_group' => $this->input->post('subject_group'),
                'first_admission_class' => $this->input->post('first_admission_class'),
                'vehroute_id' => $vehroute_id,
                'hostel_room_id' => $hostel_room_id,
                'note' => $this->input->post('note'),
                'is_active' => 'yes',
            );


            if (trim($this->input->post('current_address_line_1')) != "") {
                $data['current_address_line1'] = $this->input->post('current_address_line_1');
            } else {
                $data['current_address_line1'] = NULL;
            }

            if (trim($this->input->post('current_address_line_2')) != "") {
                $data['current_address_line2'] = $this->input->post('current_address_line_2');
            } else {
                $data['current_address_line2'] = NULL;
            }

            if (trim($this->input->post('current_address_city')) != "") {
                $data['current_address_city'] = $this->input->post('current_address_city');
            } else {
                $data['current_address_city'] = NULL;
            }

            if (trim($this->input->post('current_address_ward')) != "") {
                $data['current_address_ward'] = $this->input->post('current_address_ward');
            } else {
                $data['current_address_ward'] = NULL;
            }

            if (trim($this->input->post('current_address_state')) != "") {
                $data['current_address_state'] = $this->input->post('current_address_state');
            } else {
                $data['current_address_state'] = NULL;
            }

            if (trim($this->input->post('current_address_pincode')) != "") {
                $data['current_address_pincode'] = $this->input->post('current_address_pincode');
            } else {
                $data['current_address_pincode'] = NULL;
            }

            if (trim($this->input->post('permanent_address_line_1')) != "") {
                $data['permanent_address_line1'] = $this->input->post('permanent_address_line_1');
            } else {
                $data['permanent_address_line1'] = NULL;
            }

            if (trim($this->input->post('permanent_address_line_2')) != "") {
                $data['permanent_address_line2'] = $this->input->post('permanent_address_line_2');
            } else {
                $data['permanent_address_line2'] = NULL;
            }

            if (trim($this->input->post('permanent_address_city')) != "") {
                $data['permanent_address_city'] = $this->input->post('permanent_address_city');
            } else {
                $data['permanent_address_city'] = NULL;
            }

            if (trim($this->input->post('permanent_address_ward')) != "") {
                $data['permanent_address_ward'] = $this->input->post('permanent_address_ward');
            } else {
                $data['permanent_address_ward'] = NULL;
            }

            if (trim($this->input->post('permanent_address_state')) != "") {
                $data['permanent_address_state'] = $this->input->post('permanent_address_state');
            } else {
                $data['permanent_address_state'] = NULL;
            }

            if (trim($this->input->post('permanent_address_pincode')) != "") {
                $data['permanent_address_pincode'] = $this->input->post('permanent_address_pincode');
            } else {
                $data['permanent_address_pincode'] = NULL;
            }

            $house = $this->input->post('house');
            $blood_group = $this->input->post('blood_group');
            $measurement_date = $this->input->post('measure_date');
            $roll_no = $this->input->post('roll_no');
            $lastname = $this->input->post('lastname');
            $category_id = $this->input->post('category_id');
            $religion = $this->input->post('religion');
            $mobileno = $this->input->post('mobileno');
            $email = $this->input->post('email');
            $admission_date = $this->input->post('admission_date');
            $height = $this->input->post('height');
            $weight = $this->input->post('weight');
            $father_name = $this->input->post('father_name');
            $father_phone = $this->input->post('father_phone');
            $father_occupation = $this->input->post('father_occupation');
            $mother_name = $this->input->post('mother_name');
            $mother_phone = $this->input->post('mother_phone');
            $mother_occupation = $this->input->post('mother_occupation');
            $father_salutation = $this->input->post('father_salutation');
            $mother_salutation = $this->input->post('mother_salutation');
            $father_annual_income = $this->input->post('father_annual_income');
            $relation_tag_id = $this->input->post('relation_tag');

            if (isset($measurement_date)) {
                $data['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
            }

            if (isset($house)) {
                $data['school_house_id'] = $this->input->post('house');
            }
            if (isset($blood_group)) {

                $data['blood_group'] = $this->input->post('blood_group');
            }

            if (isset($roll_no)) {

                $data['roll_no'] = $this->input->post('roll_no');
            }

            if (isset($lastname)) {

                $data['lastname'] = $this->input->post('lastname');
            }

            if (isset($category_id)) {

                $data['category_id'] = $this->input->post('category_id');
            }

            if (isset($religion)) {

                $data['religion'] = $this->input->post('religion');
            }

            if (isset($mobileno)) {

                $data['mobileno'] = $this->input->post('mobileno');
            }

            if (isset($email)) {

                $data['email'] = $this->input->post('email');
            }

            if (isset($admission_date)) {

                $data['admission_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('admission_date')));
            }

            if (isset($height)) {

                $data['height'] = $this->input->post('height');
            }

            if (isset($weight)) {

                $data['weight'] = $this->input->post('weight');
            }

            if (isset($father_name)) {

                $data['father_name'] = $this->input->post('father_name');
            }

            if (isset($father_phone)) {

                $data['father_phone'] = $this->input->post('father_phone');
            }

            if (isset($father_occupation)) {

                $data['father_occupation'] = $this->input->post('father_occupation');
            }

            if (isset($mother_name)) {

                $data['mother_name'] = $this->input->post('mother_name');
            }

            if (isset($mother_phone)) {

                $data['mother_phone'] = $this->input->post('mother_phone');
            }

            if (isset($mother_occupation)) {

                $data['mother_occupation'] = $this->input->post('mother_occupation');
            }

            if (isset($father_salutation)) {
                $data['father_salutation'] = $this->input->post('father_salutation');
            }

            if (isset($mother_salutation)) {
                $data['mother_salutation'] = $this->input->post('mother_salutation');
            }

            if (isset($father_annual_income)) {
                $data['father_annual_income'] = $this->input->post('father_annual_income');
            }

            if (isset($relation_tag_id)) {
                $data['relation_tag_id'] = $this->input->post('relation_tag');
            }

            $default_image = array('uploads/student_images/default_female.jpg', 'uploads/student_images/default_male.jpg');
            if (in_array($student['image'], $default_image)) {
                if ($this->input->post('gender') == 'Female') {
                    $data['image'] = 'uploads/student_images/default_female.jpg';
                } else {
                    $data['image'] = 'uploads/student_images/default_male.jpg';
                }
            }

            if (!$this->sch_setting_detail->adm_auto_insert) {

                $data['admission_no'] = $this->input->post('admission_no');
            }
            $this->student_model->add($data);
            $data_new = array(
                'student_id' => $id,
                'class_id' => $class_id,
                'section_id' => $section_id,
                'session_id' => $session,
                'fees_discount' => $fees_discount,
            );
            $insert_id = $this->student_model->add_student_session($data_new);
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $fileInfo = pathinfo($_FILES["file"]["name"]);
                $img_name = $id . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/student_images/" . $img_name);
                $data_img = array('id' => $id, 'image' => 'uploads/student_images/' . $img_name);
                $this->student_model->add($data_img);
            }

            if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                $fileInfo = pathinfo($_FILES["father_pic"]["name"]);
                $img_name = $id . "father" . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["father_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                $data_img = array('id' => $id, 'father_pic' => 'uploads/student_images/' . $img_name);
                $this->student_model->add($data_img);
            }

            if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                $fileInfo = pathinfo($_FILES["mother_pic"]["name"]);
                $img_name = $id . "mother" . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["mother_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                $data_img = array('id' => $id, 'mother_pic' => 'uploads/student_images/' . $img_name);
                $this->student_model->add($data_img);
            }

            if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
                $fileInfo = pathinfo($_FILES["guardian_pic"]["name"]);
                $img_name = $id . "guardian" . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["guardian_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                $data_img = array('id' => $id, 'guardian_pic' => 'uploads/student_images/' . $img_name);
                $this->student_model->add($data_img);
            }

            if (isset($siblings_counts) && ($total_siblings == $siblings_counts)) {
                //if there is no change in sibling
            } else if (!isset($siblings_counts) && $sibling_id == 0 && $total_siblings > 0) {
                // add for new parent
                $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

                $data_parent_login = array(
                    'username' => $this->parent_login_prefix . $student_id . "_1",
                    'password' => $parent_password,
                    'user_id' => "",
                    'role' => 'parent',
                );

                $update_student = array(
                    'id' => $student_id,
                    'parent_id' => 0,
                );
                $ins_id = $this->user_model->addNewParent($data_parent_login, $update_student);
            } else if ($sibling_id != 0) {
                //join to student with new parent
                $student_sibling = $this->student_model->get($sibling_id);
                $update_student = array(
                    'id' => $student_id,
                    'parent_id' => $student_sibling['parent_id'],
                );
                $student_sibling = $this->student_model->add($update_student);
            } else {
            }

            $this->session->set_flashdata('msg', '<div student="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('student/search');
        }
    }

    public function bulkdelete()
    {

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'bulkdelete');
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting'] = $this->sch_setting_detail;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');

            $data['searchby'] = "filter";
            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');
            $data['search_text'] = $this->input->post('search_text');
            $resultlist = $this->student_model->searchByClassSection($class, $section);
            $data['resultlist'] = $resultlist;
            $title = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
            $data['title'] = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
        }
        $this->load->view('layout/header', $data);
        $this->load->view('student/bulkdelete', $data);
        $this->load->view('layout/footer', $data);
    }

    public function search()
    {
        //echo "<pre>"; print_r($this->session); echo "<pre>";die;
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/search');
        $data['title'] = 'Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['fields'] = $this->customfield_model->get_custom_fields('students', 1);
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        $userdata = $this->customlib->getUserData();
        $carray = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
        //echo "<pre>";  print_r($carray); echo "<pre>";die;
        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearch', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {
                        $this->load->view('layout/header', $data);
                        $this->load->view('student/studentSearch', $data);
                        $this->load->view('layout/footer', $data);
                    } else {
                        $data['searchby'] = "filter";
                        $data['class_id'] = $this->input->post('class_id');
                        $data['section_id'] = $this->input->post('section_id');
                        $data['search_text'] = $this->input->post('search_text');
                       
                        //$resultlist = $this->student_model->searchByClassSection($class, $section);
	                    $resultlist = $this->student_model->searchByClassSectionWithPromoted($class, $section);
                        $data['resultlist'] = $resultlist;
                        $title = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title'] = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                    }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    $resultlist = $this->student_model->searchFullText($search_text, $carray);
                    $data['resultlist'] = $resultlist;
                    $data['title'] = 'Search Details: ' . $data['search_text'];
                }
            }
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearch', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function upload_updated_photo()
    {
        $id = $this->input->post('student_id');

        if (empty($id)) {
            echo json_encode(['status' => 'error', 'message' => 'Student ID missing']);
            exit;
        }

        if (!isset($_FILES['photo'])) {
            echo json_encode(['status' => 'error', 'message' => 'No file uploaded']);
            exit;
        }

        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Upload error code: ' . $_FILES['photo']['error']
            ]);
            exit;
        }

        // ✅ Size check (20MB)
        if ($_FILES['photo']['size'] > 20 * 1024 * 1024) {
            echo json_encode(['status' => 'error', 'message' => 'Image too large']);
            exit;
        }

        // ✅ MIME TYPE CHECK (CRITICAL FOR MOBILE)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['photo']['tmp_name']);
        finfo_close($finfo);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif'
        ];

        if (!isset($allowed[$mime])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid image type']);
            exit;
        }

        $extension = $allowed[$mime];
        $filename = $id . '.' . $extension;
        $folder = FCPATH . 'uploads/student_images/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $destination = $folder . $filename;

        // ✅ Remove old image
        $student = $this->student_model->get_previous_img($id);
        if (!empty($student->image) && file_exists(FCPATH . $student->image)) {
            unlink(FCPATH . $student->image);
        }

        if (!is_uploaded_file($_FILES['photo']['tmp_name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid uploaded file']);
            exit;
        }

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {

            $data = [
                'id' => $id,
                'image' => 'uploads/student_images/' . $filename,
                'student_img_updated_at' => date('Y-m-d H:i:s')
            ];

            $this->student_model->add($data);

            echo json_encode([
                'status' => 'success',
                'image_path' => base_url($data['image']) . '?v=' . time()
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save image']);
        }
    }
    public function upload_father_updated_photo()
    {

        $id = $this->input->post('student_id');

        // print_r($id);
        // get ID from JS POST

        if (empty($id)) {
            echo json_encode(['status' => 'error', 'message' => 'Student ID not provided']);
            exit;
        }

        if (isset($_FILES['photo']) && !empty($_FILES['photo']['name'])) {
            $fileInfo = pathinfo($_FILES['photo']['name']);
            $extension = strtolower($fileInfo['extension']);
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($extension, $allowed_types)) {
                echo json_encode(['status' => 'error', 'message' => 'Only JPG, PNG, GIF allowed']);
                exit;
            }

            if ($_FILES['photo']['size'] > 10 * 1024 * 1024) { // 2MB limit
                echo json_encode(['status' => 'error', 'message' => 'File too large']);
                exit;
            }

            $img_name = $id . "father" . '.' . $extension;
            $destination = FCPATH . 'uploads/student_images/' . $img_name;

            $student = $this->student_model->get_previous_img($id);
            if (!empty($student->father_pic) && file_exists(FCPATH . $student->father_pic)) {
                unlink(FCPATH . $student->father_pic); // Delete old file
            }

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                $data_img = ['id' => $id, 'father_pic' => 'uploads/student_images/' . $img_name, 'student_img_updated_at' => date('Y-m-d H:i:s')];
                $this->student_model->add($data_img); // update DB
                echo json_encode(['status' => 'success', 'image_path' => base_url($data_img['father_pic']) . '?v=' . time()]);

            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to move uploaded file']);
            }

        } else {
            echo json_encode(['status' => 'error', 'message' => 'No file uploaded']);
        }




    }

    public function upload_mother_updated_photo()
    {

        $id = $this->input->post('student_id');

        // print_r($id);
        // get ID from JS POST

        if (empty($id)) {
            echo json_encode(['status' => 'error', 'message' => 'Student ID not provided']);
            exit;
        }

        if (isset($_FILES['photo']) && !empty($_FILES['photo']['name'])) {
            $fileInfo = pathinfo($_FILES['photo']['name']);
            $extension = strtolower($fileInfo['extension']);
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($extension, $allowed_types)) {
                echo json_encode(['status' => 'error', 'message' => 'Only JPG, PNG, GIF allowed']);
                exit;
            }

            if ($_FILES['photo']['size'] > 10 * 1024 * 1024) { // 2MB limit
                echo json_encode(['status' => 'error', 'message' => 'File too large']);
                exit;
            }

            $img_name = $id . "mother" . '.' . $extension;
            $destination = FCPATH . 'uploads/student_images/' . $img_name;

            $student = $this->student_model->get_previous_img($id);
            if (!empty($student->mother_pic) && file_exists(FCPATH . $student->mother_pic)) {
                unlink(FCPATH . $student->mother_pic); // Delete old file
            }

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                $data_img = ['id' => $id, 'mother_pic' => 'uploads/student_images/' . $img_name];
                $this->student_model->add($data_img); // update DB
                echo json_encode(['status' => 'success', 'image_path' => base_url($data_img['mother_pic']) . '?v=' . time()]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to move uploaded file']);
            }

        } else {
            echo json_encode(['status' => 'error', 'message' => 'No file uploaded']);
        }




    }

    public function upload_guardian_updated_photo()
    {

        $id = $this->input->post('student_id');

        // print_r($id);
        // get ID from JS POST

        if (empty($id)) {
            echo json_encode(['status' => 'error', 'message' => 'Student ID not provided']);
            exit;
        }

        if (isset($_FILES['photo']) && !empty($_FILES['photo']['name'])) {
            $fileInfo = pathinfo($_FILES['photo']['name']);
            $extension = strtolower($fileInfo['extension']);
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($extension, $allowed_types)) {
                echo json_encode(['status' => 'error', 'message' => 'Only JPG, PNG, GIF allowed']);
                exit;
            }

            if ($_FILES['photo']['size'] > 10 * 1024 * 1024) { // 2MB limit
                echo json_encode(['status' => 'error', 'message' => 'File too large']);
                exit;
            }

            $img_name = $id . "guardian" . '.' . $extension;
            $destination = FCPATH . 'uploads/student_images/' . $img_name;
            $student = $this->student_model->get_previous_img($id);
            if (!empty($student->guardian_pic) && file_exists(FCPATH . $student->guardian_pic)) {
                unlink(FCPATH . $student->guardian_pic); // Delete old file
            }

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                $data_img = ['id' => $id, 'guardian_pic' => 'uploads/student_images/' . $img_name];
                $this->student_model->add($data_img); // update DB
                echo json_encode(['status' => 'success', 'image_path' => base_url($data_img['guardian_pic']) . '?v=' . time()]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to move uploaded file']);
            }

        } else {
            echo json_encode(['status' => 'error', 'message' => 'No file uploaded']);
        }




    }

    public function getByClassAndSection()
    {
        $class = $this->input->get('class_id');
        $section = $this->input->get('section_id');
        $resultlist = $this->student_model->searchByClassSection($class, $section);
        echo json_encode($resultlist);
    }

    public function getByClassAndSectionExcludeMe()
    {
        $class = $this->input->get('class_id');
        $section = $this->input->get('section_id');
        $student_id = $this->input->get('current_student_id');
        $resultlist = $this->student_model->searchByClassSectionWithoutCurrent($class, $section, $student_id);
        echo json_encode($resultlist);
    }

    public function getStudentRecordByID()
    {
        $student_id = $this->input->get('student_id');
        $resultlist = $this->student_model->get($student_id);
        echo json_encode($resultlist);
    }

    public function getStudentRecordByEnquiryNo()
    {
        $enquiry_id = $this->input->get('enquiry_id');
        $resultlist = $this->enquiry_model->getEnquiryDetailsById($enquiry_id);
        echo json_encode($resultlist);
    }

    public function uploadimage($id)
    {
        $data['title'] = 'Add Image';
        $data['id'] = $id;
        $this->load->view('layout/header', $data);
        $this->load->view('student/uploadimage', $data);
        $this->load->view('layout/footer', $data);
    }

    public function doupload($id)
    {
        $config = array(
            'upload_path' => "./uploads/student_images/",
            'allowed_types' => "gif|jpg|png|jpeg|df",
            'overwrite' => true,
        );
        $config['file_name'] = $id . ".jpg";
        $this->upload->initialize($config);
        $this->load->library('upload', $config);
        if ($this->upload->do_upload()) {
            $data = array('upload_data' => $this->upload->data());
            $upload_data = $this->upload->data();
            $data_record = array('id' => $id, 'image' => $upload_data['file_name']);
            $this->setting_model->add($data_record);

            $this->load->view('upload_success', $data);
        } else {
            $error = array('error' => $this->upload->display_errors());

            $this->load->view('file_view', $error);
        }
    }

    public function getlogindetail()
    {
        if (!$this->rbac->hasPrivilege('student_login_credential_report', 'can_view')) {
            access_denied();
        }
        $student_id = $this->input->post('student_id');
        $examSchedule = $this->user_model->getStudentLoginDetails($student_id);
        echo json_encode($examSchedule);
    }

    public function getUserLoginDetails()
    {
        $studentid = $this->input->post("student_id");
        $result = $this->user_model->getUserLoginDetails($studentid);
        echo json_encode($result);
    }

    public function guardianreport()
    {

        if (!$this->rbac->hasPrivilege('guardian_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/guardian_report');
        $data['title'] = 'Student Guardian Report';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        //print_r($class);exit;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $userdata = $this->customlib->getUserData();
        $carray = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $class_id = $this->input->post("class_id");
        $section_id = $this->input->post("section_id");

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $resultlist = $this->student_model->studentGuardianDetails($carray);
            $data["resultlist"] = "";
        } else {
            $resultlist = $this->student_model->searchGuardianDetails($class_id, $section_id);
            //print_r($resultlist);exit;
            $data["resultlist"] = $resultlist;
        }

        $this->load->view("layout/header", $data);
        $this->load->view("student/guardianReport", $data);
        $this->load->view("layout/footer", $data);
    }

    public function disablestudentslist()
    {
        if (!$this->rbac->hasPrivilege('disable_student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/disablestudentslist');
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $result = $this->student_model->getdisableStudent();
        $data["resultlist"] = array();
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting'] = $this->sch_setting_detail;
        $userdata = $this->customlib->getUserData();
        $carray = array();
        $reason_list = array();
        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');
            $search_text = $this->input->post('search_text');

            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {
                    } else {
                        $data['searchby'] = "filter";
                        $data['class_id'] = $this->input->post('class_id');
                        $data['section_id'] = $this->input->post('section_id');
                        if ($data['class_id'] == 'all') {
                            $class = $data['class_id'] = null;
                            $section = $data['section_id'] = null;
                        }

                        $data['search_text'] = $this->input->post('search_text');
                        $resultlist = $this->student_model->disablestudentByClassSection($class, $section);
                        $data['resultlist'] = $resultlist;
                        $title = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title'] = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                    }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    $resultlist = $this->student_model->disablestudentFullText($search_text);

                    $data['resultlist'] = $resultlist;
                    $data['title'] = 'Search Details: ' . $data['search_text'];
                }
            }
        }

        $disable_reason = $this->disable_reason_model->get();

        foreach ($disable_reason as $key => $value) {
            $id = $value['id'];
            $reason_list[$id] = $value;
        }

        $data['disable_reason'] = $reason_list;

        $this->load->view("layout/header", $data);
        $this->load->view("student/disablestudents", $data);
        $this->load->view("layout/footer", $data);
    }

    public function disablestudent($id)
    {

        $data = array('is_active' => "no", 'disable_at' => date("Y-m-d"));
        $this->student_model->disableStudent($id, $data);
        redirect("student/view/" . $id);
    }

    public function enablestudent($id)
    {

        $data = array('is_active' => "yes", 'dis_reason' => NULL, 'dis_note' => NULL, 'disable_at' => NULL);
        $this->student_model->disableStudent($id, $data);
        $student = $this->student_model->get($id);
        if (!empty($student)) {
            $phone_number = '';
            if (is_numeric($student['mobileno'])) {
                $phone_number = $student['mobileno'];
            } else {
                if ($student['guardian_is'] == 'mother') {
                    if (is_numeric($student['mother_phone'])) {
                        $phone_number = $student['mother_phone'];
                    } elseif (is_numeric($student['father_phone'])) {
                        $phone_number = $student['father_phone'];
                    }
                } else {
                    if (is_numeric($student['father_phone'])) {
                        $phone_number = $student['father_phone'];
                    } elseif (is_numeric($student['mother_phone'])) {
                        $phone_number = $student['mother_phone'];
                    }
                }
            }
            $parent = $this->student_model->guardian_credential($student['parent_id']);
            $student_login_detail = array('id' => $student['id'], 'credential_for' => 'Student', 'username' => $student['username'], 'password' => $student['password'], 'contact_no' => $phone_number, 'email' => $student['email']);
            //            $msg = $this->mailsmsconf->mailsms('login_credential', $student_login_detail);
            $this->mailsmsconf->sendOnlySMS('login_credential', $student_login_detail);
            if (!empty($parent)) {
                $parent_phone = $student['guardian_is'] == 'mother' ? $student['mother_phone'] : $student['father_phone'];
                $parent_login_detail = array('id' => $student['id'], 'credential_for' => 'Parent', 'username' => $parent['username'], 'password' => $parent['password'], 'contact_no' => $parent_phone, 'email' => $student['guardian_email']);
                //                $msg = $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
                $this->mailsmsconf->sendOnlySMS('login_credential', $parent_login_detail);
            }
        }


        echo "0";
        //redirect("student/view/" . $id);
    }

    public function savemulticlass()
    {

        $student_id = '';
        $message = "";
        $duplicate_record = 0;
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student_id', $this->lang->line('student_id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('row_count[]', 'row_count[]', 'trim|required|xss_clean');

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $total_rows = $this->input->post('row_count[]');
            if (!empty($total_rows)) {

                foreach ($total_rows as $key_rowcount => $row_count) {

                    $this->form_validation->set_rules('class_id_' . $row_count, $this->lang->line('class'), 'trim|required|xss_clean');

                    $this->form_validation->set_rules('section_id_' . $row_count, $this->lang->line('section'), 'trim|required|xss_clean');
                }
            }
        }

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_id' => form_error('student_id'),
                'row_count[]' => form_error('row_count[]'),
            );

            if ($this->input->server('REQUEST_METHOD') == 'POST') {
                if (!empty($total_rows)) {

                    $total_rows = $this->input->post('row_count[]');
                    foreach ($total_rows as $key_rowcount => $row_count) {

                        $msg['class_id_' . $row_count] = form_error('class_id_' . $row_count);
                        $msg['section_id_' . $row_count] = form_error('section_id_' . $row_count);
                    }
                }
            }
            if (!empty($msg)) {
                $message = $this->lang->line('something_went_wrong');
            }

            $array = array('status' => '0', 'error' => $msg, 'message' => $message);
        } else {

            $rowcount = $this->input->post('row_count[]');
            $class_section_array = array();
            $duplicate_array = array();
            foreach ($rowcount as $key_rowcount => $value_rowcount) {

                $array = array(
                    'class_id' => $this->input->post('class_id_' . $value_rowcount),
                    'session_id' => $this->setting_model->getCurrentSession(),
                    'student_id' => $this->input->post('student_id'),
                    'section_id' => $this->input->post('section_id_' . $value_rowcount),
                );

                $class_section_array[] = $array;
                $duplicate_array[] = $this->input->post('class_id_' . $value_rowcount) . "-" . $this->input->post('section_id_' . $value_rowcount);
            }

            foreach (array_count_values($duplicate_array) as $val => $c) {

                if ($c > 1) {
                    $duplicate_record = 1;
                    break;
                }
            }
            if ($duplicate_record) {

                $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('duplicate_entry'));
            } else {
                $this->studentsession_model->add($class_section_array, $this->input->post('student_id'));

                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('success_message'));
            }
        }
        echo json_encode($array);
    }

    public function disable_reason()
    {

        $student_id = '';
        $this->form_validation->set_rules('reason', $this->lang->line('reason'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('disable_date', $this->lang->line('date'), 'trim|required|xss_clean');
        if ($this->input->post('reason') == '1') {
            $this->form_validation->set_rules('apply_for_tc', 'apply for tc', 'trim|required|xss_clean');
            $this->form_validation->set_rules('dis_note', 'leaving reason', 'trim|required|xss_clean|max_length[250]');
            // $this->form_validation->set_rules('last_exam_taken', 'Last Exam Taken', 'trim|required|xss_clean|max_length[250]');
            $this->form_validation->set_rules('last_exam_taken_class', 'Last Exam Taken Class', 'trim|required|xss_clean|max_length[250]');
            $this->form_validation->set_rules('last_exam_taken_class_status', 'Last Exam Taken Class Status', 'trim|required|xss_clean|max_length[250]');
            $this->form_validation->set_rules('paid_school_due', 'Last Paid School Dues', 'trim|required|xss_clean|max_length[250]');
            $this->form_validation->set_rules('total_working_days', 'Total working days', 'trim|required|xss_clean');
            $this->form_validation->set_rules('total_present_days', 'Total Present days', 'trim|required|xss_clean');
            $this->form_validation->set_rules('games_play[]', 'Games Play', 'trim|required|xss_clean|max_length[250]');
            $this->form_validation->set_rules('last_studied_class', 'last studied class', 'trim|required|xss_clean|max_length[250]');
            $this->form_validation->set_rules('is_student_pass', 'student pass or fail', 'trim|required|xss_clean|max_length[250]');
        }
        if ($this->form_validation->run() == false) {

            $msg = array(
                'reason' => form_error('reason'),
                'apply_for_tc' => form_error('apply_for_tc'),
                'dis_note' => form_error('dis_note'),
                // 'last_exam_taken' => form_error('last_exam_taken'),
                'last_exam_taken_class' => form_error('last_exam_taken_class'),
                'last_exam_taken_class_status' => form_error('last_exam_taken_class_status'),
                'paid_school_due' => form_error('paid_school_due'),
                'total_working_days' => form_error('total_working_days'),
                'total_present_days' => form_error('total_present_days'),
                'games_play[]' => form_error('games_play[]'),
                'last_studied_class' => form_error('last_studied_class'),
                'is_student_pass' => form_error('is_student_pass'),
                // 'note'   => form_error('note'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            // if ($this->input->post('reason') == '1') { ///For Tc checking due fee
            //     $checkFee = $this->checkDueFee($this->input->post('student_id'));
            //     if (!empty($checkFee)) {
            //         $msg = array(
            //             'reason' => 'You can\'t disabled due to pendingg dues and system can\'t disabled for any dues for student with reason is TC.',
            //         );
            //         $array = array('status' => 'due', 'error' => $msg, 'message' => '');
            //         echo json_encode($array);
            //         exit();
            //     }
            // }

            $data = array(
                'dis_reason' => $this->input->post('reason'),
                'note' => $this->input->post('note'),
                'id' => $this->input->post('student_id'),
                'disable_at' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('disable_date'))),
                'is_active' => 'no',
            );
            if ($this->input->post('reason') == '1') {
                $last_tc_no = $this->student_model->getLastTcNo();
                $data['tc_no'] = (empty($last_tc_no) ? 950 : $last_tc_no) + 1;
                $data['apply_for_tc'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('apply_for_tc')));
                $data['dis_note'] = $this->input->post('dis_note');
                $data['last_exam_taken'] = join(' ', [$this->input->post('last_exam_taken_class'), $this->input->post('last_exam_taken_class_status')]);
                $data['paid_school_due'] = $this->input->post('paid_school_due');
                $data['total_working_days'] = $this->input->post('total_working_days');
                $data['total_present_days'] = $this->input->post('total_present_days');
                $data['games_play'] = implode(',', $this->input->post('games_play'));
                $data['last_studied_class'] = $this->input->post('last_studied_class');
                $data['is_student_pass'] = $this->input->post('is_student_pass');
            }

            $this->student_model->add($data);

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    private function checkDueFee($student_id)
    {
        $student = $this->student_model->get($student_id);
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student['student_session_id'],null);
        $total_amount = 0;
        $total_due_fee = 0;
        $total_deposite_amount = 0;
        $total_fine_amount = 0;
        $total_discount_amount = 0;
        $total_balance_amount = 0;
        $alot_fee_discount = 0;
        if (sizeof($student_due_fee) > 0) {
            foreach ($student_due_fee as $key => $fee) {
                foreach ($fee->fees as $fee_key => $fee_value) {
                    $fee_paid = 0;
                    $fee_discount = 0;
                    $fee_fine = 0;

                    if (!empty($fee_value->amount_detail)) {
                        $fee_deposits = json_decode(($fee_value->amount_detail));

                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                            $fee_paid = $fee_paid + $fee_deposits_value->amount;
                            $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                            $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                        }
                    }
                    $total_amount = $total_amount + $fee_value->amount;
                    $total_discount_amount = $total_discount_amount + $fee_discount;
                    $total_deposite_amount = $total_deposite_amount + $fee_paid;
                    $total_fine_amount = $total_fine_amount + $fee_fine;
                    $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount);
                    $total_balance_amount = $total_balance_amount + $feetype_balance;
                    if ($feetype_balance > 0 && $fee_value->due_date !== '0000-00-00' && strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))) {
                        $total_due_fee += $feetype_balance;
                        return 1;
                    }
                }
            }
        }
        return 0;
    }

    public function ajax_delete()
    {

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student[]', $this->lang->line('student'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student[]' => form_error('student[]'),
            );
            $array = array('status' => 0, 'error' => $msg, 'message' => '');
        } else {
            $students = $this->input->post('student');

            foreach ($students as $student_key => $student_value) {
            }

            $this->student_model->bulkdelete($students);

            $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('delete_message'));
        }
        echo json_encode($array);
    }

    public function profilesetting()
    {

        if (!$this->rbac->hasPrivilege('student_profile_update', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'System Settings');
        $this->session->set_userdata('sub_menu', 'System Settings/profilesetting');
        $data = array();
        $data['result'] = $this->setting_model->getSetting();
        $data['fields'] = get_student_editable_fields();
        $data['inserted_fields'] = $this->student_edit_field_model->get();
        $data['result'] = $this->setting_model->getSetting();
        $this->form_validation->set_rules('student_profile_edit', 'student_profile_edit --r', 'trim|required|xss_clean');
        if ($this->form_validation->run() == true) {
            $data_record = array(
                'id' => $this->input->post('sch_id'),
                'student_profile_edit' => $this->input->post('student_profile_edit'),
            );
            $this->setting_model->add($data_record);
            $this->session->set_flashdata('msg', '<div class="alert alert-left">' . $this->lang->line('update_message') . '</div>');
            redirect('student/profilesetting');
        }

        $this->load->view("layout/header");
        $this->load->view("student/profilesetting", $data);
        $this->load->view("layout/footer");
    }

    public function changeprofilesetting()
    {

        $this->form_validation->set_rules('name', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('status', $this->lang->line('status'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

            $msg = array(
                'status' => form_error('status'),
                'name' => form_error('name'),
            );

            $array = array('status' => '0', 'error' => $msg, 'msg' => $this->lang->line('something_went_wrong'));
        } else {
            $insert = array(
                'name' => $this->input->post('name'),
                'status' => $this->input->post('status'),
            );
            $this->student_edit_field_model->add($insert);
            $array = array('status' => '1', 'error' => '', 'msg' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }

    public function searchEnquiry()
    {
        $search = trim($this->input->post('search'));
        $response = [];
        if ($search != "") {
            $result = $this->enquiry_model->getEnquiryBySearchTerm($search);
            foreach ($result as $key => $value) {
                $response[] = array("value" => $value['id'], "label" => $value['search_label']);
            }
        }
        exit(json_encode($response));
    }

    public function getBankDetails()
    {
        $ifscCode = trim($this->input->post('ifscCode'));
        $response = [];
        if (trim($ifscCode) != "") {
            $url = "https://ifsc.razorpay.com/" . $ifscCode;
            $options = array(
                CURLOPT_RETURNTRANSFER => true, // return web page
                CURLOPT_HEADER => false, // don't return headers
                CURLOPT_FOLLOWLOCATION => true, // follow redirects
                CURLOPT_MAXREDIRS => 10, // stop after 10 redirects
                CURLOPT_ENCODING => "", // handle compressed
                CURLOPT_USERAGENT => "GNPS", // name of client
                CURLOPT_AUTOREFERER => true, // set referrer on redirect
                CURLOPT_CONNECTTIMEOUT => 120, // time-out on connect
                CURLOPT_TIMEOUT => 120, // time-out on response
            );
            $ch = curl_init($url);
            curl_setopt_array($ch, $options);
            $response = curl_exec($ch);
            curl_close($ch);
        }
        exit($response);
    }

    public function getStudentCountInSection()
    {
        if ($this->session->userdata('session_id')) {
            $sessionId = $this->session->userdata('session_id');
        } else {
            $sessionId = $this->setting_model->getCurrentSession();
        }
        $classId = trim($this->input->post('classId'));
        $sectionId = trim($this->input->post('sectionId'));
        $count = ['count' => 0];
        if (trim($sessionId) != "" && $classId != "" && $sessionId != "") {
            $result = $this->student_model->countStudentInSection($sessionId, $classId, $sectionId);
            $count = ['count' => $result];
        }
        exit(json_encode($count));
    }

    public function getStudentCountInHouse()
    {
        if ($this->session->userdata('session_id')) {
            $sessionId = $this->session->userdata('session_id');
        } else {
            $sessionId = $this->setting_model->getCurrentSession();
        }
        $classId = trim($this->input->post('classId'));
        $sectionId = trim($this->input->post('sectionId'));
        $houseId = trim($this->input->post('houseId'));
        $count = ['count' => 0];
        if (trim($houseId) != "") {
            $result = $this->student_model->countStudentInHouse($sessionId, $classId, $sectionId, $houseId);
            $count = ['count' => $result];
        }
        exit(json_encode($count));
    }

    public function getCities()
    {
        $stateId = $this->input->post('stateId');
        $response = [];
        if (trim($stateId) != "") {
            $response = $this->geo_model->getCityByState($stateId);
        }
        exit(json_encode($response));
    }

    public function getWards()
    {
        $cityId = $this->input->post('cityId');
        $response = [];
        if (trim($cityId) != "") {
            $response = $this->geo_model->getWardsByCity($cityId);
        }
        exit(json_encode($response));
    }
}