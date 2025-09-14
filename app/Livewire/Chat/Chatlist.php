<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Chatlist extends Component
{
    public $conversations;
    public $auth_email;
    public $receviverUser;
    public $selected_conversation;
    protected $listeners = ['chatUserSelected', 'refresh' => '$refresh'];
    public function chatUserSelected(Conversation $conversation, $receiver_id)
    {
        $this->selected_conversation = $conversation;

        // ✅ نحاول نجيب المستقبل من Doctor أو Patient
        $this->receviverUser = Doctor::find($receiver_id) ?? Patient::find($receiver_id);

        if (!$this->receviverUser) {
            throw new \Exception("Receiver user not found!");
        }

        // ✅ إرسال البيانات للكومبوننت المسؤول عن عرض الرسائل
        if (Auth::guard('patient')->check()) {
            $this->dispatch('load_conversationDoctor', $this->selected_conversation, $this->receviverUser)
                ->to(\App\Livewire\Chat\Chatbox::class);
        } else {
            $this->dispatch('load_conversationPatient', $this->selected_conversation, $this->receviverUser)
                ->to(\App\Livewire\Chat\Chatbox::class);
        }

        // ✅ تحديث كومبوننت الإرسال
        $this->dispatch('updateMessage', $this->selected_conversation, $this->receviverUser)
            ->to('chat.send-message');
    }

    public function mount()
    {
        // ✅ تحديد الايميل حسب ال guard
        if (Auth::guard('doctor')->check()) {
            $this->auth_email = Auth::guard('doctor')->user()->email;
        } elseif (Auth::guard('patient')->check()) {
            $this->auth_email = Auth::guard('patient')->user()->email;
        } else {
            $this->auth_email = null;
        }
    }

    public function getUsers(Conversation $conversation, $field = 'name')
    {
        $other_email = $conversation->sender_email == $this->auth_email
            ? $conversation->receiver_email
            : $conversation->sender_email;

        // ✅ نجرب نلقى المستخدم في Doctor أو Patient
        $user = Doctor::firstWhere('email', $other_email) ?? Patient::firstWhere('email', $other_email);

        return $user ? $user->$field : 'غير معروف';
    }

    public function render()
    {
        $this->conversations = Conversation::where('sender_email', $this->auth_email)
            ->orWhere('receiver_email', $this->auth_email)
            ->with('messages')
            ->latest()
            ->get();

        return view('livewire.chat.chatlist');
    }
}
