<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('session');
    }

    // Halaman Login
    public function index()
    {
        // Jika sudah login, langsung ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('login');
    }

    // Proses Login
    public function login_proses()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $cek = $this->Auth_model->cek_login($username, $password);

        if ($cek) {
            // Set session
            $data_session = [
                'username'  => $cek->username,
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($data_session);

            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error','Username atau Password salah');
            redirect('auth');
        }
    }

    // Logout
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
