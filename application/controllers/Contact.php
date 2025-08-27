<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact extends CI_Controller
{
    public $mailid = 'shailesh.p2701@gmail.com';
    public $mailbcc = array('shailesh.p2701@gmail.com');

    public function __construct()
    {
        parent::__construct();
        // Load libraries
        $this->load->library('email');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[3]|max_length[50]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('subject', 'Subject', 'trim|required|min_length[3]|max_length[50]');
        $this->form_validation->set_rules('message', 'Message', 'trim|required|min_length[10]|max_length[1000]');

        // Check if the form validation failed
        if ($this->form_validation->run() == FALSE) {
            // Set flash data for error message
            $this->session->set_flashdata('mailError', validation_errors());
            redirect(base_url('#contact'));  // Redirect back to the form page (replace '#contact' with the correct page route)
        }

        // Sanitize inputs to prevent XSS or malicious code
        $name = $this->security->xss_clean($this->input->post('name'));
        $email = $this->security->xss_clean($this->input->post('email'));
        $subject = $this->security->xss_clean($this->input->post('subject'));
        $message = $this->security->xss_clean($this->input->post('message'));

        $data['vi_name'] = $name;
        $data['vi_email'] = $email;
        $data['vi_subject'] = $subject;
        $data['vi_message'] = $message;


        $this->load->model('Crud_model');

        $res = $this->Crud_model->ins('visiters', $data);

        if ($res) {

            $this->session->set_flashdata('mailSent', 'Your message has been sent. Thank you!');
        } else {

            $this->session->set_flashdata('mailError', 'There was an error sending your message. Please try again.');
        }
        redirect(base_url('#contact'));
    }


    public function send_email()
    {


        $config = [
            'protocol' => 'smtp',
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_user' => 'shailesh.p2701@gmail.com',
            'smtp_pass' => 'Shailesh@2k01',
            'smtp_crypto' => 'tls',
            'mailtype' => 'html',
            'charset' => 'utf-8',
            'wordwrap' => TRUE,
            'validation' => TRUE
        ];

        $this->load->library('email', $config);



        // Set form validation rules
        $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[3]|max_length[50]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('subject', 'Subject', 'trim|required|min_length[3]|max_length[50]');
        $this->form_validation->set_rules('message', 'Message', 'trim|required|min_length[10]|max_length[1000]');

        // Check if the form validation failed
        if ($this->form_validation->run() == FALSE) {
            // Set flash data for error message
            $this->session->set_flashdata('mailError', validation_errors());
            redirect(base_url('#contact'));  // Redirect back to the form page (replace '#contact' with the correct page route)
        }

        // Sanitize inputs to prevent XSS or malicious code
        $name = $this->security->xss_clean($this->input->post('name'));
        $email = $this->security->xss_clean($this->input->post('email'));
        $subject = $this->security->xss_clean($this->input->post('subject'));
        $message = $this->security->xss_clean($this->input->post('message'));

        // // Set up email configuration
        // $this->load->library('email');

        // You might want to ensure that the configuration is loaded correctly in the controller
        // $this->email->initialize($config); // Uncomment and initialize your email config if needed

        // Set email details
        $this->email->from($this->mailid, $name);  // From email (the one submitted in the form)
        // $this->email->to($this->mailid);  // Replace with your email address
        $this->email->to($email);
        $this->email->subject($subject);
        $this->email->message($message);

        // Add BCC email (optional)
        // $this->email->bcc($this->mailbcc);  // Replace with your BCC email address

        // Attempt to send the email
        if ($this->email->send()) {
            // If email is sent successfully
            $this->session->set_flashdata('mailSent', 'Your message has been sent. Thank you!');
            redirect(base_url('#contact'));
        } else {
            // If there was an error sending the email
            $this->session->set_flashdata('mailError', 'There was an error sending your message. Please try again.');
            log_message('error', 'Email failed to send. ' . $this->email->print_debugger());
        }

        // Redirect to a page (e.g., the contact form)
        // redirect(base_url('#contact'));  // Replace with your page's URL or controller method to show the contact page again
    }
}
