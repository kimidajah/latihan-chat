<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
    }

    // Register a new user
    public function register($username, $password, $name) {
        $data = array(
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'name' => $name,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('users', $data);
    }

    // Login user
    public function login($username, $password) {
        $this->db->where('username', $username);
        $query = $this->db->get('users');
        
        if ($query->num_rows() == 1) {
            $user = $query->row();
            
            if (password_verify($password, $user->password)) {
                // Set session data
                $user_data = array(
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                    'logged_in' => TRUE
                );
                
                $this->session->set_userdata($user_data);
                return true;
            }
        }
        
        return false;
    }

    // Check if user is logged in
    public function is_logged_in() {
        return $this->session->userdata('logged_in') === TRUE;
    }

    // Logout user
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    // Get user by ID
    public function get_user($user_id) {
        $this->db->where('id', $user_id);
        $query = $this->db->get('users');
        return $query->row();
    }

    // Get all users except current user
    public function get_other_users($current_user_id) {
        $this->db->where('id !=', $current_user_id);
        $query = $this->db->get('users');
        return $query->result();
    }
}
