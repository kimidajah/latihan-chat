<!-- inport java -->

<div class="chat-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="p-3 border-bottom">
            <h5 class="mb-0">Chats</h5>
        </div>
        
        <!-- User list -->
        <ul class="user-list" id="userList">
            <?php foreach ($users as $user): ?>
            <li class="user-item" data-user-id="<?php echo $user->id; ?>">
                <div class="d-flex align-items-center">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user->name, 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo htmlspecialchars($user->name); ?></div>
                        <div class="user-status">@<?php echo htmlspecialchars($user->username); ?></div>
                    </div>
                    <span class="unread-count d-none">0</span>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <!-- Chat area -->
    <div class="chat-area">
        <!-- Chat header -->
        <div class="chat-header d-none" id="chatHeader">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-2">
                    <span id="receiverInitial"></span>
                </div>
                <div>
                    <h6 class="mb-0" id="receiverName">Select a user to start chatting</h6>
                    <small class="text-muted" id="receiverUsername"></small>
                </div>
            </div>
        </div>
        
        <!-- Messages container -->
        <div class="chat-messages" id="messagesContainer">
            <div class="d-flex flex-column justify-content-center align-items-center h-100 text-muted" id="noChatSelected">
                <i class="fas fa-comments fa-3x mb-3"></i>
                <h5>Select a chat to start messaging</h5>
                <p class="mb-0">Or start a new conversation</p>
            </div>
        </div>
        
        <!-- Message input -->
        <div class="chat-input d-none" id="messageInputContainer">
            <form id="messageForm">
                <input type="hidden" id="receiverId" name="receiver_id">
                <div class="input-group">
                    <input type="text" class="form-control" id="messageInput" placeholder="Type a message..." autocomplete="off">
                    <button class="btn btn-primary" type="submit" id="sendButton">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Message template (hidden) -->
<div class="message d-none" id="messageTemplate">
    <div class="message-bubble"></div>
    <div class="message-time"></div>
</div>

<!-- JavaScript for chat functionality -->
<script>
    window.currentUser = <?php echo json_encode($current_user); ?>;
</script>
<script src="<?php echo base_url('assets/js/chat.js'); ?>"></script>
