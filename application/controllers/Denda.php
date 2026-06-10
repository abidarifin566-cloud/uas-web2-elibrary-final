<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Denda extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_login();
        $this->load->model('Denda_model');
        $this->load->library('pagination');
    }

    public function index() {
        $keyword  = $this->input->get('keyword', TRUE);
        $page     = $this->uri->segment(3) ? $this->uri->segment(3) : 0;
        $per_page = 10;
        $role     = $this->session->userdata('role');
        $user_id  = $this->session->userdata('user_id');

        if ($role === 'admin') {
            $total = $this->Denda_model->count_search($keyword);
            $denda = $this->Denda_model->get_paginate($keyword, $per_page, $page);
            $data['total_denda']  = $this->Denda_model->total_belum_bayar();
            $data['total_lunas']  = $this->Denda_model->total_sudah_bayar();
            $data['count_belum']  = $this->Denda_model->count_belum_bayar();
            $data['count_lunas']  = $this->Denda_model->count_sudah_bayar();
        } else {
            $this->load->model('Anggota_model');
            $anggota    = $this->Anggota_model->get_by_user_id($user_id);
            $anggota_id = $anggota ? $anggota->id : 0;
            $total = $this->Denda_model->count_search_by_anggota($anggota_id, $keyword);
            $denda = $this->Denda_model->get_paginate_by_anggota($anggota_id, $keyword, $per_page, $page);
            $data['total_denda']  = $this->Denda_model->total_belum_bayar_by_anggota($anggota_id);
            $data['total_lunas']  = 0;
            $data['count_belum']  = 0;
            $data['count_lunas']  = 0;
        }

        $config_pag                = [];
        $config_pag['base_url']    = base_url('denda/index');
        $config_pag['total_rows']  = $total;
        $config_pag['per_page']    = $per_page;
        $config_pag['uri_segment'] = 3;
        $this->load->config('pagination');
        $this->pagination->initialize($config_pag);

        $data['title']      = $role === 'admin' ? 'Manajemen Denda' : 'Denda Saya';
        $data['denda']      = $denda;
        $data['total']      = $total;
        $data['keyword']    = $keyword;
        $data['pagination'] = $this->pagination->create_links();
        $this->render('denda/index', $data);
    }

    public function bayar($id) {
        $this->cek_admin();
        $data['title'] = 'Konfirmasi Bayar Denda';
        $data['denda'] = $this->Denda_model->get_by_id($id);
        if (!$data['denda']) { show_404(); }
        $this->render('denda/bayar', $data);
    }

    public function proses_bayar($id) {
        $this->cek_admin();
        $this->Denda_model->update($id, [
            'status_bayar' => 'sudah',
            'tgl_bayar'    => date('Y-m-d'),
        ]);
        $this->session->set_flashdata('success', 'Pembayaran denda berhasil dicatat!');
        redirect('denda');
    }
}
