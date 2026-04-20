<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            $role = $this->session->userdata('role');
            if ($role == 'admin') {
                redirect('admin');
            } else {
                redirect('siswa');
            }
        }
        $this->load->view('auth/login');
    }

    public function login() {
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->Auth_model->login($username, $password);

            if ($user) {
                if ($user['role'] == 'siswa' && isset($user['is_active']) && $user['is_active'] == 0) {
                    $this->session->set_flashdata('error', 'Email belum diverifikasi! Silakan cek email Anda.');
                    redirect('auth');
                }

                $session_data = array(
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'id_anggota' => $user['id_anggota'],
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($session_data);

                if ($user['role'] == 'admin') {
                    redirect('admin');
                } else {
                    redirect('siswa');
                }
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('auth');
            }
        }
    }

    public function register() {
        $this->form_validation->set_rules('nis', 'NIS', 'required|trim|is_unique[anggota.nis]');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $data['is_register'] = true;
            $this->load->view('auth/login', $data);
        } else {
            $data_anggota = array(
                'nis' => $this->input->post('nis'),
                'nama' => $this->input->post('nama'),
                'kelas' => $this->input->post('kelas')
            );
            $id_anggota = $this->Auth_model->register_anggota($data_anggota);

            if ($id_anggota) {
                $email = $this->input->post('email');
                $data_user = array(
                    'username' => $this->input->post('nis'),
                    'email' => $email,
                    'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'role' => 'siswa',
                    'id_anggota' => $id_anggota,
                    'is_active' => 0
                );
                $this->Auth_model->register_user($data_user);

                $otp_code = sprintf("%06d", mt_rand(1, 999999));
                $user_token = [
                    'email' => $email,
                    'token' => $otp_code,
                    'date_created' => time()
                ];
                $this->db->insert('user_token', $user_token);
                $this->_sendEmail($otp_code, 'verify', $email);

                $this->session->set_userdata('verify_email', $email);
                $this->session->set_flashdata('success', 'Registrasi berhasil! Masukkan kode OTP yang dikirim ke email Anda (' . $email . ').');
                redirect('auth/otp_verify');
            } else {
                $this->session->set_flashdata('error', 'Registrasi gagal!');
                $data['is_register'] = true;
                $this->load->view('auth/login', $data);
            }
        }
    }

    private function _sendEmail($token, $type, $email) {
        $config = [
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_user' => 'atares592@gmail.com', // GANTI DENGAN EMAIL GMAIL AKTIF 
            'smtp_pass' => 'oigr jzkm pgse gndj',   // GANTI DENGAN APP PASSWORD GMAIL
            'smtp_port' => 465,
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            'newline'   => "\r\n"
        ];
        $this->load->library('email', $config);
        $this->email->initialize($config);
        $this->email->from('no-reply@myperpustakaan.com', 'My Perpustakaan');
        $this->email->to($email);

        if ($type == 'verify') {
            $this->email->subject('Verifikasi Kode OTP Akun');
            $this->email->message('Kode OTP Anda adalah: <b style="font-size:24px;">' . $token . '</b><br><br>Gunakan 6 digit kode ini pada halaman verifikasi OTP untuk mengaktifkan akun Anda.');
        } else if ($type == 'forgot') {
            $this->email->subject('Reset Password');
            $this->email->message('Klik tautan ini untuk reset password Anda : <a href="' . base_url() . 'auth/reset_password?email=' . $email . '&token=' . urlencode($token) . '">Reset Password</a>');
        }

        if ($this->email->send()) {
            return true;
        } else {
            return false;
        }
    }

    public function otp_verify() {
        if (!$this->session->userdata('verify_email')) {
            redirect('auth');
        }
        
        $email = $this->session->userdata('verify_email');
        
        $this->form_validation->set_rules('otp', 'Kode OTP', 'required|trim|min_length[6]|max_length[6]');
        
        if ($this->form_validation->run() == false) {
            $data['email'] = $email;
            $this->load->view('auth/otp_verify', $data);
        } else {
            $otp = $this->input->post('otp');
            $user = $this->db->get_where('users', ['email' => $email])->row_array();
            
            if ($user && $user['is_active'] == 0) {
                $user_token = $this->db->get_where('user_token', ['email' => $email, 'token' => $otp])->row_array();
                if ($user_token) {
                    if (time() - $user_token['date_created'] < (60 * 60 * 24)) {
                        $this->db->set('is_active', 1);
                        $this->db->where('email', $email);
                        $this->db->update('users');
                        $this->db->delete('user_token', ['email' => $email]);
                        $this->session->unset_userdata('verify_email');
                        $this->session->set_flashdata('success', 'Akun mu berhasil diaktivasi! Silakan login.');
                        redirect('auth');
                    } else {
                        $this->db->delete('users', ['email' => $email]);
                        $this->db->delete('user_token', ['email' => $email]);
                        $this->session->unset_userdata('verify_email');
                        $this->session->set_flashdata('error', 'Aktivasi gagal! OTP kadaluarsa. Silakan registrasi ulang.');
                        redirect('auth');
                    }
                } else {
                    $this->session->set_flashdata('error', 'Kode OTP salah!');
                    redirect('auth/otp_verify');
                }
            } else {
                $this->session->unset_userdata('verify_email');
                $this->session->set_flashdata('error', 'Akun sudah aktif atau email tidak ditemukan.');
                redirect('auth');
            }
        }
    }

    public function forgot_password() {
        if ($this->session->userdata('logged_in')) {
            redirect('siswa');
        }
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        
        if ($this->form_validation->run() == false) {
            $this->load->view('auth/forgot_password');
        } else {
            $email = $this->input->post('email');
            $user = $this->db->get_where('users', ['email' => $email, 'is_active' => 1])->row_array();
            if ($user) {
                $token = base64_encode(random_bytes(32));
                $user_token = [
                    'email' => $email,
                    'token' => $token,
                    'date_created' => time()
                ];
                $this->db->insert('user_token', $user_token);
                $this->_sendEmail($token, 'forgot', $email);
                
                $this->session->set_flashdata('success', 'Silakan cek email Anda untuk reset password.');
                redirect('auth/forgot_password');
            } else {
                $this->session->set_flashdata('error', 'Email tidak terdaftar atau belum diaktivasi.');
                redirect('auth/forgot_password');
            }
        }
    }

    public function reset_password() {
        $email = $this->input->get('email');
        $token = $this->input->get('token');
        
        $user = $this->db->get_where('users', ['email' => $email])->row_array();
        if ($user) {
            $user_token = $this->db->get_where('user_token', ['token' => $token])->row_array();
            if ($user_token) {
                $this->session->set_userdata('reset_email', $email);
                $this->change_password();
            } else {
                $this->session->set_flashdata('error', 'Reset password gagal! Token tidak valid.');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('error', 'Reset password gagal! Email salah.');
            redirect('auth');
        }
    }

    public function change_password() {
        if (!$this->session->userdata('reset_email')) {
            redirect('auth');
        }
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|trim|matches[password]');
        
        if ($this->form_validation->run() == false) {
            $this->load->view('auth/reset_password');
        } else {
            $password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            $email = $this->session->userdata('reset_email');
            
            $this->db->set('password', $password);
            $this->db->where('email', $email);
            $this->db->update('users');
            
            $this->db->delete('user_token', ['email' => $email]);
            $this->session->unset_userdata('reset_email');
            
            $this->session->set_flashdata('success', 'Password berhasil diubah, silakan login!');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
