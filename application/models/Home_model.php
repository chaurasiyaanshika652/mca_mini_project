<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model
{
    public function get_home_stats()
    {
        $total_books = $this->db
            ->select_sum('total_copies')
            ->get('books')
            ->row();

        $available_books = $this->db
            ->select_sum('available_copies')
            ->get('books')
            ->row();

        $members = $this->db->count_all('members');

        $ebooks = $this->db
            ->where('status', 'active')
            ->count_all_results('ebooks');

        return [
            'total_books'     => $total_books->total_copies ?? 0,
            'available_books' => $available_books->available_copies ?? 0,
            'members'         => $members,
            'ebooks'          => $ebooks
        ];
    }

    public function get_categories()
    {
        return $this->db
            ->select('category AS name, COUNT(*) AS count')
            ->from('books')
            ->where('category IS NOT NULL', null, false)
            ->where('category !=', '')
            ->group_by('category')
            ->order_by('count', 'DESC')
            ->limit(8)
            ->get()
            ->result();
    }

    public function get_featured_books($limit = 8)
    {
        return $this->db
            ->select('*')
            ->from('books')
            ->where('available_copies >', 0)
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }

    public function get_latest_ebooks($limit = 4)
    {
        return $this->db
            ->select('*')
            ->from('ebooks')
            ->where('status', 'active')
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }
}
