<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Users extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model("classteacher_model");
        $this->load->library('mailsmsconf');
        $this->load->model("vendorlist_model");

        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    function index()
    {

        // print_r($data);die;
        $this->session->set_userdata('top_menu', 'System Settings');
        $this->session->set_userdata('sub_menu', 'users/index');
        $studentList = $this->student_model->getStudents();
        $staffList = $this->staff_model->getAll_users();
        $parentList = $this->student_model->getParentList();
        $vendor_list = $this->vendorlist_model->get();
        // print_r($vendor_list);die;
        $data['vendor_list'] = $vendor_list;
        $data['studentList'] = $studentList;
        $data['parentList'] = $parentList;
        $data['staffList'] = $staffList;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/users/userList', $data);
        $this->load->view('layout/footer', $data);
    }

    function changeStatus() {

        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $role = $this->input->post('role');
        $data = array('id' => $id, 'is_active' => $status);
        if ($role != "staff") {
            $result = $this->user_model->changeStatus($data);
        } else {
            if ($status == "yes") {
                $data['is_active'] = 1;
            } else {
                $data['is_active'] = 0;
            }

            $result = $this->staff_model->update($data);
        }

        if ($result) {
            $response = array('status' => 1, 'msg' => 'Status change successfully');
            echo json_encode($response);
        }
    }

    function admissionreport() {
        if (!$this->rbac->hasPrivilege('student_history', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/student_history');
        $data['title'] = 'Admission Report';


        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $carray = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }



        $class_id = $this->input->post("class_id");
        $year = $this->input->post("year");

        $admission_year = $this->student_model->admissionYear();

        $data["admission_year"] = $admission_year;
        if ((empty($class_id)) && (empty($year))) {

            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

            if ($this->form_validation->run() == FALSE) {


                $data["resultlist"] = "";
            }
        } else {


            $resultlist = $this->student_model->searchAdmissionDetails($class_id, $year);
            $data["resultlist"] = $resultlist;

            // echo $this->db->last_query();die;
        }

        if (!empty($resultlist)) {
            foreach ($resultlist as $key => $value) {

                $id = $value["sid"];
                $sessionlist[] = $this->student_model->studentSessionDetails($id);
            }
            $data["sessionlist"] = $sessionlist;
        }
        $this->load->view("layout/header", $data);
        $this->load->view("admin/users/admissionReport", $data);
        $this->load->view("layout/footer", $data);
    }

    function logindetailreport() {

        if (!$this->rbac->hasPrivilege('student_login_credential_report', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/student_login_credential');
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        $studentdata = $this->student_model->get();
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $data["resultlist"] = "";
        } else {
            if (isset($_POST["search"])) {

                $class_id = $this->input->post("class_id");
                $section_id = $this->input->post("section_id");

                $studentdata = $this->student_model->searchByClassSection($class_id, $section_id);
            }

            foreach ($studentdata as $key => $value) {
                $resultlist = $this->user_model->getUserLoginDetails($value["id"]);
                $parentlist = $this->user_model->getParentLoginDetails($value["id"]);
                if ($resultlist["role"] == "student") {
                    $studentdata[$key]["student_username"] = $resultlist["username"];
                    $studentdata[$key]["student_password"] = $resultlist["password"];
                    $studentdata[$key]["parent_username"] = $parentlist["username"];
                    $studentdata[$key]["parent_password"] = $parentlist["password"];
                }
            }


            $data["resultlist"] = $studentdata;
        }



        $this->load->view("layout/header");
        $this->load->view("admin/users/logindetailreport", $data);
        $this->load->view("layout/footer");
    }

    public function sendsmstostudentandparents() {
        $this->form_validation->set_rules('users', 'users', 'trim|required|xss_clean');
        if ($this->form_validation->run() == true) {
            $array = array('status' => 'fail', 'error' => '', 'msg' => 'Student list not found.');
        } else {
            $students = $this->input->post('users');
            if (sizeof($students) > 0) {
                foreach ($students as $row) {
                    $student = $this->student_model->get($row['id']);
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

                        $student_login_detail = array('id' => $student['id'], 'credential_for' => 'Student', 'username' => $student['username'], 'password' => $student['password'], 'contact_no' => $phone_number, 'email' => $student['email'], 'link' => base_url('site/userlogin'));
//                        $this->mailsmsconf->mailsms('login_credential', $student_login_detail);
                        $this->mailsmsconf->sendOnlySMS('login_credential', $student_login_detail);
                        ///Parent
                        
                        $parent_phone = $student['guardian_is'] == 'mother' ? $student['mother_phone'] : $student['father_phone'];
                        $parent_login_detail = array('id' => $student['id'], 'credential_for' => 'Parent', 'username' => $row['parent_username'], 'password' => $row['parent_password'], 'contact_no' => $parent_phone, 'email' => $student['guardian_email'], 'link' => base_url('site/userlogin'));
                        $this->mailsmsconf->sendOnlySMS('login_credential', $parent_login_detail);
                    }
                }
            }
        }
        $array = array('status' => 'success', 'error' => '', 'msg' => 'Selected students and their login credentials send.');
        echo json_encode($array);
    }
    public function create()
    {
        $this->form_validation->set_rules('vend_name', 'Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('number', 'Number', 'trim|required|xss_clean');
    
        if ($this->form_validation->run() == FALSE) {
            // return validation errors as JSON
            $errors = [
                'vend_name' => form_error('vend_name'),
                'email' => form_error('email'),
                'number' => form_error('number')
            ];
            echo json_encode(['success' => false, 'errors' => $errors]);
            return;
        }
    
        $id = $this->input->post('vendor_id');
        $data_insert = [
            'vendor_name'   => $this->input->post("vend_name"),
            'mobile_number' => $this->input->post("number"),
            'email'         => $this->input->post("email")
        ];
    
        if (empty($id)) {
            $insert = $this->db->insert('vendor_list', $data_insert);
            if ($insert) {
                echo json_encode(['success' => true, 'msg' => 'Vendor added successfully!']);
            } else {
                echo json_encode(['success' => false, 'msg' => 'Insert failed!']);
            }
        } else {
            $this->db->where('id', $id);
            $update = $this->db->update('vendor_list', $data_insert);
            if ($update) {
                echo json_encode(['success' => true, 'msg' => 'Vendor updated successfully!']);
            } else {
                echo json_encode(['success' => false, 'msg' => 'Update failed!']);
            }
        }
    }
    

    public function deleteVendor() {
        // Only allow POST requests
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_error('No direct script access allowed');
        }

        // Get POST data
        $id = $this->input->post('id');
     
        if (!$id) {
            echo json_encode(['success' => false, 'msg' => 'Invalid vendor ID']);
            return;
        }

        // Call model to delete vendor
        $deleted = $this->vendorlist_model->delete_vendor($id);

        if ($deleted) {
            echo json_encode(['success' => true, 'msg' => 'Vendor deleted successfully!']);
        } else {
            echo json_encode(['success' => false, 'msg' => 'Failed to delete vendor!']);
        }
    }
    
    

}

?>
