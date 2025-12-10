@extends('layouts.dashboard')

@section('title.', 'Chatbot')
<style>
.chat-bubble {
    max-width: 50%;
    padding: 10px 15px;
    border-radius: 20px;
    margin-bottom: 10px;
    word-wrap: break-word;
    animation: slideDown 0.3s ease-out;
}
.chat-bubble-user {
    background-color: #e9ecef;
    color: black;
    margin-right: auto;
    text-align: left;
}
.chat-bubble-bot {
    background-color: #007bff;
    color: white;
    margin-left: auto;
    text-align: right;
}
#chat-box {
    padding: 10px;
}
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
<div class="card" style="height: 80vh;">
    <div class="card-header bg-primary text-white">
        <strong>Chatbot Posyandu</strong>
    </div>

    <div id="chat-box" class="card-body"
         style="overflow-y: auto; height: 65vh; background: #f5f5f5; display: flex; flex-direction: column-reverse;">
    </div>

    <div class="card-footer">
        <form id="chatForm">
            @csrf
            <div class="input-group">
                <input type="text" id="message" class="form-control"
                       placeholder="Ketik pesan..." autocomplete="off">
                <button class="btn btn-primary" type="submit">Kirim</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('chatForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let message = document.getElementById('message').value;
    if (message.trim() === '') return;

    appendUser(message);
    document.getElementById('message').value = '';

    fetch('/chatbot/send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message })
    })
    .then(res => res.json())
    .then(data => {
        appendBot(data.reply);
    });
});

function appendUser(msg) {
    let chatBox = document.getElementById('chat-box');
    let bubble = document.createElement('div');
    bubble.className = 'chat-bubble chat-bubble-user';
    bubble.textContent = msg;
    chatBox.appendChild(bubble);
    scrollChat();
}

function appendBot(msg) {
    let chatBox = document.getElementById('chat-box');
    let bubble = document.createElement('div');
    bubble.className = 'chat-bubble chat-bubble-bot';
    bubble.textContent = msg;
    chatBox.appendChild(bubble);
    scrollChat();
}

function scrollChat() {
    let chatBox = document.getElementById('chat-box');
    chatBox.scrollTop = chatBox.scrollHeight;
}
</script>
@endsection
