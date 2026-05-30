<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class enquiry_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->current_session_name = $this->setting_model->getCurrentSessionName();
        $this->start_month = $this->setting_model->getStartMonth();
    }

    public function getclasses($id = null) {
        $this->db->select()->from('classes');
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    function get_enquiry_type() {
        $this->db->select('*');
        $this->db->from('enquiry_type');
        $query = $this->db->get();
        return $query->result_array();
    }

    function getComplaintSource() {

        $this->db->select('*');
        $this->db->from('source');
        $query = $this->db->get();
        return $query->result_array();
    }

    function getComplaintType() {
        $this->db->select('*');
        $this->db->from('complaint_type');
        $query = $this->db->get();
        return $query->result_array();
    }

    function get_reference() {
        $this->db->select('*');
        $this->db->from('reference');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function add($data) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->insert('enquiry', $data);
        $id = $this->db->insert_id();
        $message = INSERT_RECORD_CONSTANT . " On  enquiry id " . $id;
        $action = "Insert";
        $record_id = $id;
        $this->log($message, $record_id, $action);
        //echo $this->db->last_query();die;
        //======================Code End==============================

        $this->db->trans_complete(); # Completing transaction
        /* Optional */

        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
            //return $return_value;
        }
    }

    public function getenquiry_list($id = null, $status = 'active') {

        if (!empty($id) and ! empty($status)) {

            $this->db->where("enquiry.id", $id);
        }

        $query = $this->db->select('enquiry.*,classes.class as classname, states.state_name, cities.city_name, wards.ward_name, s.enquiry_id, enquiry. enquiry_no')->
                join("classes", "enquiry.class = classes.id", "left")->
                join("states", "states.id = enquiry.state_id", "left")->
                join("cities", "cities.id = enquiry.city_id", "left")->
                join("wards", "wards.id = enquiry.ward_id", "left")->
                join("students s" , "s.enquiry_id = enquiry.id" , "left")->
                where('enquiry.status', $status)
                ->where('enquiry.admission_status', '0')
                ->order_by("enquiry.id", "desc")->
                get("enquiry");

        if (!empty($id) and ! empty($status)) {

            return $query->row_array();
        } else {

            return $query->result_array();
        }
    }

    public function getFollowByEnquiry($id) {

        $query = $this->db->select("*")->where("enquiry_id", $id)->order_by("id", "desc")->get("follow_up");

        return $query->row_array();
    }

    public function getfollow_up_list($enquiry_id, $follow_up = null) {
        $this->db->select()->from('follow_up');
        if ($follow_up != null) {
            $this->db->where('follow_up.id', $follow_up);
            $this->db->where('follow_up.enquiry_id', $enquiry_id);
            $this->db->order_by('follow_up.id desc');
        } else {
            $this->db->where('follow_up.enquiry_id', $enquiry_id);
            $this->db->order_by('follow_up.id desc');
        }
        $query = $this->db->get();
        if ($follow_up != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function add_follow_up($data) {
        // print_r($data);die;
        // print_r('jiii');die;
        $this->db->insert('follow_up', $data);
    }

    public function follow_up_update($enquiry_id, $follow_up_id, $data) {
        $this->db->where('id', $follow_up_id);
        $this->db->where('enquiry_id', $enquiry_id);
        $this->db->update('follow_up', $data);
        redirect('admin/enquiry/follow_up_edit/' . $enquiry_id . '/' . $follow_up_id . '');
    }

    public function enquiry_update($id, $data) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('id', $id);
        $this->db->update('enquiry', $data);
        $message = UPDATE_RECORD_CONSTANT . " On  enquiry id " . $id;
        $action = "Update";
        $record_id = $id;
        $this->log($message, $record_id, $action);
        //======================Code End==============================

        $this->db->trans_complete(); # Completing transaction
        /* Optional */

        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
            //return $return_value;
        }
    }

    public function enquiry_delete($id) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('id', $id);
        $this->db->delete('enquiry');
        $message = DELETE_RECORD_CONSTANT . " On  enquiry id " . $id;
        $action = "Delete";
        $record_id = $id;
        $this->log($message, $record_id, $action);
        //======================Code End==============================
        $this->db->trans_complete(); # Completing transaction
        /* Optional */
        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
            //return $return_value;
        }
    }

    public function delete_follow_up($id) {
        $this->db->where('id', $id);
        $this->db->delete('follow_up');
    }

    public function next_follow_up_date($enquiry_id) {
        $this->db->select('max(`id`) as id');
        $this->db->from('follow_up');
        $this->db->where('enquiry_id', $enquiry_id);
        $query = $this->db->get();
        $data = $query->row_array();
        $id = $data['id'];
        $this->db->select('*');
        $this->db->from('follow_up');
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function changeStatus($data) {

        $this->db->where("id", $data["id"])->update("enquiry", $data);
    }

    public function searchEnquiry($source, $status, $date_from, $date_to, $class = '', $exam_status = '', $page , $exam_date)
    {
        error_reporting(E_ALL);
                ini_set('display_errors', 1);
                ini_set('display_startup_errors', 1);
        // print_r($exam_date);die;    
        $condition = 0;
    
        if (!empty($source)) {
            $condition = 1;
            $this->db->where("enquiry.source", $source);
        }
    
        if  ($status == 'won' && $page == 'exam_marks' && $exam_status != 'fail' && $exam_status != 'pass' ){
            // print_r($page);die;     
            if(empty($exam_status)){
            $condition = 1;
            $this->db->where('enquiry.exam_marks >=', 0);
            }else{
                $condition = 1;
                $this->db->where('enquiry.exam_marks >', 0);  
            }
               
        }elseif($exam_status == 'fail'){
            $condition = 1;
            $this->db->where('enquiry.exam_status', $exam_status);

        }elseif( $exam_status == 'pass'){
            $condition = 1;

              $this->db->where('enquiry.exam_status >', $exam_status);
        }
        else{
            $condition = 1;
            $this->db->where('enquiry.exam_marks', null);
        }
    
        if (!empty($status) && $page != 'exam_marks') {
            // print_r($status);die;
            if ($status !== 'all') {
                $condition = 1;
                $this->db->where("enquiry.status", $status);
            }
        }
    
        if (!empty($date_from) && !empty($date_to)) {
            $condition = 1;
            $this->db->where('enquiry.date >=', $date_from);
            $this->db->where('enquiry.date <=', $date_to);
        }
    
        if (!empty($class)) {
            $condition = 1;
            $this->db->where("enquiry.class", $class);
        }
    
        if (!empty($exam_status)) {
            $condition = 1;
            $this->db->where("enquiry.exam_status", $exam_status);
        }
    
        if (!empty($exam_date)) {
            $condition = 1;
            $this->db->where("enquiry.exam_date", $exam_date);
        }
        if ($condition == 0) {
            $this->db->where("enquiry.status", "active");
        }

    
        // always required
        // $this->db->where("enquiry.admission_status", "0");
    
        // apply NULL conditions ONLY when NOT won
        // if ($status == 'won'  && $page == 'exam_marks' ) {
        //     // print_r($page);die; 
        //     $this->db->where('enquiry.exam_marks IS NULL', null, false);
        //     $this->db->where('enquiry.exam_status IS NULL', null, false);
        // }
    
        $query = $this->db
            ->select('enquiry.*, classes.class as classname, s.enquiry_id, enquiry. enquiry_no')
            ->join("classes", "classes.id = enquiry.class", "left")
            ->join("students s" , "s.enquiry_id = enquiry.id" , "left")
            
            ->get("enquiry");
    
        return $query->result_array();
    }

    public function addEnquiryMarks(array $data, int $enquiry_id)
    {
            if ($enquiry_id <= 0 || empty($data)) {
                return false;
            }

            $this->db->where('id', $enquiry_id);
            $this->db->update('enquiry', $data);

            return ($this->db->affected_rows() > 0);
    }

    public function getEnquiryBySearchTerm($search)
    {
        $sql = "SELECT id, CONCAT(enquiry_no, ' ', first_name, ' ', last_name) as search_label
                FROM enquiry
                WHERE
                    status = 'won' AND
                    (enquiry_no LIKE '".$search."%' OR first_name LIKE '".$search."%' OR last_name LIKE '".$search."%')
                    
        ";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function getMaxEnquiryId(){
        $this->db->select_max('id');
        $query = $this->db->get('enquiry');
        if ($query->num_rows() > 0)
        {
            $res = $query->result_array();
            return $res[0]['id'];
        }else{
            return 1;
        }
    }

    public function getEnquiryDetailsById($id) {
        $query = $this->db->select('*')
                ->from('enquiry')
                ->where('id', $id)->get();
        return $query->result_array();
    }

}