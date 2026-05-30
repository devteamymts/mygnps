<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php include("includes/inner_banner.php") ?>


<?php if(!empty($all_gallery)){ ?>
<section class="about_carus animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 mb-4">
                <div class="title text-center">
                    <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1:''; ?></p>
                </div>

                <div class="career_item mt-5 position-relative">
                    <?php foreach($all_gallery as $gallery){ ?>
                    <div class="career_img">
                        <img src="<?php echo base_url($gallery->image ? $gallery->image :''); ?>"
                            alt="<?php echo $gallery->alt_tag ? $gallery->alt_tag :''; ?>" />
                    </div>
                    <?php } ?>
                </div>

            </div>
        </div>
    </div>
</section>
<?php } ?>


<?php if(!empty($all_career_benefits)){ ?>
<section class="working animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto mb-5">
                <div class="title text-center">
                    <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2:''; ?></h2>
                    <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2:''; ?></p>

                </div>
            </div>
        </div>
        <div class="row" data-cues="slideInUp">
            <?php foreach($all_career_benefits as $career_benefits){ ?>
            <div class="col-md-4">
                <div class="work_content text-center">
                    <img src="<?php echo base_url($career_benefits->image ? $career_benefits->image:'');  ?>"
                        alt="<?php echo $career_benefits->alt_tag ? $career_benefits->alt_tag:'';  ?>" />
                    <h4><?php echo $career_benefits->name ? $career_benefits->name:'';  ?></h4>
                    <p><?php echo $career_benefits->description ? $career_benefits->description:'';  ?></p>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>

<?php if($fetch_heading){ ?>
<section class="about_carus animation_tag section pt-2">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-10 m-auto mb-4">
                <div class="title text-center">
                    <h2><?php echo $fetch_heading->heading3 ? $fetch_heading->heading3 :''; ?></h2>
                    <p><?php echo $fetch_heading->description3 ? $fetch_heading->description3 :''; ?></p>
                </div>
            </div> 
            <div class="col-md-12">
                <div class="video_section_reach">
                    <svg xmlns="http://www.w3.org/2000/svg" width="92" class="play_videos" height="92" viewBox="0 0 92 92" fill="none"><circle cx="46" cy="46" r="46" fill="#0070CD"/><path d="m36.441 29.7 26.286 16.897-26.286 16.898z" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <img src="<?php echo base_url($fetch_heading->img3 ? $fetch_heading->img3 :''); ?>" class="img-fluid " alt="" />
                    <?php 
                        if($fetch_heading->youtube3){
                    ?>
                    <iframe class="video_bg" style="display:none;" width="560" height="315" src="https://www.youtube.com/embed/<?php echo $fetch_heading->youtube3; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    <?php }else if($fetch_heading->video3){ ?>
                    <video controls class="video_bg" style="display:none;">
                        <source src="<?php echo base_url($fetch_heading->video3 ? $fetch_heading->video3 :''); ?>" type="video/mp4">
                            </video>
                            <?php } ?>
                </div>
            </div>
        </div> 
    </div>
</section>
<?php } ?>

<?php if(!empty($all_life_testimonial)){ ?>
<section class="stories animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 mb-4 d-flex justify-content-between align-items-center">
                <div class="title ">
                    <h2><?php echo $fetch_heading->heading4 ? $fetch_heading->heading4:''; ?></h2>
                    <p><?php echo $fetch_heading->description4 ? $fetch_heading->description4:''; ?></p>
                </div>
                <div class="d-none d-md-flex gap-3 mt-4 nav_btn justify-content-center">
                    <div class="swiper-button-prev storie_nav"><svg width="17" height="16" viewBox="0 0 17 16"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z"
                                fill="#fff"></path>
                        </svg></div>
                    <div class="swiper-button-next storie_nav"><svg width="17" height="16" viewBox="0 0 17 16"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z"
                                fill="#fff"></path>
                        </svg></div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="swiper mySwiper" id="storie_slider">
                    <div class="swiper-wrapper">
                        <?php foreach($all_life_testimonial as $testimonial){ ?>
                        <div class="swiper-slide">
                            <div class="sto_card">
                                <img src="<?php echo base_url($testimonial->image ? $testimonial->image :''); ?>"
                                    class="img-fluid"
                                    alt="<?php echo $testimonial->alt_tag ? $testimonial->alt_tag :''; ?>" />
                                <div class="sto_content">
                                    <h2><?php echo $testimonial->description ? $testimonial->description :''; ?></h2>
                                    <div>
                                        <p><?php echo $testimonial->name ? $testimonial->name :''; ?></p>
                                        <span><?php echo $testimonial->designation ? $testimonial->designation :''; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="d-flex d-md-none gap-3 mt-4 nav_btn justify-content-center">
                    <div class="swiper-button-prev storie_nav"><svg width="17" height="16" viewBox="0 0 17 16"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z"
                                fill="#fff"></path>
                        </svg></div>
                    <div class="swiper-button-next storie_nav"><svg width="17" height="16" viewBox="0 0 17 16"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z"
                                fill="#fff"></path>
                        </svg></div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include("includes/inner_footer.php") ?>


<?php } ?>
<?php $this->endSection();?>