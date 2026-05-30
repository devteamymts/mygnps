<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#424242" />
    <title>School Management System</title>
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/style-main.css">
    <style>
        /* Container and general page styles */

        /* Container for columns */
        .col {
            display: flex;
            flex-direction: column;
            gap: 16px;
            flex: 1;
            /* equal width columns */
            padding: 0 10px;
        }

        /* Styling for rows */
        .row-6,
        .row-8 {
            display: flex;
            flex-direction: column;
        }

        button.btn.btn-info {
            background: #4463ce;
        }

        .row-6 label,
        .row-8 label {
            font-weight: 600;
            color: #4848d1;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .row-6 span,
        .row-8 span {
            font-size: 16px;
            color: #222;
        }

        /* Wrapper to hold all columns side by side */
        .student-info-wrapper {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            /* wrap on smaller screens */
            margin-bottom: 30px;
        }

        /* For the lone Admission Number div, style similarly */
        .student-info-wrapper>div:not(.col) {
            flex-basis: 100%;
            padding: 0 10px;
        }

        .student-info-wrapper>div:not(.col) label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .student-info-wrapper>div:not(.col) span {
            font-size: 16px;
            color: #222;
        }

        .invtext {
            background-color: #559a6d;
            font-size: 21px;
            transition: background-color 0.3s, font-size 0.3s;
            /* Smooth transition */
        }

        .invtext:hover {
            background-color: #417d56;
            /* Darker green on hover */
            font-size: 23px;
            /* Slightly larger on hover */
        }

        th.head {
            background: antiquewhite;
        }

        .paymentbg {
            padding: 20px;
        }

        /* Responsive: stack columns vertically on small screens */
        @media (max-width: 600px) {
            .student-info-wrapper {
                flex-direction: column;
                gap: 20px;
            }

            .col {
                padding: 0;
            }
        }
    </style>
</head>

<body style="background: #ededed;">
    <div class="container">
        <div class="row">
            <div class="paddtop20">
                <div class="col-md-8 col-md-offset-2 text-center">

                    <!-- <img src="<?php echo base_url('uploads/school_content/logo/' . $setting[0]['image']); ?>"> -->

                </div>
                <?php echo validation_errors(); ?>
                <div class="col-md-6 col-md-offset-3 mt20">
                    <div class="paymentbg">
                        <div class="invtext"><?php echo $this->lang->line('fees_payment_details'); ?> </div>
                        <br>
                        <?php if ($api_error) {
                            ?>
                            <div class="alert alert-danger"><?php print_r($api_error); ?> </div>
                        <?php }
                        ?>


                        <div class="padd2 paddtzero">
                            <form action="<?php echo base_url(); ?>students/paystack/paystack_pay" method="post"
                                id="form">
                                <div class="student-info-wrapper">
                                    <div class="col">
                                        <div class="row-6">
                                            <label>Student Name:</label>
                                            <span><?php echo $params['name']; ?></span>
                                        </div>
                                        <div class="row-6">
                                            <label>Class:</label>
                                            <span><?php echo $params['class']; ?></span>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="row-6">
                                            <label>Section:</label>
                                            <span><?php echo $params['section']; ?></span>
                                        </div>
                                        <div class="row-6">
                                            <label>Father Name:</label>
                                            <span><?php echo $params['father_name']; ?></span>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="row-6">
                                            <label>Admission Number:</label>
                                            <span><?php echo $params['admission_no']; ?></span>
                                        </div>


                                        <div class="row-6">
                                            <label>Fees Type:</label>
                                            <span><?php echo $params['fees_type']; ?></span>

                                        </div>
                                    </div>

                                </div>


                                <table class="table2" width="100%">
                                    <tr>
                                        <th class="head"><?php echo $this->lang->line('description'); ?></th>
                                        <th class="text-right head"><?php echo $this->lang->line('amount') ?></th>
                                    </tr>
                                    <?php
                                    if (isset($params['is_group']) && $params['is_group'] == '1'):
                                        foreach ($params['original_amount'] as $index => $original_amount):
                                            $sub_fine = $params['amount_fine'][$index] ?? 0;
                                            $sub_discount = $params['amount_discount'][$index] ?? 0;
                                            $total_sub = $original_amount + $sub_fine - $sub_discount;
                                            ?>
                                            <tr>
                                                <td> <?php echo $params['payment_detail'][$index]->fee_group_name . "<br/><span>" . $params['payment_detail'][$index]->code;
                                                ?>
                                                </td>
                                                <td class="text-right">
                                                    <?php echo $setting[0]['currency_symbol'] . $total_sub; ?> <br>
                                                    <span style="padding-right: 5px;"><strong>Orginal:</strong>
                                                        <?php echo $original_amount; ?></span>
                                                    <span style="padding-right: 5px;"><strong>Discount:</strong>
                                                        <?php echo $sub_discount; ?></span>
                                                    <span><strong>Fine:</strong> <?php echo $sub_fine; ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>

                                        <tr class="bordertoplightgray">
                                            <td bgcolor="#fff"> <?php echo $this->lang->line('total'); ?>:</td>
                                            <td bgcolor="#fff" class="text-right">
                                                <?php echo $setting[0]['currency_symbol'] . $params['total']; ?>
                                            </td>
                                        </tr>

                                    <?php else:
                                        ?>


                                        <tr class="bordertoplightgray">
                                            <td bgcolor="#fff"> <?php echo $this->lang->line('amount'); ?>:</td>
                                            <td bgcolor="#fff" class="text-right">
                                                <?php echo $setting[0]['currency_symbol'] . $params['original_amount']; ?>
                                            </td>
                                        </tr>
                                        <tr class="bordertoplightgray">
                                            <td bgcolor="#fff"> <?php echo $this->lang->line('fine'); ?>:</td>
                                            <td bgcolor="#fff" class="text-right">+
                                                <?php echo $setting[0]['currency_symbol'] . $params['amount_fine']; ?>
                                            </td>
                                        </tr>
                                        <tr class="bordertoplightgray">
                                            <td bgcolor="#fff"> <?php echo $this->lang->line('discount'); ?>:</td>
                                            <td bgcolor="#fff" class="text-right">-
                                                <?php echo $setting[0]['currency_symbol'] . $params['amount_discount']; ?>
                                            </td>
                                        </tr>
                                        <tr class="bordertoplightgray">
                                            <td bgcolor="#fff"> <?php echo $this->lang->line('total'); ?>:</td>
                                            <td bgcolor="#fff" class="text-right">
                                                <?php echo $setting[0]['currency_symbol'] . $params['total']; ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>


                                    <hr>
                                    <tr class="bordertoplightgray">

                                        <td bgcolor="#fff" class="text-center" colspan="2"> <button type="button"
                                                onclick="pay()" name="search" value="" class="btn btn-info"><i
                                                    class="fa fa fa-chevron-right"></i>
                                                <?php echo $this->lang->line('pay_with_razorpay'); ?></button> </td>
                                    </tr>
                                </table>


                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script>
    $(document).ready(function () {
        // pay();

    });


    var SITEURL = "<?php echo base_url() ?>";

    //pay();
    function pay(e) {

        var totalAmount = <?php echo $total; ?>;

        var product_id = <?php echo $merchant_order_id; ?>;
        var payment_token = "<?php echo $token; ?>"; 
        var options = {
            "key": "<?php echo $key_id; ?>",
            "amount": "<?php echo $total; ?>", // 2000 paise = INR 20
            "name": "<?php echo $name; ?>",
            "description": "<?php echo $title; ?>",
            "currency": "<?php echo $currency_code; ?>",
            "image": "<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>",
            "handler": function (response) {

                $.ajax({
                    url: SITEURL + 'welcome/callback',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        razorpay_payment_id: response.razorpay_payment_id,
                        totalAmount: totalAmount,
                        product_id: product_id,
                        token: payment_token, 
                    },
                    success: function (msg) {
                        console.log("Server response:", msg);
                        // Optional: show update status
                        if (msg.updated === 'yes') {
                            alert("Payment link marked as used.");
                        }

                        // Redirect logic
                        if (msg.redirect_url) {
                            window.location.replace(msg.redirect_url);
                        } else if (msg.invoice_id && msg.sub_invoice_id) {
                            window.location.assign(
                                SITEURL + 'welcome/successinvoice/' + msg.invoice_id + '/' + msg.sub_invoice_id
                            );
                        } else {
                            alert("Payment processed, but invoice details are missing.");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                        // alert(xhr.responseText);
                        console.log("Raw response:", xhr.responseText);

                        try {
                            var msg = JSON.parse(xhr.responseText);
                            if (msg.invoice_id && msg.sub_invoice_id) {
                                window.location.assign(
                                    SITEURL + 'welcome/successinvoice/' + msg.invoice_id + '/' + msg.sub_invoice_id
                                );
                            } else {
                                alert("Server error, but no invoice data.");
                            }
                        } catch (e) {
                            alert("Server error, unable to process payment. Please contact support.");
                        }
                    },

                });
            },

            "theme": {
                "color": "#528FF0"
            }
        };
                                                                 
        var rzp1 = new Razorpay(options);
        rzp1.open();

    };


</script>