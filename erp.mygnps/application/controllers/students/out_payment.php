<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

use Omnipay\Omnipay;

require_once(APPPATH . 'third_party/omnipay/vendor/autoload.php');

class Out_payment extends Front_Controller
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
		$this->school_name = 'Gomti Nandan Public School';
		$this->school_setting = $this->setting_model->get();
		$this->setting = $this->setting_model->get();
	}

	function index() {
		echo "Hello";
	}

	function testPayment() {
		print_r($this->payment_method);
		print_r($this->school_setting);
		print_r($this->setting);
	}
}