<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?>
            <small><?php echo $this->lang->line('student_fees1'); ?></small>
        </h1>

    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?></h3>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <form id='form1' action="<?php echo site_url('admin/stdtransfer/index') ?>" method="post"
                        accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small
                                            class="req"> *</small>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                            ?>
                                            <option value="<?php echo $class['id'] ?>"
                                                <?php if (set_value('class_id') == $class['id']) echo "selected=selected"; ?>>
                                                <?php echo $class['class'] ?></option>
                                            <?php
                                                $count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small
                                            class="req"> *</small>
                                        <select id="section_id" name="section_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit"
                                class="btn btn-primary btn-sm pull-right"><?php echo $this->lang->line('array_search(needle, haystack)'); ?><?php echo $this->lang->line('search'); ?></button>
                        </div>
                    </form>

                    <?php
                    if (isset($resultlist)) {
                    // print_r($resultlist);die;
                       
                    ?>
                    <input type="hidden" class="class_post" value="<?php echo $class_post; ?>">
                    <input type="hidden" class="section_post" value="<?php echo $section_post; ?>">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header ptbnull">
                        <h3 class="box-title"><i class="fa fa-list"></i>
                            <?php echo $this->lang->line('promote_students_in_next_session'); ?></h3>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <div class="box-body">
                        <form action="#" method="post" accept-charset="utf-8" class="promote_form">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('promote_in_session'); ?>
                                        </label><small class="req"> *</small>
                                        <select id="session_id" name="session_id" class="form-control"
                                            onchange="fetchSubjectgroups(this)">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                                foreach ($sessionlist as $session) {
                                                ?>
                                            <option value="<?php echo $session['id'] ?>"
                                                <?php echo isset($next_session->id) && $next_session->id == $session['id'] ? 'selected' : '' ?>>
                                                <?php echo $session['session'] ?></option>
                                            <?php
                                                    $count++;
                                                }
                                                ?>
                                        </select>
                                        <span class="text-danger" id="session_id_error"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small
                                            class="req"> *</small>
                                        <select id="class_promote_id" name="class_promote_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                                foreach ($classlist as $class) {
                                                ?>
                                            <option value="<?php echo $class['id'] ?>"
                                                <?php echo isset($nextclass->id) && $nextclass->id == $class['id'] ? 'selected' : '' ?>>
                                                <?php echo $class['class'] ?></option>
                                            <?php
                                                    $count++;
                                                }
                                                ?>
                                        </select>
                                        <span class="text-danger" id="class_promote_id_error"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small
                                            class="req"> *</small>
                                        <select id="section_promote_id" name="section_promote_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                                if (isset($next_sections) && is_array($next_sections)) :
                                                    foreach ($next_sections as $section) {
                                                ?>
                                            <option value="<?php echo $section['section_id'] ?>"
                                                <?php echo isset($section_post) && $section_post == $section['section_id'] ? 'selected' : '' ?>>
                                                <?php echo $section['section'] ?></option>
                                            <?php
                                                        $count++;
                                                    }
                                                endif;
                                                ?>
                                        </select>
                                        <span class="text-danger" id="section_promote_id_error"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Subject Group</label><small class="req">
                                            *</small>
                                        <select id="subject_group_id" name="subject_group_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                                if (isset($subject_groups) && is_array($subject_groups)) :
                                                    foreach ($subject_groups as $subject_group) {
                                                ?>
                                            <option value="<?php echo $subject_group->id ?>"
                                                <?php echo isset($subject_group_post) && $subject_group_post == $subject_group->id ? 'selected' : '' ?>>
                                                <?php echo $subject_group->name ?></option>
                                            <?php
                                                        $count++;
                                                    }
                                                endif;
                                                ?>
                                        </select>
                                        <span class="text-danger" id="subject_group_id_error"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Fee Group</label><small class="req">
                                            *</small>
                                        <select id="fee_group_id" name="fee_group_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
				                            <?php
				                            if (isset($feemasterList) && is_array($feemasterList)) :
					                            foreach ($feemasterList as $fee_list) {
						                            ?>
                                                    <option value="<?php echo $fee_list->id ?>"
							                            <?php echo isset($fee_group_post) && $fee_group_post == $fee_list->id ? 'selected' : '' ?>>
							                            <?php echo $fee_list->group_name ?></option>
						                            <?php
						                            $count++;
					                            }
				                            endif;
				                            ?>
                                        </select>
                                        <span class="text-danger" id="fee_group_id_error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <tbody>
                                        <tr>
                                            <th style="width: 10px"><input type="checkbox" id="select_all" /></th>
                                            <th><?php echo $this->lang->line('admission_no'); ?></th>
                                            <th><?php echo $this->lang->line('student'); ?>
                                                <?php echo $this->lang->line('name'); ?></th>
                                            <th><?php echo $this->lang->line('father_name'); ?></th>
                                            <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                            <th>
                                           <?php echo $this->lang->line('pass_count'); ?>
                                            </th>
                                            <th><?php echo $this->lang->line('fail_count'); ?></th>
                                            <th><?php echo $this->lang->line('total_subjects'); ?></th>
                                            <!-- <th><?php echo $this->lang->line('promoted'); ?></th> -->
                                            <th><?php echo $this->lang->line('fees_status'); ?></th>
                                            <th class=""><?php echo $this->lang->line('current'); ?>
                                                <?php echo $this->lang->line('result'); ?></th>
                                            <th class=""><?php echo $this->lang->line('next_session_status'); ?></th>
                                        </tr>
                                        <?php if (empty($resultlist)) {
                                            ?>
                                        <tr>
                                            <td colspan="12" class="text-danger text-center">
                                                <?php echo $this->lang->line('no_record_found'); ?></td>
                                        </tr>
                                        <?php
                                            } else {
                                                // print_r($resultlist);die;
                                                $count = 1;
                                                foreach ($resultlist as $student) {
                                                    $box_color = 'tag_white';
                                                    if ($student['rte'] == 'Yes') {
                                                        $box_color = 'tag_blue';
                                                    } elseif ($student['relation_tag_id'] == '1') {
                                                        $box_color = 'tag_green';
                                                    } elseif ($student['relation_tag_id'] == '2') {
                                                        $box_color = 'tag_yellow';
                                                    } elseif ($student['relation_tag_id'] == '3') {
                                                        $box_color = 'tag_gray';
                                                    }
                                                    if (isset($student['student_session_id'])) {
                                                        $student_total_fees = $this->studentfeemaster_model->getStudentFees($student['student_session_id'] , null);
                                    
                                                        $totalfee = 0;
                                                        $deposit = 0;
                                                        $discount = 0;
                                                        $balance = 0;
                                                        $fine = 0;
                                                        $obj = new stdClass();
                                                        if (!empty($student_total_fees)) {
                                                            foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {
                                                                if (!empty($student_total_fees_value->fees)) {
                                                                    foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
                                                                        $totalfee = $totalfee + $each_fee_value->amount;
                                                                        $amount_detail = json_decode($each_fee_value->amount_detail);
                                                                        $is_partial_pay = 0;
                                                                        $fee_fine = 0;
                                                                        if (!empty($each_fee_value->amount_detail)) {
                                                                            foreach ($amount_detail as $fee_deposits_key => $fee_deposits_value) {
                                                                                $discount = $discount + $fee_deposits_value->amount_discount;
                                                                                $fine = $fine + $fee_deposits_value->amount_fine;
                                                                                $deposit = $deposit + $fee_deposits_value->amount;
                                                                            }
                                                                            $is_partial_pay = 1;
                                                                        }
                                                                    }
                                                                }
                                                            }
                                    
                                                            $obj->totalfee = $totalfee;
                                                            $obj->payment_mode = "N/A";
                                                            $obj->deposit = $deposit;
                                                            $obj->fine = $fine;
                                                            $obj->discount = $discount;
                                                            $obj->balance = ($totalfee + $fine) - ($deposit + $discount);
                                                        } else {
                                    
                                                            $obj->totalfee = 0;
                                                            $obj->payment_mode = 0;
                                                            $obj->deposit = 0;
                                                            $obj->fine = 0;
                                                            $obj->balance = 0;
                                                            $obj->discount = 0;
                                                        }

                                                    
                                                ?>
                                        <input type="hidden" value="<?php echo $student['id']; ?>">
                                        <input type="hidden" name="student_list[]"
                                            value="<?php echo $student['id']; ?>">
                                        <tr>
                                            <td>
                                                <input class="checkbox" type="checkbox" name="student_checkbox[]"  <?php echo ($student['fail_count'] != '0' || $obj->balance != 0) ? 'disabled' : ''; ?>

                                                 value="<?php echo $student['id']; ?>"
                                                    >
                                                    <!-- <?php if ($student['promoted'] !== 'Yes') echo 'disabled'; ?> -->
                                            </td>
                                            <td><?php echo $student['admission_no']; ?></td>
                                            <td>
                                                <div>
                                                    <div class="relation_tag_box <?php echo $box_color; ?>"></div>
                                                    <?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                                </div>
                                            </td>
                                            <td><?php echo $student['father_name']; ?></td>
                                            <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob'])); ?>
                                            </td>
                                            <td>
                                                <?php echo $student['pass_count']; ?></td>
                                              <td>  <?php echo $student['fail_count']; ?></td>
                                               <td> <?php echo $student['total_subjects']; ?></td>
                                                <!-- <td><?php echo $student['promoted']; ?> -->
                                            </td>
                                            <td><?php  if($obj->balance!=0){?>
                                                <span style="color:red">Fees Due</span>
                                           
                                        <?php    }else{?>
                                             <span style="color:green">No Fees</span>
                                           <?php } ?></td>

                                            <td>
                                                <div class="radio-inline">
                                                    <label>
                                                        <input type="radio" name="result_<?php echo $student['id']; ?>" class="status"
                                                           <?php echo ($student['fail_count']=='0')?'checked':'disabled' ?> value="pass">
                                                        <?php echo $this->lang->line('pass'); ?>
                                                    </label>
                                                </div>
                                                <div class="radio-inline">
                                                    <label>
                                                        <input type="radio" name="result_<?php echo $student['id']; ?>" class="status" <?php echo ($student['fail_count']!='0')?'checked':'disabled' ?> 
                                                            value="fail">
                                                        <?php echo $this->lang->line('fail'); ?>
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="radio-inline">
                                                    <label>
                                                        <input type="radio"
                                                            name="next_working_<?php echo $student['id']; ?>" 
                                                            checked="checked" value="countinue">
                                                        <?php echo $this->lang->line('continue'); ?>
                                                    </label>
                                                </div>
                                                <div class="radio-inline">
                                                    <label>
                                                        <input type="radio"
                                                            name="next_working_<?php echo $student['id']; ?>"
                                                            value="leave">
                                                        <?php echo $this->lang->line('leave'); ?>
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                                }
                                                $count++;
                                            }
                                            ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>

                    <div class="box-footer clearfix">
                        <?php
                            if (!empty($resultlist)) {
                            ?>

                        <a class="btn btn-sm btn-primary pull-right"
                            id="pramoteStudentModalclck"><?php echo $this->lang->line('promote'); ?></a>
                        <?php
                            }
                            ?>
                    </div>

                </div>
            </div>
            <?php
                   } } else {
                    }
        ?>
    </section>
</div>

<!--==confirm modal===-->


<div class="modal" id="pramoteStudentModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">
                    <?php echo $this->lang->line('promote') . " " . $this->lang->line('confirmation'); ?></h4>
            </div>
            <div class="modal-body">
                <p><?php echo $this->lang->line('are_you_sure_you_want_to_promote_confirm'); ?></p>
            </div>
            <div class="modal-footer">
                <button type="button"
                    class="btn btn-primary pramote_student"><?php echo $this->lang->line('save'); ?></button>
            </div>
        </div>
    </div>
</div>


<!--===-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.0.0-alpha.1/axios.min.js"></script>
<script type="text/javascript">



function getSectionByClass(class_id, section_id) {
    if (class_id != "" && section_id != "") {
        $('#section_id').html("");
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        var url = "<?php
                        $userdata = $this->customlib->getUserData();
                        if (($userdata["role_id"] == 2)) {
                            echo "getClassTeacherSection";
                        } else {
                            echo "getByClass";
                        }
                        ?>";

        $.ajax({
            type: "GET",
            url: base_url + "sections/" + url,
            data: {
                'class_id': class_id
            },
            dataType: "json",
            success: function(data) {
                $.each(data, function(i, obj) {
                    var sel = "";
                    if (section_id == obj.section_id) {
                        sel = "selected";
                    }
                    div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section +
                        "</option>";
                });
                $('#section_id').append(div_data);
            }
        });
    }
}

function fetchSubjectgroups(obj) {
    $('#subject_group_id').html("");
    var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';

    if ($(obj).val() == '') {
        $('#subject_group_id').append(div_data);
        return false;
    }

    var base_url = '<?php echo base_url() ?>';
    $.ajax({
        type: "GET",
        url: base_url + "admin/stdtransfer/fetchsubjectgroups",
        data: {
            'session_id': $(obj).val()
        },
        dataType: "json",
        success: function(data) {
            $.each(data, function(i, obj) {
                var sel = "";
                div_data += "<option value=" + obj.id + ">" + obj.name +
                    "</option>";
            });
            $('#subject_group_id').append(div_data);
        }
    });
}
$(document).ready(function() {
    var class_id = $('#class_id').val();
    var section_id = '<?php echo set_value('section_id') ?>';
    getSectionByClass(class_id, section_id);
    $(document).on('change', '#class_id', function(e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        var url = "<?php
                        $userdata = $this->customlib->getUserData();
                        if (($userdata["role_id"] == 2)) {
                            echo "getClassTeacherSection";
                        } else {
                            echo "getByClass";
                        }
                        ?>";

        $.ajax({
            type: "GET",
            url: base_url + "sections/" + url,
            data: {
                'class_id': class_id
            },
            dataType: "json",
            success: function(data) {
                $.each(data, function(i, obj) {
                    div_data += "<option value=" + obj.section_id + ">" + obj
                        .section + "</option>";
                });

                $('#section_id').append(div_data);
            }
        });
    });
    $(document).on('change', '#feecategory_id', function(e) {
        $('#feetype_id').html("");
        var feecategory_id = $(this).val();
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $.ajax({
            type: "GET",
            url: base_url + "feemaster/getByFeecategory",
            data: {
                'feecategory_id': feecategory_id
            },
            dataType: "json",
            success: function(data) {
                $.each(data, function(i, obj) {
                    div_data += "<option value=" + obj.id + ">" + obj.type +
                        "</option>";
                });
                $('#feetype_id').append(div_data);
            }
        });
    });
});

$(document).on('change', '#class_promote_id', function(e) {
    $('#section_promote_id').html("");
    var class_id = $(this).val();
    var base_url = '<?php echo base_url() ?>';
    var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
    $.ajax({
        type: "GET",
        url: base_url + "sections/getByClass",
        data: {
            'class_id': class_id
        },
        dataType: "json",
        success: function(data) {
            $.each(data, function(i, obj) {
                div_data += "<option value=" + obj.section_id + ">" + obj.section +
                    "</option>";
            });
            $('#section_promote_id').append(div_data);
        }
    });
});
</script>

<script type="text/javascript">
$(document).ready(function() {
    $(document).on('click', '#pramoteStudentModalclck', function() {
        if ($('input[name="student_checkbox[]"]:checked').length === 0) {
            infoMsg('Please select at least one student.');
            return false;
        }
        $('#pramoteStudentModal').modal({
            backdrop: 'static',
            keyboard: false,
            //                show: false
        })
      
    });


    $('#pramoteStudentModal').on('click', '.pramote_student', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var datastring = $(".promote_form").serialize();
            var class_promote = $(".class_promote_id").val();
            var section_promote = $(".section_promote_id").val();
            var class_post = $(".class_post").val();
            var section_post = $(".section_post").val();
            $.ajax({
                type: "POST",

                url: '<?php echo site_url("admin/stdtransfer/promote") ?>',
                data: datastring + '&class_post=' + class_post + '&section_post=' + section_post,
                beforeSend: function () {

                    $modalDiv.addClass('modal_loading');
                },
                success: function (data) {
                    $('.sessionmodal_body').html(data);
                     var parsedData = JSON.parse(data);
                    if (parsedData.status == "fail") {
                        $.each(parsedData.msg, function (index, value) {
                            var errorDiv = '#' + index + '_error';

                            $(errorDiv).addClass('required');
                            $(errorDiv).empty().append(value);
                            // errorMsg(value);
                        // location.reload(true);
                        });

                //     } else if (parsedData.status === "error") {
                //    errorMsg(parsedData.msg); // <-- Show error in toast
                // //    location.reload(true);

                   }          
                    else {
                        successMsg("<?php echo $this->lang->line('students_are_successfully_promoted'); ?>");
                        location.reload(true);
                        // console.log(data);
                      

                    }
                    $('#pramoteStudentModal').modal('hide');
                },
                error: function (xhr) { // if error occured
                    $modalDiv.removeClass('modal_loading');
                },
                complete: function () {
                    $modalDiv.removeClass('modal_loading');
                },
            });

        });

    $("#select_all").change(function() { //"select all" change 
        var isChecked = $(this).prop("checked");
    
    // Select all checkboxes except the disabled ones
    $('input[name="student_checkbox[]"]:not(:disabled)').prop('checked', isChecked);
});

// Enable individual checkbox selection regardless of "Select All" behavior
$('input[name="student_checkbox[]"]').change(function() {
    // Check if this checkbox is not disabled and update the "Select All" checkbox accordingly
    var allChecked = $('input[name="student_checkbox[]"]:not(:disabled)').length === $('input[name="student_checkbox[]"]:not(:disabled):checked').length;
    $('#select_all').prop('checked', allChecked);
    });

    $('#session_id').on("change", function() {
        let id = $(this).val();
        let option = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        axios.get(base_url + "admin/stdtransfer/getFeeGroupListOnSessionChange/" + id)
        .then(response => {
            $('#fee_group_id').empty()
            $('#fee_group_id').append(response.data);
        })
    })

    $(document).ready(function () {
        let id = $('#session_id').val();
        axios.get(base_url + "admin/stdtransfer/getFeeGroupListOnSessionChange/" + id)
            .then(response => {
                $('#fee_group_id').empty()
                $('#fee_group_id').append(response.data);
            })
    })
});
</script>