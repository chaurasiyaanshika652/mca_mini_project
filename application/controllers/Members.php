<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Members Controller
 * Handles Member Management (Add, Edit, Delete, View, Search).
 */
class Members extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Member_model');
    }

    public function index()
    {
        $keyword = $this->input->get('search', TRUE);
        $data['title']   = 'Member Management';
        $data['keyword'] = $keyword;
        $data['members'] = $this->Member_model->get_all($keyword);

        $this->load->view('layout/header', $data);
        $this->load->view('members/index', $data);
        $this->load->view('layout/footer');
    }

    public function add()
    {
        $data['title']  = 'Add New Member';
        $data['member'] = NULL;

        if ($this->input->post()) {
            $this->form_validation->set_rules('member_code', 'Member Code', 'required|trim|is_unique[members.member_code]');
            $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
            $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
            $this->form_validation->set_rules('department', 'Department', 'required|trim');

            if ($this->form_validation->run() === TRUE) {
                $insert_data = array(
                    'member_code' => $this->input->post('member_code', TRUE),
                    'full_name'   => $this->input->post('full_name', TRUE),
                    'email'       => $this->input->post('email', TRUE),
                    'phone'       => $this->input->post('phone', TRUE),
                    'department'  => $this->input->post('department', TRUE),
                    'status'      => $this->input->post('status', TRUE) ?: 'active'
                );

                $this->Member_model->insert($insert_data);
                $this->session->set_flashdata('success', 'Member registered successfully.');
                redirect('members');
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('members/form', $data);
        $this->load->view('layout/footer');
    }

    public function edit($id)
    {
        $member = $this->Member_model->get_by_id($id);
        if (!$member) {
            show_404();
        }

        $data['title']  = 'Edit Member';
        $data['member'] = $member;

        if ($this->input->post()) {
            $code_rule = ($this->input->post('member_code', TRUE) !== $member->member_code)
                ? 'required|trim|is_unique[members.member_code]'
                : 'required|trim';

            $this->form_validation->set_rules('member_code', 'Member Code', $code_rule);
            $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
            $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
            $this->form_validation->set_rules('department', 'Department', 'required|trim');

            if ($this->form_validation->run() === TRUE) {
                $update_data = array(
                    'member_code' => $this->input->post('member_code', TRUE),
                    'full_name'   => $this->input->post('full_name', TRUE),
                    'email'       => $this->input->post('email', TRUE),
                    'phone'       => $this->input->post('phone', TRUE),
                    'department'  => $this->input->post('department', TRUE),
                    'status'      => $this->input->post('status', TRUE) ?: 'active'
                );

                $this->Member_model->update($id, $update_data);
                $this->session->set_flashdata('success', 'Member updated successfully.');
                redirect('members');
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('members/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($id)
    {
        $this->Member_model->delete($id);
        $this->session->set_flashdata('success', 'Member deleted successfully.');
        redirect('members');
    }
}
