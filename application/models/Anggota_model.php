<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota_model extends CI_Model {

    protected $table = 'anggota';

    public function get_all() {
        return $this->db->select('a.*, u.email, u.username, u.nama_lengkap, u.status as status_user')
            ->from('anggota a')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->order_by('u.nama_lengkap','ASC')
            ->get()->result();
    }

    public function get_all_aktif() {
        return $this->db->select('a.*, u.status, u.nama_lengkap')
            ->from('anggota a')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->where('u.status', 'aktif')
            ->order_by('u.nama_lengkap','ASC')
            ->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->select('a.*, u.email, u.username, u.nama_lengkap')
            ->from('anggota a')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->where('a.id', $id)
            ->get()->row();
    }

    public function get_by_user_id($user_id) {
        return $this->db->get_where($this->table, ['user_id' => $user_id])->row();
    }

    public function get_paginate($keyword, $limit, $offset) {
        $this->db->select('a.*, u.email, u.username, u.nama_lengkap, u.status as status_user')
            ->from('anggota a')
            ->join('users u', 'u.id = a.user_id', 'left');
        if ($keyword) {
            $this->db->group_start()
                ->like('u.nama_lengkap', $keyword)
                ->or_like('a.no_anggota', $keyword)
                ->or_like('a.telepon', $keyword)
                ->group_end();
        }
        return $this->db->limit($limit, $offset)->order_by('u.nama_lengkap','ASC')->get()->result();
    }

    public function count_search($keyword) {
        $this->db->from('anggota a')->join('users u','u.id = a.user_id','left');
        if ($keyword) {
            $this->db->group_start()
                ->like('u.nama_lengkap', $keyword)
                ->or_like('a.no_anggota', $keyword)
                ->or_like('a.telepon', $keyword)
                ->group_end();
        }
        return $this->db->count_all_results();
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function get_for_api() {
        return $this->db->select('a.id, a.no_anggota, u.nama_lengkap as nama, a.telepon, a.tgl_daftar, u.status')
            ->from('anggota a')
            ->join('users u', 'u.id = a.user_id', 'left')
            ->order_by('u.nama_lengkap','ASC')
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
