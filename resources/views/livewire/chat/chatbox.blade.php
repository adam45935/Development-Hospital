<div class="main-chat-body">
    @if($selected_conversation)
        <h5 class="p-2 border-bottom text-center text-muted" style="font-size: 14px;">
            المحادثة مع: {{ $receiverUser->name ?? 'غير معروف' }}
        </h5>
        
        <div class="chat-messages p-3" id="chatBody" style="height:400px; overflow-y:auto;">
            @foreach($messages as $message)
                <div class="mb-2 {{ $message->sender_email === $auth_email ? 'text-end' : 'text-start' }}">
                    <div class="d-inline-block p-2 rounded-2 {{ $message->sender_email === $auth_email ? 'bg-primary text-white' : 'bg-light' }}">
                        {{ $message->body }}
                        <div class="small text-muted">{{ $message->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-5 text-center text-muted">
            👈 اختر محادثة للعرض
        </div>
    @endif
</div>

@push('scripts')
<script>
    function scrollToBottom() {
        let chatBody = document.getElementById("chatBody");
        if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;
    }

    document.addEventListener("livewire:init", () => scrollToBottom());
    Livewire.on('scrollChat', () => scrollToBottom());
</script>
@endpush
