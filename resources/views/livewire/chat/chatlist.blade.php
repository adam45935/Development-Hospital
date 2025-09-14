<div>
    <div class="main-chat-list" id="ChatList">
        @foreach($conversations as $conversation)
            <div class="media new"
                 wire:click="chatUserSelected({{ $conversation->id }}, '{{ $this->getUsers($conversation,'id') }}')">
                <div class="media-body">
                    <div class="media-contact-name">
                        <span>{{ $this->getUsers($conversation,'name') }}</span>

                        @if($conversation->messages->last())
                            <span>{{ $conversation->messages->last()->created_at->shortAbsoluteDiffForHumans() }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </div>

                    @if($conversation->messages->last())
                        <p>{{ $conversation->messages->last()->body }}</p>
                    @else
                        <p class="text-muted">لا توجد رسائل بعد</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div><!-- main-chat-list -->
</div>
