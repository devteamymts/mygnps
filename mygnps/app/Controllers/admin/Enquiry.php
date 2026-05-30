<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\module\EnquiryModel;
use App\Models\module\ProductEnquiry;
use App\Models\coreModule\SettingModel;

class Enquiry extends BaseController
{


  public function __construct()
	{

	    $settingModel = new SettingModel();
        $default_img = $settingModel->asObject()->where(array('key'=>'config_logo'))->first();
        $this->config_logo = $default_img->value; 
             
	}


   public function enquiry()
    {
       $model = new EnquiryModel();
        $data['page_title'] ='All Enquiry List';

        // pagination
        $data['perPage'] = 10;
        $data['detail'] = $model->asObject()->orderBy('id','asc')->paginate($data['perPage']);
        $data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

        $data['total'] = $model->countAllResults();

        $data['data'] = $model->paginate($data['perPage']);
        $data['pager'] = $model->pager;

        $data['pages'] = floor($data['total']/$data['perPage']);
        $data['offset'] = $data['page'] <=1?0:$data['page']*$data['perPage']-$data['perPage'];
         // end

        echo view('admin/module/enquiry',$data);
    }
    
    
    
    function delete_enquiry(){
       $model = new EnquiryModel();
      if ($this->request->getVar()) {
          $id = $this->request->getVar('selected');
         if ($id) {
             
            foreach($id as $value){
                $model->delete(array('id'=>$value));
               }
           $this->session->setFlashdata('success','Record Delete successfully');
         }else{
          $this->session->setFlashdata('error','');
         }
         
        }
         
      return redirect()->to('admin/enquiry');
    }

    public function product_purchase_enquiry()
    {
       $model = new ProductEnquiry();
        $data['page_title'] ='All Enquiry List';

        // pagination
        $data['perPage'] = 10;
        $data['detail'] = $model->asObject()->orderBy('id','asc')->paginate($data['perPage']);
        $data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

        $data['total'] = $model->countAllResults();

        $data['data'] = $model->paginate($data['perPage']);
        $data['pager'] = $model->pager;

        $data['pages'] = floor($data['total']/$data['perPage']);
        $data['offset'] = $data['page'] <=1?0:$data['page']*$data['perPage']-$data['perPage'];
         // end

        echo view('admin/module/product_purchase_enquiry',$data);
    }
    
    
    
    function delete_product_purchase_enquiry(){
       $model = new ProductEnquiry();
      if ($this->request->getVar()) {
          $id = $this->request->getVar('selected');
         if ($id) {
             
            foreach($id as $value){
                $model->delete(array('id'=>$value));
               }
           $this->session->setFlashdata('success','Record Delete successfully');
         }else{
          $this->session->setFlashdata('error','');
         }
         
        }
         
      return redirect()->to('admin/product_purchase_enquiry');
    }


}
