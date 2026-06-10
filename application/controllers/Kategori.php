<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_login();
        $this->load->model('Kategori_model');
    }

    public function index() {
        $role = $this->session->userdata('role');
        $data['kategori'] = $this->Kategori_model->get_all_with_count();

        if ($role === 'admin') {
            $data['title'] = 'Manajemen Kategori';
            $this->render('kategori/index', $data);
        } else {
            $data['title'] = 'Kategori Buku';
            $this->render('kategori/index_siswa', $data);
        }
    }

    public function tambah() {
        $data['title'] = 'Tambah Kategori';
        $this->render('kategori/form', $data);
    }

    public function simpan() {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('deskripsi',     'Deskripsi',     'trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors('<br>'));
            redirect('kategori/tambah');
        }

        $this->Kategori_model->tambah([
            'nama_kategori' => $this->input->post('nama_kategori', TRUE),
            'deskripsi'     => $this->input->post('deskripsi', TRUE),
        ]);
        $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan!');
        redirect('kategori');
    }

    public function edit($id) {
        $data['title']    = 'Edit Kategori';
        $data['kategori'] = $this->Kategori_model->get_by_id($id);
        if (!$data['kategori']) { show_404(); }
        $this->render('kategori/form_edit', $data);
    }

    public function update($id) {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors('<br>'));
            redirect('kategori/edit/' . $id);
        }

        $this->Kategori_model->update($id, [
            'nama_kategori' => $this->input->post('nama_kategori', TRUE),
            'deskripsi'     => $this->input->post('deskripsi', TRUE),
        ]);
        $this->session->set_flashdata('success', 'Kategori berhasil diupdate!');
        redirect('kategori');
    }

    public function hapus($id) {
        $jumlah = $this->Kategori_model->count_buku($id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', 'Kategori tidak bisa dihapus karena masih memiliki ' . $jumlah . ' buku terdaftar.');
            redirect('kategori');
        }
        $this->Kategori_model->hapus($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
        redirect('kategori');
    }
}
