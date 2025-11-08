<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_login extends CI_Model
{
    public function get_by_username($username)
    {
        $normalized = strtolower(trim((string)$username));
        return $this->db
            ->where('LOWER(TRIM(username)) = ' . $this->db->escape($normalized), NULL, FALSE)
            ->get('users')
            ->row();
    }

    public function verify_credentials($username, $password)
    {
        $user = $this->get_by_username($username);
        if ($user && password_verify((string)$password, (string)$user->password)) {
            return $user;
        }
        return null;
    }
}

