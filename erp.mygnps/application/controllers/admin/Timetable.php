<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Timetable extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("staff_model");
        $this->load->model("classteacher_model");
    }

    function period()
    {
        $data['title'] = 'Title';
        $this->session->set_userdata('sub_menu', 'Academics/timetable/period');

        $this->db->where('id', 1);
        $data['period'] = $this->db->get('period')->row();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/timetable/period', $data);
        $this->load->view('layout/footer', $data);
    }

    function createPeriod()
    {
        $this->form_validation->set_rules('num_period', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('period_duration', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('period_start', $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('lunch_after', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('lunch_duration', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            return redirect('admin/timetable/period');
        } else {
            $data = array(
                'num_period' => $this->input->post('num_period'),
                'period_duration' => $this->input->post('period_duration'),
                'period_start' => $this->input->post('period_start'),
                'lunch_after' => $this->input->post('lunch_after'),
                'lunch_duration' => $this->input->post('lunch_duration'),
                'period_duration' => $this->input->post('period_duration'),
            );

            $this->db->where('id', 1);
            $this->db->update('period', $data);

            return redirect('admin/timetable/period');
        }
    }

    public function index()
    {

        if (!$this->rbac->hasPrivilege('class_time_table', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'Academics/timetable');
        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Marks';
        $data['exam_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";

        $class = $this->class_model->get();
        $data['classlist'] = $class;

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('group_id', $this->lang->line('group'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableList', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $section_id = $this->input->post('group_id');
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $result_subjects = $this->teachersubject_model->getSubjectByClsandSection($class_id, $section_id);

            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;
            $final_array = array();
            if (!empty($result_subjects)) {
                foreach ($result_subjects as $subject_k => $subject_v) {
                    $result_array = array();
                    foreach ($getDaysnameList as $day_key => $day_value) {
                        $where_array = array(
                            'teacher_subject_id' => $subject_v['id'],
                            'day_name' => $day_value,
                        );
                        $result = $this->timetable_model->get($where_array);
                        if (!empty($result)) {
                            $obj = new stdClass();
                            $obj->status = "Yes";
                            $obj->start_time = $result[0]['start_time'];
                            $obj->end_time = $result[0]['end_time'];
                            $obj->room_no = $result[0]['room_no'];
                            $result_array[$day_value] = $obj;
                        } else {
                            $obj = new stdClass();
                            $obj->status = "No";
                            $obj->start_time = "N/A";
                            $obj->end_time = "N/A";
                            $obj->room_no = "N/A";
                            $result_array[$day_value] = $obj;
                        }
                    }
                    $final_array[$subject_v['name']] = $result_array;
                }
            }

            $data['result_array'] = $final_array;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableList', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function mytimetable()
    {

        if (!$this->rbac->hasPrivilege('teachers_time_table', 'can_view')) {
            access_denied();
        }

        $data['title'] = 'My Timetable';
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'Academics/timetable/mytimetable');
        $my_role = $this->customlib->getStaffRole();
        $role = json_decode($my_role);
        $is_admin = false;

        if ($role->id != "2") {
            $staff_list = $this->staff_model->getEmployee('2');
            $data['staff_list'] = $staff_list;
            $is_admin = true;
        }

        $staff_id = $this->customlib->getStaffID();
        $data['timetable'] = array();
        $days = $this->customlib->getDaysname();

        foreach ($days as $day_key => $day_value) {
            $data['timetable'][$day_value] = $this->subjecttimetable_model->getByStaffandDay($staff_id, $day_key);
        }

        $this->load->view('layout/header', $data);
        if ($is_admin) {
            $this->load->view('admin/timetable/admintimetable', $data);
        } else {
            $this->load->view('admin/timetable/mytimetable', $data);
        }
        $this->load->view('layout/footer', $data);
    }

    public function view($id)
    {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_view')) {
            access_denied();
        }
        $data['title'] = 'Mark List';
        $mark = $this->mark_model->get($id);
        $data['mark'] = $mark;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/timetable/timetableShow', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id)
    {
        $data['title'] = 'Mark List';
        $this->mark_model->remove($id);
        redirect('admin/timetable/index');
    }

    public function create()
    {

        // print_r("jdsfguyt");die;
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'Academics/timetable');

        $period = $this->db->get_where('period', array('id' => 1))->row();
        $period_details = array();
        $period_previous_time = $period->period_start . ' AM';
        $period_lunch_after = $period->lunch_after;

        for ($i = 1; $i <= $period->num_period; $i++) {


            $start_time = $period_previous_time;
            $end_time = date(
                'h:i A',
                strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $start_time))
            );

            $period_details[] = array(
                'id' => $i,
                'name' => 'Period ' . $i,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'type' => 'period'
            );

            $period_previous_time = $end_time;

  
            if ($i == $period_lunch_after) {

                $lunch_start = $period_previous_time;
                $lunch_end = date(
                    'h:i A',
                    strtotime('+ ' . $period->lunch_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $lunch_start))
                );

                $period_details[] = array(
                    'id' => 99, // just the default value 
                    'name' => 'Lunch Break',
                    'start_time' => $lunch_start,
                    'end_time' => $lunch_end,
                    'type' => 'lunch'
                );

                $period_previous_time = $lunch_end;
            }
      }

            // echo count($period_details);
            // print_r($period_details);
            // die;
        // print_r($period_details);die;
        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Schedule';
        $data['subject_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();

        $staff = $this->staff_model->getStaffbyrole(2);
        $data['staff'] = $staff;
        $data['subject'] = array();
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('subject_group_id', $this->lang->line('group'), 'trim|required|xss_clean');
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $subject_group_id = $this->input->post('subject_group_id');

        if ($this->form_validation->run() == true) {


            // print_r("hiii");die;

            $days = $this->customlib->getDaysname();
            $days_record = array();
            foreach ($days as $day_key => $day_value) {
                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
                $days_record[$day_key] = $this->subjecttimetable_model->getSubjectByClassandSectionDay($class_id, $section_id, $day_key);
            }

            $data['timetable'] = $days_record;
            $data['period_details'] = $period_details;
            $data['lunch_after'] = $period->lunch_after + 1;

        }

        $data['class_id'] = $class_id;
        $data['section_id'] = $section_id;
        $data['subject_group_id'] = $subject_group_id;

        // echo "<pre>";
        // print_r( $data['timetable']);die;

        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {


            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;
            $subject = $this->subjectgroup_model->getGroupsubjects($subject_group_id);
            $period = $this->db->get_where('period', array('id' => 1))->row();
            $period_details = array();
            $period_previous_time = $period->period_start . ' AM';
            $period_lunch_after = $period->lunch_after;
            for ($i = 1; $i <= $period->num_period; $i++) {
                if ($i != $period_lunch_after + 1) {
                    array_push($period_details, array(
                        'id' => $i,
                        'name' => 'Period ' . $i,
                        'start_time' => $period_previous_time,
                        'end_time' => date('h:i A', strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time))),
                    ));
                    $period_previous_time = date('h:i A', strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time)));
                } else {

                    array_push($period_details, array(
                        'id' => 'lunch_period',
                        'name' => 'Lunch Period',
                        'start_time' => $period_previous_time,
                        'end_time' => date('h:i A', strtotime('+ ' . ($period->lunch_duration) . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time))),
                    ));
                    array_push($period_details, array(
                        'id' => $i,
                        'name' => 'Period ' . $i,
                        'start_time' => $period_previous_time,
                        'end_time' => date('h:i A', strtotime('+ ' . ($period->period_duration + $period->lunch_duration) . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time))),
                    ));
                    $period_previous_time = date('h:i A', strtotime('+ ' . ($period->period_duration + $period->lunch_duration) . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time)));
                }
            }

            $data['subject'] = $subject;
            $data['period_details'] = $period_details;

            // print_r(  $data['timetable']);die;

            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableCreate', $data);
            $this->load->view('layout/footer', $data);
        }
    }


    public function classreport()
    {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'Academics/timetable');

        $period = $this->db->get_where('period', array('id' => 1))->row();
        $period_details = array();
        $period_previous_time = $period->period_start . ' AM';
        $period_lunch_after = $period->lunch_after;
        for ($i = 1; $i <= $period->num_period; $i++) {
            if ($i != ($period_lunch_after + 1)) {
                array_push($period_details, array(
                    'id' => $i,
                    'name' => 'Period ' . $i,
                    'start_time' => $period_previous_time,
                    'end_time' => date('h:i A', strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time))),
                ));
                $period_previous_time = date('h:i A', strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time)));
            } else {
                array_push($period_details, array(
                    'id' => 'lunch_period',
                    'name' => 'Lunch Period',
                    'start_time' => $period_previous_time,
                    'end_time' => date('h:i A', strtotime('+ ' . ($period->lunch_duration) . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time))),
                ));
                array_push($period_details, array(
                    'id' => $i,
                    'name' => 'Period ' . $i,
                    'start_time' => date('h:i A', strtotime('+ ' . ($period->lunch_duration) . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time))),
                    'end_time' => date('h:i A', strtotime('+ ' . ($period->period_duration + $period->lunch_duration) . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time))),
                ));
                $period_previous_time = date('h:i A', strtotime('+ ' . ($period->period_duration + $period->lunch_duration) . ' mins', strtotime(date('Y-m-d') . ' ' . $period_previous_time)));
            }
        }

        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Schedule';
        $data['subject_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();

        $staff = $this->staff_model->getStaffbyrole(2);
        $data['staff'] = $staff;
        $data['subject'] = array();
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == true) {
            if (isset($_POST['search'])) {

                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
                $days = $this->customlib->getDaysname();
                $days_record = array();
                foreach ($days as $day_key => $day_value) {
                    $class_id = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');
                    $days_record[$day_key] = $this->subjecttimetable_model->getSubjectByClassandSectionDay($class_id, $section_id, $day_key);
                }

                $data['timetable'] = $days_record;
                $data['period_details'] = $period_details;
                $data['lunch_after'] = $period->lunch_after + 1;
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/timetable/classreport', $data);
        $this->load->view('layout/footer', $data);
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_edit')) {
            access_denied();
        }
        $data['title'] = 'Edit Mark';
        $data['id'] = $id;
        $mark = $this->mark_model->get($id);
        $data['mark'] = $mark;
        $this->form_validation->set_rules('name', $this->lang->line('mark'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'name' => $this->input->post('name'),
                'note' => $this->input->post('note'),
            );
            $this->mark_model->add($data);
            $this->session->set_flashdata('msg', '<div mark="alert alert-success text-center">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/timetable/index');
        }
    }

    public function getBydategroupclasssection()
    {
        $data = array();
        $data['total_count'] = 1;
        $day = $this->input->post('day');
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $subject_group_id = $this->input->post('subject_group_id');
        $subject = $this->subjectgroup_model->getGroupsubjects($subject_group_id);

        //$prev_record = $this->subjecttimetable_model->getBySubjectGroupDayClassSection($subject_group_id, $day, $class_id, $section_id);
        $prev_record = $this->subjecttimetable_model->getBySubjectGroupClassSection($subject_group_id, $class_id, $section_id);

        $staff = $this->staff_model->getStaffbyrole(2);
        $data['staff'] = $staff;
        if (empty($prev_record)) {
            $data['prev_record'] = array();
        } else {
            $data['total_count'] = count($prev_record);
            $data['prev_record'] = $prev_record;
        }
        $data['subject'] = $subject;
        $data['day'] = $day;
        $data['class_id'] = $class_id;
        $data['section_id'] = $section_id;
        $data['subject_group_id'] = $subject_group_id;

        $period = $this->db->get_where('period', array('id' => 1))->row();
        $period_details = array();
        $period_previous_time = $period->period_start . ' AM';
        $period_lunch_after = $period->lunch_after;
        
        for ($i = 1; $i <= $period->num_period; $i++) {
        
        
            $start_time = $period_previous_time;
            $end_time = date(
                'h:i A',
                strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $start_time))
            );
        
            $period_details[] = array(
                'id' => $i,
                'name' => 'Period ' . $i,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'type' => 'period'
            );
        
            $period_previous_time = $end_time;
        
          
            if ($i == $period_lunch_after) {
        
                $lunch_start = $period_previous_time;
                $lunch_end = date(
                    'h:i A',
                    strtotime('+ ' . $period->lunch_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $lunch_start))
                );
        
                $period_details[] = array(
                    'id' => 99, // just the default value 
                    'name' => 'Lunch Break',
                    'start_time' => $lunch_start,
                    'end_time' => $lunch_end,
                    'type' => 'lunch'
                );
        
                $period_previous_time = $lunch_end;
            }
        }
        
        // echo count($period_details);
        // print_r($period_details);
        // die;

        $data['period_details'] = $period_details;

        $data['html'] = $this->load->view('admin/timetable/addrow', $data, true);
        echo json_encode($data);
    }

    public function savegroup()
    {
        $json = array();
        $this->form_validation->set_rules('subject_group_id', $this->lang->line('subject_group'), 'trim|required');
        $this->form_validation->set_rules('day', $this->lang->line('day'), 'trim|required');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required');
        foreach ($this->input->post('total_row') as $key => $value) {
            $this->form_validation->set_rules('subject_' . $value, 'Subject', 'trim|required');
            $this->form_validation->set_rules('staff_' . $value, 'Staff', 'trim|required');
            //$this->form_validation->set_rules('time_from_' . $value, 'Time From', 'trim|required');
            //$this->form_validation->set_rules('time_to_' . $value, 'Time To', 'trim|required');
            //$this->form_validation->set_rules('room_no_' . $value, 'Room No', 'trim|required');
            $this->form_validation->set_rules('period_' . $value, 'Period No', 'trim|required');
        }

        if (!$this->form_validation->run()) {
            $json = array(
                'subject_group_id' => form_error('subject_group_id', '<li>', '</li>'),
                'day' => form_error('day', '<li>', '</li>'),
                'class_id' => form_error('class_id', '<li>', '</li>'),
                'section_id' => form_error('section_id', '<li>', '</li>'),
            );

            foreach ($this->input->post('total_row') as $key => $value) {
                $json['subject_' . $value] = form_error('subject_' . $value, '<li>', '</li>');
                $json['staff_' . $value] = form_error('staff_' . $value, '<li>', '</li>');
                $json['time_from_' . $value] = form_error('time_from_' . $value, '<li>', '</li>');
                $json['time_to_' . $value] = form_error('time_to_' . $value, '<li>', '</li>');
                //$json['room_no_' . $value] = form_error('room_no_' . $value, '<li>', '</li>');
            }

            $json_array = array('status' => '0', 'error' => $json);
        } else {
            $day = $this->input->post('day');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $subject_group_id = $this->input->post('subject_group_id');
            $total_row = $this->input->post('total_row');
            // print_r($total_row);die;
            $session = $this->setting_model->getCurrentSession();
            $insert_array = array();
            $update_array = array();
            $old_input = array();
            $prev_array = $this->input->post('prev_array');
            // print_r($prev_array);die;
            if (isset($prev_array)) {
                foreach ($prev_array as $prev_arr_key => $prev_arr_value) {
                    $old_input[] = $prev_arr_value;
                }
            }
            $preserve_array = array();

            $period = $this->db->get_where('period', array('id' => 1))->row();
            // print_r($period);die;
            $period_details = [];
            $period_previous_time = $period->period_start . ' AM';

            for ($i = 1; $i <= $period->num_period; $i++) {

                // Normal Period
                $start_time = $period_previous_time;
                $end_time = date(
                    'h:i A',
                    strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $start_time))
                );

                $period_details[] = [
                    'id' => $i,
                    'name' => 'Period ' . $i,
                    'start_time' => $start_time,
                    'end_time' => $end_time
                ];

                $period_previous_time = $end_time;

                // ✅ Add Lunch separately
                if ($i == $period->lunch_after) {

                    $lunch_start = $period_previous_time;
                    $lunch_end = date(
                        'h:i A',
                        strtotime('+ ' . $period->lunch_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $lunch_start))
                    );

                    $period_details[] = [
                        'id' => 99,
                        'name' => 'Lunch Break',
                        'start_time' => $lunch_start,
                        'end_time' => $lunch_end
                    ];

                    $period_previous_time = $lunch_end;
                }
            }

            if (isset($total_row)) {

                // print_r($total_row);die;
                foreach ($total_row as $total_key => $total_value) {
                    $prev_id = $this->input->post('prev_id_' . $total_value);
                    $days = $this->input->post('day_' . $total_value);
                    foreach ($days as $day) {
                        $check_exists = $this->db->get_where('subject_timetable', array(
                            'day' => $day,
                            'class_id' => $class_id,
                            'section_id' => $section_id,
                            'subject_group_id' => $subject_group_id,
                            'subject_group_subject_id' => $this->input->post('subject_' . $total_value),
                            'period_id' => $this->input->post('period_' . $total_value),
                            'session_id' => $session
                        ))->row();

                        // print_r($check_exists);die;
                        $check_teacher_free = $this->db->get_where('subject_timetable', array(
                            'day' => $day,
                            'period_id' => $this->input->post('period_' . $total_value),
                            'staff_id' => $this->input->post('staff_' . $total_value),
                            'session_id' => $session,
                            'overlap' => 0
                        ))->row();
                        // print_r($check_teacher_free);die;

                        $subject_class = $this->db
                            ->select('C.class AS class_name, D.section AS section_name, E.name AS subject_name')
                            ->from('subject_group_subjects S')
                            ->join('subjects E', 'E.id = S.subject_id', 'left')
                            ->join('classes C', 'C.id = ' . (int)$check_teacher_free->class_id, 'left')
                            ->join('sections D', 'D.id = ' . (int)$check_teacher_free->section_id, 'left')
                            ->where('S.id', (int)$check_teacher_free->subject_group_subject_id)
                            ->get()
                            ->row();



                        // print_r($subject_class);die;



                        if (
                            isset($check_teacher_free->id)
                            && !(
                                $check_teacher_free->section_id == $section_id &&
                                $check_teacher_free->subject_group_subject_id == $this->input->post('subject_' . $total_value)
                            )
                        ) {


                            echo json_encode([
                                'status' => 0,
                                'message' => 'Teacher is not available for Period ' . $this->input->post('period_' . $total_value) . ' on ' . $day . ' | Class: ' . $subject_class->class_name
                                    . ' ' . $subject_class->section_name
                                    . ' | Subject: ' . $subject_class->subject_name
                            ]);
                            return;
                        }

                        // print_r($check_teacher_free);die;
                        if (
                            !isset($check_teacher_free->id) ||
                            ($check_teacher_free->section_id == $section_id && $check_teacher_free->subject_group_subject_id == $this->input->post('subject_' . $total_value))
                        ) {
                            if (isset($check_exists->id)) {
                                //array_push($delete_array, $check_exists->id);
                                $preserve_array[] = $check_exists->id;

                                $time_from = '';
                                $time_to = '';
                                foreach ($period_details as $period_detail) {
                                    //print_r($period_detail);
                                    if ($period_detail['id'] == $this->input->post('period_' . $total_value)) {
                                        $time_from = $period_detail['start_time'];
                                        $time_to = $period_detail['end_time'];
                                    }
                                }

                                $update_array[] = array(
                                    'id' => $check_exists->id,
                                    'day' => $day,
                                    'class_id' => $class_id,
                                    'section_id' => $section_id,
                                    'subject_group_id' => $subject_group_id,
                                    'subject_group_subject_id' => $this->input->post('subject_' . $total_value),
                                    'staff_id' => $this->input->post('staff_' . $total_value),
                                    'time_from' => $time_from,
                                    'time_to' => $time_to,
                                    'room_no' => $this->input->post('room_no_' . $total_value),
                                    'session_id' => $session,
                                    'period_id' => $this->input->post('period_' . $total_value)
                                );
                            } else {
                                $time_from = '';
                                $time_to = '';
                                foreach ($period_details as $period_detail) {
                                    if ($period_detail['id'] == $this->input->post('period_' . $total_value)) {
                                        $time_from = $period_detail['start_time'];
                                        $time_to = $period_detail['end_time'];
                                    }
                                }

                                $insert_array[] = array(
                                    'day' => $day,
                                    'class_id' => $class_id,
                                    'section_id' => $section_id,
                                    'subject_group_id' => $subject_group_id,
                                    'subject_group_subject_id' => $this->input->post('subject_' . $total_value),
                                    'staff_id' => $this->input->post('staff_' . $total_value),
                                    'time_from' => $time_from,
                                    'time_to' => $time_to,
                                    'room_no' => $this->input->post('room_no_' . $total_value),
                                    'session_id' => $session,
                                    'period_id' => $this->input->post('period_' . $total_value)
                                );
                            }
                        }
                    }
                }
            }

            $delete_array = array_diff($old_input, $preserve_array);
            $result = $this->subjecttimetable_model->add($delete_array, $insert_array, $update_array);
            if ($result) {
                $json_array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'), 'new_array' => $check_teacher_free);
            } else {
                $json_array = array('status' => '2', 'error' => '', 'message' => $this->lang->line('something_wrong'));
            }
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($json_array));
    }

    public function getteachertimetable()
    {
        $json = array();
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('teacher', $this->lang->line('teacher'), 'trim|required');

        if (!$this->form_validation->run()) {
            $json = array(
                'teacher' => form_error('teacher'),
            );

            $json_array = array('status' => '0', 'error' => $json);
        } else {
            $staff_id = $this->input->post('teacher');
            // $staff_id          = $this->customlib->getStaffID();
            $data['timetable'] = array();
            $days = $this->customlib->getDaysname();

            foreach ($days as $day_key => $day_value) {
                $data['timetable'][$day_value] = $this->subjecttimetable_model->getByStaffandDay($staff_id, $day_key);
            }

            $timetable_page = $this->load->view('admin/timetable/_partialgetteachertimetable', $data, true);

            $json_array = array('status' => '1', 'error' => '', 'message' => $timetable_page);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($json_array));
    }


    public function saveOverlapClass()
    {
        // header('Content-Type: application/json');

        // print_r($_POST);die;
        $session_id = $this->setting_model->getCurrentSession();


        $period = $this->db->get_where('period', ['id' => 1])->row();

        if (empty($period)) {
            echo json_encode([
                'status' => 0,
                'message' => 'Period settings not found'
            ]);
            exit;
        }



        $period_details = [];
        $period_previous_time = $period->period_start . ' AM';

        for ($i = 1; $i <= $period->num_period; $i++) {

            if ($i != ($period->lunch_after + 1)) {
                $start_time = $period_previous_time;
                $end_time = date(
                    'h:i A',
                    strtotime(
                        '+ ' . $period->period_duration . ' mins',
                        strtotime(date('Y-m-d') . ' ' . $period_previous_time)
                    )
                );
            } else {
                $start_time = $period_previous_time;
                $end_time = date(
                    'h:i A',
                    strtotime(
                        '+ ' . ($period->period_duration + $period->lunch_duration) . ' mins',
                        strtotime(date('Y-m-d') . ' ' . $period_previous_time)
                    )
                );
            }

            $period_details[] = [
                'id' => $i,
                'start_time' => $start_time,
                'end_time' => $end_time
            ];

            $period_previous_time = $end_time;
        }
        // print_r($period_details);die;
        $time_from = '';
        $time_to = '';

        foreach ($period_details as $p) {
            if ($p['id'] == $this->input->post('period_id')) {
                $time_from = $p['start_time'];
                $time_to = $p['end_time'];
                break;
            }
        }


        $days = $this->input->post('days'); // "Monday,Tuesday"

        if (empty($days)) {
            echo json_encode([
                'status' => 0,
                'message' => 'Day is required'
            ]);
            exit;
        }

        if (is_string($days)) {
            $days = explode(',', $days);
        }

        foreach ($days as $day) {

            $day = trim($day);


            $exists = $this->db
                ->where('session_id', $session_id)
                ->where('period_id', $this->input->post('period_id'))
                ->where('class_id', $this->input->post('class_id'))
                ->where('section_id', $this->input->post('section_id'))
                ->where('day', $day)
                ->get('subject_timetable')
                ->num_rows();

            if ($exists > 0) {
                echo json_encode([
                    'status' => 0,
                    'message' => "Timetable already exists for the class you are trying to overlap"
                ]);
                exit;
            }

            $subject_group_id = $this->input->post('o_subject_group_id');
            $old_subject = $this->input->post('subject_id');
            // print_r($old_subject);die;

            $overlap_data = $this->subjecttimetable_model->overlap_data($subject_group_id, $old_subject);

            // print_r($overlap_data->id);die;

            $data = [
                'session_id' => $session_id,
                'class_id' => $this->input->post('class_id'),
                'section_id' => $this->input->post('section_id'),
                'subject_group_id' => $this->input->post('o_subject_group_id'),
                'subject_group_subject_id' => $overlap_data->id,
                'staff_id' => $this->input->post('staff_id'),
                'period_id' => $this->input->post('period_id'),
                'day' => $day,
                'room_no' => $this->input->post('room_no'),
                'time_from' => $time_from,
                'time_to' => $time_to

            ];

            $this->db->insert('subject_timetable', $data);

            $detail_data = [
                'staff_id' => $this->input->post('staff_id'),
                'period_id' => $this->input->post('period_id'),
                'day' => $day
            ];

            $this->db->where($detail_data);
            $this->db->update('subject_timetable', ['overlap' => 1]);


        }


        echo json_encode([
            'status' => 1,
            'message' => 'Overlap class assigned successfully'
        ]);
        exit;
    }

    public function transfertimetable()
    {
        $result = $this->classteacher_model->transfertimetable();
        // print_r($result);die;

        if ($result === 'conflict') {

            echo json_encode([
                'status' => 0,
                'error' => '',
                'msg' => 'Transfer teacher already has a class in this time slot'
            ]);
            exit;

        }
        if ($result === 'success') {

            echo json_encode([
                'status' => 1,
                'error' => '',
                'msg' => 'Timetable transferred successfully'
            ]);
            exit;

        }
        if ($result === 'invalid') {
            echo json_encode([
                'status' => 0,
                'error' => '',
                'msg' => 'Invalid teacher selection'
            ]);
            exit;

        }
        echo json_encode([
            'status' => 'failed',
            'msg' => 'No data updated'
        ]);
        exit;
    }

    public function classtimetable_report()
    {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/timetable');
        $this->session->set_userdata('subsub_menu', 'Reports/timetable/classtimetable_report');

        $period = $this->db->get_where('period', array('id' => 1))->row();
        $period_details = [];
        $period_previous_time = $period->period_start . ' AM';
        
        for ($i = 1; $i <= $period->num_period; $i++) {
        
            // Normal Period
            $start_time = $period_previous_time;
            $end_time = date(
                'h:i A',
                strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $start_time))
            );
        
            $period_details[] = [
                'id' => $i,
                'name' => 'Period ' . $i,
                'start_time' => $start_time,
                'end_time' => $end_time
            ];
        
            $period_previous_time = $end_time;
        
            // ✅ Add Lunch separately
            if ($i == $period->lunch_after) {
        
                $lunch_start = $period_previous_time;
                $lunch_end = date(
                    'h:i A',
                    strtotime('+ ' . $period->lunch_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $lunch_start))
                );
        
                $period_details[] = [
                    'id' => 99,
                    'name' => 'Lunch Break',
                    'start_time' => $lunch_start,
                    'end_time' => $lunch_end
                ];
        
                $period_previous_time = $lunch_end;
            }
        }
        

        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Schedule';

        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();

        $staff = $this->staff_model->getStaffbyrole(2);
        $data['staff'] = $staff;
        $data['subject'] = array();
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == true) {
            if (isset($_POST['search'])) {

                $class_id = $this->input->post('class_id');
                // print_r($class_id);die;
                $section_id = $this->input->post('section_id');
                $days = $this->customlib->getDaysname();
                $days_record = array();


                $data['class_id'] = $class_id;
                $data['section_id'] = $section_id;
                $days = $this->customlib->getDaysname();

                $timetable = [];


                //   ALL CLASSES

                if ($class_id === 'all') {

                    $classes = $this->class_model->get('', 'yes');

                    foreach ($classes as $class) {

                        $sections = $this->section_model
                            ->getClassBySection_report($class['id']);

                        foreach ($sections as $section) {

                            foreach ($days as $day_key => $day) {

                                $timetable[$class['id']]
                                [$section['section_id']]
                                [$day_key] =
                                    $this->subjecttimetable_model
                                        ->getSubjectByClassandSectionDay(
                                            $class['id'],
                                            $section['section_id'],
                                            $day_key
                                        );
                            }
                        }
                    }



                } elseif ($section_id === 'all') {

                    $sections = $this->section_model
                        ->getClassBySection_report($class_id);

                    foreach ($sections as $section) {

                        foreach ($days as $day_key => $day) {

                            $timetable[$class_id]
                            [$section['section_id']]
                            [$day_key] =
                                $this->subjecttimetable_model
                                    ->getSubjectByClassandSectionDay(
                                        $class_id,
                                        $section['section_id'],
                                        $day_key
                                    );
                        }
                    }

                    //  SINGLE CLASS + SINGLE SECTION

                } else {

                    foreach ($days as $day_key => $day) {

                        $timetable[$class_id]
                        [$section_id]
                        [$day_key] =
                            $this->subjecttimetable_model
                                ->getSubjectByClassandSectionDay(
                                    $class_id,
                                    $section_id,
                                    $day_key
                                );
                    }
                }

                $data['timetable'] = $timetable;
                // echo "<pre>";
            // print_r($data['timetable']);die;

                // echo "<pre>";
                // print_r($days_record);die;
                // $data['timetable'] = $days_record;
                $data['period_details'] = $period_details;
                $data['lunch_after'] = $period->lunch_after + 1;
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('reports/classtimetable_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function classtimetable_pdf()
    {

        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
        $timetable = json_decode($this->input->post('timetable'), true);
        $period_details = json_decode($this->input->post('period_details'), true);
        $days = json_decode($this->input->post('days'), true);

        if (empty($timetable) || empty($period_details) || empty($days)) {
            show_error('No timetable data received');
        }
        // Load mPDF
        require_once FCPATH . 'vendor/autoload.php';
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'tempDir' => FCPATH . 'tmp',   // ✅ FIX
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 10,
            'margin_right' => 10
        ]);
        // Session + logo
        $session_id = $this->setting_model->getCurrentSession();
        $session = $this->db->query("SELECT session FROM sessions WHERE id=$session_id")->row();
        $logoPath = base_url('uploads/excel_images/gnps-header.jpg');


        $html = '
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12.5px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .table-wrapper {
            page-break-inside: avoid;
            break-inside: avoid;
            margin-bottom: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        th, td {
            border: 1px solid #000;
            padding: 9px;
            text-align: center;
            vertical-align: middle;
            line-height: 1.35;
            min-height: 42px;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .table-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .text-green {
            color: #006400;
            font-weight: bold;
        }

        .not-scheduled {
            color: #666;
            font-weight: bold;
        }

        hr {
            margin: 5px 0;
        }
    </style>

    <div class="header">
        <img src="' . $logoPath . '" style="height:60px;"><br>
        <h2 style="margin:5px 0;">Substitute Teacher Report - ' . $session->session . '</h2>
    </div>
    ';

        $table_count = 0;


        foreach ($timetable as $class_id => $sections) {
            foreach ($sections as $section_id => $section_timetable) {

                // Get class & section name
                $class_name = '';
                $section_name = '';

                foreach ($section_timetable as $dayLessons) {
                    if (!empty($dayLessons)) {
                        $firstLesson = $dayLessons[0];
                        $class_name = $firstLesson['class_name'] ?? '';
                        $section_name = $firstLesson['section_name'] ?? '';
                        break;
                    }
                }

                $html .= '<div class="table-wrapper">';

                $html .= '<div class="table-title">
                        Timetable — Class: ' . $class_name . ' | Section: ' . $section_name . '
                      </div>';

                // Table header
                $html .= '<table>
                        <thead>
                        <tr>
                            <th style="width:90px;">Day</th>';

                foreach ($period_details as $period) {
                    $html .= '<th style="width:130px;">
                            ' . $period['name'] . '<br>
                            <small>' . $period['start_time'] . ' - ' . $period['end_time'] . '</small>
                          </th>';
                }

                $html .= '</tr>
                       </thead>
                       <tbody>';

                // Table body
                foreach ($days as $day) {
                    $html .= '<tr>';
                    $html .= '<td><b>' . $day . '</b></td>';

                    foreach ($period_details as $period) {
                        $html .= '<td>';
                        $found = false;

                        if (!empty($section_timetable[$day])) {
                            foreach ($section_timetable[$day] as $lesson) {
                                if ($lesson['period_id'] == $period['id']) {
                                    $found = true;
                                    $html .= '<div class="text-green">
                                            Subject: ' . $lesson['subject_name'] . '
                                            <br>Teacher: ' . (function_exists('get_staff_name')
                                        ? get_staff_name($lesson['staff_id'])
                                        : $lesson['staff_id']) . '
                                          </div><hr>';
                                }
                            }
                        }

                        if (!$found) {
                            $html .= '<div class="not-scheduled">Not<br>Scheduled</div>';
                        }

                        $html .= '</td>';
                    }

                    $html .= '</tr>';
                }

                $html .= '</tbody></table>';
                $html .= '</div>'; // table-wrapper

                $table_count++;


                if ($table_count % 2 == 0) {
                    $html .= '<div style="page-break-after: always;"></div>';
                }
            }
        }

        // Clean buffer
        if (ob_get_length()) {
            ob_end_clean();
        }
        // Output PDF
        $mpdf->WriteHTML($html);
        $mpdf->Output('class_timetable.pdf', 'D');
        exit;
    }

    public function teacherfree_report()
    {
        if (!$this->rbac->hasPrivilege('teacher_free_period', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/timetable');
        $this->session->set_userdata('subsub_menu', 'Reports/timetable/teacher_free_period');

        $period = $this->db->get_where('period', array('id' => 1))->row();
        $period_details = array();
        $period_previous_time = $period->period_start . ' AM';
        $period_lunch_after = $period->lunch_after;

        for ($i = 1; $i <= $period->num_period; $i++) {


            $start_time = $period_previous_time;
            $end_time = date(
                'h:i A',
                strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $start_time))
            );

            $period_details[] = array(
                'id' => $i,
                'name' => 'Period ' . $i,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'type' => 'period'
            );

            $period_previous_time = $end_time;


            if ($i == $period_lunch_after) {

                $lunch_start = $period_previous_time;
                $lunch_end = date(
                    'h:i A',
                    strtotime('+ ' . $period->lunch_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $lunch_start))
                );

                $period_details[] = array(
                    'id' => 99, // just the default value 
                    'name' => 'Lunch Break',
                    'start_time' => $lunch_start,
                    'end_time' => $lunch_end,
                    'type' => 'lunch'
                );

                $period_previous_time = $lunch_end;
            }
        }


        $data['period_details'] = $period_details;
        // echo "<pre>";
        // print_r($period_details);die;
        $data['lunch_after'] = $period->lunch_after + 1;



        $this->form_validation->set_rules('day', $this->lang->line('day'), 'required');

        if ($this->form_validation->run() == true && $this->input->post('search')) {

            $data['teachers'] = $this->staff_model->getEmployee('2');

            $day = $this->input->post('day');

            // $days = [];

            if ($day === 'all') {
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

                $teacher_free_all = [];
                $staff_id = "";
                foreach ($days as $day) {
                    $rows = $this->classteacher_model->getteacherfreeperiods($day);
                    foreach ($rows as $row) {
                        $row['day'] = $day; // attach day
                        // $row['staff_id'] = $staff_id;
                        $teacher_free_all[] = $row;
                    }
                }
                // echo "<pre>";
// print_r($teacher_free_all);die;
                $data['teacher_free_all'] = $teacher_free_all;
                $data['selected_days'] = $days;

            } else {

                $data['teacher_free'] = $this->classteacher_model->getteacherfreeperiods($day);

            }
            $busyMap = [];

            if (!empty($teacher_free_all)) {
                foreach ($teacher_free_all as $row) {
                    $staffId = (int) $row['staff_id'];
                    $dayName = trim($row['day']); // IMPORTANT
                    $periodId = (int) $row['period_id'];

                    $busyMap[$staffId][$dayName][$periodId] = true;
                }
            }
            // echo "<pre>";
// print_r($busyMap);die;
            $data['busyMap'] = $busyMap;

            //      echo "<pre>";
//  print_r($data['teachers']);die;
            // echo "<pre>";
            // print_r($data['teacher_free']);die;
        }

        $this->load->view('layout/header');
        $this->load->view('reports/teacherfreereport', $data);
        $this->load->view('layout/footer');
    }

    public function teacher_free_pdf()
    {
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

        // Decode posted data (associative arrays for simplicity)
        $teachers = json_decode($this->input->post('teachers'), true);
        $period_details = json_decode($this->input->post('period_details'), true);
        $teacher_free = json_decode($this->input->post('teacher_free'), true); // single-day free/busy
        $teacher_free_all = json_decode($this->input->post('teacher_free_all'), true); // multi-day
        $selected_days = json_decode($this->input->post('selected_days'), true);
        $busyMap = json_decode($this->input->post('busyMap'), true); // precomputed map for multi-day

        if (empty($teachers) || empty($period_details)) {
            show_error('No teacher timetable data received');
        }

        // Load mPDF
        require_once FCPATH . 'vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'tempDir' => FCPATH . 'tmp',   // ✅ FIX
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 10,
            'margin_right' => 10
        ]);

        $session_id = $this->setting_model->getCurrentSession();
        $session = $this->db->query("SELECT session FROM sessions WHERE id=$session_id")->row();

        $logoFile = FCPATH . 'uploads/excel_images/gnps-header.jpg';
        $logoData = base64_encode(file_get_contents($logoFile));
        $logoBase64 = 'data:image/' . $logoType . ';base64,' . $logoData;

        // Start HTML
        $html = '<style>
        body { font-family: "Times New Roman", serif; font-size: 11px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; vertical-align: middle; }
        th { background-color: #f2f2f2; }
        .table-success { background-color: #d4edda; }
        .table-danger { background-color: #f8d7da; }
        .table-warning { background-color: #fff3cd; }
    </style>
    
    <div class="header">
    <div class="logo-row">
        <div class="logo-cell" style="text-align:center;">
            <img src="' . $logoBase64 . '" style="height:60px;" />
        </div>
    </div>

    <h2 style="text-align:center; margin:5px 0 0;">
    Teacher Free Period Report - ' . $session->session . '
    </h2>
</div>';

        // Single-day FREE/BUSY table
        if (!empty($teacher_free)) {
         
            $html .= '<table><thead><tr><th>Teacher</th>';
            foreach ($period_details as $period) {
                $html .= '<th>' . $period['name'] . '</th>';
            }
            $html .= '</tr></thead><tbody>';

            foreach ($teachers as $teacher) {
                $html .= '<tr>';
                $html .= '<td>' . $teacher['name'] . ' ' . $teacher['surname'] . '</td>';

                foreach ($period_details as $period) {
                    $tdClass = 'table-success';
                    $is_busy = false;

                    if ($period['id'] == 'lunch_period') {
                        $tdClass = 'table-warning';
                    } else {
                        foreach ($teacher_free as $row) {
                            if ($row['staff_id'] == $teacher['id'] && $row['period_id'] == $period['id']) {
                                $is_busy = true;
                                break;
                            }
                        }
                        if ($is_busy)
                            $tdClass = 'table-danger';
                    }

                    $html .= '<td class="' . $tdClass . '">' . ($is_busy ? 'BUSY' : 'FREE') . '</td>';
                }

                $html .= '</tr>';
            }

            $html .= '</tbody></table><pagebreak />';
        }

        // Multi-day FREE/BUSY table
        if (!empty($teacher_free_all)) {
            $html .= '<h3>Teacher Availability (Multiple Days)</h3>';
            $html .= '<table><thead><tr><th>Teacher</th><th>Day</th>';
            foreach ($period_details as $period) {
                $html .= '<th>' . $period['name'] . '</th>';
            }
            $html .= '</tr></thead><tbody>';

            foreach ($teachers as $teacher) {
                // Teacher header row
                $html .= '<tr style="font-weight:bold; background-color:#e2e3e5;"><td colspan="' . (count($period_details) + 2) . '">' . $teacher['name'] . ' ' . $teacher['surname'] . '</td></tr>';

                foreach ($selected_days as $day) {
                    $html .= '<tr>';
                    $html .= '<td></td>'; // empty first column
                    $html .= '<td><b>' . $day . '</b></td>';

                    foreach ($period_details as $period) {
                        $is_busy = isset($busyMap[$teacher['id']][$day][$period['id']]);
                        $tdClass = $period['id'] == 'lunch_period' ? 'table-warning' : ($is_busy ? 'table-danger' : 'table-success');
                        $html .= '<td class="' . $tdClass . '">' . ($is_busy ? 'BUSY' : 'FREE') . '</td>';
                    }

                    $html .= '</tr>';
                }
            }

            $html .= '</tbody></table>';
        }

        // Output PDF
        if (ob_get_length())
            ob_end_clean();
        $mpdf->WriteHTML($html);
        $mpdf->Output('teacher_availability.pdf', 'D');
        exit;
    }

    public function teachertimetable_report()
    {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_view')) {
            access_denied();
        }
        // print_r('kajsd');die;
        // Menu setup
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/timetable');
        $this->session->set_userdata('subsub_menu', 'Reports/timetable/teachertimetable_report');

        // Role & staff list
        $my_role = $this->customlib->getStaffRole();
        $role = json_decode($my_role);
        $is_admin = false;

        // Admin can see all teachers
        $data['staff_list'] = $this->staff_model->getEmployee('2');
        $is_admin = true;

        // Days
        $days = $this->customlib->getDaysname();

        $data['timetable'] = [];

        // Validation
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('teacher', $this->lang->line('teacher'), 'trim|required');

        if ($this->form_validation->run()) {
            // print_r('kjdfh');die;

            $staff_id = $this->input->post('teacher');

            if (empty($staff_id) || strtolower($staff_id) === 'all') {
                $staff_id = 'all';
            }

            // Build timetable day-wise
            foreach ($days as $day_key => $day_value) {
                $data['timetable'][$day_value] =
                    $this->subjecttimetable_model->getByStaffandDay($staff_id, $day_key);
            }

            $period = $this->db->get_where('period', array('id' => 1))->row();
            $period_details = array();
            $period_previous_time = $period->period_start . ' AM';
            $period_lunch_after = $period->lunch_after;
    
            for ($i = 1; $i <= $period->num_period; $i++) {
    
    
                $start_time = $period_previous_time;
                $end_time = date(
                    'h:i A',
                    strtotime('+ ' . $period->period_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $start_time))
                );
    
                $period_details[] = array(
                    'id' => $i,
                    'name' => 'Period ' . $i,
                    'start_time' => $start_time,
                    'end_time' => $end_time,
                    'type' => 'period'
                );
    
                $period_previous_time = $end_time;
    
    
                if ($i == $period_lunch_after) {
    
                    $lunch_start = $period_previous_time;
                    $lunch_end = date(
                        'h:i A',
                        strtotime('+ ' . $period->lunch_duration . ' mins', strtotime(date('Y-m-d') . ' ' . $lunch_start))
                    );
    
                    $period_details[] = array(
                        'id' => 99, // just the default value 
                        'name' => 'Lunch Break',
                        'start_time' => $lunch_start,
                        'end_time' => $lunch_end,
                        'type' => 'lunch'
                    );
    
                    $period_previous_time = $lunch_end;
                }
            }

            $data['period_details'] = $period_details;

            // echo '<pre>'; print_r($data['timetable']); die;
        }

        // Load views
        $this->load->view('layout/header', $data);
        $this->load->view('reports/teachertimetable_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function teacher_timetable_pdf()
    {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);


        $timetable = json_decode($this->input->post('timetable'), true); // decode as array
        $period_details = json_decode($this->input->post('period_details'), true);
        $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        if (empty($timetable) || empty($period_details)) {
            show_error('No timetable data received');
        }

        // Organize by teacher → day → period
        $teacherTimetables = [];
        foreach ($timetable as $day => $rows) {
            if (empty($rows))
                continue;
            foreach ($rows as $row) {
                $staff_id = $row['staff_id'] ?? $row->staff_id;
                $period_id = $row['period_id'] ?? $row->period_id;
                $teacherTimetables[$staff_id][$day][$period_id][] = $row;
            }
        }

        // require_once APPPATH . 'third_party/mpdf/mpdf.php';

        // if (class_exists('Mpdf\Mpdf')) {
        //     echo "Modern mPDF detected";
        // } else {
        //     echo "Legacy mPDF detected";
        // }
        // exit;
        require_once FCPATH . 'vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'tempDir' => FCPATH . 'tmp',   // ✅ FIX
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 10,
            'margin_right' => 10
        ]);
        // Session + logo
        $session_id = $this->setting_model->getCurrentSession();
        $session = $this->db->query("SELECT session FROM sessions WHERE id=$session_id")->row();
        $logoPath = base_url('uploads/excel_images/gnps-header.jpg');

        $html = '
        <style>
            body { font-family: "Times New Roman", serif; font-size: 12.5px; }
            .header { text-align: center; margin-bottom: 10px; }
            .table-wrapper { page-break-inside: avoid; break-inside: avoid; margin-bottom: 22px; }
            table { width: 100%; border-collapse: collapse; page-break-inside: avoid; break-inside: avoid; }
            th, td { border: 1px solid #000; padding: 9px; text-align: center; vertical-align: middle; line-height: 1.35; min-height: 42px; }
            th { background-color: #f2f2f2; font-weight: bold; }
            .table-title { text-align: center; font-size: 14px; font-weight: bold; margin-bottom: 10px; }
            .text-green { color: #006400; font-weight: bold; }
            .not-scheduled { color: #666; font-weight: bold; }
            hr { margin: 5px 0; }
        </style>

        <div class="header">
            <img src="' . $logoPath . '" style="height:60px;"><br>
            <h2 style="margin:5px 0;">Teacher Timetable - ' . $session->session . '</h2>
        </div>
        ';

        $table_count = 0;

        foreach ($teacherTimetables as $staff_id => $teacherTable) {
            // Get teacher name
            $firstRow = null;
            foreach ($teacherTable as $dayData) {
                if (!empty($dayData)) {
                    $firstPeriod = array_key_first($dayData);
                    $firstRow = $dayData[$firstPeriod][0];
                    break;
                }
            }
            $teacher_name = $firstRow['name'] . ' ' . $firstRow['surname'];

            $html .= '<div class="table-wrapper">';
            $html .= '<div class="table-title">Teacher: ' . $teacher_name . '</div>';

            // Table header
            $html .= '<table>
                    <thead>
                        <tr>
                            <th style="width:90px;">Day</th>';

            foreach ($period_details as $period) {
                $html .= '<th style="width:130px;">
                        ' . $period['name'] . '<br>
                        <small>' . $period['start_time'] . ' - ' . $period['end_time'] . '</small>
                      </th>';
            }

            $html .= '</tr></thead><tbody>';

            // Table body
            foreach ($allDays as $day) {
                $html .= '<tr>';
                $html .= '<td><b>' . $day . '</b></td>';

                foreach ($period_details as $period) {
                    $html .= '<td>';
                    $found = false;
                    $pid = $period['id'];

                    if (!empty($teacherTable[$day][$pid])) {
                        foreach ($teacherTable[$day][$pid] as $lesson) {
                            $found = true;
                            $subject = $lesson['subject_name'] ?? $lesson->subject_name;
                            $class = $lesson['class'] ?? $lesson->class;
                            $section = $lesson['section'] ?? $lesson->section;
                            $room = $lesson['room_no'] ?? $lesson->room_no;

                            $html .= '<div class="text-green">
                                    Subject: ' . $subject . '<br>
                                    Class: ' . $class . ' (' . $section . ')<br>
                                    Room: ' . $room . '
                                  </div><hr>';
                        }
                    }

                    if (!$found) {
                        $html .= '<div class="not-scheduled">Not<br>Scheduled</div>';
                    }

                    $html .= '</td>';
                }

                $html .= '</tr>';
            }

            $html .= '</tbody></table></div>'; // table-wrapper
            $table_count++;

            // Page break after 2 teachers
            if ($table_count % 2 == 0) {
                $html .= '<div style="page-break-after: always;"></div>';
            }
        }

        if (ob_get_length()) {
            ob_end_clean();
        }

        $mpdf->WriteHTML($html);
        $mpdf->Output('teacher_timetable.pdf', 'D');
        exit;
    }

    public function substitution_report()
    {
        if (!$this->rbac->hasPrivilege('teacher_free_period', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/timetable');
        $this->session->set_userdata('subsub_menu', 'Reports/timetable/substitution_report');



        $this->form_validation->set_rules('date', $this->lang->line('date'), 'required');

        if ($this->form_validation->run() == true && $this->input->post('search')) {

            $date = $this->input->post('date');
            // print_r($date);die;
            $data['date'] = $date;


            $data['sub_report'] = $this->classteacher_model->substitute_report($date);
            // echo "<pre>";
            // print_r($data['teacher_free']);die;
        }

        $this->load->view('layout/header');
        $this->load->view('reports/substitute_report', $data);
        $this->load->view('layout/footer');
    }

    public function subteacher_pdf()
    {
        ini_set('display_errors', 0);
        error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

        ob_start();

        $sub_teacher = json_decode(
            html_entity_decode($this->input->post('sub_teacher')),
            true
        );

        if (empty($sub_teacher)) {
            show_error('No data received');
        }

        require_once FCPATH . 'vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'tempDir' => FCPATH . 'tmp',   // ✅ FIX
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 10,
            'margin_right' => 10
        ]);
        $mpdf->shrink_tables_to_fit = 1;

        $session_id = $this->setting_model->getCurrentSession();
        $session = $this->db
            ->query("SELECT session FROM sessions WHERE id=$session_id")
            ->row();

        // Correct image path
        $logoFile = FCPATH . 'uploads/excel_images/gnps-header.jpg';
        $logoData = base64_encode(file_get_contents($logoFile));
        $logoBase64 = 'data:image/' . $logoType . ';base64,' . $logoData;

        $day = date('l', strtotime($sub_teacher[0]['sub_created_at']));
        $date = date('d-m-Y', strtotime($sub_teacher[0]['sub_created_at']));


        $html .= '
<style>
table { border-collapse: collapse; width:100%; }
th, td { border:1px solid #000; padding:6px; text-align:center; }
th { background:#f2f2f2; }

.header {
    width: 100%;
    margin-bottom: 15px;
}
.logo-row {
    display: table;
    width: 100%;
}
.logo-cell {
    display: table-cell;
    text-align: center;
    vertical-align: middle;
}
.date-cell {
    display: table-cell;
    text-align: left;
    vertical-align: middle;
    font-size: 12px;
    width: 30%;
    margin-left:600px;
}
</style>

<div class="header">
<div class="logo-row">
    <div class="logo-cell">
        <img src="' . $logoBase64 . '" style="height:60px;" />
    </div>
    <div class="date-cell">
        <strong>Day:</strong> ' . $day . '<br>
        <strong>Date:</strong> ' . $date . '
    </div>
</div>

<h2 style="text-align:center; margin:5px 0 0;">
    Substitute Teacher Report - ' . $session->session . '
</h2>
</div>
';


        $html .= '<table>
    <thead>
        <tr>
            <th style="width:13.28%;">Period</th>
            <th style="width:13.28%;">Class</th>
            <th style="width:13.28%;">Section</th>
            <th style="width:16.28%;">Absent Teacher</th>
            <th style="width:16.28%;">Substitute Teacher</th>
            <th style="width:14.28%;">Work Assign</th>
            <th style="width:14.28%;">Teacher Signature</th>
            
        </tr>
    </thead>
    <tbody>';

        $i = 1;
        foreach ($sub_teacher as $teacher) {
            $html .= '<tr>
        <td>Period ' . $teacher['period_id'] . '</td>
        <td>' . $teacher['class_id'] . '</td>
        <td>' . $teacher['section_id'] . '</td>
        <td>' . htmlspecialchars($teacher['pre_name'] . ' ' . $teacher['pre_surname']) . '</td>
        <td>' . htmlspecialchars($teacher['sub_name'] . ' ' . $teacher['sub_surname']) . '</td>
        <td></td>
        <td></td>


    </tr>';
        }

        $html .= '</tbody></table>';
        $html .= '
<br><br>

<div style="width:100%; text-align:right; margin-top:40px;">
<strong>Principal Signature</strong><br><br><br>

</div>
';


        $mpdf->WriteHTML($html);

        ob_end_clean();
        $mpdf->Output('teacher_busy.pdf', 'D');
        exit;
    }

    public function classteacher_report()
    {
        if (!$this->rbac->hasPrivilege('class_teacher_list', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/timetable');
        $this->session->set_userdata('subsub_menu', 'Reports/timetable/classteacher_report');




        $data['class_teacher'] = $this->classteacher_model->classteacher_report();
        //    echo "<pre>";
// print_r($data['class_teacher']);die;
        $this->load->view('layout/header');
        $this->load->view('reports/classteacherlist_report', $data);
        $this->load->view('layout/footer');

    }

    public function classteacher_pdf()
    {
        ini_set('display_errors', 0);
        error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

        ob_start();

        $class_teacher = json_decode(
            html_entity_decode($this->input->post('class_teacher')),
            true
        );

        if (empty($class_teacher)) {
            show_error('No data received');
        }

        require_once FCPATH . 'vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'tempDir' => FCPATH . 'tmp',   // ✅ FIX
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 10,
            'margin_right' => 10
        ]);
        $mpdf->shrink_tables_to_fit = 1;

        $session_id = $this->setting_model->getCurrentSession();
        $session = $this->db
            ->query("SELECT session FROM sessions WHERE id=$session_id")
            ->row();

        //  Correct image path
        $logoFile = FCPATH . 'uploads/excel_images/gnps-header.jpg';
        $logoData = base64_encode(file_get_contents($logoFile));
        $logoBase64 = 'data:image/' . $logoType . ';base64,' . $logoData;

        $html = '
    <style>
        table { border-collapse: collapse; width:100%; }
        th, td { border:1px solid #000; padding:6px; text-align:center; }
        th { background:#f2f2f2; }
    </style>';

        $html .= '<div style="text-align:center; margin-bottom:10px;">
                <img src="' . $logoBase64 . '" style="height:60px;" />
                <h2>Class Teacher Report - ' . $session->session . '</h2>
              </div>';

        $html .= '<table>
        <thead>
            <tr>
                <th>Si.No</th>
                <th>Class</th>
                <th>Section</th>
                <th>Class Teacher</th>
            </tr>
        </thead>
        <tbody>';

        $i = 1;
        foreach ($class_teacher as $teacher) {
            $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . $teacher['class_id'] . '</td>
            <td>' . $teacher['section_id'] . '</td>
            <td>' . htmlspecialchars($teacher['name'] . ' ' . $teacher['surname']) . '</td>
        </tr>';
        }

        $html .= '</tbody></table>';

        $mpdf->WriteHTML($html);

        ob_end_clean();
        $mpdf->Output('teacher_busy.pdf', 'D');
        exit;
    }


    public function teacher_busy_period()
    {
        if (!$this->rbac->hasPrivilege('teacher_busy_period', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/timetable');
        $this->session->set_userdata('subsub_menu', 'Reports/timetable/teacher_busy_period');


        $period = $this->db->get_where('period', ['id' => 1])->row();

        $period_details = [];
        $period_previous_time = $period->period_start . ' AM';

        for ($i = 1; $i <= $period->num_period; $i++) {

            if ($i != ($period->lunch_after + 1)) {
                $start = $period_previous_time;
                $end = date(
                    'h:i A',
                    strtotime("+{$period->period_duration} mins", strtotime($start))
                );
            } else {
                $start = date(
                    'h:i A',
                    strtotime("+{$period->lunch_duration} mins", strtotime($period_previous_time))
                );
                $end = date(
                    'h:i A',
                    strtotime("+" . ($period->period_duration + $period->lunch_duration) . " mins", strtotime($period_previous_time))
                );
            }

            $period_details[$i] = [
                'id' => $i,
                'name' => 'Period ' . $i,
                'start_time' => $start,
                'end_time' => $end
            ];

            $period_previous_time = $end;
        }

        $data['period_details'] = $period_details;
        $data['lunch_after'] = $period->lunch_after + 1;


        $teachers = $this->staff_model->getEmployee('2'); // teaching staff
        $data['teachers'] = $teachers;

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];


        $teacher_busy = [];

        foreach ($teachers as $teacher) {
            foreach ($days as $day) {

                $busy_periods = $this->classteacher_model
                    ->getTeacherBusyPeriods($teacher['id'], $day);

                $teacher_busy[$teacher['id']][$day] = $busy_periods;
            }
        }

        $data['teacher_busy'] = $teacher_busy;
        // echo "<pre>";
// print_r($data['teacher_busy'] );die;
        $teacher_busy_count = [];

        foreach ($teacher_busy as $teacher_id => $days) {
            foreach ($days as $day => $busy_periods) {
                $teacher_busy_count[$teacher_id][$day] = count($busy_periods);
            }
        }

        $data['teacher_busy_count'] = $teacher_busy_count;
        // echo "<pre>";
    // print_r($data['teacher_busy_count']);die;


        $this->load->view('layout/header');
        $this->load->view('reports/teacher_busy_report', $data);
        $this->load->view('layout/footer');
    }
    public function teacher_busy_pdf()
    {
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING & ~E_NOTICE);

        ob_start();

        $teacher_busy_count = json_decode(
            html_entity_decode($this->input->post('teacher_busy_count')),
            true
        );
        //     echo "<pre>";
// print_r($teacher_busy_count);die;
        $teachers = json_decode(
            html_entity_decode($this->input->post('teachers')),
            true
        );

        if (empty($teacher_busy_count) || empty($teachers)) {
            show_error('No data received');
        }

        require_once FCPATH . 'vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'tempDir' => FCPATH . 'tmp',   // ✅ FIX
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 10,
            'margin_right' => 10
        ]);
        $session_id = $this->setting_model->getCurrentSession();
        $session = $this->db->query("SELECT session FROM sessions WHERE id=$session_id")->row();
        $logoPath = base_url('uploads/excel_images/gnps-header.jpg');
        $html = '
    <style>
        table { border-collapse: collapse; width:100%; }
        th, td { border:1px solid #000; padding:6px; text-align:center; }
        th { background:#f2f2f2; }
        
    </style>';

        $html .= '<div style="text-align:center; margin-bottom:10px;">';
        $html .= '<img src="' . $logoPath . '" style="height:60px; margin-bottom:5px;" alt="Logo" />';
        $html .= '<h2>Teacher Busy Period Report - ' . $session->session . ' </h2>';
        $html .= '</div>';

        $html .= ' <table class="table table-bordered " id="example">
                                    <thead>
                                        <tr>
                                            <th style="width:190px;">Teacher</th>
                                            <th style="width:100px;">Monday</th>
                                            <th style="width:100px;">Tuesday</th>
                                            <th style="width:100px;">Wednesday</th>
                                            <th style="width:100px;">Thursday</th>
                                            <th style="width:100px;">Friday</th>
                                            <th style="width:100px;">Saturday</th>
                                            <th style="width:100px;">Total</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>';

        foreach ($teachers as $teacher) {

            $id = $teacher['id'];

            $total =
                ($teacher_busy_count[$id]['Monday'] ?? 0) +
                ($teacher_busy_count[$id]['Tuesday'] ?? 0) +
                ($teacher_busy_count[$id]['Wednesday'] ?? 0) +
                ($teacher_busy_count[$id]['Thursday'] ?? 0) +
                ($teacher_busy_count[$id]['Friday'] ?? 0) +
                ($teacher_busy_count[$id]['Saturday'] ?? 0);

            $html .= '<tr>
            <td>' . htmlspecialchars($teacher['name'] . ' ' . $teacher['surname']) . '</td>
            <td >' . ($teacher_busy_count[$id]['Monday'] ?? 0) . '</td>
            <td >' . ($teacher_busy_count[$id]['Tuesday'] ?? 0) . '</td>
            <td >' . ($teacher_busy_count[$id]['Wednesday'] ?? 0) . '</td>
            <td >' . ($teacher_busy_count[$id]['Thursday'] ?? 0) . '</td>
            <td >' . ($teacher_busy_count[$id]['Friday'] ?? 0) . '</td>
            <td >' . ($teacher_busy_count[$id]['Saturday'] ?? 0) . '</td>
            <td >' . ($total ?? 0) . '</td>
            
        </tr>';
        }

        $html .= ' </tbody></table>';

        $mpdf->WriteHTML($html);

        ob_end_clean(); //  THIS IS CRITICAL

        $mpdf->Output('teacher_busy.pdf', 'D');
        exit;
    }

}
