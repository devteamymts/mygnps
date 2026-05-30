<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Verification</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #eef2f7, #d9e4f5);
            padding: 15px;

        }

        /* CONTAINER */
        .container {
            width: 100%;
            max-width: 700px;
            margin: auto;
        }

        .card {
            background: #fff;
            /* border-radius: 14px; */
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);

            position: relative;
            overflow: hidden;
        }

        /* Pattern watermark like sample image */


        /* Content above watermark */
        .card * {
            position: relative;
            z-index: 1;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header img {
            max-width: 100%;
            width: 240px;
            height: auto;
            margin-bottom: 10px;
        }

        .header h2 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
            font-size: 15px;
        }

        /* ROW */
        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: 600;
            color: #555;
            width: 45%;
        }

        .value {
            color: #222;
            text-align: right;
            width: 55%;
            word-break: break-word;
        }



        /* STATUS */
        .status {
            margin-top: 25px;
            text-align: center;
            background: #eafaf1;
            color: #0d8a3d;
            padding: 14px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
        }

        .container {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
        }

        /* Watermark Text */
        .container::before {
            /* content: "Young Minds"; */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 90px;
            font-weight: 700;
            color: rgba(0, 0, 0, 0.05);
            white-space: nowrap;
            z-index: 0;
            pointer-events: none;
        }

        /* Keep card above watermark */
        .card {
            position: relative;
            z-index: 1;
        }

        /* TABLET */
        @media (max-width: 768px) {
            .card {
                padding: 20px;
            }

            .header h2 {
                font-size: 24px;
            }

            .header img {
                width: 200px;
            }
        }

        /* MOBILE */
        @media (max-width: 576px) {
            body {
                padding: 10px;
            }

            .card {
                padding: 16px;
                border-radius: 10px;
            }

            .header h2 {
                font-size: 20px;
            }

            .header p {
                font-size: 14px;
            }

            .header img {
                width: 170px;
            }

            .row {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
                padding: 12px 0;
            }

            .label,
            .value {
                width: 100%;
                text-align: left;
            }

            .value {
                font-size: 15px;
                color: #111;
            }

            .status {
                font-size: 16px;
                padding: 12px;
            }
        }

        .card::before {
            content: "YOUNGMINDS";
            position: absolute;
            inset: 0;
            background-repeat: repeat;
            background-size: 250px auto;
            /* increased size */
            background-position: center;
            opacity: 8.08;
            filter: grayscale(100%) brightness(210%);
            z-index: 0;

            font-size: 80px;
            /* bigger text */
            font-weight: 500;
            color: rgba(0, 0, 0, 0.08);

            width: 20%;
            height: 20%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-left: 250px;
            transform: rotate(-35deg);
            margin-top: 173px;
        }
    </style>
</head>
<body>
    <?php 
    if($title == 'Project Confirmation Letter' || $title == 'Project Completion Letter'  ){
        $domain_type = 'Project Domain' ;

    }elseif($title == 'Internship Acceptance Letter' || $title == 'Internship Certificate' || $title == 'Internship Completion Letter'){
        $domain_type = 'Internship Domain' ;

    }else{
        $domain_type = 'Internship/Project Domain' ;

    }
    ?>
    <div class="container">
        <div class="card">

            <div class="header">

                <h2><?= $title ?> ✅</h2>
                <p>Official <?= $title ?> Verification</p>
            </div>

            <div class="row">
                <div class="label">Reference ID</div>
                <div class="value"><?php echo $student['id']; ?></div>
            </div>

            <div class="row">
                <div class="label">Student Name</div>
                <div class="value"><?php echo $student['name']; ?></div>
            </div>

            <div class="row">
                <div class="label">Qualification</div>
                <div class="value"><?php echo $student['course']; ?></div>
            </div>

            <!-- <div class="row">
                <div class="label">Branch</div>
                <div class="value"><?php echo $student['sub_qualif']; ?></div>
            </div> -->

            <div class="row">
                <div class="label">College</div>
                <div class="value"><?php echo $student['college']; ?></div>
            </div>

            <div class="row">
                <div class="label"><?= $domain_type ?></div>
                <div class="value"><?php echo $student['domain']; ?></div>
            </div>

            <!-- Duration Row -->
            <!-- <div class="row">
                <div class="label">Duration</div>
                <div class="value">
                    <?php
                    $from = !empty($student['update_duration_from'])
                        ? $student['update_duration_from']
                        : $student['duration_from'];

                    $to = !empty($student['update_duration_to'])
                        ? $student['update_duration_to']
                        : $student['duration_to'];

                    echo date('d M Y', strtotime($from)) . ' to ' .
                        date('d M Y', strtotime($to));
                    ?>
                </div>
            </div> -->

            <div class="status">
                ✔ This Certificate is Valid
            </div>

        </div>
    </div>
</body>

</html>