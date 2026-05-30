<?php 
$this->extend('layouts/master');
$this->section('page');
?>

  <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 px-0">
                    <div class="banner-section image-type">
                        <img src="<?php echo base_url($fetch_menu->image ? $fetch_menu->image:'');  ?>" alt="<?php echo $fetch_menu->title ? $fetch_menu->title :'';  ?>" class="img-fluid" />
                        <div class="banner-content">
                            <div class="container">
                                <div class="banner-text">
                                    <h1><?php echo $fetch_menu->title ? $fetch_menu->title :'';  ?></h1>
                                    <p><?php echo $fetch_menu->description ? $fetch_menu->description :'';  ?>
                                    </p>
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
                            <p><?php echo $fetch_heading->heading1 ? $fetch_heading->heading1:'';  ?></p>
                        </div>
                        <div class="medium-text d-sm-block d-none">
                           <?php echo $fetch_heading->description1 ? $fetch_heading->description1:'';  ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        
        <?php  $i = 0;foreach($all_related as $value){ if($i === 0 ) { ?> 
        <div class=" container-fluid stretch-content-container v2">
            <div class="row row-gap-4">
                <div class="col-lg-6 col-12 p-0 align-items-start">
                    <div class="section-image product-image position-sticky top-header">
                        <img src="<?php echo base_url($value['image'] ? $value['image']:'');  ?>" alt="<?php echo $value['name'] ? $value['name']:'';  ?>" class="img-fluid" />
                    </div>
                </div>
                <div class="col-lg-6 col-12 <?php echo ($i % 2 === 0) ? "pe-0 ps-lg-5 ps-0" : "ps-0 pe-lg-5 pe-0"; ?> ">
                    <div class="section-title v2">
                        <h2> <?=$value['name'];?></h2>
                    </div>
                     <?=$value['description'];?>
                    <?php if(!empty($value['list'])) { ?> 
                    <div class="responsive-table d-none">
                    <table>
                        <thead>
                            <tr>
                                <th>Grade</th>
                                <th>Thickness (mm)</th>
                                <th>Width (mm)</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php foreach($value['list'] as $val){ ?>    
                            <tr>
                              <td><?=$val->name;?></td>
                              <td><?=$val->description;?></td>
                              <td><?=$val->width;?></td>
                            </tr>
                          <?php } ?>
                        </tbody>
                    </table>
                    </div>
                   
                    <div class="responsive-table d-none">
                  <table>
  <thead>
    <tr>
      <th colspan="3">Equialent Grades</th>
      <th colspan="5">Chemical Composition %</th>
      <th colspan="4">Mechanical Properties</th>
    </tr>
    <tr>
      <th>IS:513:2016</th>
      <th>JIS G 3141</th>
      <th>EN 10130</th>
      <th>C Max</th>
      <th>Mn Max</th>
      <th>S Max</th>
      <th>P Max</th>
      <th>Si Max</th>
      <th>YS (Mpa Max)</th>
      <th>TS (Mpa Max)</th>
      <th>% Elongation Min</th>
      <th>Hardness HRB Max</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>CR1</td>
      <td>SPCC</td>
      <td>DC01</td>
      <td>0.12</td>
      <td>1</td>
      <td>0.035</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>280</td>
      <td>270</td>
      <td>28</td>
      <td>65</td>
    </tr>
    <tr>
      <td>CR2</td>
      <td>SPCD</td>
      <td>DC03</td>
      <td>0.10</td>
      <td>0.50</td>
      <td>0.035</td>
      <td>0.04</td>
      <td>0.05</td>
      <td>240</td>
      <td>270</td>
      <td>30</td>
      <td>65</td>
    </tr>
    <tr>
      <td>CR3</td>
      <td>SPCE</td>
      <td>DC04</td>
      <td>0.08</td>
      <td>0.45</td>
      <td>0.03</td>
      <td>0.03</td>
      <td>0.03</td>
      <td>220</td>
      <td>270</td>
      <td>34</td>
      <td>57</td>
    </tr>
    <tr>
      <td>CR4</td>
      <td>SPCF</td>
      <td>DC05</td>
      <td>0.06</td>
      <td>0.45</td>
      <td>0.03</td>
      <td>0.03</td>
      <td>0.03</td>
      <td>210</td>
      <td>270</td>
      <td>36</td>
      <td>50</td>
    </tr>
    <tr>
      <td>CR5</td>
      <td>SPCG</td>
      <td>DC06</td>
      <td>0.02</td>
      <td>0.25</td>
      <td>0.02</td>
      <td>0.02</td>
      <td>0.02</td>
      <td>190</td>
      <td>270</td>
      <td>38</td>
      <td>40</td>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td>DC07</td>
      <td>0.01</td>
      <td>0.20</td>
      <td>0.02</td>
      <td>0.02</td>
      <td>0.01</td>
      <td>150</td>
      <td>250</td>
      <td>44</td>
      <td>38</td>
    </tr>
  </tbody>
</table>
</div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php  $i++; }else{ ?>
        
        <div class=" container-fluid stretch-content-container v2">
            <div class="row row-gap-4">
                <div class="col-lg-6 col-12 <?php echo ($i % 2 === 0) ? "pe-0 ps-lg-5 ps-0" : "ps-0 pe-lg-5 pe-0"; ?> ">
                    <div class="section-image product-image position-sticky top-header">
                        <img src="<?php echo base_url($value['image'] ? $value['image']:'');  ?>" alt="<?php echo $value['name'] ? $value['name']:'';  ?>"   class="img-fluid" />
                    </div>
                </div>
                <div class="col-lg-6 col-12 ps-0 pe-lg-5 pe-0">
                   <div class="section-title v2">
                      <h2> <?=$value['name'];?></h2>
                  </div>
                  <?=$value['description'];?>
                </div>
            </div>
         </div>
        
        <?php } } ?>
        
          <div class=" container-fluid stretch-content-container v2 d-none">
            <div class="row row-gap-4">
                <div class="col-lg-6 col-12 p-0 align-items-start">
                    <div class="section-image product-image position-sticky top-header">
                        <img src="https://stagingcwt.a2hosted.com/urjah/uploads/product/1760174018_1b89cbce92f2addce64c.jpg"  class="img-fluid" />
                    </div>
                </div>
                <div class="col-lg-6 col-12 ps-0 pe-lg-5 pe-0">
                   <div class="section-title v2">
                      <h2>High Strength Steel Sheets and Strip for Automobile, Structural and General Engineering Purposes</h2>
                  </div>
                   <div class="responsive-table">
<table>
  <thead>
    <tr>
      <th colspan="2">Equivalent Grades</th>
      <th colspan="5">Chemical Composition</th>
      <th colspan="3">Mechanical Properties</th>
    </tr>
    <tr>
      <th>JIS G 3135</th>
      <th>EN 10268</th>
      <th>C Max</th>
      <th>Mn Max</th>
      <th>S Max</th>
      <th>P Max</th>
      <th>Si</th>
      <th>YS (Mpa Min)</th>
      <th>TS (Mpa Max)</th>
      <th>% Elongation Min</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>SPFC - 340</td>
      <td>HC220</td>
      <td>0.12</td>
      <td>0.7</td>
      <td>0.025</td>
      <td>0.08</td>
      <td>0.5</td>
      <td>175</td>
      <td>340</td>
      <td>35</td>
    </tr>
    <tr>
      <td>SPFC - 370</td>
      <td>HC260LA</td>
      <td>0.10</td>
      <td>0.6</td>
      <td>0.025</td>
      <td>0.025</td>
      <td>0.5</td>
      <td>205</td>
      <td>370</td>
      <td>33</td>
    </tr>
    <tr>
      <td>SPFC - 390</td>
      <td>HC300LA</td>
      <td>0.10</td>
      <td>1.0</td>
      <td>0.025</td>
      <td>0.025</td>
      <td>0.5</td>
      <td>235</td>
      <td>390</td>
      <td>31</td>
    </tr>
    <tr>
      <td>SPFC - 440</td>
      <td>HC340LA</td>
      <td>0.10</td>
      <td>1.1</td>
      <td>0.025</td>
      <td>0.025</td>
      <td>0.5</td>
      <td>265</td>
      <td>440</td>
      <td>27</td>
    </tr>
    <tr>
      <td>SPFC - 490</td>
      <td>HC380LA</td>
      <td>0.10</td>
      <td>1.6</td>
      <td>0.025</td>
      <td>0.025</td>
      <td>0.5</td>
      <td>295</td>
      <td>490</td>
      <td>24</td>
    </tr>
    <tr>
      <td>SPFC - 540</td>
      <td>HC420LA</td>
      <td>0.10</td>
      <td>1.6</td>
      <td>0.025</td>
      <td>0.025</td>
      <td>0.5</td>
      <td>325</td>
      <td>540</td>
      <td>21</td>
    </tr>
    <tr>
      <td>SPFC - 590</td>
      <td></td>
      <td>0.10</td>
      <td></td>
      <td>0.025</td>
      <td>0.025</td>
      <td>0.5</td>
      <td>355</td>
      <td>590</td>
      <td></td>
    </tr>
  </tbody>
</table>
</div>
                </div>
            </div>
            </div>
            
            <div class=" container-fluid stretch-content-container v2 d-none">
            <div class="row row-gap-4">
                <div class="col-lg-6 col-12 p-0 align-items-start">
                    <div class="section-image product-image position-sticky top-header">
                        <img src="https://stagingcwt.a2hosted.com/urjah/uploads/product/1760174018_1b89cbce92f2addce64c.jpg"  class="img-fluid" />
                    </div>
                </div>
                <div class="col-lg-6 col-12 pe-0 ps-lg-5 ps-0">
                   <div class="section-title v2">
    <h2>Medium and High Carbon Steel</h2>
</div>
 <div class="responsive-table">
<table>
  <thead>
    <tr>
      <th colspan="3">Equivalent Grades</th>
      <th colspan="5">Chemical Composition</th>
      <th colspan="3">Mechanical Properties</th>
    </tr>
    <tr>
      <th>ASTM</th>
      <th></th>
      <th></th>
      <th>C</th>
      <th>Mn</th>
      <th>S Max</th>
      <th>P Max</th>
      <th>Si</th>
      <th>YS (Mpa Min)</th>
      <th>TS (Mpa Max)</th>
      <th>% Elongation Min</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>SAE 1040</td>
      <td>C 40</td>
      <td>MC11</td>
      <td>0.35 - 0.45</td>
      <td>0.6 - 0.9</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>0.1 - 0.35</td>
      <td>270</td>
      <td>590</td>
      <td>30</td>
    </tr>
    <tr>
      <td>SAE 1045</td>
      <td>C 45</td>
      <td></td>
      <td>0.4 - 0.5</td>
      <td>0.6 - 0.8</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>0.1 - 0.35</td>
      <td>270</td>
      <td>590</td>
      <td>30</td>
    </tr>
    <tr>
      <td>SAE 1050</td>
      <td>C 50</td>
      <td></td>
      <td>0.45 - 0.55</td>
      <td>0.6 - 0.8</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>0.1 - 0.35</td>
      <td>270</td>
      <td>590</td>
      <td>30</td>
    </tr>
    <tr>
      <td>SAE 1055</td>
      <td>C 55</td>
      <td>MC12</td>
      <td>0.5 - 0.5</td>
      <td>0.5 - 0.65</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>0.1 - 0.35</td>
      <td>270</td>
      <td>590</td>
      <td>30</td>
    </tr>
    <tr>
      <td>SAE 1060</td>
      <td>C 60</td>
      <td></td>
      <td>0.55 - 0.65</td>
      <td>0.6 - 0.8</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>0.1 - 0.35</td>
      <td>270</td>
      <td>590</td>
      <td>30</td>
    </tr>
    <tr>
      <td>SAE 1062</td>
      <td>C 62</td>
      <td></td>
      <td>0.6 - 0.7</td>
      <td>0.6 - 0.8</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>0.1 - 0.35</td>
      <td>270</td>
      <td>590</td>
      <td>30</td>
    </tr>
    <tr>
      <td>SAE 1074</td>
      <td>C 74</td>
      <td></td>
      <td>0.7 - 0.8</td>
      <td>0.6 - 0.8</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>0.1 - 0.35</td>
      <td>290</td>
      <td>640</td>
      <td>25</td>
    </tr>
    <tr>
      <td>SAE 1080</td>
      <td>C 80</td>
      <td>IS:2507:1975</td>
      <td>0.75 - 0.85</td>
      <td>0.6 - 0.8</td>
      <td>0.05</td>
      <td>0.05</td>
      <td>0.1 - 0.35</td>
      <td>290</td>
      <td>640</td>
      <td>25</td>
    </tr>
    <tr>
      <td>ST52.3</td>
      <td>JIS SM 490A</td>
      <td>E355</td>
      <td>0.22 Max</td>
      <td>1.6 Max</td>
      <td>0.04</td>
      <td>0.04</td>
      <td>0.55</td>
      <td>355</td>
      <td>490</td>
      <td>22</td>
    </tr>
    <tr>
      <td>S550MC</td>
      <td></td>
      <td>EN 10149 -2</td>
      <td>0.12 Max</td>
      <td>1.8 Max</td>
      <td>0.015</td>
      <td>0.025</td>
      <td>0.5</td>
      <td>550</td>
      <td>600 - 760</td>
      <td>12</td>
    </tr>
    <tr>
      <td>BSK46</td>
      <td>E 46</td>
      <td></td>
      <td>0.12</td>
      <td>0.8 - 1.4</td>
      <td>0.025</td>
      <td>0.03</td>
      <td>0.25</td>
      <td>460 - 560</td>
      <td>500 - 640</td>
      <td>21</td>
    </tr>
  </tbody>
</table>
</div>
                </div>
            </div>
            </div>
            
            <div class=" container-fluid stretch-content-container v2 d-none">
            <div class="row row-gap-4">
                <div class="col-lg-6 col-12 p-0 align-items-start">
                    <div class="section-image product-image position-sticky top-header">
                        <img src="https://stagingcwt.a2hosted.com/urjah/uploads/product/1760174018_1b89cbce92f2addce64c.jpg"  class="img-fluid" />
                    </div>
                </div>
                <div class="col-lg-6 col-12 ps-0 pe-lg-5 pe-0">
                   <div class="section-title v2">
    <h2>Semi Processed steel for Electrical Stamping</h2>
</div>

 <div class="responsive-table">
<table border="1" cellspacing="0" cellpadding="5">
  <caption>Grades supplied are <strong>50SP660D5</strong> and <strong>50SP890D5</strong> with core losses and Magnetic polarisation mentioned in Test Certificates.</caption>
  <thead>
    <tr>
      <th colspan="2">Equivalent Grades</th>
      <th colspan="5">Chemical Composition</th>
      <th colspan="4">Mechanical Properties</th>
    </tr>
    <tr>
      <th>IS:15391:2003</th>
      <th>EN 10126/165:1996</th>
      <th>C Max</th>
      <th>Mn Max</th>
      <th>S Max</th>
      <th>P Max</th>
      <th>Si Max</th>
      <th>YS (Mpa Max)</th>
      <th>TS (Mpa Min)</th>
      <th>% Elongation Min</th>
      <th>Hardness VPN</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td></td>
      <td></td>
      <td>0.05</td>
      <td>0.45</td>
      <td>0.025</td>
      <td>0.04</td>
      <td>0.3</td>
      <td>240</td>
      <td>270</td>
      <td>30</td>
      <td>120 - 130</td>
    </tr>
  </tbody>
</table>
</div>
                </div>
            </div>
            </div>
        
    </section>
    
  

    <section class="section-space">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-12 mx-auto">
                    <div class="section-title text-center">
                        <h2><?php echo $fetch_heading->heading2 ? $fetch_heading->heading2:'';  ?></h2>
                        <p><?php echo $fetch_heading->description2 ? $fetch_heading->description2:'';  ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="swiper logo-slider">
                            <div class="swiper-wrapper">
                                 <?php if(!empty($all_clients)){
                                   foreach ($all_clients as $key => $value){?>
                                    <div class="swiper-slide">
                                        <div class="logo-block">
                                            <img src="<?php echo base_url($value->photo ? $value->photo :''); ?>" alt="<?php echo $value->name ? $value->name :'';  ?>" class="img-fluid" />
                                        </div> </div>
                                <?php } } ?> 
                               
                                    
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    



<?php $this->endSection();?>
