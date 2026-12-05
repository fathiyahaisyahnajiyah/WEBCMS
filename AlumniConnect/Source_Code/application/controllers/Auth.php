<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
        $this->load->library('session');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('admin/login');
    }

    public function proses_login()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password');

        $admin = $this->Admin_model->cek_login($username);

        if ($admin && password_verify($password, $admin->password)) {

            $session = array(
                'id_admin' => $admin->id_admin,
                'username' => $admin->username,
                'logged_in' => TRUE
            );

            $this->session->set_userdata($session);

            redirect('dashboard');

        } else {

            $this->session->set_flashdata(
                'error',
                'Username atau password salah!'
            );

            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
