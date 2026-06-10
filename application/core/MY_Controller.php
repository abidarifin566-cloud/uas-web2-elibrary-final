<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller - Base Controller
 */
class MY_Controller extends CI_Controller {

    protected $data = [];

    public function __construct() {
        parent::__construct();
    }

    protected function cek_login() {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    protected function cek_admin() {
        $this->cek_login();
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak. Hanya admin yang bisa mengakses halaman ini.');
            redirect('dashboard');
        }
    }

    protected function render($view, $data = []) {
        $data['session_user'] = $this->session->userdata();
        $data['base_url']     = base_url();
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/footer', $data);
    }

    protected function render_plain($view, $data = []) {
        $data['base_url'] = base_url();
        $this->load->view($view, $data);
    }
}
