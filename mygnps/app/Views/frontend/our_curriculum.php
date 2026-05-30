<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php //include("includes/inner_banner.php") ?>


    <section>
        <div class="main-banner inner">
            <div class="image">
                <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image :''); ?>" alt="banner" />
            </div>
            <div class="banner-content">
                <div class="container">
                    <div class="text">
                       <h1><?php echo $fetch_menu->title ? $fetch_menu->title :''; ?></h1>
                       <p><?php echo $fetch_menu->description ? $fetch_menu->description :''; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php if(!empty($all_curriculum)){ ?>
      <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-11 mx-auto">
                    <div class="section-title text-center">
                        <p>Our curriculum blends CBSE academic excellence with activity-based learning, encouraging
                            curiosity, creativity, and critical thinking. Rooted in Indian values and global
                            perspectives, it nurtures holistic growth, ensuring students develop strong knowledge, life
                            skills, and character for future success.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row row-gap-lg-5 row-gap-4">
              <?php foreach($all_curriculum as $key=>$value){
                  
                if ($key % 2 == 0) { ?>
                
                <div class="col-md-12">
                    <div class="row align-items-center row-gap-4">
                        <div class="col-lg-6 col-12">
                            <div class="section-image">
                                <img src="<?php echo base_url($value->image ? $value->image :''); ?>" alt="curriculum image" />
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 ps-lg-5 ps-3">
                            <div class="section-title">
                                <h3><?=$value->name;?></h3>
                                 <?=$value->description;?>
                            </div>
                        </div>
                    </div>
                </div>
                
            <?php }else{ ?> 
            
                <div class="col-md-12">
                    <div class="row align-items-center row-gap-4 reverse-content">
                        <div class="col-lg-6 col-12 pe-lg-5 pe-3">
                            <div class="section-title">
                                <h3><?=$value->name;?></h3>
                                <?=$value->description;?>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="section-image">
                                <img src="<?php echo base_url($value->image ? $value->image :''); ?>" alt="curriculum image" />
                            </div>
                        </div>
                    </div>
                </div>
            <?php } } ?>    
              
            </div>
        </div>
    </section>
    <?php } ?>   

 <?php include("includes/inner_footer.php") ?>
 
<?php $this->endSection();?>