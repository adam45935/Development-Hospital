<?php

namespace App\Livewire\Chat;
use App\Events\MassageSent;
use App\Events\MassageSent2;
use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SendMessage extends Component
{
    public $body;
    public $selected_conversation;
    public $receiverUser;
    public $auth_email;
    public $sender;
    public $createdMessage;
    protected $listeners = ['updateMessage','dispatchSentMassage','updateMessage2'];

    public function mount()
    {
        if (Auth::guard('patient')->check()) {
            $this->auth_email = Auth::guard('patient')->user()->email;
            $this->sender = Auth::guard('patient')->user();
        } else {
            $this->auth_email = Auth::guard('doctor')->user()->email;
            $this->sender = Auth::guard('doctor')->user();
        }
    }

    public function updateMessage($conversation, $receiverUser)
    {
        $this->selected_conversation = Conversation::find($conversation['id']) ?? null;
        $this->receiverUser = Doctor::find($receiverUser['id']) ?? Patient::find($receiverUser['id']);
    }
    public function updateMessage2($conversation, $receiverUser)
    {
        $this->selected_conversation = Conversation::find($conversation['id']) ?? null;
        $this->receiverUser = Doctor::find($receiverUser['id']) ?? Patient::find($receiverUser['id']);
    }

    public function sendMessage()
    {
        if (!$this->body || !$this->receiverUser) return;

        if (!$this->selected_conversation) {
            $this->selected_conversation = Conversation::create([
                'sender_email' => $this->auth_email,
                'receiver_email' => $this->receiverUser->email,
            ]);
        }

        $this->createdMessage = Message::create([
            'conversation_id' => $this->selected_conversation->id,
            'sender_email'    => $this->auth_email,
            'receiver_email'  => $this->receiverUser->email,
            'body'            => $this->body,
        ]);

        $this->selected_conversation->last_time_message = $this->createdMessage->created_at;
        $this->selected_conversation->save();

        $this->reset('body');

        // dispatch events to Livewire components
        $this->dispatch('pushMessage', $this->createdMessage->id)->to(Chatbox::class);
        $this->dispatch('refresh')->to(\App\Livewire\Chat\Chatlist::class);
        $this->dispatch('dispatchSentMessage')->self();
    }

    public function dispatchSentMessage()
    {

                if (Auth::guard('patient')->check()) {
        broadcast(new MessageSent(
            $this->sender,
                    $this->createdMessage,
            $this->selected_conversation,
            $this->receiverUser,
        ));
    }
     else{
            broadcast(new MassageSent2(
                $this->sender,
                $this->createdMessage,
                $this->selected_conversation,
                $this->receviverUser
            ));
        }
    }
    public function render()
    {
        return view('livewire.chat.send-message');
    }
}
