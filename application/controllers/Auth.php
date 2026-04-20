<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

  public function index() {
    $this->load->view('login');
  }

  public function login() {
    $this->load->model('User_model');

    $user = $this->User_model->login(
      $this->input->post('username'),
      $this->input->post('password')
    );

    if ($user) {
      $this->session->set_userdata([
        'id' => $user->id,
        'id_user' => $user->id, // 🔥 penting
        'nama' => $user->nama,
        'role' => $user->role
      ]);

      if ($user->role == 'admin') {
        redirect('admin');
      } else {
        redirect('user/dashboard');
      }

    } else {
      echo "username atau password salah";
    }
  }

  public function register() {
    $this->load->view('register');
  }

  public function proses_register() {
    $this->load->model('User_model');
  
    // simpan ke tabel users
    $data_user = [
      'nama' => $this->input->post('nama'),
      'username' => $this->input->post('username'),
      'password' => md5($this->input->post('password')),
      'role' => 'user'
    ];
  
    $this->User_model->register($data_user);
  
    // ambil id user terakhir
    $id_user = $this->db->insert_id();
  
    // simpan ke tabel anggota
    $data_anggota = [
      'id_anggota' => $id_user, // biar nyambung sama transaksi
      'nis' => $this->input->post('nis'),
      'nama_anggota' => $this->input->post('nama'),
      'kelas' => $this->input->post('kelas'),
      'jurusan' => $this->input->post('jurusan'),
      'no_telp' => $this->input->post('no_telp')
    ];
  
    $this->db->insert('anggota', $data_anggota);
  
    redirect('auth');
  }

  public function logout() {
    $this->session->sess_destroy();
    redirect('user');
  }
}
