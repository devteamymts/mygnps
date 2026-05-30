<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
    /*REQUIRED*/
    .carousel-row {
        margin-bottom: 10px;
    }

    .slide-row {
        padding: 0;
        background-color: #ffffff;
        min-height: 150px;
        border: 1px solid #e7e7e7;
        overflow: hidden;
        height: auto;
        position: relative;
    }

    .slide-carousel {
        width: 20%;
        float: left;
        display: inline-block;
    }

    .slide-carousel .carousel-indicators {
        margin-bottom: 0;
        bottom: 0;
        background: rgba(0, 0, 0, .5);
    }

    .slide-carousel .carousel-indicators li {
        border-radius: 0;
        width: 20px;
        height: 6px;
    }

    .slide-carousel .carousel-indicators .active {
        margin: 1px;
    }

    .slide-content {
        position: absolute;
        top: 0;
        left: 20%;
        display: block;
        float: left;
        width: 80%;
        max-height: 76%;
        padding: 1.5% 2% 2% 2%;
        overflow-y: auto;
    }

    .slide-content h4 {
        margin-bottom: 3px;
        margin-top: 0;
    }

    .slide-footer {
        position: absolute;
        bottom: 0;
        left: 20%;
        width: 78%;
        height: 20%;
        margin: 1%;
    }

    /* Scrollbars */
    .slide-content::-webkit-scrollbar {
        width: 5px;
    }

    .slide-content::-webkit-scrollbar-thumb:vertical {
        margin: 5px;
        background-color: #999;
        -webkit-border-radius: 5px;
    }

    .slide-content::-webkit-scrollbar-button:start:decrement,
    .slide-content::-webkit-scrollbar-button:end:increment {
        height: 5px;
        display: block;
    }
</style>

<div class="content-wrapper" style="min-height: 946px;">

    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_studentinformation'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form role="form" action="<?php echo site_url('student/idcardreport') ?>" method="post"
                            class="">
                            <div class="row">

                                <?php echo $this->customlib->getCSRF(); ?>

                                <div class="col-sm-4 col-md-4">
                                    <div class="form-group">
                                        <label>From Date</label><small class="req"> *</small>
                                        <input type="date" id="from_date" name="from_date" class="form-control" required
                                            value="<?php echo set_value('from_date'); ?>">
                                        <span class="text-danger"><?php echo form_error('from_date'); ?></span>
                                    </div>
                                </div>

                                <div class="col-sm-4 col-md-4">
                                    <div class="form-group">
                                        <label>To Date</label><small class="req"> *</small>
                                        <input type="date" id="to_date" name="to_date" class="form-control" required
                                            value="<?php echo set_value('to_date') ; ?>">
                                        <span class="text-danger"><?php echo form_error('to_date'); ?></span>
                                    </div>
                                </div>

                                <div class="col-sm-4 col-md-4">
                                    <div class="form-group">
                                        <label>Select</label><small class="req"> *</small>
                                       <select name="search_value" id="" class="form-control">
                                        <option value="">Select</option>
                                        <option value="student" <?php echo (set_value('search_value') == 'student') ? 'selected' : ''; ?>>Student</option>
                                        <option value="staff" <?php echo (set_value('search_value') == 'staff') ? 'selected' : ''; ?>>Staff</option>
                                       </select>
                                        <span class="text-danger"><?php echo form_error('search_value'); ?></span>
                                    </div>
                                </div>



                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" name="search" value="search_filter"
                                            class="btn btn-primary btn-sm checkbox-toggle pull-right"><i
                                                class="fa fa-search"></i>
                                            <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div>
                            <!--./row-->
                        </form>
                    </div>
                    <!--./box-body-->

                    <div class="">
                        <div class="box-header ptbnull"></div>
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-users"></i>
                                <?php echo form_error('student'); ?>Id Card Report
                            </h3>
                        </div>
                        <div class="box-body">
                            <label>
                                <input type="checkbox" id="select_all"> Select All
                            </label>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th>SI.NO</th>
                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                        <th><?php echo $this->lang->line('student_name'); ?></th>
                                        <th><?php echo $this->lang->line('class') . " (" . $this->lang->line('section') . ")"; ?>
                                        </th>
                                        <th>created at</th>
                                        <th>recieved at</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($resultlist)) { ?>
                                        <?php
                                    } else {
                                        $count = 1;
                                        foreach ($resultlist as $student) {
                                            ?>
                                            <tr>
                                                <td><?php echo $count; ?></td>
                                                <td><?php echo $student['admission_no']; ?></td>
                                                <td>
                                                    <a
                                                        href="<?php echo base_url(); ?>student/view/<?php echo (isset($student['id'])?$student['id']:$student['staff_id']) ?>">
                                                        <div><?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td><?php if(!empty($student['class'])){echo $student['class'] . " (" . $student["section"] . ")" ; }else{
                                                    '';
                                                } ?></td>
                                                <td><?php echo date('Y-m-d', strtotime($student['created_at'])); ?></td>

                                                <td>
                                                    <?php
                                                    if (!empty($student['received_at'])) {
                                                        echo date('Y-m-d', strtotime($student['received_at']));
                                                    } else {
                                                        echo '';
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <input type="checkbox" class="receive" value="<?php echo $student['id']; ?>"
                                                        <?php echo ($student['id_status'] == 1) ? 'checked disabled' : ''; ?>>

                                                </td>
                                            </tr>
                                            <?php
                                            $count++;
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                <!--./box box-primary-->
            </div>
            <!--./col-md-12-->
        </div>





</div>
</section>
</div>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script type="text/javascript">
    // $(document).on('change', '#select_all', function() {
    //     // Get the state of the "Select All" checkbox
    //     var isChecked = $(this).prop('checked');

    //     // Set the state for all the individual checkboxes
    //     $('.receive').prop('checked', isChecked);

    //     // Optional: Trigger the change event for each checkbox if needed (for AJAX updates)
    //     if (isChecked) {
    //         $('.receive').each(function() {
    //             var student_id = $(this).val();
    //             updateStatus(student_id, 1); // 1 = checked status
    //         });
    //     } else {
    //         $('.receive').each(function() {
    //             var student_id = $(this).val();
    //             updateStatus(student_id, 0); // 0 = unchecked status
    //         });
    //     }
    // });

    // // Update status of a specific student using AJAX
    // function updateStatus(student_id, status) {
    //     $.ajax({
    //         url: "<?php echo base_url('student/update_idcard_status'); ?>",
    //         type: "POST",
    //         dataType: "json",
    //         data: {
    //             id: student_id,
    //             status: status
    //         },
    //         success: function(data) {
    //             console.log(data); // For debugging
    //             if (data.status === "success") {
    //                 toastr.success(data.message); // Show success message from PHP
    //             } else {
    //                 toastr.error(data.message); // Show error message from PHP
    //             }
    //         },
    //         error: function(xhr, status, error) {
    //             toastr.error('An error occurred while updating!');
    //             console.log(error);
    //         }
    //     });
    // }

    // // Individual checkbox change (for AJAX updates)
    // $(document).on('change', '.receive', function() {
    //     var student_id = $(this).val();
    //     var new_status = $(this).is(':checked') ? 1 : 0;
    //     updateStatus(student_id, new_status);
    // });


    // function getSectionByClass(class_id, section_id) {
    //     if (class_id != "" && section_id != "") {
    //         $('#section_id').html("");
    //         var base_url = '<?php echo base_url() ?>';
    //         var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
    //         $.ajax({
    //             type: "GET",
    //             url: base_url + "sections/getByClass",
    //             data: {
    //                 'class_id': class_id
    //             },
    //             dataType: "json",
    //             success: function(data) {
    //                 $.each(data, function(i, obj) {
    //                     var sel = "";
    //                     if (section_id == obj.section_id) {
    //                         sel = "selected";
    //                     }
    //                     div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section +
    //                         "</option>";
    //                 });
    //                 $('#section_id').append(div_data);
    //             }
    //         });
    //     }
    // }

    // $(document).ready(function() {
    //     var class_id = $('#class_id').val();
    //     var section_id = '<?php echo set_value('section_id') ?>';
    //     getSectionByClass(class_id, section_id);
    //     $(document).on('change', '#class_id', function(e) {
    //         $('#section_id').html("");
    //         var class_id = $(this).val();
    //         var base_url = '<?php echo base_url() ?>';
    //         var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
    //         $.ajax({
    //             type: "GET",
    //             url: base_url + "sections/getByClass",
    //             data: {
    //                 'class_id': class_id
    //             },
    //             dataType: "json",
    //             success: function(data) {
    //                 $.each(data, function(i, obj) {
    //                     div_data += "<option value=" + obj.section_id + ">" + obj
    //                         .section + "</option>";
    //                 });
    //                 $('#section_id').append(div_data);
    //             }
    //         });
    //     });
    // });

    var isBulkUpdate = false;

    $(document).on('change', '#select_all', function () {

        isBulkUpdate = true;

        var isChecked = $(this).prop('checked');
        var status = isChecked ? 1 : 0;
        var updated = false;

        $('.receive:not(:disabled)').each(function () {

            if ($(this).prop('checked') === isChecked) return;

            $(this).prop('checked', isChecked);
            updateStatus($(this).val(), status);
            updated = true;
        });

        isBulkUpdate = false;

        //  TOASTR MUST BE HERE (outside loop)
        if (updated) {
            showToastMessage(); // single toastr
        }
    });




    // Update status of a specific student using AJAX
    function updateStatus(student_id, status) {
        $.ajax({
            url: "<?php echo base_url('student/update_idcard_status'); ?>",
            type: "POST",
            dataType: "json",
            data: {
                id: student_id,
                status: status,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function (res) {

            },
            error: function (xhr) {
                toastr.error('AJAX error occurred');
                console.log(xhr.responseText);
            }
        });
    }


    // Show a single toastr message after all updates are done
    function showToastMessage() {
        toastr.success('Id card status updated successfully for all selected students.');
        setTimeout(function () {
            location.reload();
        }, 1000);
    }

    function showToastMessage_single() {
        toastr.success('Id card status updated successfully.');
        setTimeout(function () {
            location.reload();
        }, 1000);
    }

    // Handle individual checkbox change
    $(document).on('change', '.receive', function () {

        if (isBulkUpdate) {
            return; //  no toaster during Select All
        }

        var student_id = $(this).val();
        var status = this.checked ? 1 : 0;

        updateStatus(student_id, status);
        showToastMessage_single(); //  toaster only for single update
    });
</script>