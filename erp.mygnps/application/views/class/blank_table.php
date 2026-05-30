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
					<form id='form1' action="<?php echo site_url('classes/blank_table') ?>" method="post"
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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label
                                                for="exampleInputEmail1"><?php echo 'Blank Columns'; ?></label><small
                                                class="req"> *</small>
                                        <input type="number" max="8" name="row_num" class="form-control" value="1" oninput="value > 8 ? return false : return true">
                                        <span class="text-danger">Max 8 columns can be generated</span>
                                        <span class="text-danger"><?php echo form_error('row_num'); ?></span>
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
						<button class="btn btn-success" onclick="printDiv('printDiv')">Print Table</button>
					</div>
					<div style="margin: 15px">
						<div id="printDiv">
							<style>
                                td {
                                    width: 33.33%;
                                    text-align: center;
                                    padding: 20px;
                                    border: 1px solid rgba(0,0,0,0.2);
                                    max-height: 70px;
                                    min-height: 70px;
                                }
                                @media print {
                                    * {
                                        -webkit-print-color-adjust: exact !important;   /* Chrome, Safari 6 – 15.3, Edge */
                                        color-adjust: exact !important;                 /* Firefox 48 – 96 */
                                        print-color-adjust: exact !important;           /* Firefox 97+, Safari 15.4+ */
                                    }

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
                                        height: 100px !important;;
                                        max-height: 100px !important;
                                        min-height: 100px !important;
                                        font-size: 12px !important;
                                    }

                                    thead tr td {
                                        height: 50px !important;
                                    }
                                }
							</style>
                            <div style="margin-bottom: 15px; font-size: 17px;">
                                <img style="margin-bottom: 10px" src="<?php echo base_url(); ?>uploads/school_content/admin_logo/<?php $this->setting_model->getAdminlogo(); ?>" alt="<?php echo $this->customlib->getAppName() ?>" />
                                <br>
                                <b>Class: </b> <?= $class_name ?>
                                <br>
                                <b>Section: </b> <span class="section_name"></span>
                            </div>
							<table style="width: 100%" id="myTable">
                                <thead>
                                    <td style="width: 5% !important; height: 50px !important;"><b>Roll</b></td>
                                    <td style="width: 15% !important;"><b>Name</b></td>
                                    <?php $width = 80 / $row_num; for ($i = 0; $i < $row_num; $i++) {
	                                    echo '<td style="width: '.$width.'%; !important;"></th>';
                                    } ?>
                                </thead>
                                <tbody>
								<?php foreach ($resultlist as $value) { ?>
                                    <tr>
                                        <td style="width: 5% !important; font-size: 12px;"><?php echo get_student_roll_number($value['student_session_id'])->roll_number; ?></td>
                                        <td style="width: 15% !important; font-size: 12px;"><b><?php echo $value['firstname'] . ' ' . $value['lastname']; ?></b></td>
										<?php $width = 80 / $row_num; for ($i = 0; $i < $row_num; $i++) {
											echo '<td style="width: '.$width.'% !important;"></td>';
										} ?>
                                    </tr>
								<?php } ?>
                                </tbody>
							</table>
						</div>
					</div>
				</div>
				<?php
				}
				?>
	</section>
</div>
<script>
    function sortTable() {
        var table, rows, switching, i, x, y, shouldSwitch;
        table = document.getElementById("myTable");
        switching = true;
        /*Make a loop that will continue until
		no switching has been done:*/
        while (switching) {
            //start by saying: no switching is done:
            switching = false;
            rows = table.rows;
            /*Loop through all table rows (except the
			first, which contains table headers):*/
            for (i = 1; i < (rows.length - 1); i++) {
                //start by saying there should be no switching:
                shouldSwitch = false;
                /*Get the two elements you want to compare,
				one from current row and one from the next:*/
                x = rows[i].getElementsByTagName("TD")[0];
                y = rows[i + 1].getElementsByTagName("TD")[0];
                //check if the two rows should switch place:
                if (Number(x.innerHTML) > Number(y.innerHTML)) {
                    //if so, mark as a switch and break the loop:
                    shouldSwitch = true;
                    break;
                }
            }
            if (shouldSwitch) {
                /*If a switch has been marked, make the switch
				and mark that a switch has been done:*/
                rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                switching = true;
            }
        }
    }
</script>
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

    setTimeout(function () {
        sortTable()
    }, 100)
</script>