<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Denda_model extends CI_Model {

    protected $table = 'denda';

    public function get_paginate($keyword, $limit, $offset) {
        $this->_base_query();
        if ($keyword) {
            $this->db->group_start()
                ->like('u.nama_lengkap', $keyword)
                ->or_like('b.judul', $keyword)
                ->or_like('d.status_bayar', $keyword)
                ->group_end();
        }
        return $this->db->order_by('d.created_at','DESC')->limit($limit, $offset)->get()->result();
    }

    public function count_search($keyword) {
        $this->_base_query();
        if ($keyword) {
            $this->db->group_start()
                ->like('u.nama_lengkap', $keyword)
                ->or_like('b.judul', $keyword)
                ->or_like('d.status_bayar', $keyword)
                ->group_end();
        }
        return $this->db->count_all_results();
    }

    public function get_by_id($id) {
        return $this->db->select('d.*, u.nama_lengkap as nama_anggota, a.no_anggota, b.judul, p.tgl_pinjam, p.tgl_due, p.tgl_kembali')
            ->from('denda d')
            ->join('peminjaman p', 'p.id = d.peminjaman_id', 'left')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->where('d.id', $id)
            ->get()->row();
    }

    public function get_all_for_report() {
        return $this->db->select('d.*, u.nama_lengkap as nama_anggota, a.no_anggota, b.judul, p.tgl_pinjam, p.tgl_kembali')
            ->from('denda d')
            ->join('peminjaman p', 'p.id = d.peminjaman_id', 'left')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->order_by('d.created_at','DESC')
            ->get()->result();
    }

    private function _table_exists() {
        return $this->db->table_exists($this->table);
    }

    public function total_belum_bayar() {
        if (!$this->_table_exists()) return 0;
        $row = $this->db->select_sum('total_denda')->where('status_bayar','belum')->get($this->table)->row();
        return $row ? $row->total_denda : 0;
    }

    public function total_sudah_bayar() {
        if (!$this->_table_exists()) return 0;
        $row = $this->db->select_sum('total_denda')->where('status_bayar','sudah')->get($this->table)->row();
        return $row ? $row->total_denda : 0;
    }

    public function count_belum_bayar() {
        if (!$this->_table_exists()) return 0;
        return $this->db->where('status_bayar','belum')->count_all_results($this->table);
    }

    public function count_sudah_bayar() {
        if (!$this->_table_exists()) return 0;
        return $this->db->where('status_bayar','sudah')->count_all_results($this->table);
    }

    public function get_paginate_by_anggota($anggota_id, $keyword, $limit, $offset) {
        $this->_base_query();
        $this->db->where('p.anggota_id', $anggota_id);
        if ($keyword) {
            $this->db->group_start()
                ->like('b.judul', $keyword)
                ->or_like('d.status_bayar', $keyword)
                ->group_end();
        }
        return $this->db->order_by('d.created_at','DESC')->limit($limit, $offset)->get()->result();
    }

    public function count_search_by_anggota($anggota_id, $keyword) {
        $this->_base_query();
        $this->db->where('p.anggota_id', $anggota_id);
        if ($keyword) {
            $this->db->group_start()
                ->like('b.judul', $keyword)
                ->or_like('d.status_bayar', $keyword)
                ->group_end();
        }
        return $this->db->count_all_results();
    }

    public function total_belum_bayar_by_anggota($anggota_id) {
        if (!$this->_table_exists()) return 0;
        $row = $this->db->select_sum('d.total_denda')
            ->from('denda d')
            ->join('peminjaman p', 'p.id = d.peminjaman_id', 'left')
            ->where('p.anggota_id', $anggota_id)
            ->where('d.status_bayar', 'belum')
            ->get()->row();
        return $row ? $row->total_denda : 0;
    }

    public function count_menunggu() {
        if (!$this->_table_exists()) return 0;
        return $this->db->where('status_bayar','menunggu')->count_all_results($this->table);
    }

    public function tambah($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    private function _base_query() {
        $this->db->select('d.*, u.nama_lengkap as nama_anggota, a.no_anggota, b.judul, p.tgl_pinjam, p.tgl_due')
            ->from('denda d')
            ->join('peminjaman p', 'p.id = d.peminjaman_id', 'left')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->join('buku b', 'b.id = p.buku_id', 'left');
    }
}
