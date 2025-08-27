<?php

class ManageStudent_model extends CI_Model
{
    public function ins_new($table, $data)
    {
        $result['status'] = $this->db->insert($table, $data);
        $result['lastid'] = $this->db->insert_id();
        return $result;
    }
    public function ins($table, $data)
    {
        $result = $this->db->insert($table, $data);
        return $result;
    }
    // Get gender counts
    public function get_gender_counts($table,$status)
    {
        $this->db->select('s_gender, COUNT(*) as count');
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where($status);
        $this->db->where_in('s_gender', ['male', 'female']);
        $this->db->group_by('s_gender');
        $query = $this->db->get($table);
        return $query->result_array();
    }

    public function get_new_students_last_week($table,$status) {
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where($status);
        $this->db->where('s_joindate >=', date('Y-m-d', strtotime('-1 week')));
        $query = $this->db->get($table);
        return $query->result();
    }
    public function fetch($table, $status)
    {
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where($status);
        $data = $this->db->get($table);
        return $data->result();
    }
    public function fetch_st($table1, $table2, $status)
    {
        // $this->db->select('$table1.*, $table2.*');
        $this->db->select($table1 . '.*, ' . $table2 . '.*');
        $this->db->from($table1);
        $this->db->join($table2, $table2 . '.s_id  = ' . $table1 . '.s_id ');
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where($status);

        $data = $this->db->get();
        return $data->result();

    }
    public function del($table, $data, $status)
    {
        // $this->db->set('s_status', 0);
        // $this->db->set($status);
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where('s_id', $data['ds_id']);

        $updated = $this->db->update($table, $status);
        if ($updated) {
            return true;  
        } else {
            return false;  
        }


        // if ($this->db->affected_rows() > 0) {
        //     echo "Update successful!";
        // } else {
        //     echo "Update failed!";
        // }
    }
    public function upStudent($table, $status, $data)
    {
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where('s_id', $data['s_id']);
        $this->db->where($status);
        $resp = $this->db->update($table, $data);
      
        if ($resp) {
            return true;  
        } else {
            return false;  
        }
    }
    public function asigndesk($table, $status, $data)
    {
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $this->db->where('s_id', $data['s_id']);
        $this->db->where($status);
        $resp = $this->db->update($table, $data);
        if ($resp) {
            return true; 
        } else {
            return false; 
        }
        // return $data->result();
    }
    // public function del($table, $data)
    // {
    //     $this->db->where('vendor_id', $this->session->userdata('id'));
    //     $this->db->where('s_id', $data['ds_id']);
    //     $this->db->delete($table);
    //     if ($this->db->affected_rows() > 0) {
    //         return true; // User deleted successfully
    //     } else {
    //         return false; // User not found or deletion failed
    //     }
    // }
}


;
