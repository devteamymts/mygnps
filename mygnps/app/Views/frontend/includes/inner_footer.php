<?php 
if(isset($fetch_footer)){ ?>

<section class="section-space">
    <div class="container">
        <div class="row cta-box row-gap-4">
            <div class="col-md-12">
                <div class="section-title text-center">
                    <h2>Get In Touch</h2>
                    <p>We’re just a message away, reach out to connect, enquire, or collaborate with us</p>
                </div>
            </div>
              <?php if($fetch_footer->contact !=""){ ?>
            <div class="col-lg-4 col-sm-6 col-12">
                <div class="contact-box">
                    <svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="m12.29 5.972-.738-1.661c-.483-1.085-.725-1.628-1.086-2.044A3.67 3.67 0 0 0 8.765 1.16C8.239 1 7.645 1 6.455 1c-1.738 0-2.607 0-3.337.334a3.9 3.9 0 0 0-1.945 2.143c-.262.757-.187 1.536-.037 3.096q2.403 24.888 27.291 27.29c1.559.15 2.338.225 3.097-.037a3.9 3.9 0 0 0 2.141-1.944c.334-.731.334-1.6.334-3.338 0-1.19 0-1.784-.161-2.31a3.67 3.67 0 0 0-1.106-1.701c-.414-.361-.959-.602-2.044-1.086l-1.661-.737c-1.177-.522-1.764-.784-2.361-.841a3.7 3.7 0 0 0-1.685.235c-.56.218-1.053.628-2.043 1.453-.984.82-1.475 1.229-2.077 1.449a3.96 3.96 0 0 1-1.798.185c-.635-.092-1.119-.352-2.09-.871-3.016-1.613-4.68-3.276-6.294-6.294-.519-.971-.777-1.456-.87-2.09a3.96 3.96 0 0 1 .182-1.796c.22-.604.631-1.095 1.45-2.08.826-.99 1.238-1.483 1.454-2.042a3.7 3.7 0 0 0 .235-1.685c-.055-.596-.317-1.184-.841-2.361"
                            stroke="#141415" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <h4><a href="tel:<?=$fetch_footer->contact;?>"><?=$fetch_footer->contact;?></a></h4>
                </div>
            </div>
            <?php } ?>
             <?php if($fetch_footer->email !=""){ ?>
            <div class="col-lg-4 col-sm-6 col-12">
                <div class="contact-box">
                    <svg width="39" height="34" viewBox="0 0 39 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="m10.167 10.166 5.394 3.19c3.144 1.859 4.4 1.859 7.546 0l5.394-3.19" stroke="#141415"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M1.03 19.289c.119 5.619.18 8.43 2.253 10.51 2.073 2.083 4.96 2.154 10.732 2.3 3.557.09 7.08.09 10.637 0 5.773-.146 8.66-.217 10.733-2.3 2.073-2.08 2.134-4.891 2.255-10.51.036-1.808.036-3.605 0-5.412-.121-5.62-.182-8.43-2.255-10.51-2.074-2.084-4.96-2.155-10.733-2.3q-5.318-.135-10.637 0c-5.773.145-8.659.216-10.732 2.3-2.074 2.08-2.134 4.89-2.255 10.51q-.058 2.705.002 5.412"
                            stroke="#141415" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <h4><a href="mailto:<?=$fetch_footer->email;?>"><?=$fetch_footer->email;?></a></h4>
                </div>
            </div>
            <?php } ?>
            <?php if($fetch_footer->description !=""){ ?>
            <div class="col-lg-4 col-sm-6 col-12">
                <div class="contact-box">
                    <svg width="32" height="39" viewBox="0 0 32 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M26.667 30.333c2.282.778 3.666 1.8 3.666 2.92 0 2.44-6.567 4.414-14.666 4.414S1 35.69 1 33.254c0-1.12 1.384-2.143 3.667-2.92m16.5-15.584a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"
                            stroke="#141415" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M15.667 1c7.442 0 13.75 6.285 13.75 13.91 0 7.745-6.411 13.181-12.333 16.877a2.84 2.84 0 0 1-2.834 0C8.34 28.055 1.917 22.683 1.917 14.91 1.917 7.285 8.225 1 15.667 1"
                            stroke="#141415" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <h4><?=$fetch_footer->description;?></h4>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>


<?php }  ?>