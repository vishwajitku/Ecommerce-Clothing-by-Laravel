<form id="chatForm">
    @csrf

    <input type="hidden" name="receiver_id" value="1">
    <input type="hidden" name="order_id" value="1">

    <textarea name="message" placeholder="Type message" id="messageInput"></textarea>

    <br><br>

    <button type="submit">Send</button>
</form>

<div id="chatResult"></div>

<script>
document.getElementById('chatForm').addEventListener('submit', function(e) {
    e.preventDefault(); // stop normal form submit

    let message = document.getElementById('messageInput').value;
    let token = document.querySelector('input[name="_token"]').value;

    fetch('{{ route("admin.messages.send") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            receiver_id: 1,
            order_id: 1,
            message: message
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('chatResult').innerHTML = 'Message sent ✅';
        document.getElementById('messageInput').value = '';
    })
    .catch(err => console.error(err));
});
</script>




<div id="chatBox" style="
    border:1px solid #ddd;
    padding:10px;
    height:300px;
    overflow-y:auto;
    background:#f9f9f9;
">
</div>


<!-- <script>
function fetchMessages(){
  fetch('/admin/messages/fetch?receiver_id=1&order_id=1')
    .then(res => res.json())
    .then(data => {
        let chatBox =  document.getElementById('chatBox');
        chatBox.innerHTML = '';

        data.forEach(msg =>{
        let div = document.createElement('div');

            let isMe = msg.sender_id == {{ auth()->id() }};

            div.style.maxWidth = '70%';
            div.style.marginBottom = '8px';
            div.style.padding = '8px 12px';
            div.style.borderRadius = '10px';
            div.style.clear = 'both';

            if (isMe) {
                div.style.background = '#2563eb'; // blue
                div.style.color = '#fff';
                div.style.float = 'right';
            } else {
                div.style.background = '#e5e7eb'; // gray
                div.style.color = '#000';
                div.style.float = 'left';
            }

            div.innerText = msg.message;
            chatBox.appendChild(div);

            });

        //scroll to bottom
        chatBox.scrollTop = chatBox.scrollHeight;
    })
    .catch(err => console.log(err));

    
}

fetchMessages();
setInterval(fetchMessages , 3000);
</script> -->

<!------------------------Markas read--------------------------------->
<script>
function markOrderNotificationAsRead(orderId) {
    fetch("{{ route('admin.notifications.read') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json",
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            order_id: orderId
        })
    })
    .then(res => res.json())
    .then(data => {
        console.log("Order notifications marked as read", data);
    })
    .catch(err => console.error(err));
}

// Call this function when chat is opened
document.addEventListener('DOMContentLoaded', function () {
    // Replace with the current order ID
    markOrderNotificationAsRead({{ $order->id }});
});
</script> 
