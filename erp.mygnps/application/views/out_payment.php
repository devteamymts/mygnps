<!DOCTYPE html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8" />
    <title>Payment</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    />
    <!-- bootstrap -->
    <link
        rel="stylesheet"
        href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"
    />
    <link
        rel="stylesheet"
        href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css"
    />
    <link rel="stylesheet" href="<?= base_url(); ?>backend/payment_assets/css/style.css" />
</head>

<body>
<header>
    <a href="#" class="payment__logo">
        <img src="<?= base_url(); ?>backend/payment_assets/img/GNPS-Logo-.png" alt="logo" />
    </a>
</header>
<!-- main content -->
<section class="payment">
    <div class="container">
        <div class="payment__wrapper">
            <!-- payment header -->
            <h2 class="payment__title">Lorem ipsum dolor sit amet.</h2>
            <p>
                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dolor
                velit illum mollitia, praesentium consectetur consequuntur atque,
                accusantium tempore ducimus soluta est vitae amet quibusdam adipisci
                quam eligendi? Voluptas, repellat tempora.
            </p>
        </div>
        <div class="payment__details">
            <form action="#" class="payment__form">
                <!-- payment form header -->
                <div class="payment__form-header">
                    <strong>Your information</strong>
                </div>
                <!-- payments input fileds -->
                <div class="payments__input-fileds">
                    <!-- single input -->
                    <div class="single__payment-input">
                        <label for="#">First name </label>
                        <input type="text" placeholder="Sevahn" />
                    </div>
                    <!-- single input -->
                    <div class="single__payment-input">
                        <label for="#">Surname </label>
                        <input type="text" placeholder="Simonain" />
                    </div>
                    <!-- single input -->
                    <div class="single__payment-input">
                        <label for="#">Company name <small>(optional)</small></label>
                        <input type="text" placeholder="Name of your company" />
                    </div>
                    <!-- single input -->
                    <div class="single__payment-input">
                        <label for="#">Email </label>
                        <div class="payment__input-icon">
                            <input type="email" placeholder="Your email adress" />
                            <span>
                    <i class="fa fa-envelope-o"></i>
                  </span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="<?= base_url(); ?>backend/payment_assets/js/main.js"></script>
</body>
</html>
