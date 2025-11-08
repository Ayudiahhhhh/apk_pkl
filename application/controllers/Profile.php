<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Class Profile
 * Edit profil untuk user yang sedang login
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Upload $upload
 * @property M_user $m_user
 */
class Profile extends MY_Controller
{
    // Tanpa $allowed_roles -> semua user yang sudah login bisa akses
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->M_squrity->getSqurity();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'upload']);
        $this->load->model('M_user', 'm_user');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $user_id = (int)$this->session->userdata('user_id');
        $user = $this->m_user->get_by_id($user_id);
        if (!$user) {
            $this->session->set_flashdata('error', 'User tidak ditemukan');
            return redirect('login');
        }

        $data = [
            'title' => 'Profil Saya',
            'user'  => $user,
        ];

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('auth/profile', $data);
        $this->load->view('templates/v_footer');
    }

    public function update()
    {
        $user_id = (int)$this->session->userdata('user_id');
        if ($user_id <= 0) {
            $this->session->set_flashdata('error', 'Sesi tidak valid. Silakan login kembali.');
            return redirect('login');
        }

        $username = trim($this->input->post('username'));
        $password = (string)$this->input->post('password'); // optional
        $nama     = trim($this->input->post('nama_lengkap'));

        if ($username === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Username dan Nama Lengkap wajib diisi');
            return redirect('profile');
        }

        // Tetap gunakan level yang sama (tidak bisa diubah dari halaman profil)
        $user = $this->m_user->get_by_id($user_id);
        if (!$user) {
            $this->session->set_flashdata('error', 'User tidak ditemukan');
            return redirect('login');
        }

        $update_data = [
            'username' => $username,
            'password' => $password, // dihash jika tidak kosong oleh model
            'nama_lengkap' => $nama,
            'level' => $user->level,
        ];

        // Handle foto upload
        $foto_path = null;
        if (!empty($_FILES['foto']['name'])) {
            $foto_path = $this->_handle_upload('foto');
            if ($foto_path === false) {
                return redirect('profile'); // Error sudah di-set di _handle_upload
            }
            $update_data['foto'] = $foto_path;
        }

        $ok = $this->m_user->update($user_id, $update_data);

        if ($ok) {
            // Perbarui session username jika berubah
            $this->session->set_userdata('username', $username);
            $this->session->set_flashdata('message', 'Profil berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil. Pastikan username unik.');
        }
        redirect('profile');
    }

    private function _handle_upload($field_name)
    {
        // Tentukan path upload yang valid
        $base_path    = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR;
        $profile_path = $base_path . 'profile' . DIRECTORY_SEPARATOR;

        // Pastikan base path ada
        if (!is_dir($base_path)) {
            // Jika assets/img tidak ada, gagal lebih awal dengan pesan jelas
            $this->session->set_flashdata('error', 'Folder assets/img tidak ditemukan. Buat folder assets/img di root project.');
            return false;
        }

        // Buat folder profile jika belum ada. Jika gagal, fallback ke base_path
        if (!is_dir($profile_path)) {
            if (!@mkdir($profile_path, 0755, true) && !is_dir($profile_path)) {
                // fallback
                $profile_path = $base_path;
            }
        }

        // Pastikan folder tujuan writable
        if (!is_writable($profile_path)) {
            // Coba set permission secara programatik (tidak selalu berhasil tergantung server)
            @chmod($profile_path, 0775);
        }
        if (!is_writable($profile_path)) {
            $this->session->set_flashdata(
                'error',
                'Upload foto gagal: Folder tujuan tidak bisa ditulisi: ' . $profile_path . '\n' .
                    'Pastikan folder tersebut ada dan permission-nya writable oleh web server (contoh: chmod -R 775 assets/img)'
            );
            return false;
        }

        $config['upload_path']   = $profile_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = true;

        $this->upload->initialize($config);
        if (!$this->upload->do_upload($field_name)) {
            $this->session->set_flashdata('error', 'Upload foto gagal: ' . $this->upload->display_errors('', ''));
            return false;
        }

        $data = $this->upload->data();
        // Simpan path relatif dari FCPATH
        $relative_dir = (strpos($config['upload_path'], $base_path . 'profile' . DIRECTORY_SEPARATOR) === 0)
            ? 'assets/img/profile/'
            : 'assets/img/';
        return $relative_dir . $data['file_name'];
    }
}
