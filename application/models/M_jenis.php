<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class M_jenis
 * @property CI_DB_driver|CI_DB_query_builder $db
 */
class M_jenis extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        // Pastikan database tersedia untuk $this->db
        $this->load->database();
    }

    public function get_all_jenis()
    {
        return $this->db->get('jenis_barang')->result();
    }

    public function get_by_id($jenis_id)
    {
        return $this->db->where('jenis_id', (int)$jenis_id)->get('jenis_barang')->row();
    }

    public function insert($data)
    {
        return $this->db->insert('jenis_barang', $data);
    }

    public function update($jenis_id, $data)
    {
        $this->db->where('jenis_id', (int)$jenis_id)->update('jenis_barang', $data);
        return $this->db->affected_rows() >= 0;
    }

    public function delete($jenis_id)
    {
        $jenis_id = (int)$jenis_id;
        // Cek relasi agar tidak memicu error FK (barang.jenis_id -> jenis_barang.jenis_id)
        if ($this->has_relations($jenis_id)) {
            return false;
        }

        $this->db->where('jenis_id', $jenis_id)->delete('jenis_barang');
        return $this->db->affected_rows() > 0;
    }

    /**
     * Cek apakah jenis dipakai pada tabel barang
     */
    public function has_relations($jenis_id)
    {
        $jenis_id = (int)$jenis_id;
        $q = $this->db->limit(1)->get_where('barang', ['jenis_id' => $jenis_id]);
        return $q->num_rows() > 0;
    }
}
