<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Menu_model');
        $this->load->model('Order_model');
        $this->load->model('Meja_model');
        $this->load->library('midtrans_lib');
    }

    public function index() {
        if ($this->session->userdata('IdSession')) {
            redirect('home/menu');
        }
        $this->load->view('v_session');
    }

    public function scan($nomor_meja = null) {
        if (!$nomor_meja) {
            show_404();
        }
        
        $meja = $this->Meja_model->get_meja_by_nomor($nomor_meja);
        if (!$meja) {
            show_error('Nomor meja tidak valid!');
        }
        
        $this->session->set_tempdata('scanned_table', $nomor_meja, 300);
        
        $data['nomor_meja'] = $nomor_meja;
        $this->load->view('v_session_qr', $data);
    }

    public function set_session() {
        $nomor_meja = $this->input->post('nomor_meja');
        $nama_pelanggan = $this->input->post('nama_pelanggan');

        if (!$nomor_meja || !$nama_pelanggan) {
            $this->session->set_flashdata('error', 'Nomor meja dan nama harus diisi!');
            redirect('home');
            return;
        }
        
        $meja = $this->Meja_model->get_meja_by_nomor($nomor_meja);
        if (!$meja) {
            $this->session->set_flashdata('error', 'Nomor meja tidak valid!');
            redirect('home');
            return;
        }

        $this->Order_model->get_session_id($nomor_meja, $nama_pelanggan);
        
        $this->Meja_model->update_status($nomor_meja, 'terisi');
        
        redirect('home/menu');
    }

    public function menu() {
        if (!$this->session->userdata('IdSession')) {
            redirect('home');
        }

        $data['nomor_meja'] = $this->session->userdata('NomorMeja');
        
        $data['makanan'] = $this->Menu_model->get_menu_by_kategori('Makanan');
        $data['minuman'] = $this->Menu_model->get_menu_by_kategori('Minuman');
        $data['gorengan'] = $this->Menu_model->get_menu_by_kategori('Gorengan');

        $this->load->view('v_home', $data);
    }
    
    // AJAX: Sinkronisasi keranjang dari localStorage ke database
    public function sync_cart() {
        if (!$this->session->userdata('IdSession')) {
            echo json_encode(['success' => false, 'message' => 'Session tidak valid']);
            return;
        }

        $cart_data = $this->input->post('cart_data');
        if (!$cart_data) {
            echo json_encode(['success' => false, 'message' => 'Data keranjang kosong']);
            return;
        }

        $id_session = $this->session->userdata('IdSession');
        $id_order = $this->Order_model->get_or_create_order($id_session);
        
        // Hapus semua item lama di order ini
        $this->db->where('IdOrder', $id_order);
        $this->db->delete('orderdetail');
        
        // Insert semua item baru dari localStorage
        $cart_items = json_decode($cart_data, true);
        
        foreach ($cart_items as $item) {
            $menu = $this->Menu_model->get_menu_by_id($item['id']);
            if ($menu) {
                $subtotal = $menu['Harga'] * $item['quantity'];
                
                $this->db->insert('orderdetail', [
                    'IdOrder' => $id_order,
                    'IdMenu' => $item['id'],
                    'Jumlah' => $item['quantity'],
                    'SubTotal' => $subtotal,
                    'Catatan' => $item['catatan'] ?? ''
                ]);
            }
        }
        
        $this->update_order_total($id_order);
        
        echo json_encode(['success' => true, 'message' => 'Keranjang berhasil disinkronkan']);
    }
    
    // AJAX: Tambah item ke keranjang
    public function add_to_cart_ajax() {
        if (!$this->session->userdata('IdSession')) {
            echo json_encode(['success' => false, 'message' => 'Session tidak valid']);
            return;
        }

        $id_menu = $this->input->post('id_menu');
        $id_session = $this->session->userdata('IdSession');
        
        $id_order = $this->Order_model->get_or_create_order($id_session);
        
        $menu = $this->Menu_model->get_menu_by_id($id_menu);
        if (!$menu) {
            echo json_encode(['success' => false, 'message' => 'Menu tidak ditemukan']);
            return;
        }
        
        $subtotal = $menu['Harga'] * 1;
        
        $this->db->where('IdOrder', $id_order);
        $this->db->where('IdMenu', $id_menu);
        $existing = $this->db->get('orderdetail')->row_array();
        
        if ($existing) {
            $new_jumlah = $existing['Jumlah'] + 1;
            $new_subtotal = $existing['SubTotal'] + $subtotal;
            
            $this->db->where('IdDetail', $existing['IdDetail']);
            $this->db->update('orderdetail', [
                'Jumlah' => $new_jumlah,
                'SubTotal' => $new_subtotal
            ]);
        } else {
            $this->db->insert('orderdetail', [
                'IdOrder' => $id_order,
                'IdMenu' => $id_menu,
                'Jumlah' => 1,
                'SubTotal' => $subtotal,
                'Catatan' => ''
            ]);
        }
        
        $this->update_order_total($id_order);
        
        echo json_encode(['success' => true, 'message' => 'Item ditambahkan ke keranjang']);
    }
    
    // AJAX: Update quantity item di keranjang
    public function update_cart_quantity() {
        if (!$this->session->userdata('IdSession')) {
            echo json_encode(['success' => false, 'message' => 'Session tidak valid']);
            return;
        }

        $id_menu = $this->input->post('id_menu');
        $quantity = $this->input->post('quantity');
        $catatan = $this->input->post('catatan', TRUE);
        $id_session = $this->session->userdata('IdSession');
        
        $id_order = $this->Order_model->get_or_create_order($id_session);
        
        $menu = $this->Menu_model->get_menu_by_id($id_menu);
        $new_subtotal = $menu['Harga'] * $quantity;
        
        $update_data = [
            'Jumlah' => $quantity,
            'SubTotal' => $new_subtotal
        ];
        
        if ($catatan !== null) {
            $update_data['Catatan'] = $catatan;
        }
        
        $this->db->where('IdOrder', $id_order);
        $this->db->where('IdMenu', $id_menu);
        $this->db->update('orderdetail', $update_data);
        
        $this->update_order_total($id_order);
        
        echo json_encode(['success' => true]);
    }
    
    // AJAX: Update catatan item
    public function update_cart_notes() {
        if (!$this->session->userdata('IdSession')) {
            echo json_encode(['success' => false, 'message' => 'Session tidak valid']);
            return;
        }

        $id_menu = $this->input->post('id_menu');
        $catatan = $this->input->post('catatan', TRUE);
        $id_session = $this->session->userdata('IdSession');
        
        $id_order = $this->Order_model->get_or_create_order($id_session);
        
        $this->db->where('IdOrder', $id_order);
        $this->db->where('IdMenu', $id_menu);
        $this->db->update('orderdetail', [
            'Catatan' => $catatan
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Catatan berhasil disimpan']);
    }
    
    // AJAX: Hapus item dari keranjang
    public function remove_from_cart() {
        if (!$this->session->userdata('IdSession')) {
            echo json_encode(['success' => false, 'message' => 'Session tidak valid']);
            return;
        }

        $id_menu = $this->input->post('id_menu');
        $id_session = $this->session->userdata('IdSession');
        
        $id_order = $this->Order_model->get_or_create_order($id_session);
        
        $this->db->where('IdOrder', $id_order);
        $this->db->where('IdMenu', $id_menu);
        $this->db->delete('orderdetail');
        
        $this->update_order_total($id_order);
        
        echo json_encode(['success' => true]);
    }
    
    // Helper: Update total harga order
    private function update_order_total($id_order) {
        $this->db->select_sum('SubTotal');
        $this->db->where('IdOrder', $id_order);
        $result = $this->db->get('orderdetail')->row_array();
        
        $total = $result['SubTotal'] ?? 0;
        
        $this->db->where('IdOrder', $id_order);
        $this->db->update('orders', ['TotalHarga' => $total]);
    }
    
    // Halaman Checkout
    public function checkout() {
    if (!$this->session->userdata('IdSession')) {
        redirect('home');
    }
    
    $id_session = $this->session->userdata('IdSession');
    $id_order = $this->Order_model->get_or_create_order($id_session);
    
    $data['order_details'] = $this->Order_model->get_order_details($id_order);
    $data['order'] = $this->Order_model->get_order_by_id($id_order);
    $data['nomor_meja'] = $this->session->userdata('NomorMeja');
    
    // QRIS
    $qris = $this->db->get('payment_settings')->row_array();
    $data['qris_image'] = $qris ? $qris['qris_image'] : null;
    
    // TAMBAH: Generate Snap Token untuk Midtrans
    if (!empty($data['order_details'])) {
        $midtrans_order_id = 'CAKYU-' . $id_order . '-' . time();
        
        // Siapkan items untuk Midtrans
        $items = [];
        foreach ($data['order_details'] as $detail) {
            $items[] = [
                'id' => $detail['IdMenu'],
                'price' => (int)$detail['Harga'],
                'quantity' => $detail['Jumlah'],
                'name' => $detail['NamaMenu']
            ];
        }
        
        $order_data = [
            'order_id' => $midtrans_order_id,
            'gross_amount' => (int)$data['order']['TotalHarga'],
            'customer_name' => $this->session->userdata('NamaPelanggan'),
            'customer_email' => 'customer@cakyu.com', // Bisa diganti jika ada email
            'customer_phone' => '081234567890', // Bisa diganti jika ada phone
            'items' => $items
        ];
        
        $snap_token = $this->midtrans_lib->get_snap_token($order_data);
        
        if ($snap_token) {
            // Simpan snap token ke database
            $this->db->where('IdOrder', $id_order);
            $this->db->update('orders', [
                'snap_token' => $snap_token,
                'midtrans_order_id' => $midtrans_order_id
            ]);
            
            $data['snap_token'] = $snap_token;
        } else {
            $data['snap_token'] = null;
        }
    }
    
    $this->load->view('v_checkout', $data);
}

// 3. UPDATE METHOD confirm_order() - GANTI YANG LAMA
public function confirm_order() {
    if (!$this->session->userdata('IdSession')) {
        redirect('home');
    }
    
    $id_session = $this->session->userdata('IdSession');
    $id_order = $this->Order_model->get_or_create_order($id_session);
    
    $metode_bayar = $this->input->post('metode_bayar');
    if (!$metode_bayar) {
        $this->session->set_flashdata('error', 'Silakan pilih metode pembayaran!');
        redirect('home/checkout');
    }
    
    // Simpan catatan jika ada
    $catatan = $this->input->post('catatan');
    if ($catatan) {
        $this->db->where('IdOrder', $id_order);
        $this->db->update('orders', ['Catatan' => $catatan]);
    }
    
    // Insert payment record
    $payment_data = [
        'IdOrder' => $id_order,
        'Metode' => $metode_bayar,
        'StatusBayar' => 'Menunggu Verifikasi'
    ];
    
    // Jika Midtrans, tambahkan transaction_id dari POST (dikirim dari frontend)
    if ($metode_bayar == 'Midtrans') {
        $transaction_id = $this->input->post('transaction_id');
        if ($transaction_id) {
            $payment_data['transaction_id'] = $transaction_id;
        }
    }
    
    $this->db->insert('payment', $payment_data);
    
    // Update status order
    $this->db->where('IdOrder', $id_order);
    $this->db->update('orders', ['Status' => 'Menunggu Konfirmasi']);
    
    $this->session->set_flashdata('success', 'Pesanan Anda berhasil dikonfirmasi!');
    redirect('home/order_success');
}

// 4. TAMBAH METHOD BARU - payment_notification()
public function payment_notification() {
    $notification = $this->midtrans_lib->get_notification();
    
    if (!$notification) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid notification']);
        return;
    }
    
    $midtrans_order_id = $notification->order_id;
    $transaction_status = $notification->transaction_status;
    $fraud_status = isset($notification->fraud_status) ? $notification->fraud_status : null;
    $transaction_id = $notification->transaction_id;
    
    log_message('info', 'Midtrans Notification: ' . json_encode($notification));
    
    // Cari order berdasarkan midtrans_order_id
    $order = $this->db->where('midtrans_order_id', $midtrans_order_id)->get('orders')->row_array();
    
    if (!$order) {
        log_message('error', 'Order not found for: ' . $midtrans_order_id);
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        return;
    }
    
    $id_order = $order['IdOrder'];
    
    // Update status berdasarkan transaction_status
    if ($transaction_status == 'capture') {
        if ($fraud_status == 'accept') {
            // Pembayaran sukses
            $this->update_payment_status($id_order, 'Lunas', $transaction_id);
        }
    } else if ($transaction_status == 'settlement') {
        // Pembayaran berhasil (untuk non-kartu kredit)
        $this->update_payment_status($id_order, 'Lunas', $transaction_id);
    } else if ($transaction_status == 'pending') {
        // Menunggu pembayaran
        $this->update_payment_status($id_order, 'Menunggu Verifikasi', $transaction_id);
    } else if ($transaction_status == 'deny' || $transaction_status == 'expire' || $transaction_status == 'cancel') {
        // Pembayaran gagal
        $this->update_payment_status($id_order, 'Gagal', $transaction_id);
    }
    
    http_response_code(200);
    echo json_encode(['status' => 'success']);
}

// 5. TAMBAH METHOD HELPER - update_payment_status()
private function update_payment_status($id_order, $status_bayar, $transaction_id = null) {
    // Update payment table
    $update_data = ['StatusBayar' => $status_bayar];
    if ($transaction_id) {
        $update_data['transaction_id'] = $transaction_id;
    }
    
    $this->db->where('IdOrder', $id_order);
    $this->db->update('payment', $update_data);
    
    // Update order status jika sudah lunas
    if ($status_bayar == 'Lunas') {
        $this->db->where('IdOrder', $id_order);
        $this->db->update('orders', ['Status' => 'Diproses']);
    }
}

// 6. TAMBAH METHOD BARU - payment_finish()
public function payment_finish() {
    if (!$this->session->userdata('IdSession')) {
        redirect('home');
    }
    
    // Ambil parameter dari Midtrans
    $order_id = $this->input->get('order_id');
    $status_code = $this->input->get('status_code');
    $transaction_status = $this->input->get('transaction_status');
    
    $data['order_id'] = $order_id;
    $data['status_code'] = $status_code;
    $data['transaction_status'] = $transaction_status;
    
    // Cek status di database
    if ($order_id) {
        $order = $this->db->where('midtrans_order_id', $order_id)->get('orders')->row_array();
        if ($order) {
            $data['order_info'] = $order;
            
            // Ambil payment info
            $payment = $this->db->where('IdOrder', $order['IdOrder'])->get('payment')->row_array();
            $data['payment_info'] = $payment;
        }
    }
    
    $this->load->view('v_payment_finish', $data);
}
    
    // Halaman sukses order
    public function order_success() {
        if (!$this->session->userdata('IdSession')) {
            redirect('home');
        }
        
        $this->load->view('v_order_success');
    }
    
    // Halaman riwayat pesanan
    public function order_history() {
        if (!$this->session->userdata('IdSession')) {
            redirect('home');
        }
        
        $id_session = $this->session->userdata('IdSession');
        $data['nomor_meja'] = $this->session->userdata('NomorMeja');
        
        $this->db->select('orders.*, 
                          COUNT(orderdetail.IdDetail) as total_items,
                          payment.Metode as payment_method');
        $this->db->from('orders');
        $this->db->join('orderdetail', 'orderdetail.IdOrder = orders.IdOrder', 'left');
        $this->db->join('payment', 'payment.IdOrder = orders.IdOrder', 'left');
        $this->db->where('orders.IdSession', $id_session);
        $this->db->group_by('orders.IdOrder');
        $this->db->order_by('orders.TanggalOrder', 'DESC');
        
        $data['order_history'] = $this->db->get()->result_array();
        
        $this->load->view('v_order_history', $data);
    }
    
    // AJAX: Get Riwayat Pesanan
    public function get_riwayat_ajax() {
        if (!$this->session->userdata('IdSession')) {
            echo json_encode(['success' => false, 'message' => 'Session tidak valid']);
            return;
        }
        
        $id_session = $this->session->userdata('IdSession');
        
        $this->db->select('orders.*, 
                          COUNT(orderdetail.IdDetail) as total_items,
                          payment.Metode');
        $this->db->from('orders');
        $this->db->join('orderdetail', 'orderdetail.IdOrder = orders.IdOrder', 'left');
        $this->db->join('payment', 'payment.IdOrder = orders.IdOrder', 'left');
        $this->db->where('orders.IdSession', $id_session);
        $this->db->group_by('orders.IdOrder');
        $this->db->order_by('orders.TanggalOrder', 'DESC');
        $this->db->limit(10);
        
        $orders = $this->db->get()->result_array();
        
        foreach ($orders as &$order) {
            $order['TanggalOrder'] = date('d/m/Y H:i', strtotime($order['TanggalOrder']));
        }
        
        echo json_encode(['success' => true, 'data' => $orders]);
    }
}