<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->_check_login();
        $this->load->model('Buku_model');
        $this->load->model('Peminjaman_model');
        $this->load->model('Anggota_model');
        $this->load->model('Favorit_model');
    }

    private function _check_login() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'siswa') {
            redirect('auth');
        }
    }

    public function index() {
        $id_anggota = $this->session->userdata('id_anggota');
        
        $data['title'] = 'Dashboard Siswa';
        $data['anggota'] = $this->Anggota_model->get_by_id($id_anggota);
        $data['total_pinjaman'] = $this->Peminjaman_model->count_by_anggota($id_anggota);
        $data['pinjaman_aktif'] = $this->Peminjaman_model->count_active_by_anggota($id_anggota);
        $data['riwayat_terbaru'] = $this->Peminjaman_model->get_by_anggota($id_anggota, 5);
        $data['buku_populer'] = $this->Buku_model->get_popular();
        
        // Favorite Books Data
        $favs = $this->Favorit_model->get_user_favorites($id_anggota);
        $data['favorit_ids'] = array_column($favs, 'id');
        
        // Cek Peminjaman H-1
        $active_pins = $this->db->get_where('peminjaman', ['id_anggota' => $id_anggota, 'status' => 'dipinjam'])->result_array();
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        foreach ($active_pins as $p) {
            if ($p['tanggal_kembali'] === $tomorrow) {
                // Cek apakah sudah diingatkan
                $this->db->where('user_id', $id_anggota);
                $this->db->where('role', 'siswa');
                $this->db->where('title', 'Peringatan H-1 Pengembalian');
                $this->db->like('message', 'ID Peminjaman: ' . $p['id']);
                $exists = $this->db->get('notifikasi')->num_rows();
                
                if ($exists == 0) {
                    $buku = $this->Buku_model->get_by_id($p['id_buku']);
                    $this->db->insert('notifikasi', [
                        'user_id' => $id_anggota,
                        'role' => 'siswa',
                        'title' => 'Peringatan H-1 Pengembalian',
                        'message' => 'Buku "' . $buku['judul'] . '" (ID Peminjaman: ' . $p['id'] . ') harus dikembalikan besok (' . date('d M Y', strtotime($p['tanggal_kembali'])) . '). Harap kembalikan tepat waktu.'
                    ]);
                }
            }
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_siswa', $data);
        $this->load->view('siswa/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function toggle_favorit($id_buku) {
        $id_anggota = $this->session->userdata('id_anggota');
        $status = $this->Favorit_model->toggle_favorite($id_anggota, $id_buku);
        
        if ($status == 'added') {
            $this->session->set_flashdata('success', 'Buku berhasil ditambahkan ke daftar favorit!');
        } else {
            $this->session->set_flashdata('success', 'Buku dihapus dari daftar favorit!');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function favorit() {
        $id_anggota = $this->session->userdata('id_anggota');
        
        $data['title'] = 'Buku Favorit Saya';
        $data['buku'] = $this->Favorit_model->get_user_favorites($id_anggota);
        $data['favorit_ids'] = array_column($data['buku'], 'id');
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_siswa', $data);
        $this->load->view('siswa/pinjam', $data); // Using the same catalog view
        $this->load->view('templates/footer');
    }

    public function cetak_kartu() {
        $id_anggota = $this->session->userdata('id_anggota');
        
        $data['title'] = 'Cetak Kartu Anggota';
        $data['anggota'] = $this->Anggota_model->get_by_id($id_anggota);
        
        $this->load->view('siswa/cetak_kartu', $data);
    }

}
