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
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .container {
            width: 600px;
            margin: 30px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 6px;
        }

        h2 {
            text-align: center;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }

        .btn {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: #0a7cff;
            color: #fff;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }

        .note {
            font-size: 13px;
            color: #555;
            margin-top: 15px;
        }
    </style>


</head>
<div class="container">

    <div style="background:#eaf5ff; padding:18px; border-left:5px solid #0a7cff; margin-bottom:20px; border-radius:6px; font-family:Arial, sans-serif;">
        <strong style="font-size:16px;">Admission Submission Status</strong>

        <ul style="margin-top:12px; line-height:1.7;">
            <li>The student admission details have already been successfully submitted.</li>
            <li>No further action is required at this time.</li>
        </ul>

        <p style="margin-top:12px; font-size:14px; color:#333;">
            Thank you for your cooperation and prompt response. Your support helps us ensure accurate records and a smooth admission process for your child.
        </p>

        <p style="margin-top:8px; font-size:13px; color:#555;">
            If you require any changes or have questions, please contact the school administration.
        </p>
    </div>

</div>
