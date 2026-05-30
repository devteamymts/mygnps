<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php include("includes/inner_banner.php"); ?>

<?php if($fetch_heading){ ?>
<section class="about_carus animation_tag section pt-2">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-10 m-auto mb-4">
                <div class="title text-center">
                    <h2><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?></h2>
                    <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1 :''; ?></p>
                </div>
            </div> 
            <div class="col-md-12">
                <div class="video_section_reach">
                    <svg xmlns="http://www.w3.org/2000/svg" width="92" class="play_videos" height="92" viewBox="0 0 92 92" fill="none"><circle cx="46" cy="46" r="46" fill="#0070CD"/><path d="m36.441 29.7 26.286 16.897-26.286 16.898z" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <img src="<?php echo base_url($fetch_heading->img1 ? $fetch_heading->img1 :''); ?>" class="img-fluid " alt="" />
                    <?php 
                        if($fetch_heading->you_tube1){
                    ?>
                    <iframe class="video_bg" style="display:none;" width="560" height="315" src="https://www.youtube.com/embed/<?php echo $fetch_heading->you_tube1; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    <?php }else if($fetch_heading->video1){ ?>
                    <video controls class="video_bg" style="display:none;">
                        <source src="<?php echo base_url($fetch_heading->video1 ? $fetch_heading->video1 :''); ?>" type="video/mp4">
                            </video>
                            <?php } ?>
                </div>
            </div>
        </div> 
    </div>
</section>
<?php } ?>

<?php if(!empty($all_research_story)){ ?>
<section class="read_sec animation_tag section pt-0">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto ">
                <div class="title text-center ">
                    <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :''; ?></h2>
                    <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2 :''; ?></p>
                    
                </div>
            </div> 
            <div class="col-md-12 mt-4">
                <div class="swiper mySwiper" id="read_slider">
                    <div class="swiper-wrapper">
                        <?php foreach ($all_research_story as $media) { 
                            
                        ?>
                        <div class="swiper-slide">
                            <img src="<?php echo base_url($media->image ? $media->image :$config_logo); ?>" class="img-fluid" alt="<?php echo $media->alt_tag ? $media->alt_tag :''; ?>" />
                            <div>
                                <h4><?php echo $media->name ? $media->name :''; ?></h4>
                                <p><?php echo $media->description ? $media->description :''; ?></p>
                            </div>
                           <a href="<?php echo base_url($media->pdf); ?>" target="_blank" class="learn_btn">Read More <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></a>
                            
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="d-flex gap-3 nav_btn justify-content-center mt-5">
                    <div class="swiper-button-prev read_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></div>
                    <div class="swiper-button-next read_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></div>
                </div>
            </div>
        </div>
    </div>  
</section>
<?php } ?>


<?php if($fetch_heading){ ?>
<section class="new_section animation_tag overflow-hidden">
    <div class="custom_container pe-0">
        <div class="row align-items-center" data-cues="slideInUp">
            <div class="col-md-6">
                <div class="title ">
                <h2><?php echo $fetch_heading->heading3 ? $fetch_heading->heading3 :''; ?></h2>
                <p><?php echo $fetch_heading->description3 ? $fetch_heading->description3 :''; ?></p>
                </div>     
            </div>
            <div class="col-md-6 p-0 position-relative">
                <img src="<?php echo base_url($fetch_heading->img3 ? $fetch_heading->img3 :$config_logo); ?>" class="img_dis" alt="<?php echo $fetch_heading->alt_tag3 ? $fetch_heading->alt_tag3 :''; ?>"/>    
            </div>  
        </div>  
    </div>
</section>
<?php } ?>



<?php if($all_scientists){ ?>
<section class="leader animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 d-flex  justify-content-between align-self-center">
                <div class="title ">
                <h2><?php echo $fetch_heading->heading4 ? $fetch_heading->heading4 :''; ?></h2>
                <p><?php echo $fetch_heading->description4 ? $fetch_heading->description4 :''; ?></p>
                    
                </div>
                <div class="d-none  d-md-flex gap-3 nav_btn  mt-5">
                    <div class="swiper-button-prev sci_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></div>
                    <div class="swiper-button-next sci_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></div>
                </div>
            </div> 
            <div class="col-md-12 mt-5">
                <div class="swiper mySwiper" id="scientist_slider">
                    <div class="swiper-wrapper">
                    <?php 
                        foreach ($all_scientists as $scientists) { 
                            ?>
                        <div class="swiper-slide">
                            <img src="<?php echo base_url($scientists->photo ? $scientists->photo :$config_logo);?>" alt="<?php echo $scientists->alt_tag ? $scientists->alt_tag :'';?>">
                            <div class="d-flex justify-content-between ">
                                <div>
                                    <h4><?php echo $scientists->name ? $scientists->name :'';?></h4>
                                    <span><?php echo $scientists->email ? $scientists->email :'';?></span>
                                    <p><?php echo $scientists->designation ? $scientists->designation :'';?></p>
                                </div>
                                <?php if($scientists->linkedin){ ?>
                                <a href="<?php echo $scientists->linkedin ? $scientists->linkedin :'' ?>" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 27 27" fill="none"><path d="M0 23.675V3.264c.018-.075.04-.15.054-.224C.358 1.3 1.87.007 3.64.005q9.837-.01 19.673 0a3.64 3.64 0 0 1 3.624 3.62q.013 9.849 0 19.696c-.002 1.599-1.089 3.01-2.624 3.46-.209.06-.423.104-.634.155H3.262c-.049-.016-.097-.037-.148-.046-1.53-.286-2.52-1.179-2.983-2.659-.056-.181-.087-.37-.131-.556m14.35-11.771c0-.225.003-.45 0-.675-.009-.426-.192-.615-.61-.617q-1.17-.006-2.34 0c-.426.002-.613.188-.613.61v10.043c0 .43.196.62.632.62q1.08.003 2.157.002c.615 0 .762-.146.762-.756.001-1.682-.002-3.366.003-5.048.002-.642.142-1.253.499-1.797.435-.663 1.073-.865 1.828-.762.69.094 1.154.503 1.313 1.16.134.554.194 1.138.203 1.71.025 1.621.005 3.242.007 4.864 0 .439.189.623.626.624q1.184.003 2.367 0c.467 0 .653-.187.652-.656 0-1.84.02-3.681-.017-5.521a12 12 0 0 0-.258-2.29c-.299-1.383-1.06-2.42-2.498-2.798a5.5 5.5 0 0 0-1.296-.174c-1.34-.023-2.546.29-3.417 1.46m-8.722 4.355.001 4.943c0 .48.207.683.692.684q1.078.003 2.156 0c.499 0 .707-.2.708-.697q.003-4.943 0-9.885c0-.5-.202-.696-.708-.698q-1.065-.003-2.13 0c-.533.002-.719.195-.719.737zm4.067-8.9A2.29 2.29 0 0 0 7.45 5.052a2.3 2.3 0 0 0-2.341 2.27 2.293 2.293 0 0 0 2.265 2.315c1.29.01 2.31-.99 2.322-2.278" fill="#0077B5"/></svg></a>
                                    <?php } ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="d-flex gap-3 nav_btn  mt-5 d-md-none">
                    <div class="swiper-button-prev sci_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></div>
                    <div class="swiper-button-next sci_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></div>
                </div>
            </div>
        </div>
    </div>  
    <img src="<?php echo CATALOG; ?>img/for_border.png" class="img-fluid for_border" alt="" />
</section>
<?php } ?>

<?php if($all_research_action){ ?>
<section class="discovery animation_tag section pb-0">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto ">
                <div class="title text-center">
                <h2><?php echo $fetch_heading->heading5 ? $fetch_heading->heading5 :''; ?></h2>
                <p><?php echo $fetch_heading->description5 ? $fetch_heading->description5 :''; ?></p>
            </div>     
            </div> 
        </div> 
        <div class="row mt-4" data-cues="slideInUp">
              <?php 
                        foreach ($all_research_action as $research_action) { 
                            ?>
            <div class="col-md-4">
                <div class="res_item ">
                    <h2><img src="<?php echo base_url($research_action->image ? $research_action->image :'');?>" alt="<?php echo $research_action->alt_tag ? $research_action->alt_tag :'';?>"><?php echo $research_action->symbol ? $research_action->symbol :''; ?></h2>
                    <h4><?php echo $research_action->name ? $research_action->name :''; ?></h4>
                    <p><?php echo $research_action->description ? $research_action->description :''; ?></p>
                </div>     
            </div> 
              <?php } ?>
            
        </div> 
    </div>
</section>
<?php } ?>

<?php if($all_drug_discovery){ ?>
<section class="discovery animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto gap-5 ">
                <div class="title text-center">
                <h2><?php echo $fetch_heading->heading6 ? $fetch_heading->heading6 :''; ?></h2>
                <p><?php echo $fetch_heading->description6 ? $fetch_heading->description6 :''; ?></p>
                </div>     
            </div> 
        </div> 
        <div class="row dis_sec mt-4 g-0 align-items-center" data-cues="slideInUp">
            <div class="col-md-6 position-relative">
                <img src="<?php echo base_url($fetch_heading->img6 ? $fetch_heading->img6 :$config_logo); ?>" class="img_dis" alt="<?php echo $fetch_heading->alt_tag6 ? $fetch_heading->alt_tag6 :''; ?>"/>
            </div> 
            <div class="col-md-6">
                <div class="swiper mySwiper" id="neww_slider">
                    <div class="swiper-wrapper">
                        <?php foreach($all_drug_discovery as $drug_discovery){ ?>
                        <div class="swiper-slide">
                            <div class="title ">
                                <h2><?php echo $drug_discovery->name ? $drug_discovery->name :''; ?></h2>
                                <p><?php echo $drug_discovery->short_description ? $drug_discovery->short_description :''; ?></p>   
                                <a href="<?php echo base_url("drug-discovery-details/".$drug_discovery->slug); ?>" class="learn_btn">View More <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></a>
                               
                                </div>     
                            </div> 
                            <?php } ?>
                       
                        </div>
                </div>  
                <div class="d-flex gap-3 nav_btn  mb-4 ms-2 ms-md-5 mt-5 ">
                    <div class="swiper-button-prev neww_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" 
                        fill="#0068B4"></path></svg></div>
                    <div class="swiper-button-next neww_nav"><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" 
                        fill="#0068B4"></path></svg></div>
                </div>   
            </div> 
        </div> 
    </div>
</section>
<?php } ?>

<?php if($fetch_heading){ ?>
<section class="download_sec animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 gap-5 d-flex justify-content-between align-items-center">
                <div class="title ">
                <h2><?php echo $fetch_heading->heading7 ? $fetch_heading->heading7 :''; ?></h2>
                <p><?php echo $fetch_heading->description7 ? $fetch_heading->description7 :''; ?></p>  
            </div>
                <a href="<?php echo base_url($fetch_heading->pdf7 ? $fetch_heading->pdf7 :''); ?>" class="learn_btn">Download PDF <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></a>
                          
            </div> 
        </div> 
    </div>
</section>
<?php } ?>


<?php include("includes/inner_footer.php") ?>


<?php $this->endSection();?>
