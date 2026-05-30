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
                <a href="<?php echo base_url('admin/media'); ?>" data-bs-toggle="tooltip" title="Back"
                    class="btn btn-light">
                    <i class="fa-solid fa-reply"></i>
                </a>
            </div>
            <h1>
                <?php echo $page_title; ?>
            </h1>
            <ol class="breadcrumb"></ol>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header"><i class="fa-solid fa-pencil"></i>
                <?php echo $page_title; ?>
            </div>
            <div class="card-body">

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

                <form action="<?php echo $form_action; ?>" method="post" enctype="multipart/form-data" id="form-user"
                    class="form-horizontal">
                    <ul class="nav nav-tabs">
                        <li class="nav-item"><a href="#tab-general" data-bs-toggle="tab"
                                class="nav-link active">General</a></li>
                        <li class="nav-item"><a href="#tab-authorize" data-bs-toggle="tab" class="nav-link">Data</a>
                        </li>
                    </ul>


                    <div class="tab-content">
                        <div id="tab-general" class="tab-pane active">
                            <fieldset>

                                <div class="row mb-3 required">
                                    <label for="input-username" class="col-sm-2 col-form-label">Title</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="title" value="<?php echo set_value('title', $title); ?>"
                                            placeholder="title" class="form-control" />

                                        <?php echo $validation->hasError('title') ? $validation->showError('title', 'my_single') : ''; ?>
                                    </div>
                                </div>

                                <div class="row mb-3 ">
                                    <label for="input-firstname" class="col-sm-2 col-form-label">Short
                                        Description</label>
                                    <div class="col-sm-10">
                                        <textarea name="shortDescription" class="form-control"
                                            rows="5"><?php echo set_value('shortDescription', $shortDescription); ?></textarea>
                                    </div>
                                </div>
                                <div class="row mb-3 ">
                                    <label for="input-username" class="col-sm-2 col-form-label">Time</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="time" value="<?php echo set_value('time', $time); ?>"
                                            placeholder="10-6 pm" class="form-control" />

                                        <?php echo $validation->hasError('time') ? $validation->showError('title', 'my_single') : ''; ?>
                                    </div>
                                </div>
                                <div class="row mb-3 ">
                                    <label for="input-username" class="col-sm-2 col-form-label">Date</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="date" value="<?php echo set_value('date', $date); ?>"
                                            placeholder="16-18 October 2024" class="form-control" />

                                        <?php echo $validation->hasError('date') ? $validation->showError('date', 'my_single') : ''; ?>
                                    </div>
                                </div>
                                <div class="row mb-3 required">
                                    <label for="input-username" class="col-sm-2 col-form-label">Location</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="location" value="<?php echo set_value('location', $location); ?>"
                                            placeholder="location" class="form-control" />

                                        <?php echo $validation->hasError('location') ? $validation->showError('location', 'my_single') : ''; ?>
                                    </div>
                                </div>
                                <div class="row mb-3 ">
                                    <label for="input-lastname" class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                        <textarea name="description" class="form-control ckeditor" rows="5"><?php echo set_value('description', $description); ?></textarea>

                                    </div>
                                </div>


                                <div class="row mb-3 required">
                                    <label for="input-email" class="col-sm-2 col-form-label">Meta Title</label>
                                    <div class="col-sm-10">

                                        <input type="text" name="metaTitle"
                                            value="<?php echo set_value('metaTitle', $metaTitle); ?>" placeholder=""
                                            class="form-control" />

                                    </div>
                                </div>

                                <div class="row mb-3 ">
                                    <label for="input-lastname" class="col-sm-2 col-form-label">Meta Keyword</label>
                                    <div class="col-sm-10">
                                        <textarea name="metaKeyword" class="form-control"
                                            rows="5"><?php echo set_value('metaKeyword', $metaKeyword); ?></textarea>

                                    </div>
                                </div>

                                <div class="row mb-3 ">
                                    <label for="input-lastname" class="col-sm-2 col-form-label">Meta Description</label>
                                    <div class="col-sm-10">
                                        <textarea name="metaDescription" class="form-control"
                                            rows="5"><?php echo set_value('metaDescription', $metaDescription); ?></textarea>

                                    </div>
                                </div>



                            </fieldset>

                        </div>



                        <div id="tab-authorize" class="tab-pane">



                            <div class="row mb-3">
                                <label for="input-email" class="col-sm-2 col-form-label">Category</label>
                                <div class="col-sm-10">
                                    <select name="category" class="form-control">
                                        <option value="">Select</option>
                                        <?php foreach ($blogCategoryList as $key => $value): ?>
                                            <option value="<?php echo $value->id; ?>" <?php echo $category == $value->id ? 'selected' : ''; ?>><?php echo $value->name; ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3 ">
                                <label for="input-lastname" class="col-sm-2 col-form-label">Tag</label>
                                <div class="col-sm-10">
                                    <input type="text" name="tags" value="<?php echo set_value('tags', $tags); ?>"
                                        placeholder="" class="form-control" />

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

                            <div class="row mb-3">
                                <label for="input-email" class="col-sm-2 col-form-label">Thumbnail</label>
                                <div class="col-sm-10">
                                    <?php if (!empty($thumbnail)): ?>
                                        <img src="<?php echo base_url($thumbnail); ?>" width="100" height="100">
                                    <?php endif ?>
                                    <input type="file" name="thumbnail" id="input-image" class="form-control" />
                                </div>
                            </div>

                            <div class="row mb-3 ">
                                <label for="input-email" class="col-sm-2 col-form-label">Alt Tag</label>
                                <div class="col-sm-10">

                                    <input type="text" name="alt_tag" value="<?php echo set_value('alt_tag', $alt_tag); ?>" placeholder="Alt Tag" class="form-control" />

                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="input-email" class="col-sm-2 col-form-label">Show On Home Page</label>
                                <div class="col-sm-10">

                                    <input type="checkbox" name="feature" value="1" id="input-image" <?php echo $feature == 1 ? 'checked' : ''; ?> />
                                </div>
                            </div>
                           
                            
                            <div class="row mb-3">
                                <label for="input-email" class="col-sm-2 col-form-label">Show On Top </label>
                                <div class="col-sm-10">

                                    <input type="checkbox" name="trending" value="1" id="input-image" <?php echo $trending == 1 ? 'checked' : ''; ?> />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="input-email" class="col-sm-2 col-form-label">Publish Date</label>
                                <div class="col-sm-10">

                                    <input type="date" name="publish"
                                        value="<?php echo set_value('publish', $publish) ?>" id="input-image"
                                        class="form-control" />
                                </div>
                            </div>

                            <div class="row mb-3 ">
                                <label for="input-email" class="col-sm-2 col-form-label">Slug (optional)</label>
                                <div class="col-sm-10">

                                    <input type="text" name="slug" value="<?php echo set_value('slug', $slug); ?>"
                                        placeholder="" class="form-control" />

                                </div>
                            </div>
                                 <div class="row mb-3 ">
                                    <label for="input-username" class="col-sm-2 col-form-label">Registration Link</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="external_link" value="<?php echo set_value('external_link', $external_link); ?>"
                                            placeholder="" class="form-control" />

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


                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->endSection(); ?>