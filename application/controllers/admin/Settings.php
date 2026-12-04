<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Settings Controller
 */
class Settings extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
    }

    public function index()
    {
        $data['page_title'] = 'Settings';
        $data['page_subtitle'] = 'Configure library rules and admin account';

        $settings = $this->db->get_where('settings', ['id' => 1])->row();
        if (!$settings) {
            $settings = (object) [
                'library_name' => 'Smart Library',
                'fine_per_day' => 10.00,
                'default_issue_days' => 7
            ];
        }

        if ($this->input->post('save_settings')) {
            $this->form_validation->set_rules('library_name', 'Library Name', 'required|trim');
            $this->form_validation->set_rules('fine_per_day', 'Fine Per Day', 'required|numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('default_issue_days', 'Default Issue Days', 'required|integer|greater_than[0]');

            if ($this->form_validation->run() === TRUE) {
                $update = [
                    'library_name'       => $this->input->post('library_name', TRUE),
                    'fine_per_day'       => (float) $this->input->post('fine_per_day'),
                    'default_issue_days' => (int) $this->input->post('default_issue_days')
                ];
                if ($this->db->get_where('settings', ['id' => 1])->row()) {
                    $this->db->where('id', 1)->update('settings', $update);
                } else {
                    $update['id'] = 1;
                    $this->db->insert('settings', $update);
                }
                $this->session->set_flashdata('success', 'Library settings updated successfully.');
                redirect('admin/settings');
            }
        }

        $data['settings'] = $settings;
        $this->load->view('admin/settings', $data);
    }
}
