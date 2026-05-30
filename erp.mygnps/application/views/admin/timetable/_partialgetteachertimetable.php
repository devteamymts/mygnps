<?php if (!empty($timetable)) { ?>

<table class="table table-stripped">
    <thead>
        <tr>
            <?php foreach ($timetable as $day => $rows) { ?>
            <th class="text text-center"><?php echo $day; ?></th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>

        <?php
        //  Collect all unique periods
        $periods = [];
        foreach ($timetable as $day => $rows) {
            foreach ($rows as $row) {
                $periods[$row->period_id] = $row->period_id;
            }
        }
        $period_time_map = [];

// Get first occurrence time for each period
foreach ($timetable as $day => $rows) {
    foreach ($rows as $row) {
        if (!isset($period_time_map[$row->period_id])) {
            $period_time_map[$row->period_id] = strtotime($row->time_to);
        }
    }
}

// Sort by time
asort($period_time_map);

// Extract sorted period IDs
$periods = array_keys($period_time_map);
        ?>

        <?php foreach ($periods as $period_id) { ?>
        <tr>

            <?php foreach ($timetable as $day => $rows) { ?>
            <td class="text text-center" width="14%">

                <?php
                        // 2️⃣ Get all classes for THIS day + THIS period
                        $matched = array_filter($rows, function ($r) use ($period_id) {
                            return $r->period_id == $period_id;
                        });
                        ?>

                <?php if (!empty($matched)) { ?>

                <div class="attachment-block clearfix">
                   <strong class="text-primary">
    <?php
    if ($period_id == 99) {
        echo "Lunch";
    } else {
        echo $this->lang->line('period') . " " . $period_id;
    }
    ?>
</strong>
                    
                    <br>

                    <?php foreach ($matched as $tm_kue) { ?>

                    <strong class="text-green">
                        <?php echo $this->lang->line('class'); ?>:
                        <?php echo $tm_kue->class . " (" . $tm_kue->section . ")"; ?>
                    </strong><br>

                    <b class="text-green">
                        <?php echo $this->lang->line('subject'); ?>:
                        <?php
                echo $tm_kue->subject_name;
                if ($tm_kue->subject_code != '') {
                    echo " (" . $tm_kue->subject_code . ")";
                }
                ?>
                    </b><br>

                    <strong class="text-green">
                        <?php echo $tm_kue->time_from; ?>
                    </strong>
                    <b>-</b>
                    <strong class="text-green">
                        <?php echo $tm_kue->time_to; ?>
                    </strong><br>

                    <strong class="text-green">
                        <?php echo $this->lang->line('room_no'); ?>:
                        <?php echo $tm_kue->room_no; ?>
                    </strong>

                    <hr style="margin:4px 0;">

                    <?php } ?>
                </div>

                <?php } else { ?>
                <div class="attachment-block clearfix">
                    <b>
                        <?php echo $this->lang->line('not'); ?><br>
                        <?php echo $this->lang->line('scheduled'); ?>
                    </b>
                </div>
                <?php } ?>


            </td>
            <?php } ?>

        </tr>
        <?php } ?>

    </tbody>
</table>

<?php } else { ?>
<div class="alert alert-info">
    <?php echo $this->lang->line('no_record_found'); ?>
</div>
<?php } ?>