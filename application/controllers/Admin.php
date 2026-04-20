<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

  public function __construct() {
    parent::__construct();
    if ($this->session->userdata('role') != 'admin') {
      redirect('index.php/auth');
    }

    $this->load->model([
      'Buku_model',
      'Anggota_model',
      'Transaksi_model'
    ]);
  }

  public function index() {
    $this->load->view('admin_dashboard');
  }

  // ================== BUKU ==================
  public function buku() {

    $keyword = $this->input->get('keyword');
  
    if ($keyword) {
      $this->db->like('nama_buku', $keyword);
      $this->db->or_like('penerbit', $keyword);
    }
  
    $data['buku'] = $this->db->get('buku')->result();
  
    $this->load->view('admin/buku', $data);
  }

  public function tambah_buku() {

    $config['upload_path'] = './uploads/';
    $config['allowed_types'] = 'jpg|png|jpeg';
    $config['max_size'] = 2048;
  
    $this->load->library('upload', $config);
  
    if ($this->upload->do_upload('gambar')) {
        $gambar = $this->upload->data('file_name');
    } else {
        $gambar = 'default.png';
    }
  
    $this->Buku_model->insert([
      'nama_buku' => $this->input->post('nama_buku'),
      'penerbit'  => $this->input->post('penerbit'),
      'stok'      => $this->input->post('stok'),
      'gambar'    => $gambar
    ]);
  
    redirect('admin/buku');
  }

  public function edit_buku($id) {
    // load data buku sesuai id
    $data['buku'] = $this->db->get_where('buku', ['id_buku' => $id])->row();

    $this->load->view('admin/edit_buku', $data);
  }

  public function update_buku($id)
{
    $data = [
        'nama_buku' => $this->input->post('nama_buku'),
        'penerbit'  => $this->input->post('penerbit'),
        'stok'      => $this->input->post('stok')
    ];

    $this->db->where('id_buku', $id);
    $this->db->update('buku', $data);

    redirect('admin/buku');
}


  public function hapus_buku($id) {
    $this->Buku_model->delete($id);
    redirect('admin/buku');
  }

  // ================== ANGGOTA ==================
  public function anggota() {

    $keyword = $this->input->get('keyword');
  
    if ($keyword) {
      $this->db->like('nama_anggota', $keyword);
      $this->db->or_like('nis', $keyword);
      $this->db->or_like('kelas', $keyword);
      $this->db->or_like('jurusan', $keyword);
    }
  
    $data['anggota'] = $this->db->get('anggota')->result();
  
    $this->load->view('admin/anggota', $data);
  }
  public function tambah_anggota() {
    $this->Anggota_model->insert([
      'nis' => $this->input->post('nis'),
      'nama_anggota' => $this->input->post('nama_anggota'),
      'kelas' => $this->input->post('kelas'),
      'jurusan' => $this->input->post('jurusan'),
      'no_telp' => $this->input->post('no_telp')
    ]);
    redirect(base_url('index.php/admin/anggota'));
  }

  public function hapus_anggota($id) {
    $this->Anggota_model->delete($id);
    redirect('admin/anggota');
  }

  // ================== EDIT ANGGOTA ==================
public function edit_anggota($id) {
  $data['anggota'] = $this->db
      ->get_where('anggota', ['id_anggota' => $id])
      ->row();

  $this->load->view('admin/edit_anggota', $data);
}

public function update_anggota($id) {
  $data = [
      'nis' => $this->input->post('nis'),
      'nama_anggota' => $this->input->post('nama_anggota'),
      'kelas' => $this->input->post('kelas'),
      'jurusan' => $this->input->post('jurusan'),
      'no_telp' => $this->input->post('no_telp')
  ];

  $this->db->where('id_anggota', $id);
  $this->db->update('anggota', $data);

  redirect('admin/anggota');
}

// ================== CETAK KARTU ==================
public function cetak_kartu($id)
{
    $data['anggota'] = $this->db
        ->get_where('anggota', ['id_anggota' => $id])
        ->row();

    $this->load->view('admin/cetak_kartu', $data);
}

  // ================== TRANSAKSI ==================
  public function transaksi() {

    $keyword = $this->input->get('keyword');
  
    $this->db->select('transaksi.*, 
                       users.nama as nama_user, 
                       anggota.nama_anggota, 
                       buku.nama_buku');
  
    $this->db->from('transaksi');
  
    $this->db->join('users', 'users.id = transaksi.id_user', 'left');
    $this->db->join('anggota', 'anggota.id_anggota = transaksi.id_user', 'left');
    $this->db->join('buku', 'buku.id_buku = transaksi.id_buku', 'left');
  
    // 🔍 SEARCH
    if ($keyword) {
      $this->db->group_start();
      $this->db->like('users.nama', $keyword);
      $this->db->or_like('anggota.nama_anggota', $keyword);
      $this->db->or_like('buku.nama_buku', $keyword);
      $this->db->or_like('transaksi.tanggal_transaksi', $keyword);
      $this->db->group_end();
    }
  
    $transaksi = $this->db->get()->result();
  
    $anggota = $this->Anggota_model->get_all();
  
    $today = date('Y-m-d');
  
    foreach ($transaksi as $t) {
      if ($t->status == 'dipinjam' && $today > $t->tanggal_kembali) {
        $telat = floor((strtotime($today) - strtotime($t->tanggal_kembali)) / (60*60*24));
        $t->denda = $telat * 1000;
      } else {
        $t->denda = 0;
      }
    }
  
    $data['transaksi'] = $transaksi;
    $data['anggota'] = $anggota;
  
    $this->load->view('admin/transaksi', $data);
  }
  public function tambah_transaksi()
  {
    $tgl_pinjam = $this->input->post('tanggal_pinjam');
    $tgl_kembali = date('Y-m-d', strtotime('+7 days', strtotime($tgl_pinjam)));

    $data = [
      'id_user' => $this->input->post('id_user'),
      'id_buku' => $this->input->post('id_buku'),
      'tanggal_transaksi' => $tgl_pinjam,
      'tanggal_kembali' => $tgl_kembali,
      'status' => $this->input->post('status'),
      'denda' => 0
    ];

    $this->Transaksi_model->insert($data);

    redirect('admin/transaksi');
  }

  public function detail_transaksi($id)
{
    $this->db->select('
        transaksi.*,

        users.nama as nama_user,

        anggota.nis,
        anggota.nama_anggota,
        anggota.kelas,
        anggota.jurusan,

        buku.id_buku,
        buku.nama_buku,
        buku.penerbit
    ');

    $this->db->from('transaksi');

    // join ke users
    $this->db->join('users', 'users.id = transaksi.id_user', 'left');

    // join ke anggota
    $this->db->join('anggota', 'anggota.id_anggota = transaksi.id_user', 'left');

    $this->db->join('buku', 'buku.id_buku = transaksi.id_buku', 'left');

    $this->db->where('transaksi.id_transaksi', $id);

    $data['t'] = $this->db->get()->row();

    $this->load->view('admin/detail_transaksi', $data);
}

  public function hapus_transaksi($id) {
    $this->Transaksi_model->delete($id);
    redirect('admin/transaksi');
  }

  public function kembalikan($id) {
    $this->db->where('id_transaksi', $id);
    $this->db->update('transaksi', [
      'status' => 'dikembalikan'
    ]);
  
    redirect('admin/transaksi');
  }

  // ================== LAPORAN ==================
  public function laporan() {

    $filter = $this->input->get('filter');
  
    $this->db->select('transaksi.*, 
                   users.nama as nama_user, 
                   anggota.nama_anggota, 
                   buku.nama_buku');
    $this->db->from('transaksi');
  
    $this->db->join('users', 'users.id = transaksi.id_user', 'left');
    $this->db->join('anggota', 'anggota.id_anggota = transaksi.id_user', 'left');
    $this->db->join('buku', 'buku.id_buku = transaksi.id_buku', 'left');
  
    // 🔥 FILTER OTOMATIS
    if ($filter == 'harian') {
      $this->db->where('DATE(tanggal_transaksi)', date('Y-m-d'));
    } 
    elseif ($filter == 'bulanan') {
      $this->db->where('MONTH(tanggal_transaksi)', date('m'));
      $this->db->where('YEAR(tanggal_transaksi)', date('Y'));
    } 
    elseif ($filter == 'tahunan') {
      $this->db->where('YEAR(tanggal_transaksi)', date('Y'));
    }
  
    // 🔍 FILTER MANUAL (tetap ada)
    $tgl_awal = $this->input->get('tgl_awal');
    $tgl_akhir = $this->input->get('tgl_akhir');
  
    if ($tgl_awal && $tgl_akhir) {
      $this->db->where('tanggal_transaksi >=', $tgl_awal);
      $this->db->where('tanggal_transaksi <=', $tgl_akhir);
    }
  
    $data['laporan'] = $this->db->get()->result();
  
    $this->load->view('admin/laporan', $data);
  }

// ================== APPROVE PENGEMBALIAN ==================
public function approve($id) {
  $this->db->where('id_transaksi', $id);
  $this->db->update('transaksi', [
    'status' => 'dikembalikan'
  ]);

  redirect('admin/laporan');
}
}