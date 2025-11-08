<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Auth
 * Handle login/logout and session management
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url','form']);
        $this->load->library(['session']);
        date_default_timezone_set('Asia/Jakarta');
    }

    public function login()
    {
     
        if ($this->session->userdata('user_id')) {
            return $this->_redirect_after_login();
        }

        if ($this->input->method() === 'post') {
            $username = trim((string)$this->input->post('username'));
            $password = (string)$this->input->post('password');

            if ($username === '' || $password === '') {
                $this->session->set_flashdata('error', 'Username dan Password wajib diisi');
                return redirect('login');
            }

            $normalized = strtolower(trim($username));
            $user = $this->db
                ->where('LOWER(TRIM(username)) = ' . $this->db->escape($normalized), NULL, FALSE)
                ->get('users')
                ->row();

            if ($user && password_verify($password, $user->password)) {
                $this->session->set_userdata([
                    'user_id' => $user->user_id,
                    'username' => $user->username,
                    'level' => $user->level,
                ]);
                return $this->_redirect_after_login();
            }

            $this->session->set_flashdata('error', 'Username atau password salah');
            return redirect('login');
        }

     
        $data = ['title' => 'Login'];
        $this->load->view('templates/v_header', $data);
        $this->load->view('auth/login');
        $this->load->view('templates/v_footer');
    }

    public function logout()
    {
        $this->session->unset_userdata(['user_id','username','level']);
        $this->session->sess_destroy();
        redirect('login');
    }

    private function _redirect_after_login()
    {
        $level = $this->session->userdata('level');
        if ($level === 'dropping') {
            redirect('dropping/dashboard');
        }
        if ($level === 'sales') {
            redirect('sales/dashboard');
        }
        if ($level === 'kepala_gudang') {
            redirect('kepala_gudang/dashboard');
        }
        redirect('dashboard');
    }
}
