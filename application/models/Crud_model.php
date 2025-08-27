<?php

class Crud_model extends CI_Model
{
    public function ins($table, $data)
    {
        $result = $this->db->insert($table, $data);
        return $result;
    }

    public function fetch($table){
        $data = $this->db->get($table);
        return $data->result();
    }
    public function fetch_ven($table,$id,$status){
        $this->db->where($id);
        $this->db->where($status);
        $data = $this->db->get($table);
        if($data->num_rows()==1){
            return $data->row();
            // return $data->result_array();
         }
         else{
            return false;
         }
    }
}
;
