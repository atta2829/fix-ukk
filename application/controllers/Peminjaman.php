<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->_check_login();
        $this->load->model('Buku_model');
        $this->load->model('Peminjaman_model');
        $this->load->model('Anggota_model');
    }

    private function _check_login() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'siswa') {
            redirect('auth');
        }
    }

    public function index() {
        $data['title'] = 'Daftar Buku';
        $data['buku'] = $this->Buku_model->get_available();
        
        $this->load->model('Favorit_model');
        $favs = $this->Favorit_model->get_user_favorites($this->session->userdata('id_anggota'));
        $data['favorit_ids'] = array_column($favs, 'id');
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_siswa', $data);
        $this->load->view('siswa/pinjam', $data);
        $this->load->view('templates/footer');
    }

    public function pinjam($id_buku = null) {
        $id_buku = $this->input->post('id_buku') ? $this->input->post('id_buku') : $id_buku;
        if (!$id_buku) {
            redirect('peminjaman');
        }

        $durasi = $this->input->post('durasi') ? (int) $this->input->post('durasi') : 7;
        if ($durasi < 1) $durasi = 1;
        if ($durasi > 14) $durasi = 14;

        $id_anggota = $this->session->userdata('id_anggota');
        
        // Cek apakah sudah punya pinjaman aktif untuk buku ini
        $existing = $this->Peminjaman_model->check_existing($id_anggota, $id_buku);
        if ($existing) {
            $this->session->set_flashdata('error', 'Anda sudah meminjam buku ini dan belum dikembalikan!');
            redirect('peminjaman');
        }

        // Cek stok buku
        $buku = $this->Buku_model->get_by_id($id_buku);
        if (!$buku || $buku['stok'] < 1) {
            $this->session->set_flashdata('error', 'Stok buku tidak tersedia!');
            redirect('peminjaman');
        }

        // Proses peminjaman
        $tanggal_kembali = date('Y-m-d', strtotime('+' . $durasi . ' days'));
        
        $data = array(
            'id_anggota' => $id_anggota,
            'id_buku' => $id_buku,
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_kembali' => $tanggal_kembali,
            'status' => 'dipinjam'
        );

        $id_transaksi = $this->Peminjaman_model->insert($data);
        
        // Notifikasi untuk siswa
        $this->db->insert('notifikasi', [
            'user_id' => $id_anggota,
            'role' => 'siswa',
            'title' => 'Buku Berhasil Dipinjam',
            'message' => 'Anda telah meminjam buku "' . $buku['judul'] . '". Harap perhatikan batas waktu pengembalian.',
            'transaksi_id' => $id_transaksi
        ]);
        
        // Notifikasi untuk admin
        $admin_user = $this->db->get_where('users', ['role' => 'admin'])->row_array();
        if ($admin_user) {
            $this->db->insert('notifikasi', [
                'user_id' => $admin_user['id'],
                'role' => 'admin',
                'title' => 'Peminjaman Baru (Siswa)',
                'message' => 'Siswa (ID Anggota ' . $id_anggota . ') meminjam buku "' . $buku['judul'] . '" secara mandiri.',
                'transaksi_id' => $id_transaksi
            ]);
        }
        
        // Kurangi stok buku
        $new_stok = $buku['stok'] - 1;
        $this->Buku_model->update($id_buku, array('stok' => $new_stok));
        
        // Notifikasi ke seluruh user jika stok turun menjadi persis 5
        if ($new_stok == 5) {
            $semua_siswa = $this->db->get('anggota')->result_array();
            foreach ($semua_siswa as $siswa) {
                // Hindari mengirim ke diri sendiri jika logikanya mau diabaikan, tapi request bilang ke setiap user.
                $this->db->insert('notifikasi', [
                    'user_id' => $siswa['id'],
                    'role' => 'siswa',
                    'title' => 'Peringatan Stok Tipis!',
                    'message' => 'Buku "' . htmlspecialchars($buku['judul']) . '" menjadi sangat langka! Sisa stok saat ini hanya ' . $new_stok . ' buah. Segera pinjam sebelum kehabisan.',
                ]);
            }
        }

        $this->session->set_flashdata('success', 'Buku berhasil dipinjam! Batas pengembalian: ' . date('d/m/Y', strtotime($tanggal_kembali)));
        redirect('peminjaman/riwayat');
    }

    public function riwayat() {
        $id_anggota = $this->session->userdata('id_anggota');
        
        $data['title'] = 'Riwayat Peminjaman';
        $data['riwayat'] = $this->Peminjaman_model->get_by_anggota_with_detail($id_anggota);
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_siswa', $data);
        $this->load->view('siswa/riwayat', $data);
        $this->load->view('templates/footer');
    }

    public function kembali($id) {
        $id_anggota = $this->session->userdata('id_anggota');
        
        // Cek apakah transaksi milik user ini
        $transaksi = $this->Peminjaman_model->get_by_id($id);
        
        if (!$transaksi || $transaksi['id_anggota'] != $id_anggota) {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan!');
            redirect('peminjaman/riwayat');
        }

        if ($transaksi['status'] != 'dipinjam') {
            $this->session->set_flashdata('error', 'Buku sudah dikembalikan!');
            redirect('peminjaman/riwayat');
        }

        // Update status
        $update_data = array(
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => date('Y-m-d'),
            'denda' => 0 // Denda dihapus sesuai request
        );

        $this->Peminjaman_model->update($id, $update_data);

        // Tambah stok buku
        $buku = $this->Buku_model->get_by_id($transaksi['id_buku']);
        $new_stok = $buku['stok'] + 1;
        $this->Buku_model->update($transaksi['id_buku'], array('stok' => $new_stok));
        
        // Notifikasi pengembalian untuk siswa
        $this->db->insert('notifikasi', [
            'user_id' => $id_anggota,
            'role' => 'siswa',
            'title' => 'Buku Berhasil Dikembalikan',
            'message' => 'Anda telah mengembalikan buku "' . htmlspecialchars($buku['judul']) . '". Terima kasih!',
            'transaksi_id' => $id
        ]);
        
        // Notifikasi pengembalian untuk admin
        $admin_user = $this->db->get_where('users', ['role' => 'admin'])->row_array();
        if ($admin_user) {
            $this->db->insert('notifikasi', [
                'user_id' => $admin_user['id'],
                'role' => 'admin',
                'title' => 'Pengembalian Buku (Siswa)',
                'message' => 'Siswa dengan ID ' . $id_anggota . ' telah mengembalikan buku "' . htmlspecialchars($buku['judul']) . '".',
                'transaksi_id' => $id
            ]);
        }
        
        $this->session->set_flashdata('success', 'Buku berhasil dikembalikan!');
        redirect('peminjaman/riwayat');
    }
    
    public function perpanjang($id) {
        $id_anggota = $this->session->userdata('id_anggota');
        $transaksi = $this->Peminjaman_model->get_by_id($id);
        
        if (!$transaksi || $transaksi['id_anggota'] != $id_anggota || $transaksi['status'] != 'dipinjam') {
            $this->session->set_flashdata('error', 'Transaksi tidak valid!');
            redirect('peminjaman/riwayat');
        }
        
        $tgl_kembali_baru = date('Y-m-d', strtotime($transaksi['tanggal_kembali'] . ' + 7 days'));
        $this->Peminjaman_model->update($id, ['tanggal_kembali' => $tgl_kembali_baru]);
        
        $this->session->set_flashdata('success', 'Waktu peminjaman berhasil diperpanjang 7 hari!');
        redirect('peminjaman/riwayat');
    }
    
    public function hapus_riwayat($id) {
        $id_anggota = $this->session->userdata('id_anggota');
        $transaksi = $this->Peminjaman_model->get_by_id($id);
        
        if (!$transaksi || $transaksi['id_anggota'] != $id_anggota || $transaksi['status'] != 'dikembalikan') {
            $this->session->set_flashdata('error', 'Hanya buku yang sudah dikembalikan yang bisa dihapus riwayatnya!');
            redirect('peminjaman/riwayat');
        }
        
        $this->db->where('id', $id)->delete('transaksi');
        $this->session->set_flashdata('success', 'Riwayat peminjaman berhasil dihapus!');
        redirect('peminjaman/riwayat');
    }

    public function struk($id) {
        $id_anggota = $this->session->userdata('id_anggota');
        
        $data['title'] = 'Bukti Peminjaman';
        $data['t'] = $this->Peminjaman_model->get_by_id_with_detail($id);
        
        if (!$data['t'] || $data['t']['id_anggota'] != $id_anggota) {
            show_404();
        }

        $data['is_siswa'] = true;
        
        $this->load->view('admin/transaksi/cetak_struk', $data);
    }
}
