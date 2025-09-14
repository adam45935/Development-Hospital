<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Message;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Chatbox extends Component
{
    public $receiverUser;
    public $selected_conversation;
    public $messages;
    public $auth_email;
    public $auth_id;
     public $event_name;
    public $chat_page;
    protected $listeners = ['echo:chat.{conversationId},message.sent' => 'broadcastMessageReceiver'];

    public function mount()
    {
        // تحديد المستخدم الحالي سواء Patient أو Doctor
        if (Auth::guard('patient')->check()) {
            $this->auth_email = Auth::guard('patient')->user()->email;
            $this->auth_id    = Auth::guard('patient')->user()->id;
        } else {
            $this->auth_email = Auth::guard('doctor')->user()->email;
            $this->auth_id    = Auth::guard('doctor')->user()->id;
        }
    }

    public function getListeners()
    {
       if (Auth::guard('patient')->check()) {
            $auth_id = Auth::guard('patient')->user()->id;
            $this->event_name = "MassageSent2";
            $this->chat_page = "chat2";

        } else {
            $auth_id = Auth::guard('doctor')->user()->id;
            $this->event_name = "MassageSent";
            $this->chat_page = "chat";
        }
        return [
            "echo-private:$this->chat_page.{$auth_id},$this->event_name" => 'broadcastMassage',
            'load_conversationPatient' => 'loadConversationPatient',
            'load_conversationDoctor'  => 'loadConversationDoctor',
            'pushMessage'              => 'pushMessage',
        ];
    }

    public function loadConversationDoctor($conversation, $receiverUser)
    {
        $this->selected_conversation = Conversation::find($conversation['id']);
        $this->receiverUser = Doctor::find($receiverUser['id']);
        $this->loadMessages();
    }

    public function loadConversationPatient($conversation, $receiverUser)
    {
        $this->selected_conversation = Conversation::find($conversation['id']);
        $this->receiverUser = Patient::find($receiverUser['id']);
        $this->loadMessages();
    }

    public function loadMessages()
    {
        if ($this->selected_conversation) {
            $this->messages = Message::where('conversation_id', $this->selected_conversation->id)
                ->orderBy('created_at','asc')->get();
        }
    }

    public function pushMessage($messageId)
    {
        $newMessage = Message::find($messageId);
        if ($newMessage && $this->messages) {
            $this->messages->push($newMessage);
        } elseif ($newMessage) {
            $this->messages = collect([$newMessage]);
        }
    }

public function broadcastMessageReceiver($event)
{
    // event هنا عبارة عن array
    $broadcastMessage = Message::find($event['message']['id']);

    if ($broadcastMessage) {
        $broadcastMessage->read = 1;
        $broadcastMessage->save();
        $this->pushMessage($broadcastMessage->id);
    }
}



    public function render()
    {
        return view('livewire.chat.chatbox');
    }
}
