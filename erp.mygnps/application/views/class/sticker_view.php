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

    @media (max-width:767px) {
        .radio.radio-inline {
            display: inherit;
        }
    }
</style>
<script>
    $(function () {
        console.log($('input[name="popup_session"]').val())
    })
</script>
<div class="content-wrapper" style="min-height: 946px;">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			<i class="fa fa-calendar-check-o"></i> <?php echo $this->lang->line('attendance'); ?>
			<small><?php echo $this->lang->line('by_date1'); ?></small>
		</h1>
	</section>
	<!-- Main content -->
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">

					<div class="box-header with-border">
						<h3 class="box-title"><i class="fa fa-search"></i>
							<?php echo $this->lang->line('select_criteria'); ?></h3>
					</div>
					<form id='form1' action="<?php echo site_url('classes/print_sticker') ?>" method="post"
					      accept-charset="utf-8">
						<div class="box-body">
							<?php
							if ($this->session->flashdata('msg')) {


								echo $this->session->flashdata('msg');
							}
							?>

							<?php echo $this->customlib->getCSRF(); ?>
							<div class="row">
								<div class="col-md-4">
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
                                                    $class_name = $class['class'];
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
								<div class="col-md-4">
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
					if (isset($resultlist)) {
					?>

                    <script>
                        function printDiv(divName) {
                            var printContents = document.getElementById(divName).innerHTML;
                            var originalContents = document.body.innerHTML;

                            document.body.innerHTML = printContents;

                            window.print();

                            document.body.innerHTML = originalContents;
                        }
                    </script>
                    <div style="margin: 15px">
                        <button class="btn btn-success" onclick="printDiv('printDiv')">Print Sticker</button>
                    </div>
					<div style="margin: 15px">
                        <div id="printDiv">
                            <style>
                                td {
                                    width: 33.33%;
                                    text-align: center;
                                    padding: 20px;
                                    border: 1px solid rgba(0,0,0,0.2);
                                }
                                @media print {
                                    body {
                                        -webkit-print-color-adjust: exact !important;
                                    }

                                    td {
                                        width: 33.33%;
                                        text-align: center !important;
                                        padding: 20px;
                                        border-color: #000 !important;
                                        -webkit-print-color-adjust:exact ;
                                        print-color-adjust: exact;
                                    }

                                    td b {
                                        font-size: 1.75rem !important;
                                    }
                                }
                            </style>
                            <table style="width: 100%">
								<?php $count = 1; foreach ($resultlist as $value) {
                                    if($value['is_active'] == 'yes') {
                                        if ($count == 1) {
                                            echo '<tr><td>'.$class_name.' (<span class="section_name"></span>) - Roll No. '.$value['roll_number'].'<br><b>('.$value['firstname'] . ' ' . $value['lastname']. ')</b></td>';
                                            $count++;
                                        } else if($count == 3) {
                                            echo '<td>'.$class_name.' (<span class="section_name"></span>) - Roll No. '.$value['roll_number'].'<br><b>('.$value['firstname'] . ' ' . $value['lastname']. ')</b></td></tr>';
                                            $count = 1;
                                        } else {
                                            echo '<td>'.$class_name.' (<span class="section_name"></span>) - Roll No. '.$value['roll_number'].'<br><b>('.$value['firstname'] . ' ' . $value['lastname']. ')</b></td>';
                                            $count++;
                                        }
                                    }
								} ?>
                            </table>
                        </div>
                    </div>
				</div>
				<?php
				}
				?>
	</section>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $.extend($.fn.dataTable.defaults, {
            searching: false,
            ordering: true,
            paging: false,
            retrieve: true,
            destroy: true,
            info: false
        });
        var table = $('.example').DataTable({
            order: [[3, 'asc']],
        });
        table.buttons('.export').remove();
        var section_id_post = '<?php echo $section_id; ?>';
        var class_id_post = '<?php echo $class_id; ?>';
        populateSection(section_id_post, class_id_post);

        function populateSection(section_id_post, class_id_post) {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            let section_name = '';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {
                    'class_id': class_id_post,
                    'day_wise': 'yes'
                },
                dataType: "json",
                success: function(data) {
                    $.each(data, function(i, obj) {
                        var select = "";
                        if (section_id_post == obj.section_id) {
                            var select = "selected=selected";
                            section_name = obj.section;
                        }
                        div_data += "<option value=" + obj.section_id + " " + select + ">" + obj
                            .section + "</option>";

                    });
                    $('#section_id').append(div_data);
                    $('.section_name').append(section_name)
                }
            });
        }

        $(document).on('change', '#class_id', function(e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            var url = "<?php
				$userdata = $this->customlib->getUserData();
				if (($userdata["role_id"] == 2)) {
					echo "getClassTeacherSection";
				} else {
					echo "getByClass";
				}
				?>";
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
                    $('#section_id').append(div_data);
                }
            });
        });

    });
</script>
<script type="text/javascript">
    $(function() {
        $('.button-checkbox').each(function() {
            var $widget = $(this),
                $button = $widget.find('button'),
                $checkbox = $widget.find('input:checkbox'),
                color = $button.data('color'),
                settings = {
                    on: {
                        icon: 'glyphicon glyphicon-check'
                    },
                    off: {
                        icon: 'glyphicon glyphicon-unchecked'
                    }
                };
            $button.on('click', function() {
                $checkbox.prop('checked', !$checkbox.is(':checked'));
                $checkbox.triggerHandler('change');
                updateDisplay();
            });
            $checkbox.on('change', function() {
                updateDisplay();
            });

            function updateDisplay() {
                var isChecked = $checkbox.is(':checked');
                $button.data('state', (isChecked) ? "on" : "off");
                $button.find('.state-icon')
                    .removeClass()
                    .addClass('state-icon ' + settings[$button.data('state')].icon);
                if (isChecked) {
                    $button
                        .removeClass('btn-success')
                        .addClass('btn-' + color + ' active');
                } else {
                    $button
                        .removeClass('btn-' + color + ' active')
                        .addClass('btn-primary');
                }
            }

            function init() {
                updateDisplay();
                if ($button.find('.state-icon').length == 0) {
                    $button.prepend('<i class="state-icon ' + settings[$button.data('state')].icon +
                        '"></i> ');
                }
            }
            init();
        });
    });

    $('#checkbox1').change(function() {

        if (this.checked) {
            var returnVal = confirm("Are you sure?");
            $(this).prop("checked", returnVal);

            $("input[type=radio]").attr('disabled', true);


        } else {
            $("input[type=radio]").attr('disabled', false);
            $("input[type=radio][value='1']").attr("checked", "checked");

        }

    });


    $('form.form_attendence').on('submit', function(e) {

        $(this).submit(function() {
            return false;
        });
        return true;

    });
</script>