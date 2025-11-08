<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Class Keluar
 * Controller untuk manajemen Barang Keluar
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 * @property M_keluar $m_keluar
 * @property M_barang $m_barang
 * @property M_user $m_user
 */
class Keluar extends MY_Controller
{
    protected $allowed_roles = ['admin', 'dropping', 'sales', 'kepala_gudang'];
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->M_squrity->getSqurity();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session']);
        $this->load->model('M_keluar', 'm_keluar');
        $this->load->model('M_barang', 'm_barang');
        $this->load->model('M_user', 'm_user');
        $this->load->model('M_toko', 'm_toko');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');


        $bulan = ($bulan !== null && $bulan !== '') ? (int)$bulan : null;
        $tahun = ($tahun !== null && $tahun !== '') ? (int)$tahun : null;


        $level   = $this->session->userdata('level');
        $user_id = $this->session->userdata('user_id');

        if ((in_array($level, ['dropping', 'sales', 'kepala_gudang'], true)) && !empty($user_id)) {
            $data['list'] = $this->m_keluar->get_filtered($bulan, $tahun, (int)$user_id);
        } else {
            $data['list'] = $this->m_keluar->get_filtered($bulan, $tahun, null);
        }

        $data['selected_bulan'] = $bulan;
        $data['selected_tahun'] = $tahun;
        $data['barang'] = $this->m_barang->get_all_barang();
        $data['users']  = $this->m_user->get_by_levels(['sales', 'dropping']);

        if (in_array($level, ['sales', 'dropping', 'kepala_gudang'], true) && !empty($user_id)) {
            $data['tokos'] = $this->m_toko->get_by_user((int)$user_id);
        } else {
            $data['tokos'] = $this->m_toko->get_all();
        }

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');

        $view = 'features/barang_keluar';

        $this->load->view($view, $data);
        $this->load->view('templates/v_footer');
    }

    public function create()
    {
        $barang_id      = (int)$this->input->post('barang_id');
        // For dropping and sales roles, always use session user_id to avoid invalid/empty post value
        $level          = $this->session->userdata('level');
        $session_user   = (int)$this->session->userdata('user_id');
        $user_id_post   = (int)$this->input->post('user_id');
        $user_id        = (($level === 'dropping' || $level === 'sales') && $session_user > 0) ? $session_user : $user_id_post;
        $jumlah_keluar  = (int)$this->input->post('jumlah_keluar');
        $tanggal_keluar = $this->input->post('tanggal_keluar');
        $keterangan     = $this->input->post('keterangan');
        $toko_id        = $this->input->post('toko_id');

        if ($barang_id <= 0 || $user_id <= 0 || $jumlah_keluar <= 0) {
            $this->session->set_flashdata('error', 'Data tidak lengkap/valid');
            return redirect('keluar');
        }

        $ok = $this->m_keluar->create($barang_id, $user_id, $jumlah_keluar, $tanggal_keluar, $keterangan, $toko_id);
        if ($ok) {
            $this->session->set_flashdata('message', 'Barang keluar berhasil disimpan');
        } else {
            // Compose a clearer error message (likely stok tidak mencukupi)
            $row = $this->db->select('nama_barang, stok')->where('barang_id', $barang_id)->get('barang')->row();
            if ($row) {
                $this->session->set_flashdata('error', 'Gagal menyimpan barang keluar. Stok "' . $row->nama_barang . '" tersedia: ' . (int)$row->stok . ', diminta: ' . (int)$jumlah_keluar);
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan barang keluar (barang tidak ditemukan atau stok tidak mencukupi)');
            }
        }
        redirect('keluar');
    }

    public function update()
    {
        $keluar_id      = (int)$this->input->post('keluar_id');
        $barang_id      = (int)$this->input->post('barang_id');
        // For dropping and sales roles, force user_id from session to prevent changing ownership
        $level          = $this->session->userdata('level');
        $session_user   = (int)$this->session->userdata('user_id');
        $user_id_post   = (int)$this->input->post('user_id');
        $user_id        = (($level === 'dropping' || $level === 'sales') && $session_user > 0) ? $session_user : $user_id_post;
        $jumlah_keluar  = (int)$this->input->post('jumlah_keluar');
        $tanggal_keluar = $this->input->post('tanggal_keluar');
        $keterangan     = $this->input->post('keterangan');
        $toko_id        = $this->input->post('toko_id');

        if ($keluar_id <= 0 || $barang_id <= 0 || $user_id <= 0 || $jumlah_keluar <= 0) {
            $this->session->set_flashdata('error', 'Data tidak lengkap/valid');
            return redirect('keluar');
        }

        $ok = $this->m_keluar->update($keluar_id, $barang_id, $user_id, $jumlah_keluar, $tanggal_keluar, $keterangan, $toko_id);
        if ($ok) {
            $this->session->set_flashdata('message', 'Barang keluar berhasil diperbarui');
        } else {
            $row = $this->db->select('nama_barang, stok')->where('barang_id', $barang_id)->get('barang')->row();
            if ($row) {
                $this->session->set_flashdata('error', 'Gagal memperbarui data. Stok "' . $row->nama_barang . '" tersedia: ' . (int)$row->stok . ', diminta: ' . (int)$jumlah_keluar);
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui data barang keluar (barang tidak ditemukan atau stok tidak mencukupi)');
            }
        }
        redirect('keluar');
    }

    public function delete($keluar_id)
    {
        $keluar_id = (int)$keluar_id;
        if ($keluar_id <= 0) {
            $this->session->set_flashdata('error', 'ID tidak valid');
            return redirect('keluar');
        }

        $ok = $this->m_keluar->delete($keluar_id);
        if ($ok) {
            $this->session->set_flashdata('message', 'Data barang keluar berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data barang keluar');
        }
        redirect('keluar');
    }
}
