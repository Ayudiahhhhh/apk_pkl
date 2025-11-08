<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class M_masuk
 * Model untuk operasi pada tabel barang_masuk
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 */
class M_masuk extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('m.*, b.nama_barang, u.username, u.level AS user_level')
            ->from('barang_masuk m')
            ->join('barang b', 'b.barang_id = m.barang_id')
            ->join('users u', 'u.user_id = m.user_id', 'left')
            ->order_by('m.masuk_id', 'DESC')
            ->get()->result();
    }

    public function get_filtered($bulan = null, $tahun = null)
    {
        $this->db->select('m.*, b.nama_barang, u.username, u.level AS user_level')
                 ->from('barang_masuk m')
                 ->join('barang b', 'b.barang_id = m.barang_id')
                 ->join('users u', 'u.user_id = m.user_id', 'left');

        if (!empty($bulan)) {
            $this->db->where('MONTH(m.tanggal_masuk) =', (int)$bulan);
        }
        if (!empty($tahun)) {
            $this->db->where('YEAR(m.tanggal_masuk) =', (int)$tahun);
        }

        return $this->db->order_by('m.masuk_id', 'DESC')->get()->result();
    }

    public function get_by_id($masuk_id)
    {
        return $this->db->where('masuk_id', (int)$masuk_id)->get('barang_masuk')->row();
    }

    public function create($barang_id, $user_id, $jumlah_masuk, $tanggal_masuk = null, $keterangan = null)
    {
        $barang_id    = (int)$barang_id;
        $user_id      = (int)$user_id;
        $jumlah_masuk = (int)$jumlah_masuk;
        if ($barang_id <= 0 || $user_id <= 0 || $jumlah_masuk <= 0) return false;
        if (!$tanggal_masuk) $tanggal_masuk = date('Y-m-d H:i:s');

        $this->db->trans_begin();

        $this->db->insert('barang_masuk', [
            'barang_id'     => $barang_id,
            'user_id'       => $user_id,
            'jumlah_masuk'  => $jumlah_masuk,
            'tanggal_masuk' => $tanggal_masuk,
            'keterangan'    => $keterangan,
        ]);
        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return false;
        }

        // Update stok barang: +jumlah masuk
        $this->db->set('stok', 'stok + (' . (int)$jumlah_masuk . ')', false)
                 ->where('barang_id', $barang_id)
                 ->update('barang');
        if ($this->db->affected_rows() < 0) { // error
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    public function update($masuk_id, $barang_id, $user_id, $jumlah_masuk, $tanggal_masuk = null, $keterangan = null)
    {
        $masuk_id     = (int)$masuk_id;
        $barang_id    = (int)$barang_id;
        $user_id      = (int)$user_id;
        $jumlah_masuk = (int)$jumlah_masuk;
        if ($masuk_id <= 0 || $barang_id <= 0 || $user_id <= 0 || $jumlah_masuk <= 0) return false;
        if (!$tanggal_masuk) $tanggal_masuk = date('Y-m-d H:i:s');

        // Get old data for stock adjustment
        $old_data = $this->db->where('masuk_id', $masuk_id)->get('barang_masuk')->row();
        if (!$old_data) return false;

        $this->db->trans_begin();

        // Update barang_masuk record
        $this->db->where('masuk_id', $masuk_id)->update('barang_masuk', [
            'barang_id'     => $barang_id,
            'user_id'       => $user_id,
            'jumlah_masuk'  => $jumlah_masuk,
            'tanggal_masuk' => $tanggal_masuk,
            'keterangan'    => $keterangan,
        ]);
        if ($this->db->affected_rows() < 0) {
            $this->db->trans_rollback();
            return false;
        }

        // Adjust stock: revert old stock first, then add new stock
        if ((int)$old_data->barang_id === $barang_id) {
            // Same product: adjust difference
            $diff = $jumlah_masuk - (int)$old_data->jumlah_masuk;
            if ($diff !== 0) {
                $this->db->set('stok', 'stok + (' . $diff . ')', false)
                         ->where('barang_id', $barang_id)
                         ->update('barang');
            }
        } else {
            // Different product: revert old stock and add new stock
            // Revert old stock
            $this->db->set('stok', 'stok - (' . (int)$old_data->jumlah_masuk . ')', false)
                     ->where('barang_id', (int)$old_data->barang_id)
                     ->update('barang');
            
            // Add new stock
            $this->db->set('stok', 'stok + (' . $jumlah_masuk . ')', false)
                     ->where('barang_id', $barang_id)
                     ->update('barang');
        }

        $this->db->trans_commit();
        return true;
    }

    public function delete($masuk_id)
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

        // rollback stok karena data masuk dihapus
        $this->db->set('stok', 'stok - (' . (int)$row->jumlah_masuk . ')', false)
                 ->where('barang_id', (int)$row->barang_id)
                 ->update('barang');
        if ($this->db->affected_rows() < 0) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }
}
