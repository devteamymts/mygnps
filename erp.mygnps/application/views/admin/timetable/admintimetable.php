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
                        <form action="<?php echo site_url('admin/timetable/getteachertimetable'); ?>" id="getTimetable"
                            class="row">
                            <div class="col-lg-4 col-md-4 col-sm-4">
                                <div class="form-group">
                                    <label for="teacher"><?php echo $this->lang->line('teachers'); ?><small class="req">
                                            *</small></label>
                                    <select class="form-control" name="teacher" id="teacher">
                                        <option value=""><?php echo $this->lang->line('select') ?></option>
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

                                        <button type="button" class="btn btn-primary btn-sm smallbtn28 ml-2"
                                            id="transfer">
                                            Transfer Timetable
                                        </button>
                                    </div>
                                </div>


                            </div>
                        </form>
                        <div class="timetable_data table-responsive clearboth">

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div id="transfertimetablemodel" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xl">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"> Transfer Timetable
                </h4>
            </div>
            <div class="modal-body">
                <form role="form" id="transfertimetable"
                    action="<?php echo site_url('admin/timetable/transfertimetable') ?>" method="post">

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Previous Teacher</label><small class="req"> *</small>
                                <select autofocus="" id="pre_tea" name="pre_tea" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php
                                    foreach ($staff_list as $staff) {
                                    ?>
                                    <option value="<?php echo $staff['id'] ?>" <?php
                                                                                    if (set_value('pre_tea') == $staff['id']) {
                                                                                        echo "selected=selected";
                                                                                    }
                                                                                    ?>>
                                        <?php echo $staff["name"] . " " . $staff["surname"] ; ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                                <span class="text-danger"><?php echo form_error('pre_tea'); ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Transfer To</label><small class="req"> *</small>
                                <select autofocus="" id="transfer_to" name="transfer_to" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php
                                    foreach ($staff_list as $trans) {
                                    ?>
                                    <option value="<?php echo $trans['id'] ?>" <?php
                                                                                    if (set_value('transfer_to') == $trans['id']) {
                                                                                        echo "selected=selected";
                                                                                    }
                                                                                    ?>>
                                        <?php echo $trans["name"] . " " . $trans["surname"] ; ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                                <span class="text-danger"><?php echo form_error('transfer_to'); ?></span>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="submit" name="search" value="search_filter"
                                class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i>
                                Transfer</button>
                        </div>

                    </div>
                </form>


            </div>

        </div>

    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
$(document).on('click', '#transfer', function() {

    $('#transfertimetable')[0].reset();


    $('#transfertimetablemodel').modal('show');

});


$("form#transfertimetable").on('submit', function(e) {

    e.preventDefault();
    if (!confirm("Are you sure you want to submit this form?")) {
        return; //  stop submit
    }
    var form = $(this);
    var $this = form.find("button[type=submit]:focus");
    var url = form.attr('action');

    $.ajax({
        url: url,
        type: "POST",
        data: new FormData(this),
        dataType: 'json',
        processData: false,
        contentType: false,

        success: function(res) {

            // alert(JSON.stringify(res)); // debugging only
            console.log(res);

            if (res.status == 1) {
                toastr.success(res.msg);
                setTimeout(function() {
                    location.reload();
                }, 500);
            } else {
                toastr.error(res.msg);
                $("#transfertimetable")[0].reset();
            }
        },

        error: function() {
            alert("Error occurred. Please try again");
        },

        complete: function() {
            $this.button('reset');
        }
    });

});
</script>
<script type="text/javascript">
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
</script>