<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Geo_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function getStates($id = null) {
        if($id != null){
            $this->db->where('states.id', $id);
        }
        $this->db->select('states.*');
        $this->db->from('states');
        $this->db->where('states.is_active', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getCity($id = null) {
        if($id != null){
            $this->db->where('city.id', $id);
        }
        $this->db->select('c.*, s.state_name');
        $this->db->from('cities c');
        $this->db->join('states s', 's.id = c.state_id', 'left');
        $this->db->where('c.is_active', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getCityByState($stateId = null) {
        $this->db->select('c.*, s.state_name');
        $this->db->from('cities c');
        $this->db->join('states s', 's.id = c.state_id', 'left');
        $this->db->where('c.state_id', $stateId);
        $this->db->where('c.is_active', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getWard($id = null){
        if($id != null){
            $this->db->where('w.id', $id);
        }
        $this->db->select('w.*, c.city_name');
        $this->db->from('wards w');
        $this->db->join('cities c', 'c.id = w.city_id', 'left');
        $this->db->where('w.is_active', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getWardsByCity($cityId){
        $this->db->select('w.*, c.city_name');
        $this->db->from('wards w');
        $this->db->join('cities c', 'c.id = w.city_id', 'left');
        $this->db->where('w.city_id', $cityId);
        $query = $this->db->get();
        return $query->result_array();
    }


}