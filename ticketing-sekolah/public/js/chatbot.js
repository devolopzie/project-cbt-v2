function toggleFlipCard(cardEl) {
    const inner = cardEl.querySelector('.flip-card-inner');
    if (inner) {
        const isFlipped = inner.classList.toggle('rotate-y-180');
        cardEl.setAttribute('aria-pressed', isFlipped ? 'true' : 'false');
    }
}

function handleFlipCardKeydown(event, cardEl) {
    if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        toggleFlipCard(cardEl);
    }
}

function openWebChatbot() {
    const panel = document.getElementById('web-chatbot-panel');
    const launcher = document.getElementById('web-chatbot-launcher');
    const icon = document.getElementById('web-chatbot-launcher-icon');
    const input = document.getElementById('web-chatbot-input');
    if (panel && launcher) {
        panel.classList.remove('hidden');
        launcher.setAttribute('aria-expanded', 'true');
        if (icon) icon.className = 'fas fa-xmark text-xl';
        setTimeout(() => input && input.focus(), 60);
    }
}

function closeWebChatbot() {
    const panel = document.getElementById('web-chatbot-panel');
    const launcher = document.getElementById('web-chatbot-launcher');
    const icon = document.getElementById('web-chatbot-launcher-icon');
    if (panel && launcher) {
        panel.classList.add('hidden');
        launcher.setAttribute('aria-expanded', 'false');
        if (icon) icon.className = 'fas fa-robot text-xl';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const panel = document.getElementById('web-chatbot-panel');
    const launcher = document.getElementById('web-chatbot-launcher');
    const closeBtn = document.getElementById('web-chatbot-close');
    const form = document.getElementById('web-chatbot-form');
    const input = document.getElementById('web-chatbot-input');
    const sendBtn = document.getElementById('web-chatbot-send');
    const messages = document.getElementById('web-chatbot-messages');
    const senderName = document.getElementById('chat-sender-name');
    const photoInput = document.getElementById('chat-photo-input');
    const photoPreview = document.getElementById('chat-photo-preview');
    const photoName = document.getElementById('chat-photo-name');
    const photoClear = document.getElementById('chat-photo-clear');

    if (!panel || !form) return;

    const endpoint = form.dataset.endpoint || '/web-chat';
    const csrfToken = form.dataset.csrf || '';

    if (launcher) {
        launcher.addEventListener('click', () => panel.classList.contains('hidden') ? openWebChatbot() : closeWebChatbot());
    }
    if (closeBtn) closeBtn.addEventListener('click', closeWebChatbot);

    panel.addEventListener('wheel', (e) => e.stopPropagation(), { passive: true });
    panel.addEventListener('touchmove', (e) => e.stopPropagation(), { passive: true });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.classList.contains('hidden')) {
            closeWebChatbot();
            launcher && launcher.focus();
        }
    });

    if (photoInput && photoPreview && photoName) {
        photoInput.addEventListener('change', () => {
            const file = photoInput.files && photoInput.files[0];
            photoName.textContent = file ? 'Lampiran: ' + file.name : '';
            photoPreview.classList.toggle('hidden', !file);
        });
    }
    if (photoClear && photoInput && photoPreview) {
        photoClear.addEventListener('click', () => {
            photoInput.value = '';
            photoPreview.classList.add('hidden');
        });
    }

    function addUserBubble(text, fileLabel) {
        const wrap = document.createElement('div');
        wrap.className = 'flex justify-end';
        const box = document.createElement('div');
        box.className = 'max-w-[85%] rounded-2xl rounded-tr-sm bg-[#1E3A8A] text-white px-3.5 py-2.5 text-xs sm:text-sm space-y-1';
        const p = document.createElement('p');
        p.textContent = text;
        box.appendChild(p);
        if (fileLabel) {
            const tag = document.createElement('span');
            tag.className = 'block text-[11px] font-mono text-blue-100';
            tag.textContent = '[Foto: ' + fileLabel + ']';
            box.appendChild(tag);
        }
        wrap.appendChild(box);
        messages.appendChild(wrap);
        messages.scrollTop = messages.scrollHeight;
    }

    function addBotBubble(data) {
        const wrap = document.createElement('div');
        wrap.className = 'flex items-start gap-2.5';
        const box = document.createElement('div');
        box.className = 'max-w-[88%] rounded-2xl rounded-tl-sm bg-[#F8FAFC] border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm text-[#0F172A] space-y-2';

        const p = document.createElement('p');
        p.className = 'whitespace-pre-line';
        p.textContent = data.reply || 'Pesan diterima.';
        box.appendChild(p);

        if (data.type === 'ask_photo') {
            const row = document.createElement('div');
            row.className = 'flex flex-wrap gap-2 pt-1';

            const btnUpload = document.createElement('button');
            btnUpload.type = 'button';
            btnUpload.className = 'px-3 py-1.5 min-h-[36px] rounded-lg bg-white border border-blue-300 text-xs font-semibold text-[#1E3A8A]';
            btnUpload.textContent = 'Unggah Foto';
            btnUpload.addEventListener('click', () => photoInput && photoInput.click());

            const btnSkip = document.createElement('button');
            btnSkip.type = 'button';
            btnSkip.className = 'px-3 py-1.5 min-h-[36px] rounded-lg bg-[#1E3A8A] text-xs font-bold text-white';
            btnSkip.textContent = 'Tidak Ada Foto, Buat Tiket';
            btnSkip.addEventListener('click', () => sendMessage('Tidak ada foto'));

            row.append(btnUpload, btnSkip);
            box.appendChild(row);
        }

        if (data.type === 'ticket_created' && data.ticket) {
            const t = data.ticket;
            const card = document.createElement('div');
            card.className = 'rounded-xl bg-white border border-slate-200 p-3 space-y-1.5 text-xs';
            const title = document.createElement('div');
            title.className = 'font-mono font-bold text-[#0F172A]';
            title.textContent = t.kode_tiket + ' (' + t.department_code + ')';
            const info = document.createElement('div');
            info.className = 'text-[#475569]';
            info.textContent = t.kategori + ' | Prioritas: ' + t.prioritas + ' | ' + t.lokasi;
            const link = document.createElement('a');
            link.href = t.track_url;
            link.className = 'mt-1.5 w-full py-2 px-3 rounded-lg bg-[#1E3A8A] text-white font-bold text-xs inline-flex items-center justify-center';
            link.textContent = 'Lacak Tiket ' + t.kode_tiket;
            card.append(title, info, link);
            box.appendChild(card);
        }

        wrap.appendChild(box);
        messages.appendChild(wrap);
        messages.scrollTop = messages.scrollHeight;
    }

    async function sendMessage(rawText) {
        const file = photoInput && photoInput.files ? photoInput.files[0] : null;
        const text = (rawText || '').trim();
        if (!text && !file) return;

        const outgoing = text || 'Ini fotonya';
        addUserBubble(outgoing, file ? file.name : null);

        const body = new FormData();
        body.append('message', outgoing);
        if (senderName && senderName.value.trim()) body.append('sender_name', senderName.value.trim());
        if (file) body.append('foto', file);

        if (input) input.value = '';
        if (photoInput) photoInput.value = '';
        if (photoPreview) photoPreview.classList.add('hidden');
        if (sendBtn) sendBtn.disabled = true;

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: body
            });
            const json = await res.json();
            addBotBubble(res.ok && json.ok ? json : { reply: json.message || 'Gagal memproses pesan.' });
        } catch (err) {
            addBotBubble({ reply: 'Koneksi gagal. Pastikan server lokal aktif.' });
        } finally {
            if (sendBtn) sendBtn.disabled = false;
            if (input) input.focus();
        }
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (input) sendMessage(input.value);
    });

    document.querySelectorAll('.chat-quick-chip').forEach((chip) => {
        chip.addEventListener('click', () => {
            const prompt = chip.getAttribute('data-prompt');
            if (prompt) sendMessage(prompt);
        });
    });
});
