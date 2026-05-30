<html><head>
<meta charset="utf-8">
<title>Enquiry</title>
</head>
<body style="
    background: #f9f9f9;
    margin: 0;
    font-family: sans-serif;
">
<div class="mail-body" style="
    width: 700px;
    max-width: 95%;
    margin: 0 auto;
    background: #fff;
">
    <header style="
    padding: 20px 20px;
    border-bottom: 1px solid #090c421c;
">
   <img src="<?php echo base_url('uploads/images/1724239820_8bccc176decabb93712a.png'); ?>" alt="logo" title="arktron" style="
    display: block;
    width: 200px;
    margin: 0 auto;
">
    </header>

    <article style="
    padding: 40px 50px;
">
    <h1 style="
    margin-top: 0;
    font-size: 20px;
">Hi, <?php echo $wconfig['config_name']; ?></h1>
        <h2 style="
    font-size: 16px;
    margin-top: 0;
    color: #090c42;
"><?php echo $subject; ?></h2>
        <table border="1" cellpadding="10" width="100%" style="
    border-collapse: collapse;
    text-align: left;
    font-size: 13px;
">
            <tbody>
                 <?php if(!empty($name)){?>
            <tr>
                <th>Name :</th>
                <td><?php echo strtoupper($name?$name:''); ?></td>
            </tr>
              <?php } ?>

            <tr>
                <th>Email :</th>
                <td><?php echo $email?$email:''; ?></td>
            </tr>
       
         <?php if(!empty($phone)){?>
             <tr>
                <th>Phone :</th>
                <td><?php echo $phone?$phone:''; ?></td>
            </tr>
            <?php } ?>
        
          <?php if(!empty($qualification)){?>
             <tr>
                <th>Qualification :</th>
                <td><?php echo $qualification?$qualification:''; ?></td>
            </tr>
            <?php } ?>
             <?php if(!empty($other)){?>
             <tr>
                <th>Other Qualification :</th>
                <td><?php echo $other?$other:''; ?></td>
            </tr>
            <?php } ?>
           
             <?php if(!empty($company)){?>
             <tr>
                <th>Company :</th>
                <td><?php echo $company?$company:''; ?></td>
            </tr>
            <?php } ?>

             
             <?php if(!empty($message)){?>
            <tr>
                <th>Message :</th>
                <td><?php echo @$message?$message:''; ?></td>
            </tr>
            <?php } ?>
            
              
            
               <?php if(!empty($resume)){?>
            <tr>
                <th>Resume :</th>
                <td>>Attached</td>
            </tr>
            <?php } ?>
            
            
            <tr>
                <th>Date &amp; Time :</th>
              <td><?php echo date('M d Y, h:i a',strtotime($create_date)); ?></td>
            </tr>
        </tbody></table>

        <a href="<?php echo base_url(); ?>" target="_blank" style="
    text-decoration: none;
    background-color: #1f93ff;
    color: #fff;
    border-radius: 7px;
    padding: 15px 10px;
    display: block;
    width: 130px;
    text-align: center;
    margin: 30px auto 0 auto;
    font-size: 14px;
">Explore Website</a>
    </article>

    <footer style="
    background: #090c42;
    padding: 10px 20px;
">
        <div class="row">
            <div class="col-md-6" style="
    width: 49%;
    display: inline-block;
">
                <p style="
    margin: 0;
    color: #ffffff;
    font-size: 12px;
"><?php echo $wconfig['config_copywrite'];  ?></p>
            </div>
            <div class="col-md-6" style="
    width: 49%;
    display: inline-block;
    text-align: right;
">



                
                
            </div>
        </div>
    </footer>
</div>


</body></html>