<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Gmeet extends Admin_Controller
{

    public $gmeet_version = "";

    public function __construct()
    {
        parent::__construct();
        $this->load->library('gmeet_mail_sms');
        $this->load->model(array('gmeet_model', 'gmeethistory_model'));
        $this->gmeet_version = $this->load->config('gmeet-config');
    }

    public function timetable()
    {

        $this->session->set_userdata('top_menu', 'gmeet');
        $this->session->set_userdata('sub_menu', 'gmeet/live_class');
        $data                    = array();
        $role                    = json_decode($this->customlib->getStaffRole());
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['role']            = $role;
        $staff_id                = $this->customlib->getStaffID();
        $data['logged_staff_id'] = $staff_id;

        if ($role->id == 2) {
            $stafflist         = $this->staff_model->getEmployee(2);
            $data['stafflist'] = $stafflist;
            $data['timetable'] = array();
            $days              = $this->customlib->getDaysname();
            $data['gmeets']    = $this->gmeet_model->getByStaff($this->customlib->getStaffID());
            $userdata          = $this->customlib->getUserData();
            $role_id           = $userdata["role_id"];
            $condition         = "";
            foreach ($days as $day_key => $day_value) {
                $timetableid = "";
                $concate     = "no";
                if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
                    $myclasssubjects = $this->subjecttimetable_model->getByStaffClassTeacherandDay($this->customlib->getStaffID(), $day_key);

                    if (!empty($myclasssubjects[0]->timetable_id)) {
                        $timetableid = $myclasssubjects[0]->timetable_id;
                        $concate     = "yes";
                    }
                }

                $mysubjects = $this->subjecttimetable_model->getByTeacherSubjectandDay($this->customlib->getStaffID(), $day_key);
                if (!empty($mysubjects[0]->timetable_id)) {
                    if ($concate == 'yes') {
                        $timetableid = $timetableid . "," . $mysubjects[0]->timetable_id;
                    } else {
                        $timetableid = $mysubjects[0]->timetable_id;
                    }
                }

                if ($timetableid == '') {
                    $condition = " and subject_timetable.id in(0) ";
                } else {
                    $condition = " and subject_timetable.id in(" . $timetableid . ") ";
                }
                $data['timetable'][$day_value] = $this->subjecttimetable_model->getSyllabussubject($staff_id, $day_key, $condition);
            }
        } else {

            $data['gmeets'] = $this->gmeet_model->getByStaff();
        }

        $this->load->view('layout/header');
        if ($role->id == 2) {
            $this->load->view('admin/gmeet/timetable', $data);
        } else {
            $roles         = $this->role_model->get();
            $data['roles'] = $roles;
            $this->load->view('admin/gmeet/stafftimetable', $data);
        }
        $this->load->view('layout/footer');
    }

    public function add()
    {
        $response = array();
        $this->form_validation->set_rules('title', $this->lang->line('class_title'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('class_date'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('url', $this->lang->line('url'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_id[]', $this->lang->line('section'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('duration', $this->lang->line('class_duration_minutes'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'title'      => form_error('title'),
                'date'       => form_error('date'),
                'url'        => form_error('url'),
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id[]'),
                'duration'   => form_error('duration'),
            );
            $response = array('status' => 0, 'error' => $data);
        } else {
            //=======
            $insert_array = array(
                'staff_id'    => $this->customlib->getStaffID(),
                'title'       => $this->input->post('title'),
                'date'        => date('Y-m-d H:i:s', $this->customlib->dateTimeformat($this->input->post('date'))),
                'url'         => $this->input->post('url'),
                'duration'    => $this->input->post('duration'),
                'created_id'  => $this->customlib->getStaffID(),
                'description' => $this->input->post('description'),
            );
            $response = $this->gmeet_model->add($insert_array, $this->input->post('section_id[]'));
            if ($response) {

                //==============
                $sender_details = array('class_section_id' => $this->input->post('section_id[]'), 'title' => $this->input->post('title'), 'date' => $this->input->post('date'), 'duration' => $this->input->post('duration'));
                $this->gmeet_mail_sms->mailsms('gmeet_online_classes', $sender_details);
                //================
                $response = array('status' => 1, 'message' => $this->lang->line('success_message'));
            } else {
                $response = array('status' => 0, 'error' => array('Something went wrong.'));
            }
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }

    public function delete($id)
    {
        $this->session->set_flashdata('msg', '<div class="alert alert-error text-left">' . $this->lang->line('delete_message') . '</div>');
        $this->gmeet_model->remove($id);
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }

    public function addByOther()
    {
        $response = array();
        $this->form_validation->set_rules('title', $this->lang->line('class_title'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('class_date'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_id[]', $this->lang->line('section'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('staff_id', $this->lang->line('staff'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('role_id', $this->lang->line('role'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('duration', $this->lang->line('class_duration_minutes'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('url', 'URL', 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'title'      => form_error('title'),
                'date'       => form_error('date'),
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id[]'),
                'staff_id'   => form_error('staff_id'),
                'role_id'    => form_error('role_id'),
                'duration'   => form_error('duration'),
                'url'        => form_error('url'),
            );
            $response = array('status' => 0, 'error' => $data);
        } else {
            $insert_array = array(
                'staff_id'    => $this->input->post('staff_id'),
                'title'       => $this->input->post('title'),
                'date'        => date('Y-m-d H:i:s', $this->customlib->dateTimeformat($this->input->post('date'))),
                'duration'    => $this->input->post('duration'),
                'url'         => $this->input->post('url'),
                'created_id'  => $this->customlib->getStaffID(),
                'description' => $this->input->post('description'),
                'timezone'    => $this->customlib->getTimeZone(),
            );

            $response = $this->gmeet_model->add($insert_array, $this->input->post('section_id[]'));

            if ($response) {
                //==============
                $sender_details = array('class_section_id' => $this->input->post('section_id[]'), 'title' => $this->input->post('title'), 'date' => $this->input->post('date'), 'duration' => $this->input->post('duration'));
                $this->gmeet_mail_sms->mailsms('gmeet_online_classes', $sender_details);
                //================
                $response = array('status' => 1, 'message' => $this->lang->line('success_message'));
            } else {
                $response = array('status' => 0, 'error' => array('Something went wrong.'));
            }
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }

    public function addByClassTeacher()
    {

        $response = array();
        $this->form_validation->set_rules('title', $this->lang->line('class_title'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('class_date'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_id[]', $this->lang->line('section'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('staff_id', $this->lang->line('staff'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('duration', $this->lang->line('class_duration_minutes'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('url', $this->lang->line('gmeet') . " " . $this->lang->line('url'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'title'      => form_error('title'),
                'date'       => form_error('date'),
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id[]'),
                'staff_id'   => form_error('staff_id'),
                'duration'   => form_error('duration'),
                'url'        => form_error('url'),
            );
            $response = array('status' => 0, 'error' => $data);
        } else {
            $insert_array = array(
                'staff_id'    => $this->input->post('staff_id'),
                'title'       => $this->input->post('title'),
                'date'        => date('Y-m-d H:i:s', $this->customlib->dateTimeformat($this->input->post('date'))),
                'duration'    => $this->input->post('duration'),
                'url'         => $this->input->post('url'),
                'created_id'  => $this->customlib->getStaffID(),
                'description' => $this->input->post('description'),
                'timezone'    => $this->customlib->getTimeZone(),
            );

            $response = $this->gmeet_model->add($insert_array, $this->input->post('section_id[]'));

            if ($response) {
                //==============
                $sender_details = array('class_section_id' => $this->input->post('section_id[]'), 'title' => $this->input->post('title'), 'date' => $this->input->post('date'), 'duration' => $this->input->post('duration'));
                $this->gmeet_mail_sms->mailsms('gmeet_online_classes', $sender_details);

                //================
                $response = array('status' => 1, 'message' => $this->lang->line('success_message'));
            } else {
                $response = array('status' => 0, 'error' => array('Something went wrong.'));
            }
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }

    public function meeting()
    {
        $this->session->set_userdata('top_menu', 'gmeet');
        $this->session->set_userdata('sub_menu', 'gmeet/live_meeting');
        $data                    = array();
        $role                    = json_decode($this->customlib->getStaffRole());
        $data['role']            = $role;
        $data['logged_staff_id'] = $this->customlib->getStaffID();
        if ($role->id == 7) {
            $data['meetings'] = $this->gmeet_model->getStaffMeeting();
        } else {
            $data['meetings'] = $this->gmeet_model->getStaffMeeting($data['logged_staff_id']);
        }
        $data['staffList'] = $this->staff_model->get();
        $this->load->view('layout/header');
        $this->load->view('admin/gmeet/meeting', $data);
        $this->load->view('layout/footer');
    }

    public function addMeeting()
    {
        $response = array();
        $this->form_validation->set_rules('title', $this->lang->line('meeting') . ' ' . $this->lang->line('title'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('meeting') . ' ' . $this->lang->line('date'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('duration', $this->lang->line('meeting_duration_minutes'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('url', $this->lang->line('url'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('staff[]', $this->lang->line('staff'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'title'    => form_error('title'),
                'date'     => form_error('date'),
                'staff[]'  => form_error('staff[]'),
                'url'      => form_error('url'),
                'duration' => form_error('duration'),
            );
            $response = array('status' => 0, 'error' => $data);
        } else {
            //=======
            $insert_array = array(
                'title'       => $this->input->post('title'),
                'date'        => date('Y-m-d H:i:s', $this->customlib->dateTimeformat($this->input->post('date'))),
                'duration'    => $this->input->post('duration'),
                'created_id'  => $this->customlib->getStaffID(),
                'description' => $this->input->post('description'),
                'url'         => $this->input->post('url'),
                'purpose'     => 'meeting',
                'timezone'    => $this->customlib->getTimeZone(),
            );

            $staff    = $this->input->post('staff[]');
            $response = $this->gmeet_model->addmeeting($insert_array, $staff);
            if ($response) {
                $staff_mail_sms_list = $this->gmeet_model->getAllStaffByArray($staff);
                if (!empty($staff_mail_sms_list)) {
                    $sender_details = array();
                    foreach ($staff_mail_sms_list as $staff_mail_sms_list_key => $staff_mail_sms_list_value) {
                        $sender_details[] = array(
                            'title'       => $this->input->post('title'),
                            'date'        => $this->input->post('date'),
                            'duration'    => $this->input->post('duration'),
                            'employee_id' => $staff_mail_sms_list_value->employee_id,
                            'department'  => $staff_mail_sms_list_value->department,
                            'designation' => $staff_mail_sms_list_value->designation,
                            'name'        => ($staff_mail_sms_list_value->surname == "") ? $staff_mail_sms_list_value->name : $staff_mail_sms_list_value->name . " " . $staff_mail_sms_list_value->surname,
                            'contact_no'  => $staff_mail_sms_list_value->contact_no,
                            'email'       => $staff_mail_sms_list_value->email,
                        );
                    }

                    $this->gmeet_mail_sms->mailsms('gmeet_online_meeting', $sender_details);
                }
                $response = array('status' => 1, 'message' => $this->lang->line('success_message'));
            } else {
                $response = array('status' => 0, 'error' => array('Something went wrong.'));
            }
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }

    public function getcredential()
    {
        $response                    = array();
        $staff                       = $this->staff_model->get($this->customlib->getStaffID());
        $response['zoom_api_key']    = $staff['zoom_api_key'];
        $response['zoom_api_secret'] = $staff['zoom_api_secret'];

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }

    public function chgstatus()
    {
        $response = array();

        $this->form_validation->set_rules('gmeet_id', $this->lang->line('id'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('chg_status', $this->lang->line('status'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'gmeet_id'   => form_error('gmeet_id'),
                'chg_status' => form_error('chg_status'),
            );
            $response = array('status' => 0, 'error' => $data);
        } else {
            $insert_array = array(
                'status' => $this->input->post('chg_status'),
            );
            $insert_id = $this->gmeet_model->update($this->input->post('gmeet_id'), $insert_array);
            $response  = array('status' => 1, 'message' => $this->lang->line('update_message'));
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }

    public function meeting_report()
    {
        $this->session->set_userdata('top_menu', 'gmeet');
        $this->session->set_userdata('sub_menu', 'gmeet/meeting_report');
        $data                    = array();
        $staff_id                = $this->customlib->getStaffID();
        $data['logged_staff_id'] = $staff_id;
        $data['meetingList']     = $this->gmeethistory_model->getmeeting();
        $this->load->view('layout/header');
        $this->load->view('admin/gmeet/meeting_report', $data);
        $this->load->view('layout/footer');
    }

    public function class_report()
    {
        $this->session->set_userdata('top_menu', 'gmeet');
        $this->session->set_userdata('sub_menu', 'gmeet/class_report');
        $data['title']           = 'Class Report';
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $staff_id                = $this->customlib->getStaffID();
        $data['logged_staff_id'] = $staff_id;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

        } else {
            $class_id              = $this->input->post('class_id');
            $section_id            = $this->input->post('section_id');
            $data['class_id']      = $class_id;
            $data['section_id']    = $section_id;
            $data['liveclassList'] = $this->gmeethistory_model->getclass($class_id, $section_id);
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/gmeet/class_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function add_history()
    {
        $this->form_validation->set_rules('id', $this->lang->line('id'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'id' => form_error('id'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $staff_id    = $this->customlib->getStaffID();
            $data_insert = array(
                'gmeet_id' => $this->input->post('id'),
                'staff_id' => $staff_id,
            );

            $this->gmeethistory_model->updatehistory($data_insert, 'staff');
            $array = array('status' => 1, 'error' => '');
            echo json_encode($array);
        }
    }

    public function getViewerList()
    {
        $recordid     = $this->input->post('recordid');
        $type         = $this->input->post('type');
        $data['type'] = 'staff';
        if (isset($type)) {
            $data['type']         = $type;
            $class_id             = $this->input->post('class_id');
            $section_id           = $this->input->post('section_id');
            $data['viewerDetail'] = $this->gmeethistory_model->getLiveStudent($recordid,$class_id,$section_id);
        } else {
            $data['viewerDetail'] = $this->gmeethistory_model->getMeetingStaff($recordid);
        }

        $data['page'] = $this->load->view('admin/gmeet/_partialviewerlist', $data, true);
        echo json_encode($data);
    }

    public function getMeetingStaff()
    {
        $id                   = $this->input->post('id');
        $data['viewerDetail'] = $this->gmeet_model->getMeetingStaff($id);
        $data['page']         = $this->load->view('admin/gmeet/_partialmeetingstaff', $data, true);
        echo json_encode($data);
    }

}
