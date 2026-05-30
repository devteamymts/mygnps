<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examresult extends Admin_Controller {

    public $exam_type = array();

    public function __construct() {
        parent::__construct();
        $this->exam_type = $this->config->item('exam_type');
        $this->attendence_exam = $this->config->item('attendence_exam');
    }

    public function printCard() {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('admitcard_template', $this->lang->line('template'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {
            $data = array(
                'admitcard_template' => form_error('admitcard_template'),
                'post_exam_id' => form_error('post_exam_id'),
                'post_exam_group_id' => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $post_exam_id = $this->input->post('post_exam_id');
            $post_exam_group_id = $this->input->post('post_exam_group_id');
            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
            $exam = $this->examgroup_model->getExamByID($post_exam_id);
            $data['exam'] = $exam;
            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['admitcard'] = $this->admitcard_model->get($this->input->post('admitcard_template'));
            $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($post_exam_id);
            $data['student_details'] = $this->examstudent_model->getStudentsAdmitCardByExamAndStudentID($students_array, $post_exam_id);

            $student_admit_cards = $this->load->view('admin/admitcard/_printadmitcard', $data, true);
            $array = array('status' => '1', 'error' => '', 'page' => $student_admit_cards);
            echo json_encode($array);
        }
    }

    public function admitcard() {
        if (!$this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/admitcard');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $admitcard_result = $this->admitcard_model->get();
        $data['admitcardlist'] = $admitcard_result;
        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('admitcard', $this->lang->line('admit') . " " . $this->lang->line('card') . " " . $this->lang->line('template'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $admitcard_template = $this->input->post('admitcard');
            $data['admitcard_template'] = $admitcard_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);

            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);

            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/admitcard', $data);
        $this->load->view('layout/footer', $data);
    }

    public function marksheet() {
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/marksheet');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        //$marksheet_result = $this->marksheet_model->get();
        //print_r($marksheet_result);exit;
        //$data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        //print_r($session);exit;
        $data['sessionlist'] = $session;
        //$this->form_validation->set_rules('marksheet', $this->lang->line('marksheet'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            //$exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudentsMarkSheet($exam_group_id, $class_id, $section_id, $session_id);
            //print_r($data['studentList']);exit;
            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);

            //$data['exam_group_id'] = '63';
            $data['exam_group_id'] = $exam_group_id;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/marksheet', $data);
        $this->load->view('layout/footer', $data);
    }

    public function printmarksheet() {
        $this->form_validation->set_error_delimiters('', '');
        //$this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {

            $data = array(
                'post_exam_id' => form_error('post_exam_id'),
                'post_exam_group_id' => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $data['template'] = $this->marksheet_model->get($this->input->post('marksheet_template'));
            $post_exam_group_id = $this->input->post('post_exam_group_id');

            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');

            $post_exam_group = $this->examgroup_model->getExamByExamGroup($post_exam_group_id, true);
            //print_r($post_exam_group);exit;
            if ($post_exam_group_id == '14' || $post_exam_group_id == '13' || $post_exam_group_id == '15' || $post_exam_group_id == '16') {
                foreach ($post_exam_group as $post_exam) {
                    $post_exam_id = $post_exam->id;
                    $exam = $this->examgroup_model->getExamByID($post_exam_id);
                    //print_r($exam);
                    $data['exam'] = $exam;
                    $exam_name = $exam->exam;
                    $exam_group_class_batch_exams_id = $exam->id;

                    if ($exam_name == 'Theory - Periodic Assessment 1' || $exam_name == 'Theory - Periodic Assessment 2' || $exam_name == 'Theory - Term 1') {
                        
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        //print_r($marksheet);exit;
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        if ($marksheet['students'][0]['admission_no'] != '') {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if ($marksheet['students'][0]['firstname'] != '') {
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if ($marksheet['students'][0]['lastname'] != '') {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        }
                        if ($marksheet['students'][0]['permanent_address'] != '') {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if ($marksheet['students'][0]['father_name'] != '') {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if ($marksheet['students'][0]['mother_name'] != '') {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if ($marksheet['students'][0]['guardian_phone'] != '') {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if ($marksheet['students'][0]['class'] != '') {
                            $data['student_detail']['class'] = $marksheet['students'][0]['class'];
                        }
                        if ($marksheet['students'][0]['dob'] != '') {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }
                        //print_r($exam_result);exit;
                        foreach ($exam_result as $list) {

                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                        //exit;
                    }
                    if ($exam_name == 'Theory - Periodic Assessment 3' || $exam_name == 'Theory - Term 2') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        //print_r($exam_result);
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Practical - Periodic Assessment 1' || $exam_name == 'Practical - Periodic Assessment 2' || $exam_name == 'Practical - Term 1') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        //print_r($exam_result);exit;
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['half_yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Practical - Periodic Assessment 3' || $exam_name == 'Practical - Term 2') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - Work Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - General Studies') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    //print_r($data['marksheet']);
                    //print_r($data['marksheet']);exit;
                }
                //print_r($data['marksheet']);
                //exit;
                if ($post_exam_group_id == '14') {
                    //Biology
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_14', $data, true);
                } elseif ($post_exam_group_id == '13') {
                    //Math
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_13', $data, true);
                } elseif ($post_exam_group_id == '15') {
                    //Math
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_15', $data, true);
                } elseif ($post_exam_group_id == '16') {
                    //Math
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_15', $data, true);
                }
            } elseif ($post_exam_group_id == '4' || $post_exam_group_id == '19') {


                //print_r($data['marksheet']);exit;
                if ($post_exam_group_id == '4') {
                    // class 9
                    foreach ($post_exam_group as $post_exam) {
                        $post_exam_id = $post_exam->id;
                        $exam = $this->examgroup_model->getExamByID($post_exam_id);
                        //print_r($exam);
                        $data['exam'] = $exam;
                        $exam_name = $exam->exam;
                        $exam_group_class_batch_exams_id = $exam->id;

                        if ($exam_name == 'Periodic Assessment 1' || $exam_name == 'Periodic Assessment 2' || $exam_name == 'Term Exam 1') {

                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            //print_r($marksheet);exit;
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            if ($marksheet['students'][0]['admission_no'] != '') {
                                $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                            }
                            if ($marksheet['students'][0]['firstname'] != '') {
                                $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                            }
                            if ($marksheet['students'][0]['lastname'] != '') {
                                $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                            }
                            if ($marksheet['students'][0]['permanent_address'] != '') {
                                $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                            }
                            if ($marksheet['students'][0]['father_name'] != '') {
                                $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                            }
                            if ($marksheet['students'][0]['mother_name'] != '') {
                                $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                            }
                            if ($marksheet['students'][0]['guardian_phone'] != '') {
                                $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                            }
                            if ($marksheet['students'][0]['class'] != '') {
                                $data['student_detail']['class'] = $marksheet['students'][0]['class'];
                            }
                            if ($marksheet['students'][0]['dob'] != '') {
                                $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                            }
                            //echo $exam_name;
                            //print_r($exam_result);
                            foreach ($exam_result as $list) {
//                            echo $list->exam_group_class_batch_exams_id;
//                            exit;
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                            //exit;
                        }
                        if ($exam_name == 'Portfolio 1' || $exam_name == 'Portfolio 2' || $exam_name == 'Portfolio T1') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];

                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'SEA 1' || $exam_name == 'SEA 2' || $exam_name == 'SEA T1') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['seo'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Periodic Assessment 3' || $exam_name == 'Term Exam 2') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Portfolio 3' || $exam_name == 'Portfolio T2') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'SEA 3' || $exam_name == 'SEA T2') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['seo'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Co Scholastic - Work Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - General Studies') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Discipline - Discipline') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_discipline'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    }
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_9', $data, true);
                } elseif ($post_exam_group_id == '19') {
                    //class 10
                    foreach ($post_exam_group as $post_exam) {
                        $post_exam_id = $post_exam->id;
                        $exam = $this->examgroup_model->getExamByID($post_exam_id);
                        //print_r($exam);
                        $data['exam'] = $exam;
                        $exam_name = $exam->exam;
                        $exam_group_class_batch_exams_id = $exam->id;

                        if ($exam_name == 'Periodic Assessment 1' || $exam_name == 'Periodic Assessment 2' || $exam_name == 'Term Exam 1') {

                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            //print_r($marksheet);exit;
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            if ($marksheet['students'][0]['admission_no'] != '') {
                                $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                            }
                            if ($marksheet['students'][0]['firstname'] != '') {
                                $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                            }
                            if ($marksheet['students'][0]['lastname'] != '') {
                                $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                            }
                            if ($marksheet['students'][0]['permanent_address'] != '') {
                                $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                            }
                            if ($marksheet['students'][0]['father_name'] != '') {
                                $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                            }
                            if ($marksheet['students'][0]['mother_name'] != '') {
                                $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                            }
                            if ($marksheet['students'][0]['guardian_phone'] != '') {
                                $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                            }
                            if ($marksheet['students'][0]['class'] != '') {
                                $data['student_detail']['class'] = $marksheet['students'][0]['class'];
                            }
                            if ($marksheet['students'][0]['dob'] != '') {
                                $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                            }
                            //echo $exam_name;
                            //print_r($exam_result);
                            foreach ($exam_result as $list) {
//                            echo $list->exam_group_class_batch_exams_id;
//                            exit;
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                            //exit;
                        }
                        if ($exam_name == 'Portfolio 1' || $exam_name == 'Portfolio 2' || $exam_name == 'Portfolio T1') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];

                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'SEA 1' || $exam_name == 'SEA 2' || $exam_name == 'SEA T1') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['seo'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Periodic Assessment 3' || $exam_name == 'Term Exam 2') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Portfolio 3' || $exam_name == 'Portfolio T2') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'SEA 3' || $exam_name == 'SEA T2') {
                            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                            $data['exam_grades'] = $exam_grades;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            foreach ($exam_result as $list) {
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['seo'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Co Scholastic - Work Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - General Studies') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Discipline - Discipline') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_discipline'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    }
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_10', $data, true);
                }
            } elseif ($post_exam_group_id == '9') {

                foreach ($post_exam_group as $post_exam) {
                    $post_exam_id = $post_exam->id;
                    $exam = $this->examgroup_model->getExamByID($post_exam_id);
                    //print_r($exam);
                    $data['exam'] = $exam;
                    $exam_name = $exam->exam;
                    $exam_group_class_batch_exams_id = $exam->id;

                    if ($exam_name == 'Theory - Term Exam T1') {

                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        //print_r($marksheet);exit;
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        if ($marksheet['students'][0]['admission_no'] != '') {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if ($marksheet['students'][0]['firstname'] != '') {
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if ($marksheet['students'][0]['lastname'] != '') {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        }
                        if ($marksheet['students'][0]['permanent_address'] != '') {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if ($marksheet['students'][0]['father_name'] != '') {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if ($marksheet['students'][0]['mother_name'] != '') {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if ($marksheet['students'][0]['guardian_phone'] != '') {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if ($marksheet['students'][0]['class'] != '') {
                            $data['student_detail']['class'] = $marksheet['students'][0]['class'];
                        }
                        if ($marksheet['students'][0]['dob'] != '') {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }
                        //echo $exam_name;
                        //print_r($exam_result);
                        foreach ($exam_result as $list) {
//                            echo $list->exam_group_class_batch_exams_id;
//                            exit;
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                        //exit;
                    }
                    
                    if ($exam_name == 'Theory - Periodic Test 1') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['half_yearly']['periodic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                   
                    if ($exam_name == 'SEA 1' || $exam_name == 'SEA T1') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['half_yearly']['sea'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Portfolio 1' || $exam_name == 'Portfolio T1') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['half_yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Theory - Term Exam T2') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    
                    if ($exam_name == 'Theory - Periodic Test 2') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['yearly']['periodic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    
                    if ($exam_name == 'SEA 2' || $exam_name == 'SEA T2') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['yearly']['sea'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Portfolio 2' || $exam_name == 'Portfolio T2') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Co Scholastic - Work Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }

                    if ($exam_name == 'Co Scholastic - Art Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                    if ($exam_name == 'Discipline - Discipline') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        foreach ($exam_result as $list) {
                            $data['marksheet']['co_discipline'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                    }
                }
                //print_r($data['marksheet']);exit;
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_6_9', $data, true);
            }elseif ($post_exam_group_id == '2') {

                foreach ($post_exam_group as $post_exam) {
                    $post_exam_id = $post_exam->id;
                    $exam = $this->examgroup_model->getExamByID($post_exam_id);
                    //print_r($exam);
                    $data['exam'] = $exam;
                    $data['session'] = $exam->session;
                    $exam_name = $exam->exam;
                    //echo'/';
                    $exam_group_class_batch_exams_id = $exam->id;

                    if ($exam_name == 'TERM 1' || $exam_name == 'TERM 2' || $exam_name == 'TERM 3') {

                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        if ($marksheet['students'][0]['admission_no'] != '') {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if ($marksheet['students'][0]['firstname'] != '') {
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if ($marksheet['students'][0]['lastname'] != '') {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        }
                        if ($marksheet['students'][0]['permanent_address'] != '') {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if ($marksheet['students'][0]['father_name'] != '') {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if ($marksheet['students'][0]['mother_name'] != '') {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if ($marksheet['students'][0]['guardian_phone'] != '') {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if ($marksheet['students'][0]['class'] != '') {
                            $data['student_detail']['class'] = $marksheet['students'][0]['class'];
                        }
                        if ($marksheet['students'][0]['dob'] != '') {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }
                        //print_r($exam_result);
                        foreach ($exam_result as $list) {
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            if($exam_weightage_obj->exam_weightage==''){
                                $exam_weightage=0;
                            }else{
                                $exam_weightage=$exam_weightage_obj->exam_weightage;
                            }
                            $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage);
                        }
                        
                    }
                    if ($exam_name == 'Co Scholastic - Work Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        //print_r($exam_result);
                        foreach ($exam_result as $list) {
                            //$exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            if($list->name!='')
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                        }
                    }

                    if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                        //print_r($students_array);
                        //echo $exam_name.'-'.$post_exam_id.'-'.$post_exam_group_id.'-'.$students_array;
                        //exit('1');
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        //print_r($marksheet);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        //print_r($exam_result);
                        //exit;
                        foreach ($exam_result as $list) {
                            //$exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            if($list->name!='')
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                        }
                        //print_r($data['marksheet']['co_scholastic'][$list->name]);
                    }

                    if ($exam_name == 'Co Scholastic - Art Education') {
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        
                        foreach ($exam_result as $list) {
                            //$exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            if($list->name!='')
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                        }
                    }
                    if ($exam_name == 'Discipline - Discipline') {
                        //exit($exam_name);
                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
//                        echo $exam_name.'-'.$post_exam_id.'-'.$post_exam_group_id.'-';
//                        print_r($exam_result);exit;
                        foreach ($exam_result as $list) {
                            //$exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            if($list->name!='')
                            $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                        }
                    }
                }
                //print_r($data['marksheet']);
                //exit;
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_1_5', $data, true);
            }elseif ($post_exam_group_id == '1') {

                foreach ($post_exam_group as $post_exam) {
                    $post_exam_id = $post_exam->id;
                    $exam = $this->examgroup_model->getExamByID($post_exam_id);
                    //print_r($exam);
                    $data['exam'] = $exam;
                    $data['session'] = $exam->session;
                    $exam_name = $exam->exam;
                    $exam_group_class_batch_exams_id = $exam->id;

                    if ($exam_name == 'TERM 1' || $exam_name == 'TERM 2' || $exam_name == 'TERM 3') {

                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                        $data['exam_grades'] = $exam_grades;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        if ($marksheet['students'][0]['admission_no'] != '') {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if ($marksheet['students'][0]['firstname'] != '') {
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if ($marksheet['students'][0]['lastname'] != '') {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        }
                        if ($marksheet['students'][0]['permanent_address'] != '') {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if ($marksheet['students'][0]['father_name'] != '') {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if ($marksheet['students'][0]['mother_name'] != '') {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if ($marksheet['students'][0]['guardian_phone'] != '') {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if ($marksheet['students'][0]['class'] != '') {
                            $data['student_detail']['class'] = $marksheet['students'][0]['class'];
                        }
                        if ($marksheet['students'][0]['dob'] != '') {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }
                        foreach ($exam_result as $list) {
                            
                            $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        }
                        
                    }
                    
                }
                //print_r($data['marksheet']);
                //exit;
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_Pre_Primary', $data, true);
            }



            // exit('2');

            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }

    public function index() {
        if (!$this->rbac->hasPrivilege('exam_result', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/Examresult');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['is_super_admin'] = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {

            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_status = $this->input->post('student_status');

            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details = $this->examgroup_model->getExamByID($exam_id);

            $studentList = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id, $student_status);

            $exam_subjects = $this->batchsubject_model->getExamSubjects($exam_id);
            $data['subjectList'] = $exam_subjects;

            if (!empty($studentList)) {

                foreach ($studentList as $student_key => $student_value) {
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                    $std_session = $this->examresult_model->getStudentSession($session_id, $student_value->student_id);
                    $due_date = $this->checkDueFee($std_session->id);
                    $studentList[$student_key]->allow_date_view_result = date('Y-m-d', strtotime($due_date));
                }
            }

            $data['studentList'] = $studentList;

            $exam_grades = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['exam_details'] = $exam_details;
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/index', $data);
        $this->load->view('layout/footer', $data);
    }

    private function checkDueFee($student_session_id) {
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id , null);
        $total_amount = 0;
        $total_due_fee = 0;
        $total_deposite_amount = 0;
        $total_fine_amount = 0;
        $total_discount_amount = 0;
        $total_balance_amount = 0;
        $alot_fee_discount = 0;
        $old_due_date = date('Y-m-d', strtotime('+1 day'));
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
                        if (!empty($old_due_date) && strtotime($old_due_date) > strtotime($fee_value->due_date)) {
                            $old_due_date = $fee_value->due_date;
                        } elseif (empty($old_due_date)) {
                            $old_due_date = $fee_value->due_date;
                        }
                        // return $fee_value->due_date;
                    }
                }
            }
        }
        return $old_due_date;
    }

    public function getStudentByClassBatch() {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $session_id = $this->input->post('session_id');
        $data['studentList'] = $this->examgroupstudent_model->searchStudentByClassSectionSession($class_id, $section_id, $session_id);
        echo json_encode($data);
    }

    public function getExamGroupByStudent() {
        $student_id = $this->input->post('student_id');

        $data['examgrouplist'] = $this->examgroup_model->getExamGroupByStudent($student_id);
        echo $this->db->last_query();
        die;
        echo json_encode($data);
    }

    public function studentresult() {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_id', 'exam_group_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_id', 'student_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_id' => form_error('exam_group_id'),
                'student_id' => form_error('student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $student_id = $this->input->post('student_id');
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_group_exam_id = $this->input->post('exam_id');

            $examresult = array();
            $exam_grades = array();
            if ($exam_group_exam_id != "") {
                $examresult = $this->examgroup_model->getExamResultDetailStudent($exam_group_exam_id, $exam_group_id, $student_id);

                $data['examresult'] = $examresult;
                $exam_grades = $this->grade_model->getByExamType($examresult->exam_type);
                $data['exam_grades'] = $exam_grades;
                $examresult = $this->load->view('admin/examresult/_getExam', $data, true);
            } else {
                $exam_group = $this->examgroup_model->get($exam_group_id);
                $data['exam_group'] = $exam_group;

                $exam_grades = $this->grade_model->getByExamType($exam_group->exam_type);
                $data['exam_grades'] = $exam_grades;

                $exam_result = $this->examgroup_model->getExamGroupExamsResultByStudentID($exam_group_id, $student_id);
                $data['examresult'] = $exam_result;
                $exam_connections = $this->examgroup_model->getExamGroupConnection($exam_group_id);
                $data['exam_connections'] = $exam_connections;
                $examresult = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            }

            $data['exam_grades'] = $exam_grades;

            $array = array('status' => '1', 'result' => $examresult, 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function getStudentCurrentResult() {
        $this->form_validation->set_rules('student_session_id', $this->lang->line('student') . " " . $this->lang->line('id'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_session_id' => form_error('student_session_id'),
            );

            $array = array('status' => 0, 'error' => $msg);
        } else {
            $student_session_id = $this->input->post('student_session_id');
            $data['exam_grades'] = $this->grade_model->get();
            $exam_groups_attempt = $this->examgroup_model->getExamGroupByStudentSession($student_session_id);

            $data['exam_groups_attempt'] = $exam_groups_attempt;
            $examresult = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            $array = array('status' => 1, 'error' => '', 'result' => $examresult);
        }
        echo json_encode($array);
    }

    public function generatemarksheet() {
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam') . " " . $this->lang->line('id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('check[]', $this->lang->line('students'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'exam_id' => form_error('exam_id'),
                'check' => form_error('check'),
            );

            $array = array('status' => 0, 'error' => $msg);
        } else {
            echo "<pre/>";
            $exam_id = $this->input->post('exam_id');
            $students = $this->input->post('check');
            $exam = $this->examgroup_model->getExamByID($exam_id);
            $exam_id = $exam->id;
            $students_result = array();
            if (!empty($students)) {
                foreach ($students as $student_key => $student_value) {
                    print_r($student_value);
                    exit();

                    $students_result[] = $this->examresult_model->getStudentExamResult($exam_id, $student_value);
                }
            }
            print_r($students_result);
            exit();

            exit();
        }
        echo json_encode($array);
    }

    public function rankreport() {
        if (!$this->rbac->hasPrivilege('rank_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/examinations');
        $this->session->set_userdata('subsub_menu', 'Reports/examinations/rankreport');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['is_super_admin'] = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_status = $this->input->post('student_status');

            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details = $this->examgroup_model->getExamByID($exam_id);

            $studentList = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id, $student_status);
            $exam_subjects = $this->batchsubject_model->getExamSubjects($exam_id);
            $data['subjectList'] = $exam_subjects;

            if (!empty($studentList)) {
                foreach ($studentList as $student_key => $student_value) {
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                    $std_session = $this->examresult_model->getStudentSession($session_id, $student_value->student_id);
                    $due_date = $this->checkDueFee($std_session->id);
                    $studentList[$student_key]->allow_date_view_result = date('Y-m-d', strtotime($due_date));
                }
            }

            $data['studentList'] = $studentList;

            $exam_grades = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['exam_details'] = $exam_details;
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/rankreport', $data);
        $this->load->view('layout/footer', $data);
    }

}
