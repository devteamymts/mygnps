<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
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
</style>

<div class="content-wrapper" style="min-height: 946px;">

    <section class="content-header">
        <h1>
            <i class="fa fa-line-chart"></i> <?php echo $this->lang->line('reports'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_studentinformation'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">    
                        <form role="form" action="<?php echo site_url('admin/users/logindetailreport') ?>" method="post" class="">
                            <div class="row">

                                <?php echo $this->customlib->getCSRF(); ?>

                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?><small class="req" > *</small></label>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="all" <?php if (set_value('class_id') == 'all') echo "selected=selected" ?> >All</option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?> ><?php echo $class['class'] ?></option>
                                                <?php
                                                $count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div> 
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('section'); ?><!--<small class="req" > *</small>--></label>
                                        <select autofocus="" id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>

                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div> 


                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                    
                                </div>
                            </div><!--./row-->     
                        </form>
                    </div><!--./box-body-->  
                    <div class="box-header ptbnull"></div>

                    <div class="">
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-users"></i> 
                                <?php echo $this->lang->line('login_credential'); ?> <?php echo $this->lang->line('report'); ?>
                            </h3>
                            <?php if(!empty($resultlist)):?>
                            <button class="btn btn-sm btn-primary pull-right" id="sendCredentialsToStud">Send Credentials</button>
                            <?php endif;?>
                        </div>
                        <div class="box-body table-responsive">
                            <div class="download_label"><?php echo $this->lang->line('login_credential'); ?> <?php echo $this->lang->line('report') . "<br>";
                                            $this->customlib->get_postmessage();
                                            ?></div>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th style="width: 10px"><input type="checkbox" id="select_all"/></th>
                                        <th><?php echo $this->lang->line('admission_no'); ?></th>

                                        <th><?php echo $this->lang->line('student_name'); ?></th>
                                        <th><?php echo $this->lang->line('username'); ?></th>
                                        <th><?php echo $this->lang->line('password'); ?></th>
                                        <th><?php echo $this->lang->line('parent'); ?> <?php echo $this->lang->line('username'); ?></th>
                                        <th><?php echo $this->lang->line('parent'); ?> <?php echo $this->lang->line('password'); ?></th>




                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (empty($resultlist)) {
                                        ?>

                                        <?php
                                    } else {
                                        $count = 1;
                                        $i = 0;
                                        foreach ($resultlist as $student) {
                                                        $box_color='tag_white';
                                                        if($student['rte']=='Yes'){
                                                            $box_color='tag_blue';
                                                        }elseif($student['relation_tag_id']=='1'){
                                                            $box_color='tag_green';
                                                        }elseif($student['relation_tag_id']=='2'){
                                                            $box_color='tag_yellow';
                                                        }elseif($student['relation_tag_id']=='3'){
                                                            $box_color='tag_gray';
                                                        }
                                            ?>
                                            <tr <?php
                                            if ($student["is_active"] == "no") {
                                                echo "class='danger'";
                                            }
                                            ?>>
                                                 <td>
                                                       <input class="checkbox" type="checkbox" name="student_checkbox[]" 
                                                              value="<?php echo $student['id']; ?>" 
                                                              data-username="<?php echo $student['student_username']??'' ?>"
                                                              data-password="<?php echo $student['student_password']??'' ?>"
                                                              data-parent_username="<?php echo $student['parent_username']??'' ?>"
                                                              data-parent_password="<?php echo $student['parent_password']??'' ?>"
                                                              data-parent_password="<?php echo $student['parent_password']??'' ?>"
                                                              />
                                                 </td>
                                                <td><?php echo $student['admission_no']; ?></td>

                                                <td>
                                                    <div><div class="relation_tag_box <?php echo $box_color;?>"></div><a href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>"><?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                                        </a></div>
                                                </td>


                                                <td><?php
                                                    if (isset($student['student_username'])) {
                                                        echo $student['student_username'];
                                                    }
                                                    ?></td>

                                                <td><?php
                                                    if (isset($student['student_password'])) {
                                                        echo $student['student_password'];
                                                    }
                                                    ?></td>
                                                <td><?php
                                                    if (isset($student['parent_username'])) {
                                                        echo $student['parent_username'];
                                                    }
                                                    ?></td>

                                                <td><?php
                                                    if (isset($student['parent_password'])) {
                                                        echo $student['parent_password'];
                                                    }
                                                    ?></td>


                                            </tr>
                                            <?php
                                            $i++;
                                            $count++;
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!--./box box-primary-->
            </div><!--./col-md-12-->  
        </div>   
</div>  
</section>
</div>


<script type="text/javascript">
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
                    $('#section_id').append(div_data);
                }
            });
        }
    }

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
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
                    $('#section_id').append(div_data);
                }
            });
        });
        
        $(document).on('click','#sendCredentialsToStud',function(e){
           e.preventDefault();
           var $this=$(e.target);
          
            if($('input[name="student_checkbox[]"]:checked').length===0){
                infoMsg('Please select at least one student.');
                return false;
            }     
            var users=[];
            $('input[name="student_checkbox[]"]:checked').each(function(index,ele){
                var arr={
                    id:$(ele).val(),
                    username:$(ele).data('username'),
                    password:$(ele).data('password'),
                    parent_username:$(ele).data('parent_username'),
                    parent_password:$(ele).data('parent_password'),
                };
                users.push(arr);
            });
            $.ajax({
                type: "POST",
                url: '<?php echo site_url("admin/users/sendsmstostudentandparents") ?>',
                data: {users:users},
                beforeSend: function () {
                    $this.attr('disabled',true);
                },
                success: function (data) {
                    var data = (JSON.parse(data));
                    if (data.status == "fail") {
                        errorMsg(data.msg);
                    } else {
                        successMsg(data.msg);
//                        location.reload(true);

                    }
                    $this.attr('disabled',false);
                },
                error: function (xhr) { // if error occured
                    $this.attr('disabled',false);
                },
                complete: function () {
                   $this.attr('disabled',false);
                },
            });
        });
        
        $("#select_all").change(function () {  //"select all" change 
            $('input[name="student_checkbox[]"]').not(this).prop('checked', this.checked);
            // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
      });
    });
</script>
