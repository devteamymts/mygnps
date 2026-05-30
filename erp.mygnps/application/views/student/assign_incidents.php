<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
/*REQUIRED*/
.carousel-row {
    margin-bottom: 10px;
}

.slide-row {
    padding: 0;
    background-color: #ffffff;
    min-height: 150px;
    border: 1px solid #e7e7e7;
    overflow: hidden;
    height: auto;
    position: relative;
}

.slide-carousel {
    width: 20%;
    float: left;
    display: inline-block;
}

.slide-carousel .carousel-indicators {
    margin-bottom: 0;
    bottom: 0;
    background: rgba(0, 0, 0, .5);
}

.slide-carousel .carousel-indicators li {
    border-radius: 0;
    width: 20px;
    height: 6px;
}

.slide-carousel .carousel-indicators .active {
    margin: 1px;
}

.slide-content {
    position: absolute;
    top: 0;
    left: 20%;
    display: block;
    float: left;
    width: 80%;
    max-height: 76%;
    padding: 1.5% 2% 2% 2%;
    overflow-y: auto;
}

.slide-content h4 {
    margin-bottom: 3px;
    margin-top: 0;
}

.slide-footer {
    position: absolute;
    bottom: 0;
    left: 20%;
    width: 78%;
    height: 20%;
    margin: 1%;
}

/* Scrollbars */
.slide-content::-webkit-scrollbar {
    width: 5px;
}

.slide-content::-webkit-scrollbar-thumb:vertical {
    margin: 5px;
    background-color: #999;
    -webkit-border-radius: 5px;
}

.slide-content::-webkit-scrollbar-button:start:decrement,
.slide-content::-webkit-scrollbar-button:end:increment {
    height: 5px;
    display: block;
}
</style>

<div class="content-wrapper" style="min-height: 946px;">

    <!-- <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?>
        </h1>
    </section> -->
    <!-- Main content -->
    <section class="content">

        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form role="form" action="<?php echo site_url('behaviour/assign_incidents') ?>" method="post"
                            class="">
                            <div class="row">

                                <?php echo $this->customlib->getCSRF(); ?>

                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?></label><small class="req">
                                            *</small>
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
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('section'); ?></label>
                                        <!--<small class="req"> *</small>-->
                                        <select id="section_id" name="section_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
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




                    <div class="">
                        <div class="box-header ptbnull"></div>
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-users"></i>
                                <?php echo form_error('student'); ?> </h3>
                        </div>
                        <div class="box-body table-responsive">
                            <!-- <div class="download_label"><?php
                                echo $this->lang->line('guardian_report') . "<br>";
                                $this->customlib->get_postmessage();
                                ?></div> -->

                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('student_name'); ?></th>
                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                        <th><?php echo $this->lang->line('class') . " (" . $this->lang->line('section') . ")"; ?>
                                        </th>
                                        <th><?php echo $this->lang->line('father_phone'); ?></th>
                                        <th><?php echo $this->lang->line('gender'); ?></th>
                                        <th class="text-left"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($resultlist)) { ?>
                                    <?php
                                    } else {
                                        $count = 1;
                                        foreach ($resultlist as $student) {
                                                        $box_color='tag_white';
                                                        if($student['rte']=='Yes'){
                                                            $box_color='tag_blue';
                                                        }elseif($student['relation_tag_id']=='1'){
                                                            $box_color='tag_green';
                                                        }elseif($student['relation_tag_id']=='2'){
                                                            $box_color='tag_yellow';
                                                        }elseif($student['relation_tag_id']=='3'){
                                                            $box_color='tag_gray';
                                                        }
                                            ?>
                                    <tr>
                                        <td>
                                            <a
                                                href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>">
                                                <div>
                                                    <div class="relation_tag_box <?php echo $box_color;?>"></div>
                                                    <?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                                </div>
                                            </a>
                                        </td>

                                        <td><?php echo $student['admission_no']; ?></td>
                                        <td><?php echo $student['class'] . " (" . $student["section"] . ")"; ?></td>
                                        <td><?php echo $student['father_phone']; ?></td>
                                        <td><?php echo $student['gender']; ?></td>
                                        <td class="text-left " style="white-space: nowrap;">

                                            <?php if ($this->rbac->hasprivilege('incidents', 'can_edit')) { ?>
                                            <a class="btn btn-default btn-xs" data-toggle="tooltip"
                                                onclick="assign(<?php echo $student['id']; ?>,<?php echo $student['stu_session_id']; ?> )"><i
                                                    class="fa fa-plus"></i></a>

                                            <?php } ?>
                                            <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>"
                                                class="btn btn-default btn-xs" data-toggle="tooltip"
                                                title="<?php echo $this->lang->line('show'); ?>">
                                                <i class="fa fa-reorder"></i>
                                            </a>


                                        </td>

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
                <!--./box box-primary-->
            </div>
            <!--./col-md-12-->
        </div>
</div>
</section>
</div>

<div class="modal fade" id="assignIncidentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content modal-media-content">

            <div class="modal-header modal-media-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="box-title">Assign Incidents to Student</h4>
            </div>

            <div class="modal-body pt0 pb0">
                <form id="assignForm" enctype="multipart/form-data">

                    <input type="hidden" name="student_id" id="assign_student_id">
                    <input type="hidden" name="stu_session_id" id="stu_session_id">

                    <!-- Incident Text -->
                    <div class="form-group">
                        <label for="incident_text">Incident Title<small class="req">
                                *</small></label>
                        <textarea class="form-control" name="incident_title" id="incident_title" rows="1"
                            placeholder="Enter incident title here..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="incident_text">Incident Description<small class="req">
                                *</small></label>
                        <textarea class="form-control" name="incident_text" id="incident_text" rows="3"
                            placeholder="Enter incident details here..." required></textarea>
                    </div>




                    <div class="form-group">
                        <label for="incident_file"><?php echo $this->lang->line('documents'); ?></label>
                        <div class=""><input id="incident_file" name="incident_file" placeholder="" type="file"
                                class="filestyle form-control" data-height="40"
                                value="<?php echo set_value('first_doc'); ?>" />
                            <span class="text-danger"><?php echo form_error('first_doc'); ?></span>
                        </div>
                    </div>
                    <!-- <label for="incident_file">Attach File (optional)</label>
                    <input type="file" name="incident_file" id="incident_file"> -->


                </form>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="saveAssignedIncidents()" class="btn btn-success">Assign</button>
            </div>

        </div>
    </div>
</div>



<script type="text/javascript">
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


function assign(student_id, stu_session_id) {
    // alert(stu_session_id);
    $('#assign_student_id').val(student_id);
    $('#stu_session_id').val(stu_session_id);
    $('#assignForm')[0].reset();
    $('#assignIncidentModal').modal('show');
}

function saveAssignedIncidents() {
    let title = $('#incident_title').val().trim();
    let desc = $('#incident_text').val().trim();

    if (title === "") {
        errorMsg("Please enter incident title.");
        $('#incident_title').focus();
        return;
    }

    if (desc === "") {
        errorMsg("Please enter incident description.");
        $('#incident_text').focus();
        return;
    }

    var formData = new FormData(document.getElementById('assignForm'));
    // alert("hiiiiiiiiiiiii");
    $.ajax({
        url: '<?php echo base_url("behaviour/assign_incidents_tostudents"); ?>',
        type: 'POST',
        data: formData,
        // dataType: 'json',
        processData: false,
        contentType: false,
        success: function(data) {
            let response = JSON.parse(data); // Convert JSON string → object

            console.log(response);

            if (response.status == "success") {
                successMsg(response.message);
                setTimeout(function() {
                    window.location.reload(true);
                }, 1000);
            } else {
                errorMsg(response.error);
            }
        }

    });
}
</script>