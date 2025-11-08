<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Class Barang
 *
 * @property CI_DB_driver|CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Upload $upload
 * @property CI_Output $output
 * @property M_barang $m_barang
 */
class Barang extends MY_Controller
{
    protected $allowed_roles = ['admin', 'dropping', 'sales', 'kepala_gudang'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->M_squrity->getSqurity();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'upload']);
        $this->load->model('M_barang', 'm_barang');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $data['barang'] = $this->m_barang->get_barang_with_totals();
        $data['jenis']  = $this->m_barang->get_all_jenis();

        $this->load->view('templates/v_header', $data);
        $this->load->view('templates/v_sidebar');
        $this->load->view('templates/v_topbar');
        $this->load->view('features/barang', $data);
        $this->load->view('templates/v_footer');
    }

    // ==========================
    // CRUD BARANG
    // ==========================

    public function get_barang($barang_id = null)
    {
        if ($barang_id) {
            $row = $this->db
                ->select('b.*, j.nama_jenis')
                ->from('barang b')
                ->join('jenis_barang j', 'j.jenis_id = b.jenis_id', 'left')
                ->where('b.barang_id', (int)$barang_id)
                ->get()->row();
            return $this->_respond($row);
        }

        $list = $this->db
            ->select('b.*, j.nama_jenis')
            ->from('barang b')
            ->join('jenis_barang j', 'j.jenis_id = b.jenis_id', 'left')
            ->order_by('b.barang_id', 'DESC')
            ->get()->result();
        return $this->_respond($list);
    }

    public function create_barang()
    {
        $nama_barang = trim($this->input->post('nama_barang'));
        $jenis_id    = (int)$this->input->post('jenis_id');
        $keterangan  = $this->input->post('keterangan');

        if ($nama_barang === '' || !$jenis_id) {
            return $this->_fail('Nama barang dan jenis wajib diisi');
        }

        $foto_path = null;
        if (!empty($_FILES['foto']['name'])) {
            $foto_path = $this->_handle_upload('foto');
            if ($foto_path === false) {
                return;
            }
        }

        $data = [
            'nama_barang' => $nama_barang,
            'jenis_id'    => $jenis_id,
            'foto'        => $foto_path,
            'keterangan'  => $keterangan,
            'stok'        => (int)$this->input->post('stok') ?: 0,
        ];

        $this->db->insert('barang', $data);
        if ($this->db->affected_rows() > 0) {
            return $this->_success('Barang berhasil ditambahkan');
        }
        return $this->_fail('Gagal menambahkan barang');
    }

    public function update_barang($barang_id)
    {
        $barang_id   = (int)$barang_id;
        $nama_barang = trim($this->input->post('nama_barang'));
        $jenis_id    = (int)$this->input->post('jenis_id');
        $keterangan  = $this->input->post('keterangan');
        $stok        = $this->input->post('stok');

        if ($barang_id <= 0) return $this->_fail('ID barang tidak valid');
        if ($nama_barang === '' || !$jenis_id) {
            return $this->_fail('Nama barang dan jenis wajib diisi');
        }

        $update = [
            'nama_barang' => $nama_barang,
            'jenis_id'    => $jenis_id,
            'keterangan'  => $keterangan,
        ];
        if ($stok !== null && $stok !== '') {
            $update['stok'] = (int)$stok;
        }

        if (!empty($_FILES['foto']['name'])) {
            $foto_path = $this->_handle_upload('foto');
            if ($foto_path === false) {
                return;
            }
            $update['foto'] = $foto_path;
        }

        $this->db->where('barang_id', $barang_id)->update('barang', $update);
        if ($this->db->affected_rows() >= 0) {
            return $this->_success('Barang berhasil diperbarui');
        }
        return $this->_fail('Gagal memperbarui barang');
    }

    public function delete_barang($barang_id)
    {
        $barang_id = (int)$barang_id;
        if ($barang_id <= 0) return $this->_fail('ID barang tidak valid');

        $this->db->where('barang_id', $barang_id)->delete('barang');
        if ($this->db->affected_rows() > 0) {
            return $this->_success('Barang berhasil dihapus');
        }
        return $this->_fail('Gagal menghapus barang');
    }

    // ==========================
    // BARANG MASUK
    // ==========================

    public function barang_masuk()
    {
        $list = $this->db
            ->select('m.*, b.nama_barang, u.username')
            ->from('barang_masuk m')
            ->join('barang b', 'b.barang_id = m.barang_id')
            ->join('users u', 'u.user_id = m.user_id', 'left')
            ->order_by('m.masuk_id', 'DESC')
            ->get()->result();
        return $this->_respond($list);
    }

    public function create_barang_masuk()
    {
        $barang_id     = (int)$this->input->post('barang_id');
        $user_id       = (int)$this->input->post('user_id');
        $jumlah_masuk  = (int)$this->input->post('jumlah_masuk');
        $tanggal_masuk = $this->input->post('tanggal_masuk');

        if (!$barang_id || !$user_id || $jumlah_masuk <= 0) {
            return $this->_fail('Data barang masuk tidak lengkap/valid');
        }
        if (!$tanggal_masuk) $tanggal_masuk = date('Y-m-d H:i:s');

        $this->db->trans_begin();

        $this->db->insert('barang_masuk', [
            'barang_id'     => $barang_id,
            'user_id'       => $user_id,
            'jumlah_masuk'  => $jumlah_masuk,
            'tanggal_masuk' => $tanggal_masuk,
        ]);

        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return $this->_fail('Gagal menyimpan data barang masuk');
        }

        if (!$this->_adjust_stock($barang_id, +$jumlah_masuk)) {
            $this->db->trans_rollback();
            return $this->_fail('Gagal menambahkan stok');
        }

        $this->db->trans_commit();
        return $this->_success('Barang masuk berhasil disimpan');
    }

    public function delete_barang_masuk($masuk_id)
    {
        $masuk_id = (int)$masuk_id;
        if ($masuk_id <= 0) return $this->_fail('ID tidak valid');

        $row = $this->db->where('masuk_id', $masuk_id)->get('barang_masuk')->row();
        if (!$row) return $this->_fail('Data tidak ditemukan');

        $this->db->trans_begin();

        $this->db->where('masuk_id', $masuk_id)->delete('barang_masuk');
        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return $this->_fail('Gagal menghapus data');
        }

        // rollback stok karena data masuk dihapus
        if (!$this->_adjust_stock($row->barang_id, -$row->jumlah_masuk)) {
            $this->db->trans_rollback();
            return $this->_fail('Gagal menyesuaikan stok');
        }

        $this->db->trans_commit();
        return $this->_success('Data barang masuk dihapus dan stok disesuaikan');
    }

    // ==========================
    // BARANG KELUAR
    // ==========================

    public function barang_keluar()
    {
        $list = $this->db
            ->select('k.*, b.nama_barang, u.username')
            ->from('barang_keluar k')
            ->join('barang b', 'b.barang_id = k.barang_id')
            ->join('users u', 'u.user_id = k.user_id', 'left')
            ->order_by('k.keluar_id', 'DESC')
            ->get()->result();
        return $this->_respond($list);
    }

    public function create_barang_keluar()
    {
        $barang_id      = (int)$this->input->post('barang_id');
        $user_id        = (int)$this->input->post('user_id');
        $jumlah_keluar  = (int)$this->input->post('jumlah_keluar');
        $tanggal_keluar = $this->input->post('tanggal_keluar');

        if (!$barang_id || !$user_id || $jumlah_keluar <= 0) {
            return $this->_fail('Data barang keluar tidak lengkap/valid');
        }
        if (!$tanggal_keluar) $tanggal_keluar = date('Y-m-d H:i:s');

        // Cek stok cukup
        $barang = $this->db->select('stok')->where('barang_id', $barang_id)->get('barang')->row();
        if (!$barang) return $this->_fail('Barang tidak ditemukan');
        if ((int)$barang->stok < $jumlah_keluar) {
            return $this->_fail('Stok tidak mencukupi');
        }

        $this->db->trans_begin();

        $this->db->insert('barang_keluar', [
            'barang_id'      => $barang_id,
            'user_id'        => $user_id,
            'jumlah_keluar'  => $jumlah_keluar,
            'tanggal_keluar' => $tanggal_keluar,
        ]);

        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return $this->_fail('Gagal menyimpan data barang keluar');
        }

        if (!$this->_adjust_stock($barang_id, -$jumlah_keluar)) {
            $this->db->trans_rollback();
            return $this->_fail('Gagal mengurangi stok');
        }

        $this->db->trans_commit();
        return $this->_success('Barang keluar berhasil disimpan');
    }

    public function delete_barang_keluar($keluar_id)
    {
        $keluar_id = (int)$keluar_id;
        if ($keluar_id <= 0) return $this->_fail('ID tidak valid');

        $row = $this->db->where('keluar_id', $keluar_id)->get('barang_keluar')->row();
        if (!$row) return $this->_fail('Data tidak ditemukan');

        $this->db->trans_begin();

        $this->db->where('keluar_id', $keluar_id)->delete('barang_keluar');
        if ($this->db->affected_rows() <= 0) {
            $this->db->trans_rollback();
            return $this->_fail('Gagal menghapus data');
        }

        // kembalikan stok karena data keluar dihapus
        if (!$this->_adjust_stock($row->barang_id, +$row->jumlah_keluar)) {
            $this->db->trans_rollback();
            return $this->_fail('Gagal menyesuaikan stok');
        }

        $this->db->trans_commit();
        return $this->_success('Data barang keluar dihapus dan stok dikembalikan');
    }

    // ==========================
    // UTILITIES
    // ==========================

    private function _adjust_stock($barang_id, $delta)
    {
        $barang_id = (int)$barang_id;
        $delta     = (int)$delta;
        if ($barang_id <= 0 || $delta === 0) return false;


        $this->db->set('stok', 'stok + (' . $delta . ')', false)
            ->where('barang_id', $barang_id)
            ->update('barang');
        return $this->db->affected_rows() >= 0;
    }

    private function _handle_upload($field_name)
    {
        $config['upload_path']   = FCPATH . 'assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = true;

        $this->upload->initialize($config);
        if (!$this->upload->do_upload($field_name)) {
            return $this->_fail($this->upload->display_errors('', ''));
        }
        $data = $this->upload->data();
        return 'assets/img/' . $data['file_name'];
    }

    private function _respond($data, $status = 200)
    {
        if ($this->_is_json_request()) {
            return $this->_json_response(['status' => true, 'data' => $data], $status);
        }
        $this->session->set_flashdata('message', 'Operasi berhasil');
        redirect('barang');
    }

    private function _success($message, $extra = [])
    {
        if ($this->_is_json_request()) {
            return $this->_json_response(array_merge(['status' => true, 'message' => $message], $extra), 200);
        }
        $this->session->set_flashdata('message', $message);
        redirect('barang');
    }

    private function _fail($message, $status = 400)
    {
        if ($this->_is_json_request()) {
            return $this->_json_response(['status' => false, 'message' => $message], $status);
        }
        $this->session->set_flashdata('error', $message);
        redirect('barang');
    }

    private function _json_response($payload, $status = 200)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
            ->_display();
        exit;
    }

    private function _is_json_request()
    {
        $accept = $this->input->get_request_header('Accept');
        $xhr    = $this->input->is_ajax_request();
        return $xhr || (is_string($accept) && stripos($accept, 'application/json') !== false);
    }
}
