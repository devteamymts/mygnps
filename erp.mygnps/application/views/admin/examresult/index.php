<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?>
            <small><?php echo $this->lang->line('student_fee1'); ?></small>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form role="form" action="<?php echo site_url('admin/examresult') ?>" method="post">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam') . " " . $this->lang->line('group'); ?></label><small
                                            class="req"> *</small>
                                        <select autofocus="" id="exam_group_id" name="exam_group_id"
                                            class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($examgrouplist as $ex_group_key => $ex_group_value) {
                                            ?>
                                            <option value="<?php echo $ex_group_value->id ?>" <?php
                                                                                                    if (set_value('exam_group_id') == $ex_group_value->id) {
                                                                                                        echo "selected=selected";
                                                                                                    }
                                                                                                    ?>>
                                                <?php echo $ex_group_value->name; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                <input type="hidden" name="exam_hidden">
                                <input type="hidden" name="class_hidden">
                                <input type="hidden" name="section_hidden">
                                        <span class="text-danger"><?php echo form_error('exam_group_id'); ?></span>
                                    </div>
                                </div>
                                <!--./col-md-3-->
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam') ?></label><small class="req">
                                            *</small>
                                        <select id="exam_id" name="exam_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                    </div>
                                </div>
                                <!--./col-md-3-->
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('session'); ?></label><small class="req">
                                            *</small>
                                        <select id="session_id" name="session_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($sessionlist as $session) {
                                            ?>
                                            <option value="<?php echo $session['id'] ?>" <?php
                                                                                                if (set_value('session_id') == $session['id']) {
                                                                                                    echo "selected=selected";
                                                                                                }
                                                                                                ?>>
                                                <?php echo $session['session'] ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('session_id'); ?></span>
                                    </div>
                                </div>
                                <!--./col-md-3-->
                                <div class="col-sm-6 col-lg-3 col-md-12 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?></label><small class="req">
                                            *</small>
                                        <select id="class_id" name="class_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                            ?>
                                            <option value="<?php echo $class['id'] ?>" <?php
                                                                                            if (set_value('class_id') == $class['id']) {
                                                                                                echo "selected=selected";
                                                                                            }
                                                                                            ?>>
                                                <?php echo $class['class'] ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3 col-md-12 col20">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small
                                            class="req"> *</small>
                                        <select id="section_id" name="section_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3 col-md-12 col20">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Student Status</label><small class="req">
                                            *</small>
                                        <select id="student_status" name="student_status" class="form-control">
                                            <option value="1">Active</option>
                                            <option value="3">Disabled</option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('student_status'); ?></span>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <button type="submit" name="search" value="search_filter"
                                            class="btn btn-primary pull-right btn-sm checkbox-toggle"><i
                                                class="fa fa-search"></i>
                                            <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php
                        $json_arr = [];
                    if (isset($studentList)) {
                        $print_list = array();
                    ?>
                    <form method="post" action="<?php echo base_url('admin/examresult/printmarksheet') ?>"
                        id="printMarksheet">
                        <input type="hidden" name="marksheet_template" value="<?php echo $marksheet_template; ?>">
                        <div class="">
                            <div class="box-header ptbnull"></div>
                            <div class="box-header ptbnull">
                                <h3 class="box-title titlefix"><i class="fa fa-users"></i>
                                <?php echo $this->lang->line('exam') . " " . $this->lang->line('result'); ?></h3>
                                <button class="btn btn-info" type="submit" form="excel_submit_form"> Download EXCEL</button>
                                <button class="btn btn-info" type="submit" form="pdf_submit_form"> Download PDF</button>
                            </div>
                            <div class="box-body">
                                <input type="hidden" name="post_exam_id" value="<?php echo $exam_id; ?>">
                                <input type="hidden" name="post_exam_group_id" value="<?php echo $exam_group_id; ?>">
                                <div class="tab-pane active table-responsive no-padding" id="tab_1">
                                    <div class="download_label">
                                        <?php echo $this->lang->line('exam') . " " . $this->lang->line('result'); ?>
                                    </div>
                                    <table class="table table-striped table-bordered table-hover example"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <?php
                                                $print_list[0][0] = $this->lang->line('admission_no');
                                      
                                                $print_list[0][2] = $this->lang->line('student_name');
                                                $row_count = 0;
                                                $count = 2;
                                                
                                                $json_arr_sub = [];
                                                $json_arr_sub[] = $this->lang->line('admission_no');
                                          
                                                $json_arr_sub[] = $this->lang->line('student_name');

                                                ?>
                                                <th><?php echo $this->lang->line('admission_no'); ?></th>
                                            
                                                <th><?php echo $this->lang->line('student_name'); ?></th>
                                                <?php
                                                    if (!empty($subjectList)) {
                                                        foreach ($subjectList as $subject_key => $subject_value) {
                                                    ?>
                                                <th>
                                                    <?php
                                                                echo $subject_value->subject_name;
                                                                echo "<br/>";
                                                                echo "(" . $subject_value->min_marks . "/" . $subject_value->max_marks . " - " . $subject_value->subject_code . ")";

                                                                $str = $subject_value->subject_name;
                                                                $str .= "\n";
                                                                $str .= "(" . $subject_value->min_marks . "/" . $subject_value->max_marks . " - " . $subject_value->subject_code . ")";

                                                                $count++;
                                                                $print_list[0][$count] = $subject_value->subject_name . "(" . $subject_value->min_marks . "/" . $subject_value->max_marks . " - " . $subject_value->subject_code . ")";
                                                                if ($exam_details->exam_group_type == "gpa") {
                                                                ?>
                                                    <br />
                                                    <?php
                                                    
                                                        $str .= "\n";
                                                        $str .= $this->lang->line('grade') . " " . $this->lang->line('point');
                                                        $str .= "*";
                                                        $str .= $this->lang->line('credit') . " " . $this->lang->line('hours');

                                                    ?>
                                                    (<?php echo $this->lang->line('grade') . " " . $this->lang->line('point'); ?>)
                                                    *
                                                    (<?php echo $this->lang->line('credit') . " " . $this->lang->line('hours'); ?>)
                                                    <?php
                                                                }
                                                        $json_arr_sub[] = $str;
                                                                ?>
                                                </th>
                                                <?php
                                                        }

                                                        if ($exam_details->exam_group_type == "school_grade_system" || $exam_details->exam_group_type == "basic_system" || $exam_details->exam_group_type == "coll_grade_system") {
                                                        ?>
                                                <th><?php
                                                    $count++;
                                                    $print_list[0][$count] = $this->lang->line('grand') . " " . $this->lang->line('total');
                                                    echo $this->lang->line('grand') . " " . $this->lang->line('total'); 
                                                    $json_arr_sub[] = $this->lang->line('grand') . " " . $this->lang->line('total');
                                                    ?>
                                                </th>
                                                <th><?php
                                                    $count++;
                                                    $print_list[0][$count] = $this->lang->line('percent') . ' (%)';
                                                    $json_arr_sub[] = $this->lang->line('percent');
                                                    echo $this->lang->line('percent'); ?> (%)</th>
                                                <?php
                                                            if ($exam_details->exam_group_type != "gpa") {
                                                            ?>
                                                <th><?php
                                                    $count++;
                                                    $print_list[0][$count] = $this->lang->line('result');
                                                    echo $this->lang->line('result');
                                                    //$json_arr_sub[] = $this->lang->line('result');
                                                    ?></th>
                                                <?php
                                                            }
                                                            ?>
                                                <?php
                                                        } elseif ($exam_details->exam_group_type == "gpa") {
                                                        ?>
                                                <th><?php
                                                    $count++;
                                                    $print_list[0][$count] = $this->lang->line('result');
                                                    //$json_arr_sub[] = $this->lang->line('result');
                                                    echo $this->lang->line('result'); ?></th>
                                                <?php
                                                        }
                                                    }

                                            $json_arr[] = $json_arr_sub;
                                                    ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                if (empty($studentList)) {
                                                ?>
                                            <?php
                                                } else {
                                                    $count = 1;
                                                    foreach ($studentList as $student_key => $student_value) {
                                                        $json_arr_sub = [];
                                                        $publish_date = !empty($exam_details->publish_date) ? $exam_details->publish_date : date('Y-m-d');
                                                        $is_allow_for_display_result = (strtotime($student_value->allow_date_view_result) > strtotime($publish_date)) ? true : false;
// print_r($is_super_admin);die;
                                                        if ($is_super_admin == 1 || $is_super_admin == 0) {
                                                            $is_allow_for_display_result = true;
                                                        }
                                                        $result_status = 1;
                                                        $no_subject_result = 0;
                                                    ?>
                                            <tr>
                                                <td><?php
                                                    $row_count++;
                                                    $count_column = 0;
                                                    $print_list[$row_count][$count_column] = $student_value->admission_no;
                                                $admission = $student_value->admission_no; echo $student_value->admission_no; 
                                                $json_arr_sub[] = $student_value->admission_no;
                                                ?></td>
                                               
                                                <td>
                                                    <?php
                                                    $count_column++;
                                                    $print_list[$row_count][$count_column] = $student_value->firstname . " " . $student_value->lastname;
                                                    $json_arr_sub[] = $student_value->firstname . " " . $student_value->lastname;
                                                    ?>
                                                    <a
                                                        href="<?php echo base_url(); ?>student/view/<?php echo $student_value->student_id; ?>"><?php echo $student_value->firstname . " " . $student_value->lastname; ?>
                                                    </a>
                                                </td>
                                                <?php
                                                            if (!empty($subjectList)) {
                                                                $total_marks = 0;
                                                                $get_marks = 0;
                                                                $get_percentage = 0;
                                                                $total_credit_hour = 0;
                                                                $total_quality_point = 0;
                                                                foreach ($subjectList as $subject_key => $subject_value) {
                                                                    $subject_status = 1;
                                                                    $total_marks = $total_marks + $subject_value->max_marks;
                                                            ?>
                                                <td>
                                                    <?php
                                                                        $this_note = '';
                                                                        $result = getSubjectMarks($student_value->subject_results, $subject_value->subject_id);

                                                                        //print_r($result);

//                                                    if ($admission == '1005') {
//                                                        echo $student_value->exam_group_class_batch_exam_student_id;
//                                                        print_r($student_value);
//                                                        echo "____________VALUE000____________";
//                                                        print_r($subject_value);
//                                                        echo "____________VALUE100____________";
//                                                        print_r($result);
//                                                        echo "____________VALUE200____________";
//                                                    }
                                                                        if ($result) {
                                                                            $no_subject_result = 1;
                                                                            if ($exam_details->exam_group_type == "gpa") {
                                                                                $get_marks = $get_marks + $result->get_marks;
                                                                                $subject_credit_hour = $subject_value->credit_hours;
                                                                                $total_credit_hour = $total_credit_hour + $subject_value->credit_hours;

                                                                                $percentage_grade = ($result->get_marks * 100) / $result->max_marks;
                                                                                $point = findGradePoints($exam_grades, $percentage_grade);
                                                                                // $total_points     = $total_points + $point;

                                                                                $total_quality_point = $total_quality_point + ($point * $subject_credit_hour);
                                                                                if ($is_allow_for_display_result) {
                                                                                    $this_note = $point . " X " . $subject_credit_hour . " = " . number_format($point * $subject_credit_hour, 2, '.', '');
                                                                                    echo $point . " X " . $subject_credit_hour . " = " . number_format($point * $subject_credit_hour, 2, '.', '');
                                                                                } else {
                                                                                    $this_note = 'XXXXXXX';
                                                                                    echo 'XXXXXXX';
                                                                                }
                                                                                if ($result->attendence == "absent") {
                                                                        ?>
                                                    <p class="text">
                                                        <?php $this_note .= ' ' . $this->lang->line($result->attendence); echo $this->lang->line($result->attendence); ?>
                                                    </p>
                                                    <?php
                                                                                }
                                                                                ?>
                                                    <p class="text"><?php $this_note .= ' ' . $result->note;  echo $result->note; ?></p>
                                                    <?php
                                                                            } else {

                                                                                $get_marks = $get_marks + $result->get_marks;
                                                                                if ($result->get_marks < $subject_value->min_marks) {
                                                                                    $result_status = 0;
                                                                                    $subject_status = 0;
                                                                                }
                                                                                if ($is_allow_for_display_result) {
                                                                                    $this_note .= ' ' . $result->get_marks;
                                                                                    echo $result->get_marks;
                                                                                } else {
                                                                                    $this_note .= ' ' . 'XXXXXXX';
                                                                                    echo 'XXXXXXX';
                                                                                }


                                                                                //print_r($result)


                                                                                if ($exam_details->exam_group_type == "school_grade_system" || $exam_details->exam_group_type == "coll_grade_system") {
                                                                                    $percentage_grade = ($result->get_marks * 100) / $subject_value->max_marks;
                                                                                    if ($is_allow_for_display_result) {
                                                                                        $this_note .= " (" . get_ExamGrade($exam_grades, $percentage_grade) . ")";
                                                                                        echo " (" . get_ExamGrade($exam_grades, $percentage_grade) . ")";
                                                                                    } else {
                                                                                        $this_note .= " XXXXXXX";
                                                                                        echo 'XXXXXXX';
                                                                                    }
                                                                                }
                                                                                if ($exam_details->exam_group_type == "basic_system") {
                                                                                    if ($is_allow_for_display_result) {
                                                                                        $this_note .= ($subject_status == 0) ? " (F)" : "";
                                                                                        echo ($subject_status == 0) ? " (F)" : "";
                                                                                    } else {
                                                                                        $this_note .= " XXXXXXX";
                                                                                        echo 'XXXXXXX';
                                                                                    }
                                                                                }

                                                                                if ($result->attendence == "absent") {
                                                                                ?>
                                                    <p class="text">
                                                        <?php $this_note .= $this->lang->line($result->attendence); echo $this->lang->line($result->attendence); ?>
                                                    </p>
                                                    <?php
                                                                                }
                                                                                ?>
                                                    <p class="text"><?php $this_note .= "\n" . $result->note; echo $result->note; ?></p>
                                                    <?php
                                                                            }
                                                                        } else {
                                                                        }
                                                                        ?>

                                                    <?php
                                                    $count_column++;
                                                    $print_list[$row_count][$count_column] = $this_note;
                                                    $json_arr_sub[] = $this_note;
                                                    ?>
                                                </td>
                                                <?php
                                                                }

                                                                if ($exam_details->exam_group_type == "school_grade_system" || $exam_details->exam_group_type == "basic_system" || $exam_details->exam_group_type == "coll_grade_system") {
                                                                ?>      
                                                <td><?php
                                                                        if ($is_allow_for_display_result) {
                                                                            $count_column++;
                                                                            $print_list[$row_count][$count_column] = number_format($get_marks, 2, '.', '') . "/" . number_format($total_marks, 2, '.', '');
                                                                            $json_arr_sub[] = number_format($get_marks, 2, '.', '') . "/" . number_format($total_marks, 2, '.', '');
                                                                            
                                                                            if ($get_marks > 0) {
                                                                                echo number_format($get_marks, 2, '.', '') . "/" . number_format($total_marks, 2, '.', '');
                                                                            } else {
                                                                                // Append 'f' to indicate fail
                                                                                echo number_format($get_marks, 2, '.', '') . "/" . number_format($total_marks, 2, '.', '') .  '(Absent)';
                                                                            }
                                                                            } else {
                                                                                $count_column++;
                                                                                $print_list[$row_count][$count_column] = 'XXXXXXX' . "/" . number_format($total_marks, 2, '.', '');
                                                                                $json_arr_sub[] = 'XXXXXXX' . "/" . number_format($total_marks, 2, '.', '');
                                                                                echo 'XXXXXXX' . "/" . number_format($total_marks, 2, '.', '');
                                                                            }
                                                                            


                                                                        ?>
                                                </td>
                                                <td>
                                                    <?php
                                                                        if ($is_allow_for_display_result) {
                                                                            $total_percentage = ($get_marks * 100) / $total_marks;
                                                                            if($total_percentage > 0){
                                                                            echo number_format($total_percentage, 2, '.', '');
                                                                            $json_arr_sub[] = number_format($total_percentage, 2, '.', '');
                                                                            $count_column++;
                                                                            $print_list[$row_count][$count_column] = number_format($total_percentage, 2, '.', '');
                                                                            }else{
                                                                                echo number_format($total_percentage, 2, '.', '').'(Absent)';
                                                                                $json_arr_sub[] = number_format($total_percentage, 2, '.', '');
                                                                                $count_column++;
                                                                                $print_list[$row_count][$count_column] = number_format($total_percentage, 2, '.', '');
                                                                            }
                                                                        } else {
                                                                            $count_column++;
                                                                            $print_list[$row_count][$count_column] = 'XXXXXXX';
                                                                            $json_arr_sub[] = 'XXXXXXX';
                                                                            echo 'XXXXXXX';
                                                                        }

                                                                        ?>
                                                </td>
                                                <?php
                                                                }
                                                                ?>
                                                <?php
                                                            }
                                                            ?>
                                                <?php
                                                            if ($exam_details->exam_group_type == "gpa") {
                                                            ?>
                                                <td>
                                                    <?php
                                                                    if ($is_allow_for_display_result) {


                                                                        if ($total_credit_hour > 0) {

                                                                            $percentage_grade = ($get_marks * 100) / $total_marks;

                                                                            $exam_qulity_point = number_format($total_quality_point / $total_credit_hour, 2, '.', '');
                                                                            echo $total_quality_point . "/" . $total_credit_hour . "=" . $exam_qulity_point . " [" . get_ExamGrade($exam_grades, $percentage_grade) . "]";
                                                                            $json_arr_sub[] = $total_quality_point . "/" . $total_credit_hour . "=" . $exam_qulity_point . " [" . get_ExamGrade($exam_grades, $percentage_grade) . "]";
                                                                            $count_column++;
                                                                            $print_list[$row_count][$count_column] = $total_quality_point . "/" . $total_credit_hour . "=" . $exam_qulity_point . " [" . get_ExamGrade($exam_grades, $percentage_grade) . "]";
                                                                        } else {
                                                                            $count_column++;
                                                                            $print_list[$row_count][$count_column] = '--';
                                                                            $json_arr_sub[] = "--";
                                                                            echo "--";
                                                                        }
                                                                    } else {
                                                                        $count_column++;
                                                                        $print_list[$row_count][$count_column] = 'XXXXXXX';
                                                                        $json_arr_sub[] = 'XXXXXXX';
                                                                        echo 'XXXXXXX';
                                                                    }
                                                                    ?>
                                                </td>
                                                <?php
                                                            } elseif ($exam_details->exam_group_type == "school_grade_system" || $exam_details->exam_group_type == "basic_system" || $exam_details->exam_group_type == "coll_grade_system") {
                                                                echo "<td>";
                                                                if ($no_subject_result && $is_allow_for_display_result) {
                                                                    if ($result_status) {
                                                                        $count_column++;
                                                                        $print_list[$row_count][$count_column] = $this->lang->line('pass');
                                                                ?>
                                                <label
                                                    class="label label-success"><?php echo $this->lang->line('pass'); 
                                                        //$json_arr_sub[] = $this->lang->line('pass');
                                                    ?></label>
                                                <?php
                                                                    } else {
                                                                        $count_column++;
                                                                        $print_list[$row_count][$count_column] = $this->lang->line('fail');
                                                                    ?>
                                                <label
                                                    class="label label-danger"><?php echo $this->lang->line('fail'); 
                                                    //$json_arr_sub[] = $this->lang->line('fail');
                                                    
                                                    ?></label>
                                                <?php
                                                                    }
                                                                } else {
                                                                    $count_column++;
                                                                    $print_list[$row_count][$count_column] = '--';
                                                                    echo '<label class="label label-info">--</label>';
                                                                    $json_arr_sub[] = "--";
                                                                }

                                                                echo "</td>";
                                                            }
                                                            ?>
                                            </tr>
                                            <?php
                                                        $count++;
                                                        $json_arr[] = $json_arr_sub;
                                                    }
                                                }
                                                ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <form id="excel_submit_form" method="post" action="<?php echo base_url(); ?>admin/examresult/exam_result_csv">
                    <input name="excel_data" type="hidden" value="<?php echo htmlspecialchars(json_encode($json_arr), ENT_QUOTES, 'UTF-8'); ?>">
                    <input name="excel_inputs" type="hidden" value="<?php echo htmlspecialchars(json_encode(['exam' => $this->input->post('exam_hidden'), 'class' => $this->input->post('class_hidden'), 'section' => $this->input->post('section_hidden')]), ENT_QUOTES, 'UTF-8'); ?>">
                </form>
                <form id="pdf_submit_form" method="post" action="<?php echo base_url(); ?>admin/examresult/exam_result_pdf">
                    <input name="pdf_data" type="hidden" value="<?php echo htmlspecialchars(json_encode($json_arr), ENT_QUOTES, 'UTF-8'); ?>">
                   
                    <input name="pdf_inputs" type="hidden" value="<?php echo htmlspecialchars(json_encode(['exam' => $this->input->post('exam_hidden'), 'class' => $this->input->post('class_hidden'), 'section' => $this->input->post('section_hidden'),'session_id' => $session_name]), ENT_QUOTES, 'UTF-8'); ?>">
                </form>
                

                <?php
                    }
            ?>
            </div>
        </div>
    </section>
</div>
<?php

function getSubjectMarks($subject_results, $subject_id)
{
    if (!empty($subject_results)) {
        foreach ($subject_results as $subject_result_key => $subject_result_value) {
            if ($subject_id == $subject_result_value->subject_id) {
                return $subject_result_value;
            }
        }
    }
    return false;
}

function get_ExamGrade($exam_grades, $percentage)
{
    if (!empty($exam_grades)) {
        foreach ($exam_grades as $exam_grade_key => $exam_grade_value) {

            if ($exam_grade_value->mark_from >= $percentage && $exam_grade_value->mark_upto <= $percentage) {
                return $exam_grade_value->name;
            }
        }
    }

    return "-";
}

function findGradePoints($exam_grades, $percentage)
{

    if (!empty($exam_grades)) {
        foreach ($exam_grades as $exam_grade_key => $exam_grade_value) {

            if ($exam_grade_value->mark_from >= $percentage && $exam_grade_value->mark_upto <= $percentage) {
                return $exam_grade_value->point;
            }
        }
    }

    return 0;
}
?>
<script type="text/javascript">
  $('#exam_id').change(function() {
    var selectedText = $("#exam_id option:selected").text();
    $("input[name=exam_hidden]").val(selectedText.trim());
  });

  $('#class_id').change(function() {
    var selectedText = $("#class_id option:selected").text();
    $("input[name=class_hidden]").val(selectedText.trim());
  });

  $('#section_id').change(function() {
    var selectedText = $("#section_id option:selected").text();
    $("input[name=section_hidden]").val(selectedText.trim());
  });

$(document).ready(function() {

    <?php if($this->input->post('exam_hidden')){ ?>
        $("input[name=exam_hidden]").val('<?php echo $this->input->post('exam_hidden'); ?>');
    <?php } ?>

    <?php if($this->input->post('class_hidden')){ ?>
        $("input[name=class_hidden]").val('<?php echo $this->input->post('class_hidden'); ?>');
    <?php } ?>

    <?php if($this->input->post('section_hidden')){ ?>
        $("input[name=section_hidden]").val('<?php echo $this->input->post('section_hidden'); ?>');
    <?php } ?>

    $.extend($.fn.dataTable.defaults, {
        searching: true,
        ordering: true,
        paging: false,
        retrieve: true,
        destroy: true,
        info: false

    });
});

$(document).ready(function() {
    $('#exam').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "your_controller/ajax_exam_results",
            "type": "POST"
        },
        "columns": [
            { "data": "student_name" },
            { "data": "subject" },
            { "data": "score" },
            { "data": "status" }
        ],
        dom: 'Bfrtip',  // Important to show buttons
        buttons: [
            'copy', 'csv', 'excel', 
            {
                extend: 'pdfHtml5',
                title: 'Exam Results',
                orientation: 'landscape',  // 'portrait' or 'landscape'
                pageSize: 'A4',
                exportOptions: {
                    columns: ':visible'  // Export only visible columns
                }
            },
            'print'
        ]
    });
});


var date_format =
    '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
var class_id = '<?php echo set_value('class_id') ?>';
var section_id = '<?php echo set_value('section_id') ?>';
var session_id = '<?php echo set_value('session_id') ?>';
var exam_group_id = '<?php echo set_value('exam_group_id') ?>';
var exam_id = '<?php echo set_value('exam_id') ?>';
getSectionByClass(class_id, section_id);

// getExamgroupByClassSectionSession(class_id, section_id, session_id);
getExamByExamgroup(exam_group_id, exam_id);
$(document).on('change', '#exam_group_id', function(e) {
    $('#exam_id').html("");
    var exam_group_id = $(this).val();
    getExamByExamgroup(exam_group_id, 0);
});

$(document).on('change', '#class_id', function(e) {
    $('#section_id').html("");
    var class_id = $(this).val();
    getSectionByClass(class_id, 0);
});

function getSectionByClass(class_id, section_id) {

    if (class_id !== "") {
        $('#section_id').html("");
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';


        $.ajax({
            type: "GET",
            url: base_url + "sections/getByClass",
            data: {
                'class_id': class_id
            },
            dataType: "json",
            beforeSend: function() {
                $('#section_id').addClass('dropdownloading');
            },
            success: function(data) {
                $.each(data, function(i, obj) {
                    var sel = "";
                    if (section_id === obj.section_id) {
                        sel = "selected";
                    }
                    div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section +
                        "</option>";
                });
                $('#section_id').append(div_data);
            },
            complete: function() {
                $('#section_id').removeClass('dropdownloading');
            }
        });
    }
}


function getExamByExamgroup(exam_group_id, exam_id) {

    if (exam_group_id !== "") {
        $('#exam_id').html("");
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';


        $.ajax({
            type: "POST",
            url: base_url + "admin/examgroup/getExamByExamgroup",
            data: {
                'exam_group_id': exam_group_id
            },
            dataType: "json",
            beforeSend: function() {
                $('#exam_id').addClass('dropdownloading');
            },
            success: function(data) {
                console.log(data);
                $.each(data, function(i, obj) {
                    var sel = "";
                    if (exam_id === obj.id) {
                        sel = "selected";
                    }
                    div_data += "<option value=" + obj.id + " " + sel + ">" + obj.exam +
                        "</option>";
                });
                $('#exam_id').append(div_data);
            },
            complete: function() {
                $('#exam_id').removeClass('dropdownloading');
            }
        });
    }
}

$('.tableToCSV').on('click', function(e) {
    e.preventDefault();

    // Variable to store the final csv data
    let csv_data = [];

    // Get each row data
    let rows = document.getElementsByTagName('tr');
    for (let i = 0; i < rows.length; i++) {

        // Get each column data
        let cols = rows[i].querySelectorAll('td,th');

        // Stores each csv row data
        let csvrow = [];
        for (let j = 0; j < cols.length; j++) {

            // Get the text data of each cell of
            // a row and push it to csvrow
            csvrow.push(cols[j].innerHTML);
        }

        // Combine each column value with comma
        csv_data.push(csvrow.join(","));
    }
    // Combine each row data with new line character
    csv_data = csv_data.join('\n');

    /* We will use this function later to download
    the data in a csv file downloadCSVFile(csv_data);
    */

    downloadCSVFile(csv_data);
});
</script>