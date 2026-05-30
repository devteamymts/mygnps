<?php

$this->extend('layouts/master_admin');
$this->section('page');
$validation = \Config\Services::validation();
?>

<div id="content">
  <div class="page-header">
    <div class="container-fluid">
      <div class="float-end">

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
      <div class="col col-lg-12 col-md-12">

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
            <?php echo form_open('admin/delete_blogs', 'id="form-user"'); ?>
            <div class="table-responsive">
              <table class="table table-bordered table-hover">
                <thead>
                  <tr>

                    <td class="text-center">Heading</td>
                    <td class="text-center">Description</td>
                    <td class="text-center">Status</td>
                    <td class="text-center">Action</td>
                  </tr>

                </thead>
                <tbody>
                  <?php if (!empty($detail)) {
                    foreach ($detail as $key => $value) { ?>

                      <tr>

                        <td class="text-center">
                          <?php echo $value->heading1; ?>
                        </td>
                        <td class="text-center">
                          <?php echo $value->description1; ?>
                        </td>
                       
                        <td class="text-center"><?php echo $value->status == 1 ? '<button type="button" class="btn btn-success">Active</button>' : '<button type="button" class="btn btn-danger">Deactive</button>'; ?></td>

                        <td class="text-center">
                          <a href="<?php echo base_url('admin/add_home_heading/' . $value->id); ?>" data-toggle="tooltip"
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
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<?php $this->endSection(); ?>