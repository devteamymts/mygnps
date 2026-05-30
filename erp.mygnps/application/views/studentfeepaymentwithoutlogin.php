<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- ================= CSS ================= -->
    <link rel="shortcut icon" type="image/x-icon"
        href="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">

    <!-- Font Awesome & Icons -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/ionicons.min.css">

    <!-- Theme -->
    <?php $this->load->view('layout/theme'); ?>

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/iCheck/flat/blue.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/morris/morris.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/datepicker/datepicker3.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/daterangepicker/daterangepicker-bs3.css">
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>backend/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/sweet-alert/sweetalert2.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/custom_style.css">

    <!-- Datetime Picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/datepicker/css/bootstrap-datetimepicker.css">

    <!-- Dropify -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/dropify.min.css">

    <!-- NProgress -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/nprogress.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/datatables/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/datatables/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/datatables/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/datatables/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/datatables/css/rowReorder.dataTables.min.css">

    <!-- Bootstrap Select -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/bootstrap-select.min.css">

    <!-- Flag Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/0.8.2/css/flag-icon.min.css">

    <!-- FullCalendar -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/fullcalendar/dist/fullcalendar.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/fullcalendar/dist/fullcalendar.print.min.css"
        media="print">

    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    ---

    <!-- ================= JS ================= -->
    <!-- jQuery -->
    <script src="<?php echo base_url(); ?>backend/custom/jquery.min.js"></script>

    <!-- jQuery UI (must load before Bootstrap to avoid button conflict) -->
    <script src="<?php echo base_url(); ?>backend/dist/js/jquery-ui.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="<?php echo base_url(); ?>backend/bootstrap/js/bootstrap.min.js"></script>

    <!-- Moment.js -->
    <script src="<?php echo base_url(); ?>backend/dist/js/moment.min.js"></script>

    <!-- Date & Time Pickers -->
    <script src="<?php echo base_url(); ?>backend/datepicker/js/bootstrap-datetimepicker.js"></script>
    <script src="<?php echo base_url(); ?>backend/datepicker/date.js"></script>

    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="<?php echo base_url(); ?>backend/sweet-alert/sweetalert2.min.js"></script>

    <!-- Other Plugins -->
    <script src="<?php echo base_url(); ?>backend/dist/js/nprogress.js"></script>
    <script src="<?php echo base_url(); ?>backend/dist/datatables/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>backend/plugins/datatables/dataTables.bootstrap.min.js"></script>

    <!-- Custom Scripts (last) -->
    <script src="<?php echo base_url(); ?>backend/js/school-custom.js"></script>
    <script src="<?php echo base_url(); ?>backend/js/sstoast.js"></script>

</head>

<body>
    <?php
    $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
    ?>
    <div  class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h1>
                        <i class="fa fa-money"></i>
                        <?php echo $this->lang->line('fees_collection'); ?><small><?php echo $this->lang->line('student_fee'); ?></small>
                    </h1>
                </section>
            </div>
        </div>
        <!-- /.control-sidebar -->
        <section class="content" style="margin-right: 10px;">
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header">
                            <div class="row">
                                <div class="col-md-4">
                                    <h3 class="box-title"><?php echo $this->lang->line('student_fees'); ?></h3>
                                </div>

                            </div>

                        </div>
                        <!--./box-header-->

                        <div class="box-body" style="padding-top:0;">
                            <div class="row">
                                <?php echo $this->session->flashdata('error') ?>
                                <?php echo $this->session->flashdata('payment_success') ?>
                                <div class="col-md-12">
                                    <div class="sfborder">
                                        <div class="col-md-2">
                                            <img class="profile-user-img img-responsive img-circle"
                                                src="<?php echo base_url() . $student['image'] ?>"
                                                alt="User profile picture">
                                        </div>

                                        <div class="col-md-10">
                                            <div class="row">

                                                <table class="table table-striped mb0 font13">
                                                    <tbody>
                                                        <tr>
                                                            <th class="bozero"><?php echo $this->lang->line('name'); ?>
                                                            </th>
                                                            <td class="bozero">
                                                                <?php echo $student['firstname'] . " " . $student['lastname'] ?>
                                                            </td>

                                                            <th class="bozero">
                                                                <?php echo $this->lang->line('class_section'); ?>
                                                            </th>
                                                            <td class="bozero">
                                                                <?php echo $student['class'] . " (" . $student['section'] . ")" ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <?php if ($sch_setting->father_name) { ?>
                                                                <th><?php echo $this->lang->line('father_name'); ?></th>
                                                                <td><?php echo $student['father_name']; ?></td>
                                                            <?php }
                                                            ?>

                                                            <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                            <td><?php echo $student['admission_no']; ?></td>

                                                        </tr>
                                                        <tr>
                                                            <?php if ($sch_setting->mobile_no) { ?>
                                                                <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                                                <td><?php echo $student['mobileno']; ?></td>
                                                            <?php }
                                                            if ($sch_setting->roll_no) { ?>
                                                                <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                                <td> <?php echo $student['roll_no']; ?> </td>
                                                            <?php } ?>
                                                        </tr>
                                                        <tr>
                                                            <?php if ($sch_setting->category) { ?>
                                                                <th><?php echo $this->lang->line('category'); ?></th>
                                                                <td>
                                                                    <?php
                                                                    foreach ($categorylist as $value) {
                                                                        if ($student['category_id'] == $value['id']) {
                                                                            echo $value['category'];
                                                                        }
                                                                    }
                                                                    ?>
                                                                </td>
                                                            <?php }
                                                            if ($sch_setting->rte) { ?>
                                                                <th><?php echo $this->lang->line('rte'); ?></th>
                                                                <td><b class="text-danger"> <?php echo $student['rte']; ?>
                                                                    </b>
                                                                </td>
                                                            <?php } ?>
                                                        </tr>

                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div
                                        style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;">
                                    </div>
                                </div>
                            </div>
                            <div class="my-5" style="margin: 2rem; max-width: 100%; text-align: center">
                                <h5 style="font-weight: 600; color: red;">ATTENTION:</h5>
                                <p style="font-weight: 600;
        color: red;
        text-align: center;">We prefer you use desktop to make payment transactions. Don't close browser or refresh any
                                    page manually until it reloads. If you make  ment and didn't receive any success
                                    message or redirect to success page or see any error page take a screenshot and
                                    contact with administrator to fix the issue.
                                </p>
                            </div>
                            <div class="table-responsive">
                                <div class="download_label">
                                    <?php echo $this->lang->line('student_fees') . ": " . $student['firstname'] . " " . $student['lastname'] ?>
                                </div>
                                <?php
                                if (empty($student_due_fee)) {
                                    ?>
                                    <div class="alert alert-danger">
                                        No fees Found.
                                    </div>
                                    <?php
                                } else {
                                    ?>
                              
                                
                                            <a href="#" class="btn btn-sm btn-info printSelected"><i class="fa fa-print"></i>
                                        <?php echo $this->lang->line('print_selected'); ?> </a>
                                    <table class="table table-striped table-bordered table-hover  table-fixed-header">
                                        <thead>
                                            <tr>
                                                <th style="width: 10px"><input type="checkbox" id="select_all" /></th>
                                                <th align="left"><?php echo $this->lang->line('fees_group'); ?></th>
                                                <th align="left"><?php echo $this->lang->line('fees_code'); ?></th>
                                                <th align="left" class="text text-center">
                                                    <?php echo $this->lang->line('due_date'); ?>
                                                </th>
                                                <th align="left" class="text text-left">
                                                    <?php echo $this->lang->line('status'); ?>
                                                </th>
                                                <th class="text text-right"><?php echo $this->lang->line('amount') ?>
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>
                                                <th class="text text-left"><?php echo $this->lang->line('payment_id'); ?>
                                                </th>
                                                <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th>
                                                <th class="text text-left"><?php echo $this->lang->line('date'); ?></th>
                                                <th class="text text-right"><?php echo $this->lang->line('discount'); ?>
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>
                                                <th class="text text-right"><?php echo $this->lang->line('fine'); ?>
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>
                                                <th class="text text-right"><?php echo $this->lang->line('paid'); ?>
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>
                                                <th class="text text-right"><?php echo $this->lang->line('balance'); ?>
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>
                                                <th class="text text-right"><?php echo $this->lang->line('action'); ?></th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total_amount = "0";
                                            $total_deposite_amount = "0";
                                            $total_fine_amount = "0";
                                            $total_discount_amount = "0";
                                            $total_balance_amount = "0";
                                            $cnt = 0;
                                            foreach ($student_due_fee as $key => $fee) {
                                                foreach ($fee->fees as $fee_key => $fee_value) {

                                                    $fee_paid = 0;
                                                    $fee_discount = 0;
                                                    $fee_fine = 0;
                                                    $alot_fee_discount = 0;
                                                    $is_partial_pay = 0;
                                                    $secuence = $fee_value->code == 'Previous Session Balance' ? 1 : $fee_value->code;

                                                    if (!empty($fee_value->amount_detail)) {
                                                        $fee_deposits = json_decode(($fee_value->amount_detail));

                                                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                            $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                            $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                            $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                        }
                                                        $is_partial_pay = 1;
                                                    }

                                                    if (($fee_value->amount - ($fee_paid + $fee_discount) + $fee_fine) != 0 && empty($fee_value->amount_detail)) {
                                                        $ci = &get_instance();
                                                        $ci->load->model('Studentfeemaster_model');
                                                        $__data = [];
                                                        $__data['fee_groups_feetype_id'] = $fee_value->fee_groups_feetype_id;
                                                        $__data['student_fees_master_id'] = $fee_value->id;
                                                        $__result = $this->studentfeemaster_model->studentDeposit($__data);
                                                        if (!empty($__result)) {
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
                                                            if ($is_partial_pay == 1) {
                                                                $fee_fine = 0;
                                                            } else {
                                                                $fee_fine = $fee_fine + $fee_fine_amount;
                                                            }
                                                        }
                                                    }

                                                    $total_amount = $total_amount + $fee_value->amount;
                                                    $total_discount_amount = $total_discount_amount + $fee_discount;
                                                    $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                                    $total_fine_amount = $total_fine_amount + $fee_fine;
                                                    $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount) + $fee_fine;
                                                    $total_balance_amount = $total_balance_amount + $feetype_balance;
                                                    ?>
                                                    <?php
                                                    if ($feetype_balance > 0 && strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))) {
                                                        ?>
                                                        <tr class="danger font12">
                                                            <?php
                                                    } else {
                                                        ?>
                                                        <tr class="dark-gray">
                                                            <?php
                                                    }
                                                    ?>
                                                        <td>
                                                            <input
                                                                class="checkbox <?php echo ($feetype_balance != 0) ? 'unpaid' : '' ?>"
                                                                data-secuence='<?php echo $secuence ?>' type="checkbox"
                                                                name="fee_checkbox"
                                                                data-fee_master_id="<?php echo $fee_value->id ?>"
                                                                data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>"
                                                                data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>">
                                                        </td>
                                                        <td align="left"><?php
                                                        echo $fee_value->name . " (" . $fee_value->type . ")";
                                                        ?></td>
                                                        <td align="left"><?php echo $fee_value->code; ?></td>
                                                        <td align="left" class="text text-center">

                                                            <?php
                                                            if ($fee_value->due_date == "0000-00-00") {
                                                            } else {

                                                                echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_value->due_date));
                                                            }
                                                            ?>
                                                        </td>
                                                        <td align="left" class="text text-left">
                                                            <?php
                                                            if ($feetype_balance == 0 || $feetype_balance < 0) {
                                                                ?><span
                                                                    class="label label-success"><?php echo $this->lang->line('paid'); ?></span><?php
                                                            } else if (!empty($fee_value->amount_detail)) {
                                                                ?><span
                                                                        class="label label-warning"><?php echo $this->lang->line('partial'); ?></span><?php
                                                            } else {
                                                                ?><span
                                                                        class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span><?php
                                                            }
                                                            ?>

                                                        </td>
                                                        <td class="text text-right"><?php echo $fee_value->amount; ?></td>

                                                        <td class="text text-left"></td>
                                                        <td class="text text-left"></td>
                                                        <td class="text text-left"></td>
                                                        <td class="text text-right"><?php
                                                        echo (number_format($fee_discount, 2, '.', ''));
                                                        ?></td>
                                                        <td class="text text-right"><?php
                                                        echo (number_format($fee_fine, 2, '.', ''));
                                                        ?></td>
                                                        <td class="text text-right"><?php
                                                        echo (number_format($fee_paid, 2, '.', ''));
                                                        ?></td>
                                                        <td class="text text-right">
                                                            <?php
                                                            $display_none = "ss-none";
                                                            if ($feetype_balance > 0) {
                                                                $display_none = "";
                                                                echo (number_format($feetype_balance, 2, '.', ''));
                                                            }
                                                            ?>

                                                        </td>

                                                        <td>
                                                            <div class="btn-group pull-right">
                                                                <?php
                                                                if ($payment_method) {

                                                                    if ($feetype_balance > 0) {
                                                                        ?>
                                                                        <a 
                                                                        href="#"
                                                                        data-href="<?php echo base_url().'welcome/payfeesByParent/' . $fee->id . '/' . $fee_value->fee_groups_feetype_id . '/' . $student['id'] ?>"
                                                                            class="btn btn-xs btn-primary pull-right myCollectFeeBtn <?php echo ($feetype_balance != 0) ? 'unpaid' : ''; ?>"
                                                                            data-secuence="<?php echo $secuence; ?>" title="Pay Fees">
                                                                            <i class="fa fa-money"></i> Pay
                                                                        </a>

                                                                        <?php
                                                                    }
                                                                }
                                                                ?>


                                                            </div>
                                                        </td>


                                                    </tr>

                                                    <?php
                                                    if (!empty($fee_value->amount_detail)) {

                                                        $fee_deposits = json_decode(($fee_value->amount_detail));

                                                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                            ?>
                                                            <tr class="white-td">
                                                                <td align="left"></td>
                                                                <td align="left"></td>
                                                                <td align="left"></td>
                                                                <td align="left"></td>
                                                                <td align="left"></td>
                                                                <td class="text-right"><img
                                                                        src="<?php echo base_url(); ?>backend/images/table-arrow.png"
                                                                        alt="" />
                                                                </td>
                                                                <td class="text text-left">


                                                                    <a href="#" data-toggle="popover" class="detail_popover">
                                                                        <?php echo $fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?></a>
                                                                    <div class="fee_detail_popover" style="display: none">
                                                                        <?php
                                                                        if ($fee_deposits_value->description == "") {
                                                                            ?>
                                                                            <p class="text text-danger">
                                                                                <?php echo $this->lang->line('no_description'); ?>
                                                                            </p>
                                                                            <?php
                                                                        } else {
                                                                            ?>
                                                                            <p class="text text-info">
                                                                                <?php echo $fee_deposits_value->description; ?>
                                                                            </p>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                    </div>


                                                                </td>
                                                                <td class="text text-left">
                                                                    <?php echo $this->lang->line(strtolower($fee_deposits_value->payment_mode)); ?>
                                                                </td>
                                                                <td class="text text-left">

                                                                    <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>
                                                                </td>
                                                                <td class="text text-right">
                                                                    <?php echo (number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?>
                                                                </td>
                                                                <td class="text text-right">
                                                                    <?php echo (number_format($fee_deposits_value->amount_fine, 2, '.', '')); ?>
                                                                </td>
                                                                <td class="text text-right">
                                                                    <?php echo (number_format($fee_deposits_value->amount, 2, '.', '')); ?>
                                                                </td>
                                                                <td></td>


                                                                <td class="text text-right">

                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                    }
                                                    $cnt++;
                                                    ?>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <?php
                                            if (!empty($student_discount_fee)) {

                                                foreach ($student_discount_fee as $discount_key => $discount_value) {
                                                    ?>
                                                    <tr class="dark-light">
                                                        <td align="left"> <?php echo $this->lang->line('discount'); ?> </td>
                                                        <td align="left">
                                                            <?php echo $discount_value['code']; ?>
                                                        </td>
                                                        <td align="left"></td>
                                                        <td align="left" class="text text-left">
                                                            <?php
                                                            if ($discount_value['status'] == "applied") {
                                                                ?>
                                                                <a href="#" data-toggle="popover" class="detail_popover">

                                                                    <?php echo $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']) . " : " . $discount_value['payment_id']; ?>

                                                                </a>
                                                                <div class="fee_detail_popover" style="display: none">
                                                                    <?php
                                                                    if ($discount_value['student_fees_discount_description'] == "") {
                                                                        ?>
                                                                        <p class="text text-danger">
                                                                            <?php echo $this->lang->line('no_description'); ?>
                                                                        </p>
                                                                        <?php
                                                                    } else {
                                                                        ?>
                                                                        <p class="text text-danger">
                                                                            <?php echo $discount_value['student_fees_discount_description'] ?>
                                                                        </p>
                                                                        <?php
                                                                    }
                                                                    ?>

                                                                </div>
                                                                <?php
                                                            } else {
                                                                echo '<p class="text text-danger">' . $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']);
                                                            }
                                                            ?>

                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="text text-left"></td>
                                                        <td class="text text-left"></td>
                                                        <td class="text text-left"></td>
                                                        <td class="text text-right">
                                                            <?php
                                                            $alot_fee_discount = $alot_fee_discount;
                                                            ?>
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <tr class="box box-solid total-bg">
                                                <td align="left"></td>
                                                <td align="left"></td>
                                                <td align="left"></td>
                                                <td align="left"></td>
                                                <td align="left" class="text text-left">
                                                    <?php echo $this->lang->line('grand_total'); ?>
                                                </td>
                                                <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_amount, 2, '.', ''));
                                                ?></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>

                                                <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_discount_amount + $alot_fee_discount, 2, '.', ''));
                                                ?></td>
                                                <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_fine_amount, 2, '.', ''));
                                                ?></td>
                                                <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', ''));
                                                ?></td>
                                                <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_balance_amount - $alot_fee_discount, 2, '.', ''));
                                                ?></td>
                                                <td class="text text-right"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                <?php } ?>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>


                </div>
                <!--/.col (left) -->

            </div>

        </section>

    </div>
    <!-- <div id="listCollectionModal" class="modal fade">
        <div class="modal-dialog">
            <form action="<?php echo site_url('students/payment/payFeeGroup'); ?>" method="POST" id="collect_fee_group">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">
                            <?php echo $this->lang->line('collect') . " " . $this->lang->line('fees'); ?>
                        </h4>
                    </div>
                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>" />
                    <div class="modal-body">

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary payment_collect"
                            data-loading-text="<i class='fa fa-spinner fa-spin '></i> Processing"><i
                                class="fa fa-money"></i> <?php echo $this->lang->line('pay'); ?></button>
                    </div>
                </div>
            </form>
        </div>
    </div> -->

</body>

</html>

<script>
    $(document).ready(function () {
        $("#select_all").change(function () { //"select all" change 
            $('input:checkbox').not(this).prop('checked', this.checked);
            // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
        });

        // $(document).on('click', '.collectSelected', function () {
        //     var $this = $(this);
        //     var array_to_collect_fees = [];
        //     if ($("input[name='fee_checkbox'].unpaid:checked").length === 0) {
        //         infoMsg('Please select at least one unpaid fee.');
        //         return false;
        //     }
        //     var previousinstallment = 0;
        //     $.each($("input[name='fee_checkbox'].unpaid:checked"), function () {
        //         var currentSequesnce = $(this).data('secuence');
        //         if ($("input[name='fee_checkbox'].unpaid[data-secuence='" + (currentSequesnce - 1) +
        //             "']").length > 0 && $("input[name='fee_checkbox'].unpaid[data-secuence='" +
        //                 (currentSequesnce - 1) + "']").prop('checked') == false) {
        //             //                    previousinstallment++;
        //             for (var i = currentSequesnce - 1; i >= 0; i--) {
        //                 $("input[name='fee_checkbox'].unpaid[data-secuence='" + i + "']").prop(
        //                     'checked', true);
        //             }

        //         }
        //     });
        //     $.each($("input[name='fee_checkbox'].unpaid:checked"), function () {
        //         var fee_session_group_id = $(this).data('fee_session_group_id');
        //         var fee_master_id = $(this).data('fee_master_id');
        //         var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
        //         item = {};
        //         item["fee_session_group_id"] = fee_session_group_id;
        //         item["fee_master_id"] = fee_master_id;
        //         item["fee_groups_feetype_id"] = fee_groups_feetype_id;
        //         array_to_collect_fees.push(item);
        //     });

        //     if (previousinstallment > 0) {
        //         infoMsg(
        //             'You need to select previous unpaid amount before pay next installment or curent installment  also.');
        //         return false;
        //     }

        //     $.ajax({
        //         type: 'POST',
        //         url: '<?php echo base_url() ?>' + "user/user/getcollectfee",
        //         data: {
        //             'data': JSON.stringify(array_to_collect_fees)
        //         },
        //         dataType: "JSON",
        //         beforeSend: function () {
        //             $this.button('loading');
        //         },
        //         success: function (data) {

        //             $("#listCollectionModal .modal-body").html(data.view);
        //             $("#listCollectionModal").modal('show');
        //             $this.button('reset');
        //         },
        //         error: function (xhr) { // if error occured
        //             alert("Error occured.please try again");

        //         },
        //         complete: function () {
        //             $this.button('reset');
        //         }
        //     });

        // });

        // $(document).on('submit', '#collect_fee_group', function (e) {
        //     e.preventDefault();
        //     var form = $(this);
        //     var url = form.attr('action');
        //     var smt_btn = $(this).find("button[type=submit]");
        //     $.ajax({
        //         type: "POST",
        //         url: url,
        //         dataType: 'JSON',
        //         data: form.serialize(), // serializes the form's elements.
        //         beforeSend: function () {
        //             smt_btn.button('loading');
        //         },
        //         success: function (response) {
        //             if (response.status == 400) {
        //                 errorMsg(response.msg);
        //             } else {
        //                 successMsg(response.msg);
        //             }
        //             if (response.url != '') {
        //                 window.location.href = response.url;
        //             }
        //         },
        //         error: function (xhr) { // if error occured
        //             alert("Error occured.please try again");

        //         },
        //         complete: function () {
        //             smt_btn.button('reset');
        //         }
        //     });

        //     // avoid to execute the actual submit of the form.
        // });

        $(document).on('click', 'a.myCollectFeeBtn', function (e) {
            e.preventDefault();
            var hasPreviousPayment = 0;
            var currentSequesnce = $(this).data('secuence');
            for (var i = currentSequesnce - 1; i >= 0; i--) {
                if ($("a.unpaid[data-secuence='" + i + "']").length > 0) {
                    hasPreviousPayment++;
                }
            }
            if (hasPreviousPayment > 0) {
                infoMsg(
                    'You need to select previous unpaid amount before pay next installment or curent installment  also.');
                return false;
            }


            window.location.href = $(this).data('href');

        });


        $(document).on('click', '.printSelected', function () {
            var array_to_print = [];
            $.each($("input[name='fee_checkbox']:checked"), function () {
                var fee_session_group_id = $(this).data('fee_session_group_id');
                var fee_master_id = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
                item = {};
                item["fee_session_group_id"] = fee_session_group_id;
                item["fee_master_id"] = fee_master_id;
                item["fee_groups_feetype_id"] = fee_groups_feetype_id;

                array_to_print.push(item);
            });
            if (array_to_print.length === 0) {
                alert("<?php echo $this->lang->line('no_record_selected'); ?>");
            } else {
                $.ajax({
                    url: '<?php echo site_url("welcome/printFeesByGroupArray") ?>',
                    type: 'post',
                    data: {
                        'data': JSON.stringify(array_to_print)
                    },
                    success: function (response) {
                        Popup(response);
                    }
                });
            }
        });
    });
</script>

<script>
    var base_url = '<?php echo base_url() ?>';

    function Popup(data, winload = false) {
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({
            "position": "absolute",
            "top": "-1000000px"
        });
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0]
            .contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html>');
        frameDoc.document.write('<head>');
        frameDoc.document.write('<title></title>');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/bootstrap/css/bootstrap.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/font-awesome.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/ionicons.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/AdminLTE.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/skins/_all-skins.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/iCheck/flat/blue.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/morris/morris.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url +
            'backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url +
            'backend/plugins/datepicker/datepicker3.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url +
            'backend/plugins/daterangepicker/daterangepicker-bs3.css">');
        frameDoc.document.write('</head>');
        frameDoc.document.write('<body>');
        frameDoc.document.write(data);
        frameDoc.document.write('</body>');
        frameDoc.document.write('</html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
            if (winload) {
                window.location.reload(true);
            }
        }, 500);


        return true;
    }
</script>