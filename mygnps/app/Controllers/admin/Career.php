<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\module\CareerModel;
use App\Models\module\CareerEnquiryModel;
use App\Models\coreModule\SettingModel;
use App\Models\module\CareerBenefitsModel;
use App\Models\module\CareerGalleryModel;
use App\Models\module\CareerCoreValueModel;


class Career extends BaseController
{
   
    public function __construct()
	{

	    $settingModel = new SettingModel();
        $default_img = $settingModel->asObject()->where(array('key'=>'config_logo'))->first();
        $this->config_logo = $default_img->value; 
             
	}


  public function career_heading()
  {
      $data['page_title']     = 'Career Heading';
      $data['detail']         = $this->AdminModel->all_fetch("career_heading",null);
      echo view('admin/cms/career_heading',$data);
  }

  public function add_career_heading($id=false)
  {
        
  if(@$id) {
    
      $data['page_title'] = ' Edit Heading';
      $data['form_action'] ='admin/add_career_heading/'.$id;
      $row = $this->AdminModel->fs('career_heading',array('id'=>$id));
      $data['heading1'] = $row->heading1;
      $data['description1'] = $row->description1;
      $data['img1'] = $row->img1;
      $data['heading2'] = $row->heading2;
      $data['description2'] = $row->description2;
      $data['heading3'] = $row->heading3;
      $data['description3'] = $row->description3;
      
      $data['status'] = $row->status;
           
      }else{
      
      $data['page_title'] = ' Add Heading';
      $data['form_action'] ='admin/add_career_heading';
      $data['heading1'] = '';
      $data['description1'] = '';
      $data['img1'] = '';
      $data['heading2'] = '';
      $data['description2'] = '';
      $data['heading3'] = '';
      $data['description3'] = '';
      
      $data['status'] = '';
  
      }
  
     
      if ($this->request->getMethod()=='post') {
  
      $rules = [
        'heading1'      =>  'trim',
      ];     
          
      if ($this->validate($rules)==false) {
          $data['validation'] = $this->validator;
          
       } else{
       
      $save= array();
      $save['heading1'] = $this->request->getVar('heading1');    
      $save['description1'] = $this->request->getVar('description1');
      $save['heading2'] = $this->request->getVar('heading2');
      $save['description2'] = $this->request->getVar('description2');
      $save['heading3'] = $this->request->getVar('heading3');
      $save['description3'] = $this->request->getVar('description3');
      
      $save['status']   = $this->request->getVar('status');

      if(!empty($_FILES['img1']['name'])){
        $file = $this->request->getFile('img1');
        if($file->isValid() && !$file->hasMoved()){
          $file_name = $file->getRandomName();
          if($file->move('uploads/images/', $file_name)){
            $save['img1'] =  'uploads/images/'.$file_name;
          }
        }else{
          throw new \RuntimeException($file->getErrorString().'('.$file->getError().')');
          exit;
        }
      }

      
       
        if ($id) {
                
            $result=  $this->AdminModel->updateData('career_heading',$save,array('id'=>$id));
            if ($result) {
            $this->session->setFlashdata('success','Record Update successfully');
            return redirect()->to('admin/add_career_heading/'.$id);
            }else{
            $this->session->setFlashdata('error','Record not update');
            return redirect()->to('admin/add_career_heading/'.$id);
            }
        }else{
  
          
           $result=  $this->AdminModel->insertData('career_heading',$save);
            if ($result) {
           
            $this->session->setFlashdata('success','Record insert successfully');
            return redirect()->to('admin/career_heading');
            }else{
            $this->session->setFlashdata('error','Record not insert');
            return redirect()->to('admin/add_career_heading');
            }
  
        }
  
    }
  
    }
   echo view('admin/cms/add_career_heading',$data);

  }

  // Career Benefits
  
function career_benefits(){
	$model = new CareerBenefitsModel();
	$permission = $this->AdminModel->permission($this->uri->getSegment(2));
	if(empty($permission)){
	 return redirect()->to('admin/permission-denied');
	}    
		
	$data['page_title'] = 'All Career Benefits List';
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
	$data['config_logo'] = $this->config_logo;
	echo view('admin/module/career_benefits',$data);

	}


	function add_career_benefits($id=false)
	{    

	$model = new CareerBenefitsModel();	
	if(!empty($id)) {
	$data['page_title'] = ' Edit Career Benefits';
	$data['form_action'] ='admin/add_career_benefits/'.$id;
	$row = $model->asObject()->where(array('id'=>$id))->first();
	$data['status'] = $row->status;
	$data['name'] = $row->name;
	$data['image'] = $row->image;  
	$data['sort_order'] = $row->sort_order;  
	$data['alt_tag'] = $row->alt_tag;  
	$data['description'] = $row->description;  
	}else{
	$data['page_title'] = ' Add Career Benefits';
	$data['form_action'] ='admin/add_career_benefits';
	$data['name'] = '';
	$data['status'] = '';
	$data['image'] =  '';
	$data['sort_order'] = ''; 
	$data['description'] = ''; 
	$data['alt_tag'] = '';  


	}
		
	if($this->request->getMethod()=='post'){
		$rules = [
			'name'=>'required|trim',
			'description'=>'required|trim',
			'alt_tag'=>'required|trim',
		];
	
		if ($this->validate($rules)==false) {
			$data['validation'] = $this->validator;
	} else{

	$save= array();
	$save['name'] = $this->request->getVar('name');
	$save['status'] = $this->request->getVar('status');
	$save['description'] = $this->request->getVar('description');
	$save['alt_tag'] = $this->request->getVar('alt_tag');
	$save['sort_order'] = $this->request->getVar('sort_order');

  $file = $this->request->getFile('image');
   if(!empty($file->getClientName())){
	if($file->isValid() && !$file->hasMoved()){
		$file_name = $file->getRandomName();
		if($file->move('uploads/images/', $file_name)){
			$save['image'] = 'uploads/images/'.$file_name;
		}
	 }else{
		throw new \RuntimeException($file->getErrorString().'('.$file->getError().')');
		exit;
	}
  }


	if ($id) {

		$save['modify_date'] = date('Y-m-d H:i:s');
		$result=  $model->update(array('id'=>$id),$save);
		if ($result) {
		$this->session->setFlashdata('success','Record Update successfully');
		return redirect()->to('admin/add_career_benefits/'.$id);
		}else{
		$this->session->setFlashdata('error','Record not update');
		return redirect()->to('admin/add_career_benefits/'.$id);
		}

	}else{

		$save['create_date'] = date('Y-m-d H:i:s');
		$save['modify_date'] = date('Y-m-d H:i:s');
		$result=  $model->insert($save);
		if ($result) {
		$this->session->setFlashdata('success','Record insert successfully');
		return redirect()->to('admin/career_benefits');
		}else{
			$this->session->setFlashdata('error','Record not insert');
			return redirect()->to('admin/add_career_benefits');
			}
		}
	 }
 }
  return view('admin/module/add_career_benefits',$data);
}


function delete_career_benefits()
	{
	$model = new CareerBenefitsModel();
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
  return redirect()->to('admin/career_benefits');
}
  // Gallery
  function careergalleries(){
    $model = new CareerGalleryModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if(empty($permission)){
     return redirect()->to('admin/permission-denied');
    }    
      
    $data['page_title'] = 'All Gallery List';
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
    $data['config_logo'] = $this->config_logo;
    echo view('admin/module/careergalleries',$data);
  
    }
  
  
    function add_careergalleries($id=false)
    {    
  
    $model = new CareerGalleryModel();	
    if(!empty($id)) {
    $data['page_title'] = ' Edit Gallery';
    $data['form_action'] ='admin/add_careergalleries/'.$id;
    $row = $model->asObject()->where(array('id'=>$id))->first();
    $data['status'] = $row->status;
    $data['image'] = $row->image;  
    $data['sort_order'] = $row->sort_order;  
    $data['alt_tag'] = $row->alt_tag;  
    }else{
    $data['page_title'] = ' Add Gallery';
    $data['form_action'] ='admin/add_careergalleries';
    $data['status'] = '';
    $data['image'] =  '';
    $data['sort_order'] = ''; 
    $data['alt_tag'] = ''; 
    }
      
    if($this->request->getMethod()=='post'){
      $rules = [
        'alt_tag'=>'required|trim',
        'sort_order'=>'required|trim',
        'status'=>'required|trim',
      ];
    
      if ($this->validate($rules)==false) {
        $data['validation'] = $this->validator;
    } else{
  
    $save= array();
    $save['alt_tag'] = $this->request->getVar('alt_tag');
    $save['status'] = $this->request->getVar('status');
    $save['sort_order'] = $this->request->getVar('sort_order');
  
    $file = $this->request->getFile('image');
     if(!empty($file->getClientName())){
    if($file->isValid() && !$file->hasMoved()){
      $file_name = $file->getRandomName();
      if($file->move('uploads/images/', $file_name)){
        $save['image'] = 'uploads/images/'.$file_name;
      }
     }else{
      throw new \RuntimeException($file->getErrorString().'('.$file->getError().')');
      exit;
    }
    }
  
  
    if ($id) {
  
      $save['modify_date'] = date('Y-m-d H:i:s');
      $result=  $model->update(array('id'=>$id),$save);
      if ($result) {
      $this->session->setFlashdata('success','Record Update successfully');
      return redirect()->to('admin/add_careergalleries/'.$id);
      }else{
      $this->session->setFlashdata('error','Record not update');
      return redirect()->to('admin/add_careergalleries/'.$id);
      }
  
    }else{
  
      $save['create_date'] = date('Y-m-d H:i:s');
      $save['modify_date'] = date('Y-m-d H:i:s');
      $result=  $model->insert($save);
      if ($result) {
      $this->session->setFlashdata('success','Record insert successfully');
      return redirect()->to('admin/add_careergalleries');
      }else{
        $this->session->setFlashdata('error','Record not insert');
        return redirect()->to('admin/add_careergalleries');
        }
      }
     }
   }
    return view('admin/module/add_careergalleries',$data);
  }
  
  
  function delete_careergalleries()
    {
    $model = new CareerGalleryModel();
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
    return redirect()->to('admin/careergalleries');
  }
  // Career Core Value
  function career_core_value(){
    $model = new CareerCoreValueModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if(empty($permission)){
     return redirect()->to('admin/permission-denied');
    }    
      
    $data['page_title'] = 'All Core Value List';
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
    $data['config_logo'] = $this->config_logo;
    echo view('admin/module/career_core_value',$data);
  
    }
  
  
    function add_career_core_value($id=false)
    {    
  
    $model = new CareerCoreValueModel();	
    if(!empty($id)) {
    $data['page_title'] = ' Edit Core Value';
    $data['form_action'] ='admin/add_career_core_value/'.$id;
    $row = $model->asObject()->where(array('id'=>$id))->first();
    $data['status'] = $row->status;
    $data['name'] = $row->name;  
    $data['description'] = $row->description;  
    $data['sort_order'] = $row->sort_order;  
    }else{
    $data['page_title'] = ' Add Core Value';
    $data['form_action'] ='admin/add_career_core_value';
    $data['status'] = '';
    $data['name'] =  '';
    $data['sort_order'] = ''; 
    $data['description'] = ''; 
    }
      
    if($this->request->getMethod()=='post'){
      $rules = [
        'sort_order'=>'required|trim',
        'status'=>'required|trim',
        'description'=>'required|trim',
        'name'=>'required|trim',
      ];
    
      if ($this->validate($rules)==false) {
        $data['validation'] = $this->validator;
    } else{
  
    $save= array();
    $save['status'] = $this->request->getVar('status');
    $save['name'] = $this->request->getVar('name');
    $save['description'] = $this->request->getVar('description');
    $save['sort_order'] = $this->request->getVar('sort_order');
  

  
    if ($id) {
  
      $save['modify_date'] = date('Y-m-d H:i:s');
      $result=  $model->update(array('id'=>$id),$save);
      if ($result) {
      $this->session->setFlashdata('success','Record Update successfully');
      return redirect()->to('admin/add_career_core_value/'.$id);
      }else{
      $this->session->setFlashdata('error','Record not update');
      return redirect()->to('admin/add_career_core_value/'.$id);
      }
  
    }else{
  
      $save['create_date'] = date('Y-m-d H:i:s');
      $save['modify_date'] = date('Y-m-d H:i:s');
      $result=  $model->insert($save);
      if ($result) {
      $this->session->setFlashdata('success','Record insert successfully');
      return redirect()->to('admin/add_career_core_value');
      }else{
        $this->session->setFlashdata('error','Record not insert');
        return redirect()->to('admin/add_career_core_value');
        }
      }
     }
   }
    return view('admin/module/add_career_core_value',$data);
  }
  
  
  function delete_career_core_value()
    {
    $model = new CareerCoreValueModel();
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
    return redirect()->to('admin/career_core_value');
  }
   public function careers()
    {
        $model = new CareerModel();
        $data['page_title'] ='All Careers';
         // pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id','asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = round($data['total']/$data['perPage']);
		$data['offset'] = $data['page'] <=1?0:$data['page']*$data['perPage']-$data['perPage'];
	// end
        echo view('admin/module/careers',$data);
    }


    function add_career($id=false)
     {
    	
        $model = new CareerModel();
		    $data['CategoryList'] = $this->AdminModel->all_fetch('career_category', array('status' => 1), 'sort_order', 'asc');
		    $data['all_location'] = $this->AdminModel->all_fetch('career_location', array('status' => 1), 'sort_order', 'asc');
        if(!empty($id)) {
        
        $data['page_title'] = ' Edit Career';
        $data['form_action'] ='admin/add_career/'.$id;
        $row = $model->asObject()->find($id);
        
        $data['title'] =  $row->title;  
        $data['location'] =  $row->location;  
        $data['cat_id'] =  $row->cat_id;  
        $data['short_description'] = $row->short_description;
        $data['perfect_candidate'] = $row->perfect_candidate;
        $data['what_are_going_to_do'] = $row->what_are_going_to_do;
        $data['what_do_we_offer'] = $row->what_do_we_offer;
        $data['status'] = $row->status; 
        $data['salary'] = $row->salary; 
        $data['experience'] = $row->experience; 
        $data['jobType'] = $row->jobType; 
        $data['sort_order'] = $row->sort_order; 
        $data['pdf'] = $row->pdf; 
        $data['slug'] = $row->slug; 
        $data['metaTitle'] = $row->metaTitle; 
        $data['metaKeyword'] = $row->metaKeyword; 
        $data['metaDescription'] = $row->metaDescription; 
        $data['description'] = $row->description; 
                     
        }else{

        $data['page_title'] = ' Add Career';
        $data['form_action'] ='admin/add_career';
        $data['title'] = '';    
        $data['location'] = ''; 
        $data['cat_id'] = '';
        $data['pdf'] = ''; 
        $data['short_description'] = ''; 
        $data['perfect_candidate'] = ''; 
        $data['what_are_going_to_do'] = ''; 
        $data['what_do_we_offer'] = ''; 
        $data['status'] = '';
        $data['image'] = '';
        $data['sort_order'] = ''; 
        $data['slug'] = '';
        $data['metaTitle'] = ''; 
        $data['metaKeyword'] = ''; 
        $data['metaDescription'] = ''; 
        $data['salary'] = ''; 
        $data['experience'] = ''; 
        $data['jobType'] = ''; 
        $data['description'] = ''; 

        }
        
        if($this->request->getMethod()=='post'){
            
            $rules = [
                'title'=>'required|trim',
                'cat_id'=>'required|trim',
            ];
        
         if ($this->validate($rules)==false) {
                $data['validation'] = $this->validator;
          } else{
          $save= array();
          $save['title'] =     $this->request->getVar('title');
          $save['cat_id'] =     $this->request->getVar('cat_id');
          $save['location'] =     $this->request->getVar('location');
          $save['what_do_we_offer'] =     $this->request->getVar('what_do_we_offer');
          $save['perfect_candidate'] =     $this->request->getVar('perfect_candidate');
          $save['what_are_going_to_do'] =     $this->request->getVar('what_are_going_to_do');
          $save['short_description'] =     $this->request->getVar('short_description');
          $save['status'] =     $this->request->getVar('status');
          $save['sort_order'] =     $this->request->getVar('sort_order');
      		$save['description'] =     $this->request->getVar('description');
      		// $save['experience'] =     $this->request->getVar('experience');
      		$save['jobType'] =     $this->request->getVar('jobType');

          if($this->request->getVar('slug')){
            $save['slug'] =     sfu($this->request->getVar('slug'));  
          }else{
            $save['slug'] =     sfu($this->request->getVar('title'));
          }
         
          $save['metaTitle'] =     $this->request->getVar('metaTitle');
          $save['metaKeyword'] =     $this->request->getVar('metaKeyword');
          $save['metaDescription'] =     $this->request->getVar('metaDescription');
                                
           if(!empty($_FILES['pdf']['name'])){
      			$file = $this->request->getFile('pdf');
      			if($file->isValid() && !$file->hasMoved()){
      				$file_name = $file->getRandomName();
      				if($file->move('uploads/images/', $file_name)){
      					$save['pdf'] =  'uploads/images/'.$file_name;
      				}
      			}else{
      				throw new \RuntimeException($file->getErrorString().'('.$file->getError().')');
      				exit;
      			}
      		}
           

     
          if ($id) {
              $save['modify_date'] = date('Y-m-d H:i:s');
              $result = $model->update(array('id'=>$id),$save);
              if ($result) {
              $this->session->setFlashdata('success','Record Update successfully');
              return redirect()->to('admin/add_career/'.$id);
              }else{
              $this->session->setFlashdata('error','Record not update');
              return redirect()->to('admin/add_career/'.$id);
              }
          }else{
    
             $save['create_date'] = date('Y-m-d H:i:s');
             $save['modify_date'] = date('Y-m-d H:i:s');
             $result=  $model->insert($save);
              if ($result) {
             
              $this->session->setFlashdata('success','Record insert successfully');
              return redirect()->to('admin/careers');
              }else{
              $this->session->setFlashdata('error','Record not insert');
              return redirect()->to('admin/add_career');
              }
    
            }
    
          }
        }
        return view('admin/module/add_career',$data);
    
    }
    
    function delete_careers(){
        $model = new CareerModel();
      if ($this->request->getVar()) {
          $id = $this->request->getVar('selected');
         if ($id) {
             
            foreach($id as $value){
                $model->delete($value);
               }
           $this->session->setFlashdata('success','Record Delete successfully');
         }else{
          $this->session->setFlashdata('error','');
         }
         
        }
         
      return redirect()->to('admin/careers');
    }


//////////////////////////

 public function career_enquiry()
    {
       $model = new CareerEnquiryModel();
       $careerModel = new CareerModel();

        $data['page_title'] ='All Careers Enquiry';


        // pagination
        $data['perPage'] = 10;
        $data['detail'] = $model->asObject()->select('ce.*,cr.title as career_name')->join('careers cr','ce.job_id=cr.id')->orderBy('ce.id','desc')->paginate($data['perPage']);


        $data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

        $data['total'] = $model->countAllResults();

        $data['data'] = $model->paginate($data['perPage']);
        $data['pager'] = $model->pager;

        $data['pages'] = floor($data['total']/$data['perPage']);
        $data['offset'] = $data['page'] <=1?0:$data['page']*$data['perPage']-$data['perPage'];
         // end

        echo view('admin/module/career_enquiry',$data);
    }
    
    
    
    function delete_career_enquiry(){
       $model = new CareerEnquiryModel();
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
         
      return redirect()->to('admin/career_enquiry');
    }

    //opening Category
    //////////////////////////
	public function career_category()
	{

		$data['page_title'] = 'All Department';
		$data['details'] = $this->AdminModel->all_fetch('career_category', null);
		$data['config_logo'] = $this->config_logo;
		return view('admin/module/career_category', $data);

	}



	public function add_career_category($id = false)
	{


		if (!empty($id)) {
			$data['page_title'] = 'Edit Department';
			$data['form_action'] = 'admin/add_career_category/' . $id;
			$row = $this->AdminModel->fs('career_category', array('id' => $id));

			$data['name'] = $row->name;
			$data['sort_order'] = @$row->sort_order;
			$data['status'] = $row->status;

		} else {

			$data['page_title'] = 'Add Department';
			$data['form_action'] = 'admin/add_career_category';
			$data['name'] = '';
			$data['status'] = '';
			$data['sort_order'] = '';
		}

		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => ['label' => 'Name', 'rules' => 'trim']

			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['sort_order'] = $this->request->getVar('sort_order');
				$save['status'] = $this->request->getVar('status');
				$save['name'] = $this->request->getVar('name');


				if ($id) {
					$save['id'] = $id;
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $this->AdminModel->updateData('career_category', $save, array('id' => $id));
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_career_category/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_career_category/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $this->AdminModel->insertData('career_category', $save);
					if ($result) {

						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/career_category');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/career_category');
					}

				}

			}
		}
		return view('admin/module/add_career_category', $data);

	}



	function delete_career_category()
	{

		if ($this->request->getVar('selected')) {
			$id = $this->request->getVar('selected');

			if ($id) {
				foreach ($id as $key => $value) {
					$this->AdminModel->deleteData('career_category', array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}

		}

		return redirect()->to('admin/career_category');
	}
  public function career_location()
	{

		$data['page_title'] = 'All Location';
		$data['details'] = $this->AdminModel->all_fetch('career_location', null);
		$data['config_logo'] = $this->config_logo;
		return view('admin/module/career_location', $data);

	}



	public function add_career_location($id = false)
	{


		if (!empty($id)) {
			$data['page_title'] = 'Edit Location';
			$data['form_action'] = 'admin/add_career_location/' . $id;
			$row = $this->AdminModel->fs('career_location', array('id' => $id));

			$data['name'] = $row->name;
			$data['sort_order'] = @$row->sort_order;
			$data['status'] = $row->status;

		} else {

			$data['page_title'] = 'Add Location';
			$data['form_action'] = 'admin/add_career_location';
			$data['name'] = '';
			$data['status'] = '';
			$data['sort_order'] = '';
		}

		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => ['label' => 'Name', 'rules' => 'trim']

			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['sort_order'] = $this->request->getVar('sort_order');
				$save['status'] = $this->request->getVar('status');
				$save['name'] = $this->request->getVar('name');


				if ($id) {
					$save['id'] = $id;
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $this->AdminModel->updateData('career_location', $save, array('id' => $id));
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_career_location/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_career_location/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $this->AdminModel->insertData('career_location', $save);
					if ($result) {

						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/career_location');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/career_location');
					}

				}

			}
		}
		return view('admin/module/add_career_location', $data);

	}



	function delete_career_location()
	{

		if ($this->request->getVar('selected')) {
			$id = $this->request->getVar('selected');

			if ($id) {
				foreach ($id as $key => $value) {
					$this->AdminModel->deleteData('career_location', array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}

		}

		return redirect()->to('admin/career_location');
	}
  //end here
}
