

<style type="text/css">
    .table .pull-right {
        text-align: initial;
        width: auto;
        float: right !important;
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-gears"></i> <?php echo $this->lang->line('system_settings'); ?>
        </h1>
    </section>


    <!-- Main content -->
    <section class="content">
        <div class="row">

            <div class="col-md-12">
                <div class="nav-tabs-custom theme-shadow">
                    <ul class="nav nav-tabs pull-right">

                        <li>
                            <a href="#tab_staff" data-toggle="tab"><?php echo $this->lang->line('staff') ?></a>
                        </li>

                        <li>
                            <a href="#tab_parent" data-toggle="tab"><?php echo $this->lang->line('parent') ?></a>
                        </li>

                        <li>
                            <a href="#tab_students" data-toggle="tab"><?php echo $this->lang->line('student') ?></a>
                        </li>

                        <li class="active">
                            <a href="#tab_vendors" data-toggle="tab">Vendors</a>
                        </li>

                        <li class="pull-left header"><?php echo $this->lang->line('users'); ?></li>
                    </ul>

                    <div class="tab-content">

                        <div class="tab-pane active table-responsive" id="tab_vendors">
                            <div class="download_label"> Vendor</div>
                            <div class="pull-right mb-5">
                                <button class="btn btn-primary" data-toggle="modal" data-target="#vendorModal"
                                    onclick="resetVendorModal()">
                                    <i class="fa fa-plus"></i> Add Vendor
                                </button>


                            </div>
                            <table class="table  table-striped table-bordered table-hover example mt-5" cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th>S.NO</th>
                                        <th>Vendor Name</th>
                                        <th>Email</th>
                                        <th>Mobile Number</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    if (!empty($vendor_list)) {
                                        foreach ($vendor_list as $vendors) { ?>
                                            <tr>
                                                <td><?= $i; ?></td>

                                                <td><?= $vendors->vendor_name; ?></td>
                                                <td><?= $vendors->email; ?></td>

                                                <td><?= $vendors->mobile_number; ?></td>
                                                <td><?php if ($vendors->is_active == 0) {
                                                    echo 'Active';
                                                } else {
                                                    echo 'inActive';
                                                } ?>

                                                </td>
                                                <td>
                                                    <a href="javascript:void(0);" class="editVendor"
                                                        data-id="<?= $vendors->id; ?>"
                                                        data-name="<?= htmlspecialchars($vendors->vendor_name); ?>"
                                                        data-email="<?= htmlspecialchars($vendors->email); ?>"
                                                        data-number="<?= htmlspecialchars($vendors->mobile_number); ?>">
                                                        <li class="fa fa-pencil"></li>
                                                    </a>
                                                   
                                                </td>
                                               
                                               <td> <a href="javascript:void(0);" class="deleteVendor"  data-id="<?= $vendors->id; ?>"><i class="fa fa-remove"></i></a></td>


                                            </tr>

                                            <?php
                                            $i++;
                                        }
                                    } ?>

                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane table-responsive" id="tab_students">
                            <div class="download_label"><?php echo $this->lang->line('users'); ?></div>
                            <table class="table table-striped table-bordered table-hover example" cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                        <th><?php echo $this->lang->line('student_name'); ?></th>
                                        <th><?php echo $this->lang->line('username'); ?></th>
                                        <th><?php echo $this->lang->line('class'); ?></th>
                                        <th><?php echo $this->lang->line('father_name'); ?></th>

                                        <th><?php echo $this->lang->line('mobile_no'); ?></th>

                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($studentList)) {
                                        $count = 1;
                                        foreach ($studentList as $student) {
                                            ?>
                                            <tr>
                                                <td><?php echo $student['admission_no']; ?></td>
                                                <td>
                                                    <a
                                                        href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>"><?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                                    </a>
                                                </td>
                                                <td><?php echo $student['username']; ?></td>
                                                <td><?php echo $student['class'] . "(" . $student['section'] . ")" ?></td>
                                                <td><?php echo $student['father_name']; ?></td>

                                                <td><?php echo $student['mobileno']; ?></td>

                                                <td class="relative">
                                                    <div class="material-switch pull-right">

                                                        <input id="student<?php echo $student['user_tbl_id'] ?>"
                                                            name="someSwitchOption001" type="checkbox" data-role="student"
                                                            class="chk" data-rowid="<?php echo $student['user_tbl_id'] ?>"
                                                            value="checked" <?php if ($student['user_tbl_active'] == "yes")
                                                                echo "checked='checked'"; ?> />
                                                        <label for="student<?php echo $student['user_tbl_id'] ?>"
                                                            class="label-success"></label>
                                                    </div>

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
                        <!-- /.tab-pane -->
                        <div class="tab-pane table-responsive" id="tab_parent">
                            <div class="download_label"><?php echo $this->lang->line('users'); ?></div>
                            <table class="table table-striped table-bordered table-hover example" cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('guardian_name'); ?></th>
                                        <th><?php echo $this->lang->line('guardian_phone'); ?></th>
                                        <th><?php echo $this->lang->line('username'); ?></th>

                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($parentList)) {

                                        $count = 1;
                                        foreach ($parentList as $parent) {
                                            ?>
                                            <tr>
                                                <td><?php echo $parent->guardian_name; ?></td>
                                                <td><?php echo $parent->guardian_phone; ?></td>
                                                <td><?php echo $parent->username; ?></td>
                                                <td class="relative">
                                                    <div class="material-switch pull-right">

                                                        <input id="parent<?php echo $parent->id ?>" name="someSwitchOption001"
                                                            type="checkbox" class="chk"
                                                            data-rowid="<?php echo $parent->parent_id ?>" data-role="parent"
                                                            value="checked" <?php if ($parent->is_active == "yes")
                                                                echo "checked='checked'"; ?> />
                                                        <label for="parent<?php echo $parent->id ?>"
                                                            class="label-success"></label>
                                                    </div>

                                                </td>
                                            </tr>

                                            <?php
                                        }
                                    }


                                    ?>

                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane table-responsive" id="tab_staff">
                            <div class="download_label"><?php echo $this->lang->line('users'); ?></div>
                            <table class="table table-striped table-bordered table-hover example" cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>

                                        <th><?php echo $this->lang->line('staff_id'); ?></th>
                                        <th><?php echo $this->lang->line('name'); ?></th>
                                        <th><?php echo $this->lang->line('email'); ?></th>
                                        <th><?php echo $this->lang->line('role'); ?></th>
                                        <th><?php echo $this->lang->line('designation'); ?></th>
                                        <th><?php echo $this->lang->line('department'); ?></th>
                                        <th><?php echo $this->lang->line('phone'); ?></th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($staffList)) {
                                        $count = 1;
                                        foreach ($staffList as $staff) {
                                            ?>
                                            <tr>

                                                <td class="mailbox-name"> <?php echo $staff['employee_id'] ?></td>
                                                <td class="mailbox-name"> <a
                                                        href="<?php echo base_url(); ?>admin/staff/profile/<?php echo $staff['id']; ?>"><?php echo $staff['name'] ?></a>
                                                </td>
                                                <td class="mailbox-name"> <?php echo $staff['email'] ?></td>
                                                <td class="mailbox-name"> <?php echo $staff['role'] ?></td>
                                                <td class="mailbox-name"> <?php echo $staff['designation'] ?></td>
                                                <td class="mailbox-name"> <?php echo $staff['department'] ?></td>

                                                <td class="mailbox-name"> <?php echo $staff['contact_no'] ?></td>
                                                <td class="relative">
                                                    <div class="material-switch pull-right">

                                                        <input id="staff<?php echo $staff['id'] ?>" name="someSwitchOption001"
                                                            type="checkbox" class="chk" data-rowid="<?php echo $staff['id'] ?>"
                                                            data-role="staff" value="checked" <?php if ($staff['is_active'] == 1)
                                                                echo "checked='checked'"; ?> />
                                                        <label for="staff<?php echo $staff['id'] ?>"
                                                            class="label-success"></label>
                                                    </div>

                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        $count++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- /.tab-pane -->
                    </div>
                    <!-- /.tab-content -->
                </div>
            </div>
        </div>
    </section>
</div>
<?php if ($this->session->flashdata('open_modal')): ?>
    <script>
        $(document).ready(function () {
            $('#vendorModal').modal('show');

        });

    </script>
<?php endif; ?>

<div class="modal fade" id="vendorModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Add Vendor</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form  method="post" id="vendorCreate">
                <div class="modal-body">



                    <input type="hidden" name="vendor_id" id="vendor_id" value="">
                    <div class="form-group">
                        <label>Vendor Name</label>
                        <input type="text" class="form-control" name="vend_name" id="vend_name"
                            
                            oninput="this.value = this.value.replace(/^[\s]+|[^a-zA-Z., ]/g, '');" required value="<?php echo set_value('vend_name') ?>">
                        <span class="text-danger"><?php echo $this->session->flashdata('error_name'); ?></span>

                    </div>

                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="text" class="form-control" name="number" id="number"
                            maxlength="10"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')" required value="<?php echo set_value('number') ?>" >
                        <span class="text-danger"><?php echo $this->session->flashdata('error_number'); ?></span>

                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" id="email"
                            oninput="this.value = this.value.replace(/^\s+/, '')"
                            required  value="<?php echo set_value('email') ?>">
                        <span class="text-danger"><?php echo $this->session->flashdata('error_email'); ?></span>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="submit">Save</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>

            </form>

        </div>
    </div>
</div>



<script type="text/javascript">
    $(document).ready(function () {

        $(document).on('click', '.chk', function () {
            var checked = $(this).is(':checked');
            var rowid = $(this).data('rowid');
            var role = $(this).data('role');
            if (checked) {
                if (!confirm('Are you sure you active account?')) {
                    $(this).removeAttr('checked');
                } else {
                    var status = "yes";
                    changeStatus(rowid, status, role);

                }
            } else if (!confirm('Are you sure you deactive account?')) {
                $(this).prop("checked", true);
            } else {
                var status = "no";
                changeStatus(rowid, status, role);

            }
        });
    });



document.addEventListener("DOMContentLoaded", function () {
    const flash = document.getElementById("flashMessage");
    if (flash) {
        setTimeout(() => {
            flash.style.display = "none"; // hides after 3 seconds
        }, 3000);
    }
});





$(document).ready(function() {
    $('#vendorCreate').on('submit', function(e) {
    e.preventDefault(); // prevent normal form submission

    var form = $(this);
    var formData = form.serialize();
    var base_url = '<?php echo base_url("admin/users/create"); ?>';

    $.ajax({
        url: base_url,
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                // show success toast
                successMsg(response.msg);

                // close modal and reset form
                $('#vendorModal').modal('hide');
                location.reload();

               

            } else {
                // show validation errors if present
                if (response.errors) {
                    $('#vend_name').next('.text-danger').text(response.errors.vend_name || '');
                    $('#number').next('.text-danger').text(response.errors.number || '');
                    $('#email').next('.text-danger').text(response.errors.email || '');
                } else {
                    toastr.error(response.msg || 'Something went wrong!');
                }
            }
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
            toastr.error('Something went wrong!');
        }
    });
});

});


    $(document).ready(function () {
        $('.editVendor').click(function () {
            var id = $(this).data('id');
            var name = $(this).data('name');
            var email = $(this).data('email');
            var number = $(this).data('number');
            var status = $(this).data('status');
            // Fill form inputs
            $('#vendor_id').val(id);
            $('#vend_name').val(name);
            $('#email').val(email);
            $('#number').val(number);
            $('#status').val(status);

            // Change modal title
            $('#vendorModalTitle').text('Edit Vendor Details');

            // Open modal
            $('#vendorModal').modal('show');
            $('#submit').text('Update');
        });
    });
    function resetVendorModal() {

        $('#vendorModalTitle').text('Add Vendor');
        $('#submit').text('Save');
        $('#vendor_id').val('');
        $('#vend_name').val('');
        $('#email').val('');
        $('#number').val('');
    }

    function changeStatus(rowid, status, role) {


        var base_url = '<?php echo base_url() ?>';

        $.ajax({
            type: "POST",
            url: base_url + "admin/users/changeStatus",
            data: { 'id': rowid, 'status': status, 'role': role },
            dataType: "json",
            success: function (data) {
                successMsg(data.msg);
            }
        });
    }

    $('.deleteVendor').click(function () {
    var base_url = '<?php echo base_url(); ?>';

    // Get data attributes from clicked button
    var rowid = $(this).data('id');
   

    // Confirm deletion (optional)
    if (!confirm('Are you sure you want to delete this vendor?')) {
        return;
    }

    $.ajax({
        type: "POST",
        url: base_url + "admin/users/deleteVendor",
        data: { id: rowid },
        dataType: "json",
        success: function (data) {
            if(data.success){
                successMsg(data.msg); // call your success message function
                // optionally remove the row from table
                $('#vendorRow' + rowid).remove();
                location.reload();
            } else {
                errorMsg(data.msg);
            }
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
            errorMsg('Something went wrong!');
        }
    });
});


    

</script>