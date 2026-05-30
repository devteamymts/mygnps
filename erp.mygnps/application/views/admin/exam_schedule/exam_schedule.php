<?php ?>

<div class="content-wrapper" style="min-height: 946px;">

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">

                        <!-- <form role="form" action="<?php echo site_url('admin/exam_schedule') ?>" method="post"> -->

                        <!-- <?php echo $this->customlib->getCSRF(); ?> -->
                        <!-- 
                            <div class="row">
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam') . " " . $this->lang->line('group'); ?></label><small
                                            class="req"> *</small>
                                        <select autofocus="" id="exam_group_idd" name="exam_group_id"
                                            class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($examgrouplist as $ex_group_key => $ex_group_value) {
                                                ?>
                                                <option value="<?php echo $ex_group_value->id ?>" <?php
                                                   if (set_value('exam_group_id') == $ex_group_value->id) {
                                                       echo "selected=selected";
                                                   }
                                                   ?>><?php echo $ex_group_value->name; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_group_id'); ?></span>
                                    </div>
                                </div> -->
                        <!--./col-md-3-->
                        <!-- <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam') ?></label><small class="req">
                                            *</small>
                                        <select id="exam_ids" name="exam_idd" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                    </div>
                                </div> -->
                        <!--./col-md-3-->


                        <!-- <div class="col-sm-12">
                                    <div class="form-group">
                                        <a class="btn btn-primary" id="subjectmarkModal">Create exam schedule</a>
                                        <button type="submit" name="search" value="search_filter"
                                            class="btn btn-primary pull-right btn-sm checkbox-toggle"><i
                                                class="fa fa-search"></i>
                                            <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div> -->
                        <!-- </div> -->
                        <!-- </form> -->
                        <form action="" method="post">
                            <div class="row">
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam') . " " . $this->lang->line('group'); ?></label><small
                                            class="req"> *</small>
                                        <select autofocus="" id="exam_group_id" name="exam_group_id"
                                            class="form-control" required>
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($examgrouplist as $ex_group_key => $ex_group_value) {
                                                ?>
                                                <option value="<?php echo $ex_group_value->id ?>" <?php
                                                   if (set_value('exam_group_id') == $ex_group_value->id) {
                                                       echo "selected=selected";
                                                   }
                                                   ?>><?php echo $ex_group_value->name; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_group_id'); ?></span>
                                    </div>
                                </div><!--./col-md-3-->
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam') ?></label><small class="req">
                                            *</small>
                                        <select id="exam_id" name="exam_id" class="form-control" required>
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                    </div>
                                </div><!--./col-md-3-->
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label>Class</label><small class="req"> *</small>
                                        <select id="class_id" name="class_id" class="form-control" required>
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>

                                            <?php foreach ($classlist as $class) { ?>

                                                <option value="<?= $class['id']; ?>"><?php echo $class['class']; ?></option>
                                            <?php } ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label>Print AdmitCard</label><small class="req"> *</small>
                                        <select name="admit_card_print" id="admit_card_print" class="form-control"
                                            required>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>

                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">



                                <div class="col-sm-12">
                                    <div class="form-group">

                                        <button type="submit" name="" value="" id="myForm"
                                            class="btn btn-primary pull-right btn-sm checkbox-toggle"><i
                                                class="fa fa-search"></i>
                                            <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>

                    <div class="box-body">

                        <div class="box-header ptbnull"></div>
                        <h4 class="box-title box-title"><?php echo $this->lang->line('exam_schedule'); ?></h4>
                        <div class="box-header ptbnull">


                        </div>
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo $this->lang->line('exam_schedule'); ?></div>
                            <table class="table table-hover table-striped table-bordered example" id="subjects_table">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('subject') ?></th>
                                        <th><?php echo $this->lang->line('date') . " " . $this->lang->line('from') ?>
                                        </th>
                                        <!-- <th><?php echo $this->lang->line('start') . " " . $this->lang->line('time'); ?>
                                        </th>
                                        <th><?php echo $this->lang->line('duration') ?></th>
                                        <th><?php echo $this->lang->line('room') . " " . $this->lang->line('no') ?></th>
                                        <th><?php echo $this->lang->line('marks') . " (" . $this->lang->line('max') . ".)"; ?>
                                        </th>
                                        <th><?php echo $this->lang->line('marks') . " (" . $this->lang->line('min') . ".)"; ?>
                                        </th> -->


                                    </tr>
                                </thead>
                                <tbody id="subjects_body"></tbody>

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>



<script type="text/javascript">


    $(document).ready(function () {
        $.extend($.fn.dataTable.defaults, {
            searching: true,
            ordering: true,
            paging: false,
            retrieve: true,
            destroy: true,
            info: false
        });
    });

    var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
    var class_id = '<?php echo set_value('class_id') ?>';
    var section_id = '<?php echo set_value('section_id') ?>';
    var session_id = '<?php echo set_value('session_id') ?>';
    var exam_group_id = '<?php echo set_value('exam_group_id') ?>';
    var exam_id = '<?php echo set_value('exam_id') ?>';
    getSectionByClass(class_id, section_id);


    getExamByExamgroup(exam_group_id, exam_id);
    $(document).on('change', '#exam_group_id', function (e) {
        $('#exam_id').html("");
        var exam_group_id = $(this).val();
        getExamByExamgroup(exam_group_id, 0);
    });



    $(document).on('change', '#class_id', function (e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        getSectionByClass(class_id, 0);
    });

    function getSectionByClass(class_id, section_id) {

        if (class_id !== "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';


            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: { 'class_id': class_id },
                dataType: "json",
                beforeSend: function () {
                    $('#section_id').addClass('dropdownloading');
                },
                success: function (data) {
                    $.each(data, function (i, obj) {
                        var sel = "";
                        if (section_id === obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                },
                complete: function () {
                    $('#section_id').removeClass('dropdownloading');
                }
            });
        }
    }


    function getExamByExamgroup(exam_group_id, exam_id) {


        if (exam_group_id !== "") {
            $('#exam_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';


            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getExamByExamgroup",
                data: { 'exam_group_id': exam_group_id },
                dataType: "json",
                beforeSend: function () {
                    $('#exam_id').addClass('dropdownloading');
                },
                success: function (data) {
                    console.log(data);
                    $.each(data, function (i, obj) {
                        var sel = "";
                        if (exam_id === obj.id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.id + " " + sel + ">" + obj.exam + "</option>";
                    });
                    $('#exam_id').append(div_data);
                },
                complete: function () {
                    $('#exam_id').removeClass('dropdownloading');
                }
            });
        }
    }





    $(document).on('click', '#subjectmarkModal', function () {
        $('#examscheduleModal').modal({
            backdrop: 'static',
            keyboard: false
        }).modal('show');
    });

    $(document).on('click', '#myForm', function (e) {
        e.preventDefault(); // prevent form from submitting (if needed)



        getExamSubjects(); // 👈 call the function when clicked
    });

    function getExamSubjects() {
        var exam_group_id = $('#exam_group_id').val();
        var exam_id = $('#exam_id').val();
        var class_id = $('#class_id').val();

        $.ajax({
            type: 'POST',
            url: baseurl + "admin/examgroup/getSubjectByExamName",
            data: {
                exam_group_id: exam_group_id,
                exam_id: exam_id,
                class_id: class_id
            },
            dataType: 'json',
            success: function (data) {
                console.log('Subjects received:', data);

                // ✅ Handle validation errors first
                if (data.status === false) {

                    // CLEAR PREVIOUS ERRORS
                    $('.text-danger').html("");

                    // SHOW ERRORS
                    if (data.errors.exam_group_id) {
                        $('#exam_group_id').closest('.form-group')
                            .find('.text-danger')
                            .html(data.errors.exam_group_id);
                    }
                    if (data.errors.exam_id) {
                        $('#exam_id').closest('.form-group')
                            .find('.text-danger')
                            .html(data.errors.exam_id);
                    }
                    if (data.errors.class_id) {
                        $('#class_id').closest('.form-group')
                            .find('.text-danger')
                            .html(data.errors.class_id);
                    }

                    return; // ⛔ stop processing subjects
                }

                let tbody = '';
                if (data.subjects && data.subjects.length > 0) {
                    let tbody = '';
                    data.subjects.forEach(sub => {
                        tbody += `
        <tr data-subject-id="${sub.sub_id}"  data-id="${sub.id}">
                <td>${sub.subject_name}</td>
                <td><input type="date" class="form-control " id="exam_date" value="${sub.exam_date}" ></td>
              
            </tr>
        `;
                    });

                    // Inject table rows
                    $('#subjects_body').html(tbody);

                    // Inject Save button **after the table** (outside tbody)
                    if (!$('#save_schedule').length) { // only add once
                        $('#subjects_table').after('<button class="btn btn-success mt-5 " id="save_schedule" >Save Schedule</button>');

                    }

                } else {
                    $('#subjects_body').html(`<tr><td colspan="7" class="text-center text-danger">No subjects found for this exam</td></tr>`);
                }

                // ✅ Inject the built rows into the table body

            },
            error: function (xhr, status, error) {
                console.error('Error fetching subjects:', error);
                alert("Error occurred. Please try again.");
            }
        });
    }



    $(document).on('click', '#save_schedule', function (e) {
        e.preventDefault();

        let isValid = true;
        let errorMessage = '';
        let scheduleData = [];

        $('#subjects_body tr').each(function (index) {
            let subject_name = $(this).find('td:first').text().trim();
            let subject_id = $(this).data('subject-id');
            let id = $(this).data('id');
            let date = $(this).find('#exam_date').val();
            // let start_time = $(this).find('.start_time').val();
            // let duration = $(this).find('.duration').val();
            // let room_no = $(this).find('.room_no').val();
            // let max_marks = $(this).find('.max_marks').val();
            // let min_marks = $(this).find('.min_marks').val();

            // 🔹 Validate required fields
            if (!date) {
                isValid = false;

                // Highlight missing fields
                // $(this).find('input').each(function () {
                //     if (!$(this).val()) {
                //         $(this).css('border', '2px solid red');
                //     } else {
                //         $(this).css('border', '');
                //     }
                // });
                $(this).find('#exam_date').css('border', '2px solid red');

                errorMessage = `⚠️ Please fill date field for subject: "${subject_name}".`;
                return false; // stop loop
            } else {
                // Reset border if valid
                $(this).find('input').css('border', '');
            }

            let exam_group_id = $('#exam_group_id').val();
            let exam_id = $('#exam_id').val();
            let class_id = $('#class_id').val();
            let admit_card_print = $('#admit_card_print').val();

            scheduleData.push({
                id,
                subject_id,
                date,

                exam_group_id,
                exam_id,
                class_id,
                admit_card_print,
            });
        });

        // 🔹 Show validation message if invalid
        if (!isValid) {
            alert(errorMessage);
            return false;
        }

        // ✅ If valid, proceed with AJAX save
        $.ajax({
            type: 'POST',
            url: baseurl + "admin/examgroup/saveExamSchedule",
            data: { schedule: scheduleData },
            dataType: 'json',
            success: function (res) {
                console.log(res);

                if (res.status === 'success') {
                    if (!res.updated || res.updated.length === 0) {
                        alert('✅ Exam schedule saved successfully!');
                    } else {
                        alert('✅ Exam schedule updated successfully!');
                    }
                    $('#myForm').trigger('reset');
                } else {
                    alert('❌ Failed to save exam schedule.');
                }
            },
            error: function (xhr, status, error) {
                console.error('Error saving schedule:', error);
                alert('❌ Server error. Please try again.');
            },
        });
    });

</script>