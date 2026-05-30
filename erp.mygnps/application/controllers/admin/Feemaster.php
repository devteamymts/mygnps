<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feemaster extends Admin_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    function index()
    {

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['title'] = 'Feemaster List';
        $feegroup = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup;
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup();
        $data['feemasterList'] = $feegroup_result;
        $this->form_validation->set_rules('feetype_id', $this->lang->line('feetype'), 'required');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required');
        $this->form_validation->set_rules('due_date', $this->lang->line('due_date'), 'required');
        $this->form_validation->set_rules(
            'fee_groups_id',
            $this->lang->line('feegroup'),
            array(
                'required',
                array('check_exists', array($this->feesessiongroup_model, 'valid_check_exists'))
            )
        );

        if ($this->form_validation->run() == FALSE) {
        } else {


            $insert_array = array(
                'fee_groups_id' => $this->input->post('fee_groups_id'),
                'feetype_id' => $this->input->post('feetype_id'),
                'amount' => $this->input->post('amount'),
                'due_date' => $this->customlib->dateFormatToYYYYMMDD($this->input->post('due_date')),
                'session_id' => $this->setting_model->getCurrentSession(),
                'fine_type' => $this->input->post('account_type'),
                'fine_percentage' => $this->input->post('fine_percentage') ?? 0,
                'fine_amount' => $this->input->post('fine_amount'),
                'fine_daily' => $this->input->post('fine_daily'),
            );

            $feegroup_result = $this->feesessiongroup_model->add($insert_array);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/feemaster/index');
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feemasterList', $data);
        $this->load->view('layout/footer', $data);
    }

    function delete($id)
    {
        if (!$this->rbac->hasPrivilege('fees_master', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
        $this->feegrouptype_model->remove($id);
        redirect('admin/feemaster/index');
    }

    function deletegrp($id)
    {
        $data['title'] = 'Fees Master List';
        $this->feesessiongroup_model->remove($id);
        redirect('admin/feemaster');
    }

    function edit($id)
    {
        if (!$this->rbac->hasPrivilege('fees_master', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['id'] = $id;
        $feegroup_type = $this->feegrouptype_model->get($id);
        $data['feegroup_type'] = $feegroup_type;
        $feegroup = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup;
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup();
        $data['feemasterList'] = $feegroup_result;
        $this->form_validation->set_rules('feetype_id', $this->lang->line('feetype'), 'required');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required');
        $this->form_validation->set_rules(
            'fee_groups_id',
            $this->lang->line('feegroup'),
            array(
                'required',
                array('check_exists', array($this->feesessiongroup_model, 'valid_check_exists'))
            )
        );

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feemaster/feemasterEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $insert_array = array(
                'id' => $this->input->post('id'),
                'feetype_id' => $this->input->post('feetype_id'),
                'due_date' => $this->customlib->dateFormatToYYYYMMDD($this->input->post('due_date')),
                'amount' => $this->input->post('amount'),
                'fine_type' => $this->input->post('account_type'),
                'fine_percentage' => $this->input->post('fine_percentage') ?? 0,
                'fine_amount' => $this->input->post('fine_amount'),
                'fine_daily' => $this->input->post('fine_daily'),
            );
            $feegroup_result = $this->feegrouptype_model->add($insert_array);
            $this->calculateNewFeeChanges($insert_array, $feegroup_type);

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/feemaster/index');
        }
    }


    private function calculateNewFeeChanges($new_fee_array, $old_fee_array)
    {
        // $check = [];
        $new_fee_object = (object) $new_fee_array; ///new set of changes
        if ($new_fee_object->amount < $old_fee_array->amount) { ///changes occured
            $all_fee_paid_models = $this->feegrouptype_model->getAllPaidResults($new_fee_object->id); //get all fee paid of this fee group grr type

            if (sizeof($all_fee_paid_models) > 0) {
                $paid_date = date('Y-m-d');
                $feegroup_results = $this->feegrouptype_model->getAllFeesByGroupTypesByFeeSessionGroupID($old_fee_array->fee_session_group_id, $old_fee_array->id); //get all fee group by fee session id
                foreach ($all_fee_paid_models as $ki => $_fee_paid_model) {
                    $fee_deposits = (array) json_decode($_fee_paid_model->amount_detail);
                    $carry_forward_amount = 0;
                    $total_paid = 0;
                    $total_fine = 0;
                    $total_discount = 0;
                    $original_save_inv_array = (object)[
                        'amount' => 0,
                        'date' => $paid_date,
                        'amount_discount' => 0,
                        'amount_fine' => 0,
                        "description" => '',
                        "payment_mode" => 'cash',
                        "received_by" => 1,
                        "inv_no" => 1
                    ];
                    foreach ($fee_deposits as $i => $fee_deposits_value) {
                        $original_save_inv_array = $fee_deposits_value;
                        $fee_discount =  $fee_deposits_value->amount_discount;
                        $fee_fine = $fee_deposits_value->amount_fine;
                        $fee_paid = $fee_deposits_value->amount;
                        $total_fine += $fee_fine;
                        $total_discount += $fee_discount;
                        $total_paid += ($fee_paid - $fee_fine + $fee_discount);
                        if (isset($fee_deposits_value->date)) {
                            $paid_date = $fee_deposits_value->date;
                        }
                    }

                    $original_save_inv_array->inv_no = 1;
                    $init_carry_forward_amount = $carry_forward_amount = $total_paid > $new_fee_object->amount ? $total_paid - $new_fee_object->amount : 0;
                    if ($total_paid == 0) {
                        $original_save_inv_array->amount_discount = $new_fee_object->amount;
                        $original_save_inv_array->amount_fine = 0;
                    } elseif ($carry_forward_amount > 0) {
                        $original_save_inv_array->amount = $new_fee_object->amount + $total_fine - $total_discount;
                        $original_save_inv_array->amount_fine = $total_fine;
                        $original_save_inv_array->amount_discount = $total_discount;
                    }


                    /////Other Adjustment
                    if ($carry_forward_amount > 0 && sizeof($feegroup_results) > 0) {
                        $new_save_inv_arrays = [];
                        foreach ($feegroup_results as $feegroup_result) {
                            $student_fee_paid_model = $this->feegrouptype_model->getStudentPaidModel($_fee_paid_model->student_fees_master_id, $feegroup_result->id);
                            if (!empty($student_fee_paid_model)) {
                                $student_fee_deposits = (array) json_decode($student_fee_paid_model->amount_detail);
                                $sub_total_paid = 0;
                                $sub_total_fine = 0;
                                $total_has_deposite = 0;
                                foreach ($student_fee_deposits as $fee_deposits_value) {
                                    if (!isset($fee_deposits_value->amount_discount)) {
                                        $fee_deposits_value->amount_discount = 0;
                                    }
                                    if (!isset($fee_deposits_value->amount)) {
                                        $fee_deposits_value->amount = 0;
                                    }
                                    if (!isset($fee_deposits_value->amount_fine)) {
                                        $fee_deposits_value->amount_fine = 0;
                                    }
                                    array_push($new_save_inv_arrays, $fee_deposits_value);
                                    if ($fee_deposits_value->amount == 0) {
                                        $sub_total_paid += $fee_deposits_value->amount_discount;
                                    } else {
                                        $sub_total_paid += $fee_deposits_value->amount;
                                    }
                                    $sub_total_fine += $fee_deposits_value->amount_fine;
                                    $total_has_deposite += 1;
                                }

                                ///
                                if ($sub_total_paid >= $feegroup_result->amount) {
                                    continue;
                                } else {
                                    $remain_pending = $feegroup_result->amount - $sub_total_paid;
                                    if ($remain_pending > 0) {
                                        if ($remain_pending >= $carry_forward_amount) {
                                            array_push($new_save_inv_arrays, [
                                                'amount' => $carry_forward_amount,
                                                'date' => $paid_date,
                                                'amount_discount' => 0,
                                                'amount_fine' => 0,
                                                "description" => $fee_deposits_value->description ?? '',
                                                "payment_mode" => $fee_deposits_value->payment_mode ?? 'cash',
                                                "received_by" => $fee_deposits_value->received_by ?? 1,
                                                "inv_no" => $total_has_deposite + 1
                                            ]);
                                            $carry_forward_amount = 0;
                                            break;
                                        } else {
                                            array_push($new_save_inv_arrays, [
                                                'amount' => !next($feegroup_results) ? $carry_forward_amount : $carry_forward_amount - $remain_pending,
                                                'date' => $paid_date,
                                                'amount_discount' => 0,
                                                'amount_fine' => 0,
                                                "description" => $fee_deposits_value->description ?? '',
                                                "payment_mode" => $fee_deposits_value->payment_mode ?? 'cash',
                                                "received_by" => $fee_deposits_value->received_by ?? 1,
                                                "inv_no" => $total_has_deposite + 1
                                            ]);
                                            $carry_forward_amount = !next($feegroup_results) ? 0 : $carry_forward_amount - $remain_pending;
                                        }

                                        $payload = (array)$student_fee_paid_model;
                                        $payload['amount_detail'] = json_encode(array('1' => (array)$new_save_inv_arrays));

                                        // $check[$ki][] = $payload;
                                        $this->feegrouptype_model->storeStudentFeeDepositeModel($payload); ///store payment object
                                    } else {
                                        continue;
                                    }
                                }
                            } else {

                                if ($feegroup_result->amount > $carry_forward_amount) {
                                    $adjust_amount = $carry_forward_amount;
                                    $carry_forward_amount = 0;
                                } else {
                                    if (!next($feegroup_results)) {
                                        $adjust_amount = $carry_forward_amount;
                                        $carry_forward_amount = 0;
                                    } else {
                                        $carry_forward_amount = $adjust_amount = $carry_forward_amount - $feegroup_result->amount;
                                    }
                                }

                                $payload = [
                                    'student_fees_master_id' => $_fee_paid_model->student_fees_master_id,
                                    'fee_groups_feetype_id' => $feegroup_result->id,
                                    'is_active' => 'no',
                                    'created_at' => date('Y-m-d H:i:s'),
                                ];
                                $payload['amount_detail'] = json_encode(
                                    array('1' => [
                                        'amount' => $adjust_amount,
                                        'date' => $paid_date,
                                        'amount_discount' => 0,
                                        'amount_fine' => 0,
                                        "description" => '',
                                        "payment_mode" => 'cash',
                                        "received_by" => 1,
                                        "inv_no" => 1
                                    ])
                                );
                                // $check[$ki][] = $payload;
                                $this->feegrouptype_model->storeStudentFeeDepositeModel($payload); ///store payment object
                            }
                            // $check[$ki][] = ['carry_forward' => $carry_forward_amount];
                            if ($carry_forward_amount <= 0) {
                                break;
                            }
                        }
                    }
                    if ($carry_forward_amount > 0) {
                        $original_save_inv_array->amount = $original_save_inv_array->amount + $carry_forward_amount;
                        // if ($init_carry_forward_amount == $carry_forward_amount) {
                        //     $original_save_inv_array->amount = $original_save_inv_array->amount + $total_discount - $total_fine;
                        // }
                    }

                    $original_payload = (array) $_fee_paid_model;
                    $original_payload['amount_detail'] = json_encode(array('1' => (array)$original_save_inv_array));
                    // $check[$ki][] = $payload;
                    $this->feegrouptype_model->storeStudentFeeDepositeModel($original_payload); ///store payment object
                }
            }
        }
    }



    function assign($id)
    {
        if (!$this->rbac->hasPrivilege('fees_group_assign', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['id'] = $id;
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup($id);
        $data['feegroupList'] = $feegroup_result;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting'] = $this->sch_setting_detail;

        $genderList = $this->customlib->getGender();
        $data['genderList'] = $genderList;
        $RTEstatusList = $this->customlib->getRteStatus();
        $data['RTEstatusList'] = $RTEstatusList;

        $category = $this->category_model->get();
        $data['categorylist'] = $category;


        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $data['category_id'] = $this->input->post('category_id');
            $data['gender'] = $this->input->post('gender');
            $data['rte_status'] = $this->input->post('rte');
            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');

            $resultlist = $this->studentfeemaster_model->searchAssignFeeByClassSection($data['class_id'], $data['section_id'], $id, $data['category_id'], $data['gender'], $data['rte_status']);
            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/assign', $data);
        $this->load->view('layout/footer', $data);
    }
}