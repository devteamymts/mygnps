<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gomti Nandan Public School</title>
    <!-- bootstrap css  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" />

    <style>
        .card {
            background-color: #f3efef !important;
            min-height: 270px;
            display: flex;
            align-items: center;
            max-width: 700px;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 1px 2px 5px 1px rgba(51, 51, 51, .2);
            padding: 20px;
        }

        .hd-form-input-group {
            min-width: 200px;
            max-width: 400px;
            width: 400px;
            margin-top: 10px;
        }

        .form-label {
            font-weight: bold;
        }

        .hd-required {
            font-size: .85rem;
            font-weight: bold;
            color: red;
        }

        .form-control {
            padding: 10px;
        }

        .vertical-center {
            margin: auto;
            position: absolute;
            top: 50%;
            -ms-transform: translateY(-50%);
            transform: translateY(-50%);
            width: 100%;
        }
    </style>
</head>

<body>
<div style="position: relative; height: 100vh; width: 100vw;">
    <section class="vertical-center">
        <div class="card" id="card1">
            <img src="https://pay.thesynergysoft.com/asset/gnps.webp" width="250px" alt="">
            <div class="mt-3">
                <div class="form-group hd-form-input-group">
                    <label for="" class="form-label">Admission ID <span class="hd-required ml-3">Please Insert Student
                            Admission ID</span></label>
                    <input type="number" class="form-control" name="admission_no">
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" id="card1Btn">Search Student</button>
                </div>
            </div>
        </div>

        <div class="card d-none" id="card2">
            <img src="https://pay.thesynergysoft.com/asset/gnps.webp" width="250px" alt="">
            <div class="mt-3">
                <h3 class="mb-3">Do you want to pay fee for this student?</h3>
                <div class="form-group hd-form-input-group">
                    <label for="" class="form-label">Student Name</label>
                    <input type="text" readonly class="form-control" name="student_name" value="Tripty Chowdhury">
                </div>
                <div class="form-group hd-form-input-group">
                    <label for="" class="form-label">Class</label>
                    <input type="text" readonly class="form-control" name="class" value="5">
                </div>
                <div class="form-group hd-form-input-group">
                    <label for="" class="form-label">Section</label>
                    <input type="text" readonly class="form-control" name="section" value="Rose">
                </div>
                <div class="form-group hd-form-input-group">
                    <label for="" class="form-label">Father's Name</label>
                    <input type="text" readonly class="form-control" name="father_name" value="Anupam Chowdhury">
                </div>
                <div class="form-group hd-form-input-group">
                    <label for="" class="form-label">Mobile Number <span class="hd-required ml-3">You will receive OTP
                            on this number</span></label>
                    <input type="text" readonly class="form-control" name="mobile" value="*********9182">
                </div>
                <div class="form-group hd-form-input-group">
                    <input type="checkbox" name="parent_accept"> I'm the parent or guardian of this student.
                </div>
                <input type="hidden" name="student_id">
                <input type="hidden" name="student_session_id">
                <input type="hidden" name="class_id">
                <input type="hidden" name="section_id">
                <input type="hidden" name="session_id">
                <div class="mt-3">
                    <button class="btn btn-danger" id="card1ReturnBtn">Not Him/Her</button>
                    <button class="btn btn-success" id="card2Btn">Accept and Continue</button>
                </div>
            </div>
        </div>

        <div class="card d-none" id="card3">
            <img src="https://pay.thesynergysoft.com/asset/gnps.webp" width="250px" alt="">
            <div class="mt-3">
                <div class="form-group hd-form-input-group">
                    <label for="" class="form-label">OTP</label>
                    <input type="number" class="form-control" name="otp">
                    <span class="text-danger text-sm">OTP will expire within 5 minutes</span>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" id="card3Btn">Verify</button>
                </div>
            </div>
        </div>

        <div class="card d-none" id="card4">
            <img src="https://pay.thesynergysoft.com/asset/gnps.webp" width="250px" alt="">
            <div class="mt-3">
                <div class="form-group hd-form-input-group">
                    <label for="" class="form-label">Total Due</label>
                    <input type="number" class="form-control" name="due" value="12000">
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" id="card4Btn">Pay Now</button>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- script linking  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.6.2/axios.min.js"></script>
<script>
    $('#card1Btn').click(function (e) {
        e.preventDefault();
        let admission_no = $('#card1 input[name="admission_no"]').val();
        if(admission_no.trim()) {
            let formdata = new FormData();
            formdata.append('admission_no', admission_no);
            axios.post('https://thesynergysoft.com/pay/get_student_details', formdata)
                .then(response => {
                    if(response.data.message == 'success') {
                        $('#card2 input[name="student_name"]').val(response.data.data.firstname + ' ' + response.data.data.lastname)
                        $('#card2 input[name="class"]').val(response.data.data.class_name)
                        $('#card2 input[name="section"]').val(response.data.data.section_name)

                        $('#card2 input[name="student_id"]').val(response.data.data.id)
                        $('#card2 input[name="student_session_id"]').val(response.data.data.student_session_id)
                        $('#card2 input[name="class_id"]').val(response.data.data.class_id)
                        $('#card2 input[name="section_id"]').val(response.data.data.section_id)
                        $('#card2 input[name="session_id"]').val(response.data.data.session_id)

                        if(response.data.data.father_phone.trim()) {
                            let str = response.data.data.father_phone;
                            str = str.substr(str.length - 4);
                            $('#card2 input[name="mobile"]').val('******'+str)
                        } else {
                            let str = response.data.data.guardian_phone;
                            str = str.substr(str.length - 4);
                            $('#card2 input[name="mobile"]').val('******'+str)
                        }
                        $('#card2 input[name="father_name"]').val(response.data.data.father_name)
                        $('#card1').addClass('d-none')
                        $('#card2').removeClass('d-none')
                    } else {
                        alert(response.data.alert);
                    }
                })
        } else {
            alert('Admission No Required')
        }
    })

    $('#card1ReturnBtn').click(function (e) {
        e.preventDefault();
        $('#card1 input[name="admission_no"]').val('');
        $('#card2').addClass('d-none')
        $('#card1').removeClass('d-none')
    })

    $('#card2Btn').click(function (e) {
        e.preventDefault();
        if ($('#card2 input[name="parent_accept"]').is(':checked')) {
            let formdata = new FormData();
            formdata.append('student_id', $('#card2 input[name="student_id"]').val());
            axios.post('https://thesynergysoft.com/pay/generate_otp', formdata)
                .then(response => {
                    if (response.data.message == 'success') {
                        $('#card2').addClass('d-none')
                        $('#card3').removeClass('d-none')
                    } else {
                        alert('Failed Try Again')
                    }
                })
        } else {
            alert('Please Check the Checkbox')
        }
    })

    $('#card3Btn').click(function (e) {
        e.preventDefault();
        if ($('#card2 input[name="parent_accept"]').is(':checked')) {
            let formdata = new FormData();
            formdata.append('student_id', $('#card2 input[name="student_id"]').val());
            formdata.append('student_session_id', $('#card2 input[name="student_session_id"]').val());
            formdata.append('otp', $('#card3 input[name="otp"]').val());
            axios.post('https://thesynergysoft.com/pay/verify_otp', formdata)
                .then(response => {
                    if (response.data.message == 'success') {
                        window.location.href = '<?php echo base_url('pay/pay_fees'); ?>/'+$('#card2 input[name="student_session_id"]').val()+'/'+$('#card1 input[name="admission_no"]').val();
                        // $('#card3').addClass('d-none')
                        // $('#card4').removeClass('d-none')
                    } else {
                        alert(response.data.alert)
                    }
                })
        } else {
            alert('Please Check the Checkbox')
        }
    })
</script>
</body>

</html>
<!--$2y$10$BY9rU4GK5ukOU1hODywl3OE7Emrvhq9rvk0beft..e0cwYLU5XA3a-->