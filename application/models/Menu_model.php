<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {

    // Fungsi untuk mengambil semua menu yang tersedia, difilter berdasarkan kategori
    public function get_menu_by_kategori($kategori) {
        $this->db->where('Kategori', $kategori);
        $this->db->where('Status', 'tersedia'); // Hanya tampilkan yang tersedia
        $this->db->order_by('NamaMenu', 'ASC');
        return $this->db->get('menu')->result_array();
    }

    // Fungsi untuk mengambil detail menu berdasarkan ID
    public function get_menu_by_id($id_menu) {
        $this->db->where('IdMenu', $id_menu);
        return $this->db->get('menu')->row_array();
    }

    public function get_all_menus() {
        return $this->db->order_by('Kategori', 'ASC')->get('menu')->result_array();
    }
    
    // Fungsi baru: C (Create)
    public function add_menu($data) {
        return $this->db->insert('menu', $data);
    }

    // Fungsi baru: D (Delete)
    public function delete_menu($id) {
        $this->db->where('IdMenu', $id);
        return $this->db->delete('menu');
    }

    // Fungsi baru: U (Update)
    public function update_menu($id, $data) {
        $this->db->where('IdMenu', $id);
        return $this->db->update('menu', $data);
    }
}