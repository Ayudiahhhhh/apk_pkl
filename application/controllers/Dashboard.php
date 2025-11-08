<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    protected $allowed_roles = ['admin', 'kepala_gudang', 'dropping', 'sales'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->M_squrity->getSqurity();
        $this->load->helper(['url']);
        $this->load->library(['session']);
        $this->load->model(['M_dashboard']);
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $level   = $this->session->userdata('level');
        $user_id = (int)$this->session->userdata('user_id');

        // Pastikan level diizinkan
        if (!in_array($level, $this->allowed_roles)) {
            show_error('Akses ditolak: level tidak diizinkan.', 403);
            return;
        }

        $data = $this->M_dashboard->get_data($level, $user_id);
        $data['current_level'] = $level;
        
        // Extract the specific variables needed for the dashboard view
        $data['total_toko'] = isset($data['total_toko']) ? $data['total_toko'] : 0;
        $data['total_transaksi'] = isset($data['total_transaksi']) ? $data['total_transaksi'] : 0;
        $data['total_item'] = isset($data['total_item']) ? $data['total_item'] : 0;
        
        // Get additional data for charts
        $chart_data = $this->get_chart_data($level, $user_id);
        $data['per_toko'] = $chart_data['per_toko'];
        $data['per_user'] = $chart_data['per_user'];

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');

        if ($level === 'admin') {
            $this->load->view('Admin/dashboard', $data);
        } else {
            $this->load->view('features/dashboard', $data);
        }

        $this->load->view('templates/v_footer');
    }
    
    private function get_chart_data($level, $user_id) {
        $result = [
            'per_toko' => [],
            'per_user' => []
        ];
        
        // Get per toko data
        if ($level === 'admin') {
            // For admin, show all toko data
            $this->db->select('t.nama_toko, 
                               COUNT(k.keluar_id) AS total_transaksi, 
                               COALESCE(SUM(k.jumlah_keluar), 0) AS total_item', false)
                     ->from('toko t')
                     ->join('barang_keluar k', 'k.toko_id = t.toko_id', 'left')
                     ->group_by('t.toko_id, t.nama_toko')
                     ->order_by('total_transaksi', 'DESC');
            $result['per_toko'] = $this->db->get()->result();
        } else if ($user_id > 0) {
            // For other roles, show only their toko data
            $this->db->select('t.nama_toko, 
                               COUNT(k.keluar_id) AS total_transaksi, 
                               COALESCE(SUM(k.jumlah_keluar), 0) AS total_item', false)
                     ->from('toko t')
                     ->join('barang_keluar k', 'k.toko_id = t.toko_id AND k.user_id = ' . $user_id, 'left')
                     ->where('t.user_id', $user_id)
                     ->group_by('t.toko_id, t.nama_toko')
                     ->order_by('total_transaksi', 'DESC');
            $result['per_toko'] = $this->db->get()->result();
        }
        
        // Get per user data (only for admin)
        if ($level === 'admin') {
            $this->db->select('u.user_id, u.username, u.nama_lengkap,
                               COUNT(DISTINCT t.toko_id) AS total_toko,
                               COUNT(k.keluar_id) AS total_transaksi,
                               COALESCE(SUM(k.jumlah_keluar), 0) AS total_item', false)
                     ->from('users u')
                     ->join('barang_keluar k', 'k.user_id = u.user_id', 'left')
                     ->join('toko t', 't.toko_id = k.toko_id', 'left')
                     ->where_in('u.level', ['kepala_gudang', 'dropping', 'sales'])
                     ->group_by('u.user_id, u.username, u.nama_lengkap')
                     ->order_by('u.username', 'ASC');
            $result['per_user'] = $this->db->get()->result();
        }
        
        return $result;
    }
}