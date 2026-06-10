<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

    protected $table = 'kategori';

    public function get_all() {
        return $this->db->order_by('nama_kategori','ASC')->get($this->table)->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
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

    public function get_all_with_count() {
        return $this->db->select('k.*, COUNT(b.id) as jumlah_buku')
            ->from('kategori k')
            ->join('buku b', 'b.kategori_id = k.id', 'left')
            ->group_by('k.id')
            ->order_by('k.nama_kategori', 'ASC')
            ->get()->result();
    }

    public function count_buku($id) {
        return $this->db->where('kategori_id', $id)->count_all_results('buku');
    }
}
