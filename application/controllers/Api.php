<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Buku_model', 'Peminjaman_model', 'Anggota_model']);
    }

    private function _json($status, $message, $data = null, $code = 200) {
        http_response_code($code);
        $this->output->set_content_type('application/json');
        return $this->output->set_output(json_encode([
            'status'  => $status,
            'message' => $message,
            'data'    => $data,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private function _cek_login() {
        if (!$this->session->userdata('logged_in')) {
            $this->_json('error', 'Unauthorized: Silakan login terlebih dahulu', null, 401);
            return false;
        }
        return [
            'id'       => $this->session->userdata('user_id'),
            'username' => $this->session->userdata('username'),
            'role'     => $this->session->userdata('role'),
        ];
    }

    // GET /api/buku
    // GET /api/buku/{id}
    public function buku($id = null) {
        if (!$user = $this->_cek_login()) return;

        if ($this->input->server('REQUEST_METHOD') !== 'GET') {
            return $this->_json('error', 'Method not allowed', null, 405);
        }

        if ($id) {
            $buku = $this->Buku_model->get_by_id($id);
            if (!$buku) return $this->_json('error', 'Buku tidak ditemukan', null, 404);
            return $this->_json('success', 'OK', $buku);
        }

        $keyword = $this->input->get('keyword', TRUE);
        $page    = (int)$this->input->get('page', TRUE) ?: 1;
        $limit   = 10;
        $offset  = ($page - 1) * $limit;
        $total   = $this->Buku_model->count_search($keyword);
        $buku    = $this->Buku_model->get_paginate($keyword, $limit, $offset);

        return $this->_json('success', 'OK', [
            'total'      => $total,
            'page'       => $page,
            'per_page'   => $limit,
            'total_page' => ceil($total / $limit),
            'buku'       => $buku,
        ]);
    }

    // GET /api/peminjaman?status=dipinjam
    public function peminjaman() {
        if (!$user = $this->_cek_login()) return;
        if ($user['role'] !== 'admin') return $this->_json('error', 'Forbidden: Admin only', null, 403);

        $status = $this->input->get('status', TRUE);
        $data   = $this->Peminjaman_model->get_for_api($status);
        return $this->_json('success', 'OK', ['total' => count($data), 'peminjaman' => $data]);
    }

    // GET /api/anggota
    public function anggota() {
        if (!$user = $this->_cek_login()) return;
        if ($user['role'] !== 'admin') return $this->_json('error', 'Forbidden: Admin only', null, 403);

        $data = $this->Anggota_model->get_for_api();
        return $this->_json('success', 'OK', ['total' => count($data), 'anggota' => $data]);
    }

    // GET /api/katalog
    public function katalog() {
        $buku = $this->Buku_model->get_katalog_api();
        return $this->_json('success', 'OK', ['katalog' => $buku]);
    }

    // GET /api/docs
    public function docs() {
        if (!$this->_cek_login()) return;
        $this->output->set_content_type('text/html');
        $this->load->view('api/docs');
    }
}
