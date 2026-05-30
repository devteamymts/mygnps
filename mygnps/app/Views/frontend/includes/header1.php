<?php 
use App\Models\CommonModel;
$model = new CommonModel();
$fetch_menu = $model->all_fetch('front_menu',array('status'=>1,'header'=>1,'parent_id'=>0),'sort_order','ASC');
$wconfig = websetting();
?>
<header>
    <div class="custom_container">
        <div class="row ">
            <div class="align-items-center col-md-12 d-flex justify-content-between">
                <div class="logo">
                    <a href="<?php echo base_url(); ?>">
                        <img src="<?php echo CATALOG; ?>img/logo.png" class="custom-logo" alt="">
                    </a>   
                </div>
	            <ul class="menu">
                <?php if(is_array($fetch_menu) || is_object($fetch_menu)){
                        foreach($fetch_menu as $menus){ 
                          $fetch_sub_menu =  $model->all_fetch('front_menu',array('status'=>1,'header'=>1,'parent_id'=>$menus->id),"sort_order",'ASC');
                            if(count($fetch_sub_menu) >= 1){
                    ?>
					<li class="dropdown_menu"><a href="<?php echo base_url($menus->link); ?>" ><?php echo $menus->name ? $menus->name:''; ?></a>
					    <div class="sub-menu">
                          <div class="right_side">
                                <ul class="menu">
                                    <?php foreach($fetch_sub_menu as $sub_menu){
                                    $fetch_sub_sub_menu =  $model->all_fetch('front_menu',array('status'=>1,'header'=>1,'parent_id'=>$sub_menu->id),"sort_order",'ASC');
                                    ?>
                                     <li class="dropdown_menu2"><a href="<?php echo base_url($sub_menu->link); ?>"><?php echo $sub_menu->name ? $sub_menu->name:''; ?></a>
                                     <?php if(count($fetch_sub_sub_menu) >= 1){ ?>
                                     <div class="sub-menu2">
                                        <ul class="menu2">
                                            <?php foreach($fetch_sub_sub_menu as $sub_sub_menu){ ?>
                                             <li class="dropdown_menu"><a href="<?php echo base_url($sub_sub_menu->link); ?>"><?php echo $sub_sub_menu->name ? $sub_sub_menu->name:''; ?></a></li>
                                             <?php } ?>
                                            
                                            
                                        </ul>
                                       </div>
                                       <?php } ?>
                           
                           
                                      </li>
                                      <?php } ?>
                                    
                                </ul>
                              </div>
                           </div>
					</li>
					<?php } else{ ?>
						<li><a href="<?php echo base_url($menus->link); ?>" ><?php echo $menus->name ? $menus->name:''; ?></a></li>
                    <?php } } } ?>
					
					<li><a href="<?php echo base_url('contact-us'); ?>" class="btn_carus ">Get in Touch</a></li>
					
				</ul> 
				<div class="d-block d-md-none search_icon ms-auto">
				    <svg width="25" height="25" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.333 11.667A5.333 5.333 0 1 0 6.333 1a5.333 5.333 0 0 0 0 10.667M13 13l-2.9-2.9" stroke="#535353" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</div>
				<div class="d-block d-md-none web_icon ms-4">
				    <svg width="30" height="30" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3.512 15h4.66A26 26 0 0 1 8 12c0-1.044.06-2.052.172-3h-4.66A9 9 0 0 0 3 12c0 1.052.18 2.062.512 3m.424 1a9.02 9.02 0 0 0 6.092 4.783c-.78-1.06-1.376-2.746-1.714-4.783zm16.552-1A9 9 0 0 0 21 12c0-1.052-.18-2.062-.512-3h-4.66c.113.948.172 1.956.172 3s-.06 2.052-.172 3zm-.424 1h-4.378c-.338 2.037-.935 3.723-1.714 4.783A9.02 9.02 0 0 0 20.064 16m-10.88-1h5.632c.118-.938.184-1.947.184-3s-.066-2.062-.184-3H9.184A24 24 0 0 0 9 12c0 1.053.066 2.062.184 3m.151 1c.522 2.968 1.583 5 2.665 5s2.143-2.032 2.665-5zm-5.4-8h4.379c.338-2.037.935-3.723 1.714-4.783A9.02 9.02 0 0 0 3.936 8m16.13 0a9.02 9.02 0 0 0-6.093-4.783c.78 1.06 1.376 2.746 1.714 4.783zM9.334 8h5.33C14.143 5.032 13.082 3 12 3S9.857 5.032 9.335 8M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10"/></svg>
				</div>
                <div class="side_bar" id="side_bar">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            
        </div>
    </div>
</header>

<a href="https://wa.me/9896070903" target="_blank" class="whatsapp">
    <img alt="" src="<?php echo CATALOG; ?>img/WhatsApp_icon.webp"></a>
    