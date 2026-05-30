<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gomti Nandan Public School</title>
    <!-- bootstrap css  -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href=<?php echo base_url(); ?>/backend/dist/css/main.css">
    <style>
        .card {
            background-color: #f3efef !important;
            min-height: 270px;
            /*display: flex;*/
            align-items: center;
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 1px 2px 5px 1px rgba(51, 51, 51, .2);
            padding: 20px;
        }

        .hd-form-input-group {
            min-width: 200px;
            max-width: 400px;
            width: 400px;
            margin-top: 10px;
        }

        .form-label {
            font-weight: bold;
        }

        .hd-required {
            font-size: .85rem;
            font-weight: bold;
            color: red;
        }

        .form-control {
            padding: 10px;
        }

        .vertical-center {
            margin: auto;
            position: absolute;
            top: 50%;
            -ms-transform: translateY(-50%);
            transform: translateY(-50%);
            width: 100%;
        }
    </style>
</head>

<body>
<div style="position: relative; height: 100vh; width: 100vw;">
    <section class="vertical-center">
        <div class="card" id="card1">
            <div class="text-center">
                <img src="https://pay.thesynergysoft.com/asset/gnps.webp" width="250px" alt="">
            </div>
            <div class="mt-3">
                <div class="my-5" style="margin: 2rem; max-width: 100%; text-align: center">
                    <h5 style="font-weight: 600; color: red;">ATTENTION:</h5>
                    <p style="font-weight: 600;
    color: red;
    text-align: center;">We prefer you use desktop to make payment transactions. Don't close browser or refresh any page manually until it reloads. If you make payment and didn't receive any success message or redirect to success page or see any error page take a screenshot and contact with administrator to fix the issue.
                    </p>
                </div>
                <div class="table-responsive">
                    <div class="download_label">
                        <?php echo "Student Fees". ": " . $student->firstname . " " . $student->lastname ?>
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
                        <button type="button" class="btn btn-sm btn-success collectSelected" id="load"
                                data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><i
                                class="fa fa-money"></i> Pay All</button>
                        <a href="#" class="btn btn-sm btn-info printSelected"><i class="fa fa-print"></i>
                            <?php echo $this->lang->line('print_selected'); ?> </a>
                        <table class="table table-striped table-bordered table-hover  table-fixed-header">
                            <thead>
                            <tr>
                                <th style="width: 10px"><input type="checkbox" id="select_all" /></th>
                                <th align="left"><?php echo 'Fee Group'; ?></th>
                                <th align="left"><?php echo 'Fee Code'; ?></th>
                                <th align="left" class="text text-center">
                                    <?php echo 'Due Date'; ?></th>
                                <th align="left" class="text text-left">
                                    <?php echo 'Status'; ?></th>
                                <th class="text text-right"><?php echo 'Amount'; ?>
                                    <span><?php echo "(₹)"; ?></span></th>
                                <th class="text text-left"><?php echo 'Payment ID'; ?></th>
                                <th class="text text-left"><?php echo 'Mode'; ?></th>
                                <th class="text text-left"><?php echo 'Date'; ?></th>
                                <th class="text text-right"><?php echo 'Discount'; ?>
                                    <span><?php echo "(₹)"; ?></span></th>
                                <th class="text text-right"><?php echo 'Fine'; ?>
                                    <span><?php echo "(₹)"; ?></span></th>
                                <th class="text text-right"><?php echo 'Paid'; ?>
                                    <span><?php echo "(₹)"; ?></span></th>
                                <th class="text text-right"><?php echo 'Balance'; ?>
                                    <span><?php echo "(₹)"; ?></span></th>
                                <th class="text text-right"><?php echo 'Action'; ?></th>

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
                                            name="fee_checkbox" data-fee_master_id="<?php echo $fee_value->id ?>"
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
                                                    <a href="#"
                                                       data-href="<?php echo base_url() . 'pay/student_payment/' . $fee->id . "/" . $fee_value->fee_groups_feetype_id . "/" . $student->id . "/" . $fee_value->student_session_id ?>"
                                                       class="btn btn-xs btn-primary pull-right myCollectFeeBtn  <?php echo ($feetype_balance != 0) ? 'unpaid' : '' ?>"
                                                       data-secuence='<?php echo $secuence ?>'
                                                        data-student_fees_master_id="<?php echo $fee_value->id; ?>"
                                                        data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"
                                                        data-student_session_id="<?php echo $fee_value->student_session_id; ?>"
                                                        data-student_id="<?php echo $student->id; ?>"><i class="fa fa-money"></i>
                                                        Pay</a>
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
                                                        src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" />
                                                </td>
                                                <td class="text text-left">


                                                    <a href="#" data-toggle="popover" class="detail_popover">
                                                        <?php echo $fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?></a>
                                                    <div class="fee_detail_popover" style="display: none">
                                                        <?php
                                                        if ($fee_deposits_value->description == "") {
                                                            ?>
                                                            <p class="text text-danger">
                                                                <?php echo $this->lang->line('no_description'); ?></p>
                                                            <?php
                                                        } else {
                                                            ?>
                                                            <p class="text text-info">
                                                                <?php echo $fee_deposits_value->description; ?></p>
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
                                                    <?php echo (number_format($fee_deposits_value->amount, 2, '.', '')); ?></td>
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

                                                    <?php echo $this->lang->line('discount_of') . " " . '₹' . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']) . " : " . $discount_value['payment_id']; ?>

                                                </a>
                                                <div class="fee_detail_popover" style="display: none">
                                                    <?php
                                                    if ($discount_value['student_fees_discount_description'] == "") {
                                                        ?>
                                                        <p class="text text-danger">
                                                            <?php echo $this->lang->line('no_description'); ?></p>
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
                                                echo '<p class="text text-danger">' . $this->lang->line('discount_of') . " " . '₹' . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']);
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
                                    <?php echo $this->lang->line('grand_total'); ?></td>
                                <td class="text text-right"><?php
                                    echo ('₹' . number_format($total_amount, 2, '.', ''));
                                    ?></td>
                                <td class="text text-left"></td>
                                <td class="text text-left"></td>
                                <td class="text text-left"></td>

                                <td class="text text-right"><?php
                                    echo ('₹' . number_format($total_discount_amount + $alot_fee_discount, 2, '.', ''));
                                    ?></td>
                                <td class="text text-right"><?php
                                    echo ('₹' . number_format($total_fine_amount, 2, '.', ''));
                                    ?></td>
                                <td class="text text-right"><?php
                                    echo ('₹' . number_format($total_deposite_amount, 2, '.', ''));
                                    ?></td>
                                <td class="text text-right"><?php
                                    echo ('₹' . number_format($total_balance_amount - $alot_fee_discount, 2, '.', ''));
                                    ?></td>
                                <td class="text text-right"></td>
                            </tr>
                            </tbody>
                        </table>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- script linking  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.6.2/axios.min.js"></script>
<script>
    $('#card1Btn').click(function (e) {
        e.preventDefault();
        let admission_no = $('#card1 input[name="admission_no"]').val();
        if(admission_no.trim()) {
            let formdata = new FormData();
            formdata.append('admission_no', admission_no);
            axios.post('https://thesynergysoft.com/pay/get_student_details', formdata)
                .then(response => {
                    if(response.data.message == 'success') {
                        $('#card2 input[name="student_name"]').val(response.data.data.firstname + ' ' + response.data.data.lastname)
                        $('#card2 input[name="class"]').val(response.data.data.class_name)
                        $('#card2 input[name="section"]').val(response.data.data.section_name)

                        $('#card2 input[name="student_id"]').val(response.data.data.id)
                        $('#card2 input[name="student_session_id"]').val(response.data.data.student_session_id)
                        $('#card2 input[name="class_id"]').val(response.data.data.class_id)
                        $('#card2 input[name="section_id"]').val(response.data.data.section_id)
                        $('#card2 input[name="session_id"]').val(response.data.data.session_id)

                        if(response.data.data.father_phone.trim()) {
                            let str = response.data.data.father_phone;
                            str = str.substr(str.length - 4);
                            $('#card2 input[name="mobile"]').val('******'+str)
                        } else {
                            let str = response.data.data.guardian_phone;
                            str = str.substr(str.length - 4);
                            $('#card2 input[name="mobile"]').val('******'+str)
                        }
                        $('#card2 input[name="father_name"]').val(response.data.data.father_name)
                        $('#card1').addClass('d-none')
                        $('#card2').removeClass('d-none')
                    } else {
                        alert(response.data.alert);
                    }
                })
        } else {
            alert('Admission No Required')
        }
    })

    $('#card1ReturnBtn').click(function (e) {
        e.preventDefault();
        $('#card1 input[name="admission_no"]').val('');
        $('#card2').addClass('d-none')
        $('#card1').removeClass('d-none')
    })

    $('#card2Btn').click(function (e) {
        e.preventDefault();
        if ($('#card2 input[name="parent_accept"]').is(':checked')) {
            let formdata = new FormData();
            formdata.append('student_id', $('#card2 input[name="student_id"]').val());
            axios.post('https://thesynergysoft.com/pay/generate_otp', formdata)
                .then(response => {
                    if (response.data.message == 'success') {
                        $('#card2').addClass('d-none')
                        $('#card3').removeClass('d-none')
                    } else {
                        alert('Failed Try Again')
                    }
                })
        } else {
            alert('Please Check the Checkbox')
        }
    })

    $('#card3Btn').click(function (e) {
        e.preventDefault();
        if ($('#card2 input[name="parent_accept"]').is(':checked')) {
            let formdata = new FormData();
            formdata.append('student_id', $('#card2 input[name="student_id"]').val());
            formdata.append('student_session_id', $('#card2 input[name="student_session_id"]').val());
            formdata.append('otp', $('#card3 input[name="otp"]').val());
            axios.post('https://thesynergysoft.com/pay/verify_otp', formdata)
                .then(response => {
                    if (response.data.message == 'success') {
                        // $('#card3').addClass('d-none')
                        // $('#card4').removeClass('d-none')
                    } else {
                        alert(response.data.alert)
                    }
                })
        } else {
            alert('Please Check the Checkbox')
        }
    })

    $(document).on('click', 'a.myCollectFeeBtn', function(e) {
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
</script>
</body>

</html>
<!--$2y$10$BY9rU4GK5ukOU1hODywl3OE7Emrvhq9rvk0beft..e0cwYLU5XA3a-->