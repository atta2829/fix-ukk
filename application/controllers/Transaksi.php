<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->_check_login();
        $this->load->model('Peminjaman_model');
        $this->load->model('Buku_model');
        $this->load->model('Anggota_model');
    }

    private function _check_login() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        $data['title'] = 'Kelola Transaksi';
        $data['transaksi'] = $this->Peminjaman_model->get_all_with_detail('dipinjam');
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/transaksi/index', $data);
        $this->load->view('templates/footer');
    }

    public function history() {
        $data['title'] = 'Riwayat Transaksi';
        $data['transaksi'] = $this->Peminjaman_model->get_all_with_detail('dikembalikan');
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/transaksi/history', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        $this->form_validation->set_rules('id_anggota', 'Anggota', 'required');
        $this->form_validation->set_rules('id_buku', 'Buku', 'required');
        $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Pinjam', 'required');
        $this->form_validation->set_rules('tanggal_kembali', 'Tanggal Kembali', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Transaksi';
            $data['anggota'] = $this->Anggota_model->get_all();
            $data['buku'] = $this->Buku_model->get_available();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar_admin', $data);
            $this->load->view('admin/transaksi/tambah', $data);
            $this->load->view('templates/footer');
        } else {
            $id_buku = $this->input->post('id_buku');
            
            // Cek stok buku
            $buku = $this->Buku_model->get_by_id($id_buku);
            if ($buku['stok'] < 1) {
                $this->session->set_flashdata('error', 'Stok buku tidak tersedia!');
                redirect('transaksi/tambah');
            }

            $data = array(
                'id_anggota' => $this->input->post('id_anggota'),
                'id_buku' => $id_buku,
                'tanggal_pinjam' => $this->input->post('tanggal_pinjam'),
                'tanggal_kembali' => $this->input->post('tanggal_kembali'),
                'status' => 'dipinjam'
            );

            $id_transaksi = $this->Peminjaman_model->insert($data);
            
            // Notifikasi untuk siswa
            $this->db->insert('notifikasi', [
                'user_id' => $data['id_anggota'],
                'role' => 'siswa',
                'title' => 'Buku Dipinjamkan',
                'message' => 'Admin telah mencatat peminjaman buku "' . $buku['judul'] . '" untuk Anda.',
                'transaksi_id' => $id_transaksi
            ]);

            // Notifikasi untuk admin
            $id_user = $this->session->userdata('user_id');
            if ($id_user) {
                $this->db->insert('notifikasi', [
                    'user_id' => $id_user,
                    'role' => 'admin',
                    'title' => 'Transaksi Peminjaman',
                    'message' => 'Peminjaman buku "' . $buku['judul'] . '" untuk anggota ID ' . $data['id_anggota'] . ' telah dicatat.',
                    'transaksi_id' => $id_transaksi
                ]);
            }
            
            // Kurangi stok buku
            $this->Buku_model->update($id_buku, array('stok' => $buku['stok'] - 1));

            $this->session->set_flashdata('success', 'Transaksi peminjaman berhasil ditambahkan!');
            redirect('transaksi');
        }
    }

    public function detail($id) {
        $data['title'] = 'Detail Transaksi';
        $data['transaksi'] = $this->Peminjaman_model->get_by_id_with_detail($id);
        
        if (!$data['transaksi']) {
            show_404();
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/transaksi/detail', $data);
        $this->load->view('templates/footer');
    }

    public function konfirmasi($id) {
        $transaksi = $this->Peminjaman_model->get_by_id($id);
        
        if (!$transaksi) {
            show_404();
        }

        // Update status menjadi dikembalikan
        $today = date('Y-m-d');
        $denda = 0;

        // Hitung denda jika terlambat (Rp 1000/hari)
        if (strtotime($today) > strtotime($transaksi['tanggal_kembali'])) {
            $diff = (strtotime($today) - strtotime($transaksi['tanggal_kembali'])) / (60 * 60 * 24);
            $denda = $diff * 1000;
        }

        $update_data = array(
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => $today,
            'denda' => $denda
        );

        $this->Peminjaman_model->update($id, $update_data);

        // Tambah stok buku
        $buku = $this->Buku_model->get_by_id($transaksi['id_buku']);
        $this->Buku_model->update($transaksi['id_buku'], array('stok' => $buku['stok'] + 1));
        
        $siswa = $this->db->get_where('anggota', ['id' => $transaksi['id_anggota']])->row_array();

        // Notifikasi untuk siswa
        $this->db->insert('notifikasi', [
            'user_id' => $transaksi['id_anggota'],
            'role' => 'siswa',
            'title' => 'Pengembalian Buku',
            'message' => 'Anda telah berhasil mengembalikan buku "' . $buku['judul'] . '" pada ' . date('d M Y') . '.',
            'transaksi_id' => $id
        ]);

        // Notifikasi untuk admin
        $admins = $this->db->get_where('users', ['role' => 'admin'])->result_array();
        foreach ($admins as $admin) {
            $this->db->insert('notifikasi', [
                'user_id' => $admin['id'],
                'role' => 'admin',
                'title' => 'Pengembalian Buku',
                'message' => 'Siswa ' . $siswa['nama'] . ' telah mengembalikan buku "' . $buku['judul'] . '".',
                'transaksi_id' => $id
            ]);
        }

        $this->session->set_flashdata('success', 'Buku berhasil dikembalikan!' . ($denda > 0 ? ' Denda: Rp ' . number_format($denda, 0, ',', '.') : ''));
        redirect('transaksi');
    }

    public function hapus($id) {
        $transaksi = $this->Peminjaman_model->get_by_id($id);
        
        if (!$transaksi) {
            show_404();
        }

        // Jika masih dipinjam, kembalikan stok
        if ($transaksi['status'] == 'dipinjam') {
            $buku = $this->Buku_model->get_by_id($transaksi['id_buku']);
            $this->Buku_model->update($transaksi['id_buku'], array('stok' => $buku['stok'] + 1));
        }

        $this->Peminjaman_model->delete($id);
        $this->session->set_flashdata('success', 'Transaksi berhasil dihapus!');
        redirect('transaksi');
    }

    public function cetak_struk($id) {
        $data['title'] = 'Bukti Peminjaman';
        $data['t'] = $this->Peminjaman_model->get_by_id_with_detail($id);
        
        if (!$data['t']) show_404();

        // Tambah notifikasi
        $id_user = $this->session->userdata('user_id');
        if ($id_user) {
            $this->db->insert('notifikasi', [
                'user_id' => $id_user,
                'role' => 'admin',
                'title' => 'Cetak Struk',
                'message' => 'Struk transaksi untuk Peminjaman dengan ID ' . $id . ' (' . $data['t']['judul'] . ') telah dicetak.'
            ]);
        }
        
        $this->load->view('admin/transaksi/cetak_struk', $data);
    }

    public function cetak() {
        $filter_type = $this->input->get('filter_type');
        $start = $this->input->get('start_date');
        $end = $this->input->get('end_date');
        
        if ($filter_type == 'harian') {
            $start = date('Y-m-d');
            $end = date('Y-m-d');
        } elseif ($filter_type == 'bulanan') {
            $start = date('Y-m-01');
            $end = date('Y-m-t');
        } elseif ($filter_type == 'tahunan') {
            $start = date('Y-01-01');
            $end = date('Y-12-31');
        }
        
        if ($start && $end) {
            $data['title'] = 'Laporan Transaksi (' . date('d/m/Y', strtotime($start)) . ' - ' . date('d/m/Y', strtotime($end)) . ')';
        } else {
            $data['title'] = 'Cetak Semua Laporan Transaksi';
        }
        
        $data['transaksi'] = $this->Peminjaman_model->get_reports($start, $end);

        // Tambah notifikasi
        $id_user = $this->session->userdata('user_id');
        if ($id_user) {
            $this->db->insert('notifikasi', [
                'user_id' => $id_user,
                'role' => 'admin',
                'title' => 'Cetak Laporan',
                'message' => 'Laporan transaksi telah berhasil dicetak.'
            ]);
        }

        $this->load->view('admin/transaksi/cetak', $data);
    }
}
