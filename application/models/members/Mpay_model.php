<?php

class Mpay_model extends CI_Model
{
    public function dis_pay($table1, $table2, $month, $status)
    {
        $this->db->select($table1.'.*, '. $table2 .'.s_name,'. $table2 .'.s_status,');
        $this->db->from($table1);
        $this->db->where($table1.'.v_id', $this->session->userdata('id'));
        $this->db->where($table1.'.p_month', $month);
        $this->db->where($table2.'.s_status', $status);
        $this->db->join($table2,$table1.'.s_id = '. $table2 .'.s_id','right');

        $data = $this->db->get();
        return $data->result();
    }
    
    public function paid($table1, $table2, $month, $status)
    {
        $this->db->select($table1.'.*, '. $table2 .'.s_name,'. $table2 .'.s_status,');
        $this->db->from($table1);
        $this->db->where($table1.'.v_id', $this->session->userdata('id'));
        $this->db->where($table1.'.p_month', $month);
        $this->db->where($table2.'.s_status', $status);
        $this->db->join($table2,$table1.'.s_id = '. $table2 .'.s_id','left');

        $data = $this->db->get();
        return $data->result();
    }

    public function pay_his($table1, $table2, $status)
    {
        $this->db->select($table1.'.*, '. $table2 .'.s_name,'. $table2 .'.s_status,');
        $this->db->from($table1);
        $this->db->where($table1.'.v_id', $this->session->userdata('id'));
        $this->db->where($table2.'.s_status', $status);
        $this->db->join($table2,$table1.'.s_id = '. $table2 .'.s_id','left');

        $data = $this->db->get();
        return $data->result();
    }
}
