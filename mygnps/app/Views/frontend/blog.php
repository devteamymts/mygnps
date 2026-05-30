<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<section class="blog_home animation_tag section bg-white blog_page">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-10 m-auto">
                <div class="title text-center">
                    <div>
                        <h2>Blogs</h2>
                    </div>
                    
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
            <?php 
            if(!empty($blog_array2)){ 
            
            ?>
            <div class="col-md-7">
                <?php foreach ($blog_array2 as $blog) {
                  ?>
                <a href="<?php echo base_url('blog-details/'.$blog->slug); ?>" class="blog_card d-flex" >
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
        
        
        
        <div class="row mt-4" data-cues="slideInUp">
            <?php foreach ($detail as $blogs) {
              ?>
            <div class="col-md-4">
                <a href="<?php echo base_url('blog-details/'.$blogs->slug); ?>" class="news_card">
                    <div class="news_img">
                         <?php if($blogs->tags){ ?>
                                <div class="blog_tags">
                            <span ><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="m12.003 7.909-4.09 4.09a1.14 1.14 0 0 1-1.614 0l-4.9-4.895V1.4h5.704l4.9 4.9a1.14 1.14 0 0 1 0 1.609M4.252 4.252h.006" stroke="#272727" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> 
                            <?php echo $blogs->tags ? $blogs->tags :''; ?></span>
                        </div>
                        <?php } ?>
                    <img src="<?php echo base_url($blogs->thumbnail ? $blogs->thumbnail :''); ?>" alt="<?php echo $blogs->alt_tag ? $blogs->alt_tag :''; ?>"/>

                    </div>
                    <div class="news_content">
                    <span><?php echo date("M d, Y", strtotime($blogs->publish)); ?></span>
                        <h4><?php echo $blogs->title ? $blogs->title :''; ?></h4>
                        <p><?php echo $blogs->shortDescription ? $blogs->shortDescription :''; ?></p>
                        <span  class="learn_btn">Read More <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path></svg></span>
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



<?php include("includes/inner_footer.php") ?>

<?php $this->endSection();?>