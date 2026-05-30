<?php 
$this->extend('layouts/master');
$this->section('page');
use App\Models\CommonModel;
$this->AdminModel = new CommonModel();

?>
<?php include("includes/inner_banner.php") ?>

<?php if($fetch_heading){ ?>
<section class="about_carus animation_tag section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 mb-4">
                <div class="title text-center">
                    <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1 :''; ?></p>
                </div>
            </div> 
        </div> 
    </div>
</section>
<?php } ?>

<?php if(!empty($all_category)){ ?>
<section class="cate_page animation_tag section pt-0">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-8 m-auto mb-5 ">
                <div class="title text-center">
                    <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :''; ?></h2>
                    <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2 :''; ?></p>
                </div>
            </div> 
        </div>
        <div class="row" data-cues="slideInUp">
            <?php foreach($all_category as $category){ 
                $all_sub_category = $this->AdminModel->all_fetch('product_subcategory',array('category'=>$category->id,'status'=>1,'c_status'=>1),'c_sort_order','asc');    
            ?>
            <div class="col-md-12">
                <div class="cate_item">
                    <img src="<?php echo base_url($category->bg_image ? $category->bg_image:$config_logo ); ?>" alt="<?php echo $category->bg_alt_tag ? $category->bg_alt_tag :'';  ?>" class="cate_bg" /> 
                    <div class="cate_content">
                        <div>
                            <h4><?php echo $category->name ? $category->name :'';  ?></h4>
                            <p><?php echo $category->description ? $category->description :'';  ?></p>
                            <ul>
                                <?php foreach($all_sub_category as $sub_category){ ?>
                                <li><a href="<?php echo base_url('product-category/'.$category->slug.'/'.$sub_category->slug); ?>"><?php echo $sub_category->name; ?></a></li>
                                <?php } ?>
                                
                            </ul>
                            <a href="<?php echo base_url('product-category/'.$category->slug); ?>" class="learn_btn mt-4">Learn More <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#fff"></path></svg></a>
                        </div>
                        <img src="<?php echo base_url($category->image ? $category->image:$config_logo ); ?>" alt="<?php echo $category->alt_tag ? $category->alt_tag :'';  ?>" class="cate_main" /> 
                    </div>
                    
                </div>
            </div>
            <?php } ?>
        </div> 
    </div>
</section>
<?php } ?>



<?php include("includes/inner_footer.php") ?>


<?php $this->endSection();?>