<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Reports Controller
 * Handles Issue/Return Reports (with date filters) and Fine Management Reports.
 */
class Reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
        $this->load->model('Issue_model');
    }

    private function get_fine_rate()
    {
        $row = $this->db->get_where('settings', ['id' => 1])->row();
        return $row ? (float) $row->fine_per_day : 10.00;
    }

    public function index()
    {
        $from_date = $this->input->get('from_date', TRUE) ?: date('Y-m-01');
        $to_date   = $this->input->get('to_date', TRUE) ?: date('Y-m-d');
        $status    = $this->input->get('status', TRUE) ?: 'all';

        $this->db->select('book_issues.*, books.title AS book_title, books.isbn, members.full_name AS member_name, members.member_code');
        $this->db->from('book_issues');
        $this->db->join('books', 'books.id = book_issues.book_id');
        $this->db->join('members', 'members.id = book_issues.member_id');
        $this->db->where('book_issues.issue_date >=', $from_date);
        $this->db->where('book_issues.issue_date <=', $to_date);

        if ($status === 'issued') {
            $this->db->where('book_issues.status', 'issued');
        } elseif ($status === 'returned') {
            $this->db->where('book_issues.status', 'returned');
        } elseif ($status === 'overdue') {
            $this->db->where('book_issues.status', 'issued');
            $this->db->where('book_issues.due_date <', date('Y-m-d'));
        }

        $this->db->order_by('book_issues.issue_date', 'DESC');
        $records = $this->db->get()->result();

        $total_issued   = count($records);
        $total_returned = 0;
        $total_overdue  = 0;
        $total_fines    = 0;

        foreach ($records as $r) {
            if ($r->status === 'returned') {
                $total_returned++;
            } elseif ($r->due_date < date('Y-m-d')) {
                $total_overdue++;
            }
            $total_fines += (float) $r->fine_amount;
        }

        $data = [
            'page_title'     => 'Reports & Analytics',
            'page_subtitle'  => 'Date-wise issue, return, and fine reports',
            'from_date'      => $from_date,
            'to_date'        => $to_date,
            'status'         => $status,
            'records'        => $records,
            'total_issued'   => $total_issued,
            'total_returned' => $total_returned,
            'total_overdue'  => $total_overdue,
            'total_fines'    => $total_fines
        ];

        $this->load->view('admin/reports/index', $data);
    }

    public function fines()
    {
        $payment_filter = $this->input->get('payment', TRUE) ?: 'all';
        $fine_rate      = $this->get_fine_rate();

        $records = $this->Issue_model->get_fine_records();
        $filtered = [];
        $collected = 0;
        $pending = 0;

        foreach ($records as $r) {
            $is_pending_return = ($r->status === 'issued');
            $days_late = $is_pending_return
                ? max(0, (int) floor((strtotime(date('Y-m-d')) - strtotime($r->due_date)) / 86400))
                : 0;
            $r->display_fine = $is_pending_return ? ($days_late * $fine_rate) : (float) $r->fine_amount;

            if (!$is_pending_return && $r->fine_paid) {
                $collected += $r->display_fine;
            } else {
                $pending += $r->display_fine;
            }

            if ($payment_filter === 'paid' && ($is_pending_return || !$r->fine_paid)) {
                continue;
            }
            if ($payment_filter === 'unpaid' && (!$is_pending_return && $r->fine_paid)) {
                continue;
            }
            $filtered[] = $r;
        }

        $data = [
            'page_title'     => 'Fine Management',
            'page_subtitle'  => 'Track overdue fines and payment collection',
            'fine_records'   => $filtered,
            'payment_filter' => $payment_filter,
            'fine_rate'      => $fine_rate,
            'collected'      => $collected,
            'pending'        => $pending
        ];

        $this->load->view('admin/reports/fines', $data);
    }

    public function pay_fine($id)
    {
        $this->Issue_model->mark_fine_paid($id);
        $this->session->set_flashdata('success', 'Fine marked as paid.');
        redirect('admin/reports/fines');
    }
}
