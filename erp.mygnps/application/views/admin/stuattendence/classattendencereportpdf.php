<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Class Attendance Report</title>
    <style>
    .page-break {
        display: block;
        page-break-before: always;
    }

    @page {
        size: landscape;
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

        .mainwrappercont {
            padding-top: 20px;
        }

        .showreporttbl.table-bordered>tbody>tr>td,
        .showreporttbl.table-bordered>tbody>tr>th,
        .showreporttbl.table-bordered>tfoot>tr>td,
        .showreporttbl.table-bordered>tfoot>tr>th,
        .showreporttbl.table-bordered>thead>tr>td,
        .showreporttbl.table-bordered>thead>tr>th,
        .showreporttbl.table-bordered {
            border: 1px solid #ddd !important;
            font-size: 10px;
        }

        .show-informationgrade td {
            text-align: center;
        }

        .font-weight-bold {
            font-weight: 700;
        }

        .show-informationgradewrapper {
            width: 75%;
            margin: auto;
            font-weight: 700;
        }

        .show-informationgradewrapper td {
            font-weight: 700;
            padding: 5px;
        }
    }
    </style>
</head>

<body>
    <div class="content-wrapper" style="min-height: 946px;">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <table class="header-tbl">
                <tr class="header-tbl-tr">
                    <td style="text-align: center"><img src="<?php echo base_url('backend/images/gnps_bw.jpeg') ?>"
                            height="140px" /> </td>
                </tr>
            </table>
        </section>
        <section class="content mainwrappercont">
            <div class="row">
                <div class="col-md-12">
                    <div class="box removeboxmius">
                        <div class="box-header ptbnull"></div>
                        <?php
                        if ($this->module_lib->hasActive('student_attendance')) {

                            if (isset($resultlist) && sizeof($student_array) > 0) {
                                $total_colspan = 3 + sizeof($attendence_array) + 7;
                        ?>
                        <div class="" id="attendencelist">
                            <h5 class="text-center font-weight-bold">Attendance Report For
                                <?php echo  $selected_class['class'] . ' ' . $selected_sesction['section']; ?> of
                                <?php echo  $month_selected . ' ' . $year_selected; ?></h5>
                            <table class="table table-bordered showreporttbl">
                                <thead>
                                    <tr>
                                        <td colspan="<?php echo $total_colspan; ?>" class="">
                                            <h5>
                                                <span class="font-weight-bold">Class Teacher :</span>
                                            </h5>
                                        </td>
                                    </tr>
                                </thead>
                            </table>
                            <table class="table table-bordered showreporttbl">
                                <thead>
                                    <tr>
                                        <th scope="col">Roll<br>No</th>
                                        <th scope="col">Enroll<br>No</th>
                                        <th scope="col">Name</th>
                                        <?php
                                                foreach ($attendence_array as $at_key => $at_value) {
                                                    // $is_sunday = date('D', $this->customlib->dateyyyymmddTodateformat($at_value)) == "Sun";
                                                ?>
                                        <th scope="col">
                                            <?php
                                                        echo date('d', $this->customlib->dateyyyymmddTodateformat($at_value)) . "<br/>" .
                                                            date('D', $this->customlib->dateyyyymmddTodateformat($at_value));
                                                        ?>
                                        </th>
                                        <?php
                                                }
                                                ?>
                                        <th scope="col">Ab</th>
                                        <th scope="col">S</th>
                                        <th scope="col">Tot<br>Held</th>
                                        <th scope="col">Tot<br>Pr.</th>
                                        <th scope="col">Att%</th>
                                        <th scope="col">Tot<br>Att<br>[<?php echo $total_workings_day; ?>]</th>
                                        <th scope="col">Tot<br>Att%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <script>
                                    let present, absent, holiday, totalDaysInMonth, present_percentage, html = '';
                                </script>
                                    <?php
                                            $total_presentday = [];
                                            $total_absentday = [];
                                            foreach ($student_array as $student_key => $student_value) {
	                                            $holiday_count = 0;
                                                $total_working_day = 0;
                                                $total_absent = 0;
                                                $total_present = 0;
                                                $month_present_percentage = $monthAttendance[$student_key][$student_value['student_session_id']]['present_percentage'];
                                            ?>
                                    <tr>
                                        <th scope="row"><?php echo $student_key + 1 ?></th>
                                        <td><?php echo $student_value['admission_no'] ?></td>
                                        <td><?php echo join(' ', [$student_value['firstname'], $student_value['lastname']]) ?><?php echo ($student_value['rte'] == 'Yes') ? ' ( RTE )' : ''; ?>
                                        </td>
                                        <?php
                                                    foreach ($attendence_array as $at_key => $at_value) {
                                                        $is_sunday = date('D', $this->customlib->dateyyyymmddTodateformat($at_value)) == "Sun";

                                                    ?>
                                        <th scope="col">
                                            <?php
                                                            if ($is_sunday) {
                                                                echo 'X';
	                                                            $holiday_count++;
                                                            } else {
                                                                $attendence_key = $resultlist[$at_value][$student_value['student_session_id']]['key'];
                                                                $attendence_key_format = strip_tags($attendence_key);
                                                                if (!empty($attendence_key_format) && in_array($attendence_key_format, ['P', 'A', 'L'])) {
                                                                    $total_working_day++;
                                                                }
                                                                if (in_array($attendence_key_format, ['P', 'L'])) {
                                                                    $total_present++;
                                                                    $total_presentday[$at_key] = isset($total_presentday[$at_key]) ? $total_presentday[$at_key] + 1 : 1;
                                                                }
                                                                if ($attendence_key_format == 'A') {
                                                                    $total_absent++;
                                                                    $total_absentday[$at_key] = isset($total_absentday[$at_key]) ? $total_absentday[$at_key] + 1 : 1;
                                                                    echo 'Ab';
                                                                } else {
                                                                    if (empty($attendence_key) && in_array($at_value, $event_holidays)) {
                                                                        $attendence_key = 'H';
	                                                                    $holiday_count++;
                                                                    }
                                                                    echo empty($attendence_key) ? 'NA' : $attendence_key;
                                                                }
                                                            }

                                                            ?>
                                        </th>
                                        <?php
                                                    }
                                                    ?>
                                        <td><?php echo $total_absent; ?></td>
                                        <td></td>
                                        <td><?php echo $total_working_day; ?></td>
                                        <td><?php echo $total_present; ?></td>
                                        <td>
	                                        <?php //echo $month_present_percentage;
	                                        echo number_format($total_present * 100 / $total_working_day, 2);
                                            ?>
                                            %</td>
                                        <td><?php echo $student_value['total_present_day']; ?></td>
                                        <td><?php echo $student_value['total_present_percentage']; ?>%</td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td colspan="3">
                                            <p class="font-weight-bold text-center">Total Present</p>
                                        </td>
                                        <?php
                                                foreach ($attendence_array as $at_key => $at_value) {
                                                    $is_sunday = date('D', $this->customlib->dateyyyymmddTodateformat($at_value)) == "Sun";

                                                ?>
                                        <td>
                                            <?php echo $is_sunday ? '' : ((isset($total_presentday[$at_key])) ? $total_presentday[$at_key] : ''); ?>
                                        </td>
                                        <?php
                                                }
                                                ?>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            <p class="font-weight-bold text-center">Total Absent</p>
                                        </td>
                                        <?php
                                                foreach ($attendence_array as $at_key => $at_value) {
                                                    $is_sunday = date('D', $this->customlib->dateyyyymmddTodateformat($at_value)) == "Sun";

                                                ?>
                                        <td>
                                            <?php echo $is_sunday ? '' : ((isset($total_absentday[$at_key])) ? $total_absentday[$at_key] : ''); ?>
                                        </td>
                                        <?php
                                                }
                                                ?>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                        <div class="show-informationgradewrapper">
                            <table class="table table-bordered show-informationgrade">
                                <thead>
                                    <tr>
                                        <td>X</td>
                                        <td>P</td>
                                        <td>H</td>
                                        <td>Ab</td>
                                        <td>SL</td>
                                        <td>NA</td>
                                        <td>-</td>
                                        <td>NS</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Sunday</td>
                                        <td>Present</td>
                                        <td>Holiday</td>
                                        <td>Absent</td>
                                        <td>Sick Leave</td>
                                        <td>Not Applicable</td>
                                        <td>Day Beyond Current Date</td>
                                        <td>Subjects Are Not Assigned</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div><!-- ./box box-primary -->
                    <?php
                            }
                        }
            ?>
                </div>
            </div>
        </section>
    </div>
</body>

</html>