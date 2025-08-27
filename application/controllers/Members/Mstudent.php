<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mstudent extends CI_Controller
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

		$this->slist();
	}
	public function slist($stat="0")
	{
		$status = array(
			's_status' => 1,
		);
		$data['stat'] = $stat;
		$this->load->model('members/ManageStudent_model');
		$data['allData'] = $this->ManageStudent_model->fetch('vendor_students', $status);
		if($stat == 1){
			redirect(base_url('Mstudent'), 'refresh');
		}
		$this->load->view('members/manageStudents', $data);
	}
	public function addStudent()
	{
		// if ($this->session->has_userdata('auth')) {
		// 	redirect(base_url('dashboard'), 'refresh');

		// } else {
		if (isset($_POST['submit'])) {
			$this->load->library('form_validation');

			// Set validation rules
			$this->form_validation->set_rules('s_name', 'Name', 'required');
			$this->form_validation->set_rules('s_phone', 'Phone', 'required|regex_match[/^[0-9]{10}$/]');
			$this->form_validation->set_rules('s_email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('s_gender', 'Gender', 'required');
			$this->form_validation->set_rules('s_shift', 'Shift', 'required');
			$this->form_validation->set_rules('s_desk', 'Desk', 'numeric');
			$this->form_validation->set_rules('s_fees', 'Fees', 'required|numeric');
			// $this->form_validation->set_rules('s_pass', 'Password', 'required|min_length[8]|max_length[20]');

			// Run the validation
			if ($this->form_validation->run() == FALSE) {
				// Validation failed
				$this->slist(1);
			} else {

				$name = $this->input->post('s_name');
				$phone = $this->input->post('s_phone');
				$email = $this->input->post('s_email');
				$gender = $this->input->post('s_gender');
				// $pass = $this->input->post('s_pass');
				$shift = $this->input->post('s_shift');
				$desk =  $this->input->post('s_desk') ;
				$desk = !empty($desk) ? $desk : 0;
				$fees = $this->input->post('s_fees');

				$this->load->helper('date');
				$this->load->model('Crud_model');
				$this->load->model('members/ManageStudent_model');
				$data['s_name'] = $name;
				$data['vendor_id'] = $this->session->userdata('id');
				$data['s_phone'] = $phone;
				$data['s_email'] = $email;
				$data['s_gender'] = $gender;
				// $data['s_pass'] = $pass;
				$data['s_shift'] = $shift;
				$data['s_desk'] = $desk;
				$data['s_fees'] = $fees;
				$data['s_joindate'] = date('Y-m-d');
				$data['s_desk_allot'] = !empty($desk) ? 1 : 0;
				$data['s_status'] = 1;
				// $data2[''] =

				$res2 = $this->ManageStudent_model->ins_new('vendor_students', $data);
				if($res2){
					$this->gen_pay_row( $this->db->insert_id());
					$this->session->set_flashdata('success', 'Added Successfully');
					redirect('manageStudents'); 
				}else{
					$this->session->set_flashdata('error', 'Something Wrong Try Again!');
					redirect('manageStudents'); 
				}
			}

			// $res = $this->ManageStudent_model->ins('desk', $data);
			// $res2 ? print ("success") : print ("failed");

		}
		$this->slist();

	}
	public function delStudent()
	{
		// if ($this->session->has_userdata('auth')) {
		// 	redirect(base_url('dashboard'), 'refresh');

		// } else {
		if (isset($_POST['delete'])) {

			$this->load->model('Crud_model');
			$this->load->model('members/ManageStudent_model');
			$status = array(
				's_status' => 0,
			);
			$data['ds_id'] = $this->input->post('dsid');
			$res = $this->ManageStudent_model->del('vendor_students', $data, $status);
			if($res){
				$this->session->set_flashdata('success', 'Deleted Successfully');
				redirect('manageStudents'); 
			}else{
				$this->session->set_flashdata('error', 'Something Wrong Try Again!');
				redirect('manageStudents'); 
			}

		}
		$this->slist();
		// $this->load->view('members/manageStudents');
		// }

	}
	public function upStudent()
	{
		// if ($this->session->has_userdata('auth')) {
		// 	redirect(base_url('dashboard'), 'refresh');

		// } else {

		if (isset($_POST['update'])) {
			$sid = $this->input->post('s_id');
			$name = $this->input->post('s_name');
			$phone = $this->input->post('s_phone');
			$email = $this->input->post('s_email');
			$gender = $this->input->post('s_gender');
			$shift = $this->input->post('s_shift');
			$fee = $this->input->post('s_fee');
			// $desk = $this->input->post('s_desk');

			$data['s_id'] = $sid;
			// $data['vendor_id'] = $this->session->userdata('id');
			if ($name) {
				$data['s_name'] = $name;
			}
			if ($phone) {
				$data['s_phone'] = $phone;
			}
			if ($email) {
				$data['s_email'] = $email;
			}
			if ($gender) {
				$data['s_gender'] = $gender;
			}
			if ($shift) {
				$data['s_shift'] = $shift;
			}
			if ($fee) {
				$data['s_fees'] = $fee;
			}
			// $data['s_desk_allot'] = 1;
			// $data['s_desk'] = $desk;

			$status = array(
				's_status' => 1,
			);
			$this->load->model('members/ManageStudent_model');
			$res = $this->ManageStudent_model->upStudent('vendor_students', $status, $data);
			if($res){
				$this->session->set_flashdata('success', 'Information Updated');
				redirect('manageStudents'); 
			}else{
				$this->session->set_flashdata('error', 'Something Wrong Try Again!');
				redirect('manageStudents'); 
			}
		}
		$this->slist();

	}

	public function students()
	{
		// } else {
		$this->load->model('members/ManageStudent_model');
		$status = array(
			's_status' => 1,
		);
		$data['allData'] = $this->ManageStudent_model->fetch('vendor_students', $status);
		// $data['allData'] = $this->ManageStudent_model->fetch_st('vendor_students','students_payments',$status);
		$this->load->view('members/students', $data);

	}

	function gen_pay_row($sid) {
		$this->load->model('Crud_model');
		$feeData = array(
			"sf_id"=> $sid,
			'v_id', $this->session->userdata('id')
		);

		$fee_req = $this->Crud_model->ins('studens_fee',$feeData);
		if ($fee_req) {
			print('sucess');
		} else {
			print('unsucess');
			
		}
		
		
	}

}
