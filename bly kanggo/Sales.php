<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Sales
 * Area khusus role Sales (dan Admin)
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Session $session
 */
class Sales extends MY_Controller
{
    protected $allowed_roles = ['admin','sales'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url','form']);
        $this->load->library(['session']);

        // Models
        $this->load->model('M_sales', 'm_sales');
        $this->load->model('M_barang', 'm_barang');
        $this->load->model('M_toko', 'm_toko');
        $this->load->model('M_user', 'm_user');
        $this->load->model('M_jenis', 'm_jenis');

        date_default_timezone_set('Asia/Jakarta');
    }

    // Data Produk (read-only) untuk Sales
    public function barang()
    {
        $data['title']  = 'Data Produk';
        $data['barang'] = $this->m_barang->get_barang_with_totals();
        $data['jenis']  = $this->m_barang->get_all_jenis();

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('sales/barang', $data);
        $this->load->view('templates/v_footer');
    }

    // Redirect default ke dashboard
    public function index()
    {
        redirect('sales/dashboard');
    }

    // Dashboard sales
    public function dashboard()
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            $this->session->set_flashdata('error', 'Session expired. Silakan login kembali.');
            redirect('auth/login');
            return;
        }

        $data['title']           = 'Dashboard Sales';
        // Hanya hitung toko milik sales yang sedang login
        $data['total_toko']      = $this->m_toko->count_by_user($user_id);
        // Hanya hitung transaksi dan item milik sales yang sedang login
        $data['total_transaksi'] = $this->m_sales->total_transaksi_by_user($user_id);
        $data['total_item']      = $this->m_sales->total_item_sales_by_user($user_id);
        $data['per_toko']        = $this->m_sales->sum_per_toko_by_user($user_id, 10);

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('sales/dashboard', $data);
        $this->load->view('templates/v_footer');
    }

    // Jenis Produk (View Only for Sales)
    public function jenis_produk()
    {
        $data['title'] = 'Jenis Produk';
        $data['jenis_barang'] = $this->m_jenis->get_all_jenis();

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('sales/jenis_produk', $data);
        $this->load->view('templates/v_footer');
    }

    // List Toko Sales
    public function toko()
    {
        $data['title'] = 'Data Toko Sales';
        // Hanya tampilkan toko yang diinput oleh sales yang sedang login
        $user_id = $this->session->userdata('user_id');
        $data['toko']  = $this->m_toko->get_by_user($user_id);

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('sales/toko', $data);
        $this->load->view('templates/v_footer');
    }

    // Tambah Toko Sales
    public function create_toko_sales()
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            $this->session->set_flashdata('error', 'Session expired. Silakan login kembali.');
            redirect('sales/toko');
            return;
        }

        $data = [
            'nama_toko'   => $this->input->post('nama_toko'),
            'alamat_toko' => $this->input->post('alamat'),
            'user_id'     => $user_id  // Simpan user_id sales yang menginput
        ];

        $ok = $this->m_toko->insert($data);
        $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Toko Sales berhasil ditambahkan' : 'Gagal menambahkan Toko Sales');
        redirect('sales/toko');
    }

    // Update Toko Sales
    public function update_toko_sales($id)
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            $this->session->set_flashdata('error', 'Session expired. Silakan login kembali.');
            redirect('sales/toko');
            return;
        }

        // Cek apakah toko ini milik user yang sedang login
        $toko = $this->m_toko->get_by_id($id);
        if (!$toko || $toko->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk mengubah toko ini.');
            redirect('sales/toko');
            return;
        }

        $data = [
            'nama_toko'   => $this->input->post('nama_toko'),
            'alamat_toko' => $this->input->post('alamat')
        ];

        $ok = $this->m_toko->update($id, $data);
        $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Toko Sales berhasil diperbarui' : 'Gagal memperbarui Toko Sales');
        redirect('sales/toko');
    }

    // Delete Toko Sales
    public function delete_toko_sales($id)
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            $this->session->set_flashdata('error', 'Session expired. Silakan login kembali.');
            redirect('sales/toko');
            return;
        }

        // Cek apakah toko ini milik user yang sedang login
        $toko = $this->m_toko->get_by_id($id);
        if (!$toko || $toko->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk menghapus toko ini.');
            redirect('sales/toko');
            return;
        }

        $ok = $this->m_toko->delete($id);
        $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Toko Sales berhasil dihapus' : 'Gagal menghapus Toko Sales');
        redirect('sales/toko');
    }

    // Pengeluaran Sales (seperti dropping)
    public function pengeluaran()
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            $this->session->set_flashdata('error', 'Session expired. Silakan login kembali.');
            redirect('auth/login');
            return;
        }

        $data['title']       = 'Pengeluaran Sales';
        // Hanya tampilkan data pengeluaran milik user yang sedang login
        $data['list_pengeluaran'] = $this->m_sales->get_by_user($user_id);
        $data['barang']      = $this->m_barang->get_all_barang();
        $data['toko']        = $this->m_toko->get_by_user($user_id);
        $data['users']       = $this->m_user->get_all();

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('sales/pengeluaran', $data);
        $this->load->view('templates/v_footer');
    }

    // Keluar method - redirect to keluar module (similar to dropping)
    public function keluar()
    {
        // Gunakan modul Keluar untuk pengeluaran Sales
        redirect('keluar');
    }

    // CRUD Sales Barang
    public function create()
    {
        $barang_id  = (int)$this->input->post('barang_id');
        $toko_id    = (int)$this->input->post('toko_id');
        $user_id    = $this->session->userdata('user_id') ?: 1; // ambil dari session atau default
        $jumlah     = (int)$this->input->post('jumlah');
        $tanggal    = $this->input->post('tanggal');
        $keterangan = $this->input->post('keterangan');

        if ($barang_id <= 0 || $toko_id <= 0 || $user_id <= 0 || $jumlah <= 0) {
            $this->session->set_flashdata('error', 'Data tidak lengkap/valid');
            return redirect('sales/sales');
        }

        $ok = $this->m_sales->create($barang_id, $toko_id, $user_id, $jumlah, $tanggal, $keterangan);
        $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Data sales berhasil disimpan' : 'Gagal menyimpan data sales');
        redirect('sales/sales');
    }

    public function update($keluar_id)
    {
        $barang_id  = (int)$this->input->post('barang_id');
        $toko_id    = (int)$this->input->post('toko_id');
        $user_id    = $this->session->userdata('user_id') ?: 1; // ambil dari session atau default
        $jumlah     = (int)$this->input->post('jumlah');
        $tanggal    = $this->input->post('tanggal');
        $keterangan = $this->input->post('keterangan');

        if ($barang_id <= 0 || $toko_id <= 0 || $user_id <= 0 || $jumlah <= 0) {
            $this->session->set_flashdata('error', 'Data tidak lengkap/valid');
            return redirect('sales/sales');
        }

        $ok = $this->m_sales->update($keluar_id, $barang_id, $toko_id, $user_id, $jumlah, $tanggal, $keterangan);
        $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Data sales berhasil diperbarui' : 'Gagal memperbarui data sales');
        redirect('sales/sales');
    }

    public function delete($keluar_id)
    {
        $ok = $this->m_sales->delete($keluar_id);
        $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Data sales berhasil dihapus' : 'Gagal menghapus data sales');
        redirect('sales/sales');
    }
}
