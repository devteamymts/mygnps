<?php

$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
//print_r();die;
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

/* FORCE FULL TABLE GRID */
.table-responsive .table-bordered {
    border-collapse: collapse !important;
}

.table-responsive .table-bordered th,
.table-responsive .table-bordered td {
    border: 1px solid #bdbaba59 !important;

}

.table-success {
    background-color: #d4edda !important;
}

.table-danger {
    background-color: #f8d7da !important;
}

.table-warning {
    background-color: #fff3cd !important;
}
</style>

<div class="content-wrapper" style="min-height: 946px;">

    <section class="content-header">

    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_timetable'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header ">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>

                    <form role="form" action="<?php echo base_url()?>admin/timetable/teacherfree_report" method="post"
                        class="">
                        <div class="box-body row">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Day <small class="req">*</small></label>
                                        <select class="form-control day" name="day" id="day" required>
                                            <option value=""><?php echo $this->lang->line('select') ?></option>
                                            <option value="all" <?= set_select('day','all'); ?>>ALL</option>
                                            <option value="Monday" <?= set_select('day','Monday'); ?>>Monday</option>
                                            <option value="Tuesday" <?= set_select('day','Tuesday'); ?>>Tuesday</option>
                                            <option value="Wednesday" <?= set_select('day','Wednesday'); ?>>Wednesday
                                            </option>
                                            <option value="Thursday" <?= set_select('day','Thursday'); ?>>Thursday
                                            </option>
                                            <option value="Friday" <?= set_select('day','Friday'); ?>>Friday</option>
                                            <option value="Saturday" <?= set_select('day','Saturday'); ?>>Saturday
                                            </option>
                                            <option value="Sunday" <?= set_select('day','Sunday'); ?>>Sunday</option>
                                        </select>
                                        <span class="text-danger"><?= form_error('day'); ?></span>
                                    </div>
                                </div>

                                <div class="col-sm-2" style="margin-top:25px;">
                                    <button type="submit" name="search" value="search_filter"
                                        class="btn btn-primary btn-sm">
                                        <i class="fa fa-search"></i> <?= $this->lang->line('search'); ?>
                                    </button>
                                </div>
                            </div>





                        </div>
                    </form>
                    <div class="text-right">
                                    <button type="submit" class="btn btn-primary btn-sm" style="margin-top: -58px"
                                        form="teacher_pdf_form">
                                        <i class="fa fa-file-pdf-o"></i> Export PDF
                                    </button>
                                    <!-- <button type="submit" class="btn btn-danger btn-sm" style="margin-top: -58px"
                                        form="excel_submit_form">
                                        <i class="fa fa-file-pdf-o"></i> Export Excel
                                    </button> -->
                                </div>
                    <?php
              if (!empty($teacher_free)) {
                                ?>


                    <div class="table-responsive">

                        <table class="table table-bordered text-center" id="freeTable">
                            <thead>
                                <tr>
                                    <th>Teacher</th>
                                    <?php
                                                foreach ($period_details as $period) {
	                                                ?>
                                    <th class="text text-center">
                                        <?php echo $period['name']; ?><br>

                                    </th>
                                    <?php
                                                }

                                                ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($teachers as $teacher) { ?>
                                <tr>
                                    <td width="15%">
                                        <span><?= $teacher['name']." ".$teacher['surname']; ?></span><br>

                                    </td>

                                    <?php foreach ($period_details as $period) { ?>

                                    <?php
    $tdClass = 'table-success'; 

    if ($period['id'] == 'lunch_period') {
        $tdClass = 'table-warning';
    } else {
        $is_busy = false;

        if (!empty($teacher_free)) {
            foreach ($teacher_free as $row) {
                if (
                    $row['staff_id'] == $teacher['id'] &&
                    $row['period_id'] == $period['id']
                ) {
                    $is_busy = true;
                    break;
                }
            }
        }

        if ($is_busy) {
            $tdClass = 'table-danger';
        }
    }
?>

                                    <td class="text-center <?= $tdClass ?>">
                                        <?php
        if ($is_busy) {
            echo 'BUSY';
        } else {
            echo 'FREE';
        }
    ?>
                                    </td>

                                    <?php } ?>

                                </tr>
                                <?php } ?>
                            </tbody>

                        </table>
                    </div>
                    <?php
                            }
                            ?>




                    <?php
              if (!empty($teacher_free_all)) {
                                ?>

                    <div class="table-responsive">


                        <table class="table table-bordered text-center" id="freeTable">
                            <thead>
                                <tr>
                                    <th>Teacher</th>
                                    <th>Day</th>
                                    <?php foreach ($period_details as $period) { ?>
                                    <th><?= $period['name']; ?></th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($teachers as $teacher) { ?>

                                <tr class="info">
                                    <td colspan="<?= count($period_details) + 2; ?>"
                                        style="text-align:left;font-weight:bold;">
                                        <?= $teacher['name'].' '.$teacher['surname']; ?>
                                    </td>
                                </tr>

                                <?php foreach ($selected_days as $day) { ?>
                                <tr>
                                    <td></td>
                                    <td><b><?= $day; ?></b></td>

                                    <?php foreach ($period_details as $period) { ?>

                                    <?php
                $is_busy = isset(
                    $busyMap[$teacher['id']][$day][$period['id']]
                );
                ?>

                                    <td class="<?= $is_busy ? 'table-danger' : 'table-success'; ?>">
                                        <?= $is_busy ? 'BUSY' : 'FREE'; ?>
                                    </td>

                                    <?php } ?>
                                </tr>
                                <?php } ?>

                                <?php } ?>
                            </tbody>



                        </table>
                    </div>
                    <?php
                            }
                            ?>

                    <form id="teacher_pdf_form" method="post"
                        action="<?= base_url('admin/timetable/teacher_free_pdf') ?>">
                        <input type="hidden" name="teachers"
                            value='<?= htmlspecialchars(json_encode($teachers), ENT_QUOTES, 'UTF-8'); ?>'>
                        <input type="hidden" name="period_details"
                            value='<?= htmlspecialchars(json_encode($period_details), ENT_QUOTES, 'UTF-8'); ?>'>
                        <input type="hidden" name="teacher_free"
                            value='<?= htmlspecialchars(json_encode($teacher_free), ENT_QUOTES, 'UTF-8'); ?>'>
                        <input type="hidden" name="teacher_free_all"
                            value='<?= htmlspecialchars(json_encode($teacher_free_all), ENT_QUOTES, 'UTF-8'); ?>'>
                        <input type="hidden" name="selected_days"
                            value='<?= htmlspecialchars(json_encode($selected_days), ENT_QUOTES, 'UTF-8'); ?>'>
                        <input type="hidden" name="busyMap"
                            value='<?= htmlspecialchars(json_encode($busyMap), ENT_QUOTES, 'UTF-8'); ?>'>
                    </form>



                </div>
            </div>
        </div>
</div>

</section>
<script>
$(document).ready(function() {
    $('#freeTable').DataTable({
        dom: 'Bfrtip', // REQUIRED for buttons
        buttons: [{
                extend: 'excelHtml5',
                title: 'Teacher_Free_Report'
            },
            {
                extend: 'pdfHtml5',
                title: 'Teacher Free Report',
                // orientation: 'landscape',
                pageSize: 'A4'
            }
        ]
    });
});
</script>