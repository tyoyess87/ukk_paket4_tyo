@extends('layouts.app')
@section('title', 'Chatbot Pustakawan AI')

@section('styles')
<style>
    .chat-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .chat-header {
        text-align: center;
        padding: 32px 20px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15), rgba(124, 58, 237, 0.15));
        border: 1px solid rgba(79, 70, 229, 0.2);
        border-radius: 20px;
        margin-bottom: 24px;
    }

    .chat-header .bot-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin: 0 auto 16px;
        animation: float 3s ease-in-out infinite;
        box-shadow: 0 8px 30px rgba(79, 70, 229, 0.4);
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    .chat-header h3 {
        font-weight: 800;
        margin-bottom: 4px;
    }

    .chat-header p {
        color: var(--text-muted);
        font-size: 14px;
        margin: 0;
    }

    .chat-messages {
        max-height: 500px;
        overflow-y: auto;
        padding: 24px;
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 20px 20px 0 0;
    }

    .chat-message {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        animation: messageIn 0.3s ease;
    }

    @keyframes messageIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .chat-message.user {
        flex-direction: row-reverse;
    }

    .chat-message .avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: white;
        flex-shrink: 0;
    }

    .chat-message.bot .avatar {
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
    }

    .chat-message.user .avatar {
        background: linear-gradient(135deg, #06B6D4, #10B981);
    }

    .chat-message .bubble {
        max-width: 75%;
        padding: 14px 18px;
        border-radius: 16px;
        font-size: 14px;
        line-height: 1.6;
    }

    .chat-message.bot .bubble {
        background: rgba(79, 70, 229, 0.1);
        border: 1px solid rgba(79, 70, 229, 0.2);
        color: var(--text-primary);
    }

    .chat-message.user .bubble {
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        color: white;
    }

    .book-results {
        margin-top: 12px;
    }

    .book-result-item {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid var(--dark-border);
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 8px;
        transition: all 0.2s ease;
    }

    .book-result-item:hover {
        border-color: var(--primary);
        background: rgba(79, 70, 229, 0.05);
    }

    .book-result-item .book-title {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 13px;
    }

    .book-result-item .book-info {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .book-result-item .book-stock {
        font-size: 11px;
        font-weight: 600;
    }

    .chat-input-area {
        display: flex;
        gap: 12px;
        padding: 16px 24px;
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-top: none;
        border-radius: 0 0 20px 20px;
    }

    .chat-input-area input {
        flex: 1;
        background: var(--dark);
        border: 2px solid var(--dark-border);
        border-radius: 14px;
        padding: 14px 20px;
        color: var(--text-primary);
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s ease;
    }

    .chat-input-area input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .chat-input-area input::placeholder {
        color: var(--text-muted);
    }

    .chat-input-area button {
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        color: white;
        border: none;
        border-radius: 14px;
        padding: 14px 24px;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
    }

    .chat-input-area button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
    }

    .chat-input-area button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .typing-indicator {
        display: flex;
        gap: 4px;
        padding: 8px 0;
    }

    .typing-indicator span {
        width: 8px;
        height: 8px;
        background: var(--primary-light);
        border-radius: 50%;
        animation: typing 1.4s infinite;
    }

    .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
    .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typing {
        0%, 100% { opacity: 0.3; transform: translateY(0); }
        50% { opacity: 1; transform: translateY(-4px); }
    }

    .suggestion-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }

    .suggestion-chip {
        background: rgba(79, 70, 229, 0.1);
        border: 1px solid rgba(79, 70, 229, 0.3);
        border-radius: 20px;
        padding: 8px 16px;
        font-size: 12px;
        color: var(--primary-light);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .suggestion-chip:hover {
        background: rgba(79, 70, 229, 0.2);
        border-color: var(--primary);
    }
</style>
@endsection

@section('content')
<div class="chat-container">
    <div class="chat-header">
        <div class="bot-avatar">🤖</div>
        <h3>Pustakawan Virtual AI</h3>
        <p>Tanya apa saja tentang koleksi buku perpustakaan kita!</p>
    </div>

    <div class="chat-messages" id="chatMessages">
        <!-- Welcome message -->
        <div class="chat-message bot">
            <div class="avatar"><i class="bi bi-robot"></i></div>
            <div class="bubble">
                <strong>Halo! 👋</strong> Saya Pustakawan Virtual. Saya bisa membantu Anda mencari buku di perpustakaan ini.
                <br><br>
                Coba tanyakan seperti:
                <div class="suggestion-chips">
                    <span class="suggestion-chip" onclick="sendSuggestion(this)">Cari buku pemrograman web</span>
                    <span class="suggestion-chip" onclick="sendSuggestion(this)">Berapa jumlah buku?</span>
                    <span class="suggestion-chip" onclick="sendSuggestion(this)">Tampilkan buku terbaru</span>
                    <span class="suggestion-chip" onclick="sendSuggestion(this)">Stok buku JavaScript</span>
                    <span class="suggestion-chip" onclick="sendSuggestion(this)">Cari karya Abdul Kadir</span>
                </div>
            </div>
        </div>
    </div>

    <div class="chat-input-area">
        <input type="text" id="chatInput" placeholder="Ketik pesan Anda di sini..." autocomplete="off"
               onkeydown="if(event.key==='Enter')sendMessage()">
        <button onclick="sendMessage()" id="sendBtn">
            <i class="bi bi-send-fill"></i>
            <span class="d-none d-md-inline">Kirim</span>
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
const chatMessages = document.getElementById('chatMessages');
const chatInput = document.getElementById('chatInput');
const sendBtn = document.getElementById('sendBtn');
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function scrollToBottom() {
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function addMessage(text, isUser = false) {
    const div = document.createElement('div');
    div.className = `chat-message ${isUser ? 'user' : 'bot'}`;

    const avatar = isUser
        ? `<div class="avatar">${'{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}'}</div>`
        : `<div class="avatar"><i class="bi bi-robot"></i></div>`;

    div.innerHTML = `${avatar}<div class="bubble">${text}</div>`;
    chatMessages.appendChild(div);
    scrollToBottom();
}

function addTypingIndicator() {
    const div = document.createElement('div');
    div.className = 'chat-message bot';
    div.id = 'typingIndicator';
    div.innerHTML = `
        <div class="avatar"><i class="bi bi-robot"></i></div>
        <div class="bubble">
            <div class="typing-indicator">
                <span></span><span></span><span></span>
            </div>
        </div>
    `;
    chatMessages.appendChild(div);
    scrollToBottom();
}

function removeTypingIndicator() {
    const indicator = document.getElementById('typingIndicator');
    if (indicator) indicator.remove();
}

function formatBookResults(books) {
    if (!books || books.length === 0) return '';

    let html = '<div class="book-results">';
    books.forEach(book => {
        const stockColor = book.stok > 0 ? '#10B981' : '#F43F5E';
        const stockText = book.stok_info || (book.stok > 0 ? `✅ Stok: ${book.stok}` : '❌ Habis');
        html += `
            <div class="book-result-item">
                <div class="book-title">📖 ${book.judul}</div>
                <div class="book-info">${book.pengarang} · ${book.tahun} · ${book.kategori}</div>
                <div class="book-stock" style="color: ${stockColor};">${stockText}</div>
            </div>
        `;
    });
    html += '</div>';
    return html;
}

async function sendMessage() {
    const message = chatInput.value.trim();
    if (!message) return;

    addMessage(message, true);
    chatInput.value = '';
    sendBtn.disabled = true;

    addTypingIndicator();

    try {
        const response = await fetch('{{ route("chatbot.chat") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ message: message }),
        });

        const data = await response.json();

        removeTypingIndicator();

        // Format the response text (replace \n with <br> and **text** with <strong>)
        let formattedText = data.text
            .replace(/\\n/g, '<br>')
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

        const bookResults = formatBookResults(data.books);

        addMessage(formattedText + bookResults);

    } catch (error) {
        removeTypingIndicator();
        addMessage('😔 Maaf, terjadi kesalahan. Silakan coba lagi.');
    }

    sendBtn.disabled = false;
    chatInput.focus();
}

function sendSuggestion(el) {
    chatInput.value = el.textContent;
    sendMessage();
}

// Focus input on load
chatInput.focus();
</script>
@endsection
