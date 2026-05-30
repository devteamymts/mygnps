<?php  
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style>
    .d-none {
        display: none;
    }
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> <small> <?php echo $this->lang->line('filter_by_name1'); ?></small></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_finance'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <form action="<?php echo site_url('admin/transaction/studentacademicreport') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                             
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
                                        <select autofocus id="class_id" name="class_id[]" class="form-control select2" multiple>
    <option value=""><?php echo $this->lang->line('select'); ?></option>
    <option value="0" <?= (isset($class_id) && in_array('0', $class_id)) ? 'selected' : ''; ?>>Select All</option>
    <option value="pre-primary" <?= (isset($class_id) && in_array('pre-primary', $class_id)) ? 'selected' : ''; ?>>Pre Primary</option>
    <option value="class-(1-5)" <?= (isset($class_id) && in_array('class-(1-5)', $class_id)) ? 'selected' : ''; ?>>Class 1 to 5</option>
    <option value="class-(6-8)" <?= (isset($class_id) && in_array('class-(6-8)', $class_id)) ? 'selected' : ''; ?>>Class 6 to 8</option>
    <option value="class-(9&10)" <?= (isset($class_id) && in_array('class-(9&10)', $class_id)) ? 'selected' : ''; ?>>Class 9th & 10th</option>
    <option value="class-(11&12)" <?= (isset($class_id) && in_array('class-(11&12)', $class_id)) ? 'selected' : ''; ?>>Class 11th & 12th</option>

    <?php if(!empty($classlist)) {
        foreach ($classlist as $class) { ?>
            <option value="<?= $class['id']; ?>" 
                <?= (isset($class_id) && in_array($class['id'], $class_id)) ? 'selected' : ''; ?>>
                <?= $class['class']; ?>
            </option>
    <?php } } ?>
</select>

                                        
                                        <span class="text-danger"><?php echo form_error('class_id[]'); ?></span>
                                    </div>
                                </div>
                                <!-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?><small class="req"> *</small></label>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            // print_r($section_list);die;
                                            foreach ($section_list as $value) {
                                                ?>
                                                <option  <?php
                                                if ($value['section_id'] == $section_id) {
                                                    echo "selected";
                                                }
                                                ?> value="<?php echo $value['section_id']; ?>"><?php echo $value['section']; ?></option>
                                                    <?php
                                                }
                                                ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div> -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1" ><?php echo $this->lang->line('select'); ?> <?php echo $this->lang->line('fees_type') ?> <span style="color:red">*</span></label>
                                        <select  id="fees_type_id" name="fees_type_id" class="form-control" >
                                            <option value=""> <?php echo $this->lang->line('fees_type') ?></option>
                                            <?php
                                     
                                            foreach ($feestypes as $value) {
                                                ?>
                                                <option  <?php
                                               
                                                ?> value="<?php echo $value->id; ?>" <?php echo ($value->id== set_value('fees_type_id'))?'selected':''  ?> ><?php echo  $value->type;?></option>
                                                    <?php
                                                }
                                                ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('fees_type_id'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <!-- <button type="button" class="btn btn-success send_whatsapp_reminder_btn"><i class="fa fa-whatsapp"></i> Send WhatsApp Reminder</button> -->
                            <button id="sendSelected" class="btn btn-sm btn-success " ><i class="fa fa-whatsapp"></i>Send Selected Fee Links</button>
                            <!-- <button id="send_whatsapp_fee_remainder" class="btn btn-sm btn-success " ><i class="fa fa-whatsapp"></i>Send Fee Remainder</button> -->
                            <button type="submit" class="btn btn-primary btn-sm pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>   </div>
                    </form>


                    <div class="row">

                        <?php
                        if (isset($student_due_fee) && !empty($student_due_fee)) {
                            ?>
                            <div class="" id="transfee">
                                <div class="box-header ptbnull">
                                    <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('balance_fees_report'); ?></h3>
                                </div>                              
                                <div class="box-body table-responsive">
                                    <div class="download_label"><?php
                            echo $this->lang->line('balance_fees_report') . "<br>";
                            //$this->customlib->get_postmessage();
                            ?></div> 
                                    <!-- <a class="btn btn-default btn-xs pull-right" id="print" onclick="printDiv()" ><i class="fa fa-print"></i></a> <button class="btn btn-default btn-xs pull-right" id="btnExport" onclick="fnExcelReport();"> <i class="fa fa-file-excel-o"></i> </button>   -->
                                    <table class="table table-striped table-hover " id="headerTable">
                                        <thead>
                                            <tr>
                                            <th>
                                                    <input type="checkbox" id="selectAll"> Select All
                                                </th>
                                                <th class="text-left"><?php echo $this->lang->line('class') . ' - ' . $this->lang->line('section'); ?></th>
<!--                                                <th class="text-left">--><?php //echo $this->lang->line('section'); ?><!--</th>-->
                                                <th class="text text-left"><?php echo $this->lang->line('student_name'); ?></th>

                                                <th class="text text-left"><?php echo $this->lang->line('admission_no'); ?></th>
                                                <?php if ($sch_setting->roll_no) { ?>
                                                    <th class="text text-left"><?php echo $this->lang->line('roll_no'); ?></th>
    <?php } if ($sch_setting->father_name) { ?>
                                                    <th class="text text-left"><?php echo $this->lang->line('father_name'); ?></th>
    <?php }if ($sch_setting->father_phone) { ?>
                                                    <th class="text text-left"><?php echo $this->lang->line('father_phone'); ?></th>
    <?php } ?>
                                                    <th class="text text-left"><?php echo $this->lang->line('mother_phone'); ?></th>
                                                    <th class="text text-left">Fees Type</th>
                                                    <!-- <th>Due Date</th> -->
                                                <th class="text-right"><?php echo $this->lang->line('total_fees'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                <th class="text text-right"><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                               
                                                <th class="text-right"><?php echo $this->lang->line('paid_fees'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>





                                                <th class="text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>

                                            </tr>
                                        </thead>  
                                        <tbody> 
                                            <?php
                                            if (!empty($resultarray)) {
                                            //   print_r($resultarray);die;
                                                $grand_total = array();
                                                $grand_depositfee = array();
                                                $grand_discount = array();
                                                $grand_fine = array();
                                                $grand_balance = array();
                                                // $grand_total=array();
                                                foreach ($resultarray as $key => $value) {
                                                    // print_r($resultarray);die;
                                                    $class = $value[0]['class_name'];
                                                    foreach ($value as $key => $section) {
                                                        // print_r($section);die;  

                                                        $name = array();
                                                        $admission_no = array();
                                                        $roll_no = array();
                                                        $father_name = array();
                                                        $father_phone= array();
                                                        $mother_phone= array();
                                                        $totalfeelabel = array();
                                                        $depositfeelabel = array();
                                                        $discountlabel = array();
                                                        $finelabel = array();
                                                        $balancelabel = array();
                                                        $class_id=array();
                                                        $student_id = array();
                                                        $section_id = array();
                                                        $fees_type = array();
                                                        $student_session_id = array();
                                                        $fees_group_fee_type_id = array();
                                                        $stu_fee_master_id = array();
                                                        $due_date = array();
                                                        $class_name = array();
                                                        foreach ($section['result'] as $students) {
                                                            // print_r($students);
                                                            $box_color='tag_white';
                                                        if($students->rte=='Yes'){
                                                            $box_color='tag_blue';
                                                        }elseif($students->relation_tag_id=='1'){
                                                            $box_color='tag_green';
                                                        }elseif($students->relation_tag_id=='2'){
                                                            $box_color='tag_yellow';
                                                        }elseif($students->relation_tag_id=='3'){
                                                            $box_color='tag_gray';
                                                        }
                                                        
                                                            $name[] = '<div><div class="relation_tag_box '.$box_color.'"></div>'.$students->name.'</div>';
                                                            $admission_no[] = $students->admission_no;
                                                            $roll_no[] = $students->roll_no;
                                                            $father_name[] = $students->father_name;
                                                            $father_phone[] = $students->father_phone;
                                                            $mother_phone[] = $students->mother_phone;
                                                            $class_id[] = $students->class_id;
                                                            $section_id[] = $students->section_id;
                                                            $student_id[] = $students->student_id;
                                                            $student_session_id[] =$students->student_session_id;
                                                            $relation_tag_id[] = $students->relation_tag_id;
                                                            $fees_type[] = $students->fees_type;
                                                            $fees_group_fee_type_id[]=$students->fees_groups_fee_type_id;
                                                            $stu_fee_master_id[] = $students->stu_fee_master_id;
                                                            $due_date[] = $students->due_date;
                                                            $class_name[] = $students->class;
                                                            $section_name[] = $students->section;
                                                           
                                                            // print_r($due_date);die;
                                                            // print_r($fees_group_fee_type_id);
                                                            // print_r($stu_fee_master_id);die;
                                                            $totalfeelabel[] = number_format($students->totalfee, 2, '.', '');

                                                            $depositfeelabel[] = number_format($students->deposit, 2, '.', '');

                                                            $discountlabel[] = number_format($students->discount, 2, '.', '');

                                                            $finelabel[] = number_format($students->fine, 2, '.', '');

                                                            $balancelabel[] = $students->balance;
                                                            //print_r($students);exit;
                                                        }

                                                        if (!empty($balancelabel)) {
                                                            for ($ij = 0; $ij < count($name); $ij++) { ?>
                                                                                                                            <tr>
                                                                                                                                <td>
                                                                                                                                    <input type="checkbox" class="send_whatsapp_reminder" value="<?= $admission_no[$ij]; ?>" data-due="<?= $balancelabel[$ij]; ?>"  data-id="<?php echo $student_id[$ij]; ?>"
                                                        data-class="<?php echo $class_id[$ij]; ?>"
                                                        data-section="<?php echo $section_id[$ij]; ?>"
                                                        data-session="<?php echo $student_session_id[$ij]; ?>"
                                                        data-stu_fee_master_id="<?php echo   $stu_fee_master_id[$ij];  ?>"
                                                        data-fees_group_fee_type_id="<?php echo $fees_group_fee_type_id[$ij]; ?>"
                                                        data-fees_type="<?php echo  $fees_type[$ij] ?>"
                                                        data-due_date="<?php echo  $due_date[$ij] ?>" data-class_name="<?php echo $class_name[$ij]; ?>" data-section_name="<?php echo $section_name[$ij]; ?>">
                                                                                                                                </td>
                                                                <td><?php echo $class . ' - ' . $section['section_name']; ?></td>
                                            <!--                                                                <td>--><?php //echo $section['section_name']; ?><!--</td>-->
                                            <td><?php echo $name[$ij]; ?></td>
                                            <td><?php echo $admission_no[$ij]; ?></td>
                                            <?php if ($sch_setting->roll_no) { ?>
                                                <td><?php echo $roll_no[$ij]; ?></td>
                                            <?php } if ($sch_setting->father_name) { ?>
                                                <td><?php echo $father_name[$ij]; ?></td>
                                            <?php } ?>
                                            <td><?php echo $father_phone[$ij]; ?></td>

                                            <td><?php echo $mother_phone[$ij]; ?></td>
                                            <td><?php echo $students->fees_type ?></td>
                                            <!-- <td><?php echo $due_date[$ij];  ?></td> -->
                                            <td class="text-right"><?php echo $totalfeelabel[$ij]; ?></td>
                                                                                                                                <td class="text-right"><?php echo $discountlabel[$ij]; ?></td>
                                                                                                                                <td class="text-right"><?php echo $finelabel[$ij]; ?></td>
                                      
                                                                                                                               
                                                                                                                                <td class="text-right"><?php echo $depositfeelabel[$ij]; ?></td>
                           
                                            <td class="text-right"><?php echo $balancelabel[$ij]; ?></td>
                                          
                                            </tr>
                                                            <?php }
                                                            ?>

                                                            <?php
                                                            //$class = '';
                                                            $grand_total[] = array_sum($totalfeelabel);
                                                            $grand_depositfee[] = array_sum($depositfeelabel);
                                                            $grand_discount[] = array_sum($discountlabel);
                                                            $grand_fine[] = array_sum($finelabel);
                                                            $grand_balance[] = array_sum($balancelabel);
                                                        }
                                                    }
                                                    ?>

            <?php ?>

        <?php } ?>
                                            </tbody>
                                        </table>
                                      
                                    </div>                            
                                </div>                 
                            </div>

                            <?php
                        }
                    } else {
                        ?>
                        <div class="box-body table-responsive">
                            <div class="tab-pane active table-responsive no-padding" >
                                <div class="download_label"><?php
                        echo $this->lang->line('balance_fees_report') . "<br>";
                        $this->customlib->get_postmessage();
                        ?></div>
                                <table class="table table-striped table-bordered table-hover example1" cellspacing="0" width="100%" id="example_table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th class="text-left"><?php echo $this->lang->line('class'); ?></th>
                                            <th class="text-left"><?php echo $this->lang->line('section'); ?></th>
                                            <th class="text text-left"><?php echo $this->lang->line('student_name'); ?></th>

                                            <th class="text text-left"><?php echo $this->lang->line('admission_no'); ?></th>
                                            <?php if ($sch_setting->roll_no) { ?>
                                                <th class="text text-left"><?php echo $this->lang->line('roll_no'); ?></th>
    <?php } if ($sch_setting->father_name) { ?>
                                                <th class="text text-left"><?php echo $this->lang->line('father_name'); ?></th>
    <?php }if ($sch_setting->father_phone) { ?>
                                                <th class="text text-left"><?php echo $this->lang->line('father_phone'); ?></th>
    <?php } ?>
                                                <th class="text text-left"><?php echo $this->lang->line('mother_name'); ?></th>
                                               
                                            <th class="text-right"><?php echo $this->lang->line('total_fees'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text text-right"><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            
                                            <th class="text-right"><?php echo $this->lang->line('paid_fees'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>





                                            <th class="text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

<?php }
?>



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
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
    if (!$.fn.DataTable.isDataTable('.examplekk')) {
        $('.examplekk').DataTable({

            paging: true,
            pageLength: 50,
            ordering: true,
            responsive: true,
            processing: true
        });
    }
});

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
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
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
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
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
            data: {'class_id': class_id, 'section_id': section_id},
            dataType: "json",
            success: function (data) {
                $.each(data, function (i, obj)
                {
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
   
</script>
<script>

    document.getElementById("print").style.display = "block";
    document.getElementById("btnExport").style.display = "block";

    function printDiv() {
        document.getElementById("print").style.display = "none";
        document.getElementById("btnExport").style.display = "none";
        var divElements = document.getElementById('transfee').innerHTML;
        var oldPage = document.body.innerHTML;
        document.body.innerHTML =
                "<html><head><title></title></head><body>" +
                divElements + "</body>";
        window.print();
        document.body.innerHTML = oldPage;

        location.reload(true);
    }

    function fnExcelReport()
    {
        var tab_text = "<table border='2px'><tr >";
        var textRange;
        var j = 0;
        tab = document.getElementById('headerTable'); // id of table

        for (j = 0; j < tab.rows.length; j++)
        {
            tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
            //tab_text=tab_text+"</tr>";
        }

        tab_text = tab_text + "</table>";
        tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
        tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

        var ua = window.navigator.userAgent;
        var msie = ua.indexOf("MSIE ");

        if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))      // If Internet Explorer
        {
            txtArea1.document.open("txt/html", "replace");
            txtArea1.document.write(tab_text);
            txtArea1.document.close();
            txtArea1.focus();
            sa = txtArea1.document.execCommand("SaveAs", true, "Say Thanks to Sumit.xls");
        } else                 //other browser not tested on IE 11
            sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));

        return (sa);
    }

    $(document).ready(function () {
    var table = $('.example1').DataTable({
        paging: true,
        pageLength: 50,
        ordering: true,
        responsive: true,
        processing: true
    });

    // Function to update the page info display
  

    // Initialize Select2
    $('.select2').select2();
});



    $('.send_whatsapp_reminder_btn').on('click', function () {
        let array = [];
        let due = [];
        $('.send_whatsapp_reminder').each(function () {
            if($(this).is(':checked')) {
                array.push($(this).val())
                due.push($(this).data('due'))
            }
        })


        $.post("<?= site_url('welcome/sendReminder'); ?>",
        {
            admission_number: array.join('_'),
            due_fees: due.join('_'),
            type: 'due_fee'
        },
        function(result){
                console.log(result);
            });

        console.log(array)
    })

</script>

<script>
$(document).ready(function() {
    var table = $('#headerTable').DataTable(); // initialize your DataTable

    // When "Select All" checkbox is clicked
    $('#selectAll').on('change', function() {
        var checked = this.checked;
        // Use DataTables API to select checkboxes on all pages (not just visible)
        table.rows({ search: 'applied' }).nodes().to$().find('.send_whatsapp_reminder').prop('checked', checked);
    });

    // When an individual checkbox changes
    $('#headerTable tbody').on('change', '.send_whatsapp_reminder', function() {
        // If all checkboxes are checked across all pages, check "Select All"
        if (table.$('.send_whatsapp_reminder:checked').length === table.$('.send_whatsapp_reminder').length) {
            $('#selectAll').prop('checked', true);
        } else {
            $('#selectAll').prop('checked', false);
        }
    });

    // Optional: preserve checked state when changing pages
    var selected = new Set();

    $('#headerTable tbody').on('change', '.send_whatsapp_reminder', function() {
        var val = $(this).val();
        if (this.checked) {
            selected.add(val);
        } else {
            selected.delete(val);
        }
    });

    table.on('draw', function() {
        table.$('.send_whatsapp_reminder').each(function() {
            if (selected.has($(this).val())) {
                $(this).prop('checked', true);
            }
        });
    });
});


$(document).on("click", "#sendSelected", function (e) {
    e.preventDefault();

    var table = $('#headerTable').DataTable(); // ensure you reference the DataTable
    var selectedStudents = [];

    // Use DataTables API to get ALL checked checkboxes across pages
    table.$('.send_whatsapp_reminder:checked').each(function () {
        var $chk = $(this);
        var studentId = $chk.data("id");
        var fees_type = $chk.data("fees_type");
        var student_fee_master_id = $chk.data("stu_fee_master_id");
        var due_date = $chk.data("due_date");
        var class_name = $chk.data("class_name");
        var section_name = $chk.data("section_name");
        var fee_group_fee_type_id = $chk.data("fees_group_fee_type_id");

        var feeUrl = "<?php echo base_url(); ?>welcome/payfeesByParent/"
            + student_fee_master_id + "/" + fee_group_fee_type_id + "/" + studentId;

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
            if (res.status === "success") {
                alert("✅ Success: " + res.message);
            } else if (res.status === "error") {
                alert("❌ Error: " + (res.message || "Unknown error"));
            } else {
                alert("⚠️ Unexpected response");
            }
        },
        complete: function () {
            $btn.prop("disabled", false).text("Send Selected Fee Links");
        }
    });
});


    $(document).on("click", "#send_whatsapp_fee_remainder", function (e) {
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
                fees_type : fees_type,
               due_date : due_date,
               class_name : class_name,
               section_name : section_name,
            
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
            url: "<?php echo base_url('Studentfee/sendFeeRemainders'); ?>",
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

</script>


