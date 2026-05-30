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

        ol li:before {
            margin-bottom: 8px;
            padding-left: 15px;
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
            <h3 style="text-align: center;">Academic Session: <?php echo (isset($session))?$session[0]['session']:'';?></h3>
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
                                                        <td colspan="2" class="boxt-text-cent" style="border-bottom: none;">Scholastic Area</td>
                                                        <td colspan="3" class="boxt-text-cent" style="border-left: none;border-bottom: none;">Term 1</td>
                                                        <td colspan="3" class="boxt-text-cent" style="border-left: none;border-bottom: none;">Term 2</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">Overall Result</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">Grade</td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td style="border-bottom: none;">Sr. No.</td>
                                                        <td style="border-left: none;border-bottom: none;">Subject Name</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">Practical</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">Theory</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">Total</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">Practical</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">Theory</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">Total</td>
                                                        <td style="border-left: none;border-bottom: none;">&nbsp;</td>
                                                        <td style="border-left: none;border-bottom: none;">&nbsp;</td>
                                                    </tr>
                                                     
                                                    <tr>
                                                        <?php                                                                                                                       
                                                            // $half_yearly_practical_english = $marksheet['half_yearly']['practical']['English'];
                                                            // // print_r($half_yearly_practical_english);die;
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_english as $list){
                                                            //     $get_marks+=($list['get_marks']/$list['max_marks'])*10;
                                                            // }
                                                            // $half_yearly_practical_english_max_marks_avg = round($get_marks);
                                                            $half_yearly_practical_english = $marksheet['half_yearly']['practical']['English'];
                                                            $get_practical_english_marks  = $half_yearly_practical_english[0]['get_marks'] ?? 0;
                                                            $practical_english_max_marks  = $half_yearly_practical_english[0]['max_marks'] ?? 1;                                                                                    

                                                            if ($practical_english_max_marks == 30) {                                                             
                                                                $target = 15;
                                                               
                                                            } elseif ($practical_english_max_marks == 20 ) {
                                                                $target = 10;
                                                                
                                                            } else {
                                                                                                                               
                                                            }
                                                           
                                                           $half_yearly_practical_english_max_marks_avg = round(($get_practical_english_marks / $practical_english_max_marks)*$target);
                                                            
                                                           //Half Yearly
                                                            $healf_yearly_english_theory_term1 = $marksheet['half_yearly']['theory']['English'] ?? [];

                                                            // PA1
                                                            $get_pa1_english_marks  = $healf_yearly_english_theory_term1[0]['get_marks'] ?? 0;
                                                            $pa1_english_max_marks  = $healf_yearly_english_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 1
                                                            $get_term1_english_marks = $healf_yearly_english_theory_term1[1]['get_marks'] ?? 0;
                                                            $term1_english_max_marks = $healf_yearly_english_theory_term1[1]['max_marks'] ?? 1;
                                                            $healf_yearly_marks =    $get_pa1_english_marks +  $get_term1_english_marks;
                                                            // Detect scaling pattern
                                                            if ($pa1_english_max_marks == 40 && $term1_english_max_marks == 80) {                                                             
                                                                $target = 40;
                                                                $total_marks = $pa1_english_max_marks + $term1_english_max_marks;
                                                            } elseif ($pa1_english_max_marks == 35 && $term1_english_max_marks == 70) {
                                                                $target = 35;
                                                                $total_marks = $pa1_english_max_marks + $term1_english_max_marks;
                                                            } else {
                                                                $pa1_target = 0;
                                                                $term1_target = 0;
                                                            }
                                                            $healy_yearly_theory_english_average = round(($healf_yearly_marks /  $total_marks) * $target);

                                                           $half_yearly_english_average = round($healy_yearly_theory_english_average + $half_yearly_practical_english_max_marks_avg);
                                                           
                                                           //Yearly
                                                           $yearly_practical_english = $marksheet['yearly']['practical']['English'];
                                                          
                                                           $get_yearly_practical_english_marks  = $yearly_practical_english[0]['get_marks'] ?? 0;
                                                           $yearly_practical_english_max_marks  = $yearly_practical_english[0]['max_marks'] ?? 1;                                                                                    

                                                           if ($yearly_practical_english_max_marks == 30) {                                                             
                                                               $target = 15;
                                                              
                                                           } elseif ($yearly_practical_english_max_marks == 20 ) {
                                                               $target = 10;
                                                               
                                                           } else {
                                                                                                                              
                                                           }
                                                          
                                                          $yearly_practical_english_max_marks_avg = round(($get_yearly_practical_english_marks / $yearly_practical_english_max_marks)*$target);
                                                        

                                                            $yearly_english_theory_term1 = $marksheet['yearly']['theory']['English'] ?? [];
                                                            // print_r($yearly_english_theory_term1);die;                                       

                                                            // PA2
                                                            $get_pa1_theory_english_marks  = $yearly_english_theory_term1[0]['get_marks'] ?? 0;
                                                            $theory_pa1_english_max_marks  = $yearly_english_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 2
                                                            $get_term2_english_marks = $yearly_english_theory_term1[1]['get_marks'] ?? 0;
                                                            $term2_english_max_marks = $yearly_english_theory_term1[1]['max_marks'] ?? 1;
                                                            $yearly_marks =    $get_pa1_theory_english_marks +  $get_term2_english_marks;
                                                            
                                                            if ($theory_pa1_english_max_marks == 40 && $term2_english_max_marks == 80) {
                                                                 // $pa1_target = 10;
                                                                 $target = 40;
                                                                 $total_marks = $theory_pa1_english_max_marks + $term2_english_max_marks;
                                                               
                                                            } elseif ($theory_pa1_english_max_marks == 35 && $term2_english_max_marks == 70) {
                                                                 // $pa1_target = 10;
                                                                 $target = 35;
                                                                 $total_marks = $theory_pa1_english_max_marks + $term2_english_max_marks;
                                                            } else {
                                                                $target = 0;
                                                                
                                                            }                                                                                                                  
                                                            $yearly_theory_english_average = round(($yearly_marks /  $total_marks) * $target);

                                                            $yearly_english_average = round($yearly_theory_english_average + $yearly_practical_english_max_marks_avg);

                                                            $final_marks = round($half_yearly_english_average + $yearly_english_average);                          

                                                            $grand_marks=round($final_marks);
                                                            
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
                                                        <td style="border-bottom: none;">1.</td>
                                                        <td style="border-left: none;border-bottom: none;">English</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_practical_english_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($healy_yearly_theory_english_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_english_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_practical_english_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_english_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_english_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            // //halferly exam
                                                            // $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Biology'];
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_theory_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            // $half_yearly_practical_english = $marksheet['half_yearly']['practical']['Biology'];
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            // $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            // //final exam
                                                            // $yearly_theory_english = $marksheet['yearly']['theory']['Biology'];
                                                            // $get_marks=0;
                                                            // foreach($yearly_theory_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            // $yearly_practical_english = $marksheet['yearly']['practical']['Biology'];
                                                            // $get_marks=0;
                                                            // foreach($yearly_practical_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $yearly_practical_english_max_marks_avg=$get_marks;
                                                            // $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            //  //Half Yearly
                                                            //  $healf_yearly_biology_theory_term1 = $marksheet['half_yearly']['theory']['Biology'] ?? [];

                                                            //  // PA1
                                                            //  $get_pa1_biology_marks  = $healf_yearly_biology_theory_term1[0]['get_marks'] ?? 0;
                                                            //  $pa1_biology_max_marks  = $healf_yearly_biology_theory_term1[0]['max_marks'] ?? 1;
                                                             
                                                            //  // TERM 1
                                                            //  $get_term1_biology_marks = $healf_yearly_biology_theory_term1[1]['get_marks'] ?? 0;
                                                            //  $term1_biology_max_marks = $healf_yearly_biology_theory_term1[1]['max_marks'] ?? 1;
                                                             
                                                            //  // Detect scaling pattern
                                                            //  if ($pa1_biology_max_marks == 40 && $term1_biology_max_marks == 80) {
                                                            //      $pa1_target = 10;
                                                            //      $term1_target = 40;
                                                            //  } elseif ($pa1_biology_max_marks == 35 && $term1_biology_max_marks == 70) {
                                                            //      $pa1_target = 15;
                                                            //      $term1_target = 35;
                                                            //  } else {
                                                            //      $pa1_target = 0;
                                                            //      $term1_target = 0;
                                                            //  }
                                                             
                                                            //  // Scale marks (✔ fixed variable names)
                                                            //  $pa1_biology_scaled   = round(($get_pa1_biology_marks / $pa1_biology_max_marks) * $pa1_target);
                                                            //  $term1_biology_scaled = round(($get_term1_biology_marks / $term1_biology_max_marks) * $term1_target);
                                                             
                                                            //  // Final theory out of 50
                                                            //  $healy_yearly_biology_average = $pa1_biology_scaled + $term1_biology_scaled;
 
                                                            //  // Yearly exam
 
                                                            //  $yearly_biology_theory_term1 = $marksheet['yearly']['theory']['Biology'] ?? [];
                                                            //  // print_r($yearly_english_theory_term1);die;
                                                           
 
                                                            //  // PA2
                                                            //  $get_pa1_theory_biology_marks  = $yearly_biology_theory_term1[0]['get_marks'] ?? 0;
                                                            //  $theory_pa1_biology_max_marks  = $yearly_biology_theory_term1[0]['max_marks'] ?? 1;
                                                             
                                                            //  // TERM 2
                                                            //  $get_term2_biology_marks = $yearly_biology_theory_term1[1]['get_marks'] ?? 0;
                                                            //  $term2_biology_max_marks = $yearly_biology_theory_term1[1]['max_marks'] ?? 1;
                                                             
                                                            //  if ($theory_pa1_biology_max_marks == 40 && $term2_biology_max_marks == 80) {
                                                            //      $pa1_target = 10;
                                                            //      $term1_target = 40;
                                                            //  } elseif ($theory_pa1_biology_max_marks == 35 && $term2_biology_max_marks == 70) {
                                                            //      $pa1_target = 15;
                                                            //      $term1_target = 35;
                                                            //  } else {
                                                            //      $pa1_target = 0;
                                                            //      $term1_target = 0;
                                                            //  }                                                                                                                  
                                                            //  // Scale marks
                                                            //  $pa2_biology_scaled   = round(($get_pa1_theory_biology_marks / $theory_pa1_biology_max_marks) * $pa1_target);
                                                            //  $term2_biology_scaled = round(($get_term2_biology_marks / $term2_biology_max_marks) * $term1_target);
                                                             
                                                            //  // Final theory out of 50
                                                            //  $yearly_biology_average = $pa2_biology_scaled + $term2_biology_scaled;
                                                          
                                                            //  $final_marks = $yearly_biology_average + $healy_yearly_biology_average;

                                                            // $half_yearly_practical_biology = $marksheet['half_yearly']['practical']['Biology'];
                                                            // // print_r($half_yearly_practical_english);die;
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_biology as $list){
                                                            //     $get_marks+=($list['get_marks']/$list['max_marks'])*10;
                                                            // }
                                                            // $half_yearly_practical_biology_max_marks_avg = round($get_marks);

                                                            $half_yearly_practical_biology = $marksheet['half_yearly']['practical']['Biology'];
                                                            $get_practical_biology_marks  = $half_yearly_practical_biology[0]['get_marks'] ?? 0;
                                                            $practical_biology_max_marks  = $half_yearly_practical_biology[0]['max_marks'] ?? 1;                                                                                    

                                                            if ($practical_biology_max_marks == 30) {                                                             
                                                                $target = 15;
                                                               
                                                            } elseif ($practical_biology_max_marks == 20 ) {
                                                                $target = 10;
                                                                
                                                            } else {
                                                                                                                               
                                                            }
                                                           
                                                           $half_yearly_practical_biology_max_marks_avg = round(($get_practical_biology_marks / $practical_biology_max_marks)*$target);
                                                            
                                                           //Half Yearly
                                                            $healf_yearly_biology_theory_term1 = $marksheet['half_yearly']['theory']['Biology'] ?? [];

                                                            // PA1
                                                            $get_pa1_biology_marks  = $healf_yearly_biology_theory_term1[0]['get_marks'] ?? 0;
                                                            $pa1_biology_max_marks  = $healf_yearly_biology_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 1
                                                            $get_term1_biology_marks = $healf_yearly_biology_theory_term1[1]['get_marks'] ?? 0;
                                                            $term1_biology_max_marks = $healf_yearly_biology_theory_term1[1]['max_marks'] ?? 1;
                                                            $healf_yearly_marks =    $get_pa1_biology_marks +  $get_term1_biology_marks;
                                                            // Detect scaling pattern
                                                            if ($pa1_biology_max_marks == 40 && $term1_biology_max_marks == 80) {                                                             
                                                                $target = 40;
                                                                $total_marks = $pa1_biology_max_marks + $term1_biology_max_marks;
                                                            } elseif ($pa1_biology_max_marks == 35 && $term1_biology_max_marks == 70) {
                                                                $target = 35;
                                                                $total_marks = $pa1_biology_max_marks + $term1_biology_max_marks;
                                                            } else {
                                                                $pa1_target = 0;
                                                                $term1_target = 0;
                                                            }
                                                            $healy_yearly_theory_biology_average = round(($healf_yearly_marks /  $total_marks) * $target);

                                                           $half_yearly_biology_average = round($healy_yearly_theory_biology_average + $half_yearly_practical_biology_max_marks_avg);
                                                            
                                                      
                                                         //Yearly
                                                         $yearly_practical_biology = $marksheet['yearly']['practical']['Biology'];
                                                          
                                                         $get_yearly_practical_biology_marks  = $yearly_practical_biology[0]['get_marks'] ?? 0;
                                                         $yearly_practical_biology_max_marks  = $yearly_practical_biology[0]['max_marks'] ?? 1;                                                                                    

                                                         if ($yearly_practical_biology_max_marks == 30) {                                                             
                                                             $target = 15;
                                                            
                                                         } elseif ($yearly_practical_biology_max_marks == 20 ) {
                                                             $target = 10;
                                                             
                                                         } else {
                                                                                                                            
                                                         }
                                                        
                                                        $yearly_practical_biology_max_marks_avg = round(($get_yearly_practical_biology_marks / $yearly_practical_biology_max_marks)*$target);

                                                            // Yearly exam

                                                            $yearly_biology_theory_term1 = $marksheet['yearly']['theory']['Biology'] ?? [];
                                                            // print_r($yearly_biology_theory_term1);die;                                       

                                                            // PA2
                                                            $get_pa1_theory_biology_marks  = $yearly_biology_theory_term1[0]['get_marks'] ?? 0;
                                                            $theory_pa1_biology_max_marks  = $yearly_biology_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 2
                                                            $get_term2_biology_marks = $yearly_biology_theory_term1[1]['get_marks'] ?? 0;
                                                            $term2_biology_max_marks = $yearly_biology_theory_term1[1]['max_marks'] ?? 1;
                                                            $yearly_marks =    $get_pa1_theory_biology_marks +  $get_term2_biology_marks;
                                                            
                                                            if ($theory_pa1_biology_max_marks == 40 && $term2_biology_max_marks == 80) {
                                                                 // $pa1_target = 10;
                                                                 $target = 40;
                                                                 $total_marks = $theory_pa1_biology_max_marks + $term2_biology_max_marks;
                                                               
                                                            } elseif ($theory_pa1_biology_max_marks == 35 && $term2_biology_max_marks == 70) {
                                                                 // $pa1_target = 10;
                                                                 $target = 35;
                                                                 $total_marks = $theory_pa1_biology_max_marks + $term2_biology_max_marks;
                                                            } else {
                                                                $target = 0;
                                                                
                                                            }                                                                                                                  
                                                            $yearly_theory_biology_average = round(($yearly_marks /  $total_marks) * $target);

                                                            $yearly_biology_average = round($yearly_theory_biology_average + $yearly_practical_biology_max_marks_avg);

                                                            $final_marks = round($half_yearly_biology_average + $yearly_biology_average); 
                                                            $grand_marks+=round($final_marks);
                                                            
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
                                                        <td style="border-bottom: none;">2.</td>
                                                        <td style="border-left: none;border-bottom: none;">Biology</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_practical_biology_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($healy_yearly_theory_biology_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_biology_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_practical_biology_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_biology_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_biology_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            // //halferly exam
                                                            // $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Physics'];
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_theory_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            // $half_yearly_practical_english = $marksheet['half_yearly']['practical']['Physics'];
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_english as $list){
                                                            //     $max_marks+=$list['max_marks'];
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            // $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            // //final exam
                                                            // $yearly_theory_english = $marksheet['yearly']['theory']['Physics'];
                                                            // $get_marks=0;
                                                            // foreach($yearly_theory_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            // $yearly_practical_english = $marksheet['yearly']['practical']['Physics'];
                                                            // $get_marks=0;
                                                            // foreach($yearly_practical_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $yearly_practical_english_max_marks_avg=$get_marks;
                                                            // $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            // //Half Yearly
                                                            // $healf_yearly_physics_theory_term1 = $marksheet['half_yearly']['theory']['Physics'] ?? [];

                                                            // // PA1
                                                            // $get_pa1_physics_marks  = $healf_yearly_physics_theory_term1[0]['get_marks'] ?? 0;
                                                            // $pa1_physics_max_marks  = $healf_yearly_physics_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // // TERM 1
                                                            // $get_term1_physics_marks = $healf_yearly_physics_theory_term1[1]['get_marks'] ?? 0;
                                                            // $term1_physics_max_marks = $healf_yearly_physics_theory_term1[1]['max_marks'] ?? 1;
                                                            
                                                            // // Detect scaling pattern
                                                            // if ($pa1_physics_max_marks == 40 && $term1_physics_max_marks == 80) {
                                                            //     $pa1_target = 10;
                                                            //     $term1_target = 40;
                                                            // } elseif ($pa1_physics_max_marks == 35 && $term1_physics_max_marks == 70) {
                                                            //     $pa1_target = 15;
                                                            //     $term1_target = 35;
                                                            // } else {
                                                            //     $pa1_target = 0;
                                                            //     $term1_target = 0;
                                                            // }
                                                            
                                                            // // Scale marks (✔ fixed variable names)
                                                            // $pa1_physics_scaled   = round(($get_pa1_physics_marks / $pa1_physics_max_marks) * $pa1_target);
                                                            // $term1_physics_scaled = round(($get_term1_physics_marks / $term1_physics_max_marks) * $term1_target);
                                                            
                                                            // // Final theory out of 50
                                                            // $healy_yearly_physics_average = $pa1_physics_scaled + $term1_physics_scaled;

                                                            // // Yearly exam

                                                            // $yearly_physics_theory_term1 = $marksheet['yearly']['theory']['Physics'] ?? [];
                                                            // // print_r($yearly_english_theory_term1);die;
                                                          

                                                            // // PA2
                                                            // $get_pa1_theory_physics_marks  = $yearly_physics_theory_term1[0]['get_marks'] ?? 0;
                                                            // $theory_pa1_physics_max_marks  = $yearly_physics_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // // TERM 2
                                                            // $get_term2_physics_marks = $yearly_physics_theory_term1[1]['get_marks'] ?? 0;
                                                            // $term2_physics_max_marks = $yearly_physics_theory_term1[1]['max_marks'] ?? 1;
                                                            
                                                            // if ($theory_pa1_physics_max_marks == 40 && $term2_physics_max_marks == 80) {
                                                            //     $pa1_target = 10;
                                                            //     $term1_target = 40;
                                                            // } elseif ($theory_pa1_physics_max_marks == 35 && $term2_physics_max_marks == 70) {
                                                            //     $pa1_target = 15;
                                                            //     $term1_target = 35;
                                                            // } else {
                                                            //     $pa1_target = 0;
                                                            //     $term1_target = 0;
                                                            // }                                                                                                                  
                                                            // // Scale marks
                                                            // $pa2_physics_scaled   = round(($get_pa1_theory_physics_marks / $theory_pa1_physics_max_marks) * $pa1_target);
                                                            // $term2_physics_scaled = round(($get_term2_physics_marks / $term2_physics_max_marks) * $term1_target);
                                                            
                                                            // // Final theory out of 50
                                                            // $yearly_physics_average = $pa2_physics_scaled + $term2_physics_scaled;
                                                         
                                                            // $final_marks = $yearly_physics_average + $healy_yearly_physics_average;
                                                            // $half_yearly_practical_physics = $marksheet['half_yearly']['practical']['Physics'];
                                                            // // print_r($half_yearly_practical_english);die;
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_physics as $list){
                                                            //     $get_marks+=($list['get_marks']/$list['max_marks'])*10;
                                                            // }
                                                            // $half_yearly_practical_physics_max_marks_avg = round($get_marks);

                                                            $half_yearly_practical_physics = $marksheet['half_yearly']['practical']['Physics'];
                                                            // print_r($half_yearly_practical_physical_edu);die;
                                                            // PA1
                                                            $get_practical_physics_marks  = $half_yearly_practical_physics[0]['get_marks'] ?? 0;
                                                            $practical_physics_max_marks  = $half_yearly_practical_physics[0]['max_marks'] ?? 1;                                                                                    
                                                            // $healf_yearly_practical__marks =    $get_practical_physics_marks +  $get_term1_physics_marks;
                                                            // print_r($healf_yearly_marks);die;
                                                            // Detect scaling pattern
                                                            if ($practical_physics_max_marks == 30) {                                                             
                                                                $target = 15;
                                                               
                                                            } elseif ($practical_physics_max_marks == 20 ) {
                                                                $target = 10;
                                                                
                                                            } else {
                                                                                                                               
                                                            }
                                                           
                                                           $half_yearly_practical_physics_max_marks_avg = round(($get_practical_physics_marks / $practical_physics_max_marks)*$target);
                                                            
                                                           //Half Yearly
                                                            $healf_yearly_physics_theory_term1 = $marksheet['half_yearly']['theory']['Physics'] ?? [];

                                                            // PA1
                                                            $get_pa1_physics_marks  = $healf_yearly_physics_theory_term1[0]['get_marks'] ?? 0;
                                                            $pa1_physics_max_marks  = $healf_yearly_physics_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 1
                                                            $get_term1_physics_marks = $healf_yearly_physics_theory_term1[1]['get_marks'] ?? 0;
                                                            $term1_physics_max_marks = $healf_yearly_physics_theory_term1[1]['max_marks'] ?? 1;
                                                            $healf_yearly_marks =    $get_pa1_physics_marks +  $get_term1_physics_marks;
                                                            // Detect scaling pattern
                                                            if ($pa1_physics_max_marks == 40 && $term1_physics_max_marks == 80) {                                                             
                                                                $target = 40;
                                                                $total_marks = $pa1_physics_max_marks + $term1_physics_max_marks;
                                                            } elseif ($pa1_physics_max_marks == 35 && $term1_physics_max_marks == 70) {
                                                                $target = 35;
                                                                $total_marks = $pa1_physics_max_marks + $term1_physics_max_marks;
                                                            } else {
                                                                $pa1_target = 0;
                                                                $term1_target = 0;
                                                            }
                                                            $healy_yearly_theory_physics_average = round(($healf_yearly_marks /  $total_marks) * $target);

                                                           $half_yearly_physics_average = round($healy_yearly_theory_physics_average + $half_yearly_practical_physics_max_marks_avg);
                                                            
                                                    

                                                         //Yearly
                                                         $yearly_practical_physics = $marksheet['yearly']['practical']['Physics'];
                                                          
                                                         $get_yearly_practical_physics_marks  = $yearly_practical_physics[0]['get_marks'] ?? 0;
                                                         $yearly_practical_physics_max_marks  = $yearly_practical_physics[0]['max_marks'] ?? 1;                                                                                    

                                                         if ($yearly_practical_physics_max_marks == 30) {                                                             
                                                             $target = 15;
                                                            
                                                         } elseif ($yearly_practical_physics_max_marks == 20 ) {
                                                             $target = 10;
                                                             
                                                         } else {
                                                                                                                            
                                                         }
                                                        
                                                        $yearly_practical_physics_max_marks_avg = round(($get_yearly_practical_physics_marks / $yearly_practical_physics_max_marks)*$target);

                                                            // Yearly exam

                                                            $yearly_physics_theory_term1 = $marksheet['yearly']['theory']['Physics'] ?? [];
                                                            // print_r($yearly_physics_theory_term1);die;                                       

                                                            // PA2
                                                            $get_pa1_theory_physics_marks  = $yearly_physics_theory_term1[0]['get_marks'] ?? 0;
                                                            $theory_pa1_physics_max_marks  = $yearly_physics_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 2
                                                            $get_term2_physics_marks = $yearly_physics_theory_term1[1]['get_marks'] ?? 0;
                                                            $term2_physics_max_marks = $yearly_physics_theory_term1[1]['max_marks'] ?? 1;
                                                            $yearly_marks =    $get_pa1_theory_physics_marks +  $get_term2_physics_marks;
                                                            
                                                            if ($theory_pa1_physics_max_marks == 40 && $term2_physics_max_marks == 80) {
                                                                 // $pa1_target = 10;
                                                                 $target = 40;
                                                                 $total_marks = $theory_pa1_physics_max_marks + $term2_physics_max_marks;
                                                               
                                                            } elseif ($theory_pa1_physics_max_marks == 35 && $term2_physics_max_marks == 70) {
                                                                 // $pa1_target = 10;
                                                                 $target = 35;
                                                                 $total_marks = $theory_pa1_physics_max_marks + $term2_physics_max_marks;
                                                            } else {
                                                                $target = 0;
                                                                
                                                            }                                                                                                                  
                                                            $yearly_theory_physics_average = round(($yearly_marks /  $total_marks) * $target);

                                                            $yearly_physics_average = round($yearly_theory_physics_average + $yearly_practical_physics_max_marks_avg);

                                                            $final_marks = round($half_yearly_physics_average + $yearly_physics_average); 
                                                           
                                                            $grand_marks+=round($final_marks);
                                                            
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
                                                        <td style="border-bottom: none;">3.</td>
                                                        <td style="border-left: none;border-bottom: none;">Physics</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_practical_physics_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($healy_yearly_theory_physics_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_physics_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_practical_physics_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_physics_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_physics_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            // //halferly exam
                                                            // $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Chemistry'];
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_theory_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            // $half_yearly_practical_english = $marksheet['half_yearly']['practical']['Chemistry'];
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            // $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            // //final exam
                                                            // $yearly_theory_english = $marksheet['yearly']['theory']['Chemistry'];
                                                            // $get_marks=0;
                                                            // foreach($yearly_theory_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            // $yearly_practical_english = $marksheet['yearly']['practical']['Chemistry'];
                                                            // $get_marks=0;
                                                            // foreach($yearly_practical_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $yearly_practical_english_max_marks_avg=$get_marks;
                                                            // $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            // $final_marks=($yearly_total+$half_yearly_total)/2;

                                                             //Half Yearly
                                                            //  $healf_yearly_chemistry_theory_term1 = $marksheet['half_yearly']['theory']['Chemistry'] ?? [];

                                                            //  // PA1
                                                            //  $get_pa1_chemistry_marks  = $healf_yearly_chemistry_theory_term1[0]['get_marks'] ?? 0;
                                                            //  $pa1_chemistry_max_marks  = $healf_yearly_chemistry_theory_term1[0]['max_marks'] ?? 1;
                                                             
                                                            //  // TERM 1
                                                            //  $get_term1_chemistry_marks = $healf_yearly_chemistry_theory_term1[1]['get_marks'] ?? 0;
                                                            //  $term1_chemistry_max_marks = $healf_yearly_chemistry_theory_term1[1]['max_marks'] ?? 1;
                                                             
                                                            //  // Detect scaling pattern
                                                            //  if ($pa1_chemistry_max_marks == 40 && $term1_chemistry_max_marks == 80) {
                                                            //      $pa1_target = 10;
                                                            //      $term1_target = 40;
                                                            //  } elseif ($pa1_chemistry_max_marks == 35 && $term1_chemistry_max_marks == 70) {
                                                            //      $pa1_target = 15;
                                                            //      $term1_target = 35;
                                                            //  } else {
                                                            //      $pa1_target = 0;
                                                            //      $term1_target = 0;
                                                            //  }
                                                             
                                                            //  // Scale marks (✔ fixed variable names)
                                                            //  $pa1_chemistry_scaled   = round(($get_pa1_chemistry_marks / $pa1_chemistry_max_marks) * $pa1_target);
                                                            //  $term1_chemistry_scaled = round(($get_term1_chemistry_marks / $term1_chemistry_max_marks) * $term1_target);
                                                             
                                                            //  // Final theory out of 50
                                                            //  $healy_yearly_chemistry_average = $pa1_chemistry_scaled + $term1_chemistry_scaled;
 
                                                            //  // Yearly exam
 
                                                            //  $yearly_chemistry_theory_term1 = $marksheet['yearly']['theory']['Chemistry'] ?? [];
                                                            //  // print_r($yearly_english_theory_term1);die;
                                                           
 
                                                            //  // PA2
                                                            //  $get_pa1_theory_chemistry_marks  = $yearly_chemistry_theory_term1[0]['get_marks'] ?? 0;
                                                            //  $theory_pa1_chemistry_max_marks  = $yearly_chemistry_theory_term1[0]['max_marks'] ?? 1;
                                                             
                                                            //  // TERM 2
                                                            //  $get_term2_chemistry_marks = $yearly_chemistry_theory_term1[1]['get_marks'] ?? 0;
                                                            //  $term2_chemistry_max_marks = $yearly_chemistry_theory_term1[1]['max_marks'] ?? 1;
                                                             
                                                            //  if ($theory_pa1_chemistry_max_marks == 40 && $term2_chemistry_max_marks == 80) {
                                                            //      $pa1_target = 10;
                                                            //      $term1_target = 40;
                                                            //  } elseif ($theory_pa1_chemistry_max_marks == 35 && $term2_chemistry_max_marks == 70) {
                                                            //      $pa1_target = 15;
                                                            //      $term1_target = 35;
                                                            //  } else {
                                                            //      $pa1_target = 0;
                                                            //      $term1_target = 0;
                                                            //  }                                                                                                                  
                                                            //  // Scale marks
                                                            //  $pa2_chemistry_scaled   = round(($get_pa1_theory_chemistry_marks / $theory_pa1_chemistry_max_marks) * $pa1_target);
                                                            //  $term2_chemistry_scaled = round(($get_term2_chemistry_marks / $term2_chemistry_max_marks) * $term1_target);
                                                             
                                                            //  // Final theory out of 50
                                                            //  $yearly_chemistry_average = $pa2_chemistry_scaled + $term2_chemistry_scaled;
                                                          
                                                            //  $final_marks = $yearly_chemistry_average + $healy_yearly_chemistry_average;
                                                            // $half_yearly_practical_chemistry = $marksheet['half_yearly']['practical']['Chemistry'];
                                                            // // print_r($half_yearly_practical_english);die;
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_chemistry as $list){
                                                            //     $get_marks+=($list['get_marks']/$list['max_marks'])*10;
                                                            // }
                                                            // $half_yearly_practical_chemistry_max_marks_avg = round($get_marks);
                                                            $half_yearly_practical_chemistry = $marksheet['half_yearly']['practical']['Chemistry'];
                                                            // print_r($half_yearly_practical_physical_edu);die;
                                                            // PA1
                                                            $get_practical_chemistry_marks  = $half_yearly_practical_chemistry[0]['get_marks'] ?? 0;
                                                            $practical_chemistry_max_marks  = $half_yearly_practical_chemistry[0]['max_marks'] ?? 1;                                                                                    
                                                            // $healf_yearly_practical__marks =    $get_practical_chemistry_marks +  $get_term1_chemistry_marks;
                                                            // print_r($healf_yearly_marks);die;
                                                            // Detect scaling pattern
                                                            if ($practical_chemistry_max_marks == 30) {                                                             
                                                                $target = 15;
                                                               
                                                            } elseif ($practical_chemistry_max_marks == 20 ) {
                                                                $target = 10;
                                                                
                                                            } else {
                                                                                                                               
                                                            }
                                                           
                                                           $half_yearly_practical_chemistry_max_marks_avg = round(($get_practical_chemistry_marks / $practical_chemistry_max_marks)*$target);
                                                            
                                                           //Half Yearly
                                                            $healf_yearly_chemistry_theory_term1 = $marksheet['half_yearly']['theory']['Chemistry'] ?? [];

                                                            // PA1
                                                            $get_pa1_chemistry_marks  = $healf_yearly_chemistry_theory_term1[0]['get_marks'] ?? 0;
                                                            $pa1_chemistry_max_marks  = $healf_yearly_chemistry_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 1
                                                            $get_term1_chemistry_marks = $healf_yearly_chemistry_theory_term1[1]['get_marks'] ?? 0;
                                                            $term1_chemistry_max_marks = $healf_yearly_chemistry_theory_term1[1]['max_marks'] ?? 1;
                                                            $healf_yearly_marks =    round($get_pa1_chemistry_marks +  $get_term1_chemistry_marks);
                                                            // print_r($healf_yearly_marks);die;//49.5
                                                            // Detect scaling pattern
                                                            if ($pa1_chemistry_max_marks == 40 && $term1_chemistry_max_marks == 80) {                                                             
                                                                $target = 40;
                                                                $total_marks = $pa1_chemistry_max_marks + $term1_chemistry_max_marks;
                                                            } elseif ($pa1_chemistry_max_marks == 35 && $term1_chemistry_max_marks == 70) {
                                                                $target = 35;
                                                                $total_marks = $pa1_chemistry_max_marks + $term1_chemistry_max_marks;
                                                            } else {
                                                                $pa1_target = 0;
                                                                $term1_target = 0;
                                                            }
                                                            // print_r($total_marks);die;
                                                            $healy_yearly_theory_chemistry_average = round(($healf_yearly_marks /  $total_marks) * $target);
                                                            // print_r($healy_yearly_theory_chemistry_average);die;

                                                           $half_yearly_chemistry_average = round($healy_yearly_theory_chemistry_average + $half_yearly_practical_chemistry_max_marks_avg);
                                                            
                                                    
                                                         //Yearly
                                                         $yearly_practical_chemistry = $marksheet['yearly']['practical']['Chemistry'];
                                                          
                                                         $get_yearly_practical_chemistry_marks  = $yearly_practical_chemistry[0]['get_marks'] ?? 0;
                                                         $yearly_practical_chemistry_max_marks  = $yearly_practical_chemistry[0]['max_marks'] ?? 1;                                                                                    

                                                         if ($yearly_practical_chemistry_max_marks == 30) {                                                             
                                                             $target = 15;
                                                            
                                                         } elseif ($yearly_practical_chemistry_max_marks == 20 ) {
                                                             $target = 10;
                                                             
                                                         } else {
                                                                                                                            
                                                         }
                                                        
                                                        $yearly_practical_chemistry_max_marks_avg = round(($get_yearly_practical_chemistry_marks / $yearly_practical_chemistry_max_marks)*$target);
                                                            

                                                            // Yearly exam

                                                            $yearly_chemistry_theory_term1 = $marksheet['yearly']['theory']['Chemistry'] ?? [];
                                                            // print_r($yearly_chemistry_theory_term1);die;                                       

                                                            // PA2
                                                            $get_pa1_theory_chemistry_marks  = $yearly_chemistry_theory_term1[0]['get_marks'] ?? 0;
                                                            $theory_pa1_chemistry_max_marks  = $yearly_chemistry_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 2
                                                            $get_term2_chemistry_marks = $yearly_chemistry_theory_term1[1]['get_marks'] ?? 0;
                                                            $term2_chemistry_max_marks = $yearly_chemistry_theory_term1[1]['max_marks'] ?? 1;
                                                            $yearly_marks =    $get_pa1_theory_chemistry_marks +  $get_term2_chemistry_marks;
                                                            
                                                            if ($theory_pa1_chemistry_max_marks == 40 && $term2_chemistry_max_marks == 80) {
                                                                 // $pa1_target = 10;
                                                                 $target = 40;
                                                                 $total_marks = $theory_pa1_chemistry_max_marks + $term2_chemistry_max_marks;
                                                               
                                                            } elseif ($theory_pa1_chemistry_max_marks == 35 && $term2_chemistry_max_marks == 70) {
                                                                 // $pa1_target = 10;
                                                                 $target = 35;
                                                                 $total_marks = $theory_pa1_chemistry_max_marks + $term2_chemistry_max_marks;
                                                            } else {
                                                                $target = 0;
                                                                
                                                            }                                                                                                                  
                                                            $yearly_theory_chemistry_average = round(($yearly_marks /  $total_marks) * $target);

                                                            $yearly_chemistry_average = round($yearly_theory_chemistry_average + $yearly_practical_chemistry_max_marks_avg);

                                                            $final_marks = round($half_yearly_chemistry_average + $yearly_chemistry_average); 
                                                            $grand_marks+=round($final_marks);
                                                            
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
                                                        <td style="border-bottom: none;">4.</td>
                                                        <td style="border-left: none;border-bottom: none;">Chemistry</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_practical_chemistry_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($healy_yearly_theory_chemistry_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_chemistry_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_practical_chemistry_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_chemistry_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_chemistry_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            // //halferly exam
                                                            // $half_yearly_theory_english = $marksheet['half_yearly']['theory']['Physical Edu'];
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_theory_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $half_yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            // $half_yearly_practical_english = $marksheet['half_yearly']['practical']['Physical Edu'];
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $half_yearly_practical_english_max_marks_avg=$get_marks;
                                                            // $half_yearly_total=round($half_yearly_theory_english_max_marks_avg)+round($half_yearly_practical_english_max_marks_avg);
                                                            
                                                            // //final exam
                                                            // $yearly_theory_english = $marksheet['yearly']['theory']['Physical Edu'];
                                                            // $get_marks=0;
                                                            // foreach($yearly_theory_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $yearly_theory_english_max_marks_avg=$get_marks;
                                                            
                                                            // $yearly_practical_english = $marksheet['yearly']['practical']['Physical Edu'];
                                                            // $get_marks=0;
                                                            // foreach($yearly_practical_english as $list){
                                                            //     $get_marks+=($list['get_marks']*$list['exam_weightage'])/100;
                                                            // }
                                                            // $yearly_practical_english_max_marks_avg=$get_marks;
                                                            // $yearly_total=round($yearly_theory_english_max_marks_avg)+round($yearly_practical_english_max_marks_avg);
                                                            
                                                            // $final_marks=($yearly_total+$half_yearly_total)/2;

                                                            //  //Half Yearly
                                                            //  $healf_yearly_physical_edu_theory_term1 = $marksheet['half_yearly']['theory']['Physical Edu'] ?? [];

                                                            //  // PA1
                                                            //  $get_pa1_physical_edu_marks  = $healf_yearly_physical_edu_theory_term1[0]['get_marks'] ?? 0;
                                                            //  $pa1_physical_edu_max_marks  = $healf_yearly_physical_edu_theory_term1[0]['max_marks'] ?? 1;
                                                             
                                                            //  // TERM 1
                                                            //  $get_term1_physical_edu_marks = $healf_yearly_physical_edu_theory_term1[1]['get_marks'] ?? 0;
                                                            //  $term1_physical_edu_max_marks = $healf_yearly_physical_edu_theory_term1[1]['max_marks'] ?? 1;
                                                             
                                                            //  // Detect scaling pattern
                                                            //  if ($pa1_physical_edu_max_marks == 40 && $term1_physical_edu_max_marks == 80) {
                                                            //      $pa1_target = 10;
                                                            //      $term1_target = 40;
                                                            //  } elseif ($pa1_physical_edu_max_marks == 35 && $term1_physical_edu_max_marks == 70) {
                                                            //      $pa1_target = 15;
                                                            //      $term1_target = 35;
                                                            //  } else {
                                                            //      $pa1_target = 0;
                                                            //      $term1_target = 0;
                                                            //  }
                                                             
                                                            //  // Scale marks (✔ fixed variable names)
                                                            //  $pa1_physical_edu_scaled   = round(($get_pa1_physical_edu_marks / $pa1_physical_edu_max_marks) * $pa1_target);
                                                            //  $term1_physical_edu_scaled = round(($get_term1_physical_edu_marks / $term1_physical_edu_max_marks) * $term1_target);
                                                             
                                                            //  // Final theory out of 50
                                                            //  $healy_yearly_physical_edu_average = $pa1_physical_edu_scaled + $term1_physical_edu_scaled;
 
                                                            //  // Yearly exam
 
                                                            //  $yearly_physical_edu_theory_term1 = $marksheet['yearly']['theory']['Physical Edu'] ?? [];
                                                            //  // print_r($yearly_english_theory_term1);die;
                                                           
 
                                                            //  // PA2
                                                            //  $get_pa1_theory_physical_edu_marks  = $yearly_physical_edu_theory_term1[0]['get_marks'] ?? 0;
                                                            //  $theory_pa1_physical_edu_max_marks  = $yearly_physical_edu_theory_term1[0]['max_marks'] ?? 1;
                                                             
                                                            //  // TERM 2
                                                            //  $get_term2_physical_edu_marks = $yearly_physical_edu_theory_term1[1]['get_marks'] ?? 0;
                                                            //  $term2_physical_edu_max_marks = $yearly_physical_edu_theory_term1[1]['max_marks'] ?? 1;
                                                             
                                                            //  if ($theory_pa1_physical_edu_max_marks == 40 && $term2_physical_edu_max_marks == 80) {
                                                            //      $pa1_target = 10;
                                                            //      $term1_target = 40;
                                                            //  } elseif ($theory_pa1_physical_edu_max_marks == 35 && $term2_physical_edu_max_marks == 70) {
                                                            //      $pa1_target = 15;
                                                            //      $term1_target = 35;
                                                            //  } else {
                                                            //      $pa1_target = 0;
                                                            //      $term1_target = 0;
                                                            //  }                                                                                                                  
                                                            //  // Scale marks
                                                            //  $pa2_physical_edu_scaled   = round(($get_pa1_theory_physical_edu_marks / $theory_pa1_physical_edu_max_marks) * $pa1_target);
                                                            //  $term2_physical_edu_scaled = round(($get_term2_physical_edu_marks / $term2_physical_edu_max_marks) * $term1_target);
                                                             
                                                            //  // Final theory out of 50
                                                            //  $yearly_physical_edu_average = $pa2_physical_edu_scaled + $term2_physical_edu_scaled;
                                                          
                                                            //  $final_marks = $yearly_physical_edu_average + $healy_yearly_physical_edu_average;
                                                            // $half_yearly_practical_physical_edu = $marksheet['half_yearly']['practical']['Physical Edu'];
                                                            // // print_r($half_yearly_practical_english);die;
                                                            // $get_marks=0;
                                                            // foreach($half_yearly_practical_physical_edu as $list){
                                                            //     $get_marks+=($list['get_marks']/$list['max_marks'])*10;
                                                            // }
                                                            // $half_yearly_practical_physical_edu_max_marks_avg = round($get_marks);
                                                            $half_yearly_practical_physical_edu = $marksheet['half_yearly']['practical']['Physical Edu'];
                                                            // print_r($half_yearly_practical_physical_edu);die;
                                                            // PA1
                                                            $get_practical_physical_edu_marks  = $half_yearly_practical_physical_edu[0]['get_marks'] ?? 0;
                                                            $practical_physical_edu_max_marks  = $half_yearly_practical_physical_edu[0]['max_marks'] ?? 1;                                                                                    
                                                            // $healf_yearly_practical__marks =    $get_practical_physical_edu_marks +  $get_term1_physical_edu_marks;
                                                            // print_r($healf_yearly_marks);die;
                                                            // Detect scaling pattern
                                                            if ($practical_physical_edu_max_marks == 30) {                                                             
                                                                $target = 15;
                                                               
                                                            } elseif ($practical_physical_edu_max_marks == 20 ) {
                                                                $target = 10;
                                                                
                                                            } else {
                                                                                                                               
                                                            }
                            
                                                           $half_yearly_practical_physical_edu_max_marks_avg = round(($get_practical_physical_edu_marks / $practical_physical_edu_max_marks)*$target);
                                                            
                                                           //Half Yearly
                                                            $healf_yearly_physical_edu_theory_term1 = $marksheet['half_yearly']['theory']['Physical Edu'] ?? [];

                                                            // PA1
                                                            $get_pa1_physical_edu_marks  = $healf_yearly_physical_edu_theory_term1[0]['get_marks'] ?? 0;
                                                            $pa1_physical_edu_max_marks  = $healf_yearly_physical_edu_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 1
                                                            $get_term1_physical_edu_marks = $healf_yearly_physical_edu_theory_term1[1]['get_marks'] ?? 0;
                                                            $term1_physical_edu_max_marks = $healf_yearly_physical_edu_theory_term1[1]['max_marks'] ?? 1;
                                                            $healf_yearly_marks =    $get_pa1_physical_edu_marks +  $get_term1_physical_edu_marks;
                                                            // Detect scaling pattern
                                                            if ($pa1_physical_edu_max_marks == 40 && $term1_physical_edu_max_marks == 80) {                                                             
                                                                $target = 40;
                                                                $total_marks = $pa1_physical_edu_max_marks + $term1_physical_edu_max_marks;
                                                            } elseif ($pa1_physical_edu_max_marks == 35 && $term1_physical_edu_max_marks == 70) {
                                                                $target = 35;
                                                                $total_marks = $pa1_physical_edu_max_marks + $term1_physical_edu_max_marks;
                                                            } else {
                                                                $pa1_target = 0;
                                                                $term1_target = 0;
                                                            }
                                                            // print_r($target);die;
                                                            $healy_yearly_theory_physical_edu_average = round(($healf_yearly_marks /  $total_marks) * $target);

                                                           $half_yearly_physical_edu_average = round($healy_yearly_theory_physical_edu_average + $half_yearly_practical_physical_edu_max_marks_avg);
                                                            
                                                         $yearly_practical_physical_edu = $marksheet['yearly']['practical']['Physical Edu'];
                                                          
                                                         $get_yearly_practical_physical_edu_marks  = $yearly_practical_physical_edu[0]['get_marks'] ?? 0;
                                                         $yearly_practical_physical_edu_max_marks  = $yearly_practical_physical_edu[0]['max_marks'] ?? 1;                                                                                    

                                                         if ($yearly_practical_physical_edu_max_marks == 30) {                                                             
                                                             $target = 15;
                                                            
                                                         } elseif ($yearly_practical_physical_edu_max_marks == 20 ) {
                                                             $target = 10;
                                                             
                                                         } else {
                                                                                                                            
                                                         }
                                                        
                                                        $yearly_practical_physical_edu_max_marks_avg = round(($get_yearly_practical_physical_edu_marks / $yearly_practical_physical_edu_max_marks)*$target);

                                                            // Yearly exam

                                                            $yearly_physical_edu_theory_term1 = $marksheet['yearly']['theory']['Physical Edu'] ?? [];
                                                            // print_r($yearly_physical_edu_theory_term1);die;                                       

                                                            // PA2
                                                            $get_pa1_theory_physical_edu_marks  = $yearly_physical_edu_theory_term1[0]['get_marks'] ?? 0;
                                                            $theory_pa1_physical_edu_max_marks  = $yearly_physical_edu_theory_term1[0]['max_marks'] ?? 1;
                                                            
                                                            // TERM 2
                                                            $get_term2_physical_edu_marks = $yearly_physical_edu_theory_term1[1]['get_marks'] ?? 0;
                                                            $term2_physical_edu_max_marks = $yearly_physical_edu_theory_term1[1]['max_marks'] ?? 1;
                                                            $yearly_marks =    $get_pa1_theory_physical_edu_marks +  $get_term2_physical_edu_marks;
                                                            
                                                            if ($theory_pa1_physical_edu_max_marks == 40 && $term2_physical_edu_max_marks == 80) {
                                                                 // $pa1_target = 10;
                                                                 $target = 40;
                                                                 $total_marks = $theory_pa1_physical_edu_max_marks + $term2_physical_edu_max_marks;
                                                               
                                                            } elseif ($theory_pa1_physical_edu_max_marks == 35 && $term2_physical_edu_max_marks == 70) {
                                                                 // $pa1_target = 10;
                                                                 $target = 35;
                                                                 $total_marks = $theory_pa1_physical_edu_max_marks + $term2_physical_edu_max_marks;
                                                            } else {
                                                                $target = 0;
                                                                
                                                            }                                                                                                                  
                                                            $yearly_theory_physical_edu_average = round(($yearly_marks /  $total_marks) * $target);

                                                            $yearly_physical_edu_average = round($yearly_theory_physical_edu_average + $yearly_practical_physical_edu_max_marks_avg);

                                                            $final_marks = round($half_yearly_physical_edu_average + $yearly_physical_edu_average); 
                                                            $grand_marks+=round($final_marks);
                                                            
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
                                                        <td style="border-bottom: none;">5.</td>
                                                        <td style="border-left: none;border-bottom: none;">Physical Education</td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;">
                                                           <?php echo round($half_yearly_practical_physical_edu_max_marks_avg);?>
                                                        </td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($healy_yearly_theory_physical_edu_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($half_yearly_physical_edu_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_practical_physical_edu_max_marks_avg);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_theory_physical_edu_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($yearly_physical_edu_average);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo round($final_marks);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;border-bottom: none;"><?php echo $grade;?></td>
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
                                                        <td colspan="8" class="boxt-text-cent">Grand Total</td>
                                                        <td class="boxt-text-cent" style="border-left: none;"><?php echo round($grand_marks);?></td>
                                                        <td class="boxt-text-cent" style="border-left: none;"><?php echo $grade;?></td>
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
                                                           if (isset($marksheet['co_scholastic']['General Studies'])) {

                                                            $periodic_english = $marksheet['co_scholastic']['General Studies'];
                                                        
                                                            foreach ($periodic_english as $list) {
                                                                $get_marks = $list['get_marks'];
                                                            }
                                                        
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