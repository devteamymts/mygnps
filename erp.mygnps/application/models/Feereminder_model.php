<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Feereminder_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function get($id = null, $active = null, $reminder_type = null)
    {
        $this->db->select()->from('fees_reminder');
        if (!empty($reminder_type)) {
            $this->db->where('fees_reminder.reminder_type', $reminder_type);
        }
        if ($active != null) {
            $this->db->where('fees_reminder.is_active', $active);
        }
        if ($id != null) {
            $this->db->where('fees_reminder.id', $id);
        } else {
            $this->db->order_by('fees_reminder.id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row();
        } else {
            return $query->result();
        }
    }

    // public function getAdminApproval($sender_id)
    // {


    //     // $this->db->select('admin_approvals.*')->from('admin_approvals');
    //     // // $this->db->join('students', 'students.id = admin_approvals.student_id');
    //     // if (!empty($sender_id)) {
    //     //     $this->db->where('admin_approvals.sender_id =', $sender_id);
    //     // }
    //     // $this->db->where('admin_approvals.status !=', '3');
    //     // $this->db->order_by('admin_approvals.created_at', 'DESC');
    //     // $query = $this->db->get();
    //     // return $query->result();
    //     // Subquery to get latest promoted session ID per student
    //     $sql = "";
    //     if (!empty($sender_id)) {
    //         $sql .= "and admin_approvals.sender_id = '" . $sender_id . "'";
    //     }

    //     $query = " 
    //     SELECT 
    //     admin_approvals.id AS admin_approval_id,
    //     admin_approvals.*,
    //     students.id AS student_id,
    //     students.admission_no,
    //     students.apply_for_tc,
    //     students.tc_no,
    //     students.dis_reason,
    //     students.disable_at,

    //     (
    //         SELECT ss.class_id 
    //         FROM student_session ss 
    //         WHERE ss.student_id = admin_approvals.student_id 
    //         ORDER BY ss.id DESC
    //         LIMIT 1
    //     ) AS class_id,
    

    //     (
    //         SELECT c.class 
    //         FROM classes c 
    //         WHERE c.id = (
    //             SELECT ss.class_id 
    //             FROM student_session ss 
    //             WHERE ss.student_id = admin_approvals.student_id 
    //             ORDER BY ss.id DESC
    //             LIMIT 1
    //         )
    //     ) AS class_name,
    

    //     (
    //         SELECT s.section_id 
    //         FROM student_session s 
    //         WHERE s.student_id = admin_approvals.student_id 
    //         ORDER BY s.id DESC
    //         LIMIT 1
    //     ) AS section_id,
        
    //     (
    //         SELECT st.id 
    //         FROM student_session st 
    //         WHERE st.student_id = admin_approvals.student_id 
    //         ORDER BY st.id DESC
    //         LIMIT 1
    //     ) AS student_session_id
    
    //         FROM admin_approvals 
    //         LEFT JOIN students ON students.id = admin_approvals.student_id 
    //         WHERE admin_approvals.status != '3'   $sql
    //         ORDER BY admin_approvals.created_at DESC;
   
    // ";

    //     $query = $this->db->query($query);
    //     $result = $query->result();
    //     // print_r($result);die;

    //     if (!empty($result)) {
    //         foreach ($result as $key => $value) {
    //             if (empty($value->tc_no)) {
    //                 $student_session_id = $value->student_session_id;
        
    //                 if (!empty($student_session_id)) {
    //                     $fees = $this->studentfeemaster_model->getStudentFees($student_session_id , null);
                 
    //                     $result[$key]->student_due_fees = $fees; // Assign fees to current student

    //                 }
    //             }
    //         }
    //     }
        
    //     return $result;
    // }

    public function getAdminApproval($sender_id)
    {


        // $this->db->select('admin_approvals.*')->from('admin_approvals');
        // // $this->db->join('students', 'students.id = admin_approvals.student_id');
        // if (!empty($sender_id)) {
        //     $this->db->where('admin_approvals.sender_id =', $sender_id);
        // }
        // $this->db->where('admin_approvals.status !=', '3');
        // $this->db->order_by('admin_approvals.created_at', 'DESC');
        // $query = $this->db->get();
        // return $query->result();
        // Subquery to get latest promoted session ID per student
        $sql = "";
        if (!empty($sender_id)) {
            $sql .= "and aa.sender_id = '" . $sender_id . "'";
        }

        $query = " 
        SELECT 
        aa.id AS admin_approval_id,
        aa.*,
        s.id AS student_id,
        s.admission_no,
        s.apply_for_tc,
        s.tc_no,
        s.dis_reason,
        s.disable_at,
        ss.class_id,
        c.class AS class_name,
        ss.section_id,
        ss.id AS student_session_id
    
        FROM admin_approvals aa
        
        LEFT JOIN students s 
            ON s.id = aa.student_id
        
        LEFT JOIN student_session ss 
            ON ss.student_id = aa.student_id
            AND ss.id = (
                SELECT MAX(id) 
                FROM student_session 
                WHERE student_id = aa.student_id
            )
        
        LEFT JOIN classes c 
            ON c.id = ss.class_id
        
        WHERE aa.status != '3' and ss.session_id = $this->current_session $sql
        
        ORDER BY aa.created_at DESC;
    
        ";
        // print_r($query);die;

        $query = $this->db->query($query);
        $result = $query->result();
        // print_r($result);die;

        if (!empty($result)) {
            foreach ($result as $key => $value) {
                if (empty($value->tc_no)) {
                    $student_session_id = $value->student_session_id;
        
                    if (!empty($student_session_id)) {
                        $fees = $this->studentfeemaster_model->getStudentFees($student_session_id , null);
                 
                        $result[$key]->student_due_fees = $fees; // Assign fees to current student

                    }
                }
            }
        }
        
        return $result;
    }

    public function UpdateAdminApproval($data)
    {
        $this->db->where_in('id', $data['ids']);
        $this->db->update('admin_approvals', ['status' => $data['status']]);
    }

    public function add($data)
    {
        $this->db->select()->from('fees_reminder');
        $this->db->where('fees_reminder.type', $data['type']);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            $result = $q->row();

            $this->db->where('id', $result->id);
            $this->db->update('fees_reminder', $data);
        } else {
            $this->db->insert('fees_reminder', $data);
            return $this->db->insert_id();
        }
    }

    public function update($data)
    {


        $this->db->where('id', $data['id']);
        $this->db->update('fees_reminder', $data);
    }

    public function updatebatch($update_array)
    {

        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well

        if (isset($update_array) && !empty($update_array)) {

            $this->db->update_batch('fees_reminder', $update_array, 'id');
        }

        $this->db->trans_complete(); # Completing transaction

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }
}