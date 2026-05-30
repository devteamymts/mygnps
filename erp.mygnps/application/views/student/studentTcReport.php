<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-line-chart"></i> <?php echo $this->lang->line('reports'); ?> <small>
                <?php echo $this->lang->line('filter_by_name1'); ?></small>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_studentinformation'); ?>
        <div class="row">
            <div class="col-md-12">

                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form role="form" action="<?php echo site_url('student/studenttcreport') ?>" method="post"
                            class="">
                            <div class="row">

                                <?php echo $this->customlib->getCSRF(); ?>
                                <div class="col-sm-6 col-md-3">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?></label><small class="req">
                                        </small>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="all"
                                                <?php if (set_value('class_id') == 'all') echo "selected=selected" ?>>
                                                All</option>
                                            <?php
                                            foreach ($classlist as $class) {
                                            ?>
                                            <option value="<?php echo $class['id'] ?>"
                                                <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>>
                                                <?php echo $class['class'] ?></option>
                                            <?php
                                                $count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('section'); ?></label>
                                        <select id="section_id" name="section_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>

                                <?php if ($sch_setting->category) { ?>
                                <div class="col-sm-3 col-md-2">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('category'); ?></label>
                                        <select id="category_id" name="category_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                                foreach ($categorylist as $category) {
                                                ?>
                                            <option value="<?php echo $category['id'] ?>"
                                                <?php if (set_value('category_id') == $category['id']) echo "selected=selected"; ?>>
                                                <?php echo $category['category'] ?></option>
                                            <?php
                                                    $count++;
                                                }
                                                ?>
                                        </select>
                                    </div>
                                </div>
                                <?php } ?>
                                <div class="col-sm-3 col-md-2">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('gender'); ?></label>
                                        <select class="form-control" name="gender">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($genderList as $key => $value) {
                                            ?>
                                            <option value="<?php echo $key; ?>"
                                                <?php if (set_value('gender') == $key) echo "selected"; ?>>
                                                <?php echo $value; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <?php if ($sch_setting->rte) { ?>
                                <div class="col-sm-3 col-md-2">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('rte'); ?></label>
                                        <select id="rte" name="rte" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                                foreach ($RTEstatusList as $k => $rte) {
                                                ?>
                                            <option value="<?php echo $k; ?>"
                                                <?php if (set_value('rte') == $k) echo "selected"; ?>>
                                                <?php echo $rte; ?></option>

                                            <?php
                                                    $count++;
                                                }
                                                ?>
                                        </select>
                                    </div>
                                </div>
                                <?php } ?>
                                <!-- <div class="col-sm-6 col-md-3">
                                    <div class="form-group">
                                        <label>Date of Admission</label><small class="req">
                                        </small>
                                        <input type="date" name="date_of_admission" class="form-control"
                                            value="<?php echo set_value('date_of_admission') ?>" />
                                        <span class="text-danger"><?php echo form_error('date_of_admission'); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="form-group">
                                        <label>Date of TC</label><small class="req">
                                        </small>
                                        <input type="date" name="date_of_tc" class="form-control"
                                            value="<?php echo set_value('date_of_tc') ?>" />
                                        <span class="text-danger"><?php echo form_error('date_of_tc'); ?></span>
                                    </div>
                                </div> -->
                                <div class="col-sm-6 col-md-3">
                                    <div class="form-group">
                                        <label>TC No</label><small class="req">
                                        </small>
                                        <input type="text" name="tc_no" class="form-control"
                                            value="<?php echo set_value('tc_no') ?>" />
                                        <span class="text-danger"><?php echo form_error('tc_no'); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('search') . " " . $this->lang->line('type'); ?></label>
                                        <select class="form-control" name="search_type" onchange="showdate(this.value)">

                                            <?php foreach ($searchlist as $key => $search) {
                                            ?>
                                            <option value="<?php echo $key ?>" <?php
                                                                                    if ((isset($search_type)) && ($search_type == $key)) {

                                                                                        echo "selected";
                                                                                    }
                                                                                    ?>><?php echo $search ?></option>
                                            <?php } ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('search_type'); ?></span>
                                    </div>
                                </div>

                                <div id='date_result'>

                                </div>
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" name="search" value="search_filter"
                                            class="btn btn-primary btn-sm checkbox-toggle pull-right"><i
                                                class="fa fa-search"></i>
                                            <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div>
                            <!--./row-->
                        </form>
                    </div>
                    <!--./box-body-->


                    <?php
                    if (isset($resultlist)) {
                        $ci = &get_instance();
                        $ci->load->model('Class_model');
                    ?>
                    <div class="">
                        <div class="box-header ptbnull"></div>
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-users"></i>
                                <?php echo form_error('student'); ?>
                                Student TC Report</h3>
                        </div>
                        <div class="box-body table-responsive">
                            <div class="download_label"><?php
                                                            echo $this->lang->line('student') . " " . $this->lang->line('report') . "<br>";
                                                            $this->customlib->get_postmessage();
                                                            ?></div>
                            <table class="table table-striped table-bordered table-hover example" cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                        <th><?php echo $this->lang->line('student_name'); ?></th>
                                        <th>Mother's Name</th>
                                        <th>Father's Name</th>
                                        <th>Cast</th>
                                        <th>Address</th>
                                        <th>Mobile No</th>
                                        <th>Samagra ID</th>
                                        <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                        <th>Date of Admission</th>
                                        <th>Class of Admission</th>
                                        <th>Date of TC</th>
                                        <th>Class From <br>Which the<br> student left</th>
                                        <th>Reason for <br>school leaving</th>
                                        <th>TC No.</th>
                                        <th>Reason (If<br>TC Cancelled</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($resultlist)) { ?>
                                    <?php
                                        } else {
                                            $count = 1;
                                            foreach ($resultlist as $student) {
                                                $first_class = '';
                                                if (!empty($student['first_admission_class'])) {
                                                    $first_admission_class_model = $this->class_model->get($student['first_admission_class']);
                                                    $first_class = $first_admission_class_model['class'] ?? '';
                                                }
                                                $box_color = 'tag_white';
                                                // if ($student['rte'] == 'Yes') {
                                                //     $box_color = 'tag_blue';
                                                // } elseif ($student['relation_tag_id'] == '1') {
                                                //     $box_color = 'tag_green';
                                                // } elseif ($student['relation_tag_id'] == '2') {
                                                //     $box_color = 'tag_yellow';
                                                // } elseif ($student['relation_tag_id'] == '3') {
                                                //     $box_color = 'tag_gray';
                                                // }
                                            ?>
                                    <tr>
                                        <td><?php echo $count; ?></td>

                                        <td><?php echo $student['admission_no']; ?></td>

                                        <td>
                                            <a
                                                href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>">
                                                <div>
                                                    <div class="relation_tag_box <?php echo $box_color; ?>"></div>
                                                    <?php echo $student['full_name']; ?>
                                                </div>
                                            </a>
                                        </td>
                                        <td><?php echo $student['mother_name']; ?></td>
                                        <td><?php echo $student['father_name']; ?></td>
                                        <td><?php echo $student['cast']; ?></td>
                                        <td><?php echo $student['current_address']; ?></td>
                                        <td><?php echo $student['mobileno']; ?></td>
                                        <?php
                                            $samagra_id = '';
                                            $cutom_fields_data = get_custom_table_values($student['id'], 'students');
                                            if (!empty($cutom_fields_data)) {
                                                foreach ($cutom_fields_data as $field_key => $field_value) {
                                                    if($field_value->name == 'Students Samagra ID') {
                                                        $samagra_id = $field_value->field_value;
                                                    }
                                                }
                                            }
                                        ?>
                                        <td><?php echo $samagra_id; ?></td>
                                        <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob'])); ?>
                                        </td>
                                        <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['admission_date'])); ?>
                                        </td>
                                        <td><?php echo $first_class ?></td>
                                        <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['apply_for_tc'])); ?>
                                        </td>
                                        <td><?php echo $student['last_studied_class']; ?></td>
                                        <td><?php echo $student['note']; ?></td>
                                        <td><?php echo $student['tc_no']; ?></td>
                                        <td><?php echo $student['cancel_tc_reason']; ?></td>
                                    </tr>
                                    <?php
                                                $count++;
                                            }
                                        }
                                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!--./box box-primary -->

                <?php
                    }
            ?>
            </div><!-- ./col-md-12 -->
        </div>
</div>
</section>
</div>

<script type="text/javascript">
<?php
    if ($search_type == 'period') {
    ?>

$(document).ready(function() {
    showdate('period');
});

<?php
    }
    ?>

function getSectionByClass(class_id, section_id) {
    if (class_id != "" && section_id != "") {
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
            }
        });
    }
}

$(document).ready(function() {
    var class_id = $('#class_id').val();
    var section_id = '<?php echo set_value('section_id') ?>';
    getSectionByClass(class_id, section_id);
    $(document).on('change', '#class_id', function(e) {
        $('#section_id').html("");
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
                    div_data += "<option value=" + obj.section_id + ">" + obj
                        .section + "</option>";
                });
                $('#section_id').append(div_data);
            }
        });
    });
});
</script>