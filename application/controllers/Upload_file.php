<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller: Upload_file
 * P12 - Upload & Resize Gambar
 * Studi kasus: Upload foto buku cover di e-Library
 */
class Upload_file extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_login();
        $this->load->library(['upload', 'image_lib']);
    }

    public function index() {
        $data['title'] = 'Upload & Resize Gambar';
        $this->render('upload_file/index', $data);
    }

    public function do_upload() {
        // Pastikan folder ada
        $upload_path = FCPATH . 'uploads/covers/';
        $thumb_path  = FCPATH . 'uploads/thumbs/';
        if (!is_dir($upload_path)) mkdir($upload_path, 0755, true);
        if (!is_dir($thumb_path))  mkdir($thumb_path,  0755, true);

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('image_file')) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect('upload_file');
        } else {
            $upload_data = $this->upload->data();
            $file_name   = $upload_data['file_name'];

            // ── Image Resize ke 300x300 (thumbnail) ─────────────
            $config_resize['image_library']  = 'gd2';
            $config_resize['source_image']   = $upload_path . $file_name;
            $config_resize['new_image']      = $thumb_path  . $file_name;
            $config_resize['maintain_ratio'] = TRUE;
            $config_resize['width']          = 300;
            $config_resize['height']         = 300;

            $this->image_lib->initialize($config_resize);
            if (!$this->image_lib->resize()) {
                $this->session->set_flashdata('error', 'Upload berhasil tapi resize gagal: ' . $this->image_lib->display_errors('', ''));
            } else {
                $this->session->set_flashdata('success', 'Berhasil Upload & Resize!');
            }
            $this->image_lib->clear();

            $this->session->set_flashdata('file_name', $file_name);
            redirect('upload_file');
        }
    }
}
