@extends('layouts.dashboard')

@section('title.', 'Chatbot')
<div class="card" style="height: 80vh;">
    <div class="card-header bg-primary text-white">
        <strong>Chatbot Posyandu</strong>
    </div>

    <div id="chat-box" class="card-body" 
         style="overflow-y: auto; height: 65vh; background: #f5f5f5;">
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
    document.getElementById('chat-box').innerHTML += `
        <div class="text-right mb-2">
            <span class="badge bg-primary text-white p-2">${msg}</span>
        </div>
    `;
    scrollChat();
}

function appendBot(msg) {
    document.getElementById('chat-box').innerHTML += `
        <div class="text-left mb-2">
            <span class="badge bg-secondary text-white p-2">${msg}</span>
        </div>
    `;
    scrollChat();
}

function scrollChat() {
    let chatBox = document.getElementById('chat-box');
    chatBox.scrollTop = chatBox.scrollHeight;
}
</script>
@endsection
