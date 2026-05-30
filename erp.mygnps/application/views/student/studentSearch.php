<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
    @media print {

        .no-print,
        .no-print * {
            display: none !important;
        }
    }

    #capture-model {
        margin-top: -48px;
        margin-right: 200px;
        position: absolute;
    margin-right: 120px;
    }

    #sendSelectedStudents {
        margin-top: -48px;
    }
    .buttons{
        display:flex;
        gap:10px;
        margin-top:80px !important;
    }
    .modal-content{
        height:600px;
    }
    .modal-footer{
        position: absolute;
        right:0;
        bottom:0;
    }
</style>

<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i>
            <?php echo $this->lang->line('student_information'); ?>
            <small><?php echo $this->lang->line('student1'); ?></small>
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

                        <?php if ($this->session->flashdata('msg')) { ?>
                            <div class="alert alert-success"> <?php echo $this->session->flashdata('msg') ?> </div>
                        <?php } ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <form role="form" action="<?php echo site_url('student/search') ?>" method="post"
                                        class="">
                                        <?php echo $this->customlib->getCSRF(); ?>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('class'); ?></label> <small
                                                    class="req"> *</small>
                                                <select autofocus="" id="class_id" name="class_id" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($classlist as $class) {
                                                        ?>
                                                        <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id'])
                                                               echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                                        <?php
                                                        $count++;
                                                    }
                                                    ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('section'); ?></label>
                                                <select id="section_id" name="section_id" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <button type="submit" name="search" value="search_filter"
                                                    class="btn btn-primary btn-sm pull-right checkbox-toggle"><i
                                                        class="fa fa-search"></i>
                                                    <?php echo $this->lang->line('search'); ?></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                            </div><!--./col-md-6-->
                            <div class="col-md-6">
                                <div class="row">
                                    <form role="form" action="<?php echo site_url('student/search') ?>" method="post"
                                        class="">
                                        <?php echo $this->customlib->getCSRF(); ?>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('search_by_keyword'); ?></label>
                                                <input type="text" name="search_text" class="form-control"
                                                    value="<?php echo set_value('search_text'); ?>"
                                                    placeholder="<?php echo $this->lang->line('search_by_student_name'); ?>">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <button type="submit" name="search" value="search_full"
                                                    class="btn btn-primary pull-right btn-sm checkbox-toggle"><i
                                                        class="fa fa-search"></i>
                                                    <?php echo $this->lang->line('search'); ?></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div><!--./col-md-6-->
                        </div><!--./row-->
                    </div>

                    <?php
                    if (isset($resultlist)) {
                        ?>
                        <div class="nav-tabs-custom border0 navnoshadow">
                            <div class="box-header ptbnull"></div>
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="true"><i
                                            class="fa fa-list"></i> <?php echo $this->lang->line('list'); ?>
                                        <?php echo $this->lang->line('view'); ?></a></li>
                                <li class=""><a href="#tab_2" data-toggle="tab" aria-expanded="false"><i
                                            class="fa fa-newspaper-o"></i> <?php echo $this->lang->line('details'); ?>
                                        <?php echo $this->lang->line('view'); ?></a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="download_label"><?php echo $title; ?></div>
                                <div class="tab-pane active table-responsive no-padding" id="tab_1">
                                    <!-- <a class="btn btn-warning pull-right checkbox-toggle" data-toggle="modal"
                                        data-target="#maniModal">
                                        Start Mani
                                    </a> -->

                                    <!-- Start Capture Button -->
                                    <!-- <button class="btn btn-danger pull-right  checkbox-toggle" id="startCaptureBtn">Start
                                        Capture </button> -->

                                    <!-- <button class="btn btn-primary pull-right  checkbox-toggle" id="sendSelectedStudents"
                                        type="">Send ID Card's</button> -->
                                    <table class="table table-striped table-bordered table-hover examplea" cellspacing="0"
                                        width="100%">
                                        <thead>
                                            <tr>
                                                <!-- <th>
                                                    <input type="checkbox" id="selectAll"> Select All
                                                </th> -->
                                                <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                <th><?php echo $this->lang->line('student_name'); ?></th>
                                                <th><?php echo $this->lang->line('class'); ?></th>
                                                <?php if ($sch_setting->father_name) { ?>
                                                    <th><?php echo $this->lang->line('father_name'); ?></th>
                                                <?php } ?>
                                                <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                                <th><?php echo $this->lang->line('gender'); ?></th>
                                                <?php if ($sch_setting->category) {
                                                    ?>
                                                    <?php if ($sch_setting->category) { ?>
                                                        <th><?php echo $this->lang->line('category'); ?></th>
                                                    <?php }
                                                }
                                                if ($sch_setting->mobile_no) {
                                                    ?>
                                                    <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                                    <?php
                                                }
                                                if (!empty($fields)) {

                                                    foreach ($fields as $fields_key => $fields_value) {
                                                        ?>
                                                        <th><?php echo $fields_value->name; ?></th>
                                                        <?php
                                                    }
                                                }
                                                ?>

                                                <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (empty($resultlist)) {
                                                ?>

                                                <?php
                                            } else {
                                                $count = 1;
                                                foreach ($resultlist as $student) {
                                                    //print_r($student);exit;
                                                    ?>
                                                    <tr>
                                                        <!-- <td>
                                                            <input type="checkbox" class="send_whatsapp_reminder"
                                                                data-student_session_id="<?= $student['student_session_id']; ?>"
                                                                data-id="<?= $student['id'] ?>">
                                                        </td> -->

                                                        <td><?php echo $student['admission_no']; ?></td>

                                                        <td>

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
                                                                <div class="relation_tag_box <?php echo $box_color; ?>"></div><a
                                                                    href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>"><?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                                                </a>
                                                            </div>
                                                        </td>
                                                        <td><?php echo $student['class'] . "(" . $student['section'] . ")" ?></td>
                                                        <?php if ($sch_setting->father_name) { ?>
                                                            <td><?php echo $student['father_name']; ?></td>
                                                        <?php } ?>
                                                        <td><?php
                                                        if ($student["dob"] != null && $student["dob"] != '0000-00-00') {
                                                            echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob']));
                                                        }
                                                        ?></td>
                                                        <td><?php echo $student['gender']; ?></td>
                                                        <?php if ($sch_setting->category) { ?>
                                                            <td><?php echo $student['category']; ?></td>
                                                        <?php }
                                                        if ($sch_setting->mobile_no) { ?>
                                                            <td><?php echo $student['mobileno']; ?></td>
                                                        <?php }
                                                        if (!empty($fields)) {

                                                            foreach ($fields as $fields_key => $fields_value) {
                                                                $display_field = $student[$fields_value->name];
                                                                if ($fields_value->type == "link") {
                                                                    $display_field = "<a href=" . $student[$fields_value->name] . " target='_blank'>" . $student[$fields_value->name] . "</a>";

                                                                }
                                                                ?>
                                                                <td>
                                                                    <?php echo $display_field; ?>

                                                                </td>
                                                                <?php
                                                            }
                                                        }
                                                        ?>

                                                        <td class="pull-right">
                                                            <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>"
                                                                class="btn btn-default btn-xs" data-toggle="tooltip"
                                                                title="<?php echo $this->lang->line('show'); ?>">
                                                                <i class="fa fa-reorder"></i>
                                                            </a>
                                                            <?php
                                                            if ($this->rbac->hasPrivilege('student', 'can_edit')) {
                                                                ?>
                                                                <a href="<?php echo base_url(); ?>student/edit/<?php echo $student['id'] ?>"
                                                                    class="btn btn-default btn-xs" data-toggle="tooltip"
                                                                    title="<?php echo $this->lang->line('edit'); ?>">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                                <?php
                                                            }
                                                            if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) {
                                                                ?>
                                                                <a href="<?php echo base_url(); ?>studentfee/addfee/<?php echo $student['student_session_id'] ?>"
                                                                    class="btn btn-default btn-xs" data-toggle="tooltip" title=""
                                                                    data-original-title="<?php echo $this->lang->line('add_fees'); ?>">
                                                                    <span><?php echo $currency_symbol; ?></span>
                                                                </a>
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    $count++;
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <input type="file" id="captureInput" accept="image/*" capture="environment"
                                        style="display:none">
                                    <p id="studentName" style="font-weight:bold; margin-top:10px;"></p>
                                </div>


                                <div class="tab-pane" id="tab_2">
                                    <button class="btn-sm btn-primary pull-right  checkbox-toggle" id="sendSelectedStudents" 
                                        type="">Send ID Card's</button>
                                    <a class="btn-sm btn-warning pull-right checkbox-toggle" data-toggle="modal"
                                        id="capture-model" data-target="#maniModal" style="margin-top:-82px;width: 100px;">
                                        Capture Photo
                                    </a>
                                    <div>
                                        <!-- Select All Checkbox -->
                                        <input type="checkbox" id="selectAll"> Select All
                                    </div>


                                    <?php if (empty($resultlist)) { ?>
                                        <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?></div>
                                    <?php } else {
                                        $count = 1;
                                        foreach ($resultlist as $student) {
                                            // print_r($student);die;
                                
                                            // Determine image path
                                            if (empty($student["image"])) {
                                                $image = ($student['gender'] == 'Female') ? "uploads/student_images/default_female.jpg" : "uploads/student_images/default_male.jpg";
                                            } else {
                                                $image = $student['image'];
                                            }

                                            // Determine box color
                                            $box_color = 'tag_white';
                                            if ($student['rte'] == 'Yes')
                                                $box_color = 'tag_blue';
                                            elseif ($student['relation_tag_id'] == '1')
                                                $box_color = 'tag_green';
                                            elseif ($student['relation_tag_id'] == '2')
                                                $box_color = 'tag_yellow';
                                            elseif ($student['relation_tag_id'] == '3')
                                                $box_color = 'tag_gray';
                                            ?>

                                            <div class="carousel-row">
                                                <div class="slide-row">


                                                    <div id="carousel-<?php echo $count; ?>" class="carousel slide slide-carousel"
                                                        data-ride="carousel">
                                                        <!-- Checkbox for student -->
                                                        <!-- <input type="checkbox" class="studentCheckbox"
                                                        value="<?php echo $student['id']; ?>"> -->
                                                        <input type="checkbox" class="studentCheckbox"
                                                            data-student_session_id="<?= $student['student_session_id']; ?>"
                                                            data-id="<?= $student['id'] ?>">
                                                        <div class="carousel-inner">
                                                            <div class="item active">
                                                                <a
                                                                    href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>">
                                                                    <img class="img-responsive img-thumbnail width150"
                                                                        alt="<?php echo $student["firstname"] . " " . $student["lastname"]; ?>"
                                                                        src="<?php echo base_url() . $image; ?>">
                                                                </a>
                                                            </div>
                                                            <button class="text-right capture-pic-individual"
                                                            data-id="<?= $student['id']; ?>" style="margin-left:3px">
                                                            Capture
                                                        </button>
                                                        </div>
                                                    </div>

                                                    <div class="slide-content">
                                                        <h4>
                                                            <div>
                                                                <div class="relation_tag_box <?php echo $box_color; ?>"></div>
                                                                <a
                                                                    href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>">
                                                                    <?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                                                </a>
                                                            </div>
                                                        </h4>
                                                        <div class="row">
                                                            <div class="col-xs-6 col-md-6">
                                                                <address>
                                                                    <strong><b><?php echo $this->lang->line('class'); ?>:</b>
                                                                        <?php echo $student['class'] . "(" . $student['section'] . ")"; ?></strong><br>
                                                                    <b><?php echo $this->lang->line('admission_no'); ?>:</b>
                                                                    <?php echo $student['admission_no']; ?><br />
                                                                    <b><?php echo $this->lang->line('date_of_birth'); ?>:</b>
                                                                    <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob'])); ?><br>
                                                                    <b><?php echo $this->lang->line('gender'); ?>:</b>
                                                                    <?php echo $student['gender']; ?><br>
                                                                </address>
                                                            </div>
                                                            <div class="col-xs-6 col-md-6">
                                                                <b><?php echo $this->lang->line('local_identification_no'); ?>:</b>
                                                                <?php echo $student['samagra_id']; ?><br>
                                                                <b><?php echo $this->lang->line('guardian_name'); ?>:</b>
                                                                <?php echo $student['guardian_name']; ?><br>
                                                                <b><?php echo $this->lang->line('guardian_phone'); ?>:</b>
                                                                <abbr title="Phone"><i class="fa fa-phone-square"></i>&nbsp;</abbr>
                                                                <?php echo $student['guardian_phone']; ?><br>
                                                                <b><?php echo $this->lang->line('current_address'); ?>:</b>
                                                                <?php echo $student['current_address'] . " " . $student['city']; ?><br>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="slide-footer">
                                                        <span class="pull-right buttons">
                                                            <a href="javascript:void(0);"
                                                                class="btn btn-default btn-xs capture-student-pic"
                                                                data-student-id="<?php echo $student['id']; ?>"
                                                                data-student-session-id="<?php echo $student['student_session_id']; ?>"
                                                                data-toggle="tooltip" title="Capture Pic">
                                                                Capture Pic
                                                            </a>

                                                            <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>"
                                                                class="btn btn-default btn-xs" data-toggle="tooltip"
                                                                title="<?php echo $this->lang->line('show'); ?>">
                                                                <i class="fa fa-reorder"></i>
                                                            </a>
                                                            <?php if ($this->rbac->hasPrivilege('student', 'can_edit')) { ?>
                                                                <a href="<?php echo base_url(); ?>student/edit/<?php echo $student['id']; ?>"
                                                                    class="btn btn-default btn-xs" data-toggle="tooltip"
                                                                    title="<?php echo $this->lang->line('edit'); ?>">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                            <?php } ?>
                                                            <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) { ?>
                                                                <a href="<?php echo base_url(); ?>studentfee/addfee/<?php echo $student['id']; ?>"
                                                                    class="btn btn-default btn-xs" data-toggle="tooltip"
                                                                    title="<?php echo $this->lang->line('add_fees'); ?>">
                                                                    <?php echo $currency_symbol; ?>
                                                                </a>
                                                            <?php } ?>
                                                        </span>
                                                    </div>

                                                </div>
                                            </div>
                                            <?php
                                            $count++;
                                        }
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div><!--./box box-primary -->
                    <?php
                    }
                    ?>
            </div>
        </div>
    </section>
</div>

<!-- Modal -->
<div class="modal fade" id="maniModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Exam</h4>
            </div>
            <div class="modal-body">
                <!-- Student Table -->
                <div id="studentPaginationContainer">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Sl.No</th>
                                <th>Student Name</th>
                                <th>Roll No</th>
                                <th>Class</th>
                                
                                <th>Image</th>
                               
                            </tr>
                        </thead>
                        <tbody id="studentTableBody">
                            <!-- Dynamic data -->
                        </tbody>
                    </table>
                </div>

                <!-- Camera & Preview 50/50 -->
                <div style="display:flex; gap:10px; max-height:200px; margin-top:20px;">
                    <!-- Live Camera -->
                    <div id="cameraContainer" style="width:50%; position:relative; max-height:200px;">
                        <video id="video" autoplay playsinline muted
                            style="width:100%; height:100%; object-fit:cover; border-radius:10px;"></video>
                        <canvas id="canvas" style="display:none;"></canvas>
                        <div id="overlay"
                            style="position:absolute; top:0; left:0; right:0; bottom:0; border:3px dashed red; border-radius:10px;">
                        </div>
                        <div class="buttons" style="margin-top:10px; text-align:center;">
                            <button id="captureBtn" class="btn btn-primary">Capture</button>
                            <button id="switchCameraBtn" class="btn btn-secondary" style="display:none;">🔁 Switch
                                Camera</button>
                        </div>
                    </div>

                    <!-- Captured Image -->
                    <div id="photoPreview" style="width:50%; display:none; max-height:200px;">
                        <img id="capturedImage" src="" alt="Captured Image"
                            style="width:100%; height:100%; object-fit:cover; border-radius:10px;">
                        <div class="buttons" style="margin-top:10px; text-align:center;">
                            <button id="confirmBtn" class="btn btn-success">✅ Save</button>
                            <button id="rejectBtn" class="btn btn-danger">❌ Retake</button>
                        </div>
                    </div>
                </div>

                <div id="message" style="margin-top:10px; text-align:center;">🎯 Point the camera and click Capture
                </div>

                <div class="text-center" style="margin-top:10px;">
                    <button class="btn btn-default" id="prevPage">Previous</button>
                    <span id="pageInfo" style="padding:0 15px;"></span>
                    <button class="btn btn-default" id="nextPage">Next</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="load">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>




<script>


    const video = document.getElementById('video');
    const cameraContainer = document.getElementById('cameraContainer');
    const overlay = document.getElementById('overlay');
    const message = document.getElementById('message');
    const switchCameraBtn = document.getElementById('switchCameraBtn');
    const capturedImage = document.getElementById('capturedImage');
    const photoPreview = document.getElementById('photoPreview');
    const confirmBtn = document.getElementById('confirmBtn');
    const rejectBtn = document.getElementById('rejectBtn');
    const captureBtn = document.getElementById('captureBtn');
    const canvas = document.getElementById('canvas');

    let videoDevices = [];
    let currentStream = null;
    let currentDeviceIndex = 0;
    let pendingPhoto = null;

    async function getVideoDevices() {
        const devices = await navigator.mediaDevices.enumerateDevices();
        videoDevices = devices.filter(d => d.kind === 'videoinput');
        if (videoDevices.length > 1) switchCameraBtn.style.display = 'inline-block';
    }

    async function startCamera(deviceId = null) {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
        }

        try {
            const constraints = deviceId
                ? { video: { deviceId: { exact: deviceId } }, audio: false }
                : { video: { facingMode: { ideal: "environment" } }, audio: false };

            currentStream = await navigator.mediaDevices.getUserMedia(constraints);
            video.srcObject = currentStream;

            const playPromise = video.play();
            if (playPromise !== undefined) {
                playPromise.catch(err => console.log("Video play prevented:", err));
            }
        } catch (err) {
            message.textContent = "🚫 Camera not accessible or permission denied.";
            console.error(err);
        }
    }



    $(document).on("click", ".capture-pic-individual", function (e) {
        e.preventDefault();

        const studentId = $(this).data("id");

        // Find clicked student index
        const index = result.findIndex(student => student.id == studentId);


        if (index !== -1) {
            currentPage = index;   // each index = 1 page
            renderTable();
            $('#maniModal').modal('show');
        }
    });



    function resetScanner() {
        photoPreview.style.display = 'none';
        overlay.style.borderColor = 'red';
        pendingPhoto = null;
        message.textContent = '🎯 Point the camera and click Capture';
    }

    captureBtn.addEventListener('click', () => {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Convert to DataURL
        const dataURL = canvas.toDataURL('image/png');

        // Convert DataURL → Blob
        function dataURLtoBlob(dataURL) {
            const byteString = atob(dataURL.split(',')[1]);
            const mimeString = dataURL.split(',')[0].split(':')[1].split(';')[0];
            const ab = new ArrayBuffer(byteString.length);
            const ia = new Uint8Array(ab);
            for (let i = 0; i < byteString.length; i++) ia[i] = byteString.charCodeAt(i);
            return new Blob([ab], { type: mimeString });
        }

        pendingPhoto = dataURLtoBlob(dataURL);
        capturedImage.src = dataURL;
        photoPreview.style.display = 'block';
        overlay.style.borderColor = 'green';
    });


    let selectedStudentId = null;

    $(document).on("click", ".selectStudentBtn", function () {
        selectedStudentId = $(this).data("id");

        $("#message").html("📸 Capturing photo for: <b>" + $(this).data("name") + "</b>");
    });

    // confirmBtn.addEventListener('click', () => {
    //     alert("Photo saved successfully!");
    //     // send pendingPhoto to backend
    //     resetScanner();
    // });
    confirmBtn.addEventListener('click', () => {
        if (!pendingPhoto) return;

        const formData = new FormData();
        formData.append('student_id', selectedStudentId); // set your student ID here
        formData.append('photo', pendingPhoto, selectedStudentId + ".png"); // important: filename so backend works

        // alert(selectedStudentId);

        fetch("<?php echo site_url('student/upload_updated_photo'); ?>", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                console.log(data);
                // alert(data);
                if (data.status === "success") {
                    alert("Photo uploaded successfully!");

                    const baseUrl = '<?php echo base_url() ?>';

                    // 🔹 Normalize path (remove baseUrl if already present)
                    let relativePath = data.image_path.replace(baseUrl, "");

                    // 🔹 Update image in data source
                    let student = result.find(s => s.id == selectedStudentId);
                    if (student) {
                        student.image = relativePath;
                    }

                    // 🔹 Update image instantly in DOM
                    let imgElement = document.getElementById(`studentImg_${selectedStudentId}`);
                    if (imgElement) {
                        imgElement.src = baseUrl + relativePath + "?v=" + Date.now();
                    }

                    // 🔹 Safe re-render
                    renderTable(student_id = '');

                    resetScanner();
                }

                else {
                    alert("Upload failed: " + (data.message || ""));
                }
            })
            .catch(err => {
                console.error(err);
                alert("Upload error");
            });
    });

    rejectBtn.addEventListener('click', resetScanner);

    switchCameraBtn.addEventListener('click', async () => {
        currentDeviceIndex = (currentDeviceIndex + 1) % videoDevices.length;
        await startCamera(videoDevices[currentDeviceIndex].deviceId);
        resetScanner();
    });

    async function initCamera() {
        await getVideoDevices();
        if (videoDevices.length > 0) {
            const rearCamera = videoDevices.find(d => d.label.toLowerCase().includes("back")) || videoDevices[0];
            await startCamera(rearCamera.deviceId);
        }
    }

    $('#maniModal').on('shown.bs.modal', function () {
        initCamera();
    });

    $(document).on("click", "#load", function () {
    location.reload();   // reloads the page
});

</script>





<script type="text/javascript">
    let result = <?php echo json_encode($resultlist); ?>;
    let currentPage = 0;
    let rowsPerPage = 1; // ONE STUDENT PER PAGE
    function renderTable() {
        const baseUrl = '<?php echo base_url() ?>';
        const defaultMale = baseUrl + "uploads/student_images/default_male.jpg";
        const defaultFemale = baseUrl + "uploads/student_images/default_female.jpg";

        let start = currentPage * rowsPerPage;
        let end = start + rowsPerPage;

        let paginatedData = result.slice(start, end);

        let tableBody = document.getElementById('studentTableBody');
        tableBody.innerHTML = "";

        paginatedData.forEach((student, index) => {

            // 🔹 ONLY NEW LOGIC (gender-based default image)
            let imagePath = student.image && student.image.trim() !== ""
                ? baseUrl + student.image
                : (student.gender === 'Female' ? defaultFemale : defaultMale);

            tableBody.innerHTML += `
        <tr>
            <td>${start + index + 1}</td>
            <td>${student.firstname}</td>
            <td>${student.admission_no}</td>
            <td>${student.class}</td>
            <td>
                <img id="studentImg_${student.id}"
                     src="${imagePath}?v=${Date.now()}"
                     alt="Student Image"
                     style="width:50px; height:50px; object-fit:cover;"
                     >
            </td>
           
                <button class="btn btn-primary btn-xs selectStudentBtn"
                        data-id="${student.id}"
                        data-name="${student.firstname}">
                    Select
                </button>
            </td>
        </tr>
        `;
        });
    }

    // Pagination buttons
    document.getElementById("nextPage").addEventListener("click", function () {
        if (currentPage < result.length - 1) {
            currentPage++;
            renderTable();
        }
    });

    document.getElementById("prevPage").addEventListener("click", function () {
        if (currentPage > 0) {
            currentPage--;
            renderTable();
        }
    });


    // // When modal opens, show first student



    $(document).on("click", ".capture-student-pic", function () {

        currentPage = 0;       // force first student
        renderTable();         // render immediately
        $('#maniModal').modal('show');
    });


    $(document).on("click", "#load", function (e) {
        e.preventDefault();  // stops form submit
        location.reload();
    });



    function getSectionByClass(class_id, section_id) {
        if (class_id != "" && section_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: { 'class_id': class_id },
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj) {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                }
            });
        }
    }
    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
        $(document).on('change', '#class_id', function (e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: { 'class_id': class_id },
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj) {
                        div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                }
            });
        });
    });

    $(document).ready(function () {
        var table = $('.examplea').DataTable(); // initialize once

        // // Keep track of selected rows across pagination
        // var selected = new Set();

        // // "Select All" checkbox
        // $('#selectAll').on('change', function () {
        //     var checked = this.checked;
        //     table.rows({ search: 'applied' }).nodes().to$().find('.send_whatsapp_reminder').prop('checked', checked);

        //     table.$('.send_whatsapp_reminder').each(function () {
        //         if (checked) {
        //             selected.add($(this).val());
        //         } else {
        //             selected.delete($(this).val());
        //         }
        //     });
        // });

        // // Individual checkbox change
        // $('.examplea tbody').on('change', '.send_whatsapp_reminder', function () {
        //     var val = $(this).val();
        //     if (this.checked) {
        //         selected.add(val);
        //     } else {
        //         selected.delete(val);
        //     }

        //     // Update "Select All" checkbox
        //     if (table.$('.send_whatsapp_reminder:checked').length === table.$('.send_whatsapp_reminder').length) {
        //         $('#selectAll').prop('checked', true);
        //     } else {
        //         $('#selectAll').prop('checked', false);
        //     }
        // });

        // Preserve checkbox state on page change
        table.on('draw', function () {
            table.$('.studentCheckbox').each(function () {
                $(this).prop('checked', selected.has($(this).val()));
            });
        });

        // Bulk send button
        $(document).on("click", "#sendSelectedStudents", function (e) {
            e.preventDefault();

            var selectedStudents = [];

            // Use plain jQuery to find checked checkboxes
            $(".studentCheckbox:checked").each(function () {
                var $chk = $(this);
                selectedStudents.push({
                    student_id: $chk.data("id"),
                    student_session_id: $chk.data("student_session_id")
                });
            });

            if (selectedStudents.length === 0) {
                alert("⚠️ Please select at least one student.");
                return;
            }

            var $btn = $(this);
            $btn.prop("disabled", true).text("Sending...");

            $.ajax({
                url: "<?php echo base_url('Studentfee/sendBulkIdCards'); ?>",
                type: "POST",
                data: { students: JSON.stringify(selectedStudents) }, // send as JSON
                dataType: "json",
                success: function (res) {
                    console.log(res);
                    alert("✅ " + res.message);
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert("❌ AJAX Error");
                },
                complete: function () {
                    $btn.prop("disabled", false).text("Send Selected Fee Links");
                }
            });
        });

    });
    // Student list from PHP
    let filteredStudents = <?= json_encode($resultlist); ?>;
    let currentIndex = 0;
    console.log(filteredStudents);
    // Start capture flow
    function openNextStudentCapture() {
        if (currentIndex >= filteredStudents.length) {
            showMessage("All photos captured!");
            return;
        }

        const s = filteredStudents[currentIndex];
        document.getElementById("studentName").innerText =
            "Capturing for: " + s.firstname + " " + s.lastname;

        // Create a new file input element each time
        const oldInput = document.getElementById("captureInput");
        const newInput = document.createElement("input");
        newInput.type = "file";
        newInput.id = "captureInput";
        newInput.accept = "image/*";
        newInput.capture = "camera"; // This enables mobile camera

        // Replace the old input with new one
        oldInput.parentNode.replaceChild(newInput, oldInput);

        // Add event listener to the new input
        newInput.addEventListener("change", handleCaptureInput);

        setTimeout(() => {
            newInput.click();
        }, 400);
    }

    // Separate the event handler function
    function handleCaptureInput(e) {
        const file = e.target.files[0];
        if (!file) return;

        const s = filteredStudents[currentIndex];
        const fd = new FormData();
        fd.append("student_id", s.id);
        fd.append("photo", file);

        $.ajax({
            url: "<?= site_url('student/upload_updated_photo'); ?>",
            type: "POST",
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                let r = {};
                try { r = JSON.parse(res); } catch (e) { console.log(res); }

                if (r.status === "success") {
                    showMessage("Saved for " + s.firstname);
                    currentIndex++;
                    openNextStudentCapture();
                } else {
                    showMessage("Upload error.");
                }
            },
            error: function () {
                showMessage("Server error.");
            }
        });
    }

    // Update the initial event listener
    // document.getElementById("startCaptureBtn").addEventListener("click", () => {
    //     if (filteredStudents.length === 0) {
    //         alert("No students!");
    //         return;
    //     }
    //     currentIndex = 0;
    //     openNextStudentCapture();
    // });

    document.getElementById('selectAll').addEventListener('change', function () {
        let checked = this.checked;
        document.querySelectorAll('.studentCheckbox').forEach(function (checkbox) {
            checkbox.checked = checked;
        });
    });

    document.querySelectorAll('.studentCheckbox').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            let allChecked = document.querySelectorAll('.studentCheckbox:checked').length === document.querySelectorAll('.studentCheckbox').length;
            document.getElementById('selectAll').checked = allChecked;
        });
    });


    const modal = document.getElementById("webcamModal");
    const video1 = document.getElementById("video1");
    const canvas1 = document.getElementById("canvas1");
    const captureButton = document.getElementById("capture");
    const uploadButton = document.getElementById("upload");
    const closeModal = modal.querySelector(".close");
    let currentStudentId = null;
    let stream = null;

    // Open modal and start webcam
    document.querySelectorAll(".capture-student-pic").forEach(btn => {
        btn.addEventListener("click", function () {
            currentStudentId = this.getAttribute("data-student-id");
            modal.style.display = "block";

            // Start webcam only once
            if (!stream) {
                navigator.mediaDevices.getUserMedia({ video: true, audio: false })
                    .then(s => {
                        stream = s;
                        video1.srcObject = stream; // ✅ correct variable
                    })
                    .catch(err => {
                        console.error("Cannot access webcam: ", err);
                    });
            }
        });
    });

    // Close modal
    closeModal.onclick = () => modal.style.display = "none";

    // Capture image
    captureButton.onclick = () => {
        canvas1.getContext("2d").drawImage(video1, 0, 0, canvas1.width, canvas1.height);
        canvas1.style.display = "block";
    };

    // Upload image
    uploadButton.onclick = () => {
        const dataURL = canvas1.toDataURL("image/png");

        fetch('upload_student_photo.php', {
            method: 'POST',
            body: JSON.stringify({ student_id: currentStudentId, image: dataURL }),
            headers: { 'Content-Type': 'application/json' }
        })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                modal.style.display = "none";
                canvas1.style.display = "none";
            })
            .catch(err => alert(err));
    };



</script>