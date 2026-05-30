<?php 
$this->extend('layouts/master_admin');
$this->section('page');
$validation = \Config\Services::validation(); 
?>

<div id="content">
    <div class="page-header">
        <div class="container-fluid">
            <div class="float-end">
                <button type="submit" form="form-user" data-bs-toggle="tooltip" title="Save" class="btn btn-primary"><i
                        class="fa-solid fa-floppy-disk"></i></button>
                <a href="<?php echo base_url('admin/careers');?>" data-bs-toggle="tooltip" title="Back"
                    class="btn btn-light">
                    <i class="fa-solid fa-reply"></i>
                </a>
            </div>
            <h1><?php echo $page_title; ?></h1>
            <ol class="breadcrumb"></ol>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header"><i class="fa-solid fa-pencil"></i> <?php echo $page_title; ?></div>
            <div class="card-body">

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

                <form action="<?php echo $form_action; ?>" method="post" enctype="multipart/form-data" id="form-user"
                    class="form-horizontal">
                    <ul class="nav nav-tabs">
                        <li class="nav-item"><a href="#tab-general" data-bs-toggle="tab"
                                class="nav-link active">General</a></li>
                        <!--  <li class="nav-item"><a href="#tab-authorize" data-bs-toggle="tab" class="nav-link">Data</a></li> -->

                    </ul>


                    <div class="tab-content">
                        <div id="tab-general" class="tab-pane active">
                            <fieldset>
                                <div class="row mb-3">
                                    <label for="input-email" class="col-sm-2 col-form-label">Department</label>
                                    <div class="col-sm-10">
                                        <select name="cat_id" class="form-control">
                                            <option value="">Select</option>
                                            <?php foreach ($CategoryList as $key => $value): ?>
                                            <option value="<?php echo $value->id; ?>"
                                                <?php echo $cat_id==$value->id?'selected':''; ?>>
                                                <?php echo $value->name; ?></option>
                                            <?php endforeach ?>
                                        </select>
                                        <?php echo $validation->hasError('cat_id')?$validation->showError('cat_id','my_single'):''; ?>

                                    </div>
                                </div>
                                <div class="row mb-3 required">
                                    <label for="input-username" class="col-sm-2 col-form-label">Job Title</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="title" value="<?php echo set_value('title',$title); ?>"
                                            placeholder="title" class="form-control" />

                                        <?php echo $validation->hasError('title')?$validation->showError('title','my_single'):''; ?>
                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label for="input-username" class="col-sm-2 col-form-label">Location</label>
                                    <div class="col-sm-10">
                                        <select name="location" class="form-control">
                                            <option value="">Select</option>
                                            <?php foreach ($all_location as $key => $value): ?>
                                            <option value="<?php echo $value->id; ?>"
                                                <?php echo $location==$value->id?'selected':''; ?>>
                                                <?php echo $value->name; ?></option>
                                            <?php endforeach ?>
                                        </select>
                                        <?php echo $validation->hasError('location')?$validation->showError('location','my_single'):''; ?>

                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="input-username" class="col-sm-2 col-form-label">Job Type</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="jobType"
                                            value="<?php echo set_value('jobType',$jobType); ?>" placeholder="Full Time"
                                            class="form-control" />

                                    </div>
                                </div>




                                <div class="row mb-3">
                                    <label for="input-username" class="col-sm-2 col-form-label">Pdf</label>
                                    <div class="col-sm-10">
                                        <?php if (!empty($pdf)): ?>
                                        <a href="<?php echo $pdf ? base_url($pdf) : ''; ?>" target="_blank">
                                            <i class="fa fa-file " style="font-size:36px"></i>
                                        </a>
                                        <?php endif ?>
                                        <input type="file" name="pdf" class="form-control" accept="pdf" />

                                    </div>
                                </div>
                                <div class="row mb-3 ">
                                    <label for="input-lastname" class="col-sm-2 col-form-label">Short
                                        Description</label>
                                    <div class="col-sm-10">
                                        <textarea name="short_description" class="form-control"
                                            rows="5"><?php echo set_value('short_description',$short_description); ?></textarea>

                                    </div>
                                </div>
                                <div class="row mb-3 ">
                                    <label for="input-lastname" class="col-sm-2 col-form-label"> Description</label>
                                    <div class="col-sm-10">
                                        <textarea name="description" class="form-control ckeditor"
                                            rows="5"><?php echo set_value('description',$description); ?></textarea>

                                    </div>
                                </div>


                                <div class="row mb-3 required">
                                    <label for="input-email" class="col-sm-2 col-form-label">Meta Title</label>
                                    <div class="col-sm-10">

                                        <input type="text" name="metaTitle"
                                            value="<?php echo set_value('metaTitle',$metaTitle); ?>" placeholder=""
                                            class="form-control" />

                                    </div>
                                </div>

                                <div class="row mb-3 ">
                                    <label for="input-lastname" class="col-sm-2 col-form-label">Meta Keyword</label>
                                    <div class="col-sm-10">
                                        <textarea name="metaKeyword" class="form-control"
                                            rows="5"><?php echo set_value('metaKeyword',$metaKeyword); ?></textarea>

                                    </div>
                                </div>

                                <div class="row mb-3 ">
                                    <label for="input-lastname" class="col-sm-2 col-form-label">Meta Description</label>
                                    <div class="col-sm-10">
                                        <textarea name="metaDescription" class="form-control"
                                            rows="5"><?php echo set_value('metaDescription',$metaDescription); ?></textarea>

                                    </div>
                                </div>

                                <div class="row mb-3 required">
                                    <label for="input-email" class="col-sm-2 col-form-label">Sort Order</label>
                                    <div class="col-sm-10">

                                        <input type="number" name="sort_order"
                                            value="<?php echo set_value('sort_order',$sort_order); ?>" placeholder=""
                                            class="form-control" />

                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="input-status" class="col-sm-2 col-form-label">Status</label>
                                    <div class="col-sm-10">
                                        <div class="form-check form-switch form-switch-lg">
                                            <input type="hidden" name="status" value="0" />
                                            <input type="checkbox" name="status" value="1" id="input-status"
                                                class="form-check-input" <?php echo $status==1?'checked':''; ?> />
                                        </div>
                                    </div>
                                </div>



                            </fieldset>

                        </div>



                        <div id="tab-authorize" class="tab-pane">



                        </div>




                    </div>
                </form>
            </div>
        </div>
    </div>
</div>






<?php $this->endSection(); ?>