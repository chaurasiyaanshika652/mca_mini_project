<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Issue_model
 * Handles book issue, return, availability update, and fine calculation.
 */
class Issue_model extends CI_Model {

    // Library fine rule: Rs. 10 per day after due date
    const FINE_PER_DAY = 10;

    /**
     * Get issue records with optional filter: all, issued, overdue, returned.
     */
    public function get_all($filter = 'all')
    {
        $this->db->select('book_issues.*, books.title AS book_title, books.isbn, members.full_name AS member_name, members.member_code');
        $this->db->from('book_issues');
        $this->db->join('books', 'books.id = book_issues.book_id');
        $this->db->join('members', 'members.id = book_issues.member_id');

        if ($filter === 'issued') {
            $this->db->where('book_issues.status', 'issued');
        } elseif ($filter === 'overdue') {
            $this->db->where('book_issues.status', 'issued');
            $this->db->where('book_issues.due_date <', date('Y-m-d'));
        } elseif ($filter === 'returned') {
            $this->db->where('book_issues.status', 'returned');
        }

        $this->db->order_by('book_issues.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('book_issues.*, books.title AS book_title, books.isbn, members.full_name AS member_name, members.member_code');
        $this->db->from('book_issues');
        $this->db->join('books', 'books.id = book_issues.book_id');
        $this->db->join('members', 'members.id = book_issues.member_id');
        $this->db->where('book_issues.id', $id);
        return $this->db->get()->row();
    }

    /**
     * Issue a book and decrease available copies by 1.
     */
    public function issue_book($book_id, $member_id, $issue_date, $due_date)
    {
        $this->db->trans_start();

        $this->db->insert('book_issues', array(
            'book_id'    => $book_id,
            'member_id'  => $member_id,
            'issue_date' => $issue_date,
            'due_date'   => $due_date,
            'status'     => 'issued'
        ));

        $this->db->set('available_copies', 'available_copies - 1', FALSE);
        $this->db->where('id', $book_id);
        $this->db->update('books');

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Return a book, save fine, and increase available copies by 1.
     */
    public function return_book($issue_id, $return_date, $fine_amount)
    {
        $issue = $this->get_by_id($issue_id);
        if (!$issue || $issue->status === 'returned') {
            return FALSE;
        }

        $this->db->trans_start();

        $this->db->where('id', $issue_id);
        $this->db->update('book_issues', array(
            'return_date' => $return_date,
            'fine_amount' => $fine_amount,
            'fine_paid'   => ($fine_amount > 0) ? 0 : 1,
            'status'      => 'returned'
        ));

        $this->db->set('available_copies', 'available_copies + 1', FALSE);
        $this->db->where('id', $issue->book_id);
        $this->db->update('books');

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function mark_fine_paid($issue_id)
    {
        $this->db->where('id', $issue_id);
        return $this->db->update('book_issues', array('fine_paid' => 1));
    }

    /**
     * Calculate fine: Rs. 10 per overdue day.
     */
    public function calculate_fine($due_date, $return_date = NULL)
    {
        $check_date = $return_date ? $return_date : date('Y-m-d');
        $due_ts = strtotime($due_date);
        $check_ts = strtotime($check_date);

        if ($check_ts <= $due_ts) {
            return 0;
        }

        $days_late = floor(($check_ts - $due_ts) / (60 * 60 * 24));
        return $days_late * self::FINE_PER_DAY;
    }

    public function count_issued()
    {
        $this->db->where('status', 'issued');
        return $this->db->count_all_results('book_issues');
    }

    public function count_overdue()
    {
        $this->db->where('status', 'issued');
        $this->db->where('due_date <', date('Y-m-d'));
        return $this->db->count_all_results('book_issues');
    }

    public function get_fine_records()
    {
        $this->db->select('book_issues.*, books.title AS book_title, members.full_name AS member_name, members.member_code');
        $this->db->from('book_issues');
        $this->db->join('books', 'books.id = book_issues.book_id');
        $this->db->join('members', 'members.id = book_issues.member_id');
        $this->db->group_start();
        $this->db->where('book_issues.fine_amount >', 0);
        $this->db->or_group_start();
        $this->db->where('book_issues.status', 'issued');
        $this->db->where('book_issues.due_date <', date('Y-m-d'));
        $this->db->group_end();
        $this->db->group_end();
        $this->db->order_by('book_issues.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_total_fines_collected()
    {
        $this->db->select_sum('fine_amount');
        $this->db->where('fine_paid', 1);
        $row = $this->db->get('book_issues')->row();
        return $row->fine_amount ? (float)$row->fine_amount : 0.00;
    }

    public function has_active_issue_for_book($book_id)
    {
        $this->db->where('book_id', $book_id);
        $this->db->where('status', 'issued');
        return $this->db->count_all_results('book_issues') > 0;
    }
}
