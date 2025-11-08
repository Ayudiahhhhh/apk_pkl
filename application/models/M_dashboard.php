<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dashboard extends CI_Model
{
    public function get_data($level = 'admin', $user_id = null)
    {
        // === DATA UMUM (TETAP DIPAKAI SEMUA ROLE) ===
        $jenis_total  = (int)$this->db->count_all('jenis_barang');
        $barang_total = (int)$this->db->count_all('barang');
        $row_stok     = $this->db->select('SUM(stok) AS total_stok', false)->get('barang')->row();
        $total_stok   = $row_stok && $row_stok->total_stok !== null ? (int)$row_stok->total_stok : 0;

        // === ADMIN: tampilkan semua data global ===
        if ($level === 'admin') {
            $users_total   = (int)$this->db->count_all('users');
            $levels        = ['admin','kepala_gudang','dropping','sales'];
            $users_by_lvl  = [];

            foreach ($levels as $lvl) {
                $users_by_lvl[$lvl] = (int)$this->db->where('level', $lvl)->from('users')->count_all_results();
            }

            // transaksi barang masuk & keluar (global)
            $masuk_tx      = (int)$this->db->count_all('barang_masuk');
            $row_masuk_sum = $this->db->select('SUM(jumlah_masuk) AS total_masuk', false)->get('barang_masuk')->row();
            $masuk_sum     = $row_masuk_sum && $row_masuk_sum->total_masuk !== null ? (int)$row_masuk_sum->total_masuk : 0;

            $keluar_tx      = (int)$this->db->count_all('barang_keluar');
            $row_keluar_sum = $this->db->select('SUM(jumlah_keluar) AS total_keluar', false)->get('barang_keluar')->row();
            $keluar_sum     = $row_keluar_sum && $row_keluar_sum->total_keluar !== null ? (int)$row_keluar_sum->total_keluar : 0;

            // data transaksi terbaru (global)
            $recent_masuk = $this->db
                ->select('m.tanggal_masuk AS tanggal, b.nama_barang, m.jumlah_masuk AS jumlah, u.username, "MASUK" AS jenis', false)
                ->from('barang_masuk m')
                ->join('barang b', 'b.barang_id = m.barang_id')
                ->join('users u', 'u.user_id = m.user_id', 'left')
                ->order_by('m.tanggal_masuk', 'DESC')
                ->limit(5)
                ->get()->result();

            $recent_keluar = $this->db
                ->select('k.tanggal_keluar AS tanggal, b.nama_barang, k.jumlah_keluar AS jumlah, u.username, "KELUAR" AS jenis', false)
                ->from('barang_keluar k')
                ->join('barang b', 'b.barang_id = k.barang_id')
                ->join('users u', 'u.user_id = k.user_id', 'left')
                ->order_by('k.tanggal_keluar', 'DESC')
                ->limit(5)
                ->get()->result();

            $recent = array_merge($recent_masuk, $recent_keluar);
            usort($recent, function($a, $b){
                return strtotime($b->tanggal ?? '1970-01-01') <=> strtotime($a->tanggal ?? '1970-01-01');
            });
            $recent = array_slice($recent, 0, 10);

            // grafik-grafik
            $grafik_users = [
                'labels' => ['Admin', 'Kepala Gudang', 'Dropping', 'Sales'],
                'values' => [
                    (int)($users_by_lvl['admin'] ?? 0),
                    (int)($users_by_lvl['kepala_gudang'] ?? 0),
                    (int)($users_by_lvl['dropping'] ?? 0),
                    (int)($users_by_lvl['sales'] ?? 0),
                ],
            ];

            $grafik_inventory = [
                'labels' => ['Jenis Produk', 'Total Produk', 'Total Stok'],
                'values' => [$jenis_total, $barang_total, $total_stok],
            ];

            $grafik_transaksi_counts = [
                'labels' => ['Transaksi Masuk', 'Transaksi Keluar'],
                'values' => [$masuk_tx, $keluar_tx],
            ];

            $grafik_transaksi_qty = [
                'labels' => ['Jumlah Masuk', 'Jumlah Keluar'],
                'values' => [$masuk_sum, $keluar_sum],
            ];

            // total tambahan
            $total_toko       = (int)$this->db->count_all('toko');
            $total_transaksi  = $masuk_tx + $keluar_tx;
            $total_item       = $barang_total;

            return [
                'users_total'  => $users_total,
                'users_by_lvl' => $users_by_lvl,
                'jenis_total'  => $jenis_total,
                'barang_total' => $barang_total,
                'total_stok'   => $total_stok,
                'total_toko'        => $total_toko,
                'total_transaksi'   => $total_transaksi,
                'total_item'        => $total_item,
                'masuk_tx'     => $masuk_tx,
                'masuk_sum'    => $masuk_sum,
                'keluar_tx'    => $keluar_tx,
                'keluar_sum'   => $keluar_sum,
                'recent'       => $recent,
                'charts'       => [
                    'users'          => $grafik_users,
                    'inventory'      => $grafik_inventory,
                    'tx_counts'      => $grafik_transaksi_counts,
                    'tx_quantities'  => $grafik_transaksi_qty,
                ],
            ];
        }

        // === USER BIASA (kepala_gudang, sales, dropping) ===
        $uid = (int)$user_id;
        if ($uid <= 0) {
            return ['error' => 'User tidak valid'];
        }

        // Filter berdasarkan user_id
        $masuk_tx = (int)$this->db->where('user_id', $uid)->from('barang_masuk')->count_all_results();
        $row_masuk_sum = $this->db->select('SUM(jumlah_masuk) AS total_masuk', false)->where('user_id', $uid)->get('barang_masuk')->row();
        $masuk_sum = $row_masuk_sum && $row_masuk_sum->total_masuk !== null ? (int)$row_masuk_sum->total_masuk : 0;

        $keluar_tx = (int)$this->db->where('user_id', $uid)->from('barang_keluar')->count_all_results();
        $row_keluar_sum = $this->db->select('SUM(jumlah_keluar) AS total_keluar', false)->where('user_id', $uid)->get('barang_keluar')->row();
        $keluar_sum = $row_keluar_sum && $row_keluar_sum->total_keluar !== null ? (int)$row_keluar_sum->total_keluar : 0;

        // Recent transaksi (user-specific)
        $recent_masuk = $this->db
            ->select('m.tanggal_masuk AS tanggal, b.nama_barang, m.jumlah_masuk AS jumlah, u.username, "MASUK" AS jenis', false)
            ->from('barang_masuk m')
            ->join('barang b', 'b.barang_id = m.barang_id')
            ->join('users u', 'u.user_id = m.user_id', 'left')
            ->where('m.user_id', $uid)
            ->order_by('m.tanggal_masuk', 'DESC')
            ->limit(5)
            ->get()->result();

        $recent_keluar = $this->db
            ->select('k.tanggal_keluar AS tanggal, b.nama_barang, k.jumlah_keluar AS jumlah, u.username, "KELUAR" AS jenis', false)
            ->from('barang_keluar k')
            ->join('barang b', 'b.barang_id = k.barang_id')
            ->join('users u', 'u.user_id = k.user_id', 'left')
            ->where('k.user_id', $uid)
            ->order_by('k.tanggal_keluar', 'DESC')
            ->limit(5)
            ->get()->result();

        $recent = array_merge($recent_masuk, $recent_keluar);
        usort($recent, function($a, $b){
            return strtotime($b->tanggal ?? '1970-01-01') <=> strtotime($a->tanggal ?? '1970-01-01');
        });
        $recent = array_slice($recent, 0, 10);

        // Hitung toko & item user
        $total_toko = (int)$this->db->where('user_id', $uid)->from('toko')->count_all_results();
        $total_transaksi = $masuk_tx + $keluar_tx;
        $row_distinct_barang = $this->db->query(
            'SELECT COUNT(DISTINCT barang_id) AS cnt FROM (
                SELECT barang_id FROM barang_masuk WHERE user_id = ?
                UNION ALL
                SELECT barang_id FROM barang_keluar WHERE user_id = ?
            ) t', [$uid, $uid]
        )->row();
        $total_item = $row_distinct_barang && $row_distinct_barang->cnt !== null ? (int)$row_distinct_barang->cnt : 0;

        // grafik user (kosong karena non-admin)
        $grafik_users = [
            'labels' => ['Admin', 'Kepala Gudang', 'Dropping', 'Sales'],
            'values' => [0, 0, 0, 0],
        ];

        $grafik_inventory = [
            'labels' => ['Jenis Produk', 'Total Produk', 'Total Stok'],
            'values' => [$jenis_total, $barang_total, $total_stok],
        ];

        $grafik_transaksi_counts = [
            'labels' => ['Transaksi Masuk', 'Transaksi Keluar'],
            'values' => [$masuk_tx, $keluar_tx],
        ];

        $grafik_transaksi_qty = [
            'labels' => ['Jumlah Masuk', 'Jumlah Keluar'],
            'values' => [$masuk_sum, $keluar_sum],
        ];

        return [
            'users_total'  => 0,
            'users_by_lvl' => [],
            'jenis_total'  => $jenis_total,
            'barang_total' => $barang_total,
            'total_stok'   => $total_stok,
            'total_toko'        => $total_toko,
            'total_transaksi'   => $total_transaksi,
            'total_item'        => $total_item,
            'masuk_tx'     => $masuk_tx,
            'masuk_sum'    => $masuk_sum,
            'keluar_tx'    => $keluar_tx,
            'keluar_sum'   => $keluar_sum,
            'recent'       => $recent,
            'charts'       => [
                'users'          => $grafik_users,
                'inventory'      => $grafik_inventory,
                'tx_counts'      => $grafik_transaksi_counts,
                'tx_quantities'  => $grafik_transaksi_qty,
            ],
        ];
    }
}
