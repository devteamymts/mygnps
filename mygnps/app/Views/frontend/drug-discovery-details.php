<?php 
$this->extend('layouts/master');
$this->section('page');
?>

<?php if(!empty($drug_discovery)){ ?>
<section class="inner_bnner animation_tag position-relative news_detil blog_detail">
    <img class="img-fluid inner_bg" src="<?php echo base_url($drug_discovery->image ? $drug_discovery->image :''); ?>" alt="<?php echo $drug_discovery->alt_tag ? $drug_discovery->alt_tag :''; ?>"/>
    <div class="custom_container">
        <div class="row">
            <div class="col-md-12">
                <div class="banner_content ">
                    <h2><?php echo $drug_discovery->name ?  $drug_discovery->name :''; ?></h2>
                </div>
            </div>
        </div>
    </div>
    <img src="<?php echo CATALOG.'img/for_border.png'; ?>" class="img-fluid for_border" alt="" />

</section>
<?php } ?>

<?php if(!empty($drug_discovery)){ ?>
<section class="event_page animation_tag section pt-2">
    <div class="custom_container">
        <div class="row" data-cues="slideInUp">
            <div class="col-md-12 ">
                <div class="event_detail">
                <?php echo $drug_discovery->description ?  $drug_discovery->description :''; ?>
                </div>
                
            </div>
        </div>
    </div>  
</section>
<?php } ?>

<?php include("includes/inner_footer.php") ?>

<?php $this->endSection();?>
