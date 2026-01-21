<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    // Fungsi untuk mendapatkan atau membuat session pelanggan
    public function get_session_id($nomor_meja, $nama_pelanggan) {
        // Cek apakah ada session aktif untuk meja ini
        $this->db->where('NomorMeja', $nomor_meja);
        $this->db->order_by('WaktuAkses', 'DESC');
        $existing_session = $this->db->get('customersession', 1)->row_array();
        
        if ($existing_session) {
            // Jika ada session dalam 24 jam terakhir, gunakan yang lama
            $waktu_akses = strtotime($existing_session['WaktuAkses']);
            $sekarang = time();
            $selisih_jam = ($sekarang - $waktu_akses) / 3600;
            
            if ($selisih_jam < 24) {
                $id_session = $existing_session['IdSession'];
                
                // Update nama pelanggan jika berbeda
                if ($existing_session['NamaPelanggan'] !== $nama_pelanggan) {
                    $this->db->where('IdSession', $id_session);
                    $this->db->update('customersession', ['NamaPelanggan' => $nama_pelanggan]);
                }
            } else {
                // Buat session baru
                $id_session = $this->create_new_session($nomor_meja, $nama_pelanggan);
            }
        } else {
            // Buat session baru
            $id_session = $this->create_new_session($nomor_meja, $nama_pelanggan);
        }
        
        // Simpan ke CI session
        $session_data = array(
            'IdSession' => $id_session,
            'NomorMeja' => $nomor_meja,
            'NamaPelanggan' => $nama_pelanggan
        );
        $this->session->set_userdata($session_data);
        
        return $id_session;
    }
    
    private function create_new_session($nomor_meja, $nama_pelanggan) {
        $data = array(
            'NomorMeja' => $nomor_meja,
            'NamaPelanggan' => $nama_pelanggan,
            'WaktuAkses' => date('Y-m-d H:i:s')
        );
        $this->db->insert('customersession', $data);
        return $this->db->insert_id();
    }

    // Fungsi untuk mendapatkan atau membuat order aktif
    public function get_or_create_order($id_session) {
        // Cari order yang belum selesai
        $this->db->where('IdSession', $id_session);
        $this->db->where_in('Status', ['Menunggu Konfirmasi', 'Diproses']);
        $this->db->order_by('TanggalOrder', 'DESC');
        $existing_order = $this->db->get('orders', 1)->row_array();
        
        if ($existing_order) {
            return $existing_order['IdOrder'];
        } else {
            // Buat order baru
            $data = array(
                'IdSession' => $id_session,
                'TanggalOrder' => date('Y-m-d H:i:s'),
                'TotalHarga' => 0,
                'Status' => 'Menunggu Konfirmasi'
            );
            $this->db->insert('orders', $data);
            return $this->db->insert_id();
        }
    }
    
    // Fungsi untuk mendapatkan detail order berdasarkan ID
    public function get_order_by_id($id_order) {
        $this->db->where('IdOrder', $id_order);
        return $this->db->get('orders')->row_array();
    }

    // Fungsi untuk mendapatkan detail pesanan dengan informasi menu
    public function get_order_details($id_order) {
        $this->db->select('orderdetail.*, menu.NamaMenu, menu.Harga, menu.Foto');
        $this->db->from('orderdetail');
        $this->db->join('menu', 'menu.IdMenu = orderdetail.IdMenu');
        $this->db->where('orderdetail.IdOrder', $id_order);
        return $this->db->get()->result_array();
    }

    // Fungsi untuk mendapatkan semua orders dengan info customer (untuk admin)
    public function get_all_orders_with_customer_info() {
        $this->db->select('orders.*, customersession.NomorMeja, customersession.NamaPelanggan, payment.Metode, payment.StatusBayar');
        $this->db->from('orders');
        $this->db->join('customersession', 'customersession.IdSession = orders.IdSession');
        $this->db->join('payment', 'payment.IdOrder = orders.IdOrder', 'left');
        $this->db->order_by('orders.TanggalOrder', 'DESC');
        return $this->db->get()->result_array();
    }

    // Fungsi untuk update status order
    public function update_order_status($id_order, $status) {
        $this->db->where('IdOrder', $id_order);
        return $this->db->update('orders', ['Status' => $status]);
    }

    // Fungsi untuk menghitung total harga order
    public function calculate_order_total($id_order) {
        $this->db->select_sum('SubTotal');
        $this->db->where('IdOrder', $id_order);
        $result = $this->db->get('orderdetail')->row_array();
        
        $total = $result['SubTotal'] ?? 0;
        
        // Update total di tabel orders
        $this->db->where('IdOrder', $id_order);
        $this->db->update('orders', ['TotalHarga' => $total]);
        
        return $total;
    }
    
    // Fungsi untuk mendapatkan riwayat order berdasarkan session
    public function get_order_history($id_session) {
        $this->db->where('IdSession', $id_session);
        $this->db->order_by('TanggalOrder', 'DESC');
        return $this->db->get('orders')->result_array();
    }
}