<?php
function AmountInWords(float $amount)
{
	$amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
	// Check if there is any number after decimal
	$amt_hundred = null;
	$count_length = strlen($num);
	$x = 0;
	$string = array();
	$change_words = array(0 => '', 1 => 'One', 2 => 'Two',
		3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
		7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
		10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
		13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
		16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
		19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
		40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
		70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
	$here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
	while( $x < $count_length ) {
		$get_divider = ($x == 2) ? 10 : 100;
		$amount = floor($num % $get_divider);
		$num = floor($num / $get_divider);
		$x += $get_divider == 10 ? 1 : 2;
		if ($amount) {
			$add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
			$amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
			$string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 
       '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 
       '.$here_digits[$counter].$add_plural.' '.$amt_hundred;
		}
		else $string[] = null;
	}
	$implode_to_Rupees = implode('', array_reverse($string));
	$get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
   " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
	return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style>
        .page-break{ display: block; page-break-before: always; }
        @page { size: auto;  margin: 5mm; }
        @media print {

            .page-break{ display: block; page-break-before: always; }

            *{padding: 0; margin:0px;}

            body{
                font-family: 'arial';
                -webkit-print-color-adjust: exact !important;   /* Chrome, Safari */
                color-adjust: exact !important;
                box-sizing: border-box;

            }

            .body-content{
                padding-top: 0px;
            }

            .TFtable{
                width:100%;
                border-collapse:collapse;
            }
            .TFtable td{
                padding:7px; border:#7a7a7f 1px solid;
            }
            /* provide some minimal visual accomodation for IE8 and below */
            .TFtable tr{
                background: #b8d1f3;
            }
            /*  Define the background color for all the ODD background rows  */
            .TFtable tr:nth-child(odd){
                background: #f5f5f5;
            }
            /*  Define the background color for all the EVEN background rows  */
            .TFtable tr:nth-child(even){
                background: #dae5f4;
            }


        }

    </style>
</head>
<body style="display: flex;">
<?php
if (!empty($feearray)) {
	foreach ($feearray as $fee_key => $feeList) {
		//print_r($feeList);exit;
		if ($feeList->is_system) {
			$feeList->amount = $feeList->student_fees_master_amount;
		}
		$fee_discount = 0;
		$fee_paid = 0;
		$fee_fine = 0;
		if (!empty($feeList->amount_detail)) {
			$fee_deposits = json_decode(($feeList->amount_detail));

			foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
				$fee_paid = $fee_paid + $fee_deposits_value->amount;
				$fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
				$fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
			}
		}
		$feetype_balance = $feeList->amount - ($fee_paid + $fee_discount);
		$total_amount = $total_amount + $feeList->amount;
		$total_discount_amount = $total_discount_amount + $fee_discount;
		$total_fine_amount = $total_fine_amount + $fee_fine;
		$total_deposite_amount = $total_deposite_amount + $fee_paid;
		$total_balance_amount = $total_balance_amount + $feetype_balance;
		if ($feetype_balance == 0 || !empty($feeList->amount_detail)) {
			?>

            <div style="width:800px; height:1100px; padding:10px; border: 3px solid #000000">
                <div style="width:775px; height:1075px; padding:10px;border: 1px solid #000000">
                    <table class="header-tbl">
                        <tr class="header-tbl-tr">
                            <td style="text-align: center"><img src="<?php echo base_url('backend/images/gnps_bw.jpeg') ?>" height="140px" width="100%"/> </td>

                        </tr>
                    </table>
                    <td><div style="text-align: center;padding-top: 50px;font-weight: 500;font-size: 16px;word-spacing: 5px;text-decoration: underline;">Fee Receipt | Parent's Copy</div></td>
                    <h3>Personal detail</h3><hr>
                    <table class="TFtable">
                        <tr><td>Student's Name</td><td><?php echo $feeList->firstname . " " . $feeList->lastname?></td></tr>
                        <tr><td>Enrollment No.</td><td><?php echo $feeList->admission_no;?></td></tr>
                        <tr><td>Class & Section</td><td><?php echo $feeList->class . " & " . $feeList->section . " "; ?></td></tr>
                        <tr><td>DOB</td><td><?php echo $feeList->dob;?></td></tr>
                        <tr><td>Father's Name</td><td><?php echo $feeList->father_name; ?></td></tr>
                        <tr><td>Contact No.</td><td><?php echo $feeList->father_phone;?></td></tr>
                    </table>
                    <h3>Payment Detail</h3><hr>
					<?php
					$fee_deposits = json_decode(($feeList->amount_detail));
					if (is_object($fee_deposits)) {
						foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
							?>
                            <table class="TFtable">
                                <tr><td>Receipt No.</td><td><?php echo $feeList->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?></td></tr>
                                <tr><td>Date Of Payment</td><td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?></td></tr>
                                <tr><td>Amount Paid (In Figure)</td><td><?php echo (number_format($fee_deposits_value->amount, 2, '.', '')); ?></td></tr>
                                <tr><td>Amount Paid (In Words)</td><td><?php echo strtoupper(AmountInWords(number_format($fee_deposits_value->amount, 2, '.', '')));?></td></tr>
                                <tr><td>Purpose of Payment</td><td>
										<?php switch ($feeList->code){
											case '2':
												echo 'School Fees (1st Installment)';
												break;
											case '3':
												echo 'School Fees (2nd Installment)';
												break;
											case '4':
												echo 'School Fees (3rd Installment)';
												break;
											case '5':
												echo 'School Fees (4th Installment)';
												break;
											default :
												echo 'School Fees (Previous Session Balance)';
												break;
										}?>
                                    </td></tr>
                                <tr><td>Session</td><td><?php echo $this->setting_model->getCurrentSessionName();?></td></tr>
                                <tr><td>Method of Payment</td><td><?php echo $fee_deposits_value->payment_mode; ?></td></tr>
                            </table>

                            <div style="float: right; margin-top: 50px;">
                                -------------------------------------------
                                <p style="    text-align: right;
    margin-top: 0px;
    font-weight: bold;">Authorized Signature</p>
                            </div>
							<?php
						}
					}?>




                </div>
            </div>
            <p style="page-break-after: always"></p>


            <!-- Second ONE -->
            <div style="width:800px; height:1100px; padding:10px; border: 3px solid #000000">
                <div style="width:775px; height:1075px; padding:10px;border: 1px solid #000000">
                    <table class="header-tbl">
                        <tr class="header-tbl-tr">
                            <td style="text-align: center"><img src="<?php echo base_url('backend/images/gnps_bw.jpeg') ?>" height="140px" width="100%"/> </td>

                        </tr>
                    </table>
                    <td><div style="text-align: center;padding-top: 50px;font-weight: 500;font-size: 16px;word-spacing: 5px;text-decoration: underline;">Fee Receipt | School's Copy</div></td>
                    <h3>Personal detail</h3><hr>
                    <table class="TFtable">
                        <tr><td>Student's Name</td><td><?php echo $feeList->firstname . " " . $feeList->lastname?></td></tr>
                        <tr><td>Enrollment No.</td><td><?php echo $feeList->admission_no;?></td></tr>
                        <tr><td>Class & Section</td><td><?php echo $feeList->class . " & " . $feeList->section . " "; ?></td></tr>
                        <tr><td>DOB</td><td><?php echo $feeList->dob;?></td></tr>
                        <tr><td>Father's Name</td><td><?php echo $feeList->father_name; ?></td></tr>
                        <tr><td>Contact No.</td><td><?php echo $feeList->father_phone;?></td></tr>
                    </table>
                    <h3>Payment Detail</h3><hr>
					<?php
					$fee_deposits = json_decode(($feeList->amount_detail));
					if (is_object($fee_deposits)) {
						foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
							?>
                            <table class="TFtable">
                                <tr><td>Receipt No.</td><td><?php echo $feeList->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?></td></tr>
                                <tr><td>Date Of Payment</td><td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?></td></tr>
                                <tr><td>Amount Paid (In Figure)</td><td><?php echo (number_format($fee_deposits_value->amount, 2, '.', '')); ?></td></tr>
                                <tr><td>Amount Paid (In Words)</td><td><?php echo strtoupper(AmountInWords(number_format($fee_deposits_value->amount, 2, '.', '')));?></td></tr>
                                <tr><td>Purpose of Payment</td><td>
										<?php switch ($feeList->code){
											case '2':
												echo 'School Fees (1st Installment)';
												break;
											case '3':
												echo 'School Fees (2nd Installment)';
												break;
											case '4':
												echo 'School Fees (3rd Installment)';
												break;
											case '5':
												echo 'School Fees (4th Installment)';
												break;
											default :
												echo 'School Fees (Previous Session Balance)';
												break;
										}?>
                                    </td></tr>
                                <tr><td>Session</td><td><?php echo $this->setting_model->getCurrentSessionName();?></td></tr>
                                <tr><td>Method of Payment</td><td><?php echo $fee_deposits_value->payment_mode; ?></td></tr>
                            </table>
                            <div style="float: right; margin-top: 50px;">
                                -------------------------------------------
                                <p style="    text-align: right;
    margin-top: 0px;
    font-weight: bold;">Authorized Signature</p>
                            </div>
							<?php
						}
					}?>




                </div>
            </div>
            <p style="page-break-after: always"></p>
			<?php
		}
	}
}?>
</body>
</html>