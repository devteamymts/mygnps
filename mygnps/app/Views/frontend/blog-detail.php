<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php if(!empty($fetch_blog)){ ?>
<section class="inner_bnner animation_tag position-relative news_detil blog_detail">
    <img class="img-fluid inner_bg" src="<?php echo base_url($fetch_blog->image ? $fetch_blog->image :''); ?>" alt="<?php echo $fetch_blog->alt_tag ? $fetch_blog->alt_tag :''; ?>"/>
    <div class="custom_container">
        <div class="row">
            <div class="col-md-12">
                <div class="banner_content ">
                    <h2><?php echo $fetch_blog->title ?  $fetch_blog->title :''; ?></h2>
                <div class="up_detail d-flex gap-5 my-4">
                    <p><img src="<?php echo CATALOG.'img/white_cal.svg'; ?>"><?php echo date("M d, Y", strtotime($fetch_blog->publish)); ?></p>
                    <p><img src="<?php echo CATALOG.'img/face.svg'; ?>">John Smith</p>
                </div>
                </div>
            </div>
        </div>
    </div>
    <img src="<?php echo CATALOG.'img/for_border.png'; ?>" class="img-fluid for_border" alt="" />

</section>
<?php } ?>




<section class="event_page animation_tag section pt-2">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 ">
                <div class="event_detail">
                <?php echo $fetch_blog->description ?  $fetch_blog->description :''; ?>
                </div>
                
                <div class="mt-4 share_option align-items-center d-flex gap-3 flex-wrap">
                    <p>Share</p>
                    <ul class="align-items-center d-flex gap-3 flex-wrap m-0 p-0">
                        <li><a href="<?php echo 'https://twitter.com/intent/tweet?url='.urlencode(base_url('blog-details/'.$fetch_blog->slug))."&text=" . urlencode($fetch_blog->title) ; ?>" target="_blank" class="twitter">
                              <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14.711" cy="15.086" r="14.711" fill="#F3F3F3"/><path d="m15.24 12.707 1.323-1.798c.735-1 1.486-1.982 2.195-3.006.255-.368.517-.49.9-.463.517.037 1.037.008 1.555.008h.243l-5.127 6.975 6.032 9.49h-.96q-1.824.002-3.648-.006a.25.25 0 0 1-.106-.035.3.3 0 0 1-.086-.082 1305 1305 0 0 1-3.069-4.768c-.181-.282-.364-.564-.556-.86-.221.299-.438.59-.653.884l-3.04 4.136c-.157.213-.314.43-.476.64a.2.2 0 0 1-.134.087c-.737.006-1.475.004-2.213.003-.008 0-.016-.01-.044-.025l5.462-7.432-5.776-8.99c.063-.007.1-.014.136-.014q2.295 0 4.59-.006c.104 0 .15.066.201.146l2.538 3.996zM9.802 9.029c.035.064.052.099.073.13l2.704 4.206 5.636 8.762a.25.25 0 0 0 .181.107c.34.01.678.006 1.017.006.046 0 .091-.006.155-.01-.025-.048-.035-.068-.046-.086l-1.656-2.608-5.08-7.992q-.752-1.185-1.506-2.365c-.04-.064-.11-.142-.167-.142-.428-.014-.856-.008-1.311-.008" fill="#0068B4"/></svg>
                            </a>
                        </li>
                        <!-- <li><a href="<?php echo 'https://twitter.com/intent/tweet?url='.urlencode(base_url('blog-details/'.$fetch_blog->slug)); ?>" target="_blank" class="insta">
                          <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14.904" cy="15.086" r="14.711" fill="#F3F3F3"/><path d="M23.107 11.871a6.4 6.4 0 0 0-.403-2.106 4.46 4.46 0 0 0-2.543-2.553 6.4 6.4 0 0 0-2.107-.401c-.93-.045-1.226-.055-3.584-.055s-2.654.01-3.581.05a6.3 6.3 0 0 0-2.107.406A4.2 4.2 0 0 0 7.24 8.215a4.3 4.3 0 0 0-1.001 1.54 6.4 6.4 0 0 0-.404 2.113c-.043.932-.053 1.227-.053 3.59s.01 2.658.046 3.585c.015.722.153 1.436.408 2.111A4.46 4.46 0 0 0 8.778 23.7c.675.253 1.388.39 2.108.405.926.04 1.222.05 3.58.05s2.654-.01 3.58-.05a6.3 6.3 0 0 0 2.108-.405 4.44 4.44 0 0 0 2.542-2.546c.253-.676.39-1.39.405-2.11.04-.93.05-1.225.05-3.587s0-2.658-.043-3.587zm-1.564 7.104a4.8 4.8 0 0 1-.299 1.615 2.9 2.9 0 0 1-1.65 1.652 4.8 4.8 0 0 1-1.612.299c-.916.041-1.191.051-3.51.051s-2.596-.01-3.509-.051a4.8 4.8 0 0 1-1.612-.3 2.7 2.7 0 0 1-1.002-.648 2.7 2.7 0 0 1-.648-1.003 4.8 4.8 0 0 1-.294-1.615c-.041-.912-.051-1.186-.051-3.51 0-2.326.01-2.6.05-3.512a4.8 4.8 0 0 1 .3-1.614c.137-.38.36-.723.651-1.003.282-.29.624-.51 1.002-.65a4.8 4.8 0 0 1 1.613-.299c.912-.04 1.187-.05 3.506-.05s2.597.01 3.51.05a4.8 4.8 0 0 1 1.612.3c.378.137.72.36 1.001.649.288.281.51.624.649 1.002a4.8 4.8 0 0 1 .293 1.615c.037.912.05 1.186.05 3.511s-.01 2.593-.05 3.512z" fill="#0068B4"/><path d="M14.47 10.987a4.46 4.46 0 0 0-4.122 2.758 4.47 4.47 0 0 0 .967 4.87 4.46 4.46 0 0 0 4.863.968 4.46 4.46 0 0 0 2.754-4.128 4.47 4.47 0 0 0-1.307-3.159 4.46 4.46 0 0 0-3.155-1.309m0 7.37a2.89 2.89 0 0 1-2.675-1.79 2.904 2.904 0 0 1 2.11-3.954 2.89 2.89 0 0 1 2.973 1.233 2.9 2.9 0 0 1-.36 3.662 2.9 2.9 0 0 1-2.048.849m5.682-7.547a1.044 1.044 0 0 1-1.245 1.024 1.04 1.04 0 0 1-.76-1.422 1.042 1.042 0 0 1 2.005.399" fill="#0068B4"/></svg>
                        </a>
                        </li> -->
                        <li><a href="<?php echo 'https://www.facebook.com/sharer/sharer.php?u='.urlencode(base_url('blog-details/'.$fetch_blog->slug)); ?>" target="_blank" class="facebook">
                          <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="15.096" cy="15.086" r="14.711" fill="#F3F3F3"/><path d="M17.497 9.192h1.718V6.384a24 24 0 0 0-2.504-.124c-2.478 0-4.175 1.462-4.175 4.149v2.473H9.8v3.138h2.736v7.894h3.353V16.02h2.624l.417-3.138h-3.042V10.72c0-.904.26-1.528 1.609-1.528" fill="#0068B4"/></svg>
                        </a>
                        </li>
                        <!-- <li><a href="<?php echo 'https://twitter.com/intent/tweet?url='.urlencode(base_url('blog-details/'.$fetch_blog->slug)); ?>" target="_blank" class="youtube">
                          <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="15.288" cy="15.086" r="14.711" fill="#F3F3F3"/><path d="M24.132 11.367a2.16 2.16 0 0 0-1.519-1.521c-1.348-.37-6.743-.37-6.743-.37a52 52 0 0 0-6.743.356 2.2 2.2 0 0 0-1.519 1.535 23 23 0 0 0-.355 4.151c-.009 1.392.11 2.782.355 4.152a2.16 2.16 0 0 0 1.52 1.521c1.362.37 6.743.37 6.743.37a52 52 0 0 0 6.744-.357 2.16 2.16 0 0 0 1.517-1.52c.245-1.37.364-2.76.356-4.151a21.7 21.7 0 0 0-.356-4.166" fill="#0068B4"/><path d="m14.152 18.106 4.486-2.588-4.486-2.588z" fill="#fff"/></svg>
                        </a>
                        </li> -->
                        <li><a href="<?php echo 'https://www.linkedin.com/shareArticle?mini=true&url='.urlencode(base_url('blog-details/'.$fetch_blog->slug)). "&title=" . urlencode($fetch_blog->title) ."&summary=" . urlencode($fetch_blog->description) ; ?>" target="_blank" class="linkedin">
                          <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#a)" fill="#0068B4"><path d="M11.145 14.355v-2.527c0-.92.03-1.843-.027-2.76s-.624-1.479-1.424-1.532c-1.118-.076-1.847.37-2.081 1.306q-.107.438-.108.89c-.011 1.356 0 2.712 0 4.07v.567H4.728V5.057c.802 0 1.61-.008 2.42.016.073 0 .186.2.201.32q.027.37.01.74c.679-.37 1.314-.88 2.035-1.08 2.377-.662 4.3.736 4.593 3.24q.025.327.013.653v5.409zm-8.093.019H.206v-.495c0-2.765.008-5.525-.008-8.293 0-.402.094-.562.524-.544.765.035 1.53.01 2.33.01zM3.3 2.06a1.65 1.65 0 0 1-1.042 1.514c-.202.08-.418.118-.635.113-.91-.03-1.656-.813-1.622-1.7a1.65 1.65 0 0 1 1.06-1.5c.203-.077.418-.113.635-.107a1.61 1.61 0 0 1 1.501 1.043c.077.203.112.42.103.637"/></g><defs><clipPath id="a"><path fill="#fff" d="M0 .375h14v14H0z"/></clipPath></defs></svg>
                        </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>  
</section>
<?php if(!empty($all_related_blog)){ ?>
<section class="news_home animation_tag section pt-2 blog_page">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 mb-4">
                <div class="title d-flex justify-content-between align-items-center ">
                    <div>
                        <h2>Related Blog</h2>
                        <!--<p>Leading animal healthcare products manufacturer in India</p>-->
                    </div><a href="<?php echo base_url('blogs'); ?>" class="learn_btn">View All <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></a>
                </div>
            </div> 
            <?php 

            foreach ($all_related_blog as $blog) {
             ?>
            <div class="col-md-4">
                <a href="<?php echo base_url('blog-details/'.$blog->slug); ?>" class="news_card">
                    <div class="news_img">
                         <?php if($blog->tags){ ?>
                                <div class="blog_tags">
                            <span ><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="m12.003 7.909-4.09 4.09a1.14 1.14 0 0 1-1.614 0l-4.9-4.895V1.4h5.704l4.9 4.9a1.14 1.14 0 0 1 0 1.609M4.252 4.252h.006" stroke="#272727" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> 
                            <?php echo $blog->tags ? $blog->tags :''; ?></span>
                        </div>
                        <?php } ?>
                        <img src="<?php echo base_url($blog->thumbnail ? $blog->thumbnail :''); ?>" alt="<?php echo $blog->alt_tag ? $blog->alt_tag :''; ?>"/>
                    </div>
                    <div class="news_content">
                    <span><?php echo date("M d, Y", strtotime($blog->publish)); ?></span>
                    <h4><?php echo $blog->title ? $blog->title :''; ?></h4>
                    <p><?php echo $blog->shortDescription ? $blog->shortDescription :''; ?></p>
                        <span  class="learn_btn">Read More <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></span>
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
