<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student10 extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Student10_model');
        $this->load->library('pagination');
    }

    // Function to load the student list with pagination
    public function index()
    {
        $data['students'] = $this->Student10_model->get_students(10, 0); // Get the first 10 rows
        $data['total_students'] = $this->Student10_model->get_total_students();

        $this->load->view('members/aj_student', $data); // Load the student view
    }

    // Function to handle AJAX requests for fetching next set of students
    public function load_more_students()
    {
        $page = $this->input->get('page');  // Get the page number from the AJAX request
        $limit = 10;  // Limit of 10 records per page
        $offset = ($page - 1) * $limit;  // Calculate the offset based on the page number

        // Fetch students data for the current page
        $students = $this->Student10_model->get_students($limit, $offset);
        
        // Return the data as JSON
        echo json_encode($students);
    }
}
