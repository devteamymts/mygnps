<?php 
$this->extend('layouts/master');
$this->section('page');
?>

   <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 px-0">
                    <div class="banner-section image-type">
                        <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image :''); ?>" alt="<?php echo $fetch_menu->title ? $fetch_menu->title :''; ?>" class="img-fluid" />
                        <div class="banner-content">
                            <div class="container">
                                <div class="banner-text">
                                    <h1><?php echo $fetch_menu->title ? $fetch_menu->title :''; ?></h1>
                                    <p><?php echo $fetch_menu->description ? $fetch_menu->description :''; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-xl-9 col-12">
                    <div class="section-content">
                        <div class="big-text">
                           <p><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?></p>
                        </div>
                        <div class="medium-text d-sm-block d-none">
                             <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1 :''; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 text-center mt-5">
                    <div class="form-check form-switch custom-swtich">
                        <label class="form-check-label" for="switchiIfrastructure">Machinery</label>
                        <input class="form-check-input" type="checkbox" role="switch" id="switchiIfrastructure"
                            role="button">
                        <label class="form-check-label" for="switchiIfrastructure">Lab</label>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="machinery-infrastructure">
         <?php $i = 0;foreach($all_infrastructure as $value){ ?> 
        <div class=" container-fluid stretch-content-container">
            <div class="row">
                <div class="col-lg-6 col-12 <?php echo ($i % 2 === 0) ? "ps-0 pe-5" : "pe-0 ps-5"; ?>">
                    <div class="section-title stretched-content infra-title mb-0">
                        <div>
                            <h2><?php echo $value->name ? $value->name:'';  ?> <?php echo $value->location ? '( '. $value->location.' )':'';  ?></h2>
                            <p><?php echo $value->description ? $value->description:'';  ?></p>
                        </div>
                        <div class="infra-stats">
                            <h3><?php echo $value->quantity ? $value->quantity:'';  ?></h3>
                            <p><?php echo $value->unit ? $value->unit:'';  ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 p-0">
                    <div class="section-image">
                        <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="<?php echo $value->name ? $value->name:'';  ?>"
                            class="img-fluid" />
                    </div>
                </div>
            </div>
        </div>
        <?php $i++; } ?>
      
    </section>
    <section id="lab-infrastructure" style="display:none;">
         <?php foreach($all_infrastructure_lab as $value){ ?> 
        <div class=" container-fluid stretch-content-container">
            <div class="row">
                <div class="col-lg-6 col-12 p-0">
                    <div class="section-title stretched-content infra-title mb-0">
                        <div>
                            <h2><?php echo $value->name ? $value->name:'';  ?> <?php echo $value->location ? '( '. $value->location.' )':'';  ?></h2>
                            <p><?php echo $value->description ? $value->description:'';  ?></p>
                        </div>
                        <div class="infra-stats">
                            <h3><?php echo $value->quantity ? $value->quantity:'';  ?></h3>
                            <p><?php echo $value->unit ? $value->unit:'';  ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 p-0">
                    <div class="section-image">
                        <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="<?php echo $value->name ? $value->name:'';  ?>"
                            class="img-fluid" />
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-xl-9 col-12 mx-auto">
                    <div class="section-title text-center">
                        <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :''; ?></h2>
                        <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2 :''; ?></p>
                    </div>
                </div>
                <?php foreach($all_service as $value){ ?> 
                <div class="col-lg-6 col-12 mx-auto">
                    <div class="section-image h-auto">
                        <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="<?php echo $value->name ? $value->name:'';  ?>" class="img-fluid h-auto" />
                    </div>
                    <div class="facility-text-box">
                        <p><?php echo $value->name ? $value->name:'';  ?></p>
                        <a href="<?php echo $value->full_description ? $value->full_description:'';  ?>" class="btn btn-primary" target="_blank">View on Map <svg width="18" height="14" viewBox="0 0 18 14"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M10.351.992a.69.69 0 0 1 .974 0l5.513 5.512a.69.69 0 0 1 0 .974l-5.513 5.513a.687.687 0 0 1-1.143-.212.69.69 0 0 1 .169-.762l4.337-4.337H1.65a.69.69 0 1 1 0-1.378h13.038L10.35 1.965a.69.69 0 0 1 0-.973"
                                    fill="#fff" />
                            </svg></a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    

<?php $this->endSection();?>