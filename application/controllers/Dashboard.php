<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

        public function index()
    {
        // Mengambil semua data dari tabel produk
        $data['produk'] = $this->db->get('produk')->result();
        
        // Load view dengan membawa data produk
        $this->load->view('v_dashboard', $data);
    }
}