<style type="text/css">
.collect_grp_fees {
    font-size: 15px;
    font-weight: 600;
}

.fees-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.fees-list>.item {
    border-radius: 3px;
    -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
    padding: 10px 0;
    background: #fff;
}

.fees-list>.item:before,
.fees-list>.item:after {
    content: " ";
    display: table;
}

.fees-list>.item:after {
    clear: both;
}

.fees-list .product-img {
    float: left;
}

.fees-list .product-img img {
    width: 50px;
    height: 50px;
}

.fees-list .product-info {
    margin-left: 0px;
}

.fees-list .product-title {
    font-weight: 600;
    font-size: 15px;
    display: inline;
}

.fees-list .product-title span {

    font-size: 15px;
    display: inline;
    font-weight: 100 !important;
}

.fees-list .product-description {
    display: block;
    color: #999;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.fees-list-in-box>.item {
    -webkit-box-shadow: none;
    box-shadow: none;
    border-radius: 0;
    border-bottom: 1px solid #f4f4f4;
}

.fees-list-in-box>.item:last-of-type {
    border-bottom-width: 0;
}
</style>
<div class="col-lg-12">
    <div class="form-horizontal">
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
            <div class="col-sm-9">
                <div class="col-sm-6">
                    <input id="form_collection_collected_date" name="collected_date" placeholder="" type="text"
                        class="form-control date" value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"
                        readonly="readonly" autocomplete="off">
                    <span id="form_collection_collected_date_error" class="text text-danger"></span>
                </div>
                <?php if (!empty($date_field_disabled)) : ?>
                <div class="col-sm-6">
                    <span class="btn cfees admin_approval_send is_collected"
                        data-fromid="form_collection_collected_date" data-type="date"><i class='fa fa-check-circle'></i>
                        <span>Admin Approval</span></span>
                </div>
                <?php endif; ?>
            </div>

        </div>


        <div class="form-group">
            <label for="inputPassword3" class="col-sm-3 control-label">
                <?php echo $this->lang->line('payment') . " " . $this->lang->line('mode'); ?></label>
            <div class="col-sm-9">
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee" value="Cash" checked="checked">
                    <?php echo $this->lang->line('cash'); ?></label>
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee" value="Cheque">
                    <?php echo $this->lang->line('cheque'); ?></label>
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee"
                        value="Razorpay"><?php echo $this->lang->line('dd'); ?></label>
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee"
                        value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee"
                        value="Bank_Transfer_Manual"><?php echo $this->lang->line('card'); ?>
                </label>
                <span class="text-danger" id="payment_mode_error"></span>
            </div>
            <span id="form_collection_payment_mode_fee_error" class="text text-danger"></span>
        </div>
        <div class="form-group">
            <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('note') ?></label>

            <div class="col-sm-9">
                <textarea class="form-control" rows="3" name="fee_gupcollected_note" id="description"
                    placeholder=""></textarea>
                <span id="form_collection_fee_gupcollected_note_error" class="text text-danger"></span>
            </div>
        </div>

    </div>
</div>

<input type="hidden" name="student_session_id" value="<?php echo $student_session_id ?? ''; ?>">
<ul class="fees-list fees-list-in-box">
    <?php
    $row_counter = 1;
    $total_amount = 0;
    foreach ($feearray as $fee_key => $fee_value) {
        $amount_prev_paid = 0;
        $amount_to_be_pay = $fee_value->amount;
        $fee_fine = 0;
        $is_partial_pay = 0;
        if ($fee_value->is_system) {
            $amount_to_be_pay = $fee_value->student_fees_master_amount;
        }

        if (is_string(($fee_value->amount_detail)) && is_array(json_decode(($fee_value->amount_detail), true))) {

            $amount_data = json_decode($fee_value->amount_detail);

            foreach ($amount_data as $amount_data_key => $amount_data_value) {
                $amount_prev_paid = $amount_prev_paid + ($amount_data_value->amount + $amount_data_value->amount_discount - $amount_data_value->amount_fine);
            }
            $is_partial_pay = 1;
            if ($fee_value->is_system) {
                $amount_to_be_pay = $fee_value->student_fees_master_amount - $amount_prev_paid;
            } else {

                $amount_to_be_pay = $fee_value->amount - $amount_prev_paid;
            }
        }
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

        $amount_to_be_pay = $amount_to_be_pay + $fee_fine;
        $total_amount = $total_amount + $amount_to_be_pay;
        if ($amount_to_be_pay > 0) {
    ?>

    <li class="item">

        <input type="hidden" name="student_fees_master_ids[]" value="<?php echo $fee_value->id; ?>">
        <input type="hidden" name="fee_groups_feetype_ids[]" value="<?php echo $fee_value->fee_groups_feetype_id; ?>">
        <input name="row_counter[]" type="hidden" value="<?php echo $row_counter; ?>">
        <input name="student_fees_master_id_<?php echo $row_counter; ?>" type="hidden"
            value="<?php echo $fee_value->id; ?>">
        <input name="fee_groups_feetype_id_<?php echo $row_counter; ?>" type="hidden"
            value="<?php echo $fee_value->fee_groups_feetype_id; ?>">
        <input name="fee_amount_<?php echo $row_counter; ?>" type="hidden" value="<?php echo $amount_to_be_pay; ?>">
        <div class="product-info">
            <a href="#" class="product-title">
                <?php echo $fee_value->name; ?>
                <span class="pull-right">
                    <?php echo $amount_to_be_pay; ?>
                </span>
            </a>
            <span class="product-description">

                <?php echo $fee_value->code; ?>

            </span>
        </div>
        <?php if (!empty($fee_fine)) : ?>
        <div class="product-info">
            <span class="pull-right">
                ( Fine :
                <?php echo $fee_fine; ?>
                )
            </span>
        </div>
        <?php endif; ?>
    </li>

    <?php
        }

        $row_counter++;
    }
    ?>
</ul>

<div class="row collect_grp_fees">
    <?php if (empty($special_rebate)) : ?>
    <div class="col-md-8">
        <span class="pull-right">
            <?php echo $this->lang->line('total') . " " . $this->lang->line('pay'); ?>
        </span>
    </div>
    <div class="col-md-4">
        <span class="pull-right">
            <?php echo number_format((float) $total_amount, 2, '.', ''); ?>
        </span>

    </div>
    <?php else : ?>
    <div class="col-md-8">
        <span class="pull-right">Original Amount</span>
    </div>
    <div class="col-md-4">
        <span class="pull-right">
            <?php echo number_format((float) $total_amount, 2, '.', ''); ?>
        </span>
    </div>
    <div class="col-md-8">
        <span class="pull-right">Special rebate</span>
    </div>
    <div class="col-md-4">
        <span class="pull-right">
            - <?php echo number_format((float) $special_rebate, 2, '.', ''); ?>
        </span>
    </div>
    <div class="col-md-8">
        <span class="pull-right">
            <?php echo $this->lang->line('total') . " " . $this->lang->line('pay'); ?>
        </span>
    </div>
    <div class="col-md-4">
        <span class="pull-right">
            <?php echo number_format((float) ($total_amount - $special_rebate), 2, '.', ''); ?>
        </span>

    </div>
    <?php endif; ?>

</div>