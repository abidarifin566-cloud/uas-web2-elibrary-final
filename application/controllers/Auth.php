<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        redirect('login');
    }

    public function login() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required|trim');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() == FALSE) {
                $data['error_form'] = validation_errors();
                $this->render_plain('auth/login', $data);
            } else {
                $username = $this->input->post('username', TRUE);
                $password = $this->input->post('password');
                $user = $this->User_model->cek_login($username, $password);

                if ($user) {
                    if ($user->status !== 'aktif') {
                        $data['error'] = 'Akun Anda tidak aktif. Hubungi administrator.';
                        $this->render_plain('auth/login', $data);
                        return;
                    }
                    $sess = [
                        'logged_in'    => TRUE,
                        'user_id'      => $user->id,
                        'username'     => $user->username,
                        'nama_lengkap' => $user->nama_lengkap,
                        'role'         => $user->role,
                        'email'        => $user->email,
                        'foto'         => $user->foto ?? null,
                    ];
                    $this->session->set_userdata($sess);
                    redirect('dashboard');
                } else {
                    $data['error'] = 'Username atau password salah.';
                    $this->render_plain('auth/login', $data);
                }
            }
        } else {
            $this->render_plain('auth/login', []);
        }
    }

    public function register() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|max_length[50]|is_unique[users.username]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim|min_length[3]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password]');

            if ($this->form_validation->run() == FALSE) {
                $data['error_form'] = validation_errors();
                $this->render_plain('auth/register', $data);
            } else {
                $data_user = [
                    'username'     => $this->input->post('username', TRUE),
                    'email'        => $this->input->post('email', TRUE),
                    'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                    'password'     => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'role'         => 'anggota',
                ];
                $user_id = $this->User_model->tambah($data_user);

                // Buat data anggota otomatis
                if ($user_id) {
                    $no = 'AGT-' . str_pad($user_id, 4, '0', STR_PAD_LEFT);
                    $this->load->model('Anggota_model');
                    $this->Anggota_model->tambah([
                        'user_id'    => $user_id,
                        'no_anggota' => $no,
                        'nama'       => $this->input->post('nama_lengkap', TRUE),
                        'tgl_daftar' => date('Y-m-d'),
                    ]);
                }

                $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
                redirect('login');
            }
        } else {
            $this->render_plain('auth/register', []);
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
