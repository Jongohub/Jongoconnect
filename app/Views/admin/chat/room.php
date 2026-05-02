<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?= $this->include('layouts/_chat_room') ?>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.chat-layout { border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
.chat-user-item { color: #333; transition: background .15s; }
.chat-user-item:hover { background: #f5f5f5; }
.chat-user-active { background: #fff8ee; border-left: 3px solid #FFA500 !important; color: #333; }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const SEND_URL   = '<?= $sendUrl ?>';
    const POLL_URL   = '<?= $pollUrl ?>';
    const chatBox    = document.getElementById('chatBox');
    const chatForm   = document.getElementById('chatForm');
    const chatInput  = document.getElementById('chatInput');
    const sendBtn    = document.getElementById('sendBtn');

    let lastId = <?= ! empty($messages) ? (int) end($messages)['id'] : 0 ?>;

    // Scroll to bottom
    function scrollBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
    scrollBottom();

    // Append a message bubble
    function appendMsg(msg) {
        const empty = document.getElementById('emptyMsg');
        if (empty) empty.remove();

        const wrap = document.createElement('div');
        wrap.className = 'd-flex ' + (msg.mine ? 'justify-content-end' : 'justify-content-start') + ' mb-2';
        wrap.id = 'msg-' + msg.id;
        wrap.innerHTML = `
            <div class="chat-msg ${msg.mine ? 'mine' : 'theirs'}">
                ${msg.message}
                <span class="chat-time">${msg.created_at}</span>
            </div>`;
        chatBox.appendChild(wrap);
        scrollBottom();
    }

    // Send message
    chatForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const text = chatInput.value.trim();
        if (! text) return;

        sendBtn.disabled = true;
        chatInput.disabled = true;

        const body = csrfParams({
            receiver_id: document.getElementById('receiverId').value,
            message: text,
        });

        fetch(SEND_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: body.toString(),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                appendMsg(data);
                lastId = data.id;
                chatInput.value = '';
            }
        })
        .finally(() => {
            sendBtn.disabled  = false;
            chatInput.disabled = false;
            chatInput.focus();
        });
    });

    // Poll for new messages every 3s
    setInterval(function () {
        fetch(POLL_URL + '?last_id=' + lastId, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        })
        .then(r => r.json())
        .then(data => {
            data.messages.forEach(function (msg) {
                if (! document.getElementById('msg-' + msg.id)) {
                    appendMsg(msg);
                    lastId = msg.id;
                }
            });
        });
    }, 3000);

    // Send on Enter, new line on Shift+Enter
    chatInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && ! e.shiftKey) {
            e.preventDefault();
            chatForm.dispatchEvent(new Event('submit'));
        }
    });
})();
</script>
<?= $this->endSection() ?>
