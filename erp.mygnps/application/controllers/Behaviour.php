<?php

class Behaviour extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->config->load('app-config');
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('encoding_lib');
        $this->load->model("classteacher_model");
        $this->load->model("librarymanagement_model");
        $this->load->model("studentfeemaster_model");
        $this->load->model("enquiry_model");
        $this->load->model(array("timeline_model", "student_edit_field_model", "geo_model"));
        $this->blood_group = $this->config->item('bloodgroup');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->role;
       
    }


    public function assign_incidents()
    {

        // print("hiiii");die;
        //echo "<pre>"; print_r($this->session); echo "<pre>";die;
        if (!$this->rbac->hasPrivilege('assign_incidents', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Behaviour Records');
        $this->session->set_userdata('sub_menu', 'assign_incidents');
        $data['title'] = 'Student Assign Incidents';

        $class = $this->class_model->get();
        $data['classlist'] = $class;
        // $data['incidents'] = $this->db->query("SELECT * FROM incidents WHERE status=1")->result();
        // echo "<pre>";
        // print_r( $data['incidents']);die;
        // print_r($class);exit;
        // $data['sch_setting'] = $this->sch_setting_detail;
        // $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $userdata = $this->customlib->getUserData();
        $carray = array();

        // if (!empty($data["classlist"])) {
        //     foreach ($data["classlist"] as $ckey => $cvalue) {

        //         $carray[] = $cvalue["id"];
        //     }
        // }

        $class_id = $this->input->post("class_id");
        $section_id = $this->input->post("section_id");

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {


            $data["resultlist"] = "";
        } else {
            $resultlist = $this->student_model->searchForAssignIncidents($class_id, $section_id);
            // echo "<pre>";
            // print_r($resultlist);exit;
            $data["resultlist"] = $resultlist;

            // print_r($)
        }
        // print_r('hiiiiiiiiiii');die;
        $this->load->view("layout/header", $data);
        $this->load->view("student/assign_incidents", $data);
        $this->load->view("layout/footer", $data);
    }

    public function assign_incidents_tostudents()
    {

        $result = $this->student_model->assign_incidents_tostudents();

        if ($result['status']) {
            $array = [
                "status" => "success",
                "message" => "Incident has been assigned successfully."
            ];
        } else {
            $array = [
                "status" => "fail",
                "error" => $result['msg']
            ];
        }

        echo json_encode($array);
    }




    // public function incidents(){

    //    if (!$this->rbac->hasPrivilege('incidents', 'can_view')) {
    //         access_denied();
    //     }

    //     $this->session->set_userdata('top_menu', 'Behaviour Records');
    //     $this->session->set_userdata('sub_menu', 'incidents');
    //     $data['title'] = 'Incidents';

    //    $incidents=$this->student_model->getincidents();

    //    $data['incidents'] = $incidents;
    // //    echo "<pre>";
    // //    print_r($incidents);die;

    // $this->load->view("layout/header", $data);
    // $this->load->view("student/incidents",$data);
    // $this->load->view("layout/footer", $data);



    // }

    // public function add_incident()
    // {
    //     // print_r($_POST);die;

    //     $data=$this->student_model->add_incident();


    //     if(!empty($data)){
    //          $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
    //     }else{
    //          $array = array('status' => 'fail', 'error' => 'error adding data', 'message' => '');
    //     }


    //     echo json_encode($array);


    // }



    // public function update($id)
    // {
    //     // print_r($id);die;
    //     // $title=$this->input->post('title');
    //     // print_r($title);die;

    //   $data=$this->student_model->update($id);

    // //   print_r

    //      if(!empty($data)){
    //          $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
    //     }else{
    //          $array = array('status' => 'fail', 'error' => 'error adding data', 'message' => '');
    //     }

    //     echo json_encode($array);


    // }

    // public function delete($id)
    // {

    //     // print_r($id);die;
    // $this->db->where("id", $id);
    // $this->db->update("incidents", ["status" => 0]);

    //      if ($this->db->affected_rows() > 0) {
    //     $array=['status' => 'success', 'msg' => 'Deleted', 'id' => $this->db->insert_id()];
    // } else {
    //     $array=['status' => 'fail', 'msg' => 'DB insert failed'];
    // }

    //     echo json_encode($array);
    // }






}


?>