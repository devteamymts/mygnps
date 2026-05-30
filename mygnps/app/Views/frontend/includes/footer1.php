<?php 
use App\Models\CommonModel;
$model = new CommonModel();
$fetch_footer_menu = $model->all_fetch('front_menu',array('status'=>1,'footer'=>1),'sort_order_footer','ASC');
$fetch_footer_category = $model->all_fetch('product_category',array('status'=>1),'sort_order','ASC');
$wconfig = websetting();
?>


<footer>
  <div class="custom_container">
    <div class="row " data-cues="slideInUp">
      <div class="col-md-12">
        <div class="footer_conten_first d-flex mb-5 justify-content-between align-items-end">
          <a href="#" class="d-block">
            <?php if($wconfig['config_footer_logo']){ ?>
        <img src="<?php echo base_url($wconfig['config_footer_logo']); ?>" class="custom-logo"/>
        <?php  } ?>
          </a>
          <div>
            <h4>Newsletter</h4>
              <form class="d-flex gap-2 newsletter" id="subscribe_form">
                <input class="form-control" type="text" placeholder="Email address" id="subscribe_email" name="email">
                <button class=" btn_carus" type="button" id="subscribe_btn">Subscribe</button>
              </form>
          </div>
        </div>
          
      </div>
      <div class="col-md-4">
        <div class="footer_conten">
        <?php if($wconfig['config_footer_note']){ ?>
          <p><?php echo $wconfig['config_footer_note']; ?></p>
          <?php  } ?>
          <div class="d-flex gap-2 ">
            <a href="#" class="w-100 btn_carus">Call: <?php echo $wconfig['config_telephone']; ?></a>
            <a href="#" class="w-100  btn_carus">Mail: <?php echo $wconfig['config_email']; ?></a>
          </div>
          <h4>Follow us on</h4>
          <div class="social-links footer-socials  align-items-center d-flex gap-3 flex-wrap">
          <?php 
                  if($wconfig['config_twitter']){ 
                  ?>
            <a href="<?php echo $wconfig['config_twitter']; ?>" target="_blank" class="twitter">
              <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14.711" cy="15.086" r="14.711" fill="#F3F3F3"/><path d="m15.24 12.707 1.323-1.798c.735-1 1.486-1.982 2.195-3.006.255-.368.517-.49.9-.463.517.037 1.037.008 1.555.008h.243l-5.127 6.975 6.032 9.49h-.96q-1.824.002-3.648-.006a.25.25 0 0 1-.106-.035.3.3 0 0 1-.086-.082 1305 1305 0 0 1-3.069-4.768c-.181-.282-.364-.564-.556-.86-.221.299-.438.59-.653.884l-3.04 4.136c-.157.213-.314.43-.476.64a.2.2 0 0 1-.134.087c-.737.006-1.475.004-2.213.003-.008 0-.016-.01-.044-.025l5.462-7.432-5.776-8.99c.063-.007.1-.014.136-.014q2.295 0 4.59-.006c.104 0 .15.066.201.146l2.538 3.996zM9.802 9.029c.035.064.052.099.073.13l2.704 4.206 5.636 8.762a.25.25 0 0 0 .181.107c.34.01.678.006 1.017.006.046 0 .091-.006.155-.01-.025-.048-.035-.068-.046-.086l-1.656-2.608-5.08-7.992q-.752-1.185-1.506-2.365c-.04-.064-.11-.142-.167-.142-.428-.014-.856-.008-1.311-.008" fill="#0068B4"/></svg>
            </a>
            <?php } ?>
                            <?php 
                  if($wconfig['config_instagram']){ 
                  ?>
            <a href="<?php echo $wconfig['config_instagram']; ?>" target="_blank" class="insta">
              <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14.904" cy="15.086" r="14.711" fill="#F3F3F3"/><path d="M23.107 11.871a6.4 6.4 0 0 0-.403-2.106 4.46 4.46 0 0 0-2.543-2.553 6.4 6.4 0 0 0-2.107-.401c-.93-.045-1.226-.055-3.584-.055s-2.654.01-3.581.05a6.3 6.3 0 0 0-2.107.406A4.2 4.2 0 0 0 7.24 8.215a4.3 4.3 0 0 0-1.001 1.54 6.4 6.4 0 0 0-.404 2.113c-.043.932-.053 1.227-.053 3.59s.01 2.658.046 3.585c.015.722.153 1.436.408 2.111A4.46 4.46 0 0 0 8.778 23.7c.675.253 1.388.39 2.108.405.926.04 1.222.05 3.58.05s2.654-.01 3.58-.05a6.3 6.3 0 0 0 2.108-.405 4.44 4.44 0 0 0 2.542-2.546c.253-.676.39-1.39.405-2.11.04-.93.05-1.225.05-3.587s0-2.658-.043-3.587zm-1.564 7.104a4.8 4.8 0 0 1-.299 1.615 2.9 2.9 0 0 1-1.65 1.652 4.8 4.8 0 0 1-1.612.299c-.916.041-1.191.051-3.51.051s-2.596-.01-3.509-.051a4.8 4.8 0 0 1-1.612-.3 2.7 2.7 0 0 1-1.002-.648 2.7 2.7 0 0 1-.648-1.003 4.8 4.8 0 0 1-.294-1.615c-.041-.912-.051-1.186-.051-3.51 0-2.326.01-2.6.05-3.512a4.8 4.8 0 0 1 .3-1.614c.137-.38.36-.723.651-1.003.282-.29.624-.51 1.002-.65a4.8 4.8 0 0 1 1.613-.299c.912-.04 1.187-.05 3.506-.05s2.597.01 3.51.05a4.8 4.8 0 0 1 1.612.3c.378.137.72.36 1.001.649.288.281.51.624.649 1.002a4.8 4.8 0 0 1 .293 1.615c.037.912.05 1.186.05 3.511s-.01 2.593-.05 3.512z" fill="#0068B4"/><path d="M14.47 10.987a4.46 4.46 0 0 0-4.122 2.758 4.47 4.47 0 0 0 .967 4.87 4.46 4.46 0 0 0 4.863.968 4.46 4.46 0 0 0 2.754-4.128 4.47 4.47 0 0 0-1.307-3.159 4.46 4.46 0 0 0-3.155-1.309m0 7.37a2.89 2.89 0 0 1-2.675-1.79 2.904 2.904 0 0 1 2.11-3.954 2.89 2.89 0 0 1 2.973 1.233 2.9 2.9 0 0 1-.36 3.662 2.9 2.9 0 0 1-2.048.849m5.682-7.547a1.044 1.044 0 0 1-1.245 1.024 1.04 1.04 0 0 1-.76-1.422 1.042 1.042 0 0 1 2.005.399" fill="#0068B4"/></svg>
            </a>
            <?php } ?>
                            <?php 
                  if($wconfig['config_facebook']){ 
                  ?>
            <a href="<?php echo $wconfig['config_facebook']; ?>" target="_blank" class="facebook">
              <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="15.096" cy="15.086" r="14.711" fill="#F3F3F3"/><path d="M17.497 9.192h1.718V6.384a24 24 0 0 0-2.504-.124c-2.478 0-4.175 1.462-4.175 4.149v2.473H9.8v3.138h2.736v7.894h3.353V16.02h2.624l.417-3.138h-3.042V10.72c0-.904.26-1.528 1.609-1.528" fill="#0068B4"/></svg>
            </a>
            <?php } ?>
                            <?php 
                  if($wconfig['config_youtube']){ 
                  ?>
            <a href="<?php echo $wconfig['config_youtube']; ?>" target="_blank" class="youtube">
              <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="15.288" cy="15.086" r="14.711" fill="#F3F3F3"/><path d="M24.132 11.367a2.16 2.16 0 0 0-1.519-1.521c-1.348-.37-6.743-.37-6.743-.37a52 52 0 0 0-6.743.356 2.2 2.2 0 0 0-1.519 1.535 23 23 0 0 0-.355 4.151c-.009 1.392.11 2.782.355 4.152a2.16 2.16 0 0 0 1.52 1.521c1.362.37 6.743.37 6.743.37a52 52 0 0 0 6.744-.357 2.16 2.16 0 0 0 1.517-1.52c.245-1.37.364-2.76.356-4.151a21.7 21.7 0 0 0-.356-4.166" fill="#0068B4"/><path d="m14.152 18.106 4.486-2.588-4.486-2.588z" fill="#fff"/></svg>
            </a>
            <?php } ?>
                            <?php 
                  if($wconfig['config_linkedin']){ 
                  ?>
            <a href="<?php echo $wconfig['config_linkedin']; ?>" target="_blank" class="linkedin">
              <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#a)" fill="#0068B4"><path d="M11.145 14.355v-2.527c0-.92.03-1.843-.027-2.76s-.624-1.479-1.424-1.532c-1.118-.076-1.847.37-2.081 1.306q-.107.438-.108.89c-.011 1.356 0 2.712 0 4.07v.567H4.728V5.057c.802 0 1.61-.008 2.42.016.073 0 .186.2.201.32q.027.37.01.74c.679-.37 1.314-.88 2.035-1.08 2.377-.662 4.3.736 4.593 3.24q.025.327.013.653v5.409zm-8.093.019H.206v-.495c0-2.765.008-5.525-.008-8.293 0-.402.094-.562.524-.544.765.035 1.53.01 2.33.01zM3.3 2.06a1.65 1.65 0 0 1-1.042 1.514c-.202.08-.418.118-.635.113-.91-.03-1.656-.813-1.622-1.7a1.65 1.65 0 0 1 1.06-1.5c.203-.077.418-.113.635-.107a1.61 1.61 0 0 1 1.501 1.043c.077.203.112.42.103.637"/></g><defs><clipPath id="a"><path fill="#fff" d="M0 .375h14v14H0z"/></clipPath></defs></svg>
            </a>
            <?php } ?>

          </div>
        </div>
      </div>
        <div class="col-md-8">
          <div class="d-flex  footer_menu">
          <?php if(!empty($fetch_footer_menu)){ ?>
            <div class="footer_item">
              <h4>Company</h4>
              <ul>
              <?php foreach ($fetch_footer_menu as $footer_menu) {
                  ?>
                <li>
                  <a href="<?php echo base_url($footer_menu->link); ?>"><?php echo $footer_menu->name; ?></a>
                </li>
              <?php } ?>
                
              </ul>
            </div>
            <?php } ?>
            <?php if(!empty($fetch_footer_category)){ ?>
            <div class="footer_item">
              <h4>Product Categories</h4>
              <ul>
                <?php foreach ($fetch_footer_category as $footer_category) {
                  ?>
                <li>
                  <a href="<?php echo base_url('product-category/'.$footer_category->slug); ?>"><?php echo $footer_category->name; ?></a>
                </li>
              <?php } ?>
              </ul>
            </div>
            <?php } ?>
            <?php 
                  if($wconfig['config_address']){ 
                    $address = explode('@',$wconfig['config_address']);
                  ?>
            <div class="footer_item">
                <h4>Address</h4>
                <p><strong>Corporate Office</strong><br>
                <?php echo $address[0]; ?></p><br>
                <p><strong>Manufacturing Plant</strong><br>
                <?php echo $address[1]; ?></p>
            </div>
            <?php } ?>

          </div>
        </div>
    </div>
  </div>
<div class="footer-bottom-bar ">
  <div class="custom_container ">
    <div class="row ">
      <div class="col-md-8">
        <div class=" d-inline-flex  w-100">
        <?php if($wconfig['config_copywrite']){ ?>
          <p class="copy"><?php echo $wconfig['config_copywrite']; ?></p>
          <?php } ?>
          <ul>
            <li><a href="<?php echo base_url('privacy-policy'); ?>">Privacy Policy</a>
            </li>
            <li>
              <a href="#">Sitemap</a>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-md-4">
        <div class="credit-text text-md-end">Designed by <a href="https://cyberworx.in" target="_blank">Cyberworx</a>
        </div>
      </div>
    </div>
  </div>
</div>
</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-migrate/3.4.1/jquery-migrate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.min.js"></script>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/2.1.3/TweenMax.min.js"></script>-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.3.3/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.3.3/ScrollTrigger.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/lightgallery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/plugins/thumbnail/lg-thumbnail.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/plugins/zoom/lg-zoom.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.1/ScrollMagic.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.1/plugins/animation.gsap.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery.marquee@1.6.0/jquery.marquee.min.js"></script>
<!--<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>-->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script src="<?php echo base_url(CATALOG.'js/main.js'); ?>"></script>
<script src="<?php echo base_url(CATALOG); ?>/js/toastr.min.js"></script>
<script src="<?php echo base_url(CATALOG.'js/common.js'); ?>"></script>
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>