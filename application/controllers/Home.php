<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
	private $encryption_key;
	private $maint;
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */

	function __construct()
	{
		parent::__construct();
		$this->encryption_key = $this->config->item('En_key');
		$this->maint = $this->config->item('maintain_mode');
	}

	public function index()
	{
		$this->load->view('home');
	}
	public function signin()
	{
		$this->chk_maint();

		if ($this->session->has_userdata('auth')) {
			redirect(base_url('dashboard'), 'refresh');
		} else {

			$this->load->library('form_validation');

			$this->form_validation->set_rules('uid', 'User Id', 'trim|required|min_length[5]|max_length[12]');
			$this->form_validation->set_rules('upass', 'Password', 'trim|required|min_length[5]');

			if ($this->form_validation->run() == FALSE) {
				$this->load->view('login');
			} else {
				$this->login();
			}
		}
	}
	public function dashboard()
	{
		$this->chk_maint();

		if ($this->session->has_userdata('auth')) {
			// $data['user'] = array(
			// 	'a_id' => $this->session->userdata('id'),
			// 	'a_name' => $this->session->userdata('name')
			// );
			// print_r($data['a_name']);
			// print_r($this->session->userdata('time'));
			$this->load->model('members/ManageStudent_model');
			$status = array(
				's_status' => 1,
			);
			$data['dash'] = $this->ManageStudent_model->fetch('vendor_students', $status);

			$data['gender_counts'] = $this->ManageStudent_model->get_gender_counts('vendor_students', $status);

			// Create associative array for easier access
			$data['male_count'] = 0;
			$data['female_count'] = 0;

			foreach ($data['gender_counts'] as $gender_count) {
				if ($gender_count['s_gender'] == 'male') {
					$data['male_count'] = $gender_count['count'];
				} elseif ($gender_count['s_gender'] == 'female') {
					$data['female_count'] = $gender_count['count'];
				}
			}
			// Get new students who joined in the last week
			$data['new_students'] = $this->ManageStudent_model->get_new_students_last_week('vendor_students', $status);

			if (!$data['dash']) {
				redirect(base_url('students'), 'refresh');
			} else {
				$this->load->view('members/dashboard', $data);
			}
		} else {
			redirect(base_url('login'), 'refresh');
		}
	}
	public function statics()
	{
		$this->chk_maint();
		$this->load->view('members/statics');
	}
	// public function students()
	// {
	// 	$this->load->view('members/students');
	// }
	// public function manageStudents()
	// {
	// 	$this->load->model('ManageStudent_model');
	// 	$data['allData'] = $this->ManageStudent_model->fetch('vendor_students');
	// 	// $this->load->view('list',$data);
	// 	$this->load->view('members/manageStudents',$data);
	// 	// $this->load->view('members/manageStudents');
	// }

	public function signup()
	{
		$this->chk_maint();
		if (isset($_POST['signup'])) {
			$this->load->library('form_validation');

			$this->form_validation->set_rules('v_name', 'Name', 'trim|required|min_length[3]|max_length[20]');
			$this->form_validation->set_rules('v_email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('v_pass', 'Password', 'trim|required|min_length[5]');

			$name = $this->input->post('v_name');
			$email = $this->input->post('v_email');
			$password = $this->input->post('v_pass');


			if ($this->form_validation->run() == FALSE) {
				$this->load->view('signup');
			} else {

				$this->load->model('Crud_model');
				$this->load->helper('crypto_helper');

				$id = $this->chk_id();

				$data['vendor_id'] = $id;
				$data['vendor_name'] = $name;
				$data['vendor_email'] = $email;
				$data['vendor_join_date'] = date('Y/m/d');
				$data['vendor_pass'] = encrypt_password($password, $this->encryption_key);
				

				$res = $this->Crud_model->ins('vendors',$data);
				
				if ($res) {
					$this->session->set_flashdata('success', 'Registration Successfull ');
					$data['user_pass'] = $password;
					$this->load->view('id_pass',$data);
				} else {
					$this->session->set_flashdata('error', 'Registration Failed');
				}
			}
		}else{

			$this->load->view('signup');
		}

	}
	function chk_id()
	{
		$id = 'lib' . mt_rand(1000, 9999);
		
		$this->load->model('Login_model');
		$ex_id = $this->Login_model->login($id);
		if ($ex_id == !false) {
			$this->chk_id();
		}else{
			return $id;
		}
	}

	public function login()
	{
		$this->chk_maint();

		if ($this->session->has_userdata('auth')) {
			redirect(base_url('dashboard'), 'refresh');
		} else {
			if (isset($_POST['login'])) {

				$this->load->library('form_validation');

				$this->form_validation->set_rules('uid', 'Username', 'trim|required|alpha_numeric|min_length[5]|max_length[12]');
				$this->form_validation->set_rules('upass', 'Password', 'trim|required|min_length[5]');

				if ($this->form_validation->run() == FALSE) {
					$this->session->set_flashdata('error', 'Invalid Credential');
					redirect('login');
				} else {

					$this->load->helper('crypto_helper');

					$uid = $this->input->post('uid', TRUE);
					$upass = $this->input->post('upass', TRUE);


					$data['vendor_id'] = $uid;
					$data['vendor_pass'] = $upass;

					$this->load->model('Login_model');

					$res = $this->Login_model->login($uid);
					if (!$res) {
						$this->session->set_flashdata('error', 'Invalid Credential');
						redirect('login');
					} else {
						// print_r($res);
						if (!$res->v_status) {
							$this->session->set_flashdata('warning', 'Subscription Expired');
							redirect('login');
						} else {
							if ($res) {
								$dpass = decrypt_password($res->vendor_pass, $this->encryption_key);
								if ($upass == $dpass) {
									date_default_timezone_set("Asia/Calcutta");
									$udata = array(
										'id' => $res->vendor_id,
										'name' => $res->vendor_name,
										'seats' => $res->vendor_seats,
										'auth' => true,
										'time' => date("h:i:s")
									);

									// print_r($udata);
									$this->session->set_userdata($udata);
									$this->session->set_flashdata('success', 'Login Successfully');
									redirect(base_url('dashboard'), 'refresh');
								} else {
									$this->session->set_flashdata('error', 'invalid Creadentials');
									redirect('login');
								}
							} else {
								$this->session->set_flashdata('error', 'invalid Creadentials');
								redirect('login');
							}
						}
					}
				}
			}
			$this->load->view('login');
		}
	}
	public function logout()
	{
		if ($this->session->has_userdata('auth')) {
			$this->session->unset_userdata('auth');
			redirect(base_url(), 'refresh');
		} else {
			redirect(base_url('dashboard'), 'refresh');
		}
	}
	public function list()
	{
		$this->load->model('Crud_model');

		$data['allData'] = $this->Crud_model->fetch('user');
		$this->load->view('list', $data);
	}
	public function check()
	{
		$this->load->helper('crypto_helper');
		$encryptedPassword = encrypt_password('12345678', $this->encryption_key);
		echo $encryptedPassword;
	}


	public function non()
	{

		$this->load->view('non');
	}
	public function maintain()
	{
		if ($this->maint) {
			$this->load->view('maintain');
		} else {
			redirect(base_url(''), 'refresh');
		}
	}
	public function chk_maint()
	{
		if ($this->maint) {
			redirect(base_url('maintain'), 'refresh');
			exit();
		}
	}
}
