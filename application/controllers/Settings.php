<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('Anggota_model');
        // Asumsi ada model Admin, jika tidak kita akan tangani khusus.
        // Tapi kita akan buat view yg agnostic data untuk fungsionalitas dasar
    }

    public function index() {
        $role = $this->session->userdata('role');
        $id = ($role == 'siswa') ? $this->session->userdata('id_anggota') : null;
        
        $data['title'] = 'Pengaturan Profil';
        $data['role'] = $role;
        $data['username'] = $this->session->userdata('username');
        
        if ($role == 'siswa' && $id) {
            $data['user_data'] = $this->Anggota_model->get_by_id($id);
        } else {
            $id_user = $this->session->userdata('user_id');
            $this->db->where('id', $id_user);
            $user_info = $this->db->get('users')->row_array();
            $data['user_data'] = array(
                'nama' => $user_info['username'],
                'avatar' => $user_info['avatar'],
                'telepon' => $user_info['telepon'],
                'alamat' => $user_info['alamat'],
                'email' => 'admin@perpustakaan.local'
            );
        }

        // Layout requirements
        $this->load->view('templates/header', $data);
        if ($role == 'admin') {
            $this->load->view('templates/sidebar_admin', $data);
        } else {
            $this->load->view('templates/sidebar_siswa', $data);
        }
        $this->load->view('settings/index', $data);
        $this->load->view('templates/footer');
    }

    public function upload_avatar() {
        // Logika upload file ke ./uploads/avatars/
        // Placeholder, redirect kembali ke settings
        $this->session->set_flashdata('success', 'Avatar siap diunggah! Pindahkan logic simpan ke DB anda.');
        redirect('settings');
    }

    public function update() {
        $role = $this->session->userdata('role');
        $id = ($role == 'siswa') ? $this->session->userdata('id_anggota') : null;
        
        $nama = $this->input->post('nama');
        $bio = $this->input->post('bio');

        if (empty($nama)) {
            $this->session->set_flashdata('error', 'Display Name tidak boleh kosong!');
            redirect('settings');
            return;
        }

        // Handle File upload atau reset avatar
        $avatar_name = '';
        $delete_avatar = $this->input->post('delete_avatar');
        $custom_svg = $this->input->post('custom_svg');

        if ($delete_avatar == '1') {
            if (!empty($custom_svg)) {
                $filename = 'default_' . uniqid() . '.svg';
                file_put_contents('./assets/img/avatar/' . $filename, $custom_svg);
                $avatar_name = $filename;
            } else {
                $avatar_name = 'default.png'; // Men-trigger fallback inisial pada views
            }
        } else if (!empty($_FILES['avatar']['name'])) {
            $config['upload_path']   = './assets/img/avatar/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('avatar')) {
                $upload_data = $this->upload->data();
                $avatar_name = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal upload avatar: ' . $this->upload->display_errors('',''));
                redirect('settings');
                return;
            }
        }

        if ($role == 'siswa' && $id) {
            $update_data = ['nama' => $nama];
            if ($avatar_name) {
                $update_data['avatar'] = $avatar_name;
            }
            if ($this->input->post('telepon')) $update_data['telepon'] = $this->input->post('telepon');
            if ($this->input->post('alamat')) $update_data['alamat'] = $this->input->post('alamat');
            $this->Anggota_model->update($id, $update_data);
            
            // Password & Email update in users table
            $user_update = [];
            if ($this->input->post('email')) $user_update['email'] = $this->input->post('email');
            if ($this->input->post('password')) $user_update['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            if (!empty($user_update)) {
                $this->db->where('id', $this->session->userdata('user_id'));
                $this->db->update('users', $user_update);
            }
            
            if ($avatar_name) {
                $this->db->insert('notifikasi', [
                    'user_id' => $id,
                    'role' => 'siswa',
                    'title' => 'Avatar Diperbarui',
                    'message' => 'Anda telah berhasil memperbarui gambar profil (avatar) Anda.'
                ]);
            }
        } else if ($role == 'admin') {
            // Tabel users untuk admin
            $id_user = $this->session->userdata('user_id');
            if ($id_user) {
                $update_data = ['username' => $nama];
                if ($avatar_name) {
                    $update_data['avatar'] = $avatar_name;
                }
                if ($this->input->post('telepon')) $update_data['telepon'] = $this->input->post('telepon');
                if ($this->input->post('alamat')) $update_data['alamat'] = $this->input->post('alamat');
                if ($this->input->post('email')) $update_data['email'] = $this->input->post('email');
                if ($this->input->post('password')) $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
                
                $this->db->where('id', $id_user);
                $this->db->update('users', $update_data);
                $this->session->set_userdata('username', $nama);

                if ($avatar_name) {
                    $this->db->insert('notifikasi', [
                        'user_id' => $id_user,
                        'role' => 'admin',
                        'title' => 'Avatar Diperbarui',
                        'message' => 'Gambar profil Anda telah berhasil diperbarui.'
                    ]);
                }
            }
        }

        $this->session->set_flashdata('success', 'Preferensi profil berhasil diperbarui!');
        redirect('settings');
    }
}
