<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Class Usr
 * Controller untuk CRUD pengguna (users)
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 * @property M_user $m_user
 */
class Usr extends MY_Controller
{
    protected $allowed_roles = ['admin'];
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->M_squrity->getSqurity();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session']);
        $this->load->model('M_user', 'm_user');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $level = $this->input->get('level'); // ambil parameter dari URL

        if ($level) {
            $data['users'] = $this->m_user->get_by_level($level);
        } else {
            $data['users'] = $this->m_user->get_all();
        }

        $data['selected_level'] = $level;
        $data['levels'] = ['admin', 'kepala_gudang', 'dropping', 'sales'];

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('admin/users', $data);
        $this->load->view('templates/v_footer');
    }

    public function create()
    {
        $username = trim($this->input->post('username'));
        $password = (string)$this->input->post('password');
        $nama     = trim($this->input->post('nama_lengkap'));
        $level    = trim($this->input->post('level'));

        if ($username === '' || $password === '' || $nama === '' || $level === '') {
            $this->session->set_flashdata('error', 'Semua field wajib diisi');
            return redirect('user');
        }

        $ok = $this->m_user->insert([
            'username' => $username,
            'password' => $password,
            'nama_lengkap' => $nama,
            'level' => $level,
        ]);

        if ($ok) {
            $this->session->set_flashdata('message', 'User berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan user. Pastikan username unik & level valid.');
        }
        redirect('user');
    }

    public function update($user_id)
    {
        $user_id  = (int)$user_id;
        if ($user_id <= 0) {
            $this->session->set_flashdata('error', 'ID user tidak valid');
            return redirect('user');
        }

        $username = trim($this->input->post('username'));
        $password = (string)$this->input->post('password'); // optional saat edit
        $nama     = trim($this->input->post('nama_lengkap'));
        $level    = trim($this->input->post('level'));

        if ($username === '' || $nama === '' || $level === '') {
            $this->session->set_flashdata('error', 'Username, Nama, dan Level wajib diisi');
            return redirect('user');
        }

        $ok = $this->m_user->update($user_id, [
            'username' => $username,
            'password' => $password, // hanya dihash bila tidak kosong
            'nama_lengkap' => $nama,
            'level' => $level,
        ]);

        if ($ok) {
            $this->session->set_flashdata('message', 'User berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui user. Pastikan username unik & level valid.');
        }
        redirect('user');
    }

    public function delete($user_id)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) {
            $this->session->set_flashdata('error', 'ID user tidak valid');
            return redirect('user');
        }

        // Cek relasi agar tidak memicu error FK (1451)
        $related = $this->m_user->has_relations($user_id);
        if (!empty($related)) {
            $this->session->set_flashdata(
                'error',
                'Tidak bisa menghapus user karena masih dipakai pada: ' . implode(', ', $related) . '.\n' .
                    'Hapus atau pindahkan data terkait terlebih dahulu.'
            );
            return redirect('user');
        }

        $ok = $this->m_user->delete($user_id);
        if ($ok) {
            $this->session->set_flashdata('message', 'User berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus user');
        }
        redirect('user');
    }
}
