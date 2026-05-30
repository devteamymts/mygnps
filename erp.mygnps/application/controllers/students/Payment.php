<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

use Omnipay\Omnipay;

require_once(APPPATH . 'third_party/omnipay/vendor/autoload.php');

class Payment extends Student_Controller
{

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

	public function payFeeGroup()
	{

		if ($this->session->has_userdata("params")) {
			$this->session->unset_userdata("params");
		}
		$this->form_validation->set_error_delimiters('', '');
		$this->form_validation->set_rules('row_counter[]', 'Fees List', 'required|trim|xss_clean');
		$this->form_validation->set_rules('student_id', 'student id', 'required|trim|xss_clean');
		if ($this->form_validation->run() == false) {
			$data = array(
				'row_counter' => form_error('row_counter'),
			);
			$array = array('status' => 400, 'error' => $data);
		} else {
			if (empty($this->payment_method)) {
				$this->session->set_flashdata('error', '<div class="alert alert-danger">Payment settings not available</div>');
				$array = array('status' => 400, 'error' => '', 'msg' => 'Payment settings not available');
			} else {

				//////Add Params
				$student_id = $this->input->post('student_id');
				$total_amount_balance = 0;
				$student_record = $this->student_model->get($student_id);
				$pay_method = $this->paymentsetting_model->getActiveMethod();
				$page = new stdClass();
				$page->symbol = $this->setting[0]['currency_symbol'];
				$page->currency_name = $this->setting[0]['currency'];
				$params = array(
					'key' => $pay_method->api_secret_key,
					'api_publishable_key' => $pay_method->api_publishable_key ?? '',
					'invoice' => $page,
					'total' => $total_amount_balance,
					'student_session_id' => $student_record['student_session_id'],
					'guardian_phone' => $student_record['guardian_phone'],
					'name' => $student_record['firstname'] . " " . $student_record['lastname'],
					'student_fees_master_id' => [],
					'fee_groups_feetype_id' => [],
					'student_id' => $student_id,
					'original_amount' => [],
					'amount_fine' => [],
					'amount_discount' => [],
					'payment_detail' => [],
				);
				//////Add End
				$_student_fees_master_id = [];
				$_fee_groups_feetype_id = [];
				$_original_amount = [];
				$_amount_fine = [];
				$_amount_discount = [];
				$_payment_detail = [];
				$group_fee_groups_feetype_id = [];
				/////
				$total_row = $this->input->post('row_counter');
				foreach ($total_row as $total_row_key => $total_row_value) {
					$fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id_' . $total_row_value);
					array_push($group_fee_groups_feetype_id, $fee_groups_feetype_id);
				}
				$params['special_rebate'] = $this->checkForSpecialRebate($student_record['student_session_id'], $group_fee_groups_feetype_id);
				$special_rebate_distribution = $params['special_rebate'] != 0 ? number_format(($params['special_rebate'] / sizeof($total_row)), 2, '.', '') : 0;
				foreach ($total_row as $total_row_key => $total_row_value) {
					$data = array();
					$fee_groups_feetype_id = $data['fee_groups_feetype_id'] = $this->input->post('fee_groups_feetype_id_' . $total_row_value);
					$student_fees_master_id = $data['student_fees_master_id'] = $this->input->post('student_fees_master_id_' . $total_row_value);

					$result = $this->studentfeemaster_model->studentDeposit($data);
					$amount_balance = 0;
					$amount = 0;
					$amount_fine = 0;
					$amount_discount = 0;
					$amount_detail = json_decode($result->amount_detail);
					if (is_object($amount_detail)) {
						foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
							$amount = $amount + $amount_detail_value->amount;
							$amount_discount = $amount_discount + $amount_detail_value->amount_discount;
							$amount_fine = $amount_fine + $amount_detail_value->amount_fine;
						}
					}
					$amount_fine = $amount_fine + $this->calculateExtraFine($result);
					$amount_discount = $amount_discount + $special_rebate_distribution;
					$amount_balance = $result->amount - ($amount + $amount_discount) + $amount_fine;
					if ($result->is_system) {
						$amount_balance = $result->student_fees_master_amount - ($amount + $amount_discount);
					}
					$payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
					if (empty($payment_details->amount) && isset($result->student_fees_master_amount)) {
						$payment_details->amount = $result->student_fees_master_amount;
						$result->amount = $payment_details->amount;
					}

					$total_amount_balance = $total_amount_balance + $amount_balance;
					///
					array_push($_student_fees_master_id, $student_fees_master_id);
					array_push($_fee_groups_feetype_id, $fee_groups_feetype_id);
					array_push($_original_amount, $result->amount);
					array_push($_amount_fine, $amount_fine);
					array_push($_amount_discount, ($amount + $amount_discount));
					array_push($_payment_detail, $payment_details);
				}
				$params['student_fees_master_id'] = $_student_fees_master_id;
				$params['fee_groups_feetype_id'] = $_fee_groups_feetype_id;
				$params['original_amount'] = $_original_amount;
				$params['amount_fine'] = $_amount_fine;
				$params['amount_discount'] = $_amount_discount;
				$params['payment_detail'] = $_payment_detail;
				$params['total'] = $total_amount_balance;
				$params['is_group'] = 1;

				$this->session->set_userdata("params", $params);
				$response = $this->switchForPayment($pay_method);
				$array = array('status' => $response['status'], 'error' => '', 'msg' => $response['msg'], 'url' => $response['url']);
			}
		}
		echo json_encode($array);
	}

	private function checkForSpecialRebate($student_session_id, $group_fee_groups_feetype_id)
	{

		$student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id, null);
		$total_installment = 0;
		$total_future_unpaid_installment = 0;
		if (sizeof($student_due_fee) > 0) {
			foreach ($student_due_fee as $key => $fee) {
				foreach ($fee->fees as $fee_value) {
					$due_date = !empty($fee_value->due_date) && $fee_value->due_date != '0000-00-00' ? $fee_value->due_date : date('Y-m-d', strtotime($fee_value->created_at));
					if ($fee_value->code != 'Previous Session Balance') {
						$total_installment++;
						if (empty($fee_value->amount_detail) && in_array($fee_value->fee_groups_feetype_id, $group_fee_groups_feetype_id)) {
							$total_future_unpaid_installment++;
						}
					}
				}
			}
		}

		if ($total_future_unpaid_installment == $total_installment) {
			return 500;
		}
		return 0;
	}

	private function switchForPayment($pay_method)
	{
		$arr = [
			'status' => 200,
			'msg' => 'Redirect to checkout page...',
		];
		if ($pay_method->payment_type == "paypal") {
			//==========Start Paypal==========
			if ($pay_method->api_username == "" || $pay_method->api_password == "" || $pay_method->api_signature == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Paypal settings not available';
			} else {
				$arr['url'] = base_url("students/paypal");
			}
			//==========End Paypal==========
		} else if ($pay_method->payment_type == "paystack") {
			///=====================
			if ($pay_method->api_secret_key == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Paystack settings not available';
			} else {
				$arr['url'] = base_url("students/paystack");
			}

			//=======================
		} else if ($pay_method->payment_type == "stripe") {
			///=====================
			if ($pay_method->api_secret_key == "" || $pay_method->api_publishable_key == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Stripe settings not available';
			} else {
				$arr['url'] = base_url("students/stripe");
			}
			//=======================
		} else if ($pay_method->payment_type == "payu") {

			if ($pay_method->api_secret_key == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Payu settings not available';
			} else {
				$arr['url'] = base_url("students/payu");
			}
		} else if ($pay_method->payment_type == "ccavenue") {
			if ($pay_method->api_secret_key == "" || $pay_method->salt == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Ccavenue settings not available';
			} else {
				$arr['url'] = base_url("students/ccavenue");
			}
		} else if ($pay_method->payment_type == "instamojo") {

			if ($pay_method->api_secret_key == "" || $pay_method->api_publishable_key == "" || $pay_method->salt == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Instamojo settings not available';
			} else {
				$arr['url'] = base_url("students/instamojo");
			}
		} else if ($pay_method->payment_type == "razorpay") {

			if ($pay_method->api_secret_key == "" || $pay_method->api_publishable_key == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Razorpay settings not available';
			} else {
				$arr['url'] = base_url("students/razorpay");
			}
		} else if ($pay_method->payment_type == "paytm") {
			if ($pay_method->api_secret_key == "" || $pay_method->api_publishable_key == "" || $pay_method->paytm_website == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Paytm settings not available';
			} else {
				$arr['url'] = base_url("students/paytm");
			}
		} else if ($pay_method->payment_type == "midtrans") {
			if ($pay_method->api_secret_key == "") {
				$arr['status'] = 400;
				$arr['msg'] = 'Midtrans settings not available';
			} else {
				$arr['url'] = base_url("students/midtrans");
			}
		} else {
			$arr['status'] = 400;
			$arr['msg'] = 'Something wrong';
		}
		return $arr;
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

	public function pay($student_fees_master_id, $fee_groups_feetype_id, $student_id)
	{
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
			} else if ($pay_method->payment_type == "paystack") {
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
			} else if ($pay_method->payment_type == "stripe") {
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
			} else if ($pay_method->payment_type == "payu") {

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
			} else if ($pay_method->payment_type == "ccavenue") {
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
			} else if ($pay_method->payment_type == "instamojo") {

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
			} else if ($pay_method->payment_type == "razorpay") {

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
			} else if ($pay_method->payment_type == "paytm") {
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

			} else if ($pay_method->payment_type == "icici") {

				if (
					$pay_method->api_secret_key == "" || $pay_method->api_publishable_key == ""
				) {
					$this->session->set_flashdata(
						'error',
						'<div class="alert alert-danger">ICICI Bank payment settings not available</div>'
					);
					redirect($_SERVER['HTTP_REFERER']);
				} else {

					// Prepare ICICI payment params
					// $params = array(
					//     'merchant_id'   => $pay_method->merchant_id,
					//     'access_code'   => $pay_method->access_code,
					//     'working_key'   => $pay_method->working_key,

					//     'order_id'      => uniqid('ICICI_'),
					//     'amount'        => number_format($amount_balance, 2, '.', ''),
					//     'currency'      => 'INR',

					//     'redirect_url'  => site_url('students/icici_response'),
					//     'cancel_url'    => site_url('students/icici_response'),

					//     // Your internal data (VERY IMPORTANT)
					//     'student_id'    => $student_id,
					//     'student_session_id' => $student_record['student_session_id'],
					//     'student_fees_master_id' => $student_fees_master_id,
					//     'fee_groups_feetype_id' => $fee_groups_feetype_id,
					//     'guardian_phone' => $student_record['guardian_phone'],
					//     'student_name'  => $student_record['firstname'] . ' ' . $student_record['lastname']
					// );

					// Store data in session (same as Razorpay flow)
					$this->session->set_userdata("params", $params);

					// Redirect to ICICI payment init page
					redirect(base_url("students/icici"));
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

	public function paymentfailed()
	{
		$this->session->set_userdata('top_menu', 'Fees');
		$data['title'] = 'Invoice';
		$data['message'] = "dfsdfds";
		$setting_result = $this->setting_model->get();
		$data['settinglist'] = $setting_result;
		$this->load->view('layout/student/header', $data);
		$this->load->view('user/paymentfailed', $data);
		$this->load->view('layout/student/footer', $data);
	}

	public function successinvoice($invoice_id, $sub_invoice_id)
	{
		$this->session->set_userdata('top_menu', 'Fees');
		$data['title'] = 'Invoice';
		$setting_result = $this->setting_model->get();
		$data['settinglist'] = $setting_result;
		$studentfee = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
		$a = json_decode($studentfee->amount_detail);
		$record = $a->{$sub_invoice_id};

		$data['studentfee'] = $studentfee;
		$data['studentfee_detail'] = $record;
		$this->load->view('layout/student/header', $data);
		$this->load->view('user/invoice', $data);
		$this->load->view('layout/student/footer', $data);
	}

	public function icici_initiate()
    {
        // Production: Remove or conditionalize display_errors
        // ini_set('display_errors', 1);
        // ini_set('display_startup_errors', 1);
        // error_reporting(E_ALL);

        // ------------------------------------------------------------------------
        // 1. Validate session data
        // ------------------------------------------------------------------------
        $params = $this->session->userdata('params');
        // print_r($params);die;
        $token = $params['token'];
        if (empty($params) || !isset($params['total'], $params['name'], $params['guardian_phone'])) {
            log_message('error', 'ICICI Payment: Missing required session parameters');
            redirect('user/user/getfees');
            return;
        }

        // ------------------------------------------------------------------------
        // 2. Sanitize & prepare values
        // ------------------------------------------------------------------------
        $studentName = trim($params['father_name']);
        $mobile = '91' . trim($params['guardian_phone']);
        // $email = 'madhurima.web@ymtsindia.org';

        $originalAmount = (float) $params['original_amount'];
        // print_r($originalAmount);die;
        $fine = (float) ($params['amount_fine'] ?? 0);
        $discount = (float) ($params['amount_discount'] ?? 0);

        $finalAmount = $originalAmount + $fine - $discount;
        // print_r(   $params['amount_fine']  );die;

        if ($finalAmount <= 0) {
            log_message('error', 'ICICI Payment: Invalid final amount <= 0');
            show_error('Invalid payment amount. Please contact support.', 400);
        }

        $amountStr = number_format($params['total'], 2, '.', ''); // Ensures "1250.00" format

        // ------------------------------------------------------------------------
        // 3. Generate unique identifiers
        // ------------------------------------------------------------------------
        $invoiceNo = 'INV' . date('YmdHis');
        $merchantTxnNo = 'TXN' . time() . mt_rand(1000, 9999);
        $txnDate = date('YmdHis');

        $merchantId = trim('100000000375749');
        $aggregatorId = trim('100000000375748');
        $secretKey = trim('79f14c68-da38-43ed-b843-fb918d8c66c4');
        $returnUrl = base_url('welcome/icici_callback');

        $payload = [
            "merchantId" => $merchantId,
            "aggregatorID" => $aggregatorId,
            "merchantTxnNo" => $merchantTxnNo,
            "amount" => $amountStr,       // "100.00"
            "currencyCode" => "356",
            "txnDate" => $txnDate,
            "returnURL" => $returnUrl,
            "secureHash" => $secureHash,

            // Optional (NOT hashed)
            "customerName" => $studentName,
            "customerEmailID" => $params['email'] ?? '', 
            "customerMobileNo" => $mobile,
            "payType" => "0",
            "transactionType" => "SALE",
            "addlParam1" => "000",
            "addlParam2" => "111"
        ];
        // print_r($payload);die;
        // $hashParts = [
        //     'addlParam1'       => $payload['addlParam1'],
        //     'addlParam2'       => $payload['addlParam2'],
        //     'aggregatorID'     => $payload['aggregatorID'],
        //     'amount'           => $payload['amount'],
        //     'currencyCode'     => $payload['currencyCode'],
        //     'customerEmailID'  => $payload['customerEmailID'],
        //     'customerMobileNo' => $payload['customerMobileNo'],
        //     'customerName'     => $payload['customerName'],
        //     'merchantId'       => $payload['merchantId'],
        //     'merchantTxnNo'    => $payload['merchantTxnNo'],
        //     'payType'          => $payload['payType'],
        //     'returnURL'        => $payload['returnURL'],
        //     'transactionType'  => $payload['transactionType'],
        //     'txnDate'          => $payload['txnDate']
        // ];
        $hashString = implode('', [
            $payload['addlParam1'],
            $payload['addlParam2'],
            $payload['aggregatorID'],
            $payload['amount'],
            $payload['currencyCode'],
            $payload['customerEmailID'] ?? '', 
            $payload['customerMobileNo'],
            $payload['customerName'],
            $payload['merchantId'],
            $payload['merchantTxnNo'],
            $payload['payType'],
            $payload['returnURL'],
            $payload['transactionType'],
            $payload['txnDate']
            // $secretKey   //  ICICI secret key (MANDATORY)
        ]);


        $secureHash = $this->hmacDigest($hashString, $secretKey);

        $payload['secureHash'] = $secureHash;


        log_message('debug', 'ICICI Hash String: ' . $hashString);
        log_message('debug', 'ICICI secureHash: ' . $secureHash);

        $apiUrl = 'https://pgpay.icicibank.com/pg/api/v2/initiateSale';

        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 45,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $rawResponse = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);
        // print_r($rawResponse);die;
        date_default_timezone_set('Asia/Kolkata'); // or your timezone
        if ($curlErr || $httpCode !== 200) {
            log_message('error', "ICICI cURL failed → HTTP {$httpCode} | Error: {$curlErr} | Raw: {$rawResponse}");
            show_error('Payment gateway connection issue. Please try again later.', 503);
        }

        $response = json_decode($rawResponse, true);
        // print_r($response);die;
        // echo file_get_contents('https://api.ipify.org');
        // exit;
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            log_message('error', 'ICICI Invalid JSON response: ' . $rawResponse);
            show_error('Invalid response from payment gateway.', 500);
        }

        if (!isset($response['responseCode']) || $response['responseCode'] !== 'R1000') {
            $errMsg = $response['responseDescription'] ?? 'Unknown error';
            log_message('error', "ICICI Initiation failed: {$errMsg} | Full response: " . json_encode($response));
            show_error('Payment initiation failed: ' . htmlspecialchars($errMsg), 400);
        }

        // SAVE INITIATED PAYMENT (NO ERP UPDATE HERE)
        $data = [
            'student_id'               => $params['student_id'],
            'student_session_id'       => $params['student_session_id'],
            'student_fees_master_id'   => $params['student_fees_master_id'],
            'fee_groups_feetype_id'    => $params['fee_groups_feetype_id'],
            'installment_no'           => 1,
            'installment_label'        => $params['payment_detail']->type,
            'invoice_no'               => $invoiceNo,
            'merchant_txn_no'          =>  $merchantTxnNo,
            'payment_gateway'          => 'ICICI',
            'payment_mode'             => 'ONLINE',
            'base_amount'              => $params['original_amount'],
            'fine_amount'              => $params['amount_fine'],
            'discount_amount'          => $params['amount_discount'],
            'final_amount'             => $params['total'],
            'status'                   => 'INITIATED',
            'created_at'               => date('Y-m-d H:i:s'),
            'token'                    => $token,
			'payment_from'             => 'Parent Login'
        ];
        
        $this->db->insert('payment_transactions', $data);
        

        // $paymentUrl = $response['paymentURI'] ?? '';
        // print_r($paymentUrl);die;

        // if (empty($paymentUrl) || !filter_var($paymentUrl, FILTER_VALIDATE_URL)) {
        //     log_message('error', 'ICICI: No valid paymentURI received');
        //     show_error('No payment page received from gateway.', 500);
        // }

        if ($response['responseCode'] === 'R1000') {
            $redirectUrl = $response['redirectURI'] . '?tranCtx=' . $response['tranCtx'];
            // print_r($redirectUrl);die;
            redirect($redirectUrl);
        }

        // ------------------------------------------------------------------------
        // 9. (Optional) Save to DB – customize as needed
        // ------------------------------------------------------------------------
        /*
        $this->load->database();
        $this->db->insert('invoices', [
            'invoice_no'      => $invoiceNo,
            'student_name'    => $studentName,
            'mobile'          => $mobile,
            'amount'          => $amountStr,
            'merchant_txn_no' => $merchantTxnNo,
            'status'          => 'PENDING',
            'created_at'      => date('Y-m-d H:i:s'),
            'payment_url'     => $paymentUrl,
        ]);
        */

        // ------------------------------------------------------------------------
        // 10. Redirect to payment page
        // ------------------------------------------------------------------------
        // redirect($paymentUrl);
    }

   

    function hmacDigest($hashString, $secretKey) {
        // Create an HMAC digest using the SHA-256 algorithm
        $secureHash = hash_hmac('sha256', $hashString, $secretKey);
    
        return $secureHash;
    }
}