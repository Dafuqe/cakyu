<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MenuAdmin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('Role') != 'pemilik') {
             // Opsional: Batasi hanya Role 'pemilik' yang bisa CRUD
            redirect('admin'); 
        }
        $this->load->model('Menu_model');
        $this->load->library('upload'); // Load library upload CI3
        $this->load->helper('form'); // Load helper form untuk upload
    }

    public function index() {
        $data['menus'] = $this->Menu_model->get_all_menus(); // Perlu method baru di Model
        $this->load->view('admin/v_layout');
        $this->load->view('admin/v_menu', $data);
        // $this->load->view('admin/v_footer');
    }

    // --- C (CREATE) ---

    public function create() {
        // Cek jika ada data POST (Form disubmit)
        if ($this->input->post()) {
            
            // 1. Proses Upload Gambar
            $upload_data = $this->_do_upload(); 
            
            if ($upload_data['error']) {
                $this->session->set_flashdata('error', $upload_data['msg']);
                redirect('menuadmin');
            }
            
            // 2. Siapkan Data Menu
            $data_menu = array(
                'NamaMenu'    => $this->input->post('nama_menu'),
                'Kategori'    => $this->input->post('kategori'),
                'Harga'       => $this->input->post('harga'),
                'Deskripsi'   => $this->input->post('deskripsi'),
                'Status'      => $this->input->post('status'),
                'Foto'        => $upload_data['file_name'] // Nama file gambar yang diupload
            );

            // 3. Simpan ke Database
            $this->Menu_model->add_menu($data_menu);
            $this->session->set_flashdata('success', 'Menu berhasil ditambahkan!');
            redirect('menuadmin');
        }
    }

    public function update($id_menu) {
        // Cek jika ada data POST (Form disubmit)
        if ($this->input->post()) {
            
            $data_menu = array(
                'NamaMenu'    => $this->input->post('nama_menu'),
                'Kategori'    => $this->input->post('kategori'),
                'Harga'       => $this->input->post('harga'),
                'Deskripsi'   => $this->input->post('deskripsi'),
                'Status'      => $this->input->post('status')
            );

            // Cek apakah ada file gambar baru diupload
            if (!empty($_FILES['foto_menu']['name'])) {
                // Gunakan fungsi upload dengan nama input 'foto_menu'
                $upload_data = $this->_do_upload('foto_menu'); 

                if ($upload_data['error']) {
                    $this->session->set_flashdata('error', 'Gagal update menu: ' . $upload_data['msg']);
                    redirect('menuadmin');
                } else {
                    // 1. Hapus gambar lama jika ada
                    $old_menu = $this->Menu_model->get_menu_by_id($id_menu);
                    if ($old_menu && file_exists('./assets/img/' . $old_menu['Foto'])) {
                        unlink('./assets/img/' . $old_menu['Foto']);
                    }
                    
                    // 2. Tambahkan nama file baru ke data update
                    $data_menu['Foto'] = $upload_data['file_name'];
                }
            }
            
            // Simpan perubahan ke Database
            $this->Menu_model->update_menu($id_menu, $data_menu);
            $this->session->set_flashdata('success', 'Menu ID ' . $id_menu . ' berhasil diperbarui!');
            redirect('menuadmin');
        }
        redirect('menuadmin'); // Jika diakses tanpa POST, redirect kembali
    }

    // Ubah method _do_upload agar dapat menerima nama input file
    private function _do_upload($file_input_name = 'foto_menu') {
        $config['upload_path']   = './assets/img/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048; // Maks 2MB
        $config['file_name']     = 'menu_' . time(); 

        $this->upload->initialize($config);

        if (!$this->upload->do_upload($file_input_name)) {
            // Jika tidak ada file yang dipilih saat update, ini bukan error fatal.
            if ($this->upload->display_errors('', '') == 'You did not select a file to upload.') {
                 return ['error' => FALSE, 'file_name' => NULL]; 
            }
            return ['error' => TRUE, 'msg' => $this->upload->display_errors()];
        } else {
            return ['error' => FALSE, 'file_name' => $this->upload->data('file_name')];
        }
    }

    // --- D (DELETE) ---

    public function delete($id_menu) {
        $menu = $this->Menu_model->get_menu_by_id($id_menu);
        
        if ($menu) {
            // Hapus file gambar lama dari server
            if (file_exists('./assets/img/' . $menu['Foto'])) {
                unlink('./assets/img/' . $menu['Foto']);
            }
            
            $this->Menu_model->delete_menu($id_menu);
            $this->session->set_flashdata('success', 'Menu berhasil dihapus!');
        }
        redirect('menuadmin');
    }
    
}