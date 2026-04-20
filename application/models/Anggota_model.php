<?php
class Anggota_model extends CI_Model {

  public function get_all() {
    return $this->db->get('anggota')->result();
  }

  public function insert($data) {
    $this->db->insert('anggota', $data);
  }

  public function delete($id) {
    $this->db->where('id_anggota', $id)->delete('anggota');
  }
}
