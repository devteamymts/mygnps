<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\coreModule\SettingModel;
use App\Models\module\BlogModel;
use App\Models\module\MediaModel;
use App\Models\module\TestimonialModel;
use CodeIgniter\I18n\Time;
use Config\Database;

class Frontend extends BaseController
{



	public function __construct()
	{

	    $session = \Config\Services::session();
	    // $session->get('userDetail');
        $settingModel = new SettingModel();
        $default_img = $settingModel->asObject()->where(array('key'=>'config_logo'))->first();
        $this->config_logo = $default_img->value; 
		$this->db1 = Database::connect('db1');
             
	}


    public function index()
    {
		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
		$data['all_notice_board'] 			= $this->AdminModel->all_fetch('notice_board',array('status'=>1),'sortOrder','ASC');
		$data['fetch_heading'] 		= $this->AdminModel->fs('home_heading',array('status'=>1));
		$data['all_banner'] 		= $this->AdminModel->all_fetch('banner',array('status'=>1),'sort_order','ASC');
		$data['all_blogs'] 		= $this->AdminModel->all_fetch('blogs',array('status'=>1),'sort_order','ASC');
		$data['all_media'] 		= $this->AdminModel->all_fetch('media',array('status'=>1,'feature'=>1),'sort_order','ASC');
        $data['all_core_value'] 	= $this->AdminModel->all_fetch('about_core_value',array('status'=>1),'sortOrder','ASC');
		$data['all_galleries']      = $this->AdminModel->all_fetch('galleries',array('status'=>1),'sort_order','ASC');

	
		$data['all_home_key_usp'] 	= $this->AdminModel->all_fetch('home_key_usp',array('status'=>1),'sortOrder','ASC');
		$data['all_facilities'] 	= $this->AdminModel->all_fetch('facilities',array('status'=>1),'sortOrder','ASC');
		
		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
        $data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('status'=>1));
        $data['config_logo']        = $this->config_logo ;
        return view('frontend/index',$data);
    }
	public function aboutUs()
    {	
		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
		$data['fetch_heading'] 		= $this->AdminModel->fs('about_heading',array('status'=>1));
 		$data['all_infrastructure'] 	= $this->AdminModel->all_fetch('infrastructure',array('status'=>1),'sort_order','ASC');
 		$data['all_journeys'] 		= $this->AdminModel->all_fetch('journeys',array('status'=>1),'year','ASC');
		//$data['all_certificates'] 	= $this->AdminModel->all_fetch('certificates',array('status'=>1),'sort_order','ASC');
 		$data['all_core_value'] 	= $this->AdminModel->all_fetch('about_core_value',array('status'=>1),'sortOrder','ASC');
 		$data['all_experience'] 	= $this->AdminModel->all_fetch('milestones',array('status'=>1),'sortOrder','ASC');
 		$data['all_facilities'] 	= $this->AdminModel->all_fetch('facilities',array('status'=>1),'sortOrder','ASC');
// 		$data['all_teams'] 			= $this->AdminModel->all_fetch('teams',array('status'=>1,"type"=>1),'sort_order','ASC');
// 		$data['all_global_presence']= $this->AdminModel->all_fetch('global_presence',array('status'=>1),'sort_order','ASC');
   		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
   		$data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('status'=>1));
        $data['config_logo']        = $this->config_logo ;

        return view('frontend/about',$data);
    }
    
    
    public function our_curriculum()
    {	
		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
		//$data['fetch_heading'] 		= $this->AdminModel->fs('sustainability_heading',array('status'=>1));
		$data['all_curriculum']     = $this->AdminModel->all_fetch('curriculum',array('status'=>1),'sort_order','ASC');
		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
        //$data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('menu'=>$data['fetch_menu']->id));
        $data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('status'=>1));
        $data['config_logo']        = $this->config_logo ;
        return view('frontend/our_curriculum',$data);
    }
    

    
    public function leadership()
    {	
		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
		$data['fetch_heading'] 		= $this->AdminModel->fs('leadership_heading',array('status'=>1));
		$data['all_teams']          = $this->AdminModel->all_fetch('teams',array('status'=>1),'sort_order','ASC');
		
		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
        $data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('status'=>1));
        $data['config_logo']        = $this->config_logo ;
        return view('frontend/leadership',$data);
    }
    
    
//     public function sustainability()
//     {	
// 		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
// 		$data['fetch_heading'] 		= $this->AdminModel->fs('sustainability_heading',array('status'=>1));
// 		$data['all_categories']     = $this->AdminModel->all_fetch('sustainability_category',array('status'=>1),'sortOrder','ASC');
// 		$data['all_project'] 		= $this->AdminModel->all_fetch('sustainability_project',array('status'=>1),'sortOrder','ASC');
// 		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
//   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
//   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
//         $data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('status'=>1));
//         $data['config_logo']        = $this->config_logo ;
//         return view('frontend/sustainability',$data);
//     }
    
// 	public function infrastructure()
//     {	
// 		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
// 		$data['fetch_heading'] 		= $this->AdminModel->fs('infrastructure_heading',array('status'=>1));
// 		$data['all_infrastructure'] = $this->AdminModel->all_fetch('infrastructure',array('status'=>1,'type'=>1),'sort_order','ASC');
// 		$data['all_infrastructure_lab'] = $this->AdminModel->all_fetch('infrastructure',array('status'=>1,'type'=>2),'sort_order','ASC');
	
// 		$data['all_service'] 		= $this->AdminModel->all_fetch('infrastructure_service',array('status'=>1),'sort_order','ASC');
// 		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
//   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
//   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
//         $data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('status'=>1));
//         $data['config_logo']        = $this->config_logo ;
//         return view('frontend/infrastructure',$data);
//     }
    
    
    public function kindergarden()
    {	
		
		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
		$data['fetch_heading'] 		= $this->AdminModel->fs('kindergarden_heading',array('status'=>1));
		$data['all_categories']     = $this->AdminModel->all_fetch('kindergarden_category',array('status'=>1),'sortOrder','ASC');
		$data['all_galleries']      = $this->AdminModel->all_fetch('galleries',array('status'=>1),'sort_order','ASC');
		$data['all_blogs'] 		= $this->AdminModel->all_fetch('blogs',array('status'=>1),'sort_order','ASC');
		$data['all_value'] 		= $this->AdminModel->all_fetch('icon_value',array('status'=>1),'sort_order','ASC');
	
		//$data['all_service'] 		= $this->AdminModel->all_fetch('infrastructure_service',array('status'=>1),'sortOrder','ASC');
		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
        $data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('status'=>1));
        $data['config_logo']        = $this->config_logo ;
        return view('frontend/kindergarden',$data);
        
    }
    
    public function cbse_mandatory_disclosures()
    {	
		
		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
// 		$data['fetch_heading'] 		= $this->AdminModel->fs('cbsc_disclosures_heading',array('status'=>1));
		$data['all_categories']     = $this->AdminModel->all_fetch('cbsc_disclosures',array('status'=>1),'sortOrder','ASC');

	    $data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
        $data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('status'=>1));
        $data['config_logo']        = $this->config_logo ;
        return view('frontend/cbse_mandatory_disclosures',$data);
        
    }
    
    
    
    
    
    
    
    
   

// 	public function industries()
//     {	
// 		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
// 		$data['all_categories'] 		= $this->AdminModel->all_fetch('industries_category',array('status'=>1),'sortOrder','ASC');
// // 		$data['all_global_presence']= $this->AdminModel->all_fetch('global_presence',array('status'=>1),'sort_order','ASC');
// 		$data['all_clients']     = $this->AdminModel->all_fetch('clients',array('status'=>1),'sort_order','ASC');
// 		$data['all_industries_value']     = $this->AdminModel->all_fetch('industries_value',array('status'=>1),'sort_order','ASC');
// 		$data['all_industries_faq']     = $this->AdminModel->all_fetch('industries_faq',array('status'=>1),'sort_order','ASC');
		
// 		$data['fetch_heading'] 		= $this->AdminModel->fs('industries_heading',array('status'=>1));
// 		$data['all_home_key_usp'] 	= $this->AdminModel->all_fetch('home_key_usp',array('status'=>1),'sortOrder','ASC');
		
// 		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
//   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
//   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
//   		//$data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('menu'=>$data['fetch_menu']->id));
//         $data['config_logo']        = $this->config_logo ;

//         return view('frontend/industries',$data);
//     }
	

	
	// public function contactUs($product = false)
    // {	
		
	// 	$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
	// 	$data['fetch_heading'] 		= $this->AdminModel->fs('contact_heading',array('status'=>1));
	// 	$data['all_contact_info'] 		= $this->AdminModel->all_fetch('contact_info',array('status'=>1),'sort_order','ASC');
	// 	$data['all_facilities'] 	= $this->AdminModel->all_fetch('facilities',array('status'=>1),'sortOrder','ASC');
	// 	//$data['all_product'] 		= $this->AdminModel->all_fetch('product_category',array('status'=>1),'sort_order','ASC');
	// 	$data['fecth_setting'] 	    = websetting();
	// 	$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
   	// 	$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
   	// 	$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
	// 	$data['config_logo'] 		= $this->config_logo;
	// 	$data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('menu'=>$data['fetch_menu']->id));
        
	// 	$data['product_name']       = $product ;
    //     return view('frontend/contact',$data);
    // }
	public function contactUs($product = false)
	{
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
		
		$data['fetch_menu'] = $this->AdminModel->fs('front_menu', array('status' => 1, 'link' => $this->uri->getSegment(1)));
		$data['fetch_heading'] = $this->AdminModel->fs('contact_heading', array('status' => 1));
		$data['all_contact_info'] = $this->AdminModel->all_fetch('contact_info', array('status' => 1), 'sort_order', 'ASC');
		$data['all_facilities'] = $this->AdminModel->all_fetch('facilities', array('status' => 1), 'sortOrder', 'ASC');
		//$data['all_product'] 		= $this->AdminModel->all_fetch('product_category',array('status'=>1),'sort_order','ASC');
		$data['fecth_setting'] = websetting();
		$data['metaTitle'] = $data['fetch_menu']->metaTitle;
		$data['metaKeyword'] = $data['fetch_menu']->metaKeyword;
		$data['metaDescription'] = $data['fetch_menu']->metaDescription;
		$data['config_logo'] = $this->config_logo;
		$data['fetch_footer'] = $this->AdminModel->fs('reach', array('menu' => $data['fetch_menu']->id));
		$sql = ' select * from classes';
		$query = $this->db1->query($sql);
		$data['classes'] = $query->getResult();
		$sql1 = ' select * from categories';
		$query = $this->db1->query($sql1);
		$data['categories'] = $query->getResult();
		// print_r($data['classes']);die;
		$data['product_name'] = $product;
		return view('frontend/contact', $data);
	}


	public function career()
    {	
		$data['fetch_menu'] 		= $this->AdminModel->fs('front_menu',array('status'=>1,'link'=>$this->uri->getSegment(1)));
		$data['fetch_heading'] 		= $this->AdminModel->fs('career_heading',array('status'=>1));
		$data['all_location'] 		= $this->AdminModel->all_fetch('career_location',array('status'=>1),'name','ASC');
		$data['all_department'] 	= $this->AdminModel->all_fetch('career_category',array('status'=>1),'name','ASC');
		$data['all_jobs'] 			= $this->AdminModel->all_fetch('careers',array('status'=>1),'sort_order','ASC');
		$data['all_career_benefits'] 			= $this->AdminModel->all_fetch('career_benefits',array('status'=>1),'sort_order','ASC');
		$data['fecth_setting'] 	    = websetting();
		$data['metaTitle'] 			= $data['fetch_menu']->metaTitle;
   		$data['metaKeyword'] 		= $data['fetch_menu']->metaKeyword;
   		$data['metaDescription'] 	= $data['fetch_menu']->metaDescription;
   		$data['fetch_footer'] 		= $this->AdminModel->fs('reach',array('menu'=>$data['fetch_menu']->id));
        $data['config_logo']        = $this->config_logo ;

        return view('frontend/current_opening',$data);
    }
    public function filter_job_data(){
            $where['status']      = 1;
            if(!empty($_POST['department'])){
            $where['cat_id']      = $_POST['department'];
            }
            if(!empty($_POST['location'])){
            $where['location']      = $_POST['location'];
            }
            
        	$all_jobs			= $this->AdminModel->all_fetch('careers',$where,'sort_order','ASC');
        	if(count($all_jobs) >= 1){
                    $i=1; 
                      foreach($all_jobs as $jobs){ 
                        $location = $this->AdminModel->fs('career_location',array('id'=>$jobs->location));
                        $class = $i ==1 ? 'show':'';
                        
                    echo '<div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne'.$jobs->id.'">
                            <button class="accordion-button  " type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne'.$jobs->id.'" aria-expanded="true"
                                aria-controls="collapseOne'.$jobs->id.'">
                                <div class="acc_btn">
                                    <h4>'.$jobs->title.'</h4>
                                    <p>'.$location->name.'</p>
                                    <p>'.$jobs->jobType.'</p>
                                    <span>+</span>
                                    <span class="minus">-</span>
                                </div>
                            </button>
                        </h2>

                        <div id="collapseOne'.$jobs->id.'" class="accordion-collapse collapse '.$class.'"
                            aria-labelledby="headingOne'.$jobs->id.'" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="pb-4 ">
                                    <p>'.$jobs->short_description.'</p>
                                    <a href="'.base_url('apply/').$jobs->slug.'" class="learn_btn mt-4">Apply
                                        Now <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M1.123 7.04a1 1 0 0 0 0 2zm14.952 1.707a1 1 0 0 0 0-1.414L9.711.969a1 1 0 0 0-1.414 1.414l5.657 5.657-5.657 5.657A1 1 0 0 0 9.71 15.11zM1.123 9.04h14.245v-2H1.123z"
                                                fill="#0068B4"></path>
                                        </svg></a>
                                </div>
                            </div>
                        </div>
                    </div>';
                     $i++;
                     }  }else{
                         echo 'no data found';
                     }   
    
        
    }
	public function career_detail()
    {	
		$data['fetch_job'] 			= $this->AdminModel->fs('careers',array('status'=>1,'slug'=>$this->uri->getSegment(2)));
		$data['location']			= $this->AdminModel->fs('career_location',array('id'=>$data['fetch_job']->location));
	    $data['fetch_heading'] 		= $this->AdminModel->fs('career_heading',array('status'=>1));
	    $data['all_jobs'] 			= $this->AdminModel->all_fetch('careers',array('status'=>1),'sort_order','ASC');
   		$data['metaTitle'] 			= $data['fetch_job']->metaTitle;
   		$data['metaKeyword'] 		= $data['fetch_job']->metaKeyword;
   		$data['metaDescription'] 	= $data['fetch_job']->metaDescription;
		$date1 = Time::parse($data['fetch_job']->create_date);
		$date2 = Time::parse(date('Y-m-d'));
		   
		$interval = $date1->difference($date2);
		$data['days'] = $interval->getDays();

        return view('frontend/apply',$data);
    }
	
	public function searchData(){
	$search ='';
		if(!empty($this->request->getVar('search'))){
			$search = $this->request->getVar('search');
		}
		$all_product = $this->db->table('product')->where('status',1)->groupStart()->like('name',$search, 'both')->orLike('description',$search, 'both')->groupEnd()->get()->getResult();
		$all_blogs = $this->db->table('blogs')->where('status',1)->groupStart()->like('title',$search, 'both')->orLike('description',$search, 'both')->groupEnd()->get()->getResult();
		$all_media = $this->db->table('media')->where('status',1)->groupStart()->like('title',$search, 'both')->orLike('description',$search, 'both')->groupEnd()->get()->getResult();
			
    		if (!empty($all_product)) {
            foreach ($all_product as $product) {
            echo '<li><a href="' . base_url('product-details/' . $product->slug) . '">' . $product->name . '</a></li>';
                }
            }
            if (!empty($all_blogs)) {
            foreach ($all_blogs as $blogs) {
            echo '<li><a href="' . base_url('blog-details/' . $blogs->slug) . '">' . $blogs->title . '</a></li>';
                }
            }
             if (!empty($all_media)) {
            foreach ($all_media as $media) {
                $url = $media->category == 4 ?'news-details' :'event-details';
            echo '<li><a href="' . base_url($url.'/' . $media->slug) . '">' . $media->title . '</a></li>';
                }
            }

	}
	
    function send_enquiry(){
    	
        $array = array();
        $array['msg'] = '';
        $rules =[
    		'name'=>['label'=>'Name','rules'=>'trim|htmlspecialchars|required'],
    		'email'=>['label'=>'Email','rules'=>'trim|htmlspecialchars|required|valid_email'],
    		'designation'=>['label'=>'Designation','rules'=>'trim'],
    		'address1'=>['label'=>'address1','rules'=>'trim'],
    		'address2'=>['label'=>'address2','rules'=>'trim'],
    		'pincode'=>['label'=>'pincode','rules'=>'trim'],
    		'message'=>['label'=>'message','rules'=>'trim'],
    		'number'=>['label'=>'number','rules'=>'trim']
        ];
    
    
       if ($this->validate($rules)==FALSE) {
          $array['status'] = 0;
          $array['email'] = $this->validation->getError('email');
          $array['number'] = $this->validation->getError('number');
          $array['name'] = $this->validation->getError('name');
          $array['message'] = $this->validation->getError('message');
          $array['product_category'] = $this->validation->getError('product_category');
          $array['designation'] = $this->validation->getError('designation');
          $array['address1'] = $this->validation->getError('address1');
          $array['address2'] = $this->validation->getError('address2');
          $array['pincode'] = $this->validation->getError('pincode');
          echo json_encode($array);
        }else
        {
        	$save = array();
    		$save['email'] = $this->request->getVar('email');
    		$save['number'] = $this->request->getVar('number');
    		$save['name'] = $this->request->getVar('name');
    		$save['message'] = $this->request->getVar('message');
    		$save['product_category'] = json_encode($this->request->getVar('product_category'));
    		$save['designation'] = $this->request->getVar('designation');
    		$save['address1'] = $this->request->getVar('address1');
    		$save['address2'] = $this->request->getVar('address2');
    		$save['pincode'] = $this->request->getVar('pincode');
    
    	
    		$result = $this->AdminModel->insertData('product_purchase_enquiry',$save);
    		if(!empty($result)){
    			$array['status'] = 1;
    			$array['msg'] ='Enquiry Sent Succesfully';
    			echo json_encode($array);
    			}else{
    			$array['status'] = 0;
    			$array['msg'] ='Something went wrong please retry';
    			echo json_encode($array); 
    			}
       }
    }

    function join_our_enquiry(){
	
            $array = array();
            $array['msg'] = '';
            $rules =[
        		'fname'=>['label'=>'First Name','rules'=>'trim|htmlspecialchars|required'],
        		'email'=>['label'=>'Email','rules'=>'trim|htmlspecialchars|required|valid_email'],
        		'message'=>['label'=>'message','rules'=>'trim'],
        		'number'=>['label'=>'number','rules'=>'trim']
            ];
        
        
           if ($this->validate($rules)==FALSE) {
              $array['status']  = 0;
              $array['email']   = $this->validation->getError('email');
              $array['number']  = $this->validation->getError('number');
              $array['fname']   = $this->validation->getError('fname');
              //$array['lname']   = $this->validation->getError('lname');
              $array['message'] = $this->validation->getError('message');
             
              echo json_encode($array);
              
            }else
            {
            	$save = array();
        		$save['email']    = $this->request->getVar('email');
        		$save['phone']   = $this->request->getVar('number');
        		$save['fname']    = $this->request->getVar('fname');
        		$save['lname']    = $this->request->getVar('lname');
        		$save['message']  = $this->request->getVar('message');
        	
                $result = $this->AdminModel->insertData('join_our_enquiry',$save);
        		if(!empty($result)){
        			$array['status'] = 1;
        			$array['msg'] ='Enquiry Sent Succesfully';
        			echo json_encode($array);
        			}else{
        			$array['status'] = 0;
        			$array['msg'] ='Something went wrong please retry';
        			echo json_encode($array); 
        		}
           }
    }


    //contact enquiry
   function contact_send_enquiry()
	{

		$array = array();

		$array['msg'] = '';
		$rules = [

			'first_name' => [
				'label' => 'first_name',
				'rules' => 'trim|required'
			],

			'last_name' => [
				'label' => 'last_name',
				'rules' => 'trim|required'
			],

			'dob' => [
				'label' => 'date_of_birth',
				'rules' => 'trim|required'
			],

			'gender' => [
				'label' => 'Gender',
				'rules' => 'trim|required'
			],


			'father_name' => [
				'label' => 'Father_name',
				'rules' => 'trim|required'
			],

			'father_mobile_no' => [
				'label' => 'Father mobile number',
				'rules' => 'trim|regex_match[/^[0-9]{10}$/]'
			],


			// 'mother_name' => [
			// 	'label' => 'Mother Name',
			// 	'rules' => 'trim|required'
			// ],
			// 'mother_salutation' => [
			// 	'label' => 'Mother Salutation',
			// 	'rules' => 'trim|required'
			// ],
			'father_salutation' => [
				'label' => 'Father Salutation',
				'rules' => 'trim|required'
			],

			// 'mother_mobile_no' => [
			// 	'label' => 'Mother mobile number',
			// 	'rules' => 'trim|regex_match[/^[0-9]{10}$/]'
			// ],

			'address_line_1' => [
				'label' => 'Address',
				'rules' => 'trim'
			],
			// 'category' => [
			// 	'label' => 'Category',
			// 	'rules' => 'required'
			// ],

			'class' => [
				'label' => 'Class',
				'rules' => 'trim|required'
			],
		];

		if ($this->validate($rules) == FALSE) {
			$array['status'] = 0;
			//$array['email'] = $this->validation->getError('email');
			//$array['phone'] = $this->validation->getError('phone');
			$array['first_name'] = $this->validation->getError('first_name');
			$array['last_name'] = $this->validation->getError('last_name');
			$array['gender'] = $this->validation->getError('gender');
			$array['father_name'] = $this->validation->getError('father_name');
			$array['father_mobile_no'] = $this->validation->getError('father_mobile_no');
			// $array['mother_name'] = $this->validation->getError('mother_name');
			// $array['mother_mobile_no'] = $this->validation->getError('mother_mobile_no');
			$array['address_line_1'] = $this->validation->getError('address_line_1');
			// $array['category'] = $this->validation->getError('category');
			$array['father_salutation'] = $this->validation->getError('father_salutation');
			// $array['mother_salutation'] = $this->validation->getError('mother_salutation');
			$array['dob'] = $this->validation->getError('dob');
			$array['class'] = $this->validation->getError('class');

			echo json_encode($array);
		} else {
			$product = $this->request->getVar('product') ? ' | ' . $this->request->getVar('product') : '';
			$save = array();
			//$save['email'] = $this->request->getVar('email');
			//$save['phone'] = $this->request->getVar('phone');
			$save['first_name'] = $this->request->getVar('first_name');
			$save['last_name'] = $this->request->getVar('last_name');
			$save['father_name'] = $this->request->getVar('father_name');
			// $save['mother_name'] = $this->request->getVar('mother_name');
			$save['father_mobile_no'] = $this->request->getVar('father_mobile_no');
			// $save['mother_mobile_no'] = $this->request->getVar('mother_mobile_no');
			$save['address_line1'] = $this->request->getVar('address_line_1');
			// $save['category_id'] = $this->request->getVar('category');
			// $save['message'] = $this->request->getVar('message');
			$save['class'] = $this->request->getVar('class');
			// $save['first_language'] = $this->request->getVar('first_language');
			// $save['mother_salutation'] = $this->request->getVar('mother_salutation');
			$save['father_salutation'] = $this->request->getVar('father_salutation');
			$save['gender'] = $this->request->getVar('gender');
			// $save['year'] = $this->request->getVar('year');
			$save['date_of_birth'] = $this->request->getVar('dob');
			$save['source'] = $this->request->getVar('source');
			$save['status'] = 'active';

			$save['date'] = date('Y-m-d');
			$save['follow_up_date'] = date(
				'Y-m-d',
				strtotime($save['date'] . ' +3 days')
			);

			$sql = "SELECT MAX(id) AS id FROM enquiry";
			$query = $this->db1->query($sql);

			$row = $query->getRowArray();

			$last_record_id = (int) ($row['id'] ?? 0);

			$save['enquiry_no'] = date('dmY') . ($last_record_id + 1);

			// $result = $this->AdminModel->insertData1('enquiry', $save);

			$builder = $this->db1->table('enquiry', false);
			$builder->insert($save);

			$insert_id = $this->db1->insertID();

			if ($insert_id > 0) {
				$array['status'] = 1;
				$array['msg'] = 'Request send successfully';
				echo json_encode($array);
			} else {
				$array['status'] = 0;
				$array['msg'] = 'Something went wrong';
				echo json_encode($array);
			}

		}
	}
	function save_career_enquiry()
	{
		$array = array();

		if ($this->request->getMethod() == 'post') {

			$rules = [
				'fname' => ['label' => 'First Name', 'rules' => 'required|min_length[3]|max_length[256]'],
				//'name' =>['label'=>' Name','rules'=>'required|min_length[3]|max_length[256]'],
				'grade' => ['label' => ' Grade', 'rules' => 'required'],
				'gender' => ['label' => 'Gender', 'rules' => 'required'],
				'year' => ['label' => 'Year', 'rules' => 'required'],
				'first_language' => ['label' => 'First language', 'rules' => 'required'],
				//'designation' =>['label'=>'designation','rules'=>'required'],
				//'phone' =>['label'=>'Mobile','rules'=>'required|min_length[10]|max_length[11]'],
				//'email' =>['label'=>'Email','rules'=>'required|valid_email|max_length[256]'],
				//'resume' => ['label' =>'Resume','rules'=>'uploaded[resume]|mime_in[resume,application/msword,application/pdf,text/plain,application/vnd.openxmlformats-officedocument.wordprocessingml.document]|max_size[resume,4096]','errors' => [
				//   'uploaded' => 'Please upload resume file','mime_in'=>'Upload file is not a valid type accept only text,word,pdf,PDF file !'
				// ],]
			];

			if ($this->validate($rules) == false) {
				$array['status'] = 0;
				$array['fname'] = $this->validation->getError('fname');
				$array['grade'] = $this->validation->getError('grade');
				$array['gender'] = $this->validation->getError('gender');
				$array['year'] = $this->validation->getError('year');
				$array['first_language'] = $this->validation->getError('first_language');
				//$array['email'] = $this->validation->getError('email');
				//$array['phone'] = $this->validation->getError('phone');
				//$array['resume'] = $this->validation->getError('resume');
				//$array['designation'] = $this->validation->getError('designation');

				echo json_encode($array);

			} else {

				$save = array();
				$save['first_name'] = $this->request->getVar('fname');
				$save['last_name'] = $this->request->getVar('lname');
				$save['middle_name'] = $this->request->getVar('mname');
				$save['grade'] = $this->request->getVar('grade');
				$save['first_language'] = $this->request->getVar('first_language');
				$save['gender'] = $this->request->getVar('gender');
				$save['year'] = $this->request->getVar('year');
				$save['message'] = $this->request->getVar('message');
				// 		$save['email'] = $this->request->getVar('email');
// 		$save['phone'] = $this->request->getVar('phone');
// 		$save['designation'] = $this->request->getVar('designation');
				$save['create_date'] = date('Y-m-d H:i:s');

				// 		$file = $this->request->getFile('resume');
// 		if(!empty($_FILES['resume']['name'])){
// 		 if($file->isValid() && !$file->hasMoved()){
// 		   $file_name = $file->getRandomName();
// 		   if($file->move('uploads/resume/', $file_name)){
// 			 $save['resume'] = 'uploads/resume/'.$file_name;
// 		   }
// 		}
// 		}


				$result = $this->AdminModel->insertData('career_enquiry', $save);
				if ($result) {
					$array['status'] = 1;
					$array['msg'] = 'Request send successfully';
					echo json_encode($array);
					//mail end here

				} else {
					$array['status'] = 0;
					$array['msg'] = 'Something went wrong please retry';
					echo json_encode($array);
				}


			}
		}
	}
    function emailSubscribe(){
	$array = array();
	  
	  if ($this->request->getMethod()=='post') {
  
		$rules = [
		  'email' =>['label'=>'Email','rules'=>'required|valid_email|max_length[256]']
		];
  
		if ($this->validate($rules)==false) {
		  $array['status']=0;
		  $array['email'] = $this->validation->getError('email');
		   echo json_encode($array);
	   
		}else{
		
		$save = array();

		$save['email'] = $this->request->getVar('email');
	
	    $check_count =  $this->AdminModel->all_fetch('email_subscriber',$save);
	   
	    if(count($check_count) < 1){
	       $result = $this->AdminModel->insertData('email_subscriber',$save);
		if ($result) {
			$array['status'] = 1;
			$array['msg']= 'Request send successfully';
				  echo json_encode($array);
			  //mail end here
		  
		}else{
		  $array['status'] = 0;
		  $array['msg']= 'Something went wrong please retry';
		  echo json_encode($array);
		}
  
	        
	    }else{
	        $array['status'] = 0;
		  $array['msg']= 'This email address already register with us';
		  echo json_encode($array);
	    }

	   
	  }
	  }
  }
  
   public function upload_ck_image()
{
    // Check for query parameters
    $responseType = $this->request->getVar('responseType') ?: 'json';

    if ($this->request->getFile('upload')) {
        $file = $this->request->getFile('upload');

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);

            $result = [
                'url' => base_url('uploads/' . $newName)
            ];
        } else {
            $result = [
                'error' => 'Failed to upload file.'
            ];
        }
    } else {
        $result = [
            'error' => 'No file uploaded.'
        ];
    }

    // Return the result as JSON, based on responseType
    if ($responseType === 'json') {
        return $this->response->setJSON($result);
    }

    return $this->response->setStatusCode(400)->setBody('Bad Request');
}

public function tc_search(){
	// print_r($this->uri->getSegment(1));die;
	$data['fetch_menu'] = $this->AdminModel->fs('front_menu', array('status' => 1, 'link' => $this->uri->getSegment(1)));	
	// print_r($this->uri->getSegment(1));die;
	$data['all_notice_board'] = $this->AdminModel->all_fetch('notice_board', array('status' => 1), 'sortOrder', 'ASC');
	$data['fetch_heading'] = $this->AdminModel->fs('home_heading', array('status' => 1));
	$data['all_banner'] = $this->AdminModel->all_fetch('banner', array('status' => 1), 'sort_order', 'ASC');
	$data['all_blogs'] = $this->AdminModel->all_fetch('blogs', array('status' => 1), 'sort_order', 'ASC');
	$data['all_media'] = $this->AdminModel->all_fetch('media', array('status' => 1, 'feature' => 1), 'sort_order', 'ASC');
	$data['all_core_value'] = $this->AdminModel->all_fetch('about_core_value', array('status' => 1), 'sortOrder', 'ASC');
	$data['all_galleries'] = $this->AdminModel->all_fetch('galleries', array('status' => 1), 'sort_order', 'ASC');


	$data['all_home_key_usp'] = $this->AdminModel->all_fetch('home_key_usp', array('status' => 1), 'sortOrder', 'ASC');
	$data['all_facilities'] = $this->AdminModel->all_fetch('facilities', array('status' => 1), 'sortOrder', 'ASC');

	$data['metaTitle'] = $data['fetch_menu']->metaTitle;
	$data['metaKeyword'] = $data['fetch_menu']->metaKeyword;
	$data['metaDescription'] = $data['fetch_menu']->metaDescription;
	$data['fetch_footer'] = $this->AdminModel->fs('reach', array('status' => 1));
	$data['config_logo'] = $this->config_logo;
	return view('frontend/tc_search', $data);
}

//end here
}