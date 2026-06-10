<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_admin();
        $this->load->model(['Anggota_model', 'User_model']);
        $this->load->library('pagination');
    }

    public function index() {
        $keyword  = $this->input->get('keyword', TRUE);
        $page     = $this->uri->segment(3) ? $this->uri->segment(3) : 0;
        $per_page = 10;

        $total   = $this->Anggota_model->count_search($keyword);
        $anggota = $this->Anggota_model->get_paginate($keyword, $per_page, $page);

        $config_pag                = [];
        $config_pag['base_url']    = base_url('anggota/index');
        $config_pag['total_rows']  = $total;
        $config_pag['per_page']    = $per_page;
        $config_pag['uri_segment'] = 3;
        $config_pag['full_tag_open']  = '<nav><ul class="pagination justify-content-center mb-0">';
        $config_pag['full_tag_close'] = '</ul></nav>';
        $config_pag['cur_tag_open']   = '<li class="page-item active"><a class="page-link" href="#">';
        $config_pag['cur_tag_close']  = '</a></li>';
        $config_pag['num_tag_open']   = '<li class="page-item">';
        $config_pag['num_tag_close']  = '</li>';
        $config_pag['attributes']     = ['class' => 'page-link'];
        $config_pag['prev_link']      = '&laquo;';
        $config_pag['next_link']      = '&raquo;';
        $config_pag['prev_tag_open']  = '<li class="page-item">';
        $config_pag['prev_tag_close'] = '</li>';
        $config_pag['next_tag_open']  = '<li class="page-item">';
        $config_pag['next_tag_close'] = '</li>';
        $config_pag['cur_page']       = ($page ? $page : 'n');
        $this->pagination->initialize($config_pag);

        $data['title']      = 'Manajemen Anggota';
        $data['anggota']    = $anggota;
        $data['total']      = $total;
        $data['keyword']    = $keyword;
        $data['pagination'] = $this->pagination->create_links();
        $this->render('anggota/index', $data);
    }

    public function tambah() {
        $data['title'] = 'Tambah Anggota';
        $this->render('anggota/form', $data);
    }

    public function simpan() {
        $this->form_validation->set_rules('nama',     'Nama',     'required|trim|min_length[3]');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|is_unique[users.username]');
        $this->form_validation->set_rules('email',    'Email',    'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('alamat',   'Alamat',   'trim');
        $this->form_validation->set_rules('telepon',  'Telepon',  'trim|max_length[20]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors('<br>'));
            redirect('anggota/tambah');
        }

        // Database Transaction
        $this->db->trans_start();

        $user_data = [
            'username'     => $this->input->post('username', TRUE),
            'email'        => $this->input->post('email', TRUE),
            'nama_lengkap' => $this->input->post('nama', TRUE),
            'password'     => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role'         => 'anggota',
        ];
        $user_id = $this->User_model->tambah($user_data);

        $count   = $this->Anggota_model->count_all() + 1;
        $no_anggota = 'AGT-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $anggota_data = [
            'user_id'    => $user_id,
            'no_anggota' => $no_anggota,
            'nama'       => $this->input->post('nama', TRUE),
            'alamat'     => $this->input->post('alamat', TRUE),
            'telepon'    => $this->input->post('telepon', TRUE),
            'tgl_daftar' => date('Y-m-d'),
        ];
        $this->Anggota_model->tambah($anggota_data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menyimpan anggota. Transaksi dibatalkan.');
        } else {
            $this->session->set_flashdata('success', 'Anggota berhasil ditambahkan! No. Anggota: ' . $no_anggota);
        }

        redirect('anggota');
    }

    public function edit($id) {
        $data['title']   = 'Edit Anggota';
        $data['anggota'] = $this->Anggota_model->get_by_id($id);
        if (!$data['anggota']) { show_404(); }
        $this->render('anggota/form_edit', $data);
    }

    public function update($id) {
        $this->form_validation->set_rules('nama',    'Nama',    'required|trim|min_length[3]');
        $this->form_validation->set_rules('alamat',  'Alamat',  'trim');
        $this->form_validation->set_rules('telepon', 'Telepon', 'trim|max_length[20]');
        $this->form_validation->set_rules('status',  'Status',  'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors('<br>'));
            redirect('anggota/edit/' . $id);
        }

        $save = [
            'nama'    => $this->input->post('nama', TRUE),
            'alamat'  => $this->input->post('alamat', TRUE),
            'telepon' => $this->input->post('telepon', TRUE),
            'status'  => $this->input->post('status'),
        ];
        $this->Anggota_model->update($id, $save);
        $this->session->set_flashdata('success', 'Data anggota berhasil diupdate!');
        redirect('anggota');
    }

    public function hapus($id) {
        $this->Anggota_model->hapus($id);
        $this->session->set_flashdata('success', 'Anggota berhasil dihapus!');
        redirect('anggota');
    }
}
