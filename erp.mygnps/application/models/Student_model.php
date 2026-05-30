<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Student_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->current_date = $this->setting_model->getDateYmd();
    }

    public function getBirthDayStudents($date, $email = false, $contact_no = false)
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender,users.id as `user_tbl_id`,users.username,users.password as `user_tbl_password`,users.is_active as `user_tbl_active`,students.app_key,students.parent_app_key')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        $this->db->where('users.role', 'student');
        if ($email) {
            $this->db->where('students.email !=', "");
        }
        if ($contact_no) {
            $this->db->where('students.mobileno !=', "");
        }

        $this->db->where("DATE_FORMAT(students.dob,'%m-%d') = DATE_FORMAT('" . $date . "','%m-%d')");

        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getStudents()
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender,users.id as `user_tbl_id`,users.username,users.password as `user_tbl_password`,users.is_active as `user_tbl_active`')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        $this->db->where('users.role', 'student');

        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getAppStudents()
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.app_key ,students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender,users.id as `user_tbl_id`,users.username,users.password as `user_tbl_password`,users.is_active as `user_tbl_active`')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        $this->db->where('students.app_key !=', "");
        $this->db->where('users.role', 'student');

        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result();
    }

    public function getRecentRecord($id = null)
    {
        $this->db->select('classes.id AS `class_id`,
        classes.class,sections.id AS `section_id`,
        sections.section,
        students.id,
        students.admission_no ,
        students.roll_no,
        students.admission_date,
        students.firstname,
        students.lastname,
        students.image,
        students.mobileno,
        students.email,
        students.state,
        students.city,
        students.pincode,
        students.religion,
        students.dob,
        students.current_address,
        students.permanent_address,
        students.category_id,
        students.adhar_no,
        students.samagra_id,
        students.bank_account_no,
        students.bank_name,
        students.ifsc_code,
        students.guardian_name,
        students.guardian_relation,
        students.guardian_phone,
        students.guardian_address,
        students.is_active,
        students.created_at,
        students.updated_at,
        students.father_name,
        students.father_phone,
        students.father_occupation,
        students.mother_name,
        students.mother_phone,
        students.mother_occupation,
        students.guardian_occupation,
        students.gender,
        students.guardian_is,
        students.current_address_line1,
        students.current_address_line2,
        students.current_address_city,
        students.current_address_ward,
        students.current_address_state,
        students.current_address_pincode,
        students.permanent_address_line1,
        students.permanent_address_line2,
        students.permanent_address_city,
        students.permanent_address_ward,
        students.permanent_address_state,
        students.permanent_address_pincode,
        students.enquiry_id,
        students.adhar_no,
        students.samagra_id,
        students.account_holder_name,
        students.student_salutation,
        students.father_salutation,
        students.mother_salutation,
        students.father_annual_income')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->where('student_session.session_id', $this->current_session);
        if ($id != null) {
            $this->db->where('students.id', $id);
        } else {
        }
        $this->db->order_by('students.id', 'desc');
        $this->db->limit(5);
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function getParentChilds($parent_id)
    {
        $sql = "SELECT students.*,student_session.id as `student_session_id`,student_session.session_id,student_session.student_id,student_session.class_id,student_session.section_id,classes.class,sections.section From students inner JOIN student_session on student_session.student_id=students.id inner join classes on student_session.class_id=classes.id INNER JOIN sections on sections.id=student_session.section_id WHERE students.parent_id=" . $this->db->escape($parent_id) . " and student_session.session_id=" . $this->current_session . " and students.is_active = 'yes' order by student_session.class_id asc";
        $query = $this->db->query($sql);
        return $query->result();
        // $this->db->select('students.*,classes.id AS `class_id`,classes.class,sections.id AS `section_id`,sections.section')->from('students');
        // $this->db->join('student_session', 'student_session.student_id = students.id');
        // $this->db->join('classes', 'student_session.class_id = classes.id');
        // $this->db->join('sections', 'sections.id = student_session.section_id');
        // $this->db->where('student_session.session_id', $this->current_session);
        // $this->db->where('parent_id', $parent_id);
        // $this->db->where('students.is_active', 'yes');
        // $this->db->group_by('students.id');
        // $query = $this->db->get();
        // return $query->result();
    }

    public function getStudentByClassSectionID($class_id = null, $section_id = null, $id = null)
    {
        $this->db->select('student_session.transport_fees,students.vehroute_id,vehicle_routes.route_id,vehicle_routes.vehicle_id,transport_route.route_title,vehicles.vehicle_no,hostel_rooms.room_no,vehicles.driver_name,vehicles.driver_contact,hostel.id as `hostel_id`,hostel.hostel_name,room_types.id as `room_type_id`,room_types.room_type ,students.hostel_room_id,student_session.id as `student_session_id`,student_session.fees_discount,classes.id AS `class_id`,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode , students.note, students.religion, students.cast, school_houses.house_name,   students.dob ,students.current_address, students.previous_school,
            students.guardian_is,students.parent_id,
            students.permanent_address,students.category_id,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.father_pic ,students.height ,students.weight,students.measurement_date, students.mother_pic , students.guardian_pic , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.father_phone,students.blood_group,students.school_house_id,students.father_occupation,students.mother_name,students.mother_phone,students.mother_occupation,students.guardian_occupation,students.gender,students.guardian_is,students.rte,students.guardian_email, users.username,users.password,students.dis_reason,students.dis_note,students.app_key,students.parent_app_key')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('hostel_rooms', 'hostel_rooms.id = students.hostel_room_id', 'left');
        $this->db->join('hostel', 'hostel.id = hostel_rooms.hostel_id', 'left');
        $this->db->join('room_types', 'room_types.id = hostel_rooms.room_type_id', 'left');
        $this->db->join('vehicle_routes', 'vehicle_routes.id = students.vehroute_id', 'left');
        $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id', 'left');
        $this->db->join('vehicles', 'vehicles.id = vehicle_routes.vehicle_id', 'left');
        $this->db->join('school_houses', 'school_houses.id = students.school_house_id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');

        $this->db->where('student_session.class_id', $class_id);
        $this->db->where('student_session.section_id', $section_id);
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('users.role', 'student');
        if ($id != null) {
            $this->db->where('students.id', $id);
        } else {
            $this->db->where('students.is_active', 'yes');
            $this->db->order_by('students.id', 'desc');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function getByStudentSession($student_session_id)
    {
        // print_r('fjfj');die;
        $this->db->select('student_session.transport_fees,students.app_key,students.vehroute_id,vehicle_routes.route_id,vehicle_routes.vehicle_id,transport_route.route_title,vehicles.vehicle_no,hostel_rooms.room_no,vehicles.driver_name,vehicles.driver_contact,hostel.id as `hostel_id`,hostel.hostel_name,room_types.id as `room_type_id`,room_types.room_type ,students.hostel_room_id,student_session.id as `student_session_id`,student_session.fees_discount,classes.id AS `class_id`,classes.class,sections.id AS `section_id`,sections.section,class_sections.id as `class_section_id`,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode , students.note, students.religion, students.cast, school_houses.house_name,   students.dob ,students.current_address, students.previous_school,
            students.guardian_is,students.parent_id,users.is_new,
            students.permanent_address,students.category_id,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.father_pic ,students.height ,students.weight,students.measurement_date, students.mother_pic , students.guardian_pic , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.father_phone,students.blood_group,students.school_house_id,students.father_occupation,students.mother_name,students.mother_phone,students.mother_occupation,students.guardian_occupation,students.gender,students.guardian_is,students.rte,students.guardian_email, users.username,users.password,students.dis_reason,students.dis_note,students.app_key,students.parent_app_key')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('class_sections', 'class_sections.class_id = classes.id and class_sections.section_id = sections.id');

        $this->db->join('hostel_rooms', 'hostel_rooms.id = students.hostel_room_id', 'left');
        $this->db->join('hostel', 'hostel.id = hostel_rooms.hostel_id', 'left');
        $this->db->join('room_types', 'room_types.id = hostel_rooms.room_type_id', 'left');
        $this->db->join('vehicle_routes', 'vehicle_routes.id = students.vehroute_id', 'left');
        $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id', 'left');
        $this->db->join('vehicles', 'vehicles.id = vehicle_routes.vehicle_id', 'left');
        $this->db->join('school_houses', 'school_houses.id = students.school_house_id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');

        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('users.role', 'student');

        $this->db->where('student_session.id', $student_session_id);

        $query = $this->db->get();
        // echo $this->db->query();die;
        // print_r($query->row_array());die;

        return $query->row_array();
    }

    public function get($id = null)
    {
        $this->db->select('student_session.transport_fees,students.app_key,students.parent_app_key,students.vehroute_id,vehicle_routes.route_id,vehicle_routes.vehicle_id,transport_route.route_title,vehicles.vehicle_no,hostel_rooms.room_no,vehicles.driver_name,vehicles.driver_contact,hostel.id as `hostel_id`,hostel.hostel_name,room_types.id as `room_type_id`,room_types.room_type ,students.hostel_room_id,student_session.id as `student_session_id`, student_session.fees_discount,classes.id AS `class_id`,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode , students.note, students.religion, students.cast, school_houses.house_name,   students.dob ,students.current_address, students.previous_school,
            students.guardian_is,students.parent_id,students.subject_group,students.first_admission_class,students.status,
            students.permanent_address,students.category_id,students.adhar_no,students.samagra_id,students.bank_account_no, students.guardian_name , students.father_pic ,students.height ,students.weight,students.measurement_date, students.mother_pic , students.guardian_pic , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.father_phone,students.blood_group,students.school_house_id,students.father_occupation,students.mother_name,students.mother_phone,students.mother_occupation,students.guardian_occupation,students.gender,students.guardian_is,students.rte,students.guardian_email, users.username,users.password,students.dis_reason,students.dis_note,students.disable_at,
            students.relation_tag_id, students.student_salutation, students.father_salutation, students.mother_salutation, students.bank_name, students.ifsc_code, students.account_holder_name, students.father_annual_income, enquiry.enquiry_no,
            students.current_address_line1,students.current_address_line2,students.current_address_state, students.current_address_city,students.current_address_ward,students.current_address_pincode,
            students.permanent_address_line1,students.permanent_address_line2,students.permanent_address_state, students.permanent_address_city,students.permanent_address_ward,students.permanent_address_pincode,
            current_cities.city_name as current_address_city_name, current_wards.ward_name as current_address_ward_name, current_states.state_name as current_address_state_name,
            permanent_cities.city_name as permanent_address_city_name, permanent_wards.ward_name as permanent_address_ward_name, permanent_states.state_name as permanent_address_state_name')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('hostel_rooms', 'hostel_rooms.id = students.hostel_room_id', 'left');
        $this->db->join('hostel', 'hostel.id = hostel_rooms.hostel_id', 'left');
        $this->db->join('room_types', 'room_types.id = hostel_rooms.room_type_id', 'left');
        $this->db->join('vehicle_routes', 'vehicle_routes.id = students.vehroute_id', 'left');
        $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id', 'left');
        $this->db->join('vehicles', 'vehicles.id = vehicle_routes.vehicle_id', 'left');
        $this->db->join('school_houses', 'school_houses.id = students.school_house_id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');
        $this->db->join('enquiry', 'enquiry.id = students.enquiry_id', 'left');
        $this->db->join('cities current_cities', 'current_cities.id = students.current_address_city', 'left');
        $this->db->join('cities permanent_cities', 'permanent_cities.id = students.permanent_address_city', 'left');
        $this->db->join('states current_states', 'current_states.id = students.current_address_state', 'left');
        $this->db->join('states permanent_states', 'permanent_states.id = students.permanent_address_state', 'left');
        $this->db->join('wards current_wards', 'current_wards.id = students.current_address_ward', 'left');
        $this->db->join('wards permanent_wards', 'permanent_wards.id = students.permanent_address_ward', 'left');

        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('users.role', 'student');
        if ($id != null) {
            $this->db->where('students.id', $id);
        } else {
            $this->db->where('students.is_active', 'yes');
            $this->db->order_by('students.id', 'desc');
        }
        $query = $this->db->get();
        // echo "<pre>";
        // print_r($query->result_array());die;
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function findByAdmission($admission_no = null)
    {

        $this->db->select('student_session.transport_fees,students.vehroute_id,vehicle_routes.route_id,vehicle_routes.vehicle_id,transport_route.route_title,vehicles.vehicle_no,hostel_rooms.room_no,vehicles.driver_name,vehicles.driver_contact,hostel.id as `hostel_id`,hostel.hostel_name,room_types.id as `room_type_id`,room_types.room_type ,students.hostel_room_id,student_session.id as `student_session_id`,student_session.fees_discount,classes.id AS `class_id`,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode , students.note, students.religion, students.cast, school_houses.house_name,   students.dob ,students.current_address, students.previous_school,
            students.guardian_is,students.parent_id,
            students.permanent_address,students.category_id,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.father_pic ,students.height ,students.weight,students.measurement_date, students.mother_pic , students.guardian_pic , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.father_phone,students.blood_group,students.school_house_id,students.father_occupation,students.mother_name,students.mother_phone,students.mother_occupation,students.guardian_occupation,students.gender,students.guardian_is,students.rte,students.guardian_email, users.username,users.password,students.dis_reason,students.dis_note')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('hostel_rooms', 'hostel_rooms.id = students.hostel_room_id', 'left');
        $this->db->join('hostel', 'hostel.id = hostel_rooms.hostel_id', 'left');
        $this->db->join('room_types', 'room_types.id = hostel_rooms.room_type_id', 'left');
        $this->db->join('vehicle_routes', 'vehicle_routes.id = students.vehroute_id', 'left');
        $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id', 'left');
        $this->db->join('vehicles', 'vehicles.id = vehicle_routes.vehicle_id', 'left');
        $this->db->join('school_houses', 'school_houses.id = students.school_house_id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');

        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('users.role', 'student');
        $this->db->where('students.is_active', 'yes');
        $this->db->where('students.admission_no', $admission_no);



        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        }
        return false;
    }

    public function search_alumniStudent($class_id = null, $section_id = null, $session_id = null)
    {

        $i = 1;

        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);

        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,GROUP_CONCAT(classes.class,"(",sections.section,")") as class,sections.id AS `section_id`,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.is_alumni', 1);
        $this->db->where('students.is_active', "yes");
        if ($class_id != null) {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }
        if ($session_id != null) {
            $this->db->where('student_session.session_id', $session_id);
        }
        $this->db->group_by('students.id');
        $this->db->order_by('students.admission_no', 'asc');

        $query = $this->db->get();

        return $query->result_array();
    }

    public function search_alumniStudentbyAdmissionNo($searchterm, $carray)
    {

        $userdata = $this->customlib->getUserData();
        $staff_id = $userdata['id'];


        $i = 1;
        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);

        if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if (!empty($carray)) {

                $this->db->where_in("student_session.class_id", $carray);
                $sections = $this->teacher_model->get_teacherrestricted_modeallsections($staff_id);
                foreach ($sections as $key => $value) {
                    $sections_id[] = $value['section_id'];
                }
                $this->db->where_in("student_session.section_id", $sections_id);
            } else {
                $this->db->where_in("student_session.class_id", "");
            }
        }
        $this->db->select('classes.id AS `class_id`,students.id,student_session.id as student_session_id,GROUP_CONCAT(classes.class,"(",sections.section,")") as class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,student_session.session_id,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        $this->db->where('student_session.is_alumni', '1');
        $this->db->group_start();
        $this->db->like('students.admission_no', $searchterm);
        $this->db->group_end();
        $this->db->group_by('students.id');
        $this->db->order_by('students.id');

        $query = $this->db->get();

        return $query->result_array();
    }

    public function guardian_credential($parent_id)
    {
        $this->db->select('id,user_id,username,password')->from('users');
        $this->db->where('id', $parent_id);
        $query = $this->db->get();
        return $query->row_array();
    }
    public function getSubjectGroups($session_id = null)
    {
        $this->db->select('*')->from('subject_groups');
        if (!empty($session_id)) {
            $this->db->where('session_id', $session_id);
        }
        // $this->db->where('is_active', '1');
        $query = $this->db->get();
        return $query->result_object();
    }

    public function getFeeGroups()
    {
        $this->db->select('*')->from('fee_groups');
        $query = $this->db->get();
        return $query->result_object();
    }
    public function getLastTcNo()
    {
        $this->db->select('tc_no')->from('students')->order_by('tc_no', 'DESC');
        $query = $this->db->get();
        return $query->row_array()['tc_no'];
    }

    public function studentDetailById($id)
    {
        $this->db->select('*')->from('students');
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row_object();
    }

    public function search_student()
    {
        $this->db->select('classes.id AS `class_id`,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,students.category_id,    students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.father_phone,students.father_occupation,students.mother_name,students.mother_phone,students.mother_occupation,students.guardian_occupation')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->where('student_session.session_id', $this->current_session);
        if ($id != null) {
            $this->db->where('students.id', $id);
        } else {
            $this->db->order_by('students.id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function getstudentdoc($id)
    {
        $this->db->select()->from('student_doc');
        $this->db->where('student_id', $id);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function totalDisableStudent()
    {
        $this->db->select('COUNT(*)')->from('students');
        $this->db->where('disable_at!=', NULL);
        $query = $this->db->get();
        return $query->row_array()['COUNT(*)'];
    }

    // public function searchByClassSection($class_id = null, $section_id = null)
    // {

    //     $i = 1;

    //     $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
    //     $field_var_array = array();
    //     if (!empty($custom_fields)) {
    //         foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    //             $tb_counter = "table_custom_" . $i;
    //             array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . '`' . $custom_fields_value->name . '`');
    //             $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
    //             $i++;
    //         }
    //     }

    //     $field_variable = implode(',', $field_var_array);

    //     $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.app_key,students.parent_app_key,students.rte,students.gender,' . $field_variable)->from('students');
    //     $this->db->join('student_session', 'student_session.student_id = students.id');
    //     $this->db->join('classes', 'student_session.class_id = classes.id');
    //     $this->db->join('sections', 'sections.id = student_session.section_id');
    //     $this->db->join('categories', 'students.category_id = categories.id', 'left');
    //     $this->db->where('student_session.session_id', $this->current_session);
    //     $this->db->where('students.is_active', "yes");
    //     //$this->db->where('student_session.is_promoted <>', '1');
    //     if ($class_id != null and $class_id != "all") {
    //         $this->db->where('student_session.class_id', $class_id);
    //     }
    //     if ($section_id != null) {
    //         $this->db->where('student_session.section_id', $section_id);
    //     }
    //     //$this->db->order_by('students.id');
    //     $this->db->order_by('students.admission_no', 'asc');

    //     $query = $this->db->get();

    //     return $query->result_array();
    // }

    public function searchByClassSection($class_id = null, $section_id = null)
    {
        $i = 1;

        // --- Custom fields join ---
        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = [];
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_field) {
                $tb_counter = "table_custom_" . $i;
                $field_var_array[] = "table_custom_{$i}.field_value as `{$custom_field->name}`";
                $this->db->join(
                    "custom_field_values as {$tb_counter}",
                    "students.id = {$tb_counter}.belong_table_id AND {$tb_counter}.custom_field_id = {$custom_field->id}",
                    'left'
                );
                $i++;
            }
        }
        $field_variable = implode(',', $field_var_array);

        // --- Subquery for exam summary ---
        $exam_summary_sql = "
        SELECT 
        x.student_session_id,
    
        SUM(CASE WHEN x.final_marks >= x.min_marks THEN 1 ELSE 0 END) AS pass_count,
    
        SUM(CASE WHEN x.final_marks < x.min_marks THEN 1 ELSE 0 END) AS fail_count,
    
        COUNT(*) AS total_subjects,
    
        CASE 
            WHEN SUM(CASE WHEN x.final_marks < x.min_marks THEN 1 ELSE 0 END) = 0
            THEN 'Yes'
            ELSE 'No'
        END AS promoted
    
    FROM (
        SELECT 
            s.student_session_id,
            sub.subject_id,
            MAX(r.get_marks) AS final_marks,
            MAX(sub.min_marks) AS min_marks
    
        FROM exam_group_exam_results r
    
        JOIN exam_group_class_batch_exam_students s
            ON s.id = r.exam_group_class_batch_exam_student_id
    
        JOIN exam_group_class_batch_exam_subjects sub
            ON sub.id = r.exam_group_class_batch_exam_subject_id
    
        JOIN exam_group_class_batch_exams e
            ON e.id = sub.exam_group_class_batch_exams_id
    
        WHERE e.is_final = 'true'
    
        GROUP BY s.student_session_id, sub.subject_id
    ) x
    
    GROUP BY x.student_session_id
        ";


        // --- Select columns ---
        $this->db->select("
            classes.id AS class_id,
            student_session.id AS student_session_id,
            students.id,
            classes.class,
            sections.id AS section_id,
            sections.section,
            students.admission_no,
            students.firstname,
            students.lastname,
            students.rte,
            students.is_active,
            students.gender,
            students.relation_tag_id,
            students.dob,
            students.father_name,
            $field_variable,
            COALESCE(er.pass_count,0) AS pass_count,
            COALESCE(er.fail_count,0) AS fail_count,
            COALESCE(er.total_subjects,0) AS total_subjects,
            COALESCE(er.promoted,'No Exam') AS promoted
        ");

        // --- Joins ---
        $this->db->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->join("($exam_summary_sql) as er", 'er.student_session_id = student_session.id', 'left');

        // --- Basic filters ---
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', "yes");

        // --- Class filter ---
        if (!empty($class_id) && !in_array('0', (array) $class_id) && $class_id != "all") {
            if (!is_array($class_id))
                $class_id = [$class_id];
            $this->db->where_in('student_session.class_id', $class_id);
        }
        // If "all classes" or empty → no filter, get all classes

        // --- Section filter ---
        if (!empty($section_id) && !in_array('0', (array) $section_id) && $section_id != "all") {
            if (!is_array($section_id))
                $section_id = [$section_id];
            $this->db->where_in('student_session.section_id', $section_id);
        }
        // If "all sections" or 0 → no filter, get all sections
        // $this->db->group_by('er.student_session');
        $this->db->group_by('student_session.id');
        // --- ORDER by class and section ---
        $this->db->order_by('classes.sort_order', 'asc');
        $this->db->order_by('sections.section', 'asc');
        $this->db->order_by('students.admission_no', 'asc');

        // Execute query
        $query = $this->db->get();
        // print_r($this->db->last_query()); die;
        return $query->result_array();
    }


    public function searchByClassSectionWithPromoted($class_id = null, $section_id = null)
    {

        $i = 1;

        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . '`' . $custom_fields_value->name . '`');
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);

        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.app_key,students.parent_app_key,students.rte,students.gender,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', "yes");
        //$this->db->where('student_session.is_promoted <>', '1');
        if ($class_id != null and $class_id != "all") {
            $this->db->where('student_session.class_id', $class_id);
        }

        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }
        //$this->db->order_by('students.id');
        $this->db->order_by('students.admission_no', 'asc');

        $query = $this->db->get();

        return $query->result_array();
    }

    public function searchByClassSectionForCertificate($class_id = null, $section_id = null, $certificate_id = null)
    {

        $i = 1;

        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . '`' . $custom_fields_value->name . '`');
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);

        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.app_key,students.parent_app_key,students.rte,students.gender,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', "yes");
        if ($certificate_id != 2 && $certificate_id != 3) {
            $this->db->where('student_session.is_promoted <>', '1');
        }
        if ($class_id != null and $class_id != "all") {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }
        //$this->db->order_by('students.id');
        $this->db->order_by('students.admission_no', 'asc');

        $query = $this->db->get();

        return $query->result_array();
    }

    public function searchByClassSectionWithoutCurrent($class_id = null, $section_id = null, $student_id = null)
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', "yes");
        $this->db->where('students.id !=', $student_id);
        if ($class_id != null) {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }
        $this->db->order_by('students.id');

        $query = $this->db->get();

        return $query->result_array();
    }

    public function searchByClassSectionCategoryGenderRte(
        $class_id = null,
        $section_id = null,
        $category = null,
        $gender = null,
        $rte = null,
        $subject_group = null
    ) {


        $i = 1;
        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }
        $field_variable = implode(',', $field_var_array);

        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,students.category_id, categories.category,   students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        if ($class_id != null && $class_id != "all") {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }
        if ($category != null) {
            $this->db->where('students.category_id', $category);
        }
        if ($gender != null) {
            $this->db->where('students.gender', $gender);
        }
        if ($rte != null) {
            $this->db->where('students.rte', $rte);
        }
        if ($subject_group != null) {
            $this->db->where('students.subject_group', $subject_group);
        }
        $this->db->order_by('students.id');
        $query = $this->db->get();
        return $query->result_array();
    }


    public function searchAllTC(
        $condition = null,
        $tc_no = null,
        $class_id = null,
        $section_id = null,
        $category = null,
        $gender = null,
        $rte = null
    ) {
        $this->db->distinct()->select('students.id,students.admission_no,students.roll_no,students.admission_date,CONCAT(students.firstname," ",students.lastname) as full_name,students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,students.adhar_no,students.samagra_id,students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.mother_name,students.cast,students.first_admission_class,students.last_studied_class,students.last_studied_class,students.apply_for_tc,students.tc_no,students.cancel_tc_reason,students.note')
            ->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('students.apply_for_tc!=', null);
        // if (!empty($date_of_admission)) {
        //     $this->db->where('students.admission_date', $date_of_admission);
        // }
        if (!empty($condition)) {
            $this->db->where($condition);
        }
        if (!empty($tc_no)) {
            $this->db->where('students.tc_no', $tc_no);
        }
        if ($class_id != null && $class_id != "all") {
            $this->db->where('student_session.class_id', $class_id);
        }
        if (!empty($section_id)) {
            $this->db->where('student_session.section_id', $section_id);
        }
        if (!empty($category)) {
            $this->db->where('students.category_id', $category);
        }
        if (!empty($gender)) {
            $this->db->where('students.gender', $gender);
        }
        if (!empty($rte)) {
            $this->db->where('students.rte', $rte);
        }



        $this->db->order_by('students.apply_for_tc', 'DESC');
        $query = $this->db->get();
        // print_r($this->db->getLastQuery());die;

        return $query->result_array();
    }

    // public function searchFullText($searchterm, $carray = null)
    // {
    //     // print_r($carray);die;
    //     $userdata = $this->customlib->getUserData();
    //     $staff_id = $userdata['id'];


    //     $i = 1;
    //     $custom_fields = $this->customfield_model->get_custom_fields('students', 1);

    //     $field_var_array = array();
    //     if (!empty($custom_fields)) {
    //         foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    //             $tb_counter = "table_custom_" . $i;
    //             array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
    //             $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
    //             $i++;
    //         }
    //     }

    //     $field_variable = implode(',', $field_var_array);

    //     if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
    //         if (!empty($carray)) {

    //             $this->db->where_in("student_session.class_id", $carray);
    //             $sections = $this->teacher_model->get_teacherrestricted_modeallsections($staff_id);
    //             foreach ($sections as $key => $value) {
    //                 $sections_id[] = $value['section_id'];
    //             }
    //             $this->db->where_in("student_session.section_id", $sections_id);
    //         } else {
    //             $this->db->where_in("student_session.class_id", "");
    //         }
    //     }
    //     $this->db->select('classes.id AS `class_id`,students.id,student_session.id as student_session_id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.image,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.dis_reason,students.disable_at,students.apply_for_tc,students.rte,student_session.session_id,' . $field_variable)->from('students');
    //     $this->db->join('student_session', 'student_session.student_id = students.id');
    //     $this->db->join('classes', 'student_session.class_id = classes.id');
    //     $this->db->join('sections', 'sections.id = student_session.section_id');
    //     $this->db->join('categories', 'students.category_id = categories.id', 'left');
    //     $this->db->where('student_session.session_id', $this->current_session);
    //     // $this->db->where('students.is_active', 'yes');
    //     $this->db->group_start();
    //     $this->db->like('CONCAT(students.firstname," ",students.lastname)', $searchterm);
    //     $this->db->or_like('students.guardian_name', $searchterm);
    //     $this->db->or_like('students.adhar_no', $searchterm);
    //     $this->db->or_like('students.samagra_id', $searchterm);
    //     $this->db->or_like('students.roll_no', $searchterm);
    //     $this->db->or_like('students.admission_no', $searchterm);
    //     $this->db->group_end();
    //     $this->db->order_by('students.id');
    //     $query = $this->db->get();
    //     // echo $this->db->last_query();die;
    //     return $query->result_array();
    // }
    public function searchFullText($searchterm, $carray = null)
{
    $userdata = $this->customlib->getUserData();
    $staff_id = $userdata['id'];

    $i = 1;
    $custom_fields = $this->customfield_model->get_custom_fields('students', 1);

    $field_var_array = array();

    if (!empty($custom_fields)) {
        foreach ($custom_fields as $custom_fields_value) {

            $tb_counter = "table_custom_" . $i;

            // alias wrapped with backticks
            $field_var_array[] = $tb_counter . ".field_value AS `" . $custom_fields_value->name . "`";

            $this->db->join(
                "custom_field_values as " . $tb_counter,
                "students.id = " . $tb_counter . ".belong_table_id 
                 AND " . $tb_counter . ".custom_field_id = " . $custom_fields_value->id,
                "left"
            );

            $i++;
        }
    }

    $field_variable = implode(",", $field_var_array);

    if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {

        if (!empty($carray)) {

            $this->db->where_in("student_session.class_id", $carray);

            $sections = $this->teacher_model->get_teacherrestricted_modeallsections($staff_id);

            $sections_id = array();
            foreach ($sections as $value) {
                $sections_id[] = $value['section_id'];
            }

            $this->db->where_in("student_session.section_id", $sections_id);

        } else {
            $this->db->where_in("student_session.class_id", "");
        }
    }

    $this->db->select("
        classes.id AS class_id,
        students.id,
        student_session.id as student_session_id,
        classes.class,
        sections.id AS section_id,
        sections.section,
        students.admission_no,
        students.roll_no,
        students.admission_date,
        students.firstname,
        students.lastname,
        students.relation_tag_id,
        students.image,
        students.mobileno,
        students.email,
        students.state,
        students.city,
        students.pincode,
        students.religion,
        students.dob,
        students.current_address,
        students.permanent_address,
        IFNULL(students.category_id,0) as category_id,
        IFNULL(categories.category,'') as category,
        students.adhar_no,
        students.samagra_id,
        students.bank_account_no,
        students.bank_name,
        students.ifsc_code,
        students.father_name,
        students.guardian_name,
        students.guardian_relation,
        students.guardian_phone,
        students.guardian_address,
        students.is_active,
        students.created_at,
        students.updated_at,
        students.gender,
        students.dis_reason,
        students.disable_at,
        students.apply_for_tc,
        students.rte,
        student_session.session_id
        " . (!empty($field_variable) ? "," . $field_variable : "")
    );

    $this->db->from('students');
    $this->db->join('student_session', 'student_session.student_id = students.id');
    $this->db->join('classes', 'student_session.class_id = classes.id');
    $this->db->join('sections', 'sections.id = student_session.section_id');
    $this->db->join('categories', 'students.category_id = categories.id', 'left');

    $this->db->where('student_session.session_id', $this->current_session);

    $this->db->group_start();
    $this->db->like("CONCAT(students.firstname,' ',students.lastname)", $searchterm, 'both', false);
    $this->db->or_like('students.guardian_name', $searchterm);
    $this->db->or_like('students.adhar_no', $searchterm);
    $this->db->or_like('students.samagra_id', $searchterm);
    $this->db->or_like('students.roll_no', $searchterm);
    $this->db->or_like('students.admission_no', $searchterm);
    $this->db->group_end();

    // prevent duplicate student rows
    $this->db->group_by('students.id');

    $this->db->order_by('students.id');

    $query = $this->db->get();

    return $query->result_array();
}

    // public function admission_report($searchterm, $carray = null, $condition = null)
    // {
    //     $userdata = $this->customlib->getUserData();


    //     $i = 1;
    //     $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
    //     $field_var_array = array();
    //     if (!empty($custom_fields)) {
    //         foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    //             $tb_counter = "table_custom_" . $i;
    //             array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
    //             $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
    //             $i++;
    //         }
    //     }

    //     $field_variable = implode(',', $field_var_array);
    //     if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
    //         if (!empty($carray)) {

    //             $this->db->where_in("student_session.class_id", $carray);
    //         } else {
    //         }
    //     }

    //     $this->db->select('classes.id AS `class_id`,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,student_session.session_id,' . $field_variable)->from('students');
    //     $this->db->join('student_session', 'student_session.student_id = students.id');
    //     $this->db->join('classes', 'student_session.class_id = classes.id');
    //     $this->db->join('sections', 'sections.id = student_session.section_id');
    //     $this->db->join('categories', 'students.category_id = categories.id', 'left');
    //     $this->db->where('student_session.session_id', $this->current_session);
    //     $this->db->where('students.is_active', 'yes');
    //     $this->db->group_start();
    //     $this->db->like('students.firstname', $searchterm);
    //     $this->db->or_like('students.lastname', $searchterm);
    //     $this->db->or_like('students.guardian_name', $searchterm);
    //     $this->db->or_like('students.adhar_no', $searchterm);
    //     $this->db->or_like('students.samagra_id', $searchterm);
    //     $this->db->or_like('students.roll_no', $searchterm);
    //     $this->db->or_like('students.admission_no', $searchterm);
    //     $this->db->group_end();
    //     //$this->db->group_by('students.id');
    //     if ($condition != null) {

    //         $this->db->where($condition);
    //     }

    //     $this->db->order_by('students.id');
    //     $query = $this->db->get();
    //     return $query->result_array();
    // }
    public function admission_report($searchterm, $carray = null, $condition = null)
{
    $userdata = $this->customlib->getUserData();

    $i = 1;
    $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
    $field_var_array = array();

    if (!empty($custom_fields)) {
        foreach ($custom_fields as $custom_fields_value) {

            $tb_counter = "table_custom_" . $i;

            // escape alias name
            $field_var_array[] = $tb_counter . ".field_value AS `" . $custom_fields_value->name . "`";

            $this->db->join(
                "custom_field_values as " . $tb_counter,
                "students.id = " . $tb_counter . ".belong_table_id 
                AND " . $tb_counter . ".custom_field_id = " . $custom_fields_value->id,
                "left"
            );

            $i++;
        }
    }

    $field_variable = implode(",", $field_var_array);

    if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
        if (!empty($carray)) {
            $this->db->where_in("student_session.class_id", $carray);
        }
    }

    $this->db->select("
        classes.id AS class_id,
        students.id,
        classes.class,
        sections.id AS section_id,
        sections.section,
        students.admission_no,
        students.roll_no,
        students.admission_date,
        students.firstname,
        students.lastname,
        students.relation_tag_id,
        students.image,
        students.mobileno,
        students.email,
        students.state,
        students.city,
        students.pincode,
        students.religion,
        students.dob,
        students.current_address,
        students.permanent_address,
        IFNULL(students.category_id,0) AS category_id,
        IFNULL(categories.category,'') AS category,
        students.adhar_no,
        students.samagra_id,
        students.bank_account_no,
        students.bank_name,
        students.ifsc_code,
        students.father_name,
        students.guardian_name,
        students.guardian_relation,
        students.guardian_phone,
        students.guardian_address,
        students.is_active,
        students.created_at,
        students.updated_at,
        students.gender,
        students.rte,
        student_session.session_id
        " . (!empty($field_variable) ? "," . $field_variable : "")
    );

    $this->db->from('students');

    $this->db->join('student_session', 'student_session.student_id = students.id');
    $this->db->join('classes', 'student_session.class_id = classes.id');
    $this->db->join('sections', 'sections.id = student_session.section_id');
    $this->db->join('categories', 'students.category_id = categories.id', 'left');

    $this->db->where('student_session.session_id', $this->current_session);
    $this->db->where('students.is_active', 'yes');

    $this->db->group_start();
    $this->db->like('students.firstname', $searchterm);
    $this->db->or_like('students.lastname', $searchterm);
    $this->db->or_like('students.guardian_name', $searchterm);
    $this->db->or_like('students.adhar_no', $searchterm);
    $this->db->or_like('students.samagra_id', $searchterm);
    $this->db->or_like('students.roll_no', $searchterm);
    $this->db->or_like('students.admission_no', $searchterm);
    $this->db->group_end();

    if ($condition != null) {
        $this->db->where($condition);
    }

    // remove duplicates
    $this->db->group_by('students.id');

    $this->db->order_by('students.id');

    $query = $this->db->get();

    return $query->result_array();
}

    public function student_ratio()
    {



        $i = 1;
        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);


        $this->db->select(' count(*) as total_student, SUM(CASE WHEN `gender` = "Male" THEN 1 ELSE 0 END) AS "male",SUM(CASE WHEN `gender` = "Female" THEN 1 ELSE 0 END) AS "female", classes.class,sections.section, classes.id as class_id, sections.id as section_id')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->join('class_sections', 'class_sections.class_id = classes.id and class_sections.section_id=sections.id', 'inner');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        $this->db->group_by('class_sections.id');
        $this->db->order_by('students.id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function sibling_report($searchterm, $carray = null, $condition = null)
    {
        $userdata = $this->customlib->getUserData();



        $i = 1;
        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);
        if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if (!empty($carray)) {

                $this->db->where_in("student_session.class_id", $carray);
            } else {
                $this->db->where_in("student_session.class_id", "");
            }
        }
        $this->db->select('classes.id AS `class_id`,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name,students.mother_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,student_session.session_id,students.parent_id,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        if ($condition != null) {

            $this->db->where($condition);
        }
        $this->db->group_by('students.admission_no');
        $this->db->order_by('students.id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function sibling_reportsearch($searchterm, $carray = null, $condition = null)
    {


        $userdata = $this->customlib->getUserData();


        $i = 1;
        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);
        if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if (!empty($carray)) {

                $this->db->where_in("student_session.class_id", $carray);
            } else {
                $this->db->where_in("student_session.class_id", "");
            }
        }
        $this->db->select('students.parent_id')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        if ($condition != null) {

            $this->db->where($condition);
        }
        $this->db->group_by('students.parent_id');
        $this->db->group_by('students.admission_no');
        $this->db->order_by('students.father_name');
        $query = $this->db->get();

        //        echo $this->db->last_query();
        //        exit;
        return $query->result_array();
    }

    public function getStudentListBYStudentsessionID($array)
    {
        $array = implode(',', $array);
        $sql = ' SELECT students.* FROM students INNER join (SELECT * FROM `student_session` WHERE `student_session`.`id` IN (' . $array . ')) as student_session on students.id=student_session.student_id';
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function remove($id)
    {
        $this->db->trans_start();

        $sql = "SELECT * FROM `users` WHERE childs LIKE '%," . $id . ",%' OR childs LIKE '" . $id . ",%' OR childs LIKE '%," . $id . "' OR childs = " . $id;
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $result = $query->row();
            $array_slice = explode(',', $result->childs);
            if (count($array_slice) > 1) {
                $arr = array_diff($array_slice, array($id));
                $update = implode(",", $arr);
                $data = array('childs' => $update);

                $this->db->where('id', $result->id);
                $this->db->update('users', $data);
            } else {
                $this->db->where('id', $result->id);
                $this->db->delete('users');
            }
        }

        $this->db->where('id', $id);
        $this->db->delete('students');

        $this->db->where('student_id', $id);
        $this->db->delete('student_session');

        $this->db->where('user_id', $id);
        $this->db->where('role', 'student');
        $this->db->delete('users');
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            return false;
        } else {
            return true;
        }
    }

    public function doc_delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('student_doc');
    }

    public function add($data, $data_setting = array())
    {

        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('students', $data);
            $message = UPDATE_RECORD_CONSTANT . " On students id " . $data['id'];
            $action = "Update";
            $record_id = $insert_id = $data['id'];
            $this->log($message, $record_id, $action);
        } else {
            if (!empty($data_setting)) {

                if ($data_setting['adm_auto_insert']) {
                    if ($data_setting['adm_update_status'] == 0) {
                        $data_setting['adm_update_status'] = 1;
                        $this->setting_model->add($data_setting);
                    }
                }
                $this->db->insert('students', $data);
                $insert_id = $this->db->insert_id();
                $message = INSERT_RECORD_CONSTANT . " On students id " . $insert_id;
                $action = "Insert";
                $record_id = $insert_id;
                $this->log($message, $record_id, $action);

                return $insert_id;
            }
        }
    }

    public function addUpdateAdminApproval($data)
    {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('admin_approvals', $data);
            $message = UPDATE_RECORD_CONSTANT . " On admin approvals id " . $data['id'];
            $action = "Update";
            $record_id = $insert_id = $data['id'];
            $this->log($message, $record_id, $action);
        } else {
            $this->db->insert('admin_approvals', $data);
            $insert_id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On admin approvals id " . $insert_id;
            $action = "Insert";
            $record_id = $insert_id;
            $this->log($message, $record_id, $action);

            return $insert_id;
        }
    }

    public function checkAdminApprovalForFee($student_id, $type, $student_fees_master_id, $fee_groups_feetype_id, $sender_id = NULL)
    {
        $this->db->select('*')->from('admin_approvals');
        $this->db->where('student_id', $student_id);
        $this->db->where('type', $type);
        if (!empty($sender_id)) {
            $this->db->where('sender_id', $sender_id);
        }
        $this->db->where('student_fees_master_id', $student_fees_master_id);
        $this->db->where('fee_groups_feetype_id', $fee_groups_feetype_id);
        $this->db->where('status!=', '3');
        //        $this->db->where("FIND_IN_SET('" . $student_fees_master_id . "', student_fees_master_id)");
        //        $this->db->where("FIND_IN_SET('" . $fee_groups_feetype_id . "', fee_groups_feetype_id)");
        $query = $this->db->get();
        return $query->row_object();
    }

    public function checkAdminApprovalForMarksEntry($exam_subject_id, $sender_id = NULL)
    {
        $this->db->select('*')->from('admin_approvals');
        $this->db->where('value', $exam_subject_id);
        $this->db->where('type', 'marks entry');
        if (!empty($sender_id)) {
            $this->db->where('sender_id', $sender_id);
        }
        $this->db->where('status!=', '3');
        $query = $this->db->get();
        return $query->row_object();
    }

    public function checkApprovalType($student_id, $type)
    {
        $this->db->select('*')->from('admin_approvals');
        $this->db->where('student_id', $student_id);
        $this->db->where('type', $type);
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get();
        return $query->row_object();
    }

    public function checkAdminApprovalForFeeForGroup($student_id, $type, $student_fees_master_id, $fee_groups_feetype_id)
    {
        $this->db->select('*')->from('admin_approvals');
        $this->db->where('student_id', $student_id);
        $this->db->where('type', $type);
        $this->db->where('student_fees_master_id', $student_fees_master_id);
        $this->db->where('fee_groups_feetype_id', $fee_groups_feetype_id);
        $query = $this->db->get();
        return $query->row_object();
    }
    public function getNormalStudentDetail($student_id)
    {
        $this->db->select('*')->from('students');
        $this->db->where('id', $student_id);
        $query = $this->db->get();
        return $query->row_object();
    }

    public function add_student_sibling($data_sibling)
    {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('student_sibling', $data_sibling);
            $message = UPDATE_RECORD_CONSTANT . " On  student sibling id " . $data['id'];
            $action = "Update";
            $record_id = $insert_id = $data['id'];
            $this->log($message, $record_id, $action);
        } else {
            $this->db->insert('student_sibling', $data_sibling);
            $insert_id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On student sibling id " . $insert_id;
            $action = "Insert";
            $record_id = $insert_id;
            $this->log($message, $record_id, $action);

            //return $insert_id;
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
            return $insert_id;
        }
    }

    public function add_student_session($data)
    {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('session_id', $data['session_id']);
        $this->db->where('student_id', $data['student_id']);
        $q = $this->db->get('student_session');
        // print_r($q);die;
        if ($q->num_rows() > 0) {
            // print_r("hello");die;
            $rec = $q->row_array();
            $this->db->where('id', $rec['id']);
            $this->db->update('student_session', $data);
            $message = UPDATE_RECORD_CONSTANT . " On  student session id " . $rec['id'];
            $action = "Update";
            $record_id = $rec['id'];
            $this->log($message, $record_id, $action);
        } else {
            // print_r("hii");die;
            $this->db->insert('student_session', $data);
            $id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On  student session id " . $id;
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
            return true;
        }
    }

    public function update_promoted_student_session($data)
    {
        $this->db->where('class_id', $data['class_id']);
        $this->db->where('section_id', $data['section_id']);
        $this->db->where('student_id', $data['student_id']);
        $q = $this->db->get('student_session');
        if ($q->num_rows() > 0) {
            $this->db->where('class_id', $data['class_id']);
            $this->db->where('section_id', $data['section_id']);
            $this->db->where('student_id', $data['student_id']);
            $this->db->update('student_session', $data);
        }
    }
    public function delete_promoted_student_session($data)
    {

        $this->db->where('class_id', $data['class_id']);
        $this->db->where('section_id', $data['section_id']);
        $this->db->where('student_id', $data['student_id']);
        $this->db->where('session_id', $data['session_id']);
        $q = $this->db->get('student_session');
        if ($q->num_rows() > 0) {
            $this->db->where('class_id', $data['class_id']);
            $this->db->where('section_id', $data['section_id']);
            $this->db->where('student_id', $data['student_id']);
            $this->db->where('session_id', $data['session_id']);
            $this->db->delete('student_session');
        }
    }

    public function add_student_session_update($data)
    {
        $this->db->where('session_id', $data['session_id']);
        $q = $this->db->get('student_session');
        if ($q->num_rows() > 0) {
            $this->db->where('session_id', $data['student_session']);
            // $this->db->where('session_id', $student_session);
            $this->db->update('student_session', $data);
        } else {
            $this->db->insert('student_session', $data);
            return $this->db->insert_id();
        }
    }
    public function get_student_session($data)
    {
        $this->db->select('*')->from('student_session');
        $this->db->where('student_id', $data['student_id']);
        $this->db->where('session_id', $data['session_id']);
        $query = $this->db->get();
        return $query->row_object();
    }

    public function alumni_student_status($data)
    {
        $this->db->where('student_id', $data['student_id']);
        if (isset($data['session_id']) && !empty($data['session_id'])) {
            $this->db->where('session_id', $data['session_id']);
        } else {
            $this->db->where('session_id', $this->current_session);
        }

        $this->db->update('student_session', $data);
    }

    public function adddoc($data)
    {
        $this->db->insert('student_doc', $data);
        return $this->db->insert_id();
    }

    public function read_siblings_students($parent_id)
    {
        $this->db->select('*')->from('students');
        $this->db->where('parent_id', $parent_id);
        $this->db->where('students.is_active', 'yes');
        $query = $this->db->get();
        return $query->result();
    }

    public function getMySiblings($parent_id, $student_id)
    {

        $this->db->select('students.*,classes.id as `class_id`,classes.class,sections.id as `section_id`,sections.section,student_session.session_id as `session_id`')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where_not_in('students.id', $student_id);
        $this->db->where('students.parent_id', $parent_id);
        $this->db->where('students.is_active', 'yes');
        $query = $this->db->get();
        return $query->result();
    }

    public function getAttedenceByDateandClass($date)
    {
        $sql = "SELECT IFNULL(student_attendences.id, 0) as attencence FROM `student_session`left JOIN student_attendences on student_attendences.student_session_id=student_session.id and student_attendences.date=" . $this->db->escape($date) . " and student_attendences.attendence_type_id != 2 where student_session.class_id=7 and student_session.session_id=$this->current_session";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function getLastStudentSessions($student_id, $offset)
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,classes.class,student_session.is_promoted')->from('student_session');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->where('student_session.student_id', $student_id);
        //        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_session.id', 'DESC');
        $this->db->limit(1, $offset);
        $query = $this->db->get();
        return $query->row_object();
    }
    public function getLasttwoStudentSessions($student_id, $offset)
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,classes.class,classes.class_order,classes.subject_order,student_session.is_promoted')->from('student_session');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->where('student_session.student_id', $student_id);
        //        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_session.id', 'DESC');
        $this->db->limit(2, $offset);
        $query = $this->db->get();

        return $query->result_object();
    }

    public function searchCurrentSessionStudents()
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);

        $this->db->order_by('students.firstname', 'asc');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function searchLibraryStudent($class_id = null, $section_id = null)
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,
           IFNULL(libarary_members.id,0) as `libarary_member_id`,
           IFNULL(libarary_members.library_card_no,0) as `library_card_no`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->join('libarary_members', 'libarary_members.member_id = students.id and libarary_members.member_type = "student"', 'left');

        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        if ($class_id != null) {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }
        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function searchNameLike($searchterm)
    {
        $this->db->select('classes.id AS `class_id`,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_email,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,students.app_key,students.parent_app_key,student_session.session_id')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        $this->db->group_start();
        $this->db->like('students.firstname', $searchterm);
        $this->db->or_like('students.lastname', $searchterm);
        $this->db->group_end();
        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function searchGuardianNameLike($searchterm)
    {
        $this->db->select('classes.id AS `class_id`,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.guardian_email,students.rte,student_session.session_id,students.app_key,students.parent_app_key')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        $this->db->group_start();
        $this->db->like('students.guardian_name', $searchterm);

        $this->db->group_end();
        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function searchByClassSectionWithSession($class_id = null, $section_id = null, $session_id = null)
    {
        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);

        $this->db->where('students.is_active', 'yes');
        if ($class_id != null) {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }
        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getPreviousSessionStudent($previous_session_id, $class_id, $section_id)
    {
        $sql = "SELECT student_session.student_id as student_id, student_session.id as current_student_session_id, student_session.class_id as current_session_class_id ,previous_session.id as previous_student_session_id,students.firstname,students.lastname,students.relation_tag_id,students.admission_no,students.roll_no,students.father_name,students.admission_date FROM `student_session` left JOIN (SELECT * FROM `student_session` where session_id=$previous_session_id) as previous_session on student_session.student_id=previous_session.student_id INNER join students on students.id =student_session.student_id where student_session.session_id=$this->current_session and student_session.class_id=$class_id and student_session.section_id=$section_id and students.is_active='yes' ORDER BY students.firstname ASC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function studentGuardianDetails($carray)
    {
        $userdata = $this->customlib->getUserData();

        $this->db->SELECT("students.admission_no,students.firstname,students.mobileno,students.father_phone,students.mother_phone,students.lastname,students.father_name,students.mother_name,students.guardian_name,students.guardian_relation,students.guardian_phone,students.id,classes.class,sections.section");
        $this->db->join("student_session", "student_session.student_id = students.id");
        $this->db->join("classes", "student_session.class_id = classes.id");
        $this->db->join("sections", "student_session.section_id = sections.id");
        $this->db->where("students.is_active", "yes");
        $this->db->where('student_session.session_id', $this->current_session);
        if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {

            if (!empty($carray)) {

                $this->db->where_in("student_session.class_id", $carray);
            } else {
                $this->db->where_in("student_session.class_id", "");
            }
        }
        $query = $this->db->get("students");

        return $query->result_array();
    }

    public function searchGuardianDetails($class_id, $section_id)
    {

        if ($class_id != null && $class_id != "all") {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }

        $this->db->SELECT("students.admission_no,students.firstname,students.lastname,students.relation_tag_id,students.mobileno,students.father_phone,students.mother_phone,students.father_name,students.mother_name,students.guardian_name,students.guardian_relation,students.guardian_phone,students.id,classes.class,sections.section");
        $this->db->join("student_session", "student_session.student_id = students.id");
        $this->db->join("classes", "student_session.class_id = classes.id");
        $this->db->join("sections", "student_session.section_id = sections.id");
        $this->db->where("students.is_active", "yes");
        $this->db->where('student_session.session_id', $this->current_session);
        //$this->db->where(array('student_session.class_id' => $class_id, 'student_session.section_id' => $section_id));
        $query = $this->db->get("students");

        return $query->result_array();
    }

    public function studentAdmissionDetails($carray = null)
    {

        $userdata = $this->customlib->getUserData();
        if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {

            if (!empty($carray)) {

                $this->db->where_in("student_session.class_id", $carray);
            } else {
                $this->db->where_in("student_session.class_id", "");
            }
        }
        $query = $this->db->SELECT("students.firstname,students.lastname,students.is_active, students.mobileno, students.id as sid ,students.admission_no, students.admission_date, students.guardian_name, students.guardian_relation, students.guardian_phone, classes.class, sessions.id, sections.section")->join("student_session", "students.id = student_session.student_id")->join("classes", "student_session.class_id = classes.id")->join("sections", "student_session.section_id = sections.id")->join("sessions", "student_session.session_id = sessions.id")->group_by("students.id")->get("students");

        return $query->result_array();
    }

    public function studentSessionDetails($id)
    {

        $query = $this->db->query("SELECT min(sessions.session) as start , max(sessions.session) as end, min(classes.class) as startclass, max(classes.class) as endclass from sessions join student_session on (sessions.id = student_session.session_id) join classes on (classes.id = student_session.class_id) where student_session.student_id = " . $id);

        return $query->row_array();
    }

    public function searchAdmissionDetails($class_id, $year)
    {

        /* if (!empty($year)) {
          $data = array('year(admission_date)' => $year, 'student_session.class_id' => $class_id);
          } else {
          $data = array('student_session.class_id' => $class_id);
          }
          $query = $this->db->SELECT("students.firstname,students.lastname,students.is_active, students.mobileno, students.id as sid ,students.admission_no, students.admission_date, students.guardian_name, students.guardian_relation, students.guardian_phone, classes.class, sessions.id, sections.section")->join("student_session", "students.id = student_session.student_id")->join("classes", "student_session.class_id = classes.id")->join("sections", "student_session.section_id = sections.id")->join("sessions", "student_session.session_id = sessions.id")->where($data)->group_by("students.id")->get("students"); */

        if (!empty($year)) {
            $this->db->where('year(admission_date)', $year);
            //$data = array('year(admission_date)' => $year);
        }
        if (!empty($class_id) and $class_id != "all") {
            $this->db->where('student_session.class_id', $class_id);
            //$data = array('student_session.class_id' => $class_id);
        }

        $query = $this->db->SELECT("students.firstname,students.lastname,students.relation_tag_id,students.is_active, students.mobileno, students.id as sid ,students.admission_no, students.admission_date, students.guardian_name, students.guardian_relation, students.guardian_phone, classes.class, sessions.id, sections.section")->join("student_session", "students.id = student_session.student_id")->join("classes", "student_session.class_id = classes.id")->join("sections", "student_session.section_id = sections.id")->join("sessions", "student_session.session_id = sessions.id")->get("students");

        return $query->result_array();
    }

    public function admissionYear()
    {

        $query = $this->db->SELECT("distinct(year(admission_date)) as year")->where_not_in('admission_date', array('0000-00-00', '1970-01-01'))->get("students");

        return $query->result_array();
    }

    public function getStudentSession($id)
    {

        $query = $this->db->query("SELECT  max(sessions.id) as student_session_id, max(sessions.session) as session from sessions join student_session on (sessions.id = student_session.session_id)  where student_session.student_id = " . $id);

        return $query->row_array();
    }

    public function valid_student_roll()
    {
        $roll_no = $this->input->post('roll_no');
        $student_id = $this->input->post('studentid');
        $class = $this->input->post('class_id');

        if ($roll_no != "") {

            if (!isset($student_id)) {
                $student_id = 0;
            }

            if ($this->check_rollno_exists($roll_no, $student_id, $class)) {
                $this->form_validation->set_message('check_exists', 'Roll Number should be unique at Class level');
                return false;
            } else {
                return true;
            }
        }
        return true;
    }

    public function check_rollno_exists($roll_no, $student_id, $class)
    {

        if ($student_id != 0) {
            $data = array('students.id != ' => $student_id, 'student_session.class_id' => $class, 'students.roll_no' => $roll_no);
            $query = $this->db->where($data)->join("student_session", "students.id = student_session.student_id")->get('students');
            if ($query->num_rows() > 0) {
                return true;
            } else {
                return false;
            }
        } else {

            $this->db->where(array('class_id' => $class, 'roll_no' => $roll_no));
            $query = $this->db->join("student_session", "students.id = student_session.student_id")->get('students');
            // echo $this->db->last_query();die;
            if ($query->num_rows() > 0) {
                return true;
            } else {
                return false;
            }
        }
    }

    public function gethouselist()
    {

        $query = $this->db->where("is_active", "yes")->get("school_houses");

        return $query->result_array();
    }
    public function gethouseById($id)
    {

        $query = $this->db->where("id", $id)->get("school_houses");

        return $query->row_object();
    }
    public function getSectionById($id)
    {

        $query = $this->db->where("id", $id)->get("sections");

        return $query->row_object();
    }

    public function disableStudent($id, $data)
    {

        $this->db->where("id", $id)->update("students", $data);
    }

    public function getdisableStudent()
    {

        $this->db->select('classes.id AS `class_id`,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,student_session.session_id,dis_reason,dis_note,students.disable_at')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'no');
        $this->db->order_by('students.id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function disablestudentByClassSection($class, $section)
    {

        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender,dis_reason,dis_note,students.disable_at')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', "no");
        $this->db->where('students.disable_at !=', NULL);
        if ($class != null) {
            $this->db->where('student_session.class_id', $class);
        }
        if ($section != null) {
            $this->db->where('student_session.section_id', $section);
        }
        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function disabletudentsByClassSectionAndDisReason($class, $section, $reason)
    {

        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender,dis_reason,dis_note,students.disable_at')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', "no");
        $this->db->where('students.disable_at !=', NULL);
        if ($class != null) {
            $this->db->where('student_session.class_id', $class);
        }
        if ($section != null) {
            $this->db->where('student_session.section_id', $section);
        }
        if ($reason != null) {
            $this->db->where('students.dis_reason', $reason);
        }
        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function disablestudentFullText($searchterm)
    {
        $userdata = $this->customlib->getUserData();
        $this->db->select('classes.id AS `class_id`,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,student_session.session_id,dis_reason,dis_note,students.disable_at')->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'no');
        if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {

            if (!empty($carray)) {

                $this->db->where_in("student_session.class_id", $carray);
            } else {
                $this->db->where_in("student_session.class_id", "");
            }
        } else {
            $this->db->group_start();
            $this->db->like('students.firstname', $searchterm);
            $this->db->or_like('students.lastname', $searchterm);
            $this->db->or_like('students.guardian_name', $searchterm);
            $this->db->or_like('students.adhar_no', $searchterm);
            $this->db->or_like('students.samagra_id', $searchterm);
            $this->db->or_like('students.roll_no', $searchterm);
            $this->db->or_like('students.admission_no', $searchterm);
            $this->db->group_end();
        }
        $this->db->order_by('students.id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getClassSection($id)
    {

        $query = $this->db->SELECT("*")->join("sections", "class_sections.section_id = sections.id")->where("class_sections.class_id", $id)->get("class_sections");
        return $query->result_array();
    }

    public function getStudentClassSection($id, $sessionid)
    {

        $query = $this->db->SELECT("students.firstname,students.id,students.lastname,students.image,student_session.section_id")->join("student_session", "students.id = student_session.student_id")->where("student_session.class_id", $id)->where("student_session.session_id", $sessionid)->where("students.is_active", "yes")->get("students");

        return $query->result_array();
        //SELECT `students`.`firstname`, `students`.`id`, `students`.`lastname`, `students`.`image`, `student_session`.`section_id` FROM `students` JOIN `student_session` ON `students`.`id` = `student_session`.`student_id` WHERE `student_session`.`class_id` = '1' AND `student_session`.`session_id` = '14' AND `students`.`is_active` = 'yes'
    }

    public function getStudentsByArray($array)
    {
        $i = 1;
        $custom_fields = $this->customfield_model->get_custom_fields('students');

        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);

        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,students.guardian_is,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob, students.tc_no ,students.current_address,students.blood_group ,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.cast,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.mother_name,students.updated_at,students.father_name,students.rte,students.gender,students.dis_note,students.note,students.apply_for_tc,students.games_play,students.last_exam_taken,students.paid_school_due,students.total_working_days,students.total_present_days,students.subject_group,students.disable_at,students.last_studied_class,students.is_student_pass,students.first_admission_class,users.id as `user_tbl_id`,users.username,users.password as `user_tbl_password`,users.is_active as `user_tbl_active`,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('users.role', 'student');
        $this->db->where_in('students.id', $array);
        $this->db->order_by('students.id');

        $query = $this->db->get();
        return $query->result();
    }

    public function firstClassName($student_id)
    {
        $query = $this->db->query("SELECT student_session.class_id,classes.class FROM `student_session` LEFT JOIN classes ON classes.id=student_session.class_id WHERE student_session.student_id=" . $student_id . " ORDER BY `student_session`.`id` ASC LIMIT 1");
        return $query->row_array();
    }

    public function get_studentsession($student_session_id)
    {

        $query = $this->db->select('sessions.session')->join("student_session", "sessions.id = student_session.session_id")->where('student_session.id', $student_session_id)->get("sessions");
        return $query->row_array();
    }

    public function check_adm_exists($admission_no)
    {

        $this->db->where(array('admission_no' => $admission_no));
        $query = $this->db->get('students');
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function lastRecord()
    {
        $last_row = $this->db->select('*')->order_by('id', "desc")->limit(1)->get('students')->row();
        return $last_row;
    }

    public function getLastAdmissionNo()
    {
        $this->db->select('adm_last_count')
            ->from("sch_settings")
            ->where("id", 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function updateAdmissionLastCount($lastAdmNoCount)
    {
        $data['adm_last_count'] = $lastAdmNoCount;
        $this->db->where('id', 1);
        $this->db->update('sch_settings', $data);
    }

    public function currentClassSectionById($studentid, $schoolsessionId)
    {
        return $this->db->select('class_id,section_id')->from('student_session')->where('session_id', $schoolsessionId)->where('student_id', $studentid)->get()->row_array();
    }

    public function reportClassSection($class_id = null, $section_id = null)
    {

        $i = 1;

        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }

        $field_variable = implode(',', $field_var_array);

        $this->db->select('classes.id AS `class_id`,student_session.id as student_session_id,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.guardian_relation,students.guardian_phone,students.father_phone,students.mother_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.rte,students.gender,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', "yes");

        if ($class_id != null and $class_id != "all") {
            $this->db->where('student_session.class_id', $class_id);
        }

        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }

        $this->db->group_by('students.id');
        $this->db->order_by('students.admission_no', 'asc');

        $query = $this->db->get();

        return $query->result_array();
    }

    // public function getAllClassSection($class_id = null, $section_id = null)
    // {
       
    //     $where = [];

    //     if ($class_id !== null && $class_id !== 'all') {
    //         if (is_array($class_id)) {
    //             if (in_array(0, $class_id)) {
                  
    //             } else {
                 
    //                 $this->db->where_in('class_id', $class_id);
    //             }
    //         } else {
              
    //             $where['class_id'] = $class_id;
    //         }
    //     }

    //     if ($section_id !== null) {
    //         $where['section_id'] = $section_id;
    //     }

    //     $this->db->select('*')
    //         ->from('class_sections')
    //         ->join('classes', 'class_sections.class_id = classes.id', 'inner')
    //         ->join('sections', 'class_sections.section_id = sections.id', 'inner')
    //         ->order_by('classes.sort_order');

    //     if (!empty($where)) {
    //         $this->db->where($where);
    //     }


    //     return $this->db->get()->result_array();
    // }

    public function getAllClassSection($class_id = null, $section_id = null)
    {
        $this->db->select('*')
            ->from('class_sections')
            ->join('classes', 'class_sections.class_id = classes.id', 'inner')
            ->join('sections', 'class_sections.section_id = sections.id', 'inner')
            ->order_by('class_id', 'ASC');
    
        // ---------- CLASS FILTER ----------
        if (!empty($class_id)) {
    
            // Case: ['all'] or 'all'
            if ($class_id === 'all' || (is_array($class_id) && in_array('all', $class_id))) {
                // Do nothing → fetch all classes
            }
    
            // Case: array of class IDs
            elseif (is_array($class_id)) {
                $this->db->where_in('class_sections.class_id', $class_id);
            }
    
            // Case: single class ID
            else {
                $this->db->where('class_sections.class_id', $class_id);
            }
        }
    
        // ---------- SECTION FILTER ----------
        if (!empty($section_id)) {
            $this->db->where('class_sections.section_id', $section_id);
        }
    
        // Debug query
        // echo $this->db->get_compiled_select(); die;
    
        return $this->db->get()->result_array();
    }

    public function getBillSchemeForStudents($class_id = null)
    {
         //    print_r($class_id);die;
        $session_id = $this->current_session; 

        if ($class_id[0] !== null && $class_id[0] !== 'all') {
        //    print_r('hii');die;

            if (is_array($class_id)) {
                if (!in_array(0, $class_id)) {
                    $this->db->where_in('ss.class_id', $class_id);
                }
            
            } else {
                $this->db->where('ss.class_id', $class_id);
            }
        }

        $this->db->where('ss.session_id', $session_id);

        $this->db->select([
            's.firstname',
            's.admission_no',
            'ss.class_id',
            's.father_name',
            's.rte',
            'se.section',
            'ss.id student_session_id',
            'c.class',
            's.lastname',
            'ft.type as fee_types',
            'g.name as group_names',
            'ft.id as fee_types_id',
            'g.id as groups_id'

        ])
            ->from('students s')
            ->join('student_session ss', 'ss.student_id = s.id', 'inner')
            ->join('student_fees_master sf', 'sf.student_session_id = ss.id', 'inner')
            ->join('fee_session_groups fs', 'fs.id = sf.fee_session_group_id', 'inner')
            ->join('fee_groups g', 'fs.fee_groups_id = g.id', 'inner')
            ->join('fee_groups_feetype fgf', 'fgf.fee_session_group_id = fs.id', 'inner')
            ->join('feetype ft', 'ft.id = fgf.feetype_id', 'inner')
            ->join('classes c', 'c.id = ss.class_id', 'inner')
            ->join('sections se', 'se.id = ss.section_id', 'inner')
            ->where('s.is_active','yes')
            ->group_by('sf.student_session_id')
            ->order_by('c.sort_order,se.id');

        return $this->db->get()->result_array();
    }



    public function student_profile($condition)
    {

        $i = 1;
        $custom_fields = $this->customfield_model->get_custom_fields('students', 1);
        $field_var_array = array();
        if (!empty($custom_fields)) {
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                $tb_counter = "table_custom_" . $i;
                array_push($field_var_array, 'table_custom_' . $i . '.field_value as ' . $custom_fields_value->name);
                $this->db->join('custom_field_values as ' . $tb_counter, 'students.id = ' . $tb_counter . '.belong_table_id AND ' . $tb_counter . '.custom_field_id = ' . $custom_fields_value->id, 'left');
                $i++;
            }
        }
        $field_variable = implode(',', $field_var_array);

        $this->db->distinct('students.admission_no');
        $this->db->select('student_session.transport_fees,students.vehroute_id,vehicle_routes.route_id,vehicle_routes.vehicle_id,transport_route.route_title,vehicles.vehicle_no,hostel_rooms.room_no,vehicles.driver_name,vehicles.driver_contact,hostel.id as `hostel_id`,hostel.hostel_name,room_types.id as `room_type_id`,room_types.room_type ,students.hostel_room_id,student_session.id as `student_session_id`,student_session.fees_discount,classes.id AS `class_id`,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.relation_tag_id,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode , students.note, students.religion, students.cast, school_houses.house_name,   students.dob ,students.current_address, students.previous_school,
            students.guardian_is,students.parent_id,
            students.permanent_address,students.permanent_address_line1,students.category_id,students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name , students.father_pic ,students.height ,students.weight,students.measurement_date, students.mother_pic , students.guardian_pic , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.father_name,students.father_phone,students.blood_group,students.school_house_id,students.father_occupation,students.mother_name,students.mother_phone,students.mother_occupation,students.guardian_occupation,students.gender,students.guardian_is,students.rte,students.guardian_email, users.username,users.password,students.dis_reason,students.dis_note,category,' . $field_variable)->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('hostel_rooms', 'hostel_rooms.id = students.hostel_room_id', 'left');
        $this->db->join('hostel', 'hostel.id = hostel_rooms.hostel_id', 'left');
        $this->db->join('room_types', 'room_types.id = hostel_rooms.room_type_id', 'left');
        $this->db->join('vehicle_routes', 'vehicle_routes.id = students.vehroute_id', 'left');
        $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id', 'left');
        $this->db->join('vehicles', 'vehicles.id = vehicle_routes.vehicle_id', 'left');
        $this->db->join('school_houses', 'school_houses.id = students.school_house_id', 'left');
        $this->db->join('users', 'users.user_id = students.id', 'left');
        $this->db->join('categories', 'categories.id = students.category_id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('users.role', 'student');
        $this->db->where('students.is_active', 'yes');
        /* if ($condition != '') {
          $this->db->where($condition);
          } */

        if (!empty($condition)) {
            $this->db->where($condition);
        }

        $this->db->order_by('students.id', 'desc');
        $query = $this->db->get();

        return $query->result_array();
    }

    public function rtecount($class_id = null, $section_id = null, $session_id = null)
    {
        $where_class = '';
        $where_section = '';

        // --- Classes filter ---
        if (!empty($class_id) && !in_array('0', (array) $class_id) && $class_id != 'all') {
            if (!is_array($class_id))
                $class_id = [$class_id];
            $class_ids_str = implode(',', $class_id);
            $where_class = " AND student_session.class_id IN ($class_ids_str)";
        }
        // If class_id = 0 or "all" → no filter

        // --- Sections filter ---
        if (!empty($section_id) && !in_array('0', (array) $section_id) && $section_id != 'all') {
            if (!is_array($section_id))
                $section_id = [$section_id];
            $section_ids_str = implode(',', $section_id);
            $where_section = " AND student_session.section_id IN ($section_ids_str)";
        }
        // If section_id = 0 or "all" → no filter

        $sql = "SELECT 
classes.id AS class_id,
sections.id AS section_id,
classes.class,
sections.section,
COUNT(students.id) AS total_students,
COUNT(CASE WHEN students.rte = 'Yes' THEN 1 END) AS rte_count,
COUNT(CASE WHEN students.rte != 'Yes' OR students.rte IS NULL THEN 1 END) AS non_rte_count
FROM students
JOIN student_session ON student_session.student_id = students.id
JOIN classes ON student_session.class_id = classes.id
JOIN sections ON student_session.section_id = sections.id
WHERE student_session.session_id = '$session_id'
  AND students.is_active = 'yes'
  $where_class
  $where_section
GROUP BY classes.id, sections.id
";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function bulkdelete($students)
    {
        if (!empty($students)) {

            $this->db->trans_start();
            $student_comma_seprate = implode(', ', $students);
            //delete from students
            $this->db->where_in('id', $students);
            $this->db->delete('students');

            //delete from users
            $this->db->where_in('user_id', $students);
            $this->db->where_in('role', 'student');
            $this->db->delete('users');
            //delete from custom_field_value

            $sql = "DELETE FROM custom_field_values WHERE id IN (select * from (SELECT t2.id as `id` FROM `custom_fields` INNER JOIN custom_field_values as t2 on t2.custom_field_id=custom_fields.id WHERE custom_fields.belong_to='students' and t2.belong_table_id IN (" . implode(', ', $students) . ")) as m2)";

            $query = $this->db->query($sql);

            $sql_parent = "DELETE from users WHERE id in (SELECT id from (SELECT users.*,students.id as `student_id` FROM `users` LEFT JOIN students on users.id= students.parent_id WHERE role ='parent') as a WHERE a.student_id IS NULL)";
            $query = $this->db->query($sql_parent);

            $this->db->trans_complete();

            if ($this->db->trans_status() === false) {
                return false;
            } else {
                return true;
            }
        }
    }

    public function valid_student_admission_no()
    {

        $admission_no = $this->input->post('admission_no');
        $student_id = $this->input->post('studentid');


        if ($admission_no != "") {

            if (!isset($student_id)) {
                $student_id = 0;
            }

            if ($this->check_admission_no_exists($admission_no, $student_id)) {
                $this->form_validation->set_message('check_admission_no_exists', 'Admission No Exists');
                return false;
            } else {
                return true;
            }
        }
        return true;
    }

    public function check_admission_no_exists($admission_no, $student_id)
    {

        if ($student_id != 0) {
            $data = array('students.id != ' => $student_id, 'students.admission_no' => $admission_no);
            $query = $this->db->where($data)->join("student_session", "students.id = student_session.student_id")->get('students');
            if ($query->num_rows() > 0) {
                return true;
            } else {
                return false;
            }
        } else {

            $this->db->where(array('class_id' => $class, 'admission_no' => $admission_no));
            $query = $this->db->join("student_session", "students.id = student_session.student_id")->get('students');

            if ($query->num_rows() > 0) {
                return true;
            } else {
                return false;
            }
        }
    }

    public function search_alumniStudentReport($class_id = null, $section_id = null, $session_id = null)
    {

        $this->db->select('classes.id AS `class_id`,students.id,student_session.id as student_session_id,GROUP_CONCAT(classes.class,"(",sections.section,")") as class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,student_session.session_id')->from('alumni_students');

        $this->db->join('students', 'students.id = alumni_students.student_id');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.is_alumni', 1);
        $this->db->where('students.is_active', "yes");
        if ($class_id != null) {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }
        if ($session_id != null) {
            $this->db->where('student_session.session_id', $session_id);
        }
        $this->db->group_by('students.id');
        $this->db->order_by('students.admission_no', 'asc');

        $query = $this->db->get();

        return $query->result_array();
    }

    public function search_alumniStudentbyAdmissionNoReport($searchterm, $carray)
    {

        $userdata = $this->customlib->getUserData();
        $staff_id = $userdata['id'];





        if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if (!empty($carray)) {

                $this->db->where_in("student_session.class_id", $carray);
                $sections = $this->teacher_model->get_teacherrestricted_modeallsections($staff_id);
                foreach ($sections as $key => $value) {
                    $sections_id[] = $value['section_id'];
                }
                $this->db->where_in("student_session.section_id", $sections_id);
            } else {
                $this->db->where_in("student_session.class_id", "");
            }
        }
        $this->db->select('classes.id AS `class_id`,students.id,student_session.id as student_session_id,GROUP_CONCAT(classes.class,"(",sections.section,")") as class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,student_session.session_id')->from('alumni_students');

        $this->db->join('students', 'students.id = alumni_students.student_id');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        $this->db->where('student_session.is_alumni', '1');
        $this->db->group_start();
        $this->db->like('students.admission_no', $searchterm);
        $this->db->group_end();
        $this->db->group_by('students.id');
        $this->db->order_by('students.id');

        $query = $this->db->get();

        return $query->result_array();
    }

    public function getParentList()
    {
        $sql = "SELECT students.*,users.username,users.password,users.role,users.is_active FROM `students` INNER JOIN users on users.id = students.parent_id WHERE parent_id != 0 GROUP BY parent_id";

        $query = $this->db->query($sql);
        $parents = $query->result();

        return $parents;
    }

    public function count_classteachers($class_id, $section_id)
    {

        // $sql = "SELECT * FROM `subject_timetable` WHERE 1 and `class_id`=".$class_id." and `section_id`=".$section_id." ";
        // $query = $this->db->query($sql);
        // $count_classteachers = $query->result();

        $sql = "SELECT staff.id FROM `subject_timetable` JOIN `subject_group_subjects` ON `subject_timetable`.`subject_group_subject_id` = `subject_group_subjects`.`id`inner JOIN subjects on subject_group_subjects.subject_id = subjects.id INNER JOIN staff on staff.id=subject_timetable.staff_id   WHERE staff.is_active='1' and `subject_timetable`.`class_id` = " . $class_id . " AND `subject_timetable`.`section_id` = " . $section_id . "  AND `subject_timetable`.`session_id` = " . $this->current_session;

        $query = $this->db->query($sql);
        $count = $query->result();
        //echo "<pre>"; print_r($count); echo "<pre>";die;

        $teacher = array();
        if (!empty($count)) {
            foreach ($count as $key => $value) {
                $teacher[$value->id] = $value->id;
            }
        }

        return count($teacher);
        die;
    }

    public function add_student_custom_field_value($student_id, $custom_data)
    {
        if (!empty($custom_data) and trim($student_id) != "") {
            foreach ($custom_data as $k => $v) {
                $this->db->insert('custom_field_values', array(
                    'belong_table_id' => $student_id,
                    'custom_field_id' => $k,
                    'field_value' => $v
                ));
            }
        }
    }

    public function getReligion()
    {
        $query = $this->db->select('*')->from('religion')->get();
        return $query->result_array();
    }

    public function countStudentInSection($sessionId, $classId, $sectionId)
    {
        $query = $this->db->select('count(*) as stud_count')->from('student_session')
            ->where('session_id', $sessionId)
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->get();
        $result = $query->result_array();
        if (!empty($result)) {
            return $result[0]['stud_count'];
        } else {
            return 0;
        }
    }

    public function countStudentInHouse($sessionId, $classId, $sectionId, $houseId)
    {
        $query = $this->db->select('count(*) as stud_count')->from('student_session ss')
            ->join('students s', 's.id = ss.student_id', 'inner')
            ->where('ss.session_id', $sessionId)
            ->where('ss.class_id', $classId)
            ->where('ss.section_id', $sectionId)
            ->where('s.school_house_id', $houseId)
            ->get();
        $result = $query->result_array();
        if (!empty($result)) {
            return $result[0]['stud_count'];
        } else {
            return 0;
        }
    }

    public function getRelationTag()
    {
        $query = $this->db->select('*')->from('relation_tag')
            ->where('is_active', 1)
            ->get();
        return $query->result_array();
    }

    public function getTotalWorkingDays($student_session_id)
    {
        return $this->db->select('COUNT(*) as total')->from('student_attendences')
            ->where('student_session_id=', $student_session_id)
            ->get()->row_array()['total'];
    }

    public function getTotalPresentDay($student_session_id)
    {
        return $this->db->select('COUNT(*) as total')->from('student_attendences')
            ->where('attendence_type_id=', 1)
            ->where('student_session_id=', $student_session_id)
            ->get()->row_array()['total'];
    }

    public function getClassIdByAdmissionNo($admission_no){
        $query = $this->db->select('ss.class_id')->from('students s')
        ->join('student_session ss', 's.id = ss.student_id', 'inner')
        ->where('s.dis_reason', '1')
        ->where('s.is_active', 'no')
        ->where('ss.session_id', $this->current_session )
        ->where('s.admission_no' , $admission_no)
        ->get();
        $result = $query->result_array();
        return $result;

    }

    public function getStudentIdByAdmissionNo($admission_no){
        $query = $this->db->select('s.id')->from('students s')
        ->where('s.admission_no', $admission_no)
        ->get();
        $result = $query->result_array();
        return $result;


    }

    
    public function searchForAssignIncidents($class_id, $section_id)
    {

        if ($class_id != null && $class_id != "all") {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }

        $this->db->SELECT("students.admission_no,students.firstname,students.lastname,students.relation_tag_id,students.mobileno,students.father_phone,students.mother_phone,students.father_name,students.mother_name,students.guardian_name,students.guardian_relation,students.guardian_phone,students.id,students.gender,classes.class,sections.section,student_session.id as stu_session_id");
        $this->db->join("student_session", "student_session.student_id = students.id");
        $this->db->join("classes", "student_session.class_id = classes.id");
        $this->db->join("sections", "student_session.section_id = sections.id");
        $this->db->where("students.is_active", "yes");
        $this->db->where('student_session.session_id', $this->current_session);
        //$this->db->where(array('student_session.class_id' => $class_id, 'student_session.section_id' => $section_id));
        $query = $this->db->get("students");

        return $query->result_array();
    }



    public function getincidents()
    {


        $sql = " SELECT * FROM incidents WHERE status=1";

        $data = $this->db->query($sql);

        $result = $data->result();
        return $result;

    }

    public function add_incident()
    {
        // print_r($_POST);die;
        // print_r("hiegrwjgfdj");die;
        $title = $this->input->post('title');
        $description = $this->input->post('description');
        $status = $this->input->post('status');
        // print_r($title);die;

        $data = [
            'title' => $title,
            'description' => $description,
            'status' => $status
        ];

        if (empty($data)) {
            return;
        } else {

            $result = $this->db->insert('incidents', $data);
        }
        //    print_r($result);die;
        return $result;
        // print_r($status);die;
    }

    public function update($id)
    {

        // print_r($id);die;
        $data = [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'status' => $this->input->post('status')
        ];


        $this->db->where('id', $id);
        $result = $this->db->update('incidents', $data);

        //    $result=false;
        return $result;
        //    print_r($result);die;

    }

    public function assign_incidents_tostudents()
    {

        $student_id = $this->input->post('student_id');
        $incident_title = $this->input->post('incident_title');
        $incident_text = $this->input->post('incident_text');

        // print_r($incident_title);die;
        $img_name = "";

        if (!empty($_FILES['incident_file']['name'])) {

            $fileInfo = pathinfo($_FILES["incident_file"]["name"]);
            $extension = strtolower($fileInfo['extension']);

            // VALID file types (optional but recommended)
            $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt'];
            if (!in_array($extension, $allowed)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid file type'
                ]);
                return;
            }

            // Correct file name
            $img_name = $student_id . "_" . time() . "." . $extension;

            $upload_path = FCPATH . "uploads/incident_doc/";

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            if (move_uploaded_file($_FILES["incident_file"]["tmp_name"], $upload_path . $img_name)) {
                $image = "uploads/incident_doc/" . $img_name;
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Upload failed'
                ]);
                return;
            }
        }


        $stu_session_id = $this->input->post('stu_session_id');

        $user = $this->session->userdata('admin');

        $user_id = $user['id'];
        $user_role = $user['roles'];  // array
        $user_role_string = implode(',', array_keys($user_role));

        $username = $user['username'];
        // print_r($username);die;


        $data = [
            'stu_id' => $student_id,
            'stu_session_id' => $stu_session_id,
            'inc_title' => $incident_title,
            'inc_description' => $incident_text,
            'upload_file' => $img_name,
            'assigned_by' => $user_id,
            'assigned_user_role' => $user_role_string,
            'assigned_username' => $username
        ];
        // print_r($data);die;
        $this->db->insert('incidents_assigned_students', $data);

        if ($this->db->affected_rows() > 0) {
            return ['status' => true, 'msg' => 'Inserted', 'id' => $this->db->insert_id()];
        } else {
            return ['status' => false, 'msg' => 'DB insert failed'];
        }

    }

    // public function get_students_marks($id)
    // {
    //     $current_session = $this->setting_model->getCurrentSession();
    //     $previous_data = $this->db->query(" SELECT * FROM student_session WHERE student_id = ? AND session_id < ? ORDER BY session_id DESC LIMIT 1", [$id, $current_session]);

    //     $session_id = $previous_data->row();
      
    //     $previous_session = $this->db->query("SELECT session from sessions WHERE id='" . $session_id->session_id . "'")->row();

    //     $previous_date = $previous_session->session;


    //     $previous_query = $this->db->query("SELECT id FROM `exam_group_class_batch_exam_students` WHERE `student_session_id` = '" . $session_id->id . "' ORDER BY `exam_group_class_batch_exam_id` DESC");

    //     $previous_qq = $previous_query->result_array();
       
    //     $ids = array_column($previous_qq, 'id');         // e.g. [12,34,45]
    //     $id_list = !empty($ids) ? implode(',', $ids) : '0';


    //     // $previous_marks=$this->db->query("SELECT *, GROUP_CONCAT(CONCAT(A.name, ': ', eger.get_marks) SEPARATOR ', ') AS subject_marks
    //     //  FROM exam_group_exam_results eger 
    //     //  LEFT JOIN exam_group_class_batch_exam_subjects sub ON sub.id = eger.`exam_group_class_batch_exam_subject_id`
    //     //   left join subjects as A on A.id=sub.subject_id 
    //     //   left join exam_group_class_batch_exams as B On B.id = sub.exam_group_class_batch_exams_id 
    //     //   WHERE exam_group_class_batch_exam_student_id IN ($id_list) AND B.timeline_id=1
    //     //    GROUP BY exam_group_class_batch_exam_student_id");

    //     $previous_marks = $this->db->query("
    //     SELECT 
    //    *,
    //     GROUP_CONCAT(
    //         CONCAT(
    //             A.name, ': ',
    //             eger.get_marks, '/',
    //             sub.max_marks
    //         )
    //         SEPARATOR ', '
    //     ) AS subject_marks
    //       FROM exam_group_exam_results eger
    //     LEFT JOIN exam_group_class_batch_exam_subjects sub 
    //     ON sub.id = eger.exam_group_class_batch_exam_subject_id
    //     LEFT JOIN subjects A 
    //     ON A.id = sub.subject_id
    //     LEFT JOIN exam_group_class_batch_exams B 
    //      ON B.id = sub.exam_group_class_batch_exams_id
    //     WHERE 
    //     exam_group_class_batch_exam_student_id IN ($id_list)
    //     AND B.timeline_id = 1
    //     GROUP BY 
    //     eger.exam_group_class_batch_exam_student_id,
    //     B.id
    //     ");

    //     //    print_r($a->result());die;
    //     $previous_year_results = $previous_marks->result_array();


    //     // $current_session = $this->setting_model->getCurrentSession();

    //     $current_data = $this->db->query("SELECT *  FROM `student_session` WHERE `student_id`='" . $id . "'  
    //     AND session_id='" . $current_session . "'");


    //     //    print_r($current_data->row());die;


    //     //  print_r($current_date);die;

    //     $c_session_data = $current_data->row();

    //     $current_session = $this->db->query("SELECT session from sessions WHERE id='" . $c_session_data->session_id . "'")->row();

    //     $current_date = $current_session->session;

    //     $current_query = $this->db->query("SELECT id FROM `exam_group_class_batch_exam_students`
    //      WHERE `student_session_id` = '" . $c_session_data->id . "' ORDER BY `exam_group_class_batch_exam_id` DESC");
    //     //    print_r($current_session);die;
    //     //  print_r($current_query->result());die;



    //     $current_qq = $current_query->result_array();



    //     $current_ids = array_column($current_qq, 'id');         // e.g. [12,34,45]
    //     $current_id_list = !empty($current_ids) ? implode(',', $current_ids) : '0';

    //     //    print_r($current_id_list);die;

    //     // print_r($current_query->result());die;

    //     //  $current_query2=$this->db->query("SELECT *, GROUP_CONCAT(CONCAT(A.name, ': ', eger.get_marks) SEPARATOR ', ') AS subject_marks
    //     //   FROM exam_group_exam_results eger 
    //     //  LEFT JOIN exam_group_class_batch_exam_subjects sub ON sub.id = eger.`exam_group_class_batch_exam_subject_id` 
    //     //  left join subjects as A on A.id=sub.subject_id 
    //     //  left join exam_group_class_batch_exams as B On B.id = sub.exam_group_class_batch_exams_id 
    //     //  WHERE exam_group_class_batch_exam_student_id IN ($current_id_list) AND B.timeline_id=1
    //     //  GROUP BY exam_group_class_batch_exam_student_id");
    //     $current_query2 = $this->db->query("
    //     SELECT 
    //       *,
    //      GROUP_CONCAT(
    //         CONCAT(
    //             A.name, ': ',
    //             eger.get_marks, '/',
    //             sub.max_marks
    //         )
    //         SEPARATOR ', '
    //        ) AS subject_marks
    //        FROM exam_group_exam_results eger
    //        LEFT JOIN exam_group_class_batch_exam_subjects sub 
    //        ON sub.id = eger.exam_group_class_batch_exam_subject_id
    //        LEFT JOIN subjects A 
    //        ON A.id = sub.subject_id
    //        LEFT JOIN exam_group_class_batch_exams B 
    //        ON B.id = sub.exam_group_class_batch_exams_id
    //        WHERE 
    //        exam_group_class_batch_exam_student_id IN ($current_id_list)
    //        AND B.timeline_id = 1
    //        GROUP BY 
    //       eger.exam_group_class_batch_exam_student_id,
    //       B.id
    //      ");

    //     // print_r($current_query2->query());die;
    //     // echo "<pre>";
    //     //    print_r($current_query2->result_array());die;

    //     $current_year_results = $current_query2->result_array();

    //     //   print_r($current_marks);die;
    //     return [
    //         "previous_year" => $previous_year_results,
    //         "current_year" => $current_year_results,
    //         "previous_date" => $previous_date,
    //         "current_date" => $current_date
    //     ];



    // }

    public function get_students_marks($id)
{
    $current_session_id = $this->setting_model->getCurrentSession();

    /* ---------------- PREVIOUS SESSION ---------------- */

    $previous_date = '';
    $previous_year_results = [];

    $previous_data = $this->db->query(
        "SELECT * FROM student_session 
        WHERE student_id = ? AND session_id < ? 
        ORDER BY session_id DESC LIMIT 1",
        [$id, $current_session_id]
    );

    $session_id = $previous_data->row();

    if (!empty($session_id)) {

        // previous session name
        $previous_session = $this->db->query(
            "SELECT session FROM sessions WHERE id = ?",
            [$session_id->session_id]
        )->row();

        if (!empty($previous_session)) {
            $previous_date = $previous_session->session;
        }

        // exam ids
        $previous_query = $this->db->query(
            "SELECT id 
            FROM exam_group_class_batch_exam_students 
            WHERE student_session_id = ? 
            ORDER BY exam_group_class_batch_exam_id DESC",
            [$session_id->id]
        );

        $previous_qq = $previous_query->result_array();

        $ids = array_column($previous_qq, 'id');
        $id_list = !empty($ids) ? implode(',', $ids) : '0';

        // marks
        $previous_marks = $this->db->query("
            SELECT
            B.id as exam_id,
            GROUP_CONCAT(
                CONCAT(A.name, ': ', eger.get_marks, '/', sub.max_marks)
                SEPARATOR ', '
            ) AS subject_marks,
            B.exam

            FROM exam_group_exam_results eger

            LEFT JOIN exam_group_class_batch_exam_subjects sub
            ON sub.id = eger.exam_group_class_batch_exam_subject_id

            LEFT JOIN subjects A
            ON A.id = sub.subject_id

            LEFT JOIN exam_group_class_batch_exams B
            ON B.id = sub.exam_group_class_batch_exams_id

            WHERE exam_group_class_batch_exam_student_id IN ($id_list)
            AND B.timeline_id = 1

            GROUP BY eger.exam_group_class_batch_exam_student_id, B.id
        ");

        $previous_year_results = $previous_marks->result_array();
    }

    /* ---------------- CURRENT SESSION ---------------- */

    $current_year_results = [];
    $current_date = '';

    $current_data = $this->db->query(
        "SELECT * FROM student_session 
        WHERE student_id = ? AND session_id = ?",
        [$id, $current_session_id]
    );

    $c_session_data = $current_data->row();

    if (!empty($c_session_data)) {

        // session name
        $current_session = $this->db->query(
            "SELECT session FROM sessions WHERE id = ?",
            [$c_session_data->session_id]
        )->row();

        if (!empty($current_session)) {
            $current_date = $current_session->session;
        }

        // exam ids
        $current_query = $this->db->query(
            "SELECT id 
            FROM exam_group_class_batch_exam_students
            WHERE student_session_id = ?
            ORDER BY exam_group_class_batch_exam_id DESC",
            [$c_session_data->id]
        );

        $current_qq = $current_query->result_array();

        $current_ids = array_column($current_qq, 'id');
        $current_id_list = !empty($current_ids) ? implode(',', $current_ids) : '0';

        // marks
        $current_query2 = $this->db->query("
            SELECT
            B.id as exam_id,
            GROUP_CONCAT(
                CONCAT(A.name, ': ', eger.get_marks, '/', sub.max_marks)
                SEPARATOR ', '
            ) AS subject_marks,
            B.exam

            FROM exam_group_exam_results eger

            LEFT JOIN exam_group_class_batch_exam_subjects sub
            ON sub.id = eger.exam_group_class_batch_exam_subject_id

            LEFT JOIN subjects A
            ON A.id = sub.subject_id

            LEFT JOIN exam_group_class_batch_exams B
            ON B.id = sub.exam_group_class_batch_exams_id

            WHERE exam_group_class_batch_exam_student_id IN ($current_id_list)
            AND B.timeline_id = 1

            GROUP BY eger.exam_group_class_batch_exam_student_id, B.id
        ");

        $current_year_results = $current_query2->result_array();
    }

    /* ---------------- RETURN DATA ---------------- */

    return [
        "previous_year" => $previous_year_results,
        "current_year"  => $current_year_results,
        "previous_date" => $previous_date,
        "current_date"  => $current_date
    ];
}


    public function get_behaviour_records($id)
    {
        // print_r($id);die;

        $sql = "SELECT * FROM incidents_assigned_students WHERE stu_id='" . $id . "'";

        $result = $this->db->query($sql)->result_array();
        // echo "<pre>";
        // print_r($result);die;

        return $result;
    }

    public function idcardreport($from_date, $to_date, $search)
    {
        // Enable errors (dev only)
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
    
        // Prepare datetime range (best practice)
        $from = $from_date . ' 00:00:00';
        $to   = date('Y-m-d H:i:s', strtotime($to_date . ' +1 day'));
    
        if ($search === 'student') {
    
            $session = $this->setting_model->getCurrentSession();
    
            $sql = "
                SELECT 
                    A.*,
                    E.admission_no AS admission_no,
                    A.id AS id,
                    E.firstname AS firstname,
                    E.lastname AS lastname,
                    C.class AS class,
                    D.section AS section
                FROM student_id_cards A
                JOIN student_session B ON B.student_id = A.student_id
                LEFT JOIN classes C ON C.id = B.class_id
                LEFT JOIN sections D ON D.id = B.section_id
                LEFT JOIN students E ON E.id = A.student_id
                WHERE 
                    B.session_id = ?
                    AND A.created_at >= ?
                    AND A.created_at < ?
            ";
    
            return $this->db->query($sql, [$session, $from, $to])->result_array();
    
        } else { // STAFF
    
            $sql = "
                SELECT
                    s.employee_id AS admission_no,
                    s.id AS staff_id,
                    i.id id,
                    s.name AS firstname,
                    s.surname AS lastname,
                    i.created_at AS created_at,
                    d.designation,
                    i.received_at,
                    i.id_status
                FROM student_id_cards i
                JOIN staff s ON s.id = i.staff_id
                LEFT JOIN staff_designation d ON d.id = s.designation
                WHERE
                    i.created_at >= ?
                    AND i.created_at < ?
            ";
    
            return $this->db->query($sql, [$from, $to])->result_array();
        }
    }
    
    public function update_idcard_status()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');

        $this->db->where('id', $id);
        $this->db->update('student_id_cards', [
            'id_status' => $status,
            'received_at' => date('Y-m-d')
        ]);

        return $this->db->affected_rows() > 0;
    }


    public function get_previous_img($id)
    {
        $sql="SELECT * FROM students WHERE id='".$id."'";
        $data=$this->db->query($sql);

        $result=$data->row();

        return $result;
    }

    public function get_icici_deposite_details($merchantTxnNo){
        $query = $this->db->select('*')->from('payment_transactions p')
        ->where('p.merchant_txn_no', $merchantTxnNo)
        ->get();
        $result = $query->result();
        return $result;
    
    }
    
    public function get_deposite_details($student_fees_master_id , $fee_groups_feetype_id){
        $query = $this->db->select('*')->from('student_fees_deposite s')
        ->where(['s.student_fees_master_id' => $student_fees_master_id , 's.fee_groups_feetype_id' => $fee_groups_feetype_id])
        ->get();
        $result = $query->result();
        return $result;
    
    }

    public function updateAdmissionEnquiryStatus($enq_id = '')
    {
        $this->db->where('id', $enq_id);
        $q = $this->db->get('enquiry');
        // print_r($q->num_rows());die;
        if ($q->num_rows() > 0) {
            $this->db->where('id', $enq_id);
            $this->db->update('enquiry', [
                'admission_status' => '1'
            ]);
        }
    }
    public function update_admission_details($student_id, $studentData)
    {
        // print_r($studentData);die;
        $this->db->where('id', $student_id);
        $result = $this->db->update('students', $studentData);
        return $result;

    }

    public function addRequestdData($data)
    {
        if ($this->db->insert('requested_tc_details', $data)) {
            return true;
        } else {
            return false;
        }
    }
    public function getApprovalRequestedData($ids)
    {
        $query = $this->db->select('*')->from('admin_approvals a')
            ->where_in('a.id', $ids)
            ->get();
        $result = $query->result();
        return $result;
    }

    public function getTcRequestedDataByStudents($student_ids)
    {
        return $this->db->select('*')
            ->from('requested_tc_details')
            ->where_in('student_id', $student_ids)
            ->get()
            ->result();
    }

    public function deleteTcRequested($ids)
    {
        if (!is_array($ids)) {
            $ids = [$ids];
        }

        $this->db->where_in('id', $ids);
        $this->db->delete('requested_tc_details');
    }
  
}