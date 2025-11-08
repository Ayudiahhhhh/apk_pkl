<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model M_barang
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 */
class M_barang extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // ==========================
    // BARANG (CRUD)
    // ==========================

    public function get_barang_with_totals()
    {
        // Ambil barang beserta total masuk dan keluar per barang
        // Menggunakan subquery untuk performa yang baik dan query tetap sederhana
        $sql = "
            SELECT b.*, j.nama_jenis,
                   IFNULL(m.total_masuk, 0) AS total_masuk,
                   IFNULL(k.total_keluar, 0) AS total_keluar
            FROM barang b
            LEFT JOIN jenis_barang j ON j.jenis_id = b.jenis_id
            LEFT JOIN (
                SELECT barang_id, SUM(jumlah_masuk) AS total_masuk
                FROM barang_masuk
                GROUP BY barang_id
            ) m ON m.barang_id = b.barang_id
            LEFT JOIN (
                SELECT barang_id, SUM(jumlah_keluar) AS total_keluar
                FROM barang_keluar
                GROUP BY barang_id
            ) k ON k.barang_id = b.barang_id
            ORDER BY b.barang_id DESC
        ";
        return $this->db->query($sql)->result();
    }

    // New method for filtered data based on user
    public function get_barang_with_totals_filtered($user_id = null, $is_admin = false)
    {
        // If user is admin or no user_id provided, show all data
        if ($is_admin || $user_id === null) {
            // Ambil barang beserta total masuk dan keluar per barang
            // Menggunakan subquery untuk performa yang baik dan query tetap sederhana
            $sql = "
                SELECT b.*, j.nama_jenis,
                       IFNULL(m.total_masuk, 0) AS total_masuk,
                       IFNULL(k.total_keluar, 0) AS total_keluar
                FROM barang b
                LEFT JOIN jenis_barang j ON j.jenis_id = b.jenis_id
                LEFT JOIN (
                    SELECT barang_id, SUM(jumlah_masuk) AS total_masuk
                    FROM barang_masuk
                    GROUP BY barang_id
                ) m ON m.barang_id = b.barang_id
                LEFT JOIN (
                    SELECT barang_id, SUM(jumlah_keluar) AS total_keluar
                    FROM barang_keluar
                    GROUP BY barang_id
                ) k ON k.barang_id = b.barang_id
                ORDER BY b.barang_id DESC
            ";
            return $this->db->query($sql)->result();
        } else {
            // For non-admin users, filter by user_id
            $user_id = (int)$user_id;
            $sql = "
                SELECT b.*, j.nama_jenis,
                       IFNULL(m.total_masuk, 0) AS total_masuk,
                       IFNULL(k.total_keluar, 0) AS total_keluar
                FROM barang b
                LEFT JOIN jenis_barang j ON j.jenis_id = b.jenis_id
                LEFT JOIN (
                    SELECT bm.barang_id, SUM(bm.jumlah_masuk) AS total_masuk
                    FROM barang_masuk bm
                    WHERE bm.user_id = ?
                    GROUP BY bm.barang_id
                ) m ON m.barang_id = b.barang_id
                LEFT JOIN (
                    SELECT bk.barang_id, SUM(bk.jumlah_keluar) AS total_keluar
                    FROM barang_keluar bk
                    WHERE bk.user_id = ?
                    GROUP BY bk.barang_id
                ) k ON k.barang_id = b.barang_id
                ORDER BY b.barang_id DESC
            ";
            return $this->db->query($sql, [$user_id, $user_id])->result();
        }
    }

    public function get_all_barang()
    {
        return $this->db
            ->select('b.*, j.nama_jenis')
            ->from('barang b')
            ->join('jenis_barang j', 'j.jenis_id = b.jenis_id', 'left')
            ->order_by('b.barang_id', 'DESC')
            ->get()->result();
    }

    // New method for filtered data based on user
    public function get_all_barang_filtered($user_id = null, $is_admin = false)
    {
        // If user is admin or no user_id provided, show all data
        if ($is_admin || $user_id === null) {
            return $this->db
                ->select('b.*, j.nama_jenis')
                ->from('barang b')
                ->join('jenis_barang j', 'j.jenis_id = b.jenis_id', 'left')
                ->order_by('b.barang_id', 'DESC')
                ->get()->result();
        } else {
            // For non-admin users, only show barang they have transacted with
            $user_id = (int)$user_id;
            $sql = "
                SELECT DISTINCT b.*, j.nama_jenis
                FROM barang b
                LEFT JOIN jenis_barang j ON j.jenis_id = b.jenis_id
                WHERE b.barang_id IN (
                    SELECT DISTINCT barang_id FROM barang_masuk WHERE user_id = ?
                    UNION
                    SELECT DISTINCT barang_id FROM barang_keluar WHERE user_id = ?
                )
                ORDER BY b.barang_id DESC
            ";
            return $this->db->query($sql, [$user_id, $user_id])->result();
        }
    }

    public function get_barang($barang_id)
    {
        return $this->db
            ->select('b.*, j.nama_jenis')
            ->from('barang b')
            ->join('jenis_barang j', 'j.jenis_id = b.jenis_id', 'left')
            ->where('b.barang_id', (int)$barang_id)
            ->get()->row();
    }

    public function insert_barang(array $data)
    {
        $this->db->insert('barang', $data);
        if ($this->db->affected_rows() > 0) {
            return (int)$this->db->insert_id();
        }
        return 0;
    }

    public function update_barang($barang_id, array $data)
    {
        $this->db->where('barang_id', (int)$barang_id)->update('barang', $data);
        // affected_rows() bisa 0 bila data tidak berubah, anggap sukses
        return $this->db->affected_rows() >= 0;
    }

    public function delete_barang($barang_id)
    {
        $this->db->where('barang_id', (int)$barang_id)->delete('barang');
        return $this->db->affected_rows() > 0;
    }

    // ==========================
    // UTILITAS STOK
    // ==========================

    public function adjust_stock($barang_id, $delta)
    {
        $barang_id = (int)$barang_id;
        $delta     = (int)$delta;
        if ($barang_id <= 0 || $delta === 0) return false;

        $this->db->set('stok', 'stok + (' . $delta . ')', false)
            ->where('barang_id', $barang_id)
            ->update('barang');

        return $this->db->affected_rows() >= 0;
    }

    public function get_stock($barang_id)
    {
        $row = $this->db->select('stok')->where('barang_id', (int)$barang_id)->get('barang')->row();
        return $row ? (int)$row->stok : null;
    }

    // ==========================
    // JENIS BARANG (Dropdown/Referensi)
    // ==========================

    public function get_all_jenis()
    {
        return $this->db->order_by('nama_jenis', 'ASC')->get('jenis_barang')->result();
    }

    // ==========================
    // BARANG MASUK
    // ==========================

    public function list_masuk()
    {
        return $this->db
            ->select('m.*, b.nama_barang, u.username')
            ->from('barang_masuk m')
            ->join('barang b', 'b.barang_id = m.barang_id')
            ->join('users u', 'u.user_id = m.user_id', 'left')
            ->order_by('m.masuk_id', 'DESC')
            ->get()->result();
    }

    // New method for filtered data based on user
    public function list_masuk_filtered($user_id = null, $is_admin = false)
    {
        $this->db->select('m.*, b.nama_barang, u.username')
                 ->from('barang_masuk m')
                 ->join('barang b', 'b.barang_id = m.barang_id')
                 ->join('users u', 'u.user_id = m.user_id', 'left')
                 ->order_by('m.masuk_id', 'DESC');
        
        // If user is not admin and user_id is provided, filter by user
        if (!$is_admin && $user_id !== null) {
            $this->db->where('m.user_id', (int)$user_id);
        }
        
        return $this->db->get()->result();
    }

    public function get_masuk($masuk_id)
    {
        return $this->db->where('masuk_id', (int)$masuk_id)->get('barang_masuk')->row();
    }

    public function create_masuk($barang_id, $user_id, $jumlah_masuk, $tanggal_masuk = null)
    {
        $barang_id    = (int)$barang_id;
        $user_id      = (int)$user_id;
        $jumlah_masuk = (int)$jumlah_masuk;
        if ($jumlah_masuk <= 0) return false;

        if (!$tanggal_masuk) $tanggal_masuk = date('Y-m-d H:i:s');

        $this->db->trans_begin();

        $this->db->insert('barang_masuk', [
            'barang_id'     => $barang_id,
            'user_id'       => $user_id,
            'jumlah_masuk'  => $jumlah_masuk,
            'tanggal_masuk' => $tanggal_masuk,
        ]);
        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return false;
        }

        if (!$this->adjust_stock($barang_id, +$jumlah_masuk)) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    public function delete_masuk($masuk_id)
    {
        $masuk_id = (int)$masuk_id;
        $row = $this->db->where('masuk_id', $masuk_id)->get('barang_masuk')->row();
        if (!$row) return false;

        $this->db->trans_begin();

        $this->db->where('masuk_id', $masuk_id)->delete('barang_masuk');
        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return false;
        }

        // Karena data masuk dibatalkan, kurangi stok kembali
        if (!$this->adjust_stock($row->barang_id, -$row->jumlah_masuk)) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    // ==========================
    // BARANG KELUAR
    // ==========================

    public function list_keluar()
    {
        return $this->db
            ->select('k.*, b.nama_barang, u.username')
            ->from('barang_keluar k')
            ->join('barang b', 'b.barang_id = k.barang_id')
            ->join('users u', 'u.user_id = k.user_id', 'left')
            ->order_by('k.keluar_id', 'DESC')
            ->get()->result();
    }

    // New method for filtered data based on user
    public function list_keluar_filtered($user_id = null, $is_admin = false)
    {
        $this->db->select('k.*, b.nama_barang, u.username')
                 ->from('barang_keluar k')
                 ->join('barang b', 'b.barang_id = k.barang_id')
                 ->join('users u', 'u.user_id = k.user_id', 'left')
                 ->order_by('k.keluar_id', 'DESC');
        
        // If user is not admin and user_id is provided, filter by user
        if (!$is_admin && $user_id !== null) {
            $this->db->where('k.user_id', (int)$user_id);
        }
        
        return $this->db->get()->result();
    }

    public function get_keluar($keluar_id)
    {
        return $this->db->where('keluar_id', (int)$keluar_id)->get('barang_keluar')->row();
    }

    public function create_keluar($barang_id, $user_id, $jumlah_keluar, $tanggal_keluar = null)
    {
        $barang_id     = (int)$barang_id;
        $user_id       = (int)$user_id;
        $jumlah_keluar = (int)$jumlah_keluar;
        if ($jumlah_keluar <= 0) return false;

        if (!$tanggal_keluar) $tanggal_keluar = date('Y-m-d H:i:s');

        // Cek stok cukup
        $stok = $this->get_stock($barang_id);
        if ($stok === null || $stok < $jumlah_keluar) {
            return false;
        }

        $this->db->trans_begin();

        $this->db->insert('barang_keluar', [
            'barang_id'      => $barang_id,
            'user_id'        => $user_id,
            'jumlah_keluar'  => $jumlah_keluar,
            'tanggal_keluar' => $tanggal_keluar,
        ]);
        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return false;
        }

        if (!$this->adjust_stock($barang_id, -$jumlah_keluar)) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    public function delete_keluar($keluar_id)
    {
        $keluar_id = (int)$keluar_id;
        $row = $this->db->where('keluar_id', $keluar_id)->get('barang_keluar')->row();
        if (!$row) return false;

        $this->db->trans_begin();

        $this->db->where('keluar_id', $keluar_id)->delete('barang_keluar');
        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return false;
        }

        // Karena data keluar dibatalkan, kembalikan stok
        if (!$this->adjust_stock($row->barang_id, +$row->jumlah_keluar)) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }
}