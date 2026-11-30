<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard Controller
 * Displays summary statistics, overdue books, and recent activity.
 */
class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Book_model');
        $this->load->model('Member_model');
        $this->load->model('Issue_model');
    }

    public function index()
    {
        $data['title']            = 'Admin Dashboard';
        $data['total_books']      = $this->Book_model->count_all();
        $data['available_copies'] = $this->Book_model->count_available_copies();
        $data['total_members']    = $this->Member_model->count_all();
        $data['issued_books']     = $this->Issue_model->count_issued();
        $data['overdue_books']    = $this->Issue_model->count_overdue();
        $data['total_fines']      = $this->Issue_model->get_total_fines_collected();
        $data['overdue_list']     = $this->Issue_model->get_all('overdue');
        $data['recent_issues']    = array_slice($this->Issue_model->get_all('all'), 0, 5);

        $this->load->view('layout/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('layout/footer');
    }
}
