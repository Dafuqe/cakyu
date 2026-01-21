<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Pastikan autoload Midtrans sudah di-load (via composer atau manual)
require_once APPPATH . 'third_party/midtrans/Midtrans.php';

class Midtrans_lib {
    
    protected $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
        
        // Set konfigurasi Midtrans
        // Ganti dengan Server Key Anda (gunakan Sandbox untuk testing)
        \Midtrans\Config::$serverKey = '';
        \Midtrans\Config::$isProduction = false; // Set true untuk production
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }
    
    /**
     * Generate Snap Token untuk pembayaran
     * 
     * @param array $order_data Data order
     * @return string Snap Token
     */
    public function get_snap_token($order_data) {
        try {
            $params = array(
                'transaction_details' => array(
                    'order_id' => $order_data['order_id'],
                    'gross_amount' => $order_data['gross_amount'],
                ),
                'customer_details' => array(
                    'first_name'    => $order_data['customer_name'],
                    'email'         => $order_data['customer_email'],
                    'phone'         => $order_data['customer_phone'],
                ),
                'item_details' => $order_data['items'], // Array of items
            );
            
            // Optional: tambahkan enable_payments jika ingin filter metode pembayaran
            // $params['enabled_payments'] = ['gopay', 'bank_transfer', 'credit_card'];
            
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            return $snapToken;
            
        } catch (Exception $e) {
            log_message('error', 'Midtrans Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Verifikasi notifikasi dari Midtrans
     * 
     * @return object Notification object
     */
    public function get_notification() {
        try {
            $notification = new \Midtrans\Notification();
            return $notification;
        } catch (Exception $e) {
            log_message('error', 'Midtrans Notification Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get status transaksi dari Midtrans
     * 
     * @param string $order_id
     * @return object Status object
     */
    public function get_status($order_id) {
        try {
            $status = \Midtrans\Transaction::status($order_id);
            return $status;
        } catch (Exception $e) {
            log_message('error', 'Midtrans Status Error: ' . $e->getMessage());
            return false;
        }
    }
}