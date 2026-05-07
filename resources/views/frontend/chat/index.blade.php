@extends('frontend.main_master')
@section('user')

   <main class="main">
        	<div class="page-header text-center" style="background-image: url({{asset('frontend/assets/images/backgrounds/cta/bg-7.jpg')}});">
        		<div class="container">
        			<h1 class="page-title text-white">Chat<span>Pages</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav px-5">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>                    
                        <li class="breadcrumb-item active" aria-current="page">chat</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-0 px-md-4" style="background:#f9f9f9 !important">
                <div class="container">


<div class="chat-app">

    <!-- Sidebar -->
    <div class="chat-sidebar">
        <div class="sidebar-header">
            <h5>Chats</h5>
        </div>

        <div class="chat-user active">
            <div class="avatar">A</div>
            <div class="user-info">
                <strong>Admin</strong>
                <small>Last message preview...</small>
            </div>
        </div>

        <!-- You can loop users here -->
    </div>


    <!-- Main Chat Area -->
    <div class="chat-main">

        <!-- Chat Header -->
        <div class="chat-main-header">
            <div class="avatar">A</div>
            <div>
                <strong>Admin</strong>
                <!-- <div class="status">Online</div> -->
            </div>
        </div>

        <!-- Chat Messages -->
        <div id="chatBox" class="chat-body">
            <!-- Messages will load here -->
        </div>

        <!-- Chat Input -->
        <form id="chatForm" class="chat-footer">
            @csrf
            <input type="hidden" id="receiver_id" value="{{ $adminId }}">

            <textarea id="messageInput"
                      placeholder="Type a message..."></textarea>

            <button type="submit">
                   <i class="bi bi-send-fill"></i>
            </button>
        </form>

    </div>
</div>




</main>
</div>
</div>


<script>
document.getElementById('chatForm').addEventListener('submit', function(e){
    e.preventDefault();

    fetch('{{ route("admin.messages.send") }}', {
        method: 'POST',
        headers:{
            'X-CSRF-TOKEN':'{{ csrf_token() }}',
            'Content-Type':'application/json',
            'Accept':'application/json'
        },
        body: JSON.stringify({
            receiver_id: document.getElementById('receiver_id').value,
            message: document.getElementById('messageInput').value
        })
    }).then(()=>{
        document.getElementById('messageInput').value='';
        fetchMessages();
    });
});
</script>


<script>
function fetchMessages(){
    fetch('/admin/messages/fetch?receiver_id={{ $adminId }}')
        .then(res=>res.json())
        .then(data=>{
            let box = document.getElementById('chatBox');
            box.innerHTML='';

            data.forEach(msg=>{
                let div = document.createElement('div');
                let isMe = msg.sender_id == {{ auth()->id() }};

                div.style.padding='8px';
                div.style.margin='5px';
                div.style.borderRadius='8px';
                div.style.maxWidth='70%';

                if(isMe){
                    div.style.background='#2563eb';
                    div.style.color='#fff';
                    div.style.marginLeft='auto';
                }else{
                    div.style.background='#e5e7eb';
                }

                div.innerText = msg.message;
                box.appendChild(div);
            });

            box.scrollTop = box.scrollHeight;
        });
}

fetchMessages();
setInterval(fetchMessages,3000);
</script>


@endsection
