<?php
class Buku_model extends CI_Model {

  public function get_all() {
    return $this->db->get('buku')->result();
  }

  public function insert($data) {
    $this->db->insert('buku', $data);
  }

  public function delete($id) {
    $this->db->where('id_buku', $id)->delete('buku');
  }
}