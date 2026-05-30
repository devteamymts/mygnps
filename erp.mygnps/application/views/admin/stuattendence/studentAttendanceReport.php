<style type="text/css">
    .radio {
        padding-left: 20px;
    }

    .radio label {
        display: inline-block;
        vertical-align: middle;
        position: relative;
        padding-left: 5px;
    }

    .radio label::before {
        content: "";
        display: inline-block;
        position: absolute;
        width: 17px;
        height: 17px;
        left: 0;
        margin-left: -20px;
        border: 1px solid #cccccc;
        border-radius: 50%;
        background-color: #fff;
        -webkit-transition: border 0.15s ease-in-out;
        -o-transition: border 0.15s ease-in-out;
        transition: border 0.15s ease-in-out;
    }

    .radio label::after {
        display: inline-block;
        position: absolute;
        content: " ";
        width: 11px;
        height: 11px;
        left: 3px;
        top: 3px;
        margin-left: -20px;
        border-radius: 50%;
        background-color: #555555;
        -webkit-transform: scale(0, 0);
        -ms-transform: scale(0, 0);
        -o-transform: scale(0, 0);
        transform: scale(0, 0);
        -webkit-transition: -webkit-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        -moz-transition: -moz-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        -o-transition: -o-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        transition: transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
    }

    .radio input[type="radio"] {
        opacity: 0;
        z-index: 1;
    }

    .radio input[type="radio"]:focus+label::before {
        outline: thin dotted;
        outline: 5px auto -webkit-focus-ring-color;
        outline-offset: -2px;
    }

    .radio input[type="radio"]:checked+label::after {
        -webkit-transform: scale(1, 1);
        -ms-transform: scale(1, 1);
        -o-transform: scale(1, 1);
        transform: scale(1, 1);
    }

    .radio input[type="radio"]:disabled+label {
        opacity: 0.65;
    }

    .radio input[type="radio"]:disabled+label::before {
        cursor: not-allowed;
    }

    .radio.radio-inline {
        margin-top: 0;
    }

    .radio-primary input[type="radio"]+label::after {
        background-color: #337ab7;
    }

    .radio-primary input[type="radio"]:checked+label::before {
        border-color: #337ab7;
    }

    .radio-primary input[type="radio"]:checked+label::after {
        background-color: #337ab7;
    }

    .radio-danger input[type="radio"]+label::after {
        background-color: #d9534f;
    }

    .radio-danger input[type="radio"]:checked+label::before {
        border-color: #d9534f;
    }

    .radio-danger input[type="radio"]:checked+label::after {
        background-color: #d9534f;
    }

    .radio-info input[type="radio"]+label::after {
        background-color: #5bc0de;
    }

    .radio-info input[type="radio"]:checked+label::before {
        border-color: #5bc0de;
    }

    .radio-info input[type="radio"]:checked+label::after {
        background-color: #5bc0de;
    }
</style>

<div class="content-wrapper" style="min-height: 946px;">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			<i class="fa fa-calendar-check-o"></i> <?php echo $this->lang->line('attendance'); ?>
		</h1>
	</section>
	<!-- Main content -->
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<!-- <div class="box-header ptbnull"></div> -->
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fa fa-search"></i>
							<?php echo $this->lang->line('select_criteria'); ?></h3>
					</div>
					<form id='form1' action="<?php echo site_url('admin/stuattendence/studentAttendanceReport') ?>"
					      method="post" accept-charset="utf-8">
						<div class="box-body">
							<?php echo $this->customlib->getCSRF(); ?>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label
											for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small
											class="req"> *</small>
										<select autofocus="" id="class_id" name="class_id" class="form-control">
											<option value=""><?php echo $this->lang->line('select'); ?></option>
											<?php
											foreach ($classlist as $class) {
												?>
												<option value="<?php echo $class['id'] ?>" <?php
												if ($class_id == $class['id']) {
													echo "selected =selected";
												}
												?>>
													<?php echo $class['class'] ?></option>
												<?php
												$count++;
											}
											?>
										</select>
										<span class="text-danger"><?php echo form_error('class_id'); ?></span>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label
											for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small
											class="req"> *</small>
										<select id="section_id" name="section_id" class="form-control">
											<option value=""><?php echo $this->lang->line('select'); ?></option>
										</select>
										<span class="text-danger"><?php echo form_error('section_id'); ?></span>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label for="exampleInputEmail1">
											<?php echo $this->lang->line('attendance'); ?>
											<?php echo $this->lang->line('month'); ?>
										</label>
                                        <select name="month[]" class="form-control select2" id="" multiple>
                                            <option value="">Select Month</option>
                                            <option value="01" <?php
                                            if (in_array('01', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>January</option>
                                            <option value="02" <?php
                                            if (in_array('02', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>February</option>
                                            <option value="03" <?php
                                            if (in_array('03', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>March</option>
                                            <option value="04" <?php
                                            if (in_array('04', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>April</option>
                                            <option value="05" <?php
                                            if (in_array('05', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>May</option>
                                            <option value="06" <?php
                                            if (in_array('06', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>June</option>
                                            <option value="07" <?php
                                            if (in_array('07', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>July</option>
                                            <option value="08" <?php
                                            if (in_array('08', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>August</option>
                                            <option value="09" <?php
                                            if (in_array('09', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>September</option>
                                            <option value="10" <?php
                                            if (in_array('10', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>October</option>
                                            <option value="11" <?php
                                            if (in_array('11', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>November</option>
                                            <option value="12" <?php
                                            if (in_array('12', $month)) {
	                                            echo "selected =selected";
                                            }
                                            ?>>December</option>
                                        </select>
										<span class="text-danger"><?php echo form_error('date'); ?></span>
									</div>
								</div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">
											<?php echo $this->lang->line('attendance'); ?>
											<?php echo $this->lang->line('year'); ?>
                                        </label>
                                        <select name="year" class="form-control" id="">
                                            <option value="">Select Month</option>
                                            <?php for($i=2010; $i<=date('Y'); $i++) { ?>
                                                <option value="<?php echo $i; ?>" <?php
                                                if ($year == $i) {
	                                                echo "selected =selected";
                                                }
                                                ?>><?php echo $i; ?></option>
                                            <?php } ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('date'); ?></span>
                                    </div>
                                </div>
								<div class="col-md-12">
									<div class="form-group">
										<button type="submit" name="search" value="search"
										        class="btn btn-primary btn-sm pull-right checkbox-toggle"><i
												class="fa fa-search"></i>
											<?php echo $this->lang->line('search'); ?></button>
									</div>
								</div>
							</div>
						</div>

					</form>


					<?php
					if (isset($table_exist) && $table_exist == true) {
					?>
					<div class="">
						<div class="box-header ptbnull"></div>
						<div class="box-header with-border">
							<h3 class="box-title"><i class="fa fa-users"></i>
								<?php echo $this->lang->line('attendance'); ?> <?php echo $this->lang->line('list'); ?>
							</h3>
							<div class="box-tools pull-right">
							</div>
						</div>
						<div class="box-body">
							<?php
							if (isset($table_exist) && $table_exist == true) {
							?>
							<div class="mailbox-controls">
								<div class="pull-right">
								</div>
							</div>
							<input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
							<input type="hidden" name="section_id" value="<?php echo $section_id; ?>">
							<input type="hidden" name="date" value="<?php echo $date; ?>">
							<div class="download_label"><?php echo $this->lang->line('attendance'); ?> <?php echo $this->lang->line('list') . "<br>";
								$this->customlib->get_postmessage();
								?>
							</div>
							<div class="table-responsive">
								<?php echo $table; ?>

								<?php
								} else {
									?>
									<div class="alert alert-info">
										<?php echo $this->lang->line('no_attendance_prepare'); ?>
									</div>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>
				<?php
				}
				?>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"></link>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var section_id_post = '<?php echo $section_id; ?>';
        var class_id_post = '<?php echo $class_id; ?>';
        populateSection(section_id_post, class_id_post);

        function populateSection(section_id_post, class_id_post) {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {
                    'class_id': class_id_post
                },
                dataType: "json",
                success: function(data) {
                    $.each(data, function(i, obj) {
                        var select = "";
                        if (section_id_post == obj.section_id) {
                            var select = "selected=selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + select + ">" + obj
                            .section + "</option>";
                    });

                    $('#section_id').html(div_data);
                }
            });
        }
        $(document).on('change', '#class_id', function(e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {
                    'class_id': class_id,
                    'day_wise': 'yes'
                },
                dataType: "json",
                success: function(data) {
                    $.each(data, function(i, obj) {
                        div_data += "<option value=" + obj.section_id + ">" + obj
                            .section + "</option>";
                    });
                    $('#section_id').html(div_data);
                }
            });
        });

    });
    $('.select2').select2();
</script>