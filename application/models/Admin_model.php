<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin_model
 * Handles admin login database queries.
 */
class Admin_model extends CI_Model {

    public function get_by_username($username)
    {
        return $this->db->get_where('admins', array('username' => $username))->row();
    }
}
