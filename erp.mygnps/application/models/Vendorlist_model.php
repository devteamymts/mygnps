<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Vendorlist_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get($id = null) {
        $this->db->select()->from('vendor_list');
        $this->db->order_by('id');
        $query = $this->db->get();
        return $query->result();
    }


    public function delete_vendor($id) {
        $this->db->where('id', $id);
        return $this->db->delete('vendor_list');
    }

}