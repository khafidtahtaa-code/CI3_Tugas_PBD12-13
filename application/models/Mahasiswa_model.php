<?php
class Mahasiswa_model extends CI_Model {

    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('mahasiswa')->row();
    }

    public function update_data($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('mahasiswa', $data);
    }

}