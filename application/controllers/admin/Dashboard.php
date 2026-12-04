
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('admin/Dashboard_model');

        // Admin authentication
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
    }

    public function index()
    {
        $data['page_title'] = 'Dashboard';

        // Logged-in admin
        $data['admin_name'] = $this->session->userdata('admin_name');

        // Dashboard statistics
        $data['stats'] = $this->Dashboard_model->get_statistics();

        // Recent book issues
        $data['recent_issues'] = $this->Dashboard_model->get_recent_issues(5);

        // Recently added books
        $data['recent_books'] = $this->Dashboard_model->get_recent_books(5);

        // Monthly chart data
        $chartData = $this->Dashboard_model->get_monthly_activity();

        $data['chart_months'] = $chartData['months'];
        $data['chart_issues'] = $chartData['issues'];
        $data['chart_returns'] = $chartData['returns'];

        $this->load->view('admin/dashboard', $data);
    }
}
