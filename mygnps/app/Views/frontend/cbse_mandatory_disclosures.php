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
                        <p><?php echo $fetch_menu->description ? $fetch_menu->description :''; ?>
                        </p>
                    </div>
                </div>
                
                <?php foreach($all_categories as $value){ ?>
                <div class="col-md-12 table-section mb-5">
                    <div class="section-title">
                        <h3><?=$value->name;?></h3>
                    </div>
                    <div class="table-responsive">
                        <?=$value->description;?>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    

<?php $this->endSection();?>