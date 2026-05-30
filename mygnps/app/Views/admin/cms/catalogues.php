<?php

$this->extend('layouts/master_admin');
$this->section('page');
$validation = \Config\Services::validation();
?>

<div id="content">
  <div class="page-header">
    <div class="container-fluid">
      <div class="float-end">
        <a href="<?php echo base_url('admin/add_catalogues'); ?>" data-toggle="tooltip" title="Add New"
          class="btn btn-primary"><i class="fa fa-plus"></i></a> &nbsp;
        <button type="button" data-toggle="tooltip" title="Delete" class="btn btn-danger"
          onclick="confirm('Are you sure?') ? $('#form-user').submit() : false;"><i class="fa fa-trash"></i></button>
      </div>
      <h1>
        <?php echo $page_title; ?>
      </h1>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url('admin/dashboard'); ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:void();">
            <?php echo $page_title; ?>
          </a></li>
      </ol>
    </div>
  </div>
  <div class="container-fluid">
    <div class="row">

      <div id="filter-product" class="col-lg-3 col-md-12 order-lg-last d-none d-lg-block mb-3">
        <div class="card">

          <div class="card-header"><i class="fa-solid fa-filter"></i> Filter</div>
          <div class="card-body">
            <form action="<?php echo base_url('admin/catalogues') ?>" method="get">
              <div class="mb-3">
                <label for="input-name" class="form-label">Name</label>
                <input type="text" name="name" value="<?php echo @$_GET['name']; ?>" placeholder="Name" id="input-name"
                  class="form-control" autocomplete="off" />
                <ul id="autocomplete-name" class="dropdown-menu"></ul>
              </div>

              <div class="text-end">
                <button type="submit" id="button-filter" class="btn btn-info"><i class="fa-solid fa-filter"></i>
                  Filter</button>&nbsp;

                <a href="<?php echo base_url('admin/catalogues'); ?>"><button type="button" id="button-filter"
                    class="btn btn-light"><i class="fa-solid fa-filter"></i> Reset</button></a>
              </div>
            </form>
          </div>

        </div>
      </div>







      <div class="col col-lg-9 col-md-12">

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


          <div class="card-header"><i class="fa-solid fa-list"></i> List</div>
          <div id="user" class="card-body">
            <?php echo form_open('admin/delete_catalogues', 'id="form-user"'); ?>
            <div class="table-responsive">
              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <td style="width: 1px;" class="text-start"><input type="checkbox"
                        onclick="$('input[name*=\'selected\']').prop('checked', this.checked);" /></td>
                    <td class="text-start">Category</td>
                    <td class="text-start">Title</td>
                    <td class="text-start">Image</td>
                    <td class="text-start">Pdf</td>
                    <td class="text-start">Status</td>
                    <td class="text-start">Action</td>
                  </tr>

                </thead>
                <tbody>
                  <?php if (!empty($detail)) {
                    foreach ($detail as $key => $value) { ?>

                      <tr>
                        <td class="text-start"><input type="checkbox" name="selected[]" value="<?php echo $value->id; ?>" />
                        </td>
                        <td class="text-start">
                          <?php echo $value->category_name; ?>
                        </td>
                        <td class="text-start">
                          <?php echo $value->name; ?>
                        </td>
                        <td class="text-start"><img
                            src="<?php echo $value->image ? base_url($value->image) : base_url($config_logo); ?>"
                            width="70" height="70"></td>

                            <td class="text-start">
                              <a href="<?php echo $value->pdf ? base_url($value->pdf) : ''; ?>" target="_blank">
                              <i class="fa fa-file " style="font-size:36px"></i>
                            </a>
                             </td>
                        <td class="text-start">
                          <?php echo $value->status == 1 ? 'Active' : 'Deactive'; ?>
                        </td>
                        <td class="text-start">
                          <a href="<?php echo base_url('admin/add_catalogues/' . $value->id); ?>" data-toggle="tooltip"
                            title="Edit" class="btn btn-primary">
                            <i class="fa fa-pencil"></i>
                          </a>
                        </td>
                      </tr>

                    <?php }
                  } ?>
                </tbody>
              </table>
            </div>
            <div class="row">

              <div class="col-sm-6 text-start">
                <ul class="pagination">
                  <?php if ($pager): ?>
                    <?= $pager->makeLinks($page, $perPage, $total) ?>
                  <?php endif; ?>
                </ul>
              </div>
              <div class="col-sm-6 text-end">Showing
                <?php echo $offset; ?> to
                <?php echo $offset + count($detail); ?> of
                <?php echo $total; ?> (
                <?php echo $pages; ?> Pages)
              </div>
            </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<?php $this->endSection(); ?>