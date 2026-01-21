<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Fungsi otentikasi pengguna
    public function authenticate($username, $password) {
        $this->db->where('Username', $username);
        // Note: Password harus di-hash (misal menggunakan MD5 atau BCRYPT) saat insert ke DB
        // Dan dicocokkan dengan password yang sudah di-hash di DB
        $user = $this->db->get('user')->row_array(); 
        
        // Contoh sederhana (tidak disarankan untuk produksi):
        if ($user && md5($password) == $user['Password']) {
            return $user;
        } 
        
        return FALSE;
    }
}