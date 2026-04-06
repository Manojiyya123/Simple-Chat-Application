<!-- Chat Header -->
<div class="chat-header">
    <h3><?php echo e($user->name); ?></h3>
</div>

<!-- Messages -->
<div class="chat-messages" id="messagesContainer">
    <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="message-group <?php echo e($message->isFromCurrentUser() ? 'sent' : 'received'); ?>">
            <div>
                <div class="message-content">
                    <?php echo e($message->message); ?>

                </div>
                <div class="message-time">
                    <?php echo e($message->created_at->format('H:i')); ?>

                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty-state">
            <div class="empty-state-icon">💭</div>
            <p>No messages yet. Start the conversation!</p>
        </div>
    <?php endif; ?>
</div>

<!-- Input Area -->
<div class="chat-input-area">
    <form id="messageForm" onsubmit="sendMessage(event)" autocomplete="off">
        <?php echo csrf_field(); ?>
        <input 
            type="hidden" 
            name="receiver_id" 
            value="<?php echo e($user->id); ?>"
        >
        <input 
            type="text" 
            id="messageInput"
            name="message" 
            placeholder="Type a message..." 
            required
        >
        <button type="submit" id="sendBtn">Send</button>
    </form>
</div><?php /**PATH D:\S_T_A_R_K\xampp\htdocs\PHP_23CSR123\resources\views/chat/conversation-partial.blade.php ENDPATH**/ ?>