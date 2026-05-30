<?php 
$this->extend('layouts/master');
$this->section('page');
?>

    <section>
        <div class="main-banner inner-bg">
            <div class="banner-content">
                <div class="container">
                    <div class="text">
                        <h1><?php echo $fetch_menu->title ? $fetch_menu->title :''; ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h3><?=$fetch_heading->heading1;?></h3>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="team-sections">
                        <?php foreach($all_teams as $key=>$value){ ?> 
                        <div class="team-block">
                            <div class="team-image">
                                <img src="<?php echo base_url($value->photo ? $value->photo:'');  ?>" alt="team member" />
                            </div>
                            <div class="team-content">
                                <h3><?php echo $value->name ? $value->name:'';  ?> <?php echo $value->designation ? ' – '.$value->designation:'';  ?></h3>
                                 <?php echo $value->description ? $value->description:'';  ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <hr class="pt-5" />
                    <div class=" section-title">
                        <h3><?=$fetch_heading->heading2;?></h3>
                    </div>
                    <div class="team-sections">
                        <div class="team-block align-items-start">
                            <div class="team-image">
                                <img src="<?php echo base_url($fetch_heading->img2 ? $fetch_heading->img2:'');  ?>" alt="team member" />
                                <div class="mt-4">
                                    <h5>Contact Info</h5>
                                    <p><strong>Email: </strong> <?=$fetch_heading->email2;?> </p>
                                    <p><strong>Phone: </strong> <?=$fetch_heading->phone2;?> </p>
                                </div>
                            </div>
                            <div class="team-content">
                               <?=$fetch_heading->description2;?>
                                <a href="#">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <hr class="pt-5" />
                    <div class=" section-title">
                        <h3><?=$fetch_heading->heading3;?></h3>
                        <?=$fetch_heading->description3;?>
                    </div>
                    <div class=" section-title mb-0">
                        <h3><?=$fetch_heading->heading4;?></h3>
                        <?=$fetch_heading->description4;?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
     <?php include("includes/inner_footer.php") ?>
     
<?php $this->endSection();?>