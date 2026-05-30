<?php 
$this->extend('layouts/master');
$this->section('page');
?>
    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 px-0">
                    <div class="banner-section image-type">
                        <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image :''); ?>" alt="<?php echo $fetch_menu->title ? $fetch_menu->title :'';  ?>" class="img-fluid" />
                        <div class="banner-content">
                            <div class="container">
                                <div class="banner-text">
                                    <h1><?php echo $fetch_menu->title ? $fetch_menu->title :'';  ?></h1>
                                    <p><?php echo $fetch_menu->description ? $fetch_menu->description :'';  ?></p>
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
                          <p><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1 :'';  ?></p>
                        </div>
                        <div class="medium-text">
                            <p><?php echo $fetch_heading->description1 ? $fetch_heading->description1 :'';  ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 mt-4">
                    <div class="logo-section">
                        
                        <?php if(!empty($all_industries_value)){
                           foreach ($all_industries_value as $key => $value){?>
                        <div class="logo-block">
                            <img src="<?php echo base_url($value->photo ? $value->photo :''); ?>" alt="<?=$value->name;?>" class="img-fluid" />
                            <h5><?=$value->name;?></h5>
                        </div>
                        <?php } } ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space pt-0">
        <div class="container">
            <div class="row row-gap-4">
                <div class="col-md-12">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2 :'';  ?></h2>
                        <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2 :'';  ?></p>
                    </div>
                </div>
                
                
                 <?php if(!empty($all_categories)){
                       foreach ($all_categories as $key => $value){?>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="image-content-box">
                        <div class="image">
                            <img src="<?php echo base_url($value->image ? $value->image :''); ?>" alt="map" class="img-fluid" />
                        </div>
                        <div class="content">
                            <h3><?php echo $value->name ? $value->name :'';  ?></h3>
                            <p><?php echo $value->description ? $value->description :'';  ?></p>
                            <!--<a href="#" class="text-btn">Learn More</a>-->
                        </div>
                    </div>
                </div>
                <?php } } ?>
                
            </div>
        </div>
    </section>

    <section class="section-space pt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-10">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading3 ? $fetch_heading->heading3 :'';  ?></h2>
                        <p><?php echo $fetch_heading->description3 ? $fetch_heading->description3 :'';  ?></p>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="logo-section">
                        <?php if(!empty($all_clients)){
                           foreach ($all_clients as $key => $value){?>
                                <div class="logo-block">
                                    <img src="<?php echo base_url($value->photo ? $value->photo :''); ?>" alt="<?php echo $value->name ? $value->name :'';  ?>" class="img-fluid" />
                                </div>
                        <?php } } ?> 
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-12">
                    <div class="section-title">
                        <h2><?php echo $fetch_heading->heading4 ? $fetch_heading->heading4 :'';  ?></h2>
                    </div>
                </div>
            </div>
            <div class="accordion icon-accordion" id="accordionExample">
                <div class="row">
                  
                        
                      <?php if(!empty($all_industries_faq)){
                           foreach ($all_industries_faq as $key => $value){?> 
                             <div class="col-lg-6 col-12">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne<?=$key;?>" aria-expanded="true" aria-controls="collapseOne<?=$key;?>">
                                        <img src="<?php echo base_url($value->image ? $value->image :''); ?>" alt="check icon" class="img-fluid" />
                                        <?php echo $value->name ? $value->name :'';  ?>
                                    </button>
                                </h2>
                                <div id="collapseOne<?=$key;?>" class="accordion-collapse collapse <?=$key==0?'show':'';?>"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                         <?php echo $value->description ? $value->description :'';  ?>
                                    </div>
                                </div>
                            </div>
                         </div>
                      <?php  } } ?>     
                   
                    <!--<div class="col-md-6">-->

                    <!--    <div class="accordion-item">-->
                    <!--        <h2 class="accordion-header">-->
                    <!--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"-->
                    <!--                data-bs-target="#collapseThree1" aria-expanded="false"-->
                    <!--                aria-controls="collapseThree1">-->

                    <!--                <img src="assets/images/icon3.png" alt="check icon" class="img-fluid" />-->
                    <!--                Expert Team-->
                    <!--            </button>-->
                    <!--        </h2>-->
                    <!--        <div id="collapseThree1" class="accordion-collapse collapse"-->
                    <!--            data-bs-parent="#accordionExample">-->
                    <!--            <div class="accordion-body">-->
                    <!--                <strong>This is the third item’s accordion body.</strong> It is hidden by default,-->
                    <!--                until the-->
                    <!--                collapse plugin adds the appropriate classes that we use to style each element.-->
                    <!--                These-->
                    <!--                classes control the overall appearance, as well as the showing and hiding via CSS-->
                    <!--                transitions. You can modify any of this with custom CSS or overriding our default-->
                    <!--                variables.-->
                    <!--                It’s also worth noting that just about any HTML can go within the-->
                    <!--                <code>.accordion-body</code>, though the transition does limit overflow.-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--    <div class="accordion-item">-->
                    <!--        <h2 class="accordion-header">-->
                    <!--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"-->
                    <!--                data-bs-target="#collapseThree2" aria-expanded="false"-->
                    <!--                aria-controls="collapseThree2">-->

                    <!--                <img src="assets/images/icon3.png" alt="check icon" class="img-fluid" />-->
                    <!--                Timely Delivery-->
                    <!--            </button>-->
                    <!--        </h2>-->
                    <!--        <div id="collapseThree2" class="accordion-collapse collapse"-->
                    <!--            data-bs-parent="#accordionExample">-->
                    <!--            <div class="accordion-body">-->
                    <!--                <strong>This is the third item’s accordion body.</strong> It is hidden by default,-->
                    <!--                until the-->
                    <!--                collapse plugin adds the appropriate classes that we use to style each element.-->
                    <!--                These-->
                    <!--                classes control the overall appearance, as well as the showing and hiding via CSS-->
                    <!--                transitions. You can modify any of this with custom CSS or overriding our default-->
                    <!--                variables.-->
                    <!--                It’s also worth noting that just about any HTML can go within the-->
                    <!--                <code>.accordion-body</code>, though the transition does limit overflow.-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--    <div class="accordion-item">-->
                    <!--        <h2 class="accordion-header">-->
                    <!--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"-->
                    <!--                data-bs-target="#collapseThree3" aria-expanded="false"-->
                    <!--                aria-controls="collapseThree3">-->

                    <!--                <img src="assets/images/icon3.png" alt="check icon" class="img-fluid" />-->
                    <!--                Customer-First Approach-->
                    <!--            </button>-->
                    <!--        </h2>-->
                    <!--        <div id="collapseThree3" class="accordion-collapse collapse"-->
                    <!--            data-bs-parent="#accordionExample">-->
                    <!--            <div class="accordion-body">-->
                    <!--                <strong>This is the third item’s accordion body.</strong> It is hidden by default,-->
                    <!--                until the-->
                    <!--                collapse plugin adds the appropriate classes that we use to style each element.-->
                    <!--                These-->
                    <!--                classes control the overall appearance, as well as the showing and hiding via CSS-->
                    <!--                transitions. You can modify any of this with custom CSS or overriding our default-->
                    <!--                variables.-->
                    <!--                It’s also worth noting that just about any HTML can go within the-->
                    <!--                <code>.accordion-body</code>, though the transition does limit overflow.-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                </div>
            </div>

        </div>
    </section>


<?php $this->endSection();?>