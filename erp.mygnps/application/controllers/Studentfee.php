<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class Studentfee extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('Spreadsheet');
        $this->load->model("vendorlist_model");
        $this->search_type = $this->config->item('search_type');
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', $this->lang->line('fees_collection'));
        $this->session->set_userdata('sub_menu', 'studentfee/index');
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeSearch', $data);
        $this->load->view('layout/footer', $data);
    }

    public function collection_report()
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }

        $data['collect_by'] = $this->studentfeemaster_model->get_feesreceived_by();

        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['group_by'] = $this->customlib->get_groupby();

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/collection_report');

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {

            $dates = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {

            $dates = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }

        if (isset($_POST['collect_by']) && $_POST['collect_by'] != '') {

            $data['received_by'] = $received_by = $_POST['collect_by'];
        } else {

            $data['received_by'] = $received_by = '';
        }

        if (isset($_POST['group']) && $_POST['group'] != '') {

            $data['group_byid'] = $group = $_POST['group'];
        } else {

            $data['group_byid'] = $group = '';
        }

        $collect_by = array();
        $collection = array();
        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date = date('Y-m-d', strtotime($dates['to_date']));
        //echo $start_date." ".$end_date;die;//2019-01-01 2019-12-31
        $data['collectlist'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date);
        // echo $this->db->last_query();die;
        $this->form_validation->set_rules('search_type', $this->lang->line('search') . " " . $this->lang->line('type'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('collect_by', $this->lang->line('collect') . " " . $this->lang->line('by'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('group', $this->lang->line('group') . " " . $this->lang->line('by'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $data['results'] = array();
        } else {
            if ($received_by == 'all') {
                $received_by = null;
            }
            $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date, $received_by, $group);

            if ($group != '') {

                if ($group == 'class') {

                    $group_by = 'class_id';
                } elseif ($group == 'collection') {

                    $group_by = 'received_by';
                } elseif ($group == 'mode') {

                    $group_by = 'payment_mode';
                }

                foreach ($data['results'] as $key => $value) {

                    $collection[$value[$group_by]][] = $value;
                }
            } else {

                $s = 0;
                foreach ($data['results'] as $key => $value) {

                    $collection[$s++] = array($value);
                }
            }

            $data['results'] = $collection;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/collection_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function pdf()
    {
        $this->load->helper('pdf_helper');
    }

    public function search()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title'] = 'Student Search';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $button = $this->input->post('search');
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting'] = $this->sch_setting_detail;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeSearch', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {
                    } else {
                        $resultlist = $this->student_model->searchByClassSection($class, $section);
                        $data['resultlist'] = $resultlist;
                    }
                } else if ($search == 'search_full') {
                    $resultlist = $this->student_model->searchFullText($search_text);
                    $data['resultlist'] = $resultlist;
                }
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/studentfeeSearch', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }


    public function sendBulkFeeLinks()
    {
        $students = $this->input->post('students');
        $response = ["status" => "error", "message" => "No students selected"];

        if (!empty($students) && is_array($students)) {
            $sent_count = 0;

            foreach ($students as $student) {
                $student_id = $student['student_id'];
                $fees_type = $student['fees_type'];
                $class_name = $student['class_name'];
                $section_name = $student['section_name'];
                $formatted_due_date = $student['due_date']; // e.g., "2021-07-15"
                $due_date = date("d/m/Y", strtotime($formatted_due_date));
     
                $fee_master_id = $student['student_fees_master_id']; // Make sure to include this
                $fee_group_fee_type_id = $student['fee_group_fee_type_id'];

                // Generate token + expiry for each student fee link
                $token = bin2hex(random_bytes(16));
                $expiry = date('Y-m-d H:i:s', time() + 86400);

                // Save token to DB
                $this->db->insert('payment_links', [
                    'token' => $token,
                    'student_id' => $student_id,
                    'fee_master_id' => $fee_master_id,
                    'fee_group_fee_type_id' => $fee_group_fee_type_id,
                    'expiry' => $expiry,
                    'used' => 0
                ]);

                // Build URL with token
                $url_template = $student['fee_link'];

                $fee_link_with_token = base_url("welcome/payfeesByParent/{$fee_master_id}/{$fee_group_fee_type_id}/{$student_id}/{$token}");
                // print_r($fee_link_with_token);die;
                // Fetch student info
                $studentData = $this->db->where("id", $student_id)->get("students")->row();

                if ($studentData) {
                    $details = [
                        'id' => $studentData->id,
                        'credential_for' => 'parent_fee',
                        'name' => $studentData->firstname . ' ' . $studentData->lastname,
                        'father_name' => $studentData->father_name,
                        'mother_name' => $studentData->mother_name,
                        'link' => $fee_link_with_token,
                        'father_phone' => $studentData->father_phone,
                        // 'father_phone' => '9110580523',
                        'mother_phone' => $studentData->mother_phone
                    ];
                
                    // Extract last 4 path segments from the fee link
                    $path = parse_url($details['link'], PHP_URL_PATH);
                    $parts = explode('/', trim($path, '/'));
                    $parameterString = implode('/', array_slice($parts, -4));
                
                    $sent_count = 0;
                
                    // Send to father
                    if (!empty($details['father_phone'])) {
                        $father_phone = '91' . preg_replace('/\D/', '', $details['father_phone']);
                        $result_father = $this->sendWhatsAppMessageForFeePay(
                            $father_phone,
                            $details['father_name'],
                            $parameterString,
                            $fees_type,
                            $class_name,
                            $section_name,
                            $due_date,
                            $details['name']
                        );
                
                        if (isset($result_father['http_code']) && $result_father['http_code'] === 200) {
                            $sent_count++;
                        }
                    }
                
                    // Send to mother
                    if (!empty($details['mother_phone'])) {
                        $mother_phone = '91' . preg_replace('/\D/', '', $details['mother_phone']);
                        $result_mother = $this->sendWhatsAppMessageForFeePay(
                            $mother_phone,
                            $details['mother_name'],
                            $parameterString,
                            $fees_type,
                            $class_name,
                            $section_name,
                            $due_date,
                            $details['name']
                        );
                
                        if (isset($result_mother['http_code']) && $result_mother['http_code'] === 200) {
                            $sent_count++;
                        }
                    }
                }
                

            if ($sent_count > 0) {
                $response = [
                    "status" => "success",
                    "message" => "Fee links sent successfully to the parent's."
                ];
            } else {
                $response = [
                    "status" => "error",
                    "message" => "No messages sent."
                ];
            }
        }

        echo json_encode($response);
        exit;
    }
    }


    public function sendWhatsAppMessageForFeePay(string $to, string $name, string $url, string $fees_type, string $class_name, string $section_name, string $due_date, string $student_name)
    {
        $token = '55fb1d2c1a867159dff41a4de431cbdf176fb9c09a23aa611f56cc3a71d535dd';
        $apiUrl = "https://app.veblika.com/api/v2/whatsapp-business/messages";
        $phoneNoId = '459283053940328';
        $templateName = 'gnp_school_student_fee_payments_links_live'; // Your approved template
        // $templateName = 'live_school_fee_remainder'; // Your approved template
        $languageCode = 'en';

        // Build the payload with only name (body param) and one URL button
        $payload = [
            'to' => $to,
            'phoneNoId' => $phoneNoId,
            'type' => 'template',
            'name' => $templateName,
            'language' => ['code' => $languageCode],
            'bodyParams' => [$name, $fees_type, $student_name, $class_name, $due_date],
            'buttons' => [
                [
                    'type' => 'button',
                    'sub_type' => 'url',
                    'text' => $url
                ]
            ],
        ];
        // Initialize cURL
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute the request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // if (curl_errno($ch)) {
        //     echo "cURL Error: " . curl_error($ch);
        // } else {
        //     echo "HTTP Code: $httpCode\n";
        //     echo "Response: $response\n";
        // }

        curl_close($ch);

        return [
            'http_code' => $httpCode,
            'response' => $response
        ];
    }

    public function sendBulkIdCards()
    {
        $studentsJSON = $this->input->post('students'); // JSON array from AJAX
        $students = json_decode($studentsJSON, true);

        if (empty($students)) {
            echo json_encode(["status" => "error", "message" => "No students selected"]);
            return;
        }

        $allStudentData = [];
        $missingImages = [];
        $alreadyGenerated = [];

        foreach ($students as $student) {
            $student_session_id = (int) $student['student_session_id'];

            // Check if ID card already generated
            $existing = $this->db->get_where('student_id_cards', ['student_session_id' => $student_session_id])->row_array();
            if ($existing) {
                $alreadyGenerated[] = $student['student_id'];
                continue;
            }

            $sql = "
                SELECT 
                    s.id as student_id,
                    s.firstname,
                    s.lastname,
                    s.father_name,
                    s.mother_name,
                    s.image,
                    s.gender,
                    s.admission_no,
                    s.dob,
                    ss.id as student_session_id,
                    c.class as class_name,
                    sec.section as section_name,
                    s.guardian_phone,
                    ses.session as session_name,
                    s.blood_group,
                    s.father_phone,
                    s.mother_phone,
                    s.father_pic,
                    s.mother_pic,
                    s.current_address_line1,
                    s.permanent_address_line1
                FROM students s
                JOIN student_session ss ON ss.student_id = s.id
                JOIN classes c ON c.id = ss.class_id
                JOIN sections sec ON sec.id = ss.section_id
                JOIN sessions ses on ses.id = ss.session_id
                WHERE ss.id = $student_session_id
            ";

            $query = $this->db->query($sql);
            $studentData = $query->row_array();

            if (!empty($studentData)) {
                $imagePath = FCPATH . $studentData['image'];
                if (!file_exists($imagePath) || empty($studentData['image'])) {
                    $missingImages[] = $studentData['admission_no'];
                    continue;
                }
                $allStudentData[] = $studentData;
            }
        }

        // Check for missing images
        if (!empty($missingImages)) {
            echo json_encode([
                "status" => "error",
                "message" => "Missing images for student IDs: " . implode(", ", $missingImages) . " " . "Please update the photo's"
            ]);
            return;
        }

        // Check if all selected students already have ID cards
        if (!empty($alreadyGenerated) && empty($allStudentData)) {
            echo json_encode([
                "status" => "error",
                "message" => "ID card already generated for student IDs: " . implode(", ", $alreadyGenerated)
            ]);
            return;
        }

        // Generate Excel with photos
        // Generate BOTH Excel files
        $excelFiles = $this->generateAdmissionsExcelWithPhotos($allStudentData);

        // Load vendor + email config
        $vendor_list = $this->vendorlist_model->get();
        $email_conf = $this->emailconfig_model->get();
        // print_r($email_conf);die;
        $this->load->library('email');
        
        $config = [
            'protocol'      => 'smtp',
            'smtp_host'     => $email_conf->smtp_server,
            'smtp_port'     => $email_conf->smtp_port,
            'smtp_user'     => $email_conf->smtp_username,
            'smtp_pass'     => $email_conf->smtp_password,
            'smtp_crypto'   => $email_conf->ssl_tls, // tls or ssl
            'mailtype'      => 'html',
            'charset'       => 'utf-8',
            'newline'       => "\r\n",
            'crlf'          => "\r\n",
            'smtp_timeout'  => 30
        ];

        // print_r($config);die;
        
        
        $this->email->initialize($config);
        $this->email->from($email_conf->smtp_username, 'School System');
        $this->email->to($vendor_list[0]->email);
        
        $this->email->subject('Students Excel + Image Files');
        $this->email->message('Three files are attached:<br>
             1. Student Info Excel<br>
             2. Student Images ZIP<br>
             3. Parents Images ZIP');
        
        // Attach all three files
        $this->email->attach($excelFiles['students_excel']);
        $this->email->attach($excelFiles['student_images_zip']);
        $this->email->attach($excelFiles['parents_images_zip']);
        
        $insertedCount = 0;

        if ($this->email->send()) {

            foreach ($allStudentData as $student) {
                $studentIdCards = [
                    'student_session_id' => $student['student_session_id'],
                    'student_id' => $student['student_id'],
                    'admission_number' => $student['admission_no'],
                ];
                $this->db->insert('student_id_cards', $studentIdCards);
                $insertedCount++;
            }
            $msg = "Bulk student data sent successfully. ID cards generated for $insertedCount students.";
            if (!empty($alreadyGenerated)) {
                $msg .= " Skipped already generated ID cards for student IDs: " . implode(", ", $alreadyGenerated);
            }
            echo json_encode(["status" => "success", "message" => $msg]);
        } else {
            echo json_encode(["status" => "error", "message" => $this->email->print_debugger()]);
        }
    }


   
    
    public function generateAdmissionsExcelWithPhotos($students)
    {
        if (empty($students)) return false;
    
        $className = $students[0]['class_name'] ?? 'class';
    
        // ========== 1) STUDENT DETAILS EXCEL ==========
        $spreadsheet1 = new Spreadsheet();
        $sheet1 = $spreadsheet1->getActiveSheet();
    
        $headers = ['Admission No','Name','Class','Section','Father Name','Mother Name','Father Phone','Mother Phone','Gender','DOB','Academic Year','Address','Student Image Name','Father Image Name','Mother Image Name'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet1->setCellValue($col . '1', $header);
            $col++;
        }
    
        $row = 2;
        foreach ($students as $st) {
            $sheet1->setCellValue("A{$row}", $st['admission_no']);
            $sheet1->setCellValue("B{$row}", $st['firstname'] . " " . $st['lastname']);
            $sheet1->setCellValue("C{$row}", $st['class_name']);
            $sheet1->setCellValue("D{$row}", $st['section_name']);
            $sheet1->setCellValue("E{$row}", $st['father_name']);
            $sheet1->setCellValue("F{$row}", $st['mother_name']);
            $sheet1->setCellValue("G{$row}", $st['father_phone']);
            $sheet1->setCellValue("H{$row}", $st['mother_phone']);
            $address = !empty($st['current_address_line1'])
            ? $st['current_address_line1']
            : $st['permanent_address_line1'];

            $sheet1->setCellValue("I{$row}", $st['gender']);
            $sheet1->setCellValue("J{$row}", $st['dob']);
            $sheet1->setCellValue("K{$row}", $st['session_name']);
            $sheet1->setCellValue("L{$row}", $address);
            $sheet1->setCellValue("M{$row}", 'ADM'.'_'.$st['admission_no'].'_'.'student');
            $sheet1->setCellValue("N{$row}", 'ADM'.'_'.$st['admission_no'].'_'.'father');
            $sheet1->setCellValue("O{$row}", 'ADM'.'_'.$st['admission_no'].'_'.'mother');

            
            

            

            $row++;
        }
    
        foreach (range('A','L') as $col) $sheet1->getColumnDimension($col)->setAutoSize(true);
    
        $studentsExcelPath = FCPATH . 'uploads/' . $className . '_students.xlsx';
        (new Xlsx($spreadsheet1))->save($studentsExcelPath);
    
        // ========== 2) STUDENT IMAGES ZIP ==========
        $studentImagesZipPath = FCPATH . 'uploads/' . $className . '_student_images.zip';
        $zipStudent = new \ZipArchive();
        if ($zipStudent->open($studentImagesZipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($students as $st) {
                if (!empty($st['image']) && file_exists(FCPATH . $st['image'])) {
                    $ext = pathinfo($st['image'], PATHINFO_EXTENSION);
                    $zipStudent->addFile(
                        FCPATH . $st['image'],
                        'ADMN_' . $st['admission_no'] . '_student.' . $ext
                    );
                }
            }
            $zipStudent->close();
        }
    
        // ========== 3) PARENTS IMAGES ZIP ==========
        $parentsImagesZipPath = FCPATH . 'uploads/' . $className . '_parents_images.zip';
        $zipParents = new \ZipArchive();
        if ($zipParents->open($parentsImagesZipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($students as $st) {
                // Father pic
                if (!empty($st['father_pic']) && file_exists(FCPATH . $st['father_pic'])) {
                    $ext = pathinfo($st['father_pic'], PATHINFO_EXTENSION);
                    $zipParents->addFile(
                        FCPATH . $st['father_pic'],
                        'ADMN_' . $st['admission_no'] . '_father.' . $ext
                    );
                }
                // Mother pic
                if (!empty($st['mother_pic']) && file_exists(FCPATH . $st['mother_pic'])) {
                    $ext = pathinfo($st['mother_pic'], PATHINFO_EXTENSION);
                    $zipParents->addFile(
                        FCPATH . $st['mother_pic'],
                        'ADMN_' . $st['admission_no'] . '_mother.' . $ext
                    );
                }
            }
            $zipParents->close();
        }
    
        return [
            'students_excel' => $studentsExcelPath,
            'student_images_zip' => $studentImagesZipPath,
            'parents_images_zip' => $parentsImagesZipPath
        ];
    }
    


    public function feesearch()
    {
        if (!$this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/feesearch');
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $feesessiongroup = $this->feesessiongroup_model->getFeesByGroup();

        $data['feesessiongrouplist'] = $feesessiongroup;
        $data['fees_group'] = "";
        if (isset($_POST['feegroup_id']) && $_POST['feegroup_id'] != '') {
            $data['fees_group'] = $_POST['feegroup_id'];
        }

        $this->form_validation->set_rules('feegroup_id', $this->lang->line('fee_group'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data['student_due_fee'] = array();
            $feegroup_id = $this->input->post('feegroup_id');
            $feegroup = explode("-", $feegroup_id);
            $feegroup_id = $feegroup[0];
            $fee_groups_feetype_id = $feegroup[1];
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_due_fee = $this->studentfee_model->getDueStudentFees($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id);
            if (!empty($student_due_fee)) {
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {
                    $amt_due = $student_due_fee_value['amount'];
                    $student_due_fee[$student_due_fee_key]['amount_discount'] = 0;
                    $student_due_fee[$student_due_fee_key]['amount_fine'] = 0;
                    $a = json_decode($student_due_fee_value['amount_detail']);
                    if (!empty($a)) {
                        $amount = 0;
                        $amount_discount = 0;
                        $amount_fine = 0;

                        foreach ($a as $a_key => $a_value) {
                            $amount = $amount + $a_value->amount;
                            $amount_discount = $amount_discount + $a_value->amount_discount;
                            $amount_fine = $amount_fine + $a_value->amount_fine;
                        }
                        if ($amt_due <= $amount) {
                            unset($student_due_fee[$student_due_fee_key]);
                        } else {

                            $student_due_fee[$student_due_fee_key]['amount_detail'] = $amount;
                            $student_due_fee[$student_due_fee_key]['amount_discount'] = $amount_discount;
                            $student_due_fee[$student_due_fee_key]['amount_fine'] = $amount_fine;
                        }
                    }
                }
            }

            $data['student_due_fee'] = $student_due_fee;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    function getAllDueFees()
    {
        $student_due_fee = $this->studentfee_model->getAllDueStudentFees();
        print_r($student_due_fee);
    }

    public function reportbyname()
    {
        if (!$this->rbac->hasPrivilege('fees_statement', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/reportbyname');
        $data['title'] = 'student fees';
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        if ($this->input->server('REQUEST_METHOD') == "GET") {

            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByName', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');

            if ($this->form_validation->run() == false) {

                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);
            } else {

                $data['student_due_fee'] = array();
                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
                $student_id = $this->input->post('student_id');
                $student = $this->student_model->get($student_id);
                $data['student'] = $student;
                $student_due_fee = $this->studentfeemaster_model->getStudentFees($student['student_session_id'], null);
                $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
                $data['student_discount_fee'] = $student_discount_fee;
                $data['student_due_fee'] = $student_due_fee;
                $data['class_id'] = $class_id;
                $data['section_id'] = $section_id;
                $data['student_id'] = $student_id;
                $category = $this->category_model->get();
                $data['categorylist'] = $category;
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    public function reportbyclass()
    {
        $data['title'] = 'student fees';
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $student_fees_array = array();
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_result = $this->student_model->searchByClassSection($class_id, $section_id);
            $data['student_due_fee'] = array();
            if (!empty($student_result)) {
                foreach ($student_result as $key => $student) {
                    $student_array = array();
                    $student_array['student_detail'] = $student;
                    $student_session_id = $student['student_session_id'];
                    $student_id = $student['id'];
                    $student_due_fee = $this->studentfee_model->getDueFeeBystudentSection($class_id, $section_id, $student_session_id);
                    $student_array['fee_detail'] = $student_due_fee;
                    $student_fees_array[$student['id']] = $student_array;
                }
            }
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $data['student_fees_array'] = $student_fees_array;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function view($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title'] = 'studentfee List';
        $studentfee = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeShow', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteFee()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_delete')) {
            access_denied();
        }
        $invoice_id = $this->input->post('main_invoice');
        $sub_invoice = $this->input->post('sub_invoice');
        $student_id = $this->input->post('student_id');
        $cancel_amount = $this->input->post('cancel_amount');

        $fees_group = $this->input->post('fees_group');
        $fees_code = $this->input->post('fees_code');
        $student_admission = $this->input->post('student_admission');
        $payment_remove_reason = $this->input->post('payment_remove_reason');
        $fee_deposit_date = $this->input->post('fee_deposit_date');

        $discount = $this->input->post('discount');
        $fine = $this->input->post('fine');
        $paid = $this->input->post('paid');
        $payment_mode = $this->input->post('payment_mode');
        $class = $this->input->post('class');

        $userdata = $this->customlib->getUserData();
        $this->db->insert('cancel_payments', array(
            'user_id' => $userdata['id'],
            'session_id' => $this->setting_model->getCurrentSession(),
            'student_id' => $student_id,
            'amount' => $cancel_amount,
            'fees_group' => $fees_group,
            'fees_code' => $fees_code,
            'details' => trim($payment_remove_reason) ? $payment_remove_reason : null,
            'date' => time(),
            'fee_deposit_date' => $fee_deposit_date,
            'discount' => $discount,
            'fine' => $fine,
            'paid' => $paid,
            'payment_mode' => $payment_mode,
            'class' => $class
        ));

        if (!empty($invoice_id)) {
            $this->studentfee_model->remove($invoice_id, $sub_invoice);
            ///Send Sms For Payment cancelled
            $student_info = $this->student_model->studentDetailById($student_id);
            if (!empty($student_info)) {
                $gurdian_full_name = $student_info->{$student_info->guardian_is . '_name'};
                $gurdian_full_name_explode = explode(' ', $gurdian_full_name);
                if (sizeof($gurdian_full_name_explode) >= 3) {
                    $gurdian_name = $gurdian_full_name_explode[1];
                } else {
                    $gurdian_name = $gurdian_full_name_explode[0];
                }
                $guardian_phone = $student_info->{$student_info->guardian_is . '_phone'};
                $data_arr = [
                    'gurdian_name' => $gurdian_name,
                    'amount' => $cancel_amount,
                    'phone' => $guardian_phone,
                ];
                // $this->mailsmsconf->sendOnlySMS('fee_cancelled', $data_arr);
            }
            //End
        }
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
        exit();
    }

    function delete_fee_report()
    {
      
        $this->session->set_userdata('sub_menu', 'Studentfee/Delete_fee_report');
        $this->db->where('session_id', $this->setting_model->getCurrentSession());
        $this->db->order_by('date', 'desc');
        $lists = $this->db->get('cancel_payments')->result_array();
       
        $data = array();
        foreach ($lists as $list) {
           
            $student_details = $this->db->get_where('students', array('id' => $list['student_id']))->row();
            $student_name = '';
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
            if (isset($student_details->id)) {
                $student_name = $student_details->firstname . ' ' . $student_details->lastname;
            }
            $arr['date_of_entry'] = empty($list['fee_deposit_date'])
            ? ''
            : date('Y-m-d h:i A', strtotime($list['fee_deposit_date']));
        
            $arr['cancellation_date'] = date('Y-m-d h:i A', $list['date']);
            $arr['admission_no'] = $student_details->admission_no;
            $arr['student_name'] = $student_name;
            $arr['amount'] = $list['amount'];
            $arr['fees_group'] = $list['fees_group'];
            $arr['fees_code'] = $list['fees_code'];
            $arr['details'] = $list['details'];
            $arr['date'] = date('Y-m-d h:i A', $list['date']);
            $arr['discount'] = $list['discount'];
            $arr['fine'] = $list['fine'];
            $arr['paid'] = $list['paid'];
            $arr['payment_mode'] = $list['payment_mode'];
            $arr['class'] = $list['class'];
         
            $staff_details = $this->db->get_where('staff', array('id' => $list['user_id']))->row();
            $staff_name = '';
            if (isset($staff_details->id)) {
                $staff_name = $staff_details->name . ' ' . $staff_details->surname;
            }
            $arr['action_by'] = $staff_name;

            array_push($data, $arr);
        }
     
        $data['title'] = 'Delete Fee List';
        $data['lists'] = $data;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/deleteFeeReport', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteStudentDiscount()
    {

        $discount_id = $this->input->post('discount_id');
        if (!empty($discount_id)) {
            $data = array('id' => $discount_id, 'status' => 'assigned', 'payment_id' => "");
            $this->feediscount_model->updateStudentDiscount($data);
        }
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    public function getcollectfee()
    {
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $record = $this->input->post('data');
        $record_array = json_decode($record);

        $fees_array = array();
        $student_session_id = 0;
        $total_approval = sizeof($record_array);
        $permission_need = 0;
        $group_fee_groups_feetype_id = [];
        $group_student_session_id = [];
        $student_id = 0;
        $is_super_admin = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        foreach ($record_array as $key => $value) {
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id = $value->fee_master_id;
            $fee_session_group_id = $value->fee_session_group_id;
            $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $student_id = $feeList->student_id;
            $student_session_id = $feeList->student_session_id;
            array_push($group_student_session_id, $feeList->id);
            array_push($group_fee_groups_feetype_id, $feeList->fee_groups_feetype_id);
            $fees_array[] = $feeList;
        }
        $data['show_waiting_msg'] = 0;
        if ($is_super_admin) {
            $permission_need = $total_approval;
        }

        $data['date_field_disabled'] = $total_approval == $permission_need ? 0 : 1;
        $data['student_session_id'] = $student_session_id;
        if (!empty($student_session_id)) {
            $data['special_rebate'] = $this->checkForSpecialRebate($student_session_id, $group_fee_groups_feetype_id);
        } else {
            $data['special_rebate'] = 0;
        }

        $data['feearray'] = $fees_array;
        $result = array(
            'view' => $this->load->view('studentfee/getcollectfee', $data, true),
        );

        $this->output->set_output(json_encode($result));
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
                        //                    if (strtotime($due_date) > strtotime(date('Y-m-d')) && $fee_value->code != 'Previous Session Balance') {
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

    public function addfee($id)
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_add')) {
            access_denied();
        }
        $data['sch_setting'] = $this->sch_setting_detail;

        $data['title'] = 'Student Detail';

        $student = $this->student_model->getByStudentSession($id);
        $data['student'] = $student;

        $student_due_fee = $this->studentfeemaster_model->getStudentFees($id, $feetype_id = '');
        // print_r($student_due_fee);die;
        if (!is_array($student_due_fee)) {
            $student_due_fee = [$student_due_fee];
        }
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($id);
        // ini_set('display_errors', 1);
        // ini_set('display_startup_errors', 1);
        // error_reporting(E_ALL);
        
        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee'] = $student_due_fee;
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        $class_section = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"] = $class_section;
        $session = $this->setting_model->getCurrentSession();
        $studentlistbysection = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;
        $staff_record = $this->staff_model->get($this->customlib->getStaffID());
        $data['is_super_admin'] = $staff_record['user_type'] == 'Super Admin' ? 1 : 0;
        if (!$data['is_super_admin']) {
            $data['able_to_collect_fee_upto'] = $this->setting_model->getMaxFeeCollectionDueDays();
            $data['able_to_collect_prtial_fee_upto'] = $this->setting_model->getMaxPartialFeeCollectionDueDays();
        }

        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentAddfee', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteTransportFee()
    {
        $id = $this->input->post('feeid');
        $this->studenttransportfee_model->remove($id);
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    public function delete($id)
    {
        $data['title'] = 'studentfee List';
        $this->studentfee_model->remove($id);
        redirect('studentfee/index');
    }

    public function create()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title'] = 'Add studentfee';
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">' . $this->lang->line('success_message') . '</div>');
            redirect('studentfee/index');
        }
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_edit')) {
            access_denied();
        }
        $data['title'] = 'Edit studentfees';
        $data['id'] = $id;
        $studentfee = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">' . $this->lang->line('update_message') . '</div>');
            redirect('studentfee/index');
        }
    }

    //    public function addstudentfee() {
    //
    //        $this->form_validation->set_rules('student_fees_master_id', $this->lang->line('fee_master'), 'required|trim|xss_clean');
    //        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('student'), 'required|trim|xss_clean');
    //        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|trim|xss_clean|callback_check_deposit');
    //        $this->form_validation->set_rules('amount_discount', $this->lang->line('discount'), 'required|trim|xss_clean');
    //        $this->form_validation->set_rules('amount_fine', $this->lang->line('fine'), 'required|trim|xss_clean');
    //        $this->form_validation->set_rules('payment_mode', $this->lang->line('payment_mode'), 'required|trim|xss_clean');
    //        if ($this->form_validation->run() == false) {
    //            $data = array(
    //                'amount' => form_error('amount'),
    //                'student_fees_master_id' => form_error('student_fees_master_id'),
    //                'fee_groups_feetype_id' => form_error('fee_groups_feetype_id'),
    //                'amount_discount' => form_error('amount_discount'),
    //                'amount_fine' => form_error('amount_fine'),
    //                'payment_mode' => form_error('payment_mode'),
    //            );
    //            $array = array('status' => 'fail', 'error' => $data);
    //            echo json_encode($array);
    //        } else {
    //            
    //            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
    //            $collected_by = " Collected By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
    //            $student_fees_discount_id = $this->input->post('student_fees_discount_id');
    //            
    //            
    //            $json_array = array(
    //                'amount' => $this->input->post('amount'),
    //                'date' => !empty($this->input->post('date')) ? date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))) : '',
    //                'amount_discount' => $this->input->post('amount_discount'),
    //                'amount_fine' => $this->input->post('amount_fine'),
    //                'description' => $this->input->post('description') . $collected_by,
    //                'payment_mode' => $this->input->post('payment_mode'),
    //                'received_by' => $staff_record['id'],
    //            );
    //
    //            $data = array(
    //                'student_fees_master_id' => $this->input->post('student_fees_master_id'),
    //                'fee_groups_feetype_id' => $this->input->post('fee_groups_feetype_id'),
    //                'amount_detail' => $json_array,
    //            );
    //
    //            $action = $this->input->post('action');
    //            $send_to = $this->input->post('guardian_phone');
    //            $email = $this->input->post('guardian_email');
    //            $parent_app_key = $this->input->post('parent_app_key');
    //            $student_session_id = $this->input->post('student_session_id');
    //            $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to, $student_fees_discount_id);
    //            $mailsms_array = $this->feegrouptype_model->getFeeGroupByID($this->input->post('fee_groups_feetype_id'));
    //            $print_record = array();
    //            if ($action == "print") {
    //                $receipt_data = json_decode($inserted_id);
    //                $setting_result = $this->setting_model->get();
    //                $data['settinglist'] = $setting_result;
    //                $fee_record = $this->studentfeemaster_model->getFeeByInvoice($receipt_data->invoice_id, $receipt_data->sub_invoice_id);
    //                $student = $this->studentsession_model->searchStudentsBySession($student_session_id);
    //                $data['student'] = $student;
    //                $data['sub_invoice_id'] = $receipt_data->sub_invoice_id;
    //                $data['feeList'] = $fee_record;
    //                $print_record = $this->load->view('print/printFeesByName', $data, true);
    //            }
    //            $mailsms_array->invoice = $inserted_id;
    //            $mailsms_array->contact_no = $send_to;
    //            $mailsms_array->email = $email;
    //            $mailsms_array->parent_app_key = $parent_app_key;
    //
    //            $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);
    //
    //            $array = array('status' => 'success', 'error' => '', 'print' => $print_record);
    //            echo json_encode($array);
    //        }
    //    }

    private function checkApprovalForChangeValue($type, $given_value)
    {
        $student_id = $this->input->post('student_id');
        $student_fees_master_id = $this->input->post('student_fees_master_id');
        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
        if ($this->isJson($this->input->post('student_fees_master_id')) && is_array(json_decode($this->input->post('student_fees_master_id')))) {
            $student_fees_master_id = implode(',', json_decode($this->input->post('student_fees_master_id')));
        }
        if ($this->isJson($this->input->post('fee_groups_feetype_id')) && is_array(json_decode($this->input->post('fee_groups_feetype_id')))) {
            $fee_groups_feetype_id = implode(',', json_decode($this->input->post('fee_groups_feetype_id')));
        }
        if ($this->input->post('student_fees_master_ids') && is_array($this->input->post('student_fees_master_ids'))) {
            $student_fees_master_id = implode(',', $this->input->post('student_fees_master_ids'));
        }
        if ($this->input->post('fee_groups_feetype_ids') && is_array($this->input->post('fee_groups_feetype_ids'))) {
            $fee_groups_feetype_id = implode(',', $this->input->post('fee_groups_feetype_ids'));
        }
        $staff_record = $this->staff_model->get($this->customlib->getStaffID());
        $sender_id = $staff_record['id'];
        $is_super_admin = $staff_record['user_type'] == 'Super Admin' ? 1 : 0;
        if ($is_super_admin) {
            return 1;
        }
        $check = $this->student_model->checkAdminApprovalForFee($student_id, $type, $student_fees_master_id, $fee_groups_feetype_id, $sender_id);

        if (!empty($check)) {

            if ($check->status === '1' && $check->value == $given_value) {
                return 1;
            } else if ($check->status === '0' && $check->value == $given_value) {
                return 2;
            } else {
                return 0;
            }
        }
        return 0;
    }

    public function addstudentfee()
    {
        $flag = 0;
        $cust_msg = '';
        $this->form_validation->set_rules('student_fees_master_id', $this->lang->line('fee_master'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('student'), 'required|trim|xss_clean');
        // $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|trim|xss_clean|callback_check_deposit');
        $this->form_validation->set_rules('amount_discount', $this->lang->line('discount'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount_fine', $this->lang->line('fine'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('payment_mode', $this->lang->line('payment_mode'), 'required|trim|xss_clean');
        $is_super_admin = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        if (empty($is_super_admin)) {
            // if ($this->input->post('payment_mode') == 'Cash' && !empty($this->input->post('date')) && strtotime(date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date')))) < strtotime(date('Y-m-d'))) {
            //     $checkApproval = $this->checkApprovalForChangeValue('date', $this->input->post('date'));
            //     if ($checkApproval == 0) {
            //         $cust_msg = 'Need admin permission for date.';
            //         $flag = 1;
            //     } elseif ($checkApproval == 2) {
            //         $cust_msg = 'Waiting for admin approval for date.';
            //         $flag = 1;
            //     }
            // }
            if (!empty($this->input->post('amount_discount'))) {
                $checkApproval = $this->checkApprovalForChangeValue('discount', $this->input->post('amount_discount'));
                if ($checkApproval == 0) {
                    $cust_msg = 'Need admin permission for discount.';
                    $flag = 1;
                } elseif ($checkApproval == 2) {
                    $cust_msg = 'Waiting for admin approval for discount.';
                    $flag = 1;
                }
            }
        }
        if ($this->form_validation->run() == false || $flag == 1) {
            $data = array(
                'amount' => form_error('amount'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
                'fee_groups_feetype_id' => form_error('fee_groups_feetype_id'),
                'amount_discount' => form_error('amount_discount'),
                'amount_fine' => form_error('amount_fine'),
                'payment_mode' => form_error('payment_mode'),
            );
            $array = array('status' => 'fail', 'error' => $data, 'msg' => $cust_msg);
            echo json_encode($array);
        } elseif ($flag === 0) {
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
            $collected_by = " Collected By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
            $student_fees_discount_id = $this->input->post('student_fees_discount_id');

            $datas = array();
            $datas['fee_groups_feetype_id'] = $this->input->post('fee_groups_feetype_id');
            $datas['student_fees_master_id'] = $this->input->post('student_fees_master_id');
            $result = $this->studentfeemaster_model->studentDeposit($datas);

            $amount_balance = 0;
            $amount = 0;
            $amount_fine = 0;
            $is_applied_amount_fine = true;
            $put_amount_discount = $this->input->post('amount_discount') ?? 0;
            $amount_discount = $this->input->post('amount_discount') ?? 0;
            $amount_detail = json_decode($result->amount_detail);
            if (is_object($amount_detail)) {
                foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                    $amount = $amount + $amount_detail_value->amount;
                    $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
                    $amount_fine = $amount_fine + $amount_detail_value->amount_fine;
                    $is_applied_amount_fine = false;
                }
            }
            $changeDate = DateTime::createFromFormat('d/m/Y', $this->input->post('date'));
            $changeDate = $changeDate->format('Y-m-d');

            if (isset($result->amount_detail) && empty($result->amount_detail)) {
                $amount_fine = $amount_fine + $this->calculateExtraFine($result, $changeDate);
            } else {
                // $amount_fine = 0;
            }

            if (!$is_applied_amount_fine) {
                $amount_fine = 0;
            }

            ////For Accountant
            $amount_balance = $result->amount - ($amount + $amount_discount) + $amount_fine;
            ////For Super Admin 
            $is_super_admin = $staff_record['user_type'] == 'Super Admin' ? 1 : 0;
            if ($is_super_admin) {
                $amount_fine = $this->input->post('amount_fine');
            }
            ////For Super Admin 
            $amount_balance = $this->input->post('amount') - $put_amount_discount + $amount_fine;
            $amount_discount = $put_amount_discount;

            if ($result->is_system) {
                $amount_balance = $result->student_fees_master_amount - ($amount + $amount_discount);
            }

            $json_array = array(
                'amount' => $amount_balance,
                'date' => !empty($this->input->post('date')) ? date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))) : date('Y-m-d'),
                'description' => $this->input->post('description') . $collected_by,
                'amount_discount' => $amount_discount,
                'amount_fine' => $amount_fine,
                'payment_mode' => $this->input->post('payment_mode'),
                'received_by' => $staff_record['id'],
            );
            $data = array(
                'student_fees_master_id' => $this->input->post('student_fees_master_id'),
                'fee_groups_feetype_id' => $this->input->post('fee_groups_feetype_id'),
                'amount_detail' => $json_array,
            );

            $action = $this->input->post('action');
            $send_to = $this->input->post('guardian_phone');
            $email = $this->input->post('guardian_email');
            $parent_app_key = $this->input->post('parent_app_key');
            $student_session_id = $this->input->post('student_session_id');
            $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to, $student_fees_discount_id);
            $mailsms_array = $this->feegrouptype_model->getFeeGroupByID($this->input->post('fee_groups_feetype_id'));
            $print_record = array();
            if ($action == "print") {
                $receipt_data = json_decode($inserted_id);
                $setting_result = $this->setting_model->get();
                $data['settinglist'] = $setting_result;
                $fee_record = $this->studentfeemaster_model->getFeeByInvoice($receipt_data->invoice_id, $receipt_data->sub_invoice_id);
                $student = $this->studentsession_model->searchStudentsBySession($student_session_id);
                $data['student'] = $student;
                $data['sub_invoice_id'] = $receipt_data->sub_invoice_id;
                $data['feeList'] = $fee_record;
                $this->db->where('id', $data['fee_groups_feetype_id']);
                $fee_session_group_id = $this->db->get('fee_groups_feetype')->row();
                $fee_groups_feetype_id = $data['fee_groups_feetype_id'];
                $fee_master_id = $data['student_fees_master_id'];
                $data['fee_session_group_id'] = $fee_session_group_id->fee_session_group_id;
                $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($data['fee_session_group_id'], $fee_master_id, $fee_groups_feetype_id);
                $fees_array[] = $feeList;
                $data2['feearray'] = $fees_array;
                $setting_result = $this->setting_model->get();

                $data2['settinglist'] = $setting_result;
                //$print_record = $this->load->view('print/printFeesByName', $data, true);
                $print_record = $this->load->view('print/printViewNew', $data2, true);
            }
            $mailsms_array->invoice = $inserted_id;
            $mailsms_array->contact_no = $send_to;
            $mailsms_array->email = $email;
            $mailsms_array->parent_app_key = $parent_app_key;

            $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);

            ///Send Sms For Payment Received
            $student_info = $this->student_model->studentDetailById($this->input->post('student_id'));
            if (!empty($student_info)) {
                $gurdian_full_name = $student_info->{$student_info->guardian_is . '_name'};
                $gurdian_full_name_explode = explode(' ', $gurdian_full_name);
                if (sizeof($gurdian_full_name_explode) >= 3) {
                    $gurdian_name = $gurdian_full_name_explode[1];
                } else {
                    $gurdian_name = $gurdian_full_name_explode[0];
                }
                $guardian_phone = $student_info->{$student_info->guardian_is . '_phone'};
                $data_arr = [
                    'gurdian_name' => $gurdian_name,
                    'amount' => $amount_balance,
                    'phone' => $guardian_phone,
                ];
                // $this->mailsmsconf->sendOnlySMS('fee_received', $data_arr);
            }
            //End

            $array = array('status' => 'success', 'error' => '', 'print' => $print_record, 'data' => $data);
            echo json_encode($array);
        }
    }

    function isJson($string)
    {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }

    public function sendSmstoAdminForApproval()
    {
        $this->form_validation->set_rules('type', 'type', 'required|trim|xss_clean');
        $this->form_validation->set_rules('fee_groups_feetype_id', 'fee_groups_feetype_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_fees_master_id', 'student_fees_master_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_id', 'student_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('value', 'value', 'required|trim|xss_clean');
        if ($this->form_validation->run() == true) {
            $type = $this->input->post('type');
            $student_id = $this->input->post('student_id');
            $student_fees_master_id = $this->input->post('student_fees_master_id');
            $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
            if ($this->isJson($this->input->post('student_fees_master_id')) && is_array(json_decode($this->input->post('student_fees_master_id')))) {
                $student_fees_master_id = implode(',', json_decode($this->input->post('student_fees_master_id')));
            }
            if ($this->isJson($this->input->post('fee_groups_feetype_id')) && is_array(json_decode($this->input->post('fee_groups_feetype_id')))) {
                $fee_groups_feetype_id = implode(',', json_decode($this->input->post('fee_groups_feetype_id')));
            }
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
            $checkApproval = $this->checkApprovalForChangeValue($type, $this->input->post('value'));
            if (!empty($checkApproval)) {
                $msg = 'Your request already sent to admin for approval.';
                if ($checkApproval == 1) {
                    $msg = 'Your request approved by admin for this value.';
                }
                $array = array('status' => 'inermediate', 'msg' => $msg);
            } else {
                $collected_by = " Collected By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
                $cont = $collected_by . ' want to ' . (($type == 'date') ? 'add back date' : 'provide discount') . '(' . $this->input->post('value') . ')' . ' on fee collection.';
                $data = [
                    'type' => $type,
                    'fee_groups_feetype_id' => $fee_groups_feetype_id,
                    'student_fees_master_id' => $student_fees_master_id,
                    'student_id' => $student_id,
                    'sender_id' => $staff_record['id'],
                    'value' => $this->input->post('value'),
                    'status' => '0',
                    'return_url' => $_SERVER['HTTP_REFERER'],
                    'content' => $cont,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                $array = array('status' => 'success', 'msg' => 'Your request sent to admin for approval.');
                if ($type == 'date') {
                    $array['date_approval_msg'] = 'Waititng for approval';
                } elseif ($type == 'discount') {
                    $array['discount_approval_msg'] = 'Waititng for approval';
                }
                $this->student_model->addUpdateAdminApproval($data);
            }
        } else {
            $array = array('status' => 'fail', 'msg' => 'Something went wrong.Please try again later.');
        }
        echo json_encode($array);
    }

    public function printFeesByName()
    {

        $setting_result = $this->setting_model->get();

        $data['settinglist'] = $setting_result;
        //	    $record = $this->input->post('data');
//		print_r($record);
//	    $record_array = json_decode($record);
//	    $fees_array = array();
//	    foreach ($record_array as $key => $value) {
//			print_r($value);
//		    $fee_groups_feetype_id = $value->fee_groups_feetype_id;
//		    $fee_master_id = $value->fee_master_id;
//		    $fee_session_group_id = $value->fee_session_group_id;
//		    $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
//		    $fees_array[] = $feeList;
//	    }

        //	    $fee_groups_feetype_id = 122;
//	    $fee_master_id = 5847;
//	    $fee_session_group_id = 44;

        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
        $fee_master_id = $this->input->post('fee_master_id');
        $fee_session_group_id = $this->input->post('fee_session_group_id');
        $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
        $fees_array[] = $feeList;
        $data['feearray'] = $fees_array;
        $this->load->view('print/printViewNew', $data);

        //OLD CODE
//        $data = array('payment' => "0");
//        $record = $this->input->post('data');
//        $invoice_id = $this->input->post('main_invoice');
//        $sub_invoice_id = $this->input->post('sub_invoice');
//        $student_session_id = $this->input->post('student_session_id');
//        $setting_result = $this->setting_model->get();
//        $data['settinglist'] = $setting_result;
//        $student = $this->studentsession_model->searchStudentsBySession($student_session_id);
//
//        $fee_record = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
//        $data['student'] = $student;
//        $data['sub_invoice_id'] = $sub_invoice_id;
//        $data['feeList'] = $fee_record;
//        $this->load->view('print/printFeesByName', $data);
    }

    public function printFeesByGroup()
    {
        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
        $fee_master_id = $this->input->post('fee_master_id');
        $fee_session_group_id = $this->input->post('fee_session_group_id');
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $data['feeList'] = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
        $fees_array[] = $data['feeList'];
        $data['feearray'] = $fees_array;
        //$this->load->view('print/printFeesByGroup', $data);
        $this->load->view('print/printViewNew', $data);
    }

    public function printFeesByGroupArray()
    {
        $setting_result = $this->setting_model->get();

        $data['settinglist'] = $setting_result;
        $record = $this->input->post('data');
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
        $this->load->view('print/printFeesByGroupArray', $data);
    }

    public function searchpayment()
    {
        if (!$this->rbac->hasPrivilege('search_fees_payment', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/searchpayment');
        $data['title'] = 'Edit studentfees';

        $this->form_validation->set_rules('paymentid', $this->lang->line('payment_id'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
        } else {
            $paymentid = $this->input->post('paymentid');
            $invoice = explode("/", $paymentid);

            if (array_key_exists(0, $invoice) && array_key_exists(1, $invoice)) {
                $invoice_id = $invoice[0];
                $sub_invoice_id = $invoice[1];
                $feeList = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
                $data['feeList'] = $feeList;
                $data['sub_invoice_id'] = $sub_invoice_id;
            } else {
                $data['feeList'] = array();
            }
        }
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/searchpayment', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addfeegroup()
    {
        $this->form_validation->set_rules('fee_session_groups', $this->lang->line('fee_group'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_session_groups' => form_error('fee_session_groups'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $student_session_id = $this->input->post('student_session_id');
            $fee_session_groups = $this->input->post('fee_session_groups');
            $student_sesssion_array = isset($student_session_id) ? $student_session_id : array();
            $student_ids = $this->input->post('student_ids');
            $delete_student = array_diff($student_ids, $student_sesssion_array);

            $preserve_record = array();
            if (!empty($student_sesssion_array)) {
                foreach ($student_sesssion_array as $key => $value) {
                    $insert_array = array(
                        'student_session_id' => $value,
                        'fee_session_group_id' => $fee_session_groups,
                    );
                    $inserted_id = $this->studentfeemaster_model->add($insert_array);

                    $preserve_record[] = $inserted_id;
                }
            }
            if (!empty($delete_student)) {
                $this->studentfeemaster_model->delete($fee_session_groups, $delete_student);
            }

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function geBalanceFee()
    {
        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('fee_groups_feetype_id'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_fees_master_id', 'student_fees_master_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_session_id', 'student_session_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_groups_feetype_id' => form_error('fee_groups_feetype_id'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $data = array();
            $student_session_id = $this->input->post('student_session_id');
            $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
            $student_fees_master_id = $this->input->post('student_fees_master_id');
            $remain_amount_object = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);

            $discount_not_applied = $this->getNotAppliedDiscount($student_session_id);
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
            $is_super_admin = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
            if ($is_super_admin) {
                $array['date_approval'] = 1;
                $array['discount_approval'] = 1;
            }

            echo json_encode($array);
            exit();
        }
    }

    public function changeDateForFeeCollection()
    {
        $changeDate = DateTime::createFromFormat('d/m/Y', $this->input->post('changeDate'));
        $changeDate = $changeDate->format('Y-m-d');

        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
        $student_fees_master_id = $this->input->post('student_fees_master_id');
        $student_session_id = $this->input->post('student_session_id');
        $remain_amount_object = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id, $changeDate);
        $remain_amount = json_decode($remain_amount_object)->balance;
        $remain_amount_fine = json_decode($remain_amount_object)->fine_amount;
        $datas = array();
        $datas['fee_groups_feetype_id'] = $fee_groups_feetype_id;
        $datas['student_fees_master_id'] = $student_fees_master_id;
        $result = $this->studentfeemaster_model->studentDeposit($datas);
        $discount_not_applied = $this->getNotAppliedDiscount($student_session_id);
        if (!empty($result) && !empty($result->amount_detail)) {
            $remain_amount_fine = 0;
        }
        $array = array('status' => 'success', 'error' => '', 'balance' => $remain_amount, 'discount_not_applied' => $discount_not_applied, 'remain_amount_fine' => $remain_amount_fine, 'date_approval' => 0, 'discount_approval' => 0);
        echo json_encode($array);
        exit();
    }

    public function getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id, $changeDate = null)
    {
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

    public function check_deposit($amount)
    {
        if ($this->input->post('amount') != "" && $this->input->post('amount_discount') != "") {
            if ($this->input->post('amount') < 0) {
                $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_less_than_zero'));
                return false;
            } else {
                $student_fees_master_id = $this->input->post('student_fees_master_id');
                $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
                $changeDate = DateTime::createFromFormat('d/m/Y', $this->input->post('date'));
                $changeDate = $changeDate->format('Y-m-d');

                $deposit_amount = $this->input->post('amount') - $this->input->post('amount_discount');
                $remain_amount = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id, $changeDate);
                $remain_amount = json_decode($remain_amount)->balance + json_decode($remain_amount)->fine_amount;
                if ($remain_amount < $deposit_amount) {
                    $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_greater_than_remaining'));
                    return false;
                } else {
                    return true;
                }
            }
            return true;
        }
        return true;
    }

    public function getNotAppliedDiscount($student_session_id)
    {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }

    public function addfeegrp()
    {
        $flag = 0;
        $cust_msg = '';
        $staff_record = $this->session->userdata('admin');
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('row_counter[]', 'Fees List', 'required|trim|xss_clean');
        $this->form_validation->set_rules('collected_date', 'Date', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_session_id', 'student session id', 'required|trim|xss_clean');
        $is_super_admin = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        if (empty($is_super_admin)) {
            if ($this->input->post('payment_mode_fee') == 'Cash' && !empty($this->input->post('collected_date')) && strtotime(date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('collected_date')))) < strtotime(date('Y-m-d'))) {
                $checkApproval = $this->checkApprovalForChangeValue('date', $this->input->post('collected_date'));
                if ($checkApproval == 0) {
                    $cust_msg = 'Need admin permission for date.';
                    $flag = 1;
                } elseif ($checkApproval == 2) {
                    $cust_msg = 'Waiting for admin approval for date.';
                    $flag = 1;
                }
            }
        }

        if ($this->form_validation->run() == false || $flag == 1) {
            $data = array(
                'row_counter' => form_error('row_counter'),
                'collected_date' => form_error('collected_date'),
            );
            $array = array('status' => 0, 'error' => $data, 'msg' => $cust_msg);
            echo json_encode($array);
        } elseif ($flag === 0) {

            $collected_array = array();
            $collected_by = " Collected By: " . $this->customlib->getAdminSessionUserName();
            $total_row = $this->input->post('row_counter');
            $student_session_id = $this->input->post('student_session_id');
            $group_fee_groups_feetype_id = [];

            foreach ($total_row as $total_row_key => $total_row_value) {
                $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id_' . $total_row_value);
                array_push($group_fee_groups_feetype_id, $fee_groups_feetype_id);
            }

            $special_rebate = $this->checkForSpecialRebate($student_session_id, $group_fee_groups_feetype_id);
            $special_rebate_distribution = $special_rebate != 0 ? number_format(($special_rebate / sizeof($total_row)), 2, '.', '') : 0;
            foreach ($total_row as $total_row_key => $total_row_value) {
                $is_applied_amount_fine = true;
                $this->input->post('student_fees_master_id_' . $total_row_value);
                $this->input->post('fee_groups_feetype_id_' . $total_row_value);

                ////
                $datas = array();
                $fee_groups_feetype_id = $datas['fee_groups_feetype_id'] = $this->input->post('fee_groups_feetype_id_' . $total_row_value);
                $student_fees_master_id = $datas['student_fees_master_id'] = $this->input->post('student_fees_master_id_' . $total_row_value);
                $result = $this->studentfeemaster_model->studentDeposit($datas);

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
                        $is_applied_amount_fine = false;
                    }
                }

                if (!$is_applied_amount_fine) {
                    $amount_discount = $amount_discount + $special_rebate_distribution;
                    $amount_balance = $result->amount - ($amount + $amount_discount) + $amount_fine;
                    $amount_fine = 0;
                } else {
                    $amount_fine = $amount_fine + $this->calculateExtraFine($result);
                    $amount_discount = $amount_discount + $special_rebate_distribution;
                    $amount_balance = $result->amount - ($amount + $amount_discount) + $amount_fine;
                }

                if ($result->is_system) {
                    $amount_balance = $result->student_fees_master_amount - ($amount + $amount_discount);
                }

                $json_array = array(
                    'amount' => $amount_balance,
                    'date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('collected_date'))),
                    'description' => $this->input->post('fee_gupcollected_note') . $collected_by,
                    'amount_discount' => $amount_discount,
                    'amount_fine' => $amount_fine,
                    'payment_mode' => $this->input->post('payment_mode_fee'),
                    'received_by' => $staff_record['id'],
                );
                $collected_array[] = array(
                    'student_fees_master_id' => $this->input->post('student_fees_master_id_' . $total_row_value),
                    'fee_groups_feetype_id' => $this->input->post('fee_groups_feetype_id_' . $total_row_value),
                    'amount_detail' => $json_array,
                );
            }

            $inserted_id = $this->studentfeemaster_model->fee_deposit_collections($collected_array);
            $array = array('status' => 1, 'error' => '');
            echo json_encode($array);
        }
    }

    private function calculateExtraFine($__result, $changeDate = NULL)
    {
        $fee_fine_amount = 0;
        if (empty($changeDate)) {
            $changeDate = date('Y-m-d');
        }
        $due_date = !empty($__result->due_date) && $__result->due_date != '0000-00-00' ? $__result->due_date : date('Y-m-d', strtotime($__result->created_at));
        if (!empty($due_date) && strtotime($due_date) < strtotime($changeDate)) {
            if ($__result->fine_type == 'daily') {
                $date1 = date_create($due_date);
                $date2 = date_create($changeDate);
                $diff = date_diff($date1, $date2);
                $no_of_day = $diff->format("%a");
                $fee_fine_amount = number_format(($__result->fine_daily * $no_of_day), 2, '.', '');
            } elseif ($__result->fine_type == 'fix') {
                $fee_fine_amount = $__result->fine_amount;
            }
        }
        return $fee_fine_amount;
    }

    //    public function addfeegrp() {
    //
    //        $staff_record = $this->session->userdata('admin');
    //
    //        $this->form_validation->set_error_delimiters('', '');
    //        $this->form_validation->set_rules('row_counter[]', 'Fees List', 'required|trim|xss_clean');
    //        $this->form_validation->set_rules('collected_date', 'Date', 'required|trim|xss_clean');
    //
    //        if ($this->form_validation->run() == false) {
    //            $data = array(
    //                'row_counter' => form_error('row_counter'),
    //                'collected_date' => form_error('collected_date'),
    //            );
    //            $array = array('status' => 0, 'error' => $data);
    //            echo json_encode($array);
    //        } else {
    //            $collected_array = array();
    //            $collected_by = " Collected By: " . $this->customlib->getAdminSessionUserName();
    //
    //            $total_row = $this->input->post('row_counter');
    //            
    //            foreach ($total_row as $total_row_key => $total_row_value) {
    //
    //                $this->input->post('student_fees_master_id_' . $total_row_value);
    //                $this->input->post('fee_groups_feetype_id_' . $total_row_value);
    //
    //                $json_array = array(
    //                    'amount' => $this->input->post('fee_amount_' . $total_row_value),
    //                    'date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('collected_date'))),
    //                    'description' => $this->input->post('fee_gupcollected_note') . $collected_by,
    //                    'amount_discount' => 0,
    //                    'amount_fine' => 0,
    //                    'payment_mode' => $this->input->post('payment_mode_fee'),
    //                    'received_by' => $staff_record['id'],
    //                );
    //                $collected_array[] = array(
    //                    'student_fees_master_id' => $this->input->post('student_fees_master_id_' . $total_row_value),
    //                    'fee_groups_feetype_id' => $this->input->post('fee_groups_feetype_id_' . $total_row_value),
    //                    'amount_detail' => $json_array,
    //                );
    //            }
    //
    //            $inserted_id = $this->studentfeemaster_model->fee_deposit_collections($collected_array);
    //            $array = array('status' => 1, 'error' => '');
    //            echo json_encode($array);
    //        }
    //    }

    public function adddiscount()
    {
        // print_r($_POST);die;
        $staff_record = $this->staff_model->get($this->customlib->getStaffID());
        $collected_by = " Collected By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
        $datas = array();
        $datas['fee_groups_feetype_id'] = $this->input->post('fee_groups_feetype_id');
        $datas['student_fees_master_id'] = $this->input->post('student_fees_master_id');
        // print_r($datas);die;
        $result = $this->studentfeemaster_model->studentDeposit($datas);

        $amount_balance = 0;
        $amount = 0;
        $amount_fine = $this->input->post('amount_fine');

        $amount_discount = $this->input->post('amount_discount') ?? 0;
        // $amount_detail = json_decode($result->amount_detail);
        // if (is_object($amount_detail)) {
        //     foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
        //         $amount = $amount + $amount_detail_value->amount;
        //         $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
        //         $amount_fine = $amount_fine + $amount_detail_value->amount_fine;
        //         $is_applied_amount_fine = false;
        //     }
        // }
        $json_array = array(
            'amount' => '0',
            'date' => date('Y-m-d'),
            'description' => $collected_by,
            'amount_discount' => $amount_discount,
            'amount_fine' => $amount_fine,
            'payment_mode' => 'Discount',
            'received_by' => $staff_record['id'],
        );

        // print_r($json_array);die;
        $data = array(
            'student_fees_master_id' => $this->input->post('student_fees_master_id'),
            'fee_groups_feetype_id' => $this->input->post('fee_groups_feetype_id'),
            'amount_detail' => $json_array,
        );
        $send_to = null;
        $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to, null);
        if (!empty($inserted_id)) {
            $array = array('status' => 'success', 'error' => '');
            echo json_encode($array);
        }
    }
}