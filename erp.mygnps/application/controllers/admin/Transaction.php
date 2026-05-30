<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Transaction extends Admin_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    function searchtransaction()
    {

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');

        $data['title'] = 'Search Expense';
        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['search_type'] = $search_type = '';


        $search = $this->input->post('search_type');


        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {

            $dates = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {

            $dates = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = $search_type = 'this_year';
        }

        $dateformat = $this->customlib->getSchoolDateFormat();

        $date_from = $dates['from_date'];
        $date_to = $dates['to_date'];

        $data['collection_title'] = $this->lang->line('collection') . " " . $this->lang->line('report') . " " . $this->lang->line('from') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($date_from)) . " To " . date($this->customlib->getSchoolDateFormat(), strtotime($date_to));
        $data['income_title'] = $this->lang->line('income') . " " . $this->lang->line('report') . " " . $this->lang->line('from') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($date_from)) . " To " . date($this->customlib->getSchoolDateFormat(), strtotime($date_to));
        $data['expense_title'] = $this->lang->line('expense') . " " . $this->lang->line('report') . " " . $this->lang->line('from') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($date_from)) . " To " . date($this->customlib->getSchoolDateFormat(), strtotime($date_to));
        $data['payroll_title'] = $this->lang->line('payroll') . " " . $this->lang->line('report') . " " . $this->lang->line('from') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($date_from)) . " To " . date($this->customlib->getSchoolDateFormat(), strtotime($date_to));
        $date_from = date('Y-m-d', strtotime($date_from));
        $date_to = date('Y-m-d', strtotime($date_to));
        $expenseList = $this->expense_model->search("", $date_from, $date_to);

        $result = $this->payroll_model->getbetweenpayrollReport($date_from, $date_to);

        $incomeList = $this->income_model->search("", $date_from, $date_to);
        $feeList = $this->studentfeemaster_model->getFeeBetweenDate($date_from, $date_to);
        $data['expenseList'] = $expenseList;
        $data['incomeList'] = $incomeList;
        $data['feeList'] = $feeList;
        $data['payrollList'] = $result;



        $this->load->view('layout/header', $data);
        $this->load->view('admin/transaction/searchtransaction', $data);
        $this->load->view('layout/footer', $data);
    }

    public function studentacademicreport()
    {
        // 🔒 Permission Check
        if (!$this->rbac->hasPrivilege('balance_fees_report', 'can_view')) {
            access_denied();
        }

        // 🧭 Menu Navigation Setup
        $this->session->set_userdata([
            'top_menu' => 'Reports',
            'sub_menu' => 'Reports/finance',
            'subsub_menu' => 'Reports/finance/studentacademicreport'
        ]);

        // 📋 Load Basic Data
        $data['title'] = 'Student Fee Report';
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['classlist'] = $this->class_model->get();
        $data['feestypes'] = $this->db->from('feetype')->get()->result();

        // 🏫 Handle Class Selection
        $class_id = $this->input->post('class_id[]');
        $section_id = $this->input->post('section_id');
        $feetype_id = $this->input->post('fees_type_id');
        $feetype = $this->input->post('feetype');

        $data['class_id'] = $class_id ?? [];
        $class_ids = [];

        // 🧩 Map grouped class selections to actual class IDs
        if (!empty($class_id)) {
            foreach ($class_id as $id) {
                switch ($id) {
                    case 'pre-primary':
                        $class_ids = array_merge($class_ids, ['3', '4', '5', '18']);
                        break;
                    case 'class-(1-5)':
                        $class_ids = array_merge($class_ids, ['1', '2', '6', '7', '8']);
                        break;
                    case 'class-(6-8)':
                        $class_ids = array_merge($class_ids, ['9', '10', '11']);
                        break;
                    case 'class-(9&10)':
                        $class_ids = array_merge($class_ids, ['12', '13']);
                        break;
                    case 'class-(11&12)':
                        $class_ids = array_merge($class_ids, ['14', '15', '16', '17', '19', '20', '23', '24', '25']);
                        break;
                    case '0': // Select All
                        $class_ids = ['all'];
                        break;
                    default: // Single class IDs
                        $class_ids[] = $id;
                        break;
                }
            }
        }

        // 🧾 Form Validation
        $this->form_validation->set_rules('class_id[]', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('fees_type_id', 'Select Fees Type', 'trim|required|xss_clean');

        // 🧮 If form not submitted or validation fails
        if ($this->form_validation->run() === false) {
            $data['student_due_fee'] = [];
            $data['resultarray'] = [];
            $data['section_id'] = '';
            $data['feetype'] = '';
            $data['feetype_id'] = '';
            $data['feetype_arr'] = [];
        } else {
            // ✅ Begin Main Report Generation
            $class_sections = $this->student_model->getAllClassSection($class_ids, $section_id);
            $classlistdata = [];

            foreach ($class_sections as $section_info) {
                $classid = $section_info['class_id'];
                $sectionid = $section_info['section_id'];
                $studentlist = $this->student_model->reportClassSection($classid, $sectionid);

                $student_Array = [];

                if (!empty($studentlist)) {
                    foreach ($studentlist as $eachstudent) {

                        $obj = new stdClass();
                        $obj->name = trim($eachstudent['firstname'] . " " . $eachstudent['lastname']);
                        $obj->class = $eachstudent['class'];
                        $obj->section = $eachstudent['section'];
                        $obj->admission_no = $eachstudent['admission_no'];
                        $obj->roll_no = $eachstudent['roll_no'];
                        $obj->father_name = $eachstudent['father_name'];
                        $obj->father_phone = $eachstudent['father_phone'];
                        $obj->mother_phone = $eachstudent['mother_phone'];
                        $obj->relation_tag_id = $eachstudent['relation_tag_id'];
                        $obj->class_id = $eachstudent['class_id'];
                        $obj->section_id = $eachstudent['section_id'];
                        $obj->student_id = $eachstudent['id'];
                        $obj->student_session_id = $eachstudent['student_session_id'];

                        // 🎓 Get student's total fees for selected type
                        $student_total_fees = $this->studentfeemaster_model->getStudentFees(
                            $obj->student_session_id,
                            $feetype_id
                        );

                        $obj->totalfee = $obj->deposit = $obj->discount = $obj->balance = $obj->fine = 0;
                        $obj->fees_type = $obj->due_date = '';
                        $obj->stu_fee_master_id = $obj->fees_groups_fee_type_id = '';

                        if (!empty($student_total_fees)) {
                            foreach ($student_total_fees as $fee_master) {
                                if (!empty($fee_master->fees)) {
                                    foreach ($fee_master->fees as $fee_item) {

                                        $obj->fees_type = $fee_item->type;
                                        $obj->due_date = $fee_item->due_date;
                                        $obj->stu_fee_master_id = $fee_item->id;
                                        $obj->fees_groups_fee_type_id = $fee_item->fee_groups_feetype_id;

                                        $obj->totalfee += $fee_item->amount;

                                        $amount_detail = json_decode($fee_item->amount_detail);
                                        $is_partial_pay = !empty($amount_detail);
                                        $fee_fine = 0;

                                        // Calculate deposits, discounts, and fines
                                        if (!empty($amount_detail)) {
                                            foreach ($amount_detail as $deposit_item) {
                                                $obj->discount += $deposit_item->amount_discount;
                                                $obj->fine += $deposit_item->amount_fine;
                                                $obj->deposit += $deposit_item->amount;
                                            }
                                        }

                                        // Late fine calculation
                                        $__data = [
                                            'fee_groups_feetype_id' => $fee_item->fee_groups_feetype_id,
                                            'student_fees_master_id' => $fee_item->id,
                                        ];
                                        $__result = $this->studentfeemaster_model->studentDeposit($__data);

                                        if (!empty($__result)) {
                                            $fee_fine_amount = 0;
                                            $due_date = !empty($__result->due_date) && $__result->due_date != '0000-00-00'
                                                ? $__result->due_date
                                                : date('Y-m-d', strtotime($__result->created_at));

                                            if (strtotime($due_date) < strtotime(date('Y-m-d'))) {
                                                if ($__result->fine_type == 'daily') {
                                                    $days_late = date_diff(date_create($due_date), date_create(date('Y-m-d')))->format('%a');
                                                    $fee_fine_amount = number_format(($__result->fine_daily * $days_late), 2, '.', '');
                                                } elseif ($__result->fine_type == 'fix') {
                                                    $fee_fine_amount = $__result->fine_amount;
                                                }
                                            }

                                            if (!$is_partial_pay) {
                                                $fee_fine += $fee_fine_amount;
                                            }
                                        }

                                        $obj->fine += $fee_fine;
                                    }
                                }
                            }

                            // Final Balance Calculation
                            $obj->balance = ($obj->totalfee + $obj->fine) - ($obj->deposit + $obj->discount);
                        }

                        // Only add if student still owes balance
                        if ($obj->balance > 0) {
                            $student_Array[] = $obj;
                        }
                    }
                }

                // Group result by class-section
                $classlistdata[$classid][] = [
                    'class_name' => $section_info['class'],
                    'section' => $sectionid,
                    'section_name' => $section_info['section'],
                    'result' => $student_Array
                ];
            }

            // 🧾 Final Result
            $data['student_due_fee'] = [0]; // used just to flag “has results”
            $data['resultarray'] = $classlistdata;
            $data['section_id'] = $section_id;
            $data['feetype'] = $feetype;
            $data['feetype_id'] = $feetype_id;
        }

        // 🖥️ Load Views
        $this->load->view('layout/header', $data);
        $this->load->view('admin/transaction/studentAcademicReport', $data);
        $this->load->view('layout/footer', $data);
    }

    
    public function billschemereport()
    {
        // Check user privileges
        if (!$this->rbac->hasPrivilege('bill_scheme_report', 'can_view')) {
            access_denied();
        }

        // Set active menus
        $this->session->set_userdata([
            'top_menu' => 'Reports',
            'sub_menu' => 'Reports/finance',
            'subsub_menu' => 'Reports/finance/billscheme',
        ]);

        $data['title'] = 'Student Fee Report';
        $data['classlist'] = $this->class_model->get();

        // Get selected class IDs
        $class_ids_input = $this->input->post('class_id[]');
        $class_ids = [];

        if (!empty($class_ids_input)) {
            foreach ($class_ids_input as $id) {
                switch ($id) {
                    case 'pre-primary':
                        $class_ids = array_merge($class_ids, ['3', '4', '5', '18']);
                        break;
                    case 'class-(1-5)':
                        $class_ids = array_merge($class_ids, ['1', '2', '6', '7', '8']);
                        break;
                    case 'class-(6-8)':
                        $class_ids = array_merge($class_ids, ['9', '10', '11']);
                        break;
                    case 'class-(9&10)':
                        $class_ids = array_merge($class_ids, ['12', '13']);
                        break;
                    case 'class-(11&12)':
                        $class_ids = array_merge($class_ids, ['14', '15', '16', '17', '19', '20', '23', '24', '25']);
                        break;
                    case '0': // All classes
                        $class_ids = ['all'];
                        break;
                    default: // Individual class IDs
                        $class_ids[] = $id;
                        break;
                }
            }
        }
        // print_r($class_ids);die;
        $section_id = $this->input->post('section_id');

        // Validate form input
        $this->form_validation->set_rules('class_id[]', $this->lang->line('class'), 'trim|required|xss_clean');

        if ($this->form_validation->run() === false) {
            // Initial empty data if validation fails
            $data['student_due_fee'] = [];
            $data['resultarray'] = [];
            $data['class_id'] = "";
            $data['section_id'] = "";
            $data['feetype'] = "";
            $data['feetype_id'] = "";
            $data['feetype_arr'] = [];
        } else {
            // Fetch fee-related data
            $data['feegroupList'] = $this->feegroup_model->get();
            $data['feetypeList'] = $this->feetype_model->get();
            $data['feemasterList'] = $this->feesessiongroup_model->getFeesByGroup();

            // Get student list for selected class(es)
            $data['resultlist'] = $this->student_model->getBillSchemeForStudents($class_ids);

            // Get class-section combinations
            $class_sections = $this->student_model->getAllClassSection($class_ids, $section_id);

            foreach ($class_sections as $row) {
                $class_id = $row['class_id'];
                $section_id = $row['section_id'];

                // Fetch student list per class-section (not stored, but executed)
                $studentlist = $this->student_model->reportClassSection($class_id, $section_id);
            }

            $data['class_id'] = $class_ids_input;
        }
        // print_r($data);exit();
        // Load views
        $this->load->view('layout/header', $data);
        $this->load->view('admin/transaction/billschemereport', $data);
        $this->load->view('layout/footer', $data);
    }


    public function financereport()
    {
        if (!$this->rbac->hasPrivilege('finance_fees_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/finance_report');
        $data['title'] = 'Student Fee Due Report';

        $data['sch_setting'] = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['classlist'] = $this->class_model->get();
        $data['feestypes'] = $this->db->from('feetype')->get()->result();
        // print_r($data['classlist']);die;
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');

        // Default = Show ALL students
        if (empty($class_id)) {
            $class_id = ['0'];   // ALL classes
        }
        if (empty($section_id)) {
            $section_id = '0';   // ALL sections
        }

        //     if (empty($class_id)) {
        //     $class_id = ['0'];   // 0 = Select All
        // }
        // if (empty($section_id)) {
        //     $section_id = '0';   // 0 = Select All for section
        // }
        $feetype_id = $this->input->post('fees_type_id'); // optional
        $session_id = $this->setting_model->getCurrentSession();
        // $data['section_id'] = $section_id;
        // print_r($class_id);die;
        // print_r($section_id);die;
        // 🧮 Get students under selected class/section/session

        // print_r($section_id);die;
        $this->form_validation->set_rules('class_id[]', 'Select Class Name', 'trim|xss_clean');
        $this->form_validation->set_rules('section_id', 'Select section name', 'trim|xss_clean');
        $data['class_id'] = $class_id;       // send selected classes
        $data['section_id'] = $section_id;   // send selected section

        if ($this->form_validation->run() == false) {
            $data['students'] = [];
            $data['rtecount'] = [];
        } else {

            $students = $this->student_model->searchByClassSection($class_id, $section_id);
            $rtecount = $this->student_model->rtecount($class_id, $section_id, $session_id);
            // echo "<pre>";
            // print_r($rtecount);die;
            $due_summary = []; // [class_id][section_id][installment] = count

            foreach ($students as $student) {
                $student_session_id = $student['student_session_id'];
                $fees = $this->studentfeemaster_model->getStudentFees($student_session_id, $feetype_id);

                foreach ($fees as $fee_master) {
                    if (!empty($fee_master->fees)) {
                        foreach ($fee_master->fees as $each_fee_value) {
                            $fees_type = $each_fee_value->type;
                            $amount = (float) $each_fee_value->amount;
                            $amount_detail = json_decode($each_fee_value->amount_detail);

                            $paid = 0;
                            $discount = 0;
                            $fine = 0;

                            if (!empty($amount_detail)) {
                                foreach ($amount_detail as $deposit) {
                                    $paid += (float) $deposit->amount;
                                    $discount += (float) $deposit->amount_discount;
                                    $fine += (float) $deposit->amount_fine;
                                }
                            }

                            $due = ($amount + $fine) - ($paid + $discount);

                            // Only count if due > 0
                            if ($due > 0.01) {
                                $class_id = $student['class_id'];
                                $section_id = $student['section_id'];
                                $class_name = $student['class'];
                                $section_name = $student['section'];

                                if (!isset($due_summary[$class_id])) {
                                    $due_summary[$class_id] = [];
                                }
                                if (!isset($due_summary[$class_id][$section_id])) {
                                    $due_summary[$class_id][$section_id] = [
                                        'class_name' => $class_name,
                                        'section_name' => $section_name,
                                        'installments' => [],
                                        'due_students' => [],
                                    ];
                                }

                                if (!isset($due_summary[$class_id][$section_id]['installments'][$fees_type])) {
                                    $due_summary[$class_id][$section_id]['installments'][$fees_type] = 0;
                                }

                                $due_summary[$class_id][$section_id]['installments'][$fees_type]++;
                                $due_summary[$class_id][$section_id]['due_students'][] = $student['id'];
                            }
                        }
                    }
                }
            }

            // 🔢 Attach RTE / Non-RTE counts class-section wise
            // foreach ($rtecount as $row) {
            //     $class_id = $row['class_id'];
            //     $section_id = $row['section_id'];

            //     if (isset($due_summary[$class_id][$section_id])) {
            //         $due_summary[$class_id][$section_id]['total_students'] = $row['total_students'];
            //         $due_summary[$class_id][$section_id]['rte_count'] = $row['rte_count'];
            //         $due_summary[$class_id][$section_id]['non_rte_count'] = $row['non_rte_count'];
            //     }
            // }

            // ✅ Build final result array for view
            // Build a map for easy lookup
            // --- Build lookup map for easy access ---
            $rtecount_map = [];
            foreach ($rtecount as $row) {
                $cid = (int) $row['class_id'];
                $sid = (int) $row['section_id'];
                $rtecount_map[$cid][$sid] = [
                    'total_students' => (int) $row['total_students'],
                    'rte_count' => (int) $row['rte_count'],
                    'non_rte_count' => (int) $row['non_rte_count'],
                ];
            }

            // --- Build final result for view ---
            $finalResult = [];
            foreach ($due_summary as $class_id => $sections) {
                foreach ($sections as $section_id => $info) {
                    $row = [
                        'class_id' => $class_id,
                        'section_id' => $section_id,
                        'class_name' => $info['class_name'],
                        'section_name' => $info['section_name'],
                        'total_due' => array_sum($info['installments']),
                        'installments' => $info['installments'],
                        'due_students' => count(array_unique($info['due_students'])),
                        'total_students' => isset($rtecount_map[$class_id][$section_id]['total_students'])
                            ? $rtecount_map[$class_id][$section_id]['total_students'] : 0,
                        'rte_count' => isset($rtecount_map[$class_id][$section_id]['rte_count'])
                            ? $rtecount_map[$class_id][$section_id]['rte_count'] : 0,
                        'non_rte_count' => isset($rtecount_map[$class_id][$section_id]['non_rte_count'])
                            ? $rtecount_map[$class_id][$section_id]['non_rte_count'] : 0,
                    ];
                    $finalResult[] = $row;
                }
            }

            $data['resultarray'] = $finalResult;

            // echo "<pre>"; print_r($finalResult); die;


        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/transaction/financereport', $data);
        $this->load->view('layout/footer', $data);
    }
    
    public function sendFeeRemainders($key = null)
    {
        file_put_contents(
            FCPATH . "auto_fee_log.txt",
            date('Y-m-d H:i:s') . " => Function started\n",
            FILE_APPEND
        );
        
        if ($key !== 'MY_SECRET_KEY_123') {
            echo "Unauthorized access!";
            return;
        }
       
        // print_r("hii");die;
        $student_Array = [];

        // 1️⃣ Get all students
        $studentlist = $this->student_model->reportClassSection(null, null);
        // echo "<pre>";
        //     print_r($studentlist);die;
        if (!empty($studentlist)) {
            foreach ($studentlist as $eachstudent) {

                $base = new stdClass();
                $base->name = trim($eachstudent['firstname'] . ' ' . $eachstudent['lastname']);
                $base->class = $eachstudent['class'];
                $base->section = $eachstudent['section'];
                $base->father_phone = $eachstudent['father_phone'];
                $base->mother_phone = $eachstudent['mother_phone'];
                $base->student_id = $eachstudent['id'];
                $base->student_session_id = $eachstudent['student_session_id'];

                // Filter class/section
                // if ($eachstudent['admission_no'] == '3805') {

                $student_total_fees = $this->studentfeemaster_model->getStudentFees($base->student_session_id, null);

                if (!empty($student_total_fees)) {

                    foreach ($student_total_fees as $fee_master) {
                        if (!empty($fee_master->fees)) {

                            foreach ($fee_master->fees as $fee_item) {

                                // create new entry per installment
                                $obj = clone $base;

                                $obj->fees_type = $fee_item->type;
                                $obj->due_date = $fee_item->due_date;
                                $obj->totalfee = $fee_item->amount;
                                $obj->deposit = $obj->discount = $obj->fine = 0;
                                $obj->fee_groups_feetype_id = $fee_item->fee_groups_feetype_id;
                                $obj->student_fees_master_id = $fee_item->id;

                                // Decode deposits
                                $amount_detail = json_decode($fee_item->amount_detail);
                                $is_partial_pay = !empty($amount_detail);
                                $fee_fine = 0;

                                if (!empty($amount_detail)) {
                                    foreach ($amount_detail as $deposit_item) {
                                        $obj->deposit += $deposit_item->amount;
                                        $obj->discount += $deposit_item->amount_discount;
                                        $obj->fine += $deposit_item->amount_fine;
                                    }
                                }

                                // Late Fine
                                $__data = [
                                    'fee_groups_feetype_id' => $fee_item->fee_groups_feetype_id,
                                    'student_fees_master_id' => $fee_item->id,
                                ];
                                $__result = $this->studentfeemaster_model->studentDeposit($__data);

                                if (!empty($__result)) {
                                    $fee_fine_amount = 0;
                                    $due_date = (!empty($__result->due_date) && $__result->due_date != '0000-00-00')
                                        ? $__result->due_date
                                        : date('Y-m-d', strtotime($__result->created_at));

                                    if (strtotime($due_date) < strtotime(date('Y-m-d'))) {
                                        if ($__result->fine_type == 'daily') {
                                            $days_late = date_diff(date_create($due_date), date_create(date('Y-m-d')))->format('%a');
                                            $fee_fine_amount = $__result->fine_daily * $days_late;
                                        } elseif ($__result->fine_type == 'fix') {
                                            $fee_fine_amount = $__result->fine_amount;
                                        }
                                    }

                                    // Only if NOT partially paid
                                    if (!$is_partial_pay) {
                                        $fee_fine += $fee_fine_amount;
                                    }
                                }

                                $obj->fine += $fee_fine;

                                //  FINAL BALANCE → inside loop
                                $obj->balance = ($obj->totalfee + $obj->fine) - ($obj->deposit + $obj->discount);

                                // Skip fully-paid installments
                                if ($obj->balance <= 0) {
                                    continue;
                                }

                                // Add this installment to list
                                $student_Array[] = $obj;
                            }
                        }
                    }
                }
                // }
            }
        }

        //   echo "<pre>";
        // print_r($student_Array);die;
        if (empty($student_Array)) {
            echo "<br><strong>⚠️ No students with pending fees.</strong>";
            log_message('info', "No students with pending fees.");
            return;
        }

        // 2️⃣ Active reminders
        $fee_reminders = $this->db->where('is_active', 1)->get('fees_reminder')->result();
        // print_r($fee_reminders);die;
        if (empty($fee_reminders)) {
            echo "<br><strong>⚠️ No active fee reminders found.</strong>";
            return;
        }

        $sent_count = 0;

        // echo "<pre>=== FEE REMINDER DEBUG ===\n";

        foreach ($student_Array as $student) {
          

            // if($student->fees_type === '2nd Installment'){
                // echo "<pre>";
                // print_r($student);die;
            $fees_type = $student->fees_type;
            $class_name = $student->class;
            $section_name = $student->section;
            $due_date_str = $student->due_date;
            $fee_groups_feetype_id = $student->fee_groups_feetype_id;
            $student_fees_master_id = $student->student_fees_master_id;
            $student_id = $student->student_id;

            // print_r($fee_groups_feetype_id);die;

            $token = bin2hex(random_bytes(16));
            $expiry = date('Y-m-d H:i:s', time() + 86400);

            // print_r($token);die;
            // Save token to DB
            $this->db->insert('payment_links', [
                'token' => $token,
                'student_id' => $student_id,
                'fee_master_id' => $student_fees_master_id,
                'fee_group_fee_type_id' => $fee_groups_feetype_id,
                'expiry' => $expiry,
                'used' => 0
            ]);
            // Build URL with token
            // $url_template = $student['fee_link'];
            $fee_link_with_token = base_url("welcome/payfeesByParent/{$student_fees_master_id}/{$fee_groups_feetype_id}/{$student_id}/{$token}");

            $due_date = new DateTime($due_date_str);

            // print_r($due_date);die;
            $today = new DateTime();

            // Normalize both to midnight to avoid time offset issues
            $today->setTime(0, 0, 0);
            $due_date->setTime(0, 0, 0);

            $days_until_due = (int) $today->diff($due_date)->format('%r%a'); // negative = past due
            //   print_r($days_until_due);die;
            // Student contact details
            $studentData = $this->db->where('id', $student->student_id)->get('students')->row();
            // print_r($studentData);die;
            if (!$studentData)
                continue;

            $details = [
                'id' => $studentData->id,
                'name' => trim($studentData->firstname . ' ' . $studentData->lastname),
                'father_name' => $studentData->father_name,
                'mother_name' => $studentData->mother_name,
                'link' => $fee_link_with_token,
                'credential_for' => 'parent_fee',
                'father_phone' => $studentData->father_phone,
                'mother_phone' => $studentData->mother_phone
            ];
            // print_r($details);die;
            $path = parse_url($details['link'], PHP_URL_PATH);
            $parts = explode('/', trim($path, '/'));
            $parameterString = implode('/', array_slice($parts, -4));
            // print_r($details);die;
            // echo " {$student->name} | {$fees_type} | Due: {$due_date_str} | Days until due: {$days_until_due} | Balance: {$student->balance}\n";
            foreach ($fee_reminders as $reminder) {
                $type = strtolower(trim($reminder->reminder_type));
                $days = (int) $reminder->day;
                // print_r($days_until_due);die;
                //  BEFORE due date — within X days
                if ($type === 'before' && $days_until_due === $days) {
                    // echo "📅 Sending BEFORE reminder to {$student->name} "
                    //    . "(Due on {$due_date_str}, {$days_until_due} days left, Reminder: {$days} days)<br>";
                    $data = $this->sendFeeWhatsappReminder($details, $fees_type, $parameterString, $class_name, $section_name, $due_date_str, 'before', $days_until_due);

                    $sent_count++;
                    break;
                }

                // AFTER due date — send every 7 days
                if ($type === 'after' && $days_until_due < 0) {

                    $days_overdue = abs($days_until_due);  // positive number of days late

                    // Send only on EXACT multiples: 7, 14, 21, 28...
                    if ($days_overdue % 7 === 0) {

                        // echo "⚠️ Sending AFTER reminder to {$student->name} "
                        //     . "(Due was {$due_date_str}, {$days_overdue} days late)<br>";

                        $data = $this->sendFeeWhatsappReminder(
                            $details,
                            $fees_type,
                            $parameterString,
                            $class_name,
                            $section_name,
                            $due_date_str,
                            'after',
                            $days_overdue
                        );

                        $sent_count++;
                        break;
                    }
                }


            // }


            }
        }
        echo "Total reminders sent today: {$sent_count}";
        log_message('info', "$sent_count WhatsApp reminders sent successfully.");
        echo "✅ sendFeeRemainders executed successfully at " . date('Y-m-d H:i:s');

        file_put_contents(
            FCPATH . "auto_fee_log.txt",
            date('Y-m-d H:i:s') . " => Function finished\n",
            FILE_APPEND
        );

    }

    public function sendFeeWhatsappReminder(
        $details,
        $fees_type,
        $url,
        $class_name,
        $section_name,
        $due_date,
        $type,
        $days) {
        // Collect both phone numbers
        $phones = [];
    
        if (!empty($details['father_phone'])) {
            $phones[] = $details['father_phone'];
        }
    
        if (!empty($details['mother_phone'])) {
            $phones[] = $details['mother_phone'];
        }
    
        // Remove duplicates
        $phones = array_unique($phones);
    
        if (empty($phones)) {
            return;
        }
    
        // WhatsApp API details
        $token = '55fb1d2c1a867159dff41a4de431cbdf176fb9c09a23aa611f56cc3a71d535dd';
        $apiUrl = "https://app.veblika.com/api/v2/whatsapp-business/messages";
        $phoneNoId = '459283053940328';
        $templateName = 'auto_fee_links_live';
        $languageCode = 'en';
    
        $formatted_due_date = date('d M Y', strtotime($due_date));
    
        // Prepare message params
        if ($type === 'before') {
            $days_text = "(in {$days} day" . ($days > 1 ? 's)' : ')');
        } elseif ($type === 'after') {
            $days_text = "({$days} day" . ($days > 1 ? 's' : '') . " ago)";
        } else {
            return;
        }
    
        $bodyParams = [
            $details['father_name'], // {{1}}
            $fees_type,              // {{2}}
            $details['name'],        // {{3}}
            $days_text,              // {{4}}
            $details['name'],        // {{5}}
            $class_name . ' ' . $section_name, // {{6}}
            $formatted_due_date      // {{7}}
        ];
    
        $responses = [];
    
        // 🔁 Send message to each parent
        foreach ($phones as $rawPhone) {
    
            $phone = '91' . preg_replace('/\D/', '', $rawPhone);
    
            if (strlen($phone) < 12) {
                continue; // invalid number
            }
    
            $payload = [
                'to' => $phone,
                'phoneNoId' => $phoneNoId,
                'type' => 'template',
                'name' => $templateName,
                'language' => ['code' => $languageCode],
                'bodyParams' => $bodyParams,
                'buttons' => [
                    [
                        'type' => 'button',
                        'sub_type' => 'url',
                        'text' => $url
                    ]
                ],
            ];
    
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
    
            log_message(
                'info',
                "WhatsApp fee {$type} reminder ({$days} days) sent to {$phone} for {$details['name']} - HTTP {$httpCode}"
            );
    
            $responses[] = [
                'phone' => $phone,
                'http_code' => $httpCode,
                'response' => $response
            ];
        }
    
        return $responses;
    }
    
}

?>