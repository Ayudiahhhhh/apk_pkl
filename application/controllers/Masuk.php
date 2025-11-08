<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Class Masuk
 * Controller untuk manajemen Barang Masuk
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 * @property M_masuk $m_masuk
 * @property M_barang $m_barang
 * @property M_user $m_user
 */
class Masuk extends MY_Controller
{
    protected $allowed_roles = ['admin', 'kepala_gudang'];
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->M_squrity->getSqurity();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session']);
        $this->load->model('M_masuk', 'm_masuk');
        $this->load->model('M_barang', 'm_barang');
        $this->load->model('M_user', 'm_user');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');

        // Set default to current month and year if no filter is applied
        if ($bulan !== null && $bulan !== '') {
            $bulan = (int)$bulan;
        } else {
            $bulan = (int)date('n'); // Current month (1-12)
        }

        if ($tahun !== null && $tahun !== '') {
            $tahun = (int)$tahun;
        } else {
            $tahun = (int)date('Y'); // Current year
        }

        // Always use filtered data with default current month/year
        $data['list'] = $this->m_masuk->get_filtered($bulan, $tahun);

        $data['selected_bulan'] = $bulan;
        $data['selected_tahun'] = $tahun;
        $data['barang'] = $this->m_barang->get_all_barang();
        $data['users']  = $this->m_user->get_by_level('kepala_gudang');

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('features/barang_masuk', $data);
        $this->load->view('templates/v_footer');
    }

    public function create()
    {
        $barang_id     = (int)$this->input->post('barang_id');
        $user_id       = (int)$this->input->post('user_id');
        $jumlah_masuk  = (int)$this->input->post('jumlah_masuk');
        $tanggal_masuk = $this->input->post('tanggal_masuk');
        $keterangan    = $this->input->post('keterangan');

        if ($barang_id <= 0 || $user_id <= 0 || $jumlah_masuk <= 0) {
            $this->session->set_flashdata('error', 'Data tidak lengkap/valid');
            return redirect('masuk');
        }

        $ok = $this->m_masuk->create($barang_id, $user_id, $jumlah_masuk, $tanggal_masuk, $keterangan);
        if ($ok) {
            $this->session->set_flashdata('message', 'Barang masuk berhasil disimpan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan barang masuk');
        }
        redirect('masuk');
    }

    public function update($masuk_id)
    {
        $masuk_id = (int)$masuk_id;
        if ($masuk_id <= 0) {
            $this->session->set_flashdata('error', 'ID tidak valid');
            return redirect('masuk');
        }

        $barang_id     = (int)$this->input->post('barang_id');
        $user_id       = (int)$this->input->post('user_id');
        $jumlah_masuk  = (int)$this->input->post('jumlah_masuk');
        $tanggal_masuk = $this->input->post('tanggal_masuk');
        $keterangan    = $this->input->post('keterangan');

        if ($barang_id <= 0 || $user_id <= 0 || $jumlah_masuk <= 0) {
            $this->session->set_flashdata('error', 'Data tidak lengkap/valid');
            return redirect('masuk');
        }

        $ok = $this->m_masuk->update($masuk_id, $barang_id, $user_id, $jumlah_masuk, $tanggal_masuk, $keterangan);
        if ($ok) {
            $this->session->set_flashdata('message', 'Data barang masuk berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data barang masuk');
        }
        redirect('masuk');
    }

    public function delete($masuk_id)
    {
        $masuk_id = (int)$masuk_id;
        if ($masuk_id <= 0) {
            $this->session->set_flashdata('error', 'ID tidak valid');
            return redirect('masuk');
        }

        $ok = $this->m_masuk->delete($masuk_id);
        if ($ok) {
            $this->session->set_flashdata('message', 'Data barang masuk berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data barang masuk');
        }
        redirect('masuk');
    }
}
