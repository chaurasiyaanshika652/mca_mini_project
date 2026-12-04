<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Login Controller
 */
class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
    }

    public function index()
    {
        if ($this->session->userdata('admin_id')) {
            redirect('admin/dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required|trim');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() === TRUE) {
                $username = $this->input->post('username', TRUE);
                $password = $this->input->post('password');

                $admin = $this->Admin_model->get_by_username($username);

                if ($admin && password_verify($password, $admin->password)) {
                    $this->session->set_userdata([
                        'admin_id'   => $admin->id,
                        'admin_name' => $admin->name,
                        'logged_in'  => TRUE
                    ]);
                    redirect('admin/dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Invalid username or password.');
                }
            }
        }

        $this->load->view('admin/login');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('admin/login');
    }
}
