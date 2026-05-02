<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$total  = count($messages);
$unread = count(array_filter($messages, fn($m) => !$m['is_read']));
?>

<div class="page-header">
    <div class="page-header-left">
        <h4>Updates</h4>
        <p>Messages from your admin</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if ($unread > 0): ?>
            <span class="badge badge-gold px-3 py-2" style="font-size:.78rem">
                <?= $unread ?> unread
            </span>
        <?php endif; ?>
        <span class="badge badge-navy px-3 py-2" style="font-size:.78rem">
            <?= $total ?> total
        </span>
    </div>
</div>

<?php if (empty($messages)): ?>
    <div class="card">
        <div class="card-body py-5 text-center">
            <div style="width:64px;height:64px;border-radius:18px;background:var(--bg);
                        display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)"
                     stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
            </div>
            <p class="text-muted mb-0" style="font-size:.9rem">No messages yet.</p>
        </div>
    </div>

<?php else: ?>
    <div class="d-flex flex-column gap-3">
        <?php foreach ($messages as $index => $msg): ?>
        <?php
            $isUnread    = !$msg['is_read'];
            $isBroadcast = $msg['is_broadcast'];
            $sender      = esc($msg['sender_name'] ?? 'Admin');
            $senderInit  = strtoupper(substr($msg['sender_name'] ?? 'A', 0, 1));
            $dateStr     = date('M d, Y', strtotime($msg['created_at']));
            $timeStr     = date('g:i A', strtotime($msg['created_at']));
        ?>
        <div class="msg-card page-enter" style="animation-delay:<?= $index * 0.04 ?>s" data-msg-id="<?= $msg['id'] ?>">
            <div class="card" style="<?= $isUnread
                ? 'border-left:4px solid var(--gold) !important;background:linear-gradient(135deg,#fffdf5 0%,#fff 60%)'
                : 'border-left:4px solid var(--border) !important' ?>">
                <div class="card-body" style="padding:1.25rem 1.5rem">
                    <div class="d-flex gap-3">

                        <!-- Sender avatar -->
                        <div class="flex-shrink-0">
                            <div style="width:44px;height:44px;border-radius:13px;overflow:hidden;
                                        background:linear-gradient(135deg,var(--navy),var(--blue));
                                        display:flex;align-items:center;justify-content:center;
                                        box-shadow:0 4px 10px rgba(37,99,235,.25)">
                                <span style="color:#fff;font-weight:700;font-size:1rem"><?= $senderInit ?></span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-grow-1 min-width-0">

                            <!-- Top row: subject + badges + time -->
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <?php if ($isUnread): ?>
                                        <span class="badge badge-gold" style="font-size:.65rem">NEW</span>
                                    <?php endif; ?>
                                    <?php if ($isBroadcast): ?>
                                        <span class="badge" style="background:var(--blue-light);color:var(--blue);font-size:.65rem">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:2px">
                                                <path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
                                            </svg>
                                            Broadcast
                                        </span>
                                    <?php endif; ?>
                                    <span class="fw-700" style="font-weight:700;color:var(--navy);font-size:.95rem">
                                        <?= esc($msg['subject']) ?>
                                    </span>
                                </div>
                                <div class="text-nowrap flex-shrink-0" style="font-size:.72rem;color:var(--text-muted);text-align:right;line-height:1.5">
                                    <?= $dateStr ?><br><?= $timeStr ?>
                                </div>
                            </div>

                            <!-- Sender line -->
                            <div class="d-flex align-items-center gap-1 mb-2" style="font-size:.8rem;color:var(--text-muted)">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                </svg>
                                From <strong style="color:var(--navy);margin-left:2px"><?= $sender ?></strong>
                            </div>

                            <!-- Expandable message body -->
                            <div class="msg-body" id="body-<?= $msg['id'] ?>">
                                <div class="msg-body-inner p-3 rounded-3 mt-2"
                                     style="background:var(--bg);border:1.5px solid var(--border);
                                            font-size:.875rem;line-height:1.75;color:var(--text)">
                                    <?= nl2br(esc($msg['body'])) ?>
                                </div>
                            </div>

                            <!-- Bottom row: toggle + delete -->
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <button class="msg-toggle-btn"
                                        id="btn-<?= $msg['id'] ?>"
                                        onclick="toggleMsg(<?= $msg['id'] ?>)">
                                    <svg class="toggle-icon" width="13" height="13" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"/>
                                    </svg>
                                    <span class="toggle-label">Read message</span>
                                </button>
                                <button class="msg-delete-btn" onclick="deleteMsg(this)" title="Delete">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                    Delete
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.msg-body { overflow: hidden; max-height: 0; transition: max-height .35s ease; }
.msg-body.open { max-height: 600px; }

.msg-toggle-btn {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    background: none;
    border: none;
    padding: .3rem .6rem;
    border-radius: 7px;
    font-size: .8rem;
    font-weight: 600;
    color: var(--blue);
    cursor: pointer;
    transition: background .15s;
    font-family: 'Inter', sans-serif;
}
.msg-toggle-btn:hover { background: var(--blue-light); }
.msg-toggle-btn .toggle-icon { transition: transform .3s ease; flex-shrink: 0; }
.msg-toggle-btn.open .toggle-icon { transform: rotate(180deg); }

.msg-delete-btn {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    background: none;
    border: none;
    padding: .3rem .6rem;
    border-radius: 7px;
    font-size: .8rem;
    font-weight: 600;
    color: var(--danger);
    cursor: pointer;
    transition: background .15s;
    font-family: 'Inter', sans-serif;
}
.msg-delete-btn:hover { background: #fee2e2; }

/* Swipe-to-delete */
.msg-card { position: relative; overflow: hidden; touch-action: pan-y; }
.msg-card.swiping .card { transition: transform .1s; }
.msg-card.removing {
    animation: msgRemove .3s ease forwards;
}
@keyframes msgRemove {
    from { opacity:1; transform:translateX(0); max-height:200px; }
    to   { opacity:0; transform:translateX(60px); max-height:0; margin:0; padding:0; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function toggleMsg(id) {
    const body  = document.getElementById('body-' + id);
    const btn   = document.getElementById('btn-'  + id);
    const label = btn.querySelector('.toggle-label');
    const isOpen = body.classList.contains('open');
    body.classList.toggle('open', !isOpen);
    btn.classList.toggle('open',  !isOpen);
    label.textContent = isOpen ? 'Read message' : 'Hide message';
}

function deleteMsg(btn) {
    const card = btn.closest('.msg-card');
    card.classList.add('removing');
    setTimeout(() => card.remove(), 300);
}

// Swipe left to delete
document.querySelectorAll('.msg-card').forEach(card => {
    let startX = 0, currentX = 0, dragging = false;
    const inner = card.querySelector('.card');

    card.addEventListener('touchstart', e => {
        startX = e.touches[0].clientX;
        dragging = true;
    }, { passive: true });

    card.addEventListener('touchmove', e => {
        if (!dragging) return;
        currentX = e.touches[0].clientX - startX;
        if (currentX < 0) {
            inner.style.transform = `translateX(${currentX}px)`;
            inner.style.transition = 'none';
        }
    }, { passive: true });

    card.addEventListener('touchend', () => {
        dragging = false;
        if (currentX < -80) {
            card.classList.add('removing');
            setTimeout(() => card.remove(), 300);
        } else {
            inner.style.transition = 'transform .25s ease';
            inner.style.transform = 'translateX(0)';
        }
        currentX = 0;
    });
});
</script>
<?= $this->endSection() ?>
