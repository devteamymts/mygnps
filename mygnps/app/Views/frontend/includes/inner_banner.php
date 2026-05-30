<?php
if(!empty($fetch_menu)){
?>
<section class="inner_bnner animation_tag position-relative">
    <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image:'' ); ?>" class="img-fluid inner_bg" alt="" />
    <div class="custom_container">
        <div class="row">
            <div class="col-md-12">
                <div class="banner_content">
                    <h2><?php echo $fetch_menu->title ? $fetch_menu->title:'';  ?></h2>
                    <nav aria-label="breadcrumb" class="bread_list">
                      <ol class="breadcrumb">
                         <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li> 
                         <li class="breadcrumb-item"><a href="#"><?php echo $fetch_menu->title ? $fetch_menu->title:'';  ?></a></li> 
                      </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <img src="<?php echo CATALOG.'img/for_border.png'; ?>" class="img-fluid for_border" alt="" />
</section>
<?php } ?>