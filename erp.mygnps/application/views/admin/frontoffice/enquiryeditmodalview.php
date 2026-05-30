<?php
//$response = $this->customlib->getResponse();
//$enquiry_type = $this->customlib->getenquiryType();
//$Source = $this->customlib->getComplaintSource();
//$Reference = $this->customlib->getReference();
?>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <!-- Horizontal Form -->
        <?php // print_r($enquiry_data); ?>
        <form  action="<?php echo site_url('admin/enquiry') ?>" id="myForm1"  method="post"  class="ptt10">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('first_name'); ?></label><small class="req"> *</small>
                        <input type="text" id="first_name" autocomplete="off" class="form-control" value="<?php echo set_value('first_name', $enquiry_data['first_name']); ?>" name="first_name">
                        <span id="first_name_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('last_name'); ?></label><small class="req"> *</small>
                        <input type="text" id="last_name" autocomplete="off" class="form-control" value="<?php echo set_value('last_name', $enquiry_data['last_name']); ?>" name="last_name">
                        <span id="last_name_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('date_of_birth'); ?></label><small class="req"> *</small>
                        <input type="text" id="dob" name="dob" class="form-control date" value="<?php echo set_value('date_of_birth', date('d/m/Y', strtotime($enquiry_data['date_of_birth']))); ?>" readonly="">
                        <span id="dob_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('gender'); ?></label><small class="req"> *</small>
                        <select name="gender" id="gender" class="form-control">
                            <option value=""><?php echo $this->lang->line('select') ?></option>
                            <option value="Male" <?=($enquiry_data['gender'] == 'Male' ? 'selected' : '')?>>Male</option>
                            <option value="Female" <?=($enquiry_data['gender'] == 'Female' ? 'selected' : '')?>>Female</option>
                        </select>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="father_salutation"><?php echo $this->lang->line('salutation'); ?></label><small class="req"> *</small>
                        <select name="father_salutation" id="father_salutation" class="form-control">
                            <option value=""><?php echo $this->lang->line('select') ?></option>
                            <option value="Dr" <?=($enquiry_data['father_salutation'] == 'Dr') ? 'selected' : ''?>>Dr</option>
                            <option value="Mr" <?=($enquiry_data['father_salutation'] == 'Mr') ? 'selected' : ''?>>Mr</option>
                        </select>
                        <span id="father_salutation_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-5">
                    <div class="form-group">
                        <label for="father_name"><?php echo $this->lang->line('father_name'); ?></label><small class="req"> *</small>
                        <input type="text" id="father_name" autocomplete="off" class="form-control" value="<?php echo set_value('father_name', $enquiry_data['father_name']); ?>" name="father_name">
                        <span id="father_name_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="father_mobile_no"><?php echo $this->lang->line('mobile_no'); ?></label>
                        <input type="text" id="father_mobile_no" autocomplete="off" class="form-control" value="<?php echo set_value('father_mobile_no', $enquiry_data['father_mobile_no']); ?>" name="father_mobile_no">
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
                            <option value="Dr" <?=($enquiry_data['mother_salutation'] == 'Dr') ? 'selected' : ''?>>Dr</option>
                            <option value="Mrs" <?=($enquiry_data['mother_salutation'] == 'Mrs') ? 'selected' : ''?>>Mrs</option>
                            <option value="Miss" <?=($enquiry_data['mother_salutation'] == 'Miss') ? 'selected' : ''?>>Miss</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-5">
                    <div class="form-group">
                        <label for="mother_name"><?php echo $this->lang->line('mother_name'); ?></label><small class="req"> *</small>
                        <input type="text" id="mother_name" autocomplete="off" class="form-control" value="<?php echo set_value('mother_name', $enquiry_data['mother_name']); ?>" name="mother_name">
                        <span id="mother_name_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="mother_mobile_no"><?php echo $this->lang->line('mobile_no'); ?></label>
                        <input type="text" id="mother_mobile_no" autocomplete="off" class="form-control" value="<?php echo set_value('mother_mobile_no', $enquiry_data['mother_mobile_no']); ?>" name="mother_mobile_no">
                        <span id="mother_mobile_no_error" class="text-danger"></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="address_line_1"><?php echo $this->lang->line('address_line_1'); ?></label>
                        <input type="text" id="address_line_1" autocomplete="off" class="form-control" value="<?php echo set_value('address_line_1', $enquiry_data['address_line1']); ?>" name="address_line_1">
                        <span id="address_line_1_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="address_line_2"><?php echo $this->lang->line('address_line_2'); ?></label>
                        <input type="text" id="address_line_2" autocomplete="off" class="form-control" value="<?php echo set_value('address_line_2', $enquiry_data['address_line2']); ?>" name="address_line_2">
                        <span id="address_line_2_error" class="text-danger"></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('address_state'); ?></label>
                        <select name="address_state" id="edit_address_state" class="form-control" onchange="getCities(this.value);">
                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                            <?php if(isset($states) and !empty($states)) { foreach ($states as $row) {?>
                                <option value="<?=$row['id']?>" <?=$enquiry_data['state_id'] == $row['id'] ? 'selected' : ''?>><?=$row['state_name']?></option>
                            <?php } } ?>
                        </select>
                        <span id="address_state_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('address_city'); ?></label>
                        <select name="address_city" id="edit_address_city" class="form-control" onchange="getWards(this.value);">
                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                            <?php if(isset($cities) and !empty($cities)) { foreach ($cities as $row) {?>
                                <option value="<?=$row['id']?>" <?=$enquiry_data['city_id'] == $row['id'] ? 'selected' : ''?>><?=$row['city_name']?></option>
                            <?php } } ?>
                        </select>
                        <span id="address_city_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('address_ward'); ?></label>
                        <select name="address_ward" id="edit_address_ward" class="form-control"">
                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                        <?php if(isset($wards) and !empty($wards)) { foreach ($wards as $row) {?>
                            <option value="<?=$row['id']?>" <?=$enquiry_data['ward_id'] == $row['id'] ? 'selected' : ''?>><?=$row['ward_name']?></option>
                        <?php } } ?>
                        </select>
                        <span id="address_ward_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('address_pincode'); ?></label>
                        <input type="text" id="address_pincode" autocomplete="off" class="form-control" value="<?php echo set_value('address_pincode', $enquiry_data['pincode']); ?>" name="address_pincode">
                        <span id="address_pincode_error" class="text-danger"></span>
                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd">Registration Form No</label>
                        <input type="text" id="reg_form_no" autocomplete="off" class="form-control" value="<?php echo set_value('reg_form_no', $enquiry_data['reg_form_no']); ?>" name="reg_form_no">
                        <span id="reg_form_no_error" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('category'); ?></label>
                        <select name="category" id="category" class="form-control">
                            <option value=""><?php echo $this->lang->line('select') ?></option>
                            <?php if(isset($categories)  and !empty($categories)) { foreach($categories as $row) {?>
                                <option value="<?=$row['id'];?>" <?=($enquiry_data['category_id'] == $row['id']) ? 'selected' : ''?>><?=$row['category'];?></option>
                            <?php } } ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('class'); ?></label>
                        <select name="class" id="class" class="form-control"  >
                            <option value=""><?php echo $this->lang->line('select') ?></option>
                            <?php
                            foreach ($class_list as $key => $value) {
                                ?>
                                <option value="<?php echo $value['id'] ?>" <?=($enquiry_data['class'] == $value['id']) ? 'selected' : ''?> ><?php echo $value['class'] ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('date'); ?></label>
                        <input type="text" id="date" name="date" class="form-control date" value="<?php echo set_value('date', date('d/m/Y', strtotime($enquiry_data['date']))); ?>" readonly="">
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
                                <option value="<?php echo $value['reference']; ?>" <?php if ($enquiry_data['reference'] == $value['reference']) { ?>selected=""<?php } ?>><?php echo $value['reference']; ?></option>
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
                            <?php foreach ($source as $key => $value) { ?>
                                <option value="<?php echo $value['source'];?>" <?=($value['source'] == $enquiry_data['source']) ? 'selected' : ''?>><?php echo $value['source']; ?></option>
                            <?php }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd"><?php echo $this->lang->line('next_follow_up_date'); ?></label>
                        <input type="text" id="follow_up_date" name="follow_up_date" class="form-control date" value="<?php echo set_value('follow_up_date', date('d/m/Y', strtotime($enquiry_data['follow_up_date']))); ?>" readonly="">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="pwd">Registration Amount</label>
                        <input type="number" id="reg_amount" autocomplete="off" class="form-control" value="<?php echo set_value('reg_amount', $enquiry_data['registration_amount']); ?>" name="reg_amount">
                        <span id="reg_amount_error" class="text-danger"></span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="assigned_to"><?=$this->lang->line('assigned');?></label><small class="req"> *</small>
                        <input type="text" id="assigned_to" autocomplete="off" class="form-control" value="<?php echo set_value('assigned_to', $enquiry_data['assigned']); ?>" name="assigned_to">
                        <span id="assigned_to_error" class="text-danger"></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="box-footer col-md-12">

                    <a onclick="postRecord(<?php echo $enquiry_data['id'] ?>)" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></a>
                </div>
            </div>


        </form>
    </div><!--./col-md-12-->



</div><!--./row-->

<script>
    $('#myForm1').find("input[id=date]").datepicker({
        format: "dd/mm/yyyy",
    }).on('changeDate', function(e){
        var date = this.value;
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
        $('#myForm1').find("input[id=follow_up_date]").val(nextFollowUpDate);
    });

    function getCities(stateId){
        var base_url = '<?php echo base_url(); ?>';
        $('#edit_address_city option:not(:first)').remove();
        $('#edit_address_ward option:not(:first)').remove();
        if ($.trim(stateId)!="") {
            $.ajax({
                type: "POST",
                url: base_url + "admin/enquiry/getCities",
                data: {'stateId':stateId},
                dataType: "json",
                beforeSend: function () {
                    $('#edit_address_city').addClass('dropdownloading');
                    $('#edit_address_ward').addClass('dropdownloading');
                },
                success: function (data) {
                    if (data != null){
                        var obj = document.getElementById("edit_address_city");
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
                    $('#edit_address_city').removeClass('dropdownloading');
                    $('#edit_address_ward').removeClass('dropdownloading');
                }
            });
        }
    }

    function getWards(cityId){
        var base_url = '<?php echo base_url(); ?>';
        $('#edit_address_ward option:not(:first)').remove();
        if ($.trim(cityId)!="") {
            $.ajax({
                type: "POST",
                url: base_url + "admin/enquiry/getWards",
                data: {'cityId':cityId},
                dataType: "json",
                beforeSend: function () {
                    $('#edit_address_ward').addClass('dropdownloading');
                },
                success: function (data) {
                    if (data != null){
                        var obj = document.getElementById("edit_address_ward");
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
                    $('#edit_address_ward').removeClass('dropdownloading');
                }
            });
        }
    }
</script>