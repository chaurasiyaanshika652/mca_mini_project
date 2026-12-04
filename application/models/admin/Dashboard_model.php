
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Dashboard Statistics
    public function get_statistics()
    {
        // Books statistics
        $books = $this->db
            ->select('
                COALESCE(SUM(total_copies), 0) AS total_books,
                COALESCE(SUM(available_copies), 0) AS available_books,
                COALESCE(SUM(total_copies - available_copies), 0) AS issued_books
            ')
            ->get('books')
            ->row();

        // Members statistics
        $members = $this->db
            ->select("
                COUNT(*) AS total_members,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_members
            ")
            ->get('members')
            ->row();

        // Overdue books
        $overdue = $this->db
            ->where('status', 'issued')
            ->where('due_date <', date('Y-m-d'))
            ->count_all_results('book_issues');

        // Pending fine
        $pendingFine = $this->db
            ->select('COALESCE(SUM(fine_amount), 0) AS total')
            ->where('fine_paid', 0)
            ->get('book_issues')
            ->row();

        // Collected fine
        $collectedFine = $this->db
            ->select('COALESCE(SUM(fine_amount), 0) AS total')
            ->where('fine_paid', 1)
            ->get('book_issues')
            ->row();

        return [
            'total_books'     => (int) $books->total_books,
            'available_books' => (int) $books->available_books,
            'issued_books'    => (int) $books->issued_books,

            'total_members'   => (int) $members->total_members,
            'active_members'  => (int) $members->active_members,

            'overdue_books'   => (int) $overdue,

            'pending_fine'    => (float) $pendingFine->total,
            'collected_fine'  => (float) $collectedFine->total
        ];
    }


    // Recent Book Issues
    public function get_recent_issues($limit = 5)
    {
        return $this->db
            ->select('
                bi.id,
                bi.issue_date,
                bi.due_date,
                bi.return_date,
                bi.fine_amount,
                bi.fine_paid,
                bi.status,
                b.title AS book_title,
                m.full_name AS member_name
            ')
            ->from('book_issues bi')
            ->join('books b', 'b.id = bi.book_id')
            ->join('members m', 'm.id = bi.member_id')
            ->order_by('bi.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }


    // Recently Added Books
    public function get_recent_books($limit = 5)
    {
        return $this->db
            ->select('
                id,
                title,
                author,
                category,
                isbn,
                total_copies,
                available_copies,
                shelf_location
            ')
            ->from('books')
            ->order_by('created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }


    // Monthly Issue and Return Chart
    public function get_monthly_activity()
    {
        $months = [];
        $monthKeys = [];

        // Last 12 months including current month
        for ($i = 11; $i >= 0; $i--) {
            $date = date('Y-m-01', strtotime("-$i months"));

            $monthKeys[] = date('Y-m', strtotime($date));
            $months[] = date('M Y', strtotime($date));
        }

        $issues = array_fill_keys($monthKeys, 0);
        $returns = array_fill_keys($monthKeys, 0);

        // Monthly issues
        $issueRows = $this->db
            ->select("
                DATE_FORMAT(issue_date, '%Y-%m') AS month,
                COUNT(*) AS total
            ", false)
            ->from('book_issues')
            ->where('issue_date >=', date('Y-m-01', strtotime('-11 months')))
            ->where('issue_date <=', date('Y-m-t'))
            ->group_by("DATE_FORMAT(issue_date, '%Y-%m')", false)
            ->get()
            ->result();

        foreach ($issueRows as $row) {
            if (isset($issues[$row->month])) {
                $issues[$row->month] = (int) $row->total;
            }
        }

        // Monthly returns
        $returnRows = $this->db
            ->select("
                DATE_FORMAT(return_date, '%Y-%m') AS month,
                COUNT(*) AS total
            ", false)
            ->from('book_issues')
            ->where('status', 'returned')
            ->where('return_date >=', date('Y-m-01', strtotime('-11 months')))
            ->where('return_date <=', date('Y-m-t'))
            ->group_by("DATE_FORMAT(return_date, '%Y-%m')", false)
            ->get()
            ->result();

        foreach ($returnRows as $row) {
            if (isset($returns[$row->month])) {
                $returns[$row->month] = (int) $row->total;
            }
        }

        return [
            'months'  => array_values($months),
            'issues'  => array_values($issues),
            'returns' => array_values($returns)
        ];
    }
}
