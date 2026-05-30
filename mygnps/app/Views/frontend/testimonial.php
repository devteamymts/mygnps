<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php include("includes/inner_banner.php") ?>
<?php if(!empty($all_top_testimonials)){ ?>
<section class="upcoming animation_tag section test_page">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <?php if(!empty($fetch_heading)){ ?>
            <div class="col-md-10 m-auto mb-4">
                <div class="title text-center ">
                    <div>
                        <h2><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?></h2>
                    </div>
                </div>
            </div>
            <?php } ?>
            <div class="col-md-12">
                <div class="swiper mySwiper" id="test_slider">
                    <div class="swiper-wrapper">
                        <?php foreach($all_top_testimonials as $testimonial){ ?>
                        <div class="swiper-slide">
                            <div class="position-relative">
                                
                            <iframe width="100%" height="320"
                                src="https://www.youtube.com/embed/<?php echo $testimonial->video ? $testimonial->video :'';  ?>"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                            </iframe>
                                
                                <div class="blog_tags">
                            <span ><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="m12.003 7.909-4.09 4.09a1.14 1.14 0 0 1-1.614 0l-4.9-4.895V1.4h5.704l4.9 4.9a1.14 1.14 0 0 1 0 1.609M4.252 4.252h.006" stroke="#272727" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> 
                            Poultry</span>
                        </div>
                        
                            </div>

                            <div class="banner_content">
                                <h2><?php echo $testimonial->shortDescription ? $testimonial->shortDescription :'';  ?>
                                </h2>
                                <p><?php echo $testimonial->name ? $testimonial->name :'';  ?>
                                    <span><?php echo $testimonial->designation ? $testimonial->designation :'';  ?></span>
                                </p>
                            </div>
                        </div>
                        <?php } ?>

                    </div>

                </div>
                <div class="d-flex gap-3 nav_btn justify-content-center mt-5">
                    <div class="swiper-button-prev test_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z"
                                fill="#fff"></path>
                        </svg></div>
                    <div class="swiper-button-next test_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z"
                                fill="#fff"></path>
                        </svg></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php } ?>

<?php if(!empty($all_testimonials)){ ?>
<section class="news_home animation_tag section pt-0">
    <div class="custom_container">
        <?php if(!empty($fetch_heading)){ ?>
        <div class="row" data-cues="slideInUp">
            <div class="col-md-10 m-auto mb-4">
                <div class="title text-center ">
                    <div>
                        <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :''; ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        <div class="row" data-cues="slideInUp">
            <?php foreach ($all_testimonials as $testimonials) {
              ?>
            <div class="col-md-4">
                                
                        <?php if($testimonials->tags){ ?>
                                <div class="blog_tags">
                            <span ><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="m12.003 7.909-4.09 4.09a1.14 1.14 0 0 1-1.614 0l-4.9-4.895V1.4h5.704l4.9 4.9a1.14 1.14 0 0 1 0 1.609M4.252 4.252h.006" stroke="#272727" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> 
                            <?php echo $testimonials->tags ? $testimonials->tags :''; ?></span>
                        </div>
                        <?php } ?>
                <iframe width="100%" height="220"
                    src="https://www.youtube.com/embed/<?php echo $testimonials->video ? $testimonials->video :'';  ?>"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                <div class="client_content">
                    <h4><?php echo $testimonials->shortDescription ? $testimonials->shortDescription :'';  ?></h4>
                </div>
            </div>
            <?php } ?>

        </div>
        <div class="row">
            <div class="col-sm-12 text-middle">
                <ul class="pagination">
                    <?php if ($pager):?>
                    <?= $pager->makeLinks($page,$perPage, $total) ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php } ?>




<?php include("includes/inner_footer.php") ?>


<?php $this->endSection();?>