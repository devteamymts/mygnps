<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Stdtransfer extends Admin_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model("classteacher_model");
        $this->load->model("feesessiongroup_model");
    }

    function index()
    {
        if (!$this->rbac->hasPrivilege('promote_student', 'can_view')) {
            access_denied();
        }
        $can_see_failed_students = "";
        if (!$this->rbac->hasPrivilege('view_failed_student', 'can_view')) {
            $can_see_failed_students = 0;
        } else {
            $can_see_failed_students = 1;
        }
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'stdtransfer/index');
        $data['title'] = 'Exam Schedule';
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $setting_result = $this->setting_model->get();
        $data['current_session_id'] = $current_session_id = $setting_result[0]['session_id'];
        $current_session = $setting_result[0]['current_session']['session'];

        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup();
        $data['feemasterList'] = $feegroup_result;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stdtransfer/stdtransfer', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $data['next_session'] = $this->session_model->getNextSession($current_session_id);
            if (isset($data['next_session']->id)) {
                $data["subject_groups"] = $this->student_model->getSubjectGroups($data['next_session']->id);
            } else {
                $data["subject_groups"] = [];
            }
            // $fee_groups = $this->feesessiongroup_model->getOnlyFeeGroups();
            // if (sizeof($fee_groups) > 0) {
            // }
            // $data["fee_groups"] = $this->feesessiongroup_model->getFeesByGroupOnlyName();
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
          
            $subject_group_id = $this->input->post('subject_group_id');
            $fee_group_id = $this->input->post('fee_group_id');

            $session_result = $this->session_model->get();
            // print_r($session_result);die;
            $data['nextclass'] = $this->class_model->getNextClassByid($class);

            if (!empty($data['nextclass'])) {
                $data['next_sections'] = $this->section_model->getClassBySection($data['nextclass']->id);
            }

            $data['sessionlist'] = $session_result;
            $data['class_post'] = $class;
            $data['section_post'] = $section;
            $data['subject_group_post'] = $subject_group_id;
            $data['fee_group_post'] = $fee_group_id;
            // $resultlist = $this->student_model->searchByClassSection($class, $section);
            $resultlistmain = $this->student_model->searchByClassSection($class, $section);

            // print_r($resultlistmain);die;

            if ($can_see_failed_students == 1) {
                // Send all students
                $resultlist = $resultlistmain;
            } else {
                // Filter only promoted students
                $resultlist = array_filter($resultlistmain, function ($student) {
                    return $student['promoted'] === 'Yes';
                });
            }

            $new_resultlist = array();

            $current_session = $this->setting_model->getCurrentSession();
            foreach ($resultlist as $rl) {
                // print_r($rl);die;
                $this->db->where('student_id', $rl['id']);
                //$this->db->where('class_id', $rl['class_id']);
                //$this->db->where('section_id', $rl['section_id']);
                $this->db->order_by('session_id', 'desc');
                $results = $this->db->get('student_session')->result();
                // print_r($results);die;

                if ($results[0]->session_id <= $current_session || $rl['student_session_id'] == 2750) {
                    // print_r($results[0]->session_id);die;
                    array_push($new_resultlist, $rl);
                    // print_r($rl);die;

                }
                //print_r($results[0]->session_id);
                //echo '-----';
            }
            $data['resultlist'] = $new_resultlist;
            // print_r($data['resultlist']);die;
// Report all PHP errors
error_reporting(E_ALL);

// Display errors on the page
ini_set('display_errors', 1);

            $this->load->view('layout/header', $data);
            $this->load->view('admin/stdtransfer/stdtransfer', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    function getFeeGroupListOnSessionChange($group_id)
    {
        $result = $this->feesessiongroup_model->getFeesByGroupBySession($group_id);
        $option = '<option value="">' . $this->lang->line('select') . '</option>';
        foreach ($result as $r) {
            $option .= '<option value="' . $r->id . '">' . $r->group_name . '</option>';
        }
        print_r($option);
    }

    public function fetchsubjectgroups()
    {
        $data = [];
        if (!empty($this->input->get('session_id'))) {
            $data = $this->student_model->getSubjectGroups($this->input->post('session_id'));
        }
        echo json_encode($data);
        exit();
    }

    public function promote()
    {

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('class_promote_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_promote_id', $this->lang->line('section'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('subject_group_id', 'subject group', 'required|trim|xss_clean');
        $this->form_validation->set_rules('fee_group_id', 'fee group', 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $errors = array(
                'session_id' => form_error('session_id'),
                'class_promote_id' => form_error('class_promote_id'),
                'section_promote_id' => form_error('section_promote_id'),
                'subject_group_id' => form_error('subject_group_id'),
                'fee_group_id' => form_error('fee_group_id'),
            );
            echo json_encode(array('status' => 'fail', 'msg' => $errors));

        } else {
            $student_list = $this->input->post('student_checkbox');
            $messages = [];
            $due_students = [];//MTR

            // print_r($student_list);die;

            //            $student_list = $this->input->post('student_list');
            foreach ($student_list as $key => $value) {
                $student_id = $value;
                $result = $this->input->post('result_' . $value);
                $session_status = $this->input->post('next_working_' . $value);
                $promoted_session = $this->input->post('session_id');
                $fee_group_id = $this->input->post('fee_group_id');
                $student = $this->db->where('id', $student_id)->get('students')->row();
                $student_name = $student->firstname . " " . $student->lastname;

                // print_r($student);die;

                //CHECK BALANCE
                $now_session = $this->setting_model->getCurrentSession();
                $this->db->where('student_id', $student_id);
                $this->db->where('session_id', $now_session);
                $student_session_details = $this->db->get('student_session')->row();
                // print_r($student_session_details);die;


                if (isset($student_session_details->id)) {
                    $student_total_fees = $this->studentfeemaster_model->getStudentFees($student_session_details->id);

                    $totalfee = 0;
                    $deposit = 0;
                    $discount = 0;
                    $balance = 0;
                    $fine = 0;
                    $obj = new stdClass();
                    if (!empty($student_total_fees)) {
                        foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {
                            if (!empty($student_total_fees_value->fees)) {
                                foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
                                    $totalfee = $totalfee + $each_fee_value->amount;
                                    $amount_detail = json_decode($each_fee_value->amount_detail);
                                    $is_partial_pay = 0;
                                    $fee_fine = 0;
                                    if (!empty($each_fee_value->amount_detail)) {
                                        foreach ($amount_detail as $fee_deposits_key => $fee_deposits_value) {
                                            $discount = $discount + $fee_deposits_value->amount_discount;
                                            $fine = $fine + $fee_deposits_value->amount_fine;
                                            $deposit = $deposit + $fee_deposits_value->amount;
                                        }
                                        $is_partial_pay = 1;
                                    }
                                }
                            }
                        }

                        $obj->totalfee = $totalfee;
                        $obj->payment_mode = "N/A";
                        $obj->deposit = $deposit;
                        $obj->fine = $fine;
                        $obj->discount = $discount;
                        $obj->balance = ($totalfee + $fine) - ($deposit + $discount);
                    } else {

                        $obj->totalfee = 0;
                        $obj->payment_mode = 0;
                        $obj->deposit = 0;
                        $obj->fine = 0;
                        $obj->balance = 0;
                        $obj->discount = 0;
                    }
                    // print_r($obj->totalfee);die;
                    $messages[] = "Fees are due for student " . $student_name;
                    if ($obj->balance > 0) {
                        $due_students[] = $student_name;  // or use student name if available
                    }


                    if ($obj->balance <= 0) {
                        if ($result == "pass" && $session_status == "countinue") {
                            $promoted_class = $this->input->post('class_promote_id');
                            $promoted_section = $this->input->post('section_promote_id');
                            $promoted_session = $this->input->post('session_id');
                            $data_new = array(
                                'student_id' => $student_id,
                                'class_id' => $promoted_class,
                                'section_id' => $promoted_section,
                                'session_id' => $promoted_session,
                                'transport_fees' => 0,
                                'fees_discount' => 0,
                            );

                            $this->student_model->add_student_session($data_new);
                            $_old = array(
                                'student_id' => $student_id,
                                'class_id' => $this->input->post('class_post'),
                                'section_id' => $this->input->post('section_post'),
                                'is_promoted' => '1',
                                'is_fail' => '0',
                            );
                            $this->student_model->update_promoted_student_session($_old);
                        } elseif ($result == "fail" && $session_status == "countinue") {
                            $promoted_session = $this->input->post('session_id');
                            $class_post = $this->input->post('class_post');
                            $promoted_section = $this->input->post('section_promote_id');
                            $section_post = $this->input->post('section_post');
                            $data_new = array(
                                'student_id' => $student_id,
                                'class_id' => $class_post,
                                'section_id' => $section_post,
                                'session_id' => $promoted_session,
                                'transport_fees' => 0,
                                'fees_discount' => 0,
                            );

                            $_old = array(
                                'student_id' => $student_id,
                                'class_id' => $this->input->post('class_post'),
                                'section_id' => $this->input->post('section_post'),
                                'is_fail' => '1',
                                'is_promoted' => '1',
                            );
                            $this->student_model->update_promoted_student_session($_old);
                            $this->student_model->add_student_session($data_new);
                        } elseif ($session_status == "leave") {

                            $alumni_data = array(
                                'student_id' => $student_id,
                                'is_alumni' => 1
                            );
                            $this->student_model->alumni_student_status($alumni_data);
                        }
                        $this->student_model->add([
                            'id' => $student_id,
                            'subject_group' => $this->input->post('subject_group_id'),
                        ]);

                        if ($session_status != "leave") {
                            $student_session_details = $this->db->get_where('student_session', array('student_id' => $student_id, 'session_id' => $promoted_session))->row();

                            $insert_array = array(
                                'student_session_id' => $student_session_details->id,
                                'fee_session_group_id' => $fee_group_id,
                            );
                            $inserted_id = $this->studentfeemaster_model->add($insert_array);
                        }

                        // echo json_encode(array('status' => 'success', 'msg' => ""));
                    } else {
                        $due_students[] = $student_name; // Collect student ID with dues
                    }
                }

            }

            if (!empty($due_students)) {
                $student_list_string = implode(', ', array_unique($due_students));
                $message = "Fees are due for student(s): " . $student_list_string;
                echo json_encode(array('status' => 'fail', 'msg' => $message));
            } else {
                echo json_encode(array('status' => 'success', 'msg' => ''));
            }

        }
    }
    // function addFeegroupToStudent()
    // {
    //     if (!empty($this->input->post('fee_group'))) {
    //         $result = $this->student_model->get_student_session($data_new);
    //         $_insert_array = array(
    //             'student_session_id' => $result->id,
    //             'fee_session_group_id' => $this->input->post('fee_group'),
    //         );
    //         $this->studentfeemaster_model->add($_insert_array);
    //     }
    // }

    function demote()
    {
        if (!$this->rbac->hasPrivilege('promote_student', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'stdtransfer/demote');
        $data['title'] = 'Demote Student';
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $setting_result = $this->setting_model->get();
        $data['current_session_id'] = $current_session_id = $setting_result[0]['session_id'];
        $data["fee_groups"] = $this->feesessiongroup_model->getFeesByGroupOnlyName();
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stdtransfer/demotestudent', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $data['prev_session'] = $this->session_model->getPreSession($current_session_id);
            if (isset($data['prev_session']->id)) {
                $data["subject_groups"] = $this->student_model->getSubjectGroups($data['prev_session']->id);
            } else {
                $data["subject_groups"] = [];
            }
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');

            $session_result = $this->session_model->get();
            $data['prevclass'] = $this->class_model->getNextClassByid($class);
            if (!empty($data['prevclass'])) {
                $data['prev_sections'] = $this->section_model->getClassBySection($data['prevclass']->id);
            }
            $data['sessionlist'] = $session_result;
            $data['class_post'] = $class;
            $data['section_post'] = $section;
            //$resultlist = $this->student_model->searchByClassSection($class, $section);
            $resultlist = $this->student_model->searchByClassSectionWithPromoted($class, $section);

            $data['resultlist'] = $resultlist;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stdtransfer/demotestudent', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function demotestudent()
    {

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('class_demote_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_demote_id', $this->lang->line('section'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('subject_group_id', 'subject group', 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $errors = array(
                'session_id' => form_error('session_id'),
                'class_demote_id' => form_error('class_demote_id'),
                'section_demote_id' => form_error('section_demote_id'),
                'subject_group_id' => form_error('subject_group_id'),
            );
            echo json_encode(array('status' => 'fail', 'msg' => $errors));
        } else {

            $setting_result = $this->setting_model->get();
            $current_session_id = $setting_result[0]['session_id'];
            $student_list = $this->input->post('student_checkbox');
            //class from demote
            $class_post = $this->input->post('class_post');
            $section_post = $this->input->post('section_post');
            // demote class session
            $promoted_class = $this->input->post('class_demote_id');
            $promoted_section = $this->input->post('section_demote_id');
            $promoted_session = $this->input->post('session_id');
            //
            foreach ($student_list as $key => $value) {
                $student_id = $value;
                $result = $this->input->post('result_' . $value);
                $session_status = $this->input->post('next_working_' . $value);
                $_old = array(
                    'student_id' => $student_id,
                    'class_id' => $class_post,
                    'section_id' => $section_post,
                    'session_id' => $current_session_id,
                );
                $this->student_model->delete_promoted_student_session($_old);
                if ($session_status == "countinue") {
                    $data_new = array(
                        'student_id' => $student_id,
                        'class_id' => $promoted_class,
                        'section_id' => $promoted_section,
                        'session_id' => $promoted_session,
                        'transport_fees' => 0,
                        'fees_discount' => 0,
                        'is_promoted' => 0,
                    );
                    $this->student_model->update_promoted_student_session($data_new);
                } elseif ($result == "fail" && $session_status == "countinue") {
                    $data_new = array(
                        'student_id' => $student_id,
                        'class_id' => $promoted_class,
                        'section_id' => $promoted_section,
                        'session_id' => $promoted_session,
                        'transport_fees' => 0,
                        'fees_discount' => 0,
                        'is_promoted' => 0,
                    );
                    $this->student_model->update_promoted_student_session($data_new);
                } elseif ($session_status == "leave") {
                    $alumni_data = array(
                        'student_id' => $student_id,
                        'session_id' => $promoted_session,
                        'is_alumni' => 1
                    );
                    $this->student_model->alumni_student_status($alumni_data);
                }
                $this->student_model->add([
                    'id' => $student_id,
                    'subject_group' => $this->input->post('subject_group_id'),
                ]);
            }
            echo json_encode(array('status' => 'success', 'msg' => ""));
        }
    }
}