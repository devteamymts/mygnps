<?php 
$this->extend('layouts/master');
$this->section('page');
?>
<?php include("includes/inner_banner.php") ?>

<?php if(!empty($fetch_data)){ ?>
<section class=" animation_tag position-relative section">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 ">
                <div class="title ">
               <?php echo $fetch_data->description ? $fetch_data->description :'';  ?>
                </div>
            </div> 
        </div>
        </div>
        </section>
<?php } ?>



<?php include("includes/inner_footer.php") ?>

<?php $this->endSection();?>