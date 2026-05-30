<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style>
    .d-none {
        display: none;
    }

    a {

        display: block;
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> <small>
                <?php echo $this->lang->line('filter_by_name1'); ?></small>
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_finance'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull">

                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>

                            <!-- Filter Form -->
                            <form action="<?php echo site_url('admin/transaction/financereport') ?>" method="post"
                                class="mb-4" id="myForm">
                                <div class="row">
                                    <!-- Class -->
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="class_id"><?php echo $this->lang->line('class'); ?> <small
                                                    class="req">*</small></label>
                                            <select id="class_id" name="class_id[]" class="form-control select2"
                                                multiple="multiple" required>
                                                <option value="0" <?= (isset($class_id) && in_array('0', (array) $class_id)) ? 'selected' : ''; ?>>Select All</option>

                                                <?php foreach ($classlist as $class): ?>
                                                    <option value="<?php echo $class['id']; ?>" <?= (isset($class_id) && in_array($class['id'], (array) $class_id)) ? 'selected' : ''; ?>>
                                                        <?php echo $class['class']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                        </div>
                                    </div>

                                    <!-- Section -->
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="section_id"><?php echo $this->lang->line('section'); ?> <small
                                                    class="req">*</small></label>
                                            <select id="section_id" name="section_id" class="form-control" required>
                                                <option value="">Select</option>
                                                <?php foreach ($section_list as $value): ?>
                                                    <option value="<?= $value['section_id']; ?>" <?= isset($section_id) && $section_id == $value['section_id'] ? 'selected' : ''; ?>>
                                                        <?= $value['section']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>

                                            <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary btn-sm" id="mySelect">
                                        <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?>
                                    </button>
                                </div>
                            </form>
                            <div class="box-header with-border d-flex justify-content-between align-items-center">
                                <h3 class="box-title">
                                    <i class="fa fa-search"></i><?php echo $this->lang->line('Fees_due_summary') ?>
                                </h3>
                            </div>
                        </div>
                        <div class="row">
                            <div class="box box-info">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Fee Due Summary </h3>
                                </div>

                                <div class="box-body table-responsive">
                                    <table class="table table-bordered table-striped text-center"
                                        id="financeReportTable">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th style="width:50px;">Sl. No</th>
                                                <th>Class</th>
                                                <th>Section</th>
                                                <th>Total Students</th>
                                                <th>RTE Students</th>
                                                <th>Non-RTE Students</th>
                                                <th>Admission Fees</th>
                                                <th>1st Installment</th>
                                                <th>2nd Installment</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $i = 1;
                                        $total_students = 0;
                                        $total_rte = 0;
                                        $total_non_rte = 0;

                                        $total_admission = 0;
                                        $total_first_install = 0;
                                        $total_second_install = 0;
                                        if (!empty($resultarray)):
                                            foreach ($resultarray as $row):
                                                // print_r($row);die;
                                                $total_students += $row['total_students'] ?? 0;
                                                $total_rte += $row['rte_count'] ?? 0;
                                                $total_non_rte += $row['non_rte_count'] ?? 0;

                                                // accumulate installment totals
                                                $total_admission += $row['installments']['Admission Fees'] ?? 0;
                                                $total_first_install += $row['installments']['1st Installment'] ?? 0;
                                                $total_second_install += $row['installments']['2nd Installment'] ?? 0;
                                                ?>
                                                <tbody>

                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['section_name']); ?></td>
                                                        <td><?php echo isset($row['total_students']) ? $row['total_students'] : 0; ?>
                                                        </td>
                                                        <td><?php echo isset($row['rte_count']) ? $row['rte_count'] : 0; ?></td>
                                                        <td><?php echo isset($row['non_rte_count']) ? $row['non_rte_count'] : 0; ?>
                                                        </td>
                                                        <td>
                                                            <a href="#"
                                                                onclick="redirectToBalanceReport('<?php echo $row['class_id']; ?>', '1' , '<?php echo $row['section_id']; ?>' )">
                                                                <?php echo isset($row['installments']['Admission Fees']) ? $row['installments']['Admission Fees'] : 0; ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="#"
                                                                onclick="redirectToBalanceReport('<?php echo $row['class_id']; ?>', '2','<?php echo $row['section_id'] ?>')">
                                                                <?php echo isset($row['installments']['1st Installment']) ? $row['installments']['1st Installment'] : 0; ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="#"
                                                                onclick="redirectToBalanceReport('<?php echo $row['class_id']; ?>', '11', '<?php echo $row['section_id'] ?>')">
                                                                <?php echo isset($row['installments']['2nd Installment']) ? $row['installments']['2nd Installment'] : 0; ?>
                                                            </a>
                                                        </td>

                                                    </tr>

                                                    <?php
                                            endforeach; ?>

                                                <tr class="bg-info font-weight-bold">
                                                    <td colspan="3" class="text-right">TOTAL</td>
                                                    <td><?php echo $total_students; ?></td>
                                                    <td><?php echo $total_rte; ?></td>
                                                    <td><?php echo $total_non_rte; ?></td>
                                                    <td><?php echo $total_admission; ?></td>
                                                    <td><?php echo $total_first_install; ?></td>
                                                    <td><?php echo $total_second_install; ?></td>
                                                </tr>


                                            <?php else:
                                            ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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

    .top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .dataTables_filter {
        float: left !important;
    }

    .dt-buttons {
        float: right !important;
    }
</style>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<!-- DataTables RowReorder JS -->
<script src="https://cdn.datatables.net/rowreorder/1.2.8/js/dataTables.rowReorder.min.js"></script>

<!-- Buttons Core JS -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>

<!-- HTML5 Export JS (Excel, CSV) -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<!-- Print Button -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<!-- PDF Export (pdfmake) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

<!-- Select2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script type="text/javascript">




    $('#financeReportTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'pdfHtml5',
            'excelHtml5',
            'csvHtml5',
            'print'
        ],
        pageLength: 100,
        ordering: true,
        searching: true,
        lengthChange: true,
        order: [[0, 'asc']]
    });






</script>

<script>


    function redirectToBalanceReport(class_id, fees_type_id, section_id) {
        // Fixed tab name ensures only one tab is used
        var targetName = "balanceReportTab";

        // Create a hidden POST form dynamically
        var form = document.createElement("form");
        form.method = "POST";
        form.action = "<?php echo site_url('admin/transaction/studentacademicreport'); ?>";
        form.target = targetName; // ✅ Reuse the same tab

        // Hidden inputs
        var inputClass = document.createElement("input");
        inputClass.type = "hidden";
        inputClass.name = "class_id[]";
        inputClass.value = class_id;
        form.appendChild(inputClass);

        var inputFeesType = document.createElement("input");
        inputFeesType.type = "hidden";
        inputFeesType.name = "fees_type_id";
        inputFeesType.value = fees_type_id;
        form.appendChild(inputFeesType);

        var inputSection = document.createElement("input");
        inputSection.type = "hidden";
        inputSection.name = "section_id";
        inputSection.value = section_id;
        form.appendChild(inputSection);

        // Append, submit, then remove
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }


</script>


<script type="text/javascript">
    $('.select2').select2();
    function removeElement() {
        document.getElementById("imgbox1").style.display = "block";
    }

    var selectedClassIds = <?= json_encode($class_id); ?>;
    var selectedSectionId = "<?= $section_id; ?>";

    //     window.onload = function () {
    //     const select = document.getElementById("mySelect");
    //     const form = document.getElementById("myForm");

    // if (select.value !== "") {
    //     form.submit();
    // }
    // };

    function getSectionByClass(class_id, section_id) {
        if (class_id != "" && section_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass_1",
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
    $('#class_id').on('change', function () {
        var class_ids = $(this).val();
        var section_dropdown = $('#section_id');
        section_dropdown.html('<option value="">Select</option>');

        if (!class_ids || class_ids.length === 0) return;

        var base_url = '<?php echo base_url() ?>';

        if (class_ids.includes('0')) {
            class_ids = 'all';
        }

        $.ajax({
            url: base_url + "sections/getByClass_1",
            type: "GET",
            data: { class_id: class_ids },
            dataType: "json",
            success: function (data) {
                var uniqueSections = {};
                $.each(data, function (i, obj) {
                    uniqueSections[obj.section_id] = obj.section;
                });

                var options = '<option value="0">Select All</option>';

                $.each(uniqueSections, function (id, name) {
                    // Auto select previously chosen section
                    var sel = (id == selectedSectionId) ? "selected" : "";
                    options += '<option value="' + id + '" ' + sel + '>' + name + '</option>';
                });

                section_dropdown.html(options);
            }
        });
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
        $.extend($.fn.dataTable.defaults, {
            ordering: true,
            paging: false,
            bSort: false,
            info: false
        });
    });
    $(document).ready(function () {
        $('#class_id').select2({
            placeholder: "Select Class",
            allowClear: true
        });
    });



    $(document).ready(function () {
        if (selectedClassIds && selectedClassIds.length > 0) {
            $('#class_id').val(selectedClassIds).trigger('change');
        }
    });
    $(document).ready(function () {

        // Always select ALL on first load
        if (!<?= $this->input->server('REQUEST_METHOD') === 'POST' ? 'true' : 'false' ?>) {

            $('#class_id').val(['0']).trigger('change');

            setTimeout(function () {
                $('#section_id').val('0').trigger('change');
                $("#myForm").submit();
            }, 300);
        }

    });




</script>

<script>



    $(document).ready(function () {

        // When "Select All" is clicked
        $("#selectAll").on("change", function () {
            $(".send_whatsapp_reminder").prop("checked", $(this).prop("checked"));
        });

        // If any student checkbox is unchecked, uncheck "Select All"
        $(document).on("change", ".send_whatsapp_reminder", function () {
            if ($(".send_whatsapp_reminder:checked").length === $(".send_whatsapp_reminder").length) {
                $("#selectAll").prop("checked", true);
            } else {
                $("#selectAll").prop("checked", false);
            }
        });

    });

    $(document).on("click", "#sendSelected", function (e) {
        e.preventDefault();

        var selectedStudents = [];
        $(".send_whatsapp_reminder:checked").each(function () {
            var $chk = $(this);
            var studentId = $chk.data("id");
            var fees_type = $chk.data("fees_type");
            var student_fee_master_id = $chk.data("stu_fee_master_id");
            var due_date = $chk.data("due_date");
            var class_name = $chk.data("class_name");
            var section_name = $chk.data("section_name");

            var fee_group_fee_type_id = $chk.data("fees_group_fee_type_id");
            // var sessionId = $chk.data("session");
            var feeUrl = "<?php echo base_url(); ?>welcome/payfeesByParent/"
                + student_fee_master_id + "/" + fee_group_fee_type_id + "/" + studentId + "";

            // var feeUrl = "<?php echo base_url(); ?>welcome/getfees/"
            //     + studentId + "/" + classId + "/" + sectionId + "/" + sessionId;

            selectedStudents.push({
                student_id: studentId,
                fee_link: feeUrl,
                fees_type: fees_type,
                due_date: due_date,
                class_name: class_name,
                section_name: section_name,

                student_fees_master_id: student_fee_master_id,
                fee_group_fee_type_id: fee_group_fee_type_id

            });
        });

        if (selectedStudents.length === 0) {
            alert("⚠️ Please select at least one student.");
            return;
        }

        // Disable button while sending
        var $btn = $(this);
        $btn.prop("disabled", true).text("Sending...");

        $.ajax({
            url: "<?php echo base_url('Studentfee/sendBulkFeeLinks'); ?>",
            type: "POST",
            data: { students: selectedStudents },
            dataType: "json",
            success: function (res) {
                // res is expected JSON object { status: "success"|"error", message: "..." }

                if (res.status === "success") {
                    alert("✅ Success: " + res.message);
                } else if (res.status === "error") {
                    alert("❌ Error: " + (res.message || "Unknown error"));
                } else {
                    alert("⚠️ Unexpected response");
                }
            },
            // error: function () {
            //     alert("⚠️ Server error. Please try again.");
            // },
            complete: function () {
                $btn.prop("disabled", false).text("Send Selected Fee Links");
            }
        });
    });
    $(document).ready(function () {
        $('#class_id').select2({
            placeholder: "Select Class",
            allowClear: true
        });
    });

</script>


<script>
    $(document).ready(function () {

        // ---- CHECK: First time visiting the page ----
        if (!sessionStorage.getItem("finance_report_default_loaded")) {

            // Mark that default auto-submit is done
            sessionStorage.setItem("finance_report_default_loaded", "1");

            // 1. Preselect Class = Select All (0)
            $('#class_id').val(['0']).trigger('change');

            // 2. Wait for section list to load after class change
            setTimeout(function () {

                // Preselect Section = Select All (0)
                $('#section_id').val('0').trigger('change');

                // 3. Auto submit the form
                document.getElementById("myForm").submit();

            }, 400);   // Delay for AJAX load
        }

    });
</script>