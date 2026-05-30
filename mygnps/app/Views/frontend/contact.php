<?php 
$this->extend('layouts/master');
$this->section('page');
?>

  <section>
        <div class="main-banner inner-bg">
            <div class="banner-content">
                <div class="container">
                    <div class="text">
                        <h1><?php echo $fetch_menu->title ? $fetch_menu->title :''; ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space pb-0">
        <div class="container">
            <div class="row row-gap-4">
                <div class="col-md-12">
                    <div class="section-title">
                        <h3><?=$fetch_heading->heading1;?></h3>
                    </div>
                </div>
                <div class="col-lg-8 col-12">
                    <div class="section-title">
                        <h3><?=$fetch_heading->description1;?></h3>
                    </div>
                    <div class="address-info-section">
                        <div class="address-block">
                            <h5>School Address</h5>
                            <p><?=$fecth_setting['config_address'];?></p>
                        </div>
                        <div class="address-block">
                            <h5>Contact Number</h5>
                            <p><?php echo $fecth_setting['config_telephone']; ?></p>
                        </div>
                    </div>
                    <div class="contact-map">
                        <?=$fecth_setting['config_google_iframe'];?>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="contact-card">
                        <h3>Contact Details</h3>
                        <?php foreach($all_contact_info as $key=>$value){ ?>
                        <div class="contact-info">
                            <h3><?=$value->title;?></h3>
                            <div class="name"><?=$value->name;?></div>
                            <div class="location"><?=$value->description;?></div>
                            <ul>
                                <?php if($value->address != ""){ ?>
                                <li><svg width="19" height="24" viewBox="0 0 19 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#a)" stroke="#141415" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M15 18c1.245.424 2 .982 2 1.593C17 20.923 13.418 22 9 22s-8-1.078-8-2.407c0-.611.755-1.169 2-1.593m9-8.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                                            <path
                                                d="M9 2c4.059 0 7.5 3.428 7.5 7.587 0 4.225-3.497 7.19-6.727 9.206a1.55 1.55 0 0 1-1.546 0C5.003 16.757 1.5 13.827 1.5 9.587 1.5 5.428 4.941 2 9 2" />
                                        </g>
                                        <defs>
                                            <clipPath id="a">
                                                <path fill="#fff" d="M0 0h19v24H0z" />
                                            </clipPath>
                                        </defs>
                                    </svg><?=$value->address;?>
                                </li>
                                <?php } ?>
                                <?php if($value->contact != ""){ ?>
                                <li><svg width="21" height="24" viewBox="0 0 21 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#a)">
                                            <path
                                                d="m7.659 5.712-.403-.906c-.263-.592-.395-.888-.592-1.115a2 2 0 0 0-.928-.603C5.449 3 5.125 3 4.476 3c-.948 0-1.422 0-1.82.182a2.12 2.12 0 0 0-1.061 1.169c-.143.413-.102.838-.02 1.689q1.31 13.575 14.886 14.885c.85.082 1.275.123 1.689-.02.51-.19.93-.57 1.168-1.06.182-.399.182-.873.182-1.821 0-.649 0-.973-.088-1.26a2 2 0 0 0-.603-.928c-.226-.197-.523-.328-1.115-.592l-.906-.402c-.642-.285-.962-.428-1.288-.459a2 2 0 0 0-.92.128c-.304.119-.573.343-1.113.793-.537.447-.805.67-1.133.79a2.16 2.16 0 0 1-.981.101c-.346-.05-.61-.192-1.14-.475-1.645-.88-2.553-1.787-3.433-3.433-.283-.53-.424-.794-.475-1.14a2.16 2.16 0 0 1 .1-.98c.12-.329.344-.597.79-1.134.45-.54.676-.809.794-1.114.114-.292.158-.607.128-.919-.03-.325-.173-.646-.46-1.288"
                                                stroke="#141415" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </g>
                                    </svg><?=$value->contact;?>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space" id="apply-now">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3>Apply Now</h3>
                    <hr />
                </div>
            </div>
            <div class="col-md-12">
            <form id="enquiry_form">
                    <div class="row row-gap-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Student First Name*</label>
                                <input type="text" name="first_name" class="form-control" required />
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label>Middle Name</label>
                                <input type="text" name="mname" class="form-control" />
                            </div>
                        </div> -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Student Last Name*</label>
                                <input type="text" name="last_name" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Gender*</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="inlineRadio1"
                                        value="male" required>
                                    <label class="form-check-label" for="inlineRadio1">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="inlineRadio2"
                                        value="Female" required>
                                    <label class="form-check-label" for="inlineRadio2">Female</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label
                                    for="father_salutation">Salutation<small class="req"> *</small></label>
                                <select name="father_salutation" id="father_salutation" class="form-control">
                                    <option value="">Select</option>
                                    <option value="Dr">Dr</option>
                                    <option value="Mr">Mr</option>
                                </select>
                                <span id="father_salutation_error" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Father Name*</label>
                                <input type="text" name="father_name" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Father Mobile*</label>
                                <input type="text" name="father_mobile_no" class="form-control" />
                            </div>
                        </div>
                        <!-- <div class="col-sm-3">
                            <div class="form-group">
                                <label
                                    for="mother_salutation">Salutation<small class="req"> *</small></label>
                                <select name="mother_salutation" id="mother_salutation" class="form-control">
                                    <option value="">Select</option>
                                    <option value="Dr">Dr</option>
                                    <option value="Mrs">Mrs</option>
                                    <option value="Miss">Miss</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Mother Name*</label>
                                <input type="text" name="mother_name" class="form-control" />
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Mother Mobile*</label>
                                <input type="text" name="mother_mobile_no" class="form-control" />
                            </div>
                        </div> -->
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Select Category*</label>
                                <select name="category" id="" class="form-select"> -->
                                    <!-- <option value="">Select Category</option> -->
                                    <!-- <?php foreach ($categories as $category) { ?>
                                        <option value="<?= $category->id; ?>"><?= $category->category; ?></option>

                                    <?php } ?>
                                </select>
                            </div>
                        </div> -->

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Date of Birth  (Eg. 23/08/2025)*</label>
                                <input type="date" name="dob" class="form-control" required />
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label>First Language*</label>
                                <input type="text" name="first_language" class="form-control" required/>
                            </div>
                        </div> -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Grade Applying For*</label>
                                <select class="form-select" name="class" required>
                                    <?php foreach ($classes as $value) { ?>
                                        <option value="<?= $value->id; ?>"><?= $value->class; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Address*</label>
                                <input type="text" name="address_line_1" class="form-control" required />
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label>Academic Year Applying For*</label>
                                <select class="form-select" name="year" required>
                                    <option value="2026-2027">2026-2027</option> -->
                        <!--<option value="2027">2027</option>-->
                        <!-- </select>
                            </div>
                        </div> -->
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Additional Information of Your Ward - Is there any additional information
                                    about your child that you would want us to know?</label>
                                <textarea class="form-control" name="message" rows="5" required></textarea>
                            </div>
                        </div>
                        <input type="hidden" name="source" value="Website">
                    </div>
                    <button type="submit" id="btn_enq" class="btn btn-primary mt-4">Submit</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php if(!empty($all_facilities)){ ?>
    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h2><?=$fetch_heading->heading2;?></h2>
                        <p><?=$fetch_heading->description2;?></p>
                    </div>
                </div>
            </div>
            <div class="row">
                
    
             <div class="row">
                <?php foreach($all_facilities as $key=>$value){ ?>
                <div class="col-lg-2 col-sm-3 col-6 border-end border-bottom">
                    <div class="facility-box">
                        <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="facility" />
                        <h3><?=$value->name;?></h3>
                    </div>
                </div>
                <?php } ?>
             </div>
        </div>
    </section>
    <?php } ?>
    
 <?php include("includes/inner_footer.php") ?>

<?php $this->endSection();?>