<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php if(!empty($all_banner)){ ?>
<section class="main_bnner animation_tag">
    <div class="custom_container pe-0">
        <div class="row h-100">
            <div class="col-md-12 p-0">
                <div class="swiper mySwiper" id="main_slider">
                    <div class="swiper-wrapper">
                        <?php foreach($all_banner as $banner){ ?>
                        <div class="swiper-slide">
                            <div class="banner_content">
                                <h2><?php echo $banner->name ? $banner->name :''; ?></h2>
                                <span><?php echo $banner->name2 ? $banner->name2 :''; ?></span>
                                <p><?php echo $banner->description ? $banner->description :''; ?></p>
                            </div>
                            <img src="<?php echo base_url($banner->image ? $banner->image :''); ?>" class="img-fluid" alt="<?php echo $banner->alt_tag ? $banner->alt_tag :''; ?>" />
                        </div>
                        <?php } ?>
                    
                    </div>
                </div>
    <div class="swiper-pagination"></div>
              </div>
        </div>
    </div>
    <img src="<?php echo CATALOG ?>img/for_border.png" class="img-fluid for_border" alt="" />
</section>
<?php } ?>

<?php if(!empty($all_keys)){ ?>
<section class="about_number animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <?php 
                foreach ($all_keys as $keys) {
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="an_item">
                    <img src="<?php echo base_url($keys->image ? $keys->image :''); ?>" alt="<?php echo $keys->alt_tag ? $keys->alt_tag :'';?>">
                    <div class="an_content">
                        <h4><span class="count"><?php echo $keys->name ? $keys->name :'0';?></span><?php echo $keys->symbol ? $keys->symbol :'';?></h4>
                        <p><?php echo $keys->description ? $keys->description :'';?></p>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>


<?php if(!empty($fetch_heading)){ ?>
<section class="about_carus animation_tag section pt-0">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto mb-4">
                <div class="title text-center">
                    <h2><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?></h2>
                </div>
            </div> 
        </div> 
        <div class="row g-5 align-items-center" data-cues="slideInUp">
            <div class="col-md-6">
                <iframe width="100%" height="320" src="https://www.youtube.com/embed/<?php echo $fetch_heading->youtube_link ? $fetch_heading->youtube_link :''; ?>" title="<?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
            <div class="col-md-6">
                <div class="title ">
                    <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1 :''; ?></p>
                    <a href="<?php echo base_url($fetch_heading->link ? $fetch_heading->link :'#'); ?>" class="learn_btn">Learn More <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php } ?>


<?php if(!empty($all_category)){ ?>
<section class="product_home animation_tag section overflow-hidden">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 mb-3">
                <div class="title ">
                    <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :''; ?></h2>
                    <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2 :''; ?></p>
                </div>
            </div> 
        </div>
    </div>  
    <div class="custom_container pe-0">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 ">
                <div class="swiper mySwiper" id="product_slider">
                    <div class="swiper-wrapper">
                        <?php foreach ($all_category as $category) {
                          ?>
                        <div class="swiper-slide">
                            <div class="pro_card">
                                <div class="pro_content">
                                    <h2><?php echo $category->name ? $category->name:'';  ?></h2>
                                    <p><?php echo $category->description ? $category->description:'';  ?></p>
                                    <a href="<?php echo base_url($category->slug ? 'product-category/'.$category->slug :'#'); ?>" class="learn_btn">Learn More <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></a>
                                </div>
                                <img src="<?php echo base_url($category->image ? $category->image :''); ?>" class="img-fluid" alt="<?php echo $category->alt_tag ? $category->alt_tag:'';  ?>" />
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="d-flex gap-3 nav_btn justify-content-center mt-5">
                    <div class="swiper-button-prev pro_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></div>
                    <div class="swiper-button-next pro_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></div>
                </div>
            </div>
        </div> 
    </div>
    <img src="<?php echo CATALOG; ?>img/for_border.png" class="img-fluid for_border" alt="" />
</section>
<?php } ?>

<?php if(!empty($all_home_key_usp)){ ?>
<section class="our_key animation_tag section overflow-hidden">
    <div class="container-fluid">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto mb-4">
                <div class="title text-center">
                <h2><?php echo $fetch_heading->heading3 ? $fetch_heading->heading3 :''; ?></h2>
                </div>
            </div> 
            <div class="col-md-12 p-0">
                <div class="key_relative position-relative mt-5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1282" height="350" viewBox="0 0 1282 350" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M74.3984 235.594C75.8366 122.615 442.237 36.3815 892.863 42.9766C1157.8 46.8498 1411.48 62.4477 1559.82 113.638C1631 138.212 1629.06 151.219 1679.58 175.218C1590.02 70.0111 1254.19 3.51087 855.888 0.710583C457.586 -2.0897 1.52109 85.1117 0.00444213 204.739C-0.675432 258.808 76.7256 309.422 205.274 349.254C122.016 315.913 73.8754 276.813 74.3984 235.594Z" fill="#0068B4"/>
                    </svg>
                    
                    <div class="key_list">
                        <?php 
                        $i=1;
                        foreach ($all_home_key_usp as $key_usp) { 
                            $class = $i== 1 ?'active':'';
                            $i++;
                            ?>
                        <div class="key_item ">
                            <div class="key_items <?php echo $class; ?>">
                                <img src="<?php echo base_url($key_usp->image ? $key_usp->image :'');?>" alt="<?php echo $key_usp->alt_tag ? $key_usp->alt_tag :'';?>">
                            </div>  
                        </div>
                        <?php } ?>
                    </div>
                    
                    
                    <div class="key_list_content">
                    <?php 
                        $i=1;
                        foreach ($all_home_key_usp as $key_usp) { 
                            $class = $i== 1 ?'active':'';
                            $i++;
                            ?>
                        <div class="key_item_content ">
                            <div class="key_item_contents <?php echo $class; ?>">
                                <h6><?php echo $key_usp->name ? $key_usp->name :'';?></h6>
                                <p><?php echo $key_usp->description ? $key_usp->description :'';?></p>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div> 
        </div>
    </div>  
</section>
<?php } ?>


<?php if(!empty($all_testimonials)){ ?>
<section class="client animation_tag section pb-0">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto mb-4 ">
                <div class="title text-center">
                <h2><?php echo $fetch_heading->heading4 ? $fetch_heading->heading4 :''; ?></h2>
                </div>
            </div> 
        </div>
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
                <iframe width="100%" height="220" src="https://www.youtube.com/embed/<?php echo $testimonials->video ? $testimonials->video :'';  ?>" title="<?php echo $testimonials->shortDescription ? $testimonials->shortDescription :'';  ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                <?php if($testimonials->shortDescription){ ?>
                <div class="client_content">
                <h4><?php echo $testimonials->shortDescription ? $testimonials->shortDescription :'';  ?></h4>
                </div>
                <?php  } ?>
            </div>
            <?php } ?>
        </div> 
        <div class="text-center mt-4">
            <a href="<?php echo base_url($fetch_heading->link4 ? $fetch_heading->link4 :'#'); ?>" class="learn_btn">View All <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></a>
        </div>
    </div>
    <!--<div class="client_image position-relative">-->
    <!--    <img src="<?php echo base_url($fetch_heading->img4 ? $fetch_heading->img4 :'#'); ?>" class="img-fluid client_bg"  alt="" />-->
    <!--</div>-->
    <!--    <img src="<?php echo CATALOG; ?>img/for_border.png" class="img-fluid for_border"  alt="" />-->
</section>
<?php } ?>


<?php if(!empty($all_testimonials)){ ?>
<section class="client animation_tag section pb-0 animate animation_tag client pb-0 position-sticky section top-0">
    <div class="client_image position-relative">
        <img src="<?php echo base_url($fetch_heading->img4 ? $fetch_heading->img4 :'#'); ?>" class="img-fluid client_bg"  alt="" />
    </div>
</section>
<?php } ?>

<?php if(!empty($all_certificates)){ ?>
<section class="certi animation_tag section bg-white">
        <img src="<?php echo CATALOG; ?>img/for_border.png" class="img-fluid for_border"  alt="" />
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto mb-4">
                <div class="title text-center">
                <h2><?php echo $fetch_heading->heading5 ? $fetch_heading->heading5 :''; ?></h2>
                    <p><?php echo $fetch_heading->description5 ? $fetch_heading->description5 :''; ?></p>
                </div>
            </div> 
            <div class="col-md-12">
                <div class="swiper mySwiper" id="cert_slider">
                    <div class="swiper-wrapper">
                        <?php foreach ($all_certificates as $certificates) {
                          ?>
                        <div class="swiper-slide">
                            <div class=" lightgallery_img">
                                <a href="<?php echo base_url($certificates->image ? $certificates->image :''); ?>" >
                                     <img src="<?php echo base_url($certificates->image ? $certificates->image :''); ?>" class="img-fluid" alt="<?php echo $certificates->alt_tag ? $certificates->alt_tag :''; ?>" />
                                </a>        
                            </div>
                            <p><?php echo $certificates->name ? $certificates->name :''; ?></p>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>  
</section>
<?php } ?>


<?php 
if(!empty($blog_array1)){ 
    
    ?>
<section class="blog_home animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 mb-4">
                <div class="title d-flex justify-content-between align-items-center ">
                    <div class="w-75">
                    <h2><?php echo $fetch_heading->heading6 ? $fetch_heading->heading6 :''; ?></h2>
                    <p><?php echo $fetch_heading->description6 ? $fetch_heading->description6 :''; ?></p>
                    </div>
                    <a href="<?php echo base_url('blogs'); ?>" class="learn_btn">View All <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></a>
                </div>
            </div> 
            <?php if(!empty($blog_array1)){ ?>
            <div class="col-md-5">
                <a href="<?php echo base_url('blog-details/'.$blog_array1[0]->slug); ?>" class="blog_card big_card">
                    <div class="blog_img">
                        <?php if($blog_array1[0]->tags){ ?>
                                <div class="blog_tags">
                            <span ><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="m12.003 7.909-4.09 4.09a1.14 1.14 0 0 1-1.614 0l-4.9-4.895V1.4h5.704l4.9 4.9a1.14 1.14 0 0 1 0 1.609M4.252 4.252h.006" stroke="#272727" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> 
                            <?php echo $blog_array1[0]->tags ? $blog_array1[0]->tags :''; ?></span>
                        </div>
                        <?php } ?>
                        <img src="<?php echo base_url($blog_array1[0]->thumbnail ? $blog_array1[0]->thumbnail :''); ?>" alt="<?php echo $blog_array1[0]->alt_tag ? $blog_array1[0]->alt_tag :''; ?>"/>
                    </div>
                    <div class="blog_content">
                    <span><?php echo date("M d, Y", strtotime($blog_array1[0]->publish)); ?></span>
                        <h4><?php echo $blog_array1[0]->title ? $blog_array1[0]->title :''; ?></h4>
                        <p><?php echo $blog_array1[0]->shortDescription ? $blog_array1[0]->shortDescription :''; ?></p>
                    </div>
                </a>
            </div>
            <?php } ?>
            <?php if(!empty($blog_array2)){ ?>
            <div class="col-md-7">
                <?php foreach ($blog_array2 as $blog) {
                  ?>
                <a href="<?php echo base_url('blog-details/'.$blog->slug); ?>" class="blog_card d-flex">
                    <div class="blog_img">
                        <?php if($blog->tags){ ?>
                                <div class="blog_tags">
                            <span ><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="m12.003 7.909-4.09 4.09a1.14 1.14 0 0 1-1.614 0l-4.9-4.895V1.4h5.704l4.9 4.9a1.14 1.14 0 0 1 0 1.609M4.252 4.252h.006" stroke="#272727" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> 
                            <?php echo $blog->tags ? $blog->tags :''; ?></span>
                        </div>
                        <?php } ?>
                    <img src="<?php echo base_url($blog->thumbnail ? $blog->thumbnail :''); ?>" alt="<?php echo $blog->alt_tag ? $blog->alt_tag :''; ?>"/>
                    </div>
                    <div class="blog_content">
                        <span><?php echo date("M d, Y", strtotime($blog->publish)); ?></span>
                        <h4><?php echo $blog->title ? $blog->title :''; ?></h4>
                        <p><?php echo $blog->shortDescription ? $blog->shortDescription :''; ?></p>
                    </div>
                </a>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
    </div>  
</section>
<?php } ?>


<?php if(!empty($all_news)){ ?>
<section class="news_home animation_tag section bg-white">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 mb-4">
                <div class="title d-flex justify-content-between align-items-center ">
                    
                    <div class="w-75">
                    <h2><?php echo $fetch_heading->heading7 ? $fetch_heading->heading7 :''; ?></h2>
                    <p><?php echo $fetch_heading->description7 ? $fetch_heading->description7 :''; ?></p>
                    </div>
                    <a href="<?php echo base_url('news'); ?>" class="learn_btn">View All <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></a>
                </div>
            </div> 
            <?php foreach ($all_news as $key => $news) {
             ?>
            <div class="col-md-4">
                <a href="<?php echo base_url('news-details/'.$news->slug); ?>" class="news_card">
                    <div class="news_img">
                         
                        <img src="<?php echo base_url($news->thumbnail ? $news->thumbnail :'');  ?>" alt="<?php echo $news->alt_tag ? $news->alt_tag :'';  ?>"/>
                    </div>
                    <div class="news_content">
                        <h4 class="w-100"><?php echo $news->title ? $news->title :'';  ?></h4>
                        <p><img src="<?php echo base_url(CATALOG.'img/cal.svg'); ?>" /><?php echo $news->publish ? $news->publish :'';  ?>   |   <?php echo $news->tags ? $news->tags :'';  ?></p>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>  
</section>




<?php } ?>


<?php include("includes/inner_footer.php") ?>


<?php $this->endSection();?>