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
                <a href="<?php echo base_url('admin/career_heading'); ?>" data-bs-toggle="tooltip" title="Back" class="btn btn-light">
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
                 <legend> Join the Fybros</legend>
                    <div class="row mb-3 required">
                        <label for="input-name" class="col-sm-2 col-form-label">Heading</label>
                        <div class="col-sm-10">
                            <input type="text" name="heading1" value="<?php echo set_value('heading1',$heading1); ?>" placeholder="Title"  class="form-control" />

                          <?php echo $validation->hasError('heading1')?$validation->showError('heading1','my_single'):''; ?>
                        </div>
                    </div>

                    <div class="row mb-3 ">
              <label for="input-firstname" class="col-sm-2 col-form-label">Description</label>
              <div class="col-sm-10">
                    <textarea name="description1" class="form-control" rows="5"><?php echo set_value('description1',$description1); ?></textarea>
              </div>
          </div>
          <div class="row mb-3">
              <label for="input-email" class="col-sm-2 col-form-label">Image</label>
              <div class="col-sm-10">       
               <?php if (!empty($img1)): ?>
                <img src="<?php echo base_url($img1); ?>" width="100" height="100">
              <?php endif ?>
              <input type="file" name="img1"  id="input-image" class="form-control" />
              </div>
          </div>
          <legend>Comprehensive benefits</legend>
          <div class="row mb-3 required">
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
              

                  
          <legend>About Us</legend>
          <div class="row mb-3 required">
                        <label for="input-name" class="col-sm-2 col-form-label">Heading</label>
                        <div class="col-sm-10">
                            <input type="text" name="heading3" value="<?php echo set_value('heading3',$heading3); ?>" placeholder="Title"  class="form-control" />

                          <?php echo $validation->hasError('heading3')?$validation->showError('heading3','my_single'):''; ?>
                        </div>
                    </div>

                  <div class="row mb-3 ">
              <label for="input-firstname" class="col-sm-2 col-form-label">Description</label>
              <div class="col-sm-10">
                    <textarea name="description3" class="form-control ckeditor" rows="5"><?php echo set_value('description3',$description3); ?></textarea>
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
