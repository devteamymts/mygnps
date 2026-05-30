<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Approval extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    // public function index()
    // {
    //     error_reporting(E_ALL);
    //     ini_set('display_errors', 1);
    //     ini_set('display_startup_errors', 1);
    //     $this->session->set_userdata('top_menu', 'Approvals');
    
    //  // Handle AJAX (POST) requests for approval updates
    //  if ($this->input->server('REQUEST_METHOD') == "POST") {
    //     $this->form_validation->set_rules('approvals[]', 'approvals', 'required');
    //     $this->form_validation->set_rules('status', 'status', 'required');
    //     if ($this->form_validation->run() == true) {
    //         $ids = $this->input->post('approvals');
    //         $status = $this->input->post('status');
    //         $this->feereminder_model->UpdateAdminApproval(['ids' => $ids, 'status' => $status]);
    //         $array = array('status' => 'success', 'msg' => 'Aprroval ' . (($status === '1') ? 'approved' : 'rejected') . ' successfully.');
    //     } else {
    //         $array = array('status' => 'fail', 'msg' => 'Something went wrong.Please try again later.');
    //     }
    //     echo json_encode($array);
    //     exit();
    //      }

    //     // ------- Normal page load (GET request) -------
    //     $data               = [];
    //     $data['title']      = 'Approvals';
    
    //     // Sender ID setup
    //     $staff_record       = $this->staff_model->get($this->customlib->getStaffID());
    //     $sender_id          = ($staff_record['user_type'] === 'Super Admin') ? null : $staff_record['id'];
    //     $data['sender_id']  = $sender_id;

    //     // Fetch approvals
    //     $admin_approvals    = $this->feereminder_model->getAdminApproval($sender_id);

    //     if (!empty($admin_approvals)) {
    //         foreach ($admin_approvals as $key => $approval) {
    //             if ( !empty($approval->student_session_id)) {
    //                 // Attach student fees
    //                 $fees = $this->studentfeemaster_model->getStudentFees($approval->student_session_id , null);
    //                 $admin_approvals[$key]->student_due_fees = $fees;
    
    //                 // Load student details
    //                 $student   = $this->student_model->get($approval->student_id);
    //                 $session   = $this->setting_model->getCurrentSession();
    //                 $data["studentlistbysection"] = $this->student_model->getStudentClassSection($student["class_id"], $session);
    
    //                 $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);
    //                 $data['reason']              = $this->disable_reason_model->get();
    
    //                 if ($student['is_active'] === 'no') {
    //                     $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
    //                 }
    
    //                 // Approval check
    //                 $data['need_aproval'] = 0;
    //                 $is_super_admin = isset($this->session->userdata('admin')['roles']['Super Admin']);
    
    //                 if ($is_super_admin) {
    //                     $data['need_aproval'] = 1;
    //                 } else {
    //                     $checkDisableApproval = $this->student_model->checkApprovalType($student['id'], 'disable');
    //                     if (!empty($checkDisableApproval)) {
    //                         if ($checkDisableApproval->status === '1') {
    //                             $data['need_aproval'] = 1;
    //                         } elseif ($checkDisableApproval->status === '0') {
    //                             $data['need_aproval'] = 3;
    //                         }
    //                     }
    //                 }
    
    //                 // Last two sessions with working/present days
    //                 $last_two_sessions = $this->student_model->getLasttwoStudentSessions($student["id"], 0);
    
    //                 if (count($last_two_sessions) === 1) {
    //                     $class_order   = $last_two_sessions[0]->class_order;
    //                     $subject_order = $last_two_sessions[0]->subject_order;
    //                     $class_object  = $this->class_model->getPrevClassArrByClassOrder($class_order, $subject_order);
    
    //                     if (!empty($class_object)) {
    //                         $last_two_sessions[] = (object) [
    //                             'class_id'            => $class_object->id,
    //                             'student_session_id'  => $last_two_sessions[0]->student_session_id,
    //                             'class'               => $class_object->class,
    //                             'is_promoted'         => 0,
    //                         ];
    //                     }
    //                 }
    
    //                 foreach ($last_two_sessions as $i => $stud_session) {
    //                     $last_two_sessions[$i]->total_working_days =
    //                         $this->student_model->getTotalWorkingDays($stud_session->student_session_id);
    //                     $last_two_sessions[$i]->total_present_days =
    //                         $this->student_model->getTotalPresentDay($stud_session->student_session_id);
    //                 }
    
    //                 $data['last_two_sessions'] = $last_two_sessions;
    //             }
    //         }
    //     }
    
    //     $data['adminapprovals'] = $admin_approvals;
    
    //     // Example extra data
    //     $data['random_game_arr'] = [
    //         'Football', 'Volleyball', 'Kabaddi', 'Chess', 'Carom',
    //         'Table Tennis', 'Athletics', 'Drawing', 'Art & Craft', 'Music'
    //     ];
    
    //     // Render views
    //     $this->load->view('layout/header', $data);
    //     $this->load->view('admin/feereminder/approvals', $data);
    //     $this->load->view('layout/footer', $data);
    // }
    public function index()
    {
        $this->session->set_userdata('top_menu', 'Approvals');

        // Handle AJAX (POST) requests for approval updates
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $this->form_validation->set_rules('approvals[]', 'approvals', 'required');
            $this->form_validation->set_rules('status', 'status', 'required');
            if ($this->form_validation->run() == true) {
                // $ids = $this->input->post('approvals');
                // // $id = explode(',', $ids);
                // $status = $this->input->post('status');
                // // print_r('hii');
                // // die;
                // $approvalData = $this->student_model->getApprovalRequestedData($ids);
                // if (!empty($approvalData)) {
                //     foreach ($approvalData as $data) {
                //         // DEBUG (optional)
                //         // print_r($data->student_id);
                //         // IMPORTANT: use correct column mapping
                //         $tcrequestedData = $this->student_model->getTcRequestedData($data->student_id);
                //         // print_r($tcrequestedData);
                //         // die; // keep only here for testing
                //     }
                // }
                // if ($status == 1) {
                //     if (!empty($tcrequestedData)) {
                //         foreach ($tcrequestedData as $tcdata) {
                //             // print_r($tcdata);
                //             // die;
                //             $data = array(
                //                 'dis_reason' => $tcdata->dis_reason,
                //                 'note' => $tcdata->note,
                //                 'id' => $tcdata->student_id,
                //                 'disable_at' => $tcdata->disable_at,
                //                 'is_active' => $tcdata->is_active,
                //             );
                //             if ($tcdata->dis_reason == '1') {
                //                 // $last_tc_no = $this->student_model->getLastTcNo();
                //                 $data['tc_no'] = $tcdata->tc_no;
                //                 $data['apply_for_tc'] = $tcdata->apply_for_tc;
                //                 $data['dis_note'] = $tcdata->dis_note;
                //                 $data['last_exam_taken'] = $tcdata->last_exam_taken;
                //                 $data['paid_school_due'] = $tcdata->paid_school_due;
                //                 $data['total_working_days'] = $tcdata->total_working_days;
                //                 $data['total_present_days'] = $tcdata->total_present_days;
                //                 $data['games_play'] = $tcdata->games_play;
                //                 $data['last_studied_class'] = $tcdata->last_studied_class;
                //                 $data['is_student_pass'] = $tcdata->is_student_pass;
                //             }
                //             // print_r($data);
                //             // die;
                //             $this->student_model->add($data);
                //         }
                //     }
                // } elseif ($status == 3) {
                //     if (!empty($tcrequestedData)) {
                //         foreach ($tcrequestedData as $tcdata) {
                //             $this->student_model->deleteTcRequested($tcdata->id);
                //         }
                //     }

                // }
                // $this->feereminder_model->UpdateAdminApproval(['ids' => $ids, 'status' => $status]);

                $ids = $this->input->post('approvals');
                $status = $this->input->post('status');

                $approvalData = $this->student_model->getApprovalRequestedData($ids);

                $tcrequestedData = [];

                if (!empty($approvalData)) {
                    foreach ($approvalData as $data) {
                        $tcData = $this->student_model->getTcRequestedDataByStudents($data->student_id);

                        if (!empty($tcData)) {
                            $tcrequestedData = array_merge($tcrequestedData, $tcData);
                        }
                    }
                }

                if ($status == 1) {
                    if (!empty($tcrequestedData)) {
                        foreach ($tcrequestedData as $tcdata) {

                            $data = [
                                'dis_reason' => $tcdata->dis_reason,
                                'note' => $tcdata->note,
                                'id' => $tcdata->student_id,
                                'disable_at' => $tcdata->disable_at,
                                'is_active' => $tcdata->is_active,
                            ];
                            if ($tcdata->dis_reason == '1') {
                                $data['tc_no'] = $tcdata->tc_no;
                                $data['apply_for_tc'] = $tcdata->apply_for_tc;
                                $data['dis_note'] = $tcdata->dis_note;
                                $data['last_exam_taken'] = $tcdata->last_exam_taken;
                                $data['paid_school_due'] = $tcdata->paid_school_due;
                                $data['total_working_days'] = $tcdata->total_working_days;
                                $data['total_present_days'] = $tcdata->total_present_days;
                                $data['games_play'] = $tcdata->games_play;
                                $data['last_studied_class'] = $tcdata->last_studied_class;
                                $data['is_student_pass'] = $tcdata->is_student_pass;
                            }

                            $this->student_model->add($data);
                        }
                    }

                } elseif ($status == 3) {

                    if (!empty($tcrequestedData)) {
                        foreach ($tcrequestedData as $tcdata) {
                            $this->student_model->deleteTcRequested($tcdata->id);
                        }
                    }
                }

                $this->feereminder_model->UpdateAdminApproval([
                    'ids' => $ids,
                    'status' => $status
                ]);
                $array = array('status' => 'success', 'msg' => 'Aprroval ' . (($status === '1') ? 'approved' : 'rejected') . ' successfully.');
            } else {
                $array = array('status' => 'fail', 'msg' => 'Something went wrong.Please try again later.');
            }
            echo json_encode($array);
            exit();
        }

        // ------- Normal page load (GET request) -------
        $data = [];
        $data['title'] = 'Approvals';

        // Sender ID setup
        $staff_record = $this->staff_model->get($this->customlib->getStaffID());
        $sender_id = ($staff_record['user_type'] === 'Super Admin') ? null : $staff_record['id'];
        $data['sender_id'] = $sender_id;

        // Fetch approvals
        $admin_approvals = $this->feereminder_model->getAdminApproval($sender_id);

        if (!empty($admin_approvals)) {
            foreach ($admin_approvals as $key => $approval) {
                if (!empty($approval->student_session_id)) {
                    // Attach student fees
                    $fees = $this->studentfeemaster_model->getStudentFees($approval->student_session_id, null);
                    $admin_approvals[$key]->student_due_fees = $fees;

                    // Load student details
                    $student = $this->student_model->get($approval->student_id);
                    $session = $this->setting_model->getCurrentSession();
                    $data["studentlistbysection"] = $this->student_model->getStudentClassSection($student["class_id"], $session);

                    $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);
                    $data['reason'] = $this->disable_reason_model->get();

                    if ($student['is_active'] === 'no') {
                        $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
                    }

                    // Approval check
                    $data['need_aproval'] = 0;
                    $is_super_admin = isset($this->session->userdata('admin')['roles']['Super Admin']);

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

                    // Last two sessions with working/present days
                    $last_two_sessions = $this->student_model->getLasttwoStudentSessions($student["id"], 0);

                    if (count($last_two_sessions) === 1) {
                        $class_order = $last_two_sessions[0]->class_order;
                        $subject_order = $last_two_sessions[0]->subject_order;
                        $class_object = $this->class_model->getPrevClassArrByClassOrder($class_order, $subject_order);

                        if (!empty($class_object)) {
                            $last_two_sessions[] = (object) [
                                'class_id' => $class_object->id,
                                'student_session_id' => $last_two_sessions[0]->student_session_id,
                                'class' => $class_object->class,
                                'is_promoted' => 0,
                            ];
                        }
                    }

                    foreach ($last_two_sessions as $i => $stud_session) {
                        $last_two_sessions[$i]->total_working_days =
                            $this->student_model->getTotalWorkingDays($stud_session->student_session_id);
                        $last_two_sessions[$i]->total_present_days =
                            $this->student_model->getTotalPresentDay($stud_session->student_session_id);
                    }

                    $data['last_two_sessions'] = $last_two_sessions;
                }
            }
        }

        $data['adminapprovals'] = $admin_approvals;

        // Example extra data
        $data['random_game_arr'] = [
            'Football',
            'Volleyball',
            'Kabaddi',
            'Chess',
            'Carom',
            'Table Tennis',
            'Athletics',
            'Drawing',
            'Art & Craft',
            'Music'
        ];

        // Render views
        $this->load->view('layout/header', $data);
        $this->load->view('admin/feereminder/approvals', $data);
        $this->load->view('layout/footer', $data);
    }

    public function generate_tc($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }
    
        $student = $this->student_model->get($id);
        $gradeList = $this->grade_model->get();
        $studentSession = $this->student_model->getStudentSession($id);
    
        $timeline = $this->timeline_model->getStudentTimeline($id, $status = '');
        $student_session_id = $studentSession["student_session_id"];
    
        $student_session = $studentSession["session"];
        $current_student_session = $this->student_model->get_studentsession($student['student_session_id']);
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student['student_session_id'] , null);
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
        $siblings = $this->student_model->getMySiblings($student['parent_id'], $student['id']);
        $student_doc = $this->student_model->getstudentdoc($id);
    
        $category_list = $this->category_model->get();
        $class_section = $this->student_model->getClassSection($student["class_id"]);
        $session = $this->setting_model->getCurrentSession();
        $studentlistbysection = $this->student_model->getStudentClassSection($student["class_id"], $session);
    
        $reason = $this->disable_reason_model->get();
        if ($student['is_active'] = 'no') {
            $reason_data = $this->disable_reason_model->get($student['dis_reason']);
        }
    
        $need_aproval = 0;
        $is_super_admin = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        if ($is_super_admin) {
            $need_aproval = 1;
        } else {
            $checkDisableApproval = $this->student_model->checkApprovalType($student['id'], 'disable');
            if (!empty($checkDisableApproval)) {
                if ($checkDisableApproval->status === '1') {
                    $need_aproval = 1;
                } elseif ($checkDisableApproval->status === '0') {
                    $need_aproval = 3;
                }
            }
        }
    
        $last_two_sessions = $this->student_model->getLasttwoStudentSessions($id, 0);
        if (sizeof($last_two_sessions) > 0) {
            foreach ($last_two_sessions as $i => $stud_session) {
                $last_two_sessions[$i]->total_working_days = $this->student_model->getTotalWorkingDays($stud_session->student_session_id);
                $last_two_sessions[$i]->total_present_days = $this->student_model->getTotalPresentDay($stud_session->student_session_id);
            }
        }
    
        $random_game_arr = ['Football', 'Volleyball', 'Kabaddi', 'Chess', 'Carom', 'Table Tennis', 'Athletics', 'Drawing', 'Art & Craft', 'Music'];
    
        // Return as JSON if it's an AJAX request
        if ($this->input->is_ajax_request()) {
            echo json_encode([
                "status" => "success",
                "student" => $student,
                "reason" => $reason,
                "last_two_sessions" => $last_two_sessions,
                "need_aproval" => $need_aproval,
                "random_game_arr" => $random_game_arr,
                "total_working_days" => $this->student_model->getTotalWorkingDays($student['student_session_id']),
                "total_present_days" => $this->student_model->getTotalPresentDay($student['student_session_id'])
            ]);
            return;
        }
    }
    
    
}