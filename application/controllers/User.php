<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

  public function __construct() {
    parent::__construct();

    $this->load->model([
      'Buku_model',
      'Transaksi_model'
    ]);
  }

  // ================== DASHBOARD AWAL (GUEST) ==================
  public function index() {

    $keyword = $this->input->get('cari');

    if ($keyword) {
        $this->db->like('nama_buku', $keyword);
        $this->db->or_like('penerbit', $keyword);
    }

    $data['buku'] = $this->db->get('buku')->result();

    $this->load->view('guest_dashboard', $data);
}

  // ================== DASHBOARD SETELAH LOGIN ==================
  public function dashboard() {
    if (!$this->session->userdata('role')) {
      redirect('user');
    }
  
    $this->load->view('user_dashboard');
  }
  // ================== JELAJAHI ==================
  public function jelajahi() {
    if (!$this->session->userdata('role')) {
      redirect('user');
    }

    $keyword = $this->input->get('cari');

    if ($keyword) {
      $this->db->like('nama_buku', $keyword);
      $this->db->or_like('penerbit', $keyword);
    }

    $data['buku'] = $this->db->get('buku')->result();
    $this->load->view('user/jelajahi', $data);
  }

  // ================== PINJAM ==================
  public function buku() {
    $data['buku'] = $this->Buku_model->get_all();
    $this->load->view('user/buku', $data);
  }

  // ================== HALAMAN PINJAM ==================
  public function pinjam($id_buku) {
    $data['buku'] = $this->db
      ->get_where('buku', ['id_buku' => $id_buku])
      ->row();

    $this->load->view('user/pinjam', $data);
  }

  // ================== PROSES PINJAM ==================
  public function proses_pinjam() {
    $id_user = $this->session->userdata('id_user'); // 🔥 ini dari user login
  
    $tgl_pinjam = date('Y-m-d');
    $tgl_kembali = date('Y-m-d', strtotime('+7 days'));
  
    $data = [
      'id_user' => $id_user,
      'id_buku' => $this->input->post('id_buku'),
      'tanggal_transaksi' => $tgl_pinjam,
      'tanggal_kembali' => $tgl_kembali,
      'status' => 'dipinjam',
      'denda' => 0
    ];
  
    $this->Transaksi_model->insert($data);
  
    $this->db->set('stok', 'stok-1', FALSE);
    $this->db->where('id_buku', $this->input->post('id_buku'));
    $this->db->update('buku');
  
    redirect('user/riwayat');
  }

  // ================== RIWAYAT ==================
  public function riwayat() {
    if (!$this->session->userdata('role')) {
      redirect('user');
    }

    $this->db->select('transaksi.*, buku.nama_buku, buku.penerbit, buku.gambar');

    $id_user = $this->session->userdata('id_user');
    $riwayat = $this->Transaksi_model->get_by_user($id_user);

    $today = date('Y-m-d');

    foreach ($riwayat as $r) {
      if ($r->status == 'dipinjam' && $today > $r->tanggal_kembali) {
        $telat = floor((strtotime($today) - strtotime($r->tanggal_kembali)) / (60*60*24));
        $r->telat = $telat;
        $r->denda = $telat * 1000;
      } else {
        $r->telat = 0;
      }
    }

    $data['riwayat'] = $riwayat;
    $this->load->view('user/riwayat', $data);
  }

  // ================== CETAK KARTU ==================
  public function cetak_kartu()
{
    $id_user = $this->session->userdata('id_user');

    $data['anggota'] = $this->db
        ->get_where('anggota', ['id_anggota' => $id_user])
        ->row();

    $this->load->view('user/cetak_kartu', $data);
}

}