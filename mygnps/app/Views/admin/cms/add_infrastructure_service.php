<?php
$this->extend('layouts/master_admin');
$this->section('page');
$validation = \Config\Services::validation();
?>
<div id="content">
    <div class="page-header">
        <div class="container-fluid">
            <div class="float-end">
                <button type="submit" form="form-user-group" data-bs-toggle="tooltip" title="Save"
                    class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i></button>
                <a href="<?php echo base_url('admin/infrastructure_service'); ?>" data-bs-toggle="tooltip" title="Back"
                    class="btn btn-light">
                    <i class="fa-solid fa-reply"></i>
                </a>
            </div>
            <h1>
                <?php echo $page_title; ?>
            </h1>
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
                    <strong>
                        <?php echo $success; ?>
                    </strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif ?>
            <?php if ($error = session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>
                        <?php echo $success; ?>
                    </strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif ?>
            <div class="card-header"><i class="fa-solid fa-pencil"></i>
                <?php echo $page_title; ?>
            </div>
            <div class="card-body">
                <form action="<?php echo $form_action; ?>" method="post" enctype="multipart/form-data"
                    id="form-user-group" class="form-horizontal">
                    <div class="row mb-3 required">
                        <label for="input-name" class="col-sm-2 col-form-label">Heading</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" value="<?php echo set_value('name', $name); ?>"
                                placeholder="name" class="form-control" />
                            <?php echo $validation->hasError('name') ? $validation->showError('name', 'my_single') : ''; ?>
                        </div>
                    </div>
                    <div class="row mb-3 required" style="display:none;">
                        <label for="input-lastname" class="col-sm-2 col-form-label"> Short Description</label>
                        <div class="col-sm-10">
                            <textarea name="description" class="form-control"
                                rows="5"><?php echo set_value('description', $description); ?></textarea>
                                <?php echo $validation->hasError('description') ? $validation->showError('description', 'my_single') : ''; ?>

                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="input-lastname" class="col-sm-2 col-form-label"> Map Link</label>
                        <div class="col-sm-10">
                            <textarea name="full_description" class="form-control"
                                rows="5"><?php echo set_value('full_description', $full_description); ?></textarea>
                                <?php echo $validation->hasError('full_description') ? $validation->showError('full_description', 'my_single') : ''; ?>

                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="input-email" class="col-sm-2 col-form-label">Image</label>
                        <div class="col-sm-10">
                            <?php if (!empty($image)): ?>
                                <img src="<?php echo base_url($image); ?>" width="100" height="100">
                            <?php endif ?>
                            <input type="file" name="image" id="input-image" class="form-control" />
                        </div>
                    </div>
                    <div class="row mb-3 required">
                        <label for="input-name" class="col-sm-2 col-form-label">Alt Tag</label>
                        <div class="col-sm-10">
                            <input type="text" name="alt_tag" value="<?php echo set_value('alt_tag', $alt_tag); ?>"
                                placeholder="Alt Tag" class="form-control" />
                            <?php echo $validation->hasError('alt_tag') ? $validation->showError('alt_tag', 'my_single') : ''; ?>
                        </div>
                    </div>
                    <div class="row mb-3 required">
                        <label for="input-name" class="col-sm-2 col-form-label">Sort Order</label>
                        <div class="col-sm-10">
                            <input type="number" name="sort_order" value="<?php echo set_value('sort_order', $sort_order); ?>"
                                placeholder="Sort Order" class="form-control" />
                            <?php echo $validation->hasError('sort_order') ? $validation->showError('sort_order', 'my_single') : ''; ?>

                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="input-status" class="col-sm-2 col-form-label">Status</label>
                        <div class="col-sm-10">
                            <div class="form-check form-switch form-switch-lg">
                                <input type="hidden" name="status" value="0" />
                                <input type="checkbox" name="status" value="1" id="input-status"
                                    class="form-check-input" <?php echo $status == 1 ? 'checked' : ''; ?> />
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->endSection(); ?>