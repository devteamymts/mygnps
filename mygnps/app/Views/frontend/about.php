<?php 
$this->extend('layouts/master');
$this->section('page');
?>

    
     <section>
        <div class="main-banner inner">
            <div class="image">
                <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image :''); ?>" alt="<?php echo $fetch_menu->title ? $fetch_menu->title :''; ?>" />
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
    
    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-12 pe-lg-5 pe-3">
                    <div class="section-title">
                        <p><?=$fetch_heading->heading1;?></p>
                        <?=$fetch_heading->description1;?>
                    </div>
                </div>
                <div class="col-lg-7 col-12">
                    <div class="row row-gap-4 counter-row">
                        <?php foreach($all_core_value as $key=>$value){ 
                        if($key < 3){ ?> 
                         <div class="col-md-4">
                            <div class="counter-box">
                                <h3><?=$value->name;?><?=$value->function_area;?></h3>
                                <div class="counter-text">
                                    <p><?=$value->description;?></p>
                                    <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="divider" />
                                </div>
                            </div>
                         </div>
                        <?php }else{ ?> 
                          <div class="col-md-6">
                            <div class="counter-box">
                                <h3><?=$value->name;?><?=$value->function_area;?></h3>
                                <div class="counter-text">
                                    <p><?=$value->description;?></p>
                                    <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="divider" />
                                </div>
                            </div>
                        </div>
                        
                        <?php  } } ?>
                        
                       
                    </div>
                </div>
            </div>
        </div>
    </section>

       <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="section-title">
                        <h2><?=$fetch_heading->short_title1;?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <h2 class="shadow-title"><?=$fetch_heading->short_description1;?></h2>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space pt-0">
        <div class="container">
            <div class="row align-items-center row-gap-4">
                <div class="col-md-6">
                    <div class="section-image">
                        <img src="<?php echo base_url($fetch_heading->img2 ? $fetch_heading->img2 :''); ?>" alt="about us image" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="section-title ps-lg-5 ps-0">
                        <h2><?=$fetch_heading->heading2;?></h2>
                        <p><?=$fetch_heading->description2;?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php if(!empty($all_experience)){ ?>
     <section class="section-space pt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h2><?=$fetch_heading->heading3;?></h2>
                        <p><?=$fetch_heading->description3;?></p>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="theme-bg py-5">
                        <div class="row row-gap-4">
                        <?php foreach($all_experience as $key => $value) { 
    $is_last = ($key === array_key_last($all_experience)); 
?>
    <div class="col-sm-3 col-6 ps-sm-5  ps-3 <?php echo !$is_last ? 'border-end border-dark' : ''; ?>">
        <div class="mission-box">
            <img src="<?php echo base_url($value->image ? $value->image : ''); ?>" alt="<?= $value->name; ?>" />
            <h3><?= $value->name; ?></h3>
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
    
    <?php if(!empty($all_infrastructure)){ ?>
    <section class="section-space theme-bg">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title text-center">
                        <h2><?=$fetch_heading->heading4;?></h2>
                        <p><?=$fetch_heading->description4;?></p>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="swiper infrastructure-slider">
                        <div class="swiper-wrapper">
                           <?php
                        //   echo "<pre>";
                        //      print_r($all_infrastructure);
                        //   echo "</pre>";
                          
                           foreach($all_infrastructure as $key=>$value){
                            
                            ?>    
                            <div class="swiper-slide">
                                <div class="infrastructure-box">
                                    <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="infrastructure" />
                                </div>
                            </div>
                            
                           <?php  } ?>
                        </div>
                        <!-- pagination -->
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php } ?>
    
    <?php if(!empty($all_facilities)){ ?>
    <section class="section-space pb-0">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h2><?=$fetch_heading->heading5;?></h2>
                        <p><?=$fetch_heading->description5;?></p>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php foreach($all_facilities as $key=>$value){ ?>
                <div class="col-lg-2 col-sm-3 col-6 border-end border-bottom">
                    <div class="facility-box">
                        <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="facility" />
                        <h3><?=$value->name;?></h3>
                    </div>
                </div>
                <?php } ?>
               
            </div>
        </div>
    </section>
    <?php } ?>
    

 <?php include("includes/inner_footer.php") ?>

<?php $this->endSection();?>