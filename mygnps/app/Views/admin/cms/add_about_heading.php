<?php 
$this->extend('layouts/master_admin');
$this->section('page');
$validation = \Config\Services::validation(); 
?>

 <div id="content">
    <div class="page-header">
        <div class="container-fluid">
            <div class="float-end">
                <button type="submit" form="form-user-group" data-bs-toggle="tooltip" title="Save" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i></button>
                <a href="<?php echo base_url('admin/about_heading'); ?>" data-bs-toggle="tooltip" title="Back" class="btn btn-light">
                    <i class="fa-solid fa-reply"></i>
                </a>
            </div>
            <h1><?php echo $page_title; ?></h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo current_url(); ?>"><?php echo $page_title; ?></a></li>
            </ol>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
          <?php if ($success = session()->getFlashdata('success')): ?>
         <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong><?php echo $success; ?></strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif ?>

      <?php if ($error = session()->getFlashdata('error')): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><?php echo $success; ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif ?>

            <div class="card-header"><i class="fa-solid fa-pencil"></i> <?php echo $page_title; ?></div>
            <div class="card-body">

                 <form action="<?php echo $form_action; ?>" method="post" enctype="multipart/form-data" id="form-user-group" class="form-horizontal">
                 <legend> About GNPS </legend>
                    <div class="row mb-3 required">
                        <label for="input-name" class="col-sm-2 col-form-label">Heading</label>
                        <div class="col-sm-10">
                          <textarea name="heading1" class="form-control" rows="5"><?php echo set_value('heading1',$heading1); ?></textarea>
                          <?php echo $validation->hasError('heading1')?$validation->showError('heading1','my_single'):''; ?>
                        </div>
                    </div>

                   
          
                <div class="row mb-3 ">
                  <label for="input-firstname" class="col-sm-2 col-form-label">Description</label>
                  <div class="col-sm-10">
                        <textarea name="description1" class="form-control ckeditor" rows="5"><?php echo set_value('description1',$description1); ?></textarea>
                  </div>
               </div>
               
                <div class="row mb-3 ">
                    <label for="input-name" class="col-sm-2 col-form-label">Short title (Our Motto) </label>
                    <div class="col-sm-10">
                      <input type="text" name="short_title1" value="<?php echo set_value('short_title1',$short_title1); ?>" placeholder="Short Title"  class="form-control" />
                    </div>
                </div>

                
                <div class="row mb-3 ">
                      <label for="input-firstname" class="col-sm-2 col-form-label">Short Description</label>
                      <div class="col-sm-10">
                            <textarea name="short_description1" class="form-control" rows="5"><?php echo set_value('short_description1',$short_description1); ?></textarea>
                      </div>
                </div>
         
                <legend>Vision & Mission</legend>
                   <div class="row mb-3 ">
                        <label for="input-name" class="col-sm-2 col-form-label">Heading</label>
                        <div class="col-sm-10">
                            <input type="text" name="heading2" value="<?php echo set_value('heading2',$heading2); ?>" placeholder="Title"  class="form-control" />

                          <?php echo $validation->hasError('heading2')?$validation->showError('heading2','my_single'):''; ?>
                        </div>
                    </div>

                    <div class="row mb-3 ">
                      <label for="input-firstname" class="col-sm-2 col-form-label">Description</label>
                      <div class="col-sm-10">
                            <textarea name="description2" class="form-control" rows="5"><?php echo set_value('description2',$description2); ?></textarea>
                      </div>
                    </div>
                    
                    <div class="row mb-3">
                      <label for="input-email" class="col-sm-2 col-form-label">Image</label>
                      <div class="col-sm-10">       
                       <?php if (!empty($img2)): ?>
                        <img src="<?php echo base_url($img2); ?>" width="100" height="100">
                       <?php endif ?>
                       <input type="file" name="img2"  id="input-image" class="form-control" accept="image/*"/>
                      </div>
                    </div>
                    
                     <div class="row mb-3 ">
                        <label for="input-name" class="col-sm-2 col-form-label">Heading</label>
                        <div class="col-sm-10">
                            <input type="text" name="heading3" value="<?php echo set_value('heading3',$heading3); ?>" placeholder="Title"  class="form-control" />

                          <?php echo $validation->hasError('heading3')?$validation->showError('heading3','my_single'):''; ?>
                        </div>
                    </div>

                    <div class="row mb-3 ">
                      <label for="input-firstname" class="col-sm-2 col-form-label">Description</label>
                      <div class="col-sm-10">
                            <textarea name="description3" class="form-control" rows="5"><?php echo set_value('description3',$description3); ?></textarea>
                      </div>
                    </div>
          
                    
                   
        

                  <legend> Our Infrastructure </legend>
                  <div class="row mb-3 required">
                      <label for="input-email" class="col-sm-2 col-form-label">Heading</label>
                      <div class="col-sm-10">
               
                         <input type="text" name="heading4" value="<?php echo set_value('heading4',$heading4); ?>" placeholder=""  class="form-control" />
        
                      </div>
                  </div>
                  
                  <div class="row mb-3 ">
                      <label for="input-firstname" class="col-sm-2 col-form-label">Description</label>
                      <div class="col-sm-10">
                            <textarea name="description4" class="form-control" rows="5"><?php echo set_value('description4',$description4); ?></textarea>
                      </div>
                  </div>
                  
                   <div class="row mb-3 d-none">
                      <label for="input-email" class="col-sm-2 col-form-label">Image</label>
                      <div class="col-sm-10">       
                       <?php if (!empty($img4)): ?>
                        <img src="<?php echo base_url($img4); ?>" width="100" height="100">
                      <?php endif ?>
                      <input type="file" name="img4"  id="input-image" class="form-control" accept="image/*"/>
                      </div>
                   </div>
                   
                   <div class="row mb-3 d-none">
                        <label for="input-name" class="col-sm-2 col-form-label">Alt Tag</label>
                        <div class="col-sm-10">
                            <input type="text" name="alt_tag4" value="<?php echo set_value('alt_tag4', $alt_tag4); ?>"
                                placeholder="Alt Tag" class="form-control" />
                        </div>
                    </div>
                           

                  <legend>Facilities </legend>
                  <div class="row mb-3 ">
                      <label for="input-email" class="col-sm-2 col-form-label">Heading</label>
                      <div class="col-sm-10">
               
                         <input type="text" name="heading5" value="<?php echo set_value('heading5',$heading5); ?>" placeholder=""  class="form-control" />
        
                      </div>
                  </div>
                  
                  <div class="row mb-3 d-none">
                      <label for="input-firstname" class="col-sm-2 col-form-label">short Description</label>
                      <div class="col-sm-10">
                            <textarea name="short_description5" class="form-control" rows="5"><?php echo set_value('short_description5',$short_description5); ?></textarea>
                      </div>
                  </div>
                  
                  <div class="row mb-3 ">
                      <label for="input-firstname" class="col-sm-2 col-form-label">Description</label>
                      <div class="col-sm-10">
                            <textarea name="description5" class="form-control" rows="5"><?php echo set_value('description5',$description5); ?></textarea>
                      </div>
                  </div>
                  
                  
                   <div class="row mb-3 d-none">
                      <label for="input-email" class="col-sm-2 col-form-label">Image</label>
                      <div class="col-sm-10">       
                       <?php if (!empty($img5)): ?>
                        <img src="<?php echo base_url($img5); ?>" width="100" height="100">
                      <?php endif ?>
                      <input type="file" name="img5"  id="input-image" class="form-control" accept="image/*"/>
                      </div>
                   </div>
                   
                   <div class="row mb-3 d-none">
                        <label for="input-name" class="col-sm-2 col-form-label">Alt Tag</label>
                        <div class="col-sm-10">
                            <input type="text" name="alt_tag5" value="<?php echo set_value('alt_tag5', $alt_tag5); ?>"
                                placeholder="Alt Tag" class="form-control" />
                        </div>
                    </div>
          

                 
  
                    <div class="row mb-3">
                      <label for="input-status" class="col-sm-2 col-form-label">Status</label>
                      <div class="col-sm-10">
                          <div class="form-check form-switch form-switch-lg">
                              <input type="hidden" name="status" value="0" />
                              <input type="checkbox" name="status" value="1" id="input-status" class="form-check-input" <?php echo $status==1?'checked':''; ?> />
                          </div>
                      </div>
                  </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->endSection(); ?>
