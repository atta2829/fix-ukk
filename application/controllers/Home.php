<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Buku_model');
    }

    public function index() {
        $keyword = $this->input->get('q');

        if ($keyword) {
            // Lakukan pencarian
            $this->db->like('judul', $keyword);
            $this->db->or_like('pengarang', $keyword);
            $this->db->or_like('kategori', $keyword);
            $this->db->order_by('judul', 'ASC');
            $data['buku'] = $this->db->get('buku')->result_array();
            $data['keyword'] = $keyword;
        } else {
            // Tampilkan semua buku
            $this->db->order_by('is_popular', 'DESC');
            $this->db->order_by('judul', 'ASC');
            $data['buku'] = $this->db->get('buku')->result_array();
            $data['keyword'] = '';
        }

        $this->load->view('home/index', $data);
    }
    public function search_ajax() {
        $keyword = $this->input->post('keyword');

        if (!empty($keyword)) {
            $this->db->like('judul', $keyword);
            $this->db->or_like('pengarang', $keyword);
            $this->db->or_like('kategori', $keyword);
            $this->db->order_by('judul', 'ASC');
            $data['buku'] = $this->db->get('buku')->result_array();
            $data['keyword'] = $keyword;
        } else {
            $this->db->order_by('is_popular', 'DESC');
            $this->db->order_by('judul', 'ASC');
            $data['buku'] = $this->db->get('buku')->result_array();
            $data['keyword'] = '';
        }

        $this->load->view('home/partial_buku', $data);
    }
}
