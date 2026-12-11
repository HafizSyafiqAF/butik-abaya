<footer class="footer" id="contact">
    <div class="container footer-grid">
        <div>
            <h3>Butik Tiasafara</h3>
            <p>Butik abaya elegan dan syar'i dengan koleksi pilihan terbaik untukmu.</p>
        </div>

        <div>
            <h4>Kontak</h4>
            <p>WhatsApp: +62 812-1445-3083</p>
            <p>Instagram: @tiasafara_boutique</p>
            <p>Email: hello@butiktiasafara.com</p>
        </div>

        <div>
            <h4>Lokasi</h4>
            <p>Ciamis, Jawa Barat</p>
            <p>Jam buka: 09.00 - 21.00 WIB</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© <?php echo date('Y'); ?> Butik Tiasafara. All rights reserved.</p>
    </div>
</footer>

<!-- CHATBOT FLOATING WIDGET -->
<div id="chatbot-toggle">
    💬
</div>

<div id="chatbot-window">
    <div class="chatbot-header">
        <span>Butik Tiasafara Assistant</span>
        <button type="button" id="chatbot-close">&times;</button>
    </div>

    <div class="chatbot-messages" id="chatbot-messages">
        <div class="chatbot-msg bot">
            Hai, aku asisten Butik Tiasafara 🧕✨  
            Bisa bantu jawab soal produk, ukuran, dan cara order.
        </div>
    </div>

    <form id="chatbot-form" class="chatbot-form">
        <input type="text" id="chatbot-input" placeholder="Tanya sesuatu..." autocomplete="off" />
        <button type="submit">Kirim</button>
    </form>
</div>

<script>
(function() {
    const toggleBtn   = document.getElementById('chatbot-toggle');
    const windowEl    = document.getElementById('chatbot-window');
    const closeBtn    = document.getElementById('chatbot-close');
    const form        = document.getElementById('chatbot-form');
    const input       = document.getElementById('chatbot-input');
    const messagesBox = document.getElementById('chatbot-messages');

    if (!toggleBtn || !windowEl || !closeBtn || !form || !input || !messagesBox) {
        return; // kalau ada elemen yang gak ketemu, stop
    }

    const STORAGE_KEY = 'tiasafara_chat_history';
    const DEFAULT_GREETING = "Hai, aku asisten Butik Tiasafara 🧕✨\nBisa bantu jawab soal produk, ukuran, dan cara order.";

    let chatHistory = [];

    // 1. Load history dari localStorage
    function loadHistory() {
        try {
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                chatHistory = JSON.parse(saved) || [];
            } else {
                chatHistory = [];
            }
        } catch(e) {
            chatHistory = [];
        }
    }

    // 2. Simpan history ke localStorage
    function saveHistory() {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(chatHistory));
    }

    // 3. Render semua pesan dari history (dipakai saat page reload)
    function renderMessages() {
        messagesBox.innerHTML = "";
        chatHistory.forEach(msg => {
            const div = document.createElement('div');
            div.classList.add('chatbot-msg', msg.sender === 'user' ? 'user' : 'bot');
            div.textContent = msg.text;
            messagesBox.appendChild(div);
        });
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    // 4a. Tambah pesan biasa (dipakai untuk USER)
    function appendMessage(text, sender) {
        const obj = { text, sender };
        chatHistory.push(obj);
        saveHistory();

        const div = document.createElement('div');
        div.classList.add('chatbot-msg', sender === 'user' ? 'user' : 'bot');
        div.textContent = text;
        messagesBox.appendChild(div);
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    // 4b. Tambah pesan BOT dengan efek mesin tik
    function appendBotMessageTypewriter(text) {
        const sender = 'bot';

        // Simpan ke history dulu (teks full)
        const obj = { text, sender };
        chatHistory.push(obj);
        saveHistory();

        // Bikin elemen bubble kosong, nanti diisi pelan-pelan
        const div = document.createElement('div');
        div.classList.add('chatbot-msg', 'bot');
        messagesBox.appendChild(div);
        messagesBox.scrollTop = messagesBox.scrollHeight;

        let i = 0;
        const speed = 18; // ms per karakter (boleh kamu ubah, makin besar makin lambat)

        function typeNext() {
            if (i <= text.length) {
                div.textContent = text.slice(0, i);
                messagesBox.scrollTop = messagesBox.scrollHeight;
                i++;
                setTimeout(typeNext, speed);
            }
        }

        typeNext();
    }

    // 5. Init: load history, kalau kosong tambahin greeting default (bot)
    loadHistory();
    if (chatHistory.length === 0) {
        chatHistory.push({ text: DEFAULT_GREETING, sender: 'bot' });
        saveHistory();
    }
    renderMessages();

    // 6. Buka / tutup jendela chatbot
    toggleBtn.addEventListener('click', () => {
        windowEl.classList.add('open');
        messagesBox.scrollTop = messagesBox.scrollHeight;
    });

    closeBtn.addEventListener('click', () => {
        windowEl.classList.remove('open');
    });

    // 7. Kirim pesan
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        // user message (langsung tampil)
        appendMessage(text, 'user');
        input.value = '';
        input.focus();

        // bubble "Mengetik..." dengan animasi tiga titik
        const loading = document.createElement('div');
        loading.classList.add('chatbot-msg', 'bot', 'typing');
        loading.innerHTML = `
            <span class="typing-label">Mengetik</span>
            <span class="typing-dots">
                <span></span><span></span><span></span>
            </span>
        `;
        messagesBox.appendChild(loading);
        messagesBox.scrollTop = messagesBox.scrollHeight;

        try {
            const res = await fetch('chat_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });

            const data = await res.json();
            loading.remove();

            if (data.reply) {
                // pakai efek mesin tik untuk balasan bot
                appendBotMessageTypewriter(data.reply);
            } else {
                appendBotMessageTypewriter('Maaf kak, sistem lagi error. Coba lagi ya.');
            }
        } catch (err) {
            loading.remove();
            appendBotMessageTypewriter('Maaf kak, tidak bisa terhubung ke server.');
        }
    });

})();
</script>

