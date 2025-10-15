$(document).ready(function() {
    // Variables
    let currentReceiverId = null;
    let currentUser = null;
    let pollingInterval = null;
    
    // Initialize
    function init() {
        currentUser = window.currentUser || {};
        setupEventListeners();
    }
    
    // Set up event listeners
    function setupEventListeners() {
        // User item click
        $(document).on('click', '.user-item', function() {
            const userId = $(this).data('user-id');
            if (userId) {
                selectUser(userId);
            }
        });
        
        // Send message form submit
        $('#messageForm').on('submit', function(e) {
            e.preventDefault();
            sendMessage();
        });
        
        // Handle enter key in message input
        $('#messageInput').on('keypress', function(e) {
            if (e.which === 13 && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
    }
    
    // Select a user to chat with
    function selectUser(userId) {
        currentReceiverId = userId;
        
        // Update UI
        $('.user-item').removeClass('active');
        $(`.user-item[data-user-id="${userId}"]`).addClass('active');
        
        // Show chat area
        $('#chatHeader, #messageInputContainer').removeClass('d-none');
        $('#noChatSelected').addClass('d-none');
        
        // Load conversation
        loadConversation(userId);
        
        // Start polling for new messages
        if (pollingInterval) clearInterval(pollingInterval);
        pollingInterval = setInterval(() => loadConversation(userId), 3000);
    }
    
    // Load conversation with a user
    function loadConversation(userId) {
        if (!userId) return;
        
        $.ajax({
            url: base_url + 'conversation/' + userId,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update receiver info
                    const receiver = response.receiver;
                    $('#receiverName').text(receiver.name);
                    $('#receiverUsername').text('@' + receiver.username);
                    $('#receiverInitial').text(receiver.name.charAt(0).toUpperCase());
                    $('#receiverId').val(receiver.id);
                    
                    // Display messages
                    displayMessages(response.messages);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading conversation:', error);
            }
        });
    }
    
    // Display messages in the chat
    function displayMessages(messages) {
        const $container = $('#messagesContainer');
        $container.html('');
        
        if (messages.length === 0) {
            $container.html('<div class="text-center text-muted py-4">No messages yet. Start the conversation!</div>');
            return;
        }
        
        messages.forEach(function(message) {
            const isCurrentUser = message.sender_id == currentUser.id;
            const messageClass = isCurrentUser ? 'sent' : 'received';
            const time = new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            
            const $message = $('<div class="message ' + messageClass + '">' +
                '<div class="message-bubble">' + message.message + '</div>' +
                '<div class="message-time">' + time + '</div>' +
                '</div>');
                
            $container.append($message);
        });
        
        // Scroll to bottom
        $container.scrollTop($container[0].scrollHeight);
    }
    
    // Send a new message
    function sendMessage() {
        const message = $('#messageInput').val().trim();
        const receiverId = $('#receiverId').val();
        
        if (!message || !receiverId) return;
        
        $.ajax({
            url: base_url + 'chat/send_message',
            method: 'POST',
            data: {
                receiver_id: receiverId,
                message: message
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Clear input
                    $('#messageInput').val('');
                    // Reload conversation
                    loadConversation(receiverId);
                } else {
                    alert('Failed to send message: ' + (response.message || 'Unknown error'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error sending message:', error);
                alert('Error sending message. Please try again.');
            }
        });
    }
    
    // Initialize the chat
    init();
});
