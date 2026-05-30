<?php

class Database {

    private $host = "db.ymtsindia.in";
    private $username = "ymts";
    private $password = "Takeoff@123";
    private $database = "node_thesynergysoft";
    private $DbCon;

    public function connect() {
        $con = new mysqli($this->host, $this->username, $this->password, $this->database);
        $con->set_charset('utf8mb4');
        if ($con) {
            $this->DbCon = $con;
            $this->DbCon->set_charset('utf8mb4');
            return true;
        } else {
            return false;
        }
    }

    public function select($table, $row = "*", $where = null, $order = null) {
        $query = 'SELECT ' . $row . ' FROM ' . $table;
        if ($where != null) {
            $query .= ' WHERE ' . $where;
        }
        if ($order != null) {
            $query .= ' ORDER BY ';
        }
        //echo $query;exit;
        $Result = $this->DbCon->query($query);
        return $Result;
    }

    public function insert($table, $insert_data) {
        $insert = " INSERT INTO " . $table;
        $i = 0;
        foreach ($insert_data as $key => $val) {
            $col[$i] = "$key";
            $value[$i] = '"' . mysqli_real_escape_string($this->DbCon, $val) . '"';
            $i++;
        }
        $column = implode(',', $col);
        $value = implode(',', $value);
        $insert .= " (" . $column . " ) ";
        $insert .= ' VALUES (' . $value . ')';
        // if($table=='transaction_master_request_log'){
        //    echo $insert;exit;
        //}
        $ins = $this->DbCon->query($insert);
        if ($ins) {
            return true;
        } else {
            return false;
        }
//		if($row!=null){
//			$insert.=" (". $row." ) ";
//		}
//		for($i=0; $i<count($value); $i++){
//			if(is_string($value[$i])){
//				$value[$i]= '"'. mysqli_real_escape_string($this->DbCon,$value[$i]) . '"';
//			}
//		}
//		$value=implode(',',$value);
//		$insert.=' VALUES ('.$value.')';
//                //echo $insert;exit;
//		$ins=$this->DbCon->query($insert);
//		if($ins){
//			return true;
//		}else{
//			return false;
//		}
    }

    public function delete($table, $where = null) {
        if ($where == null) {
            $delete = "DELETE " . $table;
        } else {
            $delete = "DELETE  FROM " . $table . " WHERE " . $where;
        }
        $del = $this->DbCon->query($delete);
        if ($del) {
            return true;
        } else {
            return false;
        }
    }

    public function update($table, $rows, $where_cond) {
        // Parse the where values
        // even values (including 0) contain the where rows
        // odd values contain the clauses for the row
        $i = 0;
        foreach ($where_cond as $key => $val) {
            $where[$i] = $key . "='" . $val . "'";
            $i++;
        }
        $where = implode(" AND ", $where);


        $update = 'UPDATE ' . $table . ' SET ';
        $keys = array_keys($rows);
        for ($i = 0; $i < count($rows); $i++) {
            if (is_string($rows[$keys[$i]])) {
                $update .= $keys[$i] . '="' . $rows[$keys[$i]] . '"';
            } else {
                $update .= $keys[$i] . '=' . $rows[$keys[$i]];
            }

            // Parse to add commas
            if ($i != count($rows) - 1) {
                $update .= ',';
            }
        }
        $update .= ' WHERE ' . $where;
        $query = $this->DbCon->query($update);
        if ($query) {
            return true;
        } else {
            return false;
        }
    }

    public function get_student_data($session_id, $student_id) {
        $query = "SELECT `student_session`.`transport_fees`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`vehroute_id`, `vehicle_routes`.`route_id`, `vehicle_routes`.`vehicle_id`, `transport_route`.`route_title`, `vehicles`.`vehicle_no`, `hostel_rooms`.`room_no`, `vehicles`.`driver_name`, `vehicles`.`driver_contact`, `hostel`.`id` as `hostel_id`, `hostel`.`hostel_name`, `room_types`.`id` as `room_type_id`, `room_types`.`room_type`, `students`.`hostel_room_id`, `student_session`.`id` as `student_session_id`, `student_session`.`fees_discount`, `classes`.`id` AS `class_id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`note`, `students`.`religion`, `students`.`cast`, `school_houses`.`house_name`, `students`.`dob`, `students`.`current_address`, `students`.`previous_school`, `students`.`guardian_is`, `students`.`parent_id`, `students`.`permanent_address`, `students`.`category_id`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`guardian_name`, `students`.`father_pic`, `students`.`height`, `students`.`weight`, `students`.`measurement_date`, `students`.`mother_pic`, `students`.`guardian_pic`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`father_phone`, `students`.`blood_group`, `students`.`school_house_id`, `students`.`father_occupation`, `students`.`mother_name`, `students`.`mother_phone`, `students`.`mother_occupation`, `students`.`guardian_occupation`, `students`.`gender`, `students`.`guardian_is`, `students`.`rte`, `students`.`guardian_email`, `users`.`username`, `users`.`password`, `students`.`dis_reason`, `students`.`dis_note`, `students`.`disable_at`, `students`.`relation_tag_id`, `students`.`student_salutation`, `students`.`father_salutation`, `students`.`mother_salutation`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`account_holder_name`, `students`.`father_annual_income`, `enquiry`.`enquiry_no`, `students`.`current_address_line1`, `students`.`current_address_line2`, `students`.`current_address_state`, `students`.`current_address_city`, `students`.`current_address_ward`, `students`.`current_address_pincode`, `students`.`permanent_address_line1`, `students`.`permanent_address_line2`, `students`.`permanent_address_state`, `students`.`permanent_address_city`, `students`.`permanent_address_ward`, `students`.`permanent_address_pincode`, `current_cities`.`city_name` as `current_address_city_name`, `current_wards`.`ward_name` as `current_address_ward_name`, `current_states`.`state_name` as `current_address_state_name`, `permanent_cities`.`city_name` as `permanent_address_city_name`, `permanent_wards`.`ward_name` as `permanent_address_ward_name`, `permanent_states`.`state_name` as `permanent_address_state_name` FROM `students` JOIN `student_session` ON `student_session`.`student_id` = `students`.`id` JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` JOIN `sections` ON `sections`.`id` = `student_session`.`section_id` LEFT JOIN `hostel_rooms` ON `hostel_rooms`.`id` = `students`.`hostel_room_id` LEFT JOIN `hostel` ON `hostel`.`id` = `hostel_rooms`.`hostel_id` LEFT JOIN `room_types` ON `room_types`.`id` = `hostel_rooms`.`room_type_id` LEFT JOIN `vehicle_routes` ON `vehicle_routes`.`id` = `students`.`vehroute_id` LEFT JOIN `transport_route` ON `vehicle_routes`.`route_id` = `transport_route`.`id` LEFT JOIN `vehicles` ON `vehicles`.`id` = `vehicle_routes`.`vehicle_id` LEFT JOIN `school_houses` ON `school_houses`.`id` = `students`.`school_house_id` LEFT JOIN `users` ON `users`.`user_id` = `students`.`id` LEFT JOIN `enquiry` ON `enquiry`.`id` = `students`.`enquiry_id` LEFT JOIN `cities` `current_cities` ON `current_cities`.`id` = `students`.`current_address_city` LEFT JOIN `cities` `permanent_cities` ON `permanent_cities`.`id` = `students`.`permanent_address_city` LEFT JOIN `states` `current_states` ON `current_states`.`id` = `students`.`current_address_state` LEFT JOIN `states` `permanent_states` ON `permanent_states`.`id` = `students`.`permanent_address_state` LEFT JOIN `wards` `current_wards` ON `current_wards`.`id` = `students`.`current_address_ward` LEFT JOIN `wards` `permanent_wards` ON `permanent_wards`.`id` = `students`.`permanent_address_ward` WHERE `student_session`.`session_id` = '$session_id' AND `users`.`role` = 'student' AND `students`.`id` = '$student_id'";
        return $this->DbCon->query($query);
    }

    public function getStudentFees($student_session_id) {
        $sql = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master`
    INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id
    INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        return $this->DbCon->query($sql);

//        $result = $query->fetch_array();
//            while ($row = $query->fetch_assoc()) {
//                //print_r($row);exit;
//                $fee_session_group_id = $row['fee_session_group_id'];
//                $student_fees_master_id = $row['id'];
//                $row['fees'] = self::getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);
//
//                if ($row['is_system'] != 0) {
//                    $row['fees'][0]['amount'] = $row['amount'];
//                }
//            }
//
//
//        return $result;
    }

    public function getDueFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id) {
        $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " order by fee_groups_feetype.id ASC";

        return $this->DbCon->query($sql);
        //return $query->fetch_assoc();
    }

    public function studentDeposit($data) {
        $sql = "SELECT fee_groups.is_system,student_fees_master.amount as `student_fees_master_amount`, fee_groups.name as `fee_group_name`,feetype.code as `fee_type_code`,fee_groups_feetype.amount,fee_groups_feetype.fine_percentage,fee_groups_feetype.fine_amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_type,fee_groups_feetype.fine_daily,IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail`,student_fees_master.created_at as created_at from student_fees_master
               INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id
              INNER JOIN fee_groups_feetype on fee_groups_feetype.fee_groups_id=fee_session_groups.fee_groups_id
              INNER JOIN fee_groups on fee_groups_feetype.fee_groups_id=fee_groups.id
              INNER JOIN feetype on fee_groups_feetype.feetype_id=feetype.id
         LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.id =" . $data['student_fees_master_id'] . " and fee_groups_feetype.id =" . $data['fee_groups_feetype_id'];
        return $this->DbCon->query($sql);

        //return $query->row();
    }

    public function fee_deposit_collections($data) {
        if (count($data)>0) {
            

            foreach ($data as $d_key => $d_value) {

                //$this->db->where('student_fees_master_id', $data[$d_key]['student_fees_master_id']);
                //$this->db->where('fee_groups_feetype_id', $data[$d_key]['fee_groups_feetype_id']);
                //$q = $this->db->get('student_fees_deposite');

                $Result = $this->DbCon->query("select * from student_fees_deposite where student_fees_master_id='" . $data[$d_key]['student_fees_master_id'] . "' and fee_groups_feetype_id='" . $data[$d_key]['fee_groups_feetype_id'] . "'");
                $row = $Result->fetch_assoc();
                if (!empty($row)) {
                    $desc = $data[$d_key]['amount_detail']['description'];

                    //$row = $q->row();
                    //$this->db->where('id', $row['id']);
                    $a = json_decode($row['amount_detail'], true);
                    $inv_no = max(array_keys($a)) + 1;
                    $data[$d_key]['amount_detail']['inv_no'] = $inv_no;
                    $a[$inv_no] = $data[$d_key]['amount_detail'];
                    $data[$d_key]['amount_detail'] = json_encode($a);
                    $s = "UPDATE student_fees_deposite SET ";

                    foreach ($data[$d_key] as $k => $v) {
                        $s .= $k . "='" . $v . "', ";
                    }

                    $s = rtrim($s, ", ");

                    $s .= " where id = '" . $row['id'] . "'";
//                    echo $s;
//                    exit('1');
                    $this->DbCon->query($s);
                    //$this->db->update('student_fees_deposite', $data[$d_key]);
                } else {

                    $data[$d_key]['amount_detail']['inv_no'] = 1;
                    $desc = $data[$d_key]['amount_detail']['description'];
                    $data[$d_key]['amount_detail'] = json_encode(array('1' => $data[$d_key]['amount_detail']));

                    //$this->db->insert('student_fees_deposite', $data[$d_key]);
                    //$inserted_id = $this->db->insert_id();
                    $col=$value=array();
                    $insert = " INSERT INTO student_fees_deposite " ;
                    $i = 0;
                    foreach ($data[$d_key] as $key => $val) {
                        $col[$i] = "$key";
                        $value[$i] = '"' . mysqli_real_escape_string($this->DbCon, $val) . '"';
                        $i++;
                    }
                    $column = implode(',', $col);
                    $value = implode(',', $value);
                    $insert .= " (" . $column . " ) ";
                    $insert .= ' VALUES (' . $value . ')';
                    //echo $insert;
                    $this->DbCon->query($insert);

                    // return json_encode(array('invoice_id' => $inserted_id, 'sub_invoice_id' => 1));
                }
            }
        }
    }

}

;
?>
