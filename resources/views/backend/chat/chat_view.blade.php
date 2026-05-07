@extends('backend.admin_master')
@section('admin')


<div class="container-fluid py-4">
    <div class="row">

        <!-- LEFT: Users -->
        <div class="col-md-3 border-end">
            <h5 class="mb-3">👥 Users</h5>

            <ul class="list-group">
@foreach($users as $user)
    <li class="list-group-item flex items-center gap-3 cursor-pointer user-item hover:bg-gray-100 p-2 rounded"
        onclick="openChat({{ $user->id }})"
        data-user-id="{{ $user->id }}">

        <!-- Profile picture -->
        <img src="{{ $user->image ? url('upload/user_images/' . $user->image) : asset('upload/man.png') }}"
             alt="{{ $user->name }}"
             class="w-10 h-10 rounded-full object-cover" style="height:40px; width:40px;" >

        <div class="flex-1 min-w-0">
            <!-- Name -->
            <div class="font-semibold text-gray-800 truncate">
                {{ $user->name }}
            </div>

            <!-- Last message -->
            <div class="text-gray-500 text-sm truncate">
                {{ $user->last_message ? Str::limit($user->last_message, 30) : 'No messages yet' }}
            </div>
        </div>

@if($unreadCounts->get($user->id, 0) > 0)
    <span class="unread-badge">
        {{ $unreadCounts->get($user->id, 0) }}
    </span>
@endif
        </li>
@endforeach


</ul>
        </div>

        <!-- RIGHT: Chat -->
        <div class="col-md-9">
            <h5 id="chatTitle">Select a user to chat</h5>

            <div id="chatBox" style="
                border:1px solid #ddd;
                padding:10px;
                height:350px;
                overflow-y:auto;
                background:#f9f9f9;
            "></div>

            <form id="chatForm" class="mt-3 d-none">
                @csrf
                <input type="hidden" id="receiver_id">
                <textarea id="messageInput" class="form-control"
                          placeholder="Type message"></textarea>
                <button class="btn btn-primary mt-2">Send</button>
            </form>
        </div>

    </div>
</div>


<script>
let receiverId = null;

function openChat(userId) {

    receiverId = userId;
    document.getElementById('receiver_id').value = userId;
    document.getElementById('chatForm').classList.remove('d-none');
    document.getElementById('chatTitle').innerText = 'Chat with User #' + userId;

    // 🔴 REMOVE RED DOT IMMEDIATELY
    const userItem = document.querySelector(
        `.user-item[data-user-id="${userId}"] .unread-badge`
    );
    if (userItem) userItem.remove();


    fetchMessages();
    markMessagesAsRead();
}




// Fetch messages every 3 sec
function fetchMessages() {
    if (!receiverId) return;

    fetch(`/admin/messages/fetch?receiver_id=${receiverId}`)
    .then(res => res.json())
    .then(data => {
        const chatBox = document.getElementById('chatBox');
        chatBox.innerHTML = '';

        data.forEach(msg => {
            const div = document.createElement('div');
            const isMe = msg.sender_id == {{ auth()->id() }};
            div.style.maxWidth = '70%';
            div.style.marginBottom = '8px';
            div.style.padding = '8px 12px';
            div.style.borderRadius = '10px';
            div.style.clear = 'both';
            div.style.float = isMe ? 'right' : 'left';
            div.style.background = isMe ? '#2563eb' : '#e5e7eb';
            div.style.color = isMe ? '#fff' : '#000';
            div.innerText = msg.message;
            chatBox.appendChild(div);
        });

        chatBox.scrollTop = chatBox.scrollHeight;
    });
}
setInterval(fetchMessages, 3000);

// Send message
document.getElementById('chatForm').addEventListener('submit', function(e){
    e.preventDefault();

    if (!receiverId) return;

    const message = document.getElementById('messageInput').value;
    fetch('{{ route("admin.messages.send") }}', {
        method: 'POST',
        headers: {
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}',
            'Accept':'application/json'
        },
        body: JSON.stringify({
            receiver_id: receiverId,
            message: message
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('messageInput').value = '';
        fetchMessages(); // refresh chat
    });
});

// Mark messages as read on load
function markMessagesAsRead() {

    if (!receiverId) return;

    fetch('{{ route("admin.messages.read") }}', {
        method: 'POST',
        headers: {
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}',
            'Accept':'application/json'
        },
        body: JSON.stringify({ sender_id: receiverId })
    });
}
document.addEventListener('DOMContentLoaded', markMessagesAsRead);
</script>

@endsection
