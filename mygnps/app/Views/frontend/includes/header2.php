<?php 
use App\Models\CommonModel;
$model = new CommonModel();
$fetch_menu = $model->all_fetch('front_menu',array('status'=>1,'header'=>1,'parent_id'=>0),'sort_order','ASC');
$wconfig = websetting();
?>


<header>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-2 col-lg-4 col-6">
                <div class="logo">
                    <a href="<?php echo base_url(); ?>"><img src="<?php echo CATALOG; ?>images/logo.png" alt="Urjah Metallics Logo" /></a>
                </div>
            </div>
            <div class="col-xl-8 col-lg-3 col-1">
                <div class="navigation pe-5">
                    <nav class="navbar navbar-expand-lg">
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <?php if(is_array($fetch_menu) || is_object($fetch_menu)){
                                  foreach($fetch_menu as $key=>$menus){ 
                                    
                                ?>  
                                <li class="nav-item">
                                    <a class="nav-link <?=$key==0?'active':'';?>" aria-current="page" href="<?php   if($menus->link === "about-us") { echo '#'; } else { echo base_url($menus->link); } ?>"><?php echo $menus->name ? $menus->name:''; ?></a>
                                    <?php if($menus->link === "about-us") { ?>
                                    <ul>
                                        <li>
                                            <a href="<?php echo base_url(); ?>about-us" class="nav-link">Overview</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url(); ?>leadership" class="nav-link">Leadership</a>
                                        </li>
                                    </ul>
                                    <?php }?>
                                </li>
                                <?php } } ?>
                                
                                <li class="nav-item d-sm-none d-block">
                                    <a class="nav-link <?=$key==0?'active':'';?>" aria-current="page" href="<?=base_url('contact-us');?>">Contact Us</a>
                                </li>
                                <!--<li class="nav-item">-->
                                <!--    <a class="nav-link" href="#">Products</a>-->
                                <!--</li>-->
                                <!--<li class="nav-item">-->
                                <!--    <a class="nav-link" href="industries.php">Industries</a>-->
                                <!--</li>-->
                                <!--<li class="nav-item">-->
                                <!--    <a class="nav-link" href="#">Sustainability</a>-->
                                <!--</li>-->
                                <!--<li class="nav-item">-->
                                <!--    <a class="nav-link" href="#">Careers</a>-->
                                <!--</li>-->
                            </ul>
                            <!--<form class="d-flex" role="search">-->
                            <!--    <button class="empty-btn" type="submit"><svg width="18" height="18" viewBox="0 0 18 18"-->
                            <!--            fill="none" xmlns="http://www.w3.org/2000/svg">-->
                            <!--            <path d="M8.597 16.125a7.52 7.52 0 1 0 0-15.042 7.52 7.52 0 0 0 0 15.042Z"-->
                            <!--                stroke="#fff" />-->
                            <!--            <path d="m14.139 14.146 2.77 2.77" stroke="#fff" stroke-linecap="round" />-->
                            <!--        </svg>-->
                            <!--    </button>-->
                            <!--</form>-->
                        </div>
                    </nav>
                </div>
            </div>
            <div class="col-xl-2 col-lg-5 col-5 text-end">
                <button type="button" class="btn btn-primary menu-toggle-btn"><svg xmlns="http://www.w3.org/2000/svg" class="open-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
</svg>
<svg xmlns="http://www.w3.org/2000/svg" fill="none" class="close-icon" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
</svg>

</button>
                <a href="<?=base_url('contact-us');?>" class="btn btn-primary d-sm-inline-block d-none">Contact Us</a>
            </div>
        </div>
    </div>
</header>

    