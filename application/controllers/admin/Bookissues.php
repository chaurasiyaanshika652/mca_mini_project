<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Bookissues Controller
 * Handles Book Issue, Return Book (with fine calculation), and Overdue list.
 */
class Bookissues extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
        $this->load->model('Issue_model');
        $this->load->model('Book_model');
        $this->load->model('Member_model');
    }

    private function get_fine_rate()
    {
        $row = $this->db->get_where('settings', ['id' => 1])->row();
        return $row ? (float) $row->fine_per_day : 10.00;
    }

    private function get_default_days()
    {
        $row = $this->db->get_where('settings', ['id' => 1])->row();
        return $row ? (int) $row->default_issue_days : 7;
    }

    public function index()
    {
        $filter = $this->input->get('filter', TRUE) ?: 'all';

        $data = [
            'page_title'    => 'Issue & Return Books',
            'page_subtitle' => 'Track issued, overdue, and returned books',
            'filter'        => $filter,
            'issues'        => $this->Issue_model->get_all($filter),
            'fine_rate'     => $this->get_fine_rate()
        ];

        $this->load->view('admin/bookissues/index', $data);
    }

    public function overdue()
    {
        $data = [
            'page_title'    => 'Overdue Books',
            'page_subtitle' => 'Books past their due date',
            'filter'        => 'overdue',
            'issues'        => $this->Issue_model->get_all('overdue'),
            'fine_rate'     => $this->get_fine_rate()
        ];

        $this->load->view('admin/bookissues/index', $data);
    }

    public function issue()
    {
        $default_days = $this->get_default_days();

        $data = [
            'page_title'    => 'Issue Book',
            'page_subtitle' => 'Select member, select book, and set due date',
            'books'         => $this->Book_model->get_available_books(),
            'members'       => $this->Member_model->get_active_members(),
            'default_due'   => date('Y-m-d', strtotime('+' . $default_days . ' days')),
            'fine_rate'     => $this->get_fine_rate()
        ];

        if ($this->input->post()) {
            $this->form_validation->set_rules('member_id', 'Member', 'required|integer');
            $this->form_validation->set_rules('book_id', 'Book', 'required|integer');
            $this->form_validation->set_rules('issue_date', 'Issue Date', 'required');
            $this->form_validation->set_rules('due_date', 'Due Date', 'required');

            if ($this->form_validation->run() === TRUE) {
                $book_id    = (int) $this->input->post('book_id');
                $member_id  = (int) $this->input->post('member_id');
                $issue_date = $this->input->post('issue_date', TRUE);
                $due_date   = $this->input->post('due_date', TRUE);

                $book = $this->Book_model->get_by_id($book_id);
                if (!$book || $book->available_copies < 1) {
                    $this->session->set_flashdata('error', 'Selected book is out of stock.');
                } else {
                    $this->Issue_model->issue_book($book_id, $member_id, $issue_date, $due_date);
                    $this->session->set_flashdata('success', 'Book issued successfully.');
                    redirect('admin/bookissues');
                }
            }
        }

        $this->load->view('admin/bookissues/issue', $data);
    }

    public function return_book($id)
    {
        $issue = $this->Issue_model->get_by_id($id);
        if (!$issue || $issue->status === 'returned') {
            $this->session->set_flashdata('error', 'Invalid or already returned record.');
            redirect('admin/bookissues');
        }

        $fine_rate   = $this->get_fine_rate();
        $return_date = $this->input->post('return_date', TRUE) ?: date('Y-m-d');

        $due_ts    = strtotime($issue->due_date);
        $ret_ts    = strtotime($return_date);
        $days_late = ($ret_ts > $due_ts) ? (int) floor(($ret_ts - $due_ts) / 86400) : 0;
        $calc_fine = $days_late * $fine_rate;

        if ($this->input->post('confirm_return')) {
            $fine_paid = $this->input->post('fine_paid') ? 1 : ($calc_fine > 0 ? 0 : 1);

            $this->db->trans_start();
            $this->db->where('id', $id)->update('book_issues', [
                'return_date' => $return_date,
                'fine_amount' => $calc_fine,
                'fine_paid'   => $fine_paid,
                'status'      => 'returned'
            ]);
            $this->db->set('available_copies', 'available_copies + 1', FALSE)
                     ->where('id', $issue->book_id)
                     ->update('books');
            $this->db->trans_complete();

            $msg = ($calc_fine > 0)
                ? 'Book returned! Fine calculated: ₹' . number_format($calc_fine, 2)
                : 'Book returned on time. No fine applied.';
            $this->session->set_flashdata('success', $msg);
            redirect('admin/bookissues');
        }

        $data = [
            'page_title'    => 'Return Book',
            'page_subtitle' => 'Review return details and fine calculation',
            'issue'         => $issue,
            'return_date'   => $return_date,
            'days_late'     => $days_late,
            'fine_rate'     => $fine_rate,
            'calc_fine'     => $calc_fine
        ];

        $this->load->view('admin/bookissues/return_book', $data);
    }
}
