@foreach($chats as $chat)
    <div class="card">
        <div class="card-body">
            {{ json_encode($chat->messages) }}
        </div>
    </div>
@endforeach