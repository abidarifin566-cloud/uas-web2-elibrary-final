<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_login();
        $this->load->model(['Peminjaman_model', 'Buku_model', 'Anggota_model', 'Denda_model']);
        $this->load->library('pagination');
    }

    public function index() {
        $keyword  = $this->input->get('keyword', TRUE);
        $page     = $this->uri->segment(3) ? $this->uri->segment(3) : 0;
        $per_page = 10;
        $role     = $this->session->userdata('role');
        $user_id  = $this->session->userdata('user_id');

        if ($role === 'admin') {
            $total      = $this->Peminjaman_model->count_search($keyword);
            $peminjaman = $this->Peminjaman_model->get_paginate($keyword, $per_page, $page);
        } else {
            $this->load->model('Anggota_model');
            $anggota    = $this->Anggota_model->get_by_user_id($user_id);
            $anggota_id = $anggota ? $anggota->id : 0;
            $total      = $this->Peminjaman_model->count_search_by_anggota($anggota_id, $keyword);
            $peminjaman = $this->Peminjaman_model->get_paginate_by_anggota($anggota_id, $keyword, $per_page, $page);
        }

        $config_pag                = [];
        $config_pag['base_url']    = base_url('peminjaman/index');
        $config_pag['total_rows']  = $total;
        $config_pag['per_page']    = $per_page;
        $config_pag['uri_segment'] = 3;
        $this->load->config('pagination');
        $this->pagination->initialize($config_pag);

        $data['title']       = $role === 'admin' ? 'Manajemen Peminjaman' : 'Riwayat Peminjaman Saya';
        $data['peminjaman']  = $peminjaman;
        $data['total']       = $total;
        $data['keyword']     = $keyword;
        $data['pagination']  = $this->pagination->create_links();
        $this->render('peminjaman/index', $data);
    }

    public function pinjam_siswa() {
        // Hanya untuk role anggota/siswa
        $this->cek_login();
        if ($this->session->userdata('role') === 'admin') {
            $this->session->set_flashdata('error', 'Admin tidak bisa meminjam buku lewat halaman ini.');
            redirect('buku');
        }

        $this->form_validation->set_rules('buku_id',    'Buku',       'required|numeric');
        $this->form_validation->set_rules('tgl_pinjam', 'Tgl Pinjam', 'required');
        $this->form_validation->set_rules('durasi',     'Durasi',     'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('buku');
        }

        // Ambil data anggota berdasarkan user yang login
        $user_id = $this->session->userdata('user_id');
        $anggota = $this->Anggota_model->get_by_user_id($user_id);

        if (!$anggota) {
            $this->session->set_flashdata('error', 'Data anggota tidak ditemukan. Hubungi administrator.');
            redirect('buku');
        }

        $buku_id = $this->input->post('buku_id');
        $buku    = $this->Buku_model->get_by_id($buku_id);

        if (!$buku || $buku->stok < 1) {
            $this->session->set_flashdata('error', 'Stok buku habis atau buku tidak ditemukan.');
            redirect('buku');
        }

        $tgl_pinjam = $this->input->post('tgl_pinjam');
        $durasi     = (int)$this->input->post('durasi');
        $tgl_due    = date('Y-m-d', strtotime($tgl_pinjam . ' + ' . $durasi . ' days'));

        $this->db->trans_start();

        $this->Peminjaman_model->tambah([
            'anggota_id' => $anggota->id,
            'buku_id'    => $buku_id,
            'tgl_pinjam' => $tgl_pinjam,
            'tgl_due'    => $tgl_due,
            'status'     => 'dipinjam',
        ]);

        $this->Buku_model->update($buku_id, ['stok' => $buku->stok - 1]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal memproses peminjaman. Coba lagi.');
        } else {
            $this->session->set_flashdata('success', 'Berhasil meminjam buku "' . $buku->judul . '"! Harap dikembalikan sebelum ' . date('d M Y', strtotime($tgl_due)) . '.');
        }

        redirect('buku');
    }

    public function tambah() {
        $this->cek_admin();
        $data['title']   = 'Tambah Peminjaman';
        $data['anggota'] = $this->Anggota_model->get_all_aktif();
        $data['buku']    = $this->Buku_model->get_available();
        $this->render('peminjaman/form', $data);
    }

    public function simpan() {
        $this->cek_admin();
        $this->form_validation->set_rules('anggota_id', 'Anggota',   'required|numeric');
        $this->form_validation->set_rules('buku_id',    'Buku',      'required|numeric');
        $this->form_validation->set_rules('tgl_pinjam', 'Tgl Pinjam','required');
        $this->form_validation->set_rules('durasi',     'Durasi',    'required|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors('<br>'));
            redirect('peminjaman/tambah');
        }

        $buku_id    = $this->input->post('buku_id');
        $buku       = $this->Buku_model->get_by_id($buku_id);

        if ($buku->stok < 1) {
            $this->session->set_flashdata('error', 'Stok buku habis!');
            redirect('peminjaman/tambah');
        }

        $tgl_pinjam = $this->input->post('tgl_pinjam');
        $durasi     = (int)$this->input->post('durasi');
        $tgl_kembali = date('Y-m-d', strtotime($tgl_pinjam . ' + ' . $durasi . ' days'));

        // Database Transaction
        $this->db->trans_start();

        $this->Peminjaman_model->tambah([
            'anggota_id' => $this->input->post('anggota_id'),
            'buku_id'    => $buku_id,
            'tgl_pinjam' => $tgl_pinjam,
            'tgl_due'    => $tgl_kembali,
            'status'     => 'dipinjam',
        ]);

        // Kurangi stok buku
        $this->Buku_model->update($buku_id, ['stok' => $buku->stok - 1]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menyimpan peminjaman.');
        } else {
            $this->session->set_flashdata('success', 'Peminjaman berhasil dicatat!');
        }

        redirect('peminjaman');
    }

    public function kembali($id) {
        $this->cek_admin();
        $data['title']      = 'Proses Pengembalian';
        $data['peminjaman'] = $this->Peminjaman_model->get_by_id($id);
        if (!$data['peminjaman']) { show_404(); }
        $this->render('peminjaman/kembali', $data);
    }

    public function proses_kembali($id) {
        $this->cek_admin();
        $pinjam     = $this->Peminjaman_model->get_by_id($id);
        $tgl_kembali_aktual = date('Y-m-d');
        $tgl_rencana = $pinjam->tgl_due;

        $this->db->trans_start();

        // Hitung keterlambatan
        $selisih = (strtotime($tgl_kembali_aktual) - strtotime($tgl_rencana)) / 86400;
        $status  = ($selisih > 0) ? 'terlambat' : 'dikembalikan';

        $this->Peminjaman_model->update($id, [
            'tgl_kembali' => $tgl_kembali_aktual,
            'status'      => $status,
        ]);

        // Kembalikan stok
        $buku = $this->Buku_model->get_by_id($pinjam->buku_id);
        $this->Buku_model->update($pinjam->buku_id, ['stok' => $buku->stok + 1]);

        // Buat denda jika terlambat
        if ($selisih > 0) {
            $tarif = 1000;
            $this->Denda_model->tambah([
                'peminjaman_id' => $id,
                'hari_terlambat'=> (int)$selisih,
                'total_denda'   => $selisih * $tarif,
                'status_bayar'  => 'belum',
            ]);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal memproses pengembalian.');
        } else {
            $msg = 'Buku berhasil dikembalikan!';
            if ($selisih > 0) {
                $msg .= ' Terlambat ' . (int)$selisih . ' hari. Denda: Rp ' . number_format($selisih * 1000, 0, ',', '.');
            }
            $this->session->set_flashdata('success', $msg);
        }

        redirect('peminjaman');
    }
}
