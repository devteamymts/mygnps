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
    
        .container { 
            max-width: 900px; 
            margin: auto;
            font-family: Arial; 
            margin-top: 80px;
            }

        .alert-box {
            background: #eaf5ff;
            padding: 15px;
            border-left: 5px solid #0a7cff;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-box h5 { margin-bottom: 10px; }

        .alert-box ul { padding-left: 18px; }

        .alert-box .note { font-size: 14px; color: #333; margin-top: 10px; }

        .card {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
            margin-left: 105px;
        }

        .label {
            width: 40%;
            font-weight: bold;
            color: #333;
            font-size: 10px;
        }

        .value {
            width: 60%;
            color: #555;
            font-size: 10px;
        }

        @media(max-width:600px) {
            .label, .value {
                width: 100%;
            }
            .label {
                margin-top: 8px;
            }
        }
        .card {
    background: #fff;
    border-radius: 10px;
    padding: 20px 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    max-width: 750px;
    margin: 20px auto;
    font-family: Arial, sans-serif;
}

.card h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* Table Styling */
.table {
    width: 100%;
    border-collapse: collapse;
}

.table tr {
    border-bottom: 1px solid #eee;
}

.table th {
    text-align: left;
    padding: 10px;
    width: 40%;
    color: #555;
    background: #f8f9fa;
}

.table td {
    padding: 10px;
    color: #222;
    font-weight: 500;
}

/* Highlight important */
.highlight {
    font-weight: bold;
    color: #0a58ca;
}

/* Mobile Responsive */
@media (max-width: 600px) {
    .table th, .table td {
        display: block;
        width: 100%;
    }

    .table tr {
        margin-bottom: 10px;
        display: block;
        border-bottom: 2px solid #ddd;
    }

    .table th {
        background: none;
        padding-bottom: 2px;
    }

    .table td {
        padding-top: 0;
    }
}

    </style>


</head>


<div class="container">

    <div class="alert-box">
        <h4>Important Notice for Parents</h4>
        <p>
    Please review your child's admission details carefully. If you find any errors or require any modifications, kindly contact the school management at 
    <strong>+91 9165609333</strong>.
</p>
        <p class="note">Thank you for your cooperation.</p>
    </div>

  
<div class="card">
    <h2>Student Admission Details</h2>

    <table class="table">
        <tr>
            <th>First Name</th>
            <td><?php echo $student['firstname']; ?></td>
        </tr>
        <tr>
            <th>Last Name</th>
            <td><?php echo $student['lastname']; ?></td>
        </tr>
        <tr>
            <th>Admission No</th>
            <td class="highlight"><?php echo $student['admission_no']; ?></td>
        </tr>
        <tr>
            <th>Aadhar Number</th>
            <td>
                <?php echo ($student['adhar_no']) ? 'XXXX-XXXX-' . substr($student['adhar_no'], -4) : '-'; ?>
            </td>
        </tr>
        <tr>
            <th>Samagra Number</th>
            <td><?php echo ($student['samagra_id']) ? $student['samagra_id'] : '-'; ?></td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td><?php echo $student['dob']; ?></td>
        </tr>
        <tr>
            <th>Class</th>
            <td><?php echo $student['class']; ?></td>
        </tr>
        <tr>
            <th>Section</th>
            <td><?php echo $student['section']; ?></td>
        </tr>
        <tr>
            <th>House</th>
            <td><?php echo ($student['house_name'])?$student['house_name']:'-'; ?></td>
        </tr>
        <tr>
            <th>Father Name</th>
            <td><?php echo $student['father_name']; ?></td>
        </tr>
        <tr>
            <th>Mother Name</th>
            <td><?php echo $student['mother_name']; ?></td>
        </tr>
        <tr>
            <th>Father Mobile</th>
            <td><?php echo $student['father_phone']; ?></td>
        </tr>
        <tr>
            <th>Mother Mobile</th>
            <td><?php echo $student['mother_phone']; ?></td>
        </tr>
      
        <tr>
            <th>Address</th>
            <td><?php echo ($student['current_address_line1'])?$student['current_address_line1']:'-'; ?></td>
        </tr>
    </table>
</div>


</div>
<script>
    $('#class').on("click", function () {
        // Show message
        $('#class-error').text('Read only');

        // Add red border
        // $('#class').css('border', '2px solid red');

        // Make field read-only
        $('#class').prop('readonly', true);
    });
    $('#section').on("click", function () {
        // Show message
        $('#section-error').text('Read only');

        // Add red border
        // $('#section').css('border', '2px solid red');

        // Make field read-only
        $('#section').prop('readonly', true);
    });
    $('#admission-no').on("click", function () {
        // Show message
        $('#admission-error').text('Read only');

        // Add red border
        // $('#admission-no').css('border', '2px solid red');

        // Make field read-only
        $('#admission-no').prop('readonly', true);
    });
</script>