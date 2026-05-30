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
    <style>
        .form-group {
            margin-bottom: 60px !important;
        }

        .box-body {
            /* margin-top: 40px !important; */
            padding: 45px;

        }

        .box-header {

            background: #a7a7b8;
        }
    </style>


</head>
<div class="container">
    <div class="" style="">
        <section class="content-header">
            <h1>
                <i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?>
                <small><?php echo $this->lang->line('student_fee1'); ?></small>
            </h1>
        </section>
        <!-- Main content -->
        <section class="content" style="padding-top: 40px;">
            <div class="row">
                <div class="col-md-6 col-md-offset-3"> <!-- CENTER FORM -->

                    <div class="box box-primary">

                        <!-- MAIN TITLE -->
                        <div class="box-header text-center">
                            <h3 class="text-danger"><strong>Print Admit Cards</strong></h3>
                        </div>

                        <!-- SUB TITLE -->


                        <div class="box-body">

                            <!-- FORM START -->
                            <form action="<?php echo base_url('welcome/admitcard'); ?>" method="post"
                                id="admitCardForm">

                                <?php echo $this->customlib->getCSRF(); ?>

                                <!-- ADMISSION NUMBER -->
                                <div class="form-group">
                                    <label>Admission Number <small class="req">*</small></label>
                                    <input type="text" name="admission_number"
                                        placeholder="Admission Number (e.g. 1234)" class="form-control"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                        value="<?php echo set_value('admission_number'); ?>">
                                    <span class="text-danger"><?php echo form_error('admission_number'); ?></span>
                                </div>

                                <!-- DATE OF BIRTH -->
                                <div class="form-group">
                                    <label>Date of Birth <small class="req">*</small></label>
                                    <input type="date" name="dob" class="form-control" value="<?= set_value('dob'); ?>">
                                    <span class="text-danger"><?php echo form_error('dob'); ?></span>
                                </div>

                                <!-- SEARCH BUTTON -->
                                <div class="form-group text-center">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary">
                                        <i class="fa fa-search"></i>
                                        <?php echo $this->lang->line('search'); ?>
                                    </button>
                                </div>

                            </form>
                            <!-- FORM END -->

                            <!-- ERROR MESSAGE -->
                            <?php if (isset($error)) { ?>
                                <div class="alert alert-danger text-center">
                                    <strong><?php echo $error; ?></strong>
                                </div>
                            <?php } ?>

                        </div> <!-- /.box-body -->

                        <!-- FEES DUE CASE -->
                        <?php if (!empty($fees_due) && isset($fees_due['message'])): ?>
                            <div class="alert alert-danger text-center">
                                <strong><?php echo $fees_due['message']; ?></strong><br>
                                <?php if (!empty($fees_due['details']->balance)): ?>
                                    <small>Outstanding Amount:
                                        ₹<?php echo number_format($fees_due['details']->balance, 2); ?></small>
                                <?php endif; ?>
                            </div>

                            <!-- STUDENT LIST FOUND -->
                        <?php elseif (!empty($studentList)): ?>
                            <div class="alert alert-success text-center">
                                <strong>Student found. Proceed to print admit card.</strong>
                            </div>

                            <!-- TC CASE -->
                        <?php else: ?>
                            <?php if (isset($tc)) { ?>
                                <div class="alert alert-warning text-center">
                                    <?php echo $tc; ?>
                                </div>
                            <?php } ?>
                        <?php endif; ?>

                    </div> <!-- /.box -->

                </div> <!-- /.col -->
            </div> <!-- /.row -->
        </section>

        <?php if ($this->session->flashdata('msg_error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('msg_error'); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('msg_success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('msg_success'); ?>
            </div>
        <?php endif; ?>

        <div class="modal fade" id="parentConfirmModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Confirm Student Details</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">

                        <div class="row">
                            <div class="col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-8 col-sm-offset-2">
                                <div class="panel panel-primary">
                                    <div class="panel-heading text-center">
                                        <h4 class="panel-title">Generate Admit Card</h4>
                                    </div>

                                    <div class="panel-body">

                                        <form action="<?php echo base_url('welcome/website_printCard') ?>" method="POST"
                                            id="printCard">

                                            <!-- Student Info -->
                                            <div class="form-group">
                                                <p><strong>Student Name:</strong>
                                                    <?= $student_details[0]['firstname'] . ' ' . $student_details[0]['lastname']; ?>
                                                </p>
                                                <p><strong>Admission Number:</strong>
                                                    <?= $student_details[0]['admission_no']; ?></p>
                                                <p><strong>Date of Birth:</strong> <?= $student_details[0]['dob']; ?>
                                                </p>
                                                <p><strong>Father Name:</strong>
                                                    <?= $student_details[0]['father_name']; ?></p>
                                                <p><strong>Class & Section:</strong>
                                                    <?= $student_details[0]['class_name']; ?> -
                                                    <?= $student_details[0]['section_name']; ?>
                                                </p>
                                            </div>

                                            <!-- Select Exam -->
                                          <?php  if(!empty($exams_list)){ ?>
                                            <div class="form-group">
                                                <label>Select Exam</label>
                                                <select name="exam_id" class="form-control" required>
                                                    <option value="">Select Exam</option>

                                                    <?php
                                                   
                                                        foreach ($exams_list as $exams) { ?>
                                                        <option value="<?php echo $exams['exam_id']; ?>">
                                                            <?php echo $exams['exam_name']; ?>
                                                        </option>
                                                    <?php } 
                                                    ?>
                                                  
                                                        

                                                </select>
                                            </div>
                                            <?php          }else{?>
                                                <p class="text-danger 
                                                " style="text-align:center">Not Schedule The Exams</p>

                                        <?php    } ?>

                                            <!-- Hidden Fields -->
                                            <input type="hidden" name="class_id"
                                                value="<?= $student_details[0]['class_id']; ?>">
                                            <input type="hidden" name="exam_group_id"
                                                value="<?php if(!empty($exams_list)){echo $exams_list[0]['exam_group_id']; }else{
                                                    }?>">

                                            <input type="hidden" name="student_session_id"
                                                value="<?= $student_details[0]['student_session_id']; ?>">
                                            <input type="hidden" name="student_id"
                                                value="<?= $student_details[0]['student_id']; ?>">
                                                <?php if(!empty($exams_list)){?>
                                            <p class="text-danger" style="margin-top:15px;">
                                                If these details are correct, click confirm to generate the admit card.
                                            </p>

                                            <button type="submit" class="btn btn-success btn-block">
                                                Confirm & Generate Admit Card
                                            </button>
                                            <?php } ?>

                                        </form>

                                    </div>
                                </div>

                            </div>
                        </div>


                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
<?php if (!empty($show_student_confirm)): ?>
    <script>
        $(document).ready(function () {
            $("#parentConfirmModal").modal("show");
        });
    </script>
<?php endif; ?>




<script>

    function getSectionByClass(class_id, section_id) {

        if (class_id != "") {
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
                        if (section_id == obj.section_id) {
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

        if (exam_group_id != "") {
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
                    $.each(data, function (i, obj) {
                        var sel = "";
                        if (exam_id == obj.id) {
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


    $(document).on('click', '#select_all', function () {
        $(this).closest('table').find('td input:checkbox').prop('checked', this.checked);
    });

    function GetStudentDetails() {
        var admission_number = $('#admission_number').val();
        var dob = $('#dob').val();
        // alert(admission_number);
        $.ajax({
            type: "POST",
            url: base_url + "admin/examgroup/getStudentDataForWebsiteAdmitcard",
            data: { 'exam_group_id': exam_group_id },
            dataType: "json",
            beforeSend: function () {
                $('#exam_id').addClass('dropdownloading');
            },
            success: function (data) {
                $.each(data, function (i, obj) {
                    var sel = "";
                    if (exam_id == obj.id) {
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

</script>


<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script type="text/javascript">
    $(document).on('submit', 'form#printCard', function (e) {
        e.preventDefault();
        var form = $(this);
        var submit_button = form.find(':submit');
        var formdata = form.serialize();
   

        $.ajax({
            type: "POST",
            url: form.attr('action'),
            data: formdata,
            dataType: "json",
            beforeSend: function () {
                submit_button.prop('disabled', true).text('Processing...');
            },
            success: function (response) {
            
                if (response.status == 0) {
                    if (response.payment_links) {
                        // Take the first payment link (example)
                        let firstType = Object.keys(response.payment_links)[0];
                        let firstLink = response.payment_links[firstType];

                        Swal.fire({
                            icon: 'warning',
                            title: 'Cannot Generate Admit Card',
                            html: response.error + `<br><p>${firstType}</p>`,
                            showCancelButton: true,
                            confirmButtonText: 'Pay Now',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Open the payment link
                                window.open(firstLink, '_blank');
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Cannot Generate Admit Card',
                            text: response.error,
                            confirmButtonText: 'OK'
                        });
                    }
                    return;
                }

                if (response.status == 1) {
                    printPopup(response.page);
                    return;
                }

                alert("Unexpected response from server.");
            },
            complete: function () {
                submit_button.prop('disabled', false).text('Confirm & Generate Admit Card');
            },
            error: function () {
                alert("Error occurred. Please try again.");
            }
        });
    });

    function printPopup(content) {
    const printWindow = window.open('', '_blank');

    if (!printWindow) {
        alert('Please allow popups to print');
        return;
    }

    printWindow.document.open();
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Print Admit Card</title>
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                @media print {
                    body {
                        margin: 0;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                }
            </style>
        </head>
        <body>
            ${content}
            <script>
                window.onload = function() {
                    window.print();
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}


</script>