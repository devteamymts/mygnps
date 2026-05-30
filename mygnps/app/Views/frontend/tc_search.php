<?php
$this->extend('layouts/master');
$this->section('page');
?>


<section>
    <div class="main-banner">
        <div class="image">
            <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image : ''); ?>" alt="banner"
                style="height:550px" />

        </div>
        <div class="banner-content">
            <div class="container">
                <div class="text">

                    <h1><?php echo $fetch_menu->title ? $fetch_menu->title : ''; ?>
                        <!-- <strong><?php echo $fetch_menu->subTitle ? $fetch_menu->subTitle : ''; ?></strong></h1> -->
                    <p><?php echo $fetch_menu->description ? $fetch_menu->description : ''; ?></p>

                </div>
            </div>
        </div>
    </div>
</section>
<div class="post_1_area">
    <div class="container">
        <div class="row">
            <div class="col-sm-8 post_left-side">
                <div class="row">
                    <div class="col-sm-12" style="
    margin-top: 50px;
">
                        <div class="description-content">
                            <div class="description-heading">
                                <h3>TC Search</h3>
                            </div>
                            <div class="description-text">
                                <div class="row">
                                    <div class="input-contact-form">
                                        <div id="contact">
                                            <div id="message"></div>
                                            <div class="login-area col-sm-6" style="
    margin-top: 50px;
">
                                                <form id="myForm" class="eduread-register-form " autocomplete="off"
                                                    method="post" onSubmit="return checklength()">
                                                    <div class="form-group">
                                                        Admission Number
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="required form-control" name="admission_no"
                                                            id="number" type="text">
                                                        <br>
                                                        
                                                        <span class="formerror2" style="display: none; color: red;">
                                                            Invalid Number</span>
                                                    </div>
                                                    <div class="form-group register-btn">
                                                        <input value="Search" type="submit" name="search"
                                                            class="btn btn-primary btn-lg" />
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="sidebar-text-post">

                </div>
            </div>
        </div>
    </div>
</div>


<?php include("includes/inner_footer.php") ?>
<script>

function checklength()
	    {
	        var sz = $('#number').val().length;
	        if(sz < 4)
	        {
	            //alert("please fill 4 digit");
	            $('.formerror').show();
	            $('#number').focus();
	            return false;
	        }
	        else
	        {
	            return true;
	        }
	    }

document.getElementById('myForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const admission_no = document.querySelector('[name="admission_no"]');
    const formError2 = document.querySelector('.formerror2');

    if(admission_no.value.length < 4){
        admission_no.focus();
        formError2.style.display = 'block';
        formError2.innerHTML = "Enter a valid admission number";
        return;
    }

    const formData = new FormData(this);
    formData.append('admission_no', admission_no.value); // ensure it's included
    formData.append('fetch_tc', 1);
    formData.append('certificate_id', 1);

    fetch_tc(formData);
});


function fetch_tc(formData){
    const formError2 = document.querySelector('.formerror2');

    fetch('download.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
      // console.log(response.ok);
        if(!response.ok) throw new Error('Request failed with status: ' + response.status);
        return response.text();
    })
    .then(html => {
        formError2.style.display = 'none';
        popup(html);
    })
    .catch(error => {
        console.error('Fetch error:', error);
        formError2.style.display = 'block';
        formError2.innerHTML = error.message;
    });
}



  function popup(data) {

    var winPrint = window.open('', '_blank');
    winPrint.document.write('<html>');
    winPrint.document.write('<head>');
    winPrint.document.write('<title></title>');
    winPrint.document.write('</head>');
    winPrint.document.write('<body>');
    winPrint.document.write(data);
    winPrint.document.write('</body>');
    winPrint.document.write('</html>');
    winPrint.document.close();
    setTimeout(function() {
        winPrint.focus();
        winPrint.print();
        winPrint.close();
    }, 500);
    return true;
}
	</script>
<?php $this->endSection(); ?>