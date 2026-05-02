<?php
$userId = session()->get('user_id');
?>

<div class="chat-layout d-flex" style="height:calc(100vh - 130px);min-height:500px">

    <!-- User List Sidebar -->
    <div class="d-flex flex-column border-end" style="width:260px;flex-shrink:0;background:var(--surface)">
        <div class="px-4 py-3 border-bottom d-flex align-items-center gap-2"
             style="background:var(--navy)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <span class="fw-700 text-white" style="font-weight:700;font-size:.9rem">Conversations</span>
        </div>
        <div class="overflow-auto flex-grow-1">
            <?php if (empty($users)): ?>
                <div class="empty-state" style="padding:2rem 1rem">
                    <i class="bi bi-people"></i>
                    <p>No other users.</p>
                </div>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                <a href="<?= $backUrl.'/'.$u['id'] ?>"
                   class="d-flex align-items-center gap-3 px-3 py-3 text-decoration-none border-bottom
                          <?= $u['id'] === $partner['id'] ? 'chat-user-active' : 'chat-user-item' ?>">
                    <div class="avatar-circle flex-shrink-0" style="width:38px;height:38px;font-size:.9rem;border-radius:10px">
                        <?= strtoupper(substr($u['name'], 0, 1)) ?>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-600 small text-truncate" style="font-weight:600"><?= esc($u['name']) ?></div>
                        <div class="text-muted" style="font-size:.72rem"><?= esc($u['department'] ?? '') ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="d-flex flex-column flex-grow-1" style="background:#f8fafc;min-width:0">

        <!-- Chat Header -->
        <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom"
             style="background:var(--surface);flex-shrink:0">
            <a href="<?= $backUrl ?>" class="btn btn-outline-secondary btn-sm py-1 px-2 d-md-none">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div class="avatar-circle" style="width:42px;height:42px;font-size:1rem;border-radius:12px">
                <?= strtoupper(substr($partner['name'], 0, 1)) ?>
            </div>
            <div>
                <div class="fw-700" style="font-weight:700;color:var(--navy)"><?= esc($partner['name']) ?></div>
                <div class="text-muted small"><?= esc($partner['department'] ?? '') ?></div>
            </div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="badge" style="background:#dcfce7;color:#166534;font-size:.72rem" id="onlineStatus">
                    <i class="bi bi-circle-fill me-1" style="font-size:.45rem"></i>Online
                </span>
            </div>
        </div>

        <!-- Messages -->
        <div class="flex-grow-1 overflow-auto chat-box p-4" id="chatBox">
            <?php if (empty($messages)): ?>
                <div class="empty-state" id="emptyMsg">
                    <i class="bi bi-chat"></i>
                    <p>No messages yet. Say hello!</p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg):
                    $mine = (int)$msg['sender_id'] === $userId;
                ?>
                <div class="d-flex <?= $mine ? 'justify-content-end' : 'justify-content-start' ?> mb-2"
                     id="msg-<?= $msg['id'] ?>">
                    <div class="chat-msg <?= $mine ? 'mine' : 'theirs' ?>">
                        <?= esc($msg['message']) ?>
                        <span class="chat-time"><?= date('g:i A', strtotime($msg['created_at'])) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Input -->
        <div class="px-4 py-3 border-top" style="background:var(--surface);flex-shrink:0">
            <form id="chatForm" class="d-flex gap-2" autocomplete="off">
                <input type="hidden" id="receiverId" value="<?= $partner['id'] ?>">
                <input type="text" id="chatInput" class="form-control"
                       placeholder="Type a message…" maxlength="2000" required
                       style="border-radius:10px">
                <button type="submit" class="btn btn-primary px-3" id="sendBtn" style="border-radius:10px">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>
