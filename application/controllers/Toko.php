<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Class Toko
 * Controller CRUD untuk master Toko
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 * @property M_toko $m_toko
 */
class Toko extends MY_Controller
{
    protected $allowed_roles = ['admin', 'dropping', 'sales','kepala_gudang'];
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->M_squrity->getSqurity();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session']);
        $this->load->model('M_toko', 'm_toko');
        date_default_timezone_set('Asia/Jakarta');
    }

    /**
     * Daftar toko
     */
    public function index()
    {
        $data['title'] = 'Data Penginputan Toko';
        $level   = $this->session->userdata('level');
        $user_id = (int)$this->session->userdata('user_id');
        
        if ($level != 'admin' && $user_id > 0) {
            // Hanya tampilkan toko milik user yang login
            $data['toko'] = $this->m_toko->get_by_user($user_id);
        } else {
            // Admin melihat semua toko
            $data['toko'] = $this->m_toko->get_all();
        }

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        // Menggunakan view yang sama seperti modul Dropping
        $this->load->view('features/toko', $data);
        $this->load->view('templates/v_footer');
    }

    public function create()
    {
        $nama        = trim($this->input->post('nama_toko'));
        $alamat_toko = $this->input->post('alamat_toko');
        $level       = $this->session->userdata('level');
        $session_uid = (int)$this->session->userdata('user_id');

        $payload = [
            'nama_toko'   => $nama,
            'alamat_toko' => $alamat_toko,
        ];
        // Untuk role dropping, set kepemilikan toko ke user yang login
        if ($level === 'dropping' && $session_uid > 0) {
            $payload['user_id'] = $session_uid;
        }

        $ok = $this->m_toko->insert($payload);

        $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Toko berhasil ditambahkan' : 'Gagal menambahkan toko');
        redirect('toko');
    }

    /**
     * Update data toko
     */
    public function update($toko_id)
    {
        $toko_id = (int)$toko_id;
        if ($toko_id <= 0) {
            $this->session->set_flashdata('error', 'ID toko tidak valid');
            return redirect('toko');
        }

        $nama        = trim($this->input->post('nama_toko'));
        $alamat_toko = $this->input->post('alamat_toko');
        $level       = $this->session->userdata('level');
        $session_uid = (int)$this->session->userdata('user_id');

        $payload = [
            'nama_toko'   => $nama,
            'alamat_toko' => $alamat_toko,
        ];
        // Untuk Dropping: klaim kepemilikan toko saat update
        if ($level === 'dropping' && $session_uid > 0) {
            $payload['user_id'] = $session_uid;
        }

        $ok = $this->m_toko->update($toko_id, $payload);

        $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Toko berhasil diperbarui' : 'Gagal memperbarui toko');
        redirect('toko');
    }

    /**
     * Hapus data toko
     */
    public function delete($toko_id)
    {
        $toko_id = (int)$toko_id;
        if ($toko_id <= 0) {
            $this->session->set_flashdata('error', 'ID toko tidak valid');
            return redirect('toko');
        }

        $ok = $this->m_toko->delete($toko_id);
        if (!$ok && method_exists($this->m_toko, 'has_relations') && $this->m_toko->has_relations($toko_id)) {
            $this->session->set_flashdata('error', 'Tidak bisa menghapus toko karena masih dipakai pada data Dropping');
        } else {
            $this->session->set_flashdata($ok ? 'message' : 'error', $ok ? 'Toko berhasil dihapus' : 'Gagal menghapus toko');
        }
        redirect('toko');
    }
}
