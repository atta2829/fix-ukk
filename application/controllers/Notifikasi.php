<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index() {
        $role = $this->session->userdata('role');
        $id = ($role == 'siswa') ? $this->session->userdata('id_anggota') : $this->session->userdata('user_id');
        
        $data['title'] = 'Semua Notifikasi';
        
        $this->db->order_by('created_at', 'DESC');
        $this->db->where('role', $role);
        // Untuk admin, kadang notifikasi bersifat global (tanpa user_id). Kita ambil yg spesifik user_id atau null
        if ($role == 'siswa') {
            $this->db->where('user_id', $id);
        } else {
            $this->db->group_start()
                     ->where('user_id', $id)
                     ->or_where('user_id', NULL)
                     ->group_end();
        }
        
        $data['notifikasi'] = $this->db->get('notifikasi')->result_array();
        
        $this->load->model('Peminjaman_model');
        foreach ($data['notifikasi'] as &$n) {
            if (!empty($n['transaksi_id'])) {
                $n['transaksi_detail'] = $this->Peminjaman_model->get_by_id_with_detail($n['transaksi_id']);
            }
        }
        // Tandai semua dibaca
        if (!empty($data['notifikasi'])) {
            $this->db->where('role', $role);
            if ($role == 'siswa') {
                $this->db->where('user_id', $id);
            } else {
                $this->db->group_start()
                         ->where('user_id', $id)
                         ->or_where('user_id', NULL)
                         ->group_end();
            }
            $this->db->update('notifikasi', ['is_read' => 1]);
        }
        
        $this->load->view('templates/header', $data);
        if ($role == 'admin') {
            $this->load->view('templates/sidebar_admin', $data);
        } else {
            $this->load->view('templates/sidebar_siswa', $data);
        }
        $this->load->view('notifikasi/index', $data);
        $this->load->view('templates/footer');
    }

    public function bersihkan() {
        $role = $this->session->userdata('role');
        $id = ($role == 'siswa') ? $this->session->userdata('id_anggota') : $this->session->userdata('user_id');
        
        $this->db->where('role', $role);
        if ($role == 'siswa') {
            $this->db->where('user_id', $id);
        } else {
            $this->db->group_start()
                     ->where('user_id', $id)
                     ->or_where('user_id', NULL)
                     ->group_end();
        }
        $this->db->delete('notifikasi');
        
        $this->session->set_flashdata('success', 'Semua notifikasi berhasil dibersihkan.');
        redirect('notifikasi');
    }
}
