<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="pull-right box-tools impbtntitle">
                        <?php if ($this->rbac->hasPrivilege('import_student', 'can_view')) { ?>
                            <a href="<?php echo site_url('student/import') ?>">
                                <button class="btn btn-primary btn-sm"><i class="fa fa-upload"></i>
                                    <?php echo $this->lang->line('import_student'); ?></button>
                            </a>
                        <?php }
                        ?>
                    </div>
                    <form id="form1" action="<?php echo site_url('student/create') ?>" id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data" onsubmit="disableButton(this)">
                        <?php //echo validation_errors();  
                        ?>
                        <div class="">
                            <div class="bozero">
                                <h4 class="pagetitleh-whitebg"><?php echo $this->lang->line('student'); ?>
                                    <?php echo $this->lang->line('admission'); ?> </h4>
                                <div class="around10">
                                    <?php if ($this->session->flashdata('msg')) { ?>
                                        <?php echo $this->session->flashdata('msg') ?>
                                    <?php } ?>
                                    <?php if (isset($error_message)) { ?>
                                        <div class="alert alert-warning"><?php echo $error_message; ?></div>
                                    <?php } ?>
                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <input type="hidden" name="sibling_name" value="<?php echo set_value('sibling_name'); ?>" id="sibling_name_next">
                                    <input type="hidden" name="sibling_id" value="<?php echo set_value('sibling_id', 0); ?>" id="sibling_id">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputEnquiry"><?php echo $this->lang->line('enquiry_no'); ?></label>
                                                <small class="req"> *</small>
                                                <input autofocus="" id="enquiry_no" name="enquiry_no" placeholder="" type="text" class="form-control" value="<?php echo set_value('enquiry_no'); ?>" />
                                                <input autofocus="" type="hidden" id="hfEnquiryId" name="hfEnquiryId" value="<?php echo set_value('hfEnquiryId'); ?>">
                                                <span class="text-danger"><?php echo form_error('enquiry_id'); ?></span>
                                                <span class="text-danger"><?php echo form_error('enquiry_no'); ?></span>
                                            </div>
                                        </div>
                                        <?php if (!$adm_auto_insert) { ?>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('admission_no'); ?></label>
                                                    <small class="req"> *</small>

                                                    <input autofocus="" id="admission_no" name="admission_no" placeholder="" type="text" class="form-control" value="<?php echo set_value('admission_no'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('admission_no'); ?></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (isset($sch_setting->roll_no) && $sch_setting->roll_no) { ?>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('roll_no'); ?></label>
                                                    <input id="roll_no" name="roll_no" placeholder="" type="text" class="form-control" value="<?php echo set_value('roll_no'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('roll_no'); ?></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="relation_tag">Relation</label>
                                                <select id="relation_tag" name="relation_tag" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php if (isset($relation_tag) && !empty($relation_tag)) {
                                                        foreach ($relation_tag as $row) { ?>
                                                            <option value="<?= $row['id']; ?>" <?= set_value('relation_tag') == $row['id'] ? 'selected' : ''; ?>>
                                                                <?= $row['relation_name']; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('relation_tag'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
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
                                        <div class="col-md-3">

                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small><span id="count_students_in_section" title="Student count in section" class="badge badge-pill badge-info pull-right">0</span>
                                                <select id="section_id" name="section_id" class="form-control" onchange="getStudentCountInSection();">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="subject_group">Subject Group *</label>
                                                <select id="subject_group" name="subject_group" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    if (sizeof($subject_groups) > 0) :
                                                        foreach ($subject_groups as $subject_group) :
                                                    ?>
                                                            <option value="<?= $subject_group->id ?>" <?php if (set_value('subject_group') == $subject_group->id) {
                                                                                                            echo "selected";
                                                                                                        } ?>>
                                                                <?php echo $subject_group->name ?></option>
                                                    <?php
                                                        endforeach;
                                                    endif;
                                                    ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('subject_group'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">First Admission Class</label><small class="req"> *</small>
                                                <select id="first_admission_class" name="first_admission_class" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($classlist as $class) {
                                                    ?>
                                                        <option value="<?php echo $class['id'] ?>" <?php
                                                                                                    if (set_value('first_admission_class') == $class['id']) {
                                                                                                        echo "selected =selected";
                                                                                                    }
                                                                                                    ?>>
                                                            <?php echo $class['class'] ?></option>
                                                    <?php
                                                        $count++;
                                                    }
                                                    ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('first_admission_class'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="fee_group">Fee Group *</label>
                                            <select id="fee_group" name="fee_group" class="form-control" required>
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                if (sizeof($fee_groups) > 0) :
                                                    foreach ($fee_groups as $fee_group) :
                                                ?>
                                                        <option value="<?= $fee_group->id ?>" <?php if (set_value('fee_group') == $fee_group->id) {
                                                                                                    echo "selected";
                                                                                                } ?>>
                                                            <?php echo $fee_group->group_name ?></option>
                                                <?php
                                                    endforeach;
                                                endif;
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('fee_group'); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="student_salutation"><?php echo $this->lang->line('salutation'); ?></label>
                                            <select id="student_salutation" name="student_salutation" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <option value="Miss" <?php if (set_value('student_salutation') == 'Miss') {
                                                                            echo "selected";
                                                                        } ?>>Miss</option>
                                                <option value="Master" <?php if (set_value('student_salutation') == 'Master') {
                                                                            echo "selected";
                                                                        } ?>>Master</option>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('student_salutation'); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('first_name'); ?></label><small class="req"> *</small>
                                            <input id="firstname" name="firstname" placeholder="" type="text" class="form-control" value="<?php echo set_value('firstname'); ?>" />
                                            <span class="text-danger"><?php echo form_error('firstname'); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($sch_setting->lastname) { ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('last_name'); ?></label>
                                                <input id="lastname" name="lastname" placeholder="" type="text" class="form-control" value="<?php echo set_value('lastname'); ?>" />
                                                <span class="text-danger"><?php echo form_error('lastname'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputFile">
                                                <?php echo $this->lang->line('gender'); ?></label><small class="req">
                                                *</small>
                                            <select class="form-control" name="gender" id="gender">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($genderList as $key => $value) {
                                                ?>
                                                    <option value="<?php echo $key; ?>" <?php
                                                                                        if (set_value('gender') == $key) {
                                                                                            echo "selected";
                                                                                        }
                                                                                        ?>><?php echo $value; ?>
                                                    </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('gender'); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('date_of_birth'); ?></label><small class="req"> *</small>
                                            <input id="dob" name="dob" placeholder="" type="text" class="form-control date" value="<?php echo set_value('dob'); ?>" />
                                            <span class="text-danger"><?php echo form_error('dob'); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <?php if ($sch_setting->category) { ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('category'); ?></label>
                                                <select id="category_id" name="category_id" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php foreach ($categorylist as $category) { ?>
                                                        <option value="<?php echo $category['id'] ?>" <?php
                                                                                                        if (set_value('category_id') == $category['id']) {
                                                                                                            echo "selected=selected";
                                                                                                        }
                                                                                                        ?>>
                                                            <?php echo $category['category'] ?></option>
                                                    <?php $count++;
                                                    }
                                                    ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('category_id'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->religion) { ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('religion'); ?></label>
                                                <!--<input id="religion" name="religion" placeholder="" type="text" class="form-control"  value="<?php /*echo set_value('religion'); */ ?>" />-->
                                                <select name="religion" id="religion" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php if (isset($religion) and !empty($religion)) {
                                                        foreach ($religion as $row) { ?>
                                                            <option value="<?= $row['name']; ?>" <?= set_value('religion') == $row['name'] ? 'selected' : ''; ?>>
                                                                <?= $row['name']; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>

                                                <span class="text-danger"><?php echo form_error('religion'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->cast) { ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('cast'); ?></label>
                                                <input id="cast" name="cast" placeholder="" type="text" class="form-control" value="<?php echo set_value('cast'); ?>" />
                                                <span class="text-danger"><?php echo form_error('cast'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->mobile_no) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('landline'); ?></label>
                                                <input id="mobileno" name="mobileno" placeholder="" type="text" class="form-control" value="<?php echo set_value('mobileno'); ?>" />
                                                <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->student_email) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('email'); ?></label>
                                                <input id="email" name="email" placeholder="" type="text" class="form-control" value="<?php echo set_value('email'); ?>" />
                                                <span class="text-danger"><?php echo form_error('email'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="row">
                                    <?php if ($sch_setting->admission_date) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('admission_date'); ?></label>
                                                <input id="admission_date" name="admission_date" placeholder="" type="text" class="form-control date" value="<?php echo set_value('admission_date', date($this->customlib->getSchoolDateFormat())); ?>" readonly="readonly" />
                                                <span class="text-danger"><?php echo form_error('admission_date'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->student_photo) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputFile"><?php echo $this->lang->line('student') . " " . $this->lang->line('photo'); ?></label><small class="req"> *</small>
                                                <div><input class="filestyle form-control" type='file' name='file' id="file" size='20' value="" />
                                                </div>
                                                <span class="text-danger"><?php echo form_error('file'); ?></span>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    if ($sch_setting->is_blood_group) {
                                    ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('blood_group'); ?></label>
                                                <?php
                                                ?>
                                                <select class="form-control" rows="3" placeholder="" name="blood_group">
                                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                                    <?php foreach ($bloodgroup as $bgkey => $bgvalue) {
                                                    ?>
                                                        <option value="<?php echo $bgvalue ?>"><?php echo $bgvalue ?>
                                                        </option>

                                                    <?php } ?>
                                                </select>

                                                <span class="text-danger"><?php echo form_error('blood_group'); ?></span>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    if ($sch_setting->is_student_house) {
                                    ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('house') ?></label><span id="count_students_in_house" title="Student count in house" class="badge badge-pill badge-info pull-right">0</span>
                                                <select class="form-control" rows="3" placeholder="" id="house" name="house" onchange="getStudentCountInHouse();">
                                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                                    <?php foreach ($houses as $hkey => $hvalue) {
                                                    ?>
                                                        <option value="<?php echo $hvalue["id"] ?>" <?= set_value('house') == $hvalue["id"] ? 'selected' : ''; ?>>
                                                            <?php echo $hvalue["house_name"] ?></option>

                                                    <?php } ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('house'); ?></span>
                                            </div>
                                        </div>

                                    <?php
                                    }
                                    ?>


                                    <?php if ($sch_setting->student_height) { ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('height'); ?></label>
                                                <?php ?>
                                                <input type="text" name="height" class="form-control" value="<?php echo set_value('height'); ?>">
                                                <span class="text-danger"><?php echo form_error('height'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->student_weight) { ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('weight'); ?></label>
                                                <?php ?>
                                                <input type="text" name="weight" class="form-control" value="<?php echo set_value('weight'); ?>">
                                                <span class="text-danger"><?php echo form_error('weight'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->measurement_date) { ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('measurement_date'); ?></label>
                                                <?php ?>
                                                <input type="text" id="measure_date" value="<?php echo set_value('measure_date', date($this->customlib->getSchoolDateFormat())); ?>" name="measure_date" class="form-control date">
                                                <span class="text-danger"><?php echo form_error('measure_date'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-3" style="display:none;">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_discount'); ?></label>
                                            <input id="fees_discount" name="fees_discount" placeholder="" type="text" class="form-control" value="<?php echo set_value('fees_discount', 0); ?>" />
                                            <span class="text-danger"><?php echo form_error('fees_discount'); ?></span>
                                        </div>
                                    </div>

                                    <div class="col-md-3 pt25">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <button type="button" class="btn btn-sm mysiblings anchorbtn "><i class="fa fa-plus"></i>
                                                    <?php echo $this->lang->line('add'); ?>
                                                    <?php echo $this->lang->line('sibling'); ?></button>
                                            </div>
                                            <div class="col-md-6">
                                                <div id='sibling_id' class="pt6"> <span id="sibling_name" class="label label-success "><?php echo set_value('sibling_name'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <?php
                                    echo display_custom_fields('students');
                                    ?>
                                </div>

                            </div>
                        </div>
                        <div class="bozero">
                            <h4 class="pagetitleh2"><?php echo $this->lang->line('parent_guardian_detail'); ?></h4>
                            <div class="around10">
                                <div class="row">
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="father_salutation"><?php echo $this->lang->line('salutation'); ?></label><small class="req"> *</small>
                                            <select id="father_salutation" name="father_salutation" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <option value="Dr" <?php if (set_value('father_salutation') == 'Dr') {
                                                                        echo "selected";
                                                                    } ?>>Dr</option>
                                                <option value="Mr" <?php if (set_value('father_salutation') == 'Mr') {
                                                                        echo "selected";
                                                                    } ?>>Mr</option>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('father_salutation'); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($sch_setting->father_name) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('father_name'); ?></label><small class="req"> *</small>
                                                <input id="father_name" name="father_name" placeholder="" type="text" class="form-control" value="<?php echo set_value('father_name'); ?>" />
                                                <span class="text-danger"><?php echo form_error('father_name'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->father_phone) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('father_phone'); ?></label><small class="req"> *</small>
                                                <input id="father_phone" name="father_phone" placeholder="" type="text" class="form-control" value="<?php echo set_value('father_phone'); ?>" />
                                                <span class="text-danger"><?php echo form_error('father_phone'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->father_occupation) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('father_occupation'); ?></label><small class="req"> *</small>
                                                <input id="father_occupation" name="father_occupation" placeholder="" type="text" class="form-control" value="<?php echo set_value('father_occupation'); ?>" />
                                                <span class="text-danger"><?php echo form_error('father_occupation'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->father_pic) { ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputFile"><?php echo $this->lang->line('father'); ?>
                                                    <?php echo $this->lang->line('photo'); ?></label><small class="req">
                                                    *</small>
                                                <div><input class="filestyle form-control" type='file' name='father_pic' id="file" size='20' />
                                                </div>
                                                <span class="text-danger"><?php echo form_error('father_pic'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="row">
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="mother_salutation"><?php echo $this->lang->line('salutation'); ?></label><small class="req"> *</small>
                                            <select id="mother_salutation" name="mother_salutation" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <option value="Dr" <?php if (set_value('mother_salutation') == 'Dr') {
                                                                        echo "selected";
                                                                    } ?>>Dr</option>
                                                <option value="Mrs" <?php if (set_value('mother_salutation') == 'Mrs') {
                                                                        echo "selected";
                                                                    } ?>>Mrs</option>
                                                <option value="Miss" <?php if (set_value('mother_salutation') == 'Miss') {
                                                                            echo "selected";
                                                                        } ?>>Miss</option>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('mother_salutation'); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($sch_setting->mother_name) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('mother_name'); ?></label><small class="req"> *</small>
                                                <input id="mother_name" name="mother_name" placeholder="" type="text" class="form-control" value="<?php echo set_value('mother_name'); ?>" />
                                                <span class="text-danger"><?php echo form_error('mother_name'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->mother_phone) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('mother_phone'); ?></label><small class="req"> *</small>
                                                <input id="mother_phone" name="mother_phone" placeholder="" type="text" class="form-control" value="<?php echo set_value('mother_phone'); ?>" />
                                                <span class="text-danger"><?php echo form_error('mother_phone'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->mother_occupation) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('mother_occupation'); ?></label><small class="req"> *</small>
                                                <input id="mother_occupation" name="mother_occupation" placeholder="" type="text" class="form-control" value="<?php echo set_value('mother_occupation'); ?>" />
                                                <span class="text-danger"><?php echo form_error('mother_occupation'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->mother_pic) { ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputFile"><?php echo $this->lang->line('mother'); ?>
                                                    <?php echo $this->lang->line('photo'); ?></label><small class="req">
                                                    *</small>
                                                <div><input class="filestyle form-control" type='file' name='mother_pic' id="file" size='20' />
                                                </div>
                                                <span class="text-danger"><?php echo form_error('mother_pic'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label><?php echo $this->lang->line('if_guardian_is'); ?><small class="req">
                                                *</small>&nbsp;&nbsp;&nbsp;</label>
                                        <label class="radio-inline">
                                            <input type="radio" name="guardian_is" <?php
                                                                                    echo set_value('guardian_is') == "father" ? "checked" : "";
                                                                                    ?> value="father">
                                            <?php echo $this->lang->line('father'); ?>
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="guardian_is" <?php
                                                                                    echo set_value('guardian_is') == "mother" ? "checked" : "";
                                                                                    ?> value="mother">
                                            <?php echo $this->lang->line('mother'); ?>
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="guardian_is" <?php
                                                                                    echo set_value('guardian_is') == "other" ? "checked" : "";
                                                                                    ?> value="other">
                                            <?php echo $this->lang->line('other'); ?>
                                        </label>
                                        <span class="text-danger"><?php echo form_error('guardian_is'); ?></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_name'); ?></label><small class="req"> *</small>
                                                    <input id="guardian_name" name="guardian_name" placeholder="" type="text" class="form-control" value="<?php echo set_value('guardian_name'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_name'); ?></span>
                                                </div>
                                            </div>
                                            <?php if ($sch_setting->guardian_relation) { ?>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_relation'); ?></label>
                                                        <input id="guardian_relation" name="guardian_relation" placeholder="" type="text" class="form-control" value="<?php echo set_value('guardian_relation'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('guardian_relation'); ?></span>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_phone'); ?></label><small class="req"> *</small>
                                                    <input id="guardian_phone" name="guardian_phone" placeholder="" type="text" class="form-control" value="<?php echo set_value('guardian_phone'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_phone'); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_occupation'); ?></label>
                                                    <input id="guardian_occupation" name="guardian_occupation" placeholder="" type="text" class="form-control" value="<?php echo set_value('guardian_occupation'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_occupation'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if ($sch_setting->guardian_email) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_email'); ?></label>
                                                <input id="guardian_email" name="guardian_email" placeholder="" type="text" class="form-control" value="<?php echo set_value('guardian_email'); ?>" />
                                                <span class="text-danger"><?php echo form_error('guardian_email'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->guardian_pic) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputFile"><?php echo $this->lang->line('guardian'); ?>
                                                    <?php echo $this->lang->line('photo'); ?></label>
                                                <div><input class="filestyle form-control" type='file' name='guardian_pic' id="guardian_pic" size='20' />
                                                </div>
                                                <span class="text-danger"><?php echo form_error('guardian_pic'); ?></span>
                                            </div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->guardian_address) { ?>
                                        <div class="col-md-6">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_address'); ?></label>
                                            <textarea id="guardian_address" name="guardian_address" placeholder="" class="form-control" rows="2"><?php echo set_value('guardian_address'); ?></textarea>
                                            <span class="text-danger"><?php echo form_error('guardian_address'); ?></span>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <p style="color:red;font-size:17px;margin-left: 474px;"><strong>Note:</strong> Please provide valid photos of the student, father, and mother.</p>


                        <div class="box-group collapsed-box">
                            <div class="panel box collapsed-box border0 mb0">
                                <div class="addmoredetail-title">

                                    <a data-widget="collapse" data-original-title="Collapse" class="collapsed btn boxplus">
                                        <i class="fa fa-fw fa-plus"></i><?php echo $this->lang->line('add_more_details'); ?>
                                    </a>

                                </div>
                                <div class="box-body">
                                    <div class="mb25 bozero">
                                        <h4 class="pagetitleh2"><?php echo $this->lang->line('student'); ?>
                                            <?php echo $this->lang->line('address'); ?>
                                            <?php echo $this->lang->line('details'); ?></h4>
                                        <div class="row around10">
                                            <div class="col-md-6">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="autofill_current_address" onclick="return auto_fill_guardian_address();">
                                                        <?php echo $this->lang->line('if_guardian_address_is_current_address'); ?>
                                                    </label>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('address_line_1'); ?></label>
                                                            <input type="text" id="current_address_line_1" name="current_address_line_1" placeholder="" class="form-control" value="<?php echo set_value('current_address_line_1'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('current_address_line_1'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('address_line_2'); ?></label>
                                                            <input type="text" id="current_address_line_2" name="current_address_line_2" placeholder="" class="form-control" value="<?php echo set_value('current_address_line_2'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('current_address_line_2'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="permanent_address_state"><?php echo $this->lang->line('address_state'); ?></label>
                                                            <select name="current_address_state" id="current_address_state" class="form-control" onchange="getCities(this.value, 'current');">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('select'); ?>
                                                                </option>
                                                                <?php if (isset($states) and !empty($states)) {
                                                                    foreach ($states as $row) { ?>
                                                                        <option value="<?= $row['id'] ?>" <?= set_value('current_address_state') == $row['id'] ? 'selected' : '' ?>>
                                                                            <?= $row['state_name'] ?></option>
                                                                <?php }
                                                                } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="current_address_city"><?php echo $this->lang->line('address_city'); ?></label>
                                                            <select name="current_address_city" id="current_address_city" class="form-control" onchange="getWards(this.value, 'current');">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('select'); ?>
                                                                </option>
                                                            </select>
                                                            <span class="text-danger"><?php echo form_error('current_address_city'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('address_ward'); ?></label>
                                                            <select name="current_address_ward" id="current_address_ward" class="form-control">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('select'); ?>
                                                                </option>
                                                            </select>
                                                            <span class="text-danger"><?php echo form_error('current_address_ward'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('address_pincode'); ?></label>
                                                            <input type="text" id="current_address_pincode" name="current_address_pincode" placeholder="" class="form-control" value="<?php echo set_value('current_address_pincode'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('current_address_pincode'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="autofill_address" onclick="return auto_fill_address();">
                                                        <?php echo $this->lang->line('if_permanent_address_is_current_address'); ?>
                                                    </label>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('address_line_1'); ?></label>
                                                            <input type="text" id="permanent_address_line_1" name="permanent_address_line_1" placeholder="" class="form-control" value="<?php echo set_value('permanent_address_line_1'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('present_address_line_1'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('address_line_2'); ?></label>
                                                            <input type="text" id="permanent_address_line_2" name="permanent_address_line_2" placeholder="" class="form-control" value="<?php echo set_value('permanent_address_line_2'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('present_address_line_2'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="permanent_address_state"><?php echo $this->lang->line('address_state'); ?></label>
                                                            <select name="permanent_address_state" id="permanent_address_state" class="form-control" onchange="getCities(this.value, 'permanent');">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('select'); ?>
                                                                </option>
                                                                <?php if (isset($states) and !empty($states)) {
                                                                    foreach ($states as $row) { ?>
                                                                        <option value="<?= $row['id'] ?>" <?= set_value('permanent_address_state') == $row['id'] ? 'selected' : '' ?>>
                                                                            <?= $row['state_name'] ?></option>
                                                                <?php }
                                                                } ?>
                                                            </select>
                                                            <span class="text-danger"><?php echo form_error('present_address_state'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="permanent_address_city"><?php echo $this->lang->line('address_city'); ?></label>
                                                            <select name="permanent_address_city" id="permanent_address_city" class="form-control" onchange="getWards(this.value, 'permanent');">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('select'); ?>
                                                                </option>
                                                            </select>
                                                            <span class="text-danger"><?php echo form_error('permanent_address_city'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="permanent_address_ward"><?php echo $this->lang->line('address_ward'); ?></label>
                                                            <select name="permanent_address_ward" id="permanent_address_ward" class="form-control">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('select'); ?>
                                                                </option>
                                                            </select>
                                                            <span class="text-danger"><?php echo form_error('permanent_address_ward'); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="permanent_address_pincode"><?php echo $this->lang->line('address_pincode'); ?></label>
                                                            <input type="text" id="permanent_address_pincode" name="permanent_address_pincode" placeholder="" class="form-control" value="<?php echo set_value('permanent_address_pincode'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('permanent_address_pincode'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if ($sch_setting->route_list) { ?>
                                        <?php
                                        if ($this->module_lib->hasActive('transport')) {
                                        ?>
                                            <div class="tshadow mb25 bozero">
                                                <h4 class="pagetitleh2">
                                                    <?php echo $this->lang->line('transport') . " " . $this->lang->line('details'); ?>
                                                </h4>

                                                <div class="row around10">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('route_list'); ?></label>
                                                            <select class="form-control" id="vehroute_id" name="vehroute_id">

                                                                <option value=""><?php echo $this->lang->line('select'); ?>
                                                                </option>
                                                                <?php
                                                                foreach ($vehroutelist as $vehroute) {
                                                                ?>
                                                                    <optgroup label=" <?php echo $vehroute->route_title; ?>">
                                                                        <?php
                                                                        $vehicles = $vehroute->vehicles;
                                                                        if (!empty($vehicles)) {
                                                                            foreach ($vehicles as $key => $value) {
                                                                        ?>

                                                                                <option value="<?php echo $value->vec_route_id ?>" <?php echo set_select('vehroute_id', $value->vec_route_id); ?> data-fee="<?php echo $vehroute->fare; ?>">
                                                                                    <?php echo $value->vehicle_no ?>
                                                                                </option>
                                                                        <?php
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </optgroup>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                            <span class="text-danger"><?php echo form_error('transport_fees'); ?></span>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php
                                        if ($this->module_lib->hasActive('hostel')) {
                                        ?>
                                            <?php if ($sch_setting->hostel_id) { ?>
                                                <div class="tshadow mb25 bozero">
                                                    <h4 class="pagetitleh2">
                                                        <?php echo $this->lang->line('hostel'); ?></label>
                                                        <?php echo $this->lang->line('details'); ?></label>
                                                    </h4>

                                                    <div class="row around10">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('hostel'); ?></label>

                                                                <select class="form-control" id="hostel_id" name="hostel_id">

                                                                    <option value=""><?php echo $this->lang->line('select'); ?>
                                                                    </option>
                                                                    <?php
                                                                    foreach ($hostelList as $hostel_key => $hostel_value) {
                                                                    ?>

                                                                        <option value="<?php echo $hostel_value['id'] ?>" <?php echo set_select('hostel_id', $hostel_value['id']); ?>>
                                                                            <?php echo $hostel_value['hostel_name']; ?>
                                                                        </option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <span class="text-danger"><?php echo form_error('hostel_id'); ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('room_no'); ?></label>
                                                                <select id="hostel_room_id" name="hostel_room_id" class="form-control">
                                                                    <option value=""><?php echo $this->lang->line('select'); ?>
                                                                    </option>
                                                                </select>
                                                                <span class="text-danger"><?php echo form_error('hostel_room_id'); ?></span>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>
                                            <?php } ?> <?php }
                                                }
                                                        ?>
                                    <div class="tshadow mb25 bozero">
                                        <h4 class="pagetitleh2">
                                            <?php echo $this->lang->line('miscellaneous_details'); ?>
                                        </h4>
                                        <?php if ($sch_setting->bank_account_no) { ?>
                                            <div class="row around10">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Account Holder's Name</label>
                                                        <input id="account_holder_name" name="account_holder_name" placeholder="" type="text" class="form-control" value="<?php echo set_value('account_holder_name'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('account_holder_name'); ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('bank_account_no'); ?></label>
                                                        <input id="bank_account_no" name="bank_account_no" placeholder="" type="text" class="form-control" value="<?php echo set_value('bank_account_no'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('bank_account_no'); ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="ifsc_code"><?php echo $this->lang->line('ifsc_code'); ?></label>
                                                        <input type="text" name="ifsc_code" id="ifsc_code" class="form-control text-uppercase" onblur="getBankDetails(this.value);" value="<?php echo set_value('ifsc_code'); ?>">
                                                        <span class="text-danger"><?php echo form_error('ifsc_code'); ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="bank_name"><?php echo $this->lang->line('bank_name'); ?></label>
                                                        <input name="bank_name" id="bank_name" class="form-control" readonly value="<?php echo set_value('bank_name'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('bank_name'); ?></span>
                                                    </div>
                                                </div>

                                            </div>
                                        <?php } ?>
                                        <div class="row around10">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="father_annual_income">Father's Annual Income</label>
                                                    <input id="father_annual_income" name="father_annual_income" placeholder="" type="number" class="form-control" value="<?php echo set_value('father_annual_income'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('father_annual_income'); ?></span>
                                                </div>
                                            </div>
                                            <?php if ($sch_setting->national_identification_no) { ?>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">
                                                            <?php echo $this->lang->line('national_identification_no'); ?>
                                                        </label>
                                                        <input id="adhar_no" name="adhar_no" placeholder="" type="text" class="form-control" value="<?php echo set_value('adhar_no'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('adhar_no'); ?></span>
                                                    </div>
                                                </div>
                                            <?php }
                                            if ($sch_setting->local_identification_no) { ?>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">
                                                            <?php echo $this->lang->line('local_identification_no'); ?>
                                                        </label>
                                                        <input id="samagra_id" name="samagra_id" placeholder="" type="text" class="form-control" value="<?php echo set_value('samagra_id'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('samagra_id'); ?></span>
                                                    </div>
                                                </div>
                                            <?php }
                                            if ($sch_setting->rte) { ?>
                                                <div class="col-md-3">
                                                    <label><?php echo $this->lang->line('rte'); ?></label>
                                                    <div class="radio" style="margin-top: 2px;">
                                                        <label><input class="radio-inline" type="radio" name="rte" value="Yes" <?php
                                                                                                                                echo set_value('rte') == "yes" ? "checked" : "";
                                                                                                                                ?>><?php echo $this->lang->line('yes'); ?></label>
                                                        <label><input class="radio-inline" checked="checked" type="radio" name="rte" value="No" <?php
                                                                                                                                                echo set_value('rte') == "no" ? "checked" : "";
                                                                                                                                                ?>><?php echo $this->lang->line('no'); ?></label>
                                                    </div>
                                                    <span class="text-danger"><?php echo form_error('rte'); ?></span>
                                                </div>
                                            <?php }
                                            if ($sch_setting->previous_school_details) { ?>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('previous_school_details'); ?></label>
                                                        <textarea class="form-control" rows="3" placeholder="" name="previous_school"></textarea>
                                                        <span class="text-danger"><?php echo form_error('previous_school'); ?></span>
                                                    </div>
                                                </div>
                                            <?php }
                                            if ($sch_setting->student_note) { ?>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('note'); ?></label>
                                                        <textarea class="form-control" rows="3" placeholder="" name="note"></textarea>
                                                        <span class="text-danger"><?php echo form_error('note'); ?></span>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div id='upload_documents_hide_show'>
                                        <?php if ($sch_setting->upload_documents) { ?>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="tshadow bozero">
                                                        <h4 class="pagetitleh2">
                                                            <?php echo $this->lang->line('upload_documents'); ?></h4>
                                                        <div class="row around10">
                                                            <div class="col-md-6">
                                                                <table class="table">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th style="width: 10px">#</th>
                                                                            <th><?php echo $this->lang->line('title'); ?>
                                                                            </th>
                                                                            <th><?php echo $this->lang->line('documents'); ?>
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>1.</td>
                                                                            <td><input type="text" name='first_title' class="form-control" placeholder="">
                                                                            </td>
                                                                            <td>
                                                                                <input class="filestyle form-control" type='file' name='first_doc' id="doc1">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>2.</td>
                                                                            <td><input type="text" name='second_title' class="form-control" placeholder="">
                                                                            </td>
                                                                            <td>
                                                                                <input class="filestyle form-control" type='file' name='second_doc' id="doc1">
                                                                            </td>
                                                                        </tr>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <table class="table">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th style="width: 10px">#</th>
                                                                            <th><?php echo $this->lang->line('title'); ?>
                                                                            </th>
                                                                            <th><?php echo $this->lang->line('documents'); ?>
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>3.</td>
                                                                            <td><input type="text" name='fourth_title' class="form-control" placeholder="">
                                                                            </td>
                                                                            <td>
                                                                                <input class="filestyle form-control" type='file' name='fourth_doc' id="doc1">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>4.</td>
                                                                            <td><input type="text" name='fifth_title' class="form-control" placeholder="">
                                                                            </td>
                                                                            <td>
                                                                                <input class="filestyle form-control" type='file' name='fifth_doc' id="doc1">
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save_admission'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</div>
</section>
</div>



<div class="modal fade" id="mySiblingModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title modal_title"></h4>
            </div>
            <div class="modal-body">
                <div class="form-horizontal">
                    <div class="box-body">
                        <div class="sibling_msg">

                        </div>
                        <input type="hidden" class="form-control" id="transport_student_session_id" value="0" readonly="readonly" />
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-2 control-label"><?php echo $this->lang->line('class'); ?></label>
                            <div class="col-sm-10">
                                <select id="sibiling_class_id" name="sibiling_class_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php
                                    foreach ($classlist as $class) {
                                    ?>
                                        <option value="<?php echo $class['id'] ?>" <?php
                                                                                    if (set_value('sibiling_class_id') == $class['id']) {
                                                                                        echo "selected=selected";
                                                                                    }
                                                                                    ?>><?php echo $class['class'] ?>
                                        </option>
                                    <?php
                                        $count++;
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-2 control-label"><?php echo $this->lang->line('section'); ?></label>
                            <div class="col-sm-10">
                                <select id="sibiling_section_id" name="sibiling_section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger" id="transport_amount_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-2 control-label"><?php echo $this->lang->line('student'); ?>
                            </label>

                            <div class="col-sm-10">
                                <select id="sibiling_student_id" name="sibiling_student_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger" id="transport_amount_fine_error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-primary add_sibling" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><i class="fa fa-user"></i> <?php echo $this->lang->line('add'); ?></button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        var date_format =
            '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id', 0) ?>';
        var hostel_id = $('#hostel_id').val();
        var hostel_room_id = '<?php echo set_value('hostel_room_id', 0) ?>';
        var ifscCode = $('#ifsc_code').val();
        var currentAddressStateId = "<?php echo set_value('current_address_state', '') ?>";
        var permanentAddressStateId = "<?php echo set_value('permanent_address_state', '') ?>";
        var currentAddressCityId = "<?php echo set_value('current_address_city', '') ?>";
        var permanentAddressCityId = "<?php echo set_value('permanent_address_city', '') ?>";
        getHostel(hostel_id, hostel_room_id);
        getSectionByClass(class_id, section_id);
        getBankDetails(ifscCode);
        getCities(currentAddressStateId, 'current');
        getCities(permanentAddressStateId, 'permanent');
        getWards(currentAddressCityId, 'current');
        getWards(permanentAddressCityId, 'permanent');
        $(document).on('change', '#class_id', function(e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            getSectionByClass(class_id, 0);
            getStudentCountInSection();
            getStudentCountInHouse();
        });

        $('.datetime').datetimepicker({

        });
        $(".color").colorpicker();

        $("#btnreset").click(function() {
            $("#form1")[0].reset();
        });


        $(document).on('change', '#hostel_id', function(e) {
            var hostel_id = $(this).val();
            getHostel(hostel_id, 0);

        });

        function getHostel(hostel_id, hostel_room_id) {
            if (hostel_room_id == "") {
                hostel_room_id = 0;
            }

            if (hostel_id != "") {

                $('#hostel_room_id').html("");


                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                $.ajax({
                    type: "GET",
                    url: baseurl + "admin/hostelroom/getRoom",
                    data: {
                        'hostel_id': hostel_id
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $('#hostel_room_id').addClass('dropdownloading');
                    },
                    success: function(data) {
                        $.each(data, function(i, obj) {
                            var sel = "";
                            if (hostel_room_id == obj.id) {
                                sel = "selected";
                            }

                            div_data += "<option value=" + obj.id + " " + sel + ">" + obj
                                .room_no + " (" + obj.room_type + ")" + "</option>";

                        });
                        $('#hostel_room_id').append(div_data);
                    },
                    complete: function() {
                        $('#hostel_room_id').removeClass('dropdownloading');
                    }
                });
            }
        }

    });

    function getSectionByClass(class_id, section_id) {
        $('#section_id option:not(:first)').remove();
        if (class_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            var url = "<?php
                        $userdata = $this->customlib->getUserData();
                        if (($userdata["role_id"] == 2)) {
                            echo "getClassTeacherSection";
                        } else {
                            echo "getByClass";
                        }
                        ?>";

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
                        if (section_id == obj.section_id) {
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

    function auto_fill_guardian_address() {
        if ($("#autofill_current_address").is(':checked')) {
            $('#current_address').val($('#guardian_address').val());
        }
    }

    function auto_fill_address() {
        if ($("#autofill_address").is(':checked')) {
            $('#permanent_address_line_1').val($('#current_address_line_1').val());
            $('#permanent_address_line_2').val($('#current_address_line_2').val());
            getCities($('#current_address_state').val(), 'permanent', function() {
                $('#permanent_address_city').val($('#current_address_city').val());
            });
            getWards($('#current_address_city').val(), 'permanent', function() {
                $('#permanent_address_ward').val($('#current_address_ward').val());
            });
            $('#permanent_address_state').val($('#current_address_state').val());
            $('#permanent_address_pincode').val($('#current_address_pincode').val());
        } else {
            $('#permanent_address_line_1').val("");
            $('#permanent_address_line_2').val("");
            $('#permanent_address_city option:not(:first)').remove();
            $('#permanent_address_ward option:not(:first)').remove();
            $('#permanent_address_state').val("");
            $('#permanent_address_pincode').val("");
        }
    }
    $('input:radio[name="guardian_is"]').change(
        function() {
            if ($(this).is(':checked')) {
                var value = $(this).val();
                if (value == "father") {
                    $('#guardian_name').val($('#father_name').val());
                    $('#guardian_phone').val($('#father_phone').val());
                    $('#guardian_occupation').val($('#father_occupation').val());
                    $('#guardian_relation').val("Father")
                } else if (value == "mother") {
                    $('#guardian_name').val($('#mother_name').val());
                    $('#guardian_phone').val($('#mother_phone').val());
                    $('#guardian_occupation').val($('#mother_occupation').val());
                    $('#guardian_relation').val("Mother")
                } else {
                    $('#guardian_name').val("");
                    $('#guardian_phone').val("");
                    $('#guardian_occupation').val("");
                    $('#guardian_relation').val("")
                }
            }
        });
</script>

<script type="text/javascript">
    $(".mysiblings").click(function() {
        $('.sibling_msg').html("");
        $('.modal_title').html('<b>' + "<?php echo $this->lang->line('sibling'); ?>" + '</b>');
        $('#mySiblingModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    });
</script>

<script type="text/javascript">
    $(document).on('change', '#sibiling_class_id', function(e) {
        $('#sibiling_section_id').html("");
        var class_id = $(this).val();
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $.ajax({
            type: "GET",
            url: base_url + "sections/getByClass",
            data: {
                'class_id': class_id
            },
            dataType: "json",
            success: function(data) {
                $.each(data, function(i, obj) {
                    div_data += "<option value=" + obj.section_id + ">" + obj.section +
                        "</option>";
                });
                $('#sibiling_section_id').append(div_data);
            }
        });
    });

    $(document).on('change', '#sibiling_section_id', function(e) {
        getStudentsByClassAndSection();
    });

    function getStudentsByClassAndSection() {

        $('#sibiling_student_id').html("");
        var class_id = $('#sibiling_class_id').val();
        var section_id = $('#sibiling_section_id').val();
        var student_id = '<?php echo set_value('student_id') ?>';
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $.ajax({
            type: "GET",
            url: base_url + "student/getByClassAndSection",
            data: {
                'class_id': class_id,
                'section_id': section_id
            },
            dataType: "json",
            success: function(data) {
                $.each(data, function(i, obj) {
                    var sel = "";
                    if (section_id == obj.section_id) {
                        sel = "selected=selected";
                    }


                    if (obj.roll_no == null) {

                        div_data += "<option value=" + obj.id + ">" + obj.firstname + " " + obj
                            .lastname + "</option>";


                    } else {
                        div_data += "<option value=" + obj.id + ">" + obj.firstname + " " + obj
                            .lastname + " (" + obj.roll_no + ") " + "</option>";
                    }

                });
                $('#sibiling_student_id').append(div_data);
            }
        });
    }

    $(document).on('click', '.add_sibling', function() {
        var student_id = $('#sibiling_student_id').val();
        var base_url = '<?php echo base_url() ?>';
        if (student_id.length > 0) {
            $.ajax({
                type: "GET",
                url: base_url + "student/getStudentRecordByID",
                data: {
                    'student_id': student_id
                },
                dataType: "json",
                success: function(data) {
                    $('#sibling_name').text("Sibling: " + data.firstname + " " + data.lastname);
                    $('#sibling_name_next').val(data.firstname + " " + data.lastname);
                    $('#sibling_id').val(student_id);
                    $('#father_name').val(data.father_name);
                    $('#father_phone').val(data.father_phone);
                    $('#father_occupation').val(data.father_occupation);
                    $('#mother_name').val(data.mother_name);
                    $('#mother_phone').val(data.mother_phone);
                    $('#mother_occupation').val(data.mother_occupation);
                    $('#guardian_name').val(data.guardian_name);
                    $('#guardian_relation').val(data.guardian_relation);
                    $('#guardian_address').val(data.guardian_address);
                    $('#guardian_phone').val(data.guardian_phone);
                    $('#state').val(data.state);
                    $('#city').val(data.city);
                    $('#pincode').val(data.pincode);
                    $('#current_address').val(data.current_address);
                    $('#permanent_address').val(data.permanent_address);
                    $('#guardian_occupation').val(data.guardian_occupation);
                    $("input[name=guardian_is][value='" + data.guardian_is + "']").prop("checked",
                        true);
                    $('#mySiblingModal').modal('hide');
                }
            });
        } else {
            $('.sibling_msg').html("<div class='alert alert-danger'>No Student Selected</div>");
        }

    });

    function formatDate(date) {
        var d = new Date(date),
            month = '' + (d.getMonth() + 1),
            day = '' + d.getDate(),
            year = d.getFullYear();
        if (month.length < 2)
            month = '0' + month;
        if (day.length < 2)
            day = '0' + day;
        return [day, month, year].join('/');
    }

    function getEnquiryDetails(enquiry_id) {
        var base_url = '<?php echo base_url() ?>';
        if (enquiry_id.length > 0) {
            $.ajax({
                type: "GET",
                url: base_url + "student/getStudentRecordByEnquiryNo",
                data: {
                    'enquiry_id': enquiry_id
                },
                dataType: "json",
                success: function(data) {
                    if (data != null) {
                        var student_salutation;
                        if (data[0].gender == 'Male') {
                            student_salutation = "Master";
                        } else {
                            student_salutation = "Miss";
                        }
                        $("#hfEnquiryId").val(data[0].id);
                        $("#student_salutation").val(student_salutation)
                        $("#firstname").val(data[0].first_name);
                        $("#lastname").val(data[0].last_name);
                        $("#class_id").val(data[0].class);
                        getSectionByClass(data[0].class, "<?= set_value('section_id'); ?>");
                        $("#gender").val(data[0].gender);
                        $("#dob").val(formatDate(data[0].date_of_birth));
                        $("#category_id").val(data[0].category_id);
                        $("#father_salutation").val(data[0].father_salutation);
                        $("#father_name").val(data[0].father_name);
                        $("#father_phone").val(data[0].father_mobile_no);
                        $("#mother_salutation").val(data[0].mother_salutation);
                        $("#mother_name").val(data[0].mother_name);
                        $("#mother_phone").val(data[0].mother_mobile_no);
                        $("#current_address_line_1").val(data[0].address_line1);
                        $("#current_address_line_2").val(data[0].address_line2);
                        $("#current_address_city").val(data[0].city);
                        $("#current_address_ward").val(data[0].ward);
                        $("#current_address_state").val(data[0].state);
                        $("#current_address_pincode").val(data[0].pincode);
                    } else {
                        $("#hfEnquiryId").val("");
                        $("#firstname").val("");
                        $("#lastname").val("");
                        $("#class_id").val("");
                        $("#gender").val("");
                        $("#dob").val("");
                        $("#category_id").val("");
                        $("#father_salutation").val("");
                        $("#father_name").val("");
                        $("#father_phone").val("");
                        $("#mother_salutation").val("");
                        $("#mother_name").val("");
                        $("#mother_phone").val("");
                        $("#current_address_line_1").val("");
                        $("#current_address_line_2").val("");
                        $("#current_address_city").val("");
                        $("#current_address_ward").val("");
                        $("#current_address_state").val("");
                        $("#current_address_pincode").val("");
                    }
                }
            });
        }
    }

    $(function() {
        $("#enquiry_no").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: '<?= base_url(); ?>student/searchEnquiry',
                    type: 'post',
                    dataType: "json",
                    data: {
                        search: request.term
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            select: function(event, ui) {
                // Set selection
                $('#enquiry_no').val(ui.item.label); // display the selected text
                $('#hfEnquiryId').val(ui.item.value);
                getEnquiryDetails(ui.item.value);
                return false;
            }
        });
    });

    function getStudentCountInSection() {
        var sectionId = $('#section_id').val();
        var classId = $('#class_id').val();
        var base_url = '<?php echo base_url() ?>';
        if ($.trim(classId) != "" && $.trim(sectionId) != "") {
            $.ajax({
                type: "POST",
                url: base_url + "student/getStudentCountInSection",
                data: {
                    'classId': classId,
                    'sectionId': sectionId
                },
                dataType: "json",
                success: function(data) {
                    if (data != null) {
                        $('#count_students_in_section').text(data.count);
                    } else {
                        $('#count_students_in_section').text(0);
                    }
                    getStudentCountInHouse();
                }
            });
        } else {
            $('#count_students_in_section').text(0);
        }
    }

    function getStudentCountInHouse() {
        var houseId = $.trim($('#house').val());
        var classId = $.trim($('#class_id').val());
        var sectionId = $.trim($('#section_id').val());
        var base_url = '<?php echo base_url() ?>';
        console.log(houseId, classId, sectionId)
        if ($.trim(houseId) != "" && classId != "" && sectionId != "") {
            $.ajax({
                type: "POST",
                url: base_url + "student/getStudentCountInHouse",
                data: {
                    'houseId': houseId,
                    'classId': classId,
                    'sectionId': sectionId
                },
                dataType: "json",
                success: function(data) {
                    if (data != null) {
                        $('#count_students_in_house').text(data.count);
                    } else {
                        $('#count_students_in_house').text(0);
                    }
                }
            });
        } else {
            $('#count_students_in_house').text(0);
        }
    }

    function disableButton(form) {
                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.innerText = "Submitting...";
        }

    function getCities(stateId, prefix, callback) {
        var base_url = '<?php echo base_url(); ?>';
        $('#' + prefix + '_address_city option:not(:first)').remove();
        $('#' + prefix + '_address_ward option:not(:first)').remove();
        if ($.trim(stateId) != "") {
            $.ajax({
                type: "POST",
                url: base_url + "student/getCities",
                data: {
                    'stateId': stateId
                },
                dataType: "json",
                beforeSend: function() {
                    $('#' + prefix + '_address_city').addClass('dropdownloading');
                    $('#' + prefix + '_address_ward').addClass('dropdownloading');
                },
                success: function(data) {
                    if (data != null) {
                        var obj = document.getElementById(prefix + "_address_city");
                        for (var val of data) {
                            var option = document.createElement("option");
                            option.value = val.id;
                            option.text = val.city_name;
                            if (prefix == 'current') {
                                var sel = "<?php echo set_value('current_address_city'); ?>";
                            } else {
                                var sel = "<?php echo set_value('permanent_address_city'); ?>";
                            }
                            if (sel == val.id) {
                                option.selected = true;
                            }
                            obj.appendChild(option);
                        }
                    } else {

                    }
                },
                complete: function() {
                    $('#' + prefix + '_address_city').removeClass('dropdownloading');
                    $('#' + prefix + '_address_ward').removeClass('dropdownloading');
                    callback();
                }
            });
        }
    }

    function getWards(cityId, prefix, callback) {
        var base_url = '<?php echo base_url(); ?>';
        $('#' + prefix + '_address_ward option:not(:first)').remove();
        if ($.trim(cityId) != "") {
            $.ajax({
                type: "POST",
                url: base_url + "student/getWards",
                data: {
                    'cityId': cityId
                },
                dataType: "json",
                beforeSend: function() {
                    $('#' + prefix + '_address_ward').addClass('dropdownloading');
                },
                success: function(data) {
                    if (data != null) {
                        var obj = document.getElementById(prefix + "_address_ward");
                        for (var val of data) {
                            var option = document.createElement("option");
                            option.value = val.id;
                            option.text = val.ward_name;
                            if (prefix == 'current') {
                                var sel = "<?php echo set_value('current_address_ward'); ?>";
                            } else {
                                var sel = "<?php echo set_value('permanent_address_ward'); ?>";
                            }
                            if (sel == val.id) {
                                option.selected = true;
                            }
                            obj.appendChild(option);
                        }
                    }
                },
                complete: function() {
                    $('#' + prefix + '_address_ward').removeClass('dropdownloading');
                    callback();
                }
            });
        }
    }

    function getBankDetails(ifscCode) {
        if ($.trim(ifscCode) != "") {
            $.ajax({
                type: "POST",
                url: base_url + "student/getBankDetails",
                data: {
                    'ifscCode': ifscCode
                },
                dataType: "json",
                beforeSend: function() {
                    $('#bank_name').addClass('dropdownloading');
                },
                success: function(data) {
                    if (data != null && typeof data.BANK !== "undefined") {
                        $('#bank_name').val(data.BANK + " - " + data.ADDRESS);
                    } else {
                        $('#bank_name').val("");
                    }
                },
                complete: function() {
                    $('#bank_name').removeClass('dropdownloading');
                }
            });
        }
    }
</script>
<script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/savemode.js"></script>
<!-- jQuery UI -->
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">