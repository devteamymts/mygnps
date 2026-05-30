
<style type="text/css">
    @media print
    {
        .no-print, .no-print *
        {
            display: none !important;
        }
    }
</style>
<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-calendar-check-o"></i> <?php echo 'Delete Fees List'; ?> <small> </small>        </h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">


                <div class="box box-info" id="attendencelist">
                    <div class="box-header with-border" >
                        <div class="row">
                            <div class="col-md-4 col-sm-4">
                                <h3 class="box-title"><i class="fa fa-users"></i><?php echo 'Delete Fees Report' ?></h3>
                            </div>
                            <div class="col-md-8 col-sm-8">
                                <div class="lateday">

                                </div>

                            </div>
                        </div></div>
                    <div class="box-body table-responsive">

                        <div class="mailbox-controls">
                            <div class="pull-right">
                            </div>
                        </div>
                        <div class="download_label"><?php echo 'Delete Payment List'; ?></div>
                        <table class="table table-striped table-bordered table-hover example xyz">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Date of Entry</th>
                                <th>Cancellation Date</th>
                                <th>Admission No.</th>
                                <th>Student Name</th>
                                <th>Class</th>
                                <th>Fees Group</th>
                                <th>Fees Code</th>
                                <th>Payment Mode</th>
                                <th>Amount</th>
                                <th>Discount</th>
                                <th>Fine</th>
                                <th>Paid</th>
                                <th>Cancellation Note</th>
                                <th>Cancelled By</th>
                            </tr>
                            </thead>
                            <tbody>

                            <?php foreach ($lists as $key => $list) {
                                if($key != 'title') { ?>
                                <tr>
                                    <td><?= $key ?></td>
                                    <td><?= $list['date_of_entry']; ?></td>
                                    <td><?= $list['cancellation_date']; ?></td>
                                    <td><?= $list['admission_no']; ?></td>
                                    <td><?= $list['student_name']; ?></td>
                                    <td><?= $list['class']; ?></td>
                                    <td><?= $list['fees_group']; ?></td>
                                    <td><?= $list['fees_code']; ?></td>
                                    <td><?= $list['payment_mode']; ?></td>
                                    <td><?= $list['amount']; ?></td>
                                    <td><?= $list['discount']; ?></td>
                                    <td><?= $list['fine']; ?></td>
                                    <td><?= $list['paid']; ?></td>
                                    <td><?= $list['details']; ?></td>
                                    <td><?= $list['action_by']; ?></td>
                                </tr>
                            <?php } } ?>

                            </tbody>
                        </table>

                    </div>
                </div>

    </section>
</div>