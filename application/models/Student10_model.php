<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student10_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Function to fetch student data with pagination
    public function get_students($limit, $offset)
    {
        $this->db->limit($limit, $offset);
        $this->db->where('s_status',1);
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $query = $this->db->get('vendor_students'); // Assume 'students' is your table name
        return $query->result();
    }

    // Function to get the total number of students (for pagination)
    public function get_total_students()
    {
        $this->db->where('s_status',1);
        $this->db->where('vendor_id', $this->session->userdata('id'));
        $query = $this->db->get('vendor_students');
        return $query->num_rows();
    }
}
