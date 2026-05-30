<?php

namespace App\Models\product;

use CodeIgniter\Model;

class ProductModel extends Model
{
  protected $DBGroup          = 'default';
  protected $table            = 'product';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $insertID         = 0;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields    = ['id','continent','country','target_species','catalog_description','catalog_heading','availabe', 'feature_fitting', 'video_image', 'temp_range', 'material', 'hardware', 'design', 'category_id', 'price', 'size', 'tab_sub_id', 'tab_id', 'cut_size', 'feature', 'sub_category_id', 'name', 'slug', 'short_description', 'description', 'thumbnail', 'image', 'catalogue', 'video', 'status', 'sort_order', 'meta_title', 'meta_keyword', 'meta_description', 'created_at', 'updated_at', 'deleted_at'];

  // Dates
  protected $useTimestamps = true;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $deletedField  = 'deleted_at';

  // Validation
  protected $validationRules      = [];
  protected $validationMessages   = [];
  protected $skipValidation       = false;
  protected $cleanValidationRules = true;

  // Callbacks
  protected $allowCallbacks = true;
  protected $beforeInsert   = [];
  protected $afterInsert    = [];
  protected $beforeUpdate   = [];
  protected $afterUpdate    = [];
  protected $beforeFind     = [];
  protected $afterFind      = [];
  protected $beforeDelete   = [];
  protected $afterDelete    = [];





  function getCoverPlatesData($data)
  {
    $query = $this->db->table("product as p");
    $query->select('p.name,p.catalogue,p.short_description,p.image,p.thumbnail,coverplate.*');
    $query->join('product_category_tab_coverplate as coverplate', 'p.id  = coverplate.product_id', 'left');
    // $query->join('product_category_tab_coverplate_images as coverplate_images', 'coverplate.id  = coverplate_images.cover_id', 'left');
    if ($data) {
      $query->like('p.category_id', $data->category, 'both');
      $query->like('p.sub_category_id', $data->id, 'both');
    }
    $query->orderBy('p.sort_order', 'asc');

    return $query->get()->getResultObject();
    //  echo $this->db->getLastQuery();

  }

  function getSwtichAccesoriesData($data)
  {
    $query = $this->db->table("product as p");
    $query->select('p.name,p.catalogue,p.short_description,p.image,p.thumbnail,switches.*');
    $query->join('product_category_tab_switches as switches', 'p.id  = switches.product_id', 'left');
    if ($data) {
      $query->like('p.category_id', $data->category, 'both');
      $query->like('p.sub_category_id', $data->id, 'both');
    }
    $query->orderBy('p.sort_order', 'asc');

    return $query->get()->getResultObject();
    //  echo $this->db->getLastQuery();

  }



  function save_project($data = array())
  {

    if (!empty($data)) {
      $query = $this->db->table('product');
      if (@$data['id']) {
        $query->where('id', $data['id'])->update($data['product_info']);
        $product_id = $data['id'];
      } else {
        $query->insert($data['product_info']);
        $product_id = $this->db->insertID();
      }
      $this->save_car_images($product_id, $data);
      $this->save_colors($product_id, $data);
      $this->save_car_technical_specification($product_id, $data);
      return $product_id;
    }
  }

  function save_car_images($product_id, $data = array())
  {
    // $array = array();
    // $query = $this->db->table('product_feature_image');
    // $query->where('product_id', $product_id)->delete();

    // if (!empty($data['image_sort_order'])) {
    //   $num = count($data['image_sort_order']);
    //   for ($i = 0; $i < $num; $i++) {
    //     $array['product_id'] = $product_id;
    //     if (!empty($data['product_image'][$i])) {
    //       $array['image'] = $data['product_image'][$i];
    //     } else {
    //       $array['image'] = @$data['old_product_image'][$i];
    //     }
    //     $array['sort_order'] = $data['image_sort_order'][$i];
    //     $array['status'] = $data['image_status'][$i];

    //     $query->insert($array);
    //   }
    // }
  }

  //color

  function save_colors($product_id, $data = array())
  {
    // $array = array();
    // $query = $this->db->table('product_color_image');
    // $query->where('product_id', $product_id)->delete();

    // if (!empty($data['color_sort_order'])) {
    //   $num = count($data['color_sort_order']);
    //   for ($i = 0; $i < $num; $i++) {
    //     $array['product_id'] = $product_id;
    //     if (!empty($data['color_image'][$i])) {
    //       $array['image'] = $data['color_image'][$i];
    //     } else {
    //       $array['image'] = @$data['old_color_image'][$i];
    //     }
    //     $array['sort_order'] = $data['color_sort_order'][$i];
    //     $array['status'] = $data['color_status'][$i];
    //     $array['name'] = $data['color_name'][$i];
    //     $array['color_code'] = $data['color_code'][$i];
    //     $array['price'] = $data['color_price'][$i];
    //     $array['size'] = $data['color_size'][$i];
    //     $array['cut_size'] = $data['color_cut_size'][$i];
    //     $array['product_code'] = $data['color_product_code'][$i];
    //     $array['option_id'] = $data['color_option'][$i];
    //     // $array['option_value'] = $data['color_option_value'][$i];
    //     $array['option_sub_id'] = $data['color_option_sub'][$i];
    //     $array['size_heading'] = $data['color_size_heading'][$i];
    //     $array['cut_size_heading'] = $data['color_cut_size_heading'][$i];

    //     $query->insert($array);
    //   }
    // }
  }

  function save_car_technical_specification($product_id, $data = array())
  {
//     $array = array();
//     $query = $this->db->table('product_technical_specification');
//     $query->where('product_id', $product_id)->delete();

//     if (!empty($data['technical_sort_order'])) {
//       @$num = count($data['technical_sort_order']);
//       for ($i = 0; $i < $num; $i++) {
//         $array['product_id'] = $product_id;
//         $array['status'] = $data['technical_status'][$i];
//         $array['name'] = $data['technical_name'][$i];
//         $array['description'] = $data['technical_description'][$i];
//         $array['width'] = $data['technical_width'][$i];
//         $array['sort_order'] = $data['technical_sort_order'][$i];
//         $query->insert($array);
//       }
//     }
   }
}
