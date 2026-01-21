<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('Order_model');
    }

    // URL: /admin
    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect('admin/dashboard');
        }
        $this->load->view('admin/v_login');
    }

    public function login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        
        $user = $this->User_model->authenticate($username, $password);
        
        if ($user) {
            // Set session data
            $sess_array = array(
                'IdUser' => $user['IdUser'],
                'Username' => $user['Username'],
                'Role' => $user['Role'],
                'logged_in' => TRUE
            );
            $this->session->set_userdata($sess_array);
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah.');
            $this->load->view('admin/v_login');
        }
    }

        public function logout() {
        // Hapus semua session data
        $this->session->unset_userdata('IdUser');
        $this->session->unset_userdata('Username');
        $this->session->unset_userdata('Role');
        $this->session->unset_userdata('logged_in');
        
        // Atau bisa menggunakan sess_destroy() untuk menghapus semua session
        $this->session->sess_destroy();
        
        // Set flash message
        $this->session->set_flashdata('success', 'Anda berhasil logout.');
        
        // Redirect ke halaman login admin
        redirect('admin');
    }

    // URL: /admin/dashboard
    public function dashboard() {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    // Load data metrik dari Model
    $data['jumlah_pesanan_baru'] = $this->db->where('Status', 'Menunggu Konfirmasi')->from('orders')->count_all_results();
    $data['jumlah_menu_tersedia'] = $this->db->where('Status', 'tersedia')->from('menu')->count_all_results();
    
    // Ambil 5 pesanan terbaru dengan info customer
    $this->db->select('
        orders.IdOrder,
        orders.TanggalOrder,
        orders.TotalHarga,
        orders.Status,
        customersession.NamaPelanggan,
        customersession.NomorMeja,
        payment.Metode as MetodePembayaran
    ');
    $this->db->from('orders');
    $this->db->join('customersession', 'orders.IdSession = customersession.IdSession', 'left');
    $this->db->join('payment', 'orders.IdOrder = payment.IdOrder', 'left');
    $this->db->order_by('orders.TanggalOrder', 'DESC');
    $this->db->limit(5);
    $data['recent_orders'] = $this->db->get()->result_array();
    
    // Memuat tampilan dashboard
    $this->load->view('admin/v_layout', $data);
    $this->load->view('admin/v_dashboard', $data);
}
    // Tambahkan method ini di class Admin

    // Tambahkan di class Admin, setelah method payment_settings

public function qr_generator() {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    $this->load->model('Meja_model');
    $data['daftar_meja'] = $this->Meja_model->get_all_meja();
    
    $this->load->view('admin/v_layout');
    $this->load->view('admin/v_qr_generator', $data);
}

public function print_qr($nomor_meja = null) {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    $this->load->model('Meja_model');
    
    if ($nomor_meja) {
        // Print single QR
        $data['meja'] = $this->Meja_model->get_meja_by_nomor($nomor_meja);
        if (!$data['meja']) {
            show_404();
        }
        $data['mode'] = 'single';
    } else {
        // Print all QR
        $data['daftar_meja'] = $this->Meja_model->get_all_meja();
        $data['mode'] = 'all';
    }
    
    $this->load->view('admin/v_qr_print', $data);
}

public function manage_meja() {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    $this->load->model('Meja_model');
    $data['daftar_meja'] = $this->Meja_model->get_all_meja();
    
    $this->load->view('admin/v_layout');
    $this->load->view('admin/v_manage_meja', $data);
}

public function add_meja() {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    if ($this->input->post()) {
        $this->load->model('Meja_model');
        
        $nomor_meja = $this->input->post('nomor_meja');
        
        // Cek apakah nomor meja sudah ada
        $existing = $this->Meja_model->get_meja_by_nomor($nomor_meja);
        if ($existing) {
            $this->session->set_flashdata('error', 'Nomor meja ' . $nomor_meja . ' sudah digunakan!');
            redirect('admin/manage_meja');
            return;
        }
        
        $data = array(
            'nomor_meja' => $nomor_meja,
            'kapasitas' => $this->input->post('kapasitas'),
            'status' => 'tersedia'
        );
        
        if ($this->Meja_model->add_meja($data)) {
            $this->session->set_flashdata('success', 'Meja ' . $nomor_meja . ' berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan meja!');
        }
    }
    
    redirect('admin/manage_meja');
}

public function update_meja($id) {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    if ($this->input->post()) {
        $this->load->model('Meja_model');
        
        $data = array(
            'nomor_meja' => $this->input->post('nomor_meja'),
            'kapasitas' => $this->input->post('kapasitas'),
            'status' => $this->input->post('status')
        );
        
        if ($this->Meja_model->update_meja($id, $data)) {
            $this->session->set_flashdata('success', 'Meja berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui meja!');
        }
    }
    
    redirect('admin/manage_meja');
}

public function delete_meja($id) {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    $this->load->model('Meja_model');
    
    // Ambil info meja sebelum dihapus
    $meja = $this->db->where('id_meja', $id)->get('meja')->row_array();
    
    if ($meja) {
        if ($this->Meja_model->delete_meja($id)) {
            $this->session->set_flashdata('success', 'Meja ' . $meja['nomor_meja'] . ' berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus meja!');
        }
    } else {
        $this->session->set_flashdata('error', 'Meja tidak ditemukan!');
    }
    
    redirect('admin/manage_meja');
}

public function toggle_status_meja($id) {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    $this->load->model('Meja_model');
    
    // Ambil status saat ini
    $meja = $this->db->where('id_meja', $id)->get('meja')->row_array();
    
    if ($meja) {
        $new_status = ($meja['status'] == 'tersedia') ? 'terisi' : 'tersedia';
        
        $this->db->where('id_meja', $id);
        $this->db->update('meja', ['status' => $new_status]);
        
        $this->session->set_flashdata('success', 'Status meja ' . $meja['nomor_meja'] . ' diubah menjadi ' . $new_status);
    }
    
    redirect('admin/manage_meja');
}

public function reset_all_meja() {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    // Set semua meja jadi tersedia
    $this->db->update('meja', ['status' => 'tersedia']);
    
    $this->session->set_flashdata('success', 'Semua meja berhasil direset ke status tersedia!');
    redirect('admin/manage_meja');
}


    // Halaman daftar pesanan
    public function orders() {
        if (!$this->session->userdata('logged_in')) {
            redirect('admin');
        }
        
        $data['daftar_orders'] = $this->Order_model->get_all_orders_with_customer_info();

        $this->load->view('admin/v_layout');
        $this->load->view('admin/v_orders', $data);
    }

    // Proses update status pesanan
    public function update_status($id_order, $new_status) {
        if (!$this->session->userdata('logged_in') || !in_array($new_status, ['Diproses', 'Selesai', 'Dibatalkan'])) {
            show_404();
        }

        $this->Order_model->update_order_status($id_order, $new_status);
        $this->session->set_flashdata('success', 'Status pesanan ID ' . $id_order . ' berhasil diubah menjadi ' . $new_status . '.');
        redirect('admin/orders');
    }

    // Endpoint AJAX untuk mengambil detail pesanan (untuk Modal)
    public function get_order_detail_ajax($id_order) {
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Akses ditolak']);
            return;
        }
        
        $details = $this->Order_model->get_order_details($id_order);
        header('Content-Type: application/json');
        echo json_encode($details);
    }

    // Halaman Pengaturan QRIS
    public function payment_settings() {
        if (!$this->session->userdata('logged_in')) {
            redirect('admin');
        }

        // Ambil data QRIS dari database
        $data['qris_settings'] = $this->db->get('payment_settings')->row_array();

        $this->load->view('admin/v_layout');
        $this->load->view('admin/v_payment_settings', $data);
    }

    // Update QRIS - Windows Compatible
    public function update_qris() {
        if (!$this->session->userdata('logged_in')) {
            redirect('admin');
        }

        // Buat folder jika belum ada (Windows compatible)
        $qris_folder = './assets/img/qris';
        if (!is_dir($qris_folder)) {
            // Di Windows, mkdir otomatis dapat permission yang benar
            if (!mkdir($qris_folder, 0755, true)) {
                $this->session->set_flashdata('error', 'Gagal membuat folder QRIS. Silakan buat manual folder: assets/img/qris');
                redirect('admin/payment_settings');
            }
        }

        // Config upload
        $config['upload_path']   = $qris_folder . '/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048;
        $config['file_name']     = 'qris_' . time();
        $config['remove_spaces'] = TRUE;

        $this->load->library('upload');
        $this->upload->initialize($config);

        if ($this->upload->do_upload('qris_image')) {
            $upload_data = $this->upload->data();
            $file_name = $upload_data['file_name'];

            // Hapus gambar lama
            $old_qris = $this->db->get('payment_settings')->row_array();
            if ($old_qris && !empty($old_qris['qris_image'])) {
                $old_file = $qris_folder . '/' . $old_qris['qris_image'];
                if (file_exists($old_file)) {
                    @unlink($old_file);
                }
            }

            // Simpan ke database
            $data = array(
                'qris_image' => $file_name,
                'updated_at' => date('Y-m-d H:i:s')
            );

            if ($old_qris) {
                $this->db->where('id', $old_qris['id']);
                $this->db->update('payment_settings', $data);
            } else {
                $this->db->insert('payment_settings', $data);
            }

            $this->session->set_flashdata('success', 'QRIS berhasil diupload!');
        } else {
            $error = strip_tags($this->upload->display_errors());
            $this->session->set_flashdata('error', 'Gagal upload: ' . $error);
        }

        redirect('admin/payment_settings');
    }

    // Hapus QRIS - Windows Compatible
    public function delete_qris() {
        if (!$this->session->userdata('logged_in')) {
            redirect('admin');
        }

        $qris = $this->db->get('payment_settings')->row_array();
        
        if ($qris && !empty($qris['qris_image'])) {
            // Hapus file
            $file = './assets/img/qris/' . $qris['qris_image'];
            if (file_exists($file)) {
                @unlink($file);
            }

            // Hapus dari database
            $this->db->where('id', $qris['id']);
            $this->db->delete('payment_settings');

            $this->session->set_flashdata('success', 'QRIS berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'QRIS tidak ditemukan!');
        }

        redirect('admin/payment_settings');
    }
    // Tambahkan di class Admin (Admin.php) setelah method yang sudah ada

public function laporan() {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    $this->load->model('Laporan_model');
    
    // Ambil filter dari GET
    $date_from = $this->input->get('date_from') ?: date('Y-m-01'); // Awal bulan
    $date_to = $this->input->get('date_to') ?: date('Y-m-d'); // Hari ini
    $status = $this->input->get('status') ?: 'Selesai';
    
    // Data untuk view
    $data['date_from'] = $date_from;
    $data['date_to'] = $date_to;
    $data['status'] = $status;
    
    // Ambil data laporan
    $data['sales_data'] = $this->Laporan_model->get_sales_report($date_from, $date_to, $status);
    $data['summary'] = $this->Laporan_model->get_sales_summary($date_from, $date_to);
    $data['top_menu'] = $this->Laporan_model->get_top_selling_menu($date_from, $date_to, 5);
    $data['category_revenue'] = $this->Laporan_model->get_revenue_by_category($date_from, $date_to);
    $data['payment_stats'] = $this->Laporan_model->get_payment_method_stats($date_from, $date_to);
    $data['daily_chart'] = $this->Laporan_model->get_daily_sales_chart($date_from, $date_to);
    
    $this->load->view('admin/v_layout', $data);
    $this->load->view('admin/v_laporan', $data);
}

// Export laporan ke Excel/CSV
public function export_laporan() {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    $this->load->model('Laporan_model');
    
    $date_from = $this->input->get('date_from') ?: date('Y-m-01');
    $date_to = $this->input->get('date_to') ?: date('Y-m-d');
    $status = $this->input->get('status') ?: 'Selesai';
    
    $sales_data = $this->Laporan_model->get_sales_report($date_from, $date_to, $status);
    
    // Set header untuk download CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan_penjualan_' . date('YmdHis') . '.csv');
    
    $output = fopen('php://output', 'w');
    
    // Header CSV
    fputcsv($output, ['ID Order', 'Tanggal', 'Nama Pelanggan', 'No Meja', 'Total', 'Status', 'Metode Pembayaran']);
    
    // Data
    foreach ($sales_data as $row) {
        fputcsv($output, [
            $row['IdOrder'],
            $row['TanggalOrder'],
            $row['NamaPelanggan'],
            $row['NomorMeja'],
            'Rp ' . number_format($row['TotalHarga'], 0, ',', '.'),
            $row['Status'],
            $row['MetodePembayaran']
        ]);
    }
    
    fclose($output);
    exit;
}

// Print laporan
public function print_laporan() {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    $this->load->model('Laporan_model');
    
    $date_from = $this->input->get('date_from') ?: date('Y-m-01');
    $date_to = $this->input->get('date_to') ?: date('Y-m-d');
    $status = $this->input->get('status') ?: 'Selesai';
    
    $data['date_from'] = $date_from;
    $data['date_to'] = $date_to;
    $data['status'] = $status;
    $data['sales_data'] = $this->Laporan_model->get_sales_report($date_from, $date_to, $status);
    $data['summary'] = $this->Laporan_model->get_sales_summary($date_from, $date_to);
    $data['top_menu'] = $this->Laporan_model->get_top_selling_menu($date_from, $date_to, 10);
    $data['category_revenue'] = $this->Laporan_model->get_revenue_by_category($date_from, $date_to);
    
    $this->load->view('admin/v_laporan_print', $data);
}

// Cetak Struk Pembayaran COD
public function print_struk_cod($id_order) {
    if (!$this->session->userdata('logged_in')) {
        redirect('admin');
    }
    
    // Ambil data order
    $data['order'] = $this->Order_model->get_order_by_id($id_order);
    
    if (!$data['order']) {
        show_404();
    }
    
    // Ambil customer info
    $this->db->select('customersession.NomorMeja, customersession.NamaPelanggan');
    $this->db->from('orders');
    $this->db->join('customersession', 'orders.IdSession = customersession.IdSession');
    $this->db->where('orders.IdOrder', $id_order);
    $customer_data = $this->db->get()->row_array();
    
    $data['customer'] = $customer_data;
    
    // Ambil detail items
    $data['order_details'] = $this->Order_model->get_order_details($id_order);
    
    // Load view struk
    $this->load->view('admin/v_struk_cod', $data);
}
}