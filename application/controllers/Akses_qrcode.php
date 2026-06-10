<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller QR Code Akses E-Library (admin only)
 * Nama class sengaja bukan "Qrcode" agar tidak bentrok dengan class QRcode di TCPDF (PHP case-insensitive).
 */
class Akses_qrcode extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_admin();
    }

    /**
     * Tampilkan halaman QR Code akses E-Library
     */
    public function index() {
        $this->load->library('qrcode_gen');

        $app_url  = base_url();
        $filename = 'elibrary_qrcode.png';
        $qr_path  = $this->qrcode_gen->generate($app_url, $filename, 250);

        if ($qr_path === false) {
            $this->session->set_flashdata('error', 'Gagal membuat QR Code. Pastikan folder uploads dapat ditulis.');
            redirect('dashboard');
            return;
        }

        $data['title']    = 'QR Code Akses E-Library';
        $data['app_url']  = $app_url;
        $data['qr_image'] = base_url('uploads/qrcode/' . $filename);

        $this->render('qrcode/index', $data);
    }
}
