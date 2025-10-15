<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Message_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Send a new message
    public function send_message($sender_id, $receiver_id, $message) {
        $data = array(
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'message' => $message,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('messages', $data);
    }

    // Get conversation between two users
    public function get_conversation($user1_id, $user2_id) {
        $this->db->where('(sender_id = '.$user1_id.' AND receiver_id = '.$user2_id.')')
                 ->or_where('(sender_id = '.$user2_id.' AND receiver_id = '.$user1_id.')')
                 ->order_by('created_at', 'ASC');
        
        $query = $this->db->get('messages');
        return $query->result();
    }

    // Get all conversations for a user
    public function get_user_conversations($user_id) {
        // First, get the latest message ID for each conversation
        $this->db->select('MAX(id) as latest_message_id, '.
                         'IF(sender_id = '.$user_id.', receiver_id, sender_id) as other_user_id')
                ->from('messages')
                ->group_start()
                    ->where('sender_id', $user_id)
                    ->or_where('receiver_id', $user_id)
                ->group_end()
                ->group_by('IF(sender_id = '.$user_id.', receiver_id, sender_id)');
        
        $subquery = $this->db->get_compiled_select();
        
        // Reset the query builder
        $this->db->reset_query();
        
        // Now get the actual messages with user details
        $this->db->select('m.*, 
                          u1.username as sender_username, 
                          u1.name as sender_name, 
                          u2.username as receiver_username, 
                          u2.name as receiver_name')
                ->from('messages m')
                ->join('users u1', 'u1.id = m.sender_id')
                ->join('users u2', 'u2.id = m.receiver_id')
                ->join('('.$subquery.') latest', 'm.id = latest.latest_message_id')
                ->order_by('m.created_at', 'DESC');
        
        $query = $this->db->get();
        return $query->result();
    }

    // Get unread message count for a user
    public function get_unread_count($user_id) {
        $this->db->where('receiver_id', $user_id);
        $this->db->where('is_read', 0);
        return $this->db->count_all_results('messages');
    }

    // Mark messages as read
    public function mark_as_read($sender_id, $receiver_id) {
        $this->db->where('sender_id', $sender_id);
        $this->db->where('receiver_id', $receiver_id);
        $this->db->where('is_read', 0);
        
        return $this->db->update('messages', array('is_read' => 1));
    }
}
