<div class="row">
    <div class="col-md-12">
        <div class="box box-primary border0 mb0 margesection">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('finance') ?></h3>

            </div>
            <div class="">
                <ul class="reportlists">

                    <?php
                    if ($this->rbac->hasPrivilege('class_timetable', 'can_view')) {
                        ?>
                    <li
                        class="col-lg-4 col-md-4 col-sm-6 <?php echo set_SubSubmenu('Reports/timetable/classtimetable_report'); ?>">
                        <a href="<?php echo base_url(); ?>admin/timetable/classtimetable_report"><i
                                class="fa fa-file-text-o"></i>
                            Class Timetable Report</a>
                    </li>
                    <?php
                    }
                    if ($this->rbac->hasPrivilege('teacher_timetable', 'can_view')) {
                        ?>

                    <li
                        class="col-lg-4 col-md-4 col-sm-6 <?php echo set_SubSubmenu('Reports/timetable/teachertimetable_report'); ?>">
                        <a href="<?php echo base_url(); ?>admin/timetable/teachertimetable_report"><i
                                class="fa fa-file-text-o"></i>
                            Teacher Timetable Report</a>
                    </li>
                    <?php
                    }
                    if ($this->rbac->hasPrivilege('teacher_free_period', 'can_view')) {
                        ?>

                    <li
                        class="col-lg-4 col-md-4 col-sm-6 <?php echo set_SubSubmenu('Reports/timetable/teacher_free_period'); ?>">
                        <a href="<?php echo base_url(); ?>admin/timetable/teacherfree_report"><i
                                class="fa fa-file-text-o"></i>
                            Teacher Free Period Report</a>
                    </li>
                    <?php } if ($this->rbac->hasPrivilege('substitution_report', 'can_view')) { ?>
                    <li
                        class="col-lg-4 col-md-4 col-sm-6 <?php echo set_SubSubmenu('Reports/timetable/substitution_report'); ?>">
                        <a href="<?php echo base_url(); ?>admin/timetable/substitution_report"><i
                                class="fa fa-file-text-o"></i>
                            Substitution Report</a>
                    </li>
                    <?php
                    }
                    if ($this->rbac->hasPrivilege('class_teacher_list', 'can_view')) { ?>
                    <li
                        class="col-lg-4 col-md-4 col-sm-6 <?php echo set_SubSubmenu('Reports/timetable/classteacher_report'); ?>">
                        <a href="<?php echo base_url(); ?>admin/timetable/classteacher_report"><i
                                class="fa fa-file-text-o"></i>
                            Class Teacher Report</a>
                    </li>
                    <?php
                    }
                       
     if ($this->rbac->hasPrivilege('teacher_busy_period', 'can_view')) { ?>
                    <li
                        class="col-lg-4 col-md-4 col-sm-6 <?php echo set_SubSubmenu('Reports/timetable/teacher_busy_period'); ?>">
                        <a href="<?php echo base_url(); ?>admin/timetable/teacher_busy_period"><i
                                class="fa fa-file-text-o"></i>
                            Teacher Busy Period Report</a>
                    </li>
                    <?php
                    }
                        ?>

                </ul>
            </div>
        </div>
    </div>
</div>