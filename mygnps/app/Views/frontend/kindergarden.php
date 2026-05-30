<?php 
$this->extend('layouts/master');
$this->section('page');
?>

     <section>
        <div class="main-banner inner">
            <div class="image">
                <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image :''); ?>" alt="<?php echo $fetch_menu->title ? $fetch_menu->title :''; ?>" />
            </div>
            <div class="banner-content">
                <div class="container">
                    <div class="text">
                        <h1><?php echo $fetch_menu->title ? $fetch_menu->title :''; ?></h1>
                        <p><?php echo $fetch_menu->description ? $fetch_menu->description :''; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    


 <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title text-center">
                        <h3><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?></h3>
                    </div>
                </div>
                <div class="col-md-12">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        
                        <?php foreach($all_categories as $key=>$value){ ?> 
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?=$key==0?'active':'';?>" id="<?=$value->id;?>-tab" data-bs-toggle="pill"
                                data-bs-target="#<?=$value->id;?>" type="button" role="tab" aria-controls="<?=$value->id;?>"
                                aria-selected="true"><?=$value->name;?></button>
                        </li>
                        <?php } ?>
                        
                    </ul>
                    <div class="tab-content mt-4" id="pills-tabContent">
                        <?php foreach($all_categories as $key=>$value){ ?>
                        <div class="tab-pane fade <?=$key==0?'show active':'';?> theme-bg" id="<?=$value->id;?>" role="tabpanel"
                            aria-labelledby="<?=$value->id;?>-tab" tabindex="0">
                            <div class="row row-gap-4 p-sm-5 p-4 align-items-center justify-content-between">
                                <div class="col-md-5">
                                    <img src="<?=base_url($value->image);?>" class="img-fluid" alt="program" />
                                </div>
                                <div class="col-md-6">
                                    <div class="section-title">
                                       <?=$value->description;?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space pt-0">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 col-12 mx-auto">
                    <div class="section-title text-center">
                        <h3><?php echo $fetch_heading->title1 ? $fetch_heading->title1 :''; ?></h3>
                        <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1 :''; ?></p>
                    </div>
                </div>
                <div class="col-md-12">
                    
                    <div class="plus-content-image-row">
                    <div class="plus-content-image-block">
                        <div class="image">
                            <img src="<?php echo base_url(); ?>/assets/frontend/images/plusimage1.png" />
                            <div class="content-hover">
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <h3>A Learning Space that Inspires</h3>
                            <button type="button" class="plus-cntent-btn">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" class="plus" xmlns="http://www.w3.org/2000/svg">
  <path d="M9 1v16M1 9h16" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
<svg width="18" height="2" viewBox="0 0 18 2" fill="none" class="minus" xmlns="http://www.w3.org/2000/svg">
  <path d="M1 1h16" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

</button>
                        </div>
                    </div>
                    <div class="plus-content-image-block large">
                        <div class="image">
                            <img src="<?php echo base_url(); ?>/assets/frontend/images/plusimage1.png" />
                            <div class="content-hover">
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <h3>A Learning Space that Inspires</h3>
                            <button type="button" class="plus-cntent-btn">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" class="plus" xmlns="http://www.w3.org/2000/svg">
  <path d="M9 1v16M1 9h16" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
<svg width="18" height="2" viewBox="0 0 18 2" fill="none" class="minus" xmlns="http://www.w3.org/2000/svg">
  <path d="M1 1h16" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</button>
                        </div>
                    </div>
                    <div class="plus-content-image-block">
                        <div class="image">
                            <img src="<?php echo base_url(); ?>/assets/frontend/images/plusimage1.png" />
                            <div class="content-hover">
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                                <div class="small-icon-block">
                                    <div class="icon">
                                        <img src="<?php echo base_url(); ?>/assets/frontend/images/smartlearning.png" />
                                    </div>
                                    <div class="text">
                                        <h4>Smart Learning</h4>
                                        <p>Interactive digital lessons make learning fun and visual.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <h3>A Learning Space that Inspires</h3>
                            <button type="button" class="plus-cntent-btn">
                             <svg width="18" height="18" viewBox="0 0 18 18" fill="none" class="plus" xmlns="http://www.w3.org/2000/svg">
  <path d="M9 1v16M1 9h16" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
<svg width="18" height="2" viewBox="0 0 18 2" fill="none" class="minus" xmlns="http://www.w3.org/2000/svg">
  <path d="M1 1h16" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</button>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section-space pt-0">
        <div class="container">
            <div class="row row-gap-4">
                <div class="col-md-5">
                    <h2 class="shadow-title mb-0"><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :''; ?></h2>
                </div>
                <div class="col-md-7">
                    <div class="section-title m-0">
                        <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2 :''; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section-space theme-bg" id="gallery">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title text-center">
                        <h3><?php echo $fetch_heading->heading3 ? $fetch_heading->heading3 :''; ?></h3>
                        <p><?php echo $fetch_heading->description3 ? $fetch_heading->description3 :''; ?></p>
                    </div>
                </div>
            </div>
            <div class="row" data-masonry='{"percentPosition": true }'>
                <?php foreach($all_galleries as $value){ ?> 
                    <div class="col-md-3 mb-3">
                        <div class="section-image">
                            <img src="<?=$value->photo;?>" alt="<?=$value->alt_tag;?>" />
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
    
    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading4 ? $fetch_heading->heading4 :''; ?></h2>
                    </div>
                </div>
            </div>
            <div class="row align-items-end">
                <div class="col-md-3">
                    <div class="swiper-button-prev alumni-slider-prev">
                        <img src="" alt="Prev preview" />
                        <div class="nav-arrow" aria-hidden="true">
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 7H1m0 0 6-6M1 7l6 6" stroke="#141415" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="swiper alumni-slider">
                        <div class="swiper-wrapper">
                            <?php foreach($all_blogs as $key=>$value){ ?> 
                            <div class="swiper-slide">
                                <div class="alumni-box">
                                    <div class="image">
                                        <img src="<?php echo base_url($value->thumbnail ? $value->thumbnail :''); ?>" alt="<?=$value->alt_tag;?>" />
                                    </div>
                                    <div class="content">
                                        <?=$value->description;?>
                                        <h5><?=$value->title;?></h5>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="swiper-button-next alumni-slider-next">
                        <img src="" alt="Next preview" />
                        <div class="nav-arrow" aria-hidden="true">
                            <!-- right arrow icon -->
                            <svg viewBox="0 0 24 24">
                                <path d="M8.59 16.59 13.17 12 8.59 7.41 10 6l6 6-6 6z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
        <section class="section-space pt-0">
        <div class="container">
            <div class="row row-gap-4">
                <div class="col-lg-6 col-12 pe-lg-5 pe-3">
                    <div class="section-image">
                        <video src="<?php echo $fetch_heading->img5 ? $fetch_heading->img5 :''; ?>" loop autoplay playsinline muted></video>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="section-title">
                        <h3><?php echo $fetch_heading->heading5 ? $fetch_heading->heading5 :''; ?></h3>
                        <p><?php echo $fetch_heading->description5 ? $fetch_heading->description5 :''; ?></p>
                    </div>
                    <form>
                        <div class="row row-gap-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>First name</label>
                                    <input type="text" required class="form-control" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Last name</label>
                                    <input type="text" required class="form-control" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" required class="form-control" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="tel" required class="form-control" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Message</label>
                                    <textarea class="form-control" rows="4"
                                        placeholder="Type your message..."></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-12 mt-5">
                    <div class="toy-sections">
                        
                        <?php foreach($all_value as $key=>$value){ ?> 
                        <img src="<?php echo base_url($value->photo ? $value->photo :''); ?>" alt="<?php echo $value->alt_tag ? $value->alt_tag :''; ?>" class="toy toy-1" />
                        <?php } ?>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    
 
    

<?php $this->endSection();?>