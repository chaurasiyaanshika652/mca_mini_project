<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Issues Controller
 * Handles Book Issue, Return, Availability Tracking, and Fine Management.
 */
class Issues extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Issue_model');
        $this->load->model('Book_model');
        $this->load->model('Member_model');
    }

    public function index()
    {
        $filter = $this->input->get('filter', TRUE) ?: 'all';
        $data['title']  = 'Book Issue & Return';
        $data['filter'] = $filter;
        $data['issues'] = $this->Issue_model->get_all($filter);

        $this->load->view('layout/header', $data);
        $this->load->view('issues/index', $data);
        $this->load->view('layout/footer');
    }

    public function issue()
    {
        $data['title']   = 'Issue a Book';
        $data['books']   = $this->Book_model->get_available_books();
        $data['members'] = $this->Member_model->get_active_members();

        if ($this->input->post()) {
            $this->form_validation->set_rules('book_id', 'Book', 'required|integer');
            $this->form_validation->set_rules('member_id', 'Member', 'required|integer');
            $this->form_validation->set_rules('issue_date', 'Issue Date', 'required');
            $this->form_validation->set_rules('due_date', 'Due Date', 'required');

            if ($this->form_validation->run() === TRUE) {
                $book_id    = (int)$this->input->post('book_id');
                $member_id  = (int)$this->input->post('member_id');
                $issue_date = $this->input->post('issue_date', TRUE);
                $due_date   = $this->input->post('due_date', TRUE);

                $book = $this->Book_model->get_by_id($book_id);
                if (!$book || $book->available_copies < 1) {
                    $this->session->set_flashdata('error', 'Selected book is currently out of stock.');
                } else {
                    $this->Issue_model->issue_book($book_id, $member_id, $issue_date, $due_date);
                    $this->session->set_flashdata('success', 'Book issued successfully.');
                    redirect('issues');
                }
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('issues/issue_form', $data);
        $this->load->view('layout/footer');
    }

    public function return_book($id)
    {
        $issue = $this->Issue_model->get_by_id($id);
        if (!$issue || $issue->status === 'returned') {
            $this->session->set_flashdata('error', 'Invalid or already returned record.');
            redirect('issues');
        }

        $return_date = date('Y-m-d');
        $fine_amount = $this->Issue_model->calculate_fine($issue->due_date, $return_date);

        $this->Issue_model->return_book($id, $return_date, $fine_amount);

        if ($fine_amount > 0) {
            $this->session->set_flashdata('success', 'Book returned! Overdue fine calculated: Rs. ' . number_format($fine_amount, 2));
        } else {
            $this->session->set_flashdata('success', 'Book returned on time. No fine applied.');
        }
        redirect('issues');
    }

    public function fines()
    {
        $data['title']         = 'Fine Management';
        $data['fine_records']  = $this->Issue_model->get_fine_records();
        $data['total_fines']   = $this->Issue_model->get_total_fines_collected();
        $data['fine_per_day']  = Issue_model::FINE_PER_DAY;

        $this->load->view('layout/header', $data);
        $this->load->view('issues/fines', $data);
        $this->load->view('layout/footer');
    }

    public function pay_fine($id)
    {
        $this->Issue_model->mark_fine_paid($id);
        $this->session->set_flashdata('success', 'Fine marked as paid.');
        redirect('issues/fines');
    }
}
