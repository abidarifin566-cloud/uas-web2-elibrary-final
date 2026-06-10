<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller: Pagination
 * P12 - Pagination + Search Persistence (Session)
 * Studi kasus: Daftar Anggota e-Library dengan pencarian persisten
 */
class Pagination extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_login();
        $this->load->model('Anggota_model');
        $this->load->library(['pagination']);
        $this->load->helper('tgl_indo');
    }

    public function index() {
        // ── Search Persistence via Session ──────────────────────
        if ($this->input->post('submit')) {
            $keyword = trim((string)$this->input->post('keyword'));
            $this->session->set_userdata('keyword_anggota', $keyword);
        } elseif ($this->input->post('reset')) {
            $this->session->unset_userdata('keyword_anggota');
            $keyword = '';
        } else {
            $keyword = $this->session->userdata('keyword_anggota') ?: '';
        }

        // ── Pagination Config ────────────────────────────────────
        $per_page    = 10;
        $total_rows  = $this->Anggota_model->count_search($keyword);

        $config['base_url']   = site_url('pagination/index');
        $config['total_rows'] = $total_rows;
        $config['per_page']   = $per_page;

        // Bootstrap 5 styling
        $config['full_tag_open']  = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['cur_tag_open']   = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close']  = '</a></li>';
        $config['num_tag_open']   = '<li class="page-item">';
        $config['num_tag_close']  = '</li>';
        $config['attributes']     = ['class' => 'page-link'];
        $config['prev_link']      = '&laquo;';
        $config['next_link']      = '&raquo;';
        $config['prev_tag_open']  = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open']  = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        // Fix PHP 8.1+ compatibility
        $page              = $this->uri->segment(3);
        $config['cur_page'] = ($page !== NULL) ? $page : 'n';
        $this->pagination->initialize($config);
        $offset = ($page !== NULL) ? (int)$page : 0;

        $data['anggota']    = $this->Anggota_model->get_paginate($keyword, $per_page, $offset);
        $data['pagination'] = $this->pagination->create_links();
        $data['total_rows'] = $total_rows;
        $data['keyword']    = $keyword;
        $data['start']      = $offset;
        $data['title']      = 'Daftar Anggota (Pagination)';

        $this->render('pagination/index', $data);
    }

    public function export_pdf() {
        $this->load->library('pdf_gen');
        $data['anggota'] = $this->Anggota_model->get_all();
        $data['title']   = 'Laporan Data Anggota';
        $this->pdf_gen->generate('pagination/pdf_anggota', $data, 'Laporan_Anggota', 'A4', 'portrait');
    }
}
