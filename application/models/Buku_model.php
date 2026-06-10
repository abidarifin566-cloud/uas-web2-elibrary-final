<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model {

    protected $table = 'buku';

    public function get_all() {
        return $this->db->select('b.*, k.nama_kategori')
            ->from('buku b')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->select('b.*, k.nama_kategori')
            ->from('buku b')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->where('b.id', $id)
            ->get()->row();
    }

    public function get_paginate($keyword, $limit, $offset, $kategori_id = null) {
        $this->db->select('b.*, k.nama_kategori')
            ->from('buku b')
            ->join('kategori k', 'k.id = b.kategori_id', 'left');
        if ($keyword) {
            $this->db->group_start()
                ->like('b.judul', $keyword)
                ->or_like('b.pengarang', $keyword)
                ->or_like('k.nama_kategori', $keyword)
                ->group_end();
        }
        if ($kategori_id) {
            $this->db->where('b.kategori_id', $kategori_id);
        }
        return $this->db->limit($limit, $offset)->order_by('b.judul', 'ASC')->get()->result();
    }

    public function count_search($keyword, $kategori_id = null) {
        $this->db->from('buku b')->join('kategori k', 'k.id = b.kategori_id', 'left');
        if ($keyword) {
            $this->db->group_start()
                ->like('b.judul', $keyword)
                ->or_like('b.pengarang', $keyword)
                ->or_like('k.nama_kategori', $keyword)
                ->group_end();
        }
        if ($kategori_id) {
            $this->db->where('b.kategori_id', $kategori_id);
        }
        return $this->db->count_all_results();
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function get_available() {
        return $this->db->where('stok >', 0)->get($this->table)->result();
    }

    public function get_katalog_api() {
        return $this->db->select('b.id, b.judul, b.pengarang, b.penerbit, b.tahun_terbit, b.stok, k.nama_kategori')
            ->from('buku b')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->order_by('b.judul', 'ASC')
            ->get()->result();
    }

    public function tambah($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    public function hapus($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
