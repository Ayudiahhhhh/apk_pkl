<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Class Jenis
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property M_jenis $m_jenis
 * @property CI_Input $input
 * @property CI_Session $session
 */
class Jenis extends MY_Controller
{
    protected $allowed_roles = ['admin', 'kepala_gudang', 'sales', 'dropping'];

    public function __construct()
    {
        parent::__construct();
        // pastikan database tersedia untuk model
        $this->load->database();
        $this->M_squrity->getSqurity();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session']);
        // load model
        $this->load->model('M_jenis', 'm_jenis');
    }

    public function index()
    {
        $data['jenis_barang'] = $this->m_jenis->get_all_jenis();
        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('features/jenis_barang', $data);
        $this->load->view('templates/v_footer');
    }

    public function create()
    {
        $nama_jenis = trim($this->input->post('nama_jenis'));
        $keterangan = $this->input->post('keterangan');

        if ($nama_jenis === '') {
            $this->session->set_flashdata('error', 'Nama jenis wajib diisi');
            return redirect('jenis');
        }

        $ok = $this->m_jenis->insert([
            'nama_jenis' => $nama_jenis,
            'keterangan' => $keterangan,
        ]);

        if ($ok) {
            $this->session->set_flashdata('message', 'Jenis berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan jenis');
        }
        redirect('jenis');
    }

    public function update($jenis_id)
    {
        $jenis_id   = (int)$jenis_id;
        $nama_jenis = trim($this->input->post('nama_jenis'));
        $keterangan = $this->input->post('keterangan');

        if ($jenis_id <= 0) {
            $this->session->set_flashdata('error', 'ID jenis tidak valid');
            return redirect('jenis');
        }
        if ($nama_jenis === '') {
            $this->session->set_flashdata('error', 'Nama jenis wajib diisi');
            return redirect('jenis');
        }

        $ok = $this->m_jenis->update($jenis_id, [
            'nama_jenis' => $nama_jenis,
            'keterangan' => $keterangan,
        ]);

        if ($ok) {
            $this->session->set_flashdata('message', 'Jenis berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui jenis');
        }
        redirect('jenis');
    }

    public function delete($jenis_id)
    {
        $jenis_id = (int)$jenis_id;
        if ($jenis_id <= 0) {
            $this->session->set_flashdata('error', 'ID jenis tidak valid');
            return redirect('jenis');
        }

        // Cek relasi agar tidak memicu error FK (1451)
        if ($this->m_jenis->has_relations($jenis_id)) {
            $this->session->set_flashdata(
                'error',
                'Tidak bisa menghapus jenis karena masih dipakai pada data Barang.\n' .
                    'Silakan pindahkan/hapus barang yang menggunakan jenis ini terlebih dahulu.'
            );
            return redirect('jenis');
        }

        $ok = $this->m_jenis->delete($jenis_id);
        if ($ok) {
            $this->session->set_flashdata('message', 'Jenis berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus jenis');
        }
        redirect('jenis');
    }
}
