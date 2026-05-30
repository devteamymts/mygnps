<?php

class Classteacher_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function getClassTeacher($id = null) {

        if (!empty($id)) {

            $query = $this->db->select('staff.*,class_teacher.id as ctid,class_teacher.class_id,class_teacher.section_id,classes.class,sections.section')->join("staff", "class_teacher.staff_id = staff.id")->join("classes", "class_teacher.class_id = classes.id")->join("sections", "class_teacher.section_id = sections.id")->where("class_teacher.id", $id)->get("class_teacher");

            return $query->row_array();
        } else {

            $query = $this->db->select('staff.*,class_teacher.id as ctid,classes.class,sections.section')->join("staff", "class_teacher.staff_id = staff.id")->join("classes", "class_teacher.class_id = classes.id")->join("sections", "class_teacher.section_id = sections.id")->get("class_teacher");

            return $query->row_array();
        }
    }

    public function addClassTeacher($data) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data["id"])) {

            $this->db->where("id", $data["id"])->update("class_teacher", $data);
            $message = UPDATE_RECORD_CONSTANT . " On  class teacher id " . $data["id"];
            $action = "Update";
            $record_id = $data["id"];
            $this->log($message, $record_id, $action);
        } else {

            $this->db->insert("class_teacher", $data);
            $id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On class teacher id " . $id;
            $action = "Insert";
            $record_id = $id;
            $this->log($message, $record_id, $action);
        }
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

    function teacherByClassSection($class_id, $section_id) {


        $query = $this->db->select('staff.*,class_teacher.id as ctid,class_teacher.class_id,class_teacher.section_id,classes.class,sections.section')->join("staff", "class_teacher.staff_id = staff.id")->join("classes", "class_teacher.class_id = classes.id")->join("sections", "class_teacher.section_id = sections.id")->where("class_teacher.class_id", $class_id)->where("class_teacher.section_id", $section_id)->where("staff.is_active", 1)->where("class_teacher.session_id", $this->current_session)->get("class_teacher");

        return $query->result_array();
    }

    function updateTeacher($previd, $class_id, $section_id) {
        $data = array('class_id' => $class_id, 'section_id' => $section_id);
        $this->db->set('class_id', 'class_id', false);
        $this->db->set('section_id', 'section_id', false);
        $this->db->where_in('id', $previd);
        $this->db->update('class_teacher', $data);
    }

    public function getclassbyuser($id) {

        $query = $this->db->select("classes.*")->join("classes", "class_teacher.class_id = classes.id")->where("class_teacher.staff_id", $id)->get("class_teacher");

        return $query->result_array();
    }

    function classbysubjectteacher($id, $classes) {


        $query = $this->db->query("select * from subject_timetable st where st.staff_id='" . $id . "' ");

        $subject_teacher = $query->result_array();
    }

    public function delete($class_id, $section_id, $array) {

        $this->db->where('class_id', $class_id);
        $this->db->where('section_id', $section_id);
        if (!empty($array)) {
            $this->db->where_in('staff_id', $array);
        }
        $this->db->delete('class_teacher');
    }

    public function getsubjectbyteacher($id) {



        $query = $this->db->select("classes.*,teacher_subjects.subject_id")
                ->join("classes", "class_sections.class_id = classes.id ")
                ->where("teacher_subjects.teacher_id", $id)
                ->where_in('classes.id', 'select class_sections.class_id from class_sections inner join teacher_subjects on (class_sections.id = teacher_subjects.class_section_id) group by class_sections.class_id')
                ->get("teacher_subjects");



        return $query->result_array();
    }

    public function transfertimetable(){
        // print_r($_POST);die;
      $pre_tea     = (int) $this->input->post('pre_tea');
        $transfer_to = (int) $this->input->post('transfer_to');
        $session_id  = (int) $this->setting_model->getCurrentSession();
         $date=date('Y-m-d');
        //  print_r($date);die;
    
        if ($pre_tea === 0 || $transfer_to === 0 || $pre_tea == $transfer_to) {
        
            return 'invalid';
        }
        // print_r($session_id);die;
    
        $conflict_sql = "
    SELECT t1.*
    FROM subject_timetable t1
    JOIN subject_timetable t2
      ON t1.day = t2.day
     AND t1.time_from = t2.time_from
     AND t1.time_to = t2.time_to
    WHERE t1.staff_id = $pre_tea
      AND t2.staff_id = $transfer_to
      AND t1.session_id = $session_id
      AND t2.session_id = $session_id
    
    ";
    // print_r($conflict_sql);die;
    $query=$this->db->query($conflict_sql);
    
      if ($query->num_rows() > 0) {
         
            return 'conflict';
        }
    
    $this->db->trans_start(); // start transaction
    
    // First update
    $sql1 = "UPDATE subject_timetable 
             SET staff_id = $transfer_to,
                 transferred_from = $pre_tea,
                 transfer_date = '$date'
             WHERE staff_id = $pre_tea 
             AND session_id = $session_id";
    
    $this->db->query($sql1);
    
    // Second update (NEW)
    $sql2 = "UPDATE class_teacher 
             SET staff_id = $transfer_to
             WHERE staff_id = $pre_tea 
             AND session_id = $session_id";
    
    $this->db->query($sql2);
    
    $this->db->trans_complete(); //  end transaction
    
    if ($this->db->trans_status() === FALSE) {
        return 'failed';
    }
    
    return 'success';
    
    }


    public function substitute_teacher($staffid,$sessionid,$day){
        // print_r($data);die;
        // $sql="SELECT * FROM `subject_timetable` WHERE `staff_id`= ".$staffid." and `session_id`=".$sessionid."
        //  and `day`='".$day."' ";
         $date=date('Y-m-d');
         $sql="SELECT A.*,B.class as class,C.section as section ,D.*,A.id as timetable_id FROM `subject_timetable` as A
inner join classes as B on A.class_id=B.id
inner join sections as C on A.section_id=C.id
inner join staff as D on A.staff_id=D.id
left join substitute_teacher as E on A.id=E.timetable_id AND E.created_at='".$date."'
WHERE A.`staff_id`=".$staffid." and A.`session_id`=".$sessionid." and A.`day`='".$day."' and E.timetable_id IS NULL";

// print_r($sql);die;
        $query=$this->db->query($sql)->result();
        // echo "<pre>";
        // print_r($query);die;
        return $query;

    }

    public function substitute_teacherlist($session_id){
        $date=date('Y-m-d');
        $sql="SELECT A.*,B.class as class,C.section as section ,D.name as pre_name,D.surname as pre_surname,E.name as sub_name,E.surname as sub_surname FROM `substitute_teacher` as A
              INNER JOIN classes B ON A.class_id=B.id
              INNER JOIN sections C ON A.section_id=C.id
              INNER JOIN staff D ON A.pre_staff_id=D.id
              INNER JOIN staff E ON A.sub_teacher=E.id
              WHERE A.session_id=".$session_id." AND A.created_at='".$date."'
              ORDER BY A.pre_staff_id, A.period_id ";
        $query=$this->db->query($sql)->result();
        return $query;
        
    }
    
    public function get_teachername($id){
        $query=$this->db->select('name','surname')->where('id',$id)->get('staff');
        return $query->row();
    
    }


    public function free_teachers(){
        $period_id = $this->input->post('period_id');
        $day=$this->input->post('day');
 $from      = $this->input->post('time_from');
 $to        = $this->input->post('time_to');
 // print_r($day);die;
$date=date('Y-m-d');

$session_id=$this->setting_model->getCurrentSession();
$sql = "
SELECT DISTINCT B.id, B.name, B.surname
FROM staff B
INNER JOIN staff_roles C 
 ON C.staff_id = B.id

LEFT JOIN subject_timetable A 
 ON A.staff_id = B.id
 AND A.day = '".$day."'
 AND A.session_id = $session_id
 AND A.period_id =$period_id


LEFT JOIN substitute_teacher E 
 ON E.sub_teacher = B.id
 AND E.created_at = '$date'
 AND E.period_id =$period_id

WHERE A.staff_id IS NULL        
AND E.sub_teacher IS NULL     
AND B.is_active = 1
AND C.role_id = 2;
";
// print_r($sql);die;
$query = $this->db->query(
 $sql,
 [$day, $session_id, $from, $to,$from,$to]
)->result_array();

return $query;


 }


 public function assign_substitute(){
    // print_r($_POST);die;
    $class_id=$this->input->post('class_id');
    $section=$this->input->post('section');
    $period_id=$this->input->post('period_id');
    $staff_id=$this->input->post('staff_id');
    $session_id=$this->input->post('session_id');
    $day=$this->input->post('day');
    $time_from=$this->input->post('time_from');
    $time_to=$this->input->post('time_to');
    $timetable_id=$this->input->post('id');
    $sub_teacher=$this->input->post('sub_teacher');

    $data=array(
        'day'=>$day,     
        'sub_teacher'=>$sub_teacher,
        'pre_staff_id'=>$staff_id,
        'period_id'=>$period_id,
        'class_id'=>$class_id,
        'section_id'=>$section,
        'time_from'=>$time_from,
        'time_to' => $time_to,
        'session_id'=>$session_id,   
        'timetable_id'=>$timetable_id,    
        'created_at' => date('Y-m-d'),
    );
// print_r($data);die;
    $this->db->insert('substitute_teacher',$data);

    if($this->db->affected_rows() > 0){
        return true;
    }
    
}

public function getteacherfreeperiods($day){
    // print_r($day);die;
$session_id  =$this->setting_model->getCurrentSession();
// print_r($session_id);die;
$this->db->select('*');
$this->db->where('session_id', $session_id);
$this->db->where('day', $day);

$timetable = $this->db->get('subject_timetable')->result_array();
// echo "<pre>";
// print_r($timetable);die;
return $timetable;


}

public function substitute_report($date){
    

    $session_id=$this->setting_model->getCurrentSession();
// print_r('hihihjsdh');die;
 $sql="SELECT A.*,A.created_at as sub_created_at,B.class as class_id,C.section as section_id,D.name as pre_name,D.surname as pre_surname,E.name as sub_name,E.surname as sub_surname 
 FROM `substitute_teacher` as A
          INNER JOIN classes B ON A.class_id=B.id
          INNER JOIN sections C ON A.section_id=C.id
          INNER JOIN staff D ON A.pre_staff_id=D.id
          INNER JOIN staff E ON A.sub_teacher=E.id
          WHERE A.session_id=$session_id AND A.created_at='$date'
          ORDER BY A.pre_staff_id, A.period_id";
        //   print_r($sql);die;

    $query=$this->db->query($sql)->result();
    // echo "<pre>";
    // print_r($query);die;
    return $query;



}

public function classteacher_report(){
    
    $session_id=$this->setting_model->getCurrentSession();
    // print_r($session_id);die;
    $sql="SELECT A.*,B.class as class_id,C.section as section_id,D.id,D.name,D.surname FROM `class_teacher` A
INNER JOIN classes B ON A.class_id=B.id
INNER JOIN sections C ON A.section_id=C.id
INNER JOIN staff D ON A.staff_id=D.id
WHERE A.session_id=$session_id ";

// print_r($sql);die;

$query=$this->db->query($sql)->result();

return $query;

}

public function getTeacherBusyPeriods($staff_id, $day)
{
    $session_id = $this->setting_model->getCurrentSession();

    $this->db->select('DISTINCT(period_id)');
    $this->db->where('session_id', $session_id);
    $this->db->where('staff_id', $staff_id);
    $this->db->where('day', $day);

    return array_column(
        $this->db->get('subject_timetable')->result_array(),
        'period_id'
    );
}


}

?>