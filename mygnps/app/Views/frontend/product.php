<?php 
$this->extend('layouts/master');
$this->section('page');
use App\Models\CommonModel;
$model = new CommonModel();
?>
<?php if(!empty($fetch_category)){ ?>
<section class="inner_bnner animation_tag position-relative">
    <img src="<?php echo base_url($fetch_category->banner_image ? $fetch_category->banner_image:'');  ?>" alt="<?php echo $fetch_category->alt_tag ? $fetch_category->alt_tag:'';  ?>" class="img-fluid inner_bg" alt="" />
    <div class="custom_container">
        <div class="row">
            <div class="col-md-12">
                <div class="banner_content">
                    <h2><?php echo $fetch_category->name ? $fetch_category->name:'';  ?></h2>
                    <nav aria-label="breadcrumb" class="bread_list">
                      <ol class="breadcrumb">
                         <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li> 
                         <li class="breadcrumb-item"><a href="#"><?php echo $fetch_category->name ? $fetch_category->name:'';  ?></a></li> 
                      </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <img src="<?php echo CATALOG; ?>img/for_border.png" class="img-fluid for_border" alt="" />
</section>
<?php } ?>




<section class="products_page animation_tag section ">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            
            <div class="col-md-12">
                <div class="d-flex align-items-start pro_tabs">
                    <div class="d-block d-md-none filterBy pb-3 w-100 text-white" style="margin-bottom: -20px;background: #0072c9;padding: 15px;">
                        <h5 class="d-flex justify-content-between align-items-center mb-0"><?php echo $fetch_category->filter_name ? $fetch_category->filter_name:'';  ?> <span class="menu-toggle-drops" style=" width: 34px;"><i class="fa fa-angle-down"></i></span></h5> 
                    </div>
                    <div class="cate_list">
                  <div class="nav flex-column nav-pills " id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    
                  <?php 
                $i=1;
                foreach($all_fetch as $fetch){ 
                    if(!empty($sub_category)){
                        $class = $sub_category == $fetch->slug ? 'active' :'';
                    }else{
                    $class = $i == 1 ? 'active' :'';
                    }
                   
                ?> 
                  <button class="nav-link w-100  <?php echo $class; ?>" id="v-pills-home-tab-<?php echo $fetch->id; ?>" data-bs-toggle="pill" data-bs-target="#v-pills-home-<?php echo $fetch->id; ?>" type="button" role="tab" aria-controls="v-pills-home-<?php echo $fetch->id; ?>"
                    aria-selected="true"><?php echo $fetch->name; ?> <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 6.179A.821.821 0 0 0 1 7.82zM13.282 7.58a.82.82 0 0 0 0-1.162L8.055 1.192a.821.821 0 1 0-1.162 1.161L11.54 7l-4.647 4.647a.821.821 0 0 0 1.162 1.161zM1 7.82h11.702V6.18H1z" fill="#272727"/></svg></button>
                  <?php $i++; } ?>
                 
                  
                  </div>
                    <div class="for_product_dropdown mt-2 text-center">
                        <select id="continent">
                            <option value="">Select Continent</option>
                            <?php foreach($all_continent as $continent){ ?>
                            <option value="<?php echo $continent->id; ?>"><?php echo $continent->name; ?></option>
                            <?php } ?>
                        </select>
                        <select id="country">
                            
                        </select>
                    </div>
                    </div>
                  <div class="tab-content" id="v-pills-tabContent">
                  <?php 
                $i=1;
                foreach($all_fetch as $fetch){ 
                    if(!empty($sub_category)){
                        $class = $sub_category == $fetch->slug ? 'show active' :'';
                    }else{
                    $class = $i == 1 ? 'show active' :'';
                    }
                    $all_product = $model->all_fetch('product',array('sub_category_id'=>$fetch->id,'status'=>1),'sort_order','asc');
                ?> 
                    <div class="tab-pane fade <?php echo $class ?>" id="v-pills-home-<?php echo $fetch->id; ?>" role="tabpanel" aria-labelledby="v-pills-home-tab-<?php echo $fetch->id; ?>">
                        <div class="d-flex align-items-center justify-content-between for_title mb-3">
                            <h4><?php echo $fetch->name; ?></h4>
                            <select class="data_filter d-none" data-id="<?php echo $fetch->id; ?>">
                                <option>Sort By Latest</option>
                                <option value="asc" >A To Z </option>
                                <option value="desc">Z To A </option>
                            </select>
                        </div>
                        
                        <div class="d-flex pro_list" id="filtter_data_append_<?php echo $fetch->id; ?>">
                            <?php foreach($all_product as $product){ ?>
                            <div class="part_item">
                                <a href="<?php echo base_url('product-details/'.$product->slug); ?>">
                                    <img src="<?php echo base_url($product->thumbnail ? $product->thumbnail :$config_logo) ?>" alt="">
                                    <div class="pro_details">
                                        <h3><?php echo $product->name ? $product->name :''; ?></h3>
                                        <p><?php echo $product->short_description ? $product->short_description :''; ?></p>
                                        <span class="learn_btn">Learn More <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z" fill="#0068B4"></path>
                                            </svg></span>
                                    </div>
                                </a>
                           </div>
                           <?php } ?>

                        </div>
                        
                    </div>
                    <?php $i++; } ?>
                  </div>
                </div>
            </div>
        </div>
    </div>
</section>



<?php include("includes/inner_footer.php") ?>

<?php $this->endSection();?>