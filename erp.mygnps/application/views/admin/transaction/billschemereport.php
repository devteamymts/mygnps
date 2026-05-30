<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style>
    .d-none {
        display: none;
    }
    .dt-button {
    background-color: #28a745 !important; /* green background */
    color: white !important;
    border: none;
    border-radius: 5px;
    padding: 6px 12px;
    margin-right: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.dt-button:hover {
    background-color: #218838 !important;
}

.dt-button.buttons-pdf {
    background-color: #dc3545 !important; /* red for PDF */
}

.dt-button.buttons-pdf:hover {
    background-color: #b02a37 !important;
}

</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?>
            <small><?php echo $this->lang->line('filter_by_name1'); ?></small>
        </h1>
    </section>

    <section class="content">
        <?php $this->load->view('reports/_finance'); ?>
 

        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?>
                        </h3>
                    </div>

                    <!-- Search form -->
                    <form action="<?php echo site_url('admin/transaction/billschemereport') ?>" method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
                                        <select id="class_id" name="class_id[]" class="form-control select2" multiple>
                                            <option value="0" <?= (isset($class_id) && in_array('0', (array)$class_id)) ? 'selected' : ''; ?>
>Select All</option>
                                            <option value="pre-primary" <?= (isset($class_id) && in_array('pre-primary', (array)$class_id)) ? 'selected' : ''; ?>>Pre Primary</option>
                                            <option value="class-(1-5)" <?= (isset($class_id) && in_array('class-(1-5)', (array)$class_id)) ? 'selected' : ''; ?>>Class 1 to 5</option>
                                            <option value="class-(6-8)" <?= (isset($class_id) && in_array('class-(6-8)', (array)$class_id)) ? 'selected' : ''; ?>>Class 6 to 8</option>
                                            <option value="class-(9&10)" <?= (isset($class_id) && in_array('class-(9&10)', (array)$class_id)) ? 'selected' : ''; ?>>Class 9th & 10th</option>
                                            <option value="class-(11&12)" <?= (isset($class_id) && in_array('class-(11&12)', (array)$class_id)) ? 'selected' : ''; ?>>Class 11th & 12th</option>

                                            <?php if (!empty($classlist)) { 
                                               foreach ($classlist as $class) { ?>
                                                      <option value="<?= $class['id']; ?>" 
                                                        <?= (isset($class_id) && in_array($class['id'], (array)$class_id)) ? 'selected' : ''; ?>>
                                                        <?= $class['class']; ?>
                                                          </option>
                                           <?php } } ?>
                                        </select>

                                        <span class="text-danger"><?php echo form_error('class_id[]'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary btn-sm pull-right">
                                <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?>
                            </button>
                        </div>
                    </form>

                    <!-- Bill Scheme Report Table -->
                    <div class="row">
                        <div id="transfee">
                            <div class="box-header ptbnull">
                                <h3 class="box-title titlefix">
                                    <i class="fa fa-users"></i> <?php echo $this->lang->line('bill_scheme_report'); ?>
                                </h3>
                            </div>

                            <div class="box-body table-responsive">
                                <div class="download_label">
                                    <?php echo $this->lang->line('bill_scheme_report') . "<br>"; ?>
                                </div>

                                <!-- <a class="btn btn-default btn-xs pull-right" id="print" onclick="printDiv()"><i class="fa fa-print"></i></a> -->
                                <!-- <button class="btn btn-default btn-xs pull-right" id="btnExport" onclick="fnExcelReport();">
                                    <i class="fa fa-file-excel-o"></i>
                                </button> -->

                                <table id="headerTable" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SL.NO</th>
                                            <th><?php echo $this->lang->line('student_name'); ?></th>
                                            <th><?php echo $this->lang->line('admission_no'); ?></th>
                                            <th><?php echo $this->lang->line('father_name'); ?></th>
                                            <th><?= $this->lang->line('class') ?></th>
                                            <th><?php echo $this->lang->line('section_name'); ?></th>
                                            <th>RTE</th>
                                            <th>Applied Fee Master</th>
                                        </tr>
                                    </thead>
                                    <tbody>      
                                        <?php if (!empty($resultlist)) {
                                            $sl = 1;
                                            foreach ($resultlist as $student) { ?>
                                                <tr>
                                                    <td><?php echo $sl++; ?></td>
                                                    <td><?php echo htmlspecialchars($student['firstname'] . ' ' . $student['lastname']); ?></td>
                                                    <td><?php echo htmlspecialchars($student['admission_no']); ?></td>
                                                    <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($student['class']); ?></td>
                                                    <td><?php echo htmlspecialchars($student['section']); ?></td>
                                                    <td><?php echo htmlspecialchars($student['rte']); ?></td>
                                                    <td><?php echo htmlspecialchars($student['group_names']); ?></td>
                                                </tr>
                                            <?php }
                                        } else { ?>
                                            <tr><td colspan="4" class="text-center">No records found.</td></tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal -->
<div class="modal fade" id="feesReminderEdit" tabindex="-1" role="dialog" aria-labelledby="feesReminderEditLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="feesReminderEditLabel">Edit Fees Reminder</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <select name="feesgroup[]" id="feesgroup" class="form-control" multiple>
                    <?php foreach ($feegroupList as $feesgroups) { ?>
                        <option value="<?= $feesgroups['id'] ?>"><?= $feesgroups['name'] ?></option>
                    <?php } ?>
                </select>

                <select name="feetypes[]" id="feetypes" class="form-control" multiple style="margin-top:15px;">
                    <?php foreach ($feetypeList as $feetypes) { ?>
                        <option value="<?= $feetypes['id'] ?>"><?= $feetypes['type'] ?></option>
                    <?php } ?>
                </select>

                <h6>Update if you want</h6>
                <select name="feesgroups" id="feesgroups" class="form-control">
                    <?php foreach ($feegroupList as $feesgroups) { ?>
                        <option value="<?= $feesgroups['id'] ?>"><?= $feesgroups['name'] ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
            <input type="text" id="session_id" hidden>
        </div>
    </div>
</div>
<style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #e4e4e4;
        border: 1px solid #333;
        border-radius: 4px;
        cursor: default;
        float: left;
        margin-right: 5px;
        margin-top: 5px;
        padding: 0 5px;
        color: #333;
    }
</style>

<!-- ✅ Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>

$('.select2').select2();


   
    function removeElement() {
        document.getElementById("imgbox1").style.display = "block";
    }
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
                    $('#section_id').html(div_data);
                }
            });
        }
    }
    $(document).ready(function () {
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

                    $('#section_id').html(div_data);
                }
            });
        });
        $(document).on('change', '#section_id', function (e) {
            getStudentsByClassAndSection();
        });
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
    });
    function getStudentsByClassAndSection() {
        $('#student_id').html("");
        var class_id = $('#class_id').val();
        var section_id = $('#section_id').val();
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $.ajax({
            type: "GET",
            url: base_url + "student/getByClassAndSection",
            data: { 'class_id': class_id, 'section_id': section_id },
            dataType: "json",
            success: function (data) {
                $.each(data, function (i, obj) {
                    div_data += "<option value=" + obj.id + ">" + obj.firstname + " " + obj.lastname + "</option>";
                });
                $('#student_id').append(div_data);
            }
        });
    }

    $(document).ready(function () {
        $("ul.type_dropdown input[type=checkbox]").each(function () {
            $(this).change(function () {
                var line = "";
                $("ul.type_dropdown input[type=checkbox]").each(function () {
                    if ($(this).is(":checked")) {
                        line += $("+ span", this).text() + ";";
                    }
                });
                $("input.form-control").val(line);
            });
        });
    });

  

    $(document).ready(function () {
    $('#feesReminderEdit').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);

        // Get comma-separated IDs and split into arrays
        var groupIds = button.data('feesgroups_id')?.toString().split(',') || [];
        var feeTypeIds = button.data('feetypes_id')?.toString().split(',') || [];
        var stu_session_id = button.data('student_session_id');
$('#session_id').val(stu_session_id);
        var modal = $(this);

        // Set multiple selected values in both dropdowns
        modal.find('#feesgroup').val(groupIds);
        modal.find('#feetypes').val(feeTypeIds);

        // If using Select2 or similar plugin
        modal.find('#feesgroup').trigger('change');
        modal.find('#feetypes').trigger('change');
    });
});
$(document).ready(function() {
    $('#feesgroup, #feetypes').select2({ width: '100%' });
});




    
</script>