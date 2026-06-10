<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman_model extends CI_Model {

    protected $table = 'peminjaman';

    public function get_paginate($keyword, $limit, $offset) {
        $this->_base_query();
        if ($keyword) {
            $this->db->group_start()
                ->like('u.nama_lengkap', $keyword)
                ->or_like('b.judul', $keyword)
                ->or_like('p.status', $keyword)
                ->group_end();
        }
        return $this->db->order_by('p.tgl_pinjam','DESC')->limit($limit, $offset)->get()->result();
    }

    public function count_search($keyword) {
        $this->_base_query();
        if ($keyword) {
            $this->db->group_start()
                ->like('u.nama_lengkap', $keyword)
                ->or_like('b.judul', $keyword)
                ->or_like('p.status', $keyword)
                ->group_end();
        }
        return $this->db->count_all_results();
    }

    public function get_by_id($id) {
        return $this->db->select('p.*, u.nama_lengkap as nama_anggota, a.no_anggota, b.judul, b.pengarang')
            ->from('peminjaman p')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->where('p.id', $id)
            ->get()->row();
    }

    public function get_all_for_report() {
        return $this->db->select('p.*, u.nama_lengkap as nama_anggota, a.no_anggota, b.judul, b.pengarang')
            ->from('peminjaman p')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->order_by('p.tgl_pinjam','DESC')
            ->get()->result();
    }

    public function get_for_api($status = null) {
        $this->db->select('p.id, a.no_anggota, u.nama_lengkap as nama_anggota, b.judul, p.tgl_pinjam, p.tgl_due, p.tgl_kembali, p.status')
            ->from('peminjaman p')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->join('buku b', 'b.id = p.buku_id', 'left');
        if ($status) { $this->db->where('p.status', $status); }
        return $this->db->order_by('p.tgl_pinjam','DESC')->get()->result();
    }

    public function get_terbaru($limit = 5) {
        return $this->db->select('p.*, u.nama_lengkap as nama_anggota, b.judul')
            ->from('peminjaman p')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->order_by('p.created_at','DESC')
            ->limit($limit)->get()->result();
    }

    public function count_aktif() {
        return $this->db->where('status','dipinjam')->count_all_results($this->table);
    }

    public function count_terlambat() {
        return $this->db->where('status','terlambat')->count_all_results($this->table);
    }

    public function get_paginate_by_anggota($anggota_id, $keyword, $limit, $offset) {
        $this->db->select('p.*, b.judul, b.pengarang, k.nama_kategori')
            ->from('peminjaman p')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->where('p.anggota_id', $anggota_id);
        if ($keyword) {
            $this->db->group_start()
                ->like('b.judul', $keyword)
                ->or_like('p.status', $keyword)
                ->group_end();
        }
        return $this->db->order_by('p.tgl_pinjam','DESC')->limit($limit, $offset)->get()->result();
    }

    public function count_search_by_anggota($anggota_id, $keyword) {
        $this->db->from('peminjaman p')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->where('p.anggota_id', $anggota_id);
        if ($keyword) {
            $this->db->group_start()
                ->like('b.judul', $keyword)
                ->or_like('p.status', $keyword)
                ->group_end();
        }
        return $this->db->count_all_results();
    }

    public function get_by_anggota($anggota_id, $limit = null) {
        $this->db->select('p.*, b.judul, b.pengarang, b.cover, k.nama_kategori')
            ->from('peminjaman p')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->where('p.anggota_id', $anggota_id)
            ->order_by('p.tgl_pinjam', 'DESC');
        if ($limit) $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function count_aktif_by_anggota($anggota_id) {
        return $this->db->where('anggota_id', $anggota_id)
            ->where_in('status', ['dipinjam', 'terlambat'])
            ->count_all_results($this->table);
    }

    public function count_selesai_by_anggota($anggota_id) {
        return $this->db->where('anggota_id', $anggota_id)
            ->where('status', 'dikembalikan')
            ->count_all_results($this->table);
    }

    public function get_aktif_by_anggota($anggota_id) {
        return $this->db->select('p.*, b.judul, b.pengarang, b.cover, k.nama_kategori')
            ->from('peminjaman p')
            ->join('buku b', 'b.id = p.buku_id', 'left')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->where('p.anggota_id', $anggota_id)
            ->where_in('p.status', ['dipinjam', 'terlambat'])
            ->order_by('p.tgl_due', 'ASC')
            ->get()->result();
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function tambah($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    private function _base_query() {
        $this->db->select('p.*, u.nama_lengkap as nama_anggota, a.no_anggota, b.judul')
            ->from('peminjaman p')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->join('buku b', 'b.id = p.buku_id', 'left');
    }
}
