<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Meja_model extends CI_Model {

    public function get_all_meja() {
        return $this->db->order_by('nomor_meja', 'ASC')->get('meja')->result_array();
    }

    public function get_meja_by_id($id) {
        $this->db->where('id_meja', $id);
        return $this->db->get('meja')->row_array();
    }

    public function get_meja_by_nomor($nomor_meja) {
        $this->db->where('nomor_meja', $nomor_meja);
        return $this->db->get('meja')->row_array();
    }

    public function add_meja($data) {
        return $this->db->insert('meja', $data);
    }

    public function update_meja($id, $data) {
        $this->db->where('id_meja', $id);
        return $this->db->update('meja', $data);
    }

    public function delete_meja($id) {
        $this->db->where('id_meja', $id);
        return $this->db->delete('meja');
    }

    public function update_status($nomor_meja, $status) {
        $this->db->where('nomor_meja', $nomor_meja);
        return $this->db->update('meja', ['status' => $status]);
    }

    public function get_statistics() {
        $stats = array();
        
        // Total meja
        $stats['total'] = $this->db->count_all('meja');
        
        // Meja tersedia
        $stats['tersedia'] = $this->db->where('status', 'tersedia')->from('meja')->count_all_results();
        
        // Meja terisi
        $stats['terisi'] = $this->db->where('status', 'terisi')->from('meja')->count_all_results();
        
        // Total kapasitas
        $this->db->select_sum('kapasitas');
        $query = $this->db->get('meja');
        $stats['total_kapasitas'] = $query->row()->kapasitas ?? 0;
        
        return $stats;
    }
}