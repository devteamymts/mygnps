<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\module\TeamModel;
use App\Models\module\GalleryModel;
use App\Models\module\IconValueModel;
use App\Models\module\IndustriesFaqModel;
use App\Models\module\TestimonialModel;
use App\Models\module\PartnerModel;
use App\Models\module\JourneyModel;
use App\Models\module\PageModel;
use App\Models\module\CurriculumModel;
use App\Models\module\FaqModel;
use App\Models\coreModule\SettingModel;
use App\Models\module\ReachModel;





class Module extends BaseController
{

	public function __construct()
	{
		$settingModel = new SettingModel();
		$default_img = $settingModel->asObject()->where(array('key' => 'config_logo'))->first();
		$this->config_logo = $default_img->value;
	}

	function team()
	{
		$model = new TeamModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return  redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All Leadership List';
		$data['detail'] = $model->asObject()->findAll();

		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = round($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end


		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/team', $data);
	}



	function add_team($id = false)
	{
		$data['all_type'] = array('1'=>'Team','2'=>'Director');
		$model = new TeamModel();

		if (!empty($id)) {

			$data['page_title'] = ' Edit team';
			$data['form_action'] = 'admin/add_team/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['photo'] =  $row->photo;
			$data['status'] = $row->status;
			$data['name'] = $row->name;
			$data['email'] = $row->email;
			$data['designation'] = $row->designation;
			$data['linkedin'] = $row->linkedin;
			$data['description'] = $row->description;
			$data['sort_order'] = $row->sort_order;
			$data['alt_tag'] = $row->alt_tag;
			$data['type'] = $row->type;
		
		} else {

			$data['page_title'] = ' Add team';
			$data['form_action'] = 'admin/add_team';
			$data['photo'] = '';
			$data['description'] = '';
			$data['name'] = '';
			$data['email'] = '';
			$data['designation'] = '';
			$data['linkedin'] = '';
			$data['status'] = '';
			$data['sort_order'] = '';
			$data['alt_tag'] = '';
			$data['type'] = '';
		
		}


		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => 'required',
				'type' => 'required',
				
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['sort_order'] =     $this->request->getVar('sort_order');
				$save['status'] =     $this->request->getVar('status');
				$save['name'] =     $this->request->getVar('name');
				$save['type'] =     $this->request->getVar('type');
				$save['email'] =     $this->request->getVar('email');
				$save['linkedin'] =     $this->request->getVar('linkedin');
				$save['designation'] =     $this->request->getVar('designation');
				$save['alt_tag'] =     $this->request->getVar('alt_tag');
				$save['description'] =     $this->request->getVar('description');
			

				if (!empty($_FILES['photo']['name'])) {
					$file = $this->request->getFile('photo');
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['photo'] =  'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}



				if ($id) {
					$save['id'] =  $id;
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_team/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_team/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {

						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/team');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_team');
					}
				}
			}
		}
		echo view('admin/module/add_team', $data);
	}

	function delete_team()
	{
		$model = new TeamModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');

			if ($id) {
				foreach ($id as $key => $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}

		return redirect()->to('admin/team');
	}

	////////////////////////////////
	
   function gallery()
	{
		$model = new GalleryModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return  redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All Gallery List';
		$data['detail'] = $model->asObject()->findAll();

		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = round($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end


		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/gallery', $data);
	}



	function add_gallery($id = false)
	{
	
		$model = new GalleryModel();

		if (!empty($id)) {

			$data['page_title'] = ' Edit client';
			$data['form_action'] = 'admin/add_gallery/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['photo'] =  $row->photo;
			$data['status'] = $row->status;
			$data['name'] = $row->name;
		    $data['description'] = $row->description;
			$data['sort_order'] = $row->sort_order;
			$data['alt_tag'] = $row->alt_tag;
		
		
		} else {

			$data['page_title'] = ' Add Gallery';
			$data['form_action'] = 'admin/add_gallery';
			$data['photo'] = '';
			$data['description'] = '';
			$data['name'] = '';
		    $data['status'] = '';
			$data['sort_order'] = '';
			$data['alt_tag'] = '';
		
		
		}


		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => 'required',
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['sort_order']  =     $this->request->getVar('sort_order');
				$save['status']      =     $this->request->getVar('status');
				$save['name']        =     $this->request->getVar('name');
			    $save['alt_tag']     =     $this->request->getVar('alt_tag');
				$save['description'] =     $this->request->getVar('description');
			

				if (!empty($_FILES['photo']['name'])) {
					$file = $this->request->getFile('photo');
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['photo'] =  'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}

            	if ($id) {
					$save['id'] =  $id;
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_gallery/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_gallery/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {

						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/gallery');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_gallery');
					}
				}
			}
		}
		echo view('admin/module/add_gallery', $data);
	}

	function delete_gallery()
	{
		$model = new GalleryModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');

			if ($id) {
				foreach ($id as $key => $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}

		return redirect()->to('admin/gallery');
	}
	
	
		////////////////////////////////
	
   function core_icon()
	{
		$model = new IconValueModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return  redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All Icon List';
		$data['detail'] = $model->asObject()->findAll();

		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = round($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end


		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/core_icon', $data);
	}




	function add_core_icon($id = false)
	{
	
		$model = new IconValueModel();

		if (!empty($id)) {

			$data['page_title'] = ' Edit Values';
			$data['form_action'] = 'admin/add_core_icon/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['photo'] =  $row->photo;
			$data['status'] = $row->status;
			$data['name'] = $row->name;
		    $data['description'] = $row->description;
			$data['sort_order'] = $row->sort_order;
			$data['alt_tag'] = $row->alt_tag;
		
		
		} else {

			$data['page_title'] = ' Add Icon';
			$data['form_action'] = 'admin/add_core_icon';
			$data['photo'] = '';
			$data['description'] = '';
			$data['name'] = '';
		    $data['status'] = '';
			$data['sort_order'] = '';
			$data['alt_tag'] = '';
		
		
		}


		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => 'required',
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['sort_order']  =     $this->request->getVar('sort_order');
				$save['status']      =     $this->request->getVar('status');
				$save['name']        =     $this->request->getVar('name');
			    $save['alt_tag']     =     $this->request->getVar('alt_tag');
				$save['description'] =     $this->request->getVar('description');
			

				if (!empty($_FILES['photo']['name'])) {
					$file = $this->request->getFile('photo');
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['photo'] =  'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}

            	if ($id) {
					$save['id'] =  $id;
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_core_icon/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_core_icon/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {

						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/core_icon');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_core_icon');
					}
				}
			}
		}
		echo view('admin/module/add_core_icon', $data);
	}

	function delete_core_icon()
	{
		$model = new IconValueModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');

			if ($id) {
				foreach ($id as $key => $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}

		return redirect()->to('admin/core_icon');
	}

	////////////////////////////////
	  function industries_faq()
	{
		$model = new IndustriesFaqModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return  redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All Values List';
		$data['detail'] = $model->asObject()->findAll();

		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = round($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end


		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/industries_faq', $data);
	}




	function add_industries_faq($id = false)
	{
	
		$model = new IndustriesFaqModel();

		if (!empty($id)) {

			$data['page_title'] = ' Edit Values';
			$data['form_action'] = 'admin/add_industries_faq/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
		
			$data['status'] = $row->status;
			$data['name'] = $row->name;
			$data['image'] = $row->image;
		    $data['description'] = $row->description;
			$data['sort_order'] = $row->sort_order;
			$data['alt_tag'] = $row->alt_tag;
		
		
		} else {

			$data['page_title'] = ' Add values';
			$data['form_action'] = 'admin/add_industries_faq';
		
			$data['description'] = '';
			$data['name'] = '';
			$data['image'] = '';
		    $data['status'] = '';
			$data['sort_order'] = '';
			$data['alt_tag'] = '';
		
		
		}


		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => 'required',
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['sort_order']  =     $this->request->getVar('sort_order');
				$save['status']      =     $this->request->getVar('status');
				$save['name']        =     $this->request->getVar('name');
			    $save['alt_tag']     =     $this->request->getVar('alt_tag');
				$save['description'] =     $this->request->getVar('description');
			

				if (!empty($_FILES['image']['name'])) {
					$file = $this->request->getFile('image');
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['image'] =  'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}

            	if ($id) {
					$save['id'] =  $id;
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_industries_faq/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_industries_faq/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {

						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/industries_faq');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_industries_faq');
					}
				}
			}
		}
		echo view('admin/module/add_industries_faq', $data);
	}

	function delete_industries_faq()
	{
		$model = new IndustriesFaqModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');

			if ($id) {
				foreach ($id as $key => $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}

		return redirect()->to('admin/industries_faq');
	}

	////////////////////////////////


	function testimonial()
	{

		$model = new TestimonialModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'Testimonial';

		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = floor($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end
		echo view('admin/module/testimonial', $data);
	}


	function add_testimonial($id = false)
	{

		$model = new TestimonialModel();

		if (!empty($id)) {
			$data['page_title'] = ' Edit Testimonial';
			$data['form_action'] = 'admin/add_testimonial/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['image'] = $row->image;
			$data['name'] = $row->name;
			$data['designation'] = $row->designation;
			$data['description'] = $row->description;
			$data['sort_order'] = $row->sort_order;
			$data['status_for_home'] = $row->status_for_home;
			$data['show_on_top'] = $row->show_on_top;
			$data['status'] = $row->status;
			$data['video'] = $row->video;
			$data['shortDescription'] = $row->shortDescription;
			$data['alt_tag'] = $row->alt_tag;
			$data['tags'] = $row->tags;
		} else {
			$data['page_title'] = ' Add Testimonial';
			$data['form_action'] = 'admin/add_testimonial';
			$data['image'] = '';
			$data['name'] = '';
			$data['designation'] = '';
			$data['description'] = '';
			$data['sort_order'] = '';
			$data['status_for_home'] = '';
			$data['show_on_top'] = '';
			$data['status'] = '';
			$data['video'] = '';
			$data['shortDescription'] = '';
			$data['alt_tag'] = '';
			$data['tags'] = '';
		}

		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => 'required|trim',
				'sort_order' => 'required|trim',
				'status' => 'required|trim',
				'shortDescription' => 'trim',
				'designation' => 'trim',
				'description' => 'trim',
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['name'] = $this->request->getVar('name');
				$save['show_on_top'] = $this->request->getVar('show_on_top');
				$save['status_for_home'] = $this->request->getVar('status_for_home');
				$save['shortDescription'] = $this->request->getVar('shortDescription');
				$save['designation'] = $this->request->getVar('designation');
				$save['description'] = $this->request->getVar('description');
				$save['sort_order'] = $this->request->getVar('sort_order');
				$save['video'] = $this->request->getVar('video');
				$save['status'] = $this->request->getVar('status');
                $save['tags'] = $this->request->getVar('tags');

				if ($id) {
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_testimonial/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_testimonial/' . $id);
					}
				} else {
					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/add_testimonial');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_testimonial');
					}
				}
			}
		}
		return view('admin/module/add_testimonial', $data);
	}

	function delete_testimonial()
	{
		$model = new TestimonialModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');
			if ($id) {
				foreach ($id as $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}
		return redirect()->to('admin/testimonial');
	}

	//////////////

	function partners()
	{
		$model = new PartnerModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All Partners List';
		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = floor($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end
		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/partners', $data);
	}


	function add_partner($id = false)
	{

		$model = new PartnerModel();
		if (!empty($id)) {
			$data['page_title'] = ' Edit Partner';
			$data['form_action'] = 'admin/add_partner/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['status'] = $row->status;
			$data['name'] = $row->name;
			$data['image'] = $row->image;
			$data['sort_order'] = $row->sort_order;
		} else {
			$data['page_title'] = ' Add Partner';
			$data['form_action'] = 'admin/add_partner';
			$data['name'] = '';
			$data['status'] = '';
			$data['image'] =  '';
			$data['sort_order'] = '';
		}

		if ($this->request->getMethod() == 'post') {
			$rules = [
				'title' => 'trim'
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['name'] = $this->request->getVar('name');
				$save['status'] = $this->request->getVar('status');
				$save['sort_order'] = $this->request->getVar('sort_order');

				$file = $this->request->getFile('image');
				if (!empty($file->getClientName())) {
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['image'] = 'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}


				if ($id) {

					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_partner/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_partner/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/partners');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_partner');
					}
				}
			}
		}
		return view('admin/module/add_partner', $data);
	}


	function delete_partner()
	{
		$model = new PartnerModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');
			if ($id) {
				foreach ($id as $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}
		return redirect()->to('admin/partners');
	}
	////////////////////////////////////////////////


	function curriculum()
	{
		$model = new CurriculumModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All curriculum List';
		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = floor($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end
		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/curriculum', $data);
	}


	function add_curriculum($id = false)
	{

		$model = new CurriculumModel();
		if (!empty($id)) {
			$data['page_title'] = ' Edit curriculum';
			$data['form_action'] = 'admin/add_curriculum/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['status']       = $row->status;
			$data['name']         = $row->name;
			$data['description']  = $row->description;
			$data['alt_tag']      = $row->alt_tag;
			$data['image']        = $row->image;
			$data['sort_order']   = $row->sort_order;
			$data['show_on_home'] = $row->show_on_home;
		} else {
			$data['page_title']   = 'Add curriculum';
			$data['form_action']  = 'admin/add_curriculum';
			$data['name']         = '';
			$data['description']  = '';
			$data['alt_tag']      = '';
			$data['status']       = '';
			$data['image']        = '';
			$data['sort_order']   = '';
			$data['show_on_home'] = '';
		}

		if ($this->request->getMethod() == 'post') {
			$rules = [
				'name' => 'required|trim',
				'sort_order'=>'required|trim',
				'status'=>'required|trim',
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['name'] = $this->request->getVar('name');
				$save['description'] = $this->request->getVar('description');
				$save['status'] = $this->request->getVar('status');
				$save['alt_tag'] = $this->request->getVar('alt_tag');
				$save['sort_order'] = $this->request->getVar('sort_order');
				$save['show_on_home'] = $this->request->getVar('show_on_home');

				$file = $this->request->getFile('image');
				if (!empty($file->getClientName())) {
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['image'] = 'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}


				if ($id) {

					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_curriculum/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_curriculum/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/curriculum');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_curriculum');
					}
				}
			}
		}
		return view('admin/module/add_curriculum', $data);
	}


	function delete_curriculum()
	{
		$model = new CurriculumModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');
			if ($id) {
				foreach ($id as $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}
		return redirect()->to('admin/curriculum');
	}
	//////////////////////////////////////////////
	function faqs()
	{
		$model = new FaqModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All Faqs List';
		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = floor($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end
		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/faqs', $data);
	}


	function add_faq($id = false)
	{

		$model = new FaqModel();
		if (!empty($id)) {
			$data['page_title'] = ' Edit Partner';
			$data['form_action'] = 'admin/add_faq/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['status'] = $row->status;
			$data['question'] = $row->question;
			$data['answer'] = $row->answer;
			$data['sort_order'] = $row->sort_order;
			$data['type'] = $row->type;
		} else {
			$data['page_title'] = ' Add Partner';
			$data['form_action'] = 'admin/add_faq';
			$data['question'] = '';
			$data['status'] = '';
			$data['answer'] =  '';
			$data['sort_order'] = '';
			$data['type'] = '';
		}

		if ($this->request->getMethod() == 'post') {
			$rules = [
				'title' => 'trim'
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['question'] = $this->request->getVar('question');
				$save['status'] = $this->request->getVar('status');
				$save['sort_order'] = $this->request->getVar('sort_order');
				$save['answer'] = $this->request->getVar('answer');



				if ($id) {

					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_faq/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_faq/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/faqs');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_faq');
					}
				}
			}
		}
		return view('admin/module/add_faq', $data);
	}


	function delete_faq()
	{
		$model = new FaqModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');
			if ($id) {
				foreach ($id as $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}
		return redirect()->to('admin/faqs');
	}

	////////////////////////////////////////

	function pages()
	{
		$model = new PageModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All Information pages';
		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = floor($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end
		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/pages', $data);
	}


	function add_pages($id = false)
	{
		error_reporting(0);

		$model = new PageModel();

		if (!empty($id)) {
			$data['page_title'] = ' Edit Page';
			$data['form_action'] = 'admin/add_pages/' . $id;
			$row = $this->AdminModel->fs('pages', array('id' => $id));
			$data['title'] = $row->title;
			$data['slug'] = $row->slug;
			$data['description'] = $row->description;
			$data['shortDescription'] = $row->shortDescription;
			$data['bannerTitle'] = $row->bannerTitle;
			$data['bannerDescription'] = $row->bannerDescription;

			$data['metaTitle'] = $row->metaTitle;
			$data['metaDescription'] = $row->metaDescription;
			$data['metaKeyword'] = $row->metaKeyword;
			$data['sort_order'] = $row->sort_order;
			$data['status'] = $row->status;
			$data['image'] = $row->image;
			$data['faqList'] = json_decode($row->faqList);
		} else {
			$data['page_title'] = ' Add Page';
			$data['form_action'] = 'admin/add_pages';
			$data['title'] = '';
			$data['slug'] = '';
			$data['description'] = '';
			$data['metaTitle'] = '';
			$data['metaDescription'] = '';
			$data['metaKeyword'] = '';
			$data['sort_order'] = '';
			$data['status'] = '';
			$data['image'] = '';
			$data['shortDescription'] = '';
			$data['bannerTitle'] = '';
			$data['bannerDescription'] = '';
			$data['faqList'] = array();
		}

		if ($this->request->getMethod() == "post") {

			$rules = [
				'title' => ['label' => 'Title', 'rules' => 'required'],
			];

			if ($this->validate($rules) == FALSE) {

				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['id'] = '';
				$save['title'] = $this->request->getVar('title');
				$save['description'] = $this->request->getVar('description');
				$save['metaTitle'] = $this->request->getVar('metaTitle');
				$save['metaDescription'] = $this->request->getVar('metaDescription');
				if (!empty($this->request->getVar('slug'))) {
					$save['slug'] = sfu($this->request->getVar('slug'));
				} else {
					$save['slug'] = sfu($this->request->getVar('title'));
				}
				$save['metaKeyword'] = $this->request->getVar('metaKeyword');
				$save['sort_order'] = $this->request->getVar('sort_order');
				$save['shortDescription'] = $this->request->getVar('shortDescription');
				$save['bannerTitle'] = $this->request->getVar('bannerTitle');
				$save['bannerDescription'] = $this->request->getVar('bannerDescription');

				$save['status'] = $this->request->getVar('status');
				$question = $this->request->getVar('question');
				$answer = $this->request->getVar('answer');
				$faqList = array();
				if (!empty($question)) {
					foreach ($question as $key =>  $value) {
						$faq = array();
						$faq['question'] = $value;
						$faq['answer'] = $answer[$key];
						$faqList[] = $faq;
					}
				}

				$save['faqList'] = json_encode($faqList);

				$file = $this->request->getFile('image');
				if (!empty($file->getClientName())) {
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['image'] = 'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}

				if ($id) {
					$save['id'] = $id;
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return  redirect()->to('admin/add_pages/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Error in Update ');
						return  redirect()->to('admin/add_pages/' . $id);
					}
				} else {
					$save['modify_date'] = date('Y-m-d H:i:s');
					$save['create_date'] = date('Y-m-d H:i:s');

					$result = $model->insert($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Insert successfully');
						return  redirect()->to('admin/pages');
					} else {
						$this->session->setFlashdata('success', 'Error Inserting Record');
						return  redirect()->to('admin/add_pages');
					}
				}
			}
		}

		return view('admin/module/add_pages', $data);
	}


	function delete_pages()
	{
		$model = new PageModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');
			if ($id) {
				foreach ($id as $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}
		return redirect()->to('admin/pages');
	}



	/////////////////////////////////////////



	function sliders()
	{

		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return  redirect()->to('admin/permission-denied');
		}

		$data['page_title']  = 'Slider List';

		// pagination
		$pager = service('pager');
		$data['perPage'] = 10;

		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] =  $this->AdminModel->allCount('banner', []);

		$pager->makeLinks($data['page'], $data['perPage'], $data['total']);
		$data['pager'] = $pager;

		$data['pages'] = floor($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];

		$data['detail'] = $this->AdminModel->all_fetch('banner', null, '', '', $data['perPage'], $data['offset']);

		// end
		echo view('admin/module/sliders', $data);
	}



	function add_slider($id = false)
	{
		error_reporting(0);
		$model = new PageModel();

		if ($id) {
			$data['page_title'] = ' Edit Slider';
			$data['form_action'] = 'admin/add_slider/' . $id;
			$row = $this->AdminModel->fs('banner', array('id' => $id));
			$data['name'] = $row->name;
			$data['heading'] = $row->heading;
			$data['sub_heading'] = $row->sub_heading;
			$data['slider_link'] = $row->slider_link;
			$data['description'] = $row->description;
			$data['sliderList'] = $this->AdminModel->all_fetch('banner_image', array('banner_id' => $row->id), 'id', 'asc');
		} else {
			$data['page_title'] = ' Add Slider';
			$data['form_action'] = 'admin/add_slider';
			$data['name'] = '';
			$data['heading'] = '';
			$data['sub_heading'] = '';
			$data['slider_link'] = '';
			$data['description'] = '';
			$data['sliderList'] = array();
		}


		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => 'required'
			];

			if ($this->validate($rules) == false) {

				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['info']['name'] = $this->request->getVar('name');
				$save['info']['heading'] = $this->request->getVar('heading');
				$save['info']['sub_heading'] = $this->request->getVar('sub_heading');
				$save['info']['description'] = $this->request->getVar('description');
				$save['info']['slider_link'] = $this->request->getVar('slider_link');

				$uploadImgData = array();
				if ($this->request->getFileMultiple('image')) {
					foreach ($this->request->getFileMultiple('image') as $key => $file) {
						if ($file->isValid() && !$file->hasMoved()) {
							$file_name = $file->getRandomName();
							if ($file->move('uploads/product/', $file_name)) {
								$uploadImgData[$key] = 'uploads/product/' . $file_name;
							}
						}
					}
				}


				$save['image'] = $uploadImgData;
				$save['old_image'] = $this->request->getVar('old_image');

				$save['title'] = $this->request->getVar('title');
				$save['sliderDescription'] = $this->request->getVar('sliderDescription');
				$save['link'] = $this->request->getVar('link');
				$save['sort_order'] = $this->request->getVar('sort_order');

				if ($id) {
					$save['id'] = $id;
					$result = $model->save_banner($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_slider/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Error in Update ');
						return redirect()->to('admin/add_slider/' . $id);
					}
				} else {
					$save['id'] = '';
					$result = $model->save_banner($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Insert successfully');
						return redirect()->to('admin/sliders');
					} else {
						$this->session->setFlashdata('success', 'Record not inserted');
						return redirect()->to('admin/add_slider');
					}
				}
			}
		}
		return view('admin/module/add_slider', $data);
	}


	function delete_slider()
	{

		$array =  $this->request->getVar('selected');
		if (!empty($array)) {

			foreach ($array as $key => $value) {
				$this->AdminModel->deleteData('banner', array('id' => $value));
				$this->AdminModel->deleteData('banner_image', array('banner_id' => $value));
			}
			$this->session->setFlashdata('success', 'Record Delete successfully');
			return   redirect()->to('admin/sliders');
		}
	}




	function journey()
	{

		$model = new JourneyModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'All Journey';

		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = floor($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end
		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/journey', $data);
	}


	function add_journey($id = false)
	{

		$model = new JourneyModel();

		if (!empty($id)) {
			$data['page_title'] = ' Edit Journey';
			$data['form_action'] = 'admin/add_journey/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['name'] = $row->name;
			$data['year'] = $row->year;
			$data['description'] = $row->description;
			$data['sortOrder'] = $row->sortOrder;
			$data['status'] = $row->status;
			$data['image'] = $row->image;
			$data['alt_tag'] = $row->alt_tag;
		} else {
			$data['page_title'] = ' Add Journey';
			$data['form_action'] = 'admin/add_journey';
			$data['year'] = '';
			$data['name'] = '';
			$data['sortOrder'] = '';
			$data['status'] = '';
			$data['description'] = '';
			$data['image'] = '';
			$data['alt_tag'] = '';
		}

		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => 'required|trim',
				'year' => 'required|trim',
				'status' => 'required|trim',
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['name'] = $this->request->getVar('name');
				$save['year'] = $this->request->getVar('year');
				$save['sortOrder'] = $this->request->getVar('sortOrder');
				$save['status'] = $this->request->getVar('status');
				$save['description'] = $this->request->getVar('description');

				
				if ($id) {
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_journey/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_journey/' . $id);
					}
				} else {
					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/journey');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_journey');
					}
				}
			}
		}
		return view('admin/module/add_journey', $data);
	}

	function delete_journey()
	{
		$model = new JourneyModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');
			if ($id) {
				foreach ($id as $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}
		return redirect()->to('admin/journey');
	}
	
	//////////////////
	
		function reach()
	{

		$model = new ReachModel();
		$permission = $this->AdminModel->permission($this->uri->getSegment(2));
		if (empty($permission)) {
			return redirect()->to('admin/permission-denied');
		}

		$data['page_title'] = 'Reach to us';

		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->orderBy('id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = floor($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end
		$data['config_logo'] = $this->config_logo;
		echo view('admin/module/reach', $data);
	}


	function add_reach($id = false)
	{

		$model = new ReachModel();
        $data['all_menu'] = $this->AdminModel->all_fetch('front_menu',array('status'=>1),'sort_order','asc');
		if (!empty($id)) {
			$data['page_title'] = ' Edit Reach to us';
			$data['form_action'] = 'admin/add_reach/' . $id;
			$row = $model->asObject()->where(array('id' => $id))->first();
			$data['name'] = $row->name;
			$data['menu'] = $row->menu;
			$data['description'] = $row->description;
			$data['contact'] = $row->contact;
			$data['email'] = $row->email;
		    $data['status'] = $row->status;
			
		} else {
			$data['page_title'] = ' Add Reach to us';
			$data['form_action'] = 'admin/add_reach';
			$data['name'] = '';
			$data['menu'] = '';
			$data['description'] = '';
			$data['contact'] = '';
			$data['email'] = '';
		    $data['status'] = '';
			
		}

		if ($this->request->getMethod() == 'post') {

			$rules = [
				'name' => 'required|trim',
				'status' => 'required|trim',
			];

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {

				$save = array();
				$save['name'] = $this->request->getVar('name');
				$save['menu'] = $this->request->getVar('menu');
				$save['description'] = $this->request->getVar('description');
				$save['contact'] = $this->request->getVar('contact');
				$save['email'] = $this->request->getVar('email');
			    $save['status'] = $this->request->getVar('status');

				if ($id) {
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->update(array('id' => $id), $save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_reach/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_reach/' . $id);
					}
				} else {
					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result =  $model->insert($save);
					if ($result) {
						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/add_reach');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/add_reach');
					}
				}
			}
		}
		return view('admin/module/add_reach', $data);
	}

	function delete_reach()
	{
		$model = new ReachModel();
		if ($this->request->getVar()) {
			$id = $this->request->getVar('selected');
			if ($id) {
				foreach ($id as $value) {
					$model->delete(array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}
		}
		return redirect()->to('admin/reach');
	}
	
	
	
	
	
}
