<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mpay extends CI_Controller
{

    function __construct()
    {
        parent::__construct();

        if (!$this->session->has_userdata('auth')) {
            redirect(base_url('dashboard'), 'refresh');
        }
        // $this->load->model('members/ManageStudent_model');
    }
    function index() {

        $this->load->model('members/Mpay_model');

        $month = date('m')/1;

        $data['pay_data'] = $this->Mpay_model->dis_pay('studens_fee','vendor_students', $month, 1);
        $this->load->view('members/studentPayment',$data);
    }

    function paid() {

        $this->load->model('members/Mpay_model');

        $month = date('m')/1;

        $data['pay_data'] = $this->Mpay_model->paid('students_payments','vendor_students', $month, 1);
        $this->load->view('members/studentPayment',$data);
    }
    function pay_history() {

        $this->load->model('members/Mpay_model');

        $data['pay_his'] = $this->Mpay_model->pay_his('students_payments','vendor_students',1);
        $this->load->view('members/studentPayHis',$data);
    }
}
