<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-gears"></i> Approvals
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- left column -->
                <form id="form1" action="<?php echo site_url('admin/feereminder/setting') ?>" id="feereminder"
                    name="feereminder" method="post" accept-charset="utf-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"> Approvals</h3>
                        </div>
                        <div class="box-body">
                            <?php if ($this->session->flashdata('msg')) { ?>
                                <?php echo $this->session->flashdata('msg') ?>
                            <?php } ?>

                            <!-- /.box-header -->

                            <!-- Button HTML (to Trigger Modal) -->

                            <?php if (!empty($adminapprovals) && empty($sender_id)): ?>
                                <div class="row" style="padding-bottom: 10px;">
                                    <button class="btn btn-sm btn-danger pull-right sendApproval" data-status="3"><i
                                            class="fa fa-times-circle"></i> Make Rejected</button>
                                    <button class="btn btn-sm btn-primary pull-right sendApproval" data-status="1"><i
                                            class="fa fa-check-circle"></i> Make Approved</button>
                                </div>
                            <?php endif; ?>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <?php if (empty($sender_id)): ?>
                                            <th style="width: 10px"><input type="checkbox" id="select_all" /></th>
                                        <?php endif; ?>
                                        <th>Student Name</th>
                                        <th>Type</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Request At</th>
                                        <th>Fees Due</th>
                                        <th>TC Generated Date</th>
                                        <th>TC Number</th>
                                        <th>Generate TC</th>
                                        <th>TC Print</th>
                                        <th>Admission Number</th>
                                        <th>Amount</th>
                                        <th>Class</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (empty($adminapprovals)) {



                                        ?>

                                        <?php
                                    } else {
                                        $count = 1;
                                        $i = 0;
                                        foreach ($adminapprovals as $row) {
                                            if (!empty($row->student_due_fees)) {

                                                $total_amount = 0;
                                                $total_deposite_amount = 0;
                                                $total_fine_amount = 0;
                                                $total_discount_amount = 0;
                                                $total_balance_amount = 0;
                                                $alot_fee_discount = 0;
                                                $cnt = 0;

                                                foreach ($row->student_due_fees as $fee_group) {
                                                    if (!empty($fee_group->fees)) {
                                                        foreach ($fee_group->fees as $fee_value) {
                                                            $fee_paid = 0;
                                                            $fee_discount = 0;
                                                            $fee_fine = 0;
                                                            $is_partial_pay = 0;

                                                            if (!empty($fee_value->amount_detail)) {
                                                                $fee_deposits = json_decode($fee_value->amount_detail);
                                                                foreach ($fee_deposits as $deposit) {
                                                                    $fee_discount += $deposit->amount_discount;
                                                                    $fee_fine += $deposit->amount_fine;
                                                                    $fee_paid += $deposit->amount;
                                                                }
                                                                $is_partial_pay = 1;
                                                            }

                                                            // Calculate fine if not fully paid
                                                            if (($fee_value->amount - ($fee_paid + $fee_discount) + $fee_fine) != 0 && empty($fee_value->amount_detail)) {
                                                                $ci = &get_instance();
                                                                $ci->load->model('Studentfeemaster_model');
                                                                $__data = [
                                                                    'fee_groups_feetype_id' => $fee_value->fee_groups_feetype_id,
                                                                    'student_fees_master_id' => $fee_value->id,
                                                                ];
                                                                $__result = $ci->studentfeemaster_model->studentDeposit($__data);

                                                                if (!empty($__result)) {
                                                                    $fee_fine_amount = 0;
                                                                    $due_date = !empty($__result->due_date) && $__result->due_date != '0000-00-00'
                                                                        ? $__result->due_date
                                                                        : (!empty($__result->created_at) ? date('Y-m-d', strtotime($__result->created_at)) : '');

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
                                                                        $fee_fine += $fee_fine_amount;
                                                                    }
                                                                }
                                                            }

                                                            $total_amount += $fee_value->amount;
                                                            $total_discount_amount += $fee_discount;
                                                            $total_deposite_amount += $fee_paid;
                                                            $total_fine_amount += $fee_fine;
                                                            $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount) + $fee_fine;
                                                            $total_balance_amount += $feetype_balance;
                                                        }
                                                    }
                                                }
                                            // print_r($row);die;
                                            ?>
                                            <tr>
                                                <?php if (empty($sender_id)): ?>
                                                    <td>
                                                    <input type="checkbox" name="approval_checkbox[]" value="<?php echo $row->id; ?>"
                                                                <?php echo ($total_balance_amount > 0) ? 'disabled' : ''; ?>>
                                                    </td>
                                                <?php endif; ?>
                                                <td>
                                                    <?php if (!empty($row->student_id)):
                                                        $student = $this->student_model->getNormalStudentDetail($row->student_id);
                                                        ?>
                                                        <a
                                                            href="<?php echo !empty($row->return_url) ? $row->return_url : base_url('student/view/' . $row->student_id) ?>">
                                                            <?php echo join(' ', [$student->firstname, $student->lastname]); ?>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="<?php echo $row->return_url ?>">
                                                            <?php echo Ucfirst($row->type) ?>
                                                        </a>
                                                    <?php endif; ?>
                                                </td>


                                                <td><?php echo ucfirst($row->type) ?></td>
                                                <td><?php echo ucfirst($row->content) ?></td>
                                                <td><span
                                                        class="label <?php echo $row->status === '0' ? 'label-info' : 'label-success' ?>"><?php echo $row->status === '0' ? 'Pending' : 'Approved' ?></span>
                                                </td>
                                                <td><?php echo !empty($row->created_at) ? date('jS F Y h:i A', strtotime($row->created_at)) : 'N/A' ?>
                                                </td>

                                                </td>

                                                <td>

                                                        <?php
                                                        echo number_format($total_balance_amount, 2);
                                                        if ($total_balance_amount > 0) {
                                                           
                                                            ?>
                                                            <br>

                                                            <a href="<?php echo base_url('studentfee/addfee/' . $row->student_session_id); ?>"
                                                                class="btn btn-sm " style="margin-top:5px;color:red" target="_blank">
                                                                Fees Page
                                                            </a>
                                                            <?php
                                                        }

                                                        } else {
                                                        echo number_format('0', 2);
                                                        } ?>
                                                        </td>  
                                                <td><?php if ($row->dis_reason == 1) {
                                                    // Case: TC generated
                                                    echo $row->apply_for_tc;
                                                } elseif ($row->dis_reason == 2) {

                                                    echo $row->disable_at;
                                                } else {
                                                    echo '';
                                                } ?></td>
                                                <td> <?php if ($row->dis_reason == 1) {
                                                    // Case: TC generated
                                                    echo $row->tc_no;
                                                } else {

                                                    echo '';
                                                } ?></td>

                                                <td>
                                                    <?php
                                                    if ($row->dis_reason == 1) {
                                                        // Case: TC generated
                                                        echo '<span class="label label-success">TC Generated</span>';
                                                    } elseif ($row->dis_reason == 2) {
                                                        // Case: disabled
                                                        echo '<span class="label label-warning">Disable student</span>';
                                                    } elseif ($total_balance_amount == 0) {
                                                        // Case: No dues, allow TC generation
                                                        echo '<button type="button" onclick="openGenerateTcModal(' . $row->student_id . ')" class="btn btn-sm btn-primary">Generate TC</button>';
                                                    } else {
                                                        // Case: Fees still due, disable button
                                                        echo '<button type="button" class="btn btn-sm btn-danger" disabled>Generate TC</button>';
                                                    }
                                                    ?>
                                                </td>

                                                <input type="text" hidden name="student_id" id="student_id"
                                                    value="<?php echo $row->student_id; ?>">
                                                <td> <?php if ($row->dis_reason == 1 && $row->status != '0') { ?>
                                                        <button class="btn btn-info btn-sm printSelected pull-right" type="button"
                                                            name="generate" title="Generate certificate"
                                                            data-student_id="<?php echo $row->student_id; ?>"
                                                            data-class_id="<?php echo $row->class_id; ?>" data-certificate_id="1">
                                                            Print
                                                        </button>
                                                    <?php } ?>
                                                </td>

                                                <td><?php echo $row->admission_no; ?></td>
                                                <td><?php echo $row->class_name; ?></td>



                                            </tr>
                                            <?php
                                            $i++;
                                            $count++;
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                           
                        </div>
                    </div>
                </form>
            </div>

        </div>
</div>
<!-- Generate TC Modal -->
<div class="modal fade" id="disable_modal" tabindex="-1" role="dialog" aria-labelledby="disableModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="disableModalLabel">Generate Transfer Certificate</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form role="form" id="disable_form" method="post" enctype="multipart/form-data" action="">

                    <!-- Hidden student id -->
                    <input type="hidden" name="student_id" id="disstudent_id">

                    <div class="form-group">
                        <label>Reason <span class="text-danger">*</span></label>
                        <select name="reason" class="form-control" required>
                            <option value="">Select</option>
                            <!-- Filled dynamically via AJAX -->
                        </select>
                    </div>
                    <div class="">
                        <div class="form-group">
                            <label for="pwd">Date of issue of certificate</label>
                            <input name="disable_date" class="form-control date"
                                value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>" type="text" />

                        </div>
                    </div>
                    <div class="applicable_for_tc hide">
                        <div class="form-group ">
                            <label for="apply_for_tc">Date of application for
                                certificate *</label>
                            <input name="apply_for_tc" class="form-control date"
                                value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>" type="text" />

                        </div>
                    </div>
                    <div class="applicable_for_tc hide">
                        <div class="form-group  ">
                            <label for="leaving_reason">Reason for leaving the
                                school *</label>
                            <select class="form-control" name="leaving_reason_type">
                                <option value="Transfer">Transfer</option>
                                <option value="Personal">Personal</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 leaving_reason_note hide">
                        <div class="form-group">
                            <label for="leaving_reason">Other Reason *</label>
                            <textarea type="hidden" name="dis_note" class="form-control">Transfer</textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 applicable_for_tc hide">
                        <div class="form-group ">
                            <label for="last_exam_taken">
                                School/Board Annual Examination Last Taken with Result *
                            </label>
                            <div class="row">
                                <div class="col-sm-7">
                                    <select name="last_exam_taken_class" class="form-control" required>
                                        <!-- Filled dynamically -->
                                    </select>
                                </div>
                                <div class="col-sm-5">
                                    <select name="last_exam_taken_class_status" class="form-control">
                                        <option value="Pass">Pass</option>
                                        <option value="Fail">Fail</option>
                                        <option value="NA">NA</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 applicable_for_tc hide">
                        <div class="form-group">
                            <label for="paid_school_due">Month upto which pupil has paid
                                school dues *</label>
                            <input name="paid_school_due" class="form-control" maxlength="250" />
                        </div>
                    </div>
                    <div class="applicable_for_tc hide">
                        <div class="form-group">
                            <label>Class in which the pupil last studied *</label>
                            <select name="last_studied_class" class="form-control" required>
                                <!-- Filled dynamically -->
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6 applicable_for_tc hide">
                            <label>Total No. of working days *</span></label>
                            <input type="text" name="total_working_days" class="form-control">
                        </div>
                        <div class="form-group col-md-6 applicable_for_tc hide">
                            <label>Total No. of working days Present *</span></label>
                            <input type="text" name="total_present_days" class="form-control">
                        </div>
                    </div>

                    <div class="form-group applicable_for_tc hide">
                        <label>Previous Class *</label>
                        <select name="previous_class" class="form-control" required>
                            <!-- Filled dynamically -->
                        </select>
                    </div>
                    <div class="col-sm-7 col-md-12 applicable_for_tc hide">
                        <div class="form-group">
                            <label for="is_student_pass">Weather qualified for promotion
                                to higher class *</label>
                            <select name="is_student_pass" class="form-control">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                                <option value="NA">NA</option>
                            </select>
                        </div>
                    </div>



                    <div class="col-sm-12 applicable_for_tc hide">
                        <div class="form-group ">
                            <label for="games_play">Games played or extra
                                curricular activities in which the pupil usually took part *</label>
                            <div id="games-container" name="games_play[]"></div>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="leaving_reason">Remarks </label>
                            <select class="form-control" name="remark_type">
                                <option value="Tc has been issued on the request of the parent">Tc has been
                                    issued on the request of the parent</option>
                                <option value="12th Passed">12th Passed</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer  d-flex justify-content-end">
                        <!-- Buttons dynamically added via JS -->
                    </div>


                </form>




            </div>


        </div>
    </div>
</div>

<!--./wrapper-->

</section><!-- /.content -->
</div>

<script type="text/javascript">
 $(document).ready(function() {
    $(document).on('click', '.sendApproval', function(e) {
        e.preventDefault();
        var $this = $(e.target);
        if ($('input[name="approval_checkbox[]"]:checked').length === 0) {
            infoMsg('Please select at least one approval.');
            return false;
        }
        var approvals = [];
        $('input[name="approval_checkbox[]"]:checked').each(function(index, ele) {
            approvals.push($(ele).val());
        });
        // alert(approvals);
        $.ajax({
            type: "POST",
            url: '<?php echo site_url("admin/approval") ?>',
            data: {
                approvals: approvals,
                status: $this.data('status')
            },
            beforeSend: function() {
                $this.attr('disabled', true);
            },
            success: function(data) {
                var data = (JSON.parse(data));
                if (data.status == "fail") {
                    errorMsg(data.msg);
                } else {
                    successMsg(data.msg);
                    location.reload(true);

                }
                $this.attr('disabled', false);
            },
            error: function(xhr) { // if error occured
                $this.attr('disabled', false);
            },
            complete: function() {
                $this.attr('disabled', false);
            },
        });
    });

    $("#select_all").change(function() { //"select all" change 
        $('input[name="approval_checkbox[]"]').not(this).prop('checked', this.checked);
        // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
    });
});


    $(document).ready(function (e) {

        $(document).on('change', '#disable_modal [name="reason"]', function () {
            $('.applicable_for_tc').addClass('hide');
            if ($(this).val() == '1') {
                $('.applicable_for_tc').removeClass('hide');
            }
        });
        $(document).on('change', '#disable_modal [name="leaving_reason_type"]', function () {
            $('.leaving_reason_note').addClass('hide');
            if ($(this).val() == 'other') {
                $('.leaving_reason_note').removeClass('hide');
            }
            $('[name="dis_note"]').val($(this).val());
        });
        $(document).on('change', '#disable_modal [name="remark_type"]', function () {
            $('.remark_type_note').addClass('hide');
            if ($(this).val() == 'other') {
                $('.remark_type_note').removeClass('hide');
            }
            $('.remark_type_note_textarea').val($(this).val());
        });
        $(document).on('change', '[name="last_studied_class"]', function () {
            var workingday = $('[name="last_studied_class"] :selected').attr('data-working');
            var presentday = $('[name="last_studied_class"] :selected').attr('data-present');
            $('[name="total_working_days"]').val(workingday);
            $('[name="total_present_days"]').val(presentday);
        });

        $("#timelineform").on('submit', (function (e) {
            var student_id = $("#student_id").val();

            e.preventDefault();
            $.ajax({
                url: "<?php echo site_url("admin/timeline/add") ?>",
                type: "POST",
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                success: function (data) {

                    if (data.status == "fail") {

                        var message = "";
                        $.each(data.error, function (index, value) {

                            message += value;
                        });
                        errorMsg(message);
                    } else {

                        successMsg(data.message);

                        $.ajax({
                            url: '<?php echo base_url(); ?>admin/timeline/student_timeline/' +
                                student_id,
                            success: function (res) {
                                $('#timeline_list').html(res);

                                $('#myTimelineModal').modal('toggle');
                            },
                            error: function () {
                                alert("Fail")
                            }
                        });
                        window.location.reload(true);
                    }

                },
                error: function (e) {
                    alert("Fail");
                    console.log(e);
                }
            });


        }));
    });









    function openGenerateTcModal(studentId) {
        $.ajax({
            url: "<?php echo base_url('admin/Approval/generate_tc/'); ?>" + studentId,
            type: "GET",
            dataType: "json",
            success: function (res) {
                if (res.status === "success") {
                    // Fill modal fields
                    $("#disstudent_id").val(res.student.id);

                    // Reasons
                    let reasonSelect = $("select[name='reason']");
                    reasonSelect.empty().append('<option value="">Select</option>');
                    $.each(res.reason, function (i, reason) {

                        reasonSelect.append(
                            '<option value="' + reason.id + '" >' + reason.reason + '</option>'
                        );
                    });


                    // Last studied class
                    let laststudiedclassSelect = $("select[name='last_studied_class']");
                    laststudiedclassSelect.empty();
                    $.each(res.last_two_sessions, function (i, session) {
                        laststudiedclassSelect.append(
                            '<option value="' + session.class + '" data-present="' + session.total_present_days + '" data-working="' + session.total_working_days + '">' + session.class + '</option>'
                        );
                    });
                    let lastClassSelect = $("select[name='previous_class']");
                    lastClassSelect.empty();
                    $.each(res.last_two_sessions, function (i, session) {
                        lastClassSelect.append(
                            '<option value="' + session.class + '" data-present="' + session.total_present_days + '" data-working="' + session.total_working_days + '">' + session.class + '</option>'
                        );
                    });
                    let lastexamtakenclassSelect = $("select[name='last_exam_taken_class']");
                    lastexamtakenclassSelect.empty();
                    $.each(res.last_two_sessions, function (i, session) {
                        lastexamtakenclassSelect.append(
                            '<option value="' + session.class + '" data-present="' + session.total_present_days + '" data-working="' + session.total_working_days + '">' + session.class + '</option>'
                        );
                    });

                    // Total days
                    $("input[name='total_working_days']").val(res.total_working_days);
                    $("input[name='total_present_days']").val(res.total_present_days);

                    let gamesContainer = $("#games-container");
                    gamesContainer.empty(); // remove old checkboxes

                    $.each(res.random_game_arr, function (i, game) {
                        gamesContainer.append(
                            '<label class="checkbox-inline">' +
                            '<input type="checkbox" name="games_play[]" value="' + game + '">' +
                            game +
                            '</label>'
                        );
                    });
                    let footer = $(".modal-footer");
                    footer.empty();
                    if (res.need_aproval == 1) {
                        footer.html('<button type="submit" class="btn btn-info">Save</button>');
                    }
                    // Show modal
                    $("#disable_modal").modal("show");

                }
            },
            error: function () {
                alert("Something went wrong, please try again.");
            }
        });
    }


    $("#disable_form").on('submit', (function (e) {
        e.preventDefault();
        var id = $('#student_id').val();

        var $this = $(this).find("button[type=submit]:focus");

        $.ajax({
            url: "<?php echo site_url("student/disable_reason") ?>",
            type: "POST",
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function () {
                $this.button('loading');

            },
            success: function (res) {

                if (res.status == "fail") {

                    var message = "";
                    $.each(res.error, function (index, value) {

                        message += value;
                    });
                    errorMsg(message);

                } else {
                    if (res.status === 'due') {
                        $('#disable_modal').modal('hide');
                        var message = "";
                        $.each(res.error, function (index, value) {

                            message += value;
                        });
                        errorMsg(message);
                    } else {
                        successMsg(res.message);

                        window.location.reload(true);
                    }

                }
            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");
                $this.button('reset');
            },
            complete: function () {
                $this.button('reset');
            }

        });
    }));


    function Popup(data) {

var winPrint = window.open('', '_blank');
winPrint.document.write('<html>');
winPrint.document.write('<head>');
winPrint.document.write('<title></title>');
winPrint.document.write('</head>');
winPrint.document.write('<body>');
winPrint.document.write(data);
winPrint.document.write('</body>');
winPrint.document.write('</html>');
winPrint.document.close();
setTimeout(function () {
    winPrint.focus();
    winPrint.print();
    winPrint.close();
}, 500);
return true;
}

    $(document).ready(function (classId, certificateId, studentId) {
        $(document).on('click', '.printSelected', function () {
            // Get values directly from button data attributes
            var studentId = $(this).data("student_id");
            var classId = $(this).data("class_id");
            var certificateId = $(this).data("certificate_id");

            // Prepare data for backend
            var array_to_print = [{ student_id: studentId }];

            $.ajax({
                url: '<?php echo site_url("admin/generatecertificate/generatemultiple") ?>',
                type: 'post',
                dataType: "html",
                data: {
                    data: JSON.stringify(array_to_print),
                    class_id: classId,
                    certificate_id: certificateId
                },
                success: function (response) {
                    console.log(response);
                    Popup(response); // your popup function
                }
            });
        });
        $(document).on('click', '[ref="canceltc"]', function () {
            var student_id = $(this).data('student_id');
            var name = $(this).data('name');
            $('#myDisApplyModal .discount_title').html('Cancel TC of ' + name);
            $('#myDisApplyModal [name="student_id"]').val(student_id);
            $('#myDisApplyModal').modal('show');
        });
        $(document).on('submit', '#cancel_tc_frm', function (e) {
            e.preventDefault();
            var data = new FormData($(this)[0]);
            var smt_btn = $(this).find("button[type=submit]");
            $.ajax({
                url: $(this).attr('action'),
                type: 'post',
                data: data,
                processData: false,
                contentType: false,
                dataType: 'JSON',
                beforeSend: function () {
                    smt_btn.button('loading');
                },
                success: function (response) {
                    if (response.status === "success") {
                        successMsg(response.message);
                        location.reload(true);
                    } else if (response.status === "fail") {
                        $.each(response.error, function (index, value) {
                            var errorDiv = '#' + index + '_error';
                            $(errorDiv).empty().append(value);
                        });
                        if (response.msg && response.msg != '') {
                            errorMsg(response.msg);
                        }
                    }
                },
                complete: function () {
                    smt_btn.button('reset');
                }
            });
        });

    });
</script>