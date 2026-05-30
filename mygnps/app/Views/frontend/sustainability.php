<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php //include("includes/inner_banner.php") ?>

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 px-0">
                    <div class="banner-section image-type">
                        <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image :''); ?>" alt="<?php echo $fetch_menu->title ? $fetch_menu->title :''; ?>" class="img-fluid" />
                        <div class="banner-content">
                            <div class="container">
                                <div class="banner-text">
                                    <h1><?php echo $fetch_menu->title ? $fetch_menu->title :''; ?></h1>
                                    <p><?php echo $fetch_menu->description ? $fetch_menu->description :''; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-xl-9 col-12">
                    <div class="section-content">
                        <div class="big-text">
                          <p><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :''; ?></p>
                        </div>
                        <div class="medium-text d-sm-block d-none">
                            <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1 :''; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php if(!empty($all_categories)){ ?>
    <section class="section-space pt-0">
        <div class="container">
            <div class="row row-gap-4">
                <div class="col-md-11">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :''; ?></h2>
                        <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2 :''; ?></p>
                    </div>
                </div>
                 <?php foreach($all_categories as $value){ ?> 
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="image-content-box">
                        <div class="image">
                            <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="map" class="img-fluid" />
                        </div>
                        <div class="content">
                            <h3><?php echo $value->name ? $value->name:'';  ?></h3>
                            <p><?php echo $value->description ? $value->description:'';  ?></p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
<?php } ?>

<?php if(!empty($all_project)){ ?>
    <section class="section-space pt-0">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-6 col-lg-8">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading3 ? $fetch_heading->heading3 :''; ?></h2>
                        <p><?php echo $fetch_heading->description3 ? $fetch_heading->description3 :''; ?></p>
                    </div>
                </div>
                <?php foreach($all_project as $key=>$value){ if($key == 0){ ?>  
                <div class="col-md-4 d-lg-block d-none">
                    <div class="goal-block">
                        <div class="icon-title">
                            <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="sdg" class="img-fluid" />
                            <h4><?php echo $value->name ? $value->name:'';  ?></h4>
                        </div>
                        <div class="content">
                             <p><?php echo $value->description ? $value->description:'';  ?></p>
                        </div>
                    </div>
                </div>
               <?php } } ?> 
            </div>
            <div class="row row-gap-4">
                 <?php foreach($all_project as $key=>$value){ if($key == 0){ ?>  
                <div class="col-lg-4 col-sm-6 col-12 d-lg-none d-block">
                    <div class="goal-block">
                        <div class="icon-title">
                            <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="sdg" class="img-fluid" />
                            <h4><?php echo $value->name ? $value->name:'';  ?></h4>
                        </div>
                        <div class="content">
                             <p><?php echo $value->description ? $value->description:'';  ?></p>
                        </div>
                    </div>
                </div>
               <?php } } ?> 
                 <?php foreach($all_project as $key=>$value){ if($key > 0){ ?>  
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="goal-block">
                        <div class="icon-title">
                            <img src="<?php echo base_url($value->image ? $value->image:'');  ?>" alt="sdg" class="img-fluid" />
                             <h4><?php echo $value->name ? $value->name:'';  ?></h4>
                        </div>
                        <div class="content">
                            <p><?php echo $value->description ? $value->description:'';  ?></p>
                        </div>
                    </div>
                </div>
           <?php } } ?> 
               
            </div>
        </div>
    </section>
<?php } ?>


    <section class="section-space pt-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading4 ? $fetch_heading->heading4 :''; ?></h2>
                        <p><?php echo $fetch_heading->description4 ? $fetch_heading->description4 :''; ?></p>
                    </div>
                </div>
                <div class="col-lg-6 col-12 ps-lg-5 ps-2 mt-lg-0 mt-4">
                    <div class="section-image">
                        <img src="<?php echo base_url($fetch_heading->img4 ? $fetch_heading->img4:'');  ?>" alt="map" class="img-fluid" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    


<?php $this->endSection();?>