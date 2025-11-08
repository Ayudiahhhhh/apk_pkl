<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kepala_gudang extends CI_Model
{
    public function get_all_users()
{
    return $this->db->get('users')->result();
}

    public function stok()
    {
        $this->db->select_sum('stok');
    $query = $this->db->get('barang')->row();
    return $query ? $query->stok : 0;
    }

   public function total_masuk()
{
    $this->db->select_sum('jumlah_masuk');
    $query = $this->db->get('barang_masuk')->row();
    return $query ? $query->jumlah_masuk : 0;
}


    public function total_keluar()
{
    $this->db->select_sum('jumlah_keluar');
    $query = $this->db->get('barang_keluar')->row();
    return $query ? $query->jumlah_keluar : 0;
}

    public function total_stok()
    {
        $this->db->select_sum('stok');
        $query = $this->db->get('barang')->row();
        return $query ? $query->stok : 0;
    }

    public function stok_minimum($limit = 10)
    {
        return $this->db->where('stok <', 10)
                        ->order_by('stok', 'ASC')
                        ->limit($limit)
                        ->get('barang')
                        ->result();
    }

    public function get_barang_dashboard()
{
    $query = "
        SELECT 
            b.nama_barang,
            b.stok AS stok,
            IFNULL(SUM(bm.jumlah_masuk),0) AS total_masuk,
            IFNULL(SUM(bk.jumlah_keluar),0) AS total_keluar
        FROM barang b
        LEFT JOIN barang_masuk bm ON bm.barang_id = b.barang_id
        LEFT JOIN barang_keluar bk ON bk.barang_id = b.barang_id
        GROUP BY b.barang_id, b.nama_barang, b.stok
        ORDER BY b.nama_barang ASC
    ";
    return $this->db->query($query)->result();
}


    public function get_all_barang()
    {
        $this->db->select('barang.*, jenis_barang.nama_jenis');
        $this->db->from('barang');
        $this->db->join('jenis_barang', 'jenis_barang.jenis_id = barang.jenis_id', 'left');
        return $this->db->get()->result();
    }

    public function get_all_jenis()
    {
        return $this->db->get('jenis_barang')->result();
    }

    public function laporan_gabungan()
    {
        $query = "
            SELECT bm.tanggal_masuk AS tanggal, b.nama_barang, bm.jumlah_masuk AS jumlah, 'MASUK' AS tipe 
            FROM barang_masuk bm
            JOIN barang b ON b.barang_id = bm.barang_id
            UNION ALL
            SELECT bk.tanggal_keluar AS tanggal, b.nama_barang, bk.jumlah_keluar AS jumlah, 'KELUAR' AS tipe 
            FROM barang_keluar bk
            JOIN barang b ON b.barang_id = bk.barang_id
            ORDER BY tanggal DESC
        ";
        return $this->db->query($query)->result();
    }

    public function get_all_masuk()
{
    $this->db->select('m.masuk_id, m.barang_id, m.user_id, m.jumlah_masuk, m.tanggal_masuk, 
                       b.nama_barang, u.username');
    $this->db->from('barang_masuk m');
    $this->db->join('barang b', 'm.barang_id = b.barang_id', 'left');
    $this->db->join('users u', 'm.user_id = u.user_id', 'left');
    $this->db->order_by('m.masuk_id', 'DESC');
    return $this->db->get()->result();
}


    public function insert_masuk($data)
    {
        return $this->db->insert('barang_masuk', $data);
    }

    // ✅ Barang Keluar
    public function get_all_keluar()
    {
        $this->db->select('bk.*, b.nama_barang, u.nama_lengkap');
        $this->db->from('barang_keluar bk');
        $this->db->join('barang b', 'b.barang_id = bk.barang_id');
        $this->db->join('users u', 'u.user_id = bk.user_id');
        return $this->db->get()->result();
    }

    public function insert_keluar($data)
    {
        return $this->db->insert('barang_keluar', $data);
    }

   public function insert_barang($data)
{
    return $this->db->insert('barang', $data);
}

public function update_barang($id,$data)
{
    return $this->db->where('barang_id',$id)->update('barang',$data);
}

public function delete_barang($id)
{
    return $this->db->where('barang_id',$id)->delete('barang');
}
}