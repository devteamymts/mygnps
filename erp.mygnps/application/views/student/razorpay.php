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
    </head>
    <body style="background: #ededed;">
        <div class="container">
            <div class="row">
                <div class="paddtop20">
                    <div class="col-md-8 col-md-offset-2 text-center">

                        <img src="<?php echo base_url('uploads/school_content/logo/' . $setting[0]['image']); ?>">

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
                                <form action="<?php echo base_url(); ?>students/paystack/paystack_pay" method="post">
                                    <table class="table2" width="100%">
                                        <tr>
                                            <th><?php echo $this->lang->line('description'); ?></th>
                                            <th class="text-right"><?php echo $this->lang->line('amount') ?></th>
                                        </tr>
                                        <?php
                                        if (isset($params['is_group']) && $params['is_group'] == '1'):
                                            foreach ($params['original_amount'] as $index => $original_amount):
                                                $sub_fine = $params['amount_fine'][$index] ?? 0;
                                                $sub_discount = $params['amount_discount'][$index] ?? 0;
                                                $total_sub = $original_amount + $sub_fine - $sub_discount;
                                                ?>
                                                <tr>
                                                    <td> <?php
                                                        echo $params['payment_detail'][$index]->fee_group_name . "<br/><span>" . $params['payment_detail'][$index]->code;
                                                        ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo $setting[0]['currency_symbol'] . $total_sub; ?> <br>
                                                        <span style="padding-right: 5px;"><strong>Orginal:</strong> <?php echo $original_amount;?></span>
                                                        <span style="padding-right: 5px;"><strong>Discount:</strong> <?php echo $sub_discount;?></span>
                                                        <span><strong>Fine:</strong> <?php echo $sub_fine;?></span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                                
                                            <tr class="bordertoplightgray">
                                                <td  bgcolor="#fff"> <?php echo $this->lang->line('total'); ?>:</td>
                                                <td  bgcolor="#fff" class="text-right"> <?php echo $setting[0]['currency_symbol'] . $params['total']; ?></td>
                                            </tr>
                                            
                                        <?php else:
                                            ?>
                                            <tr>
                                                <td> <?php
                                                    echo $params['payment_detail']->fee_group_name . "<br/><span>" . $params['payment_detail']->code;
                                                    ?></span></td>
                                                <td class="text-right"><?php echo $setting[0]['currency_symbol'] . $params['total']; ?></td>
                                            </tr>

                                            <tr class="bordertoplightgray">
                                                <td  bgcolor="#fff"> <?php echo $this->lang->line('amount'); ?>:</td>
                                                <td  bgcolor="#fff" class="text-right"> <?php echo $setting[0]['currency_symbol'] . $params['original_amount']; ?></td>
                                            </tr>
                                            <tr class="bordertoplightgray">
                                                <td  bgcolor="#fff"> <?php echo $this->lang->line('fine'); ?>:</td>
                                                <td  bgcolor="#fff" class="text-right">+ <?php echo $setting[0]['currency_symbol'] . $params['amount_fine']; ?></td>
                                            </tr>
                                            <tr class="bordertoplightgray">
                                                <td  bgcolor="#fff"> <?php echo $this->lang->line('discount'); ?>:</td>
                                                <td  bgcolor="#fff" class="text-right">- <?php echo $setting[0]['currency_symbol'] . $params['amount_discount']; ?></td>
                                            </tr>
                                            <tr class="bordertoplightgray">
                                                <td  bgcolor="#fff"> <?php echo $this->lang->line('total'); ?>:</td>
                                                <td  bgcolor="#fff" class="text-right"> <?php echo $setting[0]['currency_symbol'] . $params['total']; ?></td>
                                            </tr>
                                        <?php endif; ?>


                                        <hr>
                                        <tr class="bordertoplightgray">
                                            <td  bgcolor="#fff"><button type="button" onclick="window.history.go(-1); return false;" name="search"  value="" class="btn btn-info"><i class="fa fa fa-chevron-left"></i> <?php echo $this->lang->line('back'); ?> </button>  </td>
                                            <td  bgcolor="#fff" class="text-right"> <button type="button" onclick="pay()" name="search"  value="" class="btn btn-info"><i class="fa fa fa-chevron-right"></i> <?php echo $this->lang->line('pay_with_razorpay'); ?></button>  </td>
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
                                                var SITEURL = "<?php echo base_url() ?>";

                                                //pay();
                                                function pay(e) {
                                                    var totalAmount = <?php echo $total; ?>;
                                                    var product_id = <?php echo $merchant_order_id; ?>;
                                                    var options = {
                                                        "key": "<?php echo $key_id; ?>",
                                                        "amount": "<?php echo $total; ?>", // 2000 paise = INR 20
                                                        "name": "<?php echo $name; ?>",
                                                        "description": "<?php echo $title; ?>",
                                                        "currency": "<?php echo $currency_code; ?>",
                                                        "image": "<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>",
                                                                    "handler": function (response) {

                                                                        $.ajax({
                                                                            url: SITEURL + 'students/razorpay/callback',
                                                                            type: 'post',
                                                                            dataType: 'json',
                                                                            data: {
                                                                                razorpay_payment_id: response.razorpay_payment_id, totalAmount: totalAmount, product_id: product_id,
                                                                            },
                                                                            success: function (msg) {
                                                                                if(msg.redirect_url){
                                                                                    window.location.replace(msg.redirect_url);
                                                                                }else{
                                                                                  window.location.assign(SITEURL + 'students/payment/successinvoice/' + msg.invoice_id + '/' + msg.sub_invoice_id)
                                                                                }
                                                                            }
                                                                        });

                                                                    },

                                                                    "theme": {
                                                                        "color": "#528FF0"
                                                                    }
                                                                };
//                                                                console.log(options);
                                                                var rzp1 = new Razorpay(options);
                                                                rzp1.open();

                                                            }
                                                            ;

</script>