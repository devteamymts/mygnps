<style>
.profile-user-img {
    height: 100px;
    display: flex;
    object-fit: cover;
}

.qr-modal-body {
    padding: 15px;
}

.desc-clamp {
    width: 230px;
    /* SET FIXED WIDTH HERE */
    display: -webkit-box;
    -webkit-line-clamp: 2;
    /* only 2 lines */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    /* show ... if long */
    white-space: normal;
}

.bordered-columns {
    border-collapse: separate;
    border-spacing: 0;
}

/* Header borders */
.bordered-columns th {
    border-right: 1px solid #272727ff;
    background: #272727ff;
}

/* Body borders */
.bordered-columns td {
    border-right: 1px solid #272727ff;
}

/* Remove last column border */
.bordered-columns th:last-child,
.bordered-columns td:last-child {
    border-right: none;
}

/* Optional: horizontal row borders */
.bordered-columns tr:not(:last-child) td {
    border-bottom: 1px solid #272727ff;
}

/* Padding & alignment */
.bordered-columns th,
.bordered-columns td {
    padding: 14px;
    vertical-align: middle;
}

/* Force borders on last two rows */
.bordered-columns tbody tr:nth-last-child(2) td,
.bordered-columns tbody tr:last-child td {
    border-right: 1px solid #272727ff !important;
}

/* Remove border only from very last column */
.bordered-columns tbody tr:nth-last-child(2) td:last-child,
.bordered-columns tbody tr:last-child td:last-child {
    border-right: none !important;
}

table {
    empty-cells: show !important;
    color: #333;
}
</style>

<?php
// echo "<pre>";
// print_r($current_year);die;
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper" style="min-height: 946px;">
    <div class="row">
        <div class="col-md-12">
            <section class="content-header" style="padding-right: 0;">
                <h1>
                    <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?>
                    <small><?php echo $this->lang->line('student1'); ?></small>
                </h1>

            </section>
        </div>

        <div>
            <a id="sidebarCollapse" class="studentsideopen"><i class="fa fa-navicon"></i></a>
            <aside class="studentsidebar">
                <div class="stutop" id="">

                    <!-- Create the tabs -->
                    <div class="studentsidetopfixed">
                        <p class="classtap"><?php echo $student["class"]; ?> <a href="#" data-toggle="control-sidebar"
                                class="studentsideclose"><i class="fa fa-times"></i></a></p>
                        <ul class="nav nav-justified studenttaps">
                            <?php foreach ($class_section as $skey => $svalue) {
                                ?>
                            <li <?php
                                if ($student["section_id"] == $svalue["section_id"]) {
                                    echo "class='active'";
                                }
                                ?>>
                                <a href="#section<?php echo $svalue["section_id"] ?>"
                                    data-toggle="tab"><?php print_r($svalue["section"]); ?></a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Tab panes -->
                    <div class="tab-content">

                        <?php foreach ($class_section as $skey => $snvalue) {
                            ?>
                        <div class="tab-pane <?php
                            if ($student["section_id"] == $snvalue["section_id"]) {
                                echo "active";
                            }
                            ?>" id="section<?php echo $snvalue["section_id"]; ?>">
                            <?php
                                foreach ($studentlistbysection as $stkey => $stvalue) {
                                    if ($stvalue['section_id'] == $snvalue["section_id"]) {
                                        ?>
                            <div class="studentname">
                                <a class="" href="<?php echo base_url() . "student/view/" . $stvalue["id"] ?>">
                                    <div class="icon">

                                        <img src="<?php
                                                    if (!empty($stvalue["image"])) {
                                                        echo base_url() . $stvalue["image"];
                                                    } else {

                                                        if ($student['gender'] == 'Female') {
                                                            echo base_url() . "uploads/student_images/default_female.jpg";
                                                        } elseif ($student['gender'] == 'Male') {
                                                            echo base_url() . "uploads/student_images/default_male.jpg";
                                                        }
                                                    }
                                                    ?>" alt="User Image">
                                    </div>
                                    <div class="student-tittle">
                                        <?php echo $stvalue["firstname"] . " " . $stvalue["lastname"]; ?>
                                    </div>
                                </a>
                            </div>
                            <?php
                                    }
                                }
                                ?>
                        </div>
                        <?php } ?>
                        <div class="tab-pane" id="sectionB">
                            <h3 class="control-sidebar-heading">Recent Activity 2</h3>
                        </div>

                        <div class="tab-pane" id="sectionC">
                            <h3 class="control-sidebar-heading">Recent Activity 3</h3>
                        </div>
                        <div class="tab-pane" id="sectionD">
                            <h3 class="control-sidebar-heading">Recent Activity 3</h3>
                        </div>
                        <!-- /.tab-pane -->
                    </div>
                </div>
            </aside>
        </div>
        <!-- /.control-sidebar -->
    </div>

    <section class="content">
        <div class="row">

            <div class="col-md-3">

                <div class="box box-primary" <?php
                if ($student["is_active"] == "no") {
                    echo "style='background-color:#f0dddd;'";
                }
                ?>>
                    <div class="box-body box-profile">
                            <img id="studentImage" class="profile-user-img img-responsive img-circle" src="<?php
                            if (!empty($student['image'])) {
                                echo base_url() . $student['image'] . '?v=' . time();
                            } else {
                                echo base_url() . ($student['gender'] === 'Female'
                                    ? 'uploads/student_images/default_female.jpg'
                                    : 'uploads/student_images/default_male.jpg');
                            }
                            ?>" style="cursor:pointer;">

                            <input type="file" id="studentPhotoInput" accept="image/*" style="display:none;">

                            <script>
                                document.getElementById('studentImage').addEventListener('click', function () {
                                    document.getElementById('studentPhotoInput').click();
                                });

                                document.getElementById('studentPhotoInput').addEventListener('change', function (e) {

                                    const file = e.target.files[0];
                                    if (!file) return;

                                    // Preview
                                    const reader = new FileReader();
                                    reader.onload = function (ev) {
                                        document.getElementById('studentImage').src = ev.target.result;
                                    };
                                    reader.readAsDataURL(file);

                                    const formData = new FormData();
                                    formData.append('student_id', '<?php echo $student["id"]; ?>');
                                    formData.append('photo', file);

                                    $.ajax({
                                        url: '<?php echo site_url("student/upload_updated_photo"); ?>',
                                        type: 'POST',
                                        data: formData,
                                        contentType: false,
                                        processData: false,
                                        success: function (res) {
                                            let data = JSON.parse(res);
                                            if (data.status === 'success') {
                                                alert('Photo updated successfully');
                                            } else {
                                                alert(data.message);
                                            }
                                        },
                                        error: function () {
                                            alert('Upload failed');
                                        }
                                    });
                                });
                            </script>



                        <?php
                        $box_color = 'tag_white';
                        if ($student['rte'] == 'Yes') {
                            $box_color = 'tag_blue';
                        } elseif ($student['relation_tag_id'] == '1') {
                            $box_color = 'tag_green';
                        } elseif ($student['relation_tag_id'] == '2') {
                            $box_color = 'tag_yellow';
                        } elseif ($student['relation_tag_id'] == '3') {
                            $box_color = 'tag_gray';
                        }
                        ?>
                        <div>
                            <div class="relation_tag_box <?php echo $box_color; ?>"></div>
                            <h3 class="profile-username text-center">


                                <?php echo $student['firstname'] . " " . $student['lastname']; ?>
                            </h3>
                        </div>



                        <ul class="list-group list-group-unbordered">
                            <?php
                            if ($student['is_active'] == 'no') {
                                ?>

                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('disable') . " " . $this->lang->line('reason') ?></b>
                                <span class="pull-right text-aqua"><?php echo $reason_data['reason'] ?></span>
                            </li>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('disable') . " " . $this->lang->line('note') ?></b>
                                <span class="pull-right text-aqua"><?php echo $student['dis_note'] ?></span>
                            </li>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('disable') . " " . $this->lang->line('date') ?></b>
                                <span
                                    class="pull-right text-aqua"><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['disable_at'])); ?></span>
                            </li>


                            <?php } ?>

                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('admission_no'); ?></b> <a
                                    class="pull-right text-aqua"><?php echo $student['admission_no']; ?></a>
                            </li>
                            <?php if ($sch_setting->roll_no) { ?>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('roll_no'); ?></b> <a
                                    class="pull-right text-aqua"><?php echo $student['roll_no']; ?></a>
                            </li>
                            <?php }
                            ?>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('class'); ?></b> <a
                                    class="pull-right text-aqua"><?php echo $student['class'] . " (" . $session . ")"; ?></a>
                            </li>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('section'); ?></b> <a
                                    class="pull-right text-aqua"><?php echo $student['section']; ?></a>
                            </li>
                            <?php if ($sch_setting->rte) { ?>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('rte'); ?></b> <a
                                    class="pull-right text-aqua"><?php echo $student['rte']; ?></a>
                            </li>
                            <?php } ?>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('gender'); ?></b> <a
                                    class="pull-right text-aqua"><?php echo $this->lang->line(strtolower($student['gender'])); ?></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <?php
                if (!empty($siblings)) {
                    ?>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('sibling'); ?></h3>
                    </div>
                    <!-- /.box-header -->

                    <div class="box-body">
                        <?php
                            foreach ($siblings as $sibling_key => $sibling_value) {
                                ?>
                        <div class="box box-widget widget-user-2">
                            <!-- Add the bg color to the header using any of the bg-* classes -->
                            <div class="siblingview">
                                <img class="" src="<?php echo base_url() . $sibling_value->image; ?>" alt="User Avatar">
                                <h4><a
                                        href="<?php echo site_url('student/view/' . $sibling_value->id) ?>"><?php echo $sibling_value->firstname . " " . $sibling_value->lastname ?></a>
                                </h4>
                            </div>
                            <div class="box-footer no-padding">
                                <ul class="list-group list-group-unbordered">
                                    <li class="list-group-item">


                                        <b><?php echo $this->lang->line('admission_no'); ?></b> <a
                                            class="pull-right text-aqua"><?php echo $sibling_value->admission_no; ?></a>
                                    </li>

                                    <li class="list-group-item">
                                        <b><?php echo $this->lang->line('class'); ?></b> <a
                                            class="pull-right text-aqua"><?php echo $sibling_value->class; ?></a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><?php echo $this->lang->line('section'); ?></b> <a
                                            class="pull-right text-aqua"><?php echo $sibling_value->section; ?></a>

                                    </li>

                                </ul>
                            </div>
                        </div>
                        <?php
                            }
                            ?>


                    </div>
                    <!-- /.box-body -->

                </div>

                <?php
                }
                ?>

            </div>
            <div class="col-md-9">

                <div class="nav-tabs-custom theme-shadow">
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#activity" data-toggle="tab"
                                aria-expanded="true"><?php echo $this->lang->line('profile'); ?></a></li>


                        <?php
                        if ($this->module_lib->hasActive('fees_collection')) {
                            if (
                                ($this->rbac->hasPrivilege('collect_fees', 'can_view') ||
                                    $this->rbac->hasPrivilege('search_fees_payment', 'can_view') ||
                                    $this->rbac->hasPrivilege('search_due_fees', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_statement', 'can_view') ||
                                    $this->rbac->hasPrivilege('balance_fees_report', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_carry_forward', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_master', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_group', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_type', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_discount', 'can_view') ||
                                    $this->rbac->hasPrivilege('accountants', 'can_view'))
                            ) {
                                ?>
                        <li class=""><a href="#fee" data-toggle="tab"
                                aria-expanded="true"><?php echo $this->lang->line('fees'); ?></a></li>
                        <?php
                            }
                        }
                        ?>
                        <li class=""><a href="#documents" data-toggle="tab"
                                aria-expanded="true"><?php echo $this->lang->line('documents'); ?></a></li>
                        <?php
                        if ($this->rbac->hasPrivilege('student_timeline', 'can_add')) {
                            ?>
                        <li class=""><a href="#timelineh" data-toggle="tab"
                                aria-expanded="true"><?php echo $this->lang->line('timeline') ?></a></li>
                        <?php } ?>

                        <li class=""><a href="#behaviour" data-toggle="tab" aria-expanded="true">Behaviour Records</a>
                        </li>



                        <?php if ($student["is_active"] == "yes") { ?>
                        <?php
                            if ($this->rbac->hasPrivilege('disable_student', 'can_view')) {
                                ?>
                        <li class="pull-right dropdown">
                            <a href="#" class="dropdown-toggle" type="button" data-toggle="dropdown"><i
                                    class="fa fa-ellipsis-v"></i></a>
                            <ul class="dropdown-menu">
                                <li><a style="cursor: pointer;"
                                        onclick="send_password()"><?php echo $this->lang->line('send_student_password'); ?></a>
                                </li>
                                <li><a style="cursor: pointer;" onclick="send_parent_password()">
                                        <?php echo $this->lang->line('send_parent_password'); ?></a></li>
                            </ul>
                        </li>

                        <li class="pull-right">
                            <a style="cursor: pointer;" onclick="disable_student('<?php echo $student['id']; ?>')"
                                class="text-red" data-toggle="tooltip" data-placement="bottom"
                                title="<?php echo "Disable"; ?>">
                                <i class="fa fa-thumbs-o-down"></i><?php //echo "Disable Student";           
                                                ?>
                            </a>
                        </li>

                        <?php
                            }

                            //5235
                            if ($this->rbac->hasPrivilege('student_login_credential_report', 'can_view')) {
                                ?>


                        <li class="pull-right">
                            <a href="#" class="schedule_modal text-green" data-toggle="tooltip" data-placement="bottom"
                                title="<?php echo $this->lang->line('login_details'); ?>"><i class="fa fa-key"></i>
                                <?php //echo $this->lang->line('login_details');    
                                                ?>
                            </a>
                        </li>
                        <?php
                            }
                            if ($this->rbac->hasPrivilege('student', 'can_edit')) {
                                ?>

                        <li class="pull-right">
                            <a href="<?php echo base_url() . "student/edit/" . $student["id"] ?>" class=""
                                data-toggle="tooltip" data-placement="bottom"
                                title="<?php echo $this->lang->line('edit'); ?>"><i class="fa fa-pencil"></i>
                                <?php //echo $this->lang->line('login_details');    
                                                ?>
                            </a>
                        </li>
                        <?php
                            }
                        } else {
                            ?>


                        <li class="pull-right">
                            <?php if (isset($this->session->userdata('admin')['roles']['Super Admin'])): ?>
                            <a href="#" onclick="enable('<?php echo $student['id']; ?>')"
                                data-id="<?php echo $student["id"] ?>" class="text-green" data-toggle="tooltip"
                                data-placement="left" title="<?php echo "Enable"; ?>">
                                <i class="fa fa-thumbs-o-up"></i>
                            </a>
                            <?php else: ?>
                            <a href="#" onclick="checkForEnable(this)" data-id="<?php echo $student["id"] ?>"
                                class="text-green" data-toggle="tooltip" data-placement="left"
                                title="<?php echo "Enable"; ?>">
                                <i class="fa fa-thumbs-o-up"></i>
                            </a>
                            <?php endif; ?>

                        </li>

                        <?php } ?>

                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="activity">

                            <div class="tshadow mb25 bozero">
                                <div class="table-responsive around10 pt0">
                                    <table class="table table-hover table-striped tmb0">
                                        <tbody>
                                            <?php if ($sch_setting->admission_date) { ?>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('admission_date'); ?>
                                                </td>
                                                <td class="col-md-5">
                                                    <?php
                                                        if (!empty($student['admission_date'])) {
                                                            echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['admission_date']));
                                                        }
                                                        ?>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                            <tr>
                                                <td>First Admission Class</td>
                                                <td><?php
                                                echo $first_admission_class;
                                                ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo $this->lang->line('date_of_birth'); ?></td>
                                                <td><?php
                                                if (!empty($student['admission_date'])) {
                                                    echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob']));
                                                }
                                                ?></td>
                                            </tr>
                                            <?php if ($sch_setting->category) { ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('category'); ?></td>
                                                <td>
                                                    <?php
                                                        foreach ($category_list as $value) {
                                                            if ($student['category_id'] == $value['id']) {
                                                                echo $value['category'];
                                                            }
                                                        }
                                                        ?>
                                                </td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->mobile_no) { ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('mobile_no'); ?></td>
                                                <td><?php echo $student['mobileno']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->cast) { ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('cast'); ?></td>
                                                <td><?php echo $student['cast']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->religion) { ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('religion'); ?></td>
                                                <td><?php echo $student['religion']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->student_email) { ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('email'); ?></td>
                                                <td><?php echo $student['email']; ?></td>
                                            </tr>
                                            <?php } ?>
                                            <?php
                                            $cutom_fields_data = get_custom_table_values($student['id'], 'students');
                                            if (!empty($cutom_fields_data)) {
                                                //                                                echo '<pre>';
//                                                print_r($cutom_fields_data);
//                                                echo '</pre>';
                                                foreach ($cutom_fields_data as $field_key => $field_value) {
                                                    ?>
                                            <tr>
                                                <td><?php echo $field_value->name; ?></td>
                                                <td>
                                                    <?php
                                                            if (is_string($field_value->field_value) && is_array(json_decode($field_value->field_value, true)) && (json_last_error() == JSON_ERROR_NONE)) {
                                                                $field_array = json_decode($field_value->field_value);
                                                                echo "<ul class='student_custom_field'>";
                                                                foreach ($field_array as $each_key => $each_value) {
                                                                    echo "<li>" . $each_value . "</li>";
                                                                }
                                                                echo "</ul>";
                                                            } else {
                                                                $display_field = $field_value->field_value;

                                                                if ($field_value->type == "link") {
                                                                    $display_field = "<a href=" . $field_value->field_value . " target='_blank'>" . $field_value->field_value . "</a>";
                                                                }
                                                                echo $display_field;
                                                            }
                                                            ?>
                                                </td>
                                            </tr>

                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tshadow mb25 bozero">
                                <h3 class="pagetitleh2"><?php echo $this->lang->line('address'); ?>
                                    <?php echo $this->lang->line('detail'); ?>
                                </h3>
                                <div class="table-responsive around10 pt0">
                                    <table class="table table-hover table-striped tmb0">
                                        <tbody>
                                            <?php if ($sch_setting->current_address) { ?>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('current_address'); ?>
                                                </td>
                                                <td class="col-md-5">
                                                    <?php
                                                        $current_address = "";
                                                        $current_address = $student['current_address_line1'];
                                                        if (($student['current_address_line2']) != "") {
                                                            $current_address .= "," . $student['current_address_line2'];
                                                        }
                                                        if (($student['current_address_city']) != "") {
                                                            $current_address .= "," . $student['current_address_line2'];
                                                        }
                                                        if (($student['current_address_ward_name']) != "") {
                                                            $current_address .= "," . $student['current_address_ward_name'];
                                                        }
                                                        if (($student['current_address_city_name']) != "") {
                                                            $current_address .= "," . $student['current_address_city_name'];
                                                        }
                                                        if (($student['current_address_state_name']) != "") {
                                                            $current_address .= "," . $student['current_address_state_name'];
                                                        }
                                                        if (($student['current_address_pincode']) != "") {
                                                            $current_address .= "," . $student['current_address_pincode'];
                                                        }
                                                        echo $current_address;
                                                        ?>
                                                </td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->permanent_address) { ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('permanent_address'); ?></td>
                                                <td>
                                                    <?php
                                                        $permanent_address = "";
                                                        $permanent_address = $student['permanent_address_line1'];
                                                        if (($student['permanent_address_line2']) != "") {
                                                            $permanent_address .= "," . $student['permanent_address_line2'];
                                                        }
                                                        if (($student['permanent_address_city']) != "") {
                                                            $permanent_address .= "," . $student['permanent_address_line2'];
                                                        }
                                                        if (($student['permanent_address_ward_name']) != "") {
                                                            $permanent_address .= "," . $student['permanent_address_ward_name'];
                                                        }
                                                        if (($student['permanent_address_city_name']) != "") {
                                                            $permanent_address .= "," . $student['permanent_address_city_name'];
                                                        }
                                                        if (($student['permanent_address_state_name']) != "") {
                                                            $permanent_address .= "," . $student['permanent_address_state_name'];
                                                        }
                                                        if (($student['permanent_address_pincode']) != "") {
                                                            $permanent_address .= "," . $student['permanent_address_pincode'];
                                                        }
                                                        echo $permanent_address;
                                                        ?>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tshadow mb25 bozero">
                                <h3 class="pagetitleh2"><?php echo $this->lang->line('parent'); ?> /
                                    <?php echo $this->lang->line('guardian_details'); ?>
                                </h3>
                                <div class="table-responsive around10 pt10">
                                    <table class="table table-hover table-striped tmb0">
                                        <?php if ($sch_setting->father_name) { ?>
                                        <tr>
                                            <td class="col-md-4"><?php echo $this->lang->line('father_name'); ?></td>
                                            <td class="col-md-5"><?php echo $student['father_name']; ?></td>
                                            <td rowspan="3">
                                                <!-- <img class="profile-user-img img-responsive img-circle" src="<?php
                                                    if (!empty($student["father_pic"])) {
                                                        echo base_url() . $student["father_pic"];
                                                    } else {
                                                        echo base_url() . "uploads/student_images/no_image.png";
                                                    }
                                                    ?>"> -->
                                                <img id="fatherImage" class="profile-user-img img-responsive img-circle"
                                                    src="<?php
                                                        if (!empty($student['father_pic'])) {
                                                            echo base_url() . $student['father_pic'] . '?v=' . time();
                                                        } else {
                                                            echo base_url() . "uploads/student_images/no_image.png?v=" . time();
                                                        }
                                                        ?>" alt="User profile picture" style="cursor: pointer;">

                                                <input type="file" name="father_photo" accept="image/*"
                                                    capture="environment" id="fatherPhotoInput" style="display: none;">
                                            </td>
                                            <script>
                                            document.getElementById('fatherImage').addEventListener('click',
                                                function() {
                                                    document.getElementById('fatherPhotoInput').click();
                                                });

                                            document.getElementById('fatherPhotoInput').addEventListener('change',
                                                function(event) {
                                                    const file = event.target.files[0];


                                                    if (!file) return;

                                                    // Preview
                                                    const reader = new FileReader();
                                                    reader.onload = function(e) {
                                                        document.getElementById('fatherImage').src = e.target
                                                            .result;
                                                    };
                                                    reader.readAsDataURL(file);
                                                    // alert(event.target.files[0];);
                                                    // Upload immediately via AJAX
                                                    const formData = new FormData();
                                                    formData.append('student_id',
                                                        '<?php echo $student["id"]; ?>'); // set your variable
                                                    formData.append('photo', file);

                                                    // alert(student_id);

                                                    // Upload using jQuery AJAX
                                                    $.ajax({
                                                        url: '<?php echo site_url("student/upload_father_updated_photo"); ?>',
                                                        type: 'POST',
                                                        data: formData,
                                                        contentType: false, // important (prevents jQuery from setting content-type)
                                                        processData: false, // important (prevents jQuery from converting formData to string)
                                                        success: function(response) {
                                                            // alert(response);
                                                            // Parse JSON response
                                                            let data = JSON.parse(response);

                                                            if (data.status === 'success') {
                                                                alert('Photo updated successfully!');
                                                            } else {
                                                                alert('Error uploading photo: ' + (data
                                                                    .message || 'Unknown error'
                                                                ));
                                                            }
                                                        },
                                                        error: function(xhr, status, error) {
                                                            console.error("Upload error:", error);
                                                            alert("Upload failed. Please try again.");
                                                        }
                                                    });

                                                });
                                            </script>

                                        </tr>
                                        <?php }
                                        if ($sch_setting->father_phone) { ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('father_phone'); ?></td>
                                            <td><?php echo $student['father_phone']; ?></td>
                                        </tr>
                                        <?php }
                                        if ($sch_setting->father_occupation) { ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('father_occupation'); ?></td>
                                            <td><?php echo $student['father_occupation']; ?></td>
                                        </tr>
                                        <?php }
                                        if ($sch_setting->mother_name) { ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('mother_name'); ?></td>
                                            <td><?php echo $student['mother_name']; ?></td>
                                            <td rowspan="3">
                                                <!-- <img class="profile-user-img img-responsive img-circle" src="<?php
                                                    if (!empty($student["mother_pic"])) {
                                                        echo base_url() . $student["mother_pic"];
                                                    } else {
                                                        echo base_url() . "uploads/student_images/no_image.png";
                                                    }
                                                    ?>"> -->
                                                <img id="motherImage" class="profile-user-img img-responsive img-circle"
                                                    src="<?php
                                                        if (!empty($student['mother_pic'])) {
                                                            echo base_url() . $student['mother_pic'] . '?v=' . time();
                                                        } else {
                                                            echo base_url() . "uploads/student_images/no_image.png?v=" . time();
                                                        }
                                                        ?>" alt="User profile picture" style="cursor: pointer;">

                                                <input type="file" name="mother_photo" accept="image/*"
                                                    capture="environment" id="motherPhotoInput" style="display: none;">

                                            </td>

                                            <script>
                                            document.getElementById('motherImage').addEventListener('click',
                                                function() {
                                                    document.getElementById('motherPhotoInput').click();
                                                });

                                            document.getElementById('motherPhotoInput').addEventListener('change',
                                                function(event) {
                                                    const file = event.target.files[0];


                                                    if (!file) return;

                                                    // Preview
                                                    const reader = new FileReader();
                                                    reader.onload = function(e) {
                                                        document.getElementById('motherImage').src = e.target
                                                            .result;
                                                    };
                                                    reader.readAsDataURL(file);
                                                    // alert(event.target.files[0];);
                                                    // Upload immediately via AJAX
                                                    const formData = new FormData();
                                                    formData.append('student_id',
                                                        '<?php echo $student["id"]; ?>'); // set your variable
                                                    formData.append('photo', file);

                                                    // alert(student_id);

                                                    // Upload using jQuery AJAX
                                                    $.ajax({
                                                        url: '<?php echo site_url("student/upload_mother_updated_photo"); ?>',
                                                        type: 'POST',
                                                        data: formData,
                                                        contentType: false, // important (prevents jQuery from setting content-type)
                                                        processData: false, // important (prevents jQuery from converting formData to string)
                                                        success: function(response) {
                                                            // alert(response);
                                                            // Parse JSON response
                                                            let data = JSON.parse(response);

                                                            if (data.status === 'success') {
                                                                alert('Photo updated successfully!');
                                                            } else {
                                                                alert('Error uploading photo: ' + (data
                                                                    .message || 'Unknown error'
                                                                ));
                                                            }
                                                        },
                                                        error: function(xhr, status, error) {
                                                            console.error("Upload error:", error);
                                                            alert("Upload failed. Please try again.");
                                                        }
                                                    });

                                                });
                                            </script>
                                        </tr>
                                        <?php }
                                        if ($sch_setting->mother_phone) { ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('mother_phone'); ?></td>
                                            <td><?php echo $student['mother_phone']; ?></td>

                                        </tr>
                                        <?php }
                                        if ($sch_setting->mother_occupation) { ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('mother_occupation'); ?></td>
                                            <td><?php echo $student['mother_occupation']; ?></td>
                                        </tr>
                                        <?php } ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('guardian_name'); ?></td>
                                            <td><?php echo $student['guardian_name']; ?></td>
                                            <td rowspan="3">
                                                <!-- <img class="profile-user-img img-responsive img-circle" src="<?php
                                                if (!empty($student["guardian_pic"])) {
                                                    echo base_url() . $student["guardian_pic"];
                                                } else {
                                                    echo base_url() . "uploads/student_images/no_image.png";
                                                }
                                                ?>"> -->
                                                <img id="guardianImage"
                                                    class="profile-user-img img-responsive img-circle" src="<?php
                                                    if (!empty($student['guardian_pic'])) {
                                                        echo base_url() . $student['guardian_pic'] . '?v=' . time();
                                                    } else {
                                                        echo base_url() . "uploads/student_images/no_image.png?v=" . time();
                                                    }
                                                    ?>" alt="User profile picture" style="cursor: pointer;">

                                                <input type="file" name="guardian_photo" accept="image/*"
                                                    capture="environment" id="guardianPhotoInput"
                                                    style="display: none;">
                                            </td>

                                            <script>
                                            document.getElementById('guardianImage').addEventListener('click',
                                                function() {
                                                    document.getElementById('guardianPhotoInput').click();
                                                });

                                            document.getElementById('guardianPhotoInput').addEventListener('change',
                                                function(event) {
                                                    const file = event.target.files[0];


                                                    if (!file) return;

                                                    // Preview
                                                    const reader = new FileReader();
                                                    reader.onload = function(e) {
                                                        document.getElementById('guardianImage').src = e.target
                                                            .result;
                                                    };
                                                    reader.readAsDataURL(file);
                                                    // alert(event.target.files[0];);
                                                    // Upload immediately via AJAX
                                                    const formData = new FormData();
                                                    formData.append('student_id',
                                                        '<?php echo $student["id"]; ?>'); // set your variable
                                                    formData.append('photo', file);

                                                    // alert(student_id);

                                                    // Upload using jQuery AJAX
                                                    $.ajax({
                                                        url: '<?php echo site_url("student/upload_guardian_updated_photo"); ?>',
                                                        type: 'POST',
                                                        data: formData,
                                                        contentType: false, // important (prevents jQuery from setting content-type)
                                                        processData: false, // important (prevents jQuery from converting formData to string)
                                                        success: function(response) {
                                                            // alert(response);
                                                            // Parse JSON response
                                                            let data = JSON.parse(response);

                                                            if (data.status === 'success') {
                                                                alert('Photo updated successfully!');
                                                            } else {
                                                                alert('Error uploading photo: ' + (data
                                                                    .message || 'Unknown error'
                                                                ));
                                                            }
                                                        },
                                                        error: function(xhr, status, error) {
                                                            console.error("Upload error:", error);
                                                            alert("Upload failed. Please try again.");
                                                        }
                                                    });

                                                });
                                            </script>

                                        </tr>
                                        <?php if ($sch_setting->guardian_email) { ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('guardian_email'); ?></td>
                                            <td><?php echo $student['guardian_email']; ?></td>
                                        </tr>
                                        <?php }
                                        if ($sch_setting->guardian_relation) { ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('guardian_relation'); ?></td>
                                            <td><?php echo $student['guardian_relation']; ?></td>
                                        </tr>
                                        <?php } ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('guardian_phone'); ?></td>
                                            <td><?php echo $student['guardian_phone']; ?></td>
                                        </tr>
                                        <tr>
                                            <td><?php echo $this->lang->line('guardian_occupation'); ?></td>
                                            <td><?php echo $student['guardian_occupation']; ?></td>
                                        </tr>
                                        <?php if ($sch_setting->guardian_address) { ?>
                                        <tr>
                                            <td><?php echo $this->lang->line('guardian_address'); ?></td>
                                            <td><?php echo $student['guardian_address']; ?></td>
                                        </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php if ($sch_setting->route_list) { ?>
                            <?php
                                if ($this->module_lib->hasActive('transport')) {

                                    if ($student['vehroute_id'] != 0) {
                                        ?>
                            <div class="tshadow mb25  bozero">
                                <h3 class="pagetitleh2">
                                    <?php echo $this->lang->line('route') . " " . $this->lang->line('details') ?>
                                </h3>

                                <div class="table-responsive around10 pt0">
                                    <table class="table table-hover table-striped tmb0">
                                        <tbody>

                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('route'); ?></td>
                                                <td class="col-md-5"><?php echo $student['route_title']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('vehicle_no'); ?></td>
                                                <td class="col-md-5"><?php echo $student['vehicle_no']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo $this->lang->line('driver_name'); ?></td>
                                                <td><?php echo $student['driver_name']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo $this->lang->line('driver_contact'); ?></td>
                                                <td><?php echo $student['driver_contact']; ?></td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <?php
                                    }
                                }
                            }
                            ?>
                            <?php
                            if ($sch_setting->hostel_id) {
                                if ($this->module_lib->hasActive('hostel')) {

                                    if ($student['hostel_room_id'] != 0) {
                                        ?>
                            <div class="tshadow mb25  bozero">
                                <h3 class="pagetitleh2">
                                    <?php echo $this->lang->line('hostel') . " " . $this->lang->line('details') ?>
                                </h3>

                                <div class="table-responsive around10 pt0">
                                    <table class="table table-hover table-striped tmb0">
                                        <tbody>

                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('hostel'); ?></td>
                                                <td class="col-md-5"><?php echo $student['hostel_name']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('room_no'); ?></td>
                                                <td class="col-md-5"><?php echo $student['room_no']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('room_type'); ?></td>
                                                <td class="col-md-5"><?php echo $student['room_type']; ?></td>
                                            </tr>


                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <?php
                                    }
                                }
                            }
                            ?>


                            <div class="tshadow mb25  bozero">
                                <h3 class="pagetitleh2"><?php echo $this->lang->line('miscellaneous_details'); ?></h3>
                                <div class="table-responsive around10 pt0">
                                    <table class="table table-hover table-striped tmb0">
                                        <tbody>
                                            <?php if ($sch_setting->is_blood_group) { ?>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('blood_group'); ?>
                                                </td>
                                                <td class="col-md-5"><?php echo $student['blood_group']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->is_student_house) { ?>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('house'); ?></td>
                                                <td class="col-md-5"><?php echo $student['house_name']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->student_height) { ?>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('height'); ?></td>
                                                <td class="col-md-5"><?php echo $student['height']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->student_weight) { ?>
                                            <tr>
                                                <td class="col-md-4"><?php echo $this->lang->line('weight'); ?></td>
                                                <td class="col-md-5"><?php echo $student['weight']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->measurement_date) { ?>
                                            <tr>
                                                <td class="col-md-4">
                                                    <?php echo $this->lang->line('measurement_date'); ?>
                                                </td>
                                                <td class="col-md-5"><?php
                                                    if (!empty($student['measurement_date'])) {
                                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['measurement_date']));
                                                    }
                                                    ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->previous_school_details) { ?>
                                            <tr>
                                                <td class="col-md-4">
                                                    <?php echo $this->lang->line('previous_school_details'); ?>
                                                </td>
                                                <td class="col-md-5"><?php echo $student['previous_school']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->national_identification_no) { ?>
                                            <tr>
                                                <td class="col-md-4">
                                                    <?php echo $this->lang->line('national_identification_no'); ?>
                                                </td>
                                                <td class="col-md-5"><?php echo $student['adhar_no']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->local_identification_no) { ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('local_identification_no'); ?></td>
                                                <td><?php echo $student['samagra_id']; ?></td>
                                            </tr>
                                            <?php }
                                            if ($sch_setting->bank_account_no) { ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('bank_account_no'); ?></td>
                                                <td><?php echo $student['bank_account_no']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo $this->lang->line('bank_name'); ?></td>
                                                <td><?php echo $student['bank_name']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo $this->lang->line('ifsc_code'); ?></td>
                                                <td><?php echo $student['ifsc_code']; ?></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="fee">
                            <?php
                            if (empty($student_due_fee) && empty($student_discount_fee)) {
                                ?>
                            <div class="alert alert-danger">
                                <?php echo $this->lang->line('no_record_found'); ?>
                            </div>
                            <?php
                            } else {
                                ?>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">

                                    <thead>
                                        <tr>
                                            <th><?php echo $this->lang->line('fees_group'); ?></th>
                                            <th><?php echo $this->lang->line('fees_code'); ?></th>
                                            <th class="text text-left"><?php echo $this->lang->line('due_date'); ?></th>
                                            <th class="text text-left"><?php echo $this->lang->line('status'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('amount'); ?>
                                                <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                            <th class="text text-left"><?php echo $this->lang->line('payment_id'); ?>
                                            </th>
                                            <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th>
                                            <th class="text text-left"><?php echo $this->lang->line('date'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('discount'); ?>
                                                <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                            <th class="text text-right"><?php echo $this->lang->line('fine'); ?>
                                                <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                            <th class="text text-right"><?php echo $this->lang->line('paid'); ?>
                                                <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                            <th class="text text-right"><?php echo $this->lang->line('balance'); ?></th>


                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_amount = 0;
                                            $total_deposite_amount = 0;
                                            $total_fine_amount = 0;
                                            $total_discount_amount = 0;
                                            $total_balance_amount = 0;
                                            $alot_fee_discount = 0;

                                            foreach ($student_due_fee as $key => $fee) {

                                                foreach ($fee->fees as $fee_key => $fee_value) {
                                                    $fee_paid = 0;
                                                    $fee_discount = 0;
                                                    $fee_fine = 0;
                                                    $alot_fee_discount = 0;
                                                    $is_partial_pay = 0;

                                                    if (!empty($fee_value->amount_detail)) {
                                                        $fee_deposits = json_decode(($fee_value->amount_detail));

                                                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                            if(is_object($fee_deposits_value)){
                                                            $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                            $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                            $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                        }
                                                    }
                                                        $is_partial_pay = 1;
                                                    }

                                                    if (($fee_value->amount - ($fee_paid + $fee_discount) + $fee_fine) != 0 && empty($fee_value->amount_detail)) {
                                                        $ci = &get_instance();
                                                        $ci->load->model('Studentfeemaster_model');
                                                        $__data = [];
                                                        $__data['fee_groups_feetype_id'] = $fee_value->fee_groups_feetype_id;
                                                        $__data['student_fees_master_id'] = $fee_value->id;
                                                        $__result = $this->studentfeemaster_model->studentDeposit($__data);
                                                        if (!empty($__result)) {
                                                            $fee_fine_amount = 0;
                                                            if (!empty($__result->due_date) && $__result->due_date !== '0000-00-00') {
                                                                $due_date = $__result->due_date;
                                                            } elseif (!empty($__result->created_at)) {
                                                                $due_date = date('Y-m-d', strtotime($__result->created_at));
                                                            } else {
                                                                $due_date = null; // or date('Y-m-d') if you want today
                                                            }
                                                            
                                                            if (!empty($due_date) && strtotime($due_date) < strtotime(date('Y-m-d'))) {
                                                                if ($__result->fine_type == 'daily') {
                                                                    $date1 = date_create($__result->due_date);
                                                                    $date2 = date_create(date('Y-m-d'));
                                                                    $diff = date_diff($date1, $date2);
                                                                    $no_of_day = $diff->format("%a");
                                                                    $fee_fine_amount = number_format(($__result->fine_daily * $no_of_day), 2, '.', '');
                                                                } elseif ($__result->fine_type == 'fix') {
                                                                    $fee_fine_amount = $__result->fine_amount;
                                                                }
                                                            }
                                                            if ($is_partial_pay == 1) {
                                                                $fee_fine = 0;
                                                            } else {
                                                                $fee_fine = $fee_fine + $fee_fine_amount;
                                                            }
                                                        }
                                                    }

                                                    $total_amount = $total_amount + $fee_value->amount;
                                                    $total_discount_amount = $total_discount_amount + $fee_discount;
                                                    $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                                    $total_fine_amount = $total_fine_amount + $fee_fine;
                                                    $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount) + $fee_fine;
                                                    $total_balance_amount = $total_balance_amount + $feetype_balance;
                                                    ?>
                                        <?php
                                                    if ($feetype_balance > 0 && strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))) {
                                                        ?>
                                        <tr class="danger font12">
                                            <?php
                                                    } else {
                                                        ?>
                                        <tr class="dark-gray">
                                            <?php
                                                    }
                                                    ?>


                                            <td><?php
                                                        echo $fee_value->name;
                                                        ?></td>
                                            <td><?php echo $fee_value->code; ?></td>
                                            <td class="text text-left">

                                                <?php
                                                            if ($fee_value->due_date == "0000-00-00") {
                                                            } else {

                                                                echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_value->due_date));
                                                            }
                                                            ?>
                                            </td>
                                            <td class="text text-left">
                                                <?php
                                                            if ($feetype_balance == 0) {
                                                                ?><span
                                                    class="label label-success"><?php echo $this->lang->line('paid'); ?></span><?php
                                                            } else if (!empty($fee_value->amount_detail)) {
                                                                ?><span
                                                    class="label label-warning"><?php echo $this->lang->line('partial'); ?></span><?php
                                                            } else {
                                                                ?><span
                                                    class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span><?php
                                                            }
                                                            ?>

                                            </td>
                                            <td class="text text-right"><?php echo $fee_value->amount; ?></td>

                                            <td class="text text-left"></td>
                                            <td class="text text-left"></td>
                                            <td class="text text-left"></td>


                                            <td class="text text-right"><?php
                                                        echo (number_format($fee_discount, 2, '.', ''));
                                                        ?></td>
                                            <td class="text text-right"><?php
                                                        echo (number_format($fee_fine, 2, '.', ''));
                                                        ?></td>
                                            <td class="text text-right"><?php
                                                        echo (number_format($fee_paid, 2, '.', ''));
                                                        ?></td>
                                            <td class="text text-right"><?php
                                                        $display_none = "ss-none";
                                                        if ($feetype_balance > 0) {
                                                            $display_none = "";
                                                            echo (number_format($feetype_balance, 2, '.', ''));
                                                        }
                                                        ?>

                                            </td>




                                        </tr>

                                        <?php
                                                    if (!empty($fee_value->amount_detail)) {

                                                        $fee_deposits = json_decode(($fee_value->amount_detail));

                                                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                            if(is_object($fee_deposits_value)){


                                                            ?>
                                        <tr class="white-td">
                                            <td class="text-left"></td>
                                            <td class="text-left"></td>
                                            <td class="text-left"></td>
                                            <td class="text-left"></td>
                                            <td class="text-right"><img
                                                    src="<?php echo base_url(); ?>backend/images/table-arrow.png"
                                                    alt="" /></td>
                                            <td class="text text-left">


                                                <a href="#" data-toggle="popover" class="detail_popover">
                                                    <?php echo $fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?></a>
                                                <div class="fee_detail_popover" style="display: none">
                                                    <?php
                                                                        if ($fee_deposits_value->description == "") {
                                                                            ?>
                                                    <p class="text text-danger">
                                                        <?php echo $this->lang->line('no_description'); ?>
                                                    </p>
                                                    <?php
                                                                        } else {
                                                                            ?>
                                                    <p class="text text-info">
                                                        <?php echo $fee_deposits_value->description; ?>
                                                    </p>
                                                    <?php
                                                                        }
                                                                        ?>
                                                </div>


                                            </td>
                                            <td class="text text-left"><?php echo $fee_deposits_value->payment_mode; ?>
                                            </td>
                                            <td class="text text-center">

                                                <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>
                                            </td>
                                            <td class="text text-right">
                                                <?php echo (number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?>
                                            </td>
                                            <td class="text text-right">
                                                <?php echo (number_format($fee_deposits_value->amount_fine, 2, '.', '')); ?>
                                            </td>
                                            <td class="text text-right">
                                                <?php echo (number_format($fee_deposits_value->amount, 2, '.', '')); ?>
                                            </td>


                                            <td></td>



                                        </tr>
                                        <?php }
                                                        }
                                                    }
                                                    ?>
                                        <?php
                                                }
                                            }
                                            ?>
                                        <?php
                                            if (!empty($student_discount_fee)) {

                                                foreach ($student_discount_fee as $discount_key => $discount_value) {
                                                    ?>
                                        <tr class="dark-light">
                                            <td align="left"> <?php echo $this->lang->line('discount'); ?> </td>
                                            <td align="left">
                                                <?php echo $discount_value['code']; ?>
                                            </td>
                                            <td align="left"></td>
                                            <td align="left" class="text text-left">
                                                <?php
                                                            if ($discount_value['status'] == "applied") {
                                                                ?>
                                                <a href="#" data-toggle="popover" class="detail_popover">

                                                    <?php echo $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']) . " : " . $discount_value['payment_id']; ?>

                                                </a>
                                                <div class="fee_detail_popover" style="display: none">
                                                    <?php
                                                                    if ($discount_value['student_fees_discount_description'] == "") {
                                                                        ?>
                                                    <p class="text text-danger">
                                                        <?php echo $this->lang->line('no_description'); ?>
                                                    </p>
                                                    <?php
                                                                    } else {
                                                                        ?>
                                                    <p class="text text-danger">
                                                        <?php echo $discount_value['student_fees_discount_description'] ?>
                                                    </p>
                                                    <?php
                                                                    }
                                                                    ?>

                                                </div>
                                                <?php
                                                            } else {
                                                                echo '<p class="text text-danger">' . $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']);
                                                            }
                                                            ?>

                                            </td>
                                            <td></td>
                                            <td class="text text-left"></td>
                                            <td class="text text-left"></td>
                                            <td class="text text-left"></td>
                                            <td class="text text-right">
                                                <?php
                                                            $alot_fee_discount = $alot_fee_discount;
                                                            ?>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>

                                        </tr>
                                        <?php
                                                }
                                            }
                                            ?>

                                        <tr class="box box-solid total-bg">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="text text-right"><?php echo $this->lang->line('grand_total'); ?>
                                            </td>
                                            <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_amount, 2, '.', ''));
                                                ?></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>


                                            <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_discount_amount + $alot_fee_discount, 2, '.', ''));
                                                ?></td>
                                            <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_fine_amount, 2, '.', ''));
                                                ?></td>
                                            <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', ''));
                                                ?></td>

                                            <td class="text text-right"><?php
                                                echo ($currency_symbol . number_format($total_balance_amount - $alot_fee_discount, 2, '.', ''));
                                                ?></td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <?php
                            }
                            ?>

                        </div>
                        <div class="tab-pane" id="documents">
                            <div class="timeline-header no-border">
                                <button type="button"
                                    data-student-session-id="<?php echo $student['student_session_id'] ?>"
                                    class="btn btn-xs btn-primary pull-right myTransportFeeBtn"> <i
                                        class="fa fa-upload"></i>
                                    <?php echo $this->lang->line('upload_documents'); ?></button>

                                <!-- <h2 class="page-header"><?php //echo $this->lang->line('documents');                
                                ?> <?php //echo $this->lang->line('list');                
                                 ?></h2> -->
                                <div class="table-responsive" style="clear: both;">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <?php echo $this->lang->line('title'); ?>
                                                </th>
                                                <th>
                                                    <?php echo $this->lang->line('file'); ?>
                                                    <?php echo $this->lang->line('name'); ?>
                                                </th>
                                                <th class="mailbox-date text-right">
                                                    <?php echo $this->lang->line('action'); ?>
                                                </th>
                                            </tr>
                                        </thead>
                                        <div class="row">
                                            <tbody>
                                                <?php
                                                if (empty($student_doc)) {
                                                    ?>
                                                <tr>
                                                    <td colspan="5" class="text-danger text-center">
                                                        <?php echo $this->lang->line('no_record_found'); ?>
                                                    </td>
                                                </tr>
                                                <?php
                                                } else {
                                                    foreach ($student_doc as $value) {
                                                        ?>
                                                <tr>
                                                    <td><?php echo $value['title']; ?></td>
                                                    <td><?php echo $value['doc']; ?></td>
                                                    <td class="mailbox-date pull-right">
                                                        <a href="<?php echo base_url(); ?>student/download/<?php echo $value['student_id'] . "/" . $value['doc']; ?>"
                                                            class="btn btn-default btn-xs" data-toggle="tooltip"
                                                            title="<?php echo $this->lang->line('download'); ?>">
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                        <a href="<?php echo base_url(); ?>student/doc_delete/<?php echo $value['id'] . "/" . $value['student_id']; ?>"
                                                            class="btn btn-default btn-xs" data-toggle="tooltip"
                                                            title="<?php echo $this->lang->line('delete'); ?>"
                                                            onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                            <i class="fa fa-remove"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                    </table>
                                </div>
                            </div>
                            </table>
                        </div>

                        <div class="tab-pane" id="timelineh">
                            <!-- <div> <?php if ($this->rbac->hasPrivilege('student_timeline', 'can_add')) { ?>
                                <input type="button" id="myTimelineButton" class="btn btn-sm btn-primary pull-right "
                                    value="<?php echo $this->lang->line('add') ?>" />

                                <?php } ?>
                            </div> -->


                            <br />
                            <div class="timeline-header no-border">

                                <div id="timeline_list">


                                    <!-- CURRENT YEAR RESULTS -->

                                    <!-- <h3 style="color:#2f5396; margin-top:20px;"><?= $current_date ?> Results</h3>

                                    <?php if (empty($current_year)) { ?>

                                    <div class="alert alert-info">No Current Year Record Found</div>

                                    <?php } else { ?>

                                    <?php foreach ($current_year as $row) { ?>

                                    <h4 class="mt-3"><?= $row['exam'] ?> </h4>

                                    <div class="table-responsive around10 pt0">
                                        <table class="table tmb0"
                                            style="border:1px solid #c8e1e7; border-radius:12px;
                                                                          box-shadow:0 3px 10px rgba(0,0,0,0.10); overflow:hidden;">

                                            <thead style="background:#e8f4ff; font-weight:bold; color:#244a73;">
                                                <tr>
                                                    <th>SI No</th>
                                                    <th>Subject Name</th>
                                                    <th>Max Marks</th>
                                                    <th>Marks Obtained</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                        $subjects = explode(',', $row['subject_marks']);
                                                        $i = 1;
                                                        foreach ($subjects as $sub) {
                                                            $parts = explode(':', $sub);
                                                            ?>
                                                <tr>
                                                    <td><?= $i ?></td>
                                                    <td><?= trim($parts[0]) ?></td>
                                                    <td><?= $row['max_marks'] ?></td>
                                                    <td><?= trim($parts[1]) ?></td>
                                                </tr>
                                                <?php $i++;
                                                        } ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <?php } ?>
                                    <?php } ?> -->

                                    <?php if (empty($current_year)) { ?>

                                    <div class="alert alert-info">No Current Year Record Found</div>

                                    <?php } else { 
$examNames   = [];
$subjectData = [];
$examTotals  = [];

foreach ($current_year as $row) {

    $exam = $row['exam'];
    $examNames[] = $exam;

    $subjects = explode(',', $row['subject_marks']);

    $examTotal = 0;
    $examMaxTotal = 0;

    foreach ($subjects as $sub) {

        // English: 80.00/80.00
        list($subjectName, $markData) = explode(':', $sub);
        list($marks, $maxMarks) = explode('/', trim($markData));

        $subjectName = trim($subjectName);
        $marks       = floatval($marks);
        $maxMarks    = floatval($maxMarks);

        // keep SAME structure used by your table
        $subjectData[$subjectName][$exam] = $marks;

        $examTotal += $marks;
        $examMaxTotal += $maxMarks;
                // initialize if not exists
if (!isset($subjectTotals[$subjectName])) {
    $subjectTotals[$subjectName] = 0;
    $subjectMaxTotals[$subjectName] = 0;
}

// add totals
$subjectTotals[$subjectName] += $marks;
$subjectMaxTotals[$subjectName] += $maxMarks;
    }

    $examTotals[$exam] = [
        'total' => $examTotal,
        'percentage' => ($examMaxTotal > 0)
            ? round(($examTotal / $examMaxTotal) * 100, 2)
            : 0
    ];
}


// Remove duplicate exams
$examNames = array_unique($examNames);
?>

                                    <h3 style="color:#2f5396; margin-top:30px;">Current Year Results
                                        (<?= $current_date ?>)</h3>

                                    <div class="table-responsive around10 pt0">
                                        <table class="table tmb0 bordered-columns" style="border:1px solid #272727ff; border-radius:12px;
              box-shadow:0 3px 10px rgba(0,0,0,0.10); overflow:hidden;">


                                            <thead style="background:#fff4e0; font-weight:bold; color:#8a5b00;">
                                                <tr>
                                                    <th style="width: 50px;">SI No</th>
                                                    <th style="width: 150px;">Subject</th>
                                                    <?php foreach ($examNames as $exam) { ?>
                                                    <th style="width: 150px;"><?= $exam ?></th>
                                                    <?php } ?>
                                                    <th style="width: 150px;">Total</th>
                                                    <th style="width: 150px;">%</th>

                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
            $i = 1;
            foreach ($subjectData as $subject => $examMarks) { ?>
                                                <tr>
                                                    <td style="width: 150px;"><?= $i ?></td>
                                                    <td style="width: 150px;"><?= $subject ?></td>
                                                    <?php foreach ($examNames as $exam) { ?>
                                                    <td style="width: 150px;">
                                                        <?= isset($examMarks[$exam]) ? $examMarks[$exam] : '-' ?></td>
                                                    <?php } ?>
                                                    <!-- Subject Total -->
                                                    <td style="width: 150px;"><b><?= $subjectTotals[$subject] ?></b>
                                                    </td>

                                                    <!-- Subject Percentage -->
                                                    <td style="width: 150px;">
                                                        <b>
                                                            <?= ($subjectMaxTotals[$subject] > 0)
            ? number_format(($subjectTotals[$subject] / $subjectMaxTotals[$subject]) * 100, 2)
            : '0.00' ?>%
                                                        </b>
                                                    </td>

                                                </tr>
                                                <?php $i++; } ?>

                                                <!-- Last row: Total Marks -->
                                                <tr style="font-weight:bold; background:#f0f8ff;">
                                                    <td colspan="2" class="text-center">Total Marks</td>
                                                    <?php foreach ($examNames as $exam) { ?>
                                                    <td style="width: 150px;"><?= $examTotals[$exam]['total'] ?></td>
                                                    <?php } ?>
                                                    <td></td>
                                                    <td></td>
                                                </tr>

                                                <!-- Last row: Percentage -->
                                                <tr style="font-weight:bold; background:#f0f8ff;">
                                                    <td colspan="2" class="text-center">Percentage</td>
                                                    <?php foreach ($examNames as $exam) { ?>
                                                    <td style="width: 150px;">
                                                        <?= number_format($examTotals[$exam]['percentage'],2) ?>%</td>
                                                    <?php } ?>
                                                    <td></td>
                                                    <td></td>
                                                </tr>

                                            </tbody>

                                        </table>
                                    </div>
                                    <?php } ?>
                                    <?php if (empty($previous_year)) { ?>

                                    <div class="alert alert-warning">No Previous Year Record Found</div>

                                    <?php } else { 
$examNames   = [];
$subjectData = [];
$examTotals  = [];

foreach ($previous_year as $row) {

    $exam = $row['exam'];
    $examNames[] = $exam;

    $subjects = explode(',', $row['subject_marks']);

    $examTotal = 0;
    $examMaxTotal = 0;

    foreach ($subjects as $sub) {

        // English: 80.00/80.00
        list($subjectName, $markData) = explode(':', $sub);
        list($marks, $maxMarks) = explode('/', trim($markData));

        $subjectName = trim($subjectName);
        $marks       = floatval($marks);
        $maxMarks    = floatval($maxMarks);

        // keep SAME structure used by your table
        $subjectData[$subjectName][$exam] = $marks;

        $examTotal += $marks;
        $examMaxTotal += $maxMarks;
        // initialize if not exists
if (!isset($subjectTotals[$subjectName])) {
    $subjectTotals[$subjectName] = 0;
    $subjectMaxTotals[$subjectName] = 0;
}

// add totals
$subjectTotals[$subjectName] += $marks;
$subjectMaxTotals[$subjectName] += $maxMarks;

    }

    $examTotals[$exam] = [
        'total' => $examTotal,
        'percentage' => ($examMaxTotal > 0)
            ? round(($examTotal / $examMaxTotal) * 100, 2)
            : 0
    ];
}


// Remove duplicate exams
$examNames = array_unique($examNames);
?>

                                    <h3 style="color:#2f5396; margin-top:30px;">Previous Year Results
                                        (<?= $previous_date ?>)</h3>

                                    <div class="table-responsive around10 pt0">
                                        <table class="table tmb0 bordered-columns" style="border:1px solid #272727ff; border-radius:12px;
              box-shadow:0 3px 10px rgba(0,0,0,0.10); overflow:hidden;">

                                            <thead style="background:#fff4e0; font-weight:bold; color:#8a5b00;">
                                                <tr>
                                                    <th style="width: 50px;">SI No</th>
                                                    <th style="width: 150px;">Subject</th>
                                                    <?php foreach ($examNames as $exam) { ?>
                                                    <th style="width: 150px;"><?= $exam ?> </th>
                                                    <?php } ?>
                                                    <th style="width: 150px;">Total</th>
                                                    <th style="width: 150px;">%</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
            $i = 1;
            foreach ($subjectData as $subject => $examMarks) {
                 ?>
                                                <tr>
                                                    <td style="width: 150px;"><?= $i ?></td>
                                                    <td style="width: 150px;"><?= $subject ?></td>
                                                    <?php foreach ($examNames as $exam) { ?>
                                                    <td style="width: 150px;">
                                                        <?= isset($examMarks[$exam]) ? $examMarks[$exam] : '-' ?></td>
                                                    <?php } ?>
                                                    <!-- Subject Total -->
                                                    <td style="width: 150px;"><b><?= $subjectTotals[$subject] ?></b>
                                                    </td>

                                                    <!-- Subject Percentage -->
                                                    <td style="width: 150px;">
                                                        <b>
                                                            <?= ($subjectMaxTotals[$subject] > 0)
            ? number_format(($subjectTotals[$subject] / $subjectMaxTotals[$subject]) * 100, 2)
            : '0.00' ?>%
                                                        </b>
                                                    </td>
                                                </tr>
                                                <?php $i++; } ?>

                                                <!-- Last row: Total Marks -->
                                                <tr style="font-weight:bold; background:#f0f8ff;">
                                                    <td colspan="2" class="text-center">Total Marks</td>
                                                    <?php foreach ($examNames as $exam) { ?>
                                                    <td style="width: 150px;"><?= $examTotals[$exam]['total'] ?></td>
                                                    <?php } ?>
                                                    <td></td>
                                                    <td></td>

                                                </tr>

                                                <!-- Last row: Percentage -->
                                                <tr style="font-weight:bold; background:#f0f8ff;">
                                                    <td colspan="2" class="text-center">Percentage</td>
                                                    <?php foreach ($examNames as $exam) { ?>
                                                    <td style="width: 150px;">
                                                        <?= number_format($examTotals[$exam]['percentage'],2) ?>%</td>
                                                    <?php } ?>
                                                    <td></td>
                                                    <td></td>

                                                </tr>

                                            </tbody>

                                        </table>
                                    </div>
                                    <?php } ?>


                                    <!-- PREVIOUS YEAR RESULTS -->

                                    <!-- <h3 style="color:#2f5396; margin-top:30px;"><?= $previous_date ?> Results</h3>

                                    <?php if (empty($previous_year)) { ?>

                                    <div class="alert alert-warning">No Previous Year Record Found</div>

                                    <?php } else { ?>

                                    <?php foreach ($previous_year as $row) { ?>

                                    <h4 class="mt-3"><?= $row['exam'] ?> </h4>

                                    <div class="table-responsive around10 pt0">
                                        <table class="table tmb0"
                                            style="border:1px solid #e8d5b0; border-radius:12px;
                                                                   box-shadow:0 3px 10px rgba(0,0,0,0.10); overflow:hidden;">

                                            <thead style="background:#fff4e0; font-weight:bold; color:#8a5b00;">
                                                <tr>
                                                    <th>SI No</th>
                                                    <th>Subject Name</th>
                                                    <th>Max Marks</th>
                                                    <th>Marks Obtained</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                        $subjects = explode(',', $row['subject_marks']);
                                                        $i = 1;
                                                        foreach ($subjects as $sub) {
                                                            $parts = explode(':', $sub);
                                                            ?>
                                                <tr>
                                                    <td><?= $i ?></td>
                                                    <td><?= trim($parts[0]) ?></td>
                                                    <td><?= $row['max_marks'] ?></td>
                                                    <td><?= trim($parts[1]) ?></td>
                                                </tr>
                                                <?php $i++;
                                                        } ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <?php } ?>
                                    <?php } ?> -->

                                </div>
                            </div>

                            <!-- <h2 class="page-header"><?php //echo $this->lang->line('documents');                  
                            ?> <?php //echo $this->lang->line('list');                  
                             ?></h2> -->

                        </div>

                        <div class="tab-pane" id="behaviour">



                            <br />
                            <div class="timeline-header no-border">

                                <div id="timeline_list">


                                    <!-- CURRENT YEAR RESULTS -->



                                    <?php if (empty($behaviour)) { ?>

                                    <div class="alert alert-info">No Records Found</div>

                                    <?php } else { ?>



                                    <!-- <h4 class="mt-3">Student Behavioural Records </h4> -->
                                    <div class="table-responsive around10 pt0">
                                        <table class="table tmb0">

                                            <thead style="background:#e8f4ff; font-weight:bold; color:#244a73;">
                                                <tr>
                                                    <th style="width:70px;">SI No</th>
                                                    <th style="width:180px;">Title</th>
                                                    <th>Description</th>
                                                    <th style="width:150px;">Assigned Date</th>
                                                    <th style="width:150px;">Assigned By</th>
                                                    <th style="width:150px;">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                    $i = 1;
                                                    foreach ($behaviour as $row) {
                                                        ?>
                                                <tr>
                                                    <td><?= $i ?></td>
                                                    <td><?= $row['inc_title'] ?></td>
                                                    <td>
                                                        <span class="desc-clamp" id="desc_short_<?= $row['id']; ?>">
                                                            <?= $row['inc_description'] ?>
                                                        </span>

                                                        <?php if (strlen($row['inc_description']) > 80) { ?>
                                                        <a href="javascript:void(0)"
                                                            onclick="showFullDescription('<?= $row['id']; ?>')">
                                                            View More
                                                        </a>
                                                        <?php } ?>
                                                    </td>


                                                    <!-- Correct Assigned Date -->
                                                    <td><?= date("d-m-Y", strtotime($row['assigned_at'])); ?></td>

                                                    <!-- Correct Assigned By -->
                                                    <td><?= $row['assigned_username'] ?></td>
                                                    <td class="mailbox-date pull-right">
                                                        <?php if (!empty($row['file'])) { ?>

                                                        <!-- View PDF -->
                                                        <a href="<?php echo base_url('uploads/incident_doc/'.$row['file']); ?>"
                                                            download class="btn btn-default btn-xs"
                                                            data-toggle="tooltip" title="Download PDF">
                                                            <i class="fa fa-download"></i>
                                                        </a>




                                                        <?php } ?>
                                                    </td>

                                                </tr>
                                                <?php $i++;
                                                    } ?>
                                            </tbody>

                                        </table>
                                    </div>


                                    <?php } ?>







                                </div>
                            </div>

                            <!-- <h2 class="page-header"><?php //echo $this->lang->line('documents');                  
                            ?> <?php //echo $this->lang->line('list');                  
                             ?></h2> -->

                        </div>
                        <div class="tab-pane" id="exam">

                            <div class="examgroup_result1"> </div>

                        </div>
                    </div>
                </div>
            </div>
    </section>
</div>
<script type="text/javascript">
$("#myTimelineButton").click(function() {
    $("#reset").click();
    $('.transport_fees_title').html(
        "<b><?php echo $this->lang->line('add'); ?> <?php echo $this->lang->line('timeline'); ?></b>");
    $('#myTimelineModal').modal({
        backdrop: 'static',
        keyboard: false,
        show: true

    });
});
$(".myTransportFeeBtn").click(function() {
    $("span[id$='_error']").html("");
    $('#transport_amount').val("");
    $('#transport_amount_discount').val("0");
    $('#transport_amount_fine').val("0");
    var student_session_id = $(this).data("student-session-id");
    $('.transport_fees_title').html("<b>Upload Document</b>");
    $('#transport_student_session_id').val(student_session_id);
    $('#myTransportFeesModal').modal({
        backdrop: 'static',
        keyboard: false,
        show: true

    });
});
</script>
<!-- <div class="modal fade" id="myTimelineModal" role="dialog">
    <div class="modal-dialog modal-sm400">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title transport_fees_title"></h4>
            </div>
            <div class="">
                <div class="">


                    <form id="timelineform" name="timelineform" method="post" enctype="multipart/form-data">
                        <div class="modal-body pt0 pb0">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div id='timeline_hide_show' class="row">
                                <input type="hidden" name="student_id" value="<?php echo $student["id"] ?>"
                                    id="student_id">

                                <div class=" col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('title'); ?></label><small
                                            class="req"> *</small>
                                        <input id="timeline_title" name="timeline_title" placeholder="" type="text"
                                            class="form-control" />
                                        <span class="text-danger"><?php echo form_error('timeline_title'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('date'); ?></label><small
                                            class="req"> *</small>
                                        <input id="timeline_date"
                                            value="<?php echo set_value('timeline_date', date($this->customlib->getSchoolDateFormat())); ?>"
                                            name="timeline_date" placeholder="" type="text" class="form-control" />
                                        <span class="text-danger"><?php echo form_error('timeline_date'); ?></span>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('description'); ?></label>
                                        <textarea id="timeline_desc" name="timeline_desc" placeholder=""
                                            class="form-control"></textarea>
                                        <span class="text-danger"><?php echo form_error('description'); ?></span>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('attach_document'); ?></label>
                                        <div class=""><input id="timeline_doc_id" name="timeline_doc" placeholder=""
                                                type="file" class="filestyle form-control" data-height="40"
                                                value="<?php echo set_value('timeline_doc'); ?>" />
                                            <span class="text-danger"><?php echo form_error('timeline_doc'); ?></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="labeltopmb0"><?php echo $this->lang->line('visible'); ?></label>
                                        <input id="visible_check" checked="checked" name="visible_check" value="yes"
                                            placeholder="" type="checkbox" />

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit"
                                class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                            <button type="reset" id="reset" style="display: none"
                                class="btn btn-info pull-right">Reset</button>
                        </div>


                    </form>

                </div>
            </div>
        </div>
    </div>
</div> -->

<div class="modal fade" id="myTransportFeesModal" role="dialog">
    <div class="modal-dialog modal-sm400">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center transport_fees_title"></h4>
            </div>
            <div class="">
                <div class="">
                    <div class="">
                        <input type="hidden" class="form-control" id="transport_student_session_id" value="0"
                            readonly="readonly" />
                        <form id="form1" action="<?php echo site_url('student/create_doc') ?>" id="employeeform"
                            name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data"
                            onsubmit="disableButton(this)">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="modal-body pt0 pb0">
                                <div id='upload_documents_hide_show'>
                                    <input type="hidden" name="student_id" value="<?php echo $student_doc_id; ?>"
                                        id="student_id">
                                    <h4><?php echo $this->lang->line('upload_documents1'); ?></h4>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('title'); ?><small
                                                class="req"> *</small></label>
                                        <input id="first_title" name="first_title" placeholder="" type="text"
                                            class="form-control" value="<?php echo set_value('first_title'); ?>" />
                                        <span class="text-danger"><?php echo form_error('first_title'); ?></span>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('documents'); ?><small
                                                class="req"> *</small></label>
                                        <div class=""><input id="first_doc_id" name="first_doc" placeholder=""
                                                type="file" class="filestyle form-control" data-height="40"
                                                value="<?php echo set_value('first_doc'); ?>" />
                                            <span class="text-danger"><?php echo form_error('first_doc'); ?></span>
                                        </div>
                                    </div>


                                </div>
                            </div>
                            <div class="modal-footer" style="clear:both">
                                <!-- <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php //echo $this->lang->line('cancel');    
                                ?></button> -->
                                <button type="submit" id=""
                                    class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="scheduleModal" class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title_logindetail"></h4>
            </div>
            <div class="modal-body_logindetail">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default"
                    data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="disable_modal" tabindex="-1" role="dialog" aria-labelledby="evaluation"
    style="padding-left: 0 !important">
    <div class="modal-dialog " role="document">
        <div class="modal-content modal-media-content">
            <div class="modal-header modal-media-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="box-title"><?php echo $this->lang->line('disable') . " " . $this->lang->line('student') ?>
                </h4>
            </div>
            <form role="form" id="disable_form" method="post" enctype="multipart/form-data" action="">

                <div class="modal-body pt0 pb0">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 paddlr">
                            <div class="row">

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="pwd"><?php echo $this->lang->line('reason'); ?></label><small
                                            class="req"> *</small>
                                        <input type="hidden" name="student_id" id="disstudent_id">
                                        <select class="form-control" name="reason" id="reason">
                                            <option value=""><?php echo $this->lang->line('select') ?></option>
                                            <?php

                                            foreach ($reason as $value) {
                                                ?>
                                            <option value="<?php echo $value['id'] ?>"><?php echo $value['reason'] ?>
                                            </option>
                                            <?php
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="pwd">Date of issue of certificate</label>
                                        <input name="disable_date" class="form-control date"
                                            value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"
                                            type="text" />

                                    </div>
                                </div>
                                <div class="col-sm-12 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="apply_for_tc">Date of application for
                                            certificate *</label>
                                        <input name="apply_for_tc" class="form-control date"
                                            value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"
                                            type="text" />

                                    </div>
                                </div>
                                <div class="col-sm-12 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="leaving_reason">Reason for leaving the
                                            school *</label>
                                        <select class="form-control" name="leaving_reason_type">
                                            <option value="Transfer">Transfer</option>
                                            <option value="Personal">Personal</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 leaving_reason_note hide">
                                    <div class="form-group">
                                        <label for="leaving_reason">Other Reason *</label>
                                        <textarea type="hidden" name="dis_note" class="form-control">Transfer</textarea>
                                    </div>
                                </div>
                                <div class="col-sm-12 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="last_exam_taken">School/Board Annual examination
                                            last taken with result *</label>
                                        <!-- <input name="last_exam_taken" class="form-control" maxlength="250" /> -->
                                        <div class="col-sm-7">
                                            <div class="form-group">
                                                <select name="last_exam_taken_class" class="form-control">
                                                    <?php foreach ($last_two_sessions as $last_two_session): ?>
                                                    <option value="<?php echo $last_two_session->class ?>">
                                                        <?php echo $last_two_session->class ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-5">
                                            <div class="form-group">
                                                <select name="last_exam_taken_class_status" class="form-control">
                                                    <option value="Pass">Pass</option>
                                                    <option value="Fail">Fail</option>
                                                    <option value="NA">NA</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="paid_school_due">Month upto which pupil has paid
                                            school dues *</label>
                                        <input name="paid_school_due" class="form-control" maxlength="250" />
                                    </div>
                                </div>
                                <div class="col-sm-12 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="paid_school_due">Class in which the pupil last
                                            studied *</label>
                                        <select name="last_studied_class" class="form-control">
                                            <?php foreach ($last_two_sessions as $last_two_session): ?>
                                            <option value="<?php echo $last_two_session->class ?>"
                                                data-present="<?php echo $last_two_session->total_present_days ?>"
                                                data-working="<?php echo $last_two_session->total_working_days ?>">
                                                <?php echo $last_two_session->class ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="total_working_days">Total No. of working
                                            days *</label>
                                        <!--	                                    --><?php //echo $last_two_sessions[1]->total_working_days ?? 0; ?>
                                        <input name="total_working_days" class="form-control"
                                            value="<?php echo $last_two_sessions[1]->total_working_days ?? 0; ?>" />
                                    </div>
                                </div>
                                <div class="col-sm-12 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="total_present_days">Total No. of working days
                                            Present *</label>
                                        <!--	                                    --><?php //echo $last_two_sessions[1]->total_present_days ?? 0; ?>
                                        <input name="total_present_days" class="form-control"
                                            value="<?php echo $last_two_sessions[1]->total_present_days ?? 0; ?>" />
                                    </div>
                                </div>
                                <div class="col-sm-5 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="previous_class">Previous Class *</label>
                                        <select name="previous_class" class="form-control">
                                            <?php foreach ($last_two_sessions as $key => $last_two_session):
                                                ?>
                                            <option value="<?php echo $last_two_session->class ?>"
                                                data-present="<?php echo $last_two_session->total_present_days ?>"
                                                data-working="<?php echo $last_two_session->total_working_days ?>">
                                                <?php echo $last_two_session->class ?>
                                            </option>
                                            <?php
                                            endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-7 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="is_student_pass">Weather qualified for promotion
                                            to higher class *</label>
                                        <select name="is_student_pass" class="form-control">
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                            <option value="NA">NA</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 applicable_for_tc hide">
                                    <div class="form-group">
                                        <label for="games_play">Games played or extra
                                            curricular activities in which the pupil usually took part *</label>
                                        <?php foreach ($random_game_arr as $random_game):
                                            ?>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="games_play[]"
                                                value="<?php echo $random_game ?>"><?php echo $random_game ?>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="leaving_reason">Remarks </label>
                                        <select class="form-control" name="remark_type">
                                            <option value="Tc has been issued on the request of the parent">Tc has been
                                                issued on the request of the parent</option>
                                            <option value="12th Passed">12th Passed</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 remark_type_note hide">
                                    <div class="form-group">
                                        <label for="note">Remarks</label>
                                        <textarea name="note" class="form-control remark_type_note_textarea">Tc has been
                                                issued on the request of the parent</textarea>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="student_balance" value="<?php echo $total_balance_amount; ?>">

                        </div>
                    </div>
                </div>


                <div class="box-footer">

                    <div class="pull-right paddA10">
                        <?php if ($need_aproval == '1'): ?>
                        <button type="submit" class="btn btn-info pull-right"
                            data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please wait" value="">
                            <?php echo $this->lang->line('save'); ?>
                        </button>
                        <?php elseif ($need_aproval == '0'): ?>
                        <button type="button" class="btn btn-success pull-right admin_approval_send" data-type="disable"
                            data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please wait" value="">
                            <i class='fa fa-check-circle'></i> <span>Admin Approval</span>
                        </button>
                        <?php elseif ($need_aproval == '3'): ?>
                        <span class="btn cfees btn btn-primary">
                            <i class='fa fa-check-circle'></i> <span>Waiting for admin approval</span>
                        </span>
                        <?php endif; ?>
                    </div>
            </form>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="descModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Full Description</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body" id="full_desc_here"></div>

        </div>
    </div>
</div>

<!-- Webcam Modal -->
<div id="cameraModal" style="
    display:none;
    position: fixed;
    top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.7);
    justify-content: center;
    align-items: center;
    z-index: 9999;
">
    <div style="background:white; padding:20px; border-radius:10px; text-align:center;">
        <video id="cameraVideo" autoplay playsinline style="width:300px; border-radius:10px;"></video><br><br>

        <button id="capturePhoto">Capture</button>
        <button id="closeCameraModal">Close</button>

        <canvas id="cameraCanvas" width="300" height="250" style="display:none;"></canvas>
    </div>
</div>
<div class="modal fade" id="cautionModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h2 class="modal-title">Caution Fee Details</h2>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>


            <div class="qr-modal-body">

                <h4>Student Refund / Bank Details</h>
                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Student:</strong> <span id="student_name">—</span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Class:</strong> <span id="student_class">—</span></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Caution Fee:</strong> <span id="caution_amount">—</span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Caution Paid:</strong> <span id="caution_deposit">—</span></p>
                        </div>
                    </div>

                    <hr>

                    <p><strong>Bank Name:</strong> <span id="bank_name"></span></p>
                    <p><strong>Account Number:</strong> <span id="bank_account_number"></span></p>
                    <p><strong>IFSC Code:</strong> <span id="ifsc"></span></p>
                    <p><strong>Account Holder Name:</strong> <span id="account_holder_name"></span></p>


                    <div class="form-group mt-2">
                        <label><strong>Refund Mode</strong></label>
                        <select id="refund_mode" class="form-control">
                            <option value="">Select Mode</option>
                            <option value="online">Online</option>
                            <option value="cash">Cash</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>

                    <div id="online_fields" style="display:none;">
                        <div class="form-group" style="margin-top:15px">
                            <label for="upi"><strong>UPI ID </strong></label>
                            <input type="text" id="upi" class="form-control" placeholder="e.g. user@upi" required>
                            <span id="error" class="error-text"></span>
                        </div>

                        <div class="form-group mt-2">
                            <label for="amount"><strong>Amount To Refund (optional)</strong></label>
                            <input type="text" id="amount" class="form-control" placeholder="Enter amount">
                        </div>
                    </div>



                    <button id="generateQR" class="btn btn-primary btn-block">Generate QR Code</button>

                    <div id="qrResult">

                    </div>
            </div>
            <div>
                <button type="button" class="btn btn-primary" id="submit-btn" onclick="openRefundModal()">Save</button>

            </div>
        </div>

        <!-- Refund Method Modal -->
        <div class="modal fade" id="refundMethodModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Select Refund Method</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <label class="d-block">
                            <input type="radio" name="refundType" value="online"> Online Refund
                        </label>
                        <label class="d-block mt-2">
                            <input type="radio" name="refundType" value="offline"> Offline (Cheque) Refund
                        </label>

                        <button class="btn btn-primary" onclick="nextRefundStep()">Next</button>
                        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>

                </div>
            </div>
        </div>


        <!-- Online Refund Modal -->
        <div class="modal fade" id="onlineRefundModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Online Refund Details</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Account Number</label>
                            <input type="text" class="form-control" id="online_account_number">
                        </div>

                        <div class="form-group">
                            <label>IFSC Code</label>
                            <input type="text" class="form-control" id="online_ifsc">
                        </div>
                        <div class="form-group">
                            <label>Transaction Number</label>
                            <input type="text" class="form-control" id="transaction_number">
                        </div>
                        <div class="form-group">
                            <label>Father Number</label>
                            <input type="text" class="form-control" id="father_phone_number">
                        </div>
                        <div class="form-group">
                            <label>Refund Amount</label>
                            <input type="text" class="form-control" id="refund_amount">
                        </div>
                        <input type="text" id="fees_groups_fee_type">
                        <input type="text" id="stu_fee_master_id">
                        <input type="text" id="student_id1">
                        <input type="text" id="student_session_id">

                        <div class="form-group">
                            <label>Refund Amount</label>
                            <input type="number" class="form-control" id="online_amount">
                        </div>
                        <button class="btn btn-success" id="online_refund">Process Online Refund</button>
                    </div>



                </div>
            </div>
        </div>

        <!-- Offline Refund Modal -->
        <div class="modal fade" id="offlineRefundModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Offline (Cheque) Refund</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <form action="">

                            <div class="form-group">
                                <label>Cheque Number</label>
                                <input type="text" class="form-control" id="cheque_number">
                            </div>

                            <div class="form-group">
                                <label>Cheque Date</label>
                                <input type="date" class="form-control" id="cheque_date">
                            </div>
                            <input type="text" id="fees_groups_fee_type2">
                            <input type="text" id="stu_fee_master_id2">
                            <input type="text" id="student_id2">
                            <input type="text" id="student_session_id2">
                            <input type="text" id="refund_type1">

                            <div class="form-group">
                                <label>Refund Amount</label>
                                <input type="number" class="form-control" id="cheque_amount">
                            </div>
                            <button class="btn btn-primary" id="cheque_refund">Save Cheque Refund</button>
                        </form>
                    </div>



                </div>
            </div>
        </div>
    </div>
</div>



<script type="text/javascript">
$(document).ready(function(e) {

    // $(document).on('change', '#disable_modal [name="reason"]', function () {
    //     $('.applicable_for_tc').addClass('hide');
    //     if ($(this).val() == '1') {

    //         $('.applicable_for_tc').removeClass('hide');
    //     }
    // });
    $(document).on('change', '#disable_modal [name="reason"]', function() {
        $('.applicable_for_tc').addClass('hide');

        let balance = parseFloat($("#student_balance").val());

        if ($(this).val() == '1') {
            if (balance === 0) {
                $('.applicable_for_tc').removeClass('hide'); // show TC section
            } else {
                alert("Cannot generate TC: Pending fees exist (₹" + balance.toFixed(2) + ")");
                $('#reason').val('');

            }
        }
    });

    $(document).on('change', '#disable_modal [name="leaving_reason_type"]', function() {
        $('.leaving_reason_note').addClass('hide');
        if ($(this).val() == 'other') {
            $('.leaving_reason_note').removeClass('hide');
        }
        $('[name="dis_note"]').val($(this).val());
    });
    $(document).on('change', '#disable_modal [name="remark_type"]', function() {
        $('.remark_type_note').addClass('hide');
        if ($(this).val() == 'other') {
            $('.remark_type_note').removeClass('hide');
        }
        $('.remark_type_note_textarea').val($(this).val());
    });
    $(document).on('change', '[name="last_studied_class"]', function() {
        var workingday = $('[name="last_studied_class"] :selected').attr('data-working');
        var presentday = $('[name="last_studied_class"] :selected').attr('data-present');
        $('[name="total_working_days"]').val(workingday);
        $('[name="total_present_days"]').val(presentday);
    });

    $("#timelineform").on('submit', (function(e) {
        var student_id = $("#student_id").val();

        e.preventDefault();
        $.ajax({
            url: "<?php echo site_url("admin/timeline/add") ?>",
            type: "POST",
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            success: function(data) {

                if (data.status == "fail") {

                    var message = "";
                    $.each(data.error, function(index, value) {

                        message += value;
                    });
                    errorMsg(message);
                } else {

                    successMsg(data.message);

                    $.ajax({
                        url: '<?php echo base_url(); ?>admin/timeline/student_timeline/' +
                            student_id,
                        success: function(res) {
                            $('#timeline_list').html(res);

                            $('#myTimelineModal').modal('toggle');
                        },
                        error: function() {
                            alert("Fail")
                        }
                    });
                    window.location.reload(true);
                }

            },
            error: function(e) {
                alert("Fail");
                console.log(e);
            }
        });


    }));

//     $(document).on('click', '.admin_approval_send', function(e) {
//         e.preventDefault();
//         var $this = $(e.target).closest('.admin_approval_send');
//         var dataarr = {
//             type: $this.attr('data-type'),
//             student_id: $('#disstudent_id').val()
//         };

//         $.ajax({
//             type: "POST",
//             url: '<?php echo site_url("student/sendAdminForApproval") ?>',
//             dataType: 'JSON',
//             data: dataarr,
//             beforeSend: function() {
//                 $this.attr('disabled', true);
//                 $this.find('i').addClass('fa-circle-o-notch fa-spin').removeClass(
//                     'fa-check-circle');
//             },
//             success: function(response) {
//                 if (response.status == "fail") {
//                     errorMsg(response.msg);
//                 } else {
//                     successMsg(response.msg);
//                     if (response.disable_approval_msg) {
//                         $('.admin_approval_send[data-type="disable"]').find('span').html(
//                             response.disable_approval_msg);
//                         $('.admin_approval_send[data-type="disable"]').removeClass('cfees')
//                             .addClass('btn-info');
//                     }
//                 }
//                 $this.attr('disabled', false);
//                 $this.find('i').removeClass('fa-circle-o-notch fa-spin').addClass(
//                     'fa-check-circle');
//             },
//             error: function(xhr) { // if error occured
//                 $this.attr('disabled', false);
//                 $this.find('i').removeClass('fa-circle-o-notch fa-spin').addClass(
//                     'fa-check-circle');
//             },
//             complete: function() {
//                 $this.attr('disabled', false);
//                 $this.find('i').removeClass('fa-circle-o-notch fa-spin').addClass(
//                     'fa-check-circle');
//             },
//         });

//     });
// });

$(document).on('click', '.admin_approval_send', function (e) {
            e.preventDefault();

            var $this = $(this);

            // ✅ get form
            var form = $('#disable_form')[0];

            if (!form) {
                console.error('Form not found');
                return;
            }

            var formData = new FormData(form);

            // ✅ append extra fields
            formData.append('type', $this.attr('data-type'));
            formData.append('student_id', $('#disstudent_id').val());

            // ✅ DEBUG (important)
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }

            $.ajax({
                type: "POST",
                url: '<?php echo site_url("student/sendAdminForApproval") ?>',

                data: formData,

                processData: false,   // ✅ FIX
                contentType: false,   // ✅ FIX

                dataType: 'JSON',

                beforeSend: function () {
                    $this.attr('disabled', true);
                    $this.find('i')
                        .addClass('fa-circle-o-notch fa-spin')
                        .removeClass('fa-check-circle');
                },

                success: function (response) {
                    console.log(response);

                    if (response.status == "fail") {
                        errorMsg(response.msg);
                    } else {
                        successMsg(response.msg);
                    }
                },

                error: function (xhr) {
                    console.log('ERROR:', xhr.responseText);
                },

                complete: function () {
                    $this.attr('disabled', false);
                    $this.find('i')
                        .removeClass('fa-circle-o-notch fa-spin')
                        .addClass('fa-check-circle');
                }
            });
        });
    });

$('#refund_mode').on('change', function() {
    let mode = $(this).val();

    if (mode === 'online') {
        $('#online_fields').show();
    } else {
        $('#online_fields').hide();
        $('#upi').val('');
        $('#amount').val('');
        $('#error').text('');
    }
});

$(document).on('click', '#online_refund', function(e) {
    e.preventDefault();
    // alert('hii');
    var formData = {
        transaction_id: $('#transaction_number').val(),
        father_phone_number: $('#father_phone_number').val(),
        fees_groups_fee_type: $("#fees_groups_fee_type").val(),
        stu_fee_master_id: $("#stu_fee_master_id").val(),
        student_id: $("#student_id1").val(),
        student_session_id: $("#student_session_id").val(),
        refund_amount: $("#refund_amount").val(),
        account_number: $("#online_account_number").val()


    };

    $.ajax({
        url: base_url + "student/saveOnlineRefund", // <-- controller URL
        type: "POST",
        data: formData,
        dataType: "json",

        success: function(response) {
            if (response.status == true) {
                alert("Cheque Refund Saved Successfully!");
                location.reload();
            } else {
                alert("Error: " + response.message);
            }
        },

        error: function() {
            alert("Something went wrong!");
        }
    });
});


$(document).on('click', '#cheque_refund', function(e) {
    e.preventDefault();

    var formData = {
        cheque_number: $("#cheque_number").val(),
        cheque_date: $("#cheque_date").val(),
        fees_groups_fee_type: $("#fees_groups_fee_type2").val(),
        stu_fee_master_id: $("#stu_fee_master_id2").val(),
        student_id: $("#student_id2").val(),
        student_session_id: $("#student_session_id2").val(),
        refund_amount: $("#cheque_amount").val(),
        refund_type: $("#refund_type1").val()

    };

    $.ajax({
        url: base_url + "student/saveChequeRefund", // <-- controller URL
        type: "POST",
        data: formData,
        dataType: "json",

        success: function(response) {
            if (response.status == true) {
                alert("Cheque Refund Saved Successfully!");
                location.reload();
            } else {
                alert("Error: " + response.message);
            }
        },

        error: function() {
            alert("Something went wrong!");
        }
    });
});



function openRefundModal() {
    $("#refundMethodModal").modal("show");
}

function nextRefundStep() {
    let type = document.querySelector('input[name="refundType"]:checked');

    if (!type) {
        alert("Please select a refund method.");
        return;
    }

    $("#refundMethodModal").modal("hide");

    if (type.value === "online") {
        $("#onlineRefundModal").modal("show");
    } else {
        $("#offlineRefundModal").modal("show");
    }
}




document.getElementById('generateQR').addEventListener('click', function() {

    var upi_id = document.getElementById('upi').value.trim();
    var holder = document.getElementById('account_holder_name').innerText.trim();
    var amount = document.getElementById('amount').value.trim();
    if (!upi_id) {
        //   alert("UPI ID missing!");
        $('#error').text('upi is missing');
        return;
    }

    var qrText = "upi://pay?pa=" + upi_id + "&pn=" + holder + "&cu=INR";
    if (amount) {
        // Make sure amount is numeric and valid
        qrText += "&am=" + parseFloat(amount).toFixed(2);
    }

    document.getElementById('qrResult').innerHTML = '';

    new QRCode(document.getElementById('qrResult'), {
        text: qrText,
        width: 300,
        height: 300,
        correctLevel: QRCode.CorrectLevel.H
    });
});


$('#confirmRefundBtn').off('click').on('click', function() {
    var postData = {
        student_id: $('#student_id').val(),
        payment_id: $('#payment_id').text() || '', // maybe hidden input in modal
        refund_amount: $('#amount').val(),
        account_no: $('#bank_account_number').text(),
        ifsc: $('#ifsc').text(),
        holder_name: $('#account_holder_name').text()
    };
    console.log(postData);

    $.ajax({
        url: "<?php echo site_url('admin/approval/process_refund_payout') ?>",
        type: "POST",
        data: postData,
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                alert('Refund/Payout initiated: ' + res.method + ' — Ref ID: ' + (res.refund_id ||
                    res.payout_id));
                // Optionally reload list / close modal
                location.reload();
            } else {
                alert('Error: ' + res.message);
            }
        },
        error: function() {
            alert('Error in refund request. Try again.');
        }
    });
});


function delete_timeline(id) {

    var student_id = $("#student_id").val();
    if (confirm('<?php echo $this->lang->line("delete_confirm") ?>')) {

        $.ajax({
            url: '<?php echo base_url(); ?>admin/timeline/delete_timeline/' + id,
            success: function(res) {
                $.ajax({
                    url: '<?php echo base_url(); ?>admin/timeline/student_timeline/' + student_id,
                    success: function(res) {
                        $('#timeline_list').html(res);

                    },
                    error: function() {
                        alert("Fail")
                    }
                });

            },
            error: function() {
                alert("Fail")
            }
        });
    }

}

function disable_student(id) {
    if (confirm("Are you sure you want to disable this record.")) {
        $('#disstudent_id').val(id);
        $('#disable_modal').modal('show');
    }
}


$("#disable_form").on('submit', (function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    formData.append('student_id', $('#student_id').val());

    $.ajax({
        url: "<?php echo site_url("student/disable_reason") ?>",
        type: "POST",
        data: formData,
        dataType: 'json',
        contentType: false,
        cache: false,
        processData: false,
        // beforeSend: function () {
        //     $this.button('loading');

        // },
        success: function(data) {
            console.log(data);

            if (data.status === 'success') {

                // Fill modal data
                $("#student_name").text(data.student_name);
                $("#student_class").text(data.class);
                $("#caution_amount").text(data.caution_amount);
                $("#caution_deposit").text(data.caution_deposit);
                $("#father_name").text(data.father_name);
                $("#bank_name").text(data.bank_name);
                $("#bank_account_number").text(data.bank_account_number);
                $("#ifsc").text(data.ifsc_code);
                $("#father_phone").text(data.phone);
                $("#account_holder_name").text(data.account_holder_name);
                $("#payment_id").text(data.payment_id);
                // Fill hidden fields required for payout
                $("#student_id").val(data.student_id);
                $("#upi_id").text(data.upi);
                $("#cautionModal").modal("show");

            } else if (data.status === 'not_paid') {
                alert(data.message);
            } else if (data.status === 'fail') {
                // Show validation errors
                console.log(data.error);
            }


            // if (res.status == "fail") {

            //     var message = "";
            //     $.each(res.error, function (index, value) {

            //         message += value;
            //     });
            //     errorMsg(message);

            // } else {
            //     if (res.status === 'due') {
            //         $('#disable_modal').modal('hide');
            //         var message = "";
            //         $.each(res.error, function (index, value) {

            //             message += value;
            //         });
            //         errorMsg(message);
            //     } else {
            //         successMsg(res.message);

            //         window.location.reload(true);
            //     }

            // }
        },
        error: function(xhr) { // if error occured
            alert("Error occured.please try again");
            $this.button('reset');
        },
        // complete: function () {
        //     $this.button('reset');
        // }

    });
}));

function disable(id) {


    if (confirm("Are you sure you want to disable this record.")) {
        var student_id = '<?php echo $student["id"] ?>';
        $.ajax({
            type: "post",
            url: base_url + "student/getUserLoginDetails",
            data: {
                'student_id': student_id
            },
            dataType: "json",
            success: function(response) {
                var userid = response.id;
                changeStatus(userid, 'no', 'student');

            }
        });

    } else {
        return false;
    }

}

function checkForEnable(obj) {
    var $this = $(obj);
    var id = $this.data('id');
    var dataarr = {
        type: 'enable',
        student_id: id
    };

    $.ajax({
        type: "POST",
        url: '<?php echo site_url("student/sendAdminForApproval") ?>',
        dataType: 'JSON',
        data: dataarr,
        beforeSend: function() {
            $this.attr('disabled', true);
            $this.find('i').addClass('fa-circle-o-notch fa-spin').removeClass('fa-thumbs-o-up');
        },
        success: function(response) {
            if (response.status == "fail") {
                errorMsg(response.msg);
            } else {
                successMsg(response.msg);
                if (response.is_type) {
                    enable(id);
                }
            }
            $this.attr('disabled', false);
            $this.find('i').removeClass('fa-circle-o-notch fa-spin').addClass('fa-thumbs-o-up');
        },
        error: function(xhr) { // if error occured
            $this.attr('disabled', false);
            $this.find('i').removeClass('fa-circle-o-notch fa-spin').addClass('fa-thumbs-o-up');
        },
        complete: function() {
            $this.attr('disabled', false);
            $this.find('i').removeClass('fa-circle-o-notch fa-spin').addClass('fa-thumbs-o-up');
        },
    });
}

function enable(id, status, role) {
    if (confirm(
            "<?php echo $this->lang->line('are_you_sure') . ' ' . $this->lang->line('you_want_to_enable_this_record'); ?>"
        )) {
        var student_id = '<?php echo $student["id"] ?>';

        $.ajax({
            type: "post",
            url: base_url + "student/getUserLoginDetails",
            data: {
                'student_id': student_id
            },
            dataType: "json",
            success: function(response) {

                var userid = response.id;



                changeStatus(userid, 'yes', 'student');


            }
        });

        $.ajax({
            type: "post",
            url: base_url + "student/enablestudent/" + student_id,
            data: {
                'student_id': student_id
            },
            dataType: "json",
            success: function(data) {

                window.location.reload(true);

            }
        });



    } else {
        return false;
    }

}

function changeStatus(rowid, status = 'no', role = 'student') {


    var base_url = '<?php echo base_url() ?>';

    $.ajax({
        type: "POST",
        url: base_url + "admin/users/changeStatus",
        data: {
            'id': rowid,
            'status': status,
            'role': role
        },
        dataType: "json",
        success: function(data) {
            successMsg(data.msg);
        }
    });
}
$(document).ready(function() {
    $.extend($.fn.dataTable.defaults, {
        searching: false,
        ordering: false,
        paging: false,
        bSort: false,
        info: false
    });
});

function send_password() {
    var base_url = '<?php echo base_url() ?>';
    var student_id = '<?php echo $student['id']; ?>';
    var username = '<?php echo $student['username']; ?>';
    var password = '<?php echo $student['password']; ?>';
    var contact_no = '<?php echo $student['mobileno']; ?>';
    var email = '<?php echo $student['email']; ?>';
    //alert(student_id);
    $.ajax({
        type: "post",
        url: base_url + "student/sendpassword",
        data: {
            student_id: student_id,
            username: username,
            password: password,
            contact_no: contact_no,
            email: email
        },
        // dataType: "json",
        success: function(response) {
            successMsg('<?php echo $this->lang->line('message_successfully_sent'); ?>');
        }
    });

}

function send_parent_password() {
    var base_url = '<?php echo base_url() ?>';
    var student_id = '<?php echo $student['id']; ?>';
    var username = '<?php echo $guardian_credential['username']; ?>';
    var password = '<?php echo $guardian_credential['password']; ?>';
    var contact_no = '<?php echo $student['guardian_phone']; ?>';
    var email = '<?php echo $student['guardian_email']; ?>';
    //alert(student_id);
    $.ajax({
        type: "post",
        url: base_url + "student/send_parent_password",
        data: {
            student_id: student_id,
            username: username,
            password: password,
            contact_no: contact_no,
            email: email
        },
        // dataType: "json",
        success: function(response) {
            successMsg('<?php echo $this->lang->line('message_successfully_sent'); ?>');
        }
    });
}


$(document).on('click', '.schedule_modal', function() {
    $('.modal-title_logindetail').html("");
    $('.modal-title_logindetail').html("<?php echo $this->lang->line('login_details'); ?>");
    var base_url = '<?php echo base_url() ?>';
    var student_id = '<?php echo $student["id"] ?>';
    var student_first_name = '<?php echo $student["firstname"] ?>';
    var student_last_name = '<?php echo $student["lastname"] ?>';
    $.ajax({
        type: "post",
        url: base_url + "student/getlogindetail",
        data: {
            'student_id': student_id
        },
        dataType: "json",
        success: function(response) {
            var data = "";
            data += '<div class="col-md-12">';
            data += '<div class="table-responsive">';
            data += '<p class="lead text text-center">' + student_first_name + ' ' +
                student_last_name + '</p>';
            data += '<table class="table table-hover">';
            data += '<thead>';
            data += '<tr>';
            data += '<th>' + "<?php echo $this->lang->line('user_type'); ?>" + '</th>';
            data += '<th class="text text-center">' +
                "<?php echo $this->lang->line('username'); ?>" + '</th>';
            data += '<th class="text text-center">' +
                "<?php echo $this->lang->line('password'); ?>" + '</th>';
            data += '</tr>';
            data += '</thead>';
            data += '<tbody>';
            $.each(response, function(i, obj) {
                data += '<tr>';
                data += '<td><b>' + firstToUpperCase(obj.role) + '</b></td>';
                data += '<input type=hidden name=userid id=userid value=' + obj.id + '>';
                data += '<td class="text text-center">' + obj.username + '</td> ';
                data += '<td class="text text-center">' + obj.password + '</td> ';
                data += '</tr>';
            });
            data += '</tbody>';
            data += '</table>';
            data += '<b class="lead text text-danger" style="font-size:14px;"> ' +
                "<?php echo $this->lang->line('login_url'); ?>" + ': ' + base_url +
                'site/userlogin</b>';
            data += '</div>  ';
            data += '</div>  ';
            $('.modal-body_logindetail').html(data);
            $("#scheduleModal").modal('show');
        }
    });
});

function firstToUpperCase(str) {
    return str.substr(0, 1).toUpperCase() + str.substr(1);
}

$(document).ready(function() {
    getExamResult();
    $('.detail_popover').popover({
        placement: 'right',
        title: '',
        trigger: 'hover',
        container: 'body',
        html: true,
        content: function() {
            return $(this).closest('td').find('.fee_detail_popover').html();
        }
    });
    var date_format =
        '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';

    $("#timeline_date").datepicker({
        format: date_format,
        autoclose: true

    });
});

function getExamResult(student_session_id) {
    if (student_session_id != "") {
        $('.examgroup_result').html("");


        $.ajax({
            type: "POST",
            url: baseurl + "admin/examresult/getStudentCurrentResult",
            data: {
                'student_session_id': 17
            },
            dataType: "JSON",
            beforeSend: function() {

            },
            success: function(data) {


                $('.examgroup_result').html(data.result);
            },
            complete: function() {

            }
        });
    }
}
</script>

<script type="text/javascript">
$(document).on('change', '#exam_group_id', function() {
    var exam_group_id = $(this).val();
    if (exam_group_id != "") {
        $('#exam_id').html("");

        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $.ajax({
            type: "POST",
            url: baseurl + "admin/examgroup/getExamsByExamGroup",
            data: {
                'exam_group_id': exam_group_id
            },
            dataType: "JSON",
            beforeSend: function() {
                $('#exam_id').addClass('dropdownloading');
            },
            success: function(data) {
                console.log(data);
                $.each(data.result, function(i, obj) {

                    div_data += "<option value=" + obj.id + ">" + obj.exam + "</option>";
                });
                $('#exam_id').append(div_data);
            },
            complete: function() {
                $('#exam_id').removeClass('dropdownloading');
            }
        });
    }
});

// this is the id of the form
$("form#form_examgroup").submit(function(e) {

    e.preventDefault(); // avoid to execute the actual submit of the form.

    var form = $(this);
    var url = form.attr('action');
    var submit_button = $("button[type=submit]");
    $.ajax({
        type: "POST",
        url: url,
        dataType: 'JSON',
        data: form.serialize(), // serializes the form's elements.
        beforeSend: function() {
            submit_button.button('loading');
        },
        success: function(data) {

            $('.examgroup_result').html(data.result);
        },
        error: function(xhr) { // if error occured
            alert("Error occured.please try again");
            submit_button.button('reset');
        },
        complete: function() {
            submit_button.button('reset');
        }
    });


});
$(document).ready(function(e) {

    $("#form1").on('submit', (function(e) {

        e.preventDefault();
        $.ajax({
            url: "<?php echo site_url("student/create_doc") ?>",
            type: "POST",
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            success: function(res) {

                if (res.status == "fail") {

                    var message = "";
                    $.each(res.error, function(index, value) {

                        message += value;
                    });
                    errorMsg(message);

                } else {

                    successMsg(res.message);

                    window.location.reload(true);
                }
            }
        });

    }));

});

function disableButton(form) {
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerText = "Submitting...";
}


function showFullDescription(id) {
    var fullText = document.getElementById('desc_short_' + id).innerText;

    $('#full_desc_here').text(fullText);
    $('#descModal').modal('show');
}
</script>