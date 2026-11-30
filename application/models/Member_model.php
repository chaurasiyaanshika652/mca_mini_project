<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Member_model
 * Handles CRUD operations for student/library members.
 */
class Member_model extends CI_Model {

    public function get_all($keyword = '')
    {
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('member_code', $keyword);
            $this->db->or_like('full_name', $keyword);
            $this->db->or_like('email', $keyword);
            $this->db->or_like('department', $keyword);
            $this->db->group_end();
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get('members')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('members', array('id' => $id))->row();
    }

    public function get_active_members()
    {
        $this->db->where('status', 'active');
        $this->db->order_by('full_name', 'ASC');
        return $this->db->get('members')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('members', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('members', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('members');
    }

    public function count_all()
    {
        return $this->db->count_all('members');
    }
}
