<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

class Pay extends CI_Controller {
	public $payment_method;
	public $school_name;
	public $school_setting;
	public $setting;

	function __construct()
	{
		parent::__construct();

		$this->load->library('Customlib');
		$this->load->library('Paypal_payment');
		$this->load->library('Stripe_payment');
		$this->load->library('Twocheckout_payment');

		$this->payment_method = $this->paymentsetting_model->get();
		$this->school_name = $this->customlib->getAppName();
		$this->school_setting = $this->setting_model->get();
		$this->setting = $this->setting_model->get();
	}


    function index() {
        $this->load->view('pay/index');
    }

    function pay_fees($student_session_id, $admission_no) {
        $data['student_due_fee'] = $this->getStudentFees($student_session_id);
        $data['student_discount_fee'] = $this->getStudentFeesDiscount($student_session_id);

        $this->db->where('admission_no', $admission_no);
        $this->db->where('is_active', 'yes');
        $data['student'] = $this->db->get('students')->row();

        $payment_method = $this->paymentsetting_model->getActiveMethod();
        $data['payment_method'] = false;
        if (!empty($payment_method)) {
            $data['payment_method'] = true;
        }

        $this->load->view('pay/pay', $data);
    }

	function get_student_details() {
		$admission_no = $this->input->post('admission_no');

		if (is_numeric($admission_no)) {
			$this->db->where('admission_no', $admission_no);
			$this->db->where('is_active', 'yes');
			$student = $this->db->get('students')->row();

			if(isset($student->id)) {
                $current_session = $this->db->get_where('sch_settings', array('id' => 1))->row();
                if (isset($current_session->session_id)) {
                    $student->session_id = $current_session->session_id;
                    $this->db->where('session_id', $current_session->session_id);
                    $this->db->where('student_id', $student->id);
                    $session_details = $this->db->get('student_session')->row();

                    if (isset($session_details->class_id)) {
                        $class = $this->db->get_where('classes', array('id' => $session_details->class_id))->row();
                        $section = $this->db->get_where('sections', array('id' => $session_details->section_id))->row();

                        if (isset($class->id) && isset($section->id)) {
                            $student->student_session_id = $session_details->id;
                            $student->class_id = $class->id;
                            $student->section_id = $section->id;
                            $class_name = $class->class;
                            $section_name = $section->section;
                        }
                    }
                }

                if (isset($class_name) && isset($section_name)) {
                    $student->class_name = $class_name;
                    $student->section_name = $section_name;
                    echo json_encode([
                        'message' => 'success',
                        'data' => $student
                    ]);
                    return;
                }
			}
		}

		echo json_encode([
			'message' => 'failed',
			'alert' => 'Invalid Admission No'
		]);
	}

    function generate_otp() {
        $student_id = $this->input->post('student_id');
        $student_details = $this->db->get_where('students', array('id' => $student_id))->row();
        $otp = rand(1111, 9999);

        if (is_numeric($student_id) && isset($student_details->father_phone)) {
            $data = array(
                'otp' => $otp,
                'otp_expires' => strtotime('+5 mins', time())
            );

            $this->db->where('id', $student_id);
            $this->db->update('students', $data);

            $this->send_text_sms($otp, $student_details->father_phone);

            echo json_encode([
                'message' => 'success',
                'alert' => 'OTP Generated'
            ]);
            return;
        }

        echo json_encode([
            'message' => 'failed',
            'alert' => 'Invalid Student ID'
        ]);
    }

    function verify_otp() {
        $student_id = $this->input->post('student_id');
        $otp = $this->input->post('otp');
        $student_session_id = $this->input->post('student_session_id');

        if (is_numeric($student_id) && is_numeric($otp) && is_numeric($student_session_id)) {
            $this->db->where('id', $student_id);
            $this->db->where('otp', $otp);
            $student_details = $this->db->get('students')->row();


            if (isset($student_details->id)) {
                if ($student_details->otp_expires >= time()) {

                    $student_due_fee = $this->getStudentFees($student_session_id);
                    $student_discount_fee = $this->getStudentFeesDiscount($student_session_id);

                    echo json_encode([
                        'message' => 'success',
                        'alert' => 'OTP Verified',
                        'student_due_fee' => $student_due_fee,
                        'student_discount_fee' => $student_discount_fee
                    ]);
                    return;
                } else {
                    $data = array(
                        'otp' => rand(1111, 9999),
                        'otp_expires' => strtotime('+5 mins', time())
                    );

                    $this->db->where('id', $student_id);
                    $this->db->update('students', $data);

                    echo json_encode([
                        'message' => 'failed',
                        'alert' => 'OTP Expired, New OTP Generated'
                    ]);
                    return;
                }
            }

            echo json_encode([
                'message' => 'failed',
                'alert' => 'Invalid OTP'
            ]);
            return;
        }

        echo json_encode([
            'message' => 'failed',
            'alert' => 'Invalid Inputs'
        ]);
    }

	function send_text_sms($otp, $phone) {
//		// Account details
//		$apiKey = urlencode('OTllYzYwMTE2M2Y5ZTc3ODJkZmZiZWNkMDQ5ODA3Yjk=');
//
//		// Message details
//		$numbers = array(8801777282772);
//		$sender = urlencode('MYGNPS');
//		$message = rawurlencode('Hello, This is your OTP 12345
//Regards
//GNPS');
//
//		$numbers = implode(',', $numbers);
//
//		// Prepare data for POST request
//		$data = array('apikey' => $apiKey, 'numbers' => $numbers, "sender" => $sender, "message" => $message);
//
//		// Send the POST request with cURL
//		$ch = curl_init('https://api.textlocal.in/send/');
//		curl_setopt($ch, CURLOPT_POST, true);
//		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//		$response = curl_exec($ch);
//		curl_close($ch);
//
//		// Process your response here
//		echo $response;

        $TWILIO_ACCOUNT_SID = 'ACa354af397696f41ef23bacdb57da6c37';
        $TWILIO_NUMBER = '+13133567097';
        $TWILIO_AUTH_TOKEN = 'ae4b0916d588ba183ead881ca8325129';
        //$TO_NUMBER = '8801843583102';
        $TO_NUMBER = '91'.$phone;

        // Generated by curl-to-PHP: http://incarnate.github.io/curl-to-php/
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.twilio.com/2010-04-01/Accounts/$TWILIO_ACCOUNT_SID/Messages");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "Body=Hello Parent, This is your OTP: $otp. Regards GNPS&From=$TWILIO_NUMBER&To=$TO_NUMBER");
        curl_setopt($ch, CURLOPT_USERPWD, $TWILIO_ACCOUNT_SID . ':' . $TWILIO_AUTH_TOKEN);

        $headers = array();
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);
	}

    public function getStudentFees($student_session_id) {
        $sql = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN 
    fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query = $this->db->query($sql);
        $result = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {

                $fee_session_group_id = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }


        return $result;
    }

    public function getDueFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id) {
        $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,
       feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` 
           INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  
           INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id 
           and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " order by fee_groups_feetype.id ASC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getStudentFeesDiscount($student_session_id = null) {
        $this->db->select('student_fees_discounts.id ,student_fees_discounts.student_session_id,student_fees_discounts.status,student_fees_discounts.payment_id,student_fees_discounts.description as `student_fees_discount_description`, student_fees_discounts.fees_discount_id, fees_discounts.name,fees_discounts.code,fees_discounts.amount,fees_discounts.description,fees_discounts.session_id')->from('student_fees_discounts');
        $this->db->join('fees_discounts', 'fees_discounts.id = student_fees_discounts.fees_discount_id');

        $this->db->where('student_fees_discounts.student_session_id', $student_session_id);

        $this->db->order_by('student_fees_discounts.id');
        $query = $this->db->get();
        return $query->result_array();
    }

	public function student_payment($student_fees_master_id, $fee_groups_feetype_id, $student_id, $student_session_id)
	{
		$student_details = $this->db->get_where('students', array('id' => $student_id))->row();
		$parent_details = $this->db->get_where('users', array('id' => $student_details->parent_id))->row();
		$login_post = array(
			'username' => $parent_details->username,
			'password' => $parent_details->password
		);
		$login_details = $this->user_model->checkLogin($login_post);

		if (isset($login_details) && !empty($login_details)) {
			$user = $login_details[0];
			if ($user->is_active == "yes") {
				if ($user->role == "student") {
					$result = $this->user_model->read_user_information($user->id);
				} else if ($user->role == "parent") {
					$result = $this->user_model->checkLoginParent($login_post);
				}

				if ($result != false) {
					$setting_result = $this->setting_model->get();
					if ($result[0]->lang_id == 0) {
						$language = array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']);
					} else {
						$language = array('lang_id' => $result[0]->lang_id, 'language' => $result[0]->language);
					}
					if ($result[0]->role == "parent") {
						$username = $result[0]->guardian_name;
						if ($result[0]->guardian_relation == "Father") {
							$image = $result[0]->father_pic;
						} else if ($result[0]->guardian_relation == "Mother") {
							$image = $result[0]->mother_pic;
						} else if ($result[0]->guardian_relation == "Other") {
							$image = $result[0]->guardian_pic;
						}
					} elseif ($result[0]->role == "student") {
						$image = $result[0]->image;
						$username = ($result[0]->lastname != "") ? $result[0]->firstname . " " . $result[0]->lastname : $result[0]->firstname;
					}
					$session_data = array(
						'id' => $result[0]->id,
						'login_username' => $result[0]->username,
						'student_id' => $result[0]->user_id,
						'role' => $result[0]->role,
						'username' => $username,
						'date_format' => $setting_result[0]['date_format'],
						'currency_symbol' => $setting_result[0]['currency_symbol'],
						'timezone' => $setting_result[0]['timezone'],
						'sch_name' => $setting_result[0]['name'],
						'language' => $language,
						'is_rtl' => $setting_result[0]['is_rtl'],
						'theme' => $setting_result[0]['theme'],
						'image' => $result[0]->image,
						'gender' => $result[0]->gender,
					);
					$language_result1 = $this->language_model->get($language['lang_id']);
					if ($this->customlib->get_rtl_languages($language_result1['short_code'])) {
						$session_data['is_rtl'] = 'enabled';
					}
					$this->session->set_userdata('student', $session_data);
					if ($result[0]->role == "parent") {
						$this->customlib->setUserLog($result[0]->username, $result[0]->role);
					}
					if ($result[0]->is_new === '1') {
						$this->session->set_userdata('is_new', '1');
						redirect('user/user/changepass');
						exit();
					} else {
						redirect('user/user/choose');
						exit();
					}
				} else {
					$data['error_message'] = 'Account Suspended';
					$this->load->view('userlogin', $data);
				}
			} else {
				$data['error_message'] = $this->lang->line('your_account_is_disabled_please_contact_to_administrator');
				$this->load->view('userlogin', $data);
			}
		}

		$student = $this->student_model->getByStudentSession($student_session_id);

		$logged_In_User = $this->customlib->getLoggedInUserData();

		if ($logged_In_User['role'] == "student") {
			$this->customlib->setUserLog($logged_In_User['login_username'], $logged_In_User['role'], $student['class_section_id']);
		}
		$logged_In_User['student_id'] = $student['id'];

		$this->session->set_userdata('student', $logged_In_User);
		$student_current_class = array('class_id' => $student['class_id'], 'section_id' => $student['section_id'], 'student_session_id' => $student['student_session_id']);
		$this->session->set_userdata('current_class', $student_current_class);

		$this->session->unset_userdata("params");
		///=======================get balance fees

		if (!empty($this->payment_method)) {
			$data = array();
			$data['fee_groups_feetype_id'] = $fee_groups_feetype_id;
			$data['student_fees_master_id'] = $student_fees_master_id;
			$result = $this->studentfeemaster_model->studentDeposit($data);
			$amount_balance = 0;
			$amount = 0;
			$amount_fine = 0;
			$amount_discount = 0;
			$amount_detail = json_decode($result->amount_detail);
			$paid_amount = 0;
			$amount_there = false;
			if (is_object($amount_detail)) {
				foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
					$amount_there = true;
					$paid_amount = $amount + $amount_detail_value->amount;
					$amount_discount = $amount_discount + $amount_detail_value->amount_discount;
					$amount_fine = $amount_fine + $amount_detail_value->amount_fine;
				}
			}

			//It's doubled the fine
			if (!$amount_there) {
				$amount_fine = $amount_fine + $this->calculateExtraFine($result);
			}

			$amount_balance = $result->amount - ($paid_amount + $amount_discount) + $amount_fine;
			//$amount_balance = $result->amount - ($amount + $amount_discount) + $amount_fine;

			if ($result->is_system) {
				$amount_balance = $result->student_fees_master_amount - ($amount + $amount_discount);
			}

//            else {
//                $temp_result = json_decode($result->amount_detail, true);
//                if(isset($temp_result[1]['amount'])) {
//                    echo $temp_result[1]['amount'] . '           ';
//                    echo $amount . '           ';
//                    echo $amount_balance . '           ';
//                    $amount_balance = $temp_result[1]['amount'] - ($amount + $amount_discount);
//                }
//            }
//
//            echo $amount_balance;
//            print_r($result);
//            die();

			$student_record = $this->student_model->get($student_id);
			$pay_method = $this->paymentsetting_model->getActiveMethod();

			//////Add
			$payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
			$page = new stdClass();
			$page->symbol = $this->setting[0]['currency_symbol'];
			$page->currency_name = $this->setting[0]['currency'];
			$params = array(
				'key' => $pay_method->api_secret_key,
				'api_publishable_key' => $pay_method->api_publishable_key ?? '',
				'invoice' => $page,
				'total' => $amount_balance,
				'student_session_id' => $student_record['student_session_id'],
				'guardian_phone' => $student_record['guardian_phone'],
				'name' => $student_record['firstname'] . " " . $student_record['lastname'],
				'student_fees_master_id' => $student_fees_master_id,
				'fee_groups_feetype_id' => $fee_groups_feetype_id,
				'student_id' => $student_id,
				'original_amount' => $result->amount,
				'amount_fine' => $amount_fine,
				'amount_discount' => ($amount + $amount_discount),
				'payment_detail' => $payment_details
			);
			//////Add End

			if ($pay_method->payment_type == "paypal") {
				//==========Start Paypal==========
				if ($pay_method->api_username == "" || $pay_method->api_password == "" || $pay_method->api_signature == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Paypal settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {

					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//                    $params = array(
					//                        'key' => $pay_method->api_secret_key,
					//                        'api_publishable_key' => $pay_method->api_publishable_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'payment_detail' => $payment_details
					//                    );

					$this->session->set_userdata("params", $params);
					redirect(base_url("students/paypal"));
				}
				//==========End Paypal==========
			}
			else if ($pay_method->payment_type == "paystack") {
				///=====================
				if ($pay_method->api_secret_key == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Paystack settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {
					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//                    $params = array(
					//                        'key' => $pay_method->api_secret_key,
					//                        'api_publishable_key' => $pay_method->api_publishable_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'payment_detail' => $payment_details
					//                    );



					$this->session->set_userdata("params", $params);
					redirect(base_url("students/paystack"));
				}

				//=======================
			}
			else if ($pay_method->payment_type == "stripe") {
				///=====================
				if ($pay_method->api_secret_key == "" || $pay_method->api_publishable_key == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Stripe settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {
					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//                    $params = array(
					//                        'key' => $pay_method->api_secret_key,
					//                        'api_publishable_key' => $pay_method->api_publishable_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'payment_detail' => $payment_details
					//                    );

					$this->session->set_userdata("params", $params);
					redirect(base_url("students/stripe"));
				}

				//=======================
			}
			else if ($pay_method->payment_type == "payu") {

				if ($pay_method->api_secret_key == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Payu settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {
					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//
					//                    $params = array(
					//                        'key' => $pay_method->api_secret_key,
					//                        'api_publishable_key' => $pay_method->api_publishable_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'email' => $student_record['email'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'address' => $student_record['permanent_address'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'payment_detail' => $payment_details
					//                    );

					$this->session->set_userdata("params", $params);
					redirect(base_url("students/payu"));
				}
			}
			else if ($pay_method->payment_type == "ccavenue") {
				if ($pay_method->api_secret_key == "" || $pay_method->salt == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Ccavenue settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {
					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//                    $params = array(
					//                        'key' => $pay_method->api_secret_key,
					//                        'api_publishable_key' => $pay_method->api_publishable_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'payment_detail' => $payment_details
					//                    );

					$this->session->set_userdata("params", $params);
					redirect(base_url("students/ccavenue"));
				}
			}
			else if ($pay_method->payment_type == "instamojo") {

				if ($pay_method->api_secret_key == "" || $pay_method->api_publishable_key == "" || $pay_method->salt == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Instamojo settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {
					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//                    $params = array(
					//                        'key' => $pay_method->api_secret_key,
					//                        'api_publishable_key' => $pay_method->api_publishable_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'payment_detail' => $payment_details
					//                    );

					$this->session->set_userdata("params", $params);
					redirect(base_url("students/instamojo"));
				}
			}
			else if ($pay_method->payment_type == "razorpay") {

				if ($pay_method->api_secret_key == "" || $pay_method->api_publishable_key == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Razorpay settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {
					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//                    $params = array(
					//                        'key' => $pay_method->api_publishable_key,
					//                        'api_publishable_key' => $pay_method->api_secret_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'amount_discount' => 0,
					//                        'amount_fine' => 0,
					//                        'payment_detail' => $payment_details
					//                    );

					$this->session->set_userdata("params", $params);
					redirect(base_url("students/razorpay"));
				}
			}
			else if ($pay_method->payment_type == "paytm") {
				if ($pay_method->api_secret_key == "" || $pay_method->api_publishable_key == "" || $pay_method->paytm_website == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Paytm settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {
					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//                    $params = array(
					//                        'key' => $pay_method->api_publishable_key,
					//                        'api_publishable_key' => $pay_method->api_secret_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'payment_detail' => $payment_details
					//                    );

					$this->session->set_userdata("params", $params);
					redirect(base_url("students/paytm"));
				}
			} else if ($pay_method->payment_type == "midtrans") {
				if ($pay_method->api_secret_key == "") {
					$this->session->set_flashdata('error', '<div class="alert alert-danger">Midtrans settings not available</div>');
					redirect($_SERVER['HTTP_REFERER']);
				} else {
					//                    $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					//                    $page = new stdClass();
					//                    $page->symbol = $this->setting[0]['currency_symbol'];
					//                    $page->currency_name = $this->setting[0]['currency'];
					//                    $params = array(
					//                        'key' => $pay_method->api_secret_key,
					//                        //'api_publishable_key' => $pay_method->api_secret_key,
					//                        'invoice' => $page,
					//                        'total' => $amount_balance,
					//                        'student_session_id' => $student_record['student_session_id'],
					//                        'guardian_phone' => $student_record['guardian_phone'],
					//                        'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					//                        'student_fees_master_id' => $student_fees_master_id,
					//                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//                        'student_id' => $student_id,
					//                        'payment_detail' => $payment_details
					//                    );

					$this->session->set_userdata("params", $params);
					redirect(base_url("students/midtrans"));
				}
			} else {
				$this->session->set_flashdata('error', 'Something wrong');
				redirect($_SERVER['HTTP_REFERER']);
			}
		} else {
			$this->session->set_flashdata('error', '<div class="alert alert-danger">Payment settings not available</div>');
			redirect($_SERVER['HTTP_REFERER']);
		}
	}

	private function calculateExtraFine($__result)
	{
		$fee_fine_amount = 0;
		$due_date = !empty($__result->due_date) && $__result->due_date != '0000-00-00' ? $__result->due_date : date('Y-m-d', strtotime($__result->created_at));
		if (!empty($due_date) && strtotime($due_date) < strtotime(date('Y-m-d'))) {
			if ($__result->fine_type == 'daily') {
				$date1 = date_create($due_date);
				$date2 = date_create(date('Y-m-d'));
				$diff = date_diff($date1, $date2);
				$no_of_day = $diff->format("%a");
				$fee_fine_amount = number_format(($__result->fine_daily * $no_of_day), 2, '.', '');
			} elseif ($__result->fine_type == 'fix') {
				$fee_fine_amount = $__result->fine_amount;
			}
		}
		return $fee_fine_amount;
	}
}