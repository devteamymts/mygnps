<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?>
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <?php
            if ($this->rbac->hasPrivilege('substitution_teacher', 'can_add')) {
                ?>
            <div class="col-md-4">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Subitution Teacher</h3>
                    </div><!-- /.box-header -->
                    <form id="form1" action="<?php echo base_url() ?>admin/teacher/substitution_teacher" method="post"
                        accept-charset="utf-8">
                        <div class="box-body">
                            <?php if ($this->session->flashdata('msg')) { ?>
                            <?php echo $this->session->flashdata('msg') ?>
                            <?php } ?>
                            <?php
                                if (isset($error_message)) {
                                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                }
                                ?>
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Day</label><small class="req"> *</small>
                                <select class="form-control day" name="day">
                                    <option value=""><?php echo $this->lang->line('select') ?></option>

                                    <option value="Monday" <?php echo set_select('day','Monday'); ?>>Monday</option>
                                    <option value="Tuesday" <?php echo set_select('day','Tuesday'); ?>>Tuesday</option>
                                    <option value="Wednesday" <?php echo set_select('day','Wednesday'); ?>>Wednesday
                                    </option>
                                    <option value="Thursday" <?php echo set_select('day','Thursday'); ?>>Thursday
                                    </option>
                                    <option value="Friday" <?php echo set_select('day','Friday'); ?>>Friday</option>
                                    <option value="Saturday" <?php echo set_select('day','Saturday'); ?>>Saturday
                                    </option>
                                    <option value="Sunday" <?php echo set_select('day','Sunday'); ?>>Sunday</option>
                                </select>


                                <span class="text-danger"><?php echo form_error('day'); ?></span>
                            </div>

                            <!-- <div class="form-group">
                                <label
                                    for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small
                                    class="req"> *</small>


                                <select class="form-control" id="section_id" name="section">
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                </select>

                                <span class="text-danger"><?php echo form_error('section'); ?></span>
                            </div> -->

                            <div class="form-group">
                                <label
                                    for="exampleInputEmail1"><?php echo $this->lang->line('class_teacher'); ?></label><small
                                    class="req"> *</small>


                                <?php
                                    foreach ($teacherlist as $tvalue) {
                                        ?>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="teachers[]" value="<?php echo $tvalue['id'] ?>"
                                            <?php echo set_checkbox('teachers[]', $tvalue['id']); ?>><?php echo $tvalue['name'] . " " . $tvalue['surname'] . " (" . $tvalue['employee_id'] . ")"; ?>
                                    </label>
                                </div>
                                <?php
                                    }
                                    ?>

                                <span class="text-danger"><?php echo form_error('teachers[]'); ?></span>
                            </div>

                        </div><!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-info pull-right">Search</button>
                        </div>
                    </form>
                </div>

            </div>
            <!--/.col (right) -->
            <!-- left column -->
            <?php } ?>
            <div class="col-md-<?php
            if ($this->rbac->hasPrivilege('subitution_teacher', 'can_add')) {
                echo "8";
            } else {
                echo "12";
            }
            ?>">
                <?php if(!empty($teacher_tables)){?>
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <!-- <h3 class="box-title titlefix"><?php echo $this->lang->line('class_teacher_list'); ?></h3> -->
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->


                    <div class="box-body">
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo $this->lang->line('class_teacher_list'); ?></div>
                            <?php foreach ($teacher_tables as $staff_id => $rows) { ?>


                            <h4>Teacher: <?php echo $rows['name']; ?></h4>

                            <?php if (!empty($rows['teachers'])) { ?>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Period</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Substitute</th>
                                        <th>Assign</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows['teachers'] as $row) { ?>
                                    <tr>
                                        <td><?php echo $row->day; ?></td>
                                        <td><?php
                                                            if ($row->period_id == 99) {
                                                                echo "Lunch";
                                                            } else {
                                                                echo "Period " . $row->period_id;
                                                            }
                                                            ?></td>
                                        <td><?php echo $row->class; ?></td>
                                        <td><?php echo $row->section; ?></td>
                                        <td> <select class="form-control sub_teacher"
                                                data-day="<?php echo $row->day; ?>"
                                                data-period="<?php echo $row->period_id; ?>"
                                                data-from="<?php echo $row->time_from; ?>"
                                                data-to="<?php echo $row->time_to; ?>">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            </select>
                                        <td><button type="button" class="assignbtn"
                                                data-id="<?php echo $row->timetable_id;?>"
                                                data-class_id="<?php echo $row->class_id; ?>"
                                                data-section="<?php echo $row->section_id; ?>"
                                                data-day="<?php echo $row->day; ?>"
                                                data-period="<?php echo $row->period_id; ?>"
                                                data-staff_id="<?php echo $staff_id;?>"
                                                data-session_id="<?php echo $row->session_id; ?>"
                                                data-time_from="<?php echo $row->time_from; ?>"
                                                data-time_to="<?php echo $row->time_to;?> ">Assign</button></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

                            <?php } else { ?>
                            <p class="text-danger">No timetable found</p>
                            <?php } ?>

                            <?php } ?>
                            <!-- /.table -->



                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->




                </div><!-- /.mail-box-messages -->
                <?php } ?>
                <?php if (!empty($substitute_teacherlist)) { ?>
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <div class="box-tools pull-right"></div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo $this->lang->line('class_teacher_list'); ?></div>

                            <h4>Today's Substitute Details :</h4>

                            <?php
                // Group by absent teacher
                $groupedByAbsent = [];
                foreach ($substitute_teacherlist as $row) {
                    $absentTeacherId = $row->pre_staff_id;
                    $groupedByAbsent[$absentTeacherId][] = $row;
                }
                ?>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Period</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Absent Teacher</th>
                                        <th>Substitute Teacher</th>
                                        <?php   if ($this->rbac->hasPrivilege('subitution_teacher', 'can_add')) {?>
                                        <th>Action</th>
                                        <?php }   ?>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($groupedByAbsent as $absentTeacherId => $rows) { 
                            $absentTeacherName = $rows[0]->pre_name . " " . $rows[0]->pre_surname;
                        ?>
                                    <?php foreach ($rows as $row) { ?>
                                    <tr>
                                        <td><?php echo $row->day; ?></td>
                                        <td><?php
                                                            if ($row->period_id == 99) {
                                                                echo "Lunch";
                                                            } else {
                                                                echo "Period " . $row->period_id;
                                                            }
                                                            ?></td>
                                        <td><?php echo $row->class; ?></td>
                                        <td><?php echo $row->section; ?></td>
                                        <td><?php echo $absentTeacherName; ?></td>
                                        <td><?php echo $row->sub_name . " " . $row->sub_surname; ?></td>
                                        <?php   if ($this->rbac->hasPrivilege('subitution_teacher', 'can_add')) {?>
                                        <td>
                                            <a href="#" class="edit_button" data-id="<?php echo $row->id; ?>"
                                                data-absent="<?php echo $row->pre_staff_id; ?>"
                                                data-sub="<?php echo $row->sub_teacher; ?>"
                                                data-period="<?php echo $row->period_id; ?>"
                                                data-day="<?php echo $row->day; ?>"
                                                data-from="<?php echo $row->time_from; ?>"
                                                data-to="<?php echo $row->time_to; ?>">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                        </td>
                                        <?php }   ?>
                                    </tr>
                                    <?php } ?>
                                    <!-- Separator Line Between Teachers -->
                                    <tr>
                                        <td colspan="7" style="background:#ccc; height:5px; padding:0;"></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
                <?php } ?>

                <!--/.col (left) -->
                <!-- right column -->

            </div>
            <div class="row">
                <!-- left column -->

                <!-- right column -->
                <div class="col-md-12">

                </div>
                <!--/.col (right) -->
            </div> <!-- /.row -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->
<div class="modal fade" id="edit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Assign Parallel Class</h4>
            </div>

            <div class="modal-body">
                <form id="edit_substitute_form" method="post">

                    <input type="hidden" name="sub_id" id="sub_id">


                    <div class="form-group">
                        <label>Previous substituted teacher</label>
                        <select id="absent_teacher" class="form-control" name="absent_teacher" required disabled>
                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                            <?php
                                    foreach ($teacherlist as $tvalue) {
                                        ?>
                            <option value="<?php echo $tvalue['id'] ?>">
                                <?php echo $tvalue['name'] . " " . $tvalue['surname'] . " (" . $tvalue['employee_id'] . ")"; ?>
                            </option>
                            <?php
                                    }
                                    ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>New Substitute Teacher</label>
                        <select id="sub_teacher" class="form-control" name="sub_teacher" required>
                            <option value=""><?php echo $this->lang->line('select'); ?></option>

                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="edit_substitute">
                            Save
                        </button>
                    </div>
                </form>
            </div>



        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script type="text/javascript">
$(document).on('click', '.assignbtn', function() {



    // alert("hiii");
    let row = $(this).closest('tr');
    let id = $(this).data('id');
    let class_id = $(this).data('class_id');
    let section = $(this).data('section');
    let period_id = $(this).data('period');
    let day = $(this).data('day');
    let staff_id = $(this).data('staff_id');
    let session_id = $(this).data('session_id');
    let time_from = $(this).data('time_from');
    let time_to = $(this).data('time_to');
    let sub_teacher = row.find('.sub_teacher').val();

    if (!sub_teacher) {
        alert("Please select substitute teacher");
        return;
    }
    // alert(time_from + " " + time_to);
    console.log(time_from);

    $.ajax({
        url: "<?php echo base_url()?>admin/teacher/assign_substitute",
        type: "POST",
        dataType: "json",
        data: {
            id: id,
            class_id: class_id,
            section: section,
            period_id: period_id,
            day: day,
            staff_id: staff_id,
            session_id: session_id,
            sub_teacher: sub_teacher,
            time_from: time_from,
            time_to: time_to,

        },
        success: function(data) {
            // alert(data);
            console.log(data);
            if (data.status == "success") {

                toastr.success(data.message);
                setTimeout(function() {
                    location.reload();
                }, 500);
            } else {
                toastr.error("Something went wrong");
            }
        }
    });


});

function getSectionByClass(class_id, section_id) {
    if (class_id != "") {
        $('#section_id').html("");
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
$(document).ready(function() {
    $(document).on('change', '#class_id', function(e) {
        $('#section_id').html("");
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

                $('#section_id').append(div_data);
            }
        });
    });
    var class_id = $('#class_id').val();
    var section_id = '<?php echo set_value('section') ?>';

    getSectionByClass(class_id, section_id);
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
$(document).on('click', '.sub_teacher', function() {

    const selectBox = $(this);

    loadFreeTeachers(selectBox, {
        day: selectBox.data('day'),
        period: selectBox.data('period'),
        from: selectBox.data('from'),
        to: selectBox.data('to')
    });
});


// $(document).on('click', '.sub_teacher', function() {

//     let selectBox = $(this);

//     let day = selectBox.data('day');
//     let period = selectBox.data('period');
//     let from = selectBox.data('from');
//     let to = selectBox.data('to');

//     $.ajax({
//         url: "<?php echo site_url('admin/teacher/getFreeTeachers'); ?>",
//         type: "POST",
//         data: {
//             day: day,
//             period_id: period,
//             time_from: from,
//             time_to: to
//         },
//         dataType: "json",
//         success: function(response) {

//             selectBox.empty();
//             selectBox.append('<option value="">Select</option>');

//             $.each(response, function(i, teacher) {
//                 selectBox.append(
//                     `<option value="${teacher.id}">
//                         ${teacher.name} ${teacher.surname}
//                     </option>`
//                 );
//             });
//         }
//     });
// });

function loadFreeTeachers(selectBox, options = {}) {

    const {
        day = null,
            period = null,
            from = null,
            to = null

    } = options;

    $.ajax({
        url: "<?php echo site_url('admin/teacher/getFreeTeachers'); ?>",
        type: "POST",
        data: {
            day: day,
            period_id: period,
            time_from: from,
            time_to: to
        },
        dataType: "json",
        success: function(response) {

            selectBox.empty();
            selectBox.append('<option value="">Select</option>');

            $.each(response, function(i, teacher) {


                selectBox.append(
                    `<option value="${teacher.id}" >
                        ${teacher.name} ${teacher.surname}
                    </option>`
                );
            });


        }
    });
}


$(document).on('click', '.edit_button', function() {

    let id = $(this).data('id');
    let absent = $(this).data('absent');
    let sub = $(this).data('sub');

    console.log(id, absent, sub);


    $('#sub_id').val(id);
    $('#absent_teacher').val(sub);

    const selectBox = $('#sub_teacher');

    loadFreeTeachers(selectBox, {
        day: $(this).data('day'),
        period: $(this).data('period'),
        from: $(this).data('from'),
        to: $(this).data('to')

    });

    $('#edit').modal('show');
});
$(document).on('submit', '#edit_substitute_form', function(e) {
    e.preventDefault();
    // alert('jasdf');
    $.ajax({
        url: "<?php echo base_url('admin/teacher/edit_substitute'); ?>",
        type: "POST",
        dataType: "json",
        data: $(this).serialize(),
        success: function(res) {
            // alert(res);
            if (res.status == 1) {
                toastr.success(res.message);

                setTimeout(function() {
                    location.reload();
                }, 500);

                $('#edit_substitute_form')[0].reset();
                $('#edit').modal('hide');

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