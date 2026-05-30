<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php if(!empty($all_news)){ ?>

<section class="inner_bnner animation_tag position-relative news_page">
    <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image:'' ); ?>" class="img-fluid inner_bg" alt="" />
    <div class="custom_container">
        <div class="row">
            <div class="col-md-12">
                <div class="swiper mySwiper" id="upcoming_slider">
                    <div class="swiper-wrapper">
                        <?php foreach ($all_news as $all_newss) {
                          ?>
                        <div class="swiper-slide">
                            <div class="banner_content">
                                <h2><?php echo $all_newss->title ? $all_newss->title :''; ?></h2>
                                <p><?php echo $all_newss->shortDescription ? $all_newss->shortDescription :''; ?></p>
                                <a href="<?php echo base_url('news-details/'.$all_newss->slug); ?>" class="learn_btn mt-4">Read More <svg width="17" height="16"
                                        viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z"
                                            fill="#0068B4"></path>
                                    </svg></a>
                            </div>
                        </div>
                        <?php } ?>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
    <img src="<?php echo CATALOG ?>img/for_border.png" class="img-fluid for_border" alt="" />
</section>
<?php } ?>




<?php if(!empty($detail)){ ?>
<section class="news_home animation_tag section pt-2">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 mb-4">
                <div class="title d-flex justify-content-between align-items-center ">
                    <div>
                        <h2>Latest News</h2>
                        <p>Explore Our Journey: Recent News and Highlights from Carus Laboratories</p>
                    </div>
                </div>
            </div>
            <?php foreach ($detail as $news) {
              ?>
            <div class="col-md-4">
                <a href="<?php echo base_url('news-details/'.$news->slug); ?>" class="news_card">
                    <div class="news_img">
                                
                        <?php if($news->tags){ ?>
                                <div class="blog_tags">
                            <span ><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="m12.003 7.909-4.09 4.09a1.14 1.14 0 0 1-1.614 0l-4.9-4.895V1.4h5.704l4.9 4.9a1.14 1.14 0 0 1 0 1.609M4.252 4.252h.006" stroke="#272727" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> 
                            <?php echo $news->tags ? $news->tags :''; ?></span>
                        </div>
                        <?php } ?>
                        <img src="<?php echo base_url($news->thumbnail ? $news->thumbnail :''); ?>"
                            alt="<?php echo $news->alt_tag ? $news->alt_tag :''; ?>" />
                    </div>
                    <div class="news_content">
                        <h4><?php echo $news->title ? $news->title :''; ?></h4>
                        <p><img src="<?php echo CATALOG ?>img/cal.svg" /><?php echo date("d M Y", strtotime($news->publish)); ?> |
                            <?php echo $news->shortDescription ? $news->shortDescription :''; ?></p>
                    </div>
                </a>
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