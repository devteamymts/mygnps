<?php
// Example object (replace with your actual data from DB)
$guest_data = $this->session->userdata('source');

$amount_detail = json_decode($studentfee->amount_detail, true);
// print_r($studentfee);die;
$payment = reset($amount_detail); // get first payment
$student_data = $this->session->userdata('student_data');


date_default_timezone_set($settinglist[0]['timezone']);
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="content-wrapper"
    style="min-height:100vh; display:flex; align-items:center; justify-content:center; background:#f4f6f9; font-family:Arial, sans-serif; padding:20px; box-sizing:border-box;">
    <section class="invoice"
        style="background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); max-width:600px; width:100%; padding:30px;">

        <!-- Header -->
        <div style="text-align:center; margin-bottom:20px;">
            <h1
                style="font-size:26px; color:#333; margin:0 0 10px; display:flex; align-items:center; justify-content:center;">
                <i class="fa fa-money" style="color:#28a745; margin-right:10px;"></i> Payment Receipt
            </h1>
            <p style="color:#666; margin:0; font-size:14px;"><?php echo $studentfee->created_at ?></p>
        </div>

        <!-- Success Alert -->
        <div
            style="background:#d4edda; border:1px solid #c3e6cb; color:#155724; padding:15px 20px; border-radius:8px; margin-bottom:20px; text-align:center;">
            <h4 style="margin:0 0 10px; font-size:20px; display:flex; align-items:center; justify-content:center;">
                <i class="fa fa-check" style="margin-right:8px; color:#28a745;"></i> Success
            </h4>
            <p style="margin:0; font-size:16px;">Thank you for your payment.</p>
        </div>

        <!-- Student Info -->
        <div style="margin-bottom:20px;">
            <h3 style="font-size:18px; color:#333; border-bottom:1px solid #eee; padding-bottom:6px;">Student Details
            </h3>
            <p style="margin:6px 0; font-size:15px;"><strong>Name:</strong>
                <?php echo $studentfee->firstname . " " . $studentfee->lastname; ?></p>
            <p style="margin:6px 0; font-size:15px;"><strong>Admission No:</strong>
                <?php echo $studentfee->admission_no; ?></p>
            <p style="margin:6px 0; font-size:15px;"><strong>Class/Section:</strong>
                <?php echo $studentfee->class . " - " . $studentfee->section; ?></p>
        </div>

        <!-- Payment Info -->
        <div>
            <h3 style="font-size:18px; color:#333; border-bottom:1px solid #eee; padding-bottom:6px;">Payment Details
            </h3>
            <p style="margin:6px 0; font-size:15px;"><strong>Fee Group:</strong> <?php echo $studentfee->name; ?>
                (<?php echo $studentfee->type; ?>)</p>
            <p style="margin:6px 0; font-size:15px;"><strong>Amount Paid:</strong>
                ₹<?php echo number_format($studentfee_detail->amount, 2); ?></p>
            <p style="margin:6px 0; font-size:15px;"><strong>Payment Mode:</strong>
                <?php echo $studentfee_detail->payment_mode; ?></p>
            <p style="margin:6px 0; font-size:15px;"><strong>Transaction ID:</strong>
                <?php echo $studentfee_detail->description; ?></p>
            <p style="margin:6px 0; font-size:15px;"><strong>Invoice No:</strong>
                <?php echo $studentfee_detail->inv_no; ?></p>
        </div>

        <!-- Button -->
        <div style="margin-top:30px; text-align:center;">
            <a href="#"
                style="display:inline-block; background:#28a745; color:#fff; padding:12px 24px; font-size:16px; border-radius:6px; text-decoration:none; transition:background 0.3s;"
                class="btn btn-sm btn-info printSelected"
                data-student_fees_master_id="<?= $studentfee->student_fees_master_id; ?>"
                data-fee_group_fee_type_id="<?= $studentfee->fee_groups_feetype_id ?>"
                data-fee_session_group_id="<?= $studentfee->fee_session_group_id ?>">
                <i class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?>
            </a>
        </div>
        <?php if (isset($guest_data) && !empty($guest_data)) { ?>
            <div style="margin-top:30px; text-align:center;">
                Now you Can Generate the admitcard -
                <a href="<?php echo base_url('welcome/admitcard') ?>">
                     Go to Admitcard
                </a>
            </div>
        <?php } ?>



    </section>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click', '.printSelected', function (e) {
            e.preventDefault();

            var array_to_print = [];

            var fee_session_group_id = $(this).data('fee_session_group_id');
            var fee_master_id = $(this).data('student_fees_master_id');
            var fee_groups_feetype_id = $(this).data('fee_group_fee_type_id');
            // alert(fee_master_id);
            if (fee_session_group_id && fee_master_id && fee_groups_feetype_id) {
                array_to_print.push({
                    fee_session_group_id: fee_session_group_id,
                    fee_master_id: fee_master_id,
                    fee_groups_feetype_id: fee_groups_feetype_id
                });
            }
            //  alert(array_to_print); 


            $.ajax({
                url: '<?php echo site_url("welcome/printFeesByGroupArray") ?>',
                type: 'post',
                data: {
                    'data': JSON.stringify(array_to_print)
                },
                success: function (response) {
                    // console.log(response);
                    Popup(response);
                }
            });

        });
    });
    var base_url = '<?php echo base_url() ?>';
    function Popup(data, winload = false) {
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({
            "position": "absolute",
            "top": "-1000000px"
        });
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0]
            .contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html>');
        frameDoc.document.write('<head>');
        frameDoc.document.write('<title></title>');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/bootstrap/css/bootstrap.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/font-awesome.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/ionicons.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/AdminLTE.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/skins/_all-skins.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/iCheck/flat/blue.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/morris/morris.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url +
            'backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url +
            'backend/plugins/datepicker/datepicker3.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url +
            'backend/plugins/daterangepicker/daterangepicker-bs3.css">');
        frameDoc.document.write('</head>');
        frameDoc.document.write('<body>');
        frameDoc.document.write(data);
        frameDoc.document.write('</body>');
        frameDoc.document.write('</html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
            if (winload) {
                window.location.reload(true);
            }
        }, 500);


        return true;
    }
</script>