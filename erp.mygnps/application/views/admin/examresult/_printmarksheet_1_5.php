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
        // print_r($marksheet);die;
        $student_detail = $marksheet['student_detail'];
        // print_r($student_detail);die;
        $marksheet = $marksheet['marksheet'];

        // print_r($marksheet['marksheet']);
        // exit;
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
                                                        <td colspan="4" class="boxt-text-cent" style="border-left: none;border-bottom: none;">Examinations</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border-bottom: none;">Sr. No.</td>
                                                        <td style="border-left: none;border-bottom: none;">Subject Name</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent">TERM 1</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent">TERM 2</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent">TERM 3</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent">Overall Grade</td>
                                                    </tr>
                                                     
                                                    <tr>
                                                        <?php 
                                                                                                             
                                                            $term_1_english = $marksheet['yearly']['theory']['English'][0]?? [];
                                                            // print_r($marksheet['yearly']['theory']['English']);die;
                                                            $term_1_english_avg = round((($term_1_english['get_marks'] ?? 0) * 100) / ($term_1_english['max_marks'] ?? 1));

                                                            // print_r($term_1_english_avg);die;
                                                            
                                                            $term_2_english = $marksheet['yearly']['theory']['English'][1]?? [];
                                                            $term_2_english_avg = round((($term_2_english['get_marks'] ?? 0) * 100) / ($term_2_english['max_marks'] ?? 1));
                                                        

                                                            $term_3_english = $marksheet['yearly']['theory']['English'][2]?? [];
                                                            $term_3_english_avg = round((($term_3_english['get_marks'] ?? 0) * 100) / ($term_3_english['max_marks'] ?? 1));
                                                        
                                                        // $term_3_english = $marksheet['yearly']['theory']['English'][2];
                                                        // $term_3_english_avg=round(($term_3_english['get_marks']*100)/$term_3_english['max_marks']);
                                                            // print_r($term_2_english_avg);die;
                                                        //print_r($marksheet['yearly']['theory']);
                                                        $term1_max = $term_1_english['max_marks'] ?? 0;
                                                        // print_r($term1_max);die;
                                                        $term2_max = $term_2_english['max_marks'] ?? 0;
                                                        $term1_marks = $term_1_english['get_marks'] ?? 0;
                                                        $term2_marks = $term_2_english['get_marks'] ?? 0;
                                                        $term3_max = $term_3_english['max_marks'] ?? 0;
                                                        $term3_marks = $term_3_english['get_marks'] ?? 0;


                        
                                                        // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg+ $term_3_english_avg) / 3);
                                                        
                                                            // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg + $term_3_english_avg) / 3);
                                                            $yearly_total_avg = round(($term_1_english_avg * 0.2) + ($term_2_english_avg * 0.3)+ ($term_3_english_avg * 0.5));
                                                        
                                                            // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg ) / 2);
                                                         
                                                        // $yearly_total_avg=round((($term_1_english_avg*$term1_max)/100))+round((($term_2_english_avg*$term2_max)/100));
                                                        // print_r($yearly_total_avg);die;
                                                        $overall_marks= $yearly_total_avg;
                                                        if($term_1_english_avg>90 && $term_1_english_avg<=100){
                                                            $term_1_english_grade = 'A1';
                                                        }elseif($term_1_english_avg>80 && $term_1_english_avg<=90){
                                                            $term_1_english_grade = 'A2';
                                                        }elseif($term_1_english_avg>70 && $term_1_english_avg<=80){
                                                            $term_1_english_grade = 'B1';
                                                        }elseif($term_1_english_avg>60 && $term_1_english_avg<=70){
                                                            $term_1_english_grade = 'B2';
                                                        }elseif($term_1_english_avg>50 && $term_1_english_avg<=60){
                                                            $term_1_english_grade = 'C1';
                                                        }elseif($term_1_english_avg>40 && $term_1_english_avg<=50){
                                                            $term_1_english_grade = 'C2';
                                                        }elseif($term_1_english_avg>=33 && $term_1_english_avg<=40){
                                                            $term_1_english_grade = 'D';
                                                        }else{
                                                            $term_1_english_grade = 'E';
                                                        }
                                                        if($term_2_english_avg>90 && $term_2_english_avg<=100){
                                                            $term_2_english_grade = 'A1';
                                                        }elseif($term_2_english_avg>80 && $term_2_english_avg<=90){
                                                            $term_2_english_grade = 'A2';
                                                        }elseif($term_2_english_avg>70 && $term_2_english_avg<=80){
                                                            $term_2_english_grade = 'B1';
                                                        }elseif($term_2_english_avg>60 && $term_2_english_avg<=70){
                                                            $term_2_english_grade = 'B2';
                                                        }elseif($term_2_english_avg>50 && $term_2_english_avg<=60){
                                                            $term_2_english_grade = 'C1';
                                                        }elseif($term_2_english_avg>40 && $term_2_english_avg<=50){
                                                            $term_2_english_grade = 'C2';
                                                        }elseif($term_2_english_avg>=33 && $term_2_english_avg<=40){
                                                            $term_2_english_grade = 'D';
                                                        }else{
                                                            $term_2_english_grade = 'E';
                                                        }

                                                        if($term_3_english_avg>90 && $term_3_english_avg<=100){
                                                            $term_3_english_grade = 'A1';
                                                        }elseif($term_3_english_avg>80 && $term_3_english_avg<=90){
                                                            $term_3_english_grade = 'A2';
                                                        }elseif($term_3_english_avg>70 && $term_3_english_avg<=80){
                                                            $term_3_english_grade = 'B1';
                                                        }elseif($term_3_english_avg>60 && $term_3_english_avg<=70){
                                                            $term_3_english_grade = 'B2';
                                                        }elseif($term_3_english_avg>50 && $term_3_english_avg<=60){
                                                            $term_3_english_grade = 'C1';
                                                        }elseif($term_3_english_avg>40 && $term_3_english_avg<=50){
                                                            $term_3_english_grade = 'C2';
                                                        }elseif($term_3_english_avg>=33 && $term_3_english_avg<=40){
                                                            $term_3_english_grade = 'D';
                                                        }else{
                                                            $term_3_english_grade = 'E';
                                                        }
                                                      
                                                        if($yearly_total_avg>90 && $yearly_total_avg<=100){
                                                            $overall_english_grade = 'A1';
                                                        }elseif($yearly_total_avg>80 && $yearly_total_avg<=90){
                                                            $overall_english_grade = 'A2';
                                                        }elseif($yearly_total_avg>70 && $yearly_total_avg<=80){
                                                            $overall_english_grade = 'B1';
                                                        }elseif($yearly_total_avg>60 && $yearly_total_avg<=70){
                                                            $overall_english_grade = 'B2';
                                                        }elseif($yearly_total_avg>50 && $yearly_total_avg<=60){
                                                            $overall_english_grade = 'C1';
                                                        }elseif($yearly_total_avg>40 && $yearly_total_avg<=50){
                                                            $overall_english_grade = 'C2';
                                                        }elseif($yearly_total_avg>=33 && $yearly_total_avg<=40){
                                                            $overall_english_grade = 'D';
                                                        }else{
                                                            $overall_english_grade = 'E';
                                                        }
                                                            ?>
                                                        <td style="border-bottom: none;">1.</td>
                                                        <td style="border-left: none;border-bottom: none;">English</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_1_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_2_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_3_english_grade;?></td>
                                    
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $overall_english_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                           $term_1_english = $marksheet['yearly']['theory']['Hindi'][0]?? [];
                                                        //    print_r($marksheet['yearly']['theory']['Hindi']);die;
                                                           $term_1_english_avg = round((($term_1_english['get_marks'] ?? 0) * 100) / ($term_1_english['max_marks'] ?? 1));

                                                           // print_r($term_1_english_avg);die;
                                                           
                                                           $term_2_english = $marksheet['yearly']['theory']['Hindi'][1]?? [];
                                                           $term_2_english_avg = round((($term_2_english['get_marks'] ?? 0) * 100) / ($term_2_english['max_marks'] ?? 1));
                                                       

                                                           $term_3_english = $marksheet['yearly']['theory']['Hindi'][2]?? [];
                                                           $term_3_english_avg = round((($term_3_english['get_marks'] ?? 0) * 100) / ($term_3_english['max_marks'] ?? 1));
                                                       // $term_3_english = $marksheet['yearly']['theory']['English'][2];
                                                       // $term_3_english_avg=round(($term_3_english['get_marks']*100)/$term_3_english['max_marks']);

                                                       //print_r($marksheet['yearly']['theory']);
                                                       $term1_max = $term_1_english['max_marks'] ?? 0;
                                                       $term2_max = $term_2_english['max_marks'] ?? 0;
                                                       $term1_marks = $term_1_english['get_marks'] ?? 0;
                                                       $term2_marks = $term_2_english['get_marks'] ?? 0;
                                                       $term3_max = $term_3_english['max_marks'] ?? 0;
                                                       $term3_marks = $term_3_english['get_marks'] ?? 0;

                                                    //    if(!empty($term_3_english_avg)){
                                                        // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg + $term_3_english_avg) / 3);
                                                        $yearly_total_avg = round(($term_1_english_avg * 0.2) + ($term_2_english_avg * 0.3)+ ($term_3_english_avg * 0.5));
                                                    //  }else{
                                                        // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg ) / 2);
                                                    //  }
                                                       // $yearly_total_avg=round((($term_1_english_avg*$term1_max)/100))+round((($term_2_english_avg*$term2_max)/100));
                                                       // print_r($yearly_total_avg);die;
                                                       $overall_marks+=$yearly_total_avg;
                                                       if($term_1_english_avg>90 && $term_1_english_avg<=100){
                                                        $term_1_english_grade = 'A1';
                                                    }elseif($term_1_english_avg>80 && $term_1_english_avg<=90){
                                                        $term_1_english_grade = 'A2';
                                                    }elseif($term_1_english_avg>70 && $term_1_english_avg<=80){
                                                        $term_1_english_grade = 'B1';
                                                    }elseif($term_1_english_avg>60 && $term_1_english_avg<=70){
                                                        $term_1_english_grade = 'B2';
                                                    }elseif($term_1_english_avg>50 && $term_1_english_avg<=60){
                                                        $term_1_english_grade = 'C1';
                                                    }elseif($term_1_english_avg>40 && $term_1_english_avg<=50){
                                                        $term_1_english_grade = 'C2';
                                                    }elseif($term_1_english_avg>=33 && $term_1_english_avg<=40){
                                                        $term_1_english_grade = 'D';
                                                    }else{
                                                        $term_1_english_grade = 'E';
                                                    }
                                                    if($term_2_english_avg>90 && $term_2_english_avg<=100){
                                                        $term_2_english_grade = 'A1';
                                                    }elseif($term_2_english_avg>80 && $term_2_english_avg<=90){
                                                        $term_2_english_grade = 'A2';
                                                    }elseif($term_2_english_avg>70 && $term_2_english_avg<=80){
                                                        $term_2_english_grade = 'B1';
                                                    }elseif($term_2_english_avg>60 && $term_2_english_avg<=70){
                                                        $term_2_english_grade = 'B2';
                                                    }elseif($term_2_english_avg>50 && $term_2_english_avg<=60){
                                                        $term_2_english_grade = 'C1';
                                                    }elseif($term_2_english_avg>40 && $term_2_english_avg<=50){
                                                        $term_2_english_grade = 'C2';
                                                    }elseif($term_2_english_avg>=33 && $term_2_english_avg<=40){
                                                        $term_2_english_grade = 'D';
                                                    }else{
                                                        $term_2_english_grade = 'E';
                                                    }
                                                  
                                                    if($term_3_english_avg>90 && $term_3_english_avg<=100){
                                                        $term_3_english_grade = 'A1';
                                                    }elseif($term_3_english_avg>80 && $term_3_english_avg<=90){
                                                        $term_3_english_grade = 'A2';
                                                    }elseif($term_3_english_avg>70 && $term_3_english_avg<=80){
                                                        $term_3_english_grade = 'B1';
                                                    }elseif($term_3_english_avg>60 && $term_3_english_avg<=70){
                                                        $term_3_english_grade = 'B2';
                                                    }elseif($term_3_english_avg>50 && $term_3_english_avg<=60){
                                                        $term_3_english_grade = 'C1';
                                                    }elseif($term_3_english_avg>40 && $term_3_english_avg<=50){
                                                        $term_3_english_grade = 'C2';
                                                    }elseif($term_3_english_avg>=33 && $term_3_english_avg<=40){
                                                        $term_3_english_grade = 'D';
                                                    }else{
                                                        $term_3_english_grade = 'E';
                                                    }
                                                    if($yearly_total_avg>90 && $yearly_total_avg<=100){
                                                        $overall_english_grade = 'A1';
                                                    }elseif($yearly_total_avg>80 && $yearly_total_avg<=90){
                                                        $overall_english_grade = 'A2';
                                                    }elseif($yearly_total_avg>70 && $yearly_total_avg<=80){
                                                        $overall_english_grade = 'B1';
                                                    }elseif($yearly_total_avg>60 && $yearly_total_avg<=70){
                                                        $overall_english_grade = 'B2';
                                                    }elseif($yearly_total_avg>50 && $yearly_total_avg<=60){
                                                        $overall_english_grade = 'C1';
                                                    }elseif($yearly_total_avg>40 && $yearly_total_avg<=50){
                                                        $overall_english_grade = 'C2';
                                                    }elseif($yearly_total_avg>=33 && $yearly_total_avg<=40){
                                                        $overall_english_grade = 'D';
                                                    }else{
                                                        $overall_english_grade = 'E';
                                                    }
                                                            ?>
                                                        <td style="border-bottom: none;">2.</td>
                                                        <td style="border-left: none;border-bottom: none;">Hindi</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_1_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_2_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_3_english_grade;?></td>
                                                        
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $overall_english_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                           $term_1_english = $marksheet['yearly']['theory']['Maths'][0]?? [];
                                                           // print_r($marksheet['yearly']['theory']);die;
                                                           $term_1_english_avg = round((($term_1_english['get_marks'] ?? 0) * 100) / ($term_1_english['max_marks'] ?? 1));

                                                           // print_r($term_1_english_avg);die;
                                                           
                                                           $term_2_english = $marksheet['yearly']['theory']['Maths'][1]?? [];
                                                           $term_2_english_avg = round((($term_2_english['get_marks'] ?? 0) * 100) / ($term_2_english['max_marks'] ?? 1));
                                                       
                                                           $term_3_english = $marksheet['yearly']['theory']['Maths'][2]?? [];
                                                           $term_3_english_avg = round((($term_3_english['get_marks'] ?? 0) * 100) / ($term_3_english['max_marks'] ?? 1));
                                                       // $term_3_english = $marksheet['yearly']['theory']['English'][2];
                                                       // $term_3_english_avg=round(($term_3_english['get_marks']*100)/$term_3_english['max_marks']);

                                                       //print_r($marksheet['yearly']['theory']);
                                                       $term1_max = $term_1_english['max_marks'] ?? 0;
                                                       $term2_max = $term_2_english['max_marks'] ?? 0;
                                                       $term1_marks = $term_1_english['get_marks'] ?? 0;
                                                       $term2_marks = $term_2_english['get_marks'] ?? 0;
                                                       $term3_max = $term_3_english['max_marks'] ?? 0;
                                                       $term3_marks = $term_3_english['get_marks'] ?? 0;
                                                       
                                                    //    $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg) / 2);
                                                       // $yearly_total_avg=round((($term_1_english_avg*$term1_max)/100))+round((($term_2_english_avg*$term2_max)/100));
                                                       // print_r($yearly_total_avg);die;
                                                    //    if(!empty($term_3_english_avg)){
                                                        // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg + $term_3_english_avg) / 3);
                                                        $yearly_total_avg = round(($term_1_english_avg * 0.2) + ($term_2_english_avg * 0.3)+ ($term_3_english_avg * 0.5));
                                                    //  }else{
                                                    //     $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg ) / 2);
                                                    //  }
                                                       $overall_marks+=$yearly_total_avg;
                                                       if($term_1_english_avg>90 && $term_1_english_avg<=100){
                                                        $term_1_english_grade = 'A1';
                                                    }elseif($term_1_english_avg>80 && $term_1_english_avg<=90){
                                                        $term_1_english_grade = 'A2';
                                                    }elseif($term_1_english_avg>70 && $term_1_english_avg<=80){
                                                        $term_1_english_grade = 'B1';
                                                    }elseif($term_1_english_avg>60 && $term_1_english_avg<=70){
                                                        $term_1_english_grade = 'B2';
                                                    }elseif($term_1_english_avg>50 && $term_1_english_avg<=60){
                                                        $term_1_english_grade = 'C1';
                                                    }elseif($term_1_english_avg>40 && $term_1_english_avg<=50){
                                                        $term_1_english_grade = 'C2';
                                                    }elseif($term_1_english_avg>=33 && $term_1_english_avg<=40){
                                                        $term_1_english_grade = 'D';
                                                    }else{
                                                        $term_1_english_grade = 'E';
                                                    }
                                                    if($term_2_english_avg>90 && $term_2_english_avg<=100){
                                                        $term_2_english_grade = 'A1';
                                                    }elseif($term_2_english_avg>80 && $term_2_english_avg<=90){
                                                        $term_2_english_grade = 'A2';
                                                    }elseif($term_2_english_avg>70 && $term_2_english_avg<=80){
                                                        $term_2_english_grade = 'B1';
                                                    }elseif($term_2_english_avg>60 && $term_2_english_avg<=70){
                                                        $term_2_english_grade = 'B2';
                                                    }elseif($term_2_english_avg>50 && $term_2_english_avg<=60){
                                                        $term_2_english_grade = 'C1';
                                                    }elseif($term_2_english_avg>40 && $term_2_english_avg<=50){
                                                        $term_2_english_grade = 'C2';
                                                    }elseif($term_2_english_avg>=33 && $term_2_english_avg<=40){
                                                        $term_2_english_grade = 'D';
                                                    }else{
                                                        $term_2_english_grade = 'E';
                                                    }
                                                    if($term_3_english_avg>90 && $term_3_english_avg<=100){
                                                        $term_3_english_grade = 'A1';
                                                    }elseif($term_3_english_avg>80 && $term_3_english_avg<=90){
                                                        $term_3_english_grade = 'A2';
                                                    }elseif($term_3_english_avg>70 && $term_3_english_avg<=80){
                                                        $term_3_english_grade = 'B1';
                                                    }elseif($term_3_english_avg>60 && $term_3_english_avg<=70){
                                                        $term_3_english_grade = 'B2';
                                                    }elseif($term_3_english_avg>50 && $term_3_english_avg<=60){
                                                        $term_3_english_grade = 'C1';
                                                    }elseif($term_3_english_avg>40 && $term_3_english_avg<=50){
                                                        $term_3_english_grade = 'C2';
                                                    }elseif($term_3_english_avg>=33 && $term_3_english_avg<=40){
                                                        $term_3_english_grade = 'D';
                                                    }else{
                                                        $term_3_english_grade = 'E';
                                                    }
                                                  
                                                    if($yearly_total_avg>90 && $yearly_total_avg<=100){
                                                        $overall_english_grade = 'A1';
                                                    }elseif($yearly_total_avg>80 && $yearly_total_avg<=90){
                                                        $overall_english_grade = 'A2';
                                                    }elseif($yearly_total_avg>70 && $yearly_total_avg<=80){
                                                        $overall_english_grade = 'B1';
                                                    }elseif($yearly_total_avg>60 && $yearly_total_avg<=70){
                                                        $overall_english_grade = 'B2';
                                                    }elseif($yearly_total_avg>50 && $yearly_total_avg<=60){
                                                        $overall_english_grade = 'C1';
                                                    }elseif($yearly_total_avg>40 && $yearly_total_avg<=50){
                                                        $overall_english_grade = 'C2';
                                                    }elseif($yearly_total_avg>=33 && $yearly_total_avg<=40){
                                                        $overall_english_grade = 'D';
                                                    }else{
                                                        $overall_english_grade = 'E';
                                                    }
                                                            ?>
                                                        <td style="border-bottom: none;">3.</td>
                                                        <td style="border-left: none;border-bottom: none;">Maths</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_1_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_2_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_3_english_grade;?></td>
                                                        
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $overall_english_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                           $term_1_english = $marksheet['yearly']['theory']['EVS'][0]?? [];
                                                           // print_r($marksheet['yearly']['theory']);die;
                                                           $term_1_english_avg = round((($term_1_english['get_marks'] ?? 0) * 100) / ($term_1_english['max_marks'] ?? 1));

                                                           // print_r($term_1_english_avg);die;
                                                           
                                                           $term_2_english = $marksheet['yearly']['theory']['EVS'][1]?? [];
                                                           $term_2_english_avg = round((($term_2_english['get_marks'] ?? 0) * 100) / ($term_2_english['max_marks'] ?? 1));
                                                       
                                                           $term_3_english = $marksheet['yearly']['theory']['Hindi'][2]?? [];
                                                           $term_3_english_avg = round((($term_3_english['get_marks'] ?? 0) * 100) / ($term_3_english['max_marks'] ?? 1));
                                                       // $term_3_english = $marksheet['yearly']['theory']['English'][2];
                                                       // $term_3_english_avg=round(($term_3_english['get_marks']*100)/$term_3_english['max_marks']);

                                                       //print_r($marksheet['yearly']['theory']);
                                                       $term1_max = $term_1_english['max_marks'] ?? 0;
                                                       $term2_max = $term_2_english['max_marks'] ?? 0;
                                                       $term1_marks = $term_1_english['get_marks'] ?? 0;
                                                       $term2_marks = $term_2_english['get_marks'] ?? 0;
                                                       $term3_max = $term_3_english['max_marks'] ?? 0;
                                                       $term3_marks = $term_3_english['get_marks'] ?? 0;
                                                       
                                                    //    $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg) / 2);
                                                       // $yearly_total_avg=round((($term_1_english_avg*$term1_max)/100))+round((($term_2_english_avg*$term2_max)/100));
                                                       // print_r($yearly_total_avg);die;
                                                    //    if(!empty($term_3_english_avg)){
                                                        // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg + $term_3_english_avg) / 3);
                                                    //  }else{
                                                    //     $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg ) / 2);
                                                    //  }
                                                    $yearly_total_avg = round(($term_1_english_avg * 0.2) + ($term_2_english_avg * 0.3)+ ($term_3_english_avg * 0.5));
                                                       $overall_marks+=$yearly_total_avg;
                                                       if($term_1_english_avg>90 && $term_1_english_avg<=100){
                                                        $term_1_english_grade = 'A1';
                                                    }elseif($term_1_english_avg>80 && $term_1_english_avg<=90){
                                                        $term_1_english_grade = 'A2';
                                                    }elseif($term_1_english_avg>70 && $term_1_english_avg<=80){
                                                        $term_1_english_grade = 'B1';
                                                    }elseif($term_1_english_avg>60 && $term_1_english_avg<=70){
                                                        $term_1_english_grade = 'B2';
                                                    }elseif($term_1_english_avg>50 && $term_1_english_avg<=60){
                                                        $term_1_english_grade = 'C1';
                                                    }elseif($term_1_english_avg>40 && $term_1_english_avg<=50){
                                                        $term_1_english_grade = 'C2';
                                                    }elseif($term_1_english_avg>=33 && $term_1_english_avg<=40){
                                                        $term_1_english_grade = 'D';
                                                    }else{
                                                        $term_1_english_grade = 'E';
                                                    }
                                                    if($term_2_english_avg>90 && $term_2_english_avg<=100){
                                                        $term_2_english_grade = 'A1';
                                                    }elseif($term_2_english_avg>80 && $term_2_english_avg<=90){
                                                        $term_2_english_grade = 'A2';
                                                    }elseif($term_2_english_avg>70 && $term_2_english_avg<=80){
                                                        $term_2_english_grade = 'B1';
                                                    }elseif($term_2_english_avg>60 && $term_2_english_avg<=70){
                                                        $term_2_english_grade = 'B2';
                                                    }elseif($term_2_english_avg>50 && $term_2_english_avg<=60){
                                                        $term_2_english_grade = 'C1';
                                                    }elseif($term_2_english_avg>40 && $term_2_english_avg<=50){
                                                        $term_2_english_grade = 'C2';
                                                    }elseif($term_2_english_avg>=33 && $term_2_english_avg<=40){
                                                        $term_2_english_grade = 'D';
                                                    }else{
                                                        $term_2_english_grade = 'E';
                                                    }
                                                    if($term_3_english_avg>90 && $term_3_english_avg<=100){
                                                        $term_3_english_grade = 'A1';
                                                    }elseif($term_3_english_avg>80 && $term_3_english_avg<=90){
                                                        $term_3_english_grade = 'A2';
                                                    }elseif($term_3_english_avg>70 && $term_3_english_avg<=80){
                                                        $term_3_english_grade = 'B1';
                                                    }elseif($term_3_english_avg>60 && $term_3_english_avg<=70){
                                                        $term_3_english_grade = 'B2';
                                                    }elseif($term_3_english_avg>50 && $term_3_english_avg<=60){
                                                        $term_3_english_grade = 'C1';
                                                    }elseif($term_3_english_avg>40 && $term_3_english_avg<=50){
                                                        $term_3_english_grade = 'C2';
                                                    }elseif($term_3_english_avg>=33 && $term_3_english_avg<=40){
                                                        $term_3_english_grade = 'D';
                                                    }else{
                                                        $term_3_english_grade = 'E';
                                                    }
                                                  
                                                    if($yearly_total_avg>90 && $yearly_total_avg<=100){
                                                        $overall_english_grade = 'A1';
                                                    }elseif($yearly_total_avg>80 && $yearly_total_avg<=90){
                                                        $overall_english_grade = 'A2';
                                                    }elseif($yearly_total_avg>70 && $yearly_total_avg<=80){
                                                        $overall_english_grade = 'B1';
                                                    }elseif($yearly_total_avg>60 && $yearly_total_avg<=70){
                                                        $overall_english_grade = 'B2';
                                                    }elseif($yearly_total_avg>50 && $yearly_total_avg<=60){
                                                        $overall_english_grade = 'C1';
                                                    }elseif($yearly_total_avg>40 && $yearly_total_avg<=50){
                                                        $overall_english_grade = 'C2';
                                                    }elseif($yearly_total_avg>=33 && $yearly_total_avg<=40){
                                                        $overall_english_grade = 'D';
                                                    }else{
                                                        $overall_english_grade = 'E';
                                                    }
                                                            ?>
                                                        <td style="border-bottom: none;">4.</td>
                                                        <td style="border-left: none;border-bottom: none;">Environmental studies</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_1_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_2_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_3_english_grade;?></td>
                                                      
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $overall_english_grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            $term_1_english = $marksheet['yearly']['theory']['GK'][0]?? [];
                                                            // print_r($marksheet['yearly']['theory']);die;
                                                            $term_1_english_avg = round((($term_1_english['get_marks'] ?? 0) * 100) / ($term_1_english['max_marks'] ?? 1));

                                                            // print_r($term_1_english_avg);die;
                                                            
                                                            $term_2_english = $marksheet['yearly']['theory']['GK'][1]?? [];
                                                            $term_2_english_avg = round((($term_2_english['get_marks'] ?? 0) * 100) / ($term_2_english['max_marks'] ?? 1));
                                                        

                                                            $term_3_english = $marksheet['yearly']['theory']['Hindi'][2]?? [];
                                                           $term_3_english_avg = round((($term_3_english['get_marks'] ?? 0) * 100) / ($term_3_english['max_marks'] ?? 1));
                                                        // $term_3_english = $marksheet['yearly']['theory']['English'][2];
                                                        // $term_3_english_avg=round(($term_3_english['get_marks']*100)/$term_3_english['max_marks']);

                                                        //print_r($marksheet['yearly']['theory']);
                                                        $term1_max = $term_1_english['max_marks'] ?? 0;
                                                        $term2_max = $term_2_english['max_marks'] ?? 0;
                                                        $term1_marks = $term_1_english['get_marks'] ?? 0;
                                                        $term2_marks = $term_2_english['get_marks'] ?? 0;
                                                        $term3_max = $term_3_english['max_marks'] ?? 0;
                                                        $term3_marks = $term_3_english['get_marks'] ?? 0;
                                                        
                                                        // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg) / 2);
                                                        // $yearly_total_avg=round((($term_1_english_avg*$term1_max)/100))+round((($term_2_english_avg*$term2_max)/100));
                                                        // print_r($yearly_total_avg);die;
                                                        // if(!empty($term_3_english_avg)){
                                                            // $yearly_total_avg = round(($term_1_english_avg + $term_2_english_avg + $term_3_english_avg) / 3);
                                                        //  }
                                                        $yearly_total_avg = round(($term_1_english_avg * 0.2) + ($term_2_english_avg * 0.3)+ ($term_3_english_avg * 0.5));
                                                        $overall_marks+= $yearly_total_avg;
                                                        if($term_1_english_avg>90 && $term_1_english_avg<=100){
                                                            $term_1_english_grade = 'A1';
                                                        }elseif($term_1_english_avg>80 && $term_1_english_avg<=90){
                                                            $term_1_english_grade = 'A2';
                                                        }elseif($term_1_english_avg>70 && $term_1_english_avg<=80){
                                                            $term_1_english_grade = 'B1';
                                                        }elseif($term_1_english_avg>60 && $term_1_english_avg<=70){
                                                            $term_1_english_grade = 'B2';
                                                        }elseif($term_1_english_avg>50 && $term_1_english_avg<=60){
                                                            $term_1_english_grade = 'C1';
                                                        }elseif($term_1_english_avg>40 && $term_1_english_avg<=50){
                                                            $term_1_english_grade = 'C2';
                                                        }elseif($term_1_english_avg>=33 && $term_1_english_avg<=40){
                                                            $term_1_english_grade = 'D';
                                                        }else{
                                                            $term_1_english_grade = 'E';
                                                        }
                                                        if($term_2_english_avg>90 && $term_2_english_avg<=100){
                                                            $term_2_english_grade = 'A1';
                                                        }elseif($term_2_english_avg>80 && $term_2_english_avg<=90){
                                                            $term_2_english_grade = 'A2';
                                                        }elseif($term_2_english_avg>70 && $term_2_english_avg<=80){
                                                            $term_2_english_grade = 'B1';
                                                        }elseif($term_2_english_avg>60 && $term_2_english_avg<=70){
                                                            $term_2_english_grade = 'B2';
                                                        }elseif($term_2_english_avg>50 && $term_2_english_avg<=60){
                                                            $term_2_english_grade = 'C1';
                                                        }elseif($term_2_english_avg>40 && $term_2_english_avg<=50){
                                                            $term_2_english_grade = 'C2';
                                                        }elseif($term_2_english_avg>=33 && $term_2_english_avg<=40){
                                                            $term_2_english_grade = 'D';
                                                        }else{
                                                            $term_2_english_grade = 'E';
                                                        }

                                                        if($term_3_english_avg>90 && $term_3_english_avg<=100){
                                                            $term_3_english_grade = 'A1';
                                                        }elseif($term_3_english_avg>80 && $term_3_english_avg<=90){
                                                            $term_3_english_grade = 'A2';
                                                        }elseif($term_3_english_avg>70 && $term_3_english_avg<=80){
                                                            $term_3_english_grade = 'B1';
                                                        }elseif($term_3_english_avg>60 && $term_3_english_avg<=70){
                                                            $term_3_english_grade = 'B2';
                                                        }elseif($term_3_english_avg>50 && $term_3_english_avg<=60){
                                                            $term_3_english_grade = 'C1';
                                                        }elseif($term_3_english_avg>40 && $term_3_english_avg<=50){
                                                            $term_3_english_grade = 'C2';
                                                        }elseif($term_3_english_avg>=33 && $term_3_english_avg<=40){
                                                            $term_3_english_grade = 'D';
                                                        }else{
                                                            $term_3_english_grade = 'E';
                                                        }
                                                      
                                                        if($yearly_total_avg>90 && $yearly_total_avg<=100){
                                                            $overall_english_grade = 'A1';
                                                        }elseif($yearly_total_avg>80 && $yearly_total_avg<=90){
                                                            $overall_english_grade = 'A2';
                                                        }elseif($yearly_total_avg>70 && $yearly_total_avg<=80){
                                                            $overall_english_grade = 'B1';
                                                        }elseif($yearly_total_avg>60 && $yearly_total_avg<=70){
                                                            $overall_english_grade = 'B2';
                                                        }elseif($yearly_total_avg>50 && $yearly_total_avg<=60){
                                                            $overall_english_grade = 'C1';
                                                        }elseif($yearly_total_avg>40 && $yearly_total_avg<=50){
                                                            $overall_english_grade = 'C2';
                                                        }elseif($yearly_total_avg>=33 && $yearly_total_avg<=40){
                                                            $overall_english_grade = 'D';
                                                        }else{
                                                            $overall_english_grade = 'E';
                                                        }
                                                            ?>
                                                        <td style="border-bottom: none;">5.</td>
                                                        <td style="border-left: none;border-bottom: none;">General Knowledge</td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_1_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_2_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $term_3_english_grade;?></td>
                                                        <td style="border-left: none;border-bottom: none;" class="boxt-text-cent"><?php echo $overall_english_grade;?></td>
                                                    </tr>

                                                    <tr>
                                                    <?php 
                                                        $term_1_it = $marksheet['yearly']['theory']['IT (Thy-IT)'][0] ?? [];
                                                        $term_1_it_avg = round((($term_1_it['get_marks'] ?? 0) * 100) / ($term_1_it['max_marks'] ?? 1));

                                                        $term_2_it = $marksheet['yearly']['theory']['IT (Thy-IT)'][1] ?? [];
                                                        $term_2_it_avg = round((($term_2_it['get_marks'] ?? 0) * 100) / ($term_2_it['max_marks'] ?? 1));

                                                        $term_3_it = $marksheet['yearly']['theory']['IT (Thy-IT)'][2] ?? [];
                                                        $term_3_it_avg = round((($term_3_it['get_marks'] ?? 0) * 100) / ($term_3_it['max_marks'] ?? 1));

                                                        $yearly_total_avg = round(($term_1_it_avg * 0.2) + ($term_2_it_avg * 0.3) + ($term_3_it_avg * 0.5));
                                                        $overall_marks += $yearly_total_avg;

                                                        // Term 1 grade
                                                        if($term_1_it_avg > 90)          $term_1_it_grade = 'A1';
                                                        elseif($term_1_it_avg > 80)      $term_1_it_grade = 'A2';
                                                        elseif($term_1_it_avg > 70)      $term_1_it_grade = 'B1';
                                                        elseif($term_1_it_avg > 60)      $term_1_it_grade = 'B2';
                                                        elseif($term_1_it_avg > 50)      $term_1_it_grade = 'C1';
                                                        elseif($term_1_it_avg > 40)      $term_1_it_grade = 'C2';
                                                        elseif($term_1_it_avg >= 33)     $term_1_it_grade = 'D';
                                                        else                             $term_1_it_grade = 'E';

                                                        // Term 2 grade
                                                        if($term_2_it_avg > 90)          $term_2_it_grade = 'A1';
                                                        elseif($term_2_it_avg > 80)      $term_2_it_grade = 'A2';
                                                        elseif($term_2_it_avg > 70)      $term_2_it_grade = 'B1';
                                                        elseif($term_2_it_avg > 60)      $term_2_it_grade = 'B2';
                                                        elseif($term_2_it_avg > 50)      $term_2_it_grade = 'C1';
                                                        elseif($term_2_it_avg > 40)      $term_2_it_grade = 'C2';
                                                        elseif($term_2_it_avg >= 33)     $term_2_it_grade = 'D';
                                                        else                             $term_2_it_grade = 'E';

                                                        // Term 3 grade
                                                        if($term_3_it_avg > 90)          $term_3_it_grade = 'A1';
                                                        elseif($term_3_it_avg > 80)      $term_3_it_grade = 'A2';
                                                        elseif($term_3_it_avg > 70)      $term_3_it_grade = 'B1';
                                                        elseif($term_3_it_avg > 60)      $term_3_it_grade = 'B2';
                                                        elseif($term_3_it_avg > 50)      $term_3_it_grade = 'C1';
                                                        elseif($term_3_it_avg > 40)      $term_3_it_grade = 'C2';
                                                        elseif($term_3_it_avg >= 33)     $term_3_it_grade = 'D';
                                                        else                             $term_3_it_grade = 'E';

                                                        // Overall grade
                                                        if($yearly_total_avg > 90)       $overall_it_grade = 'A1';
                                                        elseif($yearly_total_avg > 80)   $overall_it_grade = 'A2';
                                                        elseif($yearly_total_avg > 70)   $overall_it_grade = 'B1';
                                                        elseif($yearly_total_avg > 60)   $overall_it_grade = 'B2';
                                                        elseif($yearly_total_avg > 50)   $overall_it_grade = 'C1';
                                                        elseif($yearly_total_avg > 40)   $overall_it_grade = 'C2';
                                                        elseif($yearly_total_avg >= 33)  $overall_it_grade = 'D';
                                                        else                             $overall_it_grade = 'E';
                                                    ?>
                                                    <td style="border-bottom: none;">6.</td>
                                                    <td style="border-left: none; border-bottom: none;">Information Technology (IT)</td>
                                                    <td style="border-left: none; border-bottom: none;" class="boxt-text-cent"><?php echo $term_1_it_grade; ?></td>
                                                    <td style="border-left: none; border-bottom: none;" class="boxt-text-cent"><?php echo $term_2_it_grade; ?></td>
                                                    <td style="border-left: none; border-bottom: none;" class="boxt-text-cent"><?php echo $term_3_it_grade; ?></td>
                                                    <td style="border-left: none; border-bottom: none;" class="boxt-text-cent"><?php echo $overall_it_grade; ?></td>
                                                </tr>

                                                   
                                                        <?php
                                                            $overall_marks_avg = round($overall_marks/6);
                                                            if($overall_marks_avg>90 && $overall_marks_avg<=100){
                                                                $overall_marks_grade = 'A1';
                                                            }elseif($overall_marks_avg>80 && $overall_marks_avg<=90){
                                                                $overall_marks_grade = 'A2';
                                                            }elseif($overall_marks_avg>70 && $overall_marks_avg<=80){
                                                                $overall_marks_grade = 'B1';
                                                            }elseif($overall_marks_avg>60 && $overall_marks_avg<=70){
                                                                $overall_marks_grade = 'B2';
                                                            }elseif($overall_marks_avg>50 && $overall_marks_avg<=60){
                                                                $overall_marks_grade = 'C1';
                                                            }elseif($overall_marks_avg>40 && $overall_marks_avg<=50){
                                                                $overall_marks_grade = 'C2';
                                                            }elseif($overall_marks_avg>=33 && $overall_marks_avg<=40){
                                                                $overall_marks_grade = 'D';
                                                            }else{
                                                                $overall_marks_grade = 'E';
                                                            }
                                                            ?>


                                                        <td class="boxt-text-cent" colspan="2">Total</td>
                                                        <td class="boxt-text-cent" style="border-left: none;">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none;">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none;">&nbsp;</td>
                                                        <td class="boxt-text-cent" style="border-left: none;"><?php echo $overall_marks_grade;?></td>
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
                                                        $grade='E';
                                                        if(isset($marksheet['co_scholastic']['Work Education'])){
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
                                                            }else{
                                                                $grade = 'E';
                                                            }
                                                        }
                                                            ?>
                                                        <td>Work Education</td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                        $grade='E';
                                                        if(isset($marksheet['co_scholastic']['Health & Physical Education'])){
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
                                                            }else{
                                                                $grade = 'E';
                                                            }
                                                        }
                                                            ?>
                                                        <td>Health & Physical Education</td>
                                                        <td class="boxt-text-cent"><?php echo $grade;?></td>
                                                    </tr>
                                                    <tr>
                                                        <?php 
                                                            $grade='E';
                                                            if(isset($marksheet['co_scholastic']['Art Education'])){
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
                                                                $grade = 'E';
                                                            }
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
                                                        $grade = 'E';
                                                        if(isset($marksheet['co_scholastic']['Discipline'])){
                                                            $periodic_english = $marksheet['co_scholastic']['Discipline'];
                                                            foreach($periodic_english as $list){
                                                                $get_marks=$list['get_marks'];
                                                            }
//                                                            echo "Hello";
//                                                            print_r($marksheet['co_scholastic']['Discipline']);
//                                                            echo $get_marks;
                                                            $coscholastic_get_marks_avg=$get_marks;
                                                            $grade='E';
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
                                                                $grade = 'E';
                                                            }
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
                                                                <div style="margin-top:15px"><h3>General Instructions:</h3></div>
                                                                <div>
                                                            <ol style="margin-left:20px;margin-top: 5px;">
                                                            <li>This Achievement Record Mirrors the progress and achievement of your child in the scholastic and co-scholastic areas.It is intended to help you to know and understand your child better.</li>
                                                            <li>This Record is spread over Three Terms during one academic session.</li>
                                                            <li>Total (100 Marks) = 20% of Term 1 + 30% of Term 2 + 50% of Term 3</li>
                                                            <li>The Focus is on identifying the talents of your child and empowering him/her with Positive Inputs.</li>
                                                            <li>Student must obtain the qualifying grade (minimum grade D) in all the subjects under Scholastic area.</li>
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