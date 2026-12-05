<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cek_database extends CI_Controller {

    public function index()
    {
        if ($this->db->conn_id) {
            echo "Koneksi Database AlumniConnect Berhasil!";
        } else {
            echo "Koneksi Database Gagal!";
        }
    }
}
