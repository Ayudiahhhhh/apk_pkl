<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kepala_gudang extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url','form']);
        $this->load->library('session');

        // Model
        $this->load->model('M_kepala_gudang');
        $this->load->model('M_masuk', 'm_k_masuk');   // barang masuk
        $this->load->model('M_keluar', 'm_k_keluar'); // barang keluar
    }

    public function dashboard()
{
    $data['title']        = 'Dashboard Kepala Gudang';
    $data['stok'] = $this->M_kepala_gudang->stok(); 
    $data['total_masuk']  = $this->M_kepala_gudang->total_masuk();  
    $data['total_keluar'] = $this->M_kepala_gudang->total_keluar();  

    // Ambil semua barang beserta jumlah masuk & keluar per barang
    $data['barang'] = $this->M_kepala_gudang->get_barang_dashboard(); 

    // Provide current level for conditional rendering in the view
    $data['current_level'] = $this->session->userdata('level');
    // Ensure optional aggregates exist to avoid notices if not provided by model
    $data += [
        'total_toko' => 0,
        'total_transaksi' => 0,
        'total_item' => 0,
        'per_user' => [],
        'per_toko' => [],
    ];

    $this->load->view('templates/v_header', $data);
    $this->load->view('templates/v_sidebar');
    $this->load->view('templates/v_topbar');
    $this->load->view('kepala_gudang/dashboard', $data);
    $this->load->view('templates/v_footer');
}


    public function index()
    {
        redirect('kepala_gudang/dashboard');
    }

    public function keluar()
    {
        // Gunakan modul Keluar untuk pengeluaran Dropping
        redirect('keluar');
    }
    // ====== Barang ======
    public function barang()
    {
        $data['title'] = 'Data Barang';
        $data['barang'] = $this->M_kepala_gudang->get_all_barang();
        $data['jenis']  = $this->M_kepala_gudang->get_all_jenis();

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('kepala_gudang/barang', $data);
        $this->load->view('templates/v_footer');
    }

    public function tambah()
    {
        if($this->input->post()){
            $data = [
                'nama_barang' => $this->input->post('nama_barang'),
                'jenis_id'    => $this->input->post('jenis_id'),
                'harga'       => $this->input->post('harga'),
                'stok'        => $this->input->post('stok')
            ];
            $this->M_kepala_gudang->insert_barang($data);
            $this->session->set_flashdata('message','Barang berhasil ditambahkan');
            redirect('kepala_gudang/barang');
        }
    }

    public function edit($id)
    {
        if($this->input->post()){
            $data = [
                'nama_barang' => $this->input->post('nama_barang'),
                'harga'       => $this->input->post('harga'),
                'stok'        => $this->input->post('stok')
            ];
            $this->M_kepala_gudang->update_barang($id,$data);
            $this->session->set_flashdata('message','Barang berhasil diperbarui');
            redirect('kepala_gudang/barang');
        }
    }

    public function delete($id)
    {
        $sales = $this->db->where('barang_id',$id)->get('sales')->num_rows();
        if($sales > 0){
            $this->session->set_flashdata('error','Barang tidak bisa dihapus karena masih ada transaksi');
        } else {
            $this->M_kepala_gudang->delete_barang($id);
            $this->session->set_flashdata('message','Barang berhasil dihapus');
        }
        redirect('kepala_gudang/barang');
    }

    // ====== Barang Masuk ======
    public function k_masuk()
    {
        $data['title']  = 'Barang Masuk';
        $data['barang'] = $this->M_kepala_gudang->get_all_barang();
        $data['users']  = $this->M_kepala_gudang->get_all_users();

        // Ambil filter dari query string; kosongkan untuk "semua" atau gunakan default bulan/tahun saat ini
        $selected_bulan = $this->input->get('bulan');
        $selected_tahun = $this->input->get('tahun');
        if ($selected_bulan === null || $selected_bulan === '') {
            $selected_bulan = (int)date('n');
        } else {
            $selected_bulan = (int)$selected_bulan;
        }
        if ($selected_tahun === null || $selected_tahun === '') {
            $selected_tahun = (int)date('Y');
        } else {
            $selected_tahun = (int)$selected_tahun;
        }

        $data['selected_bulan'] = $selected_bulan;
        $data['selected_tahun'] = $selected_tahun;

        // Ambil list sesuai filter
        $data['list']   = $this->m_k_masuk->get_filtered($selected_bulan, $selected_tahun);

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('kepala_gudang/barang_masuk', $data);
        $this->load->view('templates/v_footer');
    }

    public function k_masuk_create()
    {
        $barang_id     = (int)$this->input->post('barang_id');
        $user_id       = (int)$this->input->post('user_id');
        $jumlah_masuk  = (int)$this->input->post('jumlah_masuk');
        $tanggal_masuk = $this->input->post('tanggal_masuk');

        if ($barang_id <= 0 || $user_id <= 0 || $jumlah_masuk <= 0) {
            $this->session->set_flashdata('error', 'Data tidak lengkap/valid');
            return redirect('kepala_gudang/k_masuk');
        }

        $ok = $this->m_k_masuk->create($barang_id, $user_id, $jumlah_masuk, $tanggal_masuk);
        if ($ok) {
            $this->session->set_flashdata('message', 'Barang masuk berhasil disimpan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan barang masuk');
        }
        redirect('kepala_gudang/k_masuk');
    }

    public function k_masuk_delete($id)
    {
        $ok = $this->m_k_masuk->delete((int)$id);
        if ($ok) {
            $this->session->set_flashdata('message', 'Barang masuk berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus barang masuk');
        }
        redirect('kepala_gudang/k_masuk');
    }

    // ====== Barang Keluar ======
    public function k_keluar()
    {
        $data['title']  = 'Barang Keluar';
        $data['barang'] = $this->M_kepala_gudang->get_all_barang();
        $data['users']  = $this->M_kepala_gudang->get_all_users();
        $data['list']   = $this->m_k_keluar->get_all();

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('kepala_gudang/k_keluar', $data);
        $this->load->view('templates/v_footer');
    }

    public function k_keluar_create()
    {
        $barang_id      = (int)$this->input->post('barang_id');
        $user_id        = (int)$this->input->post('user_id');
        $jumlah_keluar  = (int)$this->input->post('jumlah_keluar');
        $tanggal_keluar = $this->input->post('tanggal_keluar');

        if ($barang_id <= 0 || $user_id <= 0 || $jumlah_keluar <= 0) {
            $this->session->set_flashdata('error', 'Data tidak lengkap/valid');
            return redirect('kepala_gudang/k_keluar');
        }

        $ok = $this->m_k_keluar->create($barang_id, $user_id, $jumlah_keluar, $tanggal_keluar);
        if ($ok) {
            $this->session->set_flashdata('message', 'Barang keluar berhasil disimpan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan barang keluar');
        }
        redirect('kepala_gudang/k_keluar');
    }

    public function k_keluar_delete($id)
    {
        $ok = $this->m_k_keluar->delete((int)$id);
        if ($ok) {
            $this->session->set_flashdata('message', 'Barang keluar berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus barang keluar');
        }
        redirect('kepala_gudang/k_keluar');
    }
}
