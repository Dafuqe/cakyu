<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    // Ambil laporan penjualan berdasarkan filter tanggal
    public function get_sales_report($date_from = null, $date_to = null, $status = 'all') {
        $this->db->select('
            orders.IdOrder,
            orders.TanggalOrder,
            orders.TotalHarga,
            orders.Status,
            orders.Catatan,
            customersession.NamaPelanggan,
            customersession.NomorMeja,
            payment.Metode as MetodePembayaran
        ');
        $this->db->from('orders');
        $this->db->join('customersession', 'orders.IdSession = customersession.IdSession', 'left');
        $this->db->join('payment', 'orders.IdOrder = payment.IdOrder', 'left');
        
        // Filter berdasarkan tanggal
        if ($date_from && $date_to) {
            $this->db->where('DATE(orders.TanggalOrder) >=', $date_from);
            $this->db->where('DATE(orders.TanggalOrder) <=', $date_to);
        }
        
        // Filter berdasarkan status
        if ($status != 'all') {
            $this->db->where('orders.Status', $status);
        }
        
        $this->db->group_by('orders.IdOrder');
        $this->db->order_by('orders.TanggalOrder', 'DESC');
        return $this->db->get()->result_array();
    }

    // Ambil detail item pesanan untuk laporan detail
    public function get_order_items($id_order) {
        $this->db->select('
            orderdetail.Jumlah as Quantity,
            orderdetail.SubTotal as Subtotal,
            orderdetail.Catatan,
            menu.NamaMenu,
            menu.Kategori,
            menu.Harga
        ');
        $this->db->from('orderdetail');
        $this->db->join('menu', 'orderdetail.IdMenu = menu.IdMenu', 'left');
        $this->db->where('orderdetail.IdOrder', $id_order);
        return $this->db->get()->result_array();
    }

    // Statistik ringkasan penjualan
    public function get_sales_summary($date_from = null, $date_to = null) {
        $this->db->select('
            COUNT(IdOrder) as total_transaksi,
            SUM(TotalHarga) as total_pendapatan,
            AVG(TotalHarga) as rata_rata_transaksi
        ');
        $this->db->from('orders');
        $this->db->where('Status', 'Selesai');
        
        if ($date_from && $date_to) {
            $this->db->where('DATE(TanggalOrder) >=', $date_from);
            $this->db->where('DATE(TanggalOrder) <=', $date_to);
        }
        
        return $this->db->get()->row_array();
    }

    // Menu terlaris
    public function get_top_selling_menu($date_from = null, $date_to = null, $limit = 10) {
        $this->db->select('
            menu.NamaMenu,
            menu.Kategori,
            menu.Harga,
            SUM(orderdetail.Jumlah) as total_terjual,
            SUM(orderdetail.SubTotal) as total_pendapatan
        ');
        $this->db->from('orderdetail');
        $this->db->join('menu', 'orderdetail.IdMenu = menu.IdMenu', 'left');
        $this->db->join('orders', 'orderdetail.IdOrder = orders.IdOrder', 'left');
        $this->db->where('orders.Status', 'Selesai');
        
        if ($date_from && $date_to) {
            $this->db->where('DATE(orders.TanggalOrder) >=', $date_from);
            $this->db->where('DATE(orders.TanggalOrder) <=', $date_to);
        }
        
        $this->db->group_by('orderdetail.IdMenu');
        $this->db->order_by('total_terjual', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result_array();
    }

    // Pendapatan per kategori
    public function get_revenue_by_category($date_from = null, $date_to = null) {
        $this->db->select('
            menu.Kategori,
            COUNT(DISTINCT orders.IdOrder) as jumlah_transaksi,
            SUM(orderdetail.Jumlah) as total_item,
            SUM(orderdetail.SubTotal) as total_pendapatan
        ');
        $this->db->from('orderdetail');
        $this->db->join('menu', 'orderdetail.IdMenu = menu.IdMenu', 'left');
        $this->db->join('orders', 'orderdetail.IdOrder = orders.IdOrder', 'left');
        $this->db->where('orders.Status', 'Selesai');
        
        if ($date_from && $date_to) {
            $this->db->where('DATE(orders.TanggalOrder) >=', $date_from);
            $this->db->where('DATE(orders.TanggalOrder) <=', $date_to);
        }
        
        $this->db->group_by('menu.Kategori');
        $this->db->order_by('total_pendapatan', 'DESC');
        
        return $this->db->get()->result_array();
    }

    // Penjualan per metode pembayaran
    public function get_payment_method_stats($date_from = null, $date_to = null) {
        $this->db->select('
            payment.Metode as MetodePembayaran,
            COUNT(orders.IdOrder) as jumlah_transaksi,
            SUM(orders.TotalHarga) as total_nilai
        ');
        $this->db->from('orders');
        $this->db->join('payment', 'orders.IdOrder = payment.IdOrder', 'left');
        $this->db->where('orders.Status', 'Selesai');
        $this->db->where('payment.Metode IS NOT NULL');
        
        if ($date_from && $date_to) {
            $this->db->where('DATE(orders.TanggalOrder) >=', $date_from);
            $this->db->where('DATE(orders.TanggalOrder) <=', $date_to);
        }
        
        $this->db->group_by('payment.Metode');
        $this->db->order_by('total_nilai', 'DESC');
        
        return $this->db->get()->result_array();
    }

    // Grafik penjualan harian
    public function get_daily_sales_chart($date_from, $date_to) {
        $this->db->select("
            DATE(TanggalOrder) as tanggal,
            COUNT(IdOrder) as jumlah_transaksi,
            SUM(TotalHarga) as total_pendapatan
        ");
        $this->db->from('orders');
        $this->db->where('Status', 'Selesai');
        $this->db->where('DATE(TanggalOrder) >=', $date_from);
        $this->db->where('DATE(TanggalOrder) <=', $date_to);
        $this->db->group_by('DATE(TanggalOrder)');
        $this->db->order_by('tanggal', 'ASC');
        
        return $this->db->get()->result_array();
    }

    // Statistik tambahan: Pesanan per meja
    public function get_table_statistics($date_from = null, $date_to = null) {
        $this->db->select('
            customersession.NomorMeja,
            COUNT(orders.IdOrder) as jumlah_pesanan,
            SUM(orders.TotalHarga) as total_pendapatan
        ');
        $this->db->from('orders');
        $this->db->join('customersession', 'orders.IdSession = customersession.IdSession', 'left');
        $this->db->where('orders.Status', 'Selesai');
        
        if ($date_from && $date_to) {
            $this->db->where('DATE(orders.TanggalOrder) >=', $date_from);
            $this->db->where('DATE(orders.TanggalOrder) <=', $date_to);
        }
        
        $this->db->group_by('customersession.NomorMeja');
        $this->db->order_by('total_pendapatan', 'DESC');
        $this->db->limit(10);
        
        return $this->db->get()->result_array();
    }

    // Waktu tersibuk (jam dengan pesanan terbanyak)
    public function get_busy_hours($date_from = null, $date_to = null) {
        $this->db->select("
            HOUR(TanggalOrder) as jam,
            COUNT(IdOrder) as jumlah_pesanan,
            SUM(TotalHarga) as total_pendapatan
        ");
        $this->db->from('orders');
        $this->db->where('Status', 'Selesai');
        
        if ($date_from && $date_to) {
            $this->db->where('DATE(TanggalOrder) >=', $date_from);
            $this->db->where('DATE(TanggalOrder) <=', $date_to);
        }
        
        $this->db->group_by('HOUR(TanggalOrder)');
        $this->db->order_by('jam', 'ASC');
        
        return $this->db->get()->result_array();
    }
}