<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_login();
        $this->load->model(['Buku_model', 'Kategori_model']);
        $this->load->library(['pagination', 'upload', 'image_lib']);
    }

    // LIST + SEARCH + PAGINATION
    public function index() {
        $keyword      = $this->input->get('keyword', TRUE);
        $kategori_id  = $this->input->get('kategori_id') ? (int)$this->input->get('kategori_id') : null;
        $page         = (int)$this->input->get('page');
        $per_page     = 8;
        $offset       = $page * $per_page;

        $total  = $this->Buku_model->count_search($keyword, $kategori_id);
        $buku   = $this->Buku_model->get_paginate($keyword, $per_page, $offset, $kategori_id);

        // Bangun query string untuk pagination
        $qs_parts = [];
        if ($keyword)     $qs_parts[] = 'keyword=' . urlencode($keyword);
        if ($kategori_id) $qs_parts[] = 'kategori_id=' . $kategori_id;

        $total_pages = $total > 0 ? ceil($total / $per_page) : 1;

        $nama_kategori_filter = null;
        if ($kategori_id) {
            $kat = $this->Kategori_model->get_by_id($kategori_id);
            $nama_kategori_filter = $kat ? $kat->nama_kategori : null;
        }

        $data['title']                = 'Manajemen Buku';
        $data['buku']                 = $buku;
        $data['total']                = $total;
        $data['keyword']              = $keyword;
        $data['kategori_id']          = $kategori_id;
        $data['nama_kategori_filter'] = $nama_kategori_filter;
        $data['page']                 = $page;
        $data['per_page']             = $per_page;
        $data['total_pages']          = $total_pages;
        $data['qs_parts']             = $qs_parts;
        $data['pagination']           = ''; // tidak dipakai lagi
        $this->render('buku/index', $data);
    }

    public function detail($id) {
        $data['title'] = 'Detail Buku';
        $data['buku']  = $this->Buku_model->get_by_id($id);
        if (!$data['buku']) { show_404(); }
        $this->render('buku/detail', $data);
    }

    public function tambah() {
        $this->cek_admin();
        $data['title']     = 'Tambah Buku';
        $data['kategori']  = $this->Kategori_model->get_all();
        $this->render('buku/form', $data);
    }

    public function simpan() {
        $this->cek_admin();
        $this->form_validation->set_rules('judul',      'Judul',      'required|trim|max_length[255]');
        $this->form_validation->set_rules('pengarang',  'Pengarang',  'required|trim|max_length[150]');
        $this->form_validation->set_rules('penerbit',   'Penerbit',   'required|trim|max_length[150]');
        $this->form_validation->set_rules('tahun_terbit','Tahun Terbit','required|numeric|exact_length[4]');
        $this->form_validation->set_rules('kategori_id','Kategori',   'required|numeric');
        $this->form_validation->set_rules('stok',       'Stok',       'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors('<br>'));
            redirect('buku/tambah');
        }

        $cover_name = NULL;
        if (!empty($_FILES['cover']['name'])) {
            $cover_name = $this->_upload_cover();
            if (!$cover_name) { redirect('buku/tambah'); }
        }

        $save = [
            'kategori_id'  => $this->input->post('kategori_id'),
            'judul'        => $this->input->post('judul', TRUE),
            'pengarang'    => $this->input->post('pengarang', TRUE),
            'penerbit'     => $this->input->post('penerbit', TRUE),
            'tahun_terbit' => $this->input->post('tahun_terbit'),
            'isbn'         => $this->input->post('isbn', TRUE),
            'stok'         => $this->input->post('stok'),
            'sinopsis'     => $this->input->post('sinopsis', TRUE),
            'cover'        => $cover_name,
        ];

        $this->Buku_model->tambah($save);
        $this->session->set_flashdata('success', 'Buku berhasil ditambahkan!');
        redirect('buku');
    }

    public function edit($id) {
        $this->cek_admin();
        $buku = $this->Buku_model->get_by_id($id);
        if (!$buku) { show_404(); }
        $data['title']    = 'Edit Buku';
        $data['buku']     = $buku;
        $data['kategori'] = $this->Kategori_model->get_all();
        $this->render('buku/form_edit', $data);
    }

    public function update($id) {
        $this->cek_admin();
        $this->form_validation->set_rules('judul',      'Judul',      'required|trim|max_length[255]');
        $this->form_validation->set_rules('pengarang',  'Pengarang',  'required|trim|max_length[150]');
        $this->form_validation->set_rules('penerbit',   'Penerbit',   'required|trim|max_length[150]');
        $this->form_validation->set_rules('tahun_terbit','Tahun Terbit','required|numeric|exact_length[4]');
        $this->form_validation->set_rules('kategori_id','Kategori',   'required|numeric');
        $this->form_validation->set_rules('stok',       'Stok',       'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors('<br>'));
            redirect('buku/edit/' . $id);
        }

        $buku_lama  = $this->Buku_model->get_by_id($id);
        $cover_name = $buku_lama->cover;

        if (!empty($_FILES['cover']['name'])) {
            $new_cover = $this->_upload_cover();
            if ($new_cover) {
                // hapus cover lama
                if ($cover_name && file_exists(FCPATH . 'uploads/covers/' . $cover_name)) {
                    @unlink(FCPATH . 'uploads/covers/' . $cover_name);
                    @unlink(FCPATH . 'uploads/thumbs/' . $cover_name);
                }
                $cover_name = $new_cover;
            }
        }

        $save = [
            'kategori_id'  => $this->input->post('kategori_id'),
            'judul'        => $this->input->post('judul', TRUE),
            'pengarang'    => $this->input->post('pengarang', TRUE),
            'penerbit'     => $this->input->post('penerbit', TRUE),
            'tahun_terbit' => $this->input->post('tahun_terbit'),
            'isbn'         => $this->input->post('isbn', TRUE),
            'stok'         => $this->input->post('stok'),
            'sinopsis'     => $this->input->post('sinopsis', TRUE),
            'cover'        => $cover_name,
        ];

        $this->Buku_model->update($id, $save);
        $this->session->set_flashdata('success', 'Buku berhasil diupdate!');
        redirect('buku');
    }

    public function hapus($id) {
        $this->cek_admin();
        $buku = $this->Buku_model->get_by_id($id);
        if ($buku && $buku->cover) {
            @unlink(FCPATH . 'uploads/covers/' . $buku->cover);
            @unlink(FCPATH . 'uploads/thumbs/' . $buku->cover);
        }
        $this->Buku_model->hapus($id);
        $this->session->set_flashdata('success', 'Buku berhasil dihapus!');
        redirect('buku');
    }

    // Upload + Resize cover buku
    private function _upload_cover() {
        $upload_path = FCPATH . 'uploads/covers/';
        $config_upload = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|gif',
            'max_size'      => 2048, // 2MB
            'max_width'     => 2000,
            'max_height'    => 2000,
            'file_name'     => 'cover_' . time(),
        ];
        $this->upload->initialize($config_upload);

        if (!$this->upload->do_upload('cover')) {
            $this->session->set_flashdata('error', 'Upload gagal: ' . $this->upload->display_errors('', ''));
            return FALSE;
        }

        $upload_data = $this->upload->data();
        $file_name   = $upload_data['file_name'];

        // Resize otomatis ke 300x400
        $config_img = [
            'image_library'  => 'gd2',
            'source_image'   => $upload_path . $file_name,
            'new_image'      => FCPATH . 'uploads/thumbs/' . $file_name,
            'maintain_ratio' => TRUE,
            'width'          => 300,
            'height'         => 400,
        ];
        $this->image_lib->initialize($config_img);
        if (!$this->image_lib->resize()) {
            // thumbnail gagal, tidak fatal
        }
        $this->image_lib->clear();

        return $file_name;
    }
}
