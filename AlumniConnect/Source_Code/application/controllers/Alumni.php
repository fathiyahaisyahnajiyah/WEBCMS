<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Alumni_model');
        $this->load->library('session');
        $this->load->library('form_validation');

        // Memeriksa login admin
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    // Menampilkan seluruh data alumni
    public function index()
    {
        $data['alumni'] = $this->Alumni_model->get_all();

        $this->load->view('admin/index', $data);
    }

public function tambah()
{
    $this->load->view('admin/form');
}


public function simpan()
{
    $this->form_validation->set_rules(
        'nama',
        'Nama Alumni',
        'required|trim'
    );

    $this->form_validation->set_rules(
        'nim',
        'NIM',
        'required|trim'
    );

    $this->form_validation->set_rules(
        'tahun_masuk',
        'Tahun Masuk',
        'required|integer'
    );

    $this->form_validation->set_rules(
        'tahun_lulus',
        'Tahun Lulus',
        'required|integer'
    );

    $this->form_validation->set_rules(
        'email',
        'Email',
        'required|trim|valid_email'
    );

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/form');
    } else {

        $data = array(
            'nama'        => $this->input->post('nama', TRUE),
            'nim'         => $this->input->post('nim', TRUE),
            'tahun_masuk' => $this->input->post('tahun_masuk', TRUE),
            'tahun_lulus' => $this->input->post('tahun_lulus', TRUE),
            'pekerjaan'   => $this->input->post('pekerjaan', TRUE),
            'no_telepon'  => $this->input->post('no_telepon', TRUE),
            'email'       => $this->input->post('email', TRUE),
            'alamat'      => $this->input->post('alamat', TRUE)
        );

        // Proses upload foto jika ada file yang dipilih
        if (!empty($_FILES['foto']['name'])) {

            $config['upload_path']   = FCPATH . 'assets/uploads/alumni/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $data['foto'] = $upload_data['file_name'];
            } else {
                $data['error'] = $this->upload->display_errors();
                $this->load->view('admin/form', $data);
                return;
            }
        }

        $this->Alumni_model->insert($data);

        $this->session->set_flashdata(
            'success',
            'Data alumni berhasil ditambahkan!'
        );

        redirect('alumni');
    }
}


// Menampilkan formulir edit alumni
public function edit($id)
{
    $data['alumni'] = $this->Alumni_model->get_by_id($id);

    if (!$data['alumni']) {
        show_404();
    }

    $this->load->view('admin/form', $data);
}


// Menyimpan perubahan data alumni
public function update($id)
{
    $alumni = $this->Alumni_model->get_by_id($id);

    if (!$alumni) {
        show_404();
    }

    $foto_lama = $alumni->foto;
    $foto_baru = FALSE;

        $this->form_validation->set_rules(
        'nama',
        'Nama Alumni',
        'required|trim'
        );

        $this->form_validation->set_rules(
            'nim',
            'NIM',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'tahun_masuk',
            'Tahun Masuk',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'tahun_lulus',
            'Tahun Lulus',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

    if ($this->form_validation->run() == FALSE) {
        $data['alumni'] = $alumni;
        $this->load->view('admin/form', $data);
    } else {

        $data = array(
            'nama'        => $this->input->post('nama', TRUE),
            'nim'         => $this->input->post('nim', TRUE),
            'tahun_masuk' => $this->input->post('tahun_masuk', TRUE),
            'tahun_lulus' => $this->input->post('tahun_lulus', TRUE),
            'pekerjaan'   => $this->input->post('pekerjaan', TRUE),
            'no_telepon'  => $this->input->post('no_telepon', TRUE),
            'email'       => $this->input->post('email', TRUE),
            'alamat'      => $this->input->post('alamat', TRUE)
        );

        // Upload foto baru jika admin memilih foto
        if (!empty($_FILES['foto']['name'])) {

            $config['upload_path']   = FCPATH . 'assets/uploads/alumni/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {

                $upload_data = $this->upload->data();
                $data['foto'] = $upload_data['file_name'];
                $foto_baru = TRUE;
            } else {

                $this->session->set_flashdata(
                    'error',
                    $this->upload->display_errors()
                );

                redirect('alumni/edit/' . $id);
                return;
            }
        }

        $this->Alumni_model->update($id, $data);
                // Hapus foto lama jika foto baru berhasil diunggah
        if ($foto_baru && !empty($foto_lama)) {
            $path_foto_lama = FCPATH . 'assets/uploads/alumni/' . $foto_lama;

            if (file_exists($path_foto_lama)) {
                unlink($path_foto_lama);
            }
        }
        $this->session->set_flashdata(
            'success',
            'Data alumni berhasil diperbarui!'
        );

        redirect('alumni');
    }
}

public function hapus($id)
{
    $alumni = $this->Alumni_model->get_by_id($id);

    if (!$alumni) {
        show_404();
    }

    $this->Alumni_model->delete($id);

    $this->session->set_flashdata(
        'success',
        'Data alumni berhasil dihapus!'
    );

    redirect('alumni');
}
}
