<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Book_model
 * Handles CRUD operations and search for library books.
 */
class Book_model extends CI_Model {

    /**
     * Get all books, optionally filtered by search keyword (title, author, category, or ISBN).
     */
    public function get_all($keyword = '')
    {
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('title', $keyword);
            $this->db->or_like('author', $keyword);
            $this->db->or_like('category', $keyword);
            $this->db->or_like('isbn', $keyword);
            $this->db->group_end();
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get('books')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('books', array('id' => $id))->row();
    }

    public function get_available_books()
    {
        $this->db->where('available_copies >', 0);
        $this->db->order_by('title', 'ASC');
        return $this->db->get('books')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('books', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('books', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('books');
    }

    public function count_all()
    {
        return $this->db->count_all('books');
    }

    public function count_available_copies()
    {
        $this->db->select_sum('available_copies');
        $row = $this->db->get('books')->row();
        return $row->available_copies ? (int)$row->available_copies : 0;
    }
}
