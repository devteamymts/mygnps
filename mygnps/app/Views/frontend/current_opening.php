<?php 
$this->extend('layouts/master');
$this->section('page');
?>

    <section>
        <div class="main-banner inner blank">
        </div>
    </section>
   
   <section class="section-space">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3>Apply Now</h3>
                    <hr />
                </div>
            </div>
            <div class="col-md-12">
               <div class="col-md-12">
                 <form id="career_form">
                    <div class="row row-gap-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>First Name*</label>
                                <input type="text" name="fname" class="form-control" required/>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Middle Name</label>
                                <input type="text" name="mname" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Last Name*</label>
                                <input type="text" name="lname" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Gender*</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender"
                                        id="inlineRadio1" value="male" required>
                                    <label class="form-check-label" for="inlineRadio1">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender"
                                        id="inlineRadio2" value="Female" required>
                                    <label class="form-check-label" for="inlineRadio2">Female</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Date of Birth  (Eg. 23/08/2025)*</label>
                                <input type="date" name="dob" class="form-control" required/>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>First Language*</label>
                                <input type="text" name="first_language" class="form-control" required/>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Grade Applying For*</label>
                                <select class="form-select" name="grade" required>
                                    <?php $classValue = array('1st','2nd','3rd','4th','5th','6th','7th','8th','9th','10th','11th','12th'); ?>
                                    <?php foreach($classValue as $value){ ?>
                                      <option value="<?=$value;?>"><?=$value;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Academic Year Applying For*</label>
                                <select class="form-select" name="year" required>
                                    <option value="2026-2027">2026-2027</option>
                                    <!--<option value="2027">2027</option>-->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Additional Information of Your Ward - Is there any additional information
                                    about your child that you would want us to know?</label>
                                <textarea class="form-control" name="message" rows="5" required></textarea>
                            </div>
                        </div>
                    </div>
                    <button type="submit" id="btn_enq"  class="btn btn-primary mt-4">Submit</button>
                </form>
            </div>
            </div>
        </div>
    </div>
</section>


 <?php include("includes/inner_footer.php") ?>



<?php $this->endSection();?>