<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Home_model');
    }

    public function index()
    {
        $data['active_page'] = 'home';

        // Homepage statistics
        $data['stats'] = $this->Home_model->get_home_stats();

        // Book categories
        $data['categories'] = $this->Home_model->get_categories();

        // Featured books
        $data['featured_books'] = $this->Home_model->get_featured_books(8);

        // Latest ebooks
        $data['ebooks'] = $this->Home_model->get_latest_ebooks(4);

        // Library details
        $data['library'] = [
            'name'         => 'Smart Library',
            'description'  => 'Explore our library and discover thousands of books.',
            'address'      => 'Alambhagh, Lucknow',
            'email'        => 'smartlibrary@gmail.com',
            'phone'        => '+91-9999999999',
            'opening_time' => '09:00 AM',
            'closing_time' => '06:00 PM'
        ];

        $this->load->view('frontend/home', $data);
    }
}
