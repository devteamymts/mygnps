<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\module\MilestoneModel;
use App\Models\module\AboutMissionModel;
use App\Models\module\kindergardenCategoryModel;
use App\Models\module\CbscDisclosuresModel;
use App\Models\module\SustainabilityCategoryModel;
use App\Models\module\SustainabilityProjectModel;
use App\Models\module\SustainabilityGalleryModel;
use App\Models\coreModule\SettingModel;
use App\Models\Cms\CataloguesModel;
use App\Models\Cms\CataloguesCategoryModel;
use App\Models\Cms\SmartGalarieModel;
use App\Models\Cms\ContactInfoModel;
use App\Models\module\AboutCoreValueModel;
use App\Models\module\AboutInnovationModel;
use App\Models\module\ResearchStoryModel;

class Cms extends BaseController
{
  public function __construct()
  {
    $settingModel = new SettingModel();
    $default_img = $settingModel->asObject()->where(array('key' => 'config_logo'))->first();
    $this->config_logo = $default_img->value;
  }

  function banner()
  {

    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'Banner - Home page';
    $data['config_logo'] = $this->config_logo;
    $data['detail'] = $this->AdminModel->all_fetch('banner', null);
    echo view('admin/cms/banner', $data);
  }

  function add_banner($id = false)
  {
    if (@$id) {
      $data['page_title'] = ' Edit Banner';
      $data['form_action'] = 'admin/add_banner/' . $id;
      $row = $this->AdminModel->fs('banner', array('id' => $id));
      $data['name'] = $row->name;
      $data['name2'] = $row->name2;
      $data['description'] = $row->description;
      $data['alt_tag'] = $row->alt_tag;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
      $data['sort_order'] = $row->sort_order;
    } else {
      $data['page_title'] = ' Add Banner';
      $data['form_action'] = 'admin/add_banner';
      $data['name'] = '';
      $data['name2'] = '';
      $data['description'] = '';
      $data['alt_tag'] = '';
      $data['status'] = '';
      $data['image'] =  '';
      $data['sort_order'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'status' => 'required|trim'
      ];


      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['name2'] = $this->request->getVar('name2');
        $save['description'] = $this->request->getVar('description');
        $save['alt_tag'] = $this->request->getVar('alt_tag');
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
          $result =  $this->AdminModel->updateData('banner', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_banner/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_banner/' . $id);
          }
        } else {

          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->insertData('banner', $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/banner');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_banner');
          }
        }
      }
    }

    return  view('admin/cms/add_banner', $data);
  }


  function delete_banner()
  {

    if ($this->request->getVar()) {
      $id = $this->request->getVar('selected');
      if ($id) {
        foreach ($id as $value) {
          $this->AdminModel->deleteData('banner', array('id' => $value));
        }
        $this->session->setFlashdata('success', 'Record Delete successfully');
      } else {
        $this->session->setFlashdata('error', '');
      }
    }
    return redirect()->to('admin/banner');
  }

  function notice_board()
  {


    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Notice Board';

    $data['detail'] = $this->AdminModel->all_fetch('notice_board', null);

    $data['config_logo'] = $this->config_logo;
    echo view('admin/cms/notice_board', $data);
  }


  function add_notice_board($id = false)
  {

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    

    if (!empty($id)) {
      $data['page_title'] = ' Edit Notice Board';
      $data['form_action'] = 'admin/add_notice_board/' . $id;
      $row = $this->AdminModel->fs('notice_board', array('id' => $id));
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['alt_tag'] = $row->alt_tag;
      $data['image'] = $row->image;
      $data['link'] = $row->link;
    } else {
      $data['page_title'] = ' Add Notice Board';
      $data['form_action'] = 'admin/add_notice_board';
      $data['name'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['alt_tag'] = '';
      $data['description'] = '';
      $data['image'] = '';
      $data['link'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['alt_tag'] = $this->request->getVar('alt_tag');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');
        $save['link'] = $this->request->getVar('link');
        if (!empty($_FILES['image']['name'])) {
          $file = $this->request->getFile('image');
      
          if ($file->isValid() && ! $file->hasMoved()) {
              $file_name = $file->getRandomName();
              $uploadPath = WRITEPATH . 'uploads/images/';
      
              // Create folder if it doesn't exist
              if (!is_dir($uploadPath)) {
                  mkdir($uploadPath, 0777, true);
              }
      
              // Move the file
              $file->move($uploadPath, $file_name);
      
              // Save path for database
              $save['image'] = 'writable/uploads/images/' . $file_name;
      
          } else {
              throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
          }
      }
      

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->updateData('notice_board', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_notice_board/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_notice_board/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->insertData('notice_board', $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/notice_board');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_notice_board');
          }
        }
      }
    }
    return view('admin/cms/add_notice_board', $data);
  }

  function delete_notice_board()
  {

    if ($this->request->getVar()) {
      $id = $this->request->getVar('selected');
      if ($id) {
        foreach ($id as $value) {
          $this->AdminModel->deleteData('notice_board', array('id' => $value));
        }
        $this->session->setFlashdata('success', 'Record Delete successfully');
      } else {
        $this->session->setFlashdata('error', '');
      }
    }
    return redirect()->to('admin/notice_board');
  }


  //home end here
  public function about_heading()
  {
    $data['page_title']     = 'About Heading';
    $data['detail']         = $this->AdminModel->all_fetch("about_heading", null);
    echo view('admin/cms/about_heading', $data);
  }

  public function add_about_heading($id = false)
  {

    if (@$id) {

      $data['page_title'] = ' Edit Heading';
      $data['form_action'] = 'admin/add_about_heading/' . $id;
      $row = $this->AdminModel->fs('about_heading', array('id' => $id));
      $data['heading1'] = $row->heading1;
      $data['description1'] = $row->description1;
      $data['short_title1'] = $row->short_title1;
      $data['short_description1'] = $row->short_description1;
      
      $data['heading2'] = $row->heading2;
      $data['description2'] = $row->description2;
      $data['img2'] = $row->img2;
     
      $data['heading3'] = $row->heading3;
      $data['description3'] = $row->description3;
      
      $data['heading4'] = $row->heading4;
      $data['description4'] = $row->description4;
      $data['img4'] = $row->img4;
      $data['alt_tag4'] = $row->alt_tag4;
     
      $data['heading5'] = $row->heading5;
      $data['short_description5'] = $row->short_description5;
      $data['description5'] = $row->description5;
      $data['img5'] = $row->img5;
      $data['alt_tag5'] = $row->alt_tag5;
      
    
      $data['status'] = $row->status;
    } else {

      $data['page_title'] = ' Add Heading';
      $data['form_action'] = 'admin/add_about_heading';
      $data['heading1'] = '';
      $data['description1'] = '';
      $data['short_title1'] = '';
      $data['short_description1'] = '';
     
      $data['heading2'] = '';
      $data['description2'] = '';
      $data['img2'] = '';
      
      $data['heading3'] = '';
      $data['description3'] = '';
     
      $data['heading4'] = '';
      $data['description4'] = '';
      $data['alt_tag4'] = '';
      $data['img4'] = '';
      $data['heading5'] = '';
      $data['short_description5'] = '';
      $data['description5'] = '';
      $data['alt_tag5'] = '';
     
      $data['status'] = '';
      
    

    }


    if ($this->request->getMethod() == 'post') {

      $rules = [
        'heading1'      =>  'required|trim',
       
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['heading1'] = $this->request->getVar('heading1');
        $save['description1'] = $this->request->getVar('description1');
        $save['short_title1'] = $this->request->getVar('short_title1');
        $save['short_description1'] = $this->request->getVar('short_description1');
      
       
        $save['heading2'] = $this->request->getVar('heading2');
        $save['description2'] = $this->request->getVar('description2');
        $save['alt_tag2'] = $this->request->getVar('alt_tag2');
        $save['heading3'] = $this->request->getVar('heading3');
        $save['description3'] = $this->request->getVar('description3');
       
        
        $save['heading4'] = $this->request->getVar('heading4');
        $save['description4'] = $this->request->getVar('description4');
        $save['alt_tag4'] = $this->request->getVar('alt_tag4');
        $save['heading5'] = $this->request->getVar('heading5');
        $save['description5'] = $this->request->getVar('description5');
        $save['short_description5'] = $this->request->getVar('short_description5');
        $save['alt_tag5'] = $this->request->getVar('alt_tag5');
       
        $save['status']   = $this->request->getVar('status');
        

        if (!empty($_FILES['img5']['name'])) {
          $file = $this->request->getFile('img5');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/images/', $file_name)) {
              $save['img5'] =  'uploads/images/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }
        
        
        
        if (!empty($_FILES['img2']['name'])) {
          $file = $this->request->getFile('img2');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/images/', $file_name)) {
              $save['img2'] =  'uploads/images/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }
        
        if (!empty($_FILES['img4']['name'])) {
          $file = $this->request->getFile('img4');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/images/', $file_name)) {
              $save['img4'] =  'uploads/images/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }


        if ($id) {

          $result =  $this->AdminModel->updateData('about_heading', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_about_heading/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_about_heading/' . $id);
          }
        } else {


          $result =  $this->AdminModel->insertData('about_heading', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/about_heading');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_about_heading');
          }
        }
      }
    }
    echo view('admin/cms/add_about_heading', $data);
  }




  ////////////
  public function kindergarden_heading()
  {
    $data['page_title']     = 'Kindergarden Heading';
    $data['detail']         = $this->AdminModel->all_fetch("kindergarden_heading", null);
    echo view('admin/cms/kindergarden_heading', $data);
  }

  public function add_kindergarden_heading($id = false)
  {

    if (@$id) {

      $data['page_title'] = ' Edit Heading';
      $data['form_action'] = 'admin/add_kindergarden_heading/' . $id;
      $row = $this->AdminModel->fs('kindergarden_heading', array('id' => $id));
      $data['heading1'] = $row->heading1;
      $data['title1'] = $row->title1;
      $data['description1'] = $row->description1;
      $data['heading2'] = $row->heading2;
      $data['description2'] = $row->description2;
      $data['heading3'] = $row->heading3;
      $data['description3'] = $row->description3;
      $data['heading4'] = $row->heading4;
      $data['description4'] = $row->description4;
      $data['heading5'] = $row->heading5;
      $data['description5'] = $row->description5;
      $data['img5']     = $row->img5;
      $data['alt_tag5'] = $row->alt_tag5;
      
      $data['status'] = $row->status;
    } else {

      $data['page_title'] = ' Add Heading';
      $data['form_action'] = 'admin/add_kindergarden_heading';
      $data['heading1'] = '';
      $data['title1'] = '';
      $data['description1'] = '';
      $data['heading2'] = '';
      $data['description2'] = '';
      $data['heading3'] = '';
      $data['description3'] = '';
      $data['heading4'] = '';
      $data['description4'] = '';
      $data['heading5'] = '';
      $data['description5'] = '';
      $data['img5']     = '';
      $data['alt_tag5'] = '';
      
      $data['status'] = '';
    }


    if ($this->request->getMethod() == 'post') {

      $rules = [
        'heading1'      =>  'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['heading1'] = $this->request->getVar('heading1');
        $save['title1'] = $this->request->getVar('title1');
        $save['description1'] = $this->request->getVar('description1');
        $save['heading2'] = $this->request->getVar('heading2');
        $save['description2'] = $this->request->getVar('description2');
        $save['heading3'] = $this->request->getVar('heading3');
        $save['description3'] = $this->request->getVar('description3');
        $save['heading4'] = $this->request->getVar('heading4');
        $save['description4'] = $this->request->getVar('description4');
        $save['heading5'] = $this->request->getVar('heading5');
        $save['description5'] = $this->request->getVar('description5');
        $save['alt_tag5'] = $this->request->getVar('alt_tag5');
        $save['status']   = $this->request->getVar('status');

        if (!empty($_FILES['img5']['name'])) {
          $file = $this->request->getFile('img5');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/images/', $file_name)) {
              $save['img5'] =  'uploads/images/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }
        
        
       if ($id) {

          $result =  $this->AdminModel->updateData('kindergarden_heading', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_kindergarden_heading/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_kindergarden_heading/' . $id);
          }
        } else {


          $result =  $this->AdminModel->insertData('kindergarden_heading', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/kindergarden_heading');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_kindergarden_heading');
          }
        }
      }
    }
    echo view('admin/cms/add_kindergarden_heading', $data);
  }


  
  ////////leadership_heading//////////////
  public function leadership_heading()
  {
    $data['page_title']     = 'Heading';
    $data['detail']         = $this->AdminModel->all_fetch("leadership_heading", null);
    echo view('admin/cms/leadership_heading', $data);
  }

  public function add_leadership_heading($id = false)
  {

    if (@$id) {

      $data['page_title'] = ' Edit Heading';
      $data['form_action'] = 'admin/add_leadership_heading/' . $id;
      $row = $this->AdminModel->fs('leadership_heading', array('id' => $id));
      $data['heading1'] = $row->heading1;
      $data['description1'] = $row->description1;
      $data['heading2'] = $row->heading2;
      $data['description2'] = $row->description2;
      $data['heading3'] = $row->heading3;
      $data['description3'] = $row->description3;
      $data['phone2'] = $row->phone2;
      $data['email2'] = $row->email2;
      $data['heading4'] = $row->heading4;
      $data['description4'] = $row->description4;
      $data['img2'] = $row->img2;
      $data['alt_tag2'] = $row->alt_tag2;
      $data['status'] = $row->status;
    } else {

      $data['page_title'] = ' Add Heading';
      $data['form_action'] = 'admin/add_leadership_heading';
      $data['heading1'] = '';
      $data['description1'] = '';
      $data['status'] = '';
      $data['heading2'] = '';
      $data['description2'] = '';
      $data['heading3'] = '';
      $data['description3'] = '';
      $data['phone2'] = '';
      $data['email2'] = '';
      $data['heading4'] = '';
      $data['description4'] = '';
      $data['img2'] = '';
      $data['alt_tag2'] = '';
    }


    if ($this->request->getMethod() == 'post') {

      $rules = [
        'heading1'      =>  'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['heading1'] = $this->request->getVar('heading1');
        $save['description1'] = $this->request->getVar('description1');
        $save['heading2'] = $this->request->getVar('heading2');
        $save['description2'] = $this->request->getVar('description2');
        $save['heading3'] = $this->request->getVar('heading3');
        $save['description3'] = $this->request->getVar('description3');
        $save['phone2'] = $this->request->getVar('phone2');
        $save['email2'] = $this->request->getVar('email2');
        $save['heading4'] = $this->request->getVar('heading4');
        $save['description4'] = $this->request->getVar('description4');
        $save['alt_tag2'] = $this->request->getVar('alt_tag2');
        $save['status']   = $this->request->getVar('status');
        
        if (!empty($_FILES['img2']['name'])) {
          $file = $this->request->getFile('img2');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/images/', $file_name)) {
              $save['img2'] =  'uploads/images/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }
        
        if ($id) {

          $result =  $this->AdminModel->updateData('leadership_heading', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_leadership_heading/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_leadership_heading/' . $id);
          }
        } else {


          $result =  $this->AdminModel->insertData('leadership_heading', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/leadership_heading');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_leadership_heading');
          }
        }
      }
    }
    echo view('admin/cms/add_leadership_heading', $data);
  }


  ////////
  public function sustainability_heading()
  {
    $data['page_title']     = 'Heading';
    $data['detail']         = $this->AdminModel->all_fetch("sustainability_heading", null);
    echo view('admin/cms/sustainability_heading', $data);
  }

  public function add_sustainability_heading($id = false)
  {

    if (@$id) {

      $data['page_title'] = ' Edit Heading';
      $data['form_action'] = 'admin/add_sustainability_heading/' . $id;
      $row = $this->AdminModel->fs('sustainability_heading', array('id' => $id));
      $data['heading1'] = $row->heading1;
      $data['description1'] = $row->description1;
      $data['heading2'] = $row->heading2;
      $data['description2'] = $row->description2;
      $data['heading3'] = $row->heading3;
      $data['description3'] = $row->description3;
      $data['youtube_link'] = $row->youtube_link;
      $data['heading4'] = $row->heading4;
      $data['description4'] = $row->description4;
      $data['img4'] = $row->img4;
      $data['alt_tag4'] = $row->alt_tag4;
      $data['status'] = $row->status;
    } else {

      $data['page_title'] = ' Add Heading';
      $data['form_action'] = 'admin/add_sustainability_heading';
      $data['heading1'] = '';
      $data['description1'] = '';
      $data['status'] = '';
      $data['heading2'] = '';
      $data['description2'] = '';
      $data['heading3'] = '';
      $data['description3'] = '';
      $data['youtube_link'] = '';
      $data['heading4'] = '';
      $data['description4'] = '';
      $data['img4'] = '';
      $data['alt_tag4'] = '';
    }


    if ($this->request->getMethod() == 'post') {

      $rules = [
        'heading1'      =>  'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['heading1'] = $this->request->getVar('heading1');
        $save['description1'] = $this->request->getVar('description1');
        $save['heading2'] = $this->request->getVar('heading2');
        $save['description2'] = $this->request->getVar('description2');
        $save['heading3'] = $this->request->getVar('heading3');
        $save['description3'] = $this->request->getVar('description3');
        $save['youtube_link'] = $this->request->getVar('youtube_link');
        $save['heading4'] = $this->request->getVar('heading4');
        $save['description4'] = $this->request->getVar('description4');
        $save['alt_tag4'] = $this->request->getVar('alt_tag4');
        $save['status']   = $this->request->getVar('status');
        
        if (!empty($_FILES['img4']['name'])) {
          $file = $this->request->getFile('img4');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/images/', $file_name)) {
              $save['img4'] =  'uploads/images/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }
        
        if ($id) {

          $result =  $this->AdminModel->updateData('sustainability_heading', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_sustainability_heading/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_sustainability_heading/' . $id);
          }
        } else {


          $result =  $this->AdminModel->insertData('sustainability_heading', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/sustainability_heading');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_sustainability_heading');
          }
        }
      }
    }
    echo view('admin/cms/add_sustainability_heading', $data);
  }


  

  /////////////////////////
  ////////////
  public function contact_heading()
  {
    $data['page_title']     = 'Heading';
    $data['detail']         = $this->AdminModel->all_fetch("contact_heading", null);
    echo view('admin/cms/contact_heading', $data);
  }

  public function add_contact_heading($id = false)
  {

    if (@$id) {

      $data['page_title'] = ' Edit Heading';
      $data['form_action'] = 'admin/add_contact_heading/' . $id;
      $row = $this->AdminModel->fs('contact_heading', array('id' => $id));
      $data['heading1'] = $row->heading1;
      $data['heading2'] = $row->heading2;
      $data['description1'] = $row->description1;
      $data['short_description1'] = $row->short_description1;
      $data['description2'] = $row->description2;
      $data['short_description2'] = $row->short_description2;
      $data['status'] = $row->status;
    } else {

      $data['page_title'] = ' Add Heading';
      $data['form_action'] = 'admin/add_contact_heading';
      $data['heading1'] = '';
      $data['status'] = '';
      $data['heading2'] = '';
      $data['short_description2'] = '';
      $data['description2'] = '';
      $data['description1'] = '';
      $data['short_description1'] = '';
    }


    if ($this->request->getMethod() == 'post') {

      $rules = [
        'heading1'      =>  'required|trim',
        'heading2'      =>  'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['heading1'] = $this->request->getVar('heading1');
        $save['heading2'] = $this->request->getVar('heading2');
        $save['description1'] = $this->request->getVar('description1');
        $save['short_description1'] = $this->request->getVar('short_description1');
        $save['description2'] = $this->request->getVar('description2');
        $save['short_description2'] = $this->request->getVar('short_description2');
        $save['status']   = $this->request->getVar('status');

        if ($id) {

          $result =  $this->AdminModel->updateData('contact_heading', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_contact_heading/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_contact_heading/' . $id);
          }
        } else {


          $result =  $this->AdminModel->insertData('contact_heading', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/contact_heading');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_contact_heading');
          }
        }
      }
    }
    echo view('admin/cms/add_contact_heading', $data);
  }
  ////////////////////////////

  function milestones()
  {

    $model = new MilestoneModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Experience';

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
    echo view('admin/cms/milestones', $data);
  }


  function add_milestones($id = false)
  {

    $model = new MilestoneModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit Experience';
      $data['form_action'] = 'admin/add_milestones/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add Experience';
      $data['form_action'] = 'admin/add_milestones';
      $data['name'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['description'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
       
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_milestones/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_milestones/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_milestones');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_milestones');
          }
        }
      }
    }
    return view('admin/cms/add_milestones', $data);
  }

  function delete_milestones()
  {
    $model = new MilestoneModel();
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
    return redirect()->to('admin/milestones');
  }


  /////////////
  function contact_info()
  {

    $model = new ContactInfoModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Regional Office';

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
    echo view('admin/cms/contact_info', $data);
  }


  function add_contact_info($id = false)
  {

    $model = new ContactInfoModel();
    if (!empty($id)) {
      $data['page_title'] = ' Edit Regional Office';
      $data['form_action'] = 'admin/add_contact_info/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['address'] = $row->address;
      $data['map'] = $row->map;
      $data['title'] = $row->title;
      $data['name'] = $row->name;
      $data['email'] = $row->email;
      $data['description'] = $row->description;
      $data['contact'] = $row->contact;
      $data['sort_order'] = $row->sort_order;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add contact info';
      $data['form_action'] = 'admin/add_contact_info';
      $data['address'] = '';
      $data['title'] = '';
      $data['email'] = '';
      $data['description'] = '';
      $data['contact'] = '';
      $data['map'] = '';
      $data['sort_order'] = '';
      $data['status'] = '';
      $data['name'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'address' => 'required|trim',
        'title' => 'required|trim',
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['address'] = $this->request->getVar('address');
        $save['title']   = $this->request->getVar('title');
        $save['map'] = $this->request->getVar('map');
        $save['email'] = $this->request->getVar('email');
        $save['description'] = $this->request->getVar('description');
        $save['contact'] = $this->request->getVar('contact');
        $save['sort_order'] = $this->request->getVar('sort_order');
        $save['status'] = $this->request->getVar('status');
        $save['name'] = $this->request->getVar('name');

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
        
        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_contact_info/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_contact_info/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_contact_info');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_contact_info');
          }
        }
      }
    }
    return view('admin/cms/add_contact_info', $data);
  }

  function delete_contact_info()
  {
    $model = new ContactInfoModel();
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
    return redirect()->to('admin/contact_info');
  }



  ///////////////

  function about_mission()
  {

    $model = new AboutMissionModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Vision & Mission';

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
    echo view('admin/cms/about_mission', $data);
  }


  function add_about_mission($id = false)
  {

    $model = new AboutMissionModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit Vision & Mission';
      $data['form_action'] = 'admin/add_about_mission/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
      $data['alt_tag'] = $row->alt_tag;
    } else {
      $data['page_title'] = ' Add Vision & Mission';
      $data['form_action'] = 'admin/add_about_mission';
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
        'status' => 'required|trim',
        'sortOrder' => 'required|trim',
        'description' => 'required|trim',
        'alt_tag' => 'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');
        $save['alt_tag'] = $this->request->getVar('alt_tag');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_about_mission/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_about_mission/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_about_mission');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_about_mission');
          }
        }
      }
    }
    return view('admin/cms/add_about_mission', $data);
  }

  function delete_about_mission()
  {
    $model = new AboutMissionModel();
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
    return redirect()->to('admin/about_mission');
  }



  //////////////////////////////////

  function cbsc_disclosures()
  {

    $model = new CbscDisclosuresModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All CBSC Disclosures';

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
    echo view('admin/cms/cbsc_disclosures', $data);
  }


  function add_cbsc_disclosures($id = false)
  {

    $model = new CbscDisclosuresModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit CBSC Disclosures';
      $data['form_action'] = 'admin/add_cbsc_disclosures/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add CBSC Disclosures';
      $data['form_action'] = 'admin/add_cbsc_disclosures';
      $data['name'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['description'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_cbsc_disclosures/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_cbsc_disclosures/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/cbsc_disclosures');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_cbsc_disclosures');
          }
        }
      }
    }
    return view('admin/cms/add_cbsc_disclosures', $data);
  }

  function delete_cbsc_disclosures()
  {
    $model = new CbscDisclosuresModel();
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
    return redirect()->to('admin/cbsc_disclosures');
  }
  
  
  //////////////////////////////////

  function sustainability_category()
  {

    $model = new SustainabilityCategoryModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Sustainability Category';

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
    echo view('admin/cms/sustainability_category', $data);
  }


  function add_sustainability_category($id = false)
  {

    $model = new SustainabilityCategoryModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit Sustainability Category';
      $data['form_action'] = 'admin/add_sustainability_category/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add Sustainability Category';
      $data['form_action'] = 'admin/add_sustainability_category';
      $data['name'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['description'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_sustainability_category/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_sustainability_category/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_sustainability_category');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_sustainability_category');
          }
        }
      }
    }
    return view('admin/cms/add_sustainability_category', $data);
  }

  function delete_sustainability_category()
  {
    $model = new SustainabilityCategoryModel();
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
    return redirect()->to('admin/sustainability_category');
  }



  //////////////////////////////////

  function kindergarden_category()
  {

    $model = new kindergardenCategoryModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Kinder Garden Category';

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
    echo view('admin/cms/kindergarden_category', $data);
  }


  function add_kindergarden_category($id = false)
  {

    $model = new kindergardenCategoryModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit kindergarden Category';
      $data['form_action'] = 'admin/add_kindergarden_category/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add kindergarden Category';
      $data['form_action'] = 'admin/add_kindergarden_category';
      $data['name'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['description'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_kindergarden_category/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_kindergarden_category/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_kindergarden_category');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_kindergarden_category');
          }
        }
      }
    }
    return view('admin/cms/add_kindergarden_category', $data);
  }

  function delete_kindergarden_category()
  {
    $model = new kindergardenCategoryModel();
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
    return redirect()->to('admin/kindergarden_category');
  }
  //////////////////////////



  function sustainability_project()
  {

    $model = new SustainabilityProjectModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Sustainability Project';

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
    echo view('admin/cms/sustainability_project', $data);
  }


  function add_sustainability_project($id = false)
  {

    $model = new SustainabilityProjectModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit Sustainability Project';
      $data['form_action'] = 'admin/add_sustainability_project/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['short_description'] = $row->short_description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add Sustainability Project';
      $data['form_action'] = 'admin/add_sustainability_project';
      $data['name'] = '';
      $data['short_description'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['description'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');
        $save['short_description'] = $this->request->getVar('short_description');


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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_sustainability_project/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_sustainability_project/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_sustainability_project');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_sustainability_project');
          }
        }
      }
    }
    return view('admin/cms/add_sustainability_project', $data);
  }

  function delete_sustainability_project()
  {
    $model = new SustainabilityProjectModel();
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
    return redirect()->to('admin/sustainability_project');
  }



  /////////////////////////



  function sustainability_gallery()
  {

    $model = new SustainabilityGalleryModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Sustainability Gallery';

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
    echo view('admin/cms/sustainability_gallery', $data);
  }


  function add_sustainability_gallery($id = false)
  {

    $model = new SustainabilityGalleryModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit Sustainability Gallery';
      $data['form_action'] = 'admin/add_sustainability_gallery/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add Sustainability Gallery';
      $data['form_action'] = 'admin/add_sustainability_gallery';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'sortOrder' => 'required|trim',
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');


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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_sustainability_gallery/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_sustainability_gallery/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_sustainability_gallery');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_sustainability_gallery');
          }
        }
      }
    }
    return view('admin/cms/add_sustainability_gallery', $data);
  }

  function delete_sustainability_gallery()
  {
    $model = new SustainabilityGalleryModel();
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
    return redirect()->to('admin/sustainability_gallery');
  }













  ///////////////////////////
  public function catalogue_category()
  {

    $data['page_title'] = 'All Catalogue Category';
    $data['details'] = $this->AdminModel->all_fetch('catalogue_category', null);
    $data['config_logo'] = $this->config_logo;
    return view('admin/cms/catalogue_category', $data);
  }



  public function add_catalogue_category($id = false)
  {


    if (!empty($id)) {
      $data['page_title'] = 'Edit Catalogue Category';
      $data['form_action'] = 'admin/add_catalogue_category/' . $id;
      $row = $this->AdminModel->fs('catalogue_category', array('id' => $id));

      $data['name'] = $row->name;
      $data['sort_order'] = @$row->sort_order;
      $data['slug'] = @$row->slug;

      $data['status'] = $row->status;
    } else {

      $data['page_title'] = 'Add Catalogue Category';
      $data['form_action'] = 'admin/add_catalogue_category';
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
          $result = $this->AdminModel->updateData('catalogue_category', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_catalogue_category/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_catalogue_category/' . $id);
          }
        } else {

          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result = $this->AdminModel->insertData('catalogue_category', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/catalogue_category');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/catalogue_category');
          }
        }
      }
    }
    return view('admin/cms/add_catalogue_category', $data);
  }



  function delete_catalogue_category()
  {

    if ($this->request->getVar('selected')) {
      $id = $this->request->getVar('selected');

      if ($id) {
        foreach ($id as $key => $value) {
          $this->AdminModel->deleteData('catalogue_category', array('id' => $value));
        }
        $this->session->setFlashdata('success', 'Record Delete successfully');
      } else {
        $this->session->setFlashdata('error', '');
      }
    }

    return redirect()->to('admin/catalogue_category');
  }

  ////////////////////////

  function catalogues()
  {

    $model = new CataloguesModel();
    $data['page_title'] = 'Catalogue List';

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
    $data['detail'] = $model->asObject()->where($query)->like($like)->select('catalogues.*,bc.name as category_name')->join('catalogue_category bc', 'catalogues.cat_id=bc.id', 'left')->orderBy('catalogues.id', 'asc')->paginate($data['perPage']);
    $data['page'] = isset($_GET['page']) ? $_GET['page'] : 0;

    $data['total'] = $model->where($query)->like($like)->countAllResults();

    $data['data'] = $model->paginate($data['perPage']);
    $data['pager'] = $model->pager;

    $data['pages'] = round($data['total'] / $data['perPage']);
    $data['offset'] = $data['page'] <= 1 ? 0 : $data['page'] * $data['perPage'] - $data['perPage'];
    // end

    $data['config_logo'] = $this->config_logo;
    return view('admin/cms/catalogues', $data);
  }


  public function add_catalogues($id = false)
  {


    $data['blogCategoryList'] = $this->AdminModel->all_fetch('catalogue_category', array('status' => 1), 'sort_order', 'asc');
    $model = new CataloguesModel();
    if (!empty($id)) {
      $data['page_title'] = 'Edit Blog';
      $data['form_action'] = 'admin/add_catalogues/' . $id;
      $row = $model->asObject()->find($id);
      $data['name'] = $row->name;
      $data['status'] = $row->status;
      $data['big'] = $row->big;
      $data['image'] = $row->image;
      $data['pdf'] = $row->pdf;
      $data['cat_id'] = $row->cat_id;
      $data['sort_order'] = $row->sort_order;
    } else {
      $data['page_title'] = 'Add media';
      $data['form_action'] = 'admin/add_catalogues';
      $data['name'] = '';
      $data['cat_id'] = '';
      $data['sort_order'] = '';
      $data['status'] = '';
      $data['big'] = '';
      $data['image'] = '';
      $data['pdf'] = '';
    }


    $rules = [
      'name' => ['lable' => 'Title', 'rules' => 'required|trim']
    ];
    if ($this->request->getMethod() == 'post') {

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {
        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['cat_id'] = $this->request->getVar('cat_id');
        $save['sort_order'] = $this->request->getVar('sort_order');
        $save['title'] = $this->request->getVar('title');
        $save['status'] = $this->request->getVar('status');
        $save['big'] = $this->request->getVar('big');


        if (!empty($_FILES['image']['name'])) {
          $file = $this->request->getFile('image');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/image/', $file_name)) {
              $save['image'] = 'uploads/image/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }

        if (!empty($_FILES['pdf']['name'])) {
          $file = $this->request->getFile('pdf');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/pdf/', $file_name)) {
              $save['pdf'] = 'uploads/pdf/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }


        if (!empty($id)) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result = $model->update(array('id' => $id), $save);
          if ($result) {
            session()->setFlashdata('success', 'Record update success');
            return redirect()->to('admin/add_catalogues/' . $id);
          } else {
            session()->setFlashdata('error', 'Record update unsuccess');
            return redirect()->to('admin/add_catalogues/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result = $model->save($save); // work for both mehtod // $model->insert($save);
          if ($result) {
            session()->setFlashdata('success', 'Record Insert success');
            return redirect()->to('admin/add_catalogues');
          } else {
            session()->setFlashdata('error', 'Record update unsuccess');
            return redirect()->to('admin/add_catalogues');
          }
        }
      }
    }
    return view('admin/cms/add_catalogues', $data);
  }



  function delete_media()
  {
    $model = new CataloguesModel();
    $ids = $this->request->getVar('selected');
    if ($ids) {
      foreach ($ids as $key => $value) {
        $model->delete(array('id' => $value));
      }
      $this->session->setFlashdata('success', 'Record Delete success');
    }
    return redirect()->to('admin/media');
  }

  // Career Benefits

  function smart_galarie()
  {
    $model = new SmartGalarieModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Smart Galarie List';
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
    echo view('admin/cms/smart_galarie', $data);
  }


  function add_smart_galarie($id = false)
  {
    $data['zoneList'] = $this->AdminModel->all_fetch('zone', array('status' => 1), 'sort_order', 'asc');

    $model = new SmartGalarieModel();
    if (!empty($id)) {
      $data['page_title'] = ' Edit Smart Galarie';
      $data['form_action'] = 'admin/add_smart_galarie/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['status'] = $row->status;
      $data['name'] = $row->name;
      $data['link'] = $row->link;
      $data['zone'] = $row->zone;
      $data['address'] = $row->address;
      $data['image'] = $row->image;
      $data['sort_order'] = $row->sort_order;
    } else {
      $data['page_title'] = ' Add Smart Galarie';
      $data['form_action'] = 'admin/add_smart_galarie';
      $data['name'] = '';
      $data['status'] = '';
      $data['image'] =  '';
      $data['sort_order'] = '';
      $data['link'] = '';
      $data['zone'] = '';
      $data['address'] = '';
    }

    if ($this->request->getMethod() == 'post') {
      $rules = [
        'name' => 'trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['status'] = $this->request->getVar('status');
        $save['link'] = $this->request->getVar('link');
        $save['address'] = $this->request->getVar('address');
        $save['sort_order'] = $this->request->getVar('sort_order');
        $save['zone'] = $this->request->getVar('zone');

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
            return redirect()->to('admin/add_smart_galarie/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_smart_galarie/' . $id);
          }
        } else {

          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/smart_galarie');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_smart_galarie');
          }
        }
      }
    }
    return view('admin/cms/add_smart_galarie', $data);
  }


  function delete_smart_galarie()
  {
    $model = new SmartGalarieModel();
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
    return redirect()->to('admin/smart_galarie');
  }


  function facilities()
  {


    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All facilities';

    $data['detail'] = $this->AdminModel->all_fetch('facilities', null);

    $data['config_logo'] = $this->config_logo;
    echo view('admin/cms/facilities', $data);
  }


  function add_facilities($id = false)
  {



    if (!empty($id)) {
      $data['page_title'] = ' Edit Facilities';
      $data['form_action'] = 'admin/add_facilities/' . $id;
      $row = $this->AdminModel->fs('facilities', array('id' => $id));
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['alt_tag'] = $row->alt_tag;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add facilities';
      $data['form_action'] = 'admin/add_facilities';
      $data['name'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['alt_tag'] = '';
      $data['description'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'sortOrder' => 'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['alt_tag'] = $this->request->getVar('alt_tag');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->updateData('facilities', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_facilities/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_facilities/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->insertData('facilities', $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_facilities');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_facilities');
          }
        }
      }
    }
    return view('admin/cms/add_facilities', $data);
  }

  function delete_facilities()
  {

    if ($this->request->getVar()) {
      $id = $this->request->getVar('selected');
      if ($id) {
        foreach ($id as $value) {
          $this->AdminModel->deleteData('facilities', array('id' => $value));
        }
        $this->session->setFlashdata('success', 'Record Delete successfully');
      } else {
        $this->session->setFlashdata('error', '');
      }
    }
    return redirect()->to('admin/facilities');
  }
  
  
  function home_key_usp()
  {


    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Key USP';

    $data['detail'] = $this->AdminModel->all_fetch('home_key_usp', null);

    $data['config_logo'] = $this->config_logo;
    echo view('admin/cms/home_key_usp', $data);
  }


  function add_home_key_usp($id = false)
  {



    if (!empty($id)) {
      $data['page_title'] = ' Edit Key USP';
      $data['form_action'] = 'admin/add_home_key_usp/' . $id;
      $row = $this->AdminModel->fs('home_key_usp', array('id' => $id));
      $data['name'] = $row->name;
      $data['link'] = $row->link;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['alt_tag'] = $row->alt_tag;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add Key USP';
      $data['form_action'] = 'admin/add_home_key_usp';
      $data['name'] = '';
      $data['link'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['alt_tag'] = '';
      $data['description'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'sortOrder' => 'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['link'] = $this->request->getVar('link');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['alt_tag'] = $this->request->getVar('alt_tag');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->updateData('home_key_usp', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_home_key_usp/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_home_key_usp/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->insertData('home_key_usp', $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_home_key_usp');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_home_key_usp');
          }
        }
      }
    }
    return view('admin/cms/add_home_key_usp', $data);
  }

  function delete_home_key_usp()
  {

    if ($this->request->getVar()) {
      $id = $this->request->getVar('selected');
      if ($id) {
        foreach ($id as $value) {
          $this->AdminModel->deleteData('home_key_usp', array('id' => $value));
        }
        $this->session->setFlashdata('success', 'Record Delete successfully');
      } else {
        $this->session->setFlashdata('error', '');
      }
    }
    return redirect()->to('admin/home_key_usp');
  }

  function about_core_value()
  {

    $model = new AboutCoreValueModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Core Value';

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
    echo view('admin/cms/about_core_value', $data);
  }


  function add_about_core_value($id = false)
  {

    $model = new AboutCoreValueModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit Core Value';
      $data['form_action'] = 'admin/add_about_core_value/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['name'] = $row->name;
      $data['function_area'] = $row->function_area;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
      $data['alt_tag'] = $row->alt_tag;
    } else {
      $data['page_title'] = ' Add Core Value';
      $data['form_action'] = 'admin/add_about_core_value';
      $data['name'] = '';
      $data['function_area'] = '';
      $data['sortOrder'] = '';
      $data['status'] = '';
      $data['description'] = '';
      $data['image'] = '';
      $data['alt_tag'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'status' => 'required|trim',
        'sortOrder' => 'required|trim',
        'description' => 'required|trim',
        'alt_tag' => 'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['function_area'] = $this->request->getVar('function_area');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');
        $save['alt_tag'] = $this->request->getVar('alt_tag');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_about_core_value/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_about_core_value/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_about_core_value');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_about_core_value');
          }
        }
      }
    }
    return view('admin/cms/add_about_core_value', $data);
  }

  function delete_about_core_value()
  {
    $model = new AboutCoreValueModel();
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
    return redirect()->to('admin/about_core_value');
  }

  function about_innovation()
  {

    $model = new AboutInnovationModel();
    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Innovation';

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
    echo view('admin/cms/about_innovation', $data);
  }


  function add_about_innovation($id = false)
  {

    $model = new AboutInnovationModel();

    if (!empty($id)) {
      $data['page_title'] = ' Edit Innovation';
      $data['form_action'] = 'admin/add_about_innovation/' . $id;
      $row = $model->asObject()->where(array('id' => $id))->first();
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sortOrder'] = $row->sortOrder;
      $data['status'] = $row->status;
      $data['image'] = $row->image;
      $data['alt_tag'] = $row->alt_tag;
    } else {
      $data['page_title'] = ' Add Innovation';
      $data['form_action'] = 'admin/add_about_innovation';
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
        'status' => 'required|trim',
        'sortOrder' => 'required|trim',
        'description' => 'required|trim',
        'alt_tag' => 'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sortOrder'] = $this->request->getVar('sortOrder');
        $save['status'] = $this->request->getVar('status');
        $save['alt_tag'] = $this->request->getVar('alt_tag');
        $save['description'] = $this->request->getVar('description');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->update(array('id' => $id), $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_about_innovation/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_about_innovation/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $model->insert($save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_about_innovation');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_about_innovation');
          }
        }
      }
    }
    return view('admin/cms/add_about_innovation', $data);
  }

  function delete_about_innovation()
  {
    $model = new AboutInnovationModel();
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
    return redirect()->to('admin/about_innovation');
  }
//////////////////////////
public function global_presence()
{

  $data['page_title'] = 'All Global Presence';
  $data['details'] = $this->AdminModel->all_fetch('global_presence', null);
  $data['config_logo'] = $this->config_logo;
  return view('admin/cms/global_presence', $data);

}



public function add_global_presence($id = false)
{


  if (!empty($id)) {
    $data['page_title'] = 'Edit Global Presence';
    $data['form_action'] = 'admin/add_global_presence/' . $id;
    $row = $this->AdminModel->fs('global_presence', array('id' => $id));

    $data['name'] = $row->name;
    $data['sort_order'] = @$row->sort_order;
    $data['status'] = $row->status;
    $data['description'] = $row->description;

  } else {

    $data['page_title'] = 'Add Global Presence';
    $data['form_action'] = 'admin/add_global_presence';
    $data['name'] = '';
    $data['status'] = '';
    $data['sort_order'] = '';
    $data['description'] = '';
  }

  if ($this->request->getMethod() == 'post') {

    $rules = [
      'name' => ['label' => 'Name', 'rules' => 'trim'],
      'description' => ['label' => 'Description', 'rules' => 'trim'],

    ];

    if ($this->validate($rules) == false) {
      $data['validation'] = $this->validator;
    } else {

      $save = array();
      $save['sort_order'] = $this->request->getVar('sort_order');
      $save['status'] = $this->request->getVar('status');
      $save['description'] = $this->request->getVar('description');
      $save['name'] = $this->request->getVar('name');


      if ($id) {
        $save['id'] = $id;
        $save['modify_date'] = date('Y-m-d H:i:s');
        $result = $this->AdminModel->updateData('global_presence', $save, array('id' => $id));
        if ($result) {
          $this->session->setFlashdata('success', 'Record Update successfully');
          return redirect()->to('admin/add_global_presence/' . $id);
        } else {
          $this->session->setFlashdata('error', 'Record not update');
          return redirect()->to('admin/add_global_presence/' . $id);
        }
      } else {

        $save['create_date'] = date('Y-m-d H:i:s');
        $save['modify_date'] = date('Y-m-d H:i:s');
        $result = $this->AdminModel->insertData('global_presence', $save);
        if ($result) {

          $this->session->setFlashdata('success', 'Record insert successfully');
          return redirect()->to('admin/global_presence');
        } else {
          $this->session->setFlashdata('error', 'Record not insert');
          return redirect()->to('admin/global_presence');
        }

      }

    }
  }
  return view('admin/cms/add_global_presence', $data);

}



function delete_global_presence()
{

  if ($this->request->getVar('selected')) {
    $id = $this->request->getVar('selected');

    if ($id) {
      foreach ($id as $key => $value) {
        $this->AdminModel->deleteData('global_presence', array('id' => $value));
      }
      $this->session->setFlashdata('success', 'Record Delete successfully');
    } else {
      $this->session->setFlashdata('error', '');
    }

  }

  return redirect()->to('admin/global_presence');
}



public function infrastructure()
{

  $data['page_title'] = 'All Infrastructure';
  $data['details'] = $this->AdminModel->all_fetch('infrastructure', null);
  $data['config_logo'] = $this->config_logo;
  return view('admin/cms/infrastructure', $data);

}



public function add_infrastructure($id = false)
{

  $data['all_type'] = array('1'=>'Machinery','2'=>'Lab');
  if (!empty($id)) {
    $data['page_title'] = 'Edit Infrastructure';
    $data['form_action'] = 'admin/add_infrastructure/' . $id;
    $row = $this->AdminModel->fs('infrastructure', array('id' => $id));

    $data['name'] = $row->name;
    
    $data['sort_order'] = @$row->sort_order;
    $data['status'] = $row->status;
    $data['description'] = $row->description;
    $data['image'] = $row->image;
    $data['alt_tag'] = $row->alt_tag;

  } else {

    $data['page_title'] = 'Add Infrastructure';
    $data['form_action'] = 'admin/add_infrastructure';
    $data['name'] = '';
    $data['status'] = '';
    $data['sort_order'] = '';
    $data['description'] = '';
    $data['alt_tag'] = '';
    $data['image'] = '';
  }

  if ($this->request->getMethod() == 'post') {

    $rules = [
      'name' => ['label' => 'Name', 'rules' => 'trim'],
     
    ];

    if ($this->validate($rules) == false) {
      $data['validation'] = $this->validator;
    } else {

      $save = array();
      $save['sort_order'] = $this->request->getVar('sort_order');
      $save['status'] = $this->request->getVar('status');
      $save['description'] = $this->request->getVar('description');
      $save['name'] = $this->request->getVar('name');
      $save['alt_tag'] = $this->request->getVar('alt_tag');
      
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


      if ($id) {
        $save['id'] = $id;
        $save['modify_date'] = date('Y-m-d H:i:s');
        $result = $this->AdminModel->updateData('infrastructure', $save, array('id' => $id));
        if ($result) {
          $this->session->setFlashdata('success', 'Record Update successfully');
          return redirect()->to('admin/add_infrastructure/' . $id);
        } else {
          $this->session->setFlashdata('error', 'Record not update');
          return redirect()->to('admin/add_infrastructure/' . $id);
        }
      } else {

        $save['create_date'] = date('Y-m-d H:i:s');
        $save['modify_date'] = date('Y-m-d H:i:s');
        $result = $this->AdminModel->insertData('infrastructure', $save);
        if ($result) {

          $this->session->setFlashdata('success', 'Record insert successfully');
          return redirect()->to('admin/infrastructure');
        } else {
          $this->session->setFlashdata('error', 'Record not insert');
          return redirect()->to('admin/infrastructure');
        }

      }

    }
  }
  return view('admin/cms/add_infrastructure', $data);

}



function delete_infrastructure()
{

  if ($this->request->getVar('selected')) {
    $id = $this->request->getVar('selected');

    if ($id) {
      foreach ($id as $key => $value) {
        $this->AdminModel->deleteData('infrastructure', array('id' => $value));
      }
      $this->session->setFlashdata('success', 'Record Delete successfully');
    } else {
      $this->session->setFlashdata('error', '');
    }

  }

  return redirect()->to('admin/infrastructure');
}



public function infrastructure_service()
{

  $data['page_title'] = 'All Infrastructure Facilities';
  $data['details'] = $this->AdminModel->all_fetch('infrastructure_service', null);
  $data['config_logo'] = $this->config_logo;
  return view('admin/cms/infrastructure_service', $data);

}



public function add_infrastructure_service($id = false)
{


  if (!empty($id)) {
    $data['page_title'] = 'Edit Infrastructure Facilities';
    $data['form_action'] = 'admin/add_infrastructure_service/' . $id;
    $row = $this->AdminModel->fs('infrastructure_service', array('id' => $id));

    $data['name'] = $row->name;
    $data['sort_order'] = @$row->sort_order;
    $data['status'] = $row->status;
    $data['description'] = $row->description;
    $data['image'] = $row->image;
    $data['alt_tag'] = $row->alt_tag;
    $data['full_description'] = $row->full_description;

  } else {

    $data['page_title'] = 'Add Infrastructure Facilities';
    $data['form_action'] = 'admin/add_infrastructure_service';
    $data['name'] = '';
    $data['status'] = '';
    $data['sort_order'] = '';
    $data['description'] = '';
    $data['alt_tag'] = '';
    $data['image'] = '';
    $data['full_description'] ='';
  }

  if ($this->request->getMethod() == 'post') {

    $rules = [
      'name' => ['label' => 'Name', 'rules' => 'required|trim'],
      'description' => ['label' => 'Short Description', 'rules' => 'required|trim'],
      'alt_tag' => ['label' => 'Alt Tag', 'rules' => 'trim'],

    ];

    if ($this->validate($rules) == false) {
      $data['validation'] = $this->validator;
    } else {

      $save = array();
      $save['sort_order'] = $this->request->getVar('sort_order');
      $save['status'] = $this->request->getVar('status');
      $save['description'] = $this->request->getVar('description');
      $save['name'] = $this->request->getVar('name');
      $save['alt_tag'] = $this->request->getVar('alt_tag');
      $save['full_description'] = $this->request->getVar('full_description');
      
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


      if ($id) {
        $save['id'] = $id;
        $save['modify_date'] = date('Y-m-d H:i:s');
        $result = $this->AdminModel->updateData('infrastructure_service', $save, array('id' => $id));
        if ($result) {
          $this->session->setFlashdata('success', 'Record Update successfully');
          return redirect()->to('admin/add_infrastructure_service/' . $id);
        } else {
          $this->session->setFlashdata('error', 'Record not update');
          return redirect()->to('admin/add_infrastructure_service/' . $id);
        }
      } else {

        $save['create_date'] = date('Y-m-d H:i:s');
        $save['modify_date'] = date('Y-m-d H:i:s');
        $result = $this->AdminModel->insertData('infrastructure_service', $save);
        if ($result) {

          $this->session->setFlashdata('success', 'Record insert successfully');
          return redirect()->to('admin/infrastructure_service');
        } else {
          $this->session->setFlashdata('error', 'Record not insert');
          return redirect()->to('admin/infrastructure_service');
        }

      }

    }
  }
  return view('admin/cms/add_infrastructure_service', $data);

}



function delete_infrastructure_service()
{

  if ($this->request->getVar('selected')) {
    $id = $this->request->getVar('selected');

    if ($id) {
      foreach ($id as $key => $value) {
        $this->AdminModel->deleteData('infrastructure_service', array('id' => $value));
      }
      $this->session->setFlashdata('success', 'Record Delete successfully');
    } else {
      $this->session->setFlashdata('error', '');
    }

  }

  return redirect()->to('admin/infrastructure_service');
}

public function infrastructure_heading()
  {
    $data['page_title']     = 'Infrastructure Heading';
    $data['detail']         = $this->AdminModel->all_fetch("infrastructure_heading", null);
    echo view('admin/cms/infrastructure_heading', $data);
  }

  public function add_infrastructure_heading($id = false)
  {

    if (@$id) {

      $data['page_title'] = ' Edit Heading';
      $data['form_action'] = 'admin/add_infrastructure_heading/' . $id;
      $row = $this->AdminModel->fs('infrastructure_heading', array('id' => $id));
      $data['heading1'] = $row->heading1;
      $data['description1'] = $row->description1;
      $data['status'] = $row->status;
      $data['heading2'] = $row->heading2;
      $data['description2'] = $row->description2;
      $data['img2'] = $row->img2;
      $data['video2'] = $row->video2;
      $data['youtube2'] = $row->youtube2;
      $data['alt_tag2'] = $row->alt_tag2;
    } else {

      $data['page_title'] = ' Add Heading';
      $data['form_action'] = 'admin/add_infrastructure_heading';
      $data['heading1'] = '';
      $data['description1'] = '';
      $data['status'] = '';
       $data['heading2'] = '';
      $data['description2'] = '';
      $data['img2'] = '';
      $data['video2'] = '';
      $data['youtube2'] = '';
      $data['alt_tag2'] = '';

    }


    if ($this->request->getMethod() == 'post') {

      $rules = [
        'heading1'      =>  'required|trim',
      
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['heading1'] = $this->request->getVar('heading1');
        $save['description1'] = $this->request->getVar('description1');
        $save['heading2'] = $this->request->getVar('heading2');
        $save['description2'] = $this->request->getVar('description2');
       
        $save['status']   = $this->request->getVar('status');
         if (!empty($_FILES['img2']['name'])) {
          $file = $this->request->getFile('img2');
          if ($file->isValid() && !$file->hasMoved()) {
            $file_name = $file->getRandomName();
            if ($file->move('uploads/images/', $file_name)) {
              $save['img2'] =  'uploads/images/' . $file_name;
            }
          } else {
            throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
            exit;
          }
        }
       
        if ($id) {

          $result =  $this->AdminModel->updateData('infrastructure_heading', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_infrastructure_heading/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_infrastructure_heading/' . $id);
          }
        } else {


          $result =  $this->AdminModel->insertData('infrastructure_heading', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/infrastructure_heading');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_infrastructure_heading');
          }
        }
      }
    }
    echo view('admin/cms/add_infrastructure_heading', $data);
  }

//home end here
public function home_heading()
{
  $data['page_title']     = 'Home Heading';
  $data['detail']         = $this->AdminModel->all_fetch("home_heading", null);
  echo view('admin/cms/home_heading', $data);
}

public function add_home_heading($id = false)
{

  if (@$id) {

    $data['page_title'] = ' Edit Heading';
    $data['form_action'] = 'admin/add_home_heading/' . $id;
    $row = $this->AdminModel->fs('home_heading', array('id' => $id));
    $data['heading1'] = $row->heading1;
    $data['description1'] = $row->description1;
    $data['img1'] = $row->img1;
    $data['btn1'] = $row->btn1;
    $data['btn_link1'] = $row->btn_link1;
    $data['title1'] = $row->title1;
  
    $data['heading2'] = $row->heading2;
    $data['description2'] = $row->description2;
    $data['heading2'] = $row->heading2;
    $data['description2'] = $row->description2;
    $data['heading3'] = $row->heading3;
    $data['description3'] = $row->description3;
    $data['heading4'] = $row->heading4;
    $data['description4'] = $row->description4;
    $data['heading5'] = $row->heading5;
    $data['description5'] = $row->description5;
    $data['short_description5'] = $row->short_description5;
   
    $data['status'] = $row->status;
  } else {

    $data['page_title'] = ' Add Heading';
    $data['form_action'] = 'admin/add_home_heading';
    $data['heading1'] = '';
    $data['description1'] = '';
    $data['img1'] = '';
    $data['btn1'] = '';
    $data['btn_link1'] = '';
    $data['title1'] = '';
   
    $data['heading2'] = '';
    $data['description2'] = '';
    $data['heading2'] = '';
    $data['description2'] = '';
    $data['heading3'] = '';
    $data['description3'] = '';
    $data['heading4'] = '';
    $data['description4'] = '';
    
    $data['heading5'] = '';
    $data['description5'] = '';
    $data['short_description5'] = '';
   
    $data['status'] = '';
  }


  if ($this->request->getMethod() == 'post') {

    $rules = [
     'heading1'      =>  'required|trim',
    ];

    if ($this->validate($rules) == false) {
      $data['validation'] = $this->validator;
    } else {

      $save = array();
      $save['heading1'] = $this->request->getVar('heading1');
      $save['description1'] = $this->request->getVar('description1');
      $save['btn1']         = $this->request->getVar('btn1');
      $save['btn_link1']    = $this->request->getVar('btn_link1');
      $save['title1']    = $this->request->getVar('title1');
     
      $save['heading2'] = $this->request->getVar('heading2');
      $save['description2'] = $this->request->getVar('description2');
      $save['heading3'] = $this->request->getVar('heading3');
      $save['description3'] = $this->request->getVar('description3');
      $save['heading4'] = $this->request->getVar('heading4');
      $save['description4'] = $this->request->getVar('description4');

      $save['heading5'] = $this->request->getVar('heading5');
      $save['description5'] = $this->request->getVar('description5');
      $save['short_description5'] = $this->request->getVar('short_description5');
     
      $save['status']   = $this->request->getVar('status');

      if (!empty($_FILES['img1']['name'])) {
        $file = $this->request->getFile('img1');
        if ($file->isValid() && !$file->hasMoved()) {
          $file_name = $file->getRandomName();
          if ($file->move('uploads/images/', $file_name)) {
            $save['img1'] =  'uploads/images/' . $file_name;
          }
        } else {
          throw new \RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
          exit;
        }
      }



      if ($id) {

        $result =  $this->AdminModel->updateData('home_heading', $save, array('id' => $id));
        if ($result) {
          $this->session->setFlashdata('success', 'Record Update successfully');
          return redirect()->to('admin/add_home_heading/' . $id);
        } else {
          $this->session->setFlashdata('error', 'Record not update');
          return redirect()->to('admin/add_home_heading/' . $id);
        }
      } else {


        $result =  $this->AdminModel->insertData('home_heading', $save);
        if ($result) {

          $this->session->setFlashdata('success', 'Record insert successfully');
          return redirect()->to('admin/home_heading');
        } else {
          $this->session->setFlashdata('error', 'Record not insert');
          return redirect()->to('admin/add_home_heading');
        }
      }
    }
  }
  echo view('admin/cms/add_home_heading', $data);
}


public function testimonial_heading()
  {
    $data['page_title']     = 'Testimonial Heading';
    $data['detail']         = $this->AdminModel->all_fetch("testimonial_heading", null);
    echo view('admin/cms/testimonial_heading', $data);
  }

  public function add_testimonial_heading($id = false)
  {

    if (@$id) {

      $data['page_title'] = ' Edit Heading';
      $data['form_action'] = 'admin/add_testimonial_heading/' . $id;
      $row = $this->AdminModel->fs('testimonial_heading', array('id' => $id));
      $data['heading1'] = $row->heading1;
      $data['heading2'] = $row->heading2;
      $data['status'] = $row->status;
    } else {

      $data['page_title'] = ' Add Heading';
      $data['form_action'] = 'admin/add_testimonial_heading';
      $data['heading1'] = '';
      $data['heading2'] = '';
      $data['status'] = '';

    }


    if ($this->request->getMethod() == 'post') {

      $rules = [
        'heading1'      =>  'required|trim',
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['heading1'] = $this->request->getVar('heading1');
        $save['heading2'] = $this->request->getVar('heading2');
        $save['status']   = $this->request->getVar('status');

        if ($id) {

          $result =  $this->AdminModel->updateData('testimonial_heading', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_testimonial_heading/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_testimonial_heading/' . $id);
          }
        } else {


          $result =  $this->AdminModel->insertData('testimonial_heading', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/testimonial_heading');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_testimonial_heading');
          }
        }
      }
    }
    echo view('admin/cms/add_testimonial_heading', $data);
  }

  



public function continent()
  {

    $data['page_title'] = 'All Continent';
    $data['details'] = $this->AdminModel->all_fetch('continent', null);
    $data['config_logo'] = $this->config_logo;
    return view('admin/cms/continent', $data);
  }



  public function add_continent($id = false)
  {


    if (!empty($id)) {
      $data['page_title'] = 'Edit Continent';
      $data['form_action'] = 'admin/add_continent/' . $id;
      $row = $this->AdminModel->fs('continent', array('id' => $id));

      $data['name'] = $row->name;
      $data['sort_order'] = @$row->sort_order;
      $data['status'] = $row->status;
    
    } else {

      $data['page_title'] = 'Add Continent';
      $data['form_action'] = 'admin/add_continent';
      $data['name'] = '';
      $data['status'] = '';
     
      $data['sort_order'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => ['label' => 'Name', 'rules' => 'required|trim'],
        
        'sort_order' => ['label' => 'Sort Order', 'rules' => 'required|trim'],
        'status' => ['label' => 'Status', 'rules' => 'required|trim'],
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
          $result = $this->AdminModel->updateData('continent', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_continent/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_continent/' . $id);
          }
        } else {

          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result = $this->AdminModel->insertData('continent', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/continent');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/continent');
          }
        }
      }
    }
    return view('admin/cms/add_continent', $data);
  }

public function country()
  {

    $data['page_title'] = 'All country';
    $data['details'] = $this->AdminModel->all_fetch('country', null);
    $data['config_logo'] = $this->config_logo;
    return view('admin/cms/country', $data);
  }



  public function add_country($id = false)
  {

    $data['all_continent'] = $this->AdminModel->all_fetch('continent', null);

    if (!empty($id)) {
      $data['page_title'] = 'Edit country';
      $data['form_action'] = 'admin/add_country/' . $id;
      $row = $this->AdminModel->fs('country', array('id' => $id));

      $data['name'] = $row->name;
      $data['sort_order'] = @$row->sort_order;
      $data['status'] = $row->status;
      $data['continent'] = $row->continent;
    
    } else {

      $data['page_title'] = 'Add country';
      $data['form_action'] = 'admin/add_country';
      $data['name'] = '';
      $data['status'] = '';
     $data['continent'] =
      $data['sort_order'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => ['label' => 'Name', 'rules' => 'required|trim'],
        'continent' => ['label' => 'continent', 'rules' => 'required|trim'],
        
        'sort_order' => ['label' => 'Sort Order', 'rules' => 'required|trim'],
        'status' => ['label' => 'Status', 'rules' => 'required|trim'],
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['sort_order'] = $this->request->getVar('sort_order');
        $save['status'] = $this->request->getVar('status');
        $save['continent'] = $this->request->getVar('continent');
        $save['name'] = $this->request->getVar('name');
       

        if ($id) {
          $save['id'] = $id;
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result = $this->AdminModel->updateData('country', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_country/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_country/' . $id);
          }
        } else {

          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result = $this->AdminModel->insertData('country', $save);
          if ($result) {

            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/country');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/country');
          }
        }
      }
    }
    return view('admin/cms/add_country', $data);
  }

function research_drug_discovery()
  {


    $permission = $this->AdminModel->permission($this->uri->getSegment(2));
    if (empty($permission)) {
      return redirect()->to('admin/permission-denied');
    }

    $data['page_title'] = 'All Discovery & development';

    $data['detail'] = $this->AdminModel->all_fetch('research_drug_discovery', null);

    $data['config_logo'] = $this->config_logo;
    echo view('admin/cms/research_drug_discovery', $data);
  }


  function add_research_drug_discovery($id = false)
  {



    if (!empty($id)) {
      $data['page_title'] = ' Edit Discovery & development';
      $data['form_action'] = 'admin/add_research_drug_discovery/' . $id;
      $row = $this->AdminModel->fs('research_drug_discovery', array('id' => $id));
      $data['name'] = $row->name;
      $data['description'] = $row->description;
      $data['sort_order'] = $row->sort_order;
      $data['status'] = $row->status;
      $data['short_description'] = $row->short_description;
      $data['slug'] = $row->slug;
      $data['alt_tag'] = $row->alt_tag;
      $data['image'] = $row->image;
    } else {
      $data['page_title'] = ' Add Discovery & development';
      $data['form_action'] = 'admin/add_research_drug_discovery';
      $data['name'] = '';
      $data['sort_order'] = '';
      $data['status'] = '';
      $data['short_description'] = '';
      $data['description'] = '';
      $data['slug'] = '';
      $data['alt_tag'] = '';
      $data['image'] = '';
    }

    if ($this->request->getMethod() == 'post') {

      $rules = [
        'name' => 'required|trim',
        'alt_tag' => 'required|trim',
        'short_description' => 'required|trim',
        'status' => 'required|trim'
      ];

      if ($this->validate($rules) == false) {
        $data['validation'] = $this->validator;
      } else {

        $save = array();
        $save['name'] = $this->request->getVar('name');
        $save['sort_order'] = $this->request->getVar('sort_order');
        $save['short_description'] = $this->request->getVar('short_description');
        $save['status'] = $this->request->getVar('status');
        $save['description'] = $this->request->getVar('description');
        $save['slug'] = sfu($this->request->getVar('name'));
        $save['alt_tag'] = $this->request->getVar('alt_tag');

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

        if ($id) {
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->updateData('research_drug_discovery', $save, array('id' => $id));
          if ($result) {
            $this->session->setFlashdata('success', 'Record Update successfully');
            return redirect()->to('admin/add_research_drug_discovery/' . $id);
          } else {
            $this->session->setFlashdata('error', 'Record not update');
            return redirect()->to('admin/add_research_drug_discovery/' . $id);
          }
        } else {
          $save['create_date'] = date('Y-m-d H:i:s');
          $save['modify_date'] = date('Y-m-d H:i:s');
          $result =  $this->AdminModel->insertData('research_drug_discovery', $save);
          if ($result) {
            $this->session->setFlashdata('success', 'Record insert successfully');
            return redirect()->to('admin/add_research_drug_discovery');
          } else {
            $this->session->setFlashdata('error', 'Record not insert');
            return redirect()->to('admin/add_research_drug_discovery');
          }
        }
      }
    }
    return view('admin/cms/add_research_drug_discovery', $data);
  }

  function delete_research_drug_discovery()
  {

    if ($this->request->getVar()) {
      $id = $this->request->getVar('selected');
      if ($id) {
        foreach ($id as $value) {
          $this->AdminModel->deleteData('research_drug_discovery', array('id' => $value));
        }
        $this->session->setFlashdata('success', 'Record Delete successfully');
      } else {
        $this->session->setFlashdata('error', '');
      }
    }
    return redirect()->to('admin/research_drug_discovery');
  }

  // end here
}
