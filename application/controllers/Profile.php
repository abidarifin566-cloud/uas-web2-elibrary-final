<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller: Profile
 * P12 - Edit profil + Upload & Resize foto profil
 * Sesuai pola modul: load library upload & image_lib
 */
class Profile extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_login();
        $this->load->model('User_model');
        $this->load->library(['form_validation', 'upload', 'image_lib']);
    }

    // ── Tampilkan halaman profil ──────────────────────────────────
    public function index() {
        $user_id       = $this->session->userdata('user_id');
        $data['user']  = $this->User_model->get_by_id($user_id);
        $data['title'] = 'Profil Saya';
        $this->render('profile/index', $data);
    }

    // ── Proses update data profil ─────────────────────────────────
    public function update() {
        $user_id = $this->session->userdata('user_id');

        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('email',        'Email',        'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors('<br>'));
            redirect('profile');
        }

        $save = [
            'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
            'email'        => $this->input->post('email', TRUE),
        ];

        // Ubah password hanya jika diisi
        $password = $this->input->post('password');
        if (!empty($password)) {
            $save['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->User_model->update($user_id, $save);

        // Update session agar nama di sidebar langsung berubah
        $this->session->set_userdata('nama_lengkap', $save['nama_lengkap']);

        $this->session->set_flashdata('success', 'Profil berhasil diupdate!');
        redirect('profile');
    }

    // ── Proses upload & resize foto profil ───────────────────────
    public function upload_foto() {
        $user_id = $this->session->userdata('user_id');

        // Pastikan folder ada
        $upload_path = FCPATH . 'uploads/foto/';
        $thumb_path  = FCPATH . 'uploads/thumbs/';
        if (!is_dir($upload_path)) mkdir($upload_path, 0755, true);
        if (!is_dir($thumb_path))  mkdir($thumb_path,  0755, true);

        // Validasi manual (bypass CI3 MIME check yg bermasalah di PHP 8.2)
        if (empty($_FILES['image_file']['name'])) {
            $this->session->set_flashdata('error', 'Pilih file foto terlebih dahulu.');
            redirect('profile'); return;
        }

        $ext_allowed = ['jpg','jpeg','png'];
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $ext_allowed)) {
            $this->session->set_flashdata('error', 'Format tidak didukung. Gunakan JPG atau PNG.');
            redirect('profile'); return;
        }
        if ($_FILES['image_file']['size'] > 2 * 1024 * 1024) {
            $this->session->set_flashdata('error', 'Ukuran file maksimal 2MB.');
            redirect('profile'); return;
        }
        // Cek magic bytes (beneran gambar)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $_FILES['image_file']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, ['image/jpeg','image/png','image/gif'])) {
            $this->session->set_flashdata('error', 'File bukan gambar yang valid.');
            redirect('profile'); return;
        }

        // Upload manual
        $file_name = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_path . $file_name)) {
            $this->session->set_flashdata('error', 'Gagal menyimpan file. Cek permission folder.');
            redirect('profile'); return;
        }

        // Resize foto profil 300x300 (sesuai modul P12)
        $config_resize['image_library']  = 'gd2';
        $config_resize['source_image']   = $upload_path . $file_name;
        $config_resize['new_image']      = $thumb_path  . $file_name;
        $config_resize['maintain_ratio'] = TRUE;
        $config_resize['width']          = 300;
        $config_resize['height']         = 300;

        $this->image_lib->initialize($config_resize);
        $this->image_lib->resize();
        $this->image_lib->clear();

        // Hapus foto lama jika ada
        $user = $this->User_model->get_by_id($user_id);
        if (!empty($user->foto)) {
            @unlink($upload_path . $user->foto);
            @unlink($thumb_path  . $user->foto);
        }

        // Simpan nama file ke database
        $this->User_model->update($user_id, ['foto' => $file_name]);

        // Update session agar foto di sidebar langsung berubah
        $this->session->set_userdata('foto', $file_name);

        $this->session->set_flashdata('success', 'Foto profil berhasil diupload & diresize!');
        redirect('profile');
    }
}
