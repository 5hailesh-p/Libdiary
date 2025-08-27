<?php

class MDesk_model extends CI_Model
{
    public function all_desk($table, $status)
    {
        $this->db->select(' s_shift,s_desk');
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where('s_desk !=', '0');
        $this->db->where($status);
        $this->db->order_by('s_desk', 'ASC');
        $data = $this->db->get($table);
        return $data->result();
    }

    public function check_desk($table, $desk_no, $status)
    {
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where($status);
        $this->db->where('desk', $desk_no);
        $query = $this->db->get($table);
        if ($query->num_rows() > 0) {
            return true;  // Value exists in the desk column
        } else {
            return false; // Value does not exist
        }
    }
}
