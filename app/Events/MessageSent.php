<?php

namespace App\Events;

use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\Patient;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $sender;
    public $receiver;
    public $message;
    public $conversation;

    /**
     * @param \Illuminate\Database\Eloquent\Model $sender    (Patient or Doctor)
     * @param Message                             $message
     * @param Conversation                        $conversation
     * @param \Illuminate\Database\Eloquent\Model $receiver  (Patient or Doctor)
     */
    public function __construct(Patient $sender, Message $message, Conversation $conversation, Doctor $receiver)
{
    $this->sender  = $sender;

    $this->receiver     = $receiver;
    $this->message      = $message;
    $this->conversation = $conversation;
    $this->receiver = $receiver;

}


    /**
     * The channel the event should broadcast on.
     */
    public function broadcastOn()
    {
        // private channel per user: chat.{id}
        return new PrivateChannel('chat.' . $this->receiver->id);
    }

    /**
     * Data to broadcast.
     */
   public function broadcastWith()
{
    return [
        'id'             => $this->message->id,
        'body'           => $this->message->body ?? null,
        'sender_email'   => $this->sender->email,
        'receiver_email' => $this->receiver->email,
        'conversation_id'=> $this->conversation->id,
    ];
}
 public function broadcastAs()
    {
        return 'message.sent';
    }

}
