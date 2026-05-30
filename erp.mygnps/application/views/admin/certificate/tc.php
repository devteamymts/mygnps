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

    }
    </style>
</head>

<body>
    <?php
    $session_id = $sch_setting[0]['session_id'] ?? '';
    // print_r($session_id);die;
    foreach ($students as $i => $student) :
        $gender = isset($student->gender) ? strtolower($student->gender) : '';
        // if ($gender == 'female') {
        //     $game_names = 'Kho kho';
        // } else {
        //     $game_names = 'Cricket';
        // }
        $game_names = !empty($student->games_play) ? explode(',', $student->games_play)[0] : '';
        $second_games = !empty($game_names) ? str_replace($game_names, '', $student->games_play) : $student->games_play;
        // $game_arr = array_rand($random_game_arr, 3);
        // $second_games = 'Music , Art & Craft';
        // for ($i = 0; $i < sizeof($game_arr); $i++) {
        //     if (!empty($second_games)) {
        //         $second_games .= ' , ' . $random_game_arr[$i];
        //     } else {
        //         $second_games = $random_game_arr[$i];
        //     }
        // }

        $ci = &get_instance();
        $ci->load->model('Student_model');
        $ci->load->model('Class_model');
        $ci->load->model('Subjectgroup_model');
        $ci->load->model('Studentfeemaster_model');
        $last_session = $this->student_model->getLastStudentSessions($student->id, 0);
        // $first_class_obj = $this->student_model->firstClassName($student->id);
        $first_class = '';
        $first_session_class = '';
        if (!empty($student->first_admission_class)) {
            $first_admission_class_model = $this->class_model->get($student->first_admission_class);
            $first_class = $first_admission_class_model['class'] ?? '';
        }
        $first_class_int = (int) filter_var($first_class, FILTER_SANITIZE_NUMBER_INT);
        if (!empty($first_class_int)) {
            $int_str = $this->customlib->numberTowords($first_class_int);
            $first_session_class = str_replace($first_class_int, ucfirst(strtolower($int_str)), $first_class);
        }
        if ($first_session_class == 'UKG') {
            $first_session_class = 'Upper Kindergarten';
        } elseif ($first_session_class == 'LKG') {
            $first_session_class = 'Lower Kindergarten';
        }

        $previous_session = $this->student_model->getLastStudentSessions($student->id, 1);
        $subject_group_model = $this->subjectgroup_model->getSubjectGroupID($student->section_id, $session_id);
        $total_working_days = $this->student_model->getTotalWorkingDays($student->student_session_id);
        $total_present_days = $this->student_model->getTotalPresentDay($student->student_session_id);
        $_subjects = '';
        if (!empty($student->subject_group)) {
            $subjectgroup = $this->subjectgroup_model->getByID($student->subject_group);
            // $subjectgroup = $this->subjectgroup_model->getByID($subject_group_model->subject_group_id);
            $group_subject = $subjectgroup[0]->group_subject ?? [];
            if (sizeof($group_subject) > 0) {
                $s = [];
                foreach ($group_subject as $group_subjec) {
                    if ($group_subjec->type == 'theory') {
                        array_push($s, $group_subjec->name);
                    }
                }
                $_subjects = implode(', ', $s);
            }
        }

        $date_word = '';
        $admission_word = '';
        if ($student->dob != "0000-00-00") {
            $new_birth_date = explode('-', $student->dob);
            $student->dob = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($student->dob));
            $year = $new_birth_date[0];
            $month = $new_birth_date[1];
            $day = $new_birth_date[2];
            $birth_day = $this->customlib->numberTowords($day, 1);
            $birth_year = $this->customlib->numberTowords($year);
            $monthNum = $month;
            $dateObj = DateTime::createFromFormat('!m', $monthNum); //Convert the number into month name
            $monthName = strtoupper($dateObj->format('F'));
            $date_word = join(' ', [$birth_day, $monthName, $birth_year]);
        }
        if ($student->admission_date != "0000-00-00") {
            $new_birth_date = explode('-', $student->admission_date);
            $student->admission_date = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($student->admission_date));
            $year = $new_birth_date[0];
            $month = $new_birth_date[1];
            $day = $new_birth_date[2];
            $birth_day = $this->customlib->numberTowords($day, 1);
            $birth_year = $this->customlib->numberTowords($year);
            $monthNum = $month;
            $dateObj = DateTime::createFromFormat('!m', $monthNum); //Convert the number into month name
            $monthName = strtoupper($dateObj->format('F'));
            $admission_word = join(' ', [$birth_day, $monthName, $birth_year]);
        }
        $last_studies = $student->last_studied_class;
        $int = (int) filter_var($last_studies, FILTER_SANITIZE_NUMBER_INT);
        if (!empty($int)) {
            $int_str = $this->customlib->numberTowords($int);
            $last_studies = str_replace($int, ucfirst(strtolower($int_str)), $last_studies);
        }
        $last_session_class = $last_session->class ?? '';
        $int = (int) filter_var($last_session_class, FILTER_SANITIZE_NUMBER_INT);
        if (!empty($int)) {
            $int_str = $this->customlib->numberTowords($int);
            $last_session_class = str_replace($int, ucfirst(strtolower($int_str)), $last_session_class);
        }
        if ($last_session_class == 'UKG') {
            $last_session_class = 'Upper Kindergarten';
        } elseif ($last_session_class == 'LKG') {
            $last_session_class = 'Lower Kindergarten';
        }
        if ($last_studies == 'UKG') {
            $last_studies = 'Upper Kindergarten';
        } elseif ($last_studies == 'LKG') {
            $last_studies = 'Lower Kindergarten';
        }
        ////
        $last_day_of_payment = 'NA';
        $last_payment_code = 'NA';
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student->student_session_id , null);
        if (sizeof($student_due_fee) > 0) {
            foreach ($student_due_fee as $key => $fee) {
                foreach ($fee->fees as $fee_value) {

                    if (!empty($fee_value->amount_detail)) {
                        $fee_deposits = json_decode(($fee_value->amount_detail));

                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                            $last_day_of_payment = $fee_deposits_value->date;
                            $last_payment_code = $fee_value->code;
                        }
                    }
                }
            }

            if (!empty($last_day_of_payment) && $last_day_of_payment !== 'NA') {
                $last_day_of_payment = date('F , Y', strtotime($last_day_of_payment));
            }
            if (!empty($last_payment_code) && $last_payment_code !== 'NA') {
                $last_payment_code = $_fee_arr[$last_payment_code];
            }
        }
    ?>
    <div style="width:800px; height:1120px; padding:10px; border: 3px solid #000000">
        <div style="width:775px; height:1118px; padding:10px;border: 1px solid #000000">
        
            <table class="header-tbl">
                <tr class="header-tbl-tr">
                    <td style="text-align: center"><img src="<?php echo base_url('backend/images/gnps_bw.jpeg') ?>"
                            height="100px" width="100%" /> </td>

                </tr>
            </table>

            <table class="code-table"
                style="margin-top: 10px;box-sizing: border-box;border: 1px solid black;width: 100%;">
                <tr>
                    <td>
                        <h3><span>DISE Code :</span> 23110416611</h3>
                    </td>
                    <td style="border-left: 1px solid">
                        <h3><span>School Code:</span> 50876</h3>
                    </td>
                    <td style="border-left: 1px solid;">
                        <h3><span>Transfer Certificate No :</span> <?php echo $student->tc_no ?></h3>
                    </td>
                </tr>

                <?php //if(isset($student->{"Apaar ID"}) || isset($student->{"UDISE PEN Number"})){ ?>

                <tr>

                    <?php //if(isset($student->{"Apaar ID"})) { ?>

                    <td style="border-top: 1px solid;">
                        <h3><span>Apaar ID :</span> <?php echo isset($student->{"Apaar ID"}) ? $student->{"Apaar ID"} : 'N/A'; ?></h3>
                    </td>

                    <?php //} ?>

                    <?php //if(isset($student->{"UDISE PEN Number"})) { ?>

                    <td style="border-left: 1px solid; border-top: 1px solid;">
                        <h3><span>UDISE PEN Number:</span> <?php echo isset($student->{"UDISE PEN Number"}) ? $student->{"UDISE PEN Number"} : 'N/A'; ?></h3>
                    </td>

                    <?php //} ?>

                    <td style="border-left: 1px solid; border-top: 1px solid;">
                    </td>
                </tr>

                <?php // } ?>
            </table>
            <div
                style="text-align: center;padding-top:20px;font-weight: 700;font-size: 20px;text-transform: uppercase;">
                <span style="border-bottom: 1px solid black;">Transfer Certificate</span>
            </div>
            <div class="body-content" style="width:100vw;">
                <div class="main-box" style=" ">
                <ol style="
                            padding-left:10px;
                            background-image:url('https://erp.mygnps.com/backend/images/image2.png');
                            background-repeat:no-repeat;
                            background-position:center;
                            background-size:60%;
                        ">
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 115px;"><strong>Name of Pupil</strong> </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo join(' ', [$student->firstname, $student->lastname]) ?>
                                        ( Admission No. : <?php echo $student->admission_no ?> )</span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 115px;"><strong>Mother's Name</strong> </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->mother_name ?></span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 200px;"><strong>Fathers/Guardian's
                                        Name</strong> </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->father_name ?></span></span>
                            </p>
                        </li>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 570px;"><strong>Date of Birth(In Christian Era)
                                        according to Admission Register(in figures)</strong> </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->dob ?></span></span>
                            </p>
                        </li>
                        <p style="width: 720px; display: table; padding-bottom: 7px">
                            <span style="display: table-cell; width: 80px;"><strong>(In word)</strong></span>
                            <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                    style="padding-left:10px"><?php echo $date_word ?></span></span>
                        </p>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 80px;"><strong>Nationality</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px">Indian</span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 580px;"><strong>Whether the candidate belongs
                                        to Scheduled Caste/Scheduled Tribe/OBC</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->category != 'General' ? 'Yes' : 'No' ?></span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 460px;"><strong>Date of first admission in the
                                        school with class(in figure)</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->admission_date ?>
                                        (<?php echo $first_class; ?>)</span></span>
                            </p>
                        </li>
                        <p style="width: 720px; display: table; padding-bottom: 7px">
                            <span style="display: table-cell; width: 80px;"><strong>(In word)</strong></span>
                            <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                    style="padding-left:10px"><?php echo $admission_word ?>
                                    (<?php echo $first_session_class; ?>)</span></span>
                        </p>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 370px;"><strong>Class in which the pupil last
                                        studied(in figure)</strong></span>
                                <span style="display: table-cell;width: 80px; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->last_studied_class; ?></span></span>
                                <span style="display: table-cell; width: 80px; padding-left:10px;"><strong>(In
                                        word)</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $last_studies ?></span></span>
                            </p>
                        </li>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 230px;"><strong>Whether admitted under
                                        RTE</strong></span>
                                <span
                                    style="display: table-cell; border-bottom: 1px solid black;"><?php echo $student->rte == 'Yes' ? 'Yes' : 'No'; ?></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 430px;"><strong>School/Board Annual examination
                                        last taken with result</strong></span>
                                <span
                                    style="display: table-cell; border-bottom: 1px solid black;"><?php echo $student->last_exam_taken; ?></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 380px;"><strong>Whether failed,if so once/twice
                                        in the same class</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px">No</span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 120px;"><strong>Subjects studied</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $_subjects; ?></span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 370px;"><strong>Whether qualified for promotion
                                        to higher class</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo ucfirst($student->is_student_pass); ?></span></span>
                            </p>
                        </li>
                        <p style="width: 720px; display: table; padding-bottom: 7px">
                            <span style="display: table-cell; width: 200px;"><strong>Which class (In
                                    figures)</strong></span>
                            <span style="display: table-cell; width: 100px; border-bottom: 1px solid black;"><span
                                    style="padding-left:10px"><?php echo $last_session->class ?? '' ?></span></span>
                            <span style="display: table-cell; width:80px;padding-left: 20px"><strong>(In
                                    words)</strong></span>
                            <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                    style="padding-left:10px"><?php echo $last_session_class ?></span></span>
                        </p>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 360px;"><strong>Month upto which pupil has paid
                                        school dues</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->paid_school_due; ?></span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 530px;"><strong>Any fee concession availed
                                        ,if so the nature of such concession</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px">NA</span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 230px;"><strong>Total No. of working
                                        days</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->total_working_days; ?></span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 260px;"><strong>Total No. of working days
                                        Present</strong></span>
                                <span style="display: table-cell; border-bottom: 1px solid black;"><span
                                        style="padding-left:10px"><?php echo $student->total_present_days; ?></span></span>
                            </p>
                        </li>
                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 490px;">
                                    <strong>Whether NCC Cadet/Boy Scout/Girl Guide (details may be given)</strong>
                                </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;">
                                    <span style="padding-left:10px">NA</span>
                                </span>
                            </p>
                        </li>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 600px;">
                                    <strong>Games played or extra curricular activities in which the pupil usually took part</strong>
                                </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;">
                                    <span style="padding-left:10px"><?php echo $game_names ?? ''; ?></span>
                                </span>
                            </p>

                            <!-- FIXED PART -->
                            <p style="width: 720px; display: table; padding-bottom: 7px">
                                <span style="display: table-cell; border-bottom: 1px solid black;">
                                    <span style="padding-left:10px"><?php echo $second_games ?? ''; ?></span>
                                </span>
                            </p>
                        </li>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 140px;">
                                    <strong>General conduct</strong>
                                </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;">
                                    <span style="padding-left:10px">Good</span>
                                </span>
                            </p>
                        </li>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 250px;">
                                    <strong>Date of application for certificate</strong>
                                </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;">
                                    <span style="padding-left:10px">
                                        <?php echo !empty($student->apply_for_tc) ? date('d F, Y', strtotime($student->apply_for_tc)) : date('d F, Y') ?>
                                    </span>
                                </span>
                            </p>
                        </li>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 210px;">
                                    <strong>Date of issue of certificate</strong>
                                </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;">
                                    <span style="padding-left:10px">
                                        <?php echo !empty($student->disable_at) ? date('d F, Y', strtotime($student->disable_at)) : date('d F, Y') ?>
                                    </span>
                                </span>
                            </p>
                        </li>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 240px;">
                                    <strong>Reason for leaving the school</strong>
                                </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;">
                                    <span style="padding-left:10px"><?php echo $student->dis_note ?? ''; ?></span>
                                </span>
                            </p>
                        </li>

                        <li>
                            <p style="width: 720px; display: table;">
                                <span style="display: table-cell; width: 160px;">
                                    <strong>Any other remarks</strong>
                                </span>
                                <span style="display: table-cell; border-bottom: 1px solid black;">
                                    <span style="padding-left:10px"><?php echo $student->note ?? ''; ?></span>
                                </span>
                            </p>
                        </li>
                    </ol>
                    <div style='padding-top: 60px;padding-bottom:10px;'>
                        <table style="width:700px;">
                            <tr>
                                <td style="text-align:center;">Signature of<br>Class Teacher</td>
                                <td style="padding-left: 10%;text-align:center;">Checked by<br>(State full
                                    Name/Designation)</td>
                                <td style="padding-left: 10%;text-align:center;">Principal Signature<br>with Seal</td>
                            </tr>
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>
    <p style="page-break-after: always"></p>
    <?php endforeach; ?>
</body>

</html>