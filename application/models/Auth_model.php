<?php
class Auth_model extends CI_Model {

    // cek login
    public function cek_login($username, $password)
    {
        return $this->db->get_where('admin', [
            'username' => $username,
            'password' => md5($password)
        ])->row();
    }
}
