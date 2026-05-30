<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Stuattendence extends Admin_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->config->load("mailsms");
        $this->load->library('mailsmsconf');
        $this->config_attendance = $this->config->item('attendence');
        $this->load->model("classteacher_model");
        $this->load->model("stuattendence_model");

    }

    function test($save_attendance_array) {
//        $save_attendance_array = array(
//            'date' => "02/15/2022",
//            'class_id' => 13,
//            'section_id' => 1
//        );
        echo "HOLA";
        $this->db->insert('attendance_saved2', $save_attendance_array);
    }

    function index()
    {
        if (!$this->rbac->hasPrivilege('student_attendance', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Attendance');
        $this->session->set_userdata('sub_menu', 'stuattendence/index');
        $data['title'] = 'Add Fees Type';
        $data['title_list'] = 'Fees Type List';
        $sch_setting = $this->setting_model->getSchoolDetail();
        $data['sch_setting'] = $sch_setting;


        $class = $this->class_model->get('', $classteacher = 'yes');

        $userdata = $this->customlib->getUserData();
        $carray = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $userdata = $this->customlib->getUserData();

        $role_id = $userdata["role_id"];


        if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if ($userdata["class_teacher"] == 'yes') {
                $carray = array();
                $class = array();
                $class = $this->teacher_model->get_daywiseattendanceclass($userdata["id"]);
            }
        }

        $data['classlist'] = $class;

        $data['class_id'] = "";
        $data['section_id'] = "";
        $data['date'] = "";
	    $data['show_set_roll'] = 'no';
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
//			echo $this->input->post('class_id');
//			echo ' T ' . $this->input->post('section_id');
//	        echo "FAILED";
//	        die();
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/attendenceList', $data);
            $this->load->view('layout/footer', $data);
        }
		else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $date = $this->input->post('date');
// print_r($date);die;

            $search = $this->input->post('search');
            // $student_list = $this->stuattendence_model->get();
            // $data['studentlist'] = $student_list;
            $data['studentlist'] = [];
            $data['class_id'] = $class;
            $data['section_id'] = $section;
            $data['date'] = $date;
            $holiday = $this->input->post('holiday');
			$data['show_set_roll'] = 'yes';

			$this->db->where('date', $date);
			$this->db->where('class_id', $class);
			$this->db->where('section_id', $section);
			$check_saved = $this->db->get('attendance_saved')->row();

			// $data['check_saved'] = count($check_saved);
// print_r($date);die;
			$format_date = explode('/', $date);
			$format_date = $format_date[2] . '-' . $format_date[1] . '-' . $format_date[0];
            // print_r($format_date);die;

			$this->db->where('class_id', $class);
//			$this->db->group_start();
//			$this->db->where('start_date >=', $format_date . ' 00:00:00');
//			$this->db->or_where('start_date <=', $format_date . ' 00:00:00');
//			$this->db->group_end();
			$this->db->where('start_date <=', $format_date . ' 00:00:00');
			$this->db->where('end_date >=', $format_date . ' 00:00:00');
			$this->db->where('event_type', 'holiday');
			$is_holiday = $this->db->get('events')->result();

			$data['is_holiday'] = 0;
			if (count($is_holiday) > 0) {
				$data['is_holiday'] = 1;
			}

			$data['is_class_teacher'] = 0;
			$userdata = $this->customlib->getUserData();
			if(json_decode($this->customlib->getStaffRole())->id == 2) {
				$currentSession = $this->setting_model->getCurrentSession();
				$this->db->where('class_id', $class);
				$this->db->where('section_id', $section);
				$this->db->where('staff_id', $userdata['id']);
				$this->db->where('session_id', $currentSession);
				$checkCT = $this->db->get('class_teacher')->row();
				if (isset($checkCT->id)) {
					$data['is_class_teacher'] = 1;
				}
			}

            if ($search == "saveattendence") {
                $session_ary = $this->input->post('student_session');
	            //echo $this->input->post('class_id');
                $absent_student_list = array();

//				echo "Hello";
//				print_r($this->input->post('student_session'));
//				die();
                foreach ($session_ary as $key => $value) {
                    $checkForUpdate = $this->input->post('attendendence_id' . $value);
                    if ($checkForUpdate != 0) {
                        if (isset($holiday)) {
                            $arr = array(
                                'id' => $checkForUpdate,
                                'student_session_id' => $value,
                                'attendence_type_id' => 5,
                                'remark' => $this->input->post("remark" . $value),
                                'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
                            );
                        } else {
                            $arr = array(
                                'id' => $checkForUpdate,
                                'student_session_id' => $value,
                                'attendence_type_id' => $this->input->post('attendencetype' . $value),
                                'remark' => $this->input->post("remark" . $value),
                                'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
                            );
                        }
                        $insert_id = $this->stuattendence_model->add($arr);
                        $test_id = '';
						if ($insert_id) {
							$this->db->where('date', $date);
							$this->db->where('class_id', $class);
							$this->db->where('section_id', $section);
							$check_saved = $this->db->get('attendance_saved')->row();

							$data['check_saved'] = count($check_saved);

							if(count($check_saved) == 0) {
                                echo "Hello";
								$save_attendance_array = array(
									'date' => $date,
									'class_id' => $class,
									'section_id' => $section
								);
                                $this->db->insert('attendance_saved', $save_attendance_array);
                                //$this->test($save_attendance_array);
							}
						}
                    }
					else {
                        if (isset($holiday)) {
                            $arr = array(
                                'student_session_id' => $value,
                                'attendence_type_id' => 5,
                                'remark' => $this->input->post("remark" . $value),
                                'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
                            );
                        } else {
                            $arr = array(
                                'student_session_id' => $value,
                                'attendence_type_id' => $this->input->post('attendencetype' . $value),
                                'remark' => $this->input->post("remark" . $value),
                                'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
                            );
                        }
                        $insert_id = $this->stuattendence_model->add($arr);
	                    if ($insert_id) {
		                    $this->db->where('date', $date);
		                    $this->db->where('class_id', $class);
		                    $this->db->where('section_id', $section);
		                    $check_saved = $this->db->get('attendance_saved')->row();

		                    $data['check_saved'] = count($check_saved);

		                    if(count($check_saved) == 0) {
			                    $save_attendance_array = array(
				                    'date' => $date,
				                    'class_id' => $class,
				                    'section_id' => $section
			                    );
			                    $this->db->insert('attendance_saved', $save_attendance_array);
		                    }
	                    }
                        $absent_config = $this->config_attendance['absent'];
                        if ($arr['attendence_type_id'] == $absent_config) {
                            $absent_student_list[] = $value;
                        }
                    }

					//echo "TEST " . $key . " ";
                }
                $absent_config = $this->config_attendance['absent'];
                if (!empty($absent_student_list)) {
                    $this->mailsmsconf->mailsms('absent_attendence', $absent_student_list, $date);
                }

                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                redirect('admin/stuattendence/index', 'refresh');
	            //echo "TESTING";
	            //die();
            }
            $attendencetypes = $this->attendencetype_model->get();
            $data['attendencetypeslist'] = $attendencetypes;
            $resultlist = $this->stuattendence_model->searchAttendenceClassSection($class, $section, date('Y-m-d', $this->customlib->datetostrtotime($date)));
            $data['resultlist'] = $resultlist;

//			'<pre>'.print_r($data['resultlist']).'</pre>';
//			die();

            // echo "<pre>";
            // print_r($resultlist);
            // echo "<pre>";
            // die;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/attendenceList', $data);
            $this->load->view('layout/footer', $data);
        }
    }

	function studentAttendanceReport() {
		if (!$this->rbac->hasPrivilege('attendance_by_date', 'can_view')) {
			access_denied();
		}

		$this->session->set_userdata('top_menu', 'Attendance');
		$this->session->set_userdata('sub_menu', 'stuattendence/studentAttendanceReport');
		$data['title'] = 'Add Fees Type';
		$data['title_list'] = 'Fees Type List';
		$sch_setting = $this->setting_model->getSchoolDetail();
		$data['sch_setting'] = $sch_setting;


		$class = $this->class_model->get('', $classteacher = 'yes');

		$userdata = $this->customlib->getUserData();
		$carray = array();

		if (!empty($data["classlist"])) {
			foreach ($data["classlist"] as $ckey => $cvalue) {

				$carray[] = $cvalue["id"];
			}
		}

		$userdata = $this->customlib->getUserData();

		$role_id = $userdata["role_id"];

		$data['classlist'] = $class;

		$data['class_id'] = "";
		$data['section_id'] = "";
		$data['month'] = "";
		$data['year'] = "";
		$this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
		$this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
		$this->form_validation->set_rules('month[]', $this->lang->line('month'), 'trim|required|xss_clean');
		$this->form_validation->set_rules('year', $this->lang->line('year'), 'trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			$this->load->view('layout/header', $data);
			$this->load->view('admin/stuattendence/studentAttendanceReport', $data);
			$this->load->view('layout/footer', $data);
		}
		else {
         

			$class = $this->input->post('class_id');
			$section = $this->input->post('section_id');
			$month = $this->input->post('month');
			sort($month);
			$year = $this->input->post('year');
			$search = $this->input->post('search');

			$table = '<table class="table table-hover table-striped example">';
			// $student_list = $this->stuattendence_model->get();
			// $data['studentlist'] = $student_list;
			$data['studentlist'] = [];
			$data['class_id'] = $class;
			$data['section_id'] = $section;
			$data['month'] = $month;
			$data['year'] = $year;
			$holiday = $this->input->post('holiday');

			for ($i = 0; $i <= 31; $i++) {
				if($i == 0) {
					$table .= '<thead>';
					for ($j = 0; $j < count($month); $j++) {
						$table .= '<th>'.date('F', strtotime('01-'.$month[$j].'-'.date('Y'))).'</th>';
					}
					$table .= '</thead><tbody>';
				} else {
					$table .= '<tr>';
					for ($j = 0; $j < count($month); $j++) {
						if($month[$j] == '01' || $month[$j] == '03' || $month[$j] == '05' || $month[$j] == '07' || $month[$j] == '08' || $month[$j] == '10' || $month[$j] == '12') {
							$month_total_day = 31;
						} else if($month[$j] == '02') {
							if($year % 4 == 0) {
								$month_total_day = 29;
							} else {
								$month_total_day = 28;
							}
						} else {
							$month_total_day = 30;
						}

						if($i <= $month_total_day) {
							$day = '';
							if($i <= 9) {
								$day = '0'.$i;
							} else {
								$day = $i;
							}

							$this->db->where('date', $day.'/'.$month[$j].'/'.$year);
							$this->db->where('class_id', $class);
							$this->db->where('section_id', $section);
							$check_saved = $this->db->get('attendance_saved')->row();


							if (count($check_saved) == 0) {
								$this->db->where('class_id', $class);
//					$this->db->group_start();
//					$this->db->where('start_date >=', $year.'-'.$month.'-'.$day . ' 00:00:00');
//					$this->db->or_where('start_date <=', $year.'-'.$month.'-'.$day . ' 00:00:00');
//					$this->db->group_end();
								$this->db->where('start_date <=', $year.'-'.$month[$j].'-'.$day . ' 00:00:00');
								$this->db->where('end_date >=', $year.'-'.$month[$j].'-'.$day . ' 00:00:00');
								$this->db->where('event_type', 'holiday');
								$is_holiday = $this->db->get('events')->row();

								if(count($is_holiday) == 0) {
									if(date('l', strtotime($day.'-'.$month[$j].'-'.$year)) == 'Sunday') {
										$table .= '<td>'.$day.' <b style="color: orange;">(H)</b>'.'</td>';
//										$resultlist[] = array(
//											'date' => $day.'/'.$month[$j].'/'.$year,
//											'day' => date('l', strtotime($day.'-'.$month[$j].'-'.$year)),
//											'attendance' => 'HOLIDAY'
//										);
									} else {
										$table .= '<td>'.$day.' <b style="color: darkred;">(P)</b>'.'</td>';
//										$resultlist[] = array(
//											'date' => $day.'/'.$month[$j].'/'.$year,
//											'day' => date('l', strtotime($day.'-'.$month[$j].'-'.$year)),
//											'attendance' => 'PENDING'
//										);
									}
								} else {
									$table .= '<td>'.$day.' <b style="color: orange;">(H)</b>'.'</td>';
//									$resultlist[] = array(
//										'date' => $day.'/'.$month[$j].'/'.$year,
//										'day' => date('l', strtotime($day.'-'.$month[$j].'-'.$year)),
//										'attendance' => 'HOLIDAY'
//									);
								}
							}
							else {
								$this->db->where('class_id', $class);
								$this->db->where('start_date <=', $year.'-'.$month[$j].'-'.$day . ' 00:00:00');
								$this->db->where('end_date >=', $year.'-'.$month[$j].'-'.$day . ' 00:00:00');
								$this->db->where('event_type', 'holiday');
								$is_holiday = $this->db->get('events')->row();

								if(count($is_holiday) == 0) {
									$table .= '<td>'.$day.' <b style="color: green;">(M)</b>'.'</td>';
								} else {
									$table .= '<td>'.$day.' <b style="color: orange;">(H)</b>'.'</td>';
								}
//								$resultlist[] = array(
//									'date' => $day.'/'.$month[$j].'/'.$year,
//									'day' => date('l', strtotime($day.'-'.$month[$j].'-'.$year)),
//									'attendance' => 'TAKEN'
//								);
							}
						} else {
							$table .= '<td></td>';
						}
//						for ($i=1; $i<=$month_total_day; $i++) {
//							$this->db->where('date', $i.'/'.$month.'/'.$year);
//							$this->db->where('class_id', $class);
//							$this->db->where('section_id', $section);
//							$check_saved = $this->db->get('attendance_saved')->row();
//
//							$day = '';
//							if($i <= 9) {
//								$day = '0'.$i;
//							} else {
//								$day = $i;
//							}
//
//							if (count($check_saved) == 0) {
//								$this->db->where('class_id', $class);
////					$this->db->group_start();
////					$this->db->where('start_date >=', $year.'-'.$month.'-'.$day . ' 00:00:00');
////					$this->db->or_where('start_date <=', $year.'-'.$month.'-'.$day . ' 00:00:00');
////					$this->db->group_end();
//								$this->db->where('start_date <=', $year.'-'.$month.'-'.$day . ' 00:00:00');
//								$this->db->where('end_date >=', $year.'-'.$month.'-'.$day . ' 00:00:00');
//								$this->db->where('event_type', 'holiday');
//								$is_holiday = $this->db->get('events')->row();
//
//								if(count($is_holiday) == 0) {
//									if(date('l', strtotime($day.'-'.$month.'-'.$year)) == 'Sunday') {
//										$resultlist[] = array(
//											'date' => $day.'/'.$month.'/'.$year,
//											'day' => date('l', strtotime($day.'-'.$month.'-'.$year)),
//											'attendance' => 'HOLIDAY'
//										);
//									} else {
//										$resultlist[] = array(
//											'date' => $day.'/'.$month.'/'.$year,
//											'day' => date('l', strtotime($day.'-'.$month.'-'.$year)),
//											'attendance' => 'PENDING'
//										);
//									}
//								} else {
//									$resultlist[] = array(
//										'date' => $day.'/'.$month.'/'.$year,
//										'day' => date('l', strtotime($day.'-'.$month.'-'.$year)),
//										'attendance' => 'HOLIDAY'
//									);
//								}
//							} else {
//								$resultlist[] = array(
//									'date' => $day.'/'.$month.'/'.$year,
//									'day' => date('l', strtotime($day.'-'.$month.'-'.$year)),
//									'attendance' => 'TAKEN'
//								);
//							}
//						}
					}
					$table .= '<tr>';
				}

			}

			$table .= '</tbody></table>';

			//$data['resultlist'] = $resultlist;
			$data['table'] = $table;
			$data['table_exist'] = true;

			// echo "<pre>";
			// print_r($resultlist);
			// echo "<pre>";
			// die;
			$this->load->view('layout/header', $data);
			$this->load->view('admin/stuattendence/studentAttendanceReport', $data);
			$this->load->view('layout/footer', $data);
		}
	}

    function attendencereport()
    {

        if (!$this->rbac->hasPrivilege('attendance_by_date', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Attendance');
        $this->session->set_userdata('sub_menu', 'stuattendence/attendenceReport');
        $data['title'] = 'Add Fees Type';
        $data['title_list'] = 'Fees Type List';
        $class = $this->class_model->get();
        $userdata = $this->customlib->getUserData();

        $role_id = $userdata["role_id"];


        if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if ($userdata["class_teacher"] == 'yes') {
                $carray = array();
                $class = array();
                $class = $this->teacher_model->get_daywiseattendanceclass($userdata["id"]);
            }
        }
        $data['classlist'] = $class;
        $data['class_id'] = "";
        $data['section_id'] = "";
        $data['date'] = "";
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {

            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/attendencereport', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $date = $this->input->post('date');
            // $student_list = $this->stuattendence_model->get();
            // $data['studentlist'] = $student_list;

            $data['studentlist'] = [];
            $data['class_id'] = $class;
            $data['section_id'] = $section;
            $data['date'] = $date;
            $search = $this->input->post('search');
            if ($search == "saveattendence") {
                $session_ary = $this->input->post('student_session');
                foreach ($session_ary as $key => $value) {
                    $checkForUpdate = $this->input->post('attendendence_id' . $value);
                    if ($checkForUpdate != 0) {
                        $arr = array(
                            'id' => $checkForUpdate,
                            'student_session_id' => $value,
                            'attendence_type_id' => $this->input->post('attendencetype' . $value),
                            'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
                        );
                        $insert_id = $this->stuattendence_model->add($arr);
                    } else {
                        $arr = array(
                            'student_session_id' => $value,
                            'attendence_type_id' => $this->input->post('attendencetype' . $value),
                            'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
                        );
                        $insert_id = $this->stuattendence_model->add($arr);
                    }
                }
            }
            $attendencetypes = $this->attendencetype_model->get();
            $data['attendencetypeslist'] = $attendencetypes;
            $resultlist = $this->stuattendence_model->searchAttendenceClassSectionPrepare($class, $section, date('Y-m-d', $this->customlib->datetostrtotime($date)));

            $data['resultlist'] = $resultlist;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/attendencereport', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    function classattendencereport()
    {

        if (!$this->rbac->hasPrivilege('attendance_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/attendance');
        $this->session->set_userdata('subsub_menu', 'Reports/attendance/attendance_report');
        $attendencetypes = $this->attendencetype_model->getAttType();
        $data['attendencetypeslist'] = $attendencetypes;
        $data['title'] = 'Add Fees Type';
        $data['title_list'] = 'Fees Type List';
        $class = $this->class_model->get();
        $userdata = $this->customlib->getUserData();

        $role_id = $userdata["role_id"];


        if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if ($userdata["class_teacher"] == 'yes') {
                $carray = array();
                $class = array();
                $class = $this->teacher_model->get_daywiseattendanceclass($userdata["id"]);
            }
        }
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();

        $data['monthlist'] = $this->customlib->getMonthDropdown();
        $data['yearlist'] = $this->stuattendence_model->attendanceYearCount();
        $data['class_id'] = "";
        $data['section_id'] = "";
        $data['date'] = "";
        $data['month_selected'] = "";
        $data['year_selected'] = "";
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('month', $this->lang->line('month'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/classattendencereport', $data);
            // $this->load->view('admin/stuattendence/classattendencereportpdf.php', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $resultlist = array();
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $month = $this->input->post('month');
            $data['class_id'] = $class;
            $data['section_id'] = $section;
            $data['month_selected'] = $month;
            $data['selected_class'] = $this->class_model->getAll($class);
            $data['selected_sesction'] = $this->section_model->get($section);
            // $studentlist = $this->student_model->searchByClassSection($class, $section);
            $session_current = $this->setting_model->getCurrentSessionName();
            $startMonth = $this->setting_model->getStartMonth();
            $centenary = substr($session_current, 0, 2); //2017-18 to 2017
            $year_first_substring = substr($session_current, 2, 2); //2017-18 to 2017
            $year_second_substring = substr($session_current, 5, 2); //2017-18 to 18
            $month_number = date("m", strtotime($month));
            $year = $this->input->post('year');
            $data['year_selected'] = $year;
            if (!empty($year)) {

                $year = $this->input->post("year");
            } else {

                if ($month_number >= $startMonth && $month_number <= 12) {
                    $year = $centenary . $year_first_substring;
                } else {
                    $year = $centenary . $year_second_substring;
                }
            }


            $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_number, $year);
            $attr_result = array();
            $attendence_array = array();
            $student_result = array();
            $data['no_of_days'] = $num_of_days;
            $date_result = array();

            for ($i = 1; $i <= $num_of_days; $i++) {
                $att_date = $year . "-" . $month_number . "-" . sprintf("%02d", $i);
                $attendence_array[] = $att_date;
//echo $att_date;
                $res = $this->stuattendence_model->searchAttendenceReport($class, $section, $att_date);

//				if($i == 2) {
//					var_dump($res);
//					die();
//				}
//				echo "        HELLO         ";
                $student_result = $res;
                $s = array();
                foreach ($res as $result_k => $result_v) {
                    $s[$result_v['student_session_id']] = $result_v;
                }
                $date_result[$att_date] = $s;
            }
            ///
            $monthAttendance = array();
            $data['total_workings_day'] = 0;
            $session_start_date = date($year . '-' . sprintf("%02d", $startMonth) . '-01');
            $end_date = $year . "-" . $month_number . "-" . sprintf("%02d", $num_of_days);
            if ($month_number == date('m')) {
                $end_date = date('Y-m-d');
            }
            $month_start_date = $year . "-" . $month_number . "-" . sprintf("%02d", 1);
			$total_days_in_month = cal_days_in_month(CAL_GREGORIAN,$month_number,$year);
            ///
            $event_holidays = [];
            $total_monthly_working_days = $this->calculateDateDiff($month_start_date, $end_date);
            $monthly_holiday_events = $this->stuattendence_model->getHolidayEventByDate($month_start_date . ' 00:00:00', $end_date . ' 00:00:00');
            $monthly_holiday_events_class = $this->stuattendence_model->getHolidayEventByDateForClassSection($month_start_date, $end_date, $class, $section);
                $monthly_sundays = ceil((date("j") - date("w")) / 7);
            $monthly_total_event_holiday_res = $this->calculateTotalHolidayFromEvent($monthly_holiday_events, $end_date);
            $monthly_total_event_holiday = $monthly_total_event_holiday_res['total_days'];
            // $event_holidays = $monthly_total_event_holiday_res['_days'];
            $event_holidays = array_merge($event_holidays, $monthly_total_event_holiday_res['_days']);
            $monthly_total_event_holiday_class_res = $this->calculateTotalHolidayFromEvent($monthly_holiday_events_class, $end_date);
            $monthly_total_event_holiday_class = $monthly_total_event_holiday_class_res['total_days'];
            $event_holidays = array_merge($event_holidays, $monthly_total_event_holiday_class_res['_days']);
            ///

            foreach ($res as $result_k => $result_v) {

				$temp_total_working_days = $total_monthly_working_days;
                $date = $year . "-" . $month;
                $newdate = date('Y-m-d', strtotime($date));
                $_arr = $this->monthAttendance($newdate, 1, $result_v['student_session_id']);
                ///Current  Month Percentage Calculation

                // $month_offdaysinweek = $this->showdateRange($month_start_date, $end_date);
                // $total_month_offdays = sizeof($month_offdaysinweek);


                $monthlytotal_present_day = $this->stuattendence_model->getTotalAttendance($result_v['student_session_id'], $month_start_date, $end_date);
                $monthlytotal_holiday_day = $this->stuattendence_model->getTotalHolidayAttendance($result_v['student_session_id'], $month_start_date, $end_date);
//echo '     Total Present Day ' . $monthlytotal_present_day;
//echo ' Total Holiday ' . $monthlytotal_holiday_day;

                $total_mothly_holiday = $monthlytotal_holiday_day + $monthly_total_event_holiday + $monthly_total_event_holiday_class;
                //NEW CODE FOR TOTAL MONTHLY HOLIDAY
                $total_mothly_holiday = $monthly_sundays + count($monthly_holiday_events) + count($monthly_holiday_events_class);
                // $total_mothly_holiday = $total_month_offdays + $monthly_total_event_holiday;
                $total_monthly_working_days_for_this = $temp_total_working_days - $total_mothly_holiday;
	            //echo ' Total Working Days ' . $total_monthly_working_days_for_this;
                $total_monthly_present_percentage = $total_monthly_working_days_for_this <= 0 ? 0 : number_format((($monthlytotal_present_day / $total_monthly_working_days_for_this) * 100), 2);
                //echo ' TOTAL MONTHLY PRESENT PERCENTAGE ' . $total_monthly_present_percentage;
				$_arr[$result_v['student_session_id']]['present_percentage'] =  $total_monthly_present_percentage > 100 ? 100 : $total_monthly_present_percentage;
                $_arr[$result_v['student_session_id']]['total_present'] =  $monthlytotal_present_day;
                $_arr[$result_v['student_session_id']]['total_mothly_holiday'] =  $total_mothly_holiday;
                $_arr[$result_v['student_session_id']]['total_mothly_working_days'] =  $total_monthly_working_days_for_this;
                $_arr[$result_v['student_session_id']]['monthly_total_event_holiday'] =  $monthly_total_event_holiday;
                // $_arr[$result_v['student_session_id']]['monthlytotal_holiday_day'] =  $monthlytotal_holiday_day;
                // $_arr[$result_v['student_session_id']]['total_month_offdays'] =  $total_month_offdays;
                $_arr[$result_v['student_session_id']]['month_start_date'] =  $month_start_date;
                $_arr[$result_v['student_session_id']]['end_date'] =  $end_date;
	            $_arr[$result_v['student_session_id']]['total_days_in_month'] =  $total_days_in_month;
                //$monthAttendance[] = $_arr;
                ////Overall Percentage Calculation

                $start_date = (strtotime($session_start_date) > strtotime($result_v['admission_date'])) ? $session_start_date : $result_v['admission_date'];
                $total_working_days = $this->calculateDateDiff($start_date, $end_date);
                // $offdaysinweek = $this->showdateRange($start_date, $end_date);
                // $total_offdays = sizeof($offdaysinweek);
                $holiday_events = $this->stuattendence_model->getHolidayEventByDate($start_date, $end_date);
                $holiday_events_class = $this->stuattendence_model->getHolidayEventByDateForClassSection($start_date, $end_date, $class, $section);
//                $total_present_day = $this->stuattendence_model->getTotalAttendance($result_v['student_session_id'], $start_date, $end_date);
//                $total_absent_day = $this->stuattendence_model->getTotalAbsent($result_v['student_session_id'], $start_date, $end_date);
                $total_present_day = $this->stuattendence_model->getTotalAttendance($result_v['student_session_id'], $session_start_date, $end_date);
                $total_absent_day = $this->stuattendence_model->getTotalAbsent($result_v['student_session_id'], $session_start_date, $end_date);
                $total_holiday_day = $this->stuattendence_model->getTotalHolidayAttendance($result_v['student_session_id'], $start_date, $end_date);
                $total_event_holiday = $this->calculateTotalHolidayFromEvent($holiday_events, $end_date)['total_days'];
                $total_event_holiday_class = $this->calculateTotalHolidayFromEvent($holiday_events_class, $end_date)['total_days'];
                $total_holiday = $total_holiday_day + $total_event_holiday + $total_event_holiday_class;
                $student_result[$result_k]['total_working_days_before_diduct_holiday'] = $total_working_days;
				//echo $total_working_days . ' ';
                $total_working_days = $total_working_days - $total_holiday;
                //$total_present_percentage = $total_working_days <= 0 ? 0 : number_format((($total_present_day / $total_working_days) * 100), 2);
                $total_present_percentage = $total_working_days <= 0 ? 0 : number_format((($total_present_day / ($total_present_day + $total_absent_day)) * 100), 2);
                $student_result[$result_k]['total_present_percentage'] = $total_present_percentage > 100 ? 100 : $total_present_percentage;
				$student_result[$result_k]['total_holiday'] = $total_holiday;
                $student_result[$result_k]['total_event_holiday_class'] = $total_event_holiday_class;
                $student_result[$result_k]['total_working_days'] = $total_working_days;
                $student_result[$result_k]['total_present_day'] = $total_present_day;
                //Added New Holiday Count
                $_arr[$result_v['student_session_id']]['total_holiday'] =  $total_holiday;
                $monthAttendance[] = $_arr;
                ///
                if ($total_working_days > $data['total_workings_day']) {
                    $data['total_workings_day'] = $total_working_days;
                }
            }

            $data['event_holidays'] = $event_holidays;
            $data['monthAttendance'] = $monthAttendance;

            $data['resultlist'] = $date_result;
            $data['attendence_array'] = $attendence_array;
            $data['student_array'] = $student_result;

			//var_dump($date_result);
			//die();
            if ($this->input->post('printtrue')) {
                echo $this->load->view('admin/stuattendence/classattendencereportpdf.php', $data, true);
            } else {
                $this->load->view('layout/header', $data);
                $this->load->view('admin/stuattendence/classattendencereport', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    function calculateTotalHolidayFromEvent($holiday_events, $session_end_date)
    {
        $_days = [];
        $total_days = 0;
        if (sizeof($holiday_events) > 0) {
            foreach ($holiday_events as $holiday_event) {
                $end_date = strtotime($holiday_event['end_date']) > strtotime($session_end_date) ? $session_end_date : $holiday_event['end_date'];
                $total_days += $this->calculateDateDiff($holiday_event['start_date'], $end_date);
                $start_day = date('Y-m-d', strtotime($holiday_event['start_date']));
                while (strtotime($holiday_event['end_date']) > strtotime($start_day)) {
                    array_push($_days, $start_day);
                    $start_day = date('Y-m-d', strtotime($start_day . '+ 1 days'));
                }
            }
        }
        return ['total_days' => $total_days, '_days' => $_days];
    }
    function calculateDateDiff($begin, $end)
    {
        $date1 = new DateTime($begin);
        $date2 = new DateTime($end);
        $interval = $date1->diff($date2);
        return $interval->days;
    }
    function showdateRange($begin, $end, $interval = null)
    {
        $begin = new DateTime($begin);
        $end = new DateTime($end);
        $end = $end->modify('+1 day');
        $interval = new DateInterval($interval ? $interval : 'P1D');

        $dates = iterator_to_array(new DatePeriod($begin, $interval, $end));
        /* define weekdays */
        return  array_filter($dates, function ($date) {
            $day = $date->format("N");
            return  $day === '7';
            // return $day === '6' || $day === '7';
        });
    }


    function monthAttendance($st_month, $no_of_months, $student_id)
    {

        $record = array();

        $r = array();
        $month = date('m', strtotime($st_month));
        $year = date('Y', strtotime($st_month));

        foreach ($this->config_attendance as $att_key => $att_value) {

            $s = $this->stuattendence_model->count_attendance_obj($month, $year, $student_id, $att_value);


            $attendance_key = $att_key;


            $r[$attendance_key] = $s;
        }

        $record[$student_id] = $r;

        return $record;
    }

	function changeStudentRoll() {
		$session = $this->input->get('session');
		$class = $this->input->get('class');
		$section = $this->input->get('section');
		$sch_setting_detail = $this->setting_model->getSetting();
//		$result = $this->db->get_where('student_session', array(
//			'session_id' => $sch_setting_detail->session_id,
//			'class_id' => 1,
//			'section_id' => 1
//		))->result();

		$this->db->select(['student_session.id', 'student_session.roll_number', 'student_session.student_id', 'students.firstname', 'students.lastname']);
		$this->db->where('session_id', $sch_setting_detail->session_id);
		$this->db->where('class_id', $class);
		$this->db->where('section_id', $section);
		$this->db->from('student_session');
		$this->db->join('students', 'student_session.student_id = students.id');
		$this->db->where('students.is_active', 'yes');
		$this->db->order_by('students.firstname', 'asc');
		$result = $this->db->get()->result();

		$roll = 1;
		foreach ($result as $student) {
			$data = array(
				'roll_number' => $roll
			);

			$this->db->where('id', $student->id);
			$this->db->update('student_session', $data);
			$roll++;
		}

		redirect('admin/stuattendence', 'refresh');
	}
}