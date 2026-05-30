<div class="content-wrapper" style="min-height: 348px;">  
    <section class="content-header">
        <h1>
            <i class="fa fa-ioxhost"></i> <?php echo $this->lang->line('front_office'); ?></h1> 
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <?php 
                 error_reporting(E_ALL);
                ini_set('display_errors', 1);
                ini_set('display_startup_errors', 1);
                 ?>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="col-md-12">
                        <?php echo $this->session->flashdata('msg') ?>
                    </div>
                    <form role="form" action="<?php echo site_url('admin/enquiry') ?>" method="post" class="">
                        <div class="box-body row">

                            <?php echo $this->customlib->getCSRF(); ?>

                            <div class="col-sm-4 col-md-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('enquiry'); ?> From <?php echo $this->lang->line('date'); ?></label>
                                 
                                        <input type="date" class="form-control" autocomplete="off"  name="enquiry_from_date" id="enquiry_date" value="<?= set_value('enquiry_from_date') ?>" required>
                                  
                                      <span class="text-danger"><?php echo form_error('enquiry_from_date'); ?></span>
                                </div>
                            </div> 
                            <div class="col-sm-4 col-md-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('enquiry'); ?>To <?php echo $this->lang->line('date'); ?></label>
                                 
                                        <input type="date" class="form-control" autocomplete="off"  name="enquiry_to_date" id="enquiry_date" value="<?= set_value('enquiry_to_date') ?>" required>
                                  
                                      <span class="text-danger"><?php echo form_error('enquiry_to_date'); ?></span>
                                </div>
                            </div> 
                            <div class="col-sm-4 col-md-4">
                                <div class="form-group">  
                                    <label>Class</label>
                                    <select  id="class" name="class" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select') ?></option>

                                        <?php foreach ($class_list as $class) { ?>
                                            <option <?php echo ($class['id'] == set_value('class'))?'selected':'' ?>  value="<?php echo $class["id"] ?>"><?php echo $class["class"] ?></option>
                                            <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('source'); ?></span>
                                </div>  
                            </div>

                            <div class="col-sm-4 col-md-4">
                                <div class="form-group">  
                                    <label><?php echo $this->lang->line('source'); ?></label>
                                    <select  id="source" name="source" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select') ?></option>

                                        <?php foreach ($sourcelist as $key => $value) { ?>
                                            <option <?php
                                            if ($value["source"] == $source_select) {
                                                echo "selected";
                                            }
                                            ?> value="<?php echo $value["source"] ?>"><?php echo $value["source"] ?></option>
                                            <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('source'); ?></span>
                                </div>  
                            </div>
                            <div class="col-sm-4 col-md-4">
                                <div class="form-group">  
                                    <label><?php echo $this->lang->line('status'); ?></label>
                                    <select  id="status" name="status" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                        <option value="all" <?php
                                        if ($status == "all") {
                                            echo "selected";
                                        }
                                        ?>><?php echo $this->lang->line('all') ?></option>
                                                <?php foreach ($enquiry_status as $enkey => $envalue) {
                                                    ?>
                                            <option <?php
                                            if ($enkey == $status) {
                                                echo "selected";
                                            }
                                            ?> value="<?php echo $enkey ?>"><?php echo $envalue ?></option>

                                        <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('status'); ?></span>
                                </div>  
                            </div>
                            <div class="col-sm-4 col-md-4">
                                <div class="form-group">
                                    <label>Exam Date</label>
                                 
                                        <input type="date" class="form-control" autocomplete="off"  name="exam_date" id="exam_date" value="<?= set_value('exam_date') ?>">
                                  
                                      <span class="text-danger"><?php echo form_error('exam_date'); ?></span>
                                </div>
                            </div> 

                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </div>     
                    </form>
                    <div class="ptt10">

                        <div class="bordertop">
                            <div class="box-header with-border">
                                <h3 class="box-title titlefix"> <?php echo $this->lang->line('admission_enquiry'); ?></h3>
                                <div class="box-tools pull-right">
                                    <?php if ($this->rbac->hasPrivilege('admission_enquiry', 'can_add')) { ?>
                                        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?></button> 
                                        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#myExamModal"><i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?> <?php echo  $this->lang->line('exam'); ?> <?php echo  $this->lang->line('marks'); ?></button>
                                        <button type="button" class="btn btn-sm btn-danger" id="sendexamdateMessages" ><i class="fa fa-plus"></i> Send Exam Date Messages</button> 
                                        <?php } ?>      
                                </div><!-- /.box-tools -->
                            </div><!-- /.box-header -->
                            <div class="box-body">
                                <div class="download_label"><?php echo $this->lang->line('admission_enquiry'); ?> <?php echo $this->lang->line('list'); ?></div>
                                <div class="mailbox-messages">
                                    <div class="table-responsive">  
                                        <table class="table table-hover table-striped table-bordered" id="enquirytable">
                                            <thead>
                                                <tr>

                                                <th> <div>
                                                    <!-- Select All Checkbox -->
                                                    <input type="checkbox" id="selectAll"> Select All</div></th>
                                                    <th><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('name'); ?>
                                                    </th>
                                                    <th><?php echo $this->lang->line('class'); ?>
                                                    </th>
                                                    <th><?php echo $this->lang->line('father'); ?> <?php echo $this->lang->line('name'); ?></th>
                                                    <th><?php echo $this->lang->line('phone'); ?>
                                                    </th>
                                                    <th><?php echo $this->lang->line('source'); ?>
                                                    </th>
                                                    <th>Enquiry Number</th>

                                                    <th><?php echo $this->lang->line('enquiry'); ?> <?php echo $this->lang->line('date'); ?></th>
                                                  
                                                    <th><?php echo $this->lang->line('next_follow_up_date'); ?>
                                                    <th><?php echo $this->lang->line('last_follow_up_date'); ?></th>
                                                    </th>
                                                    <th>Enrollment No</th>
                                                    <th>Reg Amount</th>
                                                    <th>Assigned To</th>
                                                    <th><?php echo $this->lang->line('status'); ?>
                                                    </th>
                                                    <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                //echo "<pre>"; print_r($enquiry_list); echo "<pre>";die;
                                                if (empty($enquiry_list)) {
                                                    ?>
                                                    <?php
                                                } else {
                                                    foreach ($enquiry_list as $key => $value) {
                                                        // print_r($value["next_date"]);die;
                                                        $current_date = date("Y-m-d");
                                                        $followupdate = $value['follow_up_date'];
                                                        $next_date = $value["next_date"] ?? null;
                                                        // if (empty($next_date)) {
                                                        //     $next_date = $value["follow_up_date"];
                                                        // }

                                                        if ($next_date >= $current_date || $followupdate >= $current_date) {
                                                            $class = "";
                                                        } else {
                                                            $class = "class='danger'";
                                                        }
                                                        ?>
                                                        <tr <?php echo $class ?>>

                                                            <?php
                                                                $contact = "";
                                                                if($value['father_mobile_no'] !="" && !empty($value['father_mobile_no'])){
                                                                    $contact .= $value['father_mobile_no'];
                                                                }
                                                                if($value['mother_mobile_no'] !="" && !empty($value['mother_mobile_no'])){
                                                                    $contact .= "/" . $value['mother_mobile_no'];
                                                                }
                                                            ?>

                                                            <td><input type="checkbox" class="inboxCheckbox" data-id="<?= $value['id'] ?>"></td>
                                                            <td class="mailbox-name"><?php echo ucwords(strtolower($value['first_name'])) . " " . ucwords(strtolower($value['last_name'])); ?></td>
                                                            <td class="mailbox-name"><?php echo $value['classname']; ?></td>
                                                            <td class="mailbox-name"><?php echo ucwords(strtolower($value['father_name'])); ?></td>
                                                            <td class="mailbox-name"><?php echo $contact; ?> </td>
                                                            <td class="mailbox-name"><?php echo $value['source']; ?></td>
                                                            <td class="mailbox-name"><?php echo $value['enquiry_no']; ?></td>
                                                            <td class="mailbox-name"> <?php
                                                                if (!empty($value["date"])) {
                                                                    echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value['date']));
                                                                }
                                                                ?></td>

                                                            <td class="mailbox-name"> <?php
                                                                if (!empty($value["follow_up_date"])) {
                                                                    echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value['follow_up_date']));
                                                                }
                                                                ?></td>
   
                                                            <td class="mailbox-name"> <?php
                                                                if (!empty($next_date)) {
                                                                    echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($next_date));
                                                                }
                                                                ?></td>
                                                                <td class="mailbox-name"><?php if($value['enquiry_id'] == $value['id']){ echo $value['enquiry_no']; }else{ echo ' ' ; }?></td>
                                                            <td class="mailbox-name"><?php echo $value['registration_amount']; ?></td>
                                                            <td class="mailbox-name"><?php echo ucwords(strtolower($value['assigned'])); ?></td>
                                                            <td> <?php echo $enquiry_status[$value["status"]] ?></td>              
                                                            <td class="mailbox-date text-right">
                                                                <?php if ($this->rbac->hasPrivilege('follow_up_admission_enquiry', 'can_view')) { ?>
                                                                    <a class="btn btn-default btn-xs" onclick="follow_up('<?php echo $value['id']; ?>', '<?php echo $value['status']; ?>');"  data-target="#follow_up" data-toggle="modal"  title="<?php echo $this->lang->line('follow_up_admission_enquiry'); ?>">
                                                                        <i class="fa fa-phone"></i>
                                                                    </a>
                                                                <?php }
                                                                ?>
                                                                <?php if ($this->rbac->hasPrivilege('admission_enquiry', 'can_edit')) { ?>
                                                                    <a  onclick="getRecord('<?php echo $value['id']; ?>', '<?php echo $value['status']; ?>')" class="btn btn-default btn-xs" data-target="#myModaledit" data-toggle="modal"   title="<?php echo $this->lang->line('edit'); ?>"><i class="fa fa-pencil"></i>
                                                                    </a> 
                                                                <?php }
                                                                ?>
                                                                <?php if ($this->rbac->hasPrivilege('admission_enquiry', 'can_delete')) { ?>
                                                                    <a data-placement="left" href="#" class="btn btn-default btn-xs" data-toggle="tooltip" title="" onclick="delete_enquiry('<?php echo $value["id"] ?>')" data-original-title="<?php echo $this->lang->line('delete'); ?>">
                                                                        <i class="fa fa-remove"></i>
                                                                    </a>
                                                                <?php }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table><!-- /.table -->
                                    </div>  
                                </div><!-- /.mail-box-messages -->
                            </div><!-- /.box-body -->
                        </div>
                    </div>
                </div>  
            </div>

    </section>
     <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-media-content">
                <div class="modal-header modal-media-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="box-title"> <?php echo $this->lang->line('admission_enquiry'); ?></h4>
                </div>

                <div class="modal-body pt0 pb0">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <form id="formadd" method="post" class="ptt10">

                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('first_name'); ?></label><small class="req"> *</small>
                                            <input type="text" id="first_name" autocomplete="off" class="form-control" value="<?php echo set_value('first_name'); ?>" name="first_name">
                                            <span id="first_name_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('last_name'); ?></label><small class="req"> *</small>
                                            <input type="text" id="last_name" autocomplete="off" class="form-control" value="<?php echo set_value('last_name'); ?>" name="last_name">
                                            <span id="last_name_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('date_of_birth'); ?></label><small class="req"> *</small>
                                            <input type="text" id="dob" name="dob" class="form-control date" value="<?php echo set_value('date_of_birth', date($this->customlib->getSchoolDateFormat())); ?>" readonly="">
                                            <span id="dob_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('gender'); ?></label><small class="req"> *</small>
                                            <select name="gender" id="gender" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="father_salutation"><?php echo $this->lang->line('salutation'); ?></l><small class="req"> *</small>
                                            <select name="father_salutation" id="father_salutation" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <option value="Dr">Dr</option>
                                                <option value="Mr">Mr</option>
                                            </select>
                                            <span id="father_salutation_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <label for="father_name"><?php echo $this->lang->line('father_name'); ?></label><small class="req"> *</small>
                                            <input type="text" id="father_name" autocomplete="off" class="form-control" value="<?php echo set_value('father_name'); ?>" name="father_name">
                                            <span id="father_name_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="father_mobile_no"><?php echo $this->lang->line('father'); ?> <?php echo $this->lang->line('mobile_no'); ?></label><small class="req"> *</small>
                                            <input type="text" id="father_mobile_no" autocomplete="off" class="form-control" value="<?php echo set_value('father_mobile_no'); ?>" name="father_mobile_no" oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="10" minlength="10" pattern="[6-9][0-9]{9}">
                                            <span id="father_mobile_no_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="mother_salutation"><?php echo $this->lang->line('salutation'); ?></label><small class="req"> *</small>
                                            <select name="mother_salutation" id="mother_salutation" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <option value="Dr">Dr</option>
                                                <option value="Mrs">Mrs</option>
                                                <option value="Miss">Miss</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <label for="mother_name"><?php echo $this->lang->line('mother_name'); ?></label><small class="req"> *</small>
                                            <input type="text" id="mother_name" autocomplete="off" class="form-control" value="<?php echo set_value('mother_name'); ?>" name="mother_name">
                                            <span id="mother_name_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="mother_mobile_no"><?php echo $this->lang->line('mobile_no'); ?></label><small class="req"> *</small>
                                            <input type="text" id="mother_mobile_no" autocomplete="off" class="form-control" value="<?php echo set_value('mother_mobile_no'); ?>" name="mother_mobile_no" oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="10" minlength="10" pattern="[6-9][0-9]{9}">
                                            <span id="mother_mobile_no_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="address_line_1"><?php echo $this->lang->line('address_line_1'); ?></label><small class="req"> *</small>
                                            <input type="text" id="address_line_1" autocomplete="off" class="form-control" value="<?php echo set_value('address_line_1'); ?>" name="address_line_1">
                                            <span id="address_line_1_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="address_line_2"><?php echo $this->lang->line('address_line_2'); ?></label>
                                            <input type="text" id="address_line_2" autocomplete="off" class="form-control" value="<?php echo set_value('address_line_2'); ?>" name="address_line_2">
                                            <span id="address_line_2_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('address_state'); ?></label>
                                            <select name="address_state" id="address_state" class="form-control" onchange="getCities(this.value);">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php if(isset($states) and !empty($states)) { foreach ($states as $row) {?>
                                                <option value="<?=$row['id']?>" <?=set_value('address_state') == $row['id'] ? 'selected' : ''?>><?=$row['state_name']?></option>
                                                <?php } } ?>
                                            </select>
                                            <span id="address_state_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('address_city'); ?></label>
                                            <select name="address_city" id="address_city" class="form-control" onchange="getWards(this.value);">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            </select>
                                            <span id="address_city_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('address_ward'); ?></label>
                                            <select name="address_ward" id="address_ward" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            </select>
                                            <span id="address_ward_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('address_pincode'); ?></label>
                                            <input type="text" id="address_pincode" autocomplete="off" class="form-control" value="<?php echo set_value('address_pincode'); ?>" name="address_pincode">
                                            <span id="address_pincode_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd">Registration Form No</label>
                                            <input type="text" id="reg_form_no" autocomplete="off" class="form-control" value="<?php echo set_value('reg_form_no'); ?>" name="reg_form_no">
                                            <span id="reg_form_no_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('category'); ?></label><small class="req"> *</small>
                                            <select name="category" id="category" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <?php if(isset($categories)  and !empty($categories)) { foreach($categories as $row) {?>
                                                <option value="<?=$row['id'];?>"><?=$row['category'];?></option>
                                                <?php } } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                            <select name="class" id="class" class="form-control"  >
                                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <?php
                                                foreach ($class_list as $key => $value) {
                                                    ?>
                                                    <option value="<?php echo $value['id'] ?>" <?php if (set_value('class') == $value['id']) { ?> selected="" <?php } ?>><?php echo $value['class'] ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('date'); ?></label>
                                            <input type="text" id="date" name="date" class="form-control date" value="<?php echo set_value('date', date($this->customlib->getSchoolDateFormat())); ?>" readonly="">
                                            <span id="date_add_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('reference'); ?></label>
                                            <select name="reference" id="reference" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <?php foreach ($Reference as $key => $value) { ?>
                                                    <option value="<?php echo $value['reference']; ?>" <?php if (set_value('reference') == $value['reference']) { ?>selected=""<?php } ?>><?php echo $value['reference']; ?></option>
                                                <?php }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('source'); ?></label> <small class="req"> *</small>
                                            <select name="source" id="source" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <?php foreach ($sourcelist as $key => $value) { ?>
                                                    <option value="<?php echo $value['source']; ?>"><?php echo $value['source']; ?></option>
                                                <?php }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd"><?php echo $this->lang->line('next_follow_up_date'); ?></label>
                                            <input type="text" id="follow_up_date" name="follow_up_date"class="form-control date" value="<?php echo set_value('follow_up_date', date($this->customlib->getSchoolDateFormat())); ?>" readonly="">
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd">Registration Amount</label>
                                            <input type="number" id="reg_amount" autocomplete="off" class="form-control" value="<?php echo set_value('reg_amount'); ?>" name="reg_amount">
                                            <span id="reg_amount_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="assigned_to"><?=$this->lang->line('assigned');?></label><small class="req"> *</small>
                                            <input type="text" id="assigned_to" autocomplete="off" class="form-control" value="<?php echo set_value('assigned_to'); ?>" name="assigned_to">
                                            <span id="assigned_to_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div><!--./col-md-12-->

                    </div><!--./row-->


                    <div class="row">
                        <div class="box-footer col-md-12">

                            <a  onclick="saveEnquiry()" id="save-enquiry" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="myModaledit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-media-content">
                <div class="modal-header modal-media-header">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h4 class="box-title"><?php echo $this->lang->line('edit_admission_enquiry'); ?></h4>

                </div>
                <div class="modal-body pt0 pb0" id="getdetails">
                    <div id="alert_message">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="myExamModal" tabindex="-1" role="dialog" aria-labelledby="myExamModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-media-content">
                <div class="modal-header modal-media-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="box-title"> <?php echo $this->lang->line('admission_enquiry'); ?></h4>
                </div>

                <div class="modal-body pt0 pb0">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <form id="formadd1" method="post" class="ptt10">

                                <div class="row">
                                    
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="pwd">Enquiry List</label><small class="req"> *</small>
                                            <select name="enq_id" id="enq_id" class="form-control" required>
                                            <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <?php foreach($enquiry_list as $key => $value){
                                                    if($value['status'] == 'won'){?>
                                                    
                                                <option value="<?php echo $value['id'];?>"><?php echo $value['first_name'];?></option>
                                               <?php } } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="father_name">Marks</label><small class="req"> *</small>
                                            <input type="number" id="marks" autocomplete="off" class="form-control" value="<?php echo set_value('marks'); ?>" name="marks" required>

                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="father_name">Exam Status</label><small class="req"> *</small>
                                            <select name="exam_status" id="exam_status" class="form-control">
                                                <option value="">Select</option>
                                                <option value="pass">Pass</option>
                                                <option value="fail">Fail</option>
                                            </select>
                                            

                                        </div>
                                    </div>
                                </div>


                                <!-- <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="father_salutation"><?php echo $this->lang->line('salutation'); ?></label><small class="req"> *</small>
                                            <select name="father_salutation" id="father_salutation" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                                <option value="Dr">Dr</option>
                                                <option value="Mr">Mr</option>
                                            </select>
                                            <span id="father_salutation_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <label for="father_name"><?php echo $this->lang->line('father_name'); ?></label><small class="req"> *</small>
                                            <input type="text" id="father_name" autocomplete="off" class="form-control" value="<?php echo set_value('father_name'); ?>" name="father_name">
                                            <span id="father_name_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="father_mobile_no"><?php echo $this->lang->line('mobile_no'); ?></label>
                                            <input type="text" id="father_mobile_no" autocomplete="off" class="form-control" value="<?php echo set_value('father_mobile_no'); ?>" name="father_mobile_no">
                                            <span id="father_mobile_no_error" class="text-danger"></span>
                                        </div>
                                    </div>
                                </div> -->
                               
                                
                            </form>
                        </div>

                    </div>


                    <div class="row">
                        <div class="box-footer col-md-12">

                            <a  onclick="saveExamMarks()" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="examDateModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-media-content">
                <div class="modal-header modal-media-header">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h4 class="box-title"><?php echo $this->lang->line('edit_admission_enquiry'); ?></h4>

                </div>
                <div class="modal-body p-3" id="getdetails">
                    <form action="" id="SendExamDate">
                    <!-- Exam Date Field -->
                        <div class="mb-3">
                          <label for="examdate" class="form-label fw-bold">Exam Date</label>
                          <input type="date" name="examdate" class="form-control" id="examdate" required>
                        </div>

                    <!-- Send Button -->
                        <div class="d-grid mt-5">
                               <button type="submit" id="confirmSendMessages" class="btn btn-primary " style="margin-top: 28px;">
                                 Send Messages
                                </button>
                        </div>
                     </form>
                                                    </div>
   
            </div>                              
        </div>
    </div>

    

    <div class="modal fade" id="follow_up" tabindex="-1" role="dialog" aria-labelledby="follow_up">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-media-content">
                <div class="modal-header modal-media-header">
                    <button type="button" class="close" onclick="update()" data-dismiss="modal">&times;</button>
                    <h4 class="box-title"><?php echo $this->lang->line('follow_up_admission_enquiry'); ?></h4>
                </div>
                <div class="modal-body pt0 pb0" id="getdetails_follow_up">
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        // $('#enquiry_date').daterangepicker();
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';
        $('#date').datepicker({
            format: "dd/mm/yyyy",
        }).on('changeDate', function(e){
            getNextFollowUpDate();
        });

        $('#enquiry_date').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format(calendar_date_time_format) + ' - ' + picker.endDate.format(calendar_date_time_format));
        });

        $('#enquiry_date').on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
        });
        getNextFollowUpDate();
    });

    function getNextFollowUpDate()
    {
        var date = $("#date").val();
        if($.trim(date)!=""){
            var newdate = date.split("/").reverse().join("-");
            newdate = new Date(newdate);
            newdate.setDate(newdate.getDate() + 3);
            var dd = newdate.getDate();
            var mm = newdate.getMonth() + 1;
            var y = newdate.getFullYear();
            if(dd > 0 && dd < 10){
                dd = '0' + dd;
            }
            if(mm > 0 && mm < 10){
                mm = '0' + mm;
            }
            var nextFollowUpDate = dd + '/' + mm + '/' + y;
            $("#follow_up_date").val(nextFollowUpDate);
        }
    }

    function getRecord(id, status) {
        $.ajax({
            url: '<?php echo base_url(); ?>admin/enquiry/details/' + id + '/' + status,
            success: function (result) {
                $('#getdetails').html(result);
            }
        });
    }
    function postRecord(id) {

        $.ajax({
            url: '<?php echo base_url(); ?>admin/enquiry/editpost/' + id,
            type: 'POST',
            data: $("#myForm1").serialize(),
            dataType: 'json',
            success: function (data) {

                if (data.status == "fail") {

                    var message = "";
                    $.each(data.error, function (index, value) {

                        message += value;
                    });
                    errorMsg(message);
                } else {

                    successMsg(data.message);
                    window.location.reload(true);
                }
            },
            error: function () {
                alert("Fail")
            }
        });

    }

    function saveEnquiry() {

          // disable button immediately
        $('#save-enquiry')
        .prop('disabled', true)
        .addClass('disabled')
        .text('Saving...');


        $.ajax({
            url: '<?php echo base_url(); ?>admin/enquiry/add/',
            type: 'POST',
            dataType: 'json',
            data: $("#formadd").serialize(),
            success: function (data) {
                if (data.status == "fail") {

                    var message = "";
                    $.each(data.error, function (index, value) {

                        message += value;
                    });
                    errorMsg(message);

                    $('#save-enquiry')
                    .prop('disabled', false)
                    .removeClass('disabled')
                    .text('<?php echo $this->lang->line('save'); ?>');
                } else {

                    successMsg(data.message);
                    window.location.reload(true);
                }

            },
            error: function () {
                alert("Fail");
                $('#save-enquiry')
                .prop('disabled', false)
                .removeClass('disabled')
                .text('<?php echo $this->lang->line('save'); ?>');
            }
        });


    }


    function delete_enquiry(id) {
        if (confirm('<?php echo $this->lang->line('delete_confirm') ?>')) {
            $.ajax({
                url: '<?php echo base_url(); ?>admin/enquiry/delete/' + id,
                type: 'POST',
                dataType: 'json',

                success: function (data) {
                    if (data.status == "fail") {

                        var message = "";
                        $.each(data.error, function (index, value) {

                            message += value;
                        });
                        errorMsg(message);
                    } else {

                        successMsg(data.message);
                        window.location.reload(true);
                    }

                }
            })

        }

    }




    function follow_up(id, status) {

        $.ajax({
            url: '<?php echo base_url(); ?>admin/enquiry/follow_up/' + id + '/' + status,
            success: function (data) {
                $('#getdetails_follow_up').html(data);
                $.ajax({
                    url: '<?php echo base_url(); ?>admin/enquiry/follow_up_list/' + id,
                    success: function (data) {
                        $('#timeline').html(data);
                    },
                    error: function () {
                        alert("Fail")
                    }
                });
            },
            error: function () {
                alert("Fail")
            }
        });
    }

    function update() {

        window.location.reload(true);
    }

    function getCities(stateId){
        var base_url = '<?php echo base_url(); ?>';
        $('#address_city option:not(:first)').remove();
        $('#address_ward option:not(:first)').remove();
        if ($.trim(stateId)!="") {
            $.ajax({
                type: "POST",
                url: base_url + "admin/enquiry/getCities",
                data: {'stateId':stateId},
                dataType: "json",
                beforeSend: function () {
                    $('#address_city').addClass('dropdownloading');
                    $('#address_ward').addClass('dropdownloading');
                },
                success: function (data) {
                    if (data != null){
                        var obj = document.getElementById("address_city");
                        for (var val of data) {
                            var option = document.createElement("option");
                            option.value = val.id;
                            option.text = val.city_name;
                            var sel = "<?php echo set_value('address_city'); ?>";
                            if (sel == val.id) {
                                option.selected = true;
                            }
                            obj.appendChild(option);
                        }
                    }else{

                    }
                },
                complete: function () {
                    $('#address_city').removeClass('dropdownloading');
                    $('#address_ward').removeClass('dropdownloading');
                }
            });
        }
    }

    function getWards(cityId){
        var base_url = '<?php echo base_url(); ?>';
        $('#address_ward option:not(:first)').remove();
        if ($.trim(cityId)!="") {
            $.ajax({
                type: "POST",
                url: base_url + "admin/enquiry/getWards",
                data: {'cityId':cityId},
                dataType: "json",
                beforeSend: function () {
                    $('#address_ward').addClass('dropdownloading');
                },
                success: function (data) {
                    if (data != null){
                        var obj = document.getElementById("address_ward");
                        for (var val of data) {
                            var option = document.createElement("option");
                            option.value = val.id;
                            option.text = val.ward_name;
                            var sel = "<?php echo set_value('address_ward'); ?>";
                            if (sel == val.id) {
                                option.selected = true;
                            }
                            obj.appendChild(option);
                        }
                    }
                },
                complete: function () {
                    $('#address_ward').removeClass('dropdownloading');
                }
            });
        }
    }

    $(document).on("click", "#sendexamdateMessages", function (e) {
    e.preventDefault();

    // Get all checked students
    var selectedStudents = $(".inboxCheckbox:checked");

    // Check if any student is selected
    if (selectedStudents.length === 0) {
        alert("Please select at least one student.");
        return; // Do not open modal
    }

    // Open modal
    $('#examDateModel').modal('show');
    });


    $(document).on("click", "#confirmSendMessages", function (e) {
            e.preventDefault();

            var selectedStudents = [];

            var examdate = $('#examdate').val();
            // alert(examdate);

            // Use plain jQuery to find checked checkboxes
            $(".inboxCheckbox:checked").each(function () {
                var $chk = $(this);
                selectedStudents.push({
                    enq_id: $chk.data("id"),
                   
                });
            });

            if (selectedStudents.length === 0) {
                alert("⚠️ Please select at least one student.");
                return;
            }

            var $btn = $(this);
            $btn.prop("disabled", true).text("Sending...");

            $.ajax({
                url: "<?php echo base_url('admin/enquiry/sendEnquiryExamMessages'); ?>",
                type: "POST",
                data: { enquiry: JSON.stringify(selectedStudents), 
                    examdate : examdate }, // send as JSON
                dataType: "json",
                success: function (res) {
                    $('#examDateModel').modal('hide');
                  alert("Messages sent successfully!");
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert("❌ AJAX Error");
                },
             
            });
        });

</script>

<script type="text/javascript">
    $(document).ready(function () {


        $("#enquirytable").DataTable({
            searching: true,

            paging: true,
            bSort: true,
            info: false,
            dom: "Bfrtip",
            buttons: [

                {
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-files-o"></i>',
                    titleAttr: 'Copy',
                    title: $('.download_label').html(),
                    exportOptions: {
                        columns: ':visible'
                    }
                },

                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    titleAttr: 'Excel',

                    title: $('.download_label').html(),
                    exportOptions: {
                        columns: ':visible'
                    }
                },

                {
                    extend: 'csvHtml5',
                    text: '<i class="fa fa-file-text-o"></i>',
                    titleAttr: 'CSV',
                    title: $('.download_label').html(),
                    exportOptions: {
                        columns: ':visible'
                    }
                },

                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    titleAttr: 'PDF',
                    title: $('.download_label').html(),
                    exportOptions: {
                        columns: ':visible'

                    }
                },

                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    titleAttr: 'Print',
                    title: $('.download_label').html(),
                    customize: function (win) {
                        $(win.document.body)
                                .css('font-size', '10pt');

                        $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit');
                    },
                    exportOptions: {
                        columns: ':visible'
                    }
                },

                {
                    extend: 'colvis',
                    text: '<i class="fa fa-columns"></i>',
                    titleAttr: 'Columns',
                    title: $('.download_label').html(),
                    postfixButtons: ['colvisRestore']
                },
            ]
        });
    });

    $(document).ready(function() {
    var table = $('#enquirytable').DataTable();

    // Select/Deselect all checkboxes in the current table page
    $('#selectAll').on('click', function() {
        var rows = table.rows({ 'search': 'applied' }).nodes();
        $('input.inboxCheckbox', rows).prop('checked', this.checked);
    });

    // When individual checkbox is clicked, update Select All status
    $('#enquirytable tbody').on('change', 'input.inboxCheckbox', function() {
        var rows = table.rows({ 'search': 'applied' }).nodes();
        var allChecked = $('input.inboxCheckbox:checked', rows).length === $('input.inboxCheckbox', rows).length;
        $('#selectAll').prop('checked', allChecked);
    });
});

function saveExamMarks() {


$.ajax({
    url: '<?php echo base_url(); ?>admin/enquiry/addExamMarks/',
    type: 'POST',
    dataType: 'json',
    data: $("#formadd1").serialize(),
    success: function (data) {
        if (data.status == "fail") {

            var message = "";
            $.each(data.error, function (index, value) {

                message += value;
            });
            errorMsg(message);
        } else {

            successMsg(data.message);
            window.location.reload(true);
        }

    },
    error: function () {
        alert("Fail")
    }
});


}



</script>