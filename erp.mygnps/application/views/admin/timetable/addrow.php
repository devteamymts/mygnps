<style type="text/css">
.relative label.text-danger {
    position: absolute;
    left: 5px;
    bottom: 0;
}
</style>
<?php 
$classlist=$this->class_model->get('', $classteacher = 'yes');
?>
<div class="row clearfix">
    <div class="col-md-12 column">
        <a id="add_row" class="addrow addbtnright btn btn-primary btn-sm pull-right"><i class="fa fa-plus"></i>
            <?php echo $this->lang->line('add') . " " . $this->lang->line('new'); ?></a>
        <form method="POST" action="<?php echo site_url('admin/timetable/savetimetable'); ?>"
            id="form_<?php echo $day; ?>" class="commentForm autoscroll">
            <?php
//print_r($subject);
            ?>
            <input type="hidden" name="day" name="" value="<?php echo $day; ?>">
            <input type="hidden" name="class_id" name="" value="<?php echo $class_id; ?>">
            <input type="hidden" name="section_id" name="" value="<?php echo $section_id; ?>">
            <input type="hidden" name="subject_group_id" id="subject_group_id" name=""
                value="<?php echo $subject_group_id; ?>">
            <div class="">
                <table class="table table-bordered table-hover order-list tablewidthRS" id="tab_logic">
                    <thead>
                        <tr>

                            <th>
                                <?php echo $this->lang->line('subject') ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('teacher'); ?>
                            </th>
                            <th>
                                Period
                            </th>
                            <th style="width: 25% !important;">
                                Days
                            </th>
                            <th class="d-none">
                                <?php echo $this->lang->line('time') . " " . $this->lang->line('from') ?>
                            </th>
                            <th class="d-none">
                                <?php echo $this->lang->line('time') . " " . $this->lang->line('to') ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('room') . " " . $this->lang->line('no') ?>
                            </th>
                            <th>assign</th>
                            <th class="text-right">
                                <?php echo $this->lang->line('action') ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        // print_r($prev_record);die;
                        if (!empty($prev_record)) {
                            $counter = 1;
                            $check_array = array();
                            foreach ($prev_record as $prev_rec_key => $prev_rec_value) {
                                $check_exists = false;
                                foreach ($check_array as $arr) {
                                    if ($arr['class_id'] == $prev_rec_value->class_id &&
	                                    $arr['section_id'] == $prev_rec_value->section_id &&
	                                    $arr['subject_group_id'] == $prev_rec_value->subject_group_id &&
	                                    $arr['subject_group_subject_id'] == $prev_rec_value->subject_group_subject_id &&
	                                    $arr['period_id'] == $prev_rec_value->period_id &&
	                                    $arr['staff_id'] == $prev_rec_value->staff_id) {
	                                    $check_exists = true;
                                    }
                                }
                                if($check_exists == false) {
                                ?>
                        <input type="hidden" name="prev_array[]" value="<?php echo $prev_rec_value->id; ?>">

                        <tr id='addr0'>

                            <td>
                                <input type="hidden" name="total_row[]" value="<?php echo $counter; ?>">
                                <input type="hidden" name="prev_id_<?php echo $counter; ?>"
                                    value="<?php echo $prev_rec_value->id; ?>">
                                <select class="form-control subject" id="subject_id_<?php echo $counter; ?>"
                                    name="subject_<?php echo $counter; ?>">

                                    <option value=""><?php echo$this->lang->line('select') ?></option>
                                    <?php
                                        foreach ($subject as $subject_key => $subject_value) {
                                            ?>

                                    <option value="<?php echo $subject_value->id; ?>"
                                        <?php echo set_select('subject_' . $counter, $subject_value->id, ($prev_rec_value->subject_group_subject_id == $subject_value->id ) ? TRUE : FALSE ); ?>>
                                        <?php
                                                $sub_code = ($subject_value->code != "") ? " (" . $subject_value->code . ")" : "";
                                                echo $subject_value->name . $sub_code;
                                                ?>
                                        <?php ?>
                                    </option>
                                    <?php
                                        }
                                        ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control staff" id="staff_id_<?php echo $counter; ?>"
                                    name="staff_<?php echo $counter; ?>">
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <?php
                                        foreach ($staff as $staff_key => $staff_value) {
                                            ?>

                                    <option value="<?php echo $staff_value['id']; ?>"
                                        <?php echo set_select('staff_' . $counter, $staff_value['id'], ($prev_rec_value->staff_id == $staff_value['id'] ) ? TRUE : FALSE ); ?>>
                                        <?php echo $staff_value['name'] . " " . $staff_value['surname'] . " (" . $staff_value['employee_id'] . ")"; ?>
                                    </option>
                                    <?php
                                        }
                                        ?>
                                </select>
                            </td>
                            <td>
    <select class="form-control period" id="period_id_<?php echo $counter; ?>"
        name="period_<?php echo $counter; ?>">

        <option value=""><?php echo $this->lang->line('select') ?></option>

        <?php foreach ($period_details as $period_value) { ?>

            <option value="<?php echo $period_value['id']; ?>"
                <?php echo set_select(
                    'period_' . $counter,
                    $period_value['id'],
                    (isset($prev_rec_value->period_id) && $prev_rec_value->period_id == $period_value['id']) ? TRUE : FALSE
                ); ?>
                style="<?php echo (isset($period_value['type']) && $period_value['type'] == 'lunch') ? 'background:#ffeeba;font-weight:bold;' : ''; ?>">

                <?php echo $period_value['name']; ?>

                <?php if (!empty($period_value['start_time'])) { ?>
                    (<?php echo $period_value['start_time'] . ' - ' . $period_value['end_time']; ?>)
                <?php } ?>

            </option>

        <?php } ?>
    </select>
</td>
                            <td class="relative">
                                <?php
	                                $day_array = array();
                                        $day_array_wd = get_subject_day_list($class_id, $section_id, $subject_group_id, $prev_rec_value->subject_group_subject_id, $prev_rec_value->period_id);
                                        array_push($check_array, array(
                                           'class_id' => $class_id,
                                           'section_id' => $section_id,
                                           'subject_group_id' => $subject_group_id,
                                           'subject_group_subject_id' => $prev_rec_value->subject_group_subject_id,
                                            'period_id' => $prev_rec_value->period_id,
                                            'staff_id' => $prev_rec_value->staff_id
                                        ));
                                        foreach ($day_array_wd as $value_day) {
                                            array_push($day_array, $value_day['day']);
                                        }
	                                ?>
                                <select class="form-control day" id="day_id_<?php echo $counter; ?>"
                                    name="day_<?php echo $counter; ?>[]" multiple>
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <option value="Monday" <?php if(in_array('Monday', $day_array)) echo 'selected';?>>
                                        Monday</option>
                                    <option value="Tuesday"
                                        <?php if(in_array('Tuesday', $day_array)) echo 'selected';?>>Tuesday</option>
                                    <option value="Wednesday"
                                        <?php if(in_array('Wednesday', $day_array)) echo 'selected';?>>Wednesday
                                    </option>
                                    <option value="Thursday"
                                        <?php if(in_array('Thursday', $day_array)) echo 'selected';?>>Thursday</option>
                                    <option value="Friday" <?php if(in_array('Friday', $day_array)) echo 'selected';?>>
                                        Friday</option>
                                    <option value="Saturday"
                                        <?php if(in_array('Saturday', $day_array)) echo 'selected';?>>Saturday</option>
                                    <option value="Sunday" <?php if(in_array('Sunday', $day_array)) echo 'selected';?>>
                                        Sunday</option>
                                </select>
                            </td>
                            <td class="d-none">
                                <div class="input-group">
                                    <input type="text" name="time_from_<?php echo $counter; ?>"
                                        class="form-control time_from time" id="time_from_<?php echo $counter; ?>"
                                        value="<?php echo $prev_rec_value->time_from; ?>">
                                    <div class="input-group-addon">
                                        <span class="fa fa-clock-o"></span>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none">
                                <div class="input-group">
                                    <input type="text" name="time_to_<?php echo $counter; ?>"
                                        class="form-control time_to time" id="time_to_<?php echo $counter; ?>"
                                        value="<?php echo $prev_rec_value->time_to; ?>">
                                    <div class="input-group-addon">
                                        <span class="fa fa-clock-o"></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="text" name='room_no_<?php echo $counter; ?>'
                                    value="<?php echo $prev_rec_value->room_no; ?>" placeholder='Room no'
                                    class="form-control room_no" id="room_no_<?php echo $counter; ?>" />
                            </td>
                            <!-- <td>
                                <button type="button" class="btn btn-warning btn-sm overlap-btn" id="overlap"
                                    data-class="<?php echo $class_id;?>" data-section="<?php echo $section_id;?>"
                                    data-room="<?php echo $prev_rec_value->room_no; ?>"
                                    data-subject="<?php echo $prev_rec_value->subject_group_subject_id; ?>"
                                    data-period="<?php echo $prev_rec_value->period_id; ?>"
                                    data-staff="<?php echo $prev_rec_value->staff_id ?>"
                                    data-day="<?php echo implode(',', $day_array); ?>">
                                    Overlap
                                </button>
                            </td> -->
                            <td>
                                <?php if($prev_rec_value->overlap === '1'){?>
                                <button type="button" class="btn btn-success btn-sm overlap-btn">
                                    Overlap
                                </button>
                                <?php  } else{?>
                                <button type="button" class="btn btn-warning btn-sm overlap-btn">
                                    Overlap
                                </button>
                                <?php } ?>
                            </td>
                            <td class="text-right"><button class="ibtnDel btn btn-danger btn-sm btn-danger"> <i
                                        class="fa fa-trash"></i></button></td>

                        </tr>

                        <?php
                            $counter ++;
                                }
                                else { ?>
                        <input type="hidden" name="prev_array[]" value="<?php echo $prev_rec_value->id; ?>">
                        <?php }
                        }
                    } else {
                        ?>

                        <tr id='addr0'>

                            <td class="relative">
                                <input type="hidden" name="total_row[]" value="<?php echo $total_count; ?>">
                                <input type="hidden" name="prev_id_<?php echo $total_count; ?>" value="0">
                                <select class="form-control subject" id="subject_id_<?php echo $total_count; ?>"
                                    name="subject_<?php echo $total_count; ?>">

                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <?php
                                    foreach ($subject as $subject_key => $subject_value) {
                                        ?>

                                    <option value="<?php echo $subject_value->id; ?>">
                                        <?php echo $subject_value->name . " (" . $subject_value->code . ")"; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </td>
                            <td class="relative">
                                <select class="form-control staff" id="staff_id_<?php echo $total_count; ?>"
                                    name="staff_<?php echo $total_count; ?>">
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <?php
                                    foreach ($staff as $staff_key => $staff_value) {
                                        ?>

                                    <option value="<?php echo $staff_value['id']; ?>">
                                        <?php echo $staff_value['name'] . " " . $staff_value['surname'] . " (" . $staff_value['employee_id'] . ")"; ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </td>
                            <td class="relative">
                                <select class="form-control period" id="period_id_<?php echo $total_count; ?>"
                                    name="period_<?php echo $total_count; ?>">
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <?php
			                        foreach ($period_details as $period_key => $period_value) {
				                        ?>

                                    <option value="<?php echo $period_value['id']; ?>">
                                        <?php echo $period_value['name']; ?></option>
                                    <?php
			                        }
			                        ?>
                                </select>
                            </td>
                            <td class="relative">
                                <select class="form-control day" id="day_id_<?php echo $total_count; ?>"
                                    name="day_<?php echo $total_count; ?>[]" multiple>
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <option value="Monday">Monday</option>
                                    <option value="Tuesday">Tuesday</option>
                                    <option value="Wednesday">Wednesday</option>
                                    <option value="Thursday">Thursday</option>
                                    <option value="Friday">Friday</option>
                                    <option value="Saturday">Saturday</option>
                                    <option value="Sunday">Sunday</option>
                                </select>
                            </td>
                            <td class="d-none">
                                <div class="input-group">
                                    <input type="text" name="time_from_<?php echo $total_count; ?>"
                                        class="form-control time_from time" id="time_from_<?php echo $total_count; ?>"
                                        aria-invalid="false">
                                    <div class="input-group-addon">
                                        <span class="fa fa-clock-o"></span>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none">
                                <div class="input-group">
                                    <input type="text" name="time_to_<?php echo $total_count; ?>"
                                        class="form-control time_to time" id="time_to_<?php echo $total_count; ?>"
                                        aria-invalid="false">
                                    <div class="input-group-addon">
                                        <span class="fa fa-clock-o"></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="text" name='room_no_<?php echo $total_count; ?>'
                                    id='room_no_<?php echo $total_count; ?>' placeholder='Room no'
                                    class="form-control room_no" />
                            </td>
                            <td>

                                <button type="button" class="btn btn-warning btn-sm overlap-btn">
                                    Overlap
                                </button>
                            </td>
                            <td class="text-right"><button class="ibtnDel btn btn-danger btn-sm btn-danger"> <i
                                        class="fa fa-trash"></i></button></td>

                        </tr>
                        <?php
                    }
                    ?>


                    </tbody>
                </table>
            </div>
            <?php if ($this->rbac->hasPrivilege('class_timetable', 'can_edit')) {
                ?>
            <button class="btn btn-primary btn-sm pull-right" type="submit"><i class="fa fa-save"></i>
                <?php echo $this->lang->line('save'); ?></button>
            <?php }
            ?>


        </form>
    </div>
</div>
</div>
<div class="modal fade" id="overlapModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Assign Parallel Class</h4>
            </div>

            <div class="modal-body">
                <form id="overlapForm" method="post">


                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" id="o_subject" class="form-control" readonly>
                        <input type="hidden" id="o_subject_id" name="subject_id">
                    </div>

                    <div class="form-group">
                        <label>Teacher</label>
                        <input type="text" id="o_teacher" class="form-control" readonly>
                        <input type="hidden" id="o_staff_id" name="staff_id">
                    </div>

                    <div class="form-group">
                        <label>Period</label>
                        <input type="text" id="o_period" class="form-control" readonly>
                        <input type="hidden" id="o_period_id" name="period_id">
                    </div>

                    <div class="form-group">
                        <label>Day</label>
                        <input type="text" id="o_day" class="form-control" readonly>
                        <input type="hidden" id="o_day_hidden" name="days">
                    </div>
                    <div class="form-group">
                        <label>Room No</label>
                        <input type="text" id="o_room_no" class="form-control" name="room_no" readonly>
                        <!-- <input type="hidden" id="o_room_no" name="room_no"> -->
                    </div>

                    <!-- USER SELECT -->
                    <div class="form-group">
                        <label>Class</label>
                        <select id="o_class_id" class="form-control" name="class_id" required>
                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                            <?php foreach ($classlist as $class) {
                                                ?>
                            <option value="<?php echo $class['id'] ?>"> <?php echo $class['class'] ?></option>
                            <?php
                                                    }
                                                    ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Section</label>
                        <select id="o_section_id" class="form-control" name="section_id" required></select>
                    </div>
                    <div class="form-group">
                        <label><?php echo $this->lang->line('subject') . " " . $this->lang->line('group'); ?><small
                                class="req"> *</small></label>
                        <select id="o_subject_group_id" name="o_subject_group_id" class="form-control">
                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                        </select>
                        <span class="text-danger"><?php echo form_error('subject_group_id'); ?></span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="saveOverlap">
                            Assign
                        </button>
                    </div>
                </form>
            </div>



        </div>
    </div>
</div>

<script type="text/javascript">
var form_id = "<?php echo $day ?>";
$(function() {


    $('form#form_' + form_id).on('submit', function(event) {

        // adding rules for inputs with class 'comment'
        $('select[id^="subject_id_"]').each(function() {
            $(this).rules('add', {
                required: true,
                messages: {
                    required: "Required"
                }
            });

        }); // adding rules for inputs with class 'comment'
        $('select[id^="staff_id_"]').each(function() {
            $(this).rules('add', {
                required: true,
                messages: {
                    required: "Required"
                }
            });

        });
        $('select[id^="period_id_"]').each(function() {
            $(this).rules('add', {
                required: true,
                messages: {
                    required: "Required"
                }
            });

        });


        $('input[id^="time_from_"]').each(function() {
            $(this).rules('add', {
                required: true,
                messages: {
                    required: "Required"
                }
            });
        });


        $('input[id^="time_to_"]').each(function() {
            $(this).rules('add', {
                required: true,
                messages: {
                    required: "Required"
                }
            });
        });

        // $('input[id^="room_no_"]').each(function () {
        //     $(this).rules('add', {
        //         required: true,
        //         messages: {
        //             required: "Required"
        //         }
        //     });
        // });




        // prevent default submit action         
        event.preventDefault();

        // test if form is valid 
        if ($('form#form_' + form_id).validate().form()) {
            var target = $('.nav-tabs .active a').attr("href");
            var target_id = $('.nav-tabs .active a').attr("id");
            var ajax_data = $('.nav-tabs .active a').data();

            $.ajax({
                type: 'POST',
                url: base_url + "admin/timetable/savegroup",
                data: $('#form_' + form_id).serialize(),
                dataType: 'json',
                beforeSend: function() {

                },
                success: function(data) {

                    // alert('hsidhsi');
                    // alert(data);
                    // console.log(data);

                    if (data.status == 0) {
                        toastr.error(data.message || "Teacher is not available");
                        return;
                    }


                    if (data.status == 1) {

                        toastr.success(data.message || "Saved successfully");

                        $(target).html("");

                        setTimeout(function() {
                            location.reload();
                        }, 500);

                        getGroupdata(target, target_id, ajax_data);

                    } else {

                        // Validation errors
                        var list = $('<ul/>');
                        $.each(data.error, function(key, value) {
                            if (value != "") {
                                list.append(value);
                            }
                        });
                        errorMsg(list);
                    }
                },
                error: function(xhr) { // if error occured

                },
                complete: function() {

                }
            });

        } else {
            console.log("does not validate");
        }
    });


    // initialize the validator
    $('form#form_' + form_id).validate({
        errorClass: 'text-danger'
    });

    $('.day').select2({
        dropdownAutoWidth: true,
        width: '100%'
    });


});

// $(document).on('click', '.overlap-btn', function() {

//     let row = $(this).closest('tr');

//     let days = row.find('select.day').val(); // ARRAY
//     let period = row.find('select.period').val();
//     let staff = row.find('select.staff').val();
//     let subject = row.find('select.subject').val();
//     let room = row.find('input.room_no').val();

//     console.log(subject); // ["Monday","Tuesday"]
// });

$(document).on('click', '.overlap-btn', function() {
    if (confirm("Are you sure to overlap this class with another class")) {

        $('#overlapForm')[0].reset();
        let row = $(this).closest('tr');

        let subjectId = row.find('select.subject').val();
        let subjectText = row.find('select.subject option:selected').text();

        let staffId = row.find('select.staff').val();
        let staffText = row.find('select.staff option:selected').text();

        let periodId = row.find('select.period').val();
        let periodText = row.find('select.period option:selected').text();

        let days = row.find('select.day').val();
        let room = row.find('input.room_no').val();
        // alert(room);
        if (!subjectId || !staffId || !periodId || !days || days.length === 0) {
            toastr.error('Please complete Subject, Teacher, Period and Day');
            return;
        }

        $('#o_subject').val(subjectText);
        $('#o_subject_id').val(subjectId);

        $('#o_teacher').val(staffText);
        $('#o_staff_id').val(staffId);

        $('#o_period').val(periodText);
        $('#o_period_id').val(periodId);

        $('#o_subject_group_id').val($('#subject_group_id').val());
        $('#o_room_no').val(room);

        $('#o_day').val(days.join(', '));
        $('#o_day_hidden').val(days.join(','));

        $('#overlapModal').modal('show');
    }
});

$(document).ready(function() {


    // getSectionByClass(class_id, section_id);
    // getGroupByClassandSection_overlap(class_id, section_id, subject_group_id);

    $(document).on('change', '#o_class_id', function(e) {
        $('#o_section_id').html("");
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
                    div_data += "<option value=" + obj.section_id + ">" + obj
                        .section + "</option>";
                });

                $('#o_section_id').append(div_data);
                getGroupByClassandSection_overlap(class_id, section_id, subject_group_id);
            }
        });
    });



    function getGroupByClassandSection_overlap(class_id, section_id, subject_group_id) {
        if (class_id != "" && section_id != "" && subject_group_id != "") {
            $('#o_subject_group_id').html("");

            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/subjectgroup/getGroupByClassandSection",
                data: {
                    'class_id': class_id,
                    'section_id': section_id
                },
                dataType: "json",
                success: function(data) {
                    console.log(subject_group_id);
                    $.each(data, function(i, obj) {
                        var sel = "";
                        if (subject_group_id == obj.subject_group_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.subject_group_id + " " + sel +
                            ">" + obj
                            .name + "</option>";
                    });

                    $('#o_subject_group_id').append(div_data);
                }
            });

        }

    }
});
$('#overlapForm').on('submit', function(e) {
    e.preventDefault();
    // alert('hiasdjh');
    $.ajax({
        url: "<?php echo base_url('admin/timetable/saveOverlapClass'); ?>",
        type: "POST",
        dataType: "json",
        data: $(this).serialize(),
        success: function(res) {
            // alert(res);
            // console.log(res);
            if (res.status == 1) {
                toastr.success(res.message);
                $('#overlapForm')[0].reset();


                $('#o_section_id').empty().append(
                    '<option value="">Select</option>'
                );

                $('#overlapModal').modal('hide');

            } else {
                toastr.error(res.message);
            }
        },
        error: function() {
            toastr.error('Something went wrong');
        }
    });
});
</script>