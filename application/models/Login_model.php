<?php 
 class Login_model extends CI_Model{
   public function login($uid){

      $this->db->where('vendor_id',$uid);
      // $this->db->where('v_status','1');
      $q = $this->db->get('vendors');
      if($q->num_rows()==1){
         return $q->row();

      }
      else{
         return false; 
      }
  }
 }


