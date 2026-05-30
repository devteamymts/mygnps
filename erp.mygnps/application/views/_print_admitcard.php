<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Admit Cards - Gomti Nandan Public School</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4;
            margin: 0;
        }

        body {
            font-family: "Times New Roman", serif;
            width: 100%;
            margin: 0;
            padding: 0;
            background: transparent !important;
            -webkit-print-color-adjust: exact !important;
            /* ensures watermark prints */
            print-color-adjust: exact !important;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            opacity: 0.05;
            background: url('<?php echo base_url(); ?>uploads/school_content/admin_small_logo/1.jpg') repeat;
            background-size: 297px;
            filter: grayscale(100%) brightness(100%);
            transform: rotate(-15deg);
            transform-origin: center;
        }

        /* Each printed page holds two cards */
        .page {
            width: 100%;
            min-height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            page-break-after: always;
            padding: 10px;
        }

        .admit-card {
            border: 3px solid #000;
            font-family: Arial, sans-serif;
            padding: 10px;
            margin-bottom: 10px;
            display: flex;
            flex-direction: column;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }

        .affiliation {
            font-size: 15px;
        }

        .school-name {
            font-size: 22px;
            font-weight: bold;
            margin: 5px 0;
        }

        .school-address {
            font-size: 14px;
            margin-bottom: 8px;
        }

        .admit-card-title {
            font-size: 18px;
            font-weight: bold;
        }

        .main-content1 {
            display: flex;
            width: 100%;
            align-items: stretch;
            padding: 8px;
        }

        .left-section1 {
            flex: 7;
            padding-right: 15px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .right-section1 {
            flex: 3;
            border-left: 1px solid #000;
            padding-left: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .photo-box1 img {
            width: 100px;
            height: 120px;
            border: 1px solid #000;
            object-fit: cover;
        }

        .info-row1 {
            display: flex;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .info-label1 {
            font-weight: bold;
            width: 120px;
            flex-shrink: 0;
        }

        .info-value1 {
            flex: 1;
            border-bottom: 1px solid #000;
            padding-bottom: 2px;
            margin-left: 5px;
        }

        .notes {
            font-size: 12px;
            margin-left: 20px;
        }

        .notes-title {
            font-weight: bold;
            margin-bottom: 2px;
            font-size: 16px;
        }

        .note-item {
            margin-bottom: 2px;
        }

        .exam-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-top: 10px;
        }

        .exam-table td {
            border: 1px solid #000;
            padding: 4px 4px;
            text-align: center;
        }

        .exam-table td:first-child {
            text-align: left;
            font-weight: bold;
            width: 120px;
        }

        .no-exam {
            text-align: center;
            font-size: 16px;
            color: red;
            font-weight: bold;
            margin: 70px 0 20px 25px;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            margin-top: 8px;
        }

        .signature-box {
            text-align: center;
            width: 22%;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            height: 30px;
            margin-bottom: 5px;
        }

   
        .page,
        .admit-card,
        .header,
        .main-content1,
        .notes,
        .signature-section {
            position: relative;
            z-index: 1;
        }

        .scissor-line {
            width: 100%;
            border-top: 2px dashed #666;
            margin: 8px 0;
        }

        @media print {
            .page {
                page-break-after: always;
            }
        }
    </style>
</head>

<body>

    <?php
    if (!empty($student_details)) {
        foreach ($student_details as $index => $student_detail) {
            // print_r($student_detail);die;
            $str = $student_detail['session'];
            $parts = explode("-", $str);
            $year = $parts[0];
            // Open a new page for every 2 students
            if ($index % 2 == 0) {
                echo '<div class="page">';
            }
            ?>
            <div class="admit-card">
                <div class="header">
                    <div class="affiliation">Affiliated to CBSE, New Delhi (Affiliation No. 1030642)</div>
                    <div class="school-name">GOMTI NANDAN PUBLIC SCHOOL</div>
                    <div class="school-address">
                        Gandhi Ward, Bina, M.P 470113, Email: info@mygnps.com, Website: www.mygnps.com, Contact: +91 9165609333
                    </div>
                    <div class="admit-card-title">
                        Exam: <?php echo $exam; ?> - ADMIT CARD [Year: <?php echo $student_detail['session']; ?>]
                    </div>
                </div>

                <div class="main-content1">
                    <div class="left-section1">
                        <div class="info-row1">
                            <span class="info-label1">Student's Name</span>
                            <div class="info-value1">
                                <?php echo htmlspecialchars(trim(($student_detail['firstname'] ?? '') . ' ' . ($student_detail['lastname'] ?? ''))); ?>
                            </div>
                        </div>

                        <div class="info-row1">
                            <span class="info-label1">Class & Sec</span>
                            <div class="info-value1">
                                <?php echo htmlspecialchars(trim(($student_detail['class_name'] ?? '') . ' (' . ($student_detail['section_name'] ?? '') . ')')); ?>
                            </div>
                        </div>

                        <div class="info-row1">
                            <span class="info-label1">Admission No</span>
                            <div class="info-value1"><?php echo htmlspecialchars($student_detail['admission_no'] ?? ''); ?></div>
                        </div>
                        <div class="info-row1">
                            <span class="info-label1">Roll No</span>
                            <div class="info-value1">
                                <?php if (!empty($student_detail['roll_number'])) {
                                    echo htmlspecialchars(trim(($student_detail['class_name'] ?? '') . ' (' . ($student_detail['section_name'] ?? '') . ')')); ?>/<?php echo $year; ?>/<?php
                                                   echo htmlspecialchars(str_pad($student_detail['roll_number'] ?? '', 2, '0', STR_PAD_LEFT));


                                } else {
                                    echo "-";
                                } ?>
                            </div>
                        </div>

                        <div class="info-row1">
                            <span class="info-label1">Room No</span>
                            <div class="info-value1"></div>
                        </div>
                        <div class="info-row1">
                            <span class="info-label1">Admitcard No & Created Date</span>
                            <div class="info-value1"><?= $admit_card_id; ?> - [<?php echo  date('d-m-Y', strtotime($created_admitcard_date)) ?>]</div>
                        </div>
                    </div>

                    <div class="right-section1">
                        <div class="photo-box1">
                            <img src="<?php
                            if (!empty($student_detail['image'])) {
                                echo base_url($student_detail['image']);
                            }
                            ?>" alt="Student photo">




                        </div>
                    </div>
                </div>

                <div class="notes">
                    <div class="notes-title">Note:</div>
                    <div class="note-item">1. Always carry and present your admit card to the invigilator; it is your entry pass
                        for every exam and collection.</div>
                    <div class="note-item">2. Keep it safe until all exams are done; replacement will cost Rs. 5/-.</div>
                    <div class="note-item">3. Reach the exam hall at least 30 minutes early and follow the invigilators
                        instructions strictly.</div>
                    <div class="note-item">4. Bring only permitted items (Admit card, pens, pencils, etc.);all other materials
                        are prohibited.</div>
                    <div class="note-item">5. Maintain silence and descipline; no communication or assistance is allowed during
                        the exam.</div>
                </div>

                <?php if (!empty($exam_subjects) && is_array($exam_subjects)) { ?>
                    <table class="exam-table">
                        <tr>
                            <td><strong>Date</strong></td>
                            <?php foreach ($exam_subjects as $subject_value) {
                                $date = (!empty($subject_value['exam_date']))
                                    ? date('d/m/Y', strtotime($subject_value['exam_date']))
                                    : '';
                                ?>
                                <td ><?php echo htmlspecialchars($date); ?></td>
                            <?php } ?>
                        </tr>
                        <tr>
                            <td><strong>Subject</strong></td>
                            <?php foreach ($exam_subjects as $subject_value) { ?>
                                <td><?php echo htmlspecialchars($subject_value['subject_name'] ?? ''); ?></td>
                            <?php } ?>
                        </tr>
                        <tr>
                            <td><strong>Examiner’s Signature</strong></td>
                            <?php foreach ($exam_subjects as $subject_value) { ?>
                                <td style="height: 25px;"></td>
                            <?php } ?>
                        </tr>
                    </table>
                <?php } else { ?>
                    <div class="no-exam">Not Scheduled Yet</div>
                <?php } ?>

                <div class="signature-section">
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div>Examiner Signature</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div>Class Teacher</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div>Principal Signature</div>
                    </div>
                </div>
            </div>
            <?php
            // Close the page after 2 students
            if ($index % 2 == 1 || $index == count($student_details) - 1) {
                echo '</div>';
            }
        }
    }
    ?>
</body>

</html>