<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
    }

    public function index()
    {
    if (!$this->session->userdata('logged_in')) {
        redirect('auth');
    }

    $this->load->model('Alumni_model');

    $data['total_alumni'] = $this->Alumni_model->count_all();
    $data['alumni'] = $this->Alumni_model->get_latest();

    $this->load->view('admin/dashboard', $data);
    }
}
