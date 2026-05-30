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
    /* use #ccc if black is too dark */
}

/* FORCE TABLE CELL COLORS */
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


                    <?php if(!empty($class_teacher)){?>
                    <div class="box box-primary">

                        <div class="box-body">
                            <div class="table-responsive mailbox-messages">
                                <div class="download_label"><?php echo $this->lang->line('class_teacher_list'); ?></div>




                                <h3>Class Teachers List </h3>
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


                                <table class="table table-bordered" id="teacherTable">
                                    <thead>
                                        <tr>

                                            <th>Si.No</th>
                                            <th>Class</th>
                                            <th>Section</th>
                                            <th>Class Teacher</th>





                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php 
                                        $i=1;
                                        foreach ($class_teacher as $row) { ?>
                                        <tr>

                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $row->class_id; ?></td>
                                            <td><?php echo $row->section_id; ?></td>
                                            <td><?php echo $row->name." ".$row->surname;?></td>



                                        </tr>

                                        <?php 
                                    $i++;
                                    } ?>

                                    </tbody>
                                </table>


                                <form id="excel_submit_form" method="post"
                                    action="<?= base_url('admin/timetable/classteacher_excel') ?>">
                                    <input type="hidden" name="class_teacher"
                                        value='<?= htmlspecialchars(json_encode($class_teacher), ENT_QUOTES, "UTF-8"); ?>'>

                                </form>

                                <!-- PDF Form -->
                                <form id="pdf_submit_form" method="post"
                                    action="<?= base_url('admin/timetable/classteacher_pdf') ?>">
                                    <input type="hidden" name="class_teacher"
                                        value='<?= htmlspecialchars(json_encode($class_teacher), ENT_QUOTES, "UTF-8"); ?>'>

                                </form>

                                <!-- /.table -->
                            </div><!-- /.box-body -->
                        </div><!-- /.mail-box-messages -->
                    </div>
                    <?php     }else { ?>
                    <p class="text-danger">No data found</p>
                    <?php } ?>




                </div>
            </div>
        </div>
</div>
</section>