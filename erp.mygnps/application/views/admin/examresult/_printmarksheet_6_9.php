<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style>
    .page-break {
        display: block;
        page-break-before: always;
    }

    body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            opacity: 0.09;
            background: url('<?php echo base_url(); ?>uploads/school_content/admin_small_logo/1.jpg') repeat;
            background-size: 297px;
            filter: grayscale(100%) brightness(100%);
            transform: rotate(-15deg);
            transform-origin: center;
        }
    @page {
        size: auto;
        margin: 3mm;
    }

    @media print {

        .page-break {
            display: block;
            page-break-before: always;
        }

        * {
            padding: 0;
            margin: 0px;
        }

        body {
            font-family: 'arial';
            -webkit-print-color-adjust: exact !important;
            /* Chrome, Safari */
            color-adjust: exact !important;
            box-sizing: border-box;

        }

        .body-content {
            padding-top: 0px;
        }


        td.td-last {
            padding-left: 5px;
            padding-right: 5px;
            background: azure;
        }


        .code-table h3 {
            font-weight: 600;
            font-size: 13px;
            text-align: center;
        }

        .code-table td {
            padding: 5px;
        }

        .header-tbl {
            margin-left: auto;
            margin-right: auto;
        }

        .header-tbl .header-tbl-tr td {
            padding-right: 5px;
        }


        .body-content .main-box {
            padding-top: 10px;
            padding-bottom: 0px;
            padding-left: 10px;
            padding-right: 10px;

        }

        ol li {
            margin-bottom: 4px;
            font-size: 13px;
        }
        .table-box {
        font-size: 14px;
      }
        .table-box td {
        border: 1px solid black;
        border-collapse: collapse;
      }
      
      .boxt-text-cent{
          text-align: center;
      }
      tr.no-bottom-border td {
        border-bottom: none
      }
      tr.no-top-border td {
        border-top: none
      }
      
    }
    </style>
</head>

<body>
    <?php foreach($student_marksheet as $marksheet){
        $student_detail = $marksheet['student_detail'];
        $marksheet = $marksheet['marksheet'];
        ?>
    <div style="width:800px; height:1125px;">
        <div style="width:790px; height:1100px;">
        <table class="header-tbl">
                <tr class="header-tbl-tr">
                <td style="text-align: center">  <img src="<?php echo base_url("uploads/excel_images/gnps-header.png") ?>" alt="" style="margin-top: 0px"> </td>


                </tr>
            </table>

            <h3 style="text-align: center;margin-top: 20px">Report Card</h3>
            <h3 style="text-align: center;">Academic Session:  <?php echo (isset($session))?$session[0]['session']:'';?></h3>
            <div class="body-content" style="width:100vw;">
                <div class="main-box" style=" ">
                    <table cellpadding="0" cellspacing="0" width="100%" class="">
                                        <tr>
                                            <td valign="top">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                                    <tr>
                                                        <td valign="top" height="10">Student's Name : </td>
                                                        <td valign="top" height="10"><?php echo $student_detail['firstname'].' '.$student_detail['lastname'];?></td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top" height="10">Father's Name : </td>
                                                        <td valign="top" height="10"><?php echo $student_detail['father_name'];?></td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top" height="10">Mother's Name : </td>
                                                        <td valign="top" height="10"><?php echo $student_detail['mother_name'];?></td>
                                                    </tr>
                                                </table>
                                            </td>
                                            <td valign="top">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                                    <tr>
                                                        <td valign="top" height="10">Admission No. : </td>
                                                        <td valign="top" height="10"><?php echo $student_detail['admission_no'];?></td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top" height="10">Class : </td>
                                                        <td valign="top" height="10"><?php echo str_replace('Class ','',$classes[0]['class']).'('.$sections[0]['section'].')';?></td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top" height="10">D.O.B. : </td>
                                                        <td valign="top" height="10"><?php echo date('d-m-Y',strtotime($student_detail['dob']));?></td>
                                                    </tr>
                                                </table>
                                            </td>
                                            
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0"  width="100%" class="">
                                                    <tr>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="1" cellspacing="1"  width="100%" class="table-box">
                                                    <tr>
                                                        <td colspan="2" class="boxt-text-cent" style="border-bottom: none;">&nbsp;</td>
                                                        <td colspan="5" class="boxt-text-cent" style="border-left: none;border-bottom: none;">Term 1</td>
                                                        <td colspan="5" class="boxt-text-cent" style="border-left: none;border-bottom: none;">Term 2</td>
                                                        <td class="boxt-text-cent" style="border-left: none;">Grand Total</td>
                                                        <td class="boxt-text-cent" style="border-left: none">Grade</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border-bottom: none;" class="text-center">Sr. No.</td>
                                                        <td style="border-left: none;border-bottom: none;width:180px">Subject Name</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">Periodic Test</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">SEA</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">Portfolio</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">Half Yearly</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">Total</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">Periodic Test</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">SEA</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">Portfolio</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">Final Examination</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;width:50px;padding:1px">Total</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-top: none;border-bottom: none;">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-top: none;border-bottom: none;">&nbsp;</td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['English'];
                                                            // print_r($marksheet['half_yearly']['theory']['English']);die;
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                //print_r($list);
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $half_yearly_periodic_english = $marksheet['half_yearly']['periodic']['English'];
                                                            $get_marks=0;
                                                            $total_max_marks=0;
                                                            foreach($half_yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                                //print_r($list);
                                                                //$get_marks+=$list['get_marks'];
                                                                //$total_max_marks+=$list['max_marks'];
                                                            }
                                                            //$half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);

                                                        //echo $get_marks;
                                                        //echo ' ' . $total_max_marks;
                                                        $half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                        //echo $half_yearly_periodic_english_max_marks_avg;
                                                            
                                                            $half_yearly_sea_english = $marksheet['half_yearly']['sea']['English'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_portfolio_english = $marksheet['half_yearly']['portfolio']['English'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_periodic_english_max_marks_avg)+round($half_yearly_sea_english_max_marks_avg)+round($half_yearly_portfolio_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['English'];
                                                            // print_r($marksheet['yearly']['theory']);die;
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $yearly_periodic_english = $marksheet['yearly']['periodic']['English'];
                                                            $get_marks=0;
                                                            foreach($yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $yearly_sea_english = $marksheet['yearly']['sea']['English'];
                                                            $get_marks=0;
                                                            foreach($yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_portfolio_english = $marksheet['yearly']['portfolio']['English'];
                                                            $get_marks=0;
                                                            foreach($yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_periodic_english_max_marks_avg)+round($yearly_sea_english_max_marks_avg)+round($yearly_portfolio_english_max_marks_avg);
                                                            
                                                            // $final_subject_avg = round((($half_yearly_total)+($yearly_total))/2);
                                                            $final_subject_avg = round(($half_yearly_total * 0.40) + ($yearly_total * 0.60));

                                                            $yearly_grand_marks=$final_subject_avg;
                                                            if($final_subject_avg>90 && $final_subject_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($final_subject_avg>80 && $final_subject_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($final_subject_avg>70 && $final_subject_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($final_subject_avg>60 && $final_subject_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($final_subject_avg>50 && $final_subject_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($final_subject_avg>40 && $final_subject_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($final_subject_avg>=33 && $final_subject_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            ?>
                                                        <td style="border-bottom: none;">1.</td>
                                                        <td style="border-left: none;border-bottom: none;">English</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_periodic_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_periodic_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_subject_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Hindi'];
                                                            // print_r($marksheet['half_yearly']['theory']['Hindi']);die;
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $half_yearly_periodic_english = $marksheet['half_yearly']['periodic']['Hindi'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $half_yearly_sea_english = $marksheet['half_yearly']['sea']['Hindi'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_portfolio_english = $marksheet['half_yearly']['portfolio']['Hindi'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_periodic_english_max_marks_avg)+round($half_yearly_sea_english_max_marks_avg)+round($half_yearly_portfolio_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['Hindi'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $yearly_periodic_english = $marksheet['yearly']['periodic']['Hindi'];
                                                            $get_marks=0;
                                                            foreach($yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $yearly_sea_english = $marksheet['yearly']['sea']['Hindi'];
                                                            $get_marks=0;
                                                            foreach($yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_portfolio_english = $marksheet['yearly']['portfolio']['Hindi'];
                                                            $get_marks=0;
                                                            foreach($yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_periodic_english_max_marks_avg)+round($yearly_sea_english_max_marks_avg)+round($yearly_portfolio_english_max_marks_avg);
                                                            
                                                            // $final_subject_avg = round((($half_yearly_total*40)/100)+(($yearly_total*60)/100));
                                                            // $final_subject_avg = round((($half_yearly_total)+($yearly_total))/2);
                                                            $final_subject_avg = round(($half_yearly_total * 0.40) + ($yearly_total * 0.60));


                                                            $yearly_grand_marks+=$final_subject_avg;
                                                            if($final_subject_avg>90 && $final_subject_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($final_subject_avg>80 && $final_subject_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($final_subject_avg>70 && $final_subject_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($final_subject_avg>60 && $final_subject_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($final_subject_avg>50 && $final_subject_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($final_subject_avg>40 && $final_subject_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($final_subject_avg>=33 && $final_subject_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            ?>
                                                        <td style="border-bottom: none;">2.</td>
                                                        <td style="border-left: none;border-bottom: none;">Hindi</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_periodic_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_periodic_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_subject_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Sanskrit'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $half_yearly_periodic_english = $marksheet['half_yearly']['periodic']['Sanskrit'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $half_yearly_sea_english = $marksheet['half_yearly']['sea']['Sanskrit'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_portfolio_english = $marksheet['half_yearly']['portfolio']['Sanskrit'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_periodic_english_max_marks_avg)+round($half_yearly_sea_english_max_marks_avg)+round($half_yearly_portfolio_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['Sanskrit'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $yearly_periodic_english = $marksheet['yearly']['periodic']['Sanskrit'];
                                                            $get_marks=0;
                                                            foreach($yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $yearly_sea_english = $marksheet['yearly']['sea']['Sanskrit'];
                                                            $get_marks=0;
                                                            foreach($yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_portfolio_english = $marksheet['yearly']['portfolio']['Sanskrit'];
                                                            $get_marks=0;
                                                            foreach($yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_periodic_english_max_marks_avg)+round($yearly_sea_english_max_marks_avg)+round($yearly_portfolio_english_max_marks_avg);
                                                            
                                                            // $final_subject_avg = round((($half_yearly_total*40)/100)+(($yearly_total*60)/100));
                                                            // $final_subject_avg = round((($half_yearly_total)+($yearly_total))/2);
                                                            $final_subject_avg = round(($half_yearly_total * 0.40) + ($yearly_total * 0.60));


                                                            $yearly_grand_marks+=$final_subject_avg;
                                                            if($final_subject_avg>90 && $final_subject_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($final_subject_avg>80 && $final_subject_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($final_subject_avg>70 && $final_subject_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($final_subject_avg>60 && $final_subject_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($final_subject_avg>50 && $final_subject_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($final_subject_avg>40 && $final_subject_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($final_subject_avg>=33 && $final_subject_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            ?>
                                                        <td style="border-bottom: none;">3.</td>
                                                        <td style="border-left: none;border-bottom: none;">Sanskrit</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_periodic_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_periodic_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_subject_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Maths'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $half_yearly_periodic_english = $marksheet['half_yearly']['periodic']['Maths'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $half_yearly_sea_english = $marksheet['half_yearly']['sea']['Maths'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_portfolio_english = $marksheet['half_yearly']['portfolio']['Maths'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_periodic_english_max_marks_avg)+round($half_yearly_sea_english_max_marks_avg)+round($half_yearly_portfolio_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['Maths'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $yearly_periodic_english = $marksheet['yearly']['periodic']['Maths'];
                                                            $get_marks=0;
                                                            foreach($yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $yearly_sea_english = $marksheet['yearly']['sea']['Maths'];
                                                            $get_marks=0;
                                                            foreach($yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_portfolio_english = $marksheet['yearly']['portfolio']['Maths'];
                                                            $get_marks=0;
                                                            foreach($yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_periodic_english_max_marks_avg)+round($yearly_sea_english_max_marks_avg)+round($yearly_portfolio_english_max_marks_avg);
                                                            // $final_subject_avg = round((($half_yearly_total)+($yearly_total))/2);
                                                            $final_subject_avg = round(($half_yearly_total * 0.40) + ($yearly_total * 0.60));

                                                            // $final_subject_avg = round((($half_yearly_total*40)/100)+(($yearly_total*60)/100));
                                                            $yearly_grand_marks+=$final_subject_avg;
                                                            if($final_subject_avg>90 && $final_subject_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($final_subject_avg>80 && $final_subject_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($final_subject_avg>70 && $final_subject_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($final_subject_avg>60 && $final_subject_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($final_subject_avg>50 && $final_subject_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($final_subject_avg>40 && $final_subject_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($final_subject_avg>=33 && $final_subject_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            ?>
                                                        <td style="border-bottom: none;">4.</td>
                                                        <td style="border-left: none;border-bottom: none;">Maths</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_periodic_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_periodic_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_subject_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Science'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $half_yearly_periodic_english = $marksheet['half_yearly']['periodic']['Science'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $half_yearly_sea_english = $marksheet['half_yearly']['sea']['Science'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_portfolio_english = $marksheet['half_yearly']['portfolio']['Science'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_periodic_english_max_marks_avg)+round($half_yearly_sea_english_max_marks_avg)+round($half_yearly_portfolio_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['Science'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $yearly_periodic_english = $marksheet['yearly']['periodic']['Science'];
                                                            $get_marks=0;
                                                            foreach($yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $yearly_sea_english = $marksheet['yearly']['sea']['Science'];
                                                            $get_marks=0;
                                                            foreach($yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_portfolio_english = $marksheet['yearly']['portfolio']['Science'];
                                                            $get_marks=0;
                                                            foreach($yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_periodic_english_max_marks_avg)+round($yearly_sea_english_max_marks_avg)+round($yearly_portfolio_english_max_marks_avg);
                                                            
                                                            // $final_subject_avg = round((($half_yearly_total*40)/100)+(($yearly_total*60)/100));
                                                            // $final_subject_avg = round((($half_yearly_total)+($yearly_total))/2);
                                                            $final_subject_avg = round(($half_yearly_total * 0.40) + ($yearly_total * 0.60));

                                                            $yearly_grand_marks+=$final_subject_avg;
                                                            if($final_subject_avg>90 && $final_subject_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($final_subject_avg>80 && $final_subject_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($final_subject_avg>70 && $final_subject_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($final_subject_avg>60 && $final_subject_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($final_subject_avg>50 && $final_subject_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($final_subject_avg>40 && $final_subject_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($final_subject_avg>=33 && $final_subject_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            ?>
                                                        <td style="border-bottom: none;">5.</td>
                                                        <td style="border-left: none;border-bottom: none;">Science</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_periodic_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_periodic_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_subject_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['SST'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $half_yearly_periodic_english = $marksheet['half_yearly']['periodic']['SST'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $half_yearly_sea_english = $marksheet['half_yearly']['sea']['SST'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_portfolio_english = $marksheet['half_yearly']['portfolio']['SST'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_periodic_english_max_marks_avg)+round($half_yearly_sea_english_max_marks_avg)+round($half_yearly_portfolio_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['SST'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                            
                                                            $yearly_periodic_english = $marksheet['yearly']['periodic']['SST'];
                                                            $get_marks=0;
                                                            foreach($yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $yearly_sea_english = $marksheet['yearly']['sea']['SST'];
                                                            $get_marks=0;
                                                            foreach($yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_portfolio_english = $marksheet['yearly']['portfolio']['SST'];
                                                            $get_marks=0;
                                                            foreach($yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_periodic_english_max_marks_avg)+round($yearly_sea_english_max_marks_avg)+round($yearly_portfolio_english_max_marks_avg);
                                                            
                                                            // $final_subject_avg = round((($half_yearly_total*40)/100)+(($yearly_total*60)/100));
                                                            // $final_subject_avg = round((($half_yearly_total)+($yearly_total))/2);
                                                            $final_subject_avg = round(($half_yearly_total * 0.40) + ($yearly_total * 0.60));

                                                            $yearly_grand_marks+=$final_subject_avg;
                                                            if($final_subject_avg>90 && $final_subject_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($final_subject_avg>80 && $final_subject_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($final_subject_avg>70 && $final_subject_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($final_subject_avg>60 && $final_subject_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($final_subject_avg>50 && $final_subject_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($final_subject_avg>40 && $final_subject_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($final_subject_avg>=33 && $final_subject_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            ?>
                                                        <td style="border-bottom: none;">6.</td>
                                                        <td style="border-left: none;border-bottom: none;">Social Studies</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_periodic_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_periodic_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_subject_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['IT (Thy-IT)'];
                                                            // $half_yearly_theory_english_max_marks_avg = $marksheet['half_yearly']['theory']['IT (Thy-IT)']['get_marks'];
                                                            // print_r($marksheet['half_yearly']['theory']['IT (Thy-IT)']);die;
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                // $half_yearly_theory_english_max_marks_avg = $list['get_marks'];
                                                                //$get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                                $get_marks+=($list['get_marks']*80/$list['max_marks']);
                                                            }
                                                            //$half_yearly_theory_english_max_marks_avg=($get_marks*80/$list['max_marks']);
                                                        $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $half_yearly_periodic_english = $marksheet['half_yearly']['periodic']['IT (Thy-IT)'];
                                                            $get_marks=0;
                                                            $total_max_marks=0;
                                                            foreach($half_yearly_periodic_english as $list){
                                                                //print_r($list);
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                                $total_max_marks+=($list['max_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $half_yearly_sea_english = $marksheet['half_yearly']['sea']['IT (Thy-IT)'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_portfolio_english = $marksheet['half_yearly']['portfolio']['IT (Thy-IT)'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_periodic_english_max_marks_avg)+round($half_yearly_sea_english_max_marks_avg)+round($half_yearly_portfolio_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['IT (Thy-IT)'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                //$get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                                // $yearly_theory_english_max_marks_avg = $list['get_marks'];
                                                                $get_marks+=($list['get_marks']*80)/$list['max_marks'];
                                                            }
                                                            //$yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                        $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $yearly_periodic_english = $marksheet['yearly']['periodic']['IT (Thy-IT)'];
                                                            $get_marks=0;
                                                            foreach($yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $yearly_sea_english = $marksheet['yearly']['sea']['IT (Thy-IT)'];
                                                            $get_marks=0;
                                                            foreach($yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_portfolio_english = $marksheet['yearly']['portfolio']['IT (Thy-IT)'];
                                                            $get_marks=0;
                                                            foreach($yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_periodic_english_max_marks_avg)+round($yearly_sea_english_max_marks_avg)+round($yearly_portfolio_english_max_marks_avg);
                                                            
                                                            // $final_subject_avg = round((($half_yearly_total*40)/100)+(($yearly_total*60)/100));
                                                            // $final_subject_avg = round($half_yearly_total+$yearly_total);
                                                            $final_subject_avg = round((($half_yearly_total*0.40) + ($yearly_total*0.60)) );

                                                            $yearly_grand_marks+=$final_subject_avg;
                                                            if($final_subject_avg>90 && $final_subject_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($final_subject_avg>80 && $final_subject_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($final_subject_avg>70 && $final_subject_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($final_subject_avg>60 && $final_subject_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($final_subject_avg>50 && $final_subject_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($final_subject_avg>40 && $final_subject_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($final_subject_avg>=33 && $final_subject_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            
                                                            ?>
                                                        <td style="border-bottom: none;">7.</td>
                                                        <td style="border-left: none;border-bottom: none;">IT</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_periodic_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_periodic_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_subject_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['GK'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                // $half_yearly_theory_english_max_marks_avg = $list['get_marks'];
                                                                //$get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                                $get_marks+=($list['get_marks']*80)/$list['max_marks'];
                                                            }
                                                            //$half_yearly_theory_english_max_marks_avg=(($get_marks*80/$list['max_marks'])/100);
                                                        $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $half_yearly_periodic_english = $marksheet['half_yearly']['periodic']['GK'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $half_yearly_sea_english = $marksheet['half_yearly']['sea']['GK'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_portfolio_english = $marksheet['half_yearly']['portfolio']['GK'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $half_yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_periodic_english_max_marks_avg)+round($half_yearly_sea_english_max_marks_avg)+round($half_yearly_portfolio_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['GK'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                //$get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                                // $yearly_theory_english_max_marks_avg = $list['get_marks'];
                                                                $get_marks+=($list['get_marks']*80)/$list['max_marks'];
                                                            }
                                                            //$yearly_theory_english_max_marks_avg=($get_marks*80/100);
                                                        $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $yearly_periodic_english = $marksheet['yearly']['periodic']['GK'];
                                                            $get_marks=0;
                                                            foreach($yearly_periodic_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_periodic_english_max_marks_avg=($get_marks*10/100);
                                                            
                                                            $yearly_sea_english = $marksheet['yearly']['sea']['GK'];
                                                            $get_marks=0;
                                                            foreach($yearly_sea_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_sea_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_portfolio_english = $marksheet['yearly']['portfolio']['GK'];
                                                            $get_marks=0;
                                                            foreach($yearly_portfolio_english as $list){
                                                                $get_marks+=($list['get_marks']*100)/$list['max_marks'];
                                                            }
                                                            $yearly_portfolio_english_max_marks_avg=($get_marks*5/100);
                                                            
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_periodic_english_max_marks_avg)+round($yearly_sea_english_max_marks_avg)+round($yearly_portfolio_english_max_marks_avg);
                                                            
                                                            // $final_subject_avg = round((($half_yearly_total*40)/100)+(($yearly_total*60)/100));
                                                            // $final_subject_avg = round($half_yearly_total+$yearly_total);
                                                            $final_subject_avg = round((($half_yearly_total*0.40) + ($yearly_total*0.60)) );


                                                            $yearly_grand_marks+=$final_subject_avg;

                                                            if($final_subject_avg>90 && $final_subject_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($final_subject_avg>80 && $final_subject_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($final_subject_avg>70 && $final_subject_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($final_subject_avg>60 && $final_subject_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($final_subject_avg>50 && $final_subject_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($final_subject_avg>40 && $final_subject_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($final_subject_avg>=33 && $final_subject_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            
                                                            ?>
                                                        <td style="border-bottom: none;">8.</td>
                                                        <td style="border-left: none;border-bottom: none;">General Knowledge</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_periodic_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_periodic_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_sea_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_portfolio_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_subject_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            
                                                            $yearly_grand_marks_avg=round($yearly_grand_marks/8);
                                                            if($yearly_grand_marks_avg>90 && $yearly_grand_marks_avg<=100){
                                                                $yearly_grade = 'A1';
                                                            }elseif($yearly_grand_marks_avg>80 && $yearly_grand_marks_avg<=90){
                                                                $yearly_grade = 'A2';
                                                            }elseif($yearly_grand_marks_avg>70 && $yearly_grand_marks_avg<=80){
                                                                $yearly_grade = 'B1';
                                                            }elseif($yearly_grand_marks_avg>60 && $yearly_grand_marks_avg<=70){
                                                                $yearly_grade = 'B2';
                                                            }elseif($yearly_grand_marks_avg>50 && $yearly_grand_marks_avg<=60){
                                                                $yearly_grade = 'C1';
                                                            }elseif($yearly_grand_marks_avg>40 && $yearly_grand_marks_avg<=50){
                                                                $yearly_grade = 'C2';
                                                            }elseif($yearly_grand_marks_avg>=33 && $yearly_grand_marks_avg<=40){
                                                                $yearly_grade = 'D';
                                                            }else{
                                                                $yearly_grade = 'E';
                                                            }
                                                            
                                                            ?>
                                                        <td colspan="2">Total</td>
                                                        <td style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none"><?php echo $yearly_grade;?></td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0"  width="100%" class="">
                                                    <tr>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="table-box">
                                                    <tr>
                                                        <td>Co-scholastic Area [On a 5 point (A-E) grading scale]</td>
                                                        <td class="boxt-text-cent">Grade</td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            $get_marks=0;
                                                            $periodic_english = $marksheet['co_scholastic']['Work Education'];
                                                            foreach($periodic_english as $list){
                                                                $get_marks=$list['get_marks'];
                                                            }
                                                            $coscholastic_get_marks_avg=$get_marks;
                                                            
                                                            if($coscholastic_get_marks_avg>4 && $coscholastic_get_marks_avg<=5){
                                                                $grade = 'A';
                                                            }elseif($coscholastic_get_marks_avg>3 && $coscholastic_get_marks_avg<=4){
                                                                $grade = 'B';
                                                            }elseif($coscholastic_get_marks_avg>2 && $coscholastic_get_marks_avg<=3){
                                                                $grade = 'C';
                                                            }elseif($coscholastic_get_marks_avg>1 && $coscholastic_get_marks_avg<=2){
                                                                $grade = 'D';
                                                            }elseif($coscholastic_get_marks_avg>0 && $coscholastic_get_marks_avg<=1){
                                                                $grade = 'E';
                                                            }
                                                            ?>
                                                        <td>Work Education</td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            $periodic_english = $marksheet['co_scholastic']['Health & Physical Education'];
                                                            foreach($periodic_english as $list){
                                                                $get_marks=$list['get_marks'];
                                                            }
                                                            $coscholastic_get_marks_avg=$get_marks;
                                                            
                                                            if($coscholastic_get_marks_avg>4 && $coscholastic_get_marks_avg<=5){
                                                                $grade = 'A';
                                                            }elseif($coscholastic_get_marks_avg>3 && $coscholastic_get_marks_avg<=4){
                                                                $grade = 'B';
                                                            }elseif($coscholastic_get_marks_avg>2 && $coscholastic_get_marks_avg<=3){
                                                                $grade = 'C';
                                                            }elseif($coscholastic_get_marks_avg>1 && $coscholastic_get_marks_avg<=2){
                                                                $grade = 'D';
                                                            }elseif($coscholastic_get_marks_avg>0 && $coscholastic_get_marks_avg<=1){
                                                                $grade = 'E';
                                                            }
                                                            ?>
                                                        <td>Health & Physical Education</td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            $periodic_english = $marksheet['co_scholastic']['Art Education'];
                                                            foreach($periodic_english as $list){
                                                                $get_marks=$list['get_marks'];
                                                            }
                                                            $coscholastic_get_marks_avg=$get_marks;
                                                            
                                                            if($coscholastic_get_marks_avg>4 && $coscholastic_get_marks_avg<=5){
                                                                $grade = 'A';
                                                            }elseif($coscholastic_get_marks_avg>3 && $coscholastic_get_marks_avg<=4){
                                                                $grade = 'B';
                                                            }elseif($coscholastic_get_marks_avg>2 && $coscholastic_get_marks_avg<=3){
                                                                $grade = 'C';
                                                            }elseif($coscholastic_get_marks_avg>1 && $coscholastic_get_marks_avg<=2){
                                                                $grade = 'D';
                                                            }elseif($coscholastic_get_marks_avg>0 && $coscholastic_get_marks_avg<=1){
                                                                $grade = 'E';
                                                            }else{
                                                                $grade = 'B';
                                                            }
                                                            ?>
                                                        <td>Art Education</td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Discipline [On a 5 point (A-E) grading scale]</td>
                                                        <td class="boxt-text-cent">Grade</td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            $periodic_english = $marksheet['co_discipline']['Discipline'];
                                                            foreach($periodic_english as $list){
                                                                $get_marks=$list['get_marks'];
                                                            }
                                                            $coscholastic_get_marks_avg=$get_marks;
                                                            
                                                            if($coscholastic_get_marks_avg>4 && $coscholastic_get_marks_avg<=5){
                                                                $grade = 'A';
                                                            }elseif($coscholastic_get_marks_avg>3 && $coscholastic_get_marks_avg<=4){
                                                                $grade = 'B';
                                                            }elseif($coscholastic_get_marks_avg>2 && $coscholastic_get_marks_avg<=3){
                                                                $grade = 'C';
                                                            }elseif($coscholastic_get_marks_avg>1 && $coscholastic_get_marks_avg<=2){
                                                                $grade = 'D';
                                                            }elseif($coscholastic_get_marks_avg>0 && $coscholastic_get_marks_avg<=1){
                                                                $grade = 'E';
                                                            }else{
                                                                $grade = 'B';
                                                            }
                                                            ?>
                                                        <td>Discipline</td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0"  width="100%" class="">
                                                    <tr>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="table-box">
                                                    <tr>
                                                        <td colspan="2" class="boxt-text-cent">Result</td>
                                                    </tr>
                                                    <tr class="no-bottom-border">
                                                        <td>Passed & Promoted to Next Class/ Compartment/ Detained</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                    </tr>
                                                    <tr class="no-top-border">
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                    </tr>
<!--                                                    <tr>
                                                        <td>b) Position</td>
                                                        <td>1</td>
                                                    </tr>-->
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="table-box">
                                                    <tr class="no-bottom-border">
                                                        <td style="border-right: none">Class Teacher's Remark</td>
                                                        <td style="border-left: none">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                    </tr>
                                                    <tr class="no-top-border no-bottom-border">
                                                        <td style="border-right: none">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td style="border-left: none">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                    </tr>
                                                    <tr class="no-top-border">
                                                        <td style="border-right: none">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td style="border-left: none">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0"  width="100%" class="">
                                                    <tr>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                                    <tr>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>_________________</td>
                                                        <td>_________________</td>
                                                        <td>_________________</td>
                                                        <td>_________________</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Date</td>
                                                        <td>Class Teacher</td>
                                                        <td>Parent</td>
                                                        <td>Principal</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0"  width="100%" class="">
                                                    <tr>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="table-box">
                                                    <tr>
                                                        <td colspan="9">Scholastic Areas</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Grade</td>
                                                        <td class="boxt-text-cent">A1</td>
                                                        <td class="boxt-text-cent">A2</td>
                                                        <td class="boxt-text-cent">B1</td>
                                                        <td class="boxt-text-cent">B2</td>
                                                        <td class="boxt-text-cent">C1</td>
                                                        <td class="boxt-text-cent">C2</td>
                                                        <td class="boxt-text-cent">D</td>
                                                        <td class="boxt-text-cent">E (Fail)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Marks Range</td>
                                                        <td class="boxt-text-cent">91-100</td>
                                                        <td class="boxt-text-cent">81-90</td>
                                                        <td class="boxt-text-cent">71-80</td>
                                                        <td class="boxt-text-cent">61-70</td>
                                                        <td class="boxt-text-cent">51-60</td>
                                                        <td class="boxt-text-cent">41-50</td>
                                                        <td class="boxt-text-cent">33-40</td>
                                                        <td class="boxt-text-cent">0-32</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="9">Co - Scholastic Areas</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Grade</td>
                                                        <td colspan="2" class="boxt-text-cent">A</td>
                                                        <td colspan="2" class="boxt-text-cent">B</td>
                                                        <td class="boxt-text-cent">C</td>
                                                        <td colspan="2" class="boxt-text-cent">D</td>
                                                        <td class="boxt-text-cent">E</td>
                                                    </tr>
                                                    <tr>
                                                        <td>&nbsp;</td>
                                                        <td colspan="2" class="boxt-text-cent">Outstanding</td>
                                                        <td colspan="2" class="boxt-text-cent">Very Good</td>
                                                        <td class="boxt-text-cent">Good</td>
                                                        <td colspan="2" class="boxt-text-cent">Average</td>
                                                        <td class="boxt-text-cent">Fair</td>
                                                    </tr>
                                                </table>   
                                            </td>
                                        </tr>   
                                     
                                        <tr>
                                            <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0"  width="100%" class="">
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <div style="margin-top:10px"><h5>General Instructions:</h5></div>
                                                                <div>
                                                            <ol style="margin-left:20px;margin-top: 2px;">
                                                            <li>This achievement record mirrors the progress and achievement of your child in the scholastic and co-scholastic areas.  it is intended to help you to know and understand your child better.</li>
                                                            <li>This record is spread over two terms during one academic session.</li>
                                                            <li>Overall Result = 40% of Term 1 + 60% of Term 2.</li>
                                                            <li>The Focus is on identifying the talent of your child and empowering him/her with positive inputs.</li>
<!--                                                            <li>Student must obtain the qualifying grade (minimum grade D) in all the subjects under Scholastic area.</li>-->
                                                          </ol>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                    </table>
                    
                </div>
            </div>

        </div>
    </div>
    <p style="page-break-after: always"></p>
<?php }?>
</body>

</html>