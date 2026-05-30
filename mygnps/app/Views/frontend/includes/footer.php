<?php 
use App\Models\CommonModel;
$model = new CommonModel();
$fetch_footer_menu = $model->all_fetch('front_menu',array('status'=>1,'footer'=>1),'sort_order_footer','ASC');
$fetch_footer_menu2 = $model->all_fetch('front_menu',array('status'=>1,'footer'=>1,'position'=>2),'sort_order_footer','ASC');

$wconfig = websetting();
?>

<footer>
    <div class="container">
        <div class="row row-gap-4">
            <div class="col-md-4 border-end pe-5">
                <div class="logo mb-4">
                    <a href="<?=base_url();?>">
                        <?php if($wconfig['config_footer_logo']){ ?>
                            <img src="<?php echo base_url($wconfig['config_footer_logo']); ?>" class="custom-logo"/>
                        <?php  } ?>
                    </a>
                </div>
                <ul class="contact-fields">
                    <?php   if($wconfig['config_address']){ ?>
                    <li>
                        <svg width="19" height="24" viewBox="0 0 19 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15 18c1.245.424 2 .982 2 1.593C17 20.923 13.418 22 9 22s-8-1.078-8-2.407c0-.611.755-1.169 2-1.593m9-8.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0"
                                stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M9 2c4.059 0 7.5 3.428 7.5 7.587 0 4.225-3.497 7.19-6.727 9.206a1.55 1.55 0 0 1-1.546 0C5.003 16.757 1.5 13.827 1.5 9.587 1.5 5.428 4.941 2 9 2"
                                stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <?php echo $wconfig['config_address']; ?>
                    </li>
                    <?php } ?>
                    <?php   if($wconfig['config_telephone']){ ?>
                    <li>
                        <svg width="21" height="24" viewBox="0 0 21 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#a)">
                                <path
                                    d="m7.659 5.712-.403-.906c-.263-.592-.395-.888-.592-1.115a2 2 0 0 0-.928-.603C5.449 3 5.125 3 4.476 3c-.948 0-1.422 0-1.82.182a2.12 2.12 0 0 0-1.061 1.169c-.143.413-.102.838-.02 1.689q1.31 13.575 14.886 14.885c.85.082 1.275.123 1.689-.02.51-.19.93-.57 1.168-1.06.182-.399.182-.873.182-1.821 0-.649 0-.973-.088-1.26a2 2 0 0 0-.603-.928c-.226-.197-.523-.328-1.115-.592l-.906-.402c-.642-.285-.962-.428-1.288-.459a2 2 0 0 0-.92.128c-.304.119-.573.343-1.113.793-.537.447-.805.67-1.133.79a2.16 2.16 0 0 1-.981.101c-.346-.05-.61-.192-1.14-.475-1.645-.88-2.553-1.787-3.433-3.433-.283-.53-.424-.794-.475-1.14a2.16 2.16 0 0 1 .1-.98c.12-.329.344-.597.79-1.134.45-.54.676-.809.794-1.114.114-.292.158-.607.128-.919-.03-.325-.173-.646-.46-1.288"
                                    stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="a">
                                    <path fill="#fff" d="M0 0h21v24H0z" />
                                </clipPath>
                            </defs>
                        </svg>
                        <a href="tel:<?php echo $wconfig['config_telephone']; ?>"><?php echo $wconfig['config_telephone']; ?></a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-md-8 ps-sm-5 ps-3">
                <div class="row align-items-center row-gap-4">
                    <div class="col-md-7 ps-lg-5 ps-3">
                        <div class="footer-widget">
                            <h4>Quick Links</h4>
                            <ul>
                            <?php foreach ($fetch_footer_menu as $footer_menu) { ?>
                              <li><a href="<?php echo base_url($footer_menu->link); ?>"><?php echo $footer_menu->name; ?></a></li>
                            <?php } ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="footer-widget">
                            <h4>Follow us</h4>
                            <div class="social-links">
                               <?php if($wconfig['config_facebook']){ ?>  
                                <a href="<?php echo $wconfig['config_facebook']; ?>">
                                    <svg width="23" height="23" viewBox="0 0 23 23" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M11.3684 0C5.09053 0 0 5.09053 0 11.3684C0 17.04 4.14947 21.7453 9.58737 22.5979V14.6589H6.70105V11.3684H9.58737V8.86737C9.58737 6.01895 11.28 4.44632 13.8821 4.44632C15.1263 4.44632 16.4274 4.67368 16.4274 4.67368V7.47158H14.9937C13.5789 7.47158 13.1432 8.34947 13.1432 9.24632V11.3747H16.2947L15.7895 14.6653H13.1432V22.6105C18.5747 21.7579 22.7305 17.0526 22.7305 11.3811C22.7368 5.09053 17.6463 0 11.3684 0Z"
                                            fill="white" />
                                    </svg>
                                </a>
                               <?php } ?>
                               <?php if($wconfig['config_instagram']){  ?>
                                <a href="<?php echo $wconfig['config_instagram']; ?>">
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10.706 8.249h-.07a2.3 2.3 0 0 0-1.604.663 2.52 2.52 0 0 0-.764 1.806 2.466 2.466 0 0 0 2.463 2.463c1.358 0 2.438-1.092 2.463-2.488.012-.493-.082-1.194-.569-1.718-.423-.449-1.086-.701-1.926-.726z"
                                            fill="#fff" />
                                        <path
                                            d="M13.958 4.194H7.516a3.116 3.116 0 0 0-3.114 3.114v6.871a3.116 3.116 0 0 0 3.114 3.114h6.436a3.116 3.116 0 0 0 3.114-3.114V7.301a3.116 3.116 0 0 0-3.114-3.113zm1.396 6.55a4.7 4.7 0 0 1-1.364 3.233 4.56 4.56 0 0 1-3.253 1.358 4.623 4.623 0 0 1-4.617-4.617c0-1.25.518-2.476 1.415-3.347a4.44 4.44 0 0 1 3.234-1.27c1.42.044 2.608.524 3.43 1.402.782.834 1.18 1.952 1.149 3.234zM15.1 7.332a.99.99 0 0 1-.991-.992.99.99 0 0 1 .991-.991.99.99 0 0 1 .992.991.99.99 0 0 1-.992.992"
                                            fill="#fff" />
                                        <path
                                            d="M16.8 0H4.674C2.09 0 0 2.103 0 4.693v12.044a4.68 4.68 0 0 0 4.674 4.693H16.8c2.583 0 4.674-2.104 4.674-4.693V4.693A4.68 4.68 0 0 0 16.8 0m2.021 14.173a4.876 4.876 0 0 1-4.87 4.87H7.517a4.876 4.876 0 0 1-4.87-4.87V7.3a4.876 4.876 0 0 1 4.87-4.87h6.436a4.876 4.876 0 0 1 4.87 4.87z"
                                            fill="#fff" />
                                    </svg>
                                </a>
                                <?php } ?>
                                <?php if($wconfig['config_linkedin']){  ?>
                                <a href="<?php echo $wconfig['config_linkedin']; ?>">
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M1.535 0h18.404c.846 0 1.535.688 1.535 1.535v18.404c0 .846-.689 1.535-1.535 1.535H1.535A1.536 1.536 0 0 1 0 19.939V1.535C0 .688.688 0 1.535 0m2.084 6.063a1.79 1.79 0 1 0-.43-2.495 1.77 1.77 0 0 0-.202 1.68c.127.329.348.613.638.815zM15.34 18.411h3.07l-.045-6.38c0-3.138-1.932-4.092-3.745-4.092a4.14 4.14 0 0 0-3.373 1.667v-1.42H8.18V18.41h3.07v-5.115a2.36 2.36 0 0 1 2.121-2.577c.032 0 .057 0 .089-.006 1.13 0 1.882.84 1.882 2.494zM3.07 8.179V18.41h3.07V8.18z"
                                            fill="#fff" />
                                    </svg>
                                </a>
                              
                                 <?php } ?>
                                <?php if($wconfig['config_youtube']){  ?>
                                <a href="<?php echo $wconfig['config_youtube']; ?>">
                                    <svg width="24" height="17" viewBox="0 0 24 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M23.477 2.59A2.97 2.97 0 0 0 21.361.487C19.486 0 11.99 0 11.99 0S4.63-.03 2.755.455C1.72.727.728 1.567.456 2.59-.049 4.447.001 8.306.001 8.306s-.044 3.852.455 5.716c.272 1.023 1.282 1.856 2.3 2.134 1.875.506 9.233.455 9.233.455s7.358.031 9.234-.455c1.035-.271 1.995-1.111 2.267-2.134.505-1.845.505-5.716.505-5.716s-.012-3.853-.518-5.716M9.69 11.994V4.617l5.987 3.689z"
                                            fill="#fff" />
                                    </svg>
                                </a>
                                 <?php } ?> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-sm-start text-center">
                            <p><?php echo $wconfig['config_copywrite']; ?></p>
                        </div>
                        <div class="col-md-6 text-sm-end text-center">
                            <p>Designed by <a href="https://www.cyberworx.in" target="_blank">CyberWorx</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php if(!empty($wconfig['whatsapp_number'])){ ?>
<a href="https://wa.me/<?=$wconfig['whatsapp_number'];?>" class="whatsapp-btn" target="_blank" aria-label="WhatsApp Chat">
    <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
            d="M30 60c16.569 0 30-13.431 30-30C60 13.432 46.569 0 30 0 13.432 0 0 13.432 0 30c0 16.569 13.432 30 30 30"
            fill="#27d045" />
        <path
            d="M30.25 44.25c8.008 0 14.5-6.491 14.5-14.5 0-8.008-6.492-14.5-14.5-14.5s-14.5 6.492-14.5 14.5c0 8.009 6.492 14.5 14.5 14.5Z"
            stroke="#fff" stroke-width="2.917" />
        <path d="m17 38-2.3 8.15 8.45-2.35.45-2.6-5.5 1.75 1.45-5.25z" fill="#fff" />
        <path d="M18 43c0-.05 1.75-5.85 1.75-5.85l4.2 3.95z" fill="#27d045" />
        <path
            d="M23.984 22.567a4.7 4.7 0 0 0-1.95 3.05c-.25 1.95.95 3.95.95 3.95a25.4 25.4 0 0 0 4.3 4.9 15.1 15.1 0 0 0 4.8 2.55 5.7 5.7 0 0 0 3.2.3 4.6 4.6 0 0 0 2.4-1.6q.215-.533.3-1.1c.057-.331.057-.67 0-1-.05-.35-3.65-2-4-1.9s-.65.75-1.05 1.3-.55.8-.95.8-2.15-.7-3.8-2.2a7.94 7.94 0 0 1-2.15-3s.3-.35.7-.9c.311-.341.535-.753.65-1.2 0-.25-1.4-3.8-1.75-3.95a6 6 0 0 0-1.65 0"
            fill="#fff" />
    </svg>
</a>
<?php } ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js"
    integrity="sha512-nKXmKvJyiGQy343jatQlzDprflyB5c+tKCzGP3Uq67v+lmzfnZUi/ZT+fc6ITZfSC5HhaBKUIvr/nTLCV+7F+Q=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js"
    integrity="sha384-GNFwBvfVxBkLMJpYMOABq3c+d3KnQxudP/mGPkzpZSTYykLBNsZEnG2D9G/X/+7D" crossorigin="anonymous" async>
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"
    integrity="sha512-Ysw1DcK1P+uYLqprEAzNQJP+J4hTx4t/3X2nbVwszao8wD+9afLjBQYjz7Uk4ADP+Er++mJoScI42ueGtQOzEA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  
<script src="<?php echo base_url(CATALOG.'js/app.js'); ?>"></script>
<script src="<?php echo base_url(CATALOG); ?>/js/toastr.min.js"></script>
<script src="<?php echo base_url(CATALOG.'js/common.js'); ?>"></script>


</body>
</html>