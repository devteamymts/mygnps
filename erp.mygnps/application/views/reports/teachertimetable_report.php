<style type="text/css">
@media(max-width:767px) {
    .dhide {
        display: none !important
    }
}
</style>
<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> Timetable --r
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">


                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('teacher') . " " . $this->lang->line('time') . " " . $this->lang->line('table'); ?>
                        </h3>
                        <div class="box-tools pull-right">
                        </div>
                    </div>

                    <div class="box-body">
                        <form action="<?php echo site_url('admin/timetable/teachertimetable_report'); ?>"
                            id="getTimetable" class="row" method="post">
                            <div class="col-lg-4 col-md-4 col-sm-4">
                                <div class="form-group">
                                    <label for="teacher"><?php echo $this->lang->line('teachers'); ?><small class="req">
                                            *</small></label>
                                    <select class="form-control" name="teacher" id="teacher">
                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                        <option value="all">All</option>
                                        <?php
                                        if (!empty($staff_list)) {
                                            foreach ($staff_list as $staff_key => $staff_value) {
                                                ?>
                                        <option value="<?php echo $staff_value['id']; ?>">
                                            <?php echo $staff_value["name"] . " " . $staff_value["surname"] . " (" . $staff_value['employee_id'] . ")"; ?>
                                        </option>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4">
                                <div class="form-group d-flex justify-content-between align-items-center">
                                    <label class="dhide" style="visibility:hidden;">
                                        <?php echo $this->lang->line('teacher') ?>
                                    </label>

                                    <div>
                                        <button type="submit" class="btn btn-primary btn-sm smallbtn28" id="load"
                                            data-loading-text="<i class='fa fa-spinner fa-spin'></i> Please wait">
                                            <?php echo $this->lang->line('search') ?>
                                        </button>


                                    </div>
                                </div>


                            </div>
                        </form>
                        <?php  if (!empty($timetable)) { ?>
                        <div class="timetable_data table-responsive clearboth">
                            <div class="box box-primary">
                                <h4> Teacher Timetable Report </h4>




                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary btn-sm" style="margin-top: -58px"
                                        form="pdf_submit_form">
                                        <i class="fa fa-file-pdf-o"></i> Export PDF
                                    </button>
                                    <!-- <button type="submit" class="btn btn-danger btn-sm" style="margin-top: -58px"
                                        form="excel_submit_form">
                                        <i class="fa fa-file-pdf-o"></i> Export Excel
                                    </button> -->
                                </div>
                                <?php
$allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

// print_r($timetable);die;


$teacherTimetables = [];

// Organize timetable by staff_id and day
foreach ($timetable as $day => $rows) {
    if (empty($rows)) continue;

    foreach ($rows as $row) {
        $teacherTimetables[$row->staff_id][$day][$row->period_id][] = $row;
    }
}
?>

    <?php foreach ($teacherTimetables as $staff_id => $teacherTable): ?>
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">
                    <?php
                    // get first row to display teacher name
                    $firstDay = array_key_first(array_filter($teacherTable));
                    $firstPeriod = array_key_first($teacherTable[$firstDay]);
                    $firstRow = $teacherTable[$firstDay][$firstPeriod][0];
                    echo 'Teacher : ' . $firstRow->name . ' ' . $firstRow->surname;
                    ?>
                </h3>
            </div>

            <div class="box-body">
                <table class="table table-striped table-bordered text-center">
                    <thead>
                        <tr>
                            <th>Day / Period</th>
                            <?php foreach ($period_details as $period): ?>
                                <th><?php echo $period['name']; ?><br>
                                    <small><?php echo $period['start_time'] . ' - ' . $period['end_time']; ?></small>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allDays as $day): ?>
                        <tr>
                            <td class="text-left"><strong><?php echo $day; ?></strong></td>

                            <?php foreach ($period_details as $period): 
                                $recordsByDay = isset($teacherTable[$day][$period['id']]) ? $teacherTable[$day][$period['id']] : [];
                            ?>
                            <td style="vertical-align: top;">
                                <?php if (!empty($recordsByDay)): ?>
                                    <?php foreach ($recordsByDay as $tm): ?>
                                        <div class="attachment-block clearfix">
                                            <strong class="text-green">
                                                <?php echo $this->lang->line('class'); ?>: <?php echo $tm->class . ' (' . $tm->section . ')'; ?>
                                            </strong><br>
                                            <b class="text-green">
                                                <?php echo $this->lang->line('subject'); ?>: <?php echo $tm->subject_name; ?>
                                                
                                            </b><br>
                                            <strong class="text-green">
                                                <?php echo $this->lang->line('room_no'); ?>: <?php echo $tm->room_no; ?>
                                            </strong>
                                            <hr style="margin:4px 0;">
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="attachment-block clearfix"><b>Free</b></div>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach;


        
} else { ?>
                                <div class="alert alert-info">
                                    <?php echo $this->lang->line('no_record_found'); ?>
                                </div>
                                <?php } ?>
                            </div>
                            <!-- <form id="excel_submit_form" method="post"
                                action="<?= base_url('admin/timetable/teacher_busy_excel') ?>">
                                <input type="hidden" name="teacher_busy_count"
                                    value='<?= htmlspecialchars(json_encode($timetable), ENT_QUOTES, "UTF-8"); ?>'>
                                <input type="hidden" name="teachers"
                                    value='<?= htmlspecialchars(json_encode($alldays), ENT_QUOTES, "UTF-8"); ?>'>
                            </form> -->

                            <!-- PDF Form -->
                            <form id="pdf_submit_form" method="post"
                                action="<?= base_url('admin/timetable/teacher_timetable_pdf') ?>">
                                <input type="hidden" name="timetable"
                                    value='<?= htmlspecialchars(json_encode($timetable), ENT_QUOTES, "UTF-8"); ?>'>
               <input type="hidden" name="days"
                        value='<?= htmlspecialchars(json_encode($days), ENT_QUOTES, 'UTF-8'); ?>'>
                    <input type="hidden" name="period_details"
                        value='<?= htmlspecialchars(json_encode($period_details), ENT_QUOTES, 'UTF-8'); ?>'>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</div>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- <script type="text/javascript">
$("form#getTimetable").submit(function(e) {

    e.preventDefault(); // avoid to execute the actual submit of the form.
    $this = $(this).find("button[type=submit]:focus");

    var form = $(this);
    var url = form.attr('action');

    $.ajax({
        type: "POST",
        url: url,
        data: form.serialize(), // serializes the form's elements.
        dataType: "json",
        beforeSend: function() {
            $this.button('loading');
        },
        success: function(data) {
            if (data.status == "0") {
                var message = "";
                $.each(data.error, function(index, value) {

                    message += value;
                });
                errorMsg(message);
            } else {
                $('.timetable_data').html(data.message);
            }

            $this.button('reset');
        },
        error: function(jqXHR, textStatus, errorThrown) {
            alert('An error occurred...');
            $this.button('reset');
        },
        complete: function() {
            $this.button('reset');
        }
    });


});
</script> -->