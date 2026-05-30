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
        foreach ($students as $student):
            $gender = $student->gender == 'Female' ? 'She' : 'He';
            $gender_plural = $student->gender == 'Female' ? 'Her' : 'His';
            if ($student->dob != "0000-00-00") {
                $student->dob = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($student->dob));
            }
            if ($student->admission_date != "0000-00-00") {
                $student->admission_date = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($student->admission_date));
            }
            ?>
        <div style="width:800px; height:1110px; padding:10px; text-align:center; border: 3px solid #000000">
            <div style="width:775px; height:1085px; padding:10px; text-align:center; border: 1px solid #000000">
                <table class="header-tbl">
                        <tr class="header-tbl-tr">
                            <td><img src="<?php echo base_url('backend/images/gnps_bw.jpeg') ?>" height="140" width="100%"/> </td>

                        </tr>
                        <tr class="header-tbl-tr">
                            <td><div style="text-align: center;padding-top: 75px;padding-bottom: 75px;font-weight: 500;font-family: 'MyWebFont';font-size: 35px;word-spacing: 5px;">Bonafide Student Certificate</div></td>
                        </tr>
                        <tr class="header-tbl-tr">
                            <td style="text-align: center;">
                                <p style="line-height: 30px"> This is to certify that Master / Miss <span style="text-decoration: underline;"><?php echo join(' ', [$student->firstname, $student->lastname]) ?> (Enrollment No. <?php echo $student->admission_no ?>) Son/Daughter of <?php echo !empty($student->father_name) ? $student->father_name : $student->mother_name ?></span>
                                is a Bonafide Student of this School. As per school record <?php echo $gender_plural ?> Date of Birth is <?php echo $student->dob ?> .</p>
                            <p style="line-height: 30px"><?php echo $gender ?> is Studying in this school since <?php echo $student->admission_date ?>. Presently <?php echo $gender ?> is studying in <span style="text-decoration: underline;"><?php echo $student->class . ' ' . $student->section ?></span> During</p>
                            <p style="line-height: 30px">the AcademicYear <?php echo isset($sch_setting[0]['session']) ? $sch_setting[0]['session'] : '' ?>.</p>
                            </td>
                        </tr>
                        <tr class="header-tbl-tr">
                            <td style="text-align: center;">
                                <p style="padding-top: 10px;padding-bottom: 10px;line-height: 30px">This Certificate is issued with Reference to <?php echo $gender_plural ?> application dated ...................................</p>
                            </td>
                        </tr>
                        <tr class="header-tbl-tr">
                            <td style="padding-top: 75px;">
                        <table>
                            <tr>
                            <td style="width:400px;">&nbsp;</td>
                            <td style="text-align: center;">
                                <div class="footer">
                                    <p style="text-align: center">Principal</p>
                                <p style="text-align: center">Gomti Nandan Public School, Bina</p>
                                <p style="padding-top: 20px;text-align: center">Date of Issue : <?php echo date('d F, Y', strtotime(date('Y-m-d'))) ?></p>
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