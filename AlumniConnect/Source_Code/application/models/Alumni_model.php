<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni_model extends CI_Model {

    public function get_all()
    {
    return $this->db->get('alumni')->result();
    }

    public function get_latest()
    {
    return $this->db
                ->order_by('id_alumni', 'DESC')
                ->limit(5)
                ->get('alumni')
                ->result();
    }

    public function count_all()
    {
        return $this->db->count_all('alumni');
    }

    public function get_by_id($id)
    {
        return $this->db
                    ->get_where('alumni', ['id_alumni' => $id])
                    ->row();
    }

    public function insert($data)
    {
        return $this->db->insert('alumni', $data);
    }

    public function update($id, $data)
    {
        return $this->db
                    ->where('id_alumni', $id)
                    ->update('alumni', $data);
    }

    public function delete($id)
    {
        return $this->db
                    ->where('id_alumni', $id)
                    ->delete('alumni');
    }
}
