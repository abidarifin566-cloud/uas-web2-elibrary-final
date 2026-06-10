<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_login();
        $this->load->model(['Buku_model', 'Anggota_model', 'Peminjaman_model', 'Denda_model']);
    }

    public function index() {
        $role    = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        if ($role === 'admin') {
            // Dashboard Admin
            $data['title']            = 'Dashboard';
            $data['total_buku']       = $this->Buku_model->count_all();
            $data['total_anggota']    = $this->Anggota_model->count_all();
            $data['total_peminjaman'] = $this->Peminjaman_model->count_aktif();
            $data['total_terlambat']  = $this->Peminjaman_model->count_terlambat();
            $data['total_denda']      = $this->Denda_model->total_belum_bayar();
            $data['peminjaman_baru']  = $this->Peminjaman_model->get_terbaru(5);
            $this->render('dashboard/index', $data);
        } else {
            // Dashboard Siswa/Anggota
            $this->load->model('Denda_model');
            $anggota = $this->Anggota_model->get_by_user_id($user_id);
            $anggota_id = $anggota ? $anggota->id : null;

            $data['title']          = 'Dashboard';
            $data['anggota']        = $anggota;
            $data['pinjam_aktif']   = $anggota_id ? $this->Peminjaman_model->get_aktif_by_anggota($anggota_id) : [];
            $data['total_pinjam']   = $anggota_id ? $this->Peminjaman_model->count_aktif_by_anggota($anggota_id) : 0;
            $data['total_selesai']  = $anggota_id ? $this->Peminjaman_model->count_selesai_by_anggota($anggota_id) : 0;
            $data['riwayat']        = $anggota_id ? $this->Peminjaman_model->get_by_anggota($anggota_id, 5) : [];
            $data['total_buku']     = $this->Buku_model->count_all();
            $data['denda_saya']     = $anggota_id ? $this->Denda_model->total_belum_bayar_by_anggota($anggota_id) : 0;
            $this->render('dashboard/siswa', $data);
        }
    }
}
