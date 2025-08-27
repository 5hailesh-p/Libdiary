<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->has_userdata('auth')) {
            redirect(base_url('dashboard'), 'refresh');
        }
    }
    public function index()
    {
        $this->Profile();
    }
    public function Profile()
    {
        $this->load->model('Crud_model');
        $status = array(
            'v_status' => 1,
        );
        $v_id = array(
            'vendor_id' => $this->session->userdata('id'),
        );
        $data['user'] = $this->Crud_model->fetch_ven('vendors',$v_id, $status);
        // print_r($data);
        $this->load->view('members/Profile',$data);
    }
}
