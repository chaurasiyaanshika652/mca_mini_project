<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Members Controller
 * Handles Member Listing, Search, Filters, Add, Edit, and Delete.
 */
class Members extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
        $this->load->model('Member_model');
    }

    public function index()
    {
        $search     = trim((string) $this->input->get('search', TRUE));
        $department = trim((string) $this->input->get('department', TRUE));
        $status     = trim((string) $this->input->get('status', TRUE));

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('member_code', $search);
            $this->db->or_like('full_name', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('phone', $search);
            $this->db->group_end();
        }

        if (!empty($department)) {
            $this->db->where('department', $department);
        }

        if (!empty($status)) {
            $this->db->where('status', $status);
        }

        $this->db->order_by('id', 'DESC');
        $members = $this->db->get('members')->result();

        $departments = $this->db->select('department')->distinct()->order_by('department', 'ASC')->get('members')->result();

        $data = [
            'page_title'    => 'Members Management',
            'page_subtitle' => 'Manage student and library member records',
            'members'       => $members,
            'departments'   => $departments,
            'search'        => $search,
            'department'    => $department,
            'status'        => $status
        ];

        $this->load->view('admin/members/index', $data);
    }

    public function add()
    {
        // Auto-generate next member code suggestion (e.g. STU-105)
        $last = $this->db->select('id')->order_by('id', 'DESC')->limit(1)->get('members')->row();
        $next_num = $last ? (101 + (int)$last->id) : 101;

        $data = [
            'page_title'    => 'Add Member',
            'page_subtitle' => 'Register a new student/member',
            'member'        => NULL,
            'default_code'  => 'STU-' . $next_num
        ];

        if ($this->input->post()) {
            $this->form_validation->set_rules('member_code', 'Member Code', 'required|trim|is_unique[members.member_code]');
            $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
            $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
            $this->form_validation->set_rules('department', 'Department', 'required|trim');

            if ($this->form_validation->run() === TRUE) {
                $this->Member_model->insert([
                    'member_code' => $this->input->post('member_code', TRUE),
                    'full_name'   => $this->input->post('full_name', TRUE),
                    'email'       => $this->input->post('email', TRUE),
                    'phone'       => $this->input->post('phone', TRUE),
                    'department'  => $this->input->post('department', TRUE),
                    'status'      => $this->input->post('status', TRUE) ?: 'active'
                ]);

                $this->session->set_flashdata('success', 'Member registered successfully.');
                redirect('admin/members');
            }
        }

        $this->load->view('admin/members/form', $data);
    }

    public function edit($id)
    {
        $member = $this->Member_model->get_by_id($id);
        if (!$member) {
            show_404();
        }

        $data = [
            'page_title'    => 'Edit Member',
            'page_subtitle' => 'Update member profile and status',
            'member'        => $member,
            'default_code'  => $member->member_code
        ];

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
                $this->Member_model->update($id, [
                    'member_code' => $this->input->post('member_code', TRUE),
                    'full_name'   => $this->input->post('full_name', TRUE),
                    'email'       => $this->input->post('email', TRUE),
                    'phone'       => $this->input->post('phone', TRUE),
                    'department'  => $this->input->post('department', TRUE),
                    'status'      => $this->input->post('status', TRUE) ?: 'active'
                ]);

                $this->session->set_flashdata('success', 'Member updated successfully.');
                redirect('admin/members');
            }
        }

        $this->load->view('admin/members/form', $data);
    }

    public function delete($id)
    {
        $this->Member_model->delete($id);
        $this->session->set_flashdata('success', 'Member deleted successfully.');
        redirect('admin/members');
    }
}
