<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends Front_Controller
{
    public $payment_method;

    public $setting;
    public function __construct()
    {
        parent::__construct();
        $this->payment_method = $this->paymentsetting_model->getActiveMethod();
        $this->load->config('form-builder');
        $this->load->config('app-config');
        $this->load->library(array('mailer', 'form_builder'));
        $this->load->model(array('frontcms_setting_model', 'complaint_Model', 'Visitors_model', 'onlinestudent_model' , 'enquiry_model'));
        $this->blood_group = $this->config->item('bloodgroup');
        $this->load->library('Ajax_pagination');
        $this->load->library('module_lib');
        $this->banner_content = $this->config->item('ci_front_banner_content');
        $this->perPage = 12;
        $ban_notice_type = $this->config->item('ci_front_notice_content');
        $this->data['banner_notices'] = $this->cms_program_model->getByCategory($ban_notice_type, array('start' => 0, 'limit' => 5));
        $this->setting = $this->setting_model->get();

    }

    public function show_404()
    {
        $this->load->view('errors/error_message');
    }

    function sendReminder()
    {
        echo "Hello Test";
        $type = $this->input->post('type');
        $this->load->helper('custom_helper');

        if ($type == 'due_fee') {
            $admission_number = $this->input->post('admission_number');
            $due_fees = $this->input->post('due_fees');

            $admission_number = explode('_', $admission_number);
            $due_fees = explode('_', $due_fees);

            for ($i = 0; $i < count($admission_number); $i++) {
                $this->db->where('admission_no', $admission_number[$i]);
                $student_details = $this->db->get('students')->row();

                $whatsapp_number = '+' . str_replace(['+', '-'], '', $student_details->father_phone);
                sendWhatsAppMessage($whatsapp_number, 'This is Reminder to Pay Due fee Amount: ' . $due_fees[$i] . ' Student: ' . $student_details->firstname . ' ' . $student_details->lastname);
            }
        }

    }

    public function index()
    {
        $setting = $this->frontcms_setting_model->get();
        $this->data['active_menu'] = 'home';
        $this->data['page_side_bar'] = $setting->is_active_sidebar;
        $home_page = $this->config->item('ci_front_home_page_slug');
        $result = $this->cms_program_model->getByCategory($this->banner_content);
        $this->data['page'] = $this->cms_page_model->getBySlug($home_page);
        if (!empty($result)) {
            $this->data['banner_images'] = $this->cms_program_model->front_cms_program_photos($result[0]['id']);
        }

        $this->load_theme('home');
    }

    public function page($slug)
    {
        $page = $this->cms_page_model->getBySlug(urldecode($slug));
        if (!$page) {
            $this->data['page'] = $this->cms_page_model->getBySlug('404-page');
        } else {

            $this->data['page'] = $page;
        }

        if ($page['is_homepage']) {
            redirect('frontend');
        }
        $this->data['active_menu'] = $slug;
        $this->data['page_side_bar'] = $this->data['page']['sidebar'];
        $this->data['page_content_type'] = "";
        if (!empty($this->data['page']['category_content'])) {
            $content_array = $this->data['page']['category_content'];
            reset($content_array);
            $first_key = key($content_array);
            $totalRec = count($this->cms_program_model->getByCategory($content_array[$first_key]));
            $config['target'] = '#postList';
            $config['base_url'] = base_url() . 'welcome/ajaxPaginationData';
            $config['total_rows'] = $totalRec;
            $config['per_page'] = $this->perPage;
            $config['link_func'] = 'searchFilter';
            $this->ajax_pagination->initialize($config);
            //get the posts data
            $this->data['page']['category_content'][$first_key] = $this->cms_program_model->getByCategory($content_array[$first_key], array('limit' => $this->perPage));

            $this->data['page_content_type'] = $content_array[$first_key];
            //load the view
        }
        $this->data['page_form'] = false;

        if (strpos($page['description'], '[form-builder:') !== false) {
            $this->data['page_form'] = true;
            $start = '[form-builder:';
            $end = ']';

            $form_name = $this->customlib->getFormString($page['description'], $start, $end);

            $form = $this->config->item($form_name);
            // print_r($form);die;

            $this->data['form_name'] = $form_name;
            $this->data['form'] = $form;

            if (!empty($form)) {
                foreach ($form as $form_key => $form_value) {
                    if (isset($form_value['validation'])) {
                        $display_string = ucfirst(preg_replace('/[^A-Za-z0-9\-]/', ' ', $form_value['id']));
                        $this->form_validation->set_rules($form_value['id'], $display_string, $form_value['validation']);
                    }
                }
                if ($this->form_validation->run() == false) {

                } else {
                    $setting = $this->frontcms_setting_model->get();

                    $response_message = $form['email_title']['mail_response'];
                    $record = $this->input->post();

                    if ($record['form_name'] == 'contact_us') {
                        $email = $this->input->post('email');
                        $name = $this->input->post('name');
                        $cont_data = array(
                            'name' => $name . " (" . $email . ")",
                            'source' => 'Online',
                            'email' => $this->input->post('email'),
                            'purpose' => $this->input->post('subject'),
                            'date' => date('Y-m-d'),
                            'note' => $this->input->post('description') . " (Sent from online front site)",
                        );
                        $visitor_id = $this->Visitors_model->add($cont_data);
                    }

                    if ($record['form_name'] == 'complain') {
                        $complaint_data = array(
                            'complaint_type' => 'General',
                            'source' => 'Online',
                            'name' => $this->input->post('name'),
                            'email' => $this->input->post('email'),
                            'contact' => $this->input->post('contact_no'),
                            'date' => date('Y-m-d'),
                            'description' => $this->input->post('description'),
                        );
                        $complaint_id = $this->complaint_Model->add($complaint_data);
                    }

                    $email_subject = $record['email_title'];
                    $mail_body = "";
                    unset($record['email_title']);
                    unset($record['submit']);
                    foreach ($record as $fetch_k_record => $fetch_v_record) {
                        $mail_body .= ucwords($fetch_k_record) . ": " . $fetch_v_record;
                        $mail_body .= "<br/>";
                    }
                    if (!empty($setting) && $setting->contact_us_email != "") {

                        $this->mailer->send_mail($setting->contact_us_email, $email_subject, $mail_body);
                    }

                    $this->session->set_flashdata('msg', $response_message);
                    redirect('page/' . $slug, 'refresh');
                }
            }
        }

        $this->load_theme('pages/page');
    }

    public function ajaxPaginationData()
    {
        $page = $this->input->post('page');
        $page_content_type = $this->input->post('page_content_type');
        if (!$page) {
            $offset = 0;
        } else {
            $offset = $page;
        }
        $data['page_content_type'] = $page_content_type;
        //total rows count
        $totalRec = count($this->cms_program_model->getByCategory($page_content_type));
        //pagination configuration
        $config['target'] = '#postList';
        $config['base_url'] = base_url() . 'welcome/ajaxPaginationData';
        $config['total_rows'] = $totalRec;
        $config['per_page'] = $this->perPage;
        $config['link_func'] = 'searchFilter';
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data['category_content'] = $this->cms_program_model->getByCategory($page_content_type, array('start' => $offset, 'limit' => $this->perPage));
        //load the view
        $this->load->view('themes/default/pages/ajax-pagination-data', $data, false);
    }

    public function read($slug)
    {

        $this->data['active_menu'] = 'home';
        $page = $this->cms_program_model->getBySlug($slug);

        $this->data['page_side_bar'] = $page['sidebar'];
        $this->data['featured_image'] = $page['feature_image'];
        $this->data['page'] = $page;
        $this->load_theme('pages/read');
    }

    public function getSections()
    {

        $class_id = $this->input->post('class_id');
        $data = $this->section_model->getClassBySectionAll($class_id);
        echo json_encode($data);
    }

    public function admission()
    {

        if ($this->module_lib->hasActive('online_admission')) {

            $this->data['active_menu'] = 'online-admission';
            $page = array('title' => 'Online Admission Form', 'meta_title' => 'online admission form', 'meta_keyword' => 'online admission form', 'meta_description' => 'online admission form');

            $this->data['page_side_bar'] = false;
            $this->data['featured_image'] = false;
            $this->data['page'] = $page;

            ///============
            $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();


            ///////===
            $genderList = $this->customlib->getGender();
            $this->data['genderList'] = $genderList;
            $this->data['title'] = 'Add Student';
            $this->data['title_list'] = 'Recently Added Student';

            $data["student_categorize"] = 'class';
            $session = $this->setting_model->getCurrentSession();

            $class = $this->class_model->getAll();
            $this->data['classlist'] = $class;
            $userdata = $this->customlib->getUserData();

            $category = $this->category_model->get();
            $this->data['categorylist'] = $category;

            $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');

            if ($this->form_validation->run() == false) {

                $this->load_theme('pages/admission');
            } else {
                //==============
                $document_validate = true;
                $image_validate = $this->config->item('file_validate');

                if (isset($_FILES["document"]) && !empty($_FILES['document']['name'])) {

                    $file_type = $_FILES["document"]['type'];
                    $file_size = $_FILES["document"]["size"];
                    $file_name = $_FILES["document"]["name"];
                    $allowed_extension = $image_validate['allowed_extension'];
                    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $allowed_mime_type = $image_validate['allowed_mime_type'];
                    if ($files = filesize($_FILES['document']['tmp_name'])) {

                        if (!in_array($file_type, $allowed_mime_type)) {
                            $this->data['error_message'] = 'File Type Not Allowed';
                            $document_validate = false;
                        }

                        if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                            $this->data['error_message'] = 'Extension Not Allowed';
                            $document_validate = false;
                        }
                        if ($file_size > $image_validate['upload_size']) {
                            $this->data['error_message'] = 'File should be less than' . number_format($image_validate['upload_size'] / 1048576, 2) . " MB";
                            $document_validate = false;
                        }
                    }
                }
                //=========================
                if ($document_validate) {

                    $class_id = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');

                    $data = array(
                        'roll_no' => $this->input->post('roll_no'),
                        'mobileno' => $this->input->post('mobileno'),
                        'email' => $this->input->post('email'),
                        'firstname' => $this->input->post('firstname'),
                        'lastname' => $this->input->post('lastname'),
                        'class_section_id' => $this->input->post('section_id'),
                        'guardian_is' => $this->input->post('guardian_is'),
                        'dob' => date('Y-m-d', strtotime($this->input->post('dob'))),
                        'current_address' => $this->input->post('current_address'),
                        'permanent_address' => $this->input->post('permanent_address'),
                        'father_name' => $this->input->post('father_name'),
                        'father_phone' => $this->input->post('father_phone'),
                        'father_occupation' => $this->input->post('father_occupation'),
                        'mother_name' => $this->input->post('mother_name'),
                        'mother_phone' => $this->input->post('mother_phone'),
                        'mother_occupation' => $this->input->post('mother_occupation'),
                        'guardian_occupation' => $this->input->post('guardian_occupation'),
                        'guardian_email' => $this->input->post('guardian_email'),
                        'gender' => $this->input->post('gender'),
                        'guardian_name' => $this->input->post('guardian_name'),
                        'guardian_relation' => $this->input->post('guardian_relation'),
                        'guardian_phone' => $this->input->post('guardian_phone'),
                        'guardian_address' => $this->input->post('guardian_address'),
                        'admission_date' => date('Y/m/d'),
                        'measurement_date' => date('Y/m/d'),
                    );
                    if (isset($_FILES["document"]) && !empty($_FILES['document']['name'])) {
                        $time = md5($_FILES["document"]['name'] . microtime());
                        $fileInfo = pathinfo($_FILES["document"]["name"]);
                        $doc_name = $time . '.' . $fileInfo['extension'];
                        move_uploaded_file($_FILES["document"]["tmp_name"], "./uploads/student_documents/online_admission_doc/" . $doc_name);

                        $data['document'] = $doc_name;
                    }

                    $insert_id = $this->onlinestudent_model->add($data);

                    $this->session->set_flashdata('msg', '<div class="alert alert-success">Thanks for registration. Please note your reference number ' . $insert_id . ' for further communication.</div>');

                    redirect($_SERVER['HTTP_REFERER'], 'refresh');
                }

                $this->load_theme('pages/admission');
            }
        }
    }



    // public function getfeesByParent($id, $class_id, $section_id, $student_session_id)
    // {
    //     $student_data = [
    //         '1' => $id,
    //         '2' => $class_id,
    //         '3' => $section_id,
    //         '4' => $student_session_id
    //     ];
    //     $this->session->set_userdata('student_data', $student_data);

    //     $student = $this->student_model->getStudentByClassSectionID($class_id, $section_id, $id);
    //     $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id);
    //     $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student_session_id);

    //     $data['student'] = $student;
    //     $data['student_due_fee'] = $student_due_fee;
    //     $data['student_discount_fee'] = $student_discount_fee;

    //     // Check if AJAX request
    //     if ($this->input->is_ajax_request()) {
    //         // Prepare email
    //         $message = $this->load->view('emails/fee_details', $data, true); // create a view for email
    //         $this->load->library('email');
    //         $this->email->from('school@example.com', 'School Name');
    //         $this->email->to('madhurima.web@ymtsindia.org');
    //         $this->email->subject('Fee Details');
    //         $this->email->message($message);

    //         if ($this->email->send()) {
    //             echo 'success';
    //         } else {
    //             echo 'error';
    //         }
    //     } else {
    //         // Normal page load
    //         $this->load->view('studentfeepaymentwithoutlogin', $data);
    //     }
    // }
    public function getfeesByParent($id, $class_id, $section_id, $student_session_id)
    {
        $student_data = ['1' => $id, '2' => $class_id, '3' => $section_id, '4' => $student_session_id];
        $this->session->set_userdata('student_data', $student_data);
        $this->session->set_userdata('top_menu', 'fees');
        $this->session->set_userdata('sub_menu', 'student/getFees');
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $paymentoption = $this->customlib->checkPaypalDisplay();
        $data['paymentoption'] = $paymentoption;
        $data['payment_method'] = false;
        if (!empty($this->payment_method)) {
            $data['payment_method'] = true;
        }
        $student_id = $id;
        $student = $this->student_model->getStudentByClassSectionID($class_id, $section_id, $student_id);
        $class_id = $class_id;
        $section_id = $section_id;
        $data['title'] = 'Student Details';
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id, null);
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student_session_id);
        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee'] = $student_due_fee;
        $data['student'] = $student;
        // $this->load->view('layout/student/header', $data);
        $this->load->view('studentfeepaymentwithoutlogin', $data);
        // $this->load->view('layout/student/footer', $data); }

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


    public function payfeesByParent($student_fees_master_id, $fee_groups_feetype_id, $student_id, $token)
    {
        // print_r($token);die;
        date_default_timezone_set($this->setting[0]['timezone']);
        if (!$student_fees_master_id || !$fee_groups_feetype_id || !$student_id || !$token) {
            show_error("Missing required parameters", 400);
            return;
        }
        // print_r($token);die;

        // Validate token from DB if you're storing it
        $link = $this->db->where([
            'student_id' => $student_id,
            'fee_master_id' => $student_fees_master_id,
            'fee_group_fee_type_id' => $fee_groups_feetype_id,
            'token' => $token
        ])->get('payment_links')->row();
        // print_r($link->token);die;

        if (!$link) {
            echo "The token you used is invalid or has expired. If you're having trouble, please contact support for assistance.";
            return;
        }

        if (strtotime($link->expiry) < time()) {
            echo "This link has expired for security reasons. If you still need access, please request a new link or contact support for assistance. Thank you!";
            return;
        }

        if ($link->used == 1) {
            echo "This payment link has already been used. Your fees have been successfully paid — no further action is needed. Thank you!";
            return;
        }
        $this->session->unset_userdata("params");


        if (!empty($this->payment_method)) {

            // $data = array();
            // $data['fee_groups_feetype_id'] = $fee_groups_feetype_id;
            // $data['student_fees_master_id'] = $student_fees_master_id;
            // $result = $this->studentfeemaster_model->studentDeposit($data);
            // $amount_balance = 0;
            $amount = 0;
            $amount_fine = 0;
            $amount_discount = 0;
            // $amount_detail = json_decode($result->amount_detail);
            // $paid_amount = 0;
            // $amount_there = false;
            // if (is_object($amount_detail)) {
            //     foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
            //         $amount_there = true;
            //         $paid_amount = $amount + $amount_detail_value->amount;
            //         $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
            //         $amount_fine = $amount_fine + $amount_detail_value->amount_fine;
            //     }
            // }

            // //It's doubled the fine
            // if (!$amount_there) {
            //     $amount_fine = $amount_fine + $this->calculateExtraFine($result);
            // }


            // $amount_balance = $result->amount - ($paid_amount + $amount_discount) + $amount_fine;

            // if ($result->is_system) {
            //     $amount_balance = $result->student_fees_master_amount - ($amount + $amount_discount);
            // }
            $student_record = $this->student_model->get($student_id);
            // print_r($student_record);die;
            $data = array();

            $remain_amount_object = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
            // print_r($remain_amount_object);die;
            $discount_not_applied = $this->getNotAppliedDiscount($student_record['student_session_id']);
            $remain_amount = json_decode($remain_amount_object)->balance;
            $remain_amount_fine = json_decode($remain_amount_object)->fine_amount;

            $datas = array();
            $datas['fee_groups_feetype_id'] = $fee_groups_feetype_id;
            $datas['student_fees_master_id'] = $student_fees_master_id;
            $result = $this->studentfeemaster_model->studentDeposit($datas);

            if (!empty($result) && !empty($result->amount_detail)) {
                $remain_amount_fine = 0;
            }


            $array = array('status' => 'success', 'error' => '', 'balance' => $remain_amount, 'discount_not_applied' => $discount_not_applied, 'remain_amount_fine' => $remain_amount_fine, 'date_approval' => 0, 'discount_approval' => 0);
            // print_r($array);die;


            // print_r($student_record);die;
            $pay_method = $this->paymentsetting_model->getActiveMethod();

            //////Add
            $payment_details = $this->feegrouptype_model->getFeeGroupByID($fee_groups_feetype_id);
            // print_r($payment_details);die;
            $page = new stdClass();
            $page->symbol = $this->setting[0]['currency_symbol'];
            $page->currency_name = $this->setting[0]['currency'];

            $params = array(
                'key' => $pay_method->api_secret_key,
                'api_publishable_key' => $pay_method->api_publishable_key ?? '',
                'invoice' => $page,
                'total' => $remain_amount + $remain_amount_fine,
                'student_session_id' => $student_record['student_session_id'],
                'guardian_phone' => $student_record['guardian_phone'],
                'name' => $student_record['firstname'] . " " . $student_record['lastname'],
                'student_fees_master_id' => $student_fees_master_id,
                'fee_groups_feetype_id' => $fee_groups_feetype_id,
                'student_id' => $student_id,
                'original_amount' => $result->amount,
                'amount_fine' => $remain_amount_fine,
                'amount_discount' => ($amount + $amount_discount),
                'payment_detail' => $payment_details,
                'father_name' => $student_record['father_name'],
                'class' => $student_record['class'],
                'section' => $student_record['section'],
                'admission_no' => $student_record['admission_no'],
                'due_date' => $payment_details->due_date,
                'fees_type' => $payment_details->type,
                'token' => $token

            );
            // print_r($params);die;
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
                    // redirect(base_url("students/razorpay"));
                    redirect(base_url("welcome/payWithRazorPay"));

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
            }  else if ($pay_method->payment_type == "icici") {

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
                    redirect(base_url("welcome/payWithIcici"));
                }
            }
            else {
                $this->session->set_flashdata('error', 'Something wrong');
                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            $this->session->set_flashdata('error', '<div class="alert alert-danger">Payment settings not available</div>');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }




    public function payWithRazorPay()
    {
        $params = $this->session->userdata('params');
   
        $data = array();
        $data['params'] = $params;
        $data['setting'] = $this->setting;
        $data['api_error'] = array();
        $student_fees_master_id = $params['student_fees_master_id'];
        $fee_groups_feetype_id = $params['fee_groups_feetype_id'];
        $student_id = $params['student_id'];
        $total = $params['total'];

        $data['name'] = $params['name'];

        $data['merchant_order_id'] = time() . "01";
        $data['txnid'] = time() . "02";
        $data['token'] = $params['token'];
        // print_r(   $data['token'] );die;
        $data['title'] = 'Student Fee';
        $data['return_url'] = site_url() . 'welcome/callback';

        $data['total'] = $total * 100;
        $data['amount'] = $total;
        $data['key_id'] = 'rzp_live_rlCrMKlvxRc8yv';
        $data['currency_code'] = 'INR';

        $this->load->view('razorpay', $data);
    }

    public function paystack_pay()
    {
        // print_r($_POST);die;
        $this->form_validation->set_rules('phone', $this->lang->line('phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array();
            $data['params'] = $this->session->userdata('params');
            $data['setting'] = $this->setting;
            $data['api_error'] = $data['api_error'] = array();
            $this->load->view('student/instamojo', $data);
        } else {
            $params = $this->session->userdata('params');
            $data = array();
            $student_fees_master_id = $params['student_fees_master_id'];
            $fee_groups_feetype_id = $params['fee_groups_feetype_id'];
            $student_id = $params['student_id'];
            $total = $params['total'];

            $data['student_fees_master_id'] = $student_fees_master_id;
            $data['fee_groups_feetype_id'] = $fee_groups_feetype_id;
            $data['student_id'] = $student_id;
            $data['total'] = $total * 100;
            $data['symbol'] = $params['invoice']->symbol;
            $data['currency_name'] = $params['invoice']->currency_name;
            $data['name'] = $params['name'];
            $data['guardian_phone'] = $params['guardian_phone'];

            if (isset($data)) {
                $result = array();
                $amount = $data['total'];
                $ref = time() . "02";
                $callback_url = base_url() . 'students/paystack/verify_payment/' . $ref;
                $postdata = array('email' => $_POST['email'], 'amount' => $amount, "reference" => $ref, "callback_url" => $callback_url);
                $url = "https://api.paystack.co/transaction/initialize";
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postdata));  //Post Fields
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                //
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                $headers = [
                    'Authorization: Bearer ' . $this->api_config->api_secret_key,
                    'Content-Type: application/json',
                ];
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                $request = curl_exec($ch);
                curl_close($ch);
                $result = json_decode($request, true);

                if ($result['status']) {

                    $redir = $result['data']['authorization_url'];
                    header("Location: " . $redir);
                } else {

                    $data['params'] = $this->session->userdata('params');
                    $data['setting'] = $this->setting;
                    $data['api_error'] = $data['api_error'] = $result['message'];
                    $this->load->view('student/paystack', $data);
                }
            }
        }
    }

    public function callback()
    {
        // 1️⃣ Read POST data
        $payment_id = $this->input->post('razorpay_payment_id', TRUE);
        $token = $this->input->post('token', TRUE);
        $params = $this->session->userdata('params');
        $ip_address = $this->input->ip_address();   // ✅ correct for CI3

        try {
            // zero
            $data = [
                'name' => 'zero',
                'ip_address' => $ip_address,
                'error' => implode(' , ', [
                    $payment_id,
                    $token,
                    $params['student_fees_master_id'] ?? null,
                    $params['fee_groups_feetype_id'] ?? null
                ])
            ];

            $this->db->insert('razorpay_error_logs', $data);  // ✅ CI3 correct
        } catch (Exception $e) {

            $data = [
                'name' => 'zero',
                'ip_address' => $ip_address,
                'error' => 'invalid data in params'
            ];

            $this->db->insert('razorpay_error_logs', $data);  // ❗ You forgot to insert here
        }

        // 2️⃣ If session lost, reload params
        if (empty($params) && !empty($token)) {

            $payment_link = $this->db
                ->where('token', $token)
                ->get('payment_links')
                ->row_array();

            if ($payment_link) {
                $params = $payment_link;
            } else {

                // one
                $data = [
                    'name' => 'one',
                    'error' => 'Razorpay callback failed — no session or token record found.'
                ];
                $this->db->insert('razorpay_error_logs', $data);

                log_message('error', 'Razorpay callback failed — no session or token record found.');

                echo json_encode(['error' => 'Missing session or token data']);
                return;
            }
        }

        // 4️⃣ Prepare payment record
        $json_array = [
            'amount' => $params['total'],
            'date' => date('Y-m-d'),
            'amount_discount' => $params['amount_discount'] ?? 0,
            'amount_fine' => $params['amount_fine'] ?? 0,
            'description' => "Online fees deposit through Razorpay TXN ID : " . $payment_id,
            'received_by' => '',
            'payment_mode' => 'Razorpay',
        ];

        $data = [
            'student_fees_master_id' => $params['student_fees_master_id'],
            'fee_groups_feetype_id' => $params['fee_groups_feetype_id'],
            'amount_detail' => $json_array
        ];

        $total_amount = $params['total'];
        $send_to = $params['guardian_phone'] ?? null;

        try {
            // 5️⃣ Save fee deposit
            $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to, '');
            $invoice_detail = json_decode($inserted_id);

            $array = [
                'invoice_id' => $invoice_detail->invoice_id,
                'sub_invoice_id' => $invoice_detail->sub_invoice_id
            ];

            // 6️⃣ Mark link as used
            if (!empty($params['token'])) {
                $this->db->where('token', $params['token'])
                    ->update('payment_links', ['used' => 1]);
            }

            // 8️⃣ Send final response
            echo json_encode($array);

        } catch (Exception $e) {

            // three
            $data = [
                'name' => 'three',
                'error' => $e->getMessage()
            ];
            $this->db->insert('razorpay_error_logs', $data);

            log_message('error', 'DB save failed for Razorpay payment ' . $payment_id . ' : ' . $e->getMessage());

            echo json_encode(['error' => 'Payment not saved']);
        }
    }



    //2 public function callback()
    // {
    //     // 1️⃣ Read POST data safely
    //     $payment_id = $this->input->post('razorpay_payment_id', TRUE);
    //     $token = $this->input->post('token', TRUE);
    //     $params = $this->session->userdata('params');
    
    //     // 2️⃣ Fallback: if session lost, reload params from DB
    //     if (empty($params) && !empty($token)) {
    //         $payment_link = $this->db->where('token', $token)->get('payment_links')->row_array();
    //         if ($payment_link) {
    //             $params = $payment_link;
    //         } else {
    //             log_message('error', 'Razorpay callback failed — no session or token record found.');
    //             echo json_encode(['error' => 'Missing session or token data']);
    //             return;
    //         }
    //     }
    
    //     // 3️⃣ Verify payment with Razorpay (optional but recommended)
    //     // try {
    //     //     $api = new Razorpay\Api\Api(RAZORPAY_KEY_ID, RAZORPAY_SECRET_KEY);
    //     //     $payment = $api->payment->fetch($payment_id);
    //     //     if ($payment->status !== 'captured') {
    //     //         log_message('error', 'Payment not captured: ' . $payment_id);
    //     //         echo json_encode(['error' => 'Payment not captured']);
    //     //         return;
    //     //     }
    //     // } catch (Exception $e) {
    //     //     log_message('error', 'Razorpay verification failed: ' . $e->getMessage());
    //     //     echo json_encode(['error' => 'Verification failed']);
    //     //     return;
    //     // }
    
    //     // 4️⃣ Build payment record
    //     $json_array = [
    //         'amount' => $params['total'],
    //         'date' => date('Y-m-d'),
    //         'amount_discount' => $params['amount_discount'] ?? 0,
    //         'amount_fine' => $params['amount_fine'] ?? 0,
    //         'description' => "Online fees deposit through Razorpay TXN ID : " . $payment_id,
    //         'received_by' => '',
    //         'payment_mode' => 'Razorpay',
    //     ];
    
    //     $data = [
    //         'student_fees_master_id' => $params['student_fees_master_id'],
    //         'fee_groups_feetype_id' => $params['fee_groups_feetype_id'],
    //         'amount_detail' => $json_array
    //     ];
    
    //     $total_amount = $params['total'];
    //     $send_to = $params['guardian_phone'] ?? null;
    
    //     try {
    //         // 5️⃣ Insert into student fee master
    //         $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to);
    //         $invoice_detail = json_decode($inserted_id);
    //         $array = [
    //             'invoice_id' => $invoice_detail->invoice_id,
    //             'sub_invoice_id' => $invoice_detail->sub_invoice_id
    //         ];
    
    //         // 6️⃣ Mark payment link as used
    //         if (!empty($params['token'])) {
    //             $this->db->where('token', $params['token'])->update('payment_links', ['used' => 1]);
    //         }
    
    //         // 7️⃣ Send SMS notification
    //         $student_info = $this->student_model->studentDetailById($params['student_id']);
    //         if (!empty($student_info)) {
    //             $guardian_name = explode(' ', $student_info->{$student_info->guardian_is . '_name'})[0];
    //             $guardian_phone = $student_info->{$student_info->guardian_is . '_phone'};
    
    //             $data_arr = [
    //                 'gurdian_name' => $guardian_name,
    //                 'amount' => $total_amount,
    //                 'phone' => $guardian_phone,
    //             ];
    
    //             try {
    //                 $this->mailsmsconf->sendOnlySMS('fee_received', $data_arr);
    //             } catch (Exception $e) {
    //                 log_message('error', 'SMS sending failed: ' . $e->getMessage());
    //             } finally {
    //                 echo json_encode($array); // ✅ send one clean JSON response
    //             }
                
    //         }
    
    //         // 8️⃣ Return clean response (only once)
    //         echo json_encode($array);
    //     } catch (Exception $e) {
    //         log_message('error', 'DB save failed for Razorpay payment ' . $payment_id . ' : ' . $e->getMessage());
    //         echo json_encode(['error' => 'Payment not saved']);
    //     }
    // }
    

    //1 public function callback()
    // {
    //     $params = $this->session->userdata('params');

    //     if (empty($params)) {
    //         log_message('error', 'Razorpay callback: session params missing');
    //         echo json_encode(['error' => 'Invalid session']);
    //         return;
    //     }

    //     $payment_id = $this->input->post('razorpay_payment_id', TRUE);
    //     $order_id = $this->input->post('razorpay_order_id', TRUE);
    //     $razorpay_signature = $this->input->post('razorpay_signature', TRUE);

    //     // Verify Razorpay signature
    //     $generated_signature = hash_hmac('sha256', $order_id . '|' . $payment_id, RAZORPAY_SECRET_KEY);
    //     if ($generated_signature !== $razorpay_signature) {
    //         log_message('error', 'Razorpay signature verification failed');
    //         echo json_encode(['error' => 'Payment verification failed']);
    //         return;
    //     }

    //     $json_array = [
    //         'amount' => $params['total'],
    //         'date' => date('Y-m-d'),
    //         'amount_discount' => $params['amount_discount'] ?? 0,
    //         'amount_fine' => $params['amount_fine'] ?? 0,
    //         'description' => "Online fees deposit through Razorpay TXN ID : $payment_id",
    //         'received_by' => '',
    //         'payment_mode' => 'Razorpay',
    //     ];

    //     $data = [
    //         'student_fees_master_id' => $params['student_fees_master_id'],
    //         'fee_groups_feetype_id' => $params['fee_groups_feetype_id'],
    //         'amount_detail' => $json_array
    //     ];

    //     $total_amount = $params['total'];
    //     $send_to = $params['guardian_phone'];

    //     try {
    //         $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to);
    //         $invoice_detail = json_decode($inserted_id);
    //         $array = [
    //             'invoice_id' => $invoice_detail->invoice_id,
    //             'sub_invoice_id' => $invoice_detail->sub_invoice_id
    //         ];

    //         if (!empty($params['token'])) {
    //             $this->db->where('token', $params['token'])->update('payment_links', ['used' => 1]);
    //         }

    //         $student_info = $this->student_model->studentDetailById($params['student_id']);
    //         if (!empty($student_info)) {
    //             $guardian_name_field = $student_info->guardian_is . '_name';
    //             $guardian_phone_field = $student_info->guardian_is . '_phone';

    //             $guardian_name_parts = explode(' ', $student_info->$guardian_name_field);
    //             $guardian_name = $guardian_name_parts[0];

    //             $data_arr = [
    //                 'gurdian_name' => $guardian_name,
    //                 'amount' => $total_amount,
    //                 'phone' => $student_info->$guardian_phone_field,
    //             ];

    //             $this->mailsmsconf->sendOnlySMS('fee_received', $data_arr);
    //         }

    //         echo json_encode($array);

    //     } catch (Exception $e) {
    //         log_message('error', 'Razorpay callback error: ' . $e->getMessage());
    //         echo json_encode(['error' => 'Payment processing failed']);
    //     }
    // }


    public function getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id, $changeDate = null)
    {
        // print_r($student_fees_master_id);die;
        $data = array();
        if (empty($changeDate)) {
            $changeDate = date('Y-m-d');
        }
        $data['fee_groups_feetype_id'] = $fee_groups_feetype_id;
        $data['student_fees_master_id'] = $student_fees_master_id;
        $result = $this->studentfeemaster_model->studentDeposit($data);
        $amount_balance = 0;
        $amount = 0;
        $amount_fine = 0;
        $amount_discount = 0;
        $fine_amount = 0;
        $fee_fine_amount = 0;
        $due_amt = $result->amount;

        if (!empty($result->due_date) && strtotime($result->due_date) < strtotime($changeDate)) {
            if ($result->fine_type == 'daily') {
                $date1 = date_create($result->due_date);
                $date2 = date_create($changeDate);
                $diff = date_diff($date1, $date2);
                $no_of_day = $diff->format("%a");
                $fee_fine_amount = number_format(($result->fine_daily * $no_of_day), 2, '.', '');
            } elseif ($result->fine_type == 'fix') {
                $fee_fine_amount = $result->fine_amount;
            }
        }

        if ($result->is_system) {
            $due_amt = $result->student_fees_master_amount;
        }

        $amount_detail = json_decode($result->amount_detail);

        if (is_object($amount_detail)) {

            foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                $amount = $amount + $amount_detail_value->amount;
                $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
                $amount_fine = $amount_fine + $amount_detail_value->amount_fine;
            }
        }

        $amount_balance = $due_amt - ($amount + $amount_discount - $amount_fine);
        $amount_balance = abs($amount_balance);

        $fine_amount = abs($amount_fine - $fee_fine_amount);
        if (!empty($result->amount_detail)) {
            $fine_amount = 0;
        }
        $array = array('status' => 'success', 'error' => '', 'balance' => $amount_balance, 'fine_amount' => $fine_amount);

        return json_encode($array);
    }

    public function getNotAppliedDiscount($student_session_id)
    {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }





    public function getcollectfee()
    {
        return 'hiii';

        // $setting_result = $this->setting_model->get();
        // $data['settinglist'] = $setting_result;
        // $record = $this->input->post('data');
        // $record_array = json_decode($record);
        // $group_fee_groups_feetype_id = [];
        // $fees_array = array();
        // foreach ($record_array as $key => $value) {
        //     $fee_groups_feetype_id = $value->fee_groups_feetype_id;
        //     $fee_master_id = $value->fee_master_id;
        //     $fee_session_group_id = $value->fee_session_group_id;
        //     array_push($group_fee_groups_feetype_id, $fee_groups_feetype_id);
        //     $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
        //     $fees_array[] = $feeList;
        // }
        // $data['special_rebate'] = $this->checkForSpecialRebate($group_fee_groups_feetype_id);
        // $data['feearray'] = $fees_array;

        // $result = array(
        //     'view' => $this->load->view('studentfee/getcollectfeeforstudent', $data, true),
        // );

        // $this->output->set_output(json_encode($result));
    }


    public function successinvoice($invoice_id, $sub_invoice_id)
    {
        // print_r($sub_invoice_id);die;
        $this->session->set_userdata('top_menu', 'Fees');
        $data['title'] = 'Invoice';
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $studentfee = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
        // print_r($studentfee);die;
        $a = json_decode($studentfee->amount_detail);

        $record = $a->{$sub_invoice_id};
        // print_r($record);die;
        $data['studentfee'] = $studentfee;
        $data['studentfee_detail'] = $record;
        // $this->load->view('layout/student/header', $data);
        $this->load->view('parent_invoice', $data);
        // $this->load->view('layout/student/footer', $data);

    }
    public function printFeesByGroupArray()
    {
        // print_r('hii');
        $setting_result = $this->setting_model->get();

        $data['settinglist'] = $setting_result;
        $record = $this->input->post('data');
        // print_r($record);die;
        $record_array = json_decode($record);
        $fees_array = array();
        foreach ($record_array as $key => $value) {
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id = $value->fee_master_id;
            $fee_session_group_id = $value->fee_session_group_id;
            $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $fees_array[] = $feeList;
        }
        $data['feearray'] = $fees_array;
        // print_r($data);die;
        $this->load->view('print/printFeesByGroupArray', $data);
    }

    public function admitcard()
    {
        $this->session->set_userdata('source', 'admitcard');
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/admitcard');
        $examgroup_result = $this->db->from('exam_groups')->get();
        $data['examgrouplist'] = $examgroup_result->result();
        $admitcard_result = $this->db->from('template_admitcards')->get();
        $data['admitcardlist'] = $admitcard_result->result();
        $class = $this->class_model->get();
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;

        $this->form_validation->set_rules('admission_number', 'Admission Number', 'trim|required|xss_clean|regex_match[/^[0-9]+$/]');
        $this->form_validation->set_rules('dob', 'Date Of Birth', 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
            $session_id = $this->setting_model->getCurrentSession();
            $admission_number = $this->input->post('admission_number');
            $dateofbirth = $this->input->post('dob');
            $admitcard_template = $this->input->post('admitcard');

            $sql1 = "SELECT ss.id student_session_id,s.id student_id,s.firstname,s.is_active,s.lastname,s.admission_no,s.dob,s.father_name,c.class class_name,c.id class_id,se.section section_name
            from students s join student_session ss on ss.student_id = s.id
            join sections se on ss.section_id = se.id
            join classes c on c.id = ss.class_id
            where  s.admission_no = $admission_number and s.dob = '$dateofbirth'  order by ss.id desc limit 1";
            // print_r($sql1);die;

            $query1 = $this->db->query($sql1);
            $stud_session = $query1->result_array();
            // print_r($stud_session);die;
            if (empty($stud_session)) {
                $data['error'] = 'Invalid Student Details';
                $data['show_student_confirm'] = false;
            } else {
                if ($stud_session[0]['is_active'] == 'yes') {

                    $sql = " SELECT es.exam_id ,ee.exam exam_name,ee.exam_group_id from exam_subject_schedule es join exam_group_class_batch_exams ee on ee.id = es.exam_id where es.class_id = '" . $stud_session[0]['class_id'] . "' and es.print_admitcard = 'yes' group by es.exam_id ";
                    // print_r($sql);die;
                    $query = $this->db->query($sql);
                    $data['exams_list'] = $query->result_array();
                    $data['student_details'] = $stud_session;
                    // print_r($data['exams_list']);die;
                    if (!empty($data['student_details'])) {
                        $data['show_student_confirm'] = true;
                    }
                    $student_session_id = $stud_session[0]['student_session_id'];
                    $student_Array = array();
                    $data['admitcard_template'] = $admitcard_template;
                    $student_total_fees = $this->studentfeemaster_model->getStudentFees($student_session_id, null);

                } else {
                    $data['error'] = 'TC Generated';
                    $data['show_student_confirm'] = false;
                }


            }

        }
        $this->load->view('website_admitcard', $data);

    }

    public function website_printCard()
    {
     
        // ini_set('display_errors', 1);
        // ini_set('display_startup_errors', 1);
        // error_reporting(E_ALL);
        
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo json_encode(['status' => 0, 'error' => validation_errors()]);
            return;
        }
        date_default_timezone_set($this->setting[0]['timezone']);
        $student_session_id = $this->input->post('student_session_id');
        $student_id = $this->input->post('student_id');
        $exam_id = $this->input->post('exam_id');
        $exam_group_id = $this->input->post('exam_group_id');
        $class_id = $this->input->post('class_id');

        // print_r($class_id);
        // echo '<br>Type: ' . gettype($class_id);
        // die;
        
        $exam = $this->db->get_where('exam_group_class_batch_exams', ['id' => $exam_id])->row_array();
        if (!$exam) {
            echo json_encode(['status' => 0, 'error' => "Exam not found."]);
            return;
        }
        $is_final_exam = $exam['is_final'];

        $student_total_fees = $this->studentfeemaster_model->getStudentFees($student_session_id, null);

        // print_r($student_total_fees);die;
        $pending_fees = [];
        foreach ($student_total_fees as $fee_group) {
            foreach ($fee_group->fees as $fee) {
                // print_r($fee);die;

                $amount = floatval($fee->amount);
                $amount_detail = $fee->amount_detail;
                $amount_paid = 0;
                $discount = 0;
                $fine = 0;

                if (!empty($amount_detail) && $amount_detail != "0") {
                    $details = json_decode($amount_detail, true);
                    // print_r($details);die;
                    foreach ($details as $d) {
                        $amount_paid += isset($d['amount']) ? floatval($d['amount']) : 0;
                        $discount += isset($d['amount_discount']) ? floatval($d['amount_discount']) : 0;
                        $fine += isset($d['amount_fine']) ? floatval($d['amount_fine']) : 0;
                    }
                }

                $balance = $amount - $discount + $fine - $amount_paid;

                // print_r($balance);die;
                // Decide which fees are required
                $is_required_fee = false;
                if ($is_final_exam == 'false' && in_array($fee->type, ["Admission Fees", "1st Installment"])) {
                    // print_r('hiii');die;
                    $is_required_fee = true;
                } elseif ($is_final_exam != 'false') {
                   
                    $is_required_fee = true; // All fees for final
                }
                // print_r($is_required_fee);
                if ($balance > 0 && $is_required_fee) {
                    $token = $this->generatePaymentToken($student_id, $fee->id, $fee->fee_groups_feetype_id);
                    // print_r
                    $pending_fees[$fee->type] = base_url("welcome/payfeesByParent/" . $fee->id . '/' . $fee->fee_groups_feetype_id . '/' . $student_id . '/' . $token);
                }
            }
        }

        // print_r('jdfghutyu');die;
        // ❌ Pending fees → return JSON
        if (!empty($pending_fees)) {
            echo json_encode([
                'status' => 0,
                'error' => 'Some fees are pending. Please pay before generating admit card.',
                'payment_links' => $pending_fees
            ]);
            return;
        }

        // 0️⃣ Get existing admit card for this student & exam
        $record = $this->db
            ->where('student_id', $student_id)
            ->where('exam_id', $exam_id)
            ->get('website_admitcards')
            ->row_array();
            // print_r($record);die;
           
        $data['created_admitcard_date'] = $record['created_at'];
            

        if (empty($record)) {
            // No row exists yet → first insert
            $data = [
                'student_id' => $student_id,
                'class_id' => $class_id,
                'exam_id' => $exam_id,
                'student_session_id' => $student_session_id,
                'status' => 1, // first generation
            ];

            $this->db->insert('website_admitcards', $data);

            // Get auto-increment ID
            $insert_id = $this->db->insert_id();

            // Generate admit card ID
            $admit_card_id = 'ADM-' . $insert_id;

            // Update admit_card_id in the same row
            $this->db->where('id', $insert_id);
            $this->db->update('website_admitcards', ['admit_card_id' => $admit_card_id]);

        } else {
            // Row exists → check status


            // Increment status
            $new_status = $record['status'] + 1;

            $this->db->where('id', $record['id']);
            $this->db->update('website_admitcards', ['status' => $new_status, 'created_at' => date('Y-m-d H:i:s')]);

            // Use existing admit_card_id
            $admit_card_id = $record['admit_card_id'];
        }

        // ✅ Continue printing logic
        $data['admit_card_id'] = $admit_card_id;



        // ✅ All fees paid → generate admit card
        $data['exam_subjects'] = $this->db->query(
            "SELECT ee.exam, s.name subject_name, esss.date exam_date, esss.start_time,
                esss.duration, esss.room room_no, esss.max_marks, esss.min_marks
         FROM exam_group_class_batch_exams ee
         JOIN exam_subject_schedule esss ON esss.exam_id = ee.id
         JOIN subjects s ON s.id = esss.subject_id
         WHERE esss.class_id = ? AND ee.id = ? AND ee.exam_group_id = ?
         GROUP BY s.id, s.name, ee.exam
         ORDER BY esss.date ASC",
            [$class_id, $exam_id, $exam_group_id]
        )->result_array();

        $data['student_details'] = $this->db->query(
            "SELECT ss.id student_session_id, s.image, ss.roll_number, ses.session,
                s.id student_id, s.firstname, s.lastname, s.admission_no,
                s.dob, s.father_name, c.class class_name, c.id class_id,
                se.section section_name
         FROM students s
         JOIN student_session ss ON ss.student_id = s.id
         JOIN sections se ON ss.section_id = se.id
         JOIN classes c ON c.id = ss.class_id
         JOIN sessions ses ON ses.id = ss.session_id
         WHERE s.id = ?
         ORDER BY ss.id DESC LIMIT 1",
            [$student_id]
        )->result_array();

        if (empty($data['student_details'])) {
            echo json_encode(['status' => 0, 'error' => "Student not found."]);
            return;
        }

        $data['exam'] = $exam['exam'];
        // print_r($data['exam']);die;
        $student_admit_cards = $this->load->view('_print_admitcard', $data, true);



        echo json_encode(['status' => 1, 'page' => $student_admit_cards]);
    }

    private function generatePaymentToken($student_id, $fee_master_id, $fee_group_feetype_id)
    {
        $token = bin2hex(random_bytes(16));   // secure 32-char token
        $expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $this->db->insert('payment_links', [
            'token' => $token,
            'student_id' => $student_id,
            'fee_master_id' => $fee_master_id,
            'fee_group_fee_type_id' => $fee_group_feetype_id,
            'expiry' => $expiry,
            'used' => 0
        ]);

        return $token;
    }


    function getByClass()
    {
        $class_id = $this->input->get('class_id');

        $data = $this->section_model->getClassBySection($class_id);




        echo json_encode($data);
    }

    public function paymentSuccess($student_fees_master_id, $fee_groups_feetype_id, $invoice_no)
    {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
        $this->session->set_userdata('top_menu', 'Fees');
        $data['title'] = 'Invoice';
    
        // Settings
        $data['settinglist'] = $this->setting_model->get();
    
        // Fetch fee + student details
        $studentfee = $this->studentfeemaster_model
            ->getFeeByInvoiceId(
                $student_fees_master_id,
                $fee_groups_feetype_id
            );
            // print_r($studentfee);die;
    
        if (empty($studentfee)) {
            show_error('Invalid payment receipt');
        }
        $a = json_decode($studentfee->amount_detail);

        $record = $a->{$invoice_no};
        // print_r($record);die;
        $data['studentfee'] = $studentfee;
        $data['studentfee_detail'] = $record;
        // Load invoice view
        $this->load->view('parent_invoice', $data);
    }

    public function payWithIcici()
    {
        $params = $this->session->userdata('params');
        // print_r($params);die;
   
        $data = array();
        $data['params'] = $params;
        $data['setting'] = $this->setting;
        $data['api_error'] = array();
        $student_fees_master_id = $params['student_fees_master_id'];
        $fee_groups_feetype_id = $params['fee_groups_feetype_id'];
        $student_id = $params['student_id'];
        $total = $params['total'];

        $data['name'] = $params['name'];

        $data['merchant_order_id'] = time() . "01";
        $data['txnid'] = time() . "02";
        $data['token'] = $params['token'];
        // print_r(   $data['token'] );die;
        $data['title'] = 'Student Fee';
        $data['return_url'] = site_url() . 'welcome/callback';

        $data['total'] = $total * 100;
        $data['amount'] = $total;
        $data['key_id'] = 'rzp_live_rlCrMKlvxRc8yv';
        $data['currency_code'] = 'INR';

        $this->load->view('icici', $data);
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
            'payment_from'             => 'Payment Link'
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

    public function icici_callback()
    {
        $data = $this->input->post();
        // print_r($data['merchantTxnNo']);die;
        // Enable logging for debugging
        log_message('info', 'ICICI CALLBACK: ' . json_encode($data));
        date_default_timezone_set('Asia/Kolkata'); // or your timezone
        // Display errors for dev (remove in production)
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
    
        // Check if payment was successful
        if (!isset($data['responseCode']) || $data['responseCode'] !== '0000') {

            $this->db->where('merchant_txn_no', $data['merchantTxnNo']);
            $this->db->update('payment_transactions', [
                'status' => 'FAILED',
                'gateway_payment_id' => $data['bankTxnNo'] ?? null,
                'failure_reason' => $data['responseMessage'] ?? 'Payment failed',
                'gateway_response' => json_encode($data),
                'updated_at' => date('Y-m-d H:i:s')
            ]);


            // Default message
            $message = "Sorry! Your payment could not be completed. Please try again.";
        
            // Optional: use gateway message if available
            if (!empty($data['responseMessage'])) {
                $message = $data['responseMessage'];
            }
        
            echo "
                <div style='
                    max-width:500px;
                    margin:50px auto;
                    padding:20px;
                    border:1px solid #f5c6cb;
                    background:#f8d7da;
                    color:#721c24;
                    border-radius:8px;
                    font-family:Arial;
                    text-align:center;
                '>
                    <h2>Payment Failed ❌</h2>
                    <p>{$message}</p>
                    <p>Please contact support if the amount was deducted.</p>
                </div>
            ";
            exit;
        }
        $payment_transaction_details = $this->studentfeemaster_model->getTransactionDetails($data['merchantTxnNo']);
        // print_r($data['merchantTxnNo']);die;
        // print_r($payment_transaction_details[0]->token);die;
        date_default_timezone_set('Asia/Kolkata'); // or your timezone

        // Payment successful, update transaction
        $this->db->where('merchant_txn_no', $data['merchantTxnNo']);
        $this->db->update('payment_transactions', [
            'status' => 'SUCCESS',
            'gateway_payment_id' => $data['bankTxnNo'] ?? null,
            'gateway_response' => json_encode($data),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        if (!empty($data['merchantTxnNo'])) {
            $this->db->where('token', $payment_transaction_details[0]->token)
                ->update('payment_links', ['used' => 1]);
        }
    
        // Get student & fee details
        $student_data = $this->student_model->get_icici_deposite_details($data['merchantTxnNo']);
        if (empty($student_data)) {
            echo "<h2>Student data not found!</h2>";
            exit;
        }
    
        $student_fees_details = $this->student_model->get_deposite_details(
            $student_data[0]->student_fees_master_id,
            $student_data[0]->fee_groups_feetype_id
        );
    
        // Prepare new invoice
        $created_date = date('Y-m-d', strtotime($student_data[0]->created_at));
        $newInvoice = [
            "amount" => $student_data[0]->final_amount,
            "date" => $created_date,
            "description" => "Online fees deposit through ICICI TXN ID " . $student_data[0]->merchant_txn_no,
            "received_by" => "",
            "payment_mode" => "ICICI"
        ];

        // print_r($student_fees_details);die;
    
        if (!empty($student_fees_details)) {
            // Existing fees, add new invoice
            $row = $student_fees_details[0]; // CI object
    
            // Decode existing JSON
            $amountDetail = json_decode($row->amount_detail, true);
            $invoice_no = count($amountDetail) + 1; // next invoice number
    
            $newInvoice['inv_no'] = $invoice_no;
            $newInvoice['amount_discount'] = 0.00;
            $newInvoice['amount_fine'] = 0.00;
    
            $amountDetail[$invoice_no] = $newInvoice;
    
            // Encode back to JSON
            $updatedJson = json_encode($amountDetail, JSON_UNESCAPED_SLASHES);
    
            // Update DB
            $sql = "
                UPDATE student_fees_deposite 
                SET amount_detail = " . $this->db->escape($updatedJson) . ",
                    updated_at = NOW()
                WHERE id = " . $row->id . "
            ";
            $this->db->query($sql);
    
            $redirect_invoice_no = $invoice_no;
    
        } else {
            // First invoice, insert new record
            $newInvoice['inv_no'] = 1;
            $newInvoice['amount_discount'] = $student_data[0]->discount_amount;
            $newInvoice['amount_fine'] = $student_data[0]->fine_amount;
    
            $amountDetail = [
                1 => $newInvoice
            ];
    
            $insertData = [
                'student_fees_master_id' => $student_data[0]->student_fees_master_id,
                'fee_groups_feetype_id' => $student_data[0]->fee_groups_feetype_id,
                'amount_detail' => json_encode($amountDetail, JSON_UNESCAPED_SLASHES),
                'created_at' => date('Y-m-d H:i:s')
            ];
    
            $this->db->insert('student_fees_deposite', $insertData);
    
            $redirect_invoice_no = 1;
        }
    
        // Redirect to payment success page
        redirect(base_url(
            'welcome/paymentSuccess/' .
            $student_data[0]->student_fees_master_id . '/' .
            $student_data[0]->fee_groups_feetype_id . '/' .
            $redirect_invoice_no
        ));
        exit;
    }

    function hmacDigest($hashString, $secretKey) {
        // Create an HMAC digest using the SHA-256 algorithm
        $secureHash = hash_hmac('sha256', $hashString, $secretKey);
    
        return $secureHash;
    }

    // public function sendEnquiryRemainders($key = null)
    // {
    //     error_reporting(E_ALL);
    //     ini_set('display_errors', 1);

    //     // 🔐 Security check
    //     if ($key !== 'MY_SECRET_KEY_123') {
    //         echo "Unauthorized access!";
    //         return;
    //     }

    //     // 📝 Start log
    //     file_put_contents(
    //         FCPATH . "auto_enquiry_log.txt",
    //         date('Y-m-d H:i:s') . " => Enquiry Reminder Cron Started\n",
    //         FILE_APPEND
    //     );

    //     // 1️⃣ Get active enquiries
    //     $enquirylist = $this->enquiry_model->getenquiry_list(null, 'active');
    //     // print_r($enquirylist);die;

    //     if (empty($enquirylist)) {
    //         echo "No active enquiries found.";
    //         return;
    //     }

    //     // 2️⃣ Get enquiry reminder config (interval)
    //     $enquiry_reminder = $this->db
    //         ->where([
    //             'is_active' => 1,
    //             'reminder_type' => 'enquiry'
    //         ])
    //         ->get('fees_reminder')
    //         ->row();
    //     // print_r($enquiry_reminder);die;
    //     if (!$enquiry_reminder) {
    //         echo "No active enquiry reminder configuration found.";
    //         return;
    //     }

    //     // Interval from DB (2 days)
    //     $interval = $enquiry_reminder->day;

    //     $today = new DateTime();
    //     $sent_count = 0;

    //     // 3️⃣ Loop enquiries
    //     // print_r($enquirylist);die;
    //     foreach ($enquirylist as $enquiry) {
    //         // Safety check
    //         if (empty($enquiry['created_on']) || empty($enquiry['father_mobile_no'])) {
    //             continue;
    //         }

    //         $createdAt = new DateTime($enquiry['created_on']);
    //         $days_diff = $createdAt->diff($today)->days;
    //         // print_r($days_diff);
    //         // print_r($interval);
    //         // die;

    //         // ❌ Skip same-day
    //         if ($days_diff <= 0) {
    //             continue;
    //         }

    //         // ✅ Send reminder every X days (2 days)
    //         if ($days_diff % $interval == 0) {
    //             // WhatsApp / SMS data
    //             $data = [
    //                 'enquiry_id' => $enquiry['id'],
    //                 'father_name' => $enquiry->parent_name ?? 'Parent',
    //                 'student_name' => $enquiry['first_name'] ?? '',
    //                 'mobile' => '9347456017',
    //                 'class' => $enquiry['classname'],
    //                 'days' => $days_diff
    //             ];
    //             // print_r($data);die;

    //             // 📤 Send reminder
    //             $this->sendEnquiryWhatsappReminder($data);

    //             $sent_count++;

    //             // 📝 Log per enquiry
    //             // log_message(
    //             //     'info',
    //             //     "Enquiry reminder sent | Enquiry ID: {$enquiry['id']} | Day: {$days_diff}"
    //             // );
    //         }
    //     }

    //     // ✅ Final output
    //     echo "Total enquiry reminders sent today: {$sent_count}";

    //     log_message('info', "$sent_count enquiry reminders sent.");

    //     file_put_contents(
    //         FCPATH . "auto_enquiry_log.txt",
    //         date('Y-m-d H:i:s') . " => Enquiry Reminder Cron Finished | Sent: {$sent_count}\n",
    //         FILE_APPEND
    //     );
    // }

    public function sendEnquiryRemainders($key = null)
    {
        if ($key !== 'MY_SECRET_KEY_123') {
            echo "Unauthorized access!";
            return;
        }

        file_put_contents(
            FCPATH . "auto_enquiry_log.txt",
            date('Y-m-d H:i:s') . " => Enquiry Daily Reminder Cron Started\n",
            FILE_APPEND
        );

        $fee_reminders = $this->db->where('is_active', 1)
            ->where('reminder_type', 'enquiry')
            ->get('fees_reminder')
            ->result();
        // print_r($fee_reminders);die;
        if (empty($fee_reminders)) {
            echo "<br><strong> No active fee reminders found.</strong>";
            return;
        }

        // Get only ACTIVE enquiries
        $enquirylist = $this->enquiry_model->getenquiry_list(null, 'active');

        // echo "<pre>";
        // print_r($enquirylist);die;

        if (empty($enquirylist)) {
            echo "No active enquiries found.";
            return;
        }

        $sent_count = 0;

        foreach ($enquirylist as $enquiry) {

            if (empty($enquiry['father_mobile_no'])) {
                continue;
            }

            $data = [
                'enquiry_id' => $enquiry['id'],
                'father_name' => $enquiry['parent_name'] ?? 'Parent',
                'student_name' => $enquiry['first_name'] ?? '',
                'mobile' => $enquiry['father_mobile_no'],
                'class' => $enquiry['classname'],
            ];
            $created_date = new DateTime($enquiry['created_on']);
            $today = new DateTime('today');
            $days_since_enquiry = $today->diff($created_date)->days;

            foreach ($fee_reminders as $reminder) {

                $days = (int) $reminder->day;

                if ($days <= 0)
                    continue;

                if (
                    $days_since_enquiry > 0 &&
                    $days_since_enquiry % $days == 0
                ) {
                    $this->sendEnquiryWhatsappReminder($data);

                    $sent_count++;
                    break;
                }
            }
        }
        log_message(
            'info',
            "Daily enquiry reminder sent | Enquiry ID: {$enquiry['id']}"
        );

        echo "Total daily enquiry reminders sent: {$sent_count}";

        file_put_contents(
            FCPATH . "auto_enquiry_log.txt",
            date('Y-m-d H:i:s') . " => Daily Enquiry Reminder Cron Finished | Sent: {$sent_count}\n",
            FILE_APPEND
        );
    }
    
    public function sendEnquiryWhatsappReminder($data)
    {
        // print_r($data);die;
        $bodyParams = [
            $data['student_name'],
            $data['class'],
            '+91 9165609333',
            $data['student_name'],
            $data['class'],
            '+91 9165609333'
        ];
        // print_r($days);die;
        $phone = $data['mobile']; // choose mother_phone if needed
        if (empty($phone))
            return;
        $phone = '91' . preg_replace('/\D/', '', $phone);
        // WhatsApp API details
        $token = '55fb1d2c1a867159dff41a4de431cbdf176fb9c09a23aa611f56cc3a71d535dd';
        $apiUrl = "https://app.veblika.com/api/v2/whatsapp-business/messages";
        $phoneNoId = '459283053940328';
        $templateName = 'enquiry_remainder_001';  // your approved WhatsApp template
        $languageCode = 'en';
        // Prepare WhatsApp message payload
        $payload = [
            'to' => $phone,
            'phoneNoId' => $phoneNoId,
            'type' => 'template',
            'name' => $templateName,
            'language' => ['code' => $languageCode],
            'bodyParams' => $bodyParams,

        ];
        // print_r($payload);die;
        // Send request
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        log_message('info', "WhatsApp fee {$type} reminder ({$days} days) sent to {$phone} for {$details['name']} - HTTP {$httpCode}");
        // print_r($response);die;
        return [
            'http_code' => $httpCode,
            'response' => $response
        ];
    }

    public function student_admission_details($student_id)
    {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        $student = $this->student_model->get($student_id);
        // print_r($student);die;
        if (!empty($student) && $student['status'] == 0) {
            $house = $this->db->select('s.house_name')
            ->from('school_houses s')
            ->join('students','s.id = students.school_house_id')
            ->where('students.id', $student_id)
            ->get()
            ->row();
            // print_r($house);die;
        
        $student['house_name'] = $house ? $house->house_name : '';
            $data['student'] = $student;
            
            $this->load->view('new_admission_details_form', $data);
        } elseif ($student['status'] == 1) {
            $this->load->view('new_admission_details_updated_form');
        } else {
            echo "This Link is Expaired";
        }
    }

    // public function submit_admission_form()
    // {
    //     $student_id = $this->input->post('student_id');
    //     $student = $this->student_model->get($student_id);

    //     $guardianIs = strtolower($student['guardian_is']); // FIXED + SAFE

    //     $updateData = [
    //         'firstname' => $this->input->post('first_name'),
    //         'lastname' => $this->input->post('last_name'),
    //         'father_name' => $this->input->post('father_name'),
    //         'mother_name' => $this->input->post('mother_name'),
    //         'father_phone' => $this->input->post('father_phone'),
    //         'mother_phone' => $this->input->post('mother_phone'),
    //         'dob' => $this->input->post('dob'),
    //         'status' => $this->input->post('status'),
    //         'current_address_line1' => $this->input->post('address')
    //     ];

    //     // ✅ Auto-sync guardian details
    //     if ($guardianIs === 'father') {
    //         $updateData['guardian_name'] = $this->input->post('father_name');
    //         $updateData['guardian_phone'] = $this->input->post('father_phone');
    //     } elseif ($guardianIs === 'mother') {
    //         $updateData['guardian_name'] = $this->input->post('mother_name');
    //         $updateData['guardian_phone'] = $this->input->post('mother_phone');
    //     }
    //     $updated = $this->student_model->update_admission_details($student_id, $updateData);
    //     if ($updated) {
    //         $this->load->view('new_admission_details_updated_form');
    //     }
        
    // }
    public function submit_admission_form()
{
    $this->load->library('form_validation');

    // ✅ Validation Rules
    $this->form_validation->set_rules('first_name', 'First Name', 'required|trim|alpha');
    $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim|alpha');
    $this->form_validation->set_rules('father_name', 'Father Name', 'required|trim');
    $this->form_validation->set_rules('mother_name', 'Mother Name', 'required|trim');
    $this->form_validation->set_rules('father_phone', 'Father Mobile', 'required|numeric|exact_length[10]');
    $this->form_validation->set_rules('mother_phone', 'Mother Mobile', 'required|numeric|exact_length[10]');
    $this->form_validation->set_rules('dob', 'Date of Birth', 'required');
    $this->form_validation->set_rules('address', 'Address', 'required|trim');

    if ($this->form_validation->run() == FALSE) {
        // ❌ Validation failed
        $student_id = $this->input->post('student_id');
        $data['student'] = $this->student_model->get($student_id);

        $this->load->view('new_admission_details_form', $data);
    } else {
        // ✅ Validation passed

        $student_id = $this->input->post('student_id');
        // print_r($student_id);die;
        $student = $this->student_model->get($student_id);

        $guardianIs = strtolower($student['guardian_is']);

        $updateData = [
            'firstname' => $this->input->post('first_name'),
            'lastname' => $this->input->post('last_name'),
            'father_name' => $this->input->post('father_name'),
            'mother_name' => $this->input->post('mother_name'),
            'father_phone' => $this->input->post('father_phone'),
            'mother_phone' => $this->input->post('mother_phone'),
            'dob' => $this->input->post('dob'),
            'status' => $this->input->post('status'),
            'current_address_line1' => $this->input->post('address')
        ];

        // ✅ Auto-sync guardian
        if ($guardianIs === 'father') {
            $updateData['guardian_name'] = $this->input->post('father_name');
            $updateData['guardian_phone'] = $this->input->post('father_phone');
        } elseif ($guardianIs === 'mother') {
            $updateData['guardian_name'] = $this->input->post('mother_name');
            $updateData['guardian_phone'] = $this->input->post('mother_phone');
        }

        $updated = $this->student_model->update_admission_details($student_id, $updateData);

        if ($updated) {
            $this->load->view('new_admission_details_updated_form');
        }
    }
}


// public function sendDataToOtherSite($id)
// {
//     $payload = ["record_id" => $id];

//     $ch = curl_init("http://10.10.43.15/welcome/receive_data");

//     curl_setopt_array($ch, [
//         CURLOPT_RETURNTRANSFER => true,
//         CURLOPT_POST => true,
//         CURLOPT_POSTFIELDS => json_encode($payload),
//         CURLOPT_HTTPHEADER => [
//             "Content-Type: application/json",
//             "X-API-KEY: JOSHNA_22_01_2004"
//         ],
//         CURLOPT_TIMEOUT => 30
//     ]);

//     $response = curl_exec($ch);

//     if ($response === false) {
//         die("CURL ERROR: " . curl_error($ch));
//     }

//     $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

//     curl_close($ch);

//     echo "HTTP CODE: " . $httpCode . "<br>";
//     echo "<pre>";
//     print_r($response);
//     die;
// }

// public function student_certificates($type = '', $student){
//     print_r($student);die;

// }
// public function student_certificates($type = '',$encoded = '')
// {
//     $student = json_decode(base64_decode(urldecode($encoded)), true);

//     print_r($student);
// }


// public function student_certificates($type = '', $encoded = '')
// {
//     $secret = "Madhurima";

//     $decoded = urldecode($encoded);

//     // Split payload and signature
//     $parts = explode('.', $decoded);

//     if (count($parts) !== 2) {
//         die('Invalid data format');
//     }

//     list($payload, $signature) = $parts;

//     // Verify signature
//     $expectedSignature = hash_hmac('sha256', $payload, $secret);

//     if (!hash_equals($expectedSignature, $signature)) {
//         die('Data tampered or invalid');
//     }
//     $data['type'] = $type;

//     if ($type == 'internship_completion_letter') {
//         $data['title'] = 'Internship Completion Letter';

//     } elseif ($type == 'internship_certificate') {
//         $data['title'] = 'Internship Certificate';

//     } elseif ($type == 'project_completion_letter') {
//         $data['title'] = 'Project Completion Letter';

//     } else {
//         $data['title'] = 'Student Details';
//     }

//     // Decode actual data
//     $data['student'] = json_decode(base64_decode($payload), true);
//     print_r($data['student']);die;

//     $this->load->view('show_student_details.php', $data);

// }

// public function sc($type = '', $encoded = '')
// {
//     /* Decode URL payload */
//     $json = rawurldecode($encoded);

//     /* Convert JSON to Array */
//     $student = json_decode($json, true);

//     if (!$student) {
//         die('Invalid Data');
//     }

//     /* Type Title */
//     if ($type == '1' || $type == 'internship_completion_letter') {
//         $data['title'] = 'Internship Completion Letter';
//         $data['type']  = 'internship_completion_letter';

//     } elseif ($type == '2' || $type == 'internship_certificate') {
//         $data['title'] = 'Internship Certificate';
//         $data['type']  = 'internship_certificate';

//     } elseif ($type == '3' || $type == 'project_completion_letter') {
//         $data['title'] = 'Project Completion Letter';
//         $data['type']  = 'project_completion_letter';

//     } else {
//         $data['title'] = 'Student Details';
//         $data['type']  = $type;
//     }

//     /* Convert Numeric Keys to Normal Keys */
//     $data['student'] = [
//         'id'                   => $student['1'] ?? '',
//         'name'                 => $student['2'] ?? '',
//         'course'               => $student['3'] ?? '',
//         'college'              => $student['4'] ?? '',
//         'domain'               => $student['5'] ?? '',
//         // 'duration_from'        => $student['6'] ?? '',
//         // 'duration_to'          => $student['7'] ?? '',
//         // 'update_duration_from' => $student['8'] ?? '',
//         // 'update_duration_to'   => $student['9'] ?? '',
//         // 'duration'             => $student['10'] ?? '',
//     ];

//     $this->load->view('show_student_details', $data);
// }
public function sc($type = '', $encoded = '')
{
    // print_r('hii');die;
    /* Fix & issue */
    $plain_text = urldecode(str_replace('&', '%26', $encoded));

    /* Convert string to array */
    $student = explode('|', $plain_text);
// print_r($student);die;
    if (empty($student)) {
        die('Invalid Data');
    }

    /* Type Title */
    if ($type == '1' || $type == 'internship_completion_letter') {

        $data['title'] = 'Internship Completion Letter';
        $data['type']  = 'internship_completion_letter';

    } elseif ($type == '2' || $type == 'internship_certificate') {

        $data['title'] = 'Internship Certificate';
        $data['type']  = 'internship_certificate';

    } elseif ($type == '3' || $type == 'project_completion_letter') {

        $data['title'] = 'Project Completion Letter';
        $data['type']  = 'project_completion_letter';

    } elseif ($type == '4' || $type == 'internship_acceptance_letter') {

        $data['title'] = 'Internship Acceptance Letter';

    }elseif ($type == '5' || $type == 'project_confirmation_letter') {
        $data['title'] = 'Project Confirmation Letter';
    }
     else {

        $data['title'] = 'Student Details';
        $data['type']  = $type;
    }

    $data['student'] = [
        'id'       => trim($student[0] ?? ''),
        'name'     => trim($student[1] ?? ''),
        'course'   => trim($student[2] ?? ''),
        'college'  => trim($student[3] ?? ''),
        'domain'   => trim($student[4] ?? ''),
    ];

    $this->load->view('show_student_details', $data);
}

public function show_student_details($type, $enq_id)
{
   
    $data['type'] = $type;

    if ($type == 'internship_completion_letter') {
        $data['title'] = 'Internship Completion Letter';

    } elseif ($type == 'internship_certificate') {
        $data['title'] = 'Internship Certificate';

    } elseif ($type == 'project_completion_letter') {
        $data['title'] = 'Project Completion Letter';

    }
     else {
        $data['title'] = 'Student Details';
    }

    $query = $this->db->query($sql, array($enq_id));

    $data['student'] = $query->row();   // ✅ single record
    print_r($data['student']);
    die;
    $this->load->view('show_student_details.php', $data);
}

}
