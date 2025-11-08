<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class M_toko
 * Model referensi untuk tabel toko
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 */
class M_toko extends CI_Model
{
    public function get_all()
    {
        return $this->db->order_by('nama_toko', 'ASC')->get('toko')->result();
    }
    /**
     * Ambil daftar toko milik user tertentu
     */
    public function get_by_user($user_id)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return [];
        return $this->db->where('user_id', $user_id)
                        ->order_by('nama_toko', 'ASC')
                        ->get('toko')
                        ->result();
    }

    /**
     * Hitung jumlah toko milik user tertentu
     */
    public function count_by_user($user_id)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return 0;
        return $this->db->where('user_id', $user_id)->count_all_results('toko');
    }

    public function get_by_id($toko_id)
    {
        return $this->db->where('toko_id', (int)$toko_id)->get('toko')->row();
    }

    public function insert($data)
    {
        $nama = isset($data['nama_toko']) ? trim($data['nama_toko']) : '';
        $alamat_toko = isset($data['alamat_toko']) ? trim($data['alamat_toko']) : null;
        if ($nama === '') return false;

        $payload = [
            'nama_toko'   => $nama,
            'alamat_toko' => $alamat_toko,
        ];
        // Simpan user_id jika tersedia pada data (untuk kepemilikan toko per user)
        if (isset($data['user_id'])) {
            $payload['user_id'] = (int)$data['user_id'];
        }
        $this->db->insert('toko', $payload);
        return $this->db->affected_rows() > 0;
    }

    public function update($toko_id, $data)
    {
        $toko_id = (int)$toko_id;
        if ($toko_id <= 0) return false;

        $payload = [];
        if (isset($data['nama_toko']))  $payload['nama_toko']  = trim($data['nama_toko']);
        if (isset($data['alamat_toko']))$payload['alamat_toko']= trim($data['alamat_toko']);
        if (empty($payload)) return false;

        $this->db->where('toko_id', $toko_id)->update('toko', $payload);
        return $this->db->affected_rows() >= 0;

    }

    public function delete($toko_id)
    {
        $toko_id = (int)$toko_id;
        // Cek relasi ke tabel dropping
        if ($this->has_relations($toko_id)) {
            return false;
        }
        $this->db->where('toko_id', $toko_id)->delete('toko');
        return $this->db->affected_rows() > 0;

    }

    public function has_relations($toko_id)
    {
        $toko_id = (int)$toko_id;
        if ($this->db->table_exists('dropping')) {
            $q = $this->db->limit(1)->get_where('dropping', ['toko_id' => $toko_id]);
            if ($q->num_rows() > 0) return true; 
        }
        return false;
    }
}
