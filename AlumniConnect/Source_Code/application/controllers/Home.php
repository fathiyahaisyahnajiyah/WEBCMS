<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Alumni_model');
    }

    public function index()
    {
        $data['alumni'] = $this->Alumni_model->get_all();

        $this->load->view('home', $data);
    }
    
    public function detail($id)
    {
    $data['alumni'] = $this->Alumni_model->get_by_id($id);

    if (!$data['alumni']) {
        show_404();
    }

    $this->load->view('detail', $data);
    }
}
