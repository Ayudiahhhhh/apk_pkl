<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class M_user
 * CRUD untuk tabel users
 */
class M_user extends CI_Model
{
    private $table = 'users';
    private $allowed_levels = ['admin','kepala_gudang','dropping','sales'];

    public function get_all()
    {
        return $this->db->order_by('user_id', 'DESC')->get($this->table)->result();
    }

    public function get_by_id($user_id)
    {
        return $this->db->where('user_id', (int)$user_id)->get($this->table)->row();
    }

    public function get_by_level($level)
    {
        if (!in_array($level, $this->allowed_levels, true)) {
            return [];
        }
        return $this->db->where('level', $level)
                        ->order_by('username', 'ASC')
                        ->get($this->table)->result();
    }

    public function get_by_levels($levels)
    {
        if (!is_array($levels) || empty($levels)) {
            return [];
        }
        
        // Validate all levels are allowed
        foreach ($levels as $level) {
            if (!in_array($level, $this->allowed_levels, true)) {
                return [];
            }
        }
        
        return $this->db->where_in('level', $levels)
                        ->order_by('username', 'ASC')
                        ->get($this->table)->result();
    }

    public function username_exists($username, $exclude_id = null)
    {
        $this->db->where('username', $username);
        if ($exclude_id) {
            $this->db->where('user_id !=', (int)$exclude_id);
        }
        return $this->db->get($this->table)->num_rows() > 0;
    }

    public function insert($data)
    {
        $payload = $this->sanitize($data, true);
        if ($payload === false) return false;
        $this->db->insert($this->table, $payload);
        return $this->db->affected_rows() > 0;
    }

    public function update($user_id, $data)
    {
        $payload = $this->sanitize($data, false, $user_id);
        if ($payload === false) return false;
        $this->db->where('user_id', (int)$user_id)->update($this->table, $payload);
        return $this->db->affected_rows() >= 0;
    }

    public function delete($user_id)
    {
        $user_id = (int)$user_id;
        // Safety: check FK relations manually to avoid DB error page
        $related = $this->has_relations($user_id);
        if (!empty($related)) {
            return false;
        }

        $this->db->where('user_id', $user_id)->delete($this->table);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Check whether the user is referenced by other tables (FK-like check)
     * @return array list of table labels that reference this user
     */
    public function has_relations($user_id)
    {
        $user_id = (int)$user_id;
        $used_in = [];

        // barang_masuk.user_id
        $q = $this->db->limit(1)->get_where('barang_masuk', ['user_id' => $user_id]);
        if ($q->num_rows() > 0) $used_in[] = 'Barang Masuk';

        // barang_keluar.user_id
        $q = $this->db->limit(1)->get_where('barang_keluar', ['user_id' => $user_id]);
        if ($q->num_rows() > 0) $used_in[] = 'Barang Keluar';

        // dropping.user_id (jika ada)
        if ($this->db->table_exists('dropping')) {
            $q = $this->db->limit(1)->get_where('dropping', ['user_id' => $user_id]);
            if ($q->num_rows() > 0) $used_in[] = 'Dropping';
        }

        return $used_in;
    }

    private function sanitize($data, $is_create = true, $exclude_id = null)
    {
        $username = isset($data['username']) ? trim($data['username']) : '';
        $password = isset($data['password']) ? (string)$data['password'] : '';
        $nama     = isset($data['nama_lengkap']) ? trim($data['nama_lengkap']) : '';
        $level    = isset($data['level']) ? trim($data['level']) : '';
        $foto     = isset($data['foto']) ? trim($data['foto']) : '';

        if ($is_create) {
            if ($username === '' || $password === '' || $nama === '' || $level === '') return false;
        } else {
            if ($username === '' || $nama === '' || $level === '') return false;
        }

        if (!in_array($level, $this->allowed_levels, true)) return false;
        if ($this->username_exists($username, $exclude_id)) return false;

        $payload = [
            'username'      => $username,
            'nama_lengkap'  => $nama,
            'level'         => $level,
        ];

        // Handle foto field
        if ($foto !== '') {
            $payload['foto'] = $foto;
        }

        if ($is_create) {
            $payload['password'] = password_hash($password, PASSWORD_BCRYPT);
        } else if ($password !== '') {
            $payload['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        return $payload;
    }

    public function get_by_role($role)
    {
        $this->db->where('level', $role);
        return $this->db->get('users')->result();
    }

}
