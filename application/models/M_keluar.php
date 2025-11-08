<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class M_keluar
 * Model untuk operasi pada tabel barang_keluar
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 */
class M_keluar extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('k.*, b.nama_barang, u.username, u.level AS user_level, t.nama_toko')
            ->from('barang_keluar k')
            ->join('barang b', 'b.barang_id = k.barang_id')
            ->join('users u', 'u.user_id = k.user_id', 'left')
            ->join('toko t', 't.toko_id = k.toko_id', 'left')
            ->order_by('k.keluar_id', 'DESC')
            ->get()->result();
    }

    public function get_filtered($bulan = null, $tahun = null, $user_id = null)
    {
        $this->db->select('k.*, b.nama_barang, u.username, u.level AS user_level, t.nama_toko')
                 ->from('barang_keluar k')
                 ->join('barang b', 'b.barang_id = k.barang_id')
                 ->join('users u', 'u.user_id = k.user_id', 'left')
                 ->join('toko t', 't.toko_id = k.toko_id', 'left');

        if (!empty($bulan)) {
            $this->db->where('MONTH(k.tanggal_keluar) =', (int)$bulan);
        }
        if (!empty($tahun)) {
            $this->db->where('YEAR(k.tanggal_keluar) =', (int)$tahun);
        }

        // Optional: filter by specific user (for role 'dropping')
        if (!empty($user_id)) {
            $this->db->where('k.user_id', (int)$user_id);
        }

        return $this->db->order_by('k.keluar_id', 'DESC')->get()->result();
    }

    public function get_by_id($keluar_id)
    {
        return $this->db->where('keluar_id', (int)$keluar_id)->get('barang_keluar')->row();
    }

    public function create($barang_id, $user_id, $jumlah_keluar, $tanggal_keluar = null, $keterangan = null, $toko_id = null)
    {
        $barang_id     = (int)$barang_id;
        $user_id       = (int)$user_id;
        $jumlah_keluar = (int)$jumlah_keluar;
        $toko_id       = $toko_id !== null ? (int)$toko_id : null;
        if ($barang_id <= 0 || $user_id <= 0 || $jumlah_keluar <= 0) return false;
        if (!$tanggal_keluar) $tanggal_keluar = date('Y-m-d H:i:s');

        // cek stok mencukupi
        $row = $this->db->select('stok')->where('barang_id', $barang_id)->get('barang')->row();
        if (!$row || (int)$row->stok < $jumlah_keluar) {
            return false;
        }

        $this->db->trans_begin();

        $this->db->insert('barang_keluar', [
            'barang_id'      => $barang_id,
            'user_id'        => $user_id,
            'jumlah_keluar'  => $jumlah_keluar,
            'tanggal_keluar' => $tanggal_keluar,
            'keterangan'     => $keterangan,
            'toko_id'        => $toko_id,
        ]);
        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return false;
        }

        // Update stok barang: -jumlah keluar
        $this->db->set('stok', 'stok - (' . (int)$jumlah_keluar . ')', false)
                 ->where('barang_id', $barang_id)
                 ->update('barang');
        if ($this->db->affected_rows() < 0) { // error
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    public function update($keluar_id, $barang_id, $user_id, $jumlah_keluar, $tanggal_keluar = null, $keterangan = null, $toko_id = null)
    {
        $keluar_id      = (int)$keluar_id;
        $barang_id_new  = (int)$barang_id;
        $user_id        = (int)$user_id;
        $jumlah_baru    = (int)$jumlah_keluar;
        $toko_id        = $toko_id !== null ? (int)$toko_id : null;
        if ($keluar_id <= 0 || $barang_id_new <= 0 || $user_id <= 0 || $jumlah_baru <= 0) return false;
        if (!$tanggal_keluar) $tanggal_keluar = date('Y-m-d H:i:s');

        $lama = $this->db->where('keluar_id', $keluar_id)->get('barang_keluar')->row();
        if (!$lama) return false;

        $this->db->trans_begin();

        $barang_id_lama = (int)$lama->barang_id;
        $jumlah_lama    = (int)$lama->jumlah_keluar;

        if ($barang_id_lama === $barang_id_new) {
            // Hanya ubah jumlah: hitung selisih
            $delta = $jumlah_baru - $jumlah_lama;
            if ($delta !== 0) {
                if ($delta > 0) {
                    // butuh mengurangi stok tambahan sebesar delta
                    $stok = $this->db->select('stok')->where('barang_id', $barang_id_new)->get('barang')->row();
                    if (!$stok || (int)$stok->stok < $delta) {
                        $this->db->trans_rollback();
                        return false;
                    }
                    $this->db->set('stok', 'stok - (' . $delta . ')', false)
                             ->where('barang_id', $barang_id_new)
                             ->update('barang');
                    if ($this->db->affected_rows() < 0) { $this->db->trans_rollback(); return false; }
                } else {
                    // delta negatif: kembalikan stok
                    $deltaPos = abs($delta);
                    $this->db->set('stok', 'stok + (' . $deltaPos . ')', false)
                             ->where('barang_id', $barang_id_new)
                             ->update('barang');
                    if ($this->db->affected_rows() < 0) { $this->db->trans_rollback(); return false; }
                }
            }
        } else {
            // Barang berubah: kembalikan stok ke barang lama, kurangi stok barang baru
            $this->db->set('stok', 'stok + (' . $jumlah_lama . ')', false)
                     ->where('barang_id', $barang_id_lama)
                     ->update('barang');
            if ($this->db->affected_rows() < 0) { $this->db->trans_rollback(); return false; }

            $stokBaru = $this->db->select('stok')->where('barang_id', $barang_id_new)->get('barang')->row();
            if (!$stokBaru || (int)$stokBaru->stok < $jumlah_baru) {
                $this->db->trans_rollback();
                return false;
            }
            $this->db->set('stok', 'stok - (' . $jumlah_baru . ')', false)
                     ->where('barang_id', $barang_id_new)
                     ->update('barang');
            if ($this->db->affected_rows() < 0) { $this->db->trans_rollback(); return false; }
        }

        // Update row utama
        $this->db->where('keluar_id', $keluar_id)
                 ->update('barang_keluar', [
                     'barang_id'      => $barang_id_new,
                     'user_id'        => $user_id,
                     'jumlah_keluar'  => $jumlah_baru,
                     'tanggal_keluar' => $tanggal_keluar,
                     'keterangan'     => $keterangan,
                     'toko_id'        => $toko_id,
                 ]);
        if ($this->db->affected_rows() < 0) { $this->db->trans_rollback(); return false; }

        $this->db->trans_commit();
        return true;
    }

    public function delete($keluar_id)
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

        // kembalikan stok karena data keluar dihapus
        $this->db->set('stok', 'stok + (' . (int)$row->jumlah_keluar . ')', false)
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
