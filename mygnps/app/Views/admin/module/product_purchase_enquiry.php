<?php 

$this->extend('layouts/master_admin');
$this->section('page');
$validation = \Config\Services::validation(); 
?>

<div id="content">
    <div class="page-header">
        <div class="container-fluid">
            <div class="float-end">
            
              <button type="button" data-toggle="tooltip" title="Delete" class="btn btn-danger" onclick="confirm('Are you sure?') ? $('#form-user').submit() : false;"><i class="fa fa-trash"></i></button>
            </div>
            <h1><?php echo $page_title; ?></h1>
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="<?php echo base_url('admin/dashboard'); ?>">Home</a></li>
                 <li class="breadcrumb-item"><a href="javascript:void();"><?php echo $page_title; ?></a></li>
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


            <div class="card-header"><i class="fa-solid fa-list"></i> List</div>
            <div id="user" class="card-body">
               <?php echo form_open('admin/delete_product_purchase_enquiry','id="form-user"'); ?> 
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                 <td style="width: 1px;" class="text-start"><input type="checkbox" onclick="$('input[name*=\'selected\']').prop('checked', this.checked);" /></td>
                                      <td class="text-start">#</td>
                                    <td class="text-start">Name</td>
                                     <td class="text-start">Email</td>
                                     <td class="text-start">Phone</td>
                                     <td class="text-start">Category</td>
                                     <td class="text-start">Designation</td>
                                     <td class="text-start">Address</td>
                                     <td class="text-start">Message</td>
                                     <td class="text-start">Date</td>
                                </tr>
                           
                            </thead>
                            <tbody>
                          <?php if(!empty($detail)){
                           foreach ($detail as $key => $value){?>
           
                             <tr>
                             <td class="text-start"><input type="checkbox" name="selected[]" value="<?php echo $value->id; ?>" /></td>
                           
                            <td class="text-start"><?php echo $key+1; ?></td>
                             <td class="text-start"><?php echo $value->name; ?></td>
                              <td class="text-start"><?php echo $value->email; ?></td>
                              <td class="text-start"><?php echo $value->number; ?></td>
                              <td class="text-start"><?php echo $value->product_category; ?></td>
                              <td class="text-start"><?php echo $value->designation; ?></td>
                              <td class="text-start"><?php echo $value->address1.' '.$value->address2.' '.$value->pincode; ?></td>
                               <td class="text-start"><?php echo $value->message; ?></td>
                              <td class="text-start"><?php echo $value->created_at; ?></td>
                           
                            </tr>
      
                        <?php } } ?>
                        </tbody>
                      </table>
                    </div>
                       <div class="row">
               
                      <div class="col-sm-6 text-start">
                        <ul class="pagination">
                        <?php if ($pager):?>    
                          <?= $pager->makeLinks($page,$perPage, $total) ?>
                         <?php endif; ?>
                        </ul>
                       </div>
                      <div class="col-sm-6 text-end">Showing <?php echo $offset; ?> to <?php echo $offset+count($detail); ?> of <?php echo $total; ?> (<?php echo $pages; ?> Pages)
                      </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php $this->endSection(); ?>

