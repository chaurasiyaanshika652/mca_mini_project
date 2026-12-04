<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ebook_model extends CI_Model
{
    public function get_ebooks($limit, $offset, $search = '', $category = '')
    {
        $this->db->select('*');
        $this->db->from('ebooks');
        $this->db->where('status', 'active');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('title', $search);
            $this->db->or_like('author', $search);
            $this->db->or_like('description', $search);
            $this->db->group_end();
        }

        if (!empty($category)) {
            $this->db->where('category', $category);
        }

        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);

        return $this->db->get()->result();
    }

    public function count_ebooks($search = '', $category = '')
    {
        $this->db->from('ebooks');
        $this->db->where('status', 'active');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('title', $search);
            $this->db->or_like('author', $search);
            $this->db->or_like('description', $search);
            $this->db->group_end();
        }

        if (!empty($category)) {
            $this->db->where('category', $category);
        }

        return $this->db->count_all_results();
    }

    public function get_categories()
    {
        return $this->db
            ->select('category, COUNT(*) AS total')
            ->from('ebooks')
            ->where('status', 'active')
            ->where('category IS NOT NULL', null, false)
            ->where('category !=', '')
            ->group_by('category')
            ->order_by('category', 'ASC')
            ->get()
            ->result();
    }

    public function get_ebook_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->where('status', 'active')
            ->get('ebooks')
            ->row();
    }
}
