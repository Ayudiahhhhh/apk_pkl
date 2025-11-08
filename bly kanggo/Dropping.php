<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Dropping
 * Area khusus role Dropping (dan Admin)
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Session $session
 */
class Dropping extends MY_Controller
{
    protected $allowed_roles = ['admin','dropping'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url']);
        $this->load->library(['session']);
        date_default_timezone_set('Asia/Jakarta');
    }

    // Daftar Produk (read-only) untuk Dropping
    public function barang()
    {
        // Load model barang bila belum
        $this->load->model('M_barang', 'm_barang');
        $data['title']  = 'Data Produk';
        $data['barang'] = $this->m_barang->get_barang_with_totals();
        $data['jenis']  = $this->m_barang->get_all_jenis();

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('features/barang', $data);
        $this->load->view('templates/v_footer');
    }

    public function dashboard()
    {
        $level   = $this->session->userdata('level');
        $user_id = (int)$this->session->userdata('user_id');
        
        // Debug: Log session info
        log_message('debug', "Dashboard Dropping - Level: $level, User ID: $user_id");

        // Total toko: untuk dropping, hitung toko milik user
        if ($level === 'dropping' && $user_id > 0) {
            // Hitung semua toko milik user ini
            $total_toko = (int)$this->db
                ->where('user_id', $user_id)
                ->from('toko')
                ->count_all_results();
            log_message('debug', "Dropping User $user_id - Total Toko: $total_toko");
        } else {
            $total_toko = (int)$this->db->count_all('toko');
            log_message('debug', "Admin - Total Toko: $total_toko");
        }

        // Total transaksi & item langsung dari barang_keluar (filter user untuk Dropping)
        if ($level === 'dropping' && $user_id > 0) {
            $total_transaksi = (int)$this->db->where('user_id', $user_id)->from('barang_keluar')->count_all_results();
            $row_sum = $this->db->select('COALESCE(SUM(jumlah_keluar),0) AS sum_qty', false)
                                ->where('user_id', $user_id)->get('barang_keluar')->row();
            $total_item = $row_sum ? (int)$row_sum->sum_qty : 0;
            
            // Debug: Log hasil query
            log_message('debug', "Dropping User $user_id - Transaksi: $total_transaksi, Item: $total_item");
        } else {
            $total_transaksi = (int)$this->db->count_all('barang_keluar');
            $row_sum = $this->db->select('COALESCE(SUM(jumlah_keluar),0) AS sum_qty', false)
                                ->get('barang_keluar')->row();
            $total_item = $row_sum ? (int)$row_sum->sum_qty : 0;
            
            // Debug: Log hasil query admin
            log_message('debug', "Admin - Total Transaksi: $total_transaksi, Total Item: $total_item");
        }

        // Per toko summary: hitung berdasarkan barang_keluar, filter untuk Dropping
        if ($level === 'dropping' && $user_id > 0) {
            // Untuk user dropping: tampilkan toko milik user dengan join ke transaksi
            $this->db->select('t.toko_id, t.nama_toko,
                               COUNT(k.keluar_id) AS total_transaksi,
                               COALESCE(SUM(k.jumlah_keluar),0) AS total_item', false)
                     ->from('toko t')
                     ->join('barang_keluar k', 'k.toko_id = t.toko_id AND k.user_id = ' . $user_id, 'left')
                     ->where('t.user_id', $user_id)
                     ->group_by('t.toko_id, t.nama_toko');
        } else {
            // Untuk admin: tampilkan semua toko dengan semua transaksi
            $this->db->select('t.toko_id, t.nama_toko,
                               COUNT(k.keluar_id) AS total_transaksi,
                               COALESCE(SUM(k.jumlah_keluar),0) AS total_item', false)
                     ->from('toko t')
                     ->join('barang_keluar k', 'k.toko_id = t.toko_id', 'left')
                     ->group_by('t.toko_id, t.nama_toko');
        }
        $per_toko = $this->db->get()->result();

        // Per user summary: hitung total toko dan transaksi per user (hanya untuk admin)
        $per_user = [];
        if ($level === 'admin') {
            $this->db->select('u.user_id, u.username, u.nama_lengkap,
                               COUNT(DISTINCT t.toko_id) AS total_toko,
                               COUNT(k.keluar_id) AS total_transaksi,
                               COALESCE(SUM(k.jumlah_keluar),0) AS total_item', false)
                     ->from('users u')
                     ->join('barang_keluar k', 'k.user_id = u.user_id', 'left')
                     ->join('toko t', 't.toko_id = k.toko_id', 'left')
                     ->where('u.level', 'dropping')
                     ->group_by('u.user_id, u.username, u.nama_lengkap')
                     ->order_by('u.username', 'ASC');
            $per_user = $this->db->get()->result();
        }

        $data = [
            'title'            => 'Dashboard Dropping',
            'total_toko'       => $total_toko,
            'total_transaksi'  => $total_transaksi,
            'total_item'       => $total_item,
            'per_toko'         => $per_toko,
            'per_user'         => $per_user,
            'current_level'    => $level,
        ];
        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('features/dashboard', $data);
        $this->load->view('templates/v_footer');
    }

    public function toko()
    {
        // Gunakan modul Toko sebagai manajemen toko untuk Dropping
        redirect('toko');
    }

    public function keluar()
    {
        // Gunakan modul Keluar untuk pengeluaran Dropping
        redirect('keluar');
    }

    public function barang_droping()
    {
        // Penamaan lama, arahkan ke Keluar
        redirect('keluar');
    }

    public function jenis_produk()
    {
        // Load model jenis untuk mendapatkan data
        $this->load->model('M_jenis', 'm_jenis');
        
        // Ambil semua data jenis produk (read-only untuk dropping)
        $data['jenis_barang'] = $this->m_jenis->get_all_jenis();
        $data['title'] = 'Jenis Produk';
        
        // Load views
        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('features/jenis_produk', $data);
        $this->load->view('templates/v_footer');
    }

    // Method debug sementara untuk melihat data
    public function debug()
    {
        $user_id = (int)$this->session->userdata('user_id');
        $level = $this->session->userdata('level');
        
        echo "<h3>Debug Dashboard Dropping</h3>";
        echo "<p><strong>User ID:</strong> $user_id</p>";
        echo "<p><strong>Level:</strong> $level</p>";
        
        // Cek total toko
        $total_toko_all = $this->db->count_all('toko');
        echo "<p><strong>Total Toko (All):</strong> $total_toko_all</p>";
        
        if ($user_id > 0) {
            $total_toko_user = $this->db->where('user_id', $user_id)->from('toko')->count_all_results();
            echo "<p><strong>Total Toko User $user_id:</strong> $total_toko_user</p>";
        }
        
        // Cek total transaksi
        $total_transaksi_all = $this->db->count_all('barang_keluar');
        echo "<p><strong>Total Transaksi (All):</strong> $total_transaksi_all</p>";
        
        if ($user_id > 0) {
            $total_transaksi_user = $this->db->where('user_id', $user_id)->from('barang_keluar')->count_all_results();
            echo "<p><strong>Total Transaksi User $user_id:</strong> $total_transaksi_user</p>";
        }
        
        // Tampilkan sample data toko
        echo "<h4>Sample Data Toko:</h4>";
        $toko = $this->db->limit(5)->get('toko')->result();
        echo "<pre>" . print_r($toko, true) . "</pre>";
        
        // Tampilkan sample data barang_keluar
        echo "<h4>Sample Data Barang Keluar:</h4>";
        $keluar = $this->db->limit(5)->get('barang_keluar')->result();
        echo "<pre>" . print_r($keluar, true) . "</pre>";
    }
}
