<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mdesk extends CI_Controller
{

	function __construct()
	{
		parent::__construct();

		if (!$this->session->has_userdata('auth')) {
			redirect(base_url('dashboard'), 'refresh');

		}
		// $this->load->model('members/ManageStudent_model');
	}
	public function index()
	{
		$this->dlist();
	}
	public function dlist()
	{
		$status = array(
			's_status' => 1,
            's_desk_allot' => 0,
		);
		$this->load->model('members/ManageStudent_model');
		// $data['allData'] = $this->ManageStudent_model->fetch_st('vendor_students','students_desk',$status);
		$data['allData'] = $this->ManageStudent_model->fetch('vendor_students',$status);
        
		$this->load->view('members/studentDesk', $data);
	}
	public function asign()
	{
		if (isset($_POST['assign'])) {
			$sid = $this->input->post('s_id');
			// $phone = $this->input->post('s_phone');
			// $email = $this->input->post('s_email');
			// $pass = $this->input->post('s_pass');
			$shift = $this->input->post('s_shift');
			$desk = $this->input->post('s_desk');

			$data['s_id'] = $sid;
			$data['vendor_id'] = $this->session->userdata('id');
			// $data['s_phone'] = $phone;
			// $data['s_email'] = $email;
			// $data['s_pass'] = $pass;
			$data['s_shift'] = $shift;
			$data['s_desk_allot'] = 1;
			$data['s_desk'] = $desk;

			$status = array(
				's_status' => 1,
				's_desk_allot' => 0,
			);
			$this->load->model('members/ManageStudent_model');
			// $data['allData'] = $this->ManageStudent_model->fetch_st('vendor_students','students_desk',$status);
			$res = $this->ManageStudent_model->asigndesk('vendor_students',$status,$data);
			if($res){
				$this->session->set_flashdata('success', 'Seat Alloted Successfully');
				redirect('studentDesk'); 
			}else{
				$this->session->set_flashdata('error', 'Something Wrong Try Again!');
				redirect('studentDesk'); 
			}
		}
        
		$this->dlist();
		// $this->load->view('members/studentDesk', $data);
		
	}
	public function addStudent1()
	{
		// if ($this->session->has_userdata('auth')) {
		// 	redirect(base_url('dashboard'), 'refresh');

		// } else {
		if (isset($_POST['submit'])) {
			$name = $this->input->post('s_name');
			$phone = $this->input->post('s_phone');
			$email = $this->input->post('s_email');
			$pass = $this->input->post('s_pass');
			$shift = $this->input->post('s_shift');
			$desk = $this->input->post('s_desk');

			// echo $name;
			// echo $email;
			// echo $pass;
			$this->load->model('Crud_model');
			$this->load->model('members/ManageStudent_model');
			// $data['s_id'] = 'sh04';
			$data['s_name'] = $name;
			$data['vendor_id'] = $this->session->userdata('id');
			$data['s_phone'] = $phone;
			// $data['s_email'] = $email;
			$data['s_pass'] = $pass;
			$data['s_shift'] = $shift;
			$data['s_desk_allot'] = $desk;
			$data['s_status'] = 1;
			// $data2[''] =

			$res2 = $this->ManageStudent_model->ins('vendor_students', $data);
			// $res = $this->ManageStudent_model->ins('desk', $data);
			// $res ? print ("success") : print ("failed");

		}
		$this->dlist();
		// $this->load->view('members/manageStudents');
		// }

	}
	public function avail_desk()   {
		$this->load->model('members/MDesk_model');
		$data['s_status'] = 1;
		$data_desk['a_desk'] = $this->MDesk_model->all_desk('vendor_students',$data);
		// print_r($data);
		
		$this->load->view('members/desk',$data_desk);
	}

}