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
            @page { size: auto;  margin: 5mm; }
                @font-face {
                    font-family: 'MyWebFont';
                    src: url('<?php echo base_url('backend/dist/fonts/OLD.ttf') ?>'); /* IE9 Compat Modes */
                }
                @media print {
                *{padding: 0; margin:0px;}
                 
                
            
                }
        </style>
    </head>
    <body>
        <?php
        $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
        foreach ($students as $student):
            $student_due_fee = $this->studentfeemaster_model->getStudentFees($student->student_session_id , null);
            $total_fee = 0;
            $total_paid_fee = 0;
            if (sizeof($student_due_fee) > 0) {
                foreach ($student_due_fee as $key => $fee) {
                    foreach ($fee->fees as $fee_value) {

                        if (!empty($fee_value->amount_detail)) {
                            $fee_deposits = json_decode(($fee_value->amount_detail));

                            foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                $total_paid_fee = $total_paid_fee + $fee_deposits_value->amount;
                            }
                        }
                    }
                }
            }
            ?>
        <div style="width:800px; height:1110px; padding:10px; text-align:center; border: 3px solid #000000">
            <div style="width:775px; height:1085px; padding:10px; text-align:center; border: 1px solid #000000">
                <table class="header-tbl">
                        <tr class="header-tbl-tr">
                            <td style="text-align: center"><img src="<?php echo base_url('backend/images/gnps_bw.jpeg') ?>" height="140" width="100%"/><hr style="width:90%; margin-left: 30px"> </td>

                        </tr>
                        <tr class="header-tbl-tr">
                            <td><div style="text-align: center;padding-top: 75px;padding-bottom: 75px;font-weight: 500;font-size: 16px;word-spacing: 5px;text-decoration: underline;">TO WHOM IT MAY CONCERN</div></td>
                        </tr>
                        <tr class="header-tbl-tr">
                            <td style="text-align: left;">
                                <p style="line-height: 30px;padding: 0px 30px 10px 30px"> This is to certify that Master / Miss <span style="text-decoration: underline;"><?php echo join(' ', [$student->firstname, $student->lastname]) ?> (Enrollment No. <?php echo $student->admission_no ?>) Son/Daughter of <?php echo !empty($student->father_name) ? $student->father_name : $student->mother_name ?></span>
                                is a Bonafide Student our School Studying in class <?php echo $student->class . ' ' . $student->section ?> during Academic year <?php echo isset($sch_setting[0]['session']) ? $sch_setting[0]['session'] : '' ?></p>
                            <p style="line-height: 30px;padding: 0px 30px 0px 30px">Total amount of school fees paid by them during session <?php echo isset($sch_setting[0]['session']) ? $sch_setting[0]['session'] : '' ?> is Rs. <?php echo number_format($total_paid_fee, 2, '.', ''); ?>/- only.</p>
                            <p style="line-height: 30px;padding: 0px 30px 0px 30px">(Amount in Words <?php echo strtoupper(AmountInWords(number_format($total_paid_fee, 2, '.', '')));?>).</p>
                            </td>
                        </tr>
                        <tr class="header-tbl-tr">
                            <td style="text-align: left;">
                                <p style="line-height: 30px;padding: 30px 30px 10px 30px">This Certificate is issued with Reference to the candidate's parent application dated ...........................</p>
                            </td>
                        </tr>
                        <tr class="header-tbl-tr">
                            <td style="padding-top: 75px;">
                        <table>
                            <tr>
                            <td style="text-align: left;">
                                <div class="footer">
                                    <p style="text-align: left;padding: 0px 30px 0px 30px">Authorized Signatory</p>
                                <p style="text-align: left;padding: 0px 30px 0px 30px">Gomti Nandan Public School, Bina</p>
                                <p style="padding-top: 20px;text-align: left;padding: 0px 30px 0px 30px">Bina (M.P)</p>
                            </div>
                            </td>
                            </tr>
                        </table>
                            </td>
                        </tr>
                    </table>
            </div>
        </div>
        <p style="page-break-after: always"></p>
           
        <?php endforeach; ?>
    </body>
</html>