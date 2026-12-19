<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->model('Mahasiswa_model');
    }

    public function index() {
        $this->load->view('mahasiswa/index');
    }

    public function get_mahasiswa($id) {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $data = NULL;
        if (ctype_digit((string) $id)) {
            $data = $this->Mahasiswa_model->get_by_id($id);
        }

        if (!$data) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('error' => 'Data tidak ditemukan')));
            return;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function update() {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

    $csrf = array(
        'csrf_name' => $this->security->get_csrf_token_name(),
        'csrf_hash' => $this->security->get_csrf_hash(),
    );

    $id    = $this->input->post('id', TRUE);
    $nim   = trim((string) $this->input->post('nim', TRUE));
    $nama  = trim((string) $this->input->post('nama', TRUE));
    $email = trim((string) $this->input->post('email', TRUE));

    if (!ctype_digit((string) $id) || $nim === '' || $nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->output
            ->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode(array_merge(array(
                'status' => false,
                'pesan'  => 'Data tidak valid atau format email salah',
            ), $csrf)));
        return;
    }

    $updated = $this->Mahasiswa_model->update_data((int) $id, array(
        'nim'   => $nim,
        'nama'  => $nama,
        'email' => $email,
    ));

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(array_merge(array(
            'status' => (bool) $updated,
            'pesan'  => $updated ? 'Data berhasil diperbarui' : 'Gagal memperbarui data',
        ), $csrf)));
    }
}