<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->helper('form');
        $this->load->library('form_validation');
    }

    // Login page
    public function login() {
        // Redirect if already logged in
        if ($this->user_model->is_logged_in()) {
            redirect('chat');
        }

        $data['title'] = 'Login';
        
        // Form validation rules
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() === TRUE) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            
            if ($this->user_model->login($username, $password)) {
                // Login successful
                redirect('chat');
            } else {
                // Login failed
                $data['error'] = 'Invalid username or password';
            }
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('auth/login', $data);
        $this->load->view('templates/footer');
    }
    
    // Registration page
    public function register() {
        // Redirect if already logged in
        if ($this->user_model->is_logged_in()) {
            redirect('chat');
        }
        
        $data['title'] = 'Register';
        
        // Form validation rules
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]', [
            'is_unique' => 'This username is already taken.'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
        
        if ($this->form_validation->run() === TRUE) {
            $name = $this->input->post('name');
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            
            if ($this->user_model->register($username, $password, $name)) {
                // Registration successful, log the user in
                $this->user_model->login($username, $password);
                redirect('chat');
            } else {
                $data['error'] = 'Registration failed. Please try again.';
            }
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('auth/register', $data);
        $this->load->view('templates/footer');
    }
    
    // Logout
    public function logout() {
        $this->user_model->logout();
        redirect('auth/login');
    }
}
