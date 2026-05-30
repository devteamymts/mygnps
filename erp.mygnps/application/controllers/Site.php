<?php


if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Site extends Public_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->check_installation();
        if ($this->config->item('installed') == true) {
            $this->db->reconnect();
        }

        $this->load->model("staff_model");
        $this->load->library('Auth');
        $this->load->library('Enc_lib');
        $this->load->library('customlib');
        $this->load->library('mailsmsconf');
        $this->load->library('mailer');
        $this->load->config('ci-blog');
        $this->mailer;
    }
 
    private function check_installation()
    {
        if ($this->uri->segment(1) !== 'install') {
            $this->load->config('migration');
            if ($this->config->item('installed') == false && $this->config->item('migration_enabled') == false) {
                redirect(base_url() . 'install/start');
            } else {
                if (is_dir(APPPATH . 'controllers/install')) {
                    echo '<h3>Delete the install folder from application/controllers/install</h3>';
                    die;
                }
            }
        }
    }

    function login()
    {


        $ip_address = $this->input->ip_address();
        // print_r('hiii');die;
        $app_name = $this->setting_model->get();

        $app_name = $app_name[0]['name'];

        if ($this->auth->logged_in()) {
            $this->auth->is_logged_in(true);
        }

        $data = array();
        $data['title'] = 'Login';
        $school = $this->setting_model->get();

        $data['name'] = $app_name;

        $notice_content = $this->config->item('ci_front_notice_content');
        $notices = $this->cms_program_model->getByCategory($notice_content, array('start' => 0, 'limit' => 5));
        $data['notice'] = $notices;
        $data['school'] = $school[0];
        $this->form_validation->set_rules('username', $this->lang->line('username'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('password', $this->lang->line('password'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $data['name'] = $app_name;
            $this->load->view('admin/login', $data);
        } else {

            // $allowed_lat = 24.17703;// 13.6291398  // 13.6291426
            // $allowed_lng = 78.2010753;// 79.4080463 // 79.4080406
            
            // $allowed_radius = 0.25;  // 2 meters in KM (very strict)
            
            // $user_lat = $this->input->post('lat');
            // $user_lng = $this->input->post('lng');
            // // print_r($user_lat);
            // // print_r($user_lng);die;
            // if (empty($user_lat) || empty($user_lng)) {
            //     $data['error_message'] = "Location is required.";
            //     return $this->load->view('admin/login', $data);
            // }
            
            // $earth_radius = 6371;
            
            // $dLat = deg2rad($user_lat - $allowed_lat);
            // $dLng = deg2rad($user_lng - $allowed_lng);
            
            // $a = sin($dLat/2) * sin($dLat/2) +
            //      cos(deg2rad($allowed_lat)) * cos(deg2rad($user_lat)) *
            //      sin($dLng/2) * sin($dLng/2);
            
            // $c = 2 * asin(sqrt($a));
            // // print_r($c);die;
            // $distance = $earth_radius * $c;  // in KM
            // print_r($distance);die;
            
            // if ($distance > $allowed_radius) {
            //     $data['error_message'] = "Login restricted to authorized location only.";
            //     return $this->load->view('admin/login', $data);
            // }
            // print_r('hii');die;

            $login_post = array(
                'email' => $this->input->post('username'),
                'password' => $this->input->post('password')
            );
            $setting_result = $this->setting_model->get();
            $result = $this->staff_model->checkLogin($login_post);
    
            if (!empty($result->language_id)) {
                $lang_array = array('lang_id' => $result->language_id, 'language' => $result->language);
            } else {
                $lang_array = array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']);
            }
            $allowedIps = ['61.0.42.207','202.83.31.62','132.154.192.153']; // Office Static IP
            $clientIp   = $this->input->ip_address();
        //   print_r($clientIp);die;
            if ($result) {
                $is_super_admin = in_array(7, $result->roles);

                // if (!$is_super_admin) {
                //     if (!in_array($clientIp, $allowedIps)) {
            
                //         $data['name'] = $app_name;
                //         $data['error_message'] = "Staff login allowed only from office network.";
            
                //         // Log blocked attempt (optional)
                //         $this->db->insert('razorpay_error_logs', [
                //             'name'       => 'IP BLOCK',
                //             'ip_address' => $clientIp,
                //             'error'      => 'Unauthorized network login'
                //         ]);
            
                //         return $this->load->view('admin/login', $data);
                //     }
                // }
                if ($result->is_active) {
                    if ($result->surname != "") {
                        $logusername = $result->name . " " . $result->surname;
                    } else {
                        $logusername = $result->name;
                    }

                    $setting_result = $this->setting_model->get();
                    $session_data = array(
                        'id' => $result->id,
                        'username' => $logusername,
                        'email' => $result->email,
                        'roles' => $result->roles,
                        'date_format' => $setting_result[0]['date_format'],
                        'currency_symbol' => $setting_result[0]['currency_symbol'],
                        'currency_place' => $setting_result[0]['currency_place'],
                        'start_month' => $setting_result[0]['start_month'],
                        'school_name' => $setting_result[0]['name'],
                        'timezone' => $setting_result[0]['timezone'],
                        'sch_name' => $setting_result[0]['name'],
                        'language' => $lang_array,
                        'is_rtl' => $setting_result[0]['is_rtl'],
                        'theme' => $setting_result[0]['theme'],
                        'gender' => $result->gender,
                    );
                    // print_r($session_data);die;
                    $language_result1 = $this->language_model->get($lang_array['lang_id']);
                    if ($this->customlib->get_rtl_languages($language_result1['short_code'])) {
                        $session_data['is_rtl'] = 'enabled';
                    }

                    $this->session->set_userdata('admin', $session_data);

                    $role = $this->customlib->getStaffRole();
                    $role_name = json_decode($role)->name;
                    $this->customlib->setUserLog($this->input->post('username'), $role_name);

                    if (isset($_SESSION['redirect_to']))
                        redirect($_SESSION['redirect_to']);
                    else

                        $data = [
                            'name' => 'login',
                            'ip_address' => $ip_address,
                            'error' => 'Login credentials'
                        ];
                    $this->db->insert('razorpay_error_logs', $data);
                    redirect('admin/admin/dashboard');
                } else {
                    $data['name'] = $app_name;
                    $data['error_message'] = $this->lang->line('your_account_is_disabled_please_contact_to_administrator');

                    $this->load->view('admin/login', $data);
                }
            } else {
                $data['name'] = $app_name;
                $data['error_message'] = $this->lang->line('invalid_username_or_password');
                $this->load->view('admin/login', $data);
            }
        }
    }

    function logout()
    {
        $admin_session = $this->session->userdata('admin');
        $student_session = $this->session->userdata('student');
        $this->auth->logout();
        if ($admin_session) {
            redirect('site/login');
        } else if ($student_session) {
            redirect('site/userlogin');
        } else {
            redirect('site/userlogin');
        }
    }

    function forgotpassword()
    {

        $app_name = $this->setting_model->get();
        $data['name'] = $app_name[0]['name'];
        $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|valid_email|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/forgotpassword', $data);
        } else {
            $email = $this->input->post('email');

            $result = $this->staff_model->getByEmail($email);
            if ($result && $result->email != "") {
                if ($result->is_active == '1') {
                    $verification_code = $this->enc_lib->encrypt(uniqid(mt_rand()));
                    $update_record = array('id' => $result->id, 'verification_code' => $verification_code);
                    $this->staff_model->add($update_record);
                    $name = $result->name;
                    $resetPassLink = site_url('admin/resetpassword') . "/" . $verification_code;
                    $sender_details = array('resetPassLink' => $resetPassLink, 'name' => $name, 'email' => $email, 'school_name' => 'Gomti Nandan Public School');
                    $this->mailsmsconf->mailsms('forgot_password', $sender_details);
                    $this->session->set_flashdata('message', $this->lang->line('please_check_your_email_to_recover_your_password'));
                } else {
                    $this->session->set_flashdata('disable_message', $this->lang->line('your_account_is_disabled_please_contact_to_administrator'));
                }

                redirect('site/login', 'refresh');
            } else {

                $data = array(
                    'error_message' => $this->lang->line('incorrect') . " " . $this->lang->line('email')
                );
            }
            $this->load->view('admin/forgotpassword', $data);
        }
    }

    //reset password - final step for forgotten password
    public function admin_resetpassword($verification_code = null)
    {
        $app_name = $this->setting_model->get();
        $data['name'] = $app_name[0]['name'];
        if (!$verification_code) {
            show_404();
        }

        $user = $this->staff_model->getByVerificationCode($verification_code);

        if ($user) {
            //if the code is valid then display the password reset form
            $this->form_validation->set_rules('password', $this->lang->line('password'), 'required');
            $this->form_validation->set_rules('confirm_password', $this->lang->line('confirm_password'), 'required|matches[password]');
            if ($this->form_validation->run() == false) {


                $data['verification_code'] = $verification_code;
                //render
                $this->load->view('admin/admin_resetpassword', $data);
            } else {

                // finally change the password
                $password = $this->input->post('password');
                $update_record = array(
                    'id' => $user->id,
                    'password' => $this->enc_lib->passHashEnc($password),
                    'verification_code' => ""
                );

                $change = $this->staff_model->update($update_record);
                if ($change) {
                    //if the password was successfully changed
                    $this->session->set_flashdata('message', $this->lang->line("password_reset_successfully"));
                    redirect('site/login', 'refresh');
                } else {
                    $this->session->set_flashdata('message', $this->lang->line("something_went_wrong"));
                    redirect('admin_resetpassword/' . $verification_code, 'refresh');
                }
            }
        } else {
            //if the code is invalid then send them back to the forgot password page
            $this->session->set_flashdata('message', $this->lang->line('invalid_link'));
            redirect("site/forgotpassword", 'refresh');
        }
    }

    //reset password - final step for forgotten password
    public function resetpassword($role = null, $verification_code = null)
    {
        $app_name = $this->setting_model->get();
        $data['name'] = $app_name[0]['name'];
        if (!$role || !$verification_code) {
            show_404();
        }

        $user = $this->user_model->getUserByCodeUsertype($role, $verification_code);

        if ($user) {
            //if the code is valid then display the password reset form
            $this->form_validation->set_rules('password', $this->lang->line('password'), 'required');
            $this->form_validation->set_rules('confirm_password', $this->lang->line('confirm_password'), 'required|matches[password]');
            if ($this->form_validation->run() == false) {

                $data['role'] = $role;
                $data['verification_code'] = $verification_code;
                //render
                $this->load->view('resetpassword', $data);
            } else {

                // finally change the password

                $update_record = array(
                    'id' => $user->user_tbl_id,
                    'password' => $this->input->post('password'),
                    'verification_code' => "",
                    'is_new' => '0'
                );

                $change = $this->user_model->saveNewPass($update_record);
                if ($change) {
                    //if the password was successfully changed
                    $this->session->set_flashdata('message', $this->lang->line('password_reset_successfully'));
                    redirect('site/userlogin', 'refresh');
                } else {
                    $this->session->set_flashdata('message', $this->lang->line("something_went_wrong"));
                    redirect('user/resetpassword/' . $role . '/' . $verification_code, 'refresh');
                }
            }
        } else {
            //if the code is invalid then send them back to the forgot password page
            $this->session->set_flashdata('message', $this->lang->line('invalid_link'));
            redirect("site/ufpassword", 'refresh');
        }
    }

    function ufpassword()
    {
        $app_name = $this->setting_model->get();
        $data['name'] = $app_name[0]['name'];
        $this->form_validation->set_rules('username', $this->lang->line('email'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('user[]', $this->lang->line('user_type'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {

            $this->load->view('ufpassword', $data);
        } else {
            $email = $this->input->post('username');
            $usertype = $this->input->post('user[]');

            $result = $this->user_model->forgot_Password($usertype[0], $email);
            //            $phone_number = !empty($result) && is_numeric($result->mobileno) ? $result->mobileno : (!empty($result) && is_numeric($result->mother_phone) ? $result->mother_phone : '');
            $phone_number = '';
            if (!empty($result)) {
                if ($usertype[0] == 'student') {
                    if (is_numeric($result->mobileno)) {
                        $phone_number = $result->mobileno;
                    } else {
                        if ($result->guardian_is == 'mother') {
                            if (is_numeric($result->mother_phone)) {
                                $phone_number = $result->mother_phone;
                            } elseif (is_numeric($result->father_phone)) {
                                $phone_number = $result->father_phone;
                            }
                        } else {
                            if (is_numeric($result->father_phone)) {
                                $phone_number = $result->father_phone;
                            } elseif (is_numeric($result->mother_phone)) {
                                $phone_number = $result->mother_phone;
                            }
                        }
                    }
                } else {
                    if ($result->guardian_is == 'mother') {
                        if (is_numeric($result->mother_phone)) {
                            $phone_number = $result->mother_phone;
                        } elseif (is_numeric($result->father_phone)) {
                            $phone_number = $result->father_phone;
                        }
                    } else {
                        if (is_numeric($result->father_phone)) {
                            $phone_number = $result->father_phone;
                        } elseif (is_numeric($result->mother_phone)) {
                            $phone_number = $result->mother_phone;
                        }
                    }
                }
            }

            if ($result && !empty($phone_number)) {
                //                $verification_code = $this->enc_lib->encrypt(uniqid(mt_rand()));
//                $update_record = array('id' => $result->user_tbl_id, 'verification_code' => $verification_code);
//                $this->user_model->updateVerCode($update_record);
                if ($usertype[0] == "student") {
                    $name = 'Student';
                    //                    $name = $result->firstname . " " . $result->lastname;
                } else {
                    $name = 'Parent';
                }
                //                $resetPassLink = site_url('user/resetpassword') . '/' . $usertype[0] . "/" . $verification_code;
                $student_login_detail = array('id' => $result->id, 'credential_for' => $name, 'contact_no' => $phone_number, 'username' => $result->username, 'password' => $result->user_tbl_password, 'link' => base_url('site/userlogin'));
                $this->mailsmsconf->sendOnlySMS('login_credential', $student_login_detail);
                //                
//                    $sender_details = array('resetPassLink' => $resetPassLink, 'name' => $name, 'student_id' => $result->id, 'contact_no' => $phone_number, 'email' => $email);
//                $sender_details = array('resetPassLink' => $resetPassLink, 'name' => $name, 'email' => $email);
//                $this->mailsmsconf->mailsms('forgot_password', $sender_details);

                $this->session->set_flashdata('message', $this->lang->line('Sms send to successfully to registered phone number.'));
                redirect('site/userlogin', 'refresh');
            } else {
                $data = array(
                    'name' => $app_name[0]['name'],
                    'error_message' => $this->lang->line('invalid_email_or_user_type')
                );
            }

            $this->load->view('ufpassword', $data);
        }
    }

    function userlogin()
    {
        if ($this->auth->user_logged_in()) {
            $this->auth->user_redirect();
        }
        $data = array();
        $data['title'] = 'Login';
        $school = $this->setting_model->get();
        $data['name'] = $school[0]['name'];
        $notice_content = $this->config->item('ci_front_notice_content');
        $notices = $this->cms_program_model->getByCategory($notice_content, array('start' => 0, 'limit' => 5));
        $data['notice'] = $notices;
        $data['school'] = $school[0];
        $this->form_validation->set_rules('username', $this->lang->line('username'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('password', $this->lang->line('password'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('userlogin', $data);
        } else {
            $login_post = array(
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password')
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
            } else {
                $data['error_message'] = $this->lang->line('invalid_username_or_password');
                $data['error_message1'] = 'Parent Login Credentials:'.'<br>'.
                'Username: Enter your Admission Number.<br>'
                . 'Password: Enter your Date of Birth in DDMMYYYY format (e.g., 01012010 for 01-Jan-2010)';
            
            $this->load->view('userlogin', $data);
            
            }
        }
    }

    public function savemulticlass()
    {

        $student_id = '';
        $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {

            $msg = array(
                'student_id' => form_error('student_id')
            );

            $array = array('status' => '0', 'error' => $msg, 'message' => '');
        } else {

            $data = array(
                'student_id' => date('Y-m-d', strtotime($this->input->post('student_id'))),
            );


            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

}

?>