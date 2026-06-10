<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'users';

    public function cek_login($username, $password) {
        $user = $this->db->get_where($this->table, ['username' => $username])->row();
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return FALSE;
    }

    public function tambah($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    public function hapus($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
