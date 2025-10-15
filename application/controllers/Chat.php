<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->model('message_model');
        
        // Check if user is logged in
        if (!$this->user_model->is_logged_in()) {
            redirect('auth/login');
        }
        
        $this->user_id = $this->session->userdata('user_id');
        $this->username = $this->session->userdata('username');
        $this->name = $this->session->userdata('name');
    }

    // Main chat page
    public function index() {
        $data['title'] = 'Chat';
        $data['current_user'] = [
            'id' => $this->user_id,
            'username' => $this->username,
            'name' => $this->name
        ];
        
        // Get all users for the sidebar
        $data['users'] = $this->user_model->get_other_users($this->user_id);
        
        // Get conversations for the sidebar
        $data['conversations'] = $this->message_model->get_user_conversations($this->user_id);
        
        $this->load->view('templates/header', $data);
        $this->load->view('chat/index', $data);
        $this->load->view('templates/footer');
    }
    
    // Get conversation with a specific user
    public function conversation($receiver_id = null) {
        if (!$receiver_id) {
            show_404();
        }
        
        // Mark messages as read
        $this->message_model->mark_as_read($receiver_id, $this->user_id);
        
        // Get conversation messages
        $messages = $this->message_model->get_conversation($this->user_id, $receiver_id);
        
        // Get receiver info
        $receiver = $this->user_model->get_user($receiver_id);

        if (!$receiver) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Receiver not found.']);
            return;
        }
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'messages' => $messages,
            'receiver' => [
                'id' => $receiver->id,
                'name' => $receiver->name,
                'username' => $receiver->username
            ]
        ]);
    }
    
    // Send a message
    public function send_message() {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('receiver_id', 'Receiver', 'required|numeric');
        $this->form_validation->set_rules('message', 'Message', 'required|trim');
        
        if ($this->form_validation->run() === FALSE) {
            echo json_encode([
                'success' => false,
                'message' => validation_errors()
            ]);
            return;
        }
        
        $receiver_id = $this->input->post('receiver_id');
        $message = $this->input->post('message');
        
        if ($this->message_model->send_message($this->user_id, $receiver_id, $message)) {
            echo json_encode([
                'success' => true,
                'message' => 'Message sent successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to send message'
            ]);
        }
    }
    
    // Get new messages (for real-time updates)
    public function get_new_messages($receiver_id) {
        // Get the last message ID from the request
        $last_message_id = $this->input->get('last_id') ?: 0;
        
        // Get new messages
        $this->db->where('((sender_id = '.$this->user_id.' AND receiver_id = '.$receiver_id.') OR '.
                         '(sender_id = '.$receiver_id.' AND receiver_id = '.$this->user_id.'))')
                 ->where('id >', $last_message_id)
                 ->order_by('created_at', 'ASC');
        
        $query = $this->db->get('messages');
        $messages = $query->result();
        
        // Mark messages as read
        if (!empty($messages) && $receiver_id != $this->user_id) {
            $this->message_model->mark_as_read($receiver_id, $this->user_id);
        }
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'messages' => $messages
        ]);
    }
}
