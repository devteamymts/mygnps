<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?>
            <small><?php echo $this->lang->line('student_fees1'); ?></small>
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
                    <form action="<?php echo site_url('admin/timetable/classtimetable_report') ?>" method="post"
                        accept-charset="utf-8">
                        <div class="box-body">

                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small
                                            class="req"> *</small>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="all" <?php
                                                if (set_value('class_id') == 'all') {
                                                    echo "selected=selected";
                                                }
                                                ?>>Select All</option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                            <option value="<?php echo $class['id'] ?>" <?php
                                                if (set_value('class_id') == $class['id']) {
                                                    echo "selected=selected";
                                                }
                                                ?>><?php echo $class['class'] ?></option>
                                            <?php
                                                    }
                                                    ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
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

                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right btn-sm"
                                name="search"><?php echo $this->lang->line('search'); ?></button>

                        </div>
                    </form>

                    <?php
                    $days = [
                            'Monday',
                        'Tuesday',
                        'Wednesday',
                        'Thursday',
                        'Friday',
                        'Saturday'
                       
                    ];
                    if (isset($timetable))
                        
                        // print_r($period_details);die;
                        {
                        ?>
                    <div class="box-header ptbnull"></div>
                    <div class="box-body" id="print_period">
                        <!-- <style>
                        @media print {
                            table {
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                            }

                            tr,
                            td,
                            th {
                                margin: 0px;
                                padding: 5px;
                            }

                            table tr th {
                                font-size: 12px !important;
                            }

                            table tr td {
                                font-size: 10px !important;
                                font-weight: 400 !important;
                                font-family: 'Times New Roman' !important;
                            }

                            th {
                                /*border-style: solid;*/
                                /*border-color: rgba(0,0,0,0.3);*/
                                border: 1px solid rgba(0, 0, 0, 0.7) !important;
                            }

                            td {
                                /*border-style: solid;*/
                                /*border-color: rgba(0,0,0,0.3);*/
                                border: 1px solid rgba(0, 0, 0, 0.7);
                            }
                        }
                        </style> -->
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 0px"
                                form="pdf_submit_form">
                                <i class="fa fa-file-pdf-o"></i> Export PDF
                            </button>
                            <!-- <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 0px"
                                form="excel_submit_form">
                                <i class="fa fa-file-pdf-o"></i> Export Excel
                            </button> -->
                            <?php
                        if (!empty($timetable)) {
    foreach ($timetable as $class_id => $sections) {
        foreach ($sections as $section_id => $section_timetable) {

     
            ?>


                            <div class="box-body" id="print_period">
                                <style>
                                @media print {
                                    table {
                                        -webkit-print-color-adjust: exact !important;
                                        print-color-adjust: exact !important;
                                    }

                                    tr,
                                    td,
                                    th {
                                        margin: 0px;
                                        padding: 5px;
                                    }

                                    table tr th {
                                        font-size: 12px !important;
                                    }

                                    table tr td {
                                        font-size: 10px !important;
                                        font-weight: 400 !important;
                                        font-family: 'Times New Roman' !important;
                                    }

                                    th {
                                        border: 1px solid rgba(0, 0, 0, 0.7) !important;
                                    }

                                    td {
                                        border: 1px solid rgba(0, 0, 0, 0.7) !important;
                                    }
                                }
                                </style>


                                <div class="table-responsive">
                                    <!-- <div class="alert alert-info text-center" style="margin-bottom:10px;">
                                    <b>
                                        Timetable — Class ID: <?php echo $class_id; ?> |
                                        Section ID: <?php echo $section_id; ?>
                                    </b>
                                </div> -->
                                    <?php
$class_name = '';
$section_name = '';

foreach ($section_timetable as $dayLessons) {
    if (!empty($dayLessons)) {
        $firstLesson = $dayLessons[0];
        $class_name = $firstLesson->class_name;
        $section_name = $firstLesson->section_name;
        break;
    }
}
?>

                                    <div class="alert alert-info text-center" style="margin-bottom:10px;">
                                        <b>
                                            Timetable — Class: <?php echo $class_name; ?> |
                                            Section: <?php echo $section_name; ?>
                                        </b>
                                    </div>


                                    <table class="table table-stripped">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <?php foreach ($period_details as $period) { ?>
                                                <th class="text text-center">
                                                    <?php echo $period['name']; ?><br>
                                                    <?php echo $period['start_time']; ?> -
                                                    <?php echo $period['end_time']; ?>
                                                </th>
                                                <?php } ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($days as $day) { ?>
                                            <tr>
                                                <td class="text text-center" width="10%"><b><?php echo $day; ?></b></td>
                                                <?php foreach ($period_details as $period) { ?>
                                                <td class="text text-center" width="10%">
                                                    <?php
                                             $current_period_id = ($period['id'] == 'lunch_period') ? 99 : $period['id'];
                                            if (!empty($section_timetable[$day])) {
                                                $found = false;
                                                foreach ($section_timetable[$day] as $lesson) {
                                                    if ($lesson->period_id == $period['id']) {
                                                        $found = true;
                                                        ?>
                                                    <div class="attachment-block clearfix">
                                                        <b class="text-green">
                                                            <?php echo $this->lang->line('subject'); ?>: <?php 
                                                                    echo $lesson->subject_name; 
                                                                    if ($lesson->code) echo " ({$lesson->code})";
                                                                ?>
                                                        </b><br>
                                                        <b class="text-green">
                                                            <?php echo $this->lang->line('teacher'); ?>: <?php 
                                                                    echo function_exists('get_staff_name') ? get_staff_name($lesson->staff_id) : $lesson->staff_id;
                                                                ?>
                                                        </b>
                                                    </div>
                                                    <?php
                                                    }
                                                }
                                                if (!$found) {
                                                    echo '<div class="attachment-block clearfix"><b class="text text-center">';
                                                    echo $this->lang->line('not') . '<br>' . $this->lang->line('scheduled');
                                                    echo '</b></div>';
                                                }
                                            } else {
                                                echo '<div class="attachment-block clearfix"><b class="text text-center">';
                                                echo $this->lang->line('not') . '<br>' . $this->lang->line('scheduled');
                                                echo '</b></div>';
                                            }
                                            ?>
                                                </td>
                                                <?php } ?>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>


                                </div>
                            </div>
                            <?php
        }
    }
} else {
    echo "<p>No timetable data available.</p>";
}
?>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
                <form id="excel_submit_form" method="post"
                    action="<?= base_url('admin/timetable/clastimetable_excel') ?>">
                    <input type="hidden" name="timetable"
                        value='<?= htmlspecialchars(json_encode($timetable), ENT_QUOTES, 'UTF-8'); ?>'>

                    <input type="hidden" name="days"
                        value='<?= htmlspecialchars(json_encode($days), ENT_QUOTES, 'UTF-8'); ?>'>

                    <input type="hidden" name="period_details"
                        value='<?= htmlspecialchars(json_encode($period_details), ENT_QUOTES, 'UTF-8'); ?>'>


                </form>

                <!-- PDF Form -->
                <form id="pdf_submit_form" method="post" action="<?= base_url('admin/timetable/classtimetable_pdf') ?>">
                    <input type="hidden" name="timetable"
                        value='<?= htmlspecialchars(json_encode($timetable), ENT_QUOTES, 'UTF-8'); ?>'>
                    <input type="hidden" name="days"
                        value='<?= htmlspecialchars(json_encode($days), ENT_QUOTES, 'UTF-8'); ?>'>
                    <input type="hidden" name="period_details"
                        value='<?= htmlspecialchars(json_encode($period_details), ENT_QUOTES, 'UTF-8'); ?>'>
                </form>

    </section>
</div>
<script type="text/javascript">
$('#print').on('click', function() {
    let w = window.open();
    w.document.write($('#print_period').html());
    w.print();
    w.close();
});
$(document).on('focus', '.time', function() {
    var $this = $(this);
    $this.datetimepicker({
        format: 'LT'
    });
});
var tot_count = 0;
var class_id = $('#class_id').val();
var section_id = '<?php echo set_value('section_id') ?>';

$(document).ready(function() {

    $('#myTabs a:first').tab('show') // Select first tab
    getSectionByClass(class_id, section_id);


    $(document).on('change', '#class_id', function(e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        div_data += '<option value="all">All</option>';

        $.ajax({
            type: "GET",
            url: base_url + "sections/getByClass_report",
            data: {
                'class_id': class_id
            },
            dataType: "json",
            success: function(data) {
                // alert(data);
                $.each(data, function(i, obj) {
                    div_data += "<option value=" + obj.section_id + ">" + obj
                        .section + "</option>";
                });
                $('#section_id').append(div_data);
            }
        });
    });

});



function getSectionByClass(class_id, section_id) {
    if (class_id != "" && section_id != "") {
        $('#section_id').html("");
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        div_data += '<option value="all">All</option>';

        $.ajax({
            type: "GET",
            url: base_url + "sections/getByClass_report",
            data: {
                'class_id': class_id
            },
            dataType: "json",
            success: function(data) {
                // alert(data);
                console.log(data);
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
</script>