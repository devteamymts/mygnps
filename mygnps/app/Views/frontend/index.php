<?php 
$this->extend('layouts/master');
$this->section('page');
?>


    <section>
        <div class="main-banner">
            <div class="image">
                <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image :''); ?>" alt="banner" />
                
            </div>
            <div class="banner-content">
                <div class="container">
                    <div class="text">
                       
                        <h1><?php echo $fetch_menu->title ? $fetch_menu->title :''; ?> <strong><?php echo $fetch_menu->subTitle ? $fetch_menu->subTitle :''; ?></strong></h1>
                        <p><?php echo $fetch_menu->description ? $fetch_menu->description :''; ?></p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto text-center">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?></h2>
                        <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1 :''; ?></p>
                    </div>
                    <a href="<?php echo base_url($fetch_heading->btn_link1 ? $fetch_heading->btn_link1 :''); ?>" class="btn btn-primary mt-3"><?php echo $fetch_heading->btn1 ? $fetch_heading->btn1 :''; ?></a>
                </div>
            </div>
            <div class="row mt-5 align-items-center row-gap-4">
                <div class="col-md-10">
                    <div class="section-image">
                        <img src="<?php echo base_url($fetch_heading->img1 ? $fetch_heading->img1 :''); ?>" alt="<?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?>" />
                    </div>
                </div>
                <div class="col-md-2">
                    <h2 class="shadow-title"><?php echo $fetch_heading->title1 ? $fetch_heading->title1 :''; ?></h2>
                </div>
            </div>
        </div>
    </section>
    <?php if(!empty($all_home_key_usp)){ ?>
    <section class="section-space theme-bg">
        <div class="container">
            <div class="row row-gap-4">
                <?php foreach($all_home_key_usp as $key=>$value){ ?>
                <div class="col-md-4">
                    <div class="link-image-box">
                        <a href="<?=base_url($value->link);?>">
                            <img src="<?php echo base_url($value->image ? $value->image :''); ?>" alt="<?=$value->name;?>" />
                            <h3><?=$value->name;?></h3>
                        </a>
                    </div>
                </div>
                <?php } ?>
             </div>
        </div>
    </section>
   <?php } ?>
    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                       <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :''; ?></h2>
                        <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2 :''; ?></p>
                    </div>
                </div>
            </div>
            <div class="row row-gap-4">
                
                <?php foreach($all_facilities as $key=>$value){ ?>
                <div class="col-lg-2 col-sm-3 col-6 border-end border-bottom">
                    <div class="facility-box">
                        <img src="<?php echo base_url($value->image ? $value->image :''); ?>" alt="<?=$value->name;?>" />
                         <h3><?=$value->name;?></h3>
                    </div>
                </div>
                <?php } ?>
                <!--<div class="col-md-2 border-end border-bottom">-->
                <!--    <div class="facility-box">-->
                <!--        <img src="<?php echo base_url(CATALOG); ?>/images/facility-2.png" alt="facility" />-->
                <!--        <h3>Future Skills Zone</h3>-->
                <!--    </div>-->
                <!--</div>-->
                <!--<div class="col-md-2 border-end border-bottom">-->
                <!--    <div class="facility-box">-->
                <!--        <img src="<?php echo base_url(CATALOG); ?>/images/facility-3.png" alt="facility" />-->
                <!--        <h3>Library & Reading Zones </h3>-->
                <!--    </div>-->
                <!--</div>-->
                <!--<div class="col-md-2 border-end border-bottom">-->
                <!--    <div class="facility-box">-->
                <!--        <img src="<?php echo base_url(CATALOG); ?>/images/facility-4.png" alt="facility" />-->
                <!--        <h3>Arts Studios</h3>-->
                <!--    </div>-->
                <!--</div>-->
                <!--<div class="col-md-2 border-end border-bottom">-->
                <!--    <div class="facility-box">-->
                <!--        <img src="<?php echo base_url(CATALOG); ?>/images/facility-5.png" alt="facility" />-->
                <!--        <h3>Digital Classrooms</h3>-->
                <!--    </div>-->
                <!--</div>-->
                <!--<div class="col-md-2 border-bottom">-->
                <!--    <div class="facility-box">-->
                <!--        <img src="<?php echo base_url(CATALOG); ?>/images/facility-6.png" alt="facility" />-->
                <!--        <h3>Skill Development Labs</h3>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </section>

    <section class="section-space theme-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading3 ? $fetch_heading->heading3 :''; ?></h2>
                        
                    </div>
                    
                    
                    <?php foreach($all_notice_board as $key=>$value){ ?>
                    <div class="notice-board-block">
                        <div class="icon">
                            <img src="<?php echo base_url($value->image ? $value->image :''); ?>" alt="<?=$value->name;?>" />
                        </div>
                        <div class="content">
                            <h3><?=$value->name;?></h3>
                            <div class="text">
                               <?=$value->description;?>
                            </div>
                            <?php if($value->link != ""){ ?>
                             
                              <a href="<?=$value->link;?>"><svg width="23" height="19" viewBox="0 0 23 19" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="m8.574 5.444 1.769-1.791A1.559 1.559 0 0 0 8.189 1.4L1.744 7.227a2 2 0 0 0-.659 1.447l-.084 4.633c-.044 2.4 1.926 4.036 3.926 4.072l8.57.156"
                                        stroke="#001f3d" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M13.497 17.535c2.285.042 2.34-2.957.054-3l-.57-.01 1.713.032c2.286.041 2.34-2.958.055-3l-1.714-.031 2.5.046c2.285.041 2.34-2.958.054-3l-2.5-.046 6.5.119a1.499 1.499 0 1 0 .054-3L8.574 5.444"
                                        stroke="#001f3d" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg> Click to view
                              </a>
                             
                            <?php } ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading4 ? $fetch_heading->heading4 :''; ?></h2>
                       <p><?php echo $fetch_heading->description4 ? $fetch_heading->description4 :''; ?></p>
                    </div>
                </div>
            </div>
            <div class="row align-items-end row-gap-4">
                <div class="col-lg-3 col-12">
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
                <div class="col-lg-6 col-12">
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
                <div class="col-lg-3 col-12">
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
    <section class="section-space theme-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title text-center">
                        <h2><?php echo $fetch_heading->heading5 ? $fetch_heading->heading5 :''; ?></h2>
                       <p><?php echo $fetch_heading->description5 ? $fetch_heading->description5 :''; ?></p>
                    </div>
                </div>
            </div>
            <div class="row row-gap-4">
                <?php foreach($all_galleries as $key=>$value){ if($key==0){ ?> 
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="section-image">
                        <img src="<?php echo base_url($value->photo ? $value->photo :''); ?>" alt="<?php echo $value->alt_tag ? $value->alt_tag :''; ?>" />
                    </div>
                </div>
                <?php } } ?>
                <div class="col-lg-4 col-sm-6 col-12">
                    <!-- Load Facebook SDK -->
                    <!--<div id="fb-root"></div>-->
                    <!--<script async defer crossorigin="anonymous"-->
                    <!--    src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0" nonce="FbPlugin"></script>-->

                    <!-- Facebook Page Plugin -->
                    <!--<div class="fb-page" data-href="https://www.facebook.com/gnps.bina/" data-tabs="timeline"-->
                    <!--    data-width="500" data-height="390" data-small-header="false" data-adapt-container-width="true"-->
                    <!--    data-hide-cover="false" data-show-facepile="true">-->
                    <!--    <blockquote cite="https://www.facebook.com/gnps.bina/" class="fb-xfbml-parse-ignore">-->
                    <!--        <a href="https://www.facebook.com/gnps.bina/">GNPS Bina</a>-->
                    <!--    </blockquote>-->
                    <!--</div>-->
                    
                    <iframe 
                    class="fbframe"
                    src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fgnps.bina%2F&tabs=timeline&width=500&height=600&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=true" 
                    width="100%" 
                    height="100%" 
                    style="border:none;overflow:hidden" 
                    scrolling="no" 
                    frameborder="0" 
                    allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                    </iframe>
                    
                     
                </div>
                <?php foreach($all_galleries as $key=>$value){ if($key==1){ ?> 
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="section-image">
                            <img src="<?php echo base_url($value->photo ? $value->photo :''); ?>" alt="<?php echo $value->alt_tag ? $value->alt_tag :''; ?>" />
                        </div>
                    </div>
                <?php } } ?>
            </div>
        </div>
    </section>

   <?php include("includes/inner_footer.php") ?>

<?php $this->endSection();?>