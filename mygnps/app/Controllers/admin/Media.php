<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\module\MediaModel;
use App\Models\module\BlogModel;
use App\Models\coreModule\SettingModel;

class Media extends BaseController
{

	public function __construct()
	{

		$settingModel = new SettingModel();
		$default_img = $settingModel->asObject()->where(array('key' => 'config_logo'))->first();
		$this->config_logo = $default_img->value;

	}


	function blogs()
	{

		$model = new BlogModel();
		$data['page_title'] = 'Blogs List';

		$query = array();
		$like = array();
		if (!empty($_GET['type'])) {
			$query['type'] = $_GET['type'];
		}

		if (!empty($_GET['name'])) {
			$like['title'] = $_GET['name'];
		}




		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->where($query)->like($like)->select('blogs.*,bc.name as category_name')->join('blog_category bc', 'blogs.category=bc.id', 'left')->orderBy('blogs.id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->where($query)->like($like)->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = round($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end

		$data['config_logo'] = $this->config_logo;
		return view('admin/module/blogs', $data);
	}


	public function add_blog($id = false)
	{


		$data['blogCategoryList'] = $this->AdminModel->all_fetch('blog_category', array('status' => 1), 'sort_order', 'asc');
		$model = new BlogModel();
		if (!empty($id)) {
			$data['page_title'] = 'Edit Blog';
			$data['form_action'] = 'admin/add_blog/' . $id;
			$row = $model->asObject()->find($id);
			$data['feature'] = $row->feature;
			$data['title'] = $row->title;
			$data['description'] = $row->description;
			$data['status'] = $row->status;
			$data['image'] = $row->image;
			$data['slug'] = $row->slug;
			$data['alt_tag'] = $row->alt_tag;

			$data['category'] = $row->category;
			$data['description2'] = $row->description2;
			$data['metaTitle'] = $row->metaTitle;
			$data['metaDescription'] = $row->metaDescription;
			$data['metaKeyword'] = $row->metaKeyword;
			$data['thumbnail'] = $row->thumbnail;
			$data['shortDescription'] = $row->shortDescription;
			$data['publish'] = $row->publish;
			$data['trending'] = $row->trending;
			$data['tags'] = $row->tags;
		} else {
			$data['page_title'] = 'Add Blogs';
			$data['form_action'] = 'admin/add_blog';
			$data['feature'] = '';
			$data['category'] = '';
			$data['title'] = '';
			$data['description'] = '';
			$data['status'] = '';
			$data['image'] = '';
			$data['thumbnail'] = '';
			$data['shortDescription'] = '';
			$data['alt_tag'] = '';
			$data['slug'] = '';
			$data['metaTitle'] = '';
			$data['metaDescription'] = '';
			$data['metaKeyword'] = '';
			$data['note'] = '';
			$data['description2'] = '';
			$data['category_id'] = '';
			$data['publish'] = '';
			$data['trending'] ='';
			$data['tags'] = '';
		}


		$rules = [
			'title' => ['lable' => 'Title', 'rules' => 'required|trim'],
		];
		if ($this->request->getMethod() == 'post') {

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {
				$save = array();
				$save['trending'] = $this->request->getVar('trending') ? $this->request->getVar('trending') :0;
				$save['feature'] = $this->request->getVar('feature');
				$save['title'] = $this->request->getVar('title');
				$save['category'] = $this->request->getVar('category');
				$save['shortDescription'] = $this->request->getVar('shortDescription');
                 $save['tags'] = $this->request->getVar('tags');
				if ($this->request->getVar('slug')) {
					$save['slug'] = sfu($this->request->getVar('slug'));
				} else {
					$save['slug'] = sfu($this->request->getVar('title'));
				}
				$save['description'] = $this->request->getVar('description');
				$save['status'] = $this->request->getVar('status');
				$save['metaTitle'] = $this->request->getVar('metaTitle');
				$save['metaDescription'] = $this->request->getVar('metaDescription');
				$save['metaKeyword'] = $this->request->getVar('metaKeyword');
				$save['publish'] = $this->request->getVar('publish');
				$save['alt_tag'] = $this->request->getVar('alt_tag');
				$save['description2'] = $this->request->getVar('description2');

				if (!empty($_FILES['image']['name'])) {
					$file = $this->request->getFile('image');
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

				if (!empty($_FILES['thumbnail']['name'])) {
					$file = $this->request->getFile('thumbnail');
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['thumbnail'] = 'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}
				// echo '<pre>';
				// print_r($save); exit;
				if (!empty($id)) {
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $model->update(array('id' => $id), $save);
					if ($result) {
						session()->setFlashdata('success', 'Record update success');
						return redirect()->to('admin/add_blog/' . $id);
					} else {
						session()->setFlashdata('error', 'Record update unsuccess');
						return redirect()->to('admin/add_blog/' . $id);
					}
				} else {
					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $model->save($save); // work for both mehtod // $model->insert($save);
					if ($result) {
						session()->setFlashdata('success', 'Record Insert success');
						return redirect()->to('admin/blogs');
					} else {
						session()->setFlashdata('error', 'Record update unsuccess');
						return redirect()->to('admin/add_blog');
					}

				}

			}

		}
		return view('admin/module/add_blog', $data);

	}



	function delete_blogs()
	{
		$model = new BlogModel();
		$ids = $this->request->getVar('selected');
		if ($ids) {
			foreach ($ids as $key => $value) {
				$model->delete(array('id' => $value));
			}
			$this->session->setFlashdata('success', 'Record Delete success');
		}
		return redirect()->to('admin/blogs');
	}


	//////////////////////////

	function media()
	{

		$model = new MediaModel();
		$data['page_title'] = 'All News & Events';

		$query = array();
		$like = array();
		if (!empty($_GET['type'])) {
			$query['type'] = $_GET['type'];
		}

		if (!empty($_GET['name'])) {
			$like['title'] = $_GET['name'];
		}




		// pagination
		$data['perPage'] = 10;
		$data['detail'] = $model->asObject()->where($query)->like($like)->select('media.*,bc.name as category_name')->join('media_category bc', 'media.category=bc.id', 'left')->orderBy('media.id', 'asc')->paginate($data['perPage']);
		$data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

		$data['total'] = $model->where($query)->like($like)->countAllResults();

		$data['data'] = $model->paginate($data['perPage']);
		$data['pager'] = $model->pager;

		$data['pages'] = round($data['total'] / $data['perPage']);
		$data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
		// end

		$data['config_logo'] = $this->config_logo;
		return view('admin/module/media', $data);
	}


	public function add_media($id = false)
	{


		$data['blogCategoryList'] = $this->AdminModel->all_fetch('media_category', array('status' => 1), 'sort_order', 'asc');
		$model = new MediaModel();
		if (!empty($id)) {
			$data['page_title'] = 'Edit News & Events';
			$data['form_action'] = 'admin/add_media/' . $id;
			$row = $model->asObject()->find($id);
			$data['feature'] = $row->feature;
			$data['title'] = $row->title;
			$data['description'] = $row->description;
			$data['status'] = $row->status;
			$data['image'] = $row->image;
			$data['slug'] = $row->slug;
			$data['tags'] = $row->tags;

			$data['category'] = $row->category;
			$data['description2'] = $row->description2;
			$data['metaTitle'] = $row->metaTitle;
			$data['metaDescription'] = $row->metaDescription;
			$data['metaKeyword'] = $row->metaKeyword;
			$data['thumbnail'] = $row->thumbnail;
			$data['shortDescription'] = $row->shortDescription;
			$data['publish'] = $row->publish;
			$data['youtube_link'] = $row->youtube_link;
			$data['external_link'] = $row->external_link;
			$data['alt_tag'] = $row->alt_tag;
			$data['trending'] = $row->trending;
			$data['date'] = $row->date;
			$data['time'] = $row->time;
			$data['location'] = $row->location;
			$data['research'] = $row->research;
		} else {
			$data['page_title'] = 'Add News & Events';
			$data['form_action'] = 'admin/add_media';
			$data['feature'] = '';
			$data['category'] = '';
			$data['title'] = '';
			$data['description'] = '';
			$data['status'] = '';
			$data['image'] = '';
			$data['thumbnail'] = '';
			$data['shortDescription'] = '';
			$data['youtube_link'] = '';
			$data['external_link'] = '';
			$data['tags'] = '';
			$data['slug'] = '';
			$data['metaTitle'] = '';
			$data['metaDescription'] = '';
			$data['metaKeyword'] = '';
			$data['note'] = '';
			$data['description2'] = '';
			$data['category_id'] = '';
			$data['publish'] = '';
			$data['alt_tag'] = '';
			$data['trending'] = '';
			$data['date'] = '';
			$data['time'] = '';
			$data['location'] = '';
			$data['research'] = '';

		}


		$rules = [
			'title' => ['lable' => 'Title', 'rules' => 'required|trim'],
		];
		if ($this->request->getMethod() == 'post') {

			if ($this->validate($rules) == false) {
				$data['validation'] = $this->validator;
			} else {
				$save = array();
				$save['external_link'] = $this->request->getVar('external_link');
				$save['youtube_link'] = $this->request->getVar('youtube_link');
				$save['feature'] = $this->request->getVar('feature');
				$save['title'] = $this->request->getVar('title');
				$save['category'] = $this->request->getVar('category');
				$save['shortDescription'] = $this->request->getVar('shortDescription');
				$save['tags'] = $this->request->getVar('tags');
				$save['date'] = $this->request->getVar('date');
				$save['time'] = $this->request->getVar('time');
				$save['location'] = $this->request->getVar('location');
				$save['research'] = $this->request->getVar('research');

				if ($this->request->getVar('slug')) {
					$save['slug'] = sfu($this->request->getVar('slug'));
				} else {
					$save['slug'] = sfu($this->request->getVar('title'));
				}
				$save['description'] = $this->request->getVar('description');
				$save['status'] = $this->request->getVar('status');
				$save['metaTitle'] = $this->request->getVar('metaTitle');
				$save['metaDescription'] = $this->request->getVar('metaDescription');
				$save['metaKeyword'] = $this->request->getVar('metaKeyword');
				$save['publish'] = $this->request->getVar('publish');
				$save['description2'] = $this->request->getVar('description2');
				$save['alt_tag'] = $this->request->getVar('alt_tag');
				$save['trending'] = $this->request->getVar('trending') ? $this->request->getVar('trending') :0;
				
			
				if (!empty($_FILES['image']['name'])) {
					$file = $this->request->getFile('image');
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

				if (!empty($_FILES['thumbnail']['name'])) {
					$file = $this->request->getFile('thumbnail');
					if ($file->isValid() && !$file->hasMoved()) {
						$file_name = $file->getRandomName();
						if ($file->move('uploads/images/', $file_name)) {
							$save['thumbnail'] = 'uploads/images/' . $file_name;
						}
					} else {
						throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
						exit;
					}
				}
				// echo '<pre>';
				// print_r($save); exit;
				if (!empty($id)) {
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $model->update(array('id' => $id), $save);
					if ($result) {
						session()->setFlashdata('success', 'Record update success');
						return redirect()->to('admin/add_media/' . $id);
					} else {
						session()->setFlashdata('error', 'Record update unsuccess');
						return redirect()->to('admin/add_media/' . $id);
					}
				} else {
					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $model->save($save); // work for both mehtod // $model->insert($save);
					if ($result) {
						session()->setFlashdata('success', 'Record Insert success');
						return redirect()->to('admin/media');
					} else {
						session()->setFlashdata('error', 'Record update unsuccess');
						return redirect()->to('admin/add_media');
					}

				}

			}

		}
		return view('admin/module/add_media', $data);

	}



	function delete_media()
	{
		$model = new MediaModel();
		$ids = $this->request->getVar('selected');
		if ($ids) {
			foreach ($ids as $key => $value) {
				$model->delete(array('id' => $value));
			}
			$this->session->setFlashdata('success', 'Record Delete success');
		}
		return redirect()->to('admin/media');
	}


	//////////////////////////


	public function media_category()
	{

		$data['page_title'] = 'All Media Category';
		$data['details'] = $this->AdminModel->all_fetch('media_category', null);
		$data['config_logo'] = $this->config_logo;
		return view('admin/module/media_category', $data);

	}



	public function add_media_category($id = false)
	{


		if (!empty($id)) {
			$data['page_title'] = 'Edit Media Category';
			$data['form_action'] = 'admin/add_media_category/' . $id;
			$row = $this->AdminModel->fs('media_category', array('id' => $id));

			$data['name'] = $row->name;
			$data['sort_order'] = @$row->sort_order;
			$data['slug'] = @$row->slug;

			$data['status'] = $row->status;

		} else {

			$data['page_title'] = 'Add Media category';
			$data['form_action'] = 'admin/add_media_category';
			$data['name'] = '';
			$data['slug'] = '';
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
					$result = $this->AdminModel->updateData('media_category', $save, array('id' => $id));
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_media_category/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_media_category/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $this->AdminModel->insertData('media_category', $save);
					if ($result) {

						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/media_category');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/media_category');
					}

				}

			}
		}
		return view('admin/module/add_media_category', $data);

	}



	function delete_media_category()
	{

		if ($this->request->getVar('selected')) {
			$id = $this->request->getVar('selected');

			if ($id) {
				foreach ($id as $key => $value) {
					$this->AdminModel->deleteData('media_category', array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}

		}

		return redirect()->to('admin/media_category');
	}


	//////////////////////////
	public function blog_category()
	{

		$data['page_title'] = 'All Blog Category';
		$data['details'] = $this->AdminModel->all_fetch('blog_category', null);
		$data['config_logo'] = $this->config_logo;
		return view('admin/module/blog_category', $data);

	}



	public function add_blog_category($id = false)
	{


		if (!empty($id)) {
			$data['page_title'] = 'Edit Blog Category';
			$data['form_action'] = 'admin/add_blog_category/' . $id;
			$row = $this->AdminModel->fs('blog_category', array('id' => $id));

			$data['name'] = $row->name;
			$data['sort_order'] = @$row->sort_order;
			$data['slug'] = @$row->slug;

			$data['status'] = $row->status;

		} else {

			$data['page_title'] = 'Add Blog category';
			$data['form_action'] = 'admin/add_blog_category';
			$data['name'] = '';
			$data['slug'] = '';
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
					$result = $this->AdminModel->updateData('blog_category', $save, array('id' => $id));
					if ($result) {
						$this->session->setFlashdata('success', 'Record Update successfully');
						return redirect()->to('admin/add_blog_category/' . $id);
					} else {
						$this->session->setFlashdata('error', 'Record not update');
						return redirect()->to('admin/add_blog_category/' . $id);
					}
				} else {

					$save['create_date'] = date('Y-m-d H:i:s');
					$save['modify_date'] = date('Y-m-d H:i:s');
					$result = $this->AdminModel->insertData('blog_category', $save);
					if ($result) {

						$this->session->setFlashdata('success', 'Record insert successfully');
						return redirect()->to('admin/blog_category');
					} else {
						$this->session->setFlashdata('error', 'Record not insert');
						return redirect()->to('admin/blog_category');
					}

				}

			}
		}
		return view('admin/module/add_blog_category', $data);

	}



	function delete_blog_category()
	{

		if ($this->request->getVar('selected')) {
			$id = $this->request->getVar('selected');

			if ($id) {
				foreach ($id as $key => $value) {
					$this->AdminModel->deleteData('blog_category', array('id' => $value));
				}
				$this->session->setFlashdata('success', 'Record Delete successfully');
			} else {
				$this->session->setFlashdata('error', '');
			}

		}

		return redirect()->to('admin/blog_category');
	}







}