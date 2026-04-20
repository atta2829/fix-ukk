<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Favorit_model extends CI_Model {
    private $table = 'favorit';

    public function get_user_favorites($id_anggota) {
        $this->db->select('buku.*, favorit.id as favorit_id');
        $this->db->from($this->table);
        $this->db->join('buku', 'buku.id = favorit.id_buku');
        $this->db->where('favorit.id_anggota', $id_anggota);
        $this->db->order_by('favorit.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function check_favorite($id_anggota, $id_buku) {
        $this->db->where('id_anggota', $id_anggota);
        $this->db->where('id_buku', $id_buku);
        return $this->db->get($this->table)->num_rows() > 0;
    }

    public function toggle_favorite($id_anggota, $id_buku) {
        if ($this->check_favorite($id_anggota, $id_buku)) {
            // Remove from favorites
            $this->db->where('id_anggota', $id_anggota);
            $this->db->where('id_buku', $id_buku);
            $this->db->delete($this->table);
            return 'removed';
        } else {
            // Add to favorites
            $this->db->insert($this->table, [
                'id_anggota' => $id_anggota,
                'id_buku' => $id_buku
            ]);
            return 'added';
        }
    }
}
