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

    @page {
        size: auto;
        margin: 5mm;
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

        .table-box {
        font-size: 14px;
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
            margin-bottom: 8px;
        }
        
        .table-box td {
        border: 1px solid black;
        border-collapse: collapse;
      }
      
      .boxt-text-cent{
          text-align: center;
      }

    }
    </style>
</head>

<body>
    <?php foreach($student_marksheet as $marksheet){
        $student_detail = $marksheet['student_detail'];
        $marksheet = $marksheet['marksheet'];
        ?>
    <div style="width:800px; height:1125px; padding:10px; border: 3px solid #000000">
        <div style="width:775px; height:1100px; padding:10px;border: 1px solid #000000">
            <table class="header-tbl">
                <tr class="header-tbl-tr">
                    <td style="text-align: center"><img src="<?php echo base_url('backend/images/gnps_bw.jpeg') ?>"
                            height="140px" width="100%" /> </td>

                </tr>
            </table>

            <h3 style="text-align: center;margin-top: 50px">Report Card</h3>
            <h3 style="text-align: center;">Academic Session: 2020-21</h3>
            <div class="body-content" style="width:100vw;">
                <div class="main-box" style=" ">
<!--                    <ol style="padding-left:10px;background-image:url('<?php echo base_url("backend/images/image2.png") ?>');
                             background-repeat: no-repeat;
                             background-size: auto;
                             background-position: 50% 35%;
                             backdrop-filter:  opacity(0.1);
                             ">
                        
                    </ol>-->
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
                                                        <td valign="top" height="10"><?php echo str_replace('Class ','',$student_detail['class']).'('.$student_detail['section'].')';?></td>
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
                                                        <td colspan="2">&nbsp;</td>
                                                        <td colspan="3">Term 1</td>
                                                        <td colspan="3">Term 2</td>
                                                        <td>Overall Result</td>
                                                        <td>Grade</td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td>Sr. No.</td>
                                                        <td>Subject Name</td>
                                                        <td>Practical</td>
                                                        <td>Theory</td>
                                                        <td>Total</td>
                                                        <td>Practical</td>
                                                        <td>Theory</td>
                                                        <td>Total</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                     
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['English'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $half_yearly_practical_english = $marksheet['half_yearly']['practical']['English'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['English'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $yearly_practical_english = $marksheet['half_yearly']['practical']['English'];
                                                            $get_marks=0;
                                                            foreach($yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_practical_english_max_marks_avg=$get_marks;
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            $final_marks=$yearly_total+$half_yearly_total;
                                                            $grand_marks=$final_marks;
                                                            
                                                            if($final_marks>90 && $final_marks<=100){
                                                                $grade = 'A1';
                                                            }elseif($final_marks>80 && $final_marks<=90){
                                                                $grade = 'A2';
                                                            }elseif($final_marks>70 && $final_marks<=80){
                                                                $grade = 'B1';
                                                            }elseif($final_marks>60 && $final_marks<=70){
                                                                $grade = 'B2';
                                                            }elseif($final_marks>50 && $final_marks<=60){
                                                                $grade = 'C1';
                                                            }elseif($final_marks>40 && $final_marks<=50){
                                                                $grade = 'C2';
                                                            }elseif($final_marks>=33 && $final_marks<=40){
                                                                $grade = 'D';
                                                            }else{
                                                                $grade = 'E';
                                                            }
                                                            ?>
                                                        <td class="boxt-text-cent">1</td>
                                                        <td>English</td>
                                                        <td class="boxt-text-cent">
                                                           <?php echo round($half_yearly_practical_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_practical_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Accountancy'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $half_yearly_practical_english = $marksheet['half_yearly']['practical']['Accountancy'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['Accountancy'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $yearly_practical_english = $marksheet['half_yearly']['practical']['Accountancy'];
                                                            $get_marks=0;
                                                            foreach($yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_practical_english_max_marks_avg=$get_marks;
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            $final_marks=$yearly_total+$half_yearly_total;
                                                            $grand_marks+=$final_marks;
                                                            
                                                            if($final_marks>90 && $final_marks<=100){
                                                                $grade = 'A1';
                                                            }elseif($final_marks>80 && $final_marks<=90){
                                                                $grade = 'A2';
                                                            }elseif($final_marks>70 && $final_marks<=80){
                                                                $grade = 'B1';
                                                            }elseif($final_marks>60 && $final_marks<=70){
                                                                $grade = 'B2';
                                                            }elseif($final_marks>50 && $final_marks<=60){
                                                                $grade = 'C1';
                                                            }elseif($final_marks>40 && $final_marks<=50){
                                                                $grade = 'C2';
                                                            }elseif($final_marks>=33 && $final_marks<=40){
                                                                $grade = 'D';
                                                            }else{
                                                                $grade = 'E';
                                                            }
                                                            ?>
                                                        <td class="boxt-text-cent">2</td>
                                                        <td>Accountancy </td>
                                                        <td class="boxt-text-cent">
                                                           <?php echo round($half_yearly_practical_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_practical_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Business Studies'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $half_yearly_practical_english = $marksheet['half_yearly']['practical']['Business Studies'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['Business Studies'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $yearly_practical_english = $marksheet['half_yearly']['practical']['Business Studies'];
                                                            $get_marks=0;
                                                            foreach($yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_practical_english_max_marks_avg=$get_marks;
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            $final_marks=$yearly_total+$half_yearly_total;
                                                            $grand_marks+=$final_marks;
                                                            
                                                            if($final_marks>90 && $final_marks<=100){
                                                                $grade = 'A1';
                                                            }elseif($final_marks>80 && $final_marks<=90){
                                                                $grade = 'A2';
                                                            }elseif($final_marks>70 && $final_marks<=80){
                                                                $grade = 'B1';
                                                            }elseif($final_marks>60 && $final_marks<=70){
                                                                $grade = 'B2';
                                                            }elseif($final_marks>50 && $final_marks<=60){
                                                                $grade = 'C1';
                                                            }elseif($final_marks>40 && $final_marks<=50){
                                                                $grade = 'C2';
                                                            }elseif($final_marks>=33 && $final_marks<=40){
                                                                $grade = 'D';
                                                            }else{
                                                                $grade = 'E';
                                                            }
                                                            ?>
                                                        <td class="boxt-text-cent">2</td>
                                                        <td>Business Studies</td>
                                                        <td class="boxt-text-cent">
                                                           <?php echo round($half_yearly_practical_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_practical_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Economics'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $half_yearly_practical_english = $marksheet['half_yearly']['practical']['Economics'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['Economics'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $$get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $yearly_practical_english = $marksheet['half_yearly']['practical']['Economics'];
                                                            $get_marks=0;
                                                            foreach($yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_practical_english_max_marks_avg=$get_marks;
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            $final_marks=$yearly_total+$half_yearly_total;
                                                            $grand_marks+=$final_marks;
                                                            
                                                            if($final_marks>90 && $final_marks<=100){
                                                                $grade = 'A1';
                                                            }elseif($final_marks>80 && $final_marks<=90){
                                                                $grade = 'A2';
                                                            }elseif($final_marks>70 && $final_marks<=80){
                                                                $grade = 'B1';
                                                            }elseif($final_marks>60 && $final_marks<=70){
                                                                $grade = 'B2';
                                                            }elseif($final_marks>50 && $final_marks<=60){
                                                                $grade = 'C1';
                                                            }elseif($final_marks>40 && $final_marks<=50){
                                                                $grade = 'C2';
                                                            }elseif($final_marks>=33 && $final_marks<=40){
                                                                $grade = 'D';
                                                            }else{
                                                                $grade = 'E';
                                                            }
                                                            ?>
                                                        <td class="boxt-text-cent">4</td>
                                                        <td>Economics</td>
                                                        <td class="boxt-text-cent">
                                                           <?php echo round($half_yearly_practical_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_practical_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            //halferly exam
                                                            $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Applied Maths'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $half_yearly_practical_english = $marksheet['half_yearly']['practical']['Applied Maths'];
                                                            $get_marks=0;
                                                            foreach($half_yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            //final exam
                                                            $yearly_theory_english = $marksheet['yearly']['theory']['Applied Maths'];
                                                            $get_marks=0;
                                                            foreach($yearly_theory_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            $yearly_practical_english = $marksheet['half_yearly']['practical']['Applied Maths'];
                                                            $get_marks=0;
                                                            foreach($yearly_practical_english as $list){
                                                                $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            }
                                                            $yearly_practical_english_max_marks_avg=$get_marks;
                                                            $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            $final_marks=$yearly_total+$half_yearly_total;
                                                            $grand_marks+=$final_marks;
                                                            
                                                            if($final_marks>90 && $final_marks<=100){
                                                                $grade = 'A1';
                                                            }elseif($final_marks>80 && $final_marks<=90){
                                                                $grade = 'A2';
                                                            }elseif($final_marks>70 && $final_marks<=80){
                                                                $grade = 'B1';
                                                            }elseif($final_marks>60 && $final_marks<=70){
                                                                $grade = 'B2';
                                                            }elseif($final_marks>50 && $final_marks<=60){
                                                                $grade = 'C1';
                                                            }elseif($final_marks>40 && $final_marks<=50){
                                                                $grade = 'C2';
                                                            }elseif($final_marks>=33 && $final_marks<=40){
                                                                $grade = 'D';
                                                            }else{
                                                                $grade = 'E';
                                                            }
                                                            ?>
                                                        <td class="boxt-text-cent">5</td>
                                                        <td>Applied Maths</td>
                                                        <td class="boxt-text-cent">
                                                           <?php echo round($half_yearly_practical_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($half_yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_practical_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_theory_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($yearly_total);?></td>
                                                        <td class="boxt-text-cent"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php
                                                        $grand_marks_avg = round($grand_marks/5);
                                                        if($grand_marks_avg>90 && $grand_marks_avg<=100){
                                                                $grade = 'A1';
                                                            }elseif($grand_marks_avg>80 && $grand_marks_avg<=90){
                                                                $grade = 'A2';
                                                            }elseif($grand_marks_avg>70 && $grand_marks_avg<=80){
                                                                $grade = 'B1';
                                                            }elseif($grand_marks_avg>60 && $grand_marks_avg<=70){
                                                                $grade = 'B2';
                                                            }elseif($grand_marks_avg>50 && $grand_marks_avg<=60){
                                                                $grade = 'C1';
                                                            }elseif($grand_marks_avg>40 && $grand_marks_avg<=50){
                                                                $grade = 'C2';
                                                            }elseif($grand_marks_avg>=33 && $grand_marks_avg<=40){
                                                                $grade = 'D';
                                                            }else{
                                                                $grade = 'E';
                                                            }
                                                            ?>
                                                        <td colspan="8"  class="boxt-text-cent">Grand Total</td>
                                                        <td class="boxt-text-cent"><?php echo round($grand_marks);?></td>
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
                                            <td valign="top" <td valign="top" colspan="2">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="table-box">
                                                    <tr>
                                                        <td>Co-scholastic Area [On a 5 point (A-E) grading scale]</td>
                                                        <td class="boxt-text-cent">Grade</td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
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
                                                            $periodic_english = $marksheet['co_scholastic']['General Studies'];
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
                                                        <td>General Studies</td>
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
                                                    <tr>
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
                                                    <tr class="no-top-border">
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
                                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                                    <tr>
                                                        <td>Place :</td>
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
                                                        <td class="boxt-text-cent">90-100</td>
                                                        <td class="boxt-text-cent">80-90</td>
                                                        <td class="boxt-text-cent">70-80</td>
                                                        <td class="boxt-text-cent">60-70</td>
                                                        <td class="boxt-text-cent">50-60</td>
                                                        <td class="boxt-text-cent">40-50</td>
                                                        <td class="boxt-text-cent">33-40</td>
                                                        <td class="boxt-text-cent">0-33</td>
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
                                                            <li>Overall Result = 50% of Term 1 + 50% of Term 2.</li>
                                                            <li>The Focus is on identifying the talent of your child and empowering him/her with positive inputs.</li>
                                                            <!--<li>Student must obtain the qualifying grade (minimum grade D) in all the subjects under Scholastic area.</li>-->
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