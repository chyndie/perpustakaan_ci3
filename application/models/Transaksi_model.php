<?php
class Transaksi_model extends CI_Model {

  public function get_all() {
    return $this->db->get('transaksi')->result();
  }

  public function insert($data) {
    $this->db->insert('transaksi', $data);
  }

  public function delete($id) {
    $this->db->where('id_transaksi', $id)->delete('transaksi');
  }

  public function get_by_user($id_user)
{
    return $this->db
        ->select('transaksi.*, buku.nama_buku, buku.penerbit')
        ->from('transaksi')
        ->join('buku', 'buku.id_buku = transaksi.id_buku')
        ->where('id_user', $id_user)
        ->get()
        ->result();
}
  
}
