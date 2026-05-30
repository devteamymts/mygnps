<?php
$wconfig = websetting();
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?php echo $metaTitle; ?></title>
<link rel="icon" type="image/x-icon" href="<?php echo base_url($wconfig['config_favicon']); ?>">
<base href="<?php echo base_url(); ?>/" id="base" data-base="<?php echo base_url(); ?>/">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="img/png" sizes="80x80" href="img/favicon.png"> 
  





 
<?php if (!empty($metaDescription)): ?>
<meta name="description" content="<?php echo $metaDescription; ?>">	
<?php endif ?>
<?php if (!empty($metaKeyword)): ?>
<meta name="keywords" content="<?php echo $metaKeyword; ?>">
<?php endif ?>
<meta name="author" content="<?php echo $wconfig['config_name']; ?>">

<?php 
if (!empty($meta)) {?>
<!-- facebook -->
<meta property="og:title" content="<?php echo $meta->metaTitle; ?>">
<meta property="og:description" content="<?php echo strip_tags($meta->metaDescription); ?>">
<meta property="og:image" content="<?php echo $meta->image?base_url($meta->image):base_url(); ?>">
<meta property="og:url" content="<?php echo current_url(); ?>">

<!-- twitter -->
<meta name="twitter:title" content="<?php echo $meta->metaTitle; ?>">
<meta name="twitter:description" content="<?php echo strip_tags($meta->metaDescription); ?>">
<meta name="twitter:image" content="<?php echo $meta->image?base_url($meta->image):base_url(); ?>">
<meta name="twitter:card" content="<?php echo current_url(); ?>">
<?php } ?>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css"
    integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css"
    integrity="sha512-rd0qOHVMOcez6pLWPVFIv7EfSdGKLt+eafXh4RO/12Fgr41hDQxfGvoi1Vy55QIVcQEujUE1LQrATCLl2Fs+ag=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Guntur:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="<?php echo base_url(CATALOG); ?>/css/app.css" />
<link rel="stylesheet" href="<?php echo base_url(CATALOG); ?>/css/responsive.css" />
<link rel="stylesheet" href="<?php echo base_url(CATALOG); ?>/css/toastr.css" />
</head>


<body >

<?php echo $this->include('frontend/includes/header'); ?>

  
<?= $this->renderSection('page'); ?>


<?php echo $this->include('frontend/includes/footer'); ?>

<?= $this->renderSection('javascript'); ?>


</body>
</html>