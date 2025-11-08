<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class M_sales
 * Model untuk operasi sales menggunakan tabel barang_keluar yang sudah ada
 * Sales menggunakan alur yang sama dengan sistem keluar barang
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 */
class M_sales extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('k.*, b.nama_barang, u.username, u.level AS user_level, t.nama_toko')
            ->from('barang_keluar k')
            ->join('barang b', 'b.barang_id = k.barang_id', 'left')
            ->join('users u', 'u.user_id = k.user_id', 'left')
            ->join('toko t', 't.toko_id = k.toko_id', 'left')
            ->where('u.level', 'sales')
            ->order_by('k.keluar_id', 'DESC')
            ->get()->result();
    }

    public function get_by_user($user_id)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return [];
        
        return $this->db
            ->select('k.*, b.nama_barang, u.username, u.level AS user_level, t.nama_toko')
            ->from('barang_keluar k')
            ->join('barang b', 'b.barang_id = k.barang_id', 'left')
            ->join('users u', 'u.user_id = k.user_id', 'left')
            ->join('toko t', 't.toko_id = k.toko_id', 'left')
            ->where('k.user_id', $user_id)
            ->where('t.user_id', $user_id) // Pastikan toko juga milik user yang sama
            ->order_by('k.keluar_id', 'DESC')
            ->get()->result();
    }

    public function get_by_id($keluar_id)
    {
        return $this->db->where('keluar_id', (int)$keluar_id)->get('barang_keluar')->row();
    }

    public function create($barang_id, $toko_id, $user_id, $jumlah, $tanggal = null, $keterangan = null)
    {
        $barang_id = (int)$barang_id;
        $toko_id = (int)$toko_id;
        $user_id = (int)$user_id;
        $jumlah = (int)$jumlah;
        
        if ($barang_id <= 0 || $toko_id <= 0 || $user_id <= 0 || $jumlah <= 0) {
            return false;
        }
        
        if (!$tanggal) {
            $tanggal = date('Y-m-d H:i:s');
        }

        $data = [
            'barang_id' => $barang_id,
            'toko_id' => $toko_id,
            'user_id' => $user_id,
            'jumlah_keluar' => $jumlah,
            'tanggal_keluar' => $tanggal,
            'keterangan' => $keterangan
        ];

        $this->db->insert('barang_keluar', $data);
        return $this->db->affected_rows() > 0;
    }

    public function update($keluar_id, $barang_id, $toko_id, $user_id, $jumlah, $tanggal = null, $keterangan = null)
    {
        $keluar_id = (int)$keluar_id;
        $barang_id = (int)$barang_id;
        $toko_id = (int)$toko_id;
        $user_id = (int)$user_id;
        $jumlah = (int)$jumlah;
        
        if ($keluar_id <= 0 || $barang_id <= 0 || $toko_id <= 0 || $user_id <= 0 || $jumlah <= 0) {
            return false;
        }
        
        if (!$tanggal) {
            $tanggal = date('Y-m-d H:i:s');
        }

        $data = [
            'barang_id' => $barang_id,
            'toko_id' => $toko_id,
            'user_id' => $user_id,
            'jumlah_keluar' => $jumlah,
            'tanggal_keluar' => $tanggal,
            'keterangan' => $keterangan
        ];

        $this->db->where('keluar_id', $keluar_id)->update('barang_keluar', $data);
        return $this->db->affected_rows() >= 0;
    }

    public function delete($keluar_id)
    {
        $keluar_id = (int)$keluar_id;
        if ($keluar_id <= 0) return false;

        $this->db->where('keluar_id', $keluar_id)->delete('barang_keluar');
        return $this->db->affected_rows() > 0;
    }

    // Dashboard statistics methods
    public function total_transaksi()
    {
        return $this->db
            ->from('barang_keluar k')
            ->join('users u', 'u.user_id = k.user_id')
            ->where('u.level', 'sales')
            ->count_all_results();
    }

    public function total_item_sales()
    {
        $result = $this->db
            ->select_sum('k.jumlah_keluar')
            ->from('barang_keluar k')
            ->join('users u', 'u.user_id = k.user_id')
            ->where('u.level', 'sales')
            ->get()->row();
        return $result ? (int)$result->jumlah_keluar : 0;
    }

    public function sum_per_toko($limit = 10)
    {
        return $this->db
            ->select('t.nama_toko, COUNT(k.keluar_id) as total_transaksi, SUM(k.jumlah_keluar) as total_item')
            ->from('barang_keluar k')
            ->join('toko t', 't.toko_id = k.toko_id')
            ->join('users u', 'u.user_id = k.user_id')
            ->where('u.level', 'sales')
            ->group_by('k.toko_id')
            ->order_by('total_transaksi', 'DESC')
            ->limit($limit)
            ->get()->result();
    }

    // Dashboard statistics methods by user
    public function total_transaksi_by_user($user_id)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return 0;
        
        return $this->db
            ->from('barang_keluar k')
            ->join('toko t', 't.toko_id = k.toko_id')
            ->where('k.user_id', $user_id)
            ->where('t.user_id', $user_id) // Pastikan toko juga milik user yang sama
            ->count_all_results();
    }

    public function total_item_sales_by_user($user_id)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return 0;
        
        $result = $this->db
            ->select_sum('k.jumlah_keluar')
            ->from('barang_keluar k')
            ->join('toko t', 't.toko_id = k.toko_id')
            ->where('k.user_id', $user_id)
            ->where('t.user_id', $user_id) // Pastikan toko juga milik user yang sama
            ->get()->row();
        return $result ? (int)$result->jumlah_keluar : 0;
    }

    public function sum_per_toko_by_user($user_id, $limit = 10)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return [];
        
        return $this->db
            ->select('t.nama_toko, COUNT(k.keluar_id) as total_transaksi, SUM(k.jumlah_keluar) as total_item')
            ->from('barang_keluar k')
            ->join('toko t', 't.toko_id = k.toko_id')
            ->where('k.user_id', $user_id)
            ->where('t.user_id', $user_id) // Pastikan toko juga milik user yang sama
            ->group_by('k.toko_id')
            ->order_by('total_transaksi', 'DESC')
            ->limit($limit)
            ->get()->result();
    }

    public function get_filtered($bulan = null, $tahun = null, $user_id = null)
    {
        $this->db->select('k.*, b.nama_barang, u.username, u.level AS user_level, t.nama_toko')
                 ->from('barang_keluar k')
                 ->join('barang b', 'b.barang_id = k.barang_id', 'left')
                 ->join('users u', 'u.user_id = k.user_id', 'left')
                 ->join('toko t', 't.toko_id = k.toko_id', 'left')
                 ->where('u.level', 'sales');

        if (!empty($bulan)) {
            $this->db->where('MONTH(k.tanggal_keluar) =', (int)$bulan);
        }
        if (!empty($tahun)) {
            $this->db->where('YEAR(k.tanggal_keluar) =', (int)$tahun);
        }
        if (!empty($user_id)) {
            $this->db->where('k.user_id', (int)$user_id);
        }

        return $this->db->order_by('k.keluar_id', 'DESC')->get()->result();
    }
}
