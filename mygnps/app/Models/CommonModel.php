<?php

namespace App\Models;

use CodeIgniter\Model;

class CommonModel extends Model
{

	public function insertData($table,$data=array())
	{
      $query = $this->db->table($table);
	  $query->insert($data);
	  return $this->db->insertID();
	}
	
		public function batchInsertData($table,$datas=array())
	{
	     $query = $this->db->table($table);
            $query->insertBatch($datas);
             return $this->db->insertID();

	}
	
			public function batchUpdateData($table,$datas=array())
	{
	     $query = $this->db->table($table);
          return  $query->updateBatch($datas,'part_no');
             

	}

	public function updateData($table,$data =array(),$condition= array())
	{
			$query = $this->db->table($table);
			return  $query->update($data, $condition);
		 
	}

	public function deleteData($table,$condition =array())
	{
			$query= $this->db->table($table);
			return  $query->delete($condition);  
	}
	
	// fetch single record
	public function fs($table,$condition= array())
	{
		$query= $this->db->table($table);
		return $query->getWhere($condition)->getrow();
	}


	public function all_fetch($table,$condition= array(),$column = 'id',$sort_order = 'asc',$limit = NULL,$offset = NULL)
	{		
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition,$limit,$offset)->getResult();
		
	}

	public function allCount($table,$condition= array())
	{
		$query= $this->db->table($table);
		return $query->where($condition)->countAllResults();
		
	}


	function hasPermission($menu_id){
		$user = $this->fs('admin',array('id'=>session()->get('adminID')));
		$ug = $this->fs('admin_group',array('id'=>$user->user_group_id));
		$permission = json_decode($ug->permission);
		$result = in_array($menu_id,$permission);
		   if($result){
			   return true;
		   }else{
			   return false;
		   }
	   }
	   
	   
	   function permission($url){
	   $link = 'admin/'.$url;
	   $row = $this->fs('menu',array('link'=>$link));    
	   $result = $this->hasPermission($row->id);
		   if($result){
			   return true;
		   }else{
			   return false;
		   }
	   }


	   function getSubCategory($category_id)
	   {
		 $query = $this->db->table("cyb_product_subcategory as psc");
		 $query->select('psc.id,psc.name,psc.slug,COUNT(p.id) AS countData');
		 $query->join('cyb_product as p', 'psc.id  = p.sub_category_id', 'left');
		 if($category_id){
		 $query->where('psc.category',$category_id);
		 }
		 $query->where('psc.status',1);
		 $query->orderBy('psc.name', 'asc');
		 $query->groupBy('psc.id');
		 return $query->get()->getResultObject();
		    //  echo $this->db->getLastQuery();
	 
	   }

	   function getOptionName($product_id)
	   {
		 $query = $this->db->table("cyb_product_color_image as psc");
		 $query->select('psc.option_id,p_o.name');
		 $query->join('cyb_product_option as p_o', 'psc.option_id  = p_o.id', 'left');
		 if($product_id){
		 $query->where('psc.product_id',$product_id);
		 }
		 $query->where('psc.status',1);
		 $query->groupBy('psc.option_id');
		 return $query->get()->getResultObject();
		    //  echo $this->db->getLastQuery();
	 
	   }
	   function getOptionSubCategory($product_id)
	   {
		 $query = $this->db->table("cyb_product_color_image as psc");
		 $query->select('p_o.id,p_o.name');
		 $query->join('product_option_sub_category as p_o', 'psc.option_sub_id  = p_o.id', 'left');
		 if($product_id){
		 $query->where('psc.product_id',$product_id);
		 }
		 $query->where('psc.status',1);
		 $query->groupBy('psc.option_sub_id');
		 return $query->get()->getResultObject();
		//   echo $this->db->getLastQuery();
	 
	   }
	   function getVariation($variation_id = array())
	   {
			$array = array(12,13,14);
			$query = $this->db->table("product_option_sub_category");
			$query->whereIn('id',$array);
			$result = $query->get()->getResultObject();
			  return $this->getVariationDetails($result);
			// echo $this->db->getLastQuery();
	 
	   }

	   function getVariationDetails($data)
	   {
		if(!empty($data)){
			$query = $this->db->table("product_option");
			$query->whereIn('id',$data);
			return $result = $query->get()->getResultObject();
		}
	   }
}
